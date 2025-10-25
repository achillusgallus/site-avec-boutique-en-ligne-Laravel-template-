<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('front.index');
}) -> name('front.index');

Route::get('/shop', function(){
    return view('front.shop');
}) -> name('front.shop');


Route::get('/apropos', function(){
    return view('apropos');
}) -> name('front.about');


Route::get('/contact', function(){
    return view('contact');
}) -> name('front.contact');

Route::get('/services', function(){
    return view('services');
}) -> name('front.services');

Route::get('/blog', function(){
    return view('blog');
}) -> name('front.blog');


