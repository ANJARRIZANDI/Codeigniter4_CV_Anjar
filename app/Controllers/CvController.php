<?php namespace App\Controllers;

use App\Models\BiodataModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\KeahlianModel;
use App\Models\PortofolioModel;

class CvController extends BaseController
{
    /**
     * Private Method: Mengambil semua data CV.
     * Menerapkan DRY (Don't Repeat Yourself).
     * @return array
     */
    private function _getDataCV()
    {
        // Tetapkan CV ID yang akan diambil
        $cv_id = 1; 

        // Inisialisasi Model
        $biodataModel = new BiodataModel();
        $pendidikanModel = new PendidikanModel();
        $pengalamanModel = new PengalamanModel();
        $keahlianModel = new KeahlianModel();
        $portofolioModel = new PortofolioModel();

        // Ambil data dasar
        $data['biodata'] = $biodataModel->find($cv_id); 
        $data['pendidikan'] = $pendidikanModel->where('biodata_id', $cv_id)->findAll();
        $data['pengalaman'] = $pengalamanModel->where('biodata_id', $cv_id)->findAll();
        $data['portofolio'] = $portofolioModel->where('biodata_id', $cv_id)->findAll();
        
        // --- LOGIKA PEMISAHAN KEAHLIAN ---
        $all_skills = $keahlianModel->where('biodata_id', $cv_id)->findAll();

        $keahlian_teknis = [];
        $keahlian_profesional = [];

        foreach ($all_skills as $skill) {
            // Menggunakan 'unknown' sebagai fallback jika 'jenis_keahlian' tidak ada
            // Menggunakan trim() untuk keamanan ekstra dari spasi di DB
            $jenis = strtolower(trim($skill['jenis_keahlian'] ?? 'unknown')); 
            
            // Logika pemisahan: berdasarkan kata kunci 'teknis'
            if (strpos($jenis, 'teknis') !== false) {
                $keahlian_teknis[] = $skill;
            } 
            // Logika pemisahan: berdasarkan kata kunci 'profesional' atau 'soft'
            elseif (strpos($jenis, 'profesional') !== false || strpos($jenis, 'soft') !== false) {
                $keahlian_profesional[] = $skill;
            }
        }
        
        // Menambahkan data yang sudah dipisah ke array $data
        $data['keahlian'] = $keahlian_teknis; // Keahlian Teknis
        $data['professional_skills'] = $keahlian_profesional; // Keahlian Profesional
        // --- AKHIR LOGIKA PEMISAHAN KEAHLIAN ---

        return $data;
    }
    
    // ----------------------------------------------------------------

    /**
     * Mengambil data dan menampilkan Landing Page CV (Halaman Utama).
     */
    public function index()
    {
        $data = $this->_getDataCV();
        
        // Tampilkan View Landing Page CV
        return view('landing_page_cv', $data); 
    }

    /**
     * Mengambil data dan menampilkan Halaman Detail Riwayat Lengkap.
     */
    public function detailRiwayat()
    {
        $data = $this->_getDataCV();
        
        // Tampilkan View Detail Riwayat
        // Asumsi: View 'detail_riwayat.php' ada di app/Views/
        return view('detail_riwayat', $data); 
    }

     // ----------------------------------------------------------------
    // METHOD BARU UNTUK MENYAJIKAN FOTO PRIVATE (Dari folder /writable)
    // ----------------------------------------------------------------

    /**
    * Menyajikan file gambar dari folder private (/writable/uploads/images/).
    * Ini adalah Controller yang aman untuk menampilkan aset yang dilindungi.
    *
    * @param string $filename Nama file yang akan disajikan (e.g., CV_anjar.jpg)
    * @return \CodeIgniter\HTTP\Response
    */
    public function showPrivateImage($filename)
    {
        // 1. Definisikan path absolut ke file
        // WRITEPATH mengarah ke /writable/
        $file_path = WRITEPATH . 'uploads/images/' . $filename; 

        // 2. Cek apakah file ada. Jika tidak, hentikan dan tampilkan 404.
        if (!file_exists($file_path)) {
         throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

        // 3. Ambil MIME Type file (misalnya: image/jpeg atau image/png)
        // Ini penting untuk penyajian yang benar di browser. Membutuhkan ekstensi PHP fileinfo.
        $mime_type = mime_content_type($file_path);

        // 4. Set Header Content-Type
        // Memberi tahu browser jenis konten yang akan diterima.
        $this->response->setContentType($mime_type);
    
        // 5. Sajikan file menggunakan response->download() CI4
        // Parameter kedua (null) mencegah file di-download paksa (akan ditampilkan inline)
        return $this->response->download($file_path, null); 
    }

    

    
}