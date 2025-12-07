<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Training;

class TrainingPageController extends Controller
{
    public function index()
    {
        // Published corporate trainings
        $corporateTrainings = Training::where('status', 'published')
            ->where('type', 'corporate')
            ->orderBy('start_date')
            ->get();

        // Published public trainings
        $publicTrainings = Training::where('status', 'published')
            ->where('type', 'public')
            ->orderBy('start_date')
            ->get();

        return view('frontend.training', compact('corporateTrainings', 'publicTrainings'));
    }
    public function show($id)
    {
        $training = Training::findOrFail($id);

        return view('frontend.training-details', compact('training'));
    }
}
