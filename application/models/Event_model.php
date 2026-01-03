<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Event_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function create($data) {
        $this->db->insert('events', $data);
        return $this->db->insert_id();
    }

    public function get_all() {
        $this->db->order_by('start_date', 'ASC');
        return $this->db->get('events')->result();
    }

    public function get_upcoming() {
        $this->db->where('start_date >=', date('Y-m-d'));
        $this->db->order_by('start_date', 'ASC');
        return $this->db->get('events')->result();
    }

    public function get_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('events')->row();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('events', $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('events');
    }
}

