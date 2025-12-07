<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Training;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function index()
    {
        $trainings = Training::orderBy('id', 'desc')->paginate(10);
        return view('admin.trainings.index', compact('trainings'));
    }

    public function create()
    {
        return view('admin.trainings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'type'              => 'required|in:corporate,public',
            'short_description' => 'nullable|string',
            'description'       => 'nullable|string',
            'start_date'        => 'nullable|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
            'location'          => 'nullable|string|max:255',
            'capacity'          => 'nullable|integer|min:1',
            'fee'               => 'nullable|numeric|min:0',
            'is_online'         => 'nullable|boolean',
            'status'            => 'required|in:draft,published,archived',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // <-- image validation
        ]);

        $data = $request->all();
        $data['is_online'] = $request->has('is_online');

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('training', 'public');
        }

        Training::create($data);

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Training created successfully.');
    }

    public function edit(Training $training)
    {
        return view('admin.trainings.edit', compact('training'));
    }

    public function update(Request $request, Training $training)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'type'              => 'required|in:corporate,public',
            'short_description' => 'nullable|string',
            'description'       => 'nullable|string',
            'start_date'        => 'nullable|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
            'location'          => 'nullable|string|max:255',
            'capacity'          => 'nullable|integer|min:1',
            'fee'               => 'nullable|numeric|min:0',
            'is_online'         => 'nullable|boolean',
            'status'            => 'required|in:draft,published,archived',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // <-- image validation
        ]);

        $data = $request->all();
        $data['is_online'] = $request->has('is_online');

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($training->image && \Storage::disk('public')->exists($training->image)) {
                \Storage::disk('public')->delete($training->image);
            }

            $data['image'] = $request->file('image')->store('training', 'public');
        }

        $training->update($data);

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Training updated successfully.');
    }

    public function destroy(Training $training)
    {
        $training->delete();

        return redirect()
            ->route('admin.trainings.index')
            ->with('success', 'Training deleted successfully.');
    }
}
