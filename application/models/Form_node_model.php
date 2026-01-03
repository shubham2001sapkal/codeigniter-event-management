<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form_node_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function create($data) {
        $this->db->insert('form_nodes', $data);
        return $this->db->insert_id();
    }

    public function get_by_event($event_id) {
        $this->db->where('event_id', $event_id);
        $this->db->order_by('id', 'ASC');
        return $this->db->get('form_nodes')->result();
    }

    public function delete_by_event($event_id) {
        $this->db->where('event_id', $event_id);
        return $this->db->delete('form_nodes');
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('form_nodes');
    }
}

