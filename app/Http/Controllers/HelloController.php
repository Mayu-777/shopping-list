<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloController extends Controller
{
    public function name(){
        $name = 'May';
        return view('hello', ['name' => $name]);
    }
}
