<?php
if (isset($_SESSION['limit_per_page'])) {
  $limit_per_page = $_SESSION['limit_per_page'];
} else {
  $limit_per_page = '10';
}
if (isset($_GET['pn'])) {
  $page_number = $_GET['pn'];
} else {
  $page_number = 1;
}
$demo_status = $this->uri->segment(3);
?>
<main class="content">
  <div class="container-fluid p-0">
    <?php if ($this->session->flashdata('smsg')) { ?>
      <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon">
          <i class="far fa-fw fa-bell"></i>
        </div>
        <div class="alert-message">
          <strong>
            <?php echo $this->session->flashdata('smsg'); ?>
          </strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="font-size:20px;color:#cd2122" class="card-title"> Demo Students List
              <div style="float:right;" class="mb-3">
                <a href="<?php echo base_url($this->uri->segment(1) . '/demoStudent/'); ?>" data-toggle="tooltip" class="btn btn-sm <?php echo $this->uri->segment(3) == '' ? 'btn-success' : 'btn-outline-faraz'; ?> ">Ongoing</a>
                <a href="<?php echo base_url($this->uri->segment(1) . '/demoStudent/attended'); ?>" data-toggle="tooltip" class="btn btn-sm <?php echo $this->uri->segment(3) == 'attended' ? 'btn-success' : 'btn-outline-faraz'; ?> ">Attended</a>
                <a href="<?php echo base_url($this->uri->segment(1) . '/demoStudent/not-attended'); ?>" data-toggle="tooltip" class="btn btn-sm <?php echo $this->uri->segment(3) == 'not-attended' ? 'btn-success' : 'btn-outline-faraz'; ?> ">Not Attended</a>
              </div>
            </h5>
          </div>
          <div class="card-header">
            <label>
              Show
              <select name="limit_per_page" id="limit_per_page" class=" ">
                <option value="10" <?php echo $limit_per_page == '10' ? 'selected' : ''; ?>>10</option>
                <option value="25" <?php echo $limit_per_page == '25' ? 'selected' : ''; ?>>25</option>
                <option value="50" <?php echo $limit_per_page == '50' ? 'selected' : ''; ?>>50</option>
                <option value="100" <?php echo $limit_per_page == '100' ? 'selected' : ''; ?>>100</option>
              </select>
              entries
            </label>
          </div>
          <form name="actionForm" action="<?php echo base_url('Counsellor/Test/' . $this->uri->segment(3)); ?>" method="post" enctype="multipart/form-data" id="bigForm">
            <div class="card-body">
              <table id="myTable" class="table table-sm table-striped">
                <thead>
                  <tr>
                    <th><input type="checkbox" name="check_all" id="check_all" value="" /></th>
                    <th>S.No.</th>
                    <th>Action</th>
                    <th>Contact</th>
                    <th>Class</th>
                    <th>Status</th>
                    <th>Comment</th>
                    <th>Followup</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if (isset($_GET['key'])) {
                    $key = $_GET['key'];
                    $wd = '(name like"%' . $key . '%" or email like "%' . $key . '%" or mobile like "%' . $key . '%")';
                  } else {
                    $wd['demo'] = 1;
                    if ($demo_status == 'attended' || $demo_status == 'not-attended') {
                      $wd['demo_attendence'] = $demo_status;
                    } else {
                      $wd = '((demo ="1") AND (demo_attendence = "ongoing" or demo_attendence = "reschedule"))';
                    }
                  }
                  $tbl = 'tbl_users';
                  $oc = 'demo_time';
                  $ov = 'ASC';
                  $page = is_numeric($page_number) ? ($page_number - 1) : 0;

                  // if (isset($_SESSION['ls']['asigned'])) {
                  //   $count = $this->mm->getCount3($ids, $wd, $tbl);
                  //   $sl = $this->mm->getAllAsignLeadBylo($limit_per_page, $page * $limit_per_page, $ids, $wd, $tbl, $oc, $ov);
                  // } else {
                  $count = $this->mm->getCount($wd, $tbl);
                  $sl = $this->mm->getAllData9PerPageByO($limit_per_page, $page * $limit_per_page, $wd, $tbl, $oc, $ov);
                  //}

                  $pn =  $page_number;
                  $start = ((($pn - 1) * $limit_per_page) + 1);
                  $tp = intval(($count / $limit_per_page));
                  if ($pn > $tp) {
                    $end = $count;
                  } else {
                    $end = $start + ($limit_per_page - 1);
                  }
                  $i = $start;
                  foreach ($sl as $row) {
                    $bd = $this->mm->getDataById($row->branchid, 'tbl_branch');
                    $cd = $this->mm->getDataById($row->classid, 'tbl_classes');
                    $cb = $this->mm->getDataById($row->classbranchid, 'tbl_classbranch');
                    $btc = $this->mm->getDataById($row->batchid, 'tbl_batches');
                  ?>
                    <tr id="row<?php echo $row->id; ?>">
                      <td><input type="checkbox" name="selected_id[]" class="checkbox" value="<?php echo $row->id; ?>" /></td>
                      <td>
                        <?php echo $i;
                        $i++; ?>
                        <?php if ($row->called == 1) { ?>
                          <span class="permCalled" title="Called" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="phone-outgoing"></i></span>
                        <?php } ?>
                        <span style="display:none;" class="tempCalled" title="Called" data-toggle="tooltip"><i style="color:green;" class="align-middle" data-feather="phone-outgoing"></i></span>
                        <?php if ($row->wapp == 1) { ?>
                          <a class="permWapp" href="https://api.whatsapp.com/send?phone=<?php echo $row->mobile; ?>" target="_blank"><span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span></a>
                        <?php } ?>
                        <a style="display:none;" class="tempWapp" href="https://api.whatsapp.com/send?phone=<?php echo $row->mobile; ?>" target="_blank"><span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span></a>
                      </td>
                      <td>
                        <a target="_blank" href="<?php echo base_url('Counsellor/User/' . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-nazia btn-sm " title="Go to profile"><i class="align-middle" data-feather="user"></i></a>
                        <a class="btn btn-outline-warning btn-sm" href="https://api.whatsapp.com/send?phone=<?php echo $row->mobile; ?>&text=Hello" target="_blank">
                          <span title="Whatsapp" data-toggle="tooltip"><i style="color:green;" class="align-middle fab fa-fw fa-whatsapp"></i></span>
                        </a>
                        <br>
                        <a class="btn btn-outline-warning btn-sm" href="tel:<?php echo $row->mobile; ?>" target="_blank">
                          <span title="make a call`" data-toggle="tooltip"><i class="fa fa-phone" aria-hidden="true"></i></span>
                        </a>
                        <div class="btn-group btn-group-sm">
                          <button class="btn btn-outline-faraz btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="align-middle" data-feather="arrow-down"></i>
                          </button>
                          <div class="dropdown-menu dropdown-menu-left">
                            <?php if ($row->called == 0) { ?>
                              <a class="dropdown-item markCallSingle" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','called','1')" href="javascript:void()"><i class="align-middle" data-feather="phone-off"></i>&nbsp;Mark as called</a>
                            <?php } else if ($row->called == 1) { ?>
                              <a class="dropdown-item markNotCallSingle" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','called','0')" href="javascript:void()"><i class="align-middle" data-feather="phone-outgoing"></i>&nbsp;Unmark from called</a>
                            <?php } ?>
                            <a style="display:none;" class="dropdown-item markCallSingleTemp" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','called','1')" href="javascript:void()"><i class="align-middle" data-feather="phone-off"></i>&nbsp;Mark as called</a>
                            <a style="display:none;" class="dropdown-item markNotCallSingleTemp" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','called','0')" href="javascript:void()"><i class="align-middle" data-feather="phone-outgoing"></i>&nbsp;Unmark from called</a>

                            <?php if ($row->wapp == 0) { ?>
                              <a class="dropdown-item markWappSingle" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','wapp','1')" href="javascript:void()"><i class="align-middle fab fa-fw fa-whatsapp"></i>&nbsp;Mark as Whatsapp</a>
                            <?php } else if ($row->wapp == 1) { ?>
                              <a class="dropdown-item markNotWappSingle" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','wapp','0')" href="javascript:void()"><i class="align-middle fab fa-fw fa-whatsapp-square"></i>&nbsp;Unmark from Whatsapp</a>
                            <?php } ?>
                            <a style="display:none;" class="dropdown-item markWappSingleTemp" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','wapp','1')" href="javascript:void()"><i class="align-middle fab fa-fw fa-whatsapp"></i>&nbsp;Mark as Whatsapp</a>
                            <a style="display:none;" class="dropdown-item markNotWappSingleTemp" onclick="ajaxMarkAsCall('<?php echo $row->id; ?>','wapp','0')" href="javascript:void()"><i class="align-middle fab fa-fw fa-whatsapp-square"></i>&nbsp;Unmark from Whatsapp</a>

                            <a onclick="demoModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#bookdemomodel" class="dropdown-item"><i class="align-middle" data-feather="user"></i> Reschedule Demo </a>
                            <a onclick="changeStatusModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#changeStatusModel" class="dropdown-item"><i class="align-middle" data-feather="user"></i> Change Status </a>

                            <div class="dropdown-divider"></div>
                            <span>
                              &nbsp;
                              &nbsp;
                              <span data-toggle="tooltip" title="Add Comment">
                                <a onclick="commentModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#commentModel" class="dropdown-ite btn btn-sm btn-outline-nazia" title="Add Comment"><i class="align-middle" data-feather="message-circle"></i></a></span>&nbsp;
                              <span data-toggle="tooltip" title="Add Follow-up">
                                <a onclick="followupModelFunc('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#followUpModel" class="dropdown-ite btn btn-sm btn-outline-nazia" title="Add Folow-up"><i class="align-middle" data-feather="trending-up"></i></a></span>
                            </span>
                          </div>
                        </div>
                      </td>
                      <td>
                        Name : <?php echo $row->name; ?></b><br>
                        Email : <b><?php echo $row->email; ?></b><br>
                        Mobile : <b><?php echo $row->mobile; ?></b><br>
                      </td>
                      <td>
                        <b><?php echo $cd->name; ?></b> ( <?php echo $cb->class_branch; ?> )
                        <?php
                        if ($demo_status == '') {
                          $date1 = date('Y-m-d H:i:s');
                          $date2 = $row->demo_time;
                          if ($date1 > $date2) {
                            $clr = "red";
                          } else {
                            $clr = "green";
                          }
                        ?>
                          <h5>
                            <span style="color: <?php echo $clr; ?>;">
                              <?php echo dateDifference($date1, $date2); ?>
                            </span>
                          </h5>
                        <?php } ?>
                        Date : <b><?php echo getFormattedDate($row->demo_time, 'd M Y'); ?></b><br>
                        Time : <b><?php echo getFormattedDate($row->demo_time, 'h:i A'); ?></b><br>
                      </td>
                      <td>
                        <?php echo $row->demo_attendence; ?>
                      </td>
                      <td id="commenttd<?php echo $row->id; ?>">
                        <?php
                        $wcmnt = array('std_id' => $row->id);
                        $oc = 'id';
                        $ov = 'DESC';
                        $lc = $this->mm->getAllData10($wcmnt, 'tbl_comment');
                        if ($lc != false) {
                          $usrid = $lc->userid;
                          $cnsl = $this->mm->getDataById($usrid, 'tbl_admin');
                        ?>
                          <small>
                            <b class="text-danger"><?php echo $cnsl->name; ?></b>
                          </small>
                          <br>
                          <small><?php echo date('d M , Y - h:i A', strtotime($lc->created_on)); ?></small>
                          <br>
                          <p style="width:200px"><?php echo $lc->comment; ?></p>
                          <a onclick="viewAllCommentsList('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#commentListModel" class="" title="Comments">View All</a>
                        <?php } ?>
                      </td>
                      <td id="followuptd<?php echo $row->id; ?>">
                        <?php
                        $wcmnt = array('std_id' => $row->id);
                        $oc = 'id';
                        $ov = 'DESC';
                        $lr = $this->mm->getAllData10($wcmnt, 'tbl_followup');
                        if ($lr != false) {
                          $usrid = $lr->userid;
                          $cnsl = $this->mm->getDataById($usrid, 'tbl_admin');
                        ?>
                          <small>
                            <b class="text-danger"><?php echo $cnsl->name; ?></b>
                          </small>
                          <br>
                          <small style="color:#000" data-toggle="tooltip" title="created on : <?php echo date('d M , Y - h:i A', strtotime($lr->created_on)); ?>"><?php echo date('d M , Y - h:i A', strtotime($lr->created_on)); ?></small>
                          <br>
                          <small style="color:#000" data-toggle="tooltip" title="Next Follow UP Date : <?php echo date('d M , Y', strtotime($lr->followup_date)); ?>"><?php echo date('d M , Y', strtotime($lr->followup_date)); ?></small>
                          <br>
                          <small style="color:#5e09e6" data-toggle="tooltip" title="Type : <?php echo $lr->type; ?>"><?php echo $lr->type; ?></small>&nbsp;|&nbsp;<small style="color:#04b361" data-toggle="tooltip" title="Status : <?php echo $lr->f_status; ?>"><?php echo $lr->f_status; ?></small><br>
                          <p style="width:200px"><?php echo $lr->description; ?></p>
                          <a onclick="viewAllFollowUp('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#followupListModel" class="" title="Comments">View All</a>
                        <?php } ?>
                      </td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
            <div class="card-body">
              <div style="float:left;" class="mb-3">
                <?php echo 'Showing ' . $start . ' to ' . $end . ' of ' . $count . ' entries'; ?>
              </div>
              <div style="float:right;" class="mb-3">
                <?php
                if ($page_number == '') {
                  $segment4 = 1;
                } else {
                  $segment4 = $page_number;
                }
                $count;
                $tp = ceil($count / $limit_per_page);
                $b1 = $segment4 - 2;
                $ppage = $b1 - 1;
                $b2 = $segment4 - 1;
                $b3 = $segment4;
                $b4 = $segment4 + 1;
                $b5 = $segment4 + 2;
                $npage = $b5 + 1;
                ?>
                <ul class="pagination pagination-md">
                  <?php if ($ppage > 0) { ?>
                    <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $ppage; ?>)"><i class="fas fa-angle-left"></i></a></li>
                  <?php } ?>

                  <?php if ($b1 > 0) { ?>
                    <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b1; ?>)"><?php echo $b1; ?></a></li>
                  <?php } ?>
                  <?php if ($b2 > 0) { ?>
                    <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b2; ?>)"><?php echo $b2; ?></a></li>
                  <?php } ?>
                  <?php if ($b3 > 0) { ?>
                    <li class="page-item active"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b3; ?>)"><?php echo $b3; ?></a></li>
                  <?php } ?>
                  <?php if ($b4 <= $tp) { ?>
                    <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b4; ?>)"><?php echo $b4; ?></a></li>
                  <?php } ?>
                  <?php if ($b5 <= $tp) { ?>
                    <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $b5; ?>)"><?php echo $b5; ?></a></li>
                  <?php } ?>
                  <?php if ($npage <= $tp) { ?>
                    <li class="page-item"><a class="page-link loaderClass" href="javascript:void()" onclick="myfunction(<?php echo $npage; ?>)"><i class="fas fa-angle-right"></i></a></li>
                  <?php } ?>
                  <select name="c_pagenum" id="c_pagenum" onchange="myfunction(this.value)">
                    <?php for ($i = 1; $i <= $tp; $i++) { ?>
                      <option value="<?php echo $i; ?>" <?php echo $i == $page_number ? 'selected' : ''; ?>><?php echo $i; ?></option>
                    <?php } ?>
                  </select>
                </ul>
              </div>
            </div>
            <div class="card-body">
              <div style="display:none;float:left;" class="mb-3" id="submitBtn">
                <a onclick="ajaxBulkUpdate('called','1')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Mark as called" value="markcall"><i class="align-middle" data-feather="phone"></i></a>

                <a onclick="ajaxBulkUpdate('called','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Mark as not called" value="marknotcall"><i class="align-middle" data-feather="phone-off"></i></a>

                <a onclick="ajaxBulkUpdate('wapp','1')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Mark as whatsapp" value="wapp"><i class="align-middle fab fa-fw fa-whatsapp"></i></a>

                <a onclick="ajaxBulkUpdate('wapp','0')" href="javascript:void()" data-toggle="tooltip" class="btn btn-sm btn-outline-faraz" title="Remove from Whatsapp" value="uwapp"><i class="align-middle fab fa-fw fa-whatsapp-square"></i></a>

                <span title="Add Comment" data-toggle="tooltip"><a href="javascript:void()" data-toggle="modal" data-target="#commentModel2" class="dropdown-ite btn btn-sm btn-outline-nazia"><i class="align-middle" data-feather="message-circle"></i></a></span>
                <span title="Add Follow-up" data-toggle="tooltip"><a href="javascript:void()" data-toggle="modal" data-target="#followUpModel2" class="dropdown-ite btn btn-sm btn-outline-nazia" title="Add Comment"><i class="align-middle" data-feather="trending-up"></i></a></span>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
<!-- BEGIN  modal -->
<?php
$this->load->view('common/addcommentmodel');
$this->load->view('common/addfollowupmodel');
$this->load->view('common/addbulkcommentmodel');
$this->load->view('common/addbulkfollowup');
$this->load->view('common/viewfollowupmodel');
$this->load->view('common/viewcommentsmodel');
$this->load->view('common/bookademo');
$this->load->view('common/changestatus');
?>
<!-- END  modal -->
<script>
  function viewAllFollowUp(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/viewAllFollowUp",
        method: "POST",
        data: {
          std_id: id
        },
        success: function(data) {
          //alert(data);
          $('#allfollowupmodelid').html(data);
        }
      });
    }
  }

  function viewAllCommentsList(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/viewAllCommentsList",
        method: "POST",
        data: {
          std_id: id
        },
        success: function(data) {
          //alert(data);
          $('#allcommentsmodelid').html(data);
        }
      });
    }
  }

  function ajaxUnAsignLeads(clr_id, role, email_to) {
    $("#uns" + clr_id).text("Process....");
    var users_arr = [];
    $(".checkbox:checked").each(function() {
      var userid = $(this).val();
      //$('#showImgPath').text(userid);
      users_arr.push(userid);
    });
    $.ajax({
      url: '<?= base_url() ?>/Counsellor/ajaxUnAsignLeads',
      type: 'post',
      data: {
        ids: users_arr,
        clr_id: clr_id,
        role: role,
        email_to: email_to
      },
      success: function(response) {
        //$("#uns" + clr_id).attr("class", "btn btn-success");
        location.reload(true);
      }
    });
  }

  function moveToBritannica() {
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      var tbl = 'tbl_users';
      var users_arr = [];
      $(".checkbox:checked").each(function() {
        var userid = $(this).val();
        //$('#showImgPath').text(userid);
        users_arr.push(userid);
      });
      //alert(users_arr);
      $.ajax({
        url: '<?= base_url() ?>/test_api/moveToBritannica',
        type: 'post',
        data: {
          ids: users_arr
        },
        success: function(data) {
          ajaxBulkUpdate2(users_arr, 'lead_type', 'trash');
        }
      });
    }
  }

  function ajaxBulkUpdate2(users_arr, col, val) {
    //alert(users_arr + ' , ' + col + ' , ' + val);
    var deleteConfirm = true;
    if (deleteConfirm == true) {
      var tbl = 'tbl_users';
      $.ajax({
        url: '<?= base_url() ?>/Counsellor/ajaxBulkUpdate',
        type: 'post',
        data: {
          ids: users_arr,
          val: val,
          col: col,
          tbl: tbl
        },
        success: function(response) {
          location.reload(true);
        }
      });
    }
  }

  function showFormBtnDiv() {
    var name = $('#name').val();
    var father = $('#father').val();
    var email = $('#email').val();
    var mobile = $('#mobile').val();
    if (name != '' || father != '' || email != '' || mobile != '') {
      $('#formBtnDiv').show();
    } else {
      $('#formBtnDiv').hide();
    }
  }

  function showformtd(id, col) {
    $('#' + col + 'td' + id).hide();
    $('#' + col + 'formtd' + id).show();
  }

  function showtd(id, col) {
    $('#' + col + 'td' + id).show();
    $('#' + col + 'formtd' + id).hide();
  }

  function updateField(id, col) {
    //$("#loaderIcon").show();
    var id = id;
    var val = $('#' + col + 'f' + id).val();
    var tbl = 'tbl_users';
    if (val != '' || col == 'c_code') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/updateField",
        method: "POST",
        data: {
          id: id,
          col: col,
          val: val,
          tbl: tbl
        },
        success: function(data) {
          $('#' + col + 'td' + id).text(val);
          $('#' + col + 'td' + id).show();
          $('#' + col + 'formtd' + id).hide();
          //location.reload(true);
        }
      });
    }
  }

  function showcrsformtd(id) {
    $('#crstd' + id).hide();
    $('#crsformtd' + id).show();
  }

  function showcrstd(id) {
    $('#crstd' + id).show();
    $('#crsformtd' + id).hide();
  }

  function updateCourse(id) {
    //$("#loaderIcon").show();
    var id = id;
    var course = $('#crsf' + id).val();
    if (course != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Counsellor/updateCourse",
        method: "POST",
        data: {
          id: id,
          course: course
        },
        success: function(data) {
          $('#crstd' + id).text(course);
          $('#crstd' + id).show();
          $('#crsformtd' + id).hide();
          //location.reload(true);
        }
      });
    }
  }

  function flagModelFunc(id) {
    //alert(id);
    $('#addflagId').val(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Common/flagList",
        method: "POST",
        data: {
          std_id: id
        },
        success: function(data) {
          //alert(data);
          $('#flaglist').html(data);
        }
      });
    }
  }

  function followupModelFunc(id) {
    $('#followupId').val(id);
  }

  function commentModelFunc(id) {
    $('#commentId').val(id);
  }

  function reminderModelFunc(id) {
    $('#reminderId').val(id);
  }

  function demoModelFunc(id) {
    $('#demoId').val(id);
  }

  function changeStatusModelFunc(id) {
    $('#changestatusId').val(id);
  }
  var moveToModelId;

  function moveModelFunc(id) {
    moveToModelId = id;
  }

  function ajaxMoveLead(col, val) {
    //alert(id+' '+val);
    var tbl = 'tbl_users';
    var id = moveToModelId;
    //alert(id+' '+col+' '+val);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Counsellor/ajaxUpdate",
        method: "POST",
        data: {
          id: id,
          val: val,
          tbl: tbl,
          col: col
        },
        success: function(data) {
          location.reload(true);
        }
      });
    }
  }

  function myNewF() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("myInput");
    filter = input.value.toUpperCase();
    table = document.getElementById("myTable");
    tr = table.getElementsByTagName("tr");
    for (i = 0; i < tr.length; i++) {
      td = tr[i].getElementsByTagName("td")[6];
      if (td) {
        txtValue = td.textContent || td.innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          tr[i].style.display = "";
        } else {
          tr[i].style.display = "none";
        }
      }
    }
  }

  function showLtypeBtnDiv() {
    $('#ltypeBtnDiv').toggle();
  }

  function showCnslrBtnDiv() {
    $('#CnslrBtnDiv').toggle();
    $('#frnchsBtnDiv').toggle();
  }

  function showCnslrBtnDiv2() {
    $('#CnslrBtnDiv2').toggle();
    $('#frnchsBtnDiv2').toggle();
  }

  function ajaxBulkUpdate(col, val) {
    if (val == 'trash') {
      var deleteConfirm = confirm("Are you sure?");
    } else {
      var deleteConfirm = true;
    }
    if (deleteConfirm == true) {
      var tbl = 'tbl_users';
      var users_arr = [];
      $(".checkbox:checked").each(function() {
        var userid = $(this).val();
        //$('#showImgPath').text(userid);
        users_arr.push(userid);
      });
      $.ajax({
        url: '<?= base_url() ?>/Counsellor/ajaxBulkUpdate',
        type: 'post',
        data: {
          ids: users_arr,
          val: val,
          col: col,
          tbl: tbl
        },
        success: function(response) {
          if (col == 'called' && val == 1) {
            $('tr.selectedRow span.tempCalled').fadeIn(500);
            $('tr.selectedRow span.permCalled').hide(500);
          } else if (col == 'called' && val == 0) {
            $('tr.selectedRow span.tempCalled').fadeOut(500);
            $('tr.selectedRow span.permCalled').fadeOut(500);
          } else if (col == 'wapp' && val == 1) {
            $('tr.selectedRow a.tempWapp').fadeIn(500);
            $('tr.selectedRow a.permWapp').hide(500);
          } else if (col == 'wapp' && val == 0) {
            $('tr.selectedRow a.tempWapp').fadeOut(500);
            $('tr.selectedRow a.permWapp').fadeOut(500);
          } else {
            location.reload(true);
          }
          //location.reload(true);
          //$('.selectedRow').fadeOut(1500);
        }
      });
    }
  }


  function ajaxAsignLeads2(clr_id) {
    var users_arr = [];
    $(".checkbox:checked").each(function() {
      var userid = $(this).val();
      //$('#showImgPath').text(userid);
      users_arr.push(userid);
    });
    $.ajax({
      url: '<?= base_url() ?>/Counsellor/ajaxAsignLeads',
      type: 'post',
      data: {
        ids: users_arr,
        clr_id: clr_id
      },
      success: function(response) {
        $("#" + clr_id).attr("class", "btn btn-success");
        //location.reload(true);
      }
    });
  }

  function ajaxAsignLeads(clr_id, role, email_to) {
    var users_arr = [];
    $(".checkbox:checked").each(function() {
      var userid = $(this).val();
      //$('#showImgPath').text(userid);
      users_arr.push(userid);
    });
    $.ajax({
      url: '<?= base_url() ?>/Counsellor/ajaxAsignLeads',
      type: 'post',
      data: {
        ids: users_arr,
        clr_id: clr_id,
        role: role,
        email_to: email_to
      },
      success: function(response) {
        $("#" + clr_id).attr("class", "btn btn-success");
        //location.reload(true);
      }
    });
  }

  function ajaxMarkAsCall(id, col, val) {
    //alert(id+' '+val);
    var tbl = 'tbl_users';
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Counsellor/ajaxUpdate",
        method: "POST",
        data: {
          id: id,
          val: val,
          tbl: tbl,
          col: col
        },
        success: function(data) {
          if (col == 'called' && val == 1) {
            $('tr#row' + id + ' span.tempCalled').fadeIn(500);
            $('tr#row' + id + ' span.permCalled').hide(500);
            $('tr#row' + id + ' a.markCallSingle').hide();
            $('tr#row' + id + ' a.markCallSingleTemp').hide();
            $('tr#row' + id + ' a.markNotCallSingleTemp').show();
          } else if (col == 'called' && val == 0) {
            $('tr#row' + id + ' span.tempCalled').fadeOut(500);
            $('tr#row' + id + ' span.permCalled').fadeOut(500);
            $('tr#row' + id + ' a.markNotCallSingle').hide();
            $('tr#row' + id + ' a.markNotCallSingleTemp').hide();
            $('tr#row' + id + ' a.markCallSingleTemp').show();
          } else if (col == 'wapp' && val == 1) {
            $('tr#row' + id + ' a.tempWapp').fadeIn(500);
            $('tr#row' + id + ' a.permWapp').hide(500);
            $('tr#row' + id + ' a.markWappSingle').hide();
            $('tr#row' + id + ' a.markWappSingleTemp').hide();
            $('tr#row' + id + ' a.markNotWappSingleTemp').show();
          } else if (col == 'wapp' && val == 0) {
            $('tr#row' + id + ' a.tempWapp').fadeOut(500);
            $('tr#row' + id + ' a.permWapp').fadeOut(500);
            $('tr#row' + id + ' a.markNotWappSingle').hide();
            $('tr#row' + id + ' a.markNotWappSingleTemp').hide();
            $('tr#row' + id + ' a.markWappSingleTemp').show();
          } else {
            location.reload(true);
          }
        }
      });
    }
  }

  function myfunction(id1) {
    if (id1 != '') {
      window.open('<?php echo base_url($this->uri->uri_string() . '/?pn='); ?>' + id1, '_SELF');
    }
  }

  function myfunction2(uri3) {
    //alert(uri3);
    //var limit_per_page = $('#limit_per_page').val();
    if (uri3 != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Counsellor/setPageNumber2",
        method: "POST",
        data: {
          uri3: uri3
        },
        success: function(data) {
          //location.reload(true);
          window.open('<?php echo base_url('Counsellor/StudentLeads/'); ?>' + uri3, '_SELF');
        }
      });
    }
  }
  $(document).ready(function() {
    $('#limit_per_page').change(function() {
      var limit_per_page = $('#limit_per_page').val();
      $('#loader').show();
      if (limit_per_page != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Counsellor/setNumber",
          method: "POST",
          data: {
            limit_per_page: limit_per_page
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
    $('#lead_oc').change(function() {
      var sv = $('#lead_oc').val();
      var sn = 'lead_oc';
      if (sv != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/setSession",
          method: "POST",
          data: {
            sn: sn,
            sv: sv,
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
    $('#lead_ov').change(function() {
      var sv = $('#lead_ov').val();
      var sn = 'lead_ov';
      if (sv != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/setSession",
          method: "POST",
          data: {
            sn: sn,
            sv: sv,
          },
          success: function(data) {
            location.reload(true);
          }
        });
      }
    });
  });

  function showLoad() {
    $('#filterBtn').html('Loading....');
  }
  $(document).ready(function() {
    $('#filterBtn').on('click', function() {
      var myForm = $("#filterForm");
      if (myForm) {
        $(this).prop('disabled', true);
        $(myForm).submit();
      }
    });
  });
  // $(document).ready(function () {   
  // 	$('#moveToBtnBF').on('click', function () {   
  // 		var myForm = $("#bigForm");   
  // 		if (myForm) {   
  // 			$(this).prop('disabled', true);   
  // 			$(myForm).submit();   
  // 		}   
  // 	});   
  // });
  $(document).ready(function() {
    $('#check_all').on('click', function() {
      if (this.checked) {
        $('.checkbox').each(function() {
          this.checked = true;
          $(this).closest('tr').addClass('selectedRow');
        });
      } else {
        $('.checkbox').each(function() {
          this.checked = false;
          $(this).closest('tr').removeClass('selectedRow');
        });
      }
    });
    $('.checkbox').on('click', function() {
      if ($('.checkbox:checked').length == $('.checkbox').length) {
        $('#check_all').prop('checked', true);
      } else {
        $('#check_all').prop('checked', false);
      }
    });
    $('.checkbox').on('click', function() {
      if ($('.checkbox:checked').length > 0) {
        $('#submitBtn').show();
      } else {
        $('#submitBtn').hide();
      }
    });
    $('#check_all').on('click', function() {
      if ($('.checkbox:checked').length > 0) {
        $('#submitBtn').show();
      } else {
        $('#submitBtn').hide();
      }
    });
    $('.checkbox').click(function() {
      if ($(this).is(':checked')) {
        $(this).closest('tr').addClass('selectedRow');
      } else {
        $(this).closest('tr').removeClass('selectedRow');
      }
    });
  });
  $(document).ready(function() {
    $('#import_csv').on('submit', function(event) {
      event.preventDefault();
      $.ajax({
        url: "<?php echo base_url(); ?>Counsellor/import",
        method: "POST",
        data: new FormData(this),
        contentType: false,
        cache: false,
        processData: false,
        beforeSend: function() {
          $('#import_csv_btn').html('Importing...');
        },
        success: function(data) {
          $('#import_csv')[0].reset();
          $('#import_csv_btn').attr('disabled', false);
          $('#import_csv_btn').html('Import Done');
          location.reload(true);
        }
      })
    });
  });

  function showCsvDiv() {
    $('.minus').show();
    $('.csvDiv').show();
    $('.manualDiv').hide();
    $('.plus').hide();
  }

  function showManualDiv() {
    $('.minus').hide();
    $('.csvDiv').hide();
    $('.manualDiv').show();
    $('.plus').show();
  }
</script>