<?php

namespace App\Http\Controllers;

use App\Jobs\ResultJobs;
use App\Mail\WelcomeMail;
use App\Models\Students;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    //
    public function WelcomeMail() {
        $students = User::where('user_type', 'student')
        ->limit(10)
        ->get();

        foreach($students as $student) {
            //Mail::to($student->email)->send(new WelcomeMail());
            ResultJobs::dispatch($student->email); 
        }
        // Mail::to('oye3tech@gmail.com')->send(new WelcomeMail());

        return "Email sent successfully";
    }
}
