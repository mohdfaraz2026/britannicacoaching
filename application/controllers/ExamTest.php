<?php
defined('BASEPATH') or exit('No direct script access allowed');

class ExamTest extends CI_Controller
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
    if (!isset($_SESSION['userid'])) {
      redirect(base_url());
    } else {
      $usr = $this->mm->getDataById($_SESSION['userid'], 'tbl_admin');
      if ($usr->exam_test == 0) {
        redirect(base_url(ucwords($usr->role)));
      }
    }
  }
  public function Programs()
  {
    $this->load->view($_SESSION['role'] . '/header');
    $this->load->view('examtest/programs');
    $this->load->view($_SESSION['role'] . '/footer');
  }
  public function ielts()
  {
    $this->load->view($_SESSION['role'] . '/header');
    $this->load->view('examtest/program-sections');
    $this->load->view($_SESSION['role'] . '/footer');
  }
  public function tests()
  {
    //printArray($_GET);
    $tbl = 'tbl_tests';
    $where = ['program' => $this->uri->segment(3), 'program_branch' => $this->uri->segment(4), 'section' => $this->uri->segment(5)];
    $data['rows'] = $this->mm->getDataByOW('test_no', 'ASC', $where, $tbl);
    if ($this->uri->segment(6) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(7), $tbl);
    }
    $this->load->view($_SESSION['role'] . '/header', $data);
    $this->load->view('examtest/tests');
    $this->load->view($_SESSION['role'] . '/footer');
  }
  public function addTest()
  {
    // printArray($_POST);
    // printArray($_FILES);
    // die;
    $tbl = 'tbl_tests';
    $arr = array(
      'program' => $this->input->post('program'),
      'section' => $this->input->post('section'),
      'program_branch' => $this->input->post('program_branch'),
      'test_no' => $this->input->post('test_no'),
      'title' => $this->input->post('title'),
    );
    $done = $this->mm->addData($arr, $tbl);
    $insert_id = $this->db->insert_id();
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('ExamTest/test_description/' . $insert_id));
  }
  public function updateTest()
  {
    $tbl = 'tbl_tests';
    $arr = array(
      'test_no' => $this->input->post('test_no'),
      'title' => $this->input->post('title'),
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('ExamTest/tests/' . $this->input->post('program') . '/' . $this->input->post('program_branch') . '/' . $this->input->post('section')));
  }
  public function test_description()
  {
    //printArray($_GET);
    $data['test'] = $this->mm->getDataById($this->uri->segment(3), 'tbl_tests');
    $tbl = 'tbl_test_description';
    $where = ['test_id' => $this->uri->segment(3)];
    $data['rows'] = $this->mm->getDataByOW('sec_no', 'ASC', $where, $tbl);
    if ($this->uri->segment(4) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(5), $tbl);
    }
    $this->load->view($_SESSION['role'] . '/header', $data);
    $this->load->view('examtest/test-description');
    $this->load->view($_SESSION['role'] . '/footer');
  }
  public function addTestDescription()
  {
    // printArray($_POST);
    // printArray($_FILES);
    // die;
    $tbl = 'tbl_test_description';
    $arr = array(
      // 'program' => $this->input->post('program'),
      // 'section' => $this->input->post('section'),
      'test_id' => $this->input->post('test_id'),
      'sec_no' => $this->input->post('sec_no'),
      'test_name' => $this->input->post('test_name'),
      'test_description' => $this->input->post('test_description'),
      'created_by' => $this->session->userdata('userid')
    );
    if ($_FILES['files1']['name'] != '') {
      $fname = "Audio_" . date("Ymd_His");
      $_FILES['upload_File']['name'] = $_FILES['files1']['name'];
      $_FILES['upload_File']['type'] = $_FILES['files1']['type'];
      $_FILES['upload_File']['tmp_name'] = $_FILES['files1']['tmp_name'];
      $_FILES['upload_File']['error'] = $_FILES['files1']['error'];
      $_FILES['upload_File']['size'] = $_FILES['files1']['size'];
      $ext = $file_ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
      $uploadPath = './uploads/audio/';
      $config['upload_path'] = $uploadPath;
      $config['allowed_types'] = 'mp3|wav|mpeg|flac|ogg';
      //$config['max_size'] = 99999;
      $config['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config);
      $this->upload->initialize($config);
      if ($this->upload->do_upload('upload_File')) {
        $fileData = $this->upload->data();
        $arr['aud_name'] = $fileData['file_name'];
        $arr['aud_path'] = 'uploads/audio/' . $fileData['file_name'];
      } else {
        $this->session->set_flashdata('emsg', $this->upload->display_errors());
      }
    }
    if ($_FILES['files2']['name'] != '') {
      $fname = "docs_" . date("Ymd_His");
      $_FILES['upload_File']['name'] = $_FILES['files2']['name'];
      $_FILES['upload_File']['type'] = $_FILES['files2']['type'];
      $_FILES['upload_File']['tmp_name'] = $_FILES['files2']['tmp_name'];
      $_FILES['upload_File']['error'] = $_FILES['files2']['error'];
      $_FILES['upload_File']['size'] = $_FILES['files2']['size'];
      $ext = pathinfo($_FILES['files2']['name'], PATHINFO_EXTENSION);
      $uploadPath = './uploads/docs/';
      $config['upload_path'] = $uploadPath;
      $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
      $config['max_size'] = 99999;
      $config['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config);
      $this->upload->initialize($config);
      if ($this->upload->do_upload('upload_File')) {
        $fileData = $this->upload->data();
        $arr['file_name'] = $fileData['file_name'];
        //$uploadData['file_type'] = $_FILES['upload_File']['type'];
        $arr['file_path'] = 'uploads/docs/' . $fileData['file_name'];
      } else {
        $this->session->set_flashdata('emsg', $this->upload->display_errors());
      }
    }

    $done = $this->mm->addData($arr, $tbl);
    $insert_id = $this->db->insert_id();
    $this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
    redirect(base_url('ExamTest/test_description/' . $this->input->post('test_id')));
  }
  public function updateTestDescription()
  {
    $tbl = 'tbl_test_description';
    $arr = array(
      'sec_no' => $this->input->post('sec_no'),
      'test_name' => $this->input->post('test_name'),
      'test_description' => $this->input->post('test_description')
    );
    if ($_FILES['files1']['name'] != '') {
      $fname = "Audio_" . date("Ymd_His");
      $_FILES['upload_File']['name'] = $_FILES['files1']['name'];
      $_FILES['upload_File']['type'] = $_FILES['files1']['type'];
      $_FILES['upload_File']['tmp_name'] = $_FILES['files1']['tmp_name'];
      $_FILES['upload_File']['error'] = $_FILES['files1']['error'];
      $_FILES['upload_File']['size'] = $_FILES['files1']['size'];
      $ext = $file_ext = pathinfo($_FILES["files1"]["name"], PATHINFO_EXTENSION);
      $uploadPath = './uploads/audio/';
      $config['upload_path'] = $uploadPath;
      $config['allowed_types'] = 'mp3|wav|mpeg|flac|ogg';
      //$config['max_size'] = 99999;
      $config['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config);
      $this->upload->initialize($config);
      if ($this->upload->do_upload('upload_File')) {
        $fileData = $this->upload->data();
        $arr['aud_name'] = $fileData['file_name'];
        $arr['aud_path'] = 'uploads/audio/' . $fileData['file_name'];
      } else {
        $this->session->set_flashdata('emsg', $this->upload->display_errors());
      }
    }
    if ($_FILES['files2']['name'] != '') {
      $fname = "docs_" . date("Ymd_His");
      $_FILES['upload_File']['name'] = $_FILES['files2']['name'];
      $_FILES['upload_File']['type'] = $_FILES['files2']['type'];
      $_FILES['upload_File']['tmp_name'] = $_FILES['files2']['tmp_name'];
      $_FILES['upload_File']['error'] = $_FILES['files2']['error'];
      $_FILES['upload_File']['size'] = $_FILES['files2']['size'];
      $ext = pathinfo($_FILES['files2']['name'], PATHINFO_EXTENSION);
      $uploadPath = './uploads/docs/';
      $config['upload_path'] = $uploadPath;
      $config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
      $config['max_size'] = 99999;
      $config['file_name'] = $fname . '.' . $ext;
      $this->load->library('upload', $config);
      $this->upload->initialize($config);
      if ($this->upload->do_upload('upload_File')) {
        $fileData = $this->upload->data();
        $arr['file_name'] = $fileData['file_name'];
        //$uploadData['file_type'] = $_FILES['upload_File']['type'];
        $arr['file_path'] = 'uploads/docs/' . $fileData['file_name'];
      } else {
        $this->session->set_flashdata('emsg', $this->upload->display_errors());
      }
    }
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('ExamTest/test_description/' . $this->input->post('test_id')));
  }
  public function questions_group()
  {
    //printArray($_GET);
    $tbl = 'tbl_test_question_description';
    $data['td'] = $this->mm->getDataById($this->uri->segment(3), 'tbl_test_description');
    $data['test'] = $this->mm->getDataById($data['td']->test_id, 'tbl_tests');
    $where = ['sec_id' => $this->uri->segment(3)];
    $data['rows'] = $this->mm->getDataByOW('id', 'ASC', $where, $tbl);
    if ($this->uri->segment(4) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(5), $tbl);
    }
    $this->load->view($_SESSION['role'] . '/header', $data);
    $this->load->view('examtest/questions-group');
    $this->load->view($_SESSION['role'] . '/footer');
  }
  public function addQuesGroup()
  {
    // printArray($_POST);
    // die;
    $tbl = 'tbl_test_question_description';
    $arr = array(
      'sec_id' => $this->input->post('sec_id'),
      'ques_type' => $this->input->post('ques_type'),
      'question_description' => $this->input->post('question_description')
    );

    $done = $this->mm->addData($arr, $tbl);
    $insert_id = $this->db->insert_id();
    $this->session->set_flashdata('smsg', 'Record added Sucessfully.');
    redirect(base_url('ExamTest/questions_group/' . $this->input->post('sec_id')));
  }
  public function updateQuesGroup()
  {
    $tbl = 'tbl_test_question_description';
    $arr = array(
      'ques_type' => $this->input->post('ques_type'),
      'question_description' => $this->input->post('question_description')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('ExamTest/questions_group/' . $this->input->post('sec_id')));
  }
  public function questions()
  {
    //printArray($_GET);
    $tbl = 'tbl_test_questions';
    $data['qgd'] = $this->mm->getDataById($this->uri->segment(3), 'tbl_test_question_description');
    $data['sec'] = $this->mm->getDataById($data['qgd']->sec_id, 'tbl_test_description');
    $data['test'] = $this->mm->getDataById($data['sec']->test_id, 'tbl_tests');
    $where = ['question_group_id' => $this->uri->segment(3)];
    $data['rows'] = $this->mm->getDataByOW('id', 'ASC', $where, $tbl);
    if ($this->uri->segment(4) == 'update') {
      $data['rec'] = $this->mm->getDataById($this->uri->segment(5), $tbl);
    }
    $this->load->view($_SESSION['role'] . '/header', $data);
    $this->load->view('examtest/questions');
    $this->load->view($_SESSION['role'] . '/footer');
  }
  public function addQues()
  {
    $tbl = 'tbl_test_questions';
    $arr = array(
      'test_id' => $this->input->post('test_id'),
      'question_group_id' => $this->input->post('question_group_id'),
      'question' => $this->input->post('question')
    );
    $answer = $this->input->post('answer');
    $answer_status = $this->input->post('answer_status');
    if ($this->mm->addData($arr, $tbl)) {
      $ques_id = $this->db->insert_id();
      if ($this->input->post('ques_type') != 'writing') {
        for ($i = 0; $i < count($answer); $i++) {
          $data[] = array(
            'ques_id' => $ques_id,
            'answer' => $answer[$i],
            'answer_status' => $answer_status[$i]
          );
        }
        $this->mm->insert2($data, 'tbl_test_answers');
      }
    }
    $this->session->set_flashdata('smsg', 'Record added Successfully.');
    redirect(base_url('ExamTest/questions/' . $this->input->post('question_group_id')));
  }
  public function updateQues()
  {
    $tbl = 'tbl_test_questions';
    $arr = array(
      'question' => $this->input->post('question')
    );
    $this->mm->updateData($arr, $this->input->post('id'), $tbl);
    $this->session->set_flashdata('smsg', 'Record updated Sucessfully');
    redirect(base_url('ExamTest/questions/' . $this->input->post('question_group_id')));
  }
  public function view_test()
  {
    $data['test'] = $this->mm->getDataById($this->uri->segment(3), 'tbl_tests');
    $this->load->view($_SESSION['role'] . '/header', $data);
    $this->load->view('examtest/view-test');
    $this->load->view($_SESSION['role'] . '/footer');
  }
}
