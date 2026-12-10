<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $input = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $loginInput = trim($input['email']);
        $password = $input['password'];

        // Determine if logging in by email, username or phone
        $credentials = ['email' => $loginInput, 'password' => $password];

        if (! filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $cleanPhone = preg_replace('/[^0-9]/', '', $loginInput);

            // Find member by phone
            $member = \App\Models\Member::where('phone', $loginInput)
                ->orWhere('phone', $cleanPhone)
                ->orWhere('phone', 'like', "%{$cleanPhone}%")
                ->first();

            if ($member) {
                $user = $member->user ?: \App\Models\User::where('member_id', $member->id)->first();
                if (! $user) {
                    $email = !empty($member->email) ? $member->email : ('member_' . $member->id . '@mess.local');
                    $user = \App\Models\User::firstOrCreate(
                        ['email' => $email],
                        [
                            'name' => $member->name,
                            'password' => \Illuminate\Support\Facades\Hash::make($password),
                            'role' => \App\Models\User::ROLE_MEMBER,
                            'mess_id' => $member->mess_id,
                            'member_id' => $member->id,
                        ]
                    );
                    $member->update(['user_id' => $user->id]);
                }
                $credentials = ['email' => $user->email, 'password' => $password];
            } else {
                // Try finding user by name or username
                $user = \App\Models\User::where('email', $loginInput)->orWhere('name', $loginInput)->first();
                if ($user) {
                    $credentials = ['email' => $user->email, 'password' => $password];
                }
            }
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user && $user->isSuperAdmin()) {
                return redirect()->intended(route('superadmin.dashboard'))->with('success', 'Super Admin হিসেবে স্বাগতম!');
            }

            if ($user && $user->isWriter()) {
                return redirect()->route('writer.dashboard')->with('success', 'Writer Portal-এ স্বাগতম!');
            }

            if ($user && $user->isBkashAgent()) {
                return redirect()->route('bkash-agent.dashboard')->with('success', 'বিকাশ এজেন্ট পোর্টালে স্বাগতম!');
            }

            if ($user?->mess && $user->mess->status !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $inactiveMsg = $user->mess->inactive_message
                    ?: 'এই Mess বর্তমানে inactive। Super Admin activate করলে আবার login করতে পারবেন।';

                return back()->withErrors([
                    'email' => $inactiveMsg,
                ])->with('error', $inactiveMsg)->onlyInput('email');
            }

            // Member specific redirection
            if ($user->isMember()) {
                return redirect()->intended(route('member.my_meals'))->with('success', 'স্বাগতম, ' . $user->name . '! আপনার মিল পোর্টালে লগইন হয়েছে।');
            }

            $redirect = redirect()->intended(route('dashboard'))->with('success', 'সফলভাবে লগইন হয়েছে। স্বাগতম!');

            $popupMessage = $user?->mess?->login_popup_message
                ?: $user?->mess?->impersonation_popup_message;

            if ($popupMessage) {
                $redirect->with('login_popup', [
                    'mess_name' => $user->mess->name,
                    'manager_name' => $user->name,
                    'message' => $popupMessage,
                    'duration' => (int) ($user->mess->login_popup_duration ?: 6),
                    'animation' => $user->mess->login_popup_animation ?: 'zoom',
                ]);
            }

            return $redirect;
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->with('error', 'ইমেইল বা পাসওয়ার্ড সঠিক নয়।')->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('info', 'সফলভাবে লগআউট হয়েছেন।');
    }
}

