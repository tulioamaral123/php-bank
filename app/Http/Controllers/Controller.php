<?php

namespace App\Http\Controllers;

use App\Http\Requests\Request;

abstract class Controller
{
    public function index(){
        return view('login');
    }

    public function login (Request $request){
        

    }
}
