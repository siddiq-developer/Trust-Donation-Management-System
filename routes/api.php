<?php
use App\Http\Controllers\TokenController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\CharityController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\ReceiverController;
use Illuminate\Support\Facades\Route;


    Route::post('/user/login', [UserController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
    Route::post('/user/logout', [UserController::class, 'logout']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/tokens/generate', [TokenController::class, 'generateToken'])->name('tokens.generate');
    Route::get('/tokens/{id}/print', [TokenController::class, 'printToken'])->name('tokens.print');

    Route::put('/tokens/{id}/assign', [TokenController::class, 'assignToken'])->name('tokens.assign');
    Route::put('/tokens/{id}/mark-used', [TokenController::class, 'markUsed'])->name('tokens.markUsed');
});


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/donations', [DonationController::class, 'store']);     
    Route::get('/donations', [DonationController::class, 'index']);      
    Route::get('/donations/{id}', [DonationController::class, 'show']);   
    Route::put('/donations/{id}', [DonationController::class, 'update']); 
    Route::delete('/donations/{id}', [DonationController::class, 'destroy']); 

    // Each donation record should be linked to a specific donor
    Route::get('/donor/{id}/donations', [DonationController::class, 'getDonationsByDonor']);
});


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/charities', [CharityController::class, 'store']);    
    Route::get('/charities', [CharityController::class, 'index']);      
    Route::get('/charities/{id}', [CharityController::class, 'show']);   
    Route::put('/charities/{id}', [CharityController::class, 'update']); 
    Route::delete('/charities/{id}', [CharityController::class, 'destroy']); 
    
    // Each charity record should be linked to a specific receiver. 
    Route::get('/receiver/{id}/charities', [CharityController::class, 'getCharitiesByReceiver']);
});

Route::middleware('auth:sanctum')->group(function () {
   Route::get('/reports/summary', [ReportController::class, 'summary']);
   Route::get('/reports/type-summary', [ReportController::class, 'typeSummary']);
   Route::get('/reports/date-filter', [ReportController::class, 'dateFilter']);
   Route::get('/reports/export/csv', [ReportController::class, 'exportCSV']);
   Route::get('/reports/export/pdf', [ReportController::class, 'exportPDF']);
});


Route::middleware('auth:sanctum')->group(function () {
    // Donors
    Route::get('/donors', [DonorController::class,'index']);
    Route::post('/donors', [DonorController::class,'store']);
    Route::get('/donors/{id}', [DonorController::class,'show']);
    Route::put('/donors/{id}', [DonorController::class,'update']);
    Route::delete('/donors/{id}', [DonorController::class,'destroy']);

});

Route::middleware('auth:sanctum')->group(function () {
   // Receivers
    Route::get('/receivers', [ReceiverController::class,'index']);
    Route::post('/receivers', [ReceiverController::class,'store']);
    Route::get('/receivers/{id}', [ReceiverController::class,'show']);
    Route::put('/receivers/{id}', [ReceiverController::class,'update']);
    Route::delete('/receivers/{id}', [ReceiverController::class,'destroy']);
});

