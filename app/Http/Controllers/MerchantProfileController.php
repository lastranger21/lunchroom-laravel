<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MerchantProfile;
use Illuminate\Support\Facades\Auth;
class MerchantProfileController extends Controller
{
     public function edit()
    {
        $profile = Auth::user()->merchantProfile ?? new MerchantProfile();
        return view('merchant.profile', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'address'      => ['required', 'string'],
            'phone'        => ['required', 'string', 'max:20'],
            'description'  => ['nullable', 'string'],
        ]);

        MerchantProfile::updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return redirect()->route('merchant.profile.edit')
            ->with('success', 'Profil katering berhasil diperbarui.');
    }
}
