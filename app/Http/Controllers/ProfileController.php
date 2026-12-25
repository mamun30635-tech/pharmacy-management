<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return response()->view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if (Schema::hasColumn('users', 'username')) {
            $rules['username'] = ['required', 'string', 'alpha_dash', 'max:60', Rule::unique('users', 'username')->ignore($user->id)];
        }

        $validated = $request->validate($rules, [
            'username.alpha_dash' => 'ইউজারনেমে শুধু অক্ষর, সংখ্যা, ড্যাশ বা আন্ডারস্কোর ব্যবহার করুন।',
            'password.confirmed' => 'নতুন পাসওয়ার্ড ও কনফার্ম পাসওয়ার্ড মেলেনি।',
            'password.min' => 'নতুন পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।',
        ]);

        $user->name = trim($validated['name']);
        $user->email = trim($validated['email']);

        if (Schema::hasColumn('users', 'username') && isset($validated['username'])) {
            $user->username = trim($validated['username']);
        }

        if (!empty($validated['password'])) {
            if (empty($validated['current_password']) || !Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'বর্তমান পাসওয়ার্ড সঠিক নয়।'])->withInput();
            }
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('status', 'ইউজারনেম এবং/অথবা পাসওয়ার্ড সফলভাবে আপডেট হয়েছে।');
    }
}
