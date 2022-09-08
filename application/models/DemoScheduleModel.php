<?php

class DemoScheduleModel extends CI_Model
{
  function fetch_all_event1()
  {
    $this->db->select('tbl_demoschedule.id,tbl_demoschedule.demo_time, tbl_users.name,tbl_users.classid,tbl_classes.name');
    $this->db->from('tbl_demoschedule');
    $this->db->join('tbl_users', 'tbl_demoschedule.std_id = tbl_users.id');
    $this->db->join('tbl_classes', 'tbl_users.classid = tbl_classes.id');
    return $this->db->get();
  }
  function fetch_all_event2()
  {
    $this->db->select('id,name,demo_time');
    $this->db->from('tbl_users');
    $this->db->where('demo_time !=', null);
    return $this->db->get();
  }
  function fetch_all_event3()
  {
    $this->db->select('tbl_users.id , tbl_users.demo_time , tbl_users.name , tbl_users.classid , tbl_classes.name class_name');
    $this->db->from('tbl_users');
    $this->db->join('tbl_classes', 'tbl_users.classid = tbl_classes.id');
    $this->db->where('tbl_users.demo_time !=', null);
    return $this->db->get();
  }

  function insert_event($data)
  {
    $this->db->insert('tbl_events', $data);
  }

  function update_event($data, $id)
  {
    $this->db->where('id', $id);
    $this->db->update('tbl_events', $data);
  }

  function delete_event($id)
  {
    $this->db->where('id', $id);
    $this->db->delete('tbl_events');
  }
}
