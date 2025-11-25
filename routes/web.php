<?php

use Illuminate\Support\Facades\Route;
use VertexCore\BarcodeCsvLabels\Http\Controllers\LabelController;

Route::group(['middleware' => ['web'], 'prefix' => 'labels'], function () {
    Route::get('/upload', [LabelController::class, 'showUploadForm'])->name('barcodecsvlabels.upload.form');
    Route::post('/upload', [LabelController::class, 'handleUpload'])->name('barcodecsvlabels.upload.handle');
});
