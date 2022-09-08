<?php
defined('BASEPATH') or exit('No direct script access allowed');

class TutorLogin extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('LoginModel');
		$this->load->model('MasterModel', 'mm');
		$this->load->helper('cookie');
		date_default_timezone_set("Asia/kolkata");
	}
	public function login()
	{
		if (isset($_SESSION['tutorLoggedIn'])) {
			redirect(base_url('tutor-dashboard'));
		} else {
			$this->load->view('tutor/login');
		}
	}

	public function signin()
	{
		//print_r($_POST);die;
		$hour = 3600 * 24 * 30;
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$res = $this->LoginModel->validateTutorLogin($username, $password);
		if ($res != false) {
			$newdata = array(
				'tutorloginid'  => $res->loginid,
				'tutorid'  => $res->id,
				'userid'  => $res->id,
				'role'     => $res->role,
				'tutorLoggedIn' => TRUE
			);
			$this->session->set_userdata($newdata);
			if (($this->input->post('remember_me') == 1) || ($this->input->post('remember_me') == 'on')) {
				$tutorLoggedIn = array(
					'name'   => 'tutorLoggedIn',
					'value'  => TRUE,
					'expire' => $hour,
					'secure' => TRUE
				);
				$this->input->set_cookie($tutorLoggedIn);
				$userid = array(
					'name'   => 'userid',
					'value'  => $res->id,
					'expire' => $hour,
					'secure' => TRUE
				);
				$this->input->set_cookie($userid);
			} else {
				$userid = array(
					'name'   => 'userid',
					'value'  => $res->id,
					'expire' => $hour,
					'secure' => TRUE
				);
				$this->input->set_cookie($userid);
			}
			$this->load->library('user_agent');
			$data['browser'] = $this->agent->browser();
			$data['browser_version'] = $this->agent->version();
			$data['os'] = $this->agent->platform();
			$data['ip_address'] = $this->input->ip_address();
			$data['last_login'] = date('Y-m-d H:i:s');
			$this->mm->updateData($data, $res->id, 'tbl_admin');
			$data['loggerid'] = $res->loginid;
			$this->mm->addData($data, 'tbl_logindetail');
			redirect(base_url('tutor-dashboard'));
		} else {
			$this->session->set_flashdata('error_msg', 'Username or Password is incorrect.');
			redirect(base_url('tutor-login'));
		}
	}
	public function SetCookie()
	{
		// printArray($_POST);
		// echo $hour = 3600 * 24 * 30;
		// die;
		$id = $this->input->cookie('userid');
		$res = $this->mm->getUserDetails($id);
		if ($res != false) {
			$newdata = array(
				'tutorloginid'  => $res->loginid,
				'tutorid'  => $res->id,
				'userid'  => $res->id,
				'tutorLoggedIn' => TRUE
			);
			$this->session->set_userdata($newdata);
			if (($this->input->post('remember_me') == 1) || ($this->input->post('remember_me') == 'on')) {
				$hour = 3600 * 24 * 30;
				$tutorLoggedIn = array(
					'name'   => 'tutorLoggedIn',
					'value'  => TRUE,
					'expire' => $hour,
					'secure' => TRUE
				);
				$this->input->set_cookie($tutorLoggedIn);
				$userid = array(
					'name'   => 'userid',
					'value'  => $res->id,
					'expire' => $hour,
					'secure' => TRUE
				);
				$this->input->set_cookie($userid);
			}
			$this->load->library('user_agent');
			$data['browser'] = $this->agent->browser();
			$data['browser_version'] = $this->agent->version();
			$data['os'] = $this->agent->platform();
			$data['ip_address'] = $this->input->ip_address();
			$data['last_login'] = date('Y-m-d H:i:s');
			$this->mm->updateData($data, $res->id, 'tbl_admin');
			$data['loggerid'] = $res->loginid;
			$this->mm->addData($data, 'tbl_logindetail');
			redirect(base_url('tutor-dashboard'));
		} else {
			$this->session->set_flashdata('error_msg', 'Username or Password is incorrect.');
			redirect(base_url('tutor-login'));
		}
	}

	public function logout()
	{
		unset($_SESSION);
		session_destroy();
		delete_cookie('tutorLoggedIn');
		delete_cookie('userid');
		redirect(base_url('TutorLogin/login'));
	}
	public function logoutTemp()
	{
		unset($_SESSION);
		session_destroy();
		echo $_SESSION['tutorLoggedIn'];
		echo "<br>";
		echo $_SESSION['userid'];
		redirect(base_url());
	}
}
