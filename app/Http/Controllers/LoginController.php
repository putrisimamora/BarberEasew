<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller {
    public function index(){ return view('backend.v_login.index'); }

    public function loginProses(Request $r){
        $credentials = $r->validate(['email'=>'required|email','password'=>'required']);
        if (Auth::attempt($credentials)) {
            $r->session()->regenerate();
            return redirect()->intended(route('backend.beranda'));
        }
        return back()->with('error','Email atau password salah');
    }

    public function logout(Request $r){
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('backend.login');
    }
}