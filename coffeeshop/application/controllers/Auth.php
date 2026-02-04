<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('auth_model');
        $this->load->library('form_validation');
    }

    public function login() {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->auth_model->check_login($username, $password);

            if ($user) {
                $user_data = array(
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'is_admin' => $user->is_admin,
                    'logged_in' => TRUE
                );
                $this->session->set_userdata($user_data);
                redirect('coffeeshop');
            } else {
                $this->session->set_flashdata('login_error', 'Invalid username or password');
                redirect('auth/login');
            }
        }
    }

    public function logout() {
        $this->session->unset_userdata('logged_in');
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('is_admin');
        redirect('/');
    }
}

