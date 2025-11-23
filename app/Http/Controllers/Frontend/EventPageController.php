<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;

class EventPageController extends Controller
{
    public function index()
    {
        // Upcoming events (status = upcoming)
        $upcomingEvents = Event::where('status', 'upcoming')
            ->orderBy('event_datetime', 'asc')
            ->get();

        // Past events (completed / cancelled)
        $pastEvents = Event::whereIn('status', ['completed', 'cancelled'])
            ->orderBy('event_datetime', 'desc')
            ->get();

        return view('frontend.events', compact('upcomingEvents', 'pastEvents'));
    }
}
