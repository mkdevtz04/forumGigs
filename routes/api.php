<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Client\PaymentController;

/*
| PalmPesa webhook — called asynchronously after every payment.
| Must return HTTP 200 within 10 seconds (PalmPesa requirement).
| CSRF-free because it lives in the api middleware group.
*/
Route::post('/callbacks/palmpesa', [PaymentController::class, 'callback'])
    ->name('callbacks.palmpesa');
