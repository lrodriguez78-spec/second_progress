<?php
class Election_model extends CI_Model {

    public function get_latest()
    {
        return $this->db
            ->order_by('id', 'DESC')
            ->get('adssu_election')
            ->row();
    }
}