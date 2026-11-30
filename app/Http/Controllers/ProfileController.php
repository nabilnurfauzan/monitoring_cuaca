<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        try {
            $validated = $request->validate([
                'name'     => 'required|string|max:100',
                'email'    => 'required|email|max:150|unique:users,email,' . $user->id,
                'phone'    => 'nullable|string|max:20',
                'location' => 'nullable|string|max:100',
                'bio'      => 'nullable|string|max:500',
                'avatar'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors'  => $e->errors(),
            ], 422);
        }

        // Kalau ada file foto baru diupload
        if ($request->hasFile('avatar')) {
            // Hapus foto lama kalau ada, biar tidak numpuk
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path;
        } else {
            // Kalau tidak ada foto baru, jangan sentuh kolom avatar
            unset($validated['avatar']);
        }

        $user->update($validated);

        return response()->json([
            'success'    => true,
            'message'    => 'Profil berhasil diperbarui.',
            'user'       => $user,
            'avatar_url' => $user->avatar ? Storage::url($user->avatar) : null,
        ]);
    }
}