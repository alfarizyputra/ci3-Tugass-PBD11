<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    private $table = 'mahasiswa';

    // Mengambil semua data
    public function get_all()
    {
        return $this->db->order_by('id', 'DESC')
                        ->get($this->table)
                        ->result();
    }

    // Pencarian dan filter
    public function all($keyword = '', $prodi = '')
    {
        if ($keyword !== '') {
            $this->db->group_start();
            $this->db->like('nim', $keyword);
            $this->db->or_like('nama', $keyword);
            $this->db->group_end();
        }

        if ($prodi !== '') {
            $this->db->where('prodi', $prodi);
        }

        return $this->db->order_by('id', 'DESC')
                        ->get($this->table)
                        ->result();
    }

    // Mengambil data berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db
                    ->where('id', $id)
                    ->get($this->table)
                    ->row();
    }

    // Menambah mahasiswa
    public function tambah($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Update mahasiswa
    public function update_data($id, $data)
    {
        return $this->db
                    ->where('id', $id)
                    ->update($this->table, $data);
    }

    // Menghapus mahasiswa
    public function hapus($id)
    {
        return $this->db
                    ->where('id', $id)
                    ->delete($this->table);
    }

    // Menghitung jumlah mahasiswa
    public function total()
    {
        return $this->db->count_all($this->table);
    }

    // Menghitung jumlah program studi
    public function total_prodi()
    {
        return $this->db->distinct()
                        ->count_all_results($this->table);
    }
}