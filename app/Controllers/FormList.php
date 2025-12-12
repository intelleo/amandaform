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
     * Get specific template HTML
     * @param int $id
     */
    public function getTemplate($id)
    {
        // Custom templates map
        $templates = [
            6 => 'components/surat_ijin_tugas_form',
        ];

        if (array_key_exists($id, $templates)) {
            return view($templates[$id]);
        }

        // Return empty string or 404 if not found
        return '';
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
