<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {
    public function store() {
        $user = $this->input->post(); 
        
        $this->load->model('user_model');
        
        if ($this->user_model->store($user)) {
            echo "Bem-vindo ao circo! Dados salvos.";
        } else {
            echo "Caine diz: Algo deu errado na renderização!";
        }
    }
}