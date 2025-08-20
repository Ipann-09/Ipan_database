<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }
    
    public function update(Request $request)
    {
        // Logic update profile
        return redirect()->route('profile.edit')->with('success', 'Profile berhasil diupdate');
    }
    
    public function destroy(Request $request)
    {
        // Logic delete profile
        return redirect('/');
    }
}