<?php

use App\Http\Controllers\api\SmsQueueController;

Route::prefix('sms')->group(function () {
    // Public endpoint - for external apps to submit SMS
    Route::post('/send', [SmsQueueController::class, 'submitSms']);
    
    // Public endpoint - check SMS status
    Route::get('/status/{receiptId}', [SmsQueueController::class, 'checkStatus']);
    
    // Protected endpoints - for office server only
    Route::middleware('api.token')->group(function () {
        Route::get('/pending', [SmsQueueController::class, 'getPendingSms']);
        Route::put('/update/{receiptId}', [SmsQueueController::class, 'updateStatus']);
    });
});