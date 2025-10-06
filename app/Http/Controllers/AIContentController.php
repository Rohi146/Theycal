<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AIContentController extends Controller
{
    public function index()
    {
        return view('aicontent.index');
        // ✅ Correct view path
    }
}
