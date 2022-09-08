<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AdminLogin extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('LoginModel');
		$this->load->helper('cookie');
		$this->load->model('MasterModel', 'mm');
	}

	public function login()
	{
		if (isset($_SESSION['adminLoggedIn'])) {
			redirect(base_url('admin'));
		} else {
			$this->load->view('admin/login');
		}
	}

	public function signin()
	{
		//print_r($_POST);die;
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$res = $this->LoginModel->validateLogin($username, $password);
		$where = array('loginid' => $username, 'password' => $password, 'role' => 'admin');
		$count = $this->LoginModel->getCount($where, 'tbl_admin');
		if ($count > 0) {
			$newdata = array(
				'username'  => $res->loginid,
				'userid'     => $res->id,
				'role'     => $res->role,
				'adminLoggedIn' => TRUE
			);
			$this->session->set_userdata($newdata);
			if (($this->input->post('remember_me') == 1) || ($this->input->post('remember_me') == 'on')) {
				$hour = 3600 * 24 * 30;
				$adminLoggedIn = array(
					'name'   => 'adminLoggedIn',
					'value'  => TRUE,
					'expire' => $hour,
					'secure' => TRUE
				);
				$this->input->set_cookie($adminLoggedIn);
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
			redirect(base_url('admin'));
		} else {
			$this->session->set_flashdata('error_msg', 'Username or Password is incorrect.');
			redirect(base_url('AdminLogin/login'));
		}
	}
	public function SetCookie()
	{
		// printArray($_POST);
		// echo $hour = 3600 * 24 * 30;
		// die;
		$hour = 3600 * 24 * 30;
		$id = $this->input->cookie('userid');
		$res = $this->mm->getUserDetails($id);
		if ($res == TRUE) {
			$newdata = array(
				'username'  => $res->loginid,
				'userid'     => $res->id,
				'role'     => $res->role,
				'adminLoggedIn' => TRUE
			);
			$this->session->set_userdata($newdata);
			if (($this->input->post('remember_me') == 1) || ($this->input->post('remember_me') == 'on')) {
				$adminLoggedIn = array(
					'name'   => 'adminLoggedIn',
					'value'  => TRUE,
					'expire' => $hour,
					'secure' => TRUE
				);
				$this->input->set_cookie($adminLoggedIn);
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
			redirect(base_url('admin'));
		} else {
			$this->session->set_flashdata('error_msg', 'Username or Password is incorrect.');
			redirect(base_url('AdminLogin/login'));
		}
	}

	public function logout()
	{
		unset($_SESSION);
		session_destroy();
		delete_cookie('adminLoggedIn');
		delete_cookie('userid');
		redirect(base_url('AdminLogin/login'));
	}
	public function logoutTemp()
	{
		unset($_SESSION);
		session_destroy();
		echo $_SESSION['adminLoggedIn'];
		echo "<br>";
		echo $_SESSION['userid'];
		redirect(base_url());
	}
}
