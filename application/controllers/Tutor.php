<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tutor extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('MasterModel', 'mm');
		$this->load->helper('url');
		$this->load->helper('cookie');
		$this->load->library('session');
		$this->load->library('csvimport');
		date_default_timezone_set("Asia/kolkata");
		if (!isset($_SESSION['tutorLoggedIn'])) {
			if (is_null(get_cookie('tutorLoggedIn'))) {
				redirect(base_url('TutorLogin/login'));
			} else {
				redirect(base_url('TutorLogin/SetCookie'));
			}
		}
	}
	public function index()
	{
		$this->load->view('tutor/header');
		$this->load->view('tutor/index');
		$this->load->view('tutor/footer');
	}
	public function Profile()
	{
		$tbl = 'tbl_tutors';
		$id = $this->session->userdata('tutorloginid');
		$where = array('loginid' => $id);
		$data['profile'] = $this->mm->getUserDetails3($where, $tbl);

		$this->load->view('tutor/header');
		$this->load->view('tutor/profile', $data);
		$this->load->view('tutor/footer');
	}
	public function UpdateProfile()
	{
		$tbl = 'tbl_tutors';
		$id = $this->session->userdata('tutorid');
		$arr = array(
			'name' => $this->input->post('name'),
			'password' => $this->input->post('password'),
			'email' => $this->input->post('email'),
		);
		$this->mm->UpdateData($arr, $id, $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('tutor-profile'));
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
				$where = array(
					'std_id' => $id[$count],
					'clr_id' => $this->session->userdata('userid')
				);
				echo $this->mm->updateDataWhere($where, $arr, $tbl);
			}
		}
	}
	public function ajaxUpdate()
	{
		if ($this->input->post('id')) {
			$id = $this->input->post('id');
			$val = $this->input->post('val');
			$tbl = $this->input->post('tbl');
			$col = $this->input->post('col');
			$arr = array($col => $val);
			$where = array(
				'std_id' => $id,
				'clr_id' => $this->session->userdata('userid')
			);
			echo $this->mm->updateDataWhere($where, $arr, $tbl);
		}
	}
	public function Classes()
	{
		$tbl = 'tbl_asignclass';
		$tut_id = $this->session->userdata('tutorloginid');
		$where = array('tut_id' => $tut_id);
		$data['classes'] = $this->mm->getAllData7($where, $tbl);

		$this->load->view('tutor/header');
		$this->load->view('tutor/classes', $data);
		$this->load->view('tutor/footer');
	}
	public function Upload()
	{
		$tbl = 'tbl_tutorupload';

		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('tutor/header');
		$this->load->view('tutor/upload', $data);
		$this->load->view('tutor/footer');
	}
	public function addNotes()
	{
		// printArray($_POST);
		// printArray($_FILES);
		// die();
		$tbl = 'tbl_tutorupload';
		$un = trim(str_replace(' ', '-', $this->input->post('title')), '-');
		if (!empty($_FILES['upload_Files']['name'])) {
			$filesCount = count($_FILES['upload_Files']['name']);
			for ($i = 0; $i < $filesCount; $i++) {
				$fname = $un . "_" . date("Ymd_His");
				$_FILES['upload_File']['name'] = $_FILES['upload_Files']['name'][$i];
				$_FILES['upload_File']['type'] = $_FILES['upload_Files']['type'][$i];
				$_FILES['upload_File']['tmp_name'] = $_FILES['upload_Files']['tmp_name'][$i];
				$_FILES['upload_File']['error'] = $_FILES['upload_Files']['error'][$i];
				$_FILES['upload_File']['size'] = $_FILES['upload_Files']['size'][$i];
				$ext = $file_ext = pathinfo($_FILES["upload_File"]["name"], PATHINFO_EXTENSION);
				$uploadPath = './assets/uploadFiles/notes/';
				$config['upload_path'] = $uploadPath;
				$config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|mp4|mp3|wav|mpeg';
				$config['max_size'] = 99999;
				$config['file_name'] = $fname . '.' . $ext;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);
				if ($this->upload->do_upload('upload_File')) {
					$fileData = $this->upload->data();
					$uploadData[$i]['filename'] = $fileData['file_name'];
					$uploadData[$i]['file_type'] = $_FILES['upload_File']['type'];
					$uploadData[$i]['filepath'] = base_url('assets/uploadFiles/notes/') . $fileData['file_name'];
					$uploadData[$i]['branch_id'] = $this->input->post('branch_id');
					$uploadData[$i]['cls_id'] = $this->input->post('cls_id');
					$uploadData[$i]['tut_id'] = $this->session->userdata('tutorloginid');
					$uploadData[$i]['title'] = $this->input->post('title');
					$uploadData[$i]['created_on'] = date("Y-m-d H:i:s");
				} else {
					$this->session->set_flashdata('emsg', $this->upload->display_errors());
				}
			}
			if (!empty($uploadData)) {
				//Insert file information into the database
				$insert = $this->mm->insert2($uploadData, $tbl);

				$statusMsg = $insert ? 'Files uploaded successfully.' : 'Some problem occurred, please try again.';
				$this->session->set_flashdata('smsg', $statusMsg);
			}
		}
		redirect(base_url('tutor-upload/' . $this->uri->segment(3)));
	}
	public function updateNotes()
	{
		//print_r($_FILES);print_r($_POST);die();
		$tbl = 'tbl_tutorupload';
		$un = trim(str_replace(' ', '-', $this->input->post('title')), '-');
		$arr = array(
			'title' => $this->input->post('title')
		);
		if ($_FILES["upload_Files"]["name"] != '') {
			$fname = $un . "_" . date("Ymd_His");
			$ext = $file_ext = pathinfo($_FILES["upload_Files"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/notes/';
			$config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|mp4';
			$config1['file_name'] = $fname . '.' . $ext;
			$this->load->library('upload', $config1);
			if ($this->upload->do_upload('upload_Files')) {
				$data1 = array('upload_data' => $this->upload->data());
				$arr['filepath'] = base_url('assets/uploadFiles/notes/') . $data1['upload_data']['file_name'];
				$arr['filename'] = $data1['upload_data']['file_name'];
				$arr['file_type'] = $_FILES["upload_Files"]["type"];
			}
		}
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('tutor-upload/' . $this->uri->segment(3)));
	}
	public function deleteNotes()
	{
		$tbl = $this->input->post('tbl');
		$id = $this->input->post('id');
		$img = $this->input->post('img');
		$this->mm->deleteNotes($id, $img, $tbl);
	}
	public function Students()
	{
		$this->load->view('tutor/header');
		$this->load->view('tutor/students');
		$this->load->view('tutor/footer');
	}
	public function studentProfile()
	{
		$this->load->view('tutor/header');
		$this->load->view('tutor/studentprofile');
		$this->load->view('tutor/footer');
	}


	public function Books()
	{
		$tbl = 'tbl_booksdetails';
		//$data['emailheader'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('tutor/header');
		$this->load->view('tutor/books', $data);
		$this->load->view('tutor/footer');
	}
	public function addBooks()
	{
		// printArray($_POST);
		// printArray($_FILES);
		// die;
		$tbl = 'tbl_booksdetails';
		$arr = array(
			'name' => $this->input->post('name'),
			'slug' => slugify($this->input->post('name')),
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url('Tutor/Books'));
	}
	public function updateBooks()
	{
		$tbl = 'tbl_booksdetails';
		$arr = array(
			'name' => $this->input->post('name'),
			'slug' => slugify($this->input->post('name')),
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('Tutor/Books'));
	}

	public function SectionOne()
	{
		$this->load->view('tutor/header');
		$this->load->view('tutor/SectionOne');
		$this->load->view('tutor/footer');
	}
	public function addSectionOne()
	{
		// printArray($_POST);
		// printArray($_FILES);
		// die;
		$tbl = 'tbl_sectionone';
		$arr = array(
			'class_id' => $this->input->post('class_id'),
			'class_day' => $this->input->post('class_day'),
			'question' => $this->input->post('question'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files1"]["name"] != '') {
			$fname = "audio_" . date("Ymd_His");
			$ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$ext = $file_ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/syllabus/audio/';
			$config1['allowed_types'] = 'pdf|jpg|png|jpeg|mp3|wav|ogg|flac';
			$config1['file_name'] = $fname . '.' . $ext;
			$this->load->library('upload', $config1);
			$this->upload->do_upload('files1');
			$data1 = array('upload_data' => $this->upload->data());
			$arr['aud_path'] = 'assets/uploadFiles/syllabus/audio/' . $data1['upload_data']['file_name'];
			$arr['aud_name'] = $data1['upload_data']['file_name'];
		}
		if ($_FILES["files2"]["name"] != '') {
			$fname2 = "docs_" . date("Ymd_His");
			$ext2 = $file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
			$config2['upload_path'] = './assets/uploadFiles/syllabus/';
			$config2['allowed_types'] = 'pdf|jpg|png|jpeg';
			$config2['file_name'] = $fname2 . '.' . $ext2;
			if ($_FILES["files1"]["name"] != '') {
				$this->upload->initialize($config2);
			} else {
				$this->load->library('upload', $config2);
			}
			$this->upload->do_upload('files2');
			$data2 = array('upload_data' => $this->upload->data());
			$arr['file_path'] = 'assets/uploadFiles/syllabus/' . $data2['upload_data']['file_name'];
			$arr['file_name'] = $data2['upload_data']['file_name'];
		}
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url('Tutor/SectionOne'));
	}
	public function updateSectionOne()
	{
		$tbl = 'tbl_sectionone';
		$arr = array(
			'class_id' => $this->input->post('class_id'),
			'class_day' => $this->input->post('class_day'),
			'question' => $this->input->post('question'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files1"]["name"] != '') {
			$fname = "audio_" . date("Ymd_His");
			$ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$ext = $file_ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/syllabus/audio/';
			$config1['allowed_types'] = 'pdf|jpg|png|jpeg|mp3|wav|ogg|flac';
			$config1['file_name'] = $fname . '.' . $ext;
			$this->load->library('upload', $config1);
			$this->upload->do_upload('files1');
			$data1 = array('upload_data' => $this->upload->data());
			$arr['aud_path'] = 'assets/uploadFiles/syllabus/audio/' . $data1['upload_data']['file_name'];
			$arr['aud_name'] = $data1['upload_data']['file_name'];
		}
		if ($_FILES["files2"]["name"] != '') {
			$fname2 = "docs_" . date("Ymd_His");
			$ext2 = $file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
			$config2['upload_path'] = './assets/uploadFiles/syllabus/';
			$config2['allowed_types'] = 'pdf|jpg|png|jpeg';
			$config2['file_name'] = $fname2 . '.' . $ext2;
			$this->upload->initialize($config2);
			$this->upload->do_upload('files2');
			$data2 = array('upload_data' => $this->upload->data());
			$arr['file_path'] = 'assets/uploadFiles/syllabus/' . $data2['upload_data']['file_name'];
			$arr['file_name'] = $data2['upload_data']['file_name'];
		}
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('Tutor/SectionOne'));
	}
	public function SectionTwo()
	{
		$tbl = 'tbl_sectiontwo';
		//$data['emailheader'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('tutor/header');
		$this->load->view('tutor/SectionTwo', $data);
		$this->load->view('tutor/footer');
	}
	public function addSectionTwo()
	{
		// printArray($_POST);
		// printArray($_FILES);
		// die;
		$tbl = 'tbl_sectiontwo';
		$arr = array(
			'class_id' => $this->input->post('class_id'),
			'class_day' => $this->input->post('class_day'),
			'question' => $this->input->post('question'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files2"]["name"] != '') {
			$fname = "file_" . date("Ymd_His");
			$ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/syllabus/';
			$config1['allowed_types'] = 'pdf|jpg|png|jpeg';
			$config1['file_name'] = $fname . '.' . $ext;
			$this->load->library('upload', $config1);
			$this->upload->do_upload('files2');
			if (!$this->upload->do_upload('files2')) {
				$error = array('File_Error' => $this->upload->display_errors());
				$this->session->set_flashdata('emsg', $error);
			} else {
				$data1 = array('upload_data' => $this->upload->data());
				$arr['file_path'] = 'assets/uploadFiles/syllabus/' . $data1['upload_data']['file_name'];
				$arr['file_name'] = $data1['upload_data']['file_name'];
			}
		}
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url('Tutor/SectionTwo'));
	}
	public function updateSectionTwo()
	{
		$tbl = 'tbl_sectiontwo';
		$arr = array(
			'class_id' => $this->input->post('class_id'),
			'class_day' => $this->input->post('class_day'),
			'question' => $this->input->post('question'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files2"]["name"] != '') {
			$fname = "file_" . date("Ymd_His");
			$ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/syllabus/';
			$config1['allowed_types'] = 'pdf|jpg|png|jpeg';
			$config1['file_name'] = $fname . '.' . $ext;
			$this->load->library('upload', $config1);
			$this->upload->do_upload('files2');
			$data1 = array('upload_data' => $this->upload->data());
			$arr['file_path'] = 'assets/uploadFiles/syllabus/' . $data1['upload_data']['file_name'];
			$arr['file_name'] = $data1['upload_data']['file_name'];
		}
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('Tutor/SectionTwo'));
	}
	public function SectionThree()
	{
		$tbl = 'tbl_sectionthree';
		//$data['emailheader'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('tutor/header');
		$this->load->view('tutor/SectionThree', $data);
		$this->load->view('tutor/footer');
	}
	public function addSectionThree()
	{
		// printArray($_POST);
		// printArray($_FILES);
		// die;
		$tbl = 'tbl_sectionthree';
		$arr = array(
			'class_id' => $this->input->post('class_id'),
			'class_day' => $this->input->post('class_day'),
			'question' => $this->input->post('question'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files1"]["name"] != '') {
			$fname = "audio_" . date("Ymd_His");
			$ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$ext = $file_ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/syllabus/audio/';
			$config1['allowed_types'] = 'pdf|jpg|png|jpeg|mp3|wav|ogg|flac';
			$config1['file_name'] = $fname . '.' . $ext;
			$this->load->library('upload', $config1);
			$this->upload->do_upload('files1');
			$data1 = array('upload_data' => $this->upload->data());
			$arr['aud_path'] = 'assets/uploadFiles/syllabus/audio/' . $data1['upload_data']['file_name'];
			$arr['aud_name'] = $data1['upload_data']['file_name'];
		}
		if ($_FILES["files2"]["name"] != '') {
			$fname2 = "docs_" . date("Ymd_His");
			$ext2 = $file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
			$config2['upload_path'] = './assets/uploadFiles/syllabus/';
			$config2['allowed_types'] = 'pdf|jpg|png|jpeg';
			$config2['file_name'] = $fname2 . '.' . $ext2;
			$this->upload->initialize($config2);
			$this->upload->do_upload('files2');
			$data2 = array('upload_data' => $this->upload->data());
			$arr['file_path'] = 'assets/uploadFiles/syllabus/' . $data2['upload_data']['file_name'];
			$arr['file_name'] = $data2['upload_data']['file_name'];
		}
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url('Tutor/SectionThree'));
	}
	public function updateSectionThree()
	{
		$tbl = 'tbl_sectionthree';
		$arr = array(
			'class_id' => $this->input->post('class_id'),
			'class_day' => $this->input->post('class_day'),
			'question' => $this->input->post('question'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files1"]["name"] != '') {
			$fname = "audio_" . date("Ymd_His");
			$ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$ext = $file_ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/syllabus/audio/';
			$config1['allowed_types'] = 'pdf|jpg|png|jpeg|mp3|wav|ogg|flac';
			$config1['file_name'] = $fname . '.' . $ext;
			$this->load->library('upload', $config1);
			$this->upload->do_upload('files1');
			$data1 = array('upload_data' => $this->upload->data());
			$arr['aud_path'] = 'assets/uploadFiles/syllabus/audio/' . $data1['upload_data']['file_name'];
			$arr['aud_name'] = $data1['upload_data']['file_name'];
		}
		if ($_FILES["files2"]["name"] != '') {
			$fname2 = "docs_" . date("Ymd_His");
			$ext2 = $file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
			$config2['upload_path'] = './assets/uploadFiles/syllabus/';
			$config2['allowed_types'] = 'pdf|jpg|png|jpeg';
			$config2['file_name'] = $fname2 . '.' . $ext2;
			$this->upload->initialize($config2);
			$this->upload->do_upload('files2');
			$data2 = array('upload_data' => $this->upload->data());
			$arr['file_path'] = 'assets/uploadFiles/syllabus/' . $data2['upload_data']['file_name'];
			$arr['file_name'] = $data2['upload_data']['file_name'];
		}
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('Tutor/SectionThree'));
	}
	public function SectionFour()
	{
		$tbl = 'tbl_sectionfour';
		//$data['emailheader'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('tutor/header');
		$this->load->view('tutor/SectionFour', $data);
		$this->load->view('tutor/footer');
	}
	public function addSectionFour()
	{
		// printArray($_POST);
		// printArray($_FILES);
		// die;
		$tbl = 'tbl_sectionfour';
		$arr = array(
			'class_id' => $this->input->post('class_id'),
			'class_day' => $this->input->post('class_day'),
			'question' => $this->input->post('question'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files1"]["name"] != '') {
			$fname = "audio_" . date("Ymd_His");
			$ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$ext = $file_ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/syllabus/audio/';
			$config1['allowed_types'] = 'pdf|jpg|png|jpeg|mp3|wav|ogg|flac';
			$config1['file_name'] = $fname . '.' . $ext;
			$this->load->library('upload', $config1);
			$this->upload->do_upload('files1');
			$data1 = array('upload_data' => $this->upload->data());
			$arr['aud_path'] = 'assets/uploadFiles/syllabus/audio/' . $data1['upload_data']['file_name'];
			$arr['aud_name'] = $data1['upload_data']['file_name'];
		}
		if ($_FILES["files2"]["name"] != '') {
			$fname2 = "docs_" . date("Ymd_His");
			$ext2 = $file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
			$config2['upload_path'] = './assets/uploadFiles/syllabus/';
			$config2['allowed_types'] = 'pdf|jpg|png|jpeg';
			$config2['file_name'] = $fname2 . '.' . $ext2;
			if ($_FILES["files1"]["name"] != '') {
				$this->upload->initialize($config2);
			} else {
				$this->load->library('upload', $config2);
			}
			$this->upload->do_upload('files2');
			$data2 = array('upload_data' => $this->upload->data());
			$arr['file_path'] = 'assets/uploadFiles/syllabus/' . $data2['upload_data']['file_name'];
			$arr['file_name'] = $data2['upload_data']['file_name'];
		}
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url('Tutor/SectionFour'));
	}
	public function updateSectionFour()
	{
		$tbl = 'tbl_sectionfour';
		$arr = array(
			'class_id' => $this->input->post('class_id'),
			'class_day' => $this->input->post('class_day'),
			'question' => $this->input->post('question'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files1"]["name"] != '') {
			$fname = "audio_" . date("Ymd_His");
			$ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$ext = $file_ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/syllabus/audio/';
			$config1['allowed_types'] = 'pdf|jpg|png|jpeg|mp3|wav|ogg|flac';
			$config1['file_name'] = $fname . '.' . $ext;
			$this->load->library('upload', $config1);
			$this->upload->do_upload('files1');
			$data1 = array('upload_data' => $this->upload->data());
			$arr['aud_path'] = 'assets/uploadFiles/syllabus/audio/' . $data1['upload_data']['file_name'];
			$arr['aud_name'] = $data1['upload_data']['file_name'];
		}
		if ($_FILES["files2"]["name"] != '') {
			$fname2 = "docs_" . date("Ymd_His");
			$ext2 = $file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
			$config2['upload_path'] = './assets/uploadFiles/syllabus/';
			$config2['allowed_types'] = 'pdf|jpg|png|jpeg';
			$config2['file_name'] = $fname2 . '.' . $ext2;
			$this->upload->initialize($config2);
			$this->upload->do_upload('files2');
			$data2 = array('upload_data' => $this->upload->data());
			$arr['file_path'] = 'assets/uploadFiles/syllabus/' . $data2['upload_data']['file_name'];
			$arr['file_name'] = $data2['upload_data']['file_name'];
		}
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url('Tutor/SectionFour'));
	}

	public function Book()
	{
		$this->load->view('tutor/header');
		$this->load->view('tutor/booktree');
		$this->load->view('tutor/footer');
	}
	public function Syllabus()
	{
		//printArray($_GET);
		$tbl = 'tbl_syllabus';
		//$data['syllabus'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('tutor/header');
		$this->load->view('tutor/syllabus', $data);
		$this->load->view('tutor/footer');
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
			'created_by' => $this->session->userdata('tutorid'),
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
		redirect(base_url('Tutor/Syllabus/?b_id=' . $_POST['b_id'] . '&test=' . $_POST['test'] . '&m_type=' . $_POST['m_type'] . '&sec=' . $_POST['sec']));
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
		redirect(base_url('Tutor/Syllabus/?b_id=' . $_POST['b_id'] . '&test=' . $_POST['test'] . '&m_type=' . $_POST['m_type'] . '&sec=' . $_POST['sec']));
	}
	public function Dictionary()
	{
		$this->load->view('tutor/header');
		$this->load->view('student/dictionary');
		$this->load->view('tutor/footer');
	}
	public function Subsitution()
	{
		$tbl = 'tbl_subsitution';
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('tutor/header');
		$this->load->view('common/Subsitution', $data);
		$this->load->view('tutor/footer');
	}
	public function CheckAnswer()
	{
		$this->load->view('tutor/header');
		$this->load->view('tutor/checkanswer');
		$this->load->view('tutor/footer');
	}
	public function submitRemark()
	{
		// printArray($_POST);
		// printArray($_FILES);
		// echo $this->session->userdata('userid');
		// die;
		$tbl = 'tbl_student_remark';
		$arr = array(
			//'std_id' => $this->session->userdata('userid'),
			'ans_id' => $this->input->post('ans_id'),
			'remark' => $this->input->post('remark'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files1"]["name"] != '') {
			$fname = "audio_" . date("Ymd_His");
			$ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$ext = $file_ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './uploads/students/audio/';
			$config1['allowed_types'] = 'pdf|jpg|png|jpeg|mp3|wav|ogg|flac';
			$config1['file_name'] = $fname . '.' . $ext;
			$this->load->library('upload', $config1);
			$this->upload->do_upload('files1');
			$data1 = array('upload_data' => $this->upload->data());
			$arr['aud_path'] = 'uploads/students/audio/' . $data1['upload_data']['file_name'];
			$arr['aud_name'] = $data1['upload_data']['file_name'];
		}
		if ($_FILES["files2"]["name"] != '') {
			$fname2 = "docs_" . date("Ymd_His");
			$ext2 = $file_ext = pathinfo($_FILES["files2"]["name"], PATHINFO_EXTENSION);
			$config2['upload_path'] = './uploads/students/docs/';
			$config2['allowed_types'] = 'pdf|jpg|png|jpeg';
			$config2['file_name'] = $fname2 . '.' . $ext2;
			if ($_FILES["files1"]["name"] != '') {
				$this->upload->initialize($config2);
			} else {
				$this->load->library('upload', $config2);
			}
			$this->upload->do_upload('files2');
			$data2 = array('upload_data' => $this->upload->data());
			$arr['file_path'] = 'uploads/students/docs/' . $data2['upload_data']['file_name'];
			$arr['file_name'] = $data2['upload_data']['file_name'];
		}
		if ($this->mm->addData($arr, $tbl)) {
			$arr2 = ['check_status' => 1];
			$this->mm->updateData($arr2, $this->input->post('ans_id'), 'tbl_student_answers');
		}
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url($this->input->post('retpath')));
	}
	public function demoStudent()
	{
		$this->load->view('tutor/header');
		$this->load->view('tutor/demostudent');
		$this->load->view('tutor/footer');
	}
	public function EmailTemplate()
	{
		$user = $this->mm->getAllData3('id', $this->session->userdata('userid'), 'tbl_admin');
		if ($user->mail_template == '1') {
			$tbl = 'tbl_template';
			$data['rows'] = $this->mm->getDataByOW('id', 'DESC', ['id!=' => 0], $tbl);
			if ($this->uri->segment(3) == 'update') {
				$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
			}
			$this->load->view('tutor/header');
			$this->load->view('tutor/emailtemplate', $data);
			$this->load->view('tutor/footer');
		} else {
			redirect(base_url('Tutor'));
		}
	}
}
