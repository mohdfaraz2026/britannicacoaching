<?php
defined('BASEPATH') or exit('No direct script access allowed');

class CounsellorLogin extends CI_Controller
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
		if (isset($_SESSION['adminLoggedIn'])) {
			redirect(base_url('admin/index'));
		} else if (isset($_SESSION['counsellorLoggedIn'])) {
			redirect(base_url('Counsellor/index'));
		} else if (isset($_SESSION['employeeLoggedIn'])) {
			redirect(base_url('employee-dashboard'));
		} else if (isset($_SESSION['franchiseLoggedIn'])) {
			redirect(base_url('Franchise/index'));
		} else {
			$this->load->view('counsellor/login');
		}
	}

	public function signin()
	{
		// printArray($_POST);
		// echo $hour = 3600 * 24 * 30;
		// die;
		$hour = 3600 * 24 * 30;
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$res = $this->LoginModel->validateLogin2($username, $password);
		$count = $this->LoginModel->ccount($username, $password);
		if ($count > 0) {
			$newdata = array(
				'loginid'  => $res->loginid,
				'userid'  => $res->id,
				'role'     => $res->role,
				'counsellorLoggedIn' => TRUE
			);
			$this->session->set_userdata($newdata);
			if (($this->input->post('remember_me') == 1) || ($this->input->post('remember_me') == 'on')) {
				$counsellorLoggedIn = array(
					'name'   => 'counsellorLoggedIn',
					'value'  => TRUE,
					'expire' => $hour,
					'secure' => TRUE
				);
				$this->input->set_cookie($counsellorLoggedIn);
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
			redirect(base_url('counsellor/index'));
		} else {
			$this->session->set_flashdata('error_msg', 'Username or Password is incorrect.');
			redirect(base_url('CounsellorLogin/login'));
		}
	}
	public function SetCookie()
	{
		// printArray($_POST);
		// echo $hour = 3600 * 24 * 30;
		// die;
		$id = $this->input->cookie('userid');
		$res = $this->mm->getUserDetails($id);
		if ($res == TRUE) {
			$newdata = array(
				'loginid'  => $res->loginid,
				'userid'  => $res->id,
				'counsellorLoggedIn' => TRUE
			);
			$this->session->set_userdata($newdata);
			if (($this->input->post('remember_me') == 1) || ($this->input->post('remember_me') == 'on')) {
				$hour = 3600 * 24 * 3;
				$counsellorLoggedIn = array(
					'name'   => 'counsellorLoggedIn',
					'value'  => TRUE,
					'expire' => $hour,
					'secure' => TRUE
				);
				$this->input->set_cookie($counsellorLoggedIn);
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
			redirect(base_url('counsellor'));
		} else {
			$this->session->set_flashdata('error_msg', 'Username or Password is incorrect.');
			redirect(base_url('CounsellorLogin/login'));
		}
	}

	public function logout()
	{
		unset($_SESSION);
		session_destroy();
		delete_cookie('counsellorLoggedIn');
		delete_cookie('userid');
		redirect(base_url('CounsellorLogin/login'));
	}
	public function logoutTemp()
	{
		unset($_SESSION);
		session_destroy();
		echo $_SESSION['counsellorLoggedIn'];
		echo "<br>";
		echo $_SESSION['userid'];
		redirect(base_url());
	}
}
