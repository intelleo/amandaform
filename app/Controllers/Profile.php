<?php
namespace App\Controllers;

class Profile extends BaseController
{
    /**
     * Display profile page
     */
    public function index()
    {
        $data = [
            'title' => 'Profile',
            'meta_description' => 'Kelola informasi akun dan pengaturan Anda di AmandaForm',
            
            // User profile data (nanti dari session/database)
            'user' => [
                'name' => 'Musharaf',
                'email' => 'user@example.com',
            ],
        ];
        
        return view('pages/profile', $data);
    }
    
    /**
     * Update profile
     */
    public function update()
    {
        // TODO: Handle profile update
    }
}
