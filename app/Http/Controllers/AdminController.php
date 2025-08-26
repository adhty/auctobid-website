<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display the admin index page.
     */
    public function index()
    {
        return view('admin.index');
    }

    /**
     * Display the admin privilege page.
     */
    public function privilege()
    {
        return view('admin.privilege');
    }

    /**
     * Display the admin dashboard.
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Display the website features page.
     */
    public function features()
    {
        return view('admin.features');
    }

    /**
     * Display the setup and seeder information page.
     */
    public function setup()
    {
        return view('admin.setup');
    }
}
