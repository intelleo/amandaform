<?php
namespace App\Controllers;

class History extends BaseController
{
    /**
     * Display history page
     */
    public function index()
    {
        $data = [
            'title' => 'Riwayat',
            'meta_description' => 'Lihat semua aktivitas dan riwayat form Anda di AmandaForm',
            
            // History data (nanti dari database)
            'history' => [],
        ];
        
        return view('pages/riwayat', $data);
    }
    
    /**
     * Get history records
     * (Nanti query database)
     */
    private function getHistory()
    {
        // TODO: Query database untuk history
        return [];
    }
}
