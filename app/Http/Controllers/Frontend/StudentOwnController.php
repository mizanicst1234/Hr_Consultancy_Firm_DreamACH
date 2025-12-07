<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StudentOwnController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('frontend.student.login');
    }

    // Handle login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('student')->attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->route('frontend.student.profile.index')
                             ->with('success', 'Logged in successfully.');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('frontend.student.login')
                         ->with('success', 'Logged out successfully.');
    }

    // Show own profile
    public function index()
    {
        $student = Auth::guard('student')->user();
        if (!$student) {
            return redirect()->route('frontend.student.login')
                             ->with('info', 'Please login first.');
        }

        return view('frontend.student.profile.index', compact('student'));
    }

    // Show form to create profile
    public function create()
    {
        return view('frontend.student.profile.create');
    }

    // Store profile
    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:students,email',
            'phone'      => 'nullable|string|max:50',
            'university' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'semester'   => 'nullable|string|max:100',
            'city'       => 'nullable|string|max:100',
            'country'    => 'nullable|string|max:100',
            'address'    => 'nullable|string',
            'status'     => 'required|in:active,inactive,blocked',
            'password'   => 'required|string|min:6|confirmed',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $data = $request->only([
            'name','email','phone','university','department','semester',
            'city','country','address','status'
        ]);

        $data['password'] = Hash::make($request->password);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('students', 'public');
        }

        $student = Student::create($data);

        // Auto login after registration
        Auth::guard('student')->login($student);
        $request->session()->regenerate();

        return redirect()->route('frontend.student.profile.index')
                         ->with('success', 'Profile created and logged in successfully.');
    }

    // Edit profile
    public function edit()
    {
        $student = Auth::guard('student')->user();
        return view('frontend.student.profile.edit', compact('student'));
    }

    // Update profile
    public function update(Request $request)
    {
        $student = Auth::guard('student')->user();

        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:students,email,' . $student->id,
            'phone'      => 'nullable|string|max:50',
            'university' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'semester'   => 'nullable|string|max:100',
            'city'       => 'nullable|string|max:100',
            'country'    => 'nullable|string|max:100',
            'address'    => 'nullable|string',
            'status'     => 'required|in:active,inactive,blocked',
            'password'   => 'nullable|string|min:6|confirmed',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $data = $request->only([
            'name','email','phone','university','department','semester',
            'city','country','address','status'
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('image')) {
            if ($student->image) {
                Storage::disk('public')->delete($student->image);
            }
            $data['image'] = $request->file('image')->store('students', 'public');
        }

        $student->update($data);

        return redirect()->route('frontend.student.profile.index')
                         ->with('success', 'Profile updated successfully.');
    }

    // Delete profile
    public function destroy()
    {
        $student = Auth::guard('student')->user();

        if ($student->image) {
            Storage::disk('public')->delete($student->image);
        }

        $student->delete();

        Auth::guard('student')->logout();

        return redirect()->route('frontend.student.login')
                         ->with('success', 'Profile deleted successfully.');
    }
}
