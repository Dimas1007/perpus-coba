<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        return view('user.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name'=>'required|string',
            'email'=>"required|email|unique:users,email,{$user->id}",
        ]);
        $user->update($data);
        return back()->with('success','Profil diupdate');
    }
}
