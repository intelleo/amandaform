<?php
namespace App\Controllers;

class Dashboard extends BaseController
{
    /**
     * Display dashboard page
     */
    public function index()
    {
        // Data yang akan di-pass ke view
        $data = [
            'title' => 'Dashboard',
            'meta_description' => 'Lihat ringkasan aktivitas dan statistik form Anda di dashboard AmandaForm',
            
            // Stats data (nanti bisa dari database)
            'stats' => [
                'total_forms' => 24,
                'active_forms' => 8,
                'total_respondents' => 1234,
                'completed_forms' => 16,
            ],
            
            // Recent activities (nanti bisa dari database)
            'activities' => [
                [
                    'icon' => 'fa-file-alt',
                    'icon_bg' => 'bg-blue-50',
                    'icon_color' => 'text-blue-600',
                    'title' => 'Form "Survey Kepuasan Pelanggan" dibuat',
                    'time' => '2 jam yang lalu',
                    'badge' => 'Baru',
                ],
                [
                    'icon' => 'fa-user-plus',
                    'icon_bg' => 'bg-green-50',
                    'icon_color' => 'text-green-600',
                    'title' => '45 responden baru di "Feedback Produk"',
                    'time' => '5 jam yang lalu',
                    'badge' => null,
                ],
                [
                    'icon' => 'fa-check-circle',
                    'icon_bg' => 'bg-purple-50',
                    'icon_color' => 'text-purple-600',
                    'title' => 'Form "Evaluasi Karyawan" selesai',
                    'time' => '1 hari yang lalu',
                    'badge' => null,
                ],
                [
                    'icon' => 'fa-download',
                    'icon_bg' => 'bg-orange-50',
                    'icon_color' => 'text-[#FFA15E]',
                    'title' => 'Data "Survey Pasar" di-export',
                    'time' => '2 hari yang lalu',
                    'badge' => null,
                ],
            ],
        ];
        
        return view('pages/dashboard', $data);
    }
    
    /**
     * Get dashboard statistics
     * (Nanti bisa ambil dari database)
     */
    private function getStats()
    {
        // TODO: Query database untuk stats
        return [
            'total_forms' => 24,
            'active_forms' => 8,
            'total_respondents' => 1234,
            'completed_forms' => 16,
        ];
    }
    
    /**
     * Get recent activities
     * (Nanti bisa ambil dari database)
     */
    private function getRecentActivities()
    {
        // TODO: Query database untuk activities
        return [];
    }
}
