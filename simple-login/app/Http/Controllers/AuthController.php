<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
   private $users = [
      'admin@test.com' => 'password123',
      'demon@demo.com' => 'demo123',
      'john@example.com' => 'john123'


   ];
    private $usersDetails = [
       'admin@test.com' => ['name' => 'Admin User', 'role' => 'admin'],
       'demon@demo.com' => ['name' => 'Demo User', 'role' => 'User'],
       'john@example.com' => ['name' => 'johnDee', 'role' => 'Manager']   
    ];
    public function showlogin()
    {
        if(Session::has('user')) {
            return redirection('/dashboard');
        }
        return view('login'); 
    }
    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        if(empty($email) || empty($password)) {
            return back()-> with('error', 'email and password are required');
        }    
    }
    if (isset($this->user[$email]) && $this->user[$email] === $password) {
    
        $userData = [
             'email' => $email,
             'name' => $this->usersDetails[$email]['name'],
             'role' => $this->udersDetails[$email]['role'],
             'login_time' => now()->format('Y-m-d H:i:s')
        ]
        Session::put('user, $userData');
        Session::put('is_login_in', true);

        return redirect('/dashboard')-with('success', 'login successful', value: 'login successful');
    }

    return back()->with('error', 'Invalid Email and Password')->withInput();
        
}
    public function dashboard()
    {
        if(!Session::has('user')) {
            return redirect('/login')->with('error', 'please login 1st');
        }
        return view ('dashboard');
    }

    pulic function logout()
    {
        Session::flush();
        return redirect('/login')->with('success', 'logged out successful');
    }
    public function checkAuth()
    {
        return Session::has('uders');
    }
    public function getCurrentUser()
    {
        return Session::get('user');
    }
