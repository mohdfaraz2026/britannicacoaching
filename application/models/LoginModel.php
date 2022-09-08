<?php
class LoginModel extends CI_Model
{

	public function validateLogin($username, $password)
	{
		$this->db->select('*');
		$this->db->from('tbl_admin');
		$this->db->where('loginid', $username);
		$this->db->where('password', $password);
		$res = $this->db->get();
		if ($res->num_rows() > 0) {
			return $res->row();
		}
	}
	public function getCount($where, $tbl)
	{
		$this->db->where($where);
		$query = $this->db->get($tbl);
		if ($query->num_rows() > 0) {
			return $query->num_rows();
		} else {
			return $query->num_rows();
		}
	}
	public function validateLogin2($username, $password)
	{
		$this->db->select('*');
		$this->db->from('tbl_admin');
		$where = '(loginid="' . $username . '" or email = "' . $username . '" or mobile = "' . $username . '")';
		$this->db->where($where);
		$this->db->where('password', $password);
		$where2 = '(role="counsellor" or role = "employee" or role = "other")';
		$this->db->where($where2);
		$res = $this->db->get();
		if ($res->num_rows() > 0) {
			return $res->row();
		}
	}
	public function ccount($username, $password)
	{
		$this->db->select('*');
		$this->db->from('tbl_admin');
		$where = '(loginid="' . $username . '" or email = "' . $username . '" or mobile = "' . $username . '")';
		$this->db->where($where);
		$this->db->where('password', $password);
		$where2 = '(role="counsellor" or role = "employee" or role = "other")';
		$this->db->where($where2);
		$res = $this->db->get();
		if ($res->num_rows() > 0) {
			return $res->num_rows();
		} else {
			return $res->num_rows();
		}
	}
	public function validateAgentLogin($username, $password)
	{
		$this->db->select('*');
		$this->db->from('tbl_agent');
		$this->db->where('agentid', $username);
		$this->db->where('password', $password);
		$res = $this->db->get();
		if ($res->num_rows() > 0) {
			return $res->row();
		}
	}
	public function validateTutorLogin($username, $password)
	{
		$this->db->select('*');
		$this->db->from('tbl_admin');
		$this->db->where('role', 'tutor');
		$this->db->where('loginid', $username);
		$where = '(loginid="' . $username . '" or email = "' . $username . '")';
		$this->db->where($where);
		$this->db->where('password', $password);
		$res = $this->db->get();
		if ($res->num_rows() > 0) {
			return $res->row();
		} else {
			return false;
		}
	}
	public function validateStudentLogin($username, $password)
	{
		$this->db->select('*');
		$this->db->from('tbl_users');
		//$this->db->where('loginid',$username);
		$where = '(loginid="' . $username . '" or email = "' . $username . '")';
		$this->db->where($where);
		$this->db->where('status', '1');
		$this->db->where('password', $password);
		$res = $this->db->get();
		if ($res->num_rows() > 0) {
			return $res->row();
		} else {
			return false;
		}
	}
}
