<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('auth/login');
        }
    }

    public function index()
    {
        $this->load->view('templates/header', ['title' => 'Dashboard']);
        $this->load->view('dashboard/index');
        $this->load->view('templates/footer');
    }
}
