<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;

class SendMailController extends Controller
{
    public function send_mail(Request $request){
        $mailData = [
            'name' => $request->name,
            'email'=> $request->email,
            'phone'=> $request->phone,
            'message'=> $request->message,
        ];

        // dd($mailData);
        Mail::to('hbappy79@gmail.com')->send(new SendMail($mailData));

        toastr()
            ->closeOnHover(true)
            ->closeDuration(10)
            ->positionClass('toast-bottom-left')
            ->preventDuplicates(true)
            ->info('Your Email has been sent.');

        return redirect()->back();
    }
}
