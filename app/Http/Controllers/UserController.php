<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display the user dashboard.
     */
    public function dashboard()
    {
        return view('user.dashboard');
    }

    /**
     * Display the user privilege page.
     */
    public function privilege()
    {
        return view('user.privilege');
    }

    /**
     * Display the user's bids page.
     */
    public function myBids()
    {
        return view('user.my-bids');
    }
}
