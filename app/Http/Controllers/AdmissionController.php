<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdmissionController extends Controller
{
    public function showForm()
    {
        return view('admission.multi-step-form');
    }

    public function postForm(Request $request)
    {
        $step = $request->input('step');

        switch ($step) {
            case '1':
                $rules = [
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users,email',
                    'phone' => [
                        'required',
                        'string',
                        'regex:/^03[0-4][0-9]{8}$/',
                        'size:11'
                    ],
                    'password' => 'required|string|min:8',
                ];
                $messages = [
                    'phone.regex' => 'The phone number must be a valid Pakistani number (e.g., 03001234567).',
                    'phone.size' => 'The phone number must be exactly 11 digits.'
                ];
                break;
            case '2':
                $rules = [
                    'previous_degree' => 'required|string|max:255',
                    'institution' => 'nullable|string|max:255',
                    'graduation_year' => 'nullable|integer|min:1980|max:2030',
                ];
                $messages = [];
                break;
            case '3':
                $rules = [
                    'cnic' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
                    'degree' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
                    'photo' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
                ];
                $messages = [];
                break;
            default:
                return response()->json(['success' => false, 'errors' => ['step' => ['Invalid step.']]], 422);
        }

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        if (in_array($step, ['1', '2'])) {
            $data = $request->except(['_token', 'step', 'cnic', 'degree', 'photo']);
            Log::info('Storing session data for step ' . $step, $data);
            Session::put('admission', array_merge(Session::get('admission', []), $data));
            return response()->json(['success' => true, 'nextStep' => (int)$step + 1]);
        }

        if ($step === '3') {
            return $this->submitApplication($request);
        }

        return response()->json(['success' => false, 'errors' => ['step' => ['Invalid step.']]], 422);
    }

    private function submitApplication(Request $request)
    {
        try {
            if (!Storage::disk('public')->getDriver()) {
                throw new \Exception('Public disk is not properly configured.');
            }

            $cnicPath = $request->file('cnic')->store('uploads/cnic', 'public');
            $degreePath = $request->file('degree')->store('uploads/degree', 'public');
            $profilePic = $request->file('photo')->store('uploads/photo', 'public');

            $data = Session::get('admission', []);
            Log::info('Session data for submission', $data);

            if (empty($data['name']) || empty($data['email']) || empty($data['phone']) || empty($data['previous_degree']) || empty($data['password'])) {
                return response()->json([
                    'success' => false,
                    'errors' => ['session' => ['Incomplete form data. Please start over.']]
                ], 422);
            }

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'phone' => $data['phone'],
            ]);

            $student = Student::create([
                'previous_degree' => $data['previous_degree'],
                'institution' => $data['institution'] ?? null,
                'graduation_year' => $data['graduation_year'] ?? null,
                'cnic_path' => $cnicPath,
                'degree_path' => $degreePath,
                'profile_pic' => $profilePic,
                'user_id' => $user->id,
                'status' => 'pending',
            ]);

            Session::forget('admission');

            Auth::login($user);
            return response()->json(['success' => true, 'redirect' => route('/')]); // Changed to home
        } catch (\Exception $e) {
            Log::error('Submission error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'errors' => ['cnic' => ['File upload or database save failed: ' . $e->getMessage()]]
            ], 500);
        }
    }

    public function showStatus()
    {
        $user = Auth::user();
        if (!$user || !$user->student) {
            return redirect()->route('login')->with('error', 'Please login to view your status.');
        }

        $student = $user->student;
        return view('admission.status-result', compact('student'));
    }

    public function editProfile()
    {
        $user = Auth::user();
        if (!$user || !$user->student) {
            return redirect()->route('login')->with('error', 'Please login to edit your profile.');
        }

        $student = $user->student;
        Session::put('admission', [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'previous_degree' => $student->previous_degree,
            'institution' => $student->institution,
            'graduation_year' => $student->graduation_year,
        ]);

        return view('admission.multi-step-form', compact('student'));
    }

    public function updateProfile(Request $request)
    {
        $step = $request->input('step');

        switch ($step) {
            case '1':
                $rules = [
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users,email,' . Auth::id(),
                    'phone' => [
                        'required',
                        'string',
                        'regex:/^03[0-4][0-9]{8}$/',
                        'size:11'
                    ],
                    'password' => 'nullable|string|min:8',
                ];
                $messages = [
                    'phone.regex' => 'The phone number must be a valid Pakistani number (e.g., 03001234567).',
                    'phone.size' => 'The phone number must be exactly 11 digits.'
                ];
                break;
            case '2':
                $rules = [
                    'previous_degree' => 'required|string|max:255',
                    'institution' => 'nullable|string|max:255',
                    'graduation_year' => 'nullable|integer|min:1980|max:2030',
                ];
                $messages = [];
                break;
            case '3':
                $rules = [
                    'cnic' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                    'degree' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                    'photo' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                ];
                $messages = [];
                break;
            default:
                return response()->json(['success' => false, 'errors' => ['step' => ['Invalid step.']]], 422);
        }

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        if (in_array($step, ['1', '2'])) {
            $data = $request->except(['_token', 'step', 'cnic', 'degree', 'photo']);
            Log::info('Storing session data for step ' . $step, $data);
            Session::put('admission', array_merge(Session::get('admission', []), $data));
            return response()->json(['success' => true, 'nextStep' => (int)$step + 1]);
        }

        if ($step === '3') {
            $user = Auth::user();
            $student = $user->student;

            if (!$user || !$student) {
                return response()->json([
                    'success' => false,
                    'errors' => ['session' => ['User or student data not found.']]
                ], 422);
            }

            try {
                $data = Session::get('admission', []);

                $userData = [
                    'name' => $data['name'] ?? $user->name,
                    'email' => $data['email'] ?? $user->email,
                    'phone' => $data['phone'] ?? $user->phone,
                ];
                if (!empty($data['password'])) {
                    $userData['password'] = Hash::make($data['password']);
                }
                $user->update($userData);

                $studentData = [
                    'previous_degree' => $data['previous_degree'] ?? $student->previous_degree,
                    'institution' => $data['institution'] ?? $student->institution,
                    'graduation_year' => $data['graduation_year'] ?? $student->graduation_year,
                ];

                if ($request->hasFile('cnic')) {
                    if ($student->cnic_path) {
                        Storage::disk('public')->delete($student->cnic_path);
                    }
                    $studentData['cnic_path'] = $request->file('cnic')->store('uploads/cnic', 'public');
                }
                if ($request->hasFile('degree')) {
                    if ($student->degree_path) {
                        Storage::disk('public')->delete($student->degree_path);
                    }
                    $studentData['degree_path'] = $request->file('degree')->store('uploads/degree', 'public');
                }
                if ($request->hasFile('photo')) {
                    if ($student->profile_pic) {
                        Storage::disk('public')->delete($student->profile_pic);
                    }
                    $studentData['profile_pic'] = $request->file('photo')->store('uploads/photo', 'public');
                }

                $student->update($studentData);

                Session::forget('admission');

                return response()->json(['success' => true, 'redirect' => route('status')]);
            } catch (\Exception $e) {
                Log::error('Profile update error: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'errors' => ['general' => ['Failed to update profile: ' . $e->getMessage()]]
                ], 500);
            }
        }

        return response()->json(['success' => false, 'errors' => ['step' => ['Invalid step.']]], 422);
    }
}
