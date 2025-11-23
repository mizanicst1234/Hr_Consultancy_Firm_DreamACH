<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Training;

class ServicePageController extends Controller
{
    public function index()
    {
        // Only published corporate trainings
        $corporateTrainings = Training::where('status', 'published')
            ->where('type', 'corporate')
            ->orderBy('start_date')
            ->get();

        // Only published public trainings
        $publicTrainings = Training::where('status', 'published')
            ->where('type', 'public')
            ->orderBy('start_date')
            ->get();

        return view('frontend.services', compact('corporateTrainings', 'publicTrainings'));
    }
}
