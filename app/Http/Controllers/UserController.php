<?php

namespace App\Http\Controllers;

use App\Models\teachers;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    public function index() {
        //$allUsers = User::with('student','teacher')->get();
        $teachers = teachers::with('user',)->get();

        return $teachers;
    }
}
