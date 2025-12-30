<?php
class User_model extends CI_Model {
    public function store($user) {
        return $this->db->insert("tb_participantes", $user);
    }
}