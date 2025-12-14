<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_data extends CI_Model {
    
    public function get_data($table) {
        return $this->db->get($table);
    }

    public function get_where($table, $where) {
        return $this->db->get_where($table, $where);
    }

    public function insert_data($table, $data) {
        $this->db->insert($table, $data);
        return $this->db->insert_id();
    }

    // TAMBAHAN BARU UNTUK EDIT
    public function update_data($where, $data, $table) {
        $this->db->where($where);
        $this->db->update($table, $data);
    }

    // TAMBAHAN BARU UNTUK HAPUS
    public function delete_data($where, $table) {
        $this->db->where($where);
        $this->db->delete($table);
    }
}