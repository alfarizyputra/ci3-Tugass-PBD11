<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Mahasiswa_model', 'mhs');
        $this->load->helper('url');
    }

    // HALAMAN UTAMA
    public function index()
    {
        $this->load->view('mahasiswa/index');
    }


    // MENGAMBIL SEMUA DATA DAN PENCARIAN
    public function ajax_data()
    {
        $keyword = $this->input->get('keyword', TRUE);
        $prodi = $this->input->get('prodi', TRUE);

        $data = $this->mhs->all($keyword, $prodi);

        $hasil = array(
            'status' => true,
            'total' => count($data),
            'data' => $data
        );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }


    // MENCARI MAHASISWA BERDASARKAN ID
    public function get_mahasiswa($id = NULL)
    {
        if (!$id || !is_numeric($id)) {
            $hasil = array(
                'error' => 'ID mahasiswa tidak valid.'
            );
        } else {
            $mahasiswa = $this->mhs->get_by_id($id);

            if ($mahasiswa) {
                $hasil = $mahasiswa;
            } else {
                $hasil = array(
                    'error' => 'Data mahasiswa tidak ditemukan.'
                );
            }
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }


    // TAMBAH DATA MAHASISWA
    public function ajax_tambah()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $data = array(
            'nim' => trim($this->input->post('nim', TRUE)),
            'nama' => trim($this->input->post('nama', TRUE)),
            'email' => trim($this->input->post('email', TRUE)),
            'prodi' => trim($this->input->post('prodi', TRUE)),
            'status' => trim($this->input->post('status', TRUE))
        );

        if (
            empty($data['nim']) ||
            empty($data['nama']) ||
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
            empty($data['prodi']) ||
            empty($data['status'])
        ) {
            $this->kirim_json(false, 'Semua data harus diisi dengan benar.');
            return;
        }

        $berhasil = $this->mhs->tambah($data);

        if ($berhasil) {
            $this->kirim_json(true, 'Data mahasiswa berhasil ditambahkan.');
        } else {
            $this->kirim_json(false, 'Gagal menambahkan data. Periksa kemungkinan NIM sudah digunakan.');
        }
    }


    // UPDATE DATA MAHASISWA
    public function update()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $id = $this->input->post('id');

        $data = array(
            'nim' => trim($this->input->post('nim', TRUE)),
            'nama' => trim($this->input->post('nama', TRUE)),
            'email' => trim($this->input->post('email', TRUE))
        );

        if (!$id || !is_numeric($id)) {
            $this->kirim_json(false, 'ID mahasiswa tidak valid.');
            return;
        }

        if (
            empty($data['nim']) ||
            empty($data['nama']) ||
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
        ) {
            $this->kirim_json(false, 'NIM, nama, dan email harus diisi dengan benar.');
            return;
        }

        $mahasiswa = $this->mhs->get_by_id($id);

        if (!$mahasiswa) {
            $this->kirim_json(false, 'Data mahasiswa tidak ditemukan.');
            return;
        }

        $berhasil = $this->mhs->update_data($id, $data);

        if ($berhasil) {
            $this->kirim_json(true, 'Data mahasiswa berhasil diperbarui.');
        } else {
            $this->kirim_json(false, 'Gagal memperbarui data. Periksa apakah NIM sudah digunakan mahasiswa lain.');
        }
    }


    // HAPUS DATA MAHASISWA
    public function ajax_hapus()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $id = $this->input->post('id');

        if (!$id || !is_numeric($id)) {
            $this->kirim_json(false, 'ID mahasiswa tidak valid.');
            return;
        }

        $mahasiswa = $this->mhs->get_by_id($id);

        if (!$mahasiswa) {
            $this->kirim_json(false, 'Data mahasiswa tidak ditemukan.');
            return;
        }

        $berhasil = $this->mhs->hapus($id);

        if ($berhasil) {
            $this->kirim_json(true, 'Data mahasiswa berhasil dihapus.');
        } else {
            $this->kirim_json(false, 'Gagal menghapus data mahasiswa.');
        }
    }


    // FUNGSI MENGIRIM JSON
    private function kirim_json($status, $pesan)
    {
        $hasil = array(
            'status' => $status,
            'pesan' => $pesan
        );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
}