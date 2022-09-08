<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Common extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->model('MasterModel', 'mm');
		$this->load->library('pagination');
		$this->load->helper('text');
		$this->load->helper('url');
		$this->load->library('session');
		$this->load->library('csvimport');
		date_default_timezone_set("Asia/kolkata");
	}
	public function test()
	{
		echo "Hello faraz";
	}

	public function crypto_rand_secure($min, $max)
	{
		$range = $max - $min;
		if ($range < 1) return $min; // not so random...
		$log = ceil(log($range, 2));
		$bytes = (int) ($log / 8) + 1; // length in bytes
		$bits = (int) $log + 1; // length in bits
		$filter = (int) (1 << $bits) - 1; // set all lower bits to 1
		do {
			$rnd = hexdec(bin2hex(openssl_random_pseudo_bytes($bytes)));
			$rnd = $rnd & $filter; // discard irrelevant bits
		} while ($rnd > $range);
		return $min + $rnd;
	}
	public function getToken($length)
	{
		$token = "";
		$codeAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
		$codeAlphabet .= "abcdefghijklmnopqrstuvwxyz";
		$codeAlphabet .= "0123456789";
		$max = strlen($codeAlphabet); // edited
		for ($i = 0; $i < $length; $i++) {
			$token .= $codeAlphabet[$this->crypto_rand_secure(0, $max - 1)];
		}
		return $token;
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
	public function generateId2($pre, $tbl)
	{
		$randomString = rand(100, 9999999);
		$lgid = $pre . $randomString;
		$where = array('loginid' => $lgid);
		$clgid = $this->mm->getCount($where, $tbl);
		if ($clgid > 0) {
			$this->generateId2($pre, $tbl);
		} else {
			return $lgid;
		}
	}
	public function todolist()
	{
		$this->load->view('admin/header');
		$this->load->view('admin/todolist');
		$this->load->view('admin/footer');
	}
	public function addNewTodo()
	{
		$title = $this->input->post('title');
		$task = $this->input->post('task');
		$task_date = $this->input->post('task_date');
		$tbl = 'tbl_todolist';
		$arr = array(
			'userid' => 'admin',
			'title' => $title,
			'task' => $task,
			'task_date' => $task_date,
			'status' => '0',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
	}

	public function taskComplete()
	{
		if ($this->input->post('id')) {
			$arr = array(
				'status' => 1,
				'updated_on' => date('Y-m-d H:i:s')
			);
			$this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
		}
	}

	public function taskComplete2()
	{
		if ($this->input->post('id')) {
			$arr = array(
				'status' => $this->input->post('val'),
				'updated_on' => date('Y-m-d H:i:s')
			);
			$this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
		}
	}

	public function changeTab()
	{
		if ($this->input->post('tab')) {
			$_SESSION['todo_tab'] = $this->input->post('tab');
		}
	}
	public function deleteFile()
	{
		if ($this->input->post('id')) {
			$id = $this->input->post('id');
			$path = $this->input->post('path');
			$tbl = $this->input->post('tbl');
			$this->mm->deleteWithUnlink(['id' => $id], $path, $tbl);
		}
	}
	public function deleteSyllabus()
	{
		if ($this->input->post('id')) {
			$id = $this->input->post('id');
			$whr = array('syl_id' => $id);
			$auds = $this->mm->getAllData7($whr, 'tbl_audios');
			$docs = $this->mm->getAllData7(['syl_id' => $id], 'tbl_docs');
			if ($auds) {
				foreach ($auds as $aud) {
					echo $this->mm->deleteWithUnlink(['id' => $aud->id], $aud->filepath, 'tbl_audios');
				}
			}
			if ($docs) {
				foreach ($docs as $doc) {
					$this->mm->deleteWithUnlink(['id' => $doc->id], $doc->filepath, 'tbl_docs');
				}
			}
			$this->mm->deleteData($id, $this->input->post('tbl'));
		}
	}
	public function DeleteAjax()
	{
		if ($this->input->post('id')) {
			echo $this->mm->deleteData($this->input->post('id'), $this->input->post('tbl'));
		}
	}

	public function addEmpTask()
	{
		$empid = $this->input->post('empid');
		$task = $this->input->post('task');
		$title = $this->input->post('title');
		$task_date = $this->input->post('task_date');
		$tbl = 'tbl_emptodolist';
		$arr = array(
			'empid' => $empid,
			'task' => $task,
			'title' => $title,
			'task_date' => $task_date,
			'status' => '0',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Task addded.');
	}
	public function OnOff()
	{
		if ($this->input->post('id')) {
			$arr = array($this->input->post('col') => $this->input->post('val'));
			echo $this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
		}
	}
	public function eventCount()
	{
		if (isset($_SESSION['adminLoggedIn'])) {
			$userid = 'admin';
		} else {
			$userid = $this->session->userdata('loginid');
		}
		$whr['start_event >='] = $this->input->post('start_event');
		$whr['end_event <='] = $this->input->post('end_event');
		$whr['userid'] = $userid;
		echo $this->mm->getCount($whr, $this->input->post('tbl'));
	}
	public function eventGet()
	{
		if (isset($_SESSION['adminLoggedIn'])) {
			$userid = 'admin';
		} else {
			$userid = $this->session->userdata('loginid');
		}
		$whr['start_event >='] = $this->input->post('start_event');
		$whr['end_event <='] = $this->input->post('end_event');
		$whr['userid'] = $userid;
		$oc = 'start_event';
		$ov = 'ASC';
		$result = $this->mm->getAllDataBywhereOrder($whr, $oc, $ov, $this->input->post('tbl'));
		if ($result) {
			foreach ($result as $row) {
				if (date('H:i:s', strtotime($row->start_event)) == '00:00:00') {
					$tm = '';
				} else {
					$tm = date('h:i A', strtotime($row->start_event));
				}
				if (date('H:i:s', strtotime($row->start_event)) <= date('H:i:s')) {
					$clr = 'text-danger';
				} else {
					$clr = 'text-muted';
				}
				echo $output = '<li class="timeline-item"><span class="float-right ' . $clr . ' text-sm">' . $tm . '</span><p class="' . $clr . '">' . $row->title . '</p></li>';
			}
		}
	}
	public function addMessage()
	{
		$sender = $this->input->post('sender');
		$message = $this->input->post('message');
		$receiver = $this->input->post('receiver');
		$tbl = 'tbl_allchats';
		$arr = array(
			'sender' => $sender,
			'receiver' => $receiver,
			'msg' => $message,
			'senddate' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
	}
	public function fetchChat()
	{
		$sender = $this->input->post('sender');
		$receiver = $this->input->post('receiver');
		$tbl = 'tbl_allchats';
		$where = '(sender="' . $sender . '" AND receiver = "' . $receiver . '") or (sender="' . $receiver . '" AND receiver = "' . $sender . '")';
		$result = $this->mm->getAllDataBywhereOrder($where, 'id', 'desc', $tbl);
		if ($result) {
			foreach ($result as $row) {
				// $words = explode(" ", $student->name);
				// $acronym = "";
				// foreach ($words as $w) {
				//  	$acronym .= $w[0];
				// }
				// echo $acronym;

				$d = date("Y-m-d", strtotime($row->senddate));
				$today = date("Y-m-d");
				if ($d == $today) {
					$pd = date("h:i A", strtotime($row->senddate));
				} else {
					$pd = date("d/m/Y h:i A", strtotime($row->senddate));
				}


				if ($row->sender == $sender) {
					$box = 'adminBox';
				} else {
					$box = 'userBox';
				}
				if ($row->sender == $sender) {
					$bc = '';
				} else {
					$bc = '';
				}
				$output = '<div class="media">';
				if ($row->sender == $receiver) {
					//$output .= '<div class="rounded-circle mr-3" style="background-color:orange;width:50px;height:50px"><h3 style="color:white;margin-top:11px" title="Student name" data-toggle="tooltip"><center>A</center></h3></div>';
				}
				$output .= '<div class="media-body"><div class="box sb1 border p-1 mt-1 ' . $box . '" style="background-color:' . $bc . ';"><p>' . $row->msg . '</p></div><a onclick="deleteAjax(id)" style="float:right;" data-toggle="tooltip" title="Delete"><i class="align-middle" data-feather="trash-2"></i></a><small class="text-muted" title="Sent " data-toggle="tooltip">Sent ' . $pd . '</small><small class="float-right text-navy" title="" data-toggle="tooltip"></small></div>';
				if ($row->sender == $sender) {
					//$output .= '<div class="rounded-circle mr-3" style="background-color:#03b6fc;width:50px;height:50px"><h3 style="color:white;margin-top:11px" title="Student name" data-toggle="tooltip"><center>You</center></h3></div>';
				}
				echo $output .= '</div>';

				//echo $output .= '<br/><center>'.$row->senddate.'</center>';
			}
		}
	}
	public function fetchLastMsg()
	{
		$me = $this->input->post('me');
		$tbl = 'tbl_allchats';
		$where = array(
			'receiver' => $me,
			'status' => 0,
			'notif' => 0
		);
		$result = $this->mm->getRow($where, 'id', 'desc', $tbl);
		if ($result) {
			echo $output = $result->sender . ' - ' . $result->msg;
		}
	}
	public function msgSeen()
	{
		$otherguy = $this->input->post('otherguy');
		$me = $this->input->post('me');
		$tbl = 'tbl_allchats';
		$whre = array(
			'sender' => $otherguy,
			'receiver' => $me,
			'status' => 0
		);
		$arr = array(
			'status' => 1,
			'readdate' => date('Y-m-d H:i:s')
		);
		$this->mm->updateDataWhere($whre, $arr, $tbl);
	}
	public function clearNotif()
	{
		$me = $this->input->post('me');
		$tbl = 'tbl_allchats';
		$whre = array(
			'receiver' => $me
		);
		$arr = array(
			'notif' => 1
		);
		$this->mm->updateDataWhere($whre, $arr, $tbl);
	}
	public function checkNewMsg()
	{
		$me = $this->input->post('me');
		$tbl = 'tbl_allchats';
		$whre = array(
			'receiver' => $me,
			'status' => 0,
			'notif' => 0
		);
		echo $this->mm->getCount($whre, $tbl);
	}
	public function setSession()
	{
		if ($this->input->post('sv')) {
			$_SESSION[$this->input->post('sn')] = $this->input->post('sv');
		}
	}
	public function Clear()
	{
		unset($_SESSION['ls'][$this->uri->segment(3)]);
		redirect(base_url() . $this->uri->segment(5) . '/StudentLeads/' . $this->uri->segment(4));
	}
	public function ClearAll()
	{
		unset($_SESSION['ls']);
		redirect(base_url() . $this->uri->segment(4) . '/StudentLeads/' . $this->uri->segment(3));
	}
	public function setFilters()
	{
		$ff = $_POST;
		array_shift($ff);
		//echo "<pre>";print_r($ff);echo "</pre>";echo "<br>";
		foreach ($ff as $key => $value) {
			if ($value !== '') {
				$_SESSION['ls'][$key] = $value;
			}
		}
		redirect(base_url($this->input->post('retpath')));
	}
	public function SearchByKey()
	{
		redirect(base_url($this->input->post('retpath') . '?key=' . $this->input->post('keyword')));
	}
	public function viewTodayFup()
	{
		$_SESSION['ls']['followup_date'] = date("Y-m-d");
	}
	public function flagList()
	{
		if ($this->input->post('std_id')) {
			echo $this->mm->flagList($this->input->post('std_id'));
		}
	}
	public function viewFlag()
	{
		$_SESSION['ls'][$this->input->post('flag_field')] = 1;
	}
	public function clearFlag()
	{
		$this->mm->updateDataWhere(array('id' => $this->input->post('std_id')), array('flag_send' => 0, 'flag_rcv' => 0), 'tbl_users');
		$this->session->set_flashdata('smsg', 'Flag Clear.');
	}
	public function updateField()
	{
		if ($this->input->post('val')) {
			$arr = array($this->input->post('col') => $this->input->post('val'));
			echo $this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
		}
	}
	public function updateCourse()
	{
		if ($this->input->post('course')) {
			$arr = array('intrested_course' => $this->input->post('course'));
			echo $this->mm->updateData($arr, $this->input->post('id'), 'tbl_users');
		}
	}
	public function AddCommentAjax()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_comment';
		$arr = array(
			'userid' => $this->input->cookie('userid'),
			'std_id' => $this->input->post('id'),
			'followup' => $this->input->post('followup'),
			'comment' => $this->input->post('comment'),
			'status' => '0',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('comment_date' => date('Y-m-d')), 'tbl_users');
		$this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
		//redirect(base_url($this->input->post('retpath')));
	}
	public function AddComment()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_comment';
		$arr = array(
			'userid' => $this->input->cookie('userid'),
			'std_id' => $this->input->post('id'),
			'followup' => $this->input->post('followup'),
			'comment' => $this->input->post('comment'),
			'status' => '0',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('comment_date' => date('Y-m-d')), 'tbl_users');
		$this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
		redirect(base_url($this->input->post('retpath')));
	}
	public function ajaxAddBulkComment()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_comment';
		$id = $this->input->post('ids');
		$followup = $this->input->post('followup');
		$comment = $this->input->post('comment');
		for ($count = 0; $count < count($id); $count++) {
			$arr = array(
				'userid' => $this->input->cookie('userid'),
				'std_id' => $id[$count],
				'followup' => $followup,
				'comment' => $comment,
				'status' => '0',
				'created_on' => date('Y-m-d H:i:s')
			);
			$this->mm->addData($arr, $tbl);
			$this->mm->updateDataWhere(array('id' => $id[$count]), array('comment_date' => date('Y-m-d')), 'tbl_users');
		}
		$this->session->set_flashdata('smsg', 'Comment added to all leads Sucessfully.');
	}
	public function AddFlag()
	{
		//print_r($_POST);die();
		$user = $this->mm->getDataById($this->input->cookie('userid'), 'tbl_admin');
		if ($user->role == 'admin') {
			$flag_send = 1;
			$flag_rcv = 0;
		}
		if ($user->role == 'counsellor') {
			$flag_send = 0;
			$flag_rcv = 1;
		}
		$tbl = 'tbl_flagmsg';
		$arr = array(
			'userid' => $this->input->cookie('userid'),
			'std_id' => $this->input->post('id'),
			'comment' => $this->input->post('comment'),
			'status' => '0',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('flag_send' => $flag_send, 'flag_rcv' => $flag_rcv,), 'tbl_users');
		$this->session->set_flashdata('smsg', 'Flag added.');
		redirect(base_url($this->input->post('retpath')));
	}
	public function viewAllFollowUp()
	{
		if ($this->input->post('std_id')) {
			$std_id = $this->input->post('std_id');
			$wcmnt = array('std_id' => $std_id);
			$oc = 'userid';
			$ov = 'ASC';
			$gbycmnt = 'userid';
			$allCommenor = $this->mm->getDataByGroupOrder($wcmnt, $oc, $ov, 'tbl_followup', $gbycmnt);
			$output = '';
			foreach ($allCommenor as $allCommenor) {
				$usrid = $allCommenor->userid;
				$cnsl = $this->mm->getDataById($usrid, 'tbl_admin');

				$output .= '<div class="card flex-fill w-100"><div class="card-header"><h5 class="card-title mb-0">' . $cnsl->name . '</h5></div><div class="card-body"><ul class="timeline">';

				$wl = array(
					'std_id' => $std_id,
					'userid' => $allCommenor->userid
				);
				$tbl = 'tbl_followup';
				$sl = $this->mm->getDataByOW('id', 'desc', $wl, $tbl);
				foreach ($sl as $sl) {
					$fld = getFormattedDate($sl->followup_date, 'd M , Y');
					$output .= '<li class="timeline-item"><strong>' . $fld . '</strong><br><small style="color:#5e09e6" data-toggle="tooltip" title="Type : ' . $sl->type . '">' . $sl->type . '</small>&nbsp;|&nbsp;<small style="color:#04b361" data-toggle="tooltip" title="Status : ' . $sl->f_status . '">' . $sl->f_status . '</small><br><p>' . $sl->description . '</p></li>';
				}
				$output .= '</ul></div></div>';
			}
			echo $output;
		}
	}
	public function AddFollowUpAjax()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_followup';
		$arr = array(
			'userid' => $this->input->cookie('userid'),
			'std_id' => $this->input->post('std_id'),
			'type' => $this->input->post('type'),
			'f_status' => $this->input->post('status'),
			'followup_date' => $this->input->post('followup_date'),
			'description' => $this->input->post('description'),
			'status' => '0',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->mm->updateDataWhere(array('id' => $this->input->post('std_id')), array('followup_date' => $this->input->post('followup_date')), 'tbl_users');
		$this->session->set_flashdata('smsg', 'Follow added Sucessfully.');
		//redirect(base_url($this->input->post('retpath')));
	}
	public function fetchLastFollowup()
	{
		if ($this->input->post('std_id')) {
			$std_id = $this->input->post('std_id');

			$wcmnt = array('std_id' => $std_id);

			$lr = $this->mm->getAllData10($wcmnt, 'tbl_followup');
			if ($lr != false) {
				$usrid = $lr->userid;
				$cnsl = $this->mm->getDataById($usrid, 'tbl_admin');
				$cron = getFormattedDate($lr->created_on, 'd M , Y - h:i A');
				$fupdate = getFormattedDate($lr->created_on, 'd M , Y');

				$output = '<small>
					<b class="text-danger">' . $cnsl->name . '</b>
				</small>
				<br>
				<small style="color:#000" data-toggle="tooltip" title="created on : ' . $cron . '">' . $cron . '</small>
				<br>
				<small style="color:#000" data-toggle="tooltip" title="Next Follow UP Date : ' . $fupdate . '">' . $fupdate . '</small>
				<br>
				<small style="color:#5e09e6" data-toggle="tooltip" title="Type : ' . $lr->type . '">' . $lr->type . '</small>&nbsp;|&nbsp;<small style="color:#04b361" data-toggle="tooltip" title="Status : ' . $lr->f_status . '">' . $lr->f_status . '</small><br>
				<p style="width:200px">' . $lr->description . '</p>
				<a onclick="viewAllFollowUp(' . $std_id . ')" href="javascript:void()" data-toggle="modal" data-target="#followupListModel" class="" title="Comments">View All</a>';
				echo $output;
			}
		}
	}
	public function fetchLastComment()
	{
		if ($this->input->post('std_id')) {
			$std_id = $this->input->post('std_id');
			$wcmnt = array('std_id' => $std_id);
			$lc = $this->mm->getAllData10($wcmnt, 'tbl_comment');
			if ($lc != false) {
				$cron = getFormattedDate($lc->created_on, 'd M , Y - h:i A');
				$usrid = $lc->userid;
				$cnsl = $this->mm->getDataById($usrid, 'tbl_admin');

				$output = '<small>
					<b class="text-danger">' . $cnsl->name . '</b>
				</small>
				<br>
				<small>' . $cron . '</small>
				<br>
				<p style="width:200px">' . $lc->comment . '</p>
				<a onclick="viewAllCommentsList(' . $std_id . ')" href="javascript:void()" data-toggle="modal" data-target="#commentListModel" class="" title="Comments">View All</a>';

				echo $output;
			}
		}
	}
	public function viewAllCommentsList()
	{
		if ($this->input->post('std_id')) {
			$std_id = $this->input->post('std_id');
			$wcmnt = array('std_id' => $std_id);
			$oc = 'userid';
			$ov = 'ASC';
			$gbycmnt = 'userid';
			$allCommenor = $this->mm->getDataByGroupOrder($wcmnt, $oc, $ov, 'tbl_comment', $gbycmnt);
			$output = '';
			foreach ($allCommenor as $allCommenor) {
				$usrid = $allCommenor->userid;
				$cnsl = $this->mm->getDataById($usrid, 'tbl_admin');

				$output .= '<div class="card flex-fill w-100"><div class="card-header"><h5 class="card-title mb-0">' . $cnsl->name . '</h5></div><div class="card-body"><ul class="timeline">';

				$wl = array(
					'std_id' => $std_id,
					'userid' => $allCommenor->userid
				);
				$tbl = 'tbl_comment';
				$sl = $this->mm->getDataByOW('id', 'desc', $wl, $tbl);
				foreach ($sl as $sl) {
					$fld = getFormattedDate($sl->created_on, 'd M , Y');
					$output .= '<li class="timeline-item"><strong>' . $fld . '</strong><p>' . $sl->comment . '</p></li>';
				}
				$output .= '</ul></div></div>';
			}
			echo $output;
		}
	}
	public function fetchLastReminder()
	{
		if ($this->input->post('std_id')) {
			$std_id = $this->input->post('std_id');
			$wcmnt = array('std_id' => $std_id);
			$lc = $this->mm->getAllData10($wcmnt, 'tbl_reminder');
			if ($lc != false) {
				$cron = getFormattedDate($lc->created_on, 'd M , Y - h:i A');
				$usrid = $lc->userid;
				$cnsl = $this->mm->getDataById($usrid, 'tbl_admin');

				$output = '<small>
					<b class="text-danger">' . $cnsl->name . '</b>
				</small>
				<br>
				<small>' . $cron . '</small>
				<br>
				<p style="width:200px">' . $lc->comment . '</p>';

				echo $output;
			}
		}
	}
	public function AddFollowUp()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_followup';
		$arr = array(
			'userid' => $this->input->cookie('userid'),
			'std_id' => $this->input->post('std_id'),
			'type' => $this->input->post('type'),
			'f_status' => $this->input->post('status'),
			'followup_date' => $this->input->post('followup_date'),
			'description' => $this->input->post('description'),
			'status' => '0',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->mm->updateDataWhere(array('id' => $this->input->post('std_id')), array('followup_date' => $this->input->post('followup_date')), 'tbl_users');
		$this->session->set_flashdata('smsg', 'Follow added Sucessfully.');
		redirect(base_url($this->input->post('retpath')));
	}
	public function ajaxAddBulkFollowup()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_followup';
		$id = $this->input->post('ids');
		$type = $this->input->post('type');
		$status = $this->input->post('status');
		$followup_date = $this->input->post('followup_date');
		$description = $this->input->post('description');
		for ($count = 0; $count < count($id); $count++) {
			$arr = array(
				'userid' => $this->input->cookie('userid'),
				'std_id' => $id[$count],
				'type' => $type,
				'f_status' => $status,
				'followup_date' => $followup_date,
				'description' => $description,
				'status' => '0',
				'created_on' => date('Y-m-d H:i:s')
			);
			$this->mm->addData($arr, $tbl);
			$this->mm->updateDataWhere(array('id' => $id[$count]), array('followup_date' => $followup_date), 'tbl_users');
		}
		$this->session->set_flashdata('smsg', 'Follow added Sucessfully.');
	}
	public function AddReminder()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_reminder';
		$arr = array(
			'userid' => $this->input->cookie('userid'),
			'std_id' => $this->input->post('id'),
			'followup' => $this->input->post('followup'),
			'comment' => $this->input->post('comment'),
			'status' => '0',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('reminder_date' => $this->input->post('followup')), 'tbl_users');
		$this->session->set_flashdata('smsg', 'Reminder set Sucessfully.');
		redirect(base_url($this->input->post('retpath')));
	}
	public function advanceSearch()
	{
		$_SESSION['af'] = $this->input->post('af');
	}
	public function updUserTab()
	{
		if ($this->input->post('val')) {
			$_SESSION['emp_page_tab'] = $this->input->post('val');
		}
	}
	public function updateStdInfo()
	{
		$tbl = 'tbl_users';
		$arr = array();
		foreach ($_POST as $key => $value) {
			$arr[$key] = $value;
		}
		$done = $this->mm->updateData($arr, $this->input->post('id'), $tbl);
		if ($done) {
			$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		}
	}
	public function updateStdEdInfo()
	{
		$tbl = 'tbl_users';
		$arr = array();
		foreach ($_POST as $key => $value) {
			$arr[$key] = $value;
		}
		$done = $this->mm->updateData($arr, $this->input->post('id'), $tbl);
		if ($done) {
			$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		}
	}

	public function DeleteDocument()
	{
		$tbl = 'tbl_studentdocument';
		$id = $this->uri->segment('3');
		$img = $this->uri->segment('5');
		$path = 'assets/uploadFiles/document/';
		$res = $this->mm->deleteStdDoc($id, $img, $tbl, $path);
		$this->session->set_flashdata('smsg', 'Record deleted Sucessfully.');
		redirect(base_url() . $this->uri->segment(6) . '/User/' . $this->uri->segment(4));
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
			$this->load->library('upload', $config1);
			if ($this->upload->do_upload('files')) {
				$data1 = array('upload_data' => $this->upload->data());
				$arr['imgpath'] = base_url('assets/uploadFiles/document/') . $data1['upload_data']['file_name'];
				$arr['imgname'] = $data1['upload_data']['file_name'];
			} else {
				$this->session->set_flashdata('emsg', 'Corrupt file.');
				redirect(base_url() . 'Admin/User/' . $this->uri->segment(3));
			}
		}
		$this->mm->updateData($arr, $this->uri->segment(3), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url() . $this->uri->segment(4) . '/User/' . $this->uri->segment(3));
	}
	public function uploadDocument()
	{
		//print_r($_POST);print_r($_FILES);die();
		$tbl = 'tbl_studentdocument';
		$arr = array(
			'std_id' => $this->uri->segment(3),
			'doc_name' => $this->input->post('doc_name'),
			'upload_by' => $this->input->cookie('userid'),
			'status' => '1',
			'created_on' => date('Y-m-d H:i:s')
		);
		if ($_FILES["files"]["name"] != '') {
			$fname = str_replace(' ', '-', $this->input->post('doc_name')) . "_" . date("Ymd_His");
			$ext = $file_ext = pathinfo($_FILES["files"]["name"], PATHINFO_EXTENSION);
			$config1['upload_path'] = './assets/uploadFiles/document/';
			$config1['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx';
			$config1['file_name'] = $fname . '.' . $ext;
			$this->load->library('upload', $config1);
			if ($this->upload->do_upload('files')) {
				$data1 = array('upload_data' => $this->upload->data());
				$arr['imgpath'] = base_url('assets/uploadFiles/document/') . $data1['upload_data']['file_name'];
				$arr['imgname'] = $data1['upload_data']['file_name'];
				//$this->load->library('image_lib', $c2);
				//$this->image_lib->resize();
			} else {
				$this->session->set_flashdata('emsg', 'Corrupt file.');
				redirect(base_url() . $this->uri->segment(4) . '/User/' . $this->uri->segment(3));
			}
		}
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		redirect(base_url() . $this->uri->segment(4) . '/User/' . $this->uri->segment(3));
	}

	public function fetchCrsByU()
	{
		if ($this->input->post('u_id')) {
			echo $this->mm->fetchCrsByU($this->input->post('u_id'));
		}
	}

	public function addCourseToUser()
	{
		$stdid = $this->input->post('stdid');
		$prog_id = $this->input->post('prog_id');
		$tbl = 'tbl_shortlist';
		$arr = array(
			'website' => $this->input->post('website'),
			'stdid' => $stdid,
			'prog_id' => $prog_id,
			'status' => 1,
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Courses added Sucessfully.');
		redirect(base_url($this->input->post('retpath')));
	}
	public function fetchTemplate()
	{
		if ($this->input->post('id')) {
			echo $this->mm->fetchTemplate($this->input->post('id'));
		}
	}
	public function fetchSign()
	{
		if ($this->input->post('signid')) {
			echo $this->mm->fetchSign($this->input->post('signid'));
		}
	}
	public function	sendMail()
	{
		//echo "<pre>";print_r($_POST);echo "</pre>";echo "<br>";
		//echo "<pre>";print_r($_FILES);echo "</pre>";die();
		$cc = $this->input->post('cc');
		$token = $this->getToken(30);
		$tbl = 'tbl_mails';
		$sndr = explode('|', $this->input->post('senderemail'));
		$sender_name = $sndr[0];
		$sender_email = $sndr[1];
		// $smtp_host = $sndr[2];
		// $smtp_pass = $sndr[3];
		// $protocol = $sndr[4];
		$arr = array(
			'std_id' => $this->uri->segment(3),
			'message' => $this->input->post('p'),
			'sender' => $this->input->cookie('userid'),
			'subject' => $this->input->post('mailsubject'),
			'token' => $token,
			'senddate' => date('Y-m-d H:i:s')
		);

		$arr3 = array(
			'token' => $token,
			'std_id' => $this->uri->segment(3),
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
				'newline'  => '\r\n',
				'validation'  => FALSE,
				'priority' => '1'
			);
			// if(!empty($protocol)){
			// 	$config['protocol']    = $protocol;
			// }
			// if(!empty($smtp_host)){
			//    $config['smtp_host']    = $smtp_host;
			//    $config['smtp_port']    = '465';
			//   	$config['smtp_timeout'] = '60';
			//  }
			//   if(!empty($smtp_pass)){
			//    $config['smtp_user']    = $sender_email;    //Important
			//    $config['smtp_pass']    = $smtp_pass;  //Important
			//  }


			$dataMail = $arr3;

			$this->email->initialize($config);
			$this->email->from($sender_email, $sender_name);
			$this->email->to($this->input->post('email'));
			$this->email->cc($cc);
			$this->email->subject($this->input->post('mailsubject'));
			$message = $this->load->view('mailTemplate/replyemail2', $dataMail, TRUE);
			$message .= '<img src="' . base_url() . 'Common/mailStatus/' . $this->uri->segment(3) . '/' . $token . '"  height="1px" width="1px">';
			$this->email->message($message);
			foreach ($atf as $atf) {
				$this->email->attach($atf);
			}
			$sended = $this->email->send();
			if ($sended) {
				$this->mm->addData($arr, $tbl);
				$this->session->set_flashdata('smsg', 'Mail has been sent succesfully.');
			} else {
				$this->session->set_flashdata('smsg', 'email address is not exist.');
			}
		}
		redirect(base_url($this->input->post('retpath')));
	}
	public function mailStatus()
	{
		$std_id = $this->uri->segment(3);
		$token = $this->uri->segment(4);
		$arr = array('seen' => 1, 'token' => '0');
		$where = array('std_id' => $std_id, 'token' => $token);
		$this->mm->updateDataWhere($where, $arr, 'tbl_mails');
	}
	public function mailStatus2()
	{
		$token = $this->uri->segment(3);
		$arr = array('seen' => 1, 'token' => '0');
		$where = array('token' => $token);
		$this->mm->updateDataWhere($where, $arr, 'tbl_mails');
	}
	public function enrolStudent()
	{
		// printArray($_POST);
		// die;
		if ($this->input->post('stdid')) {
			$token = $this->getToken(30);
			$loginid = $this->generateId2('STD', 'tbl_users');
			$arr = array(
				'loginid' => $loginid,
				'password' => $this->generatePass(8),
				'next_fee_date' => $this->input->post('next_fee_date'),
				'total_fees' => $this->input->post('total_fees'),
				'balance_fees' => $this->input->post('total_fees'),
				'branchid' => $this->input->post('branchid'),
				'classid' => $this->input->post('classid'),
				'classbranchid' => $this->input->post('classbranchid'),
				'batchid' => $this->input->post('batchid'),
				'current_class_day' => 1,
				'token' => $token,
				'enrolled' => 1,
				'status' => '1',
				'lead_type' => 'enrolled',
				'created_on' => date('Y-m-d H:i:s')
			);
			$where = array('id' => $this->input->post('stdid'),);
			$done = $this->mm->updateDataWhere($where, $arr, 'tbl_users');
			if ($done) {
				if (!empty($this->input->post('email'))) {
					// send mail
					$config = array(
						'mailtype' => 'html',
						'charset'  => 'utf-8',
						'priority' => '1'
					);
					$dataMail = $arr;
					$this->email->initialize($config);
					$this->email->from("info@britannicaoverseas.com", "Britannica Coaching");
					$this->email->to($this->input->post('email'));
					$this->email->subject('Login details');
					$message = $this->load->view('mailTemplate/sendlogindetail', $dataMail, TRUE);
					$this->email->message($message);
					$this->email->send();
				}
			}
		}
		$this->session->set_flashdata('smsg', 'Student enrolled Sucessfully');
		redirect(base_url($this->input->post('retpath')));
	}
	public function bookademo()
	{
		// printArray($_POST);
		// die;
		if ($this->input->post('stdid')) {
			//$token = $this->getToken(30);
			//$loginid = $this->generateId2('STD', 'tbl_users');
			$demo_time = $this->input->post('demo_date') . ' ' . $this->input->post('demo_time');
			$arr = array(
				'classid' => $this->input->post('classid'),
				'classbranchid' => $this->input->post('classbranchid'),
				'demo_time' => $demo_time,
				'demo' => 1,
				'demo_attendence' => 'ongoing',
				'lead_type' => 'demo',
				'created_on' => date('Y-m-d H:i:s')
			);
			$where = array('id' => $this->input->post('stdid'),);
			$this->mm->updateDataWhere($where, $arr, 'tbl_users');
			$arr3 = [
				'userid' => $this->input->cookie('userid'),
				'std_id' => $this->input->post('stdid'),
				'demo_time' => $demo_time,
				'demo_status' => 'ongoing',
				'created_on' => date('Y-m-d H:i:s')
			];
			$this->mm->addData($arr3, 'tbl_demoschedule');
		}
		$this->session->set_flashdata('smsg', 'Demo class booked.');
		redirect(base_url($this->input->post('retpath')));
	}
	public function updBranchClass()
	{
		if ($this->input->post('id')) {
			$arr = array(
				'branchid' => $this->input->post('branchid'),
				'classid' => $this->input->post('classid'),
				'classbranchid' => $this->input->post('classbranchid'),
				'batchid' => $this->input->post('batchid'),
			);
			$this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
		}
	}
	public function submitStudentFees()
	{
		// `echo printArray($_POST);
		// die();`
		$std_id = $this->input->post('stdid');
		$retpath = $this->input->post('retpath');
		$fees_name = $this->input->post('fees_name');
		$amount = $this->input->post('amount');
		$total_fees = $this->input->post('total_fees');
		$balance_fees = $this->input->post('balance_fees');
		$total_deposit_fees = $total_fees - $balance_fees;
		$payment_mode = $this->input->post('payment_mode');
		$bank_name = $this->input->post('bank_name');
		$name_on_bank = $this->input->post('name_on_bank');
		$account_number = $this->input->post('account_number');
		$next_deposit = $this->input->post('next_deposit');
		$paid_on = $this->input->post('paid_on');
		$refrence_no = $this->input->post('refrence_no');
		$relation_to_student = $this->input->post('relation_to_student');
		$invoicenumber = $std_id . '-' . date('ymd') . '-' . date('His');
		//for ($i=0; $i < count($fees_name); $i++) {
		$arr = array(
			'std_id' => $std_id,
			'fee_name' => $fees_name,
			'amount' => $amount,
			'bank_name' => $bank_name,
			'name_on_bank' => $name_on_bank,
			'relation_to_student' => $relation_to_student,
			'paid_on' => $paid_on,
			'refrence_no' => $refrence_no,
			'invoice_no' => $invoicenumber,
			'account_number' => $account_number,
			'payment_mode' => $payment_mode,
			'check_no' => $this->input->post('check_no'),
			'upi_name' => $this->input->post('upi_name'),
			'upi_id' => $this->input->post('upi_id')
		);
		$this->mm->addData($arr, 'tbl_feespayment');
		//}
		$arr2 = array(
			'balance_fees' => $balance_fees,
			'total_deposit_fees' => $total_deposit_fees,
			'next_fee_date' => $next_deposit
		);
		$where = array('id' => $std_id);
		$this->mm->updateDataWhere($where, $arr2, 'tbl_users');
		$this->session->set_flashdata('smsg', 'Fees submit succesfully.');
		redirect(base_url($retpath));
	}
	public function ViewInvoice()
	{
		$this->load->view('common/invoice');
	}
	public function EditInvoice()
	{
		$this->load->view('common/invoice3');
	}
	public function GetInvoicePdf()
	{
		$this->load->library('pdf');
		$this->load->view('common/invoice2');
		$html = $this->output->get_output();
		$this->dompdf->loadHtml($html);
		$this->dompdf->setPaper('A4', 'portrait');
		$this->dompdf->render();
		$this->dompdf->stream("Invoice-" . $this->uri->segment(3) . ".pdf", array("Attachment" => 1));
	}

	public function getBatches()
	{
		$branch_id = $this->input->post('branchid');
		$class_id = $this->input->post('classid');
		$whr = [
			'branch_id' => $branch_id,
			'class_id' => $class_id
		];
		$batches = $this->mm->getAllData7($whr, 'tbl_batches');
		$output = '';
		foreach ($batches as $row) {
			$output .= '<option value="' . $row->id . '">' . $row->name . '(' . date('h:i A', strtotime($row->start_time)) . ' - ' . date('h:i A', strtotime($row->end_time)) . ')' . '</option>';
		}
		echo $output;
	}

	public function getClassBranch()
	{
		$class_id = $this->input->post('classid');
		$whr = ['class_id' => $class_id];
		$batches = $this->mm->getAllData7($whr, 'tbl_classbranch');
		$output = '<option value="">Select...</option>';
		foreach ($batches as $row) {
			$output .= '<option value="' . $row->id . '">' . $row->class_branch . '</option>';
		}
		echo $output;
	}
	public function setPageNumberForAll()
	{
		if ($this->input->post('val')) {
			$_SESSION[$this->input->post('name')] = $this->input->post('val');
		} else {
			$_SESSION[$this->input->post('name')] = '1';
		}
	}
	public function setLimitPerPage()
	{
		if ($this->input->post('lpp')) {
			$_SESSION[$this->input->post('name')] = $this->input->post('lpp');
		} else {
			$_SESSION[$this->input->post('name')] = '100';
		}
		$_SESSION[$this->input->post('pnn')] = '1';
	}
	public function addSubsitution()
	{
		// printArray($_POST);
		// die;
		$tbl = 'tbl_subsitution';
		$arr = array(
			'word_for' => $this->input->post('word_for'),
			'word' => $this->input->post('word'),
			'phrase' => $this->input->post('phrase')
		);
		$this->mm->addData($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record added Sucessfully.');
		redirect(base_url($this->input->post('retpath')));
	}
	public function updateSubsitution()
	{
		// printArray($_POST);
		// die;
		$tbl = 'tbl_subsitution';
		$arr = array(
			'word_for' => $this->input->post('word_for'),
			'word' => $this->input->post('word'),
			'phrase' => $this->input->post('phrase')
		);
		$this->mm->updateData($arr, $this->input->post('id'), $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully');
		redirect(base_url($this->input->post('retpath')));
	}
	public function importSubsitution()
	{
		$tbl = 'tbl_subsitution';
		$file_data = $this->csvimport->get_array($_FILES["csv_file"]["tmp_name"]);
		foreach ($file_data as $row) {
			$data[] = array(
				'word' =>	$row["word"],
				'word_for' =>	$row["word_for"],
				'phrase' => $row["phrase"]
			);
		}
		$this->session->set_flashdata('smsg', 'Data import Sucessfully');
		$this->mm->insertBatch($data, $tbl);
	}
	public function changeDemoStatus()
	{
		$tbl = 'tbl_users';
		$status = $this->input->post('demo_attendence');
		$arr = ['demo_attendence' => $status];
		$whr = ['id' => $this->input->post('std_id')];
		if ($this->input->post('comment') != '') {
			$arr2 = [
				'userid' => $this->input->cookie('userid'),
				'std_id' => $this->input->post('std_id'),
				'followup' => date('Y-m-d'),
				'comment' => $this->input->post('comment'),
				'status' => '0',
				'created_on' => date('Y-m-d H:i:s')
			];
			$this->mm->addData($arr2, 'tbl_comment');
		}
		if ($status == 'reschedule') {
			$demo_time = $this->input->post('demo_date') . ' ' . $this->input->post('demo_time');
			$arr3 = [
				'userid' => $this->input->cookie('userid'),
				'std_id' => $this->input->post('std_id'),
				'demo_time' => $demo_time,
				'demo_status' => $status,
				'created_on' => date('Y-m-d H:i:s')
			];
			$this->mm->addData($arr3, 'tbl_demoschedule');
			$arr['demo_time'] = $demo_time;
		}
		$this->mm->updateDataWhere($whr, $arr, $tbl);
	}
	public function userRegister()
	{
		$this->load->view('form/userregister');
	}
	public function registerSuccess()
	{
		$this->load->view('form/successpage');
	}
	public function registeruser()
	{
		// printArray($_POST);
		// die();
		$this->form_validation->set_rules('name', 'Name', 'required|regex_match[/^[a-zA-Z ]+$/]');
		$this->form_validation->set_rules('mobile', 'Mobile', 'required|regex_match[/[0-9]{10,}/]');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('father', 'Father Name', 'required|regex_match[/^[a-zA-Z ]+$/]');
		$this->form_validation->set_rules('preferred_destination', 'Preferred Destination', 'required|regex_match[/^[a-zA-Z ]+$/]');
		$this->form_validation->set_rules('dob', 'date of birth', 'required');
		//$this->form_validation->set_rules('passport_number', 'Passport number', 'required');
		$this->form_validation->set_rules('home_address', 'Address', 'required');
		$this->form_validation->set_rules('city', 'City', 'required');
		$this->form_validation->set_rules('state', 'State', 'required');
		$this->form_validation->set_rules('country', 'Country', 'required');
		if ($this->form_validation->run() == FALSE) {
			$errors = $this->form_validation->error_array();
			$this->session->set_flashdata('val_err', $errors);
			$this->session->set_flashdata('post_value', $_POST);
			$this->session->set_flashdata('emsg', 'Something wrong. Please try again.');
			redirect(base_url($this->input->post('retpath')));
		} else {
			$tbl = 'tbl_users';
			//$id = $_SESSION['SL']['id'];
			$arr = array(
				'name' => $this->input->post('name'),
				'email' => $this->input->post('email'),
				'mobile' => $this->input->post('mobile'),
				'preferred_destination' => $this->input->post('preferred_destination'),
				'father' => $this->input->post('father'),
				'dob' => $this->input->post('dob'),
				'passport_number' => $this->input->post('passport_number'),
				'home_address' => $this->input->post('home_address'),
				'city' => $this->input->post('city'),
				'state' => $this->input->post('state'),
				'country' => $this->input->post('country'),
				'last_exam_score' => $this->input->post('last_exam_score'),
				'lead_type' => 'register',
				'event' => 'Registeration Form',
			);
			//$this->mm->UpdateData($arr, $id, $tbl);
			$done = $this->mm->addData($arr, $tbl);
			$last_id = $this->db->insert_id();
			if ($done) {
				$tbl = 'tbl_studentdocument';
				$id = $last_id;
				if ($_FILES["pp"]["name"] != '') {
					$arr4 = array(
						'std_id' => $id,
						'upload_by' => '28',
						'status' => '1',
						'created_on' => date('Y-m-d H:i:s')
					);
					$fname4 = 'pp_' . date("Ymd_His");
					$ext4 = pathinfo($_FILES["pp"]["name"], PATHINFO_EXTENSION);
					$config4['upload_path'] = './assets/uploadFiles/document/';
					$config4['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
					$config4['file_name'] = $fname4 . '.' . $ext4;
					$this->load->library('upload', $config4);
					if ($this->upload->do_upload('pp')) {
						$data4 = array('upload_data4' => $this->upload->data());
						$arr4['imgpath'] = base_url('assets/uploadFiles/document/') . $data4['upload_data4']['file_name'];
						$arr4['imgname'] = $data4['upload_data4']['file_name'];
						$arr4['doc_name'] = 'Payment Sleep';
					}
					$this->mm->addData($arr4, $tbl);
				}
				$this->session->set_flashdata('smsg', 'Record submitted Sucessfully');
				redirect(base_url('registeration-success'));
			}
		}
	}
	public function AddReminderAjax()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_reminder';
		$arr = array(
			'userid' => $this->input->cookie('userid'),
			'std_id' => $this->input->post('id'),
			'followup' => $this->input->post('followup'),
			'comment' => $this->input->post('comment'),
			'status' => '0',
			'created_on' => date('Y-m-d H:i:s')
		);
		$this->mm->addData($arr, $tbl);
		$this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('reminder_date' => $this->input->post('followup')), 'tbl_users');
		$this->session->set_flashdata('smsg', 'Reminder set Sucessfully.');
		//redirect(base_url($this->input->post('retpath')));
	}
	public function createInvoice()
	{
		// printArray($_POST);
		// die;
		$tbl = 'tbl_invoicelist';
		for ($i = 0; $i < count($this->input->post('description')); $i++) {
			$arr[] = array(
				'std_id' => $this->input->post('stdid'),
				'description' => $this->input->post('description')[$i],
				'duration' => $this->input->post('duration')[$i],
				'fees_date' => $this->input->post('fees_date')[$i],
				'amount' => $this->input->post('amount')[$i],
				'pay_to' => $this->input->post('pay_to'),
				'discount' => $this->input->post('discount'),
				'created_on' => date('Y-m-d H:i:s'),
			);
		}
		$this->mm->insertBatch($arr, $tbl);
		$this->session->set_flashdata('smsg', 'Invoice created succesfully.');
		redirect(base_url($this->input->post('retpath')));
	}
	public function updInvoice()
	{
		// printArray($_POST);
		// die;
		$tbl = 'tbl_invoicelist';
		$arr = array(
			'pay_to' => $this->input->post('pay_to'),
			'discount' => $this->input->post('discount'),
		);
		$this->mm->updateDataWhere(['std_id' => $this->input->post('std_id')], $arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully.');
		redirect(base_url($this->input->post('retpath')));
	}
	public function Invoice()
	{
		$this->load->view('common/upaidinvoice');
	}
	public function updInvoice2()
	{
		// printArray($_POST);
		// die;
		$tbl = 'tbl_invoicelist';
		$arr = array(
			'description' => $this->input->post('description'),
			'duration' => $this->input->post('duration'),
			'fees_date' => $this->input->post('fees_date'),
			'amount' => $this->input->post('amount'),
		);
		$this->mm->updateDataWhere(['id' => $this->input->post('id')], $arr, $tbl);
		$this->session->set_flashdata('smsg', 'Record updated Sucessfully.');
		redirect(base_url($this->input->post('retpath')));
	}
	public function changeStatusAjaxOld()
	{
		//print_r($_POST);die();
		$tbl = 'tbl_users';
		$ls = $this->input->post('lead_status');
		$ldss = $this->mm->getDataById($ls, 'tbl_leadstatus');
		$lead_status = $ldss->title;
		$lead_sub_status = $this->input->post('lead_sub_status');
		$arr = array(
			'std_id' => $this->input->post('id'),
			'lead_status' => $lead_status,
			'lead_sub_status' => $lead_sub_status,
			'created_on' => date('Y-m-d H:i:s')
		);
		$ad = $this->mm->addData($arr, 'tbl_leadstatustimeline');
		if ($ad) {
			$arrr['lead_status'] = $lead_status;
			$arrr['lead_sub_status'] = $lead_sub_status;
			if ($ldss->move_to != '') {
				$arrr['lead_type'] = $ldss->move_to;
			}
			$this->mm->updateDataWhere(['id' => $this->input->post('id')], $arrr, 'tbl_users');
			$msg = 'success';
		} else {
			$msg = 'failed';
		}
		echo $msg;
	}
	public function changeStatusAjax()
	{
		// print_r($_POST);die();
		/** UPDATE LEAD STATUS **/
		$sc = 0;
		if ($this->input->post('lead_status') != '') {
			$ls = $this->input->post('lead_status');
			$ldss = $this->mm->getDataById($ls, 'tbl_leadstatus');
			$lead_status = $ldss->title;
			$lead_sub_status = $this->input->post('lead_sub_status');
			$arr = array(
				'std_id' => $this->input->post('id'),
				'lead_status' => $lead_status,
				'lead_sub_status' => $lead_sub_status,
				'created_on' => date('Y-m-d H:i:s')
			);
			$ad = $this->mm->addData($arr, 'tbl_leadstatustimeline');
			if ($ad) {
				$arrr['lead_status'] = $lead_status;
				$arrr['lead_sub_status'] = $lead_sub_status;
				if ($ldss->move_to != '') {
					$arrr['lead_type'] = $ldss->move_to;
					$this->mm->updateDataWhere(['std_id' => $this->input->post('id')], ['lead_type' => $ldss->move_to], 'tbl_asignlead');
				}
				$this->mm->updateDataWhere(['id' => $this->input->post('id')], $arrr, 'tbl_users');

				//$msg = 'success';
				$sc = 1;
			}
		}
		/** ADD COMMENT **/
		if ($this->input->post('comment') != '') {
			$comment_arr = array(
				'userid' => $this->session->userdata('userid'),
				'std_id' => $this->input->post('id'),
				'followup' => date('Y-m-d H:i:s'),
				'comment' => $this->input->post('comment'),
				'status' => '0',
				'created_on' => date('Y-m-d H:i:s')
			);
			$this->mm->addData($comment_arr, 'tbl_comment');
			$this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('comment_date' => date('Y-m-d')), 'tbl_users');
			$this->session->set_flashdata('smsg', 'Comment added Sucessfully.');
			$sc = 1;
		}

		/** ADD NEXT FOLLOWUP DATE **/
		if ($this->input->post('followup_date') != '') {
			$followup_arr = array(
				'userid' => $this->session->userdata('userid'),
				'std_id' => $this->input->post('id'),
				'type' => $this->input->post('type'),
				'f_status' => $this->input->post('status'),
				'followup_date' => $this->input->post('followup_date'),
				'description' => $this->input->post('description'),
				'status' => '0',
				'created_on' => date('Y-m-d H:i:s')
			);
			$this->mm->addData($followup_arr, 'tbl_followup');
			$this->mm->updateDataWhere(array('id' => $this->input->post('id')), array('followup_date' => $this->input->post('followup_date')), 'tbl_users');
			$this->session->set_flashdata('smsg', 'Follow added Sucessfully.');
			$sc = 1;
		}

		echo $sc > 0 ? 'success' : 'failed';
	}
	public function fetchLastStatus()
	{
		if ($this->input->post('std_id')) {
			$std_id = $this->input->post('std_id');
			$wcmnt = array('id' => $std_id);
			$lc = $this->mm->getAllData10($wcmnt, 'tbl_users');
			echo $lc->lead_status . ' | ' . $lc->lead_sub_status;
		}
	}
	public function getLeadSubStatus()
	{
		if ($this->input->post('lead_status')) {
			$leadss = $this->mm->getAllData7(['status_id' => $this->input->post('lead_status')], 'tbl_leadsubstatus');
			$output = '<option value="">Select...</option>';
			foreach ($leadss as $row) {
				$output .= '<option value="' . $row->sub_status . '">' . $row->sub_status . '</option>';
			}
			echo $output;
		}
	}
	public function getLeadSubStatus2()
	{
		if ($this->input->post('lead_status')) {
			$leadsts = $this->mm->getUserDetails3(['title' => $this->input->post('lead_status')], 'tbl_leadstatus');
			$ldsts_id = $leadsts->id;
			$leadss = $this->mm->getAllData7(['status_id' => $ldsts_id], 'tbl_leadsubstatus');
			$output = '<option value="">Select...</option>';
			foreach ($leadss as $row) {
				$output .= '<option value="' . $row->sub_status . '">' . $row->sub_status . '</option>';
			}
			echo $output;
		}
	}
	public function getStdLeadSts()
	{
		$id = $this->input->post('id');
		$lead = $this->mm->getUserDetails3(['id' => $this->input->post('id')], 'tbl_users');
		$ls = $lead->lead_status;
		if ($ls != '') {
			$leadsts = $this->mm->getUserDetails3(['title' => $ls], 'tbl_leadstatus');
			if ($leadsts != false) {
				$lsp = $leadsts->priority;
			} else {
				$lsp = 0;
			}
		} else {
			$lsp = 0;
		}
		if ($lsp == 0) {
			$limit = 1;
		} else {
			$limit = 20;
		}
		$leadss = $this->mm->getStdLeadSts($lsp, $limit);
		//echo json_encode($leadss);
		$output = '<option value="">Select</option>';
		foreach ($leadss as $row) {
			$output .= '<option value="' . $row->id . '">' . $row->title . '</option>';
		}
		echo $output;
	}
	public function changeStatusAjaxBulk()
	{
		// echo json_encode($_POST);
		// die();
		$tbl = 'tbl_users';
		$ls = $this->input->post('lead_status');
		$ldss = $this->mm->getDataById($ls, 'tbl_leadstatus');

		$lead_status = $ldss->title;
		$lead_sub_status = $this->input->post('lead_sub_status');
		$ids = $this->input->post('ids');
		$ids = explode(',', $ids);
		$j = 0;
		for ($i = 0; $i < count($ids); $i++) {
			$arr = array(
				'std_id' => $ids[$i],
				'lead_status' => $lead_status,
				'lead_sub_status' => $lead_sub_status,
				'created_on' => date('Y-m-d H:i:s')
			);
			$ad = $this->mm->addData($arr, 'tbl_leadstatustimeline');
			if ($ad) {
				$arrr['lead_status'] = $lead_status;
				$arrr['lead_sub_status'] = $lead_sub_status;
				if ($ldss->move_to != '') {
					$arrr['lead_type'] = $ldss->move_to;
				}
				$rslt = $this->mm->updateDataWhere(['id' => $ids[$i]], $arrr, 'tbl_users');
				if ($rslt) {
					$j++;
				}
			}
		}
		$this->session->set_flashdata('smsg', $j . ' rows updated.');
	}

	public function addEmailTemplate()
	{
		//printArray($_POST);
		$arr = array(
			'created_by' => $this->input->cookie('userid'),
			'program' => $this->input->post('program'),
			'template' => $this->input->post('template'),
			'status' => 0
		);
		$tbl = 'tbl_template';
		$chk = $this->mm->getCount(['program' => $this->input->post('program')], $tbl);
		if ($chk == 0) {
			$this->mm->addData($arr, $tbl);
			$this->session->set_flashdata('smsg', 'Record Submitted Sucessfully.');
		} else {
			$this->session->set_flashdata('smsg', 'Record already exist.');
		}
		redirect(base_url($this->input->post('retpath')));
	}
	public function updateEmailTemplate()
	{
		//printArray($_POST);
		$arr = array(
			'created_by' => $this->input->cookie('userid'),
			'program' => $this->input->post('program'),
			'template' => $this->input->post('template')
		);
		$tbl = 'tbl_template';
		$chk = $this->mm->getCount(['program' => $this->input->post('program'), 'id!=' => $this->input->post('id')], $tbl);
		if ($chk == 0) {
			$this->mm->updateData($arr, $this->input->post('id'), $tbl);
			$this->session->set_flashdata('smsg', 'Record updated Sucessfully.');
		} else {
			$this->session->set_flashdata('smsg', 'Record already exist.');
		}
		redirect(base_url($this->input->post('retpath')));
	}
	public function onOffAjax()
	{
		if ($this->input->post('id')) {
			$id = $this->input->post('id');
			$col = $this->input->post('col');
			$val = $this->input->post('val');
			$arr = array($col => $val);
			echo $this->mm->updateData($arr, $this->input->post('id'), $this->input->post('tbl'));
		}
	}
}
