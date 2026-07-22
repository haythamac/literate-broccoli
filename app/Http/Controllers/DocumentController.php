<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        dd('hello');
    }

    public function store(Request $request)
    {
        dd($request);
    }
}
