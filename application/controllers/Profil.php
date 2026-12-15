<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends CI_Controller
{
    public function index()
    {
        $data['title'] = 'Profil';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar');
        $this->load->view('templates/sidebar');
        $this->load->view('profil/index');
        $this->load->view('templates/footer');
        $this->load->view('templates/scripts');
    }
}
