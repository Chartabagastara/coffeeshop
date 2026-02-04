<?php


defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_coffeeshop');
	}

	public function index()
	{
		$data = array(
			'title'=>'Home',
		'isi'=>'v_home',
		'coffee_shops'=>$this->m_coffeeshop->get_all_coffee_shops()
	);

	$this->load->view('layout/v_wrapper',$data,FALSE);
	
	}

}

