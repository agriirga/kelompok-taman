<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\tFaqQuestion;
use App\Helper\FreelanceHelper;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $fh = new FreelanceHelper();
        // $fh->getFreelanceCount();
        return redirect(route('infaq_rutin.index'));
        // return view('home');
    }

    
}
