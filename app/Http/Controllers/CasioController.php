<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CasioController extends Controller
{
    public function index()
    {
        return view('test.casio');
    }

    public function calculate(Request $request)
    {
        $n1 = intval($request->input('n1'));
        $n2 = intval($request->input('n2'));
        $result = " $n1 + $n2 = " . ($n1 + $n2);
        return view('test.casio', ["result" => $result]);
        //return view('test.casio', compact('result'));
    }
}
