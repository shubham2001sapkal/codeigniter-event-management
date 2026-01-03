<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Approval_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function create($data) {
        $this->db->insert('approvals', $data);
        return $this->db->insert_id();
    }

    public function get_by_registration($registration_id) {
        $this->db->select('approvals.*, users.name as approver_name, approval_bands.band_order, approval_bands.role as band_role');
        $this->db->from('approvals');
        $this->db->join('users', 'users.id = approvals.approved_by');
        $this->db->join('approval_bands', 'approval_bands.id = approvals.band_id');
        $this->db->where('approvals.registration_id', $registration_id);
        $this->db->order_by('approval_bands.band_order', 'ASC');
        return $this->db->get()->result();
    }

    public function get_last_approval($registration_id) {
        $this->db->select('approvals.*, approval_bands.band_order');
        $this->db->from('approvals');
        $this->db->join('approval_bands', 'approval_bands.id = approvals.band_id');
        $this->db->where('approvals.registration_id', $registration_id);
        $this->db->where('approvals.decision', 'approved');
        $this->db->order_by('approval_bands.band_order', 'DESC');
        $this->db->limit(1);
        return $this->db->get()->row();
    }

    public function check_band_approved($registration_id, $band_id) {
        $this->db->where('registration_id', $registration_id);
        $this->db->where('band_id', $band_id);
        $this->db->where('decision', 'approved');
        return $this->db->get('approvals')->row();
    }
}

