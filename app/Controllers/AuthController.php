<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use App\Models\AnggotaModel;
use App\Models\IdentitasModel;

class AuthController extends BaseController
{
    protected $anggotaModel;
    protected $identitasModel;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
        $this->identitasModel = new IdentitasModel();
    }

    // HOMEPAGE 
    public function homepage()
    {
        $data = [
            'page_title' => 'Home | MTs. Al-Mu’min',
            'identitas_app' => $this->identitasModel->findAll(),
        ];

        return view('homepage', $data);
    }

    // LOGIN
    public function portal()
    {
        $data['page_title'] = 'E-Library | Portal';

        return view('auth/portalView', $data);
    }
    public function loginAnggota()
    {
        $data['page_title'] = 'E-Library | Login Anggota';

        if (session()->get('peran') == 'Anggota') {
            return redirect()->to('/anggota/dashboard');
        }

        return view('auth/loginViewAnggota', $data);
    }
    public function loginAdmin()
    {
        $data['page_title'] = 'E-Library | Login Admin';

        if (session()->get('peran') == 'Admin') {
            return redirect()->to('/admin/dashboard');
        }

        return view('auth/loginViewAdmin', $data);
    }

    // REGISTER
    public function register()
    {
        $data['page_title'] = 'E-Library | Register';

        if ($this->request->getMethod() == 'POST') {
            $nism = $this->request->getPost('nism');
            $fullname = $this->request->getPost('fullname');
            $password = $this->request->getPost('password');
            $kelas = $this->request->getPost('kelas');

            if (!$password || !$fullname || !$nism || !$kelas) {
                return redirect()->back()->with('msg', 'All fields are required');
            }

            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $data = [
                'nism' => $nism,
                'kode_anggota' => $this->anggotaModel->generateKodeAnggota(),
                'fullname' => $fullname,
                'password' => $hashedPassword,
                'kelas' => $kelas,
                'peran' => 'Anggota',
                'terakhir_login' => null,
                'foto_anggota' => 'no-profil.png'
            ];

            $this->anggotaModel->insert($data);
            session()->setFlashdata('register_success', 'Pendaftaran berhasil, silakan login.');
            return redirect()->to(base_url('login/anggota'));
        }

        helper(['form']);
        echo view('auth/registerView', $data);
    }

    // AUTH
    public function authenticate()
    {
        $session = session();
        $nism = $this->request->getPost('nism');
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Check Anggota
        $modelAnggota = new AnggotaModel();
        $anggota = $modelAnggota->getUserByNISM($nism);

        // Check Admin
        $modelAdmin = new AdminModel();
        $admin = $modelAdmin->getAdminByUsername($username);

        if ($anggota && password_verify($password, $anggota['password'])) {
            $this->setUserSession($anggota);
            $this->updateLastLogin($anggota['id_anggota'], $modelAnggota);
            $ImgAnggota = $modelAnggota->find($anggota['id_anggota'])['foto_anggota'];
            if ($ImgAnggota == '') {
                $modelAnggota->update($anggota['id_anggota'], ['foto_anggota' => 'no-profil.png']);
                $ses_data = ['foto_anggota' => "no-profil.png"];
                $session->set($ses_data);
            }
            $session->setFlashdata('msg', "Hai 👋, " . $anggota['fullname'] . ", selamat datang kembali 😊");
            return redirect()->to(base_url('anggota/dashboard'));
        } elseif ($admin && password_verify($password, $admin['password'])) {
            $this->setUserSession($admin);
            $this->updateLastLogin($admin['id_admin'], $modelAdmin);
            $session->setFlashdata('msg', "Selamat Datang kembali, $username 😊");
            return redirect()->to(base_url('admin/dashboard'));
        } else {
            // Invalid login
            $session->setFlashdata('msg', 'Username or Password is incorrect');
            if ($this->request->getPost('role') == 'Anggota') {
                return redirect()->to(base_url('/login/anggota'));
            } else {
                return redirect()->to(base_url('/login/admin'));
            }
        }
    }
    private function setUserSession($user)
    {
        $session = session();

        $ses_data = [
            'nism' => $user['nism'] ?? '',
            'id' => $user['id_anggota'] ?? $user['id_admin'],
            'fullname' => $user['fullname'],
            'peran' => $user['peran'],
            'terakhir_login' => date('H:i d-m-Y', strtotime($user['terakhir_login'])),
            'isLoggedIn' => TRUE
        ];

        if (array_key_exists('username', $user)) {
            $ses_data['username'] = $user['username'];
        }
        if (array_key_exists('foto_anggota', $user)) {
            $ses_data['foto_anggota'] = $user['foto_anggota'];
        } else {
            $ses_data['foto_admin'] = $user['foto_admin'];
        }
        $session->set($ses_data);
    }
    private function updateLastLogin($id, $model)
    {
        $terakhir_login = date('Y-m-d H:i:s', strtotime('now'));
        $model->update($id, ['terakhir_login' => $terakhir_login]);
    }

    // LOGOUT
    public function logout()
    {
        $session = session();
        if ($session->get('peran') == 'Anggota') {
            $session->destroy();
            return redirect()->to(base_url('/login/anggota'));
        } else {
            $session->destroy();
            return redirect()->to(base_url('/login/admin'));
        }
    }
}
