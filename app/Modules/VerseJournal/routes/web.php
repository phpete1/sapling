<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\VerseJournal\Http\Controllers\CreateVerseController;
use Modules\VerseJournal\Http\Controllers\DestroyVerseController;
use Modules\VerseJournal\Http\Controllers\EditVerseController;
use Modules\VerseJournal\Http\Controllers\IndexVerseController;
use Modules\VerseJournal\Http\Controllers\ShowVerseController;
use Modules\VerseJournal\Http\Controllers\StoreVerseController;
use Modules\VerseJournal\Http\Controllers\UpdateVerseController;

Route::middleware('web')->prefix('verses')->name('verses.')->group(function (): void {
    Route::get('/', IndexVerseController::class)->name('index');
    Route::get('/create', CreateVerseController::class)->name('create');
    Route::post('/', StoreVerseController::class)->name('store');
    Route::get('/{id}', ShowVerseController::class)->whereNumber('id')->name('show');
    Route::get('/{id}/edit', EditVerseController::class)->whereNumber('id')->name('edit');
    Route::put('/{id}', UpdateVerseController::class)->whereNumber('id')->name('update');
    Route::delete('/{id}', DestroyVerseController::class)->whereNumber('id')->name('destroy');
});
