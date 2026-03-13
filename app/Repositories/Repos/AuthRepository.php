<?php

namespace App\Repositories\Repos;

use App\Models\User;
use App\Repositories\Interfaces\AuthRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthRepository implements AuthRepositoryInterface
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Role-based redirect
            switch ($user->role->name) {
                case 'Admin':
                case 'Employer':
                case 'Recruiter':
                    return '/admin/dashboard';
                default:
                    return '/jobseeker/jobs/lists';
            }
        }

        return false;
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return true;
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'role_id' => 'required|exists:roles,id'
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id' => $data['role_id']
        ]);

        // Auto login
        Auth::login($user);
        $request->session()->regenerate();

        // Role-based redirect
        switch ($user->role->name) {
            case 'Admin':
            case 'Employer':
            case 'Recruiter':
                return '/admin/dashboard';
            default:
                return '/jobseeker/jobs/lists';
        }
    }
}
