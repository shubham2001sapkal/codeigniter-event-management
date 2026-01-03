<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quota_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function create($data) {
        $this->db->insert('quotas', $data);
        return $this->db->insert_id();
    }

    public function get_by_event($event_id) {
        $this->db->where('event_id', $event_id);
        return $this->db->get('quotas')->result();
    }

    public function get_by_event_and_role($event_id, $role) {
        $this->db->where('event_id', $event_id);
        $this->db->where('role', $role);
        return $this->db->get('quotas')->row();
    }

    public function delete_by_event($event_id) {
        $this->db->where('event_id', $event_id);
        return $this->db->delete('quotas');
    }

    public function get_available_slots($event_id, $role) {
        $quota = $this->get_by_event_and_role($event_id, $role);
        if (!$quota) {
            return 0;
        }

        $this->db->where('event_id', $event_id);
        $this->db->where('status', 'approved');
        $this->db->join('users', 'users.id = registrations.user_id');
        $this->db->where('users.role', $role);
        $count = $this->db->count_all_results('registrations');

        return max(0, $quota->max_participants - $count);
    }
}

