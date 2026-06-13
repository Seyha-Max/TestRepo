<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $user = User::paginate(19);
        return view('components.dashboard.components.user' , compact('user'));
    }
}
