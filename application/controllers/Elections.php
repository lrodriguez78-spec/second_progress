<?php
class Elections extends CI_Controller {

    public function index()
    {
        $data['elections'] =
            $this->db->get('elections')->result();

        $this->load->view('elections', $data);
    }
}