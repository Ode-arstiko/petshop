<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function doLogin(Request $request) {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);
        
        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
            if ($user->role == 'admin') {
                Alert::success('Login Success', 'Welcome ' . $user->name . '!');
                return redirect()->route('admin.dashboard');
            } elseif ($user->role == 'kasir') {
                Alert::success('Login Success', 'Welcome ' . $user->name . '!');
                return redirect()->route('kasir.dashboard');
            } elseif ($user->role == 'dokter') {
                Alert::success('Login Success', 'Welcome ' . $user->name . '!');
                return redirect()->route('dokter.dashboard');
            } elseif ($user->role == 'customer_service') {
                Alert::success('Login Success', 'Welcome ' . $user->name . '!');
                return redirect()->route('custService.dashboard');
            }
        } else {
            return redirect()->back()->with('loginError', 'Your email or password was incorrect!');
        }
        
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('login');
    }
    
    public function edit_user(Request $request, $id) {
        try {
            $where = User::find($id);
            $request->validate([
                'email' => 'required|email|unique:users,email,' . $where->id
            ]);
            $data = $request->all();
            $where->update($data);

            Alert::success('success', 'Your profile has successfully updated');
            return redirect()->back();
        } catch (\Illuminate\Validation\ValidationException $e) {
            Alert::error('Failed', 'Your profile failed to update');
            return redirect()->back()->withErrors(['email' => 'error']);
        }
    }
}
