<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    // Data contoh (tanpa database) agar proyek langsung jalan.
    private $data = [
        ['nim' => '23001', 'nama' => 'Andi',   'prodi' => 'Informatika',      'status' => 'Aktif'],
        ['nim' => '23002', 'nama' => 'Budi',   'prodi' => 'Sistem Informasi', 'status' => 'Aktif'],
        ['nim' => '23003', 'nama' => 'Citra',  'prodi' => 'Informatika',      'status' => 'Aktif'],
        ['nim' => '23004', 'nama' => 'Dewi',   'prodi' => 'Teknik Elektro',   'status' => 'Cuti'],
        ['nim' => '23005', 'nama' => 'Eko',    'prodi' => 'Teknik Sipil',     'status' => 'Aktif'],
        ['nim' => '23006', 'nama' => 'Fitri',  'prodi' => 'Informatika',      'status' => 'Cuti'],
    ];

    public function all()
    {
        return $this->data;
    }

    public function total()
    {
        return count($this->data);
    }

    public function total_prodi()
    {
        return count(array_unique(array_column($this->data, 'prodi')));
    }
}
