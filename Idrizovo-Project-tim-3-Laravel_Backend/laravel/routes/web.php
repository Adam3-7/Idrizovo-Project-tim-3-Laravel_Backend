<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::view('/za-nas', 'za_nas')->name('za_nas');
Route::view('/novosti', 'novosti')->name('novosti');
Route::view('/racni-izrabotki', 'racni_izrabotki')->name('racni_izrabotki');
Route::view('/racni-izrabotki-kategorija', 'racni_izrabotki_kat01')->name('racni_izrabotki_kat01');
Route::view('/kontakt', 'kontakt')->name('kontakt');
Route::view('/kosarka', 'kosarka')->name('kosarka');
Route::view('/admin', 'admin')->name('admin');
