<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Geral extends CI_Controller {

	public function index()
	{
		$this->load->view('layout/header');
		$this->load->view('layout/main');
		$this->load->view('layout/footer');

	}

	public function cadastrar_usuario()
	{
		$this->load->view('layout/header');
		$this->load->view('pages/form_cadastro');
		$this->load->view('layout/footer');

	}

	public function desistir(){
		$this->load->view('layout/header');
		$this->load->view('pages/erro_desistir');
		$this->load->view('layout/footer');
	}
}
