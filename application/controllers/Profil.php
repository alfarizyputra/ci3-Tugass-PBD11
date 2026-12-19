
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

    // Halaman utama
    public function index()
    {
        $this->load->view('mahasiswa/index');
    }

    // Mengirim semua data dengan JSON
    public function ajax_data()
    {
        $keyword = trim((string) $this->input->get('keyword', TRUE));
        $prodi = trim((string) $this->input->get('prodi', TRUE));

        $data = $this->mhs->all($keyword, $prodi);

        $hasil = array(
            'status' => TRUE,
            'data' => $data,
            'total' => count($data)
        );

        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    // Pencarian berdasarkan ID
    public function get_mahasiswa($id = NULL)
    {
        $data = NULL;

        if (ctype_digit((string) $id) && (int) $id > 0) {
            $data = $this->mhs->get_by_id((int) $id);
        }

        if (!$data) {
            $hasil = array(
                'error' => 'Data mahasiswa tidak ditemukan'
            );
        } else {
            $hasil = $data;
        }

        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    // Tambah mahasiswa
    public function ajax_tambah()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $data = array(
            'nim' => trim((string) $this->input->post('nim', TRUE)),
            'nama' => trim((string) $this->input->post('nama', TRUE)),
            'email' => trim((string) $this->input->post('email', TRUE)),
            'prodi' => trim((string) $this->input->post('prodi', TRUE)),
            'status' => trim((string) $this->input->post('status', TRUE))
        );

        if (
            !preg_match('/^[0-9]{5,20}$/', $data['nim']) ||
            strlen($data['nama']) < 3 ||
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
            !in_array($data['prodi'], array(
                'Informatika',
                'Sistem Informasi',
                'Teknik Elektro',
                'Teknik Sipil'
            ), TRUE) ||
            !in_array($data['status'], array('Aktif', 'Cuti'), TRUE)
        ) {
            $this->output->set_status_header(422);
            $hasil = array(
                'status' => FALSE,
                'pesan' => 'Periksa kembali data yang dimasukkan.'
            );
        } elseif ($this->mhs->tambah($data)) {
            $hasil = array(
                'status' => TRUE,
                'pesan' => 'Data mahasiswa berhasil ditambahkan.'
            );
        } else {
            $this->output->set_status_header(409);
            $hasil = array(
                'status' => FALSE,
                'pesan' => 'NIM sudah digunakan atau data gagal disimpan.'
            );
        }

        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    // Update mahasiswa
    public function update()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $id = trim((string) $this->input->post('id', TRUE));

        $data = array(
            'nim' => trim((string) $this->input->post('nim', TRUE)),
            'nama' => trim((string) $this->input->post('nama', TRUE)),
            'email' => trim((string) $this->input->post('email', TRUE))
        );

        if (
            !ctype_digit($id) ||
            (int) $id < 1 ||
            strlen($data['nim']) < 5 ||
            strlen($data['nim']) > 20 ||
            strlen($data['nama']) < 3 ||
            !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
        ) {
            $this->output->set_status_header(422);
            $hasil = array(
                'status' => FALSE,
                'pesan' => 'Data tidak valid.'
            );
        } elseif (!$this->mhs->get_by_id((int) $id)) {
            $this->output->set_status_header(404);
            $hasil = array(
                'status' => FALSE,
                'pesan' => 'Data mahasiswa tidak ditemukan.'
            );
        } elseif ($this->mhs->update_data((int) $id, $data)) {
            $hasil = array(
                'status' => TRUE,
                'pesan' => 'Data mahasiswa berhasil diperbarui.'
            );
        } else {
            $this->output->set_status_header(409);
            $hasil = array(
                'status' => FALSE,
                'pesan' => 'NIM mungkin sudah digunakan atau data gagal diperbarui.'
            );
        }

        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }

    // Hapus mahasiswa
    public function ajax_hapus()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $id = trim((string) $this->input->post('id', TRUE));

        if (!ctype_digit($id) || (int) $id < 1) {
            $this->output->set_status_header(422);
            $hasil = array(
                'status' => FALSE,
                'pesan' => 'ID tidak valid.'
            );
        } elseif (!$this->mhs->hapus((int) $id)) {
            $this->output->set_status_header(404);
            $hasil = array(
                'status' => FALSE,
                'pesan' => 'Data tidak ditemukan.'
            );
        } else {
            $hasil = array(
                'status' => TRUE,
                'pesan' => 'Data mahasiswa berhasil dihapus.'
            );
        }

        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($hasil));
    }
}
