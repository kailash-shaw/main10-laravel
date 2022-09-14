<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Validator;
use Session;
use Auth;
use Hash;

class AdminAuthController extends Controller
{
    public function login(Request $request)
    {
        $dataBag = [];
        if ($request->isMethod('post')) {
            return $this->loginAction($request);
        }
        return view('admin.auth.login', $dataBag);
    }

    /***:- admin login  -:***/
    public function loginAction($request)
    {
        dd($request->all());

        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email' => 'Please enter email.',
            'password' => 'Please enter password.'
        ]);

        $email = trim($request->input('email'));
        $password = $request->input('password');
        $remember_me = $request->input('remember_me');

        $isDelete = User::where('email', '=', $email)->first();
        if (!empty($isDelete) && $isDelete->status == 3) {
            return back()->with('msg', 'Sorry! Account not found')
                ->with('msg_class', 'alert alert-danger')
                ->with('msg_title', 'Invalid Authentication');
        }

        if (Auth::attempt(['email' => $email, 'password' => $password], $remember_me)) {
            $status = Auth::user()->status;
            if ($status == 0) {
                Auth::logout();
                return back()->with('msg', 'Sorry! Your account has deactivated')
                    ->with('color', 'danger');
            }

            return redirect()->route('adminDashboard');
        } else {
            return back()->with('msg', 'Email or Password Incorrect')
                ->with('color', 'danger');
        };
    }

    public function logout(Request $request)
    {

        Auth::logout();

        $request->session()->flash('color', 'success');
        $request->session()->flash('msg', 'You have logout successfull.');
        return redirect()->route('adminLogin');
    }
}
