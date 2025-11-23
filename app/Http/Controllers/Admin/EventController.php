<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('event_datetime', 'desc')->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description'       => 'nullable|string',
            'event_datetime'    => 'nullable|date',
            'location'          => 'nullable|string|max:255',
            'is_paid'           => 'nullable|boolean',
            'fee'               => 'nullable|numeric|min:0',
            'registration_link' => 'nullable|url',
            'status'            => 'required|in:upcoming,completed,cancelled',
        ]);

        $data = $request->all();
        $data['is_paid'] = $request->has('is_paid');

        Event::create($data);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event created successfully.');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description'       => 'nullable|string',
            'event_datetime'    => 'nullable|date',
            'location'          => 'nullable|string|max:255',
            'is_paid'           => 'nullable|boolean',
            'fee'               => 'nullable|numeric|min:0',
            'registration_link' => 'nullable|url',
            'status'            => 'required|in:upcoming,completed,cancelled',
        ]);

        $data = $request->all();
        $data['is_paid'] = $request->has('is_paid');

        $event->update($data);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event deleted successfully.');
    }
}
