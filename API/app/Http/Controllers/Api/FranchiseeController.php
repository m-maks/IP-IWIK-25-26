<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Receipt;
use App\Models\Station;
use App\Models\StationProduct;
use App\Models\StationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FranchiseeController extends Controller
{
    /**
     * Podsumowanie paragonów dla stacji (suma + lista).
     * Query params: ?from=2025-01-01&to=2025-01-31
     */
    public function receiptsSummary(Request $request, Station $station)
    {
        $user = $request->user();

        // tylko franczyzobiorca (role = 1)
        if ($user->role !== 1) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // sprawdź, czy ta stacja należy do franczyzobiorcy
        $ownsStation = $user->stations()
            ->where('stations.id', $station->id)
            ->exists();

        if (!$ownsStation) {
            return response()->json(['message' => 'This station does not belong to you.'], 403);
        }

        $from = $request->query('from');
        $to = $request->query('to');

        $query = Receipt::where('station_id', $station->id);

        if ($from) {
            $query->whereDate('sale_date', '>=', $from);
        }

        if ($to) {
            $query->whereDate('sale_date', '<=', $to);
        }

        $receipts = $query->orderBy('sale_date', 'desc')->get();
        $total = $receipts->sum('amount');

        return response()->json([
            'station' => $station,
            'from' => $from,
            'to' => $to,
            'total_amount' => $total,
            'receipts' => $receipts,
        ]);
    }

    /**
     * Stan magazynowy produktów na stacji.
     */
    public function inventory(Request $request, Station $station)
    {
        $user = $request->user();

        if ($user->role !== 1) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $ownsStation = $user->stations()
            ->where('stations.id', $station->id)
            ->exists();

        if (!$ownsStation) {
            return response()->json(['message' => 'This station does not belong to you.'], 403);
        }

        $inventory = StationProduct::with('product')
            ->where('station_id', $station->id)
            ->get();

        return response()->json($inventory);
    }

    /**
     * Zgłoszenie zapotrzebowania na produkt.
     *
     * Body:
     * {
     *   "station_id": 1,
     *   "product_id": 10,
     *   "quantity": 100
     * }
     */
    public function createRequest(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 1) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'station_id' => ['required', 'integer', Rule::exists('stations', 'id')],
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        // sprawdź, czy stacja należy do franczyzobiorcy
        $ownsStation = $user->stations()
            ->where('stations.id', $validated['station_id'])
            ->exists();

        if (!$ownsStation) {
            return response()->json(['message' => 'This station does not belong to you.'], 403);
        }

        $productRequest = StationRequest::create([
            'station_id' => $validated['station_id'],
            'requester_id' => $user->id,
            'resolver_id' => null,
            'product_id' => $validated['product_id'],
            'quantity' => $validated['quantity'],
            'status' => 0, // pending
            'request_amount' => null,
        ]);

        return response()->json([
            'message' => 'Request created successfully.',
            'request' => $productRequest,
        ], 201);
    }

    /**
     * Lista zapotrzebowań (tylko pending).
     */
    public function pendingRequests(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 1) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $query = StationRequest::with(['station', 'product', 'requester', 'resolver'])
            ->where('status', 0)
            ->whereIn('station_id', $user->stations()->pluck('stations.id'));


        $requests = $query->orderBy('created_at', 'desc')->get();

        return response()->json($requests);
    }

    /**
     * Potwierdza dostawę zapotrzebowania i uzupełnia inventory, usuwa request na zapotrzebowanie
     * @param Request $request
     * @param StationRequest $stationRequest
     */
    public function confirmRequestRealized(Request $request, StationRequest $stationRequest)
    {
        $stationRequest->load('product');

        $station_product = StationProduct::where('product_id', $stationRequest->product_id)
            ->where('station_id', $stationRequest->station_id)
            ->first();

        if (!$station_product)
            return response()->json(['message' => 'This station does not belong to you.'], 403);

        $station_product->stock_quantity += $stationRequest->quantity;
        $station_product->save();

        $stationRequest->delete();

        return response()->json([
            'message' => 'Request realized successfully.'
        ], 201);
    }

    public function attachEmployeeToStation(Request $request, Station $station)
    {
        $user = $request->user();

        // tylko franczyzobiorca
        if ($user->role !== 1) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // sprawdź, czy ta stacja należy do tego franczyzobiorcy
        $ownsStation = $user->stations()
            ->where('stations.id', $station->id)
            ->exists();

        if (! $ownsStation) {
            return response()->json([
                'message' => 'This station does not belong to you.',
            ], 403);
        }

        $validated = $request->validate([
            'email' => ['required', 'string', 'email', Rule::exists('users', 'email')],
        ]);

        // znajdź użytkownika po emailu
        $employeeUser = User::where('email', $validated['email'])->first();

        if (! $employeeUser) {
            return response()->json([
                'message' => 'User not found.',
            ], 404);
        }

        // musi być pracownikiem (role = 0)
        if ($employeeUser->role !== 0) {
            return response()->json([
                'message' => 'User is not an employee.',
            ], 422);
        }

        // sprawdź, czy już jest przypisany jako employee do tej stacji
        $existing = Employee::where('user_id', $employeeUser->id)
            ->where('station_id', $station->id)
            ->first();

        if ($existing) {
            return response()->json([
                'message'  => 'Employee already attached to this station.',
                'employee' => $existing,
            ]);
        }

        // utwórz rekord employee
        $employee = Employee::create([
            'user_id'    => $employeeUser->id,
            'station_id' => $station->id,
        ]);

        // opcjonalnie zadbaj też o pivot user_station
        $employeeUser->stations()->syncWithoutDetaching([$station->id]);

        return response()->json([
            'message'  => 'Employee attached to station successfully.',
            'employee' => $employee->load('user', 'station'),
        ], 201);
    }
}
