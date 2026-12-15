<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->login();
    }

    // ===== LOGIN =====
    public function login()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('nim', 'NIM', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header', ['title' => 'Login']);
            $this->load->view('auth/login');
            $this->load->view('templates/footer');
        } else {
            $nim      = $this->input->post('nim');
            $password = $this->input->post('password');
            $user     = $this->User_model->login($nim, $password);

            if ($user) {
                $session = [
                    'logged_in' => TRUE,
                    'user_id'   => $user->id,
                    'nim'       => $user->nim,
                    'nama'      => $user->nama,
                    'email'     => $user->email,
                    'role'      => $user->role,
                ];
                $this->session->set_userdata($session);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'NIM atau password salah!');
                redirect('auth/login');
            }
        }
    }

    // ===== REGISTER =====
    public function register()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('nim', 'NIM', 'required|is_unique[users.nim]');
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header', ['title' => 'Register']);
            $this->load->view('auth/register');
            $this->load->view('templates/footer');
        } else {
            $data = [
                'nim'      => $this->input->post('nim'),
                'nama'     => $this->input->post('nama'),
                'email'    => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role'     => 'mahasiswa',
            ];
            $this->User_model->register($data);
            $this->session->set_flashdata('success', 'Registrasi berhasil. Silakan login.');
            redirect('auth/login');
        }
    }

    // ===== LOGOUT =====
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }

    // ===== FORGOT PASSWORD =====
    public function forgot()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header', ['title' => 'Lupa Password']);
            $this->load->view('auth/forgot');
            $this->load->view('templates/footer');
        } else {
            $email = $this->input->post('email');
            $user  = $this->User_model->get_user('email', $email);

            if ($user) {
                $token     = bin2hex(random_bytes(32));
                $expiredAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
                $this->User_model->insert_reset($email, $token, $expiredAt);

                // Demo tanpa server email: link ditampilkan di layar
                $link = base_url('auth/reset?token=' . $token);
                $this->session->set_flashdata('reset_link', $link);
                $this->session->set_flashdata('success', 'Token reset dibuat. Gunakan link dalam 1 jam.');
            } else {
                $this->session->set_flashdata('error', 'Email tidak terdaftar.');
            }
            redirect('auth/forgot');
        }
    }

    // ===== RESET PASSWORD =====
    public function reset()
    {
        $token = $this->input->get('token');
        $reset = $this->User_model->get_reset($token);

        if (!$reset || strtotime($reset->expired_at) < time()) {
            show_error('Token reset tidak valid atau sudah kedaluwarsa.');
        }

        $this->form_validation->set_rules('password', 'Password Baru', 'required|min_length[6]');
        $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('templates/header', ['title' => 'Reset Password']);
            $this->load->view('auth/reset', ['token' => $token]);
            $this->load->view('templates/footer');
        } else {
            $hash = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            $this->User_model->update_password($reset->email, $hash);
            $this->User_model->delete_reset($reset->email);
            $this->session->set_flashdata('success', 'Password berhasil diubah. Silakan login.');
            redirect('auth/login');
        }
    }
}