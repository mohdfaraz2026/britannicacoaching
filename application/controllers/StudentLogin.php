<?php
defined('BASEPATH') or exit('No direct script access allowed');

class StudentLogin extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('LoginModel');
		$this->load->model('MasterModel', 'mm');
		date_default_timezone_set("Asia/kolkata");
	}
	public function login()
	{
		if (isset($_SESSION['studentLoggedIn'])) {
			redirect(base_url('student-dashboard'));
		} else {
			$this->load->view('student/login');
		}
	}

	public function signin()
	{
		//print_r($_POST);die;
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$res = $this->LoginModel->validateStudentLogin($username, $password);
		if ($res == true) {
			$newdata = array(
				'studentloginid'  => $res->loginid,
				'loginid'  => $res->loginid,
				'studentid'  => $res->id,
				'userid'  => $res->id,
				'studentLoggedIn' => TRUE
			);
			$login_count = $res->login_count + 1;
			$this->session->set_userdata($newdata);
			$this->load->library('user_agent');
			$data['browser'] = $this->agent->browser();
			$data['browser_version'] = $this->agent->version();
			$data['os'] = $this->agent->platform();
			$data['ip_address'] = $this->input->ip_address();
			$data['last_login'] = date('Y-m-d H:i:s');
			$data['login_count'] = $login_count;
			$this->mm->updateData($data, $res->id, 'tbl_users');
			$data['loggerid'] = $res->loginid;
			$this->mm->addData($data, 'tbl_logindetail');
			redirect(base_url('student-dashboard'));
		} else {
			$this->session->set_flashdata('error_msg', 'Username or Password is incorrect.');
			redirect(base_url('student-login'));
		}
	}

	public function logout()
	{
		unset($_SESSION);
		session_destroy();
		redirect(base_url('student-login'));
	}
}
