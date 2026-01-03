<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Registration_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function create($data) {
        $this->db->insert('registrations', $data);
        return $this->db->insert_id();
    }

    public function get_by_id($id) {
        $this->db->select('registrations.*, events.name as event_name, users.name as user_name, users.email as user_email, users.role as user_role');
        $this->db->from('registrations');
        $this->db->join('events', 'events.id = registrations.event_id');
        $this->db->join('users', 'users.id = registrations.user_id');
        $this->db->where('registrations.id', $id);
        return $this->db->get()->row();
    }

    public function get_by_user($user_id) {
        $this->db->select('registrations.*, events.name as event_name, events.start_date, events.end_date');
        $this->db->from('registrations');
        $this->db->join('events', 'events.id = registrations.event_id');
        $this->db->where('registrations.user_id', $user_id);
        $this->db->order_by('registrations.registered_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_pending_for_approver($user_role, $event_id = NULL) {
        $this->db->select('registrations.*, events.name as event_name, users.name as user_name, users.email as user_email, users.role as user_role');
        $this->db->from('registrations');
        $this->db->join('events', 'events.id = registrations.event_id');
        $this->db->join('users', 'users.id = registrations.user_id');
        $this->db->join('approval_bands', 'approval_bands.event_id = registrations.event_id');
        $this->db->where('registrations.status', 'pending');
        $this->db->where('approval_bands.role', $user_role);
        
        if ($event_id) {
            $this->db->where('registrations.event_id', $event_id);
        }

        $this->db->group_start();
        $this->db->where('approval_bands.band_order', 1);
        $this->db->or_group_start();
        $this->db->where('approval_bands.band_order >', 1);
        $this->db->group_end();
        $this->db->group_end();

        $this->db->group_by('registrations.id');
        $this->db->order_by('registrations.registered_at', 'ASC');
        
        return $this->db->get()->result();
    }

    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('registrations', array('status' => $status));
    }

    public function check_existing($event_id, $user_id) {
        $this->db->where('event_id', $event_id);
        $this->db->where('user_id', $user_id);
        return $this->db->get('registrations')->row();
    }
}

