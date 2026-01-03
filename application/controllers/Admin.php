<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_admin();
        $this->load->model('Event_model');
        $this->load->model('Form_node_model');
        $this->load->model('Quota_model');
        $this->load->model('Approval_band_model');
        $this->load->library('form_validation');
    }

    private function check_admin() {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('index.php?c=auth');
        }
    }

    public function dashboard() {
        $data['events'] = $this->Event_model->get_all();
        $this->load->view('admin/header');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/footer');
    }

    public function create_event() {
        if ($this->input->post()) {
            $this->form_validation->set_rules('name', 'Event Name', 'required');
            $this->form_validation->set_rules('description', 'Description', 'required');
            $this->form_validation->set_rules('start_date', 'Start Date', 'required');
            $this->form_validation->set_rules('end_date', 'End Date', 'required');

            if ($this->form_validation->run() == TRUE) {
                $event_data = array(
                    'name' => $this->input->post('name'),
                    'description' => $this->input->post('description'),
                    'start_date' => $this->input->post('start_date'),
                    'end_date' => $this->input->post('end_date')
                );
                
                $event_id = $this->Event_model->create($event_data);
                
                $form_nodes = $this->input->post('form_nodes');
                if ($form_nodes) {
                    foreach ($form_nodes as $node) {
                        if (!empty($node['label']) && !empty($node['field_name'])) {
                            $node_data = array(
                                'event_id' => $event_id,
                                'label' => $node['label'],
                                'field_name' => $node['field_name'],
                                'field_type' => $node['field_type'] ?? 'text',
                                'field_options' => !empty($node['field_options']) ? $node['field_options'] : NULL,
                                'required' => isset($node['required']) ? 1 : 0
                            );
                            $this->Form_node_model->create($node_data);
                        }
                    }
                }

                $quotas = $this->input->post('quotas');
                if ($quotas) {
                    foreach ($quotas as $quota) {
                        if (!empty($quota['role']) && !empty($quota['max_participants'])) {
                            $quota_data = array(
                                'event_id' => $event_id,
                                'role' => $quota['role'],
                                'max_participants' => $quota['max_participants']
                            );
                            $this->Quota_model->create($quota_data);
                        }
                    }
                }

                $approval_bands = $this->input->post('approval_bands');
                if ($approval_bands) {
                    foreach ($approval_bands as $band) {
                        if (!empty($band['role'])) {
                            $band_data = array(
                                'event_id' => $event_id,
                                'band_order' => $band['band_order'],
                                'role' => $band['role']
                            );
                            $this->Approval_band_model->create($band_data);
                        }
                    }
                }

                $this->session->set_flashdata('success', 'Event created successfully');
                redirect('index.php?c=admin&m=dashboard');
            }
        }

        $this->load->view('admin/header');
        $this->load->view('admin/create_event');
        $this->load->view('admin/footer');
    }

    public function edit_event($id = NULL) {
        if ($id === NULL) {
            $id = $this->input->get('id');
        }
        $data['event'] = $this->Event_model->get_by_id($id);
        if (!$data['event']) {
            show_404();
        }

        $data['form_nodes'] = $this->Form_node_model->get_by_event($id);
        $data['quotas'] = $this->Quota_model->get_by_event($id);
        $data['approval_bands'] = $this->Approval_band_model->get_by_event($id);

        if ($this->input->post()) {
            $this->form_validation->set_rules('name', 'Event Name', 'required');
            $this->form_validation->set_rules('description', 'Description', 'required');
            $this->form_validation->set_rules('start_date', 'Start Date', 'required');
            $this->form_validation->set_rules('end_date', 'End Date', 'required');

            if ($this->form_validation->run() == TRUE) {
                $event_data = array(
                    'name' => $this->input->post('name'),
                    'description' => $this->input->post('description'),
                    'start_date' => $this->input->post('start_date'),
                    'end_date' => $this->input->post('end_date')
                );
                
                $this->Event_model->update($id, $event_data);
                
                $this->Form_node_model->delete_by_event($id);
                $this->Quota_model->delete_by_event($id);
                $this->Approval_band_model->delete_by_event($id);

                $form_nodes = $this->input->post('form_nodes');
                if ($form_nodes) {
                    foreach ($form_nodes as $node) {
                        if (!empty($node['label']) && !empty($node['field_name'])) {
                            $node_data = array(
                                'event_id' => $id,
                                'label' => $node['label'],
                                'field_name' => $node['field_name'],
                                'field_type' => $node['field_type'] ?? 'text',
                                'field_options' => !empty($node['field_options']) ? $node['field_options'] : NULL,
                                'required' => isset($node['required']) ? 1 : 0
                            );
                            $this->Form_node_model->create($node_data);
                        }
                    }
                }

                $quotas = $this->input->post('quotas');
                if ($quotas) {
                    foreach ($quotas as $quota) {
                        if (!empty($quota['role']) && !empty($quota['max_participants'])) {
                            $quota_data = array(
                                'event_id' => $id,
                                'role' => $quota['role'],
                                'max_participants' => $quota['max_participants']
                            );
                            $this->Quota_model->create($quota_data);
                        }
                    }
                }

                $approval_bands = $this->input->post('approval_bands');
                if ($approval_bands) {
                    foreach ($approval_bands as $band) {
                        if (!empty($band['role'])) {
                            $band_data = array(
                                'event_id' => $id,
                                'band_order' => $band['band_order'],
                                'role' => $band['role']
                            );
                            $this->Approval_band_model->create($band_data);
                        }
                    }
                }

                $this->session->set_flashdata('success', 'Event updated successfully');
                redirect('index.php?c=admin&m=dashboard');
            }
        }

        $this->load->view('admin/header');
        $this->load->view('admin/edit_event', $data);
        $this->load->view('admin/footer');
    }

    public function delete_event($id = NULL) {
        if ($id === NULL) {
            $id = $this->input->get('id');
        }
        $this->Event_model->delete($id);
        $this->session->set_flashdata('success', 'Event deleted successfully');
        redirect('index.php?c=admin&m=dashboard');
    }
}

