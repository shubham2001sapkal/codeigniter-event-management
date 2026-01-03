<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function index() {
        if ($this->session->userdata('logged_in')) {
            redirect($this->get_redirect_url());
        }
        $this->load->view('auth/login');
    }

    public function login() {
        if ($this->session->userdata('logged_in')) {
            redirect($this->get_redirect_url());
        }

        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login');
        } else {
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            
            $user = $this->User_model->authenticate($email, $password);
            
            if ($user) {
                $session_data = array(
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'logged_in' => TRUE
                );
                $this->session->set_userdata($session_data);
                redirect($this->get_redirect_url());
            } else {
                $this->session->set_flashdata('error', 'Invalid email or password');
                redirect('index.php?c=auth');
            }
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('index.php?c=auth');
    }

    private function get_redirect_url() {
        $role = $this->session->userdata('role');
        switch ($role) {
            case 'admin':
                return 'index.php?c=admin&m=dashboard';
            case 'manager':
            case 'director':
                return 'index.php?c=approver&m=dashboard';
            default:
                return 'index.php?c=user&m=dashboard';
        }
    }
}

