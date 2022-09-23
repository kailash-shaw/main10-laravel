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

    public function registration(Request $request)
    {
        // dd($request->all());
        if ($request->isMethod('post')) {
            return $this->registrationAction($request);
        }
        return view('admin.auth.register');
    }

    public function registrationAction($request)
    {

        $request->validate([
            'email' => 'required||email:rfc,dns|unique:users,email',
            'password' => 'required|min:8',
            'cpassword' => 'required|same:password'
        ], [
            'email' => 'Please enter email.',
            'password' => 'Please enter password.'
        ]);
        $data = $request->except(['_token']);

        $data['email'] = trim($request->input('email'));
        $data['password'] = bcrypt($request->input('password'));
        // dd($data);


        $user = User::create($data);
        Auth::login($user);

        if (Auth::check()) {
            return redirect()->route('adminDashboard');
        } else {
            return back()->with('msg', 'Email or Password Incorrect')
                ->with('color', 'danger');
        };
    }

    public function adminChangePassword(Request $request)
    {
        $data = [];
        if ($request->isMethod('post')) {


            $id = Auth::user()->id;

            $user = User::findOrFail($id);

            $request->validate([
                'password' => 'min:8|max:255',
                'cpassword' => 'same:password|min:8|max:255',

            ], [
                'first_name' => 'Please enter the first name.',
                'cpassword:same' => 'The confirm password must be same as the new password.'
            ]);

            $data = $request->except('_token');

            $data['password'] = bcrypt($request->input('password'));





            if ($user->update($data)) {
                Auth::logout();

                return back()->with('msg', 'Your password changed successfully.')
                    ->with('color', 'success');
            } else {
                return back()->with('msg', 'Failed to update user.')
                    ->with('color', 'danger');;
            }
        }
        return view('admin.auth.changePassword');
    }
}
