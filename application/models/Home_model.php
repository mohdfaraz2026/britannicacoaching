<?php

class Home_model extends CI_Model

{

  public function insert_audio($data)
  {

    return  $this->db->insert('files', $data);
  }
}
