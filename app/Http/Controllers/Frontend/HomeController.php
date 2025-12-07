<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Training;

class HomeController extends Controller
{
    public function index()
    {
        $corporateTrainings = Training::where('status', 'published')
            ->where('type', 'corporate')
            ->orderBy('start_date')
            ->get();

        $publicTrainings = Training::where('status', 'published')
            ->where('type', 'public')
            ->orderBy('start_date')
            ->get();

        return view('frontend.home', [
            'corporateTrainings' => $corporateTrainings,
            'publicTrainings' => $publicTrainings,
        ]);
    }
}
