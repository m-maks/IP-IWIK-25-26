<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InvoiceCompany;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\Station;
use App\Models\StationProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CashierSalesController extends Controller
{
    private const GAS_NAMES = ["PB95", "PB98", "ON", "LPG"];

    /**
     * Zwraca wszystie produkty na stacji
     * @param Request $request
     * @param Station $station
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAllStationProducts(Request $request, Station $station)
    {
        $station_products = StationProduct::with('product')
            ->where('station_id', $station->id)->get();

        return response()->json($station_products);
    }

    /**
     * Lista produktów paliwowych
     * @param Request $request
     * @param Station $station
     * @return \Illuminate\Http\JsonResponse
     */
    public function getGasProducts(Request $request, Station $station)
    {
        $products = [];
        foreach (self::GAS_NAMES as $gas_name) {
            $gas = Product::where('name', $gas_name)->first();
            if ($gas)
                $products[] = $gas;
        }

        $station_products = [];
        foreach ($products as $product) {
            $sp = StationProduct::with('product')
                ->where('station_id', $station->id)
                ->where('product_id', $product->id)
                ->first();
            if ($sp)
                $station_products[] = $sp;
        }

        return response()->json($station_products);
    }

    /**
     * Zwraca produkt po kodzie EAN
     * @param Request $request ["ean"]
     * @param Station $station
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProductByEan(Request $request, Station $station)
    {
        $request->validate([
            'ean' => ['required', 'string'],
        ]);

        $product = Product::where('ean_code', $request->ean)->first();
        if (!$product)
            return response()->json([], 422);

        $station_product = StationProduct::with('product')
            ->where('station_id', $station->id)
            ->where('product_id', $product->id)->first();

        if (!$station_product)
            return response()->json([], 422);

        return response()->json($station_product);
    }

    /**
     * Zwraca dane do faktury na podstawie przekazanego NIPu
     * @param Request $request ["tax_id"]
     * @return \Illuminate\Http\JsonResponse
     */
    public function getInvoiceCompany(Request $request)
    {
        $company = InvoiceCompany::where('tax_id', $request->tax_id)->first();

        if (!$company)
            return response()->json([], 422);

        return response()->json($company);
    }

    public function createInvoiceCompany(Request $request)
    {
        $user = $request->user();

        // opcjonalnie: tylko kasjer
        if ($user->role !== 0) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'tax_id'  => ['required', 'string', 'max:20', 'unique:invoice_companies,tax_id'],
            'name'    => ['required', 'string', 'max:255'],
            'address' => ['required', 'array'], // np. { street, city, postal_code, country }
        ]);

        $company = InvoiceCompany::create([
            'tax_id'  => $validated['tax_id'],
            'name'    => $validated['name'],
            'address' => $validated['address'],
        ]);

        return response()->json([
            'message' => 'Invoice company created successfully.',
            'company' => $company,
        ], 201);
    }

    /**
     * Utworzenie sprzedaży (paragonu) – kasowanie produktów + paliwo.
     *
     * Body (JSON):
     * {
     *   "station_id": 1,
     *   "payment_type": "cash|card|blik",
     *   "company_id": 1 (opcjonalnie, jeśli faktura),
     *   "items": [
     *      { "product_id": 10, "quantity": 2 },
     *      { "product_id": 11, "quantity": 40 }
     *   ]
     * }
     */
    public function createSale(Request $request)
    {
        $user = $request->user();

        // tylko kasjer (role = 0)
        if ($user->role !== 0) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'station_id'    => ['required', 'integer', Rule::exists('stations', 'id')],
            'payment_type'  => ['required', 'string', 'max:50'],
            'company_id'    => ['nullable', 'integer', Rule::exists('invoice_companies', 'id')],
            'items'         => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', Rule::exists('products', 'id')],
            'items.*.quantity'   => ['required', 'numeric', 'min:0.01'],
        ]);

        return DB::transaction(function () use ($validated) {
            $stationId   = $validated['station_id'];
            $companyId   = $validated['company_id'] ?? null;
            $paymentType = $validated['payment_type'];
            $items       = $validated['items'];

            $totalAmount = 0;

            // sprawdzenie stanów magazynowych + wyliczenie kwoty
            $stationProducts = StationProduct::where('station_id', $stationId)
                ->whereIn('product_id', collect($items)->pluck('product_id'))
                ->get()
                ->keyBy('product_id');

            foreach ($items as $item) {
                $sp = $stationProducts[$item['product_id']] ?? null;

                if (! $sp) {
                    abort(422, 'Product not available on this station.');
                }

                if ($sp->stock_quantity < $item['quantity']) {
                    abort(422, "Insufficient stock for product ID {$item['product_id']}.");
                }

                $lineAmount = $sp->price * $item['quantity'];
                $totalAmount += $lineAmount;
            }

            // utworzenie paragonu
            $receipt = Receipt::create([
                'station_id'  => $stationId,
                'sale_date'   => now(),
                'amount'      => $totalAmount,
                'company_id'  => $companyId,
                'payment_type'=> $paymentType,
            ]);

            // aktualizacja stanu magazynowego
            foreach ($items as $item) {
                $sp = $stationProducts[$item['product_id']];

                $sp->decrement('stock_quantity', $item['quantity']);
            }

            return response()->json([
                'message' => 'Sale created successfully.',
                'receipt' => $receipt->load('station'),
            ], 201);
        });
    }
}
