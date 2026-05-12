<?php

// ══════════════════════════════════════════════════════════
// Tambahkan route berikut ke dalam group admin di web.php
// (biasanya di dalam: Route::prefix('admin')->middleware(['auth','admin'])->group(...))
// ══════════════════════════════════════════════════════════

// ── MCU Template ──
Route::prefix('mcu-template')->name('admin.mcu-template.')->group(function () {
    Route::get('/',                                'McuTemplateController@index')       ->name('index');
    Route::post('/',                               'McuTemplateController@store')       ->name('store');
    Route::put('/{mcuTemplate}',                   'McuTemplateController@update')      ->name('update');
    Route::delete('/{mcuTemplate}',                'McuTemplateController@destroy')     ->name('destroy');
    Route::patch('/{mcuTemplate}/toggle',          'McuTemplateController@toggleStatus')->name('toggle');
    Route::get('/{mcuTemplate}/download',          'McuTemplateController@download')    ->name('download');
    Route::get('/{mcuTemplate}/preview',           'McuTemplateController@preview')     ->name('preview');
});
