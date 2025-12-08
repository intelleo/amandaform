<?php
namespace App\Controllers;

class FormList extends BaseController
{
    /**
     * Display form list page
     */
    public function index()
    {
        $data = [
            'title' => 'Daftar Form',
            'meta_description' => 'Kelola dan lihat semua form yang telah Anda buat di AmandaForm',
            
            // Form list data (nanti dari database)
            'forms' => [],
        ];
        
        return view('pages/form', $data);
    }
    
    /**
     * Get all forms
     * (Nanti query database)
     */
    private function getAllForms()
    {
        // TODO: Query database untuk form list
        return [];
    }
}
