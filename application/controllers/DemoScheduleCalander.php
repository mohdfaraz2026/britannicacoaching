<?php

defined('BASEPATH') or exit('No direct script access allowed');

class DemoScheduleCalander extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('DemoScheduleModel', 'dsm');
  }

  function index()
  {
    $this->load->view('demoschedulecalander');
  }

  function load()
  {
    $fdfd = $this->dsm->fetch_all_event3();
    $event_data = $fdfd->result_array();
    // printArray($event_data);
    // die;
    foreach ($event_data as $row) {
      $data[] = array(
        'id'  =>  $row['id'],
        'title'  =>  $row['name'] . ' | ' . $row['class_name'],
        'start'  =>  $row['demo_time'],
        'end'  =>  $row['demo_time']
      );
    }
    echo json_encode($data);
  }

  function insert()
  {
    if (isset($_SESSION['adminLoggedIn'])) {
      $userid = 'admin';
    } else {
      $userid = $this->session->userdata('loginid');
    }
    if ($this->input->post('title')) {
      $data = array(
        'userid'    =>  $userid,
        'title'    =>  $this->input->post('title'),
        'start_event' =>  $this->input->post('start'),
        'end_event'  =>  $this->input->post('end')
      );
      $this->dsm->insert_event($data);
    }
  }

  function update()
  {
    if ($this->input->post('id')) {
      $data = array(
        'title'      =>  $this->input->post('title'),
        'start_event'  =>  $this->input->post('start'),
        'end_event'    =>  $this->input->post('end')
      );

      $this->dsm->update_event($data, $this->input->post('id'));
    }
  }

  function delete()
  {
    if ($this->input->post('id')) {
      $this->dsm->delete_event($this->input->post('id'));
    }
  }
}
