<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomFieldController;
use App\Http\Controllers\ContactMergeController;

// Route::get('/', function () {
//     // return view('welcome');
// });

Route::get('/', fn() => redirect()->route('contacts.index'));

Route::resource('contacts', ContactController::class);
Route::get('/contacts-list', [ContactController::class, 'list'])->name('contacts.list');

Route::get('/contact-merge-options', [ContactController::class, 'mergeOptions'])->name('contacts.merge.options');
Route::resource('contacts', ContactController::class)
    ->except(['show']);

Route::get('contacts-filter', [ContactController::class, 'filter'])->name('contacts.filter');
Route::post('/contacts/merge', [ContactMergeController::class, 'merge'])->name('contacts.merge');

Route::get('/custom-fields', [CustomFieldController::class, 'index'])
    ->name('custom-fields.index');

Route::post('/custom-fields', [CustomFieldController::class, 'store'])
    ->name('custom-fields.store');

Route::delete('/custom-fields/{id}', [CustomFieldController::class, 'destroy'])
    ->name('custom-fields.destroy');
