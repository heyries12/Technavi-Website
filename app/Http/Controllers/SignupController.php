<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;
use App\Models\User;

class SignupController extends Controller
{
    private const STUDENT_COURSES = [
        'BS Computer Science',
        'BS Information Technology',
        'BS Information Systems',
        'BS Computer Engineering',
        'BS Electronics Engineering',
        'BS Cybersecurity',
        'BS Data Science',
        'Associate in Computer Technology',
        'Other Computing Program',
    ];

    private const YEAR_LEVELS = [
        '1st Year',
        '2nd Year',
        '3rd Year',
        '4th Year',
        '5th Year',
        'Graduate / Postgraduate',
    ];

    /**
     * Display Step 1: Name entry
     *
     * @return \Illuminate\View\View
     */
    public function showStep1()
    {
        return view('signup.step1');
    }

    /**
     * Process Step 1: Name entry
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function processStep1(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->route('signup.step1')
                ->withErrors($validator)
                ->withInput();
        }

        // Store name in session
        $request->session()->put('signup.name', $request->input('name'));

        return redirect()->route('signup.step2');
    }

    /**
     * Display Step 2: Role selection
     *
     * @return \Illuminate\View\View
     */
    public function showStep2()
    {
        return view('signup.step2');
    }

    /**
     * Process Step 2: Role selection
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function processStep2(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role' => 'required|in:student,professional',
        ]);

        if ($validator->fails()) {
            return redirect()->route('signup.step2')
                ->withErrors($validator)
                ->withInput();
        }

        // Store role in session
        $role = $request->input('role');
        $request->session()->put('signup.role', $role);

        // Route to appropriate step based on role
        if ($role === 'student') {
            return redirect()->route('signup.student.form');
        } else {
            return redirect()->route('signup.step4');
        }
    }

    /**
     * Display Student Registration Form
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showStudentForm()
    {
        // Ensure user selected student role
        if (session('signup.role') !== 'student') {
            return redirect()->route('signup.step2');
        }

        return view('signup.student-form', [
            'courses' => self::STUDENT_COURSES,
            'yearLevels' => self::YEAR_LEVELS,
        ]);
    }

    /**
     * Process Student Registration Form
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function processStudentForm(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'course' => ['required', Rule::in(self::STUDENT_COURSES)],
            'year_level' => ['required', Rule::in(self::YEAR_LEVELS)],
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ]);

        if ($validator->fails()) {
            return redirect()->route('signup.student.form')
                ->withErrors($validator)
                ->withInput();
        }

        // Create the user
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'role' => 'user',
            'bio' => $request->input('course').' - '.$request->input('year_level'),
        ]);

        // Log the user in
        Auth::login($user);

        // Rotate the session identifier after authentication while keeping wizard state.
        $request->session()->migrate(true);
        $request->session()->forget('signup');

        return redirect()->route('signup.success');
    }

    /**
     * Display Step 3: Student path (name entry)
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showStep3()
    {
        // Ensure user selected student role
        if (session('signup.role') !== 'student') {
            return redirect()->route('signup.step2');
        }

        return view('signup.step3');
    }

    /**
     * Process Step 3: Student path (name entry)
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function processStep3(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->route('signup.step3')
                ->withErrors($validator)
                ->withInput();
        }

        // Store student name in session
        $request->session()->put('signup.student_name', $request->input('student_name'));

        return redirect()->route('signup.step5');
    }

    /**
     * Display Step 4: IT Professional path (name + password)
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showStep4()
    {
        // Ensure user selected professional role
        if (session('signup.role') !== 'professional') {
            return redirect()->route('signup.step2');
        }

        return view('signup.step4');
    }

    /**
     * Process Step 4: IT Professional path (name + password)
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function processStep4(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'professional_name' => ['required', 'string', 'max:255'],
            'professional_email' => ['required', 'email', 'unique:users,email'],
            'professional_password' => ['required', PasswordRule::defaults()],
        ]);

        if ($validator->fails()) {
            return redirect()->route('signup.step4')
                ->withErrors($validator)
                ->withInput();
        }

        // Store professional data in session
        $request->session()->put('signup.professional_name', $request->input('professional_name'));
        $request->session()->put('signup.professional_email', $request->input('professional_email'));
        $request->session()->put('signup.professional_password', $request->input('professional_password'));

        return redirect()->route('signup.step5');
    }

    /**
     * Display Step 5: Additional info (password + degree)
     *
     * @return \Illuminate\View\View
     */
    public function showStep5()
    {
        if (session('signup.role') !== 'professional' ||
            ! session()->has([
                'signup.professional_name',
                'signup.professional_email',
                'signup.professional_password',
            ])) {
            return redirect()->route('signup.step2')
                ->with('auth_notice', 'Please choose your account type before continuing.');
        }

        return view('signup.step5');
    }

    /**
     * Process Step 5: Additional info (password + degree)
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function processStep5(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => ['required', 'string', 'min:8'],
            'degree' => 'required|string|max:255',
            'certification_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->route('signup.step5')
                ->withErrors($validator)
                ->withInput();
        }

        // Get professional data from session
        $professionalName = session('signup.professional_name');
        $professionalEmail = session('signup.professional_email');
        $professionalPassword = session('signup.professional_password');

        // Verify password confirmation matches
        if ($request->input('password') !== $professionalPassword) {
            return redirect()->route('signup.step5')
                ->withErrors(['password' => 'Password confirmation does not match.'])
                ->withInput();
        }

        // Handle certification file upload
        $certificationPath = null;
        if ($request->hasFile('certification_file')) {
            $file = $request->file('certification_file');
            $certificationPath = $file->store('certifications', 'public');
        }

        // Create the user
        $user = User::create([
            'name' => $professionalName,
            'email' => $professionalEmail,
            'password' => Hash::make($professionalPassword),
            'role' => 'professional',
            'bio' => $request->input('degree'),
            'certification_path' => $certificationPath,
        ]);

        // Log the user in
        Auth::login($user);

        // Prevent session fixation without invalidating the current CSRF token.
        $request->session()->migrate(true);

        // Clear signup session data
        $request->session()->forget('signup');

        return redirect()->route('signup.success');
    }

    /**
     * Display Step 6: Success/verification page
     *
     * @return \Illuminate\View\View
     */
    public function showSuccess()
    {
        // Get all signup data from session
        $signupData = [
            'name' => session('signup.name'),
            'role' => session('signup.role'),
            'student_name' => session('signup.student_name'),
            'professional_name' => session('signup.professional_name'),
            'professional_password' => session('signup.professional_password'),
            'password' => session('signup.password'),
            'degree' => session('signup.degree'),
        ];

        // Here you would typically save the user to database
        // For now, we'll just clear the session after showing success

        return view('signup.success', compact('signupData'));
    }

    /**
     * Clear signup session data
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function clearSession(Request $request)
    {
        // Clear all signup session data
        $request->session()->forget('signup');

        return redirect()->route('home');
    }
}
