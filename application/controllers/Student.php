<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Student extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('MasterModel', 'mm');
		$this->load->helper('url');
		$this->load->library('session');
		$this->load->library('csvimport');
		date_default_timezone_set("Asia/kolkata");
		if (!isset($_SESSION['studentLoggedIn'])) {
			redirect(base_url('student-login'));
		}
	}
	public function cname()
	{
		return $cn = 'Student';
	}
	public function index()
	{
		$this->load->view('student/header');
		//$this->load->view('student/index');
		$this->load->view('student/footer');
	}
	public function Profile()
	{
		$this->load->view('student/header');
		$this->load->view('student/profile');
		$this->load->view('student/footer');
	}
	public function updStudentTab()
	{
		if ($this->input->post('val')) {
			$_SESSION['my_profile_tab'] = $this->input->post('val');
		}
	}
	public function changePassword()
	{
		$arr = array(
			'password' => $this->input->post('password')
		);
		$this->mm->UpdateData($arr, $this->input->post('id'), $this->input->post('tbl'));
		$this->session->set_flashdata('smsg', 'Password changed successfully.');
	}
	public function studentNotes()
	{
		$this->load->view('student/header');
		$this->load->view('student/studentnotes');
		$this->load->view('student/footer');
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

		$this->load->view('student/header');
		$this->load->view('student/classes', $data);
		$this->load->view('student/footer');
	}
	public function Upload()
	{
		$tbl = 'tbl_tutorupload';

		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('student/header');
		$this->load->view('student/upload', $data);
		$this->load->view('student/footer');
	}
	public function addNotes()
	{
		//print_r($_POST);
		// echo "<pre>";
		// print_r($_FILES);
		// echo "<pre>";
		//die();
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
				$config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|mp4';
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
				}
			}
			if (!empty($uploadData)) {
				//Insert file information into the database
				$insert = $this->mm->insert2($uploadData, $tbl);

				$statusMsg = $insert ? 'Files uploaded successfully.' : 'Some problem occurred, please try again.';
				$this->session->set_flashdata('smsg', $statusMsg);
			}
			redirect(base_url('student-upload/' . $this->uri->segment(3)));
		}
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
		redirect(base_url('student-upload/' . $this->uri->segment(3)));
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
		$this->load->view('student/header');
		$this->load->view('student/students');
		$this->load->view('student/footer');
	}
	public function studentProfile()
	{
		$this->load->view('student/header');
		$this->load->view('student/studentprofile');
		$this->load->view('student/footer');
	}
	public function Book()
	{
		$this->load->view('student/header');
		$this->load->view('student/booktree');
		$this->load->view('student/footer');
	}
	public function Syllabus()
	{
		//printArray($_GET);
		$tbl = 'tbl_answered';
		//$data['syllabus'] = $this->mm->getAllData($tbl);
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('student/header');
		$this->load->view('student/syllabus', $data);
		$this->load->view('student/footer');
	}
	public function addSyllabus()
	{
		//printArray($_POST);
		// printArray($_FILES);
		// echo count($_FILES['files1']['name']);
		// echo count($_FILES['files2']['name']);
		//die;
		$tbl = 'tbl_answered';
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
		redirect(base_url('Student/Syllabus/?b_id=' . $_POST['b_id'] . '&test=' . $_POST['test'] . '&m_type=' . $_POST['m_type'] . '&sec=' . $_POST['sec']));
	}
	public function updateSyllabus()
	{
		$tbl = 'tbl_answered';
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
		redirect(base_url('Student/Syllabus/?b_id=' . $_POST['b_id'] . '&test=' . $_POST['test'] . '&m_type=' . $_POST['m_type'] . '&sec=' . $_POST['sec']));
	}
	public function submitAnswer()
	{
		// printArray($_POST);
		// printArray($_FILES);
		// echo $this->session->userdata('userid');
		// die;
		$tbl = 'tbl_student_answers';
		$arr = array(
			'std_id' => $this->session->userdata('userid'),
			'question_id' => $this->input->post('id'),
			'answer' => $this->input->post('answer'),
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
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url($this->input->post('retpath')));
	}
	public function viewAnswerRemark()
	{
		if ($this->input->post('q_id')) {
			$ans_id = $this->input->post('q_id');
			//$std_id = $this->session->userdata('userid');
			$whr = ['ans_id' => $ans_id];
			$remark = $this->mm->getAllData10($whr, 'tbl_student_remark');
			$output = '';
			if ($remark->remark != '') {
				$output .= '<p>' . $remark->remark . '</p><hr>';
			}
			if ($remark->aud_path != '') {
				$output .= '<audio controls><source src="' . base_url($remark->aud_path) . '" type="audio/mp3"><source src="' . base_url($remark->aud_path) . '" type="audio/mp3">Your browser does not support the audio element.</audio>';
			}
			if ($remark->file_path != '') {
				$output .= 'View File On New window <a target="_blank" href="' . base_url() . $remark->file_path . '">Click Here</a><hr>';
				$output .= '<embed src="' . base_url() . $remark->file_path . '" width="100%" height="1500px" /><hr>';
			}

			echo $output;
		}
	}
	public function viewAllFollowUp()
	{
		if ($this->input->post('q_id')) {
			$question_id = $this->input->post('q_id');
			$std_id = $this->session->userdata('userid');
			$whr = ['std_id' => $std_id, 'question_id' => $question_id];
			$ans = $this->mm->getAllData10($whr, 'tbl_student_answers');
			$output = '';
			$output .= '<p>' . $ans->answer . '</p><hr>';
			$output .= 'View File On New window <a target="_blank" href="' . base_url() . $ans->file_path . '">Click Here</a><hr>';
			$output .= '<embed src="' . base_url() . $ans->file_path . '" width="100%" height="1500px" />';

			echo $output;
		}
	}

	public function Dictionary()
	{
		$this->load->view('student/header');
		$this->load->view('student/dictionary');
		$this->load->view('student/footer');
	}
	public function Subsitution()
	{
		$tbl = 'tbl_subsitution';
		if ($this->uri->segment(3) == 'update') {
			$data['rec'] = $this->mm->getDataById($this->uri->segment(4), $tbl);
		}
		$this->load->view('student/header');
		$this->load->view('common/Subsitution', $data);
		$this->load->view('student/footer');
	}
}
