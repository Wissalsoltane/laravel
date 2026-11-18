<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('q');
        $mode = $request->input('mode', 'vuln');
        
        return view('search', compact('query', 'mode'));
    }
}