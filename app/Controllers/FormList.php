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
            'title' => 'Halaman Form',
            'meta_description' => '',
            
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
