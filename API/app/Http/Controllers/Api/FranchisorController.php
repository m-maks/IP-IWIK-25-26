<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Station;
use App\Models\StationProduct;
use App\Models\StationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FranchisorController extends Controller
{
    /**
     * Lista zapotrzebowań (np. tylko pending).
     * Query: ?status=0|1
     */
    public function requests(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 2) { // franchisor
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $status = $request->query('status'); // optional

        $query = StationRequest::with(['station', 'product', 'requester', 'resolver']);

        if ($status !== null) {
            $query->where('status', $status);
        }

        $requests = $query->orderBy('created_at', 'desc')->get();

        return response()->json($requests);
    }

    /**
     * Rozpatrzenie zapotrzebowania.
     *
     * Body:
     * {
     *   "approve": true,
     *   "set_amount_from_price": true
     * }
     */
    public function resolveRequest(Request $request, StationRequest $productRequest)
    {
        $user = $request->user();

        if ($user->role !== 2) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'approve'              => ['required', 'boolean'],
            'request_amount'       => ['nullable', 'numeric', 'min:0'],
            'set_amount_from_price'=> ['nullable', 'boolean'],
        ]);

        if ($productRequest->status === 1) {
            return response()->json(['message' => 'Request already processed.'], 422);
        }

        $amount = $validated['request_amount'] ?? null;

        // jeśli chcemy policzyć automatycznie z ceny produktu na stacji
        if (($validated['set_amount_from_price'] ?? false) === true) {
            $stationProduct = StationProduct::where('station_id', $productRequest->station_id)
                ->where('product_id', $productRequest->product_id)
                ->first();

            if ($stationProduct) {
                $amount = $stationProduct->price * $productRequest->quantity;
            }
        }

        $productRequest->update([
            'status'         => 1, // processed
            'resolver_id'    => $user->id,
            'request_amount' => $amount,
        ]);

        return response()->json([
            'message' => 'Request resolved successfully.',
            'request' => $productRequest->fresh(),
        ]);
    }

    /**
     * Dodanie nowej stacji.
     *
     * Body:
     * {
     *   "address": {
     *     "street": "...",
     *     "city": "...",
     *     "postal_code": "...",
     *     "country": "PL"
     *   }
     * }
     */
    public function createStation(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 2) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'address' => ['required', 'array'],
        ]);

        $station = Station::create([
            'address' => $validated['address'],
        ]);

        $user->stations()->syncWithoutDetaching([$station->id]);

        return response()->json([
            'message' => 'Station created successfully.',
            'station' => $station,
        ], 201);
    }

    /**
     * Przypisanie franczyzobiorcy do stacji.
     *
     * Body:
     * {
     *   "franchisee_id": 5
     * }
     */
    public function attachFranchiseeToStation(Request $request, Station $station)
    {
        $user = $request->user();

        if ($user->role !== 2) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'franchisee_id' => ['required', 'integer', Rule::exists('users', 'id')],
        ]);

        $franchisee = User::findOrFail($validated['franchisee_id']);

        if ($franchisee->role !== 1) {
            return response()->json(['message' => 'User is not a franchisee.'], 422);
        }

        $franchisee->stations()->syncWithoutDetaching([$station->id]);

        return response()->json([
            'message'   => 'Franchisee attached to station.',
            'station'   => $station->load('users'),
            'franchisee'=> $franchisee,
        ]);
    }
}
