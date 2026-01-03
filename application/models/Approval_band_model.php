<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Approval_band_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function create($data) {
        $this->db->insert('approval_bands', $data);
        return $this->db->insert_id();
    }

    public function get_by_event($event_id) {
        $this->db->where('event_id', $event_id);
        $this->db->order_by('band_order', 'ASC');
        return $this->db->get('approval_bands')->result();
    }

    public function get_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('approval_bands')->row();
    }

    public function delete_by_event($event_id) {
        $this->db->where('event_id', $event_id);
        return $this->db->delete('approval_bands');
    }

    public function get_next_band($event_id, $current_band_order) {
        $this->db->where('event_id', $event_id);
        $this->db->where('band_order >', $current_band_order);
        $this->db->order_by('band_order', 'ASC');
        $this->db->limit(1);
        return $this->db->get('approval_bands')->row();
    }
}

