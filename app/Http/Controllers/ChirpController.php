<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ChirpController extends Controller
{
    public function index(): View
    {
        $chirps = [
            ['message' => 'First post on Chirper!'],
            ['message' => 'Building with Laravel Blade templates']
        ];

        return view('chirps.index', [
            'chirps' => $chirps,
        ]);
    }
}
