<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdmissionController extends Controller
{
    /**
     * Show the multi-step admission form.
     */
    public function showForm()
    {
        return view('admission.multi-step-form');
    }

    /**
     * Handle form validation for each step and final submission.
     */
    public function postForm(Request $request)
    {
        // Get the current step from the request
        $step = $request->input('step');

        switch ($step) {
            case '1':
                $rules = [
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|unique:students,email',
                    'phone' => [
                        'required',
                        'string',
                        'regex:/^03[0-4][0-9]{8}$/',
                        'size:11'
                    ],
                ];
                $messages = [
                    'phone.regex' => 'The phone number must be a valid Pakistani number starting with 03 followed by a digit from 0-4 and exactly 9 more digits (e.g., 03001234567).',
                    'phone.size' => 'The phone number must be exactly 11 digits.'
                ];
                break;
            case '2':
                $rules = [
                    'previous_degree' => 'required|string|max:255',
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

        // Store form data in session for steps 1 and 2
        if (in_array($step, ['1', '2'])) {
            $data = $request->except(['_token', 'step', 'cnic', 'degree']);
            Log::info('Storing session data for step ' . $step, $data);
            Session::put('admission', array_merge(Session::get('admission', []), $data));
            return response()->json(['success' => true, 'nextStep' => (int)$step + 1]);
        }

        // Handle final submission for step 3
        if ($step === '3') {
            return $this->submitApplication($request);
        }

        return response()->json(['success' => false, 'errors' => ['step' => ['Invalid step.']]], 422);
    }

    /**
     * Handle the final submission of the application.
     */
    private function submitApplication(Request $request)
    {
        try {
            // Verify storage disk
            if (!Storage::disk('public')->getDriver()) {
                throw new \Exception('Public disk is not properly configured.');
            }

            // Store uploaded files
            $cnicPath = $request->file('cnic')->store('uploads/cnic', 'public');
            $degreePath = $request->file('degree')->store('uploads/degree', 'public');
            $profile_pic = $request->file('photo')->store('uploads/photo', 'public');

            // Get session data
            $data = Session::get('admission', []);
            Log::info('Session data for submission', $data);

            // Validate session data before saving
            if (empty($data['name']) || empty($data['email']) || empty($data['phone']) || empty($data['previous_degree'])) {
                return response()->json([
                    'success' => false,
                    'errors' => ['session' => ['Incomplete form data. Please start over.']]
                ], 422);
            }


            // Save to database
            $student = Student::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'previous_degree' => $data['previous_degree'],
                'cnic_path' => $cnicPath,
                'degree_path' => $degreePath,
                'profile_pic' => $profile_pic,
                'user_id' => Auth::id(), // Nullable for unauthenticated users
            ]);
//             if ($request->hasFile('profile_pic')) {
//     $file = $request->file('profile_pic');
//     $path = $file->store('profile_pics', 'public'); // storage/app/public/profile_pics
//     $student->profile_pic = $path;
// }


            // Clear session data
            Session::forget('admission');

            return response()->json(['success' => true, 'redirect' => route('status')]);
        } catch (\Exception $e) {
            Log::error('Submission error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'errors' => ['cnic' => ['File upload or database save failed: ' . $e->getMessage()]]
            ], 500);
        }
    }

    /**
     * Show the status check page.
     */
    public function checkStatus()
    {
        return view('admission.status');
    }

    /**
     * Handle status check submission.
     */
    public function postCheckStatus(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // Remove user_id check for public access
        $student = Student::where('email', $request->email)->first();

        if ($student) {
            return view('admission.status-result', compact('student'));
        } else {
            return back()->with('error', 'No record found for this email.');
        }
    }
}
