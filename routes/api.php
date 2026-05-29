

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeedbackController;

Route::apiResource('feedback', FeedbackController::class);
