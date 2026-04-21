<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    public function index()
    {
        return view('form');
    }

    public function register(Request $request) {

        return view('resume', [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'nationality' => $request->nationality,
            'language' => $request->language,
            'bio' => $request->bio,
        ]);
    }
}
