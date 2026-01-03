<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_user();
        $this->load->model('Event_model');
        $this->load->model('Form_node_model');
        $this->load->model('Quota_model');
        $this->load->model('Registration_model');
        $this->load->library('form_validation');
    }

    private function check_user() {
        if (!$this->session->userdata('logged_in')) {
            redirect('index.php?c=auth');
        }
    }

    public function dashboard() {
        $data['events'] = $this->Event_model->get_upcoming();
        $data['my_registrations'] = $this->Registration_model->get_by_user($this->session->userdata('user_id'));
        $this->load->view('user/header');
        $this->load->view('user/dashboard', $data);
        $this->load->view('user/footer');
    }

    public function register($event_id = NULL) {
        if ($event_id === NULL) {
            $event_id = $this->input->get('id');
        }
        
        if (!$event_id) {
            $this->session->set_flashdata('error', 'Event ID is required');
            redirect('index.php?c=user&m=dashboard');
        }
        
        $event = $this->Event_model->get_by_id($event_id);
        if (!$event) {
            $this->session->set_flashdata('error', 'Event not found');
            redirect('index.php?c=user&m=dashboard');
        }

        $existing = $this->Registration_model->check_existing($event_id, $this->session->userdata('user_id'));
        if ($existing) {
            $this->session->set_flashdata('error', 'You have already registered for this event');
            redirect('index.php?c=user&m=dashboard');
        }

        $data['event'] = $event;
        $data['form_nodes'] = $this->Form_node_model->get_by_event($event_id);
        $data['user_role'] = $this->session->userdata('role');
        
        $quota = $this->Quota_model->get_by_event_and_role($event_id, $data['user_role']);
        $available_slots = $this->Quota_model->get_available_slots($event_id, $data['user_role']);
        
        $data['quota'] = $quota;
        $data['available_slots'] = $available_slots;
        $data['quota_full'] = ($quota && $available_slots <= 0);

        if ($this->input->post()) {
            foreach ($data['form_nodes'] as $node) {
                if ($node->required) {
                    $this->form_validation->set_rules('form_data[' . $node->field_name . ']', $node->label, 'required');
                }
            }

            if ($this->form_validation->run() == TRUE) {
                $form_data = $this->input->post('form_data');
                
                $status = 'pending';
                if ($data['quota_full']) {
                    $status = 'waitlisted';
                } else {
                    $this->load->model('Approval_band_model');
                    $approval_bands = $this->Approval_band_model->get_by_event($event_id);
                    if (empty($approval_bands)) {
                        $status = 'approved';
                    }
                }

                $registration_data = array(
                    'event_id' => $event_id,
                    'user_id' => $this->session->userdata('user_id'),
                    'status' => $status,
                    'form_data' => json_encode($form_data)
                );

                $registration_id = $this->Registration_model->create($registration_data);
                
                $this->session->set_flashdata('success', 'Registration submitted successfully. Status: ' . ucfirst($status));
                redirect('index.php?c=user&m=dashboard');
            }
        }

        $this->load->view('user/header');
        $this->load->view('user/register', $data);
        $this->load->view('user/footer');
    }
}

