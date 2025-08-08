<?php

namespace App\Controllers;

use \App\Models\AdminModel;
use \App\Models\AlternatifModel;
use \App\Models\LogRekomendasiModel;
use \App\Models\LogHasilModel;
use \App\Models\BrandModel;
use \App\Models\JenisMobilModel;

class Admin extends BaseController
{
    protected $AdminModel;
    protected $AlternatifModel;
    protected $LogRekomendasiModel;
    protected $LogHasilModel;
    protected $BrandModel;
    protected $JenisMobilModel;

    public function __construct()
    {
        $this->AdminModel = new AdminModel();
        $this->AlternatifModel = new AlternatifModel();
        $this->LogRekomendasiModel = new LogRekomendasiModel();
        $this->LogHasilModel = new LogHasilModel();
        $this->BrandModel = new BrandModel();
        $this->JenisMobilModel = new JenisMobilModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Admin',
            'AlternatifModel' => $this->AlternatifModel->findAll(),
            'LogHasilModel' => $this->LogHasilModel->findAll(),
            'LogRekomendasiModel' => $this->LogRekomendasiModel->orderBy('id_log_aktivitas', 'DESC')->findAll(),
            'cari_usaha' => $this->request->getVar('cari_usaha'),
        ];

        return view('/admin/index.php', $data);
    }

    // Brand Mobil
    public function brandmobil()
    {
        $data = [
            'title' => 'Admin-BrandMobil',
            'BrandModel' => $this->BrandModel->findAll(),
            'JenisMobilModel' => $this->JenisMobilModel->findAll(),
        ];

        return view('/admin/brandmobil/brand', $data);
    }

    public function create_brand()
    {
        $data = [
            'title' => 'Admin-BrandMobil',
        ];

        return view('/admin/brandmobil/tambah_brand', $data);
    }

    public function save_brand()
    {
        $brand = strtoupper($this->request->getVar('brand'));

        $this->BrandModel->save([
            'brand' => $brand,
        ]);

        session()->setFlashdata('pesan', 'Data berhasil ditambahkan...');

        return redirect()->to('/admin/brandmobil');
    }

    public function hapus_brand($id_brand)
    {
        $this->BrandModel->delete($id_brand);
        session()->setFlashdata('pesan', 'Data berhasil dihapus...');
        return redirect()->to('/admin/brandmobil');
    }

    public function create_jenis_mobil()
    {
        $data = [
            'title' => 'Admin-BrandMobil',
        ];

        return view('/admin/brandmobil/tambah_jenis_mobil', $data);
    }

    public function save_jenis_mobil()
    {
        $jenis_mobil = ucfirst($this->request->getVar('jenis_mobil'));

        $this->JenisMobilModel->save([
            'jenis_mobil' => $jenis_mobil,
        ]);

        session()->setFlashdata('pesan', 'Data berhasil ditambahkan...');

        return redirect()->to('/admin/brandmobil');
    }

    public function hapus_jenis_mobil($id_jenis_mobil)
    {
        $this->JenisMobilModel->delete($id_jenis_mobil);
        session()->setFlashdata('pesan', 'Data berhasil dihapus...');
        return redirect()->to('/admin/brandmobil');
    }

    // Alternatif
    public function alternatif()
    {
        $data = [
            'title' => 'Admin-Alternatif',
            'AlternatifModel' => $this->AlternatifModel->findAll(),
            'carialt' => '',

        ];

        return view('/admin/alternatif/alternatif', $data);
    }

    public function caridialternatif()
    {
        $carialt = $this->request->getVar('carialt');
        $carinama = $this->AlternatifModel->like('nama_alternatif', $carialt)->findAll();
        if ($carinama == null) {
            $carinama = $this->AlternatifModel->like('performa', $carialt)->findAll();
        }

        if ($carinama == null) {
            $carinama = $this->AlternatifModel->like('aksel', $carialt)->findAll();
        }

        if ($carinama == null) {
            $carinama = $this->AlternatifModel->like('handling', $carialt)->findAll();
        }

        if ($carinama == null) {
            $carinama = $this->AlternatifModel->like('efisiensi', $carialt)->findAll();
        }

        $hasilcari = $carinama;

        $data = [
            'title' => 'Admin-Alternatif',
            'AlternatifModel' => $hasilcari,
            'carialt' => $carialt,
        ];

        return view('/admin/alternatif/alternatif', $data);
    }

    public function create_alternatif()
    {
        $kode_alternatifMax = $this->AlternatifModel->selectMax('kode_alternatif', 'kode_max')->first();

        foreach ($kode_alternatifMax as $kode_gejalMax) {
            $kode_gejaMax = $kode_gejalMax;
        }

        $kode_ge = substr($kode_gejaMax, -2);

        if ($kode_ge > 0) {
            $kode_ge_sem = intval($kode_ge) + 1;
            $kode_ge_baru = sprintf('%02s', $kode_ge_sem);
        } else {
            $kode_ge_baru = '01';
        }

        $kode_alternatif_max = 'LT-' . $kode_ge_baru;

        $data = [
            'title' => 'Admin-Alternatif',
            'validation' => \Config\Services::validation(),
            'kode_alternatif_max' => $kode_alternatif_max,
            'nama_alternatif' => $this->request->getVar('nama_alternatif'),
            'performa' => $this->request->getVar('performa'),
            'aksel' => $this->request->getVar('aksel'),
            'handling' => $this->request->getVar('handling'),
            'efisiensi' => $this->request->getVar('efisiensi'),
            'harga' => $this->request->getVar('harga'),
            'pajak' => $this->request->getVar('pajak'),
            'BrandModel' => $this->BrandModel->findAll(),
            'JenisMobilModel' => $this->JenisMobilModel->findAll(),
        ];

        return view('/admin/alternatif/tambah_alternatif', $data);
    }

    public function save_alternatif()
    {

        if (!$this->validate([
            'gambar' => [
                'rules' => 'uploaded[gambar]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'uploaded' => 'Gambar tidak boleh kosong.',
                    'is_image' => 'Masukan file gambar',
                    'mime_in' => 'Masukan file gambar',
                ]
            ],

        ])) {

            $data = [
                'title' => 'Admin-Alternatif',
                'validation' => \Config\Services::validation(),
                'kode_alternatif_max' => $this->request->getVar('kode_alternatif'),
                'nama_alternatif' => $this->request->getVar('nama_alternatif'),
                'performa' => $this->request->getVar('performa'),
                'aksel' => $this->request->getVar('aksel'),
                'handling' => $this->request->getVar('handling'),
                'efisiensi' => $this->request->getVar('efisiensi'),
                'harga' => $this->request->getVar('harga'),
                'pajak' => $this->request->getVar('pajak'),
                'BrandModel' => $this->BrandModel->findAll(),
                'JenisMobilModel' => $this->JenisMobilModel->findAll(),
            ];

            return view('/admin/alternatif/tambah_alternatif', $data);
        }

        if ($this->request->getVar('handling') == null or $this->request->getVar('efisiensi') == null) {
            $data = [
                'title' => 'Admin-Alternatif',
                'validation' => \Config\Services::validation(),
                'kode_alternatif_max' => $this->request->getVar('kode_alternatif'),
                'nama_alternatif' => $this->request->getVar('nama_alternatif'),
                'performa' => $this->request->getVar('performa'),
                'aksel' => $this->request->getVar('aksel'),
                'handling' => $this->request->getVar('handling'),
                'efisiensi' => $this->request->getVar('efisiensi'),
                'harga' => $this->request->getVar('harga'),
                'pajak' => $this->request->getVar('pajak'),
                'BrandModel' => $this->BrandModel->findAll(),
                'JenisMobilModel' => $this->JenisMobilModel->findAll(),
            ];

            return view('/admin/alternatif/tambah_alternatif', $data);
        }

        $harga = str_replace(".", "", $this->request->getVar('harga'));

        $fileGambar = $this->request->getFile('gambar');
        $namaGambarrand = $fileGambar->getRandomName();
        $fileGambar->move('image/produk', $namaGambarrand);

        $this->AlternatifModel->save([
            'kode_alternatif' => $this->request->getVar('kode_alternatif'),
            'nama_alternatif' => $this->request->getVar('nama_alternatif'),
            'performa' => $this->request->getVar('performa'),
            'aksel' => $this->request->getVar('aksel'),
            'handling' => $this->request->getVar('handling'),
            'efisiensi' => $this->request->getVar('efisiensi'),
            'harga' => $harga,
            'pajak' => $this->request->getVar('pajak'),
            'gambar' => $namaGambarrand,
        ]);

        session()->setFlashdata('pesan', 'Data berhasil ditambahkan...');

        return redirect()->to('/admin/alternatif');
    }

    public function hapus_alternatif($id_alternatif)
    {

        $gambar_produk = $this->AlternatifModel->find($id_alternatif);
        unlink('image/produk/' . $gambar_produk['gambar']);

        $this->AlternatifModel->delete($id_alternatif);
        session()->setFlashdata('pesan', 'Data berhasil dihapus...');
        return redirect()->to('/admin/alternatif');
    }

    public function edit_alternatif($id_alternatif)
    {
        $data = [
            'title' => 'Admin-Alternatif',
            'alternatif' => $this->AlternatifModel->getAlternatif($id_alternatif),
            'validation' => \Config\Services::validation(),
            'BrandModel' => $this->BrandModel->findAll(),
            'JenisMobilModel' => $this->JenisMobilModel->findAll(),
        ];

        return view('/admin/alternatif/edit_alternatif', $data);
    }

    public function update_alternatif($id_alternatif)
    {
        if (!$this->validate([
            'gambar' => [
                'rules' => 'is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'is_image' => 'Masukan file gambar',
                    'mime_in' => 'Masukan file gambar',
                ]
            ],

        ])) {

            $data = [
                'title' => 'Admin-Alternatif',
                'alternatif' => $this->AlternatifModel->getAlternatif($id_alternatif),
                'validation' => \Config\Services::validation(),
            ];

            return view('/admin/alternatif/edit_alternatif', $data);
        }

        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar->getError() == 4) {
            $namaGambarrand = $this->request->getVar('gambar_lama');
        } else {
            $namaGambarrand = $fileGambar->getRandomName();
            $fileGambar->move('image/produk', $namaGambarrand);

            unlink('image/produk/' . $this->request->getVar('gambar_lama'));
        }

        $harga = str_replace(".", "", $this->request->getVar('harga'));

        $this->AlternatifModel->save([
            'id_alternatif' => $id_alternatif,
            'kode_alternatif' => $this->request->getVar('kode_alternatif'),
            'nama_alternatif' => $this->request->getVar('nama_alternatif'),
            'performa' => $this->request->getVar('performa'),
            'aksel' => $this->request->getVar('aksel'),
            'handling' => $this->request->getVar('handling'),
            'efisiensi' => $this->request->getVar('efisiensi'),
            'harga' => $harga,
            'pajak' => $this->request->getVar('pajak'),
            'gambar' => $namaGambarrand,
        ]);

        session()->setFlashdata('pesan', 'Data berhasil diubah...');

        return redirect()->to('/admin/alternatif');
    }
    // Alternatif

    // Hasil
    public function hasil()
    {
        $data = [
            'title' => 'Admin-Hasil',
            'LogRekomendasiModel' => $this->LogRekomendasiModel->findAll(),
            'LogHasilModel' => $this->LogHasilModel->findAll(),
            'AlternatifModel' => $this->AlternatifModel->findAll(),
        ];

        return view('/admin/hasil/hasil', $data);
    }

    public function hapus_hasil($id_log_aktivitas)
    {

        $hapus_dipembobotan = $this->LogHasilModel->select('id_log_hasil')->where('id_log_aktivitas', $id_log_aktivitas)->findAll();

        $i = 0;
        foreach ($hapus_dipembobotan as $hapus) {
            $hapus_s[] = $hapus;

            $this->LogHasilModel->delete($hapus_s[$i]);

            $i++;
        }

        $this->LogRekomendasiModel->delete($id_log_aktivitas);
        session()->setFlashdata('pesan', 'Data berhasil dihapus...');
        return redirect()->to('/admin/hasil');
    }

    // Akun
    public function akun()
    {
        $data = [
            'title' => 'Admin-Akun',
            'AdminModel' => $this->AdminModel->findAll(),
        ];

        return view('/admin/akun/akun', $data);
    }

    public function create_akun()
    {
        $data = [
            'title' => 'Admin-Akun',
        ];

        return view('/admin/akun/tambah_akun', $data);
    }

    public function save_akun()
    {
        $this->AdminModel->save([
            'username' => $this->request->getVar('username'),
            'password' => $this->request->getVar('password'),
        ]);

        session()->setFlashdata('pesan', 'Data berhasil ditambahkan...');

        return redirect()->to('/admin/akun');
    }

    public function hapus_akun($id)
    {

        $admintetap = $this->AdminModel->select()->where('id', $id)->findAll();

        if ($admintetap[0]['username'] != "admin") {
            $this->AdminModel->delete($id);
            session()->setFlashdata('pesan', 'Data berhasil dihapus...');
            return redirect()->to('/admin/akun');
        } else {
            session()->setFlashdata('pesan', 'Data admin tidak boleh dihapus...');
            return redirect()->to('/admin/akun');
        }
    }
    // Akun 
}
