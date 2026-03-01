<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student_model extends CI_Model {

    private $table = 'students';

    public function all() {
        return $this->db->order_by('id', 'DESC')->get($this->table)->result();
    }

    public function find($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    public function exists_matricule($matricule, $ignore_id = null) {
        $this->db->where('matricule', $matricule);
        if ($ignore_id !== null) $this->db->where('id !=', $ignore_id);
        return $this->db->count_all_results($this->table) > 0;
    }
}
