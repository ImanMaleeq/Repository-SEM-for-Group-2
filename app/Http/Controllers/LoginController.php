<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\PublicUser;
use App\Models\MCMC;
use App\Models\Agency;

class LoginController extends Controller
{
    //1.Login authentication
    public function authenticate(Request $request)
    {
        // Validate input
        $validatedData = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required'
        ]);

        // Look up user with correct role
        $user = User::where('Email', $request->email)
            ->where('Role', $request->role)
            ->first();

        // Check if user exists and password is correct (plaintext version for now)
        if ($user && $request->password === $user->Password) {
            Auth::login($user); // Log the user in
            $request->session()->regenerate();

            // Store basic session data
            session([
                'user_id' => $user->UserID,
                'user_role' => $user->Role,
                'user_name' => $user->Name,
                'login_at' => now()
            ]);

            // ✅ FIRST TIME LOGIN redirect for AGENCY
            if ($user->Role === 'agency' && is_null($user->Login_At)) {
                return redirect()->route('first.time.password')->with('user_id', $user->UserID);
            }

            // Optional: Save login time to DB (do this only AFTER first time password change)
            $user->Login_At = now();
            $user->save();

            // Store role-specific profile ID
            switch ($user->Role) {
                case 'publicuser':
                    $public = PublicUser::where('UserID', $user->UserID)->first();
                    session(['profile_id' => $public?->PublicID]);
                    session()->save();
                    return redirect()->route('display.home')->with('success', 'Welcome, Public User!');

                case 'mcmc':
                    $mcmc = MCMC::where('UserID', $user->UserID)->first();
                    session(['profile_id' => $mcmc?->McmcID]);
                    session()->save();
                    return redirect()->route('display.home')->with('success', 'Welcome, MCMC Staff!');

                case 'agency':
                    $agency = Agency::where('UserID', $user->UserID)->first();
                    session(['profile_id' => $agency?->AgencyID]);
                    session()->save();
                    return redirect()->route('display.home')->with('success', 'Welcome, Agency!');

                default:
                    return back()->with('error', 'Role not recognized.');
            }
        }

        return back()->with('error', 'Invalid email, password, or role.');
    }

    //2..First Time Login Change Password for Agency
    public function showFirstTimePasswordForm()
    {
        $user = Auth::user();

        if (!$user || $user->Role !== 'agency' || $user->Login_At !== null) {
            return redirect()->route('display.home');
        }

        return view('ManageUserUI.FirstTimeLoginAgency', ['userID' => $user->UserID]);
    }

    public function saveFirstTimePassword(Request $request)
    {
        $request->validate([
            'new_password' => 'required|confirmed',
        ]);

        $user = Auth::user();
        $user->Password = $request->new_password; 
        $user->Login_At = now();
        $user->save();

        return redirect()->route('display.home')->with('success', 'Password updated successfully.');
    }

    //3.Display Home
    public function displayHome()
    {
    $user = Auth::user();
    $role = session('user_role');

    return view('SharedUI.HomepageUI', compact('user', 'role'));
    }

    //4.Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return view('ManageUserUI.Logout'); 
    }

    //5. Display the forgot password link request form
    public function showLinkRequestForm()
    {
        return view('ManageUserUI.ForgotPassword');
    }

    //6. Handle the forgot password form submission
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);
        
        $user = User::where('Email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'We cannot find a user with that email address.']);
        }

        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->Email],
            [
                'email' => $user->Email,
                'token' => Hash::make($token), 
                'created_at' => now()
            ]
        );

        $resetLink = url('/reset-password/' . $token . '?email=' . urlencode($user->Email));
        \Log::info("Password Reset Link for {$user->Email}: " . $resetLink);

        Mail::raw("
        Hello,
        We received a request to reset the password for your MySebenarnya account. Click the link below to reset your password:" . $resetLink . "  
        This link will expire in 60 minutes. If you did not request a password reset, please ignore this email. Your password will remain unchanged.
        Regards, MySebenarnya Team", 
        function($message) use ($user) {$message->to($user->Email)->subject('Reset Your MySebenarnya Password');
        });

        return back()->with('status', 'We have emailed your password reset link! Please check your inbox.');
    }
} 