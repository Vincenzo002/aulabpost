<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PublicController extends Controller implements HasMiddleware
{
    public static function middleware(){
        
     return[
        new Middleware('auth', except:['homepage']),
     ];   
    }


    public function homepage() {
    $articles= Article::orderBy('created_at', 'desc')->take(4)->get();
    return view('welcome', compact('articles'));
}
public function register() {
    return view('auth.register');
}

public function careers(){
 return view('careers');   
}





}
