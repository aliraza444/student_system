<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;

class AdminAuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin')->except(['showLoginForm', 'login']);
    }

    public function showLoginForm()
    {
        return view('login'); // Using generic login view
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Try admin login
        if (Auth::guard('admin')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.index'))->with('success', 'Logged in as Admin.');
        }

        // Try student login
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('status'))->with('success', 'Logged in as Student.');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::check()) {
            Auth::logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }

    public function index(Request $request)
    {
        $filter = $request->get('status'); // e.g., "approved", "rejected", "pending"

        if ($filter) {
            $students = Student::with('user')->where('status', $filter)->get();
        } else {
            $students = Student::with('user')->get();
        }

        $total = Student::count();
        $pending = Student::where('status', 'pending')->count();
        $approved = Student::where('status', 'approved')->count();
        $rejected = Student::where('status', 'rejected')->count();

        return view('admin.index', compact('students', 'total', 'pending', 'approved', 'rejected'));
    }

    public function edit($id)
    {
        $student = Student::with('user')->findOrFail($id);
        return view('admin.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $student->update($validated);

        return redirect()->route('admin.index')->with('success', 'Status updated.');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('admin.index')->with('success', 'Student removed.');
    }
}
