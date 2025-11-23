<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;

class TestimonialPageController extends Controller
{
    public function index()
    {
        // Only published testimonials, ordered by display_order then latest
        $testimonials = Testimonial::where('is_published', true)
            ->orderBy('display_order')
            ->orderBy('id', 'desc')
            ->get();

        return view('frontend.testimonials', compact('testimonials'));
    }
}
