<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form extends CI_Controller
{
    public function index()
    {
        $this->form_validation->set_rules('nim', 'NIM', 'required|numeric|min_length[5]|max_length[10]',
            ['required' => '{field} wajib diisi.', 'numeric' => '{field} harus berupa angka.',
             'min_length' => '{field} minimal {param} digit.', 'max_length' => '{field} maksimal {param} digit.']);
        $this->form_validation->set_rules('nama', 'Nama', 'required|min_length[3]',
            ['required' => '{field} wajib diisi.', 'min_length' => '{field} minimal {param} karakter.']);
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email',
            ['required' => '{field} wajib diisi.', 'valid_email' => 'Format {field} tidak valid.']);
        $this->form_validation->set_rules('prodi', 'Program Studi', 'required',
            ['required' => '{field} wajib dipilih.']);
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[Aktif,Cuti]',
            ['required' => '{field} wajib dipilih.', 'in_list' => '{field} tidak valid.']);
        $this->form_validation->set_error_delimiters('', '');

        $data['title']   = 'Form Mahasiswa';
        $data['success'] = FALSE;

        if ($this->input->method() === 'post' && $this->form_validation->run() === TRUE) {
            // Di sini normalnya data disimpan lewat model ke database.
            $data['success'] = TRUE;
            $_POST = [];
            $this->form_validation->reset_validation();
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar');
        $this->load->view('templates/sidebar');
        $this->load->view('form/index', $data);
        $this->load->view('templates/footer');
        $this->load->view('templates/scripts');
    }
}
