<?php
namespace App\Controllers;

class Pages extends BaseController
{
    /**
     * Load halaman dashboard
     */
    public function dashboard()
    {
        return view('pages/dashboard');
    }

    /**
     * Load halaman form
     */
    public function form()
    {
        return view('pages/form');
    }

    /**
     * Load halaman riwayat
     */
    public function riwayat()
    {
        return view('pages/riwayat');
    }

    /**
     * Load halaman profile
     */
    public function profile()
    {
        return view('pages/profile');
    }
}
