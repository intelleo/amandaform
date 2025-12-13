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
     * Preview PDF handling
     */
    /**
     * Preview PDF handling with DOMPDF
     */
    public function printPreview()
    {
        $data = [
            'tanggal' => $this->request->getPost('tanggal'),
            'jam_masuk' => $this->request->getPost('jam_masuk'),
            'jam_keluar' => $this->request->getPost('jam_keluar'),
            'nama' => $this->request->getPost('nama'),
            'nik' => $this->request->getPost('nik'),
            'jabatan' => $this->request->getPost('jabatan'),
            'tujuan' => $this->request->getPost('tujuan'),
        ];

        // 1. Load View HTML
        $html = view('pdf/surat_ijin_print', $data);

        // 2. Setup DOMPDF
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true); // Allow loading images from URL if needed
        $options->set('defaultFont', 'Helvetica');
        
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);

        // 3. Set Paper Size (A4 Landscape)
        $dompdf->setPaper('A4', 'landscape');

        // 4. Render
        $dompdf->render();

        // 5. Output to Browser
        // stream(filename, options)
        $dompdf->stream("surat_ijin_tugas.pdf", ["Attachment" => 0]); // 0 = Open in Browser, 1 = Download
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
