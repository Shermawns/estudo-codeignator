<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {
    public function store() {

        $user = $this->input->post(); 
        
        $this->load->model('user_model');
        
        $this->user_model->store($user);

        redirect('geral');
    }

	public function visualizar(){

        $this->load->model('user_model');

        $data['participantes'] = $this->user_model->get_all();

		$this->load->view('layout/header');
		$this->load->view('pages/lista_participantes', $data);
		$this->load->view('layout/footer');
	}
}