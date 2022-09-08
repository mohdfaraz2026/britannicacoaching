<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('MasterModel', 'mm');
		$this->load->library('pagination');
		$this->load->helper('text');
		$this->load->helper('url');
		$this->load->helper('cookie');
		$this->load->library('session');
		$this->load->library('csvimport');
		date_default_timezone_set("Asia/kolkata");

		if (!isset($_SESSION['adminLoggedIn'])) {
			if (is_null(get_cookie('adminLoggedIn'))) {
				redirect(base_url('admin-login'));
			} else {
				redirect(base_url('AdminLogin/SetCookie'));
			}
		}
	}
	public function cname()
	{
		return $cn = 'Admin';
	}
	public function export_csv()
	{
		// file name 
		$filename = 'leads_' . date('Ymd_His') . '.csv';
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv; ");
		// get data 
		$usersData = $this->mm->getXLData('tbl_users');
		// file creation 
		$file = fopen('php://output', 'w');
		$header = array("name", "father", "mother", "email", "mobile", "city", "state", "country", "intrested_course", "source", "lead_type");
		fputcsv($file, $header);
		foreach ($usersData as $key => $line) {
			fputcsv($file, $line);
		}
		fclose($file);
		exit;
	}
	public function agent_export_csv()
	{
		// file name 
		$whr = array('userid' => $this->uri->segment(3));
		$filename = $this->uri->segment(3) . '_' . date('Ymd_His') . '.csv';
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv; ");
		// get data 
		$usersData = $this->mm->getXLData2($whr, 'tbl_users');
		// file creation 
		$file = fopen('php://output', 'w');
		$header = array("name", "father", "mother", "email", "mobile", "city", "state", "country", "intrested_course", "source", "lead_type");
		fputcsv($file, $header);
		foreach ($usersData as $key => $line) {
			fputcsv($file, $line);
		}
		fclose($file);
		exit;
	}
	public function export_csv2()
	{
		// file name 
		$whr = array('lead_type' => $this->uri->segment(3));
		$filename = 'leads_' . date('Ymd_His') . '.csv';
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv; ");
		// get data 
		$usersData = $this->mm->getXLData2($whr, 'tbl_users');
		// file creation 
		$file = fopen('php://output', 'w');
		$header = array("name", "father", "mother", "email", "mobile", "city", "state", "country", "intrested_course", "source", "lead_type");
		fputcsv($file, $header);
		foreach ($usersData as $key => $line) {
			fputcsv($file, $line);
		}
		fclose($file);
		exit;
	}
	public function asign_export_csv2()
	{
		// file name 
		$whr = array('lead_type' => $this->uri->segment(3));
		$filename = 'leads_' . date('Ymd_His') . '.csv';
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv; ");
		// get data 
		$usersData = $this->mm->getXLData2($whr, 'tbl_users');
		// file creation 
		$file = fopen('php://output', 'w');
		$header = array("name", "father", "mother", "email", "mobile", "city", "state", "country", "intrested_course", "source", "lead_type");
		fputcsv($file, $header);
		foreach ($usersData as $key => $line) {
			fputcsv($file, $line);
		}
		fclose($file);
		exit;
	}
	public function export_csv3()
	{
		// file name 
		if (isset($_SESSION['program'])) {
			$whr['intrested_course'] = $_SESSION['program'];
		}
		if (isset($_SESSION['state'])) {
			$whr['state'] = $_SESSION['state'];
		}
		if (isset($_SESSION['country'])) {
			$whr['country'] = $_SESSION['country'];
		}
		$filename = 'leads_' . date('Ymd_His') . '.csv';
		header("Content-Description: File Transfer");
		header("Content-Disposition: attachment; filename=$filename");
		header("Content-Type: application/csv; ");
		// get data 
		$usersData = $this->mm->getXLData2($whr, 'tbl_users');
		// file creation 
		$file = fopen('php://output', 'w');
		$header = array("name", "father", "mother", "email", "mobile", "city", "state", "country", "intrested_course", "source", "lead_type");
		fputcsv($file, $header);
		foreach ($usersData as $key => $line) {
			fputcsv($file, $line);
		}
		fclose($file);
		exit;
	}
	public function generateId2($pre, $tbl)
	{
		$randomString = rand(100, 99999999);
		$lgid = $pre . $randomString;
		$where = array('loginid' => $lgid);
		$clgid = $this->mm->getCount($where, $tbl);
		if ($clgid > 0) {
			$this->generateId2($pre, $tbl);
		} else {
			return $lgid;
		}
	}
	public function generateId3($pre, $tbl, $role)
	{
		$totalR = $this->mm->getCount(array('role' => $role), $tbl);
		$totalR = $totalR + 999;
		$randomString = rand(100, $totalR);
		$lgid = $pre . $randomString;
		$where = array('loginid' => $lgid, 'role' => $role);
		$clgid = $this->mm->getCount($where, $tbl);
		if ($clgid > 0) {
			$this->generateId3($pre, $tbl, $role);
		} else {
			return $lgid;
		}
	}
	public function generatePass($n)
	{
		$characters = '0123456789abcdefghijklmnpqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ@#$';
		$randomString = '';
		for ($i = 0; $i < $n; $i++) {
			$index = rand(0, strlen($characters) - 1);
			$randomString .= $characters[$index];
		}
		return $randomString;
	}
	public function Profile()
	{
		$id = $this->session->userdata('userid');
		$where = ['id' => $id];
		$data['profile'] = $this->mm->getUserDetails3($where, 'tbl_admin');

		$this->load->view('admin/header');
		$this->load->view('admin/profile', $data);
		$this->load->view('admin/footer');
	}
	public function UpdateProfile()
	{
		$tbl = 'tbl_admin';
		$id = $this->session->userdata('userid');
		$arr = array(
			'name' => $this->input->post('name'),
			'loginid' => $this->input->post('username'),
			'password' => $this->input->post('password'),
			'email' => $this->input->post('email'),
		);
		$this->mm->UpdateData($arr, $id, $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/Profile');
	}

	public function ChangeStatus()
	{
		$id = $this->uri->segment('3');
		$sts = $this->uri->segment('4');
		$tbl = $this->uri->segment('5');
		$this->mm->ChangeStatus($id, $sts, $tbl);
		$this->session->set_flashdata('smsg', 'Status updated Sucessfully');
		redirect(base_url('Admin/' . $this->uri->segment('6') . '/' . $this->uri->segment('7')));
	}


	public function index()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/index');
		$this->load->view('admin/footer');
	}


	public function fetch_subject()
	{
		if ($this->input->post('sgid')) {
			echo $this->mm->fetch_subject($this->input->post('sgid'));
		}
	}
	public function fetch_course()
	{
		if ($this->input->post('sid')) {
			echo $this->mm->fetch_course($this->input->post('sid'));
		}
	}

	public function Delete()
	{
		$tbl = $this->uri->segment('3');
		$res = $this->mm->emptyTable($tbl);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		if ($tbl == 'tbl_subjectgroup') {
			redirect(base_url() . 'Admin/Delete/tbl_subject/' . $this->uri->segment(4));
		}
		if ($tbl == 'tbl_subject') {
			redirect(base_url() . 'Admin/Delete/tbl_courses/' . $this->uri->segment(4));
		}
		redirect(base_url() . 'Admin/' . $this->uri->segment(4));
	}


	public function updateForm1()
	{
		$id = $this->uri->segment('4');
		$val = $this->uri->segment('3');
		$tbl = 'tbl_uri';
		$where = array('uri' => $id);
		$arr = array('form' => $val);
		$this->mm->updateDataWhere($where, $arr, $tbl);
		//$this->session->set_flashdata('smsg', 'Status updated Sucessfully');
		redirect(base_url() . 'Admin/' . $id);
	}
	public function updateForm2()
	{
		$id = $this->uri->segment('4');
		$val = $this->uri->segment('3');
		$tbl = 'tbl_uri';
		$where = array('uri' => $id);
		$arr = array('form' => $val);
		$this->mm->updateDataWhere($where, $arr, $tbl);
		//$this->session->set_flashdata('smsg', 'Status updated Sucessfully');
		redirect(base_url() . 'Admin/' . $id . '/' . $this->uri->segment('5') . '/' . $this->uri->segment('6'));
	}
	public function updateForm3()
	{
		$id = $this->uri->segment('4');
		$val = $this->uri->segment('3');
		$tbl = 'tbl_uri';
		$where = array('uri' => $id);
		$arr = array('form' => $val);
		$this->mm->updateDataWhere($where, $arr, $tbl);
		//$this->session->set_flashdata('smsg', 'Status updated Sucessfully');
		redirect(base_url() . 'Admin/' . $this->uri->segment('5') . '/' . $id);
	}
	public function	addStudentLeads()
	{
		//print_r($_POST);die;
		$tbl = 'tbl_users';
		$arr = array(
			'name' => $this->input->post('name'),
			'father' => $this->input->post('father'),
			'mother' => $this->input->post('mother'),
			'email' => $this->input->post('email'),
			'email2' => $this->input->post('email2'),
			'email3' => $this->input->post('email3'),
			'mobile' => $this->input->post('mobile'),
			'mobile2' => $this->input->post('mobile2'),
			'mobile3' => $this->input->post('mobile3'),
			'city' => $this->input->post('city'),
			'state' => $this->input->post('state'),
			'country' => $this->input->post('country'),
			'pincode' => $this->input->post('pincode'),
			'intrested_course' => $this->input->post('intrested_course'),
			'event' => $this->input->post('event'),
			'lead_type' => $this->input->post('lead_type') == '' ? 'new' : $this->input->post('lead_type'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url() . 'Admin/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
	}
	public function	updateStudentLeads()
	{
		//print_r($_POST);die;
		$tbl = 'tbl_users';
		$arr = array(
			'name' => $this->input->post('name'),
			'father' => $this->input->post('father'),
			'mother' => $this->input->post('mother'),
			'email' => $this->input->post('email'),
			'email2' => $this->input->post('email2'),
			'email3' => $this->input->post('email3'),
			'mobile' => $this->input->post('mobile'),
			'mobile2' => $this->input->post('mobile2'),
			'mobile3' => $this->input->post('mobile3'),
			'city' => $this->input->post('city'),
			'state' => $this->input->post('state'),
			'country' => $this->input->post('country'),
			'pincode' => $this->input->post('pincode'),
			'intrested_course' => $this->input->post('intrested_course'),
			'event' => $this->input->post('event'),
			'lead_type' => $this->input->post('lead_type') == '' ? 'new' : $this->input->post('lead_type')
		);
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully.');
		redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
	}
	public function DeleteStudentLeads()
	{
		$tbl = 'tbl_users';
		$id = $this->uri->segment('3');
		$res = $this->mm->deleteData($id, $tbl);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(4));
	}
	public function DeleteDocument()
	{
		$tbl = 'tbl_studentdocument';
		$id = $this->uri->segment('3');
		$img = $this->uri->segment('5');
		$res = $this->mm->deleteDataImg2($id, $img, $tbl);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(4));
	}
	public function uploadCSV()
	{
		$this->mm->uploadData();
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url() . 'Admin/StudentLeadsForm');
	}
	public function StudentLeadsForm()
	{
		$tbl = 'tbl_users';
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/addstudentleads', $data);
		$this->load->view('admin/footer');
	}
	public function StudentLeads()
	{
		$tbl = 'tbl_users';
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/studentleads');
		$this->load->view('admin/footer');
	}
	public function StudentLeads2()
	{
		//print_r($_POST);die();
		if ($_POST) {
			if ($_POST['program'] != '') {
				$data['program'] = $_SESSION['program'] = $_POST['program'];
			} else {
				//unset($_SESSION['program']);
			}
			if ($_POST['state'] != '') {
				$data['state'] = $_SESSION['state'] = $_POST['state'];
			} else {
				//unset($_SESSION['state']);
			}
			if ($_POST['country'] != '') {
				$data['country'] = $_SESSION['country'] = $_POST['country'];
			} else {
				//unset($_SESSION['country']);
			}
			if ($_POST['start_date'] != '') {

				$data['start_date'] = $_SESSION['start_date'] = $_POST['start_date'];
			} else {
				//unset($_SESSION['country']);
			}
			if ($_POST['end_date'] != '') {
				$data['end_date'] = $_SESSION['end_date'] = $_POST['end_date'];
			} else {
				//unset($_SESSION['country']);
			}
			if ($_POST['lead_date'] != '') {
				$data['lead_date'] = $_SESSION['lead_date'] = $_POST['lead_date'];
			} else {
				//unset($_SESSION['country']);
			}


			//print_r($data);
			$_SESSION['page_number'] = '1';
		}
		redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
	}
	public function filterByCl()
	{
		//print_r($_POST);die();
		if ($_POST) {
			if ($_POST['program'] != '') {
				$_SESSION['cl_program'] = $_POST['program'];
			} else {
				//unset($_SESSION['program']);
			}
			if ($_POST['state'] != '') {
				$_SESSION['cl_state'] = $_POST['state'];
			} else {
				//unset($_SESSION['state']);
			}
			if ($_POST['country'] != '') {
				$_SESSION['cl_country'] = $_POST['country'];
			} else {
				//unset($_SESSION['country']);
			}
			//print_r($data);
		}
		redirect(base_url() . 'Admin/counsellorProfile/' . $this->uri->segment(3));
	}
	public function StudentLeads3()
	{
		if ($_POST) {
			if ($_POST['program'] != '') {
				$data['program'] = $_SESSION['program'] = $_POST['program'];
			} else {
				//unset($_SESSION['program']);
			}
			if ($_POST['state'] != '') {
				$data['state'] = $_SESSION['state'] = $_POST['state'];
			} else {
				//unset($_SESSION['state']);
			}
			if ($_POST['country'] != '') {
				$data['country'] = $_SESSION['country'] = $_POST['country'];
			} else {
				//unset($_SESSION['country']);
			}
			//print_r($data);
		}
		redirect(base_url() . 'Admin/ContactInfoLeads/');
	}

	public function uploadDocument()
	{
		//print_r($_POST);print_r($_FILES);die();
		$tbl = 'tbl_studentdocument';
		$arr = array(
			'std_id' => $this->uri->segment(3),
			'doc_name' => $this->input->post('doc_name'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files"]["name"] != '') {
			$fname = $this->input->post('doc_name') . "_" . date("Ymd_His");
			$ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/document/';
			$config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
			$config1['file_name'] = $fname . '.' . $ext;
			//$c2['image_library'] = 'gd2';
			//$c2['create_thumb'] = TRUE;
			//$c2['maintain_ratio'] = FALSE;
			//$c2['width']         = 200;
			//$c2['height']       = 200;
			$this->load->library('upload', $config1);
			if ($this->upload->do_upload('files')) {
				$data1 = array('upload_data' => $this->upload->data());
				$arr['imgpath'] = base_url('assets/uploadFiles/document/') . $data1['upload_data']['file_name'];
				$arr['imgname'] = $data1['upload_data']['file_name'];
				//$this->load->library('image_lib', $c2);
				//$this->image_lib->resize();
			} else {
				$this->session->set_flashdata('emsg', 'Corrupt file.');
				redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(3));
			}
		}
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(3));
	}
	public function updatephoto()
	{
		$tbl = 'tbl_users';
		if ($_FILES["files"]["name"] != '') {
			$fname = "IMG_" . date("Ymd_His");
			$ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/document/';
			$config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
			$config1['file_name'] = $fname . '.' . $ext;
			//$c2['image_library'] = 'gd2';
			//$c2['create_thumb'] = TRUE;
			//$c2['maintain_ratio'] = FALSE;
			//$c2['width']         = 200;
			//$c2['height']       = 200;
			$this->load->library('upload', $config1);
			if ($this->upload->do_upload('files')) {
				$data1 = array('upload_data' => $this->upload->data());
				$arr['imgpath'] = base_url('assets/uploadFiles/document/') . $data1['upload_data']['file_name'];
				$arr['imgname'] = $data1['upload_data']['file_name'];
				//$this->load->library('image_lib', $c2);
				//$this->image_lib->resize();
			} else {
				$this->session->set_flashdata('emsg', 'Corrupt file.');
				redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(3));
			}
		}
		$this->mm->updateData($arr, $this->uri->segment(3), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(3));
	}

	public function	SendReply()
	{
		// print_r($_POST);
		// die();
		$tbl = 'tbl_chats';
		$sndr = explode('|', $this->input->post('senderemail'));
		$sender_name = $sndr[0];
		$sender_email = $sndr[1];
		$arr = array(
			'enq_id' => $this->uri->segment(3),
			'msg' => $this->input->post('p'),
			'sender' => 'admin',
			'senddate' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		if ($this->input->post('pleadtype') == 'new') {
			$arr2 = array(
				'lead_type' => 'ongoing'
			);
			$this->mm->updateData($arr2, $this->uri->segment(3), 'tbl_users');
		}
		$arr3 = array(
			'program' => $this->input->post('sg'),
			'egreeting' => $this->input->post('egreeting'),
			'greetname' => $this->input->post('greetname'),
			'email' => $this->input->post('email'),
			'p' => $this->input->post('p'),
			'postsignature' => $this->input->post('postsignature'),
			'senderemail' => $sender_email,
			'pmobile' => $this->input->post('pmobile')
		);
		//print_r($_POST);die;
		if (!empty($this->input->post('email'))) {
			$atf = explode(',', $this->input->post('pattachfile'));
			// send mail
			$config = array(
				'mailtype' => 'html',
				'charset'  => 'utf-8',
				'priority' => '1'
			);

			$dataMail = $arr3;

			$this->email->initialize($config);
			$this->email->from($sender_email, $sender_name);
			$this->email->to($this->input->post('email'));
			$this->email->subject($this->input->post('mailsubject'));
			$message = $this->load->view('mailTemplate/replyemail', $dataMail, TRUE);
			$this->email->message($message);
			foreach ($atf as $atf) {
				$this->email->attach($atf);
			}
			$this->email->send();
		}
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
	}
	public function fetch_template()
	{
		if ($this->input->post('sgid')) {
			echo $this->mm->fetch_template($this->input->post('sgid'));
		}
	}
	public function fetch_template2()
	{
		if ($this->input->post('sgid')) {
			echo $this->mm->fetch_template2($this->input->post('sgid'));
		}
	}
	public function fetch_template3()
	{
		if ($this->input->post('sgid')) {
			echo $this->mm->fetch_template3($this->input->post('sgid'));
		}
	}

	public function EmailTemplate()
	{
		$tbl = 'tbl_template';
		$data['rows'] = $this->mm->getDataByOW('id', 'DESC', ['id!=' => 0], $tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/emailtemplate', $data);
		$this->load->view('admin/footer');
	}
	public function addEmailTemplate()
	{

		if ($this->input->post('course_name') == 'empty') {
			$program = $this->input->post('cuscourse');
			$tc = 'tbl_courses';
			$ad = array('coursename' => $program);
			$this->mm->addData($ad, $tc);
		} else {
			$program = $this->input->post('course_name');
		}
		if ($this->input->post('stype') == 'yes') {
			$col = 'is_default';
			$val = '1';
			$tbl = 'tbl_signature';
			$sign = $this->mm->getAllData3($col, $val, $tbl);
			$signature = $sign->id;
		} else {
			$signature = $this->input->post('signature');
		}
		$arr = array(
			'program' => $program,
			'greeting' => $this->input->post('greeting'),
			'template' => $this->input->post('template'),
			'signature' => $signature,
			'created_on' => date('Y-m-d H:i:s')
		);
		$tbl = 'tbl_template';
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url() . 'Admin/EmailTemplate/');
	}
	public function updateEmailTemplate()
	{

		if ($this->input->post('course_name') == 'empty') {
			$program = $this->input->post('cuscourse');
			$tc = 'tbl_courses';
			$ad = array('coursename' => $program);
			$this->mm->addData($ad, $tc);
		} else {
			$program = $this->input->post('course_name');
		}
		if ($this->input->post('stype') == 'yes') {
			$col = 'is_default';
			$val = '1';
			$tbl2 = 'tbl_signature';
			$sign = $this->mm->getAllData3($col, $val, $tbl2);
			$signature = $sign->id;
		} else {
			$signature = $this->input->post('signature');
		}
		$tbl = 'tbl_template';
		$arr = array(
			'program' => $program,
			'greeting' => $this->input->post('greeting'),
			'template' => $this->input->post('template'),
			'signature' => $signature
		);
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/EmailTemplate/');
	}
	public function deleteEmailTemplate()
	{
		$tbl = 'tbl_template';
		$id = $this->uri->segment('3');
		$res = $this->mm->deleteData($id, $tbl);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		redirect(base_url() . 'Admin/EmailTemplate');
	}
	public function MoveTo()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_users';
		if ($this->input->post('lead_type')) {
			$arr = array(
				'lead_type' => $this->input->post('lead_type')
			);
			$id = $this->input->post('id');
		} else {
			$arr = array(
				'lead_type' => $this->uri->segment(5)
			);
			$id = $this->uri->segment(4);
		}
		$this->mm->updateData($arr, $id, $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
	}
	public function MoveTo3()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_users';

		$arr = array(
			'lead_type' => $this->uri->segment(5)
		);
		$id = $this->uri->segment(4);

		$this->mm->updateData($arr, $id, $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/Communication/' . $this->uri->segment(3));
	}
	public function MoveTo2()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_users';

		$arr = array(
			'lead_type' => $this->input->post('lead_type')
		);
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
	}
	public function MarkAs()
	{
		$tbl = 'tbl_users';

		$arr = array(
			'called' => $this->uri->segment(4)
		);
		$this->mm->updateData($arr, $this->uri->segment(3), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/' . $this->uri->segment(5) . '/' . $this->uri->segment(6));
	}
	public function MarkAs2()
	{
		$tbl = 'tbl_users';

		$arr = array(
			'wapp' => $this->uri->segment(4)
		);
		$this->mm->updateData($arr, $this->uri->segment(3), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/' . $this->uri->segment(5) . '/' . $this->uri->segment(6));
	}

	public function EmailHeader()
	{
		$tbl = 'tbl_emailheader';
		$data['emailheader'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/emailheader', $data);
		$this->load->view('admin/footer');
	}
	public function addEmailHeader()
	{
		$tbl = 'tbl_emailheader';
		$arr = array(
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files2"]["name"] != '') {
			$fname = "IMG_" . date("Ymd_His");
			$ext = $file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/study/';
			$config1['allowed_types'] = 'gif|jpg|png|jpeg';
			$config1['file_name'] = $fname . '.' . $ext;
			$c2['image_library'] = 'gd2';
			$c2['create_thumb'] = TRUE;
			$c2['maintain_ratio'] = FALSE;
			$c2['width']         = 200;
			$c2['height']       = 200;
			$this->load->library('upload', $config1);
			$this->upload->do_upload('files2');
			$data1 = array('upload_data' => $this->upload->data());
			$arr['imgpath'] = base_url('assets/uploadFiles/study/') . $data1['upload_data']['file_name'];
			$arr['imgname'] = $data1['upload_data']['file_name'];
			$this->load->library('image_lib', $c2);
			$this->image_lib->resize();
		}
		// elseif($this->input->post('imgurl')!=''){
		// 	$arr['imgpath'] = $this->input->post('imgurl');
		// 	$arr['imgname'] = 'noname';
		// }
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url() . 'Admin/EmailHeader/');
	}
	public function updateEmailHeader()
	{
		$tbl = 'tbl_emailheader';
		if ($_FILES["files2"]["name"] != '') {
			$fname = "header";
			$ext = $file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/study/';
			$config1['allowed_types'] = 'gif|jpg|png|jpeg';
			$config1['file_name'] = $fname . '.' . $ext;
			$c2['image_library'] = 'gd2';
			$c2['create_thumb'] = TRUE;
			$c2['maintain_ratio'] = FALSE;
			$c2['width']         = 200;
			$c2['height']       = 200;
			$this->load->library('upload', $config1);
			$this->upload->do_upload('files2');
			$data1 = array('upload_data' => $this->upload->data());
			$arr['imgpath'] = base_url('assets/uploadFiles/study/') . $data1['upload_data']['file_name'];
			$arr['imgname'] = $data1['upload_data']['file_name'];
			$this->load->library('image_lib', $c2);
			$this->image_lib->resize();
		}
		// elseif($this->input->post('imgurl')!=''){
		// 	$arr['imgpath'] = $this->input->post('imgurl');
		// 	$arr['imgname'] = 'noname';
		// }

		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/EmailHeader/');
	}
	public function EmailSignature()
	{
		$tbl = 'tbl_signature';
		$data['emailsignature'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		//$this->load->view('admin/undercon',$data);
		$this->load->view('admin/emailsignature', $data);
		$this->load->view('admin/footer');
	}
	public function addEmailSignature()
	{
		$tbl = 'tbl_signature';
		$arr = array(
			'title' => $this->input->post('title'),
			'signature' => $this->input->post('signature'),
			'created_on' => date('Y-m-d H:i:s')
		);
		// if($_FILES["files2"]["name"]!=''){
		//  	$fname = "IMG_".date("Ymd_His");
		//  	$ext=$file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
		// 	$config1['upload_path'] = './assets/uploadFiles/study/';
		// 	$config1['allowed_types'] = 'gif|jpg|png|jpeg';
		// 	$config1['file_name'] = $fname.'.'.$ext;
		// 	$c2['image_library'] = 'gd2';
		// 	$c2['create_thumb'] = TRUE;
		// 	$c2['maintain_ratio'] = FALSE;
		// 	$c2['width']         = 200;
		// 	$c2['height']       = 200;
		// 	$this->load->library('upload', $config1);
		// 	$this->upload->do_upload('files2');
		// 	$data1 = array('upload_data' => $this->upload->data());
		// 	$arr['imgpath'] = base_url('assets/uploadFiles/study/').$data1['upload_data']['file_name'];
		// 	$arr['imgname'] = $data1['upload_data']['file_name'];
		// 	$this->load->library('image_lib', $c2);
		// 	$this->image_lib->resize();
		// }
		// elseif($this->input->post('imgurl')!=''){
		// 	$arr['imgpath'] = $this->input->post('imgurl');
		// 	$arr['imgname'] = 'noname';
		// }
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url() . 'Admin/EmailSignature/');
	}
	public function updateEmailSignature()
	{
		$tbl = 'tbl_signature';
		$arr = array(
			'title' => $this->input->post('title'),
			'signature' => $this->input->post('signature')
		);
		// if($_FILES["files2"]["name"]!=''){
		//  	$fname = "IMG_".date("Ymd_His");
		//  	$ext=$file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
		// 	$config1['upload_path'] = './assets/uploadFiles/study/';
		// 	$config1['allowed_types'] = 'gif|jpg|png|jpeg';
		// 	$config1['file_name'] = $fname.'.'.$ext;
		// 	$c2['image_library'] = 'gd2';
		// 	$c2['create_thumb'] = TRUE;
		// 	$c2['maintain_ratio'] = FALSE;
		// 	$c2['width']         = 200;
		// 	$c2['height']       = 200;
		// 	$this->load->library('upload', $config1);
		// 	$this->upload->do_upload('files2');
		// 	$data1 = array('upload_data' => $this->upload->data());
		// 	$arr['imgpath'] = base_url('assets/uploadFiles/study/').$data1['upload_data']['file_name'];
		// 	$arr['imgname'] = $data1['upload_data']['file_name'];
		// 	$this->load->library('image_lib', $c2);
		// 	$this->image_lib->resize();
		// }
		// elseif($this->input->post('imgurl')!=''){
		// 	$arr['imgpath'] = $this->input->post('imgurl');
		// 	$arr['imgname'] = 'noname';
		// }

		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/EmailSignature/');
	}
	public function deleteEmailSignature()
	{
		$tbl = 'tbl_signature';
		$id = $this->uri->segment('3');
		$res = $this->mm->deleteData($id, $tbl);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		redirect(base_url() . 'Admin/EmailSignature');
	}
	public function SenderEmail()
	{
		$tbl = 'tbl_senderemail';
		$data['senderemail'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		//$this->load->view('admin/undercon',$data);
		$this->load->view('admin/senderemail', $data);
		$this->load->view('admin/footer');
	}
	public function addSenderEmail()
	{
		$tbl = 'tbl_senderemail';
		$arr = array(
			'sender_name' => $this->input->post('sender_name'),
			'email' => $this->input->post('email'),
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url() . 'Admin/SenderEmail/');
	}
	public function updateSenderEmail()
	{
		$tbl = 'tbl_senderemail';
		$arr = array(
			'sender_name' => $this->input->post('sender_name'),
			'email' => $this->input->post('email')
		);

		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/SenderEmail/');
	}
	public function deleteSenderEmail()
	{
		$tbl = 'tbl_senderemail';
		$id = $this->uri->segment('3');
		$res = $this->mm->deleteData($id, $tbl);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		redirect(base_url() . 'Admin/SenderEmail');
	}
	public function SetDefaultEmail()
	{
		$tbl = 'tbl_senderemail';
		$arr = array(
			'is_default' => '0'
		);
		$this->mm->updateTable($arr, $tbl);
		$arr2 = array(
			'is_default' => '1'
		);
		$this->mm->updateData($arr2, $this->uri->segment(3), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/SenderEmail/');
	}

	public function fetch_signature()
	{
		if ($this->input->post('signatureID')) {
			echo $this->mm->fetch_signature($this->input->post('signatureID'));
		}
	}

	public function SetDefaultSign()
	{
		$tbl = 'tbl_signature';
		$arr = array(
			'is_default' => '0'
		);
		$this->mm->updateTable($arr, $tbl);
		$arr2 = array(
			'is_default' => '1'
		);
		$this->mm->updateData($arr2, $this->uri->segment(3), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/EmailSignature/');
	}
	public function Users()
	{
		$tbl = 'tbl_users';
		$data['users'] = $this->mm->getAllData($tbl);

		$this->load->view('admin/header');
		$this->load->view('admin/undercon', $data);
		$this->load->view('admin/users', $data);
		$this->load->view('admin/footer');
	}

	public function import()
	{
		$file_data = $this->csvimport->get_array($_FILES["csv_file"]["tmp_name"]);
		foreach ($file_data as $row) {
			$data[] = array(
				'name' =>	$row["name"],
				'father' =>	$row["father"],
				'mother' => $row["mother"],
				'email'	=> $row["email"],
				'email2' =>	$row["email2"],
				'email3' => $row["email3"],
				'mobile' => $row["mobile"],
				'mobile2'	=> $row["mobile2"],
				'mobile3'	=> $row["mobile3"],
				'city' => $row["city"],
				'state'	=> $row["state"],
				'country'	=> $row["country"],
				'pincode'	=> $row["pincode"],
				'intrested_course' => $row["intrested_course"],
				'event'	=> $row["source"],
				'lead_type'	=> $row["lead_type"] == '' ? 'new' : $row["lead_type"],
				'created_on' => date('Y-m-d H:i:s')
			);
		}
		$this->session->set_flashdata('smsg', 'Data import Sucessfully');
		$this->mm->insert($data);
	}

	public function AddReminder()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_reminder';
		$arr = array(
			'std_id' => $this->input->post('id'),
			'followup' => $this->input->post('followup'),
			'comment' => $this->input->post('comment'),
			'status' => '0',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Reminder set Sucessfully.');
		redirect(base_url() . 'Admin/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
	}
	public function Reminder()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/reminder');
		$this->load->view('admin/footer');
	}
	public function deleteReminder()
	{
		$tbl = 'tbl_reminder';
		$id = $this->uri->segment('3');
		$res = $this->mm->deleteData($id, $tbl);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		redirect(base_url() . 'Admin/' . $this->uri->segment(4) . '/' . $this->uri->segment(5));
	}
	public function AddComment()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_comment';
		$arr = array(
			'std_id' => $this->input->post('id'),
			'followup' => $this->input->post('followup'),
			'comment' => $this->input->post('comment'),
			'status' => '0',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
		redirect(base_url() . 'Admin/' . $this->uri->segment(3) . '/' . $this->uri->segment(4));
	}
	public function Comment()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/comment');
		$this->load->view('admin/footer');
	}
	public function deleteComment()
	{
		$tbl = 'tbl_comment';
		$id = $this->uri->segment('3');
		$res = $this->mm->deleteData($id, $tbl);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		redirect(base_url() . 'Admin/' . $this->uri->segment(4));
	}

	public function leadtype()
	{
		$tbl = 'tbl_leadtype';
		$whr = array('userid' => $this->session->userdata('userid'));
		$data['leadtype'] = $this->mm->getAllData7($whr, $tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/leadtype', $data);
		$this->load->view('admin/footer');
	}
	public function addleadtype()
	{

		$slug = slugify($this->input->post('title'));
		$tbl = 'tbl_leadtype';
		$arr = array(
			'userid' => $this->session->userdata('userid'),
			'title' => trim(preg_replace('/\s+/', ' ', $this->input->post('title'))),
			'slug' => $slug,
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url() . 'Admin/leadtype/');
	}
	public function updateleadtype()
	{
		$oldlt = $this->mm->getDataById($this->input->post('id'), 'tbl_leadtype');
		$oldltype = $oldlt->slug;
		$slug = slugify($this->input->post('title'));
		$tbl = 'tbl_leadtype';
		$arr = array(
			'title' => trim(preg_replace('/\s+/', ' ', $this->input->post('title'))),
			'slug' => $slug
		);

		$upd = $this->mm->updateData($arr, $this->input->post('id'), $tbl);
		if ($upd == true) {
			$arr2 = array('lead_type' => $slug);
			$whr = array(
				'lead_type' => $oldltype,
			);
			$this->mm->updateDataWhere($whr, $arr2, 'tbl_users');
		}
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/leadtype/');
	}
	public function deleteleadtype()
	{
		$tbl = 'tbl_leadtype';
		$id = $this->uri->segment('3');
		$res = $this->mm->deleteData($id, $tbl);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		redirect(base_url() . 'Admin/leadtype');
	}
	public function Clear()
	{
		unset($_SESSION[$this->uri->segment(3)]);
		redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(4));
	}
	public function ClearAll()
	{
		unset($_SESSION['program']);
		unset($_SESSION['country']);
		unset($_SESSION['state']);
		unset($_SESSION['start_date']);
		unset($_SESSION['end_date']);
		unset($_SESSION['lead_date']);
		redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
	}
	public function ClearCl()
	{
		unset($_SESSION[$this->input->post('sval')]);
	}
	public function ClearAllCl()
	{
		unset($_SESSION['cl_program']);
		unset($_SESSION['cl_country']);
		unset($_SESSION['cl_state']);
	}

	public function Clear2()
	{
		unset($_SESSION[$this->uri->segment(3)]);
		redirect(base_url() . 'Admin/ContactInfoLeads/');
	}
	public function ClearAll2()
	{
		unset($_SESSION['program']);
		unset($_SESSION['country']);
		unset($_SESSION['state']);
		redirect(base_url() . 'Admin/ContactInfoLeads/');
	}

	public function Counsellor()
	{
		$tbl = 'tbl_admin';
		//$whr = array('role' => 'counsellor');
		$whr = '(role = "counsellor" or role = "employee" or role = "other")';
		$data['counsellor'] = $this->mm->getAllData7($whr, $tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/counsellor', $data);
		$this->load->view('admin/footer');
	}
	public function addCounsellor()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_admin';
		$loginid = '';
		$password = $this->generatePass(8);
		while ($loginid == '') {
			$loginid = $this->generateId3('EMP', 'tbl_admin', $this->input->post('role'));
		}
		$arr = array(
			'role' => $this->input->post('role'),
			'loginid' => $loginid,
			'password' => $password,
			'name' => $this->input->post('name'),
			'email' => $this->input->post('email'),
			'mobile' => $this->input->post('mobile'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		if ($this->input->post('sendemail')) {
			if (!empty($this->input->post('email'))) {
				// send mail
				$config = array(
					'mailtype' => 'html',
					'charset'  => 'utf-8',
					'priority' => '1'
				);

				$dataMail = $arr;

				$this->email->initialize($config);
				$this->email->from("noreply", "Create Id");
				$this->email->to($this->input->post('email'));
				$this->email->subject('Login details');
				$message = $this->load->view('mailTemplate/sendlogindetail', $dataMail, TRUE);
				$this->email->message($message);
				$this->email->send();
			}
		}
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url() . 'Admin/counsellor/');
	}
	public function updateCounsellor()
	{
		$tbl = 'tbl_admin';
		$arr = array(
			'role' => $this->input->post('role'),
			'password' => $this->input->post('password'),
			'name' => $this->input->post('name'),
			'email' => $this->input->post('email'),
			'mobile' => $this->input->post('mobile')
		);

		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/counsellor/');
	}
	public function deleteCounsellor()
	{
		$tbl = 'tbl_admin';
		$id = $this->uri->segment('3');
		$res = $this->mm->deleteData($id, $tbl);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		redirect(base_url() . 'Admin/counsellor');
	}

	public function Asign()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_asignlead';
		foreach ($this->input->post('students') as $std) {
			$arr = array(
				'clr_id' => $this->input->post('id'),
				'std_id' => $std,
				'status' => '1',
				'created_on' => date('Y-m-d H:i:s')
			);

			$this->mm->addData($arr, $tbl);
		}

		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/counsellor/');
	}

	public function Agents()
	{
		$n = 6;
		function getName($n)
		{
			$characters = '0123456789';
			$randomString = '';

			for ($i = 0; $i < $n; $i++) {
				$index = rand(0, strlen($characters) - 1);
				$randomString .= $characters[$index];
			}

			return 'CR' . $randomString;
		}
		$loginid = getName($n);
		$where = array('loginid' => $loginid,);
		$tbl = 'tbl_agents';
		$loginidc = $this->mm->getCount($where, $tbl);
		if ($loginidc == 1) {
			redirect(base_url() . 'Admin/Agents/');
		} else {
			$data['grloginid'] = $loginid;
		}
		function getPass($n)
		{
			$characters = '123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
			$randomString = '';

			for ($i = 0; $i < $n; $i++) {
				$index = rand(0, strlen($characters) - 1);
				$randomString .= $characters[$index];
			}

			return $randomString;
		}
		$data['grpassword'] = getPass(8);
		$data['agents'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/agents', $data);
		$this->load->view('admin/footer');
	}
	public function addAgents()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_agents';
		$arr = array(
			'loginid' => $this->input->post('loginid'),
			'password' => $this->input->post('password'),
			'name' => $this->input->post('name'),
			'email' => $this->input->post('email'),
			'mobile' => $this->input->post('mobile'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		if ($this->input->post('sendemail')) {
			if (!empty($this->input->post('email'))) {
				// send mail
				$config = array(
					'mailtype' => 'html',
					'charset'  => 'utf-8',
					'priority' => '1'
				);

				$dataMail = $arr;

				$this->email->initialize($config);
				$this->email->from("noreply", "Create Id");
				$this->email->to($this->input->post('email'));
				$this->email->subject('Login details');
				$message = $this->load->view('mailTemplate/sendlogindetail', $dataMail, TRUE);
				$this->email->message($message);
				$this->email->send();
			}
		}
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url() . 'Admin/Agents/');
	}
	public function updateAgents()
	{
		$tbl = 'tbl_agents';
		$arr = array(
			'password' => $this->input->post('password'),
			'name' => $this->input->post('name'),
			'email' => $this->input->post('email'),
			'mobile' => $this->input->post('mobile')
		);

		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/Agents/');
	}
	public function deleteAgents()
	{
		$tbl = 'tbl_agents';
		$id = $this->uri->segment('3');
		$res = $this->mm->deleteData($id, $tbl);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		redirect(base_url() . 'Admin/Agents');
	}

	public function Brochure()
	{
		$tbl = 'tbl_brochure';
		//$data['Brochure']=$this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/Brochure', $data);
		$this->load->view('admin/footer');
	}
	public function addBrochure()
	{
		//print_r($_FILES['files']);die();
		$tbl = 'tbl_brochure';
		if (!empty($_FILES['upload_Files']['name'])) {
			$filesCount = count($_FILES['upload_Files']['name']);
			for ($i = 0; $i < $filesCount; $i++) {
				$_FILES['upload_File']['name'] = $_FILES['upload_Files']['name'][$i];
				$_FILES['upload_File']['type'] = $_FILES['upload_Files']['type'][$i];
				$_FILES['upload_File']['tmp_name'] = $_FILES['upload_Files']['tmp_name'][$i];
				$_FILES['upload_File']['error'] = $_FILES['upload_Files']['error'][$i];
				$_FILES['upload_File']['size'] = $_FILES['upload_Files']['size'][$i];
				$uploadPath = './assets/uploadFiles/brochure/';
				$config['upload_path'] = $uploadPath;
				$config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|mp4';
				$this->load->library('upload', $config);
				$this->upload->initialize($config);
				if ($this->upload->do_upload('upload_File')) {
					$fileData = $this->upload->data();
					$uploadData[$i]['imgname'] = $fileData['file_name'];
					$uploadData[$i]['file_type'] = $_FILES['upload_File']['type'];
					$uploadData[$i]['imgpath'] = base_url('assets/uploadFiles/brochure/') . $fileData['file_name'];
					$uploadData[$i]['uid'] = $this->input->post('uid');
					$uploadData[$i]['title'] = $this->input->post('title');
					$uploadData[$i]['created_on'] = date("Y-m-d H:i:s");
				}
			}
			if (!empty($uploadData)) {
				//Insert file information into the database
				$insert = $this->mm->insert2($uploadData, $tbl);

				$statusMsg = $insert ? 'Files uploaded successfully.' : 'Some problem occurred, please try again.';
				$this->session->set_flashdata('smsg', $statusMsg);
			}
			redirect(base_url() . 'Admin/Brochure/' . $this->input->post('uid'));
		}
	}
	public function updateBrochure()
	{
		//print_r($_FILES);print_r($_POST);die();
		$tbl = 'tbl_brochure';
		$un = trim(str_replace(' ', '-', $this->input->post('title')), '-');
		$arr = array(
			'uid' => $this->input->post('uid'),
			'title' => $this->input->post('title')
		);
		if ($_FILES["upload_File"]["name"] != '') {
			$fname = $un . "_" . date("Ymd_His");
			$ext = $file_ext = pathinfo($_FILES["upload_File"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/brochure/';
			$config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|mp4';
			$config1['file_name'] = $fname . '.' . $ext;
			// $c2['image_library'] = 'gd2';
			// $c2['create_thumb'] = TRUE;
			// $c2['maintain_ratio'] = FALSE;
			// $c2['width']         = 200;
			// $c2['height']       = 200;
			$this->load->library('upload', $config1);
			$this->upload->do_upload('upload_File');
			$data1 = array('upload_data' => $this->upload->data());
			$arr['imgpath'] = base_url('assets/uploadFiles/brochure/') . $data1['upload_data']['file_name'];
			$arr['imgname'] = $data1['upload_data']['file_name'];
			$arr['file_type'] = $_FILES["upload_File"]["type"];
			// $this->load->library('image_lib', $c2);
			// $this->image_lib->resize();
		}
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/Brochure/' . $this->input->post('uid'));
	}
	public function DeleteBrochure()
	{
		$tbl = 'tbl_brochure';
		$id = $this->uri->segment('3');
		$img = $this->uri->segment('4');
		$res = $this->mm->deleteBrochure($id, $img, $tbl);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		redirect(base_url() . 'Admin/Brochure/' . $this->uri->segment(5));
	}

	public function Universities()
	{
		$tbl = 'tbl_universities';
		$data['Universities'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}

		$this->load->view('admin/header');
		$this->load->view('admin/universities', $data);
		$this->load->view('admin/footer');
	}
	public function	addUniversities()
	{
		$uname = slugify($this->input->post('name'));
		$tbl = 'tbl_universities';
		$arr = array(
			'name' => trim(preg_replace('/\s+/', ' ', $this->input->post('name'))),
			'uname' => $uname,
			// 'code'=> $this->input->post('code'),
			// 'views'=> $this->input->post('views'),
			// 'city'=> $this->input->post('city'),
			// 'rank'=> $this->input->post('rank'),
			// 'inst_type'=> $this->input->post('inst_type'),
			// 'shortnote'=> $this->input->post('shortnote'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		// if($_FILES["files"]["name"]!=''){
		//  	$fname = "IMG_".date("Ymd_His");
		//  	$ext=$file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
		// 	$config1['upload_path'] = './assets/uploadFiles/study/';
		// 	$config1['allowed_types'] = 'gif|jpg|png|jpeg';
		// 	$config1['file_name'] = $fname.'.'.$ext;
		// 	$c2['image_library'] = 'gd2';
		// 	$c2['create_thumb'] = TRUE;
		// 	$c2['maintain_ratio'] = FALSE;
		// 	$c2['width']         = 200;
		// 	$c2['height']       = 200;
		// 	$this->load->library('upload', $config1);
		// 	$this->upload->do_upload('files');
		// 	$data1 = array('upload_data' => $this->upload->data());
		// 	$arr['imgpath']=$data1['upload_data']['file_name'];
		// 	$this->load->library('image_lib', $c2);
		// 	$this->image_lib->resize();
		// }
		// if($_FILES["files2"]["name"]!=''){
		//  	$fname = "IMG_".date("Ymd_His");
		//  	$ext=$file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
		// 	$config1['upload_path'] = './assets/uploadFiles/study/';
		// 	$config1['allowed_types'] = 'gif|jpg|png|jpeg';
		// 	$config1['file_name'] = $fname.'.'.$ext;
		// 	$c2['image_library'] = 'gd2';
		// 	$c2['create_thumb'] = TRUE;
		// 	$c2['maintain_ratio'] = FALSE;
		// 	$c2['width']         = 200;
		// 	$c2['height']       = 200;
		// 	$this->load->library('upload', $config1);
		// 	$this->upload->do_upload('files2');
		// 	$data1 = array('upload_data' => $this->upload->data());
		// 	$arr['bannerpath']=$data1['upload_data']['file_name'];
		// 	$this->load->library('image_lib', $c2);
		// 	$this->image_lib->resize();
		// }

		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url() . 'Admin/Universities');
	}
	public function updateUniversities()
	{
		$uname = slugify($this->input->post('name'));
		$tbl = 'tbl_universities';
		$arr = array(
			'name' => trim(preg_replace('/\s+/', ' ', $this->input->post('name'))),
			'uname' => $uname,
			// 'code'=> $this->input->post('code'),
			// 'views'=> $this->input->post('views'),
			// 'city'=> $this->input->post('city'),
			// 'rank'=> $this->input->post('rank'),
			// 'inst_type'=> $this->input->post('inst_type'),
			// 'shortnote'=>$this->input->post('shortnote')
		);
		// if($_FILES["files"]["name"]!=''){
		//  	$fname = "IMG_".date("Ymd_His");
		//  	$ext=$file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
		// 	$config1['upload_path'] = './assets/uploadFiles/study/';
		// 	$config1['allowed_types'] = 'gif|jpg|png|jpeg';
		// 	$config1['file_name'] = $fname.'.'.$ext;
		// 	$c2['image_library'] = 'gd2';
		// 	$c2['create_thumb'] = TRUE;
		// 	$c2['maintain_ratio'] = FALSE;
		// 	$c2['width']         = 200;
		// 	$c2['height']       = 200;
		// 	$this->load->library('upload', $config1);
		// 	$this->upload->do_upload('files');
		// 	$data1 = array('upload_data' => $this->upload->data());
		// 	$arr['imgpath']=$data1['upload_data']['file_name'];
		// 	$this->load->library('image_lib', $c2);
		// 	$this->image_lib->resize();
		// }
		// if($_FILES["files2"]["name"]!=''){
		//  	$fname = "IMG_".date("Ymd_His");
		//  	$ext=$file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
		// 	$config1['upload_path'] = './assets/uploadFiles/study/';
		// 	$config1['allowed_types'] = 'gif|jpg|png|jpeg';
		// 	$config1['file_name'] = $fname.'.'.$ext;
		// 	$c2['image_library'] = 'gd2';
		// 	$c2['create_thumb'] = TRUE;
		// 	$c2['maintain_ratio'] = FALSE;
		// 	$c2['width']         = 200;
		// 	$c2['height']       = 200;
		// 	$this->load->library('upload', $config1);
		// 	$this->upload->do_upload('files2');
		// 	$data1 = array('upload_data' => $this->upload->data());
		// 	$arr['bannerpath']=$data1['upload_data']['file_name'];
		// 	$this->load->library('image_lib', $c2);
		// 	$this->image_lib->resize();
		// }
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/Universities');
	}
	public function deleteUniversities()
	{
		$id = $this->uri->segment('3');
		$img = $this->uri->segment('4');
		$res = $this->mm->deleteUniversities($id, $img);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		redirect(base_url() . 'Admin/Universities');
	}
	public function Test()
	{
		$formSubmit = $this->input->post('btn_delete1');
		if ($formSubmit == 'delete') {
			//print_r($_POST['selected_id']);die();
			$ids = $_POST['selected_id'];
			// $all_id = array();
			// 	foreach($_POST['selected_id'] as $row){
			//  		$all_id[] = $row;
			//  	}
			//  	$all_idimp = implode(",",$all_id);
			// $ids = explode(",", $all_idimp);
			// echo '<br>';
			//print_r($ids);
			$tbl = 'tbl_users';
			$res = $this->mm->deleteBulk($ids, $tbl);
			if ($res == true) {
				$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
			} else {
				$this->session->set_flashdata('emsg', 'Record not deleted. Error...');
			}
			redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
		}
		if ($formSubmit == 'view') {
			$col = 'id';
			$ids = $_POST['selected_id'];
			$tbl = 'tbl_users';
			$data['alllead'] = $this->mm->getWhereIn($col, $ids, $tbl);
			//print_r($data['alllead']);die();
			$this->load->view('admin/header');
			$this->load->view('admin/bulkemail', $data);
			$this->load->view('admin/footer');
		}
		if ($formSubmit == 'asign') {
			$col = 'id';
			$ids = $_POST['selected_id'];
			$tbl = 'tbl_users';
			$data['alllead'] = $this->mm->getWhereIn($col, $ids, $tbl);
			//print_r($data['alllead']);die();
			$this->load->view('admin/header');
			$this->load->view('admin/asign', $data);
			$this->load->view('admin/footer');
		}
		if ($formSubmit == 'moveto') {
			$col = 'id';
			$ids = $_POST['selected_id'];
			$tbl = 'tbl_users';
			$data['alllead'] = $this->mm->getWhereIn($col, $ids, $tbl);
			//print_r($data['alllead']);die();
			$this->load->view('admin/header');
			$this->load->view('admin/moveto', $data);
			$this->load->view('admin/footer');
		}
		if ($formSubmit == 'markcall') {
			$ids = $_POST['selected_id'];
			foreach ($ids as $rowid) {
				$rowid = $rowid;
				$tbl = 'tbl_users';
				$arr = array(
					'called' => '1'
				);
				$this->mm->updateData($arr, $rowid, $tbl);
			}
			$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
			redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
		}
		if ($formSubmit == 'marknotcall') {
			$ids = $_POST['selected_id'];
			foreach ($ids as $rowid) {
				$rowid = $rowid;
				$tbl = 'tbl_users';
				$arr = array(
					'called' => '0'
				);
				$this->mm->updateData($arr, $rowid, $tbl);
			}
			$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
			redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
		}
		if ($formSubmit == 'wapp') {
			$ids = $_POST['selected_id'];
			foreach ($ids as $rowid) {
				$rowid = $rowid;
				$tbl = 'tbl_users';
				$arr = array(
					'wapp' => '1'
				);
				$this->mm->updateData($arr, $rowid, $tbl);
			}
			$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
			redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
		}
		if ($formSubmit == 'uwapp') {
			$ids = $_POST['selected_id'];
			foreach ($ids as $rowid) {
				$rowid = $rowid;
				$tbl = 'tbl_users';
				$arr = array(
					'wapp' => '0'
				);
				$this->mm->updateData($arr, $rowid, $tbl);
			}
			$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
			redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
		}
	}

	public function	SendBulkEmail()
	{
		//print_r($_POST);die();

		$id = explode(',', $this->input->post('ids'));
		array_pop($id);
		//print_r($id);die();
		foreach ($id as $rowid) {
			$rowid = $rowid;
			$ts = 'tbl_users';
			$stud = $this->mm->getDataById($rowid, $ts);
			//print_r($stud);
			$tbl = 'tbl_chats';
			$arr = array(
				'enq_id' => $rowid,
				'msg' => $this->input->post('p'),
				'sender' => 'admin',
				'senddate' => date('Y-m-d H:i:s')
			);
			$this->mm->addData($arr, $tbl);

			if ($stud->lead_type == 'new') {
				$arr2 = array(
					'lead_type' => 'ongoing'
				);
				$this->mm->updateData($arr2, $stud->id, 'tbl_users');
			}
			$arr3 = array(
				'program' => $this->input->post('sg'),
				'egreeting' => $this->input->post('egreeting'),
				'greetname' => $stud->name,
				'email' => $stud->email,
				'p' => $this->input->post('p'),
				'postsignature' => $this->input->post('postsignature'),
				'senderemail' => $this->input->post('senderemail'),
				'pmobile' => $stud->mobile
			);
			if (!empty($stud->email)) {
				// send mail
				$config = array(
					'mailtype' => 'html',
					'charset'  => 'utf-8',
					'priority' => '1'
				);

				$dataMail = $arr3;

				$this->email->initialize($config);
				$this->email->from($this->input->post('senderemail'), "Aman Ahlawat");
				$this->email->to($stud->email);
				$this->email->subject('Aman Ahlawat');
				$message = $this->load->view('mailTemplate/replyemail', $dataMail, TRUE);
				$this->email->message($message);
				$this->email->send();
			}
		}

		$this->session->set_flashdata('smsg', 'Email sent Succesfully.');
		redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
	}

	public function	AsignLead()
	{
		//print_r($_POST);die();
		$id = explode(',', $this->input->post('ids'));
		array_pop($id);
		//print_r($id);die();
		foreach ($id as $rowid) {
			$rowid = $rowid;
			$web = array(
				'clr_id' => $this->input->post('clr_id'),
				'std_id' => $rowid
			);
			$checkAsignedLead = $this->mm->getCount($web, 'tbl_asignlead');
			if ($checkAsignedLead == 0) {
				$tbl = 'tbl_asignlead';
				$arr = array(
					'std_id' => $rowid,
					'clr_id' => $this->input->post('clr_id'),
					'status' => '1',
					'created_on' => date('Y-m-d H:i:s')
				);
				$this->mm->addData($arr, $tbl);
			}
		}

		$this->session->set_flashdata('smsg', 'Leads asigned Succesfully.');
		redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
	}

	public function	MoveLeads()
	{
		//print_r($_POST);die();
		$id = explode(',', $this->input->post('ids'));
		array_pop($id);
		//print_r($id);die();
		foreach ($id as $rowid) {
			$rowid = $rowid;
			$tbl = 'tbl_users';
			$arr = array(
				'lead_type' => $this->input->post('lead_type')
			);
			$this->mm->updateData($arr, $rowid, $tbl);
		}
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
	}
	public function setNumber()
	{
		if ($this->input->post('limit_per_page')) {
			$_SESSION['limit_per_page'] = $this->input->post('limit_per_page');
		} else {
			$_SESSION['limit_per_page'] = '100';
		}
	}

	public function setPageNumber()
	{
		if ($this->input->post('id1')) {
			$_SESSION['page_number'] = $this->input->post('id1');
		} else {
			$_SESSION['page_number'] = '1';
		}
	}
	public function setPageNumber2()
	{
		if ($this->input->post('uri3')) {
			$_SESSION['page_number'] = '1';
		} else {
			$_SESSION['page_number'] = '1';
		}
	}
	public function setPageNumberCl()
	{
		if ($this->input->post('uri3')) {
			$_SESSION['cl_leadtype'] = $this->input->post('uri3');
			$_SESSION['page_number'] = '1';
		} else {
			$_SESSION['cl_leadtype'] = 'new';
			$_SESSION['page_number'] = '1';
		}
	}

	public function updateMobile()
	{
		if ($this->input->post('mobile')) {
			$arr = array('mobile' => $this->input->post('mobile'));
			echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
		}
	}
	public function updateCourse()
	{
		if ($this->input->post('course')) {
			$arr = array('intrested_course' => $this->input->post('course'));
			echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
		}
	}

	public function updateEmail()
	{
		if ($this->input->post('email')) {
			$arr = array('email' => $this->input->post('email'));
			echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
		}
	}
	public function updateName()
	{
		if ($this->input->post('name')) {
			$arr = array('name' => $this->input->post('name'));
			echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
		}
	}
	public function updateAll()
	{
		if ($this->input->post('id')) {
			$arr = array(
				'name' => $this->input->post('uname'),
				'father' => $this->input->post('ufather'),
				'email' => $this->input->post('uemail'),
				'mobile' => $this->input->post('umobile'),
				'city' => $this->input->post('ucity'),
				'state' => $this->input->post('ustate'),
				'country' => $this->input->post('ucountry')
			);
			echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
		}
	}
	public function updateDtl()
	{
		if ($this->input->post('id')) {
			$arr = array(
				'name' => $this->input->post('name'),
				'father' => $this->input->post('father'),
				'mother' => $this->input->post('mother'),
				'email' => $this->input->post('email'),
				'email2' => $this->input->post('email2'),
				'email3' => $this->input->post('email3'),
				'mobile' => $this->input->post('mobile'),
				'mobile2' => $this->input->post('mobile2'),
				'mobile3' => $this->input->post('mobile3'),
				'city' => $this->input->post('city'),
				'state' => $this->input->post('state'),
				'country' => $this->input->post('country'),
				'event' => $this->input->post('event'),
				'intrested_course' => $this->input->post('course')
			);
			echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
		}
	}
	public function ContactInfoLeads()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/continfoleads');
		$this->load->view('admin/footer');
	}
	public function getInfoLeads()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/get-info');
		$this->load->view('admin/footer');
	}
	public function migrationInfoLeads()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/migration-info');
		$this->load->view('admin/footer');
	}

	public function counsellorProfile()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/cprofile');
		$this->load->view('admin/footer');
	}

	public function DeleteAjax()
	{
		if ($this->input->post('id')) {
			echo $this->mm->deleteData($this->input->post('id'), $this->input->post('tbl'));
		}
	}


	public function setuB()
	{
		if ($this->input->post('id')) {
			$id = $this->input->post('id');
			$val = $this->input->post('val');
			if ($val == 1) {
				$val = 0;
			} elseif ($val == 0) {
				$val = 1;
			}
			$arr = array('ub' => $val,);
			echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_admin');
		}
	}

	public function Agent()
	{
		$data['agent'] = $this->mm->getAllData('tbl_agent');
		$this->load->view('admin/header');
		$this->load->view('admin/agent', $data);
		$this->load->view('admin/footer');
	}
	public function AgentProfile()
	{
		$data['agent'] = $this->mm->getAllData3('agentid', $this->uri->segment(3), 'tbl_agent');
		$this->load->view('admin/header');
		$this->load->view('admin/agentprofile', $data);
		$this->load->view('admin/footer');
	}
	public function allowLogin()
	{
		if ($this->input->post('id')) {
			$id = $this->input->post('id');
			$val = $this->input->post('val');
			if ($val == 1) {
				$val = 0;
			} elseif ($val == 0) {
				$val = 1;
			}
			$arr = array('is_valid' => $val,);
			echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_agent');
		}
	}
	public function updateAgreement()
	{
		$tbl = 'tbl_agent';
		$arr = array(
			'agreement_date' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files"]["name"] != '') {
			$fname = "Agreement_" . $this->uri->segment(3) . "_" . date("Ymd_His");
			$ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/agent/';
			$config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf|docx';
			$config1['file_name'] = $fname . '.' . $ext;
			$this->load->library('upload', $config1);
			if ($this->upload->do_upload('files')) {
				$data1 = array('upload_data' => $this->upload->data());
				$arr['agreement_path'] = base_url('assets/uploadFiles/agent/') . $data1['upload_data']['file_name'];
				$arr['agreement_name'] = $data1['upload_data']['file_name'];
			} else {
				$this->session->set_flashdata('emsg', 'Corrupt file.');
				redirect(base_url() . 'Admin/AgentProfile/' . $this->uri->segment(3));
			}
		}
		$where = array('agentid' => $this->uri->segment(3));
		$this->mm->updateDataWhere($where, $arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/AgentProfile/' . $this->uri->segment(3));
	}
	public function updateCertificate()
	{
		$tbl = 'tbl_agent';
		$arr = array(
			'certificate_date' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files"]["name"] != '') {
			$fname = "Certificate_" . $this->uri->segment(3) . "_" . date("Ymd_His");
			$ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/agent/';
			$config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf|docx';
			$config1['file_name'] = $fname . '.' . $ext;
			$this->load->library('upload', $config1);
			if ($this->upload->do_upload('files')) {
				$data1 = array('upload_data' => $this->upload->data());
				$arr['certificate_path'] = base_url('assets/uploadFiles/agent/') . $data1['upload_data']['file_name'];
				$arr['certificate_name'] = $data1['upload_data']['file_name'];
			} else {
				$this->session->set_flashdata('emsg', 'Corrupt file.');
				redirect(base_url() . 'Admin/AgentProfile/' . $this->uri->segment(3));
			}
		}
		$where = array('agentid' => $this->uri->segment(3));
		$this->mm->updateDataWhere($where, $arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . 'Admin/AgentProfile/' . $this->uri->segment(3));
	}
	public function BulkAction()
	{
		$formSubmit = $this->input->post('btn_delete1');
		if ($formSubmit == 'delete') {
			//print_r($_POST['selected_id']);die();
			$ids = $_POST['selected_id'];
			// $all_id = array();
			// 	foreach($_POST['selected_id'] as $row){
			//  		$all_id[] = $row;
			//  	}
			//  	$all_idimp = implode(",",$all_id);
			// $ids = explode(",", $all_idimp);
			// echo '<br>';
			//print_r($ids);
			$tbl = 'tbl_users';
			$res = $this->mm->deleteBulk($ids, $tbl);
			if ($res == true) {
				$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
			} else {
				$this->session->set_flashdata('emsg', 'Record not deleted. Error...');
			}
			redirect(base_url() . 'Admin/StudentLeads/' . $this->uri->segment(3));
		}
		if ($formSubmit == 'asignbrochure') {
			$col = 'id';
			$ids = $_POST['selected_id'];
			$data['allbrochure'] = $this->mm->getWhereIn($col, $ids, 'tbl_universities');
			$data['utype'] = 'agent';
			//print_r($data['alllead']);die();
			$this->load->view('admin/header');
			$this->load->view('admin/asignbrochure', $data);
			$this->load->view('admin/footer');
		}
		if ($formSubmit == 'asignbrochuretoc') {
			$col = 'id';
			$ids = $_POST['selected_id'];
			$data['allbrochure'] = $this->mm->getWhereIn($col, $ids, 'tbl_universities');
			$data['utype'] = 'counsellor';
			$this->load->view('admin/header');
			$this->load->view('admin/asignbrochure', $data);
			$this->load->view('admin/footer');
		}
	}
	public function	AsignBrochure()
	{
		//print_r($_POST);die();
		$id = explode(',', $this->input->post('ids'));
		array_pop($id);
		//print_r($id);die();
		foreach ($id as $rowid) {
			$rowid = $rowid;
			$web = array(
				'userid' => $this->input->post('agentid'),
				'unid' => $rowid
			);
			$checkAsignedBrochure = $this->mm->getCount($web, 'tbl_asignbrochure');
			if ($checkAsignedBrochure == 0) {
				$tbl = 'tbl_asignbrochure';
				$arr = array(
					'usertype' => $this->input->post('utype'),
					'userid' => $this->input->post('agentid'),
					'unid' => $rowid,
					'status' => '1',
					'created_on' => date('Y-m-d H:i:s')
				);
				$this->mm->addData($arr, $tbl);
			}
		}
		$this->session->set_flashdata('smsg', 'Brochure asigned Succesfully.');
		redirect(base_url() . 'Admin/Universities/');
	}
	public function ajaxUpdate()
	{
		if ($this->input->post('id')) {
			$id = $this->input->post('id');
			$val = $this->input->post('val');
			$tbl = $this->input->post('tbl');
			$col = $this->input->post('col');
			$arr = array($col => $val);
			echo $this->mm->updateData($arr, $id, $tbl);
		}
	}
	public function ajaxBulkUpdate()
	{
		if ($this->input->post('ids')) {
			$id = $this->input->post('ids');
			$val = $this->input->post('val');
			$tbl = $this->input->post('tbl');
			$col = $this->input->post('col');
			for ($count = 0; $count < count($id); $count++) {
				$arr = array($col => $val);
				echo $this->mm->updateData($arr, $id[$count], $tbl);
			}
		}
	}
	public function ajaxBulkDelete()
	{
		if ($this->input->post('ids')) {
			$id = $this->input->post('ids');
			$tbl = $this->input->post('tbl');
			for ($count = 0; $count < count($id); $count++) {
				echo $this->mm->deleteData($id[$count], $tbl);
			}
		}
	}
	public function ajaxAsignLeadDelete()
	{
		if ($this->input->post('ids')) {
			$id = $this->input->post('ids');
			$tbl = $this->input->post('tbl');
			$clr_id = $this->input->post('clr_id');
			for ($count = 0; $count < count($id); $count++) {
				$where = array(
					'std_id' => $id[$count],
					'clr_id' => $clr_id
				);
				echo $this->mm->deleteByWhere($where, $tbl);
			}
		}
	}
	public function DeleteAjaxAsignLead()
	{
		if ($this->input->post('id')) {
			$id = $this->input->post('id');
			$tbl = $this->input->post('tbl');
			$clr_id = $this->input->post('clr_id');
			$where = array(
				'std_id' => $id,
				'clr_id' => $clr_id
			);
			echo $this->mm->deleteByWhere($where, $tbl);
		}
	}


	public function ajaxAsignLeads()
	{
		if ($this->input->post('ids')) {
			$id = $this->input->post('ids');
			for ($count = 0; $count < count($id); $count++) {
				$web = array(
					'clr_id' => $this->input->post('clr_id'),
					'std_id' => $id[$count]
				);
				$checkAsignedLead = $this->mm->getCount($web, 'tbl_asignlead');
				if ($checkAsignedLead == 0) {
					$tbl = 'tbl_asignlead';
					$arr = array(
						'std_id' => $id[$count],
						'clr_id' => $this->input->post('clr_id'),
						'status' => '1',
						'created_on' => date('Y-m-d H:i:s')
					);
					$this->mm->addData($arr, 'tbl_asignlead');
				}
			}
		}
	}


	public function duplicate()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/duplicate');
		$this->load->view('admin/footer');
	}
	public function AgentStudent()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/agentstudentleads');
		$this->load->view('admin/footer');
	}
	public function Trash()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/trash');
		$this->load->view('admin/footer');
	}
	public function setPageTab()
	{
		if ($this->input->post('val')) {
			$_SESSION['c_page_tab'] = $this->input->post('val');
		}
	}
	public function branch()
	{
		$tbl = 'tbl_branch';
		$data['branch'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/branch', $data);
		$this->load->view('admin/footer');
	}
	public function addBranch()
	{
		$slug = slugify($this->input->post('name'));
		$tbl = 'tbl_branch';
		$arr = array(
			'name' => trim(preg_replace('/\s+/', ' ', $this->input->post('name'))),
			'slug' => $slug,
			'address' => $this->input->post('address'),
			'email' => $this->input->post('email'),
			'mobile' => $this->input->post('mobile'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url('Admin/branch/'));
	}
	public function updateBranch()
	{
		$slug = slugify($this->input->post('name'));
		$tbl = 'tbl_branch';
		$arr = array(
			'name' => trim(preg_replace('/\s+/', ' ', $this->input->post('name'))),
			'slug' => $slug,
			'address' => $this->input->post('address'),
			'email' => $this->input->post('email'),
			'mobile' => $this->input->post('mobile')
		);
		$upd = $this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('Admin/branch/'));
	}
	public function tutors()
	{
		$tbl = 'tbl_admin';
		$whr = ['role' => 'tutor'];
		$data['tutors'] = $this->mm->getAllData7($whr, $tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/tutors', $data);
		$this->load->view('admin/footer');
	}
	public function addTutors()
	{
		$password = $this->generatePass(8);
		$tbl = 'tbl_admin';
		$loginid = $this->generateId3('TUT', 'tbl_admin', 'tutor');
		$arr = array(
			'loginid' => $loginid,
			'password' => $password,
			'role' => 'tutor',
			'name' => $this->input->post('name'),
			'email' => $this->input->post('email'),
			'mobile' => $this->input->post('mobile'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		if ($this->input->post('sendemail')) {
			if (!empty($this->input->post('email'))) {
				$config = array(
					'mailtype' => 'html',
					'charset'  => 'utf-8',
					'priority' => '1'
				);
				$dataMail = $arr;
				$this->email->initialize($config);
				$this->email->from("noreply", "Britannica Coaching");
				$this->email->to($this->input->post('email'));
				$this->email->subject('Login details');
				$message = $this->load->view('mailTemplate/sendlogindetail', $dataMail, TRUE);
				$this->email->message($message);
				$this->email->send();
			}
		}
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url('Admin/tutors'));
	}
	public function updateTutors()
	{
		$tbl = 'tbl_admin';
		$arr = array(
			'name' => $this->input->post('name'),
			'email' => $this->input->post('email'),
			'mobile' => $this->input->post('mobile')
		);
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('Admin/tutors/'));
	}
	public function emailMobileValidation()
	{
		$val = $this->input->post('val');
		$tbl = $this->input->post('tbl');
		$col = $this->input->post('col');
		if ($this->input->post('id')) {
			//echo "1";
			$id = $this->input->post('id');
			$where = array($col => $val);
			$where['id !='] = $id;
			//print_r($where);
		} else {
			//echo "2";
			$where = array($col => $val);
			//print_r($where);
		}
		echo $this->mm->getCount($where, $tbl);
	}
	public function Classes()
	{
		$tbl = 'tbl_classes';
		$data['classes'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/classes', $data);
		$this->load->view('admin/footer');
	}
	public function addClass()
	{
		// printArray($_POST);
		// die;
		$tbl = 'tbl_classes';
		$arr = array(
			'name' => $this->input->post('name'),
			'test' => $this->input->post('test'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$lastid = $this->db->insert_id();
		$m_type = $this->input->post('m_type');
		$section_name = $this->input->post('section_name');
		$section_count = $this->input->post('section_count');
		for ($i = 0; $i < count($m_type); $i++) {
			$arr2 = array(
				'class_id' => $lastid,
				'm_type' => $m_type[$i],
				'section_name' => $section_name[$i],
				'section_count' => $section_count[$i],
				'status' => '1',
				'created_on' => date('Y-m-d H:i:s')
			);
			$this->mm->addData($arr2, 'tbl_question_count');
		}
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url($this->cname() . '/Classes/'));
	}
	public function updateClass()
	{
		// printArray($_POST);
		// die;
		$tbl = 'tbl_classes';
		$arr = array(
			'name' => $this->input->post('name'),
			'test' => $this->input->post('test')
		);
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		//$lastid = $this->db->insert_id();
		$m_id = $this->input->post('m_id');
		$m_type = $this->input->post('m_type');
		$section_name = $this->input->post('section_name');
		$section_count = $this->input->post('section_count');
		for ($i = 0; $i < count($m_id); $i++) {
			$arr2 = array(
				'section_name' => $section_name[$i],
				'section_count' => $section_count[$i]
			);
			$this->mm->updateData($arr2, $m_id[$i], 'tbl_question_count');
		}
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('Admin/Classes'));
	}
	public function Batches()
	{
		$tbl = 'tbl_batches';
		$data['batches'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/batches', $data);
		$this->load->view('admin/footer');
	}
	public function addBatches()
	{
		$tbl = 'tbl_batches';
		$arr = array(
			'branch_id' => $this->input->post('branch_id'),
			'class_id' => $this->input->post('class_id'),
			'name' => $this->input->post('name'),
			'start_time' => $this->input->post('start_time'),
			'end_time' => $this->input->post('end_time'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		$where = [
			'branch_id' => $this->input->post('branch_id'),
			'class_id' => $this->input->post('class_id'),
			'name' => $this->input->post('name'),
		];
		$con = $this->mm->getCount($where, $tbl);
		if ($con == 0) {
			$this->mm->addData($arr, $tbl);
			$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		} else {
			$this->session->set_flashdata('emsg', 'Record already exist.');
		}
		redirect(base_url('Admin/Batches/'));
	}
	public function updateBatches()
	{
		$tbl = 'tbl_batches';
		$arr = array(
			'branch_id' => $this->input->post('branch_id'),
			'class_id' => $this->input->post('class_id'),
			'name' => $this->input->post('name'),
			'start_time' => $this->input->post('start_time'),
			'end_time' => $this->input->post('end_time')
		);
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('Admin/Batches'));
	}
	public function tutor()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/tutorprofile');
		$this->load->view('admin/footer');
	}
	public function asignClass()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_asignclass';
		$arr = array(
			'tut_id' => $this->uri->segment(3),
			'cls_id' => $this->input->post('class'),
			'branch_id' => $this->input->post('branch'),
			'batch_id' => $this->input->post('batch'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		$where = array(
			'tut_id' => $this->uri->segment(3),
			'cls_id' => $this->input->post('class'),
			'branch_id' => $this->input->post('branch'),
			'batch_id' => $this->input->post('batch')
		);
		$check = $this->mm->getCount($where, $tbl);
		if ($check == 0) {
			$this->mm->addData($arr, $tbl);
			$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		} else {
			$this->session->set_flashdata('smsg', 'Record Existed.');
		}
		redirect(base_url('Admin/tutor/' . $this->uri->segment(3)));
	}
	public function updtutorTab()
	{
		if ($this->input->post('val')) {
			$_SESSION['tutor_page_tab'] = $this->input->post('val');
		}
	}
	public function enrolStudent()
	{
		if ($this->input->post('id')) {

			$loginid = $this->generateId2('STD', 'tbl_enrolstudents');

			$arr = array(
				'loginid' => $loginid,
				'password' => $this->generatePass(8),
				'leadid' => $this->input->post('id'),
				'name' => $this->input->post('name'),
				'email' => $this->input->post('email'),
				'mobile' => $this->input->post('mobile'),
				'fee_date' => $this->input->post('fee_date'),
				'fee_due_date' => $this->input->post('fee_due_date'),
				'branchid' => $this->input->post('branchid'),
				'classid' => $this->input->post('classid'),
				'status' => '1',
				'created_on' => date('Y-m-d H:i:s')
			);
			$arr2 = array(
				'enrolled' => 1
			);
			$done = $this->mm->addData($arr, 'tbl_enrolstudents');
			if ($done) {
				$upddone = $this->mm->updateData($arr2, $this->input->post('id'), 'tbl_users');
				if ($upddone) {
					if (!empty($this->input->post('email'))) {
						// send mail
						$config = array(
							'mailtype' => 'html',
							'charset'  => 'utf-8',
							'priority' => '1'
						);
						$dataMail = $arr;
						$this->email->initialize($config);
						$this->email->from("noreply", "Concordia");
						$this->email->to($this->input->post('email'));
						$this->email->subject('Login details');
						$message = $this->load->view('mailTemplate/sendlogindetail', $dataMail, TRUE);
						$this->email->message($message);
						$this->email->send();
					}
				}
				$this->session->set_flashdata('smsg', 'Student enrolled Sucessfully');
			}
		}
	}
	public function Students()
	{
		$tbl = 'tbl_users';
		$where = array('enrolled' => 1,);
		$data['students'] = $this->mm->getAllData7($where, $tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/students', $data);
		$this->load->view('admin/footer');
	}
	public function demoStudent()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/demostudent');
		$this->load->view('admin/footer');
	}
	public function deleteEnrollStudent()
	{
		if ($this->input->post('id')) {
			$done = $this->mm->deleteData($this->input->post('id'), $this->input->post('tbl'));
			if ($done) {
				$arr = array('enrolled' => 0);
				$this->mm->updateData($arr, $this->input->post('leadid'), 'tbl_users');
			}
		}
	}
	public function updStudentTab()
	{
		if ($this->input->post('val')) {
			$_SESSION['student_page_tab'] = $this->input->post('val');
		}
	}
	public function updBranchClass()
	{
		if ($this->input->post('id')) {
			$arr = array(
				'branchid' => $this->input->post('branchid'),
				'classid' => $this->input->post('classid')
			);
			$this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
		}
	}
	public function Announcements()
	{
		$tbl = 'tbl_announcements';
		$whr = array('id !=' => 0);
		$data['rows'] = $this->mm->getDataByOW('id', 'DESC', $whr, $tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/announcements', $data);
		$this->load->view('admin/footer');
	}
	public function addAnnouncements()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_announcements';
		$roles = $this->input->post('role');
		foreach ($roles as $role) {
			$arr = array(
				'role' => $role,
				'message' => $this->input->post('message'),
				'status' => '1',
				'created_on' => date('Y-m-d H:i:s')
			);
			$this->mm->addData($arr, $tbl);
		}
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url('Admin/Announcements/'));
	}
	public function updAnnouncements()
	{
		$tbl = 'tbl_announcements';
		$arr = array(
			//'role' => $this->input->post('role'),
			'message' => $this->input->post('message'),
			'updated_on' => date('Y-m-d H:i:s')
		);
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('Admin/Announcements/'));
	}
	public function user()
	{
		$this->load->view('admin/header');
		$this->load->view('common/userprofile');
		$this->load->view('admin/footer');
	}
	public function Books()
	{
		$tbl = 'tbl_booksdetails';
		//$data['emailheader'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/books', $data);
		$this->load->view('admin/footer');
	}
	public function addBooks()
	{
		// printArray($_POST);
		// printArray($_FILES);
		// die;
		$tbl = 'tbl_booksdetails';
		$arr = array(
			'class_id' => $this->input->post('class_id'),
			'classbranchid' => $this->input->post('classbranchid'),
			'name' => $this->input->post('name'),
			'slug' => slugify($this->input->post('name')),
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url($this->cname() . '/Books'));
	}
	public function updateBooks()
	{
		$tbl = 'tbl_booksdetails';
		$arr = array(
			'class_id' => $this->input->post('class_id'),
			'classbranchid' => $this->input->post('classbranchid'),
			'name' => $this->input->post('name'),
			'slug' => slugify($this->input->post('name')),
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url($this->cname() . '/Books'));
	}
	public function Book()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/booktree');
		$this->load->view('admin/footer');
	}
	public function Syllabus()
	{
		//printArray($_GET);
		$tbl = 'tbl_syllabus';
		//$data['syllabus'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/syllabus', $data);
		$this->load->view('admin/footer');
	}
	public function addSyllabus()
	{
		//printArray($_POST);
		// printArray($_FILES);
		// echo count($_FILES['files1']['name']);
		// echo count($_FILES['files2']['name']);
		//die;
		$tbl = 'tbl_syllabus';
		$arr = array(
			'b_id' => $this->input->post('b_id'),
			'test' => $this->input->post('test'),
			'm_type' => $this->input->post('m_type'),
			'sec' => $this->input->post('sec'),
			'class_id' => $this->input->post('class_id'),
			'class_day' => $this->input->post('class_day'),
			'question' => $this->input->post('question'),
			'created_by' => $this->session->userdata('userid'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		$done = $this->mm->addData($arr, $tbl);
		$insert_id = $this->db->insert_id();
		if ($done) {
			if ($_FILES['files1']['name'][0] != '') {
				$filesCount = count($_FILES['files1']['name']);
				for ($i = 0; $i < $filesCount; $i++) {
					$fname = "Audio_" . date("Ymd_His");
					$_FILES['upload_File']['name'] = $_FILES['files1']['name'][$i];
					$_FILES['upload_File']['type'] = $_FILES['files1']['type'][$i];
					$_FILES['upload_File']['tmp_name'] = $_FILES['files1']['tmp_name'][$i];
					$_FILES['upload_File']['error'] = $_FILES['files1']['error'][$i];
					$_FILES['upload_File']['size'] = $_FILES['files1']['size'][$i];
					$ext = $file_ext = pathinfo($_FILES["upload_File"]["name"], PATHINFO_EXTENSION);
					$uploadPath = './uploads/audio/';
					$config['upload_path'] = $uploadPath;
					$config['allowed_types'] = 'mp3|wav|mpeg|flac|ogg';
					//$config['max_size'] = 99999;
					$config['file_name'] = $fname . '.' . $ext;
					$this->load->library('upload', $config);
					$this->upload->initialize($config);
					if ($this->upload->do_upload('upload_File')) {
						$fileData = $this->upload->data();
						$uploadData[$i]['filename'] = $fileData['file_name'];
						$uploadData[$i]['file_type'] = $_FILES['upload_File']['type'];
						$uploadData[$i]['filepath'] = 'uploads/audio/' . $fileData['file_name'];
						$uploadData[$i]['syl_id'] = $insert_id;
						$uploadData[$i]['created_on'] = date("Y-m-d H:i:s");
					} else {
						$this->session->set_flashdata('emsg', $this->upload->display_errors());
					}
				}
				if (!empty($uploadData)) {
					//Insert file information into the database
					$insert = $this->mm->insert2($uploadData, 'tbl_audios');
					if ($insert) {
						$statusMsg = 'Files uploaded successfully.';
						$this->session->set_flashdata('smsg', $statusMsg);
					} else {
						$statusMsg = 'Some problem occurred, please try again.';
						$this->session->set_flashdata('emsg', $statusMsg);
					}
				}
			}
			if ($_FILES['files2']['name'][0] != '') {
				$filesCount = count($_FILES['files2']['name']);
				for ($i = 0; $i < $filesCount; $i++) {
					$fname = "docs_" . date("Ymd_His");
					$_FILES['upload_File']['name'] = $_FILES['files2']['name'][$i];
					$_FILES['upload_File']['type'] = $_FILES['files2']['type'][$i];
					$_FILES['upload_File']['tmp_name'] = $_FILES['files2']['tmp_name'][$i];
					$_FILES['upload_File']['error'] = $_FILES['files2']['error'][$i];
					$_FILES['upload_File']['size'] = $_FILES['files2']['size'][$i];
					$ext = $file_ext = pathinfo($_FILES["upload_File"]["name"], PATHINFO_EXTENSION);
					$uploadPath = './uploads/docs/';
					$config['upload_path'] = $uploadPath;
					$config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
					$config['max_size'] = 99999;
					$config['file_name'] = $fname . '.' . $ext;
					$this->load->library('upload', $config);
					$this->upload->initialize($config);
					if ($this->upload->do_upload('upload_File')) {
						$fileData = $this->upload->data();
						$uploadData[$i]['filename'] = $fileData['file_name'];
						$uploadData[$i]['file_type'] = $_FILES['upload_File']['type'];
						$uploadData[$i]['filepath'] = 'uploads/docs/' . $fileData['file_name'];
						$uploadData[$i]['syl_id'] = $insert_id;
						$uploadData[$i]['created_on'] = date("Y-m-d H:i:s");
					} else {
						$this->session->set_flashdata('emsg', $this->upload->display_errors());
					}
				}
				if (!empty($uploadData)) {
					//Insert file information into the database
					$insert = $this->mm->insert2($uploadData, 'tbl_docs');
					if ($insert) {
						$statusMsg = 'Files uploaded successfully.';
						$this->session->set_flashdata('smsg', $statusMsg);
					} else {
						$statusMsg = 'Some problem occurred, please try again.';
						$this->session->set_flashdata('emsg', $statusMsg);
					}
				}
			}
		}
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url('Admin/Syllabus/?b_id=' . $_POST['b_id'] . '&test=' . $_POST['test'] . '&m_type=' . $_POST['m_type'] . '&sec=' . $_POST['sec']));
	}
	public function updateSyllabus()
	{
		$tbl = 'tbl_syllabus';
		$arr = array(
			'b_id' => $this->input->post('b_id'),
			'test' => $this->input->post('test'),
			'm_type' => $this->input->post('m_type'),
			'sec' => $this->input->post('sec'),
			'class_id' => $this->input->post('class_id'),
			'class_day' => $this->input->post('class_day'),
			'question' => $this->input->post('question'),
			'created_by' => $this->session->userdata('tutorid'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('Admin/Syllabus/?b_id=' . $_POST['b_id'] . '&test=' . $_POST['test'] . '&m_type=' . $_POST['m_type'] . '&sec=' . $_POST['sec']));
	}
	public function Dictionary()
	{
		$this->load->view('admin/header');
		$this->load->view('student/dictionary');
		$this->load->view('admin/footer');
	}
	public function Subsitution()
	{
		$tbl = 'tbl_subsitution';
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('common/Subsitution', $data);
		$this->load->view('admin/footer');
	}
	public function ClassBranch()
	{
		$tbl = 'tbl_classbranch';
		$data['classes'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/classbranch', $data);
		$this->load->view('admin/footer');
	}
	public function addClassBranch()
	{
		// printArray($_POST);
		// die;
		$tbl = 'tbl_classbranch';
		$arr = array(
			'class_id' => $this->input->post('class_id'),
			'class_branch' => $this->input->post('class_branch'),
			'slug' => slugify($this->input->post('class_branch')),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		$whr = [
			'class_id' => $this->input->post('class_id'),
			'class_branch' => $this->input->post('class_branch'),
		];
		$cnt = $this->mm->getCount($whr, $tbl);
		if ($cnt == 0) {
			$this->mm->addData($arr, $tbl);
			$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		} else {
			$this->session->set_flashdata('smsg', 'Record already exist.');
		}
		redirect(base_url($this->cname() . '/ClassBranch/'));
	}
	public function updateClassBranch()
	{
		// printArray($_POST);
		// die;
		$tbl = 'tbl_classbranch';
		$arr = array(
			'class_id' => $this->input->post('class_id'),
			'class_branch' => $this->input->post('class_branch'),
			'slug' => slugify($this->input->post('class_branch')),
		);
		$cnt = $this->mm->getCount($arr, $tbl);
		if ($cnt == 0) {
			$this->mm->updateData($arr, $this->input->post('id'), $tbl);
			$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		} else {
			$this->session->set_flashdata('smsg', 'Record already exist.');
		}
		redirect(base_url('Admin/ClassBranch'));
	}
	public function leadstatus()
	{
		$tbl = 'tbl_leadstatus';
		$whr = array('id !=' => 0);
		$data['leadstatus'] = $this->mm->getDataByOW('priority', 'ASC', $whr, $tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/leadstatus', $data);
		$this->load->view('admin/footer');
	}
	public function addleadstatus()
	{
		$priority = $this->mm->getLastPriority();
		$priority = $priority->priority + 1;
		$slug = slugify($this->input->post('title'));
		$tbl = 'tbl_leadstatus';
		$arr = array(
			'title' => trim(preg_replace('/\s+/', ' ', $this->input->post('title'))),
			'slug' => $slug,
			'move_to' => $this->input->post('move_to'),
			'priority' => $priority,
			'created_on' => date('Y-m-d H:i:s')
		);
		$count = $this->mm->getCount(['title' => $this->input->post('title')], $tbl);
		if ($count == 0) {
			$this->mm->addData($arr, $tbl);
			$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		} else {
			$this->session->set_flashdata('smsg', 'Record already exist.');
		}
		redirect(base_url('Admin/leadstatus/'));
	}
	public function updateleadstatus()
	{
		$slug = slugify($this->input->post('title'));
		$tbl = 'tbl_leadstatus';
		$arr = array(
			'title' => trim(preg_replace('/\s+/', ' ', $this->input->post('title'))),
			'slug' => $slug,
			'move_to' => $this->input->post('move_to'),
		);
		$count = $this->mm->getCount(['title' => $this->input->post('title'), 'id !=' => $this->input->post('id')], $tbl);
		if ($count == 0) {
			$this->mm->updateData($arr, $this->input->post('id'), $tbl);
			$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		} else {
			$this->session->set_flashdata('smsg', 'Record already exist.');
		}
		redirect(base_url('Admin/leadstatus/'));
	}
	public function leadsubstatus()
	{
		$tbl = 'tbl_leadsubstatus';
		$data['leadsubstatus'] = $this->mm->getLeadSubStatus();
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('admin/header');
		$this->load->view('admin/leadsubstatus', $data);
		$this->load->view('admin/footer');
	}
	public function addleadsubstatus()
	{
		$slug = slugify($this->input->post('sub_status'));
		$tbl = 'tbl_leadsubstatus';
		$arr = array(
			'sub_status' => trim(preg_replace('/\s+/', ' ', $this->input->post('sub_status'))),
			'sub_status_slug' => $slug,
			'status_id' => $this->input->post('status_id'),
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url('Admin/leadsubstatus/'));
	}
	public function updateleadsubstatus()
	{
		$slug = slugify($this->input->post('sub_status'));
		$tbl = 'tbl_leadsubstatus';
		$arr = array(
			'sub_status' => trim(preg_replace('/\s+/', ' ', $this->input->post('sub_status'))),
			'sub_status_slug' => $slug,
			'status_id' => $this->input->post('status_id'),
		);
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('Admin/leadsubstatus/'));
	}
	public function student()
	{
		$data['student'] = $this->mm->getAllData3('id', $this->uri->segment(3), 'tbl_users');
		$data['userrole'] = 'admin';
		$this->load->view('admin/header');
		$this->load->view('common/studentprofile', $data);
		$this->load->view('admin/footer');
	}
}
