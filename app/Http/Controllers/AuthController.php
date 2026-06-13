<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    // function to show the register form
    public function Register(){
        return view('components.register');
    }
    // function for show Login form '
    public function Login(){
        return view('components.login');
    }
    // function for view dashboard
    public function Dashboard(){
        return view('components.dashboard.layouts.master');
    }
    // function for view Interface
    public function Interface(){
        return view('components.interface');
    }
    // funcion for rgister or insert datainto databases
    public function RegisterUser(Request $request){
           try{
            $validate = $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
            ]);
            $validate['password'] = bcrypt($validate['password']); 
            User::create($validate);
            return redirect()->route('login')->with('success' , 'User Registered Successfully');
           }catch(\Exception $e){
                return back()->with('error' , $e->getMessage());
           }
    }
    // function for login user
    public function LoginUser(Request $request){
        // Implementation for login user
        $validate = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required',
        ]);
        $credentials = $request->only('email' , 'password');
        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('success' , 'Login Successfully');
        }else{
            return back()->with('error' , 'Invalid credentials');
        }
    }
}
