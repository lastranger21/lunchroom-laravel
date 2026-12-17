<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Menu;
use Illuminate\Support\Facades\Auth;


class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private function getMerchantProfile()
    {
        return Auth::user()->merchantProfile;
    }
    
    public function index()
    {
        $profile = $this->getMerchantProfile();
        if (!$profile) {
            return redirect()->route('merchant.profile.edit')
                ->with('error', 'Harap lengkapi profil katering terlebih dahulu sebelum mengelola menu.');
        }

        $menus = $profile->menus()->latest()->get();
        return view('merchant.menus.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!$this->getMerchantProfile()) {
            return redirect()->route('merchant.profile.edit')
                ->with('error', 'Harap lengkapi profil katering terlebih dahulu.');
        }

        return view('merchant.menus.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $profile = $this->getMerchantProfile();
        if (!$profile) {
            return redirect()->route('merchant.profile.edit');
        }

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'category'    => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'price'       => ['required', 'integer', 'min:1000'],
            'image'       => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $imagePath = $request->file('image')->store('menus', 'public');

        $profile->menus()->create([
            'name'        => $validated['name'],
            'category'    => $validated['category'],
            'description' => $validated['description'],
            'price'       => $validated['price'],
            'image'       => $imagePath,
        ]);

        return redirect()->route('merchant.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
       $profile = $this->getMerchantProfile();
        if (!$profile || $menu->merchant_id !== $profile->id) {
            abort(403, 'Anda tidak berhak mengedit menu ini.');
        }

        return view('merchant.menus.edit', compact('menu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        $profile = $this->getMerchantProfile();
        if (!$profile || $menu->merchant_id !== $profile->id) {
            abort(403, 'Anda tidak berhak mengubah menu ini.');
        }

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'category'    => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'price'       => ['required', 'integer', 'min:1000'],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($menu->image && Storage::disk('public')->exists($menu->image)) {
                Storage::disk('public')->delete($menu->image);
            }
            $validated['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($validated);

        return redirect()->route('merchant.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        $profile = $this->getMerchantProfile();
        if (!$profile || $menu->merchant_id !== $profile->id) {
            abort(403, 'Anda tidak berhak menghapus menu ini.');
        }

        if ($menu->image && Storage::disk('public')->exists($menu->image)) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()->route('merchant.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
