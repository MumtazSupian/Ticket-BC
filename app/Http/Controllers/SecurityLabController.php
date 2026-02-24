<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SecurityLabController extends Controller
{
    public function vulnerableSearch(Request $request)
    {
        $query = $request->input('q', '');
        $sanitizedQuery = strip_tags($query);

        return view('security-lab.vulnerable-search', [
            'query' => $query,
            'sanitizedQuery' => $sanitizedQuery
        ]);
    }
}
