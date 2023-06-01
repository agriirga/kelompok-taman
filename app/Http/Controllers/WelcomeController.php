<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\tFaqQuestion;
use App\tSaran;
use Alert;


class WelcomeController extends Controller
{
    public function privacy()
    {
        return view('privacy_policy');
    }

    public function index()
    {
        $faqs = tFaqQuestion::with('answers')->get();
        // $recaptcha_key = env('NOCAPTCHA_SITEKEY','123456');   
        
        return view('welcome')->with(compact('faqs'));
    }

    public function store(Request $request)
    {
        // $this->validate($request,[
        //     'g-recaptcha-response' => 'required|captcha'
        // ]);

        $saran = new tSaran();
        $saran->name = $request->name;
        $saran->email = $request->email;
        $saran->message = $request->message;
        $saran->save();
        
        Alert::success("Saran Anda telah terkirim")->persistent("Close");

        return response('OK', 200)
                  ->header('Content-Type', 'text/plain');

    }
}
