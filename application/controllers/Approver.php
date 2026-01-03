<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Approver extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_approver();
        $this->load->model('Registration_model');
        $this->load->model('Approval_model');
        $this->load->model('Approval_band_model');
        $this->load->model('Event_model');
        $this->load->model('Quota_model');
        $this->load->library('form_validation');
    }

    private function check_approver() {
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php?c=auth');
        }
        $role = $this->session->userdata('role');
        if (!in_array($role, array('manager', 'director'))) {
            redirect('index.php?c=user&m=dashboard');
        }
    }

    public function dashboard() {
        $user_role = $this->session->userdata('role');
        $data['registrations'] = $this->Registration_model->get_pending_for_approver($user_role);
        $data['events'] = $this->Event_model->get_all();
        
        $this->load->view('approver/header');
        $this->load->view('approver/dashboard', $data);
        $this->load->view('approver/footer');
    }

    public function view_registrations($event_id = NULL) {
        if ($event_id === NULL) {
            $event_id = $this->input->get('event_id');
        }
        
        $user_role = $this->session->userdata('role');
        $data['registrations'] = $this->Registration_model->get_pending_for_approver($user_role, $event_id);
        $data['event_id'] = $event_id;
        $data['events'] = $this->Event_model->get_all();
        
        $this->load->view('approver/header');
        $this->load->view('approver/registrations', $data);
        $this->load->view('approver/footer');
    }

    public function approve($registration_id = NULL) {
        if ($registration_id === NULL) {
            $registration_id = $this->input->get('id');
        }
        $registration = $this->Registration_model->get_by_id($registration_id);
        if (!$registration) {
            show_404();
        }

        $user_role = $this->session->userdata('role');
        $user_id = $this->session->userdata('user_id');

        // Get approval bands for this event
        $approval_bands = $this->Approval_band_model->get_by_event($registration->event_id);
        
        // Find the current band that needs approval
        $current_band = NULL;
        foreach ($approval_bands as $band) {
            if ($band->role == $user_role) {
                // Check if previous bands are approved
                $can_approve = true;
                if ($band->band_order > 1) {
                    // Check all previous bands
                    for ($i = 1; $i < $band->band_order; $i++) {
                        $prev_band = NULL;
                        foreach ($approval_bands as $b) {
                            if ($b->band_order == $i) {
                                $prev_band = $b;
                                break;
                            }
                        }
                        if ($prev_band) {
                            $prev_approved = $this->Approval_model->check_band_approved($registration_id, $prev_band->id);
                            if (!$prev_approved) {
                                $can_approve = false;
                                break;
                            }
                        }
                    }
                }
                
                if ($can_approve) {
                    // Check if already approved by this band
                    $existing = $this->Approval_model->check_band_approved($registration_id, $band->id);
                    if (!$existing) {
                        $current_band = $band;
                        break;
                    }
                }
            }
        }

        if (!$current_band) {
            $this->session->set_flashdata('error', 'You cannot approve this registration at this time');
            redirect('index.php?c=approver&m=dashboard');
        }

        if ($this->input->post()) {
            $decision = $this->input->post('decision');
            $remarks = $this->input->post('remarks');

            // Create approval record
            $approval_data = array(
                'registration_id' => $registration_id,
                'approved_by' => $user_id,
                'band_id' => $current_band->id,
                'decision' => $decision,
                'remarks' => $remarks
            );
            $this->Approval_model->create($approval_data);

            // Check if this is the last band
            $next_band = $this->Approval_band_model->get_next_band($registration->event_id, $current_band->band_order);
            
            if ($decision == 'approved') {
                if (!$next_band) {
                    // Last band approved, finalize registration
                    $this->Registration_model->update_status($registration_id, 'approved');
                }
                // If there's a next band, status remains pending
            } else {
                // Rejected
                $this->Registration_model->update_status($registration_id, 'rejected');
            }

            $this->session->set_flashdata('success', 'Registration ' . $decision . ' successfully');
            redirect('index.php?c=approver&m=dashboard');
        }

        $data['registration'] = $registration;
        $data['current_band'] = $current_band;
        $data['approval_history'] = $this->Approval_model->get_by_registration($registration_id);
        
        $this->load->view('approver/header');
        $this->load->view('approver/approve', $data);
        $this->load->view('approver/footer');
    }
}

