<?php

namespace App\Http\Controllers;

use App\Models\teachers;
use Illuminate\Http\Request;

class TeachersController extends Controller
{
    //
    public function index() {
        $teachers = teachers::all();

        return view('home.teacher', compact('teachers'));
    }

}
