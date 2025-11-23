<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Student;

class StudentPanelController extends Controller
{
    public function index()
    {
        // Latest active students, paginated
        $students = Student::where('status', 'active')
            ->orderBy('id', 'desc')
            ->paginate(9);

        return view('frontend.student-panel', compact('students'));
    }
}
