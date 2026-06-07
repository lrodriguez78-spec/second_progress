<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student extends CI_Controller {

    public function dashboard()
    {
        // security check
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }

        $data['user'] = $this->db->get_where('users', [
            'id' => $this->session->userdata('user_id')
        ])->row();

        $this->load->view('student/dashboard', $data);
    }
}