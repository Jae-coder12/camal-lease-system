<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\{Auth, DB};

class AdminSettingsController extends Controller
{
    public function edit()
    {
        return view('admin.settings', [
            'user' => auth()->user(),
            'contactSettings' => DB::table('market_contact_settings')->where('id', 1)->first(),
            'inquiries' => DB::table('contact_inquiries')->latest()->limit(50)->get(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
        ]);

        $before = $user->only(['name', 'email']);
        $user->fill(['name' => $data['name'], 'email' => $data['email']]);
        if (!empty($data['password'])) {
            $user->password = $data['password'];
            $user->setRememberToken(\Illuminate\Support\Str::random(60));
        }
        $user->save();
        if (!empty($data['password'])) {
            Auth::logoutOtherDevices($data['password']);
            $request->session()->regenerate();
        }

        DB::table('activity_logs')->insert([
            'user_id' => $user->id,
            'action' => 'admin.account_settings_updated',
            'subject_type' => $user::class,
            'subject_id' => $user->id,
            'details' => json_encode(['before' => $before, 'after' => $user->only(['name', 'email']), 'password_changed' => !empty($data['password'])]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Administrator account settings updated.');
    }

    public function updateContact(Request $request)
    {
        $data = $request->validate([
            'office_name' => ['nullable', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'hours' => ['nullable', 'string', 'max:150'],
        ]);

        DB::table('market_contact_settings')->updateOrInsert(
            ['id' => 1],
            $data + ['created_at' => now(), 'updated_at' => now()],
        );

        return back()->with('success', 'Market office contact information updated.');
    }
}
