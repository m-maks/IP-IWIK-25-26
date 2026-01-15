<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CashierSalesController;
use App\Http\Controllers\Api\FranchiseeController;
use App\Http\Controllers\Api\FranchisorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    // EMPLOYEE
    Route::post('/employee/login',    [AuthController::class, 'employee_login']);
    Route::post('/employee/register', [AuthController::class, 'employee_register']);

    // FRANCHISEE
    Route::post('/franchisee/login',    [AuthController::class, 'franchisee_login']);
    Route::post('/franchisee/register', [AuthController::class, 'franchisee_register']);

    // FRANCHISOR
    Route::post('/franchisor/login', [AuthController::class, 'franchisor_login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', function (Request $request) {
        return $request->user();
    });
});

Route::middleware('auth:sanctum')->group(function () {

    /**
     * 1) Aplikacja Kasjera
     */
    Route::prefix('cashier')->group(function () {
        // wszystkie produkty na stacji
        Route::get('/stations/{station}/products', [CashierSalesController::class, 'getAllStationProducts']);

        // tylko paliwa (PB95, PB98, ON, LPG)
        Route::get('/stations/{station}/gas-products', [CashierSalesController::class, 'getGasProducts']);

        // produkt po EAN dla stacji
        // możesz użyć GET z param ?ean=... albo POST z JSON, tu przykład GET:
        Route::get('/stations/{station}/product-by-ean', [CashierSalesController::class, 'getProductByEan']);

        // dane firmy do faktury po NIP
        Route::get('/invoice-company', [CashierSalesController::class, 'getInvoiceCompany']);

        // tworzy firmę do faktury
        Route::post('/invoice-company', [CashierSalesController::class, 'createInvoiceCompany']);

        // utworzenie sprzedaży (paragonu)
        Route::post('/sales', [CashierSalesController::class, 'createSale']);
    });

    /**
     * 2) Aplikacja Franczyzobiorcy
     */
    Route::prefix('franchisee')->group(function () {
        // podsumowanie paragonów ze stacji
        Route::get('/stations/{station}/receipts-summary', [FranchiseeController::class, 'receiptsSummary']);

        // stan magazynowy produktów na stacji
        Route::get('/stations/{station}/inventory', [FranchiseeController::class, 'inventory']);

        // zgłoszenie zapotrzebowania na produkt
        Route::post('/requests', [FranchiseeController::class, 'createRequest']);

        // lista oczekujących zapotrzebowań (warto ograniczyć do swoich stacji!)
        Route::get('/requests/pending', [FranchiseeController::class, 'pendingRequests']);

        // potwierdzenie realizacji zapotrzebowania (uzupełnienie stanu)
        Route::post('/requests/{stationRequest}/confirm', [FranchiseeController::class, 'confirmRequestRealized']);

        // przypisanie pracownika do stacji
        Route::post('/stations/{station}/attach-employee', [FranchiseeController::class, 'attachEmployeeToStation']);
    });

    /**
     * 3) Aplikacja Franczyzodawcy
     */
    Route::prefix('franchisor')->group(function () {
        // lista zapotrzebowań (opcjonalnie ?status=0|1)
        Route::get('/requests', [FranchisorController::class, 'requests']);

        // rozpatrzenie zapotrzebowania
        Route::post('/requests/{productRequest}/resolve', [FranchisorController::class, 'resolveRequest']);

        // dodanie nowej stacji
        Route::post('/stations', [FranchisorController::class, 'createStation']);

        // przypisanie franczyzobiorcy do stacji
        Route::post('/stations/{station}/attach-franchisee', [FranchisorController::class, 'attachFranchiseeToStation']);
    });
});
