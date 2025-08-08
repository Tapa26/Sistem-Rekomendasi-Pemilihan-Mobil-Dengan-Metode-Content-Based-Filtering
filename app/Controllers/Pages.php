<?php

namespace App\Controllers;

use \App\Models\AdminModel;
use \App\Models\AlternatifModel;
use \App\Models\LogRekomendasiModel;
use \App\Models\LogHasilModel;

class Pages extends BaseController
{
    protected $AdminModel;
    protected $AlternatifModel;
    protected $LogRekomendasiModel;
    protected $LogHasilModel;

    public function __construct()
    {
        $this->AdminModel = new AdminModel();
        $this->AlternatifModel = new AlternatifModel();
        $this->LogRekomendasiModel = new LogRekomendasiModel();
        $this->LogHasilModel = new LogHasilModel();
    }

    public function index()
    {
        $performa_data = $this->AlternatifModel->select('performa')->distinct()->orderBy('performa', 'ASC')->findAll();
        $aksel_data = $this->AlternatifModel->select('aksel')->distinct()->orderBy('aksel', 'ASC')->findAll();
        $efisiensi_data = $this->AlternatifModel->select('efisiensi')->distinct()->orderBy('efisiensi', 'ASC')->findAll();
        $harga_data = $this->AlternatifModel->select('harga')->distinct()->orderBy('harga', 'ASC')->findAll();
        $handling_data = $this->AlternatifModel->select('handling')->distinct()->orderBy('handling', 'ASC')->findAll();
        $pajak_data = $this->AlternatifModel->select('pajak')->distinct()->orderBy('pajak', 'ASC')->findAll();
        $performa = $this->request->getVar('performa');
        $aksel = $this->request->getVar('aksel');
        $efisiensi = $this->request->getVar('efisiensi');
        $harga = $this->request->getVar('harga');
        $handling = $this->request->getVar('handling');
        $pajak = $this->request->getVar('pajak');

        $nama = $this->request->getVar('nama');
        $alamat = $this->request->getVar('alamat');
        $notel = $this->request->getVar('notel');
        $email = $this->request->getVar('email');

        $data = [
            'title' => 'Beranda | SPK',
            'hasilada' => true,
            'AlternatifModel' => $this->AlternatifModel->findAll(),
            'performa_data' => $performa_data,
            'performa' => $performa,
            'aksel_data' => $aksel_data,
            'aksel' => $aksel,
            'efisiensi_data' => $efisiensi_data,
            'efisiensi' => $efisiensi,
            'harga_data' => $harga_data,
            'harga' => $harga,
            'handling_data' => $handling_data,
            'handling' => $handling,
            'pajak_data' => $pajak_data,
            'pajak' => $pajak,
            'nama' => $nama,
            'alamat' => $alamat,
            'notel' => $notel,
            'email' => $email,
        ];

        return view('/pages/index.php', $data);
    }

    public function cariproduk()
    {
        $AlternatifModel = $this->AlternatifModel->findAll();

        if ($AlternatifModel == null) {
            return redirect()->to('/pages');
        }

        $performa = $this->request->getVar('performa');
        $aksel = $this->request->getVar('aksel');
        $efisiensi = $this->request->getVar('efisiensi');
        $harga = $this->request->getVar('harga');
        $handling = $this->request->getVar('handling');
        $pajak = $this->request->getVar('pajak');
        $nama = $this->request->getVar('nama');
        $alamat = $this->request->getVar('alamat');
        $notel = $this->request->getVar('notel');
        $email = $this->request->getVar('email');

        $data_produk_tampil = null;
        $hasil_cari_performa = null;
        $hasil_cari_aksel = null;
        $hasil_cari_efisiensi = null;
        $hasil_cari_harga = null;
        $hasil_cari_handling = null;
        $hasil_cari_pajak = null;

        foreach ($AlternatifModel as $alternatif) {
            if ($performa == $alternatif['performa'] and $aksel == $alternatif['aksel'] and $efisiensi == $alternatif['efisiensi'] and $alternatif['harga'] <= $harga and $handling == $alternatif['handling'] and $pajak == $alternatif['pajak']) {
                $data_produk_tampil[] = $alternatif;
            }
        }

        // dd($data_produk_tampil);
        if ($data_produk_tampil == null) {
            foreach ($AlternatifModel as $alternatif) {

                if ($alternatif['harga'] <= $harga and $alternatif['harga'] >= ($harga/2)) {
                    if ($performa == $alternatif['performa']) {
                        $hasil_cari_performa[] = $alternatif['id_alternatif'];
                    }
                    if ($aksel == $alternatif['aksel']) {
                        $hasil_cari_aksel[] = $alternatif['id_alternatif'];
                    }
                    if ($efisiensi == $alternatif['efisiensi']) {
                        $hasil_cari_efisiensi[] = $alternatif['id_alternatif'];
                    }
                    if ($handling == $alternatif['handling']) {
                        $hasil_cari_handling[] = $alternatif['id_alternatif'];
                    }
                    if ($pajak == $alternatif['pajak']) {
                        $hasil_cari_pajak[] = $alternatif['id_alternatif'];
                    }
                }

                if ($alternatif['performa'] == $performa) {
                    if ($aksel == $alternatif['aksel']) {
                        $hasil_cari_aksel[] = $alternatif['id_alternatif'];
                    }
                    if ($efisiensi == $alternatif['efisiensi']) {
                        $hasil_cari_efisiensi[] = $alternatif['id_alternatif'];
                    }
                    if ($handling == $alternatif['handling']) {
                        $hasil_cari_handling[] = $alternatif['id_alternatif'];
                    }
                    if ($pajak == $alternatif['pajak']) {
                        $hasil_cari_pajak[] = $alternatif['id_alternatif'];
                    }
                }

                if ($alternatif['aksel'] == $aksel) {
                    if ($efisiensi == $alternatif['efisiensi']) {
                        $hasil_cari_efisiensi[] = $alternatif['id_alternatif'];
                    }
                    if ($handling == $alternatif['handling']) {
                        $hasil_cari_handling[] = $alternatif['id_alternatif'];
                    }
                    if ($pajak == $alternatif['pajak']) {
                        $hasil_cari_pajak[] = $alternatif['id_alternatif'];
                    }
                }
                if ($alternatif['efisiensi'] == $efisiensi) {
                    if ($handling == $alternatif['handling']) {
                        $hasil_cari_handling[] = $alternatif['id_alternatif'];
                    }
                    if ($pajak == $alternatif['pajak']) {
                        $hasil_cari_pajak[] = $alternatif['id_alternatif'];
                    }
                }

                if ($alternatif['handling'] == $handling) {
                    if ($pajak == $alternatif['pajak']) {
                        $hasil_cari_pajak[] = $alternatif['id_alternatif'];
                    }
                }
            }

            $data_gabunganS = null;
            if ($hasil_cari_performa != null) {
                foreach ($hasil_cari_performa as $hasil_cari_performaA) {
                    $data_gabunganS[] = $hasil_cari_performaA;
                }
            }
            if ($hasil_cari_aksel != null) {
                foreach ($hasil_cari_aksel as $hasil_cari_akselA) {
                    $data_gabunganS[] = $hasil_cari_akselA;
                }
            }
            if ($hasil_cari_efisiensi != null) {
                foreach ($hasil_cari_efisiensi as $hasil_cari_efisiensiA) {
                    $data_gabunganS[] = $hasil_cari_efisiensiA;
                }
            }
            if ($hasil_cari_handling != null) {
                foreach ($hasil_cari_handling as $hasil_cari_handlingA) {
                    $data_gabunganS[] = $hasil_cari_handlingA;
                }
            }

            if ($hasil_cari_pajak != null) {
                foreach ($hasil_cari_pajak as $hasil_cari_pajakA) {
                    $data_gabunganS[] = $hasil_cari_pajakA;
                }
            }

        
            if ($data_gabunganS != null) {
                foreach ($AlternatifModel as $alternatif) {
                    $f = 0;
                    foreach ($data_gabunganS as $data_gabungS) {
                        if ($data_gabungS == $alternatif['id_alternatif']) {
                            $f++;
                        }
                    }
                    $total_keseluruhan[] = [
                        'total' => $f,
                        'id_alternatif' => $alternatif['id_alternatif'],
                    ];
                }

                foreach ($total_keseluruhan as $key => $row) {
                    $total[$key]  = $row['total'];
                }
                $total = array_column($total_keseluruhan, 'total');
                array_multisort($total, SORT_DESC,  $total_keseluruhan);

                // dd($total_keseluruhan);
                $ff = 1;
                foreach ($total_keseluruhan as $totalkes) {
                    foreach ($AlternatifModel as $alternatif) {
                        if ($totalkes['id_alternatif'] == $alternatif['id_alternatif']) {
                            if ($ff <= 5) {
                                $data_produk_tampil[] = $alternatif;
                                $ff++;
                            }
                        }
                    }
                }
                // dd($data_produk_tampil);
            } else {
                $performa_data = $this->AlternatifModel->select('performa')->distinct()->orderBy('performa', 'ASC')->findAll();
                $aksel_data = $this->AlternatifModel->select('aksel')->distinct()->orderBy('aksel', 'ASC')->findAll();
                $efisiensi_data = $this->AlternatifModel->select('efisiensi')->distinct()->orderBy('efisiensi', 'ASC')->findAll();
                $harga_data = $this->AlternatifModel->select('harga')->distinct()->orderBy('harga', 'ASC')->findAll();
                $handling_data = $this->AlternatifModel->select('handling')->distinct()->orderBy('handling', 'ASC')->findAll();
                $pajak_data = $this->AlternatifModel->select('pajak')->distinct()->orderBy('pajak', 'ASC')->findAll();
                $performa = $this->request->getVar('performa');
                $aksel = $this->request->getVar('aksel');
                $efisiensi = $this->request->getVar('efisiensi');
                $harga = $this->request->getVar('harga');
                $handling = $this->request->getVar('handling');
                $pajak = $this->request->getVar('pajak');

                $nama = $this->request->getVar('nama');
                $alamat = $this->request->getVar('alamat');
                $notel = $this->request->getVar('notel');
                $email = $this->request->getVar('email');

                $data = [
                    'title' => 'Beranda | SPK',
                    'hasilada' => true,
                    'AlternatifModel' => $this->AlternatifModel->findAll(),
                    'performa_data' => $performa_data,
                    'performa' => $performa,
                    'aksel_data' => $aksel_data,
                    'aksel' => $aksel,
                    'efisiensi_data' => $efisiensi_data,
                    'efisiensi' => $efisiensi,
                    'harga_data' => $harga_data,
                    'harga' => $harga,
                    'handling_data' => $handling_data,
                    'handling' => $handling,
                    'pajak_data' => $pajak_data,
                    'pajak' => $pajak,
                    'nama' => $nama,
                    'alamat' => $alamat,
                    'notel' => $notel,
                    'email' => $email,
                ];

                return view('/pages/index.php', $data);
            }
        }

        date_default_timezone_set('Asia/Jakarta');

        $this->LogRekomendasiModel->save([
            'nama' => $nama,
            'alamat' => $alamat,
            'notel' => $notel,
            'waktu' => date('l, d-m-Y'),
            'email' => $email,
            'mesin' => $performa,
            'warna' => $aksel,
            'brand' => $efisiensi,
            'jenis_mobil' => $handling,
            'jumlah_seat' => $pajak,
            'harga' => $harga,
        ]);

        $id_RekomendasiMax = $this->LogRekomendasiModel->selectMax('id_log_aktivitas', 'id_max')->first();
        foreach ($data_produk_tampil as $data) {
            $this->LogHasilModel->save([
                'id_log_aktivitas' => $id_RekomendasiMax['id_max'],
                'id_alternatif' => $data['id_alternatif'],
            ]);
        };

        $data = [
            'title' => 'Hasil | SPK',
            'nama' => $nama,
            'alamat' => $alamat,
            'notel' => $notel,
            'email' => $email,
            'AlternatifModel' => $data_produk_tampil,
        ];

        return view('/pages/hasil.php', $data);
    }

    public function login()
    {
        $data = [
            'title' => 'Login | SPK',
        ];

        return view('/pages/login', $data);
    }

    public function login_proses()
    {
        $AdminModel = new \App\Models\AdminModel();
        $login = $this->request->getPOst('login');
        if ($login) {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');
            if ($username == '' or $password == '') {
                $err = "Username or Password cannot be empty!";
            }

            if (empty($err)) {
                $dataAdmin = $AdminModel->where("username", $username)->first();
                if ($dataAdmin == null) {
                    $err = "Invalid username or password!";
                } else if ($dataAdmin['password'] != $password) {
                    $err = "Invalid username or password!";
                }
            }

            if (empty($err)) {
                $sesiAdmin = [
                    'id' => $dataAdmin['id'],
                    'username' => $dataAdmin['username'],
                    'password' => $dataAdmin['password']
                ];
                session()->set($sesiAdmin);
                return redirect()->to('/admin/index');
            }

            if ($err) {
                session()->setFlashdata('username', $username);
                session()->setFlashdata('error', $err);
                return redirect()->to('/pages/login');
            }
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/pages/login');
    }

    public function lupa_password()
    {
        $data = [
            'title' => 'Lupa Password | SPK',
        ];

        return view('/pages/reset_password.php', $data);
    }

    public function cek_username()
    {
        $AdminModel = new \App\Models\AdminModel();
        $username = $this->request->getPost('username');

        $dataAdmin = $AdminModel->where("username", $username)->first();
        if ($dataAdmin == null) {
            $err = "Username tersebut tidak terdaftar!";
        }

        if (empty($err)) {
            $data = [
                'title' => 'Lupa Password | SPK',
                'username' => $username,
            ];
            return view('/pages/password_baru.php', $data);
        }

        if ($err) {
            session()->setFlashdata('username', $username);
            session()->setFlashdata('error', $err);
            return redirect()->to('/pages/lupa_password');
        }
    }

    public function ubah_password()
    {
        $id_admin = $this->AdminModel->select('id')->where('username', $this->request->getVar('username'))->first();
        $this->AdminModel->save([
            'id' => $id_admin['id'],
            'username' => $this->request->getVar('username'),
            'password' => $this->request->getVar('password'),
        ]);

        return redirect()->to('/pages/login');
    }
}
