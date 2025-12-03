<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\PageContent;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{


    public function dashboard(){

        return view('backend.dashboard');

    }



    public function admin()
    {

        if (!Session::has('id')) {
            return redirect()->route('admin.login');
        }
       
        return view('backend.dashboard');
    }

    public function adminLogin()
    {

        return view('backend.login');
    }


    public function authlogin(Request $request)

    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // dd($request->all());

        $email = $request->email;
        $password = $request->password;


        $user = User::where('email', $email)->first();

        if ($user && Hash::check($password, $user->password)) {
            Session::put('id', $user->id);
            Session::put('name', $user->name);

            return redirect()->route('admin.master');
        } else {
            return redirect()->route('admin.login');
        }
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('admin.login');
    }
}
