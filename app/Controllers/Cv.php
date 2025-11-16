<?php namespace App\Controllers;

use App\Models\ProfilModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\KeahlianModel;
use App\Models\PortofolioModel;

class Cv extends BaseController
{
    protected $profilModel;
    protected $pendidikanModel;
    protected $pengalamanModel;
    protected $keahlianModel;
    protected $portofolioModel;
    protected $profil_id = 1; 
    protected $profilData; 

    public function __construct()
    {
        $this->profilModel = new ProfilModel();
        $this->pendidikanModel = new PendidikanModel();
        $this->pengalamanModel = new PengalamanModel();
        $this->keahlianModel = new KeahlianModel();
        $this->portofolioModel = new PortofolioModel();

        $this->profilData = $this->profilModel->find($this->profil_id);
    }

    private function loadView($page, $data)
    {
        $data['title'] = $data['title'] ?? 'CV'; 
        $data['profil'] = $this->profilData; 
        
        echo view('layout/header', $data);
        echo view($page, $data);
        echo view('layout/footer', $data);
    }

    public function index()
    {
        $data = [
            'title' => 'Home - ' . $this->profilData['nama_lengkap'],
            
            'pendidikan' => $this->pendidikanModel->where('profil_id', $this->profil_id)->findAll(),
            
            'pengalaman' => $this->pengalamanModel
                                ->where('profil_id', $this->profil_id)
                                ->orderBy('tanggal_mulai', 'DESC')
                                ->findAll(), 
            
            'keahlian' => $this->keahlianModel->where('profil_id', $this->profil_id)->findAll(),
            
            'portofolio' => $this->portofolioModel
                                ->where('profil_id', $this->profil_id)
                                ->limit(6) 
                                ->findAll()
        ];
        
        $this->loadView('home_view', $data);
    }

    // Halaman Pendidikan
    public function pendidikan()
    {
        $data = [
            'title' => 'Riwayat Pendidikan',
            'pendidikan' => $this->pendidikanModel->where('profil_id', $this->profil_id)->findAll()
        ];
        $this->loadView('pendidikan_view', $data);
    }

    // Halaman Pengalaman
    public function pengalaman()
    {
        $data = [
            'title' => 'Pengalaman (Detail)',
            'pengalaman' => $this->pengalamanModel->where('profil_id', $this->profil_id)->orderBy('tanggal_mulai', 'DESC')->findAll()
        ];
        $this->loadView('pengalaman_view', $data);
    }

    // Halaman Keahlian
    public function keahlian()
    {
        $data = [
            'title' => 'Keahlian (Detail)',
            'keahlian' => $this->keahlianModel->where('profil_id', $this->profil_id)->findAll()
        ];
        $this->loadView('keahlian_view', $data);
    }

    // Halaman Portofolio
    public function portofolio()
    {
        $data = [
            'title' => 'Portofolio (Semua)',
            'portofolio' => $this->portofolioModel->where('profil_id', $this->profil_id)->findAll()
        ];
        $this->loadView('portofolio_view', $data);
    }
}