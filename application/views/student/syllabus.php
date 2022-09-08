<?php
$bid = $_GET['b_id'];
$bd = $this->mm->getDataById($bid, 'tbl_booksdetails');
$class_id = $bd->class_id;
$std_id = $this->session->userdata('userid');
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
    <?php if ($this->session->flashdata('emsg')) { ?>
      <div class="alert alert-danger alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon">
          <i class="far fa-fw fa-bell"></i>
        </div>
        <div class="alert-message">
          <strong>
            <?php echo $this->session->flashdata('emsg'); ?>
          </strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php } ?>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#"><?php echo $bd->name; ?></a></li>
        <li class="breadcrumb-item active">Test <?php echo $_GET['test']; ?></li>
        <li class="breadcrumb-item active"><?php echo ucwords($_GET['m_type']); ?></li>
        <?php if ($_GET['sec']) { ?>
          <li class="breadcrumb-item active"><?php echo ucwords($_GET['sec']); ?></li>
        <?php } ?>
      </ol>
    </nav>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Question List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Class</th>
                  <th>Remark</th>
                  <th>Audio</th>
                  <th>File</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                $whr = $_GET;
                $st = $this->mm->getAllData7($whr, 'tbl_syllabus');
                foreach ($st as $row) {
                  $class = $this->mm->getDataById($row->class_id, 'tbl_classes');
                  $auds = $this->mm->getAllData7(['syl_id' => $row->id], 'tbl_audios');
                  $docs = $this->mm->getAllData7(['syl_id' => $row->id], 'tbl_docs');
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $class->name; ?></td>
                    <td>
                      <button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
                        view
                      </button>
                      <div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Description</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body m-3">
                              <p class="mb-0"><?php echo $row->question; ?></p>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </td>
                    <td>
                      <?php if ($auds == FALSE) { ?>
                        No Audio Exist
                      <?php } else { ?>
                        <?php foreach ($auds as $aud) { ?>
                          <span id="tbl_audios<?php echo $aud->id ?>">
                            <audio controls>
                              <source src="<?php echo base_url($aud->filepath); ?>" type="audio/mp3">
                              <source src="<?php echo base_url($aud->filepath); ?>" type="audio/mp3">
                              Your browser does not support the audio element.
                            </audio>
                          </span>
                        <?php } ?>
                      <?php } ?>
                    </td>
                    <td>
                      <?php if ($docs == FALSE) { ?>
                        <p>No File exist</p>
                      <?php } else { ?>
                        <?php foreach ($docs as $doc) { ?>
                          <span id="tbl_docs<?php echo $doc->id ?>">
                            <a href="<?php echo base_url($doc->filepath); ?>" target="_blank">View</a> | <a href="<?php echo base_url($doc->filepath); ?>" download>Download</a>
                          </span>
                          <br>
                        <?php } ?>
                      <?php } ?>
                    </td>
                    <td>
                      <?php
                      $whr = ['std_id' => $std_id, 'question_id' => $row->id];
                      $chkansexs = $this->mm->getCount($whr, 'tbl_student_answers');
                      if ($chkansexs == 0) {
                      ?>
                        <a onclick="submitAnswerModel('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#sizedModalMd" class="btn btn-sm btn-outline-nazia" title="Submit Answer">Submit Answer</a>
                      <?php } else { ?>
                        <!-- <a onclick="viewAllFollowUp('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#followupListModel" class="btn btn-sm btn-outline-success" title="View Answer">View Answer</a> -->
                        <a onclick="submitAnswerModel('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#sizedModalMd" class="btn btn-sm btn-outline-nazia" title="Submit Answer">Submit Answer</a>
                      <?php } ?>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Answer List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic2" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Date</th>
                  <th>Answer</th>
                  <th>Audio</th>
                  <th>File</th>
                  <th>Check Status</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                $whr = ['std_id' => $std_id, 'question_id' => $row->id];
                //$chkansexs = $this->mm->getAllData7($whr, 'tbl_student_answers');
                $chkansexs = $this->mm->getDataByOW('id', 'DESC', $whr, 'tbl_student_answers');
                foreach ($chkansexs as $row) {
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo getFormattedDate($row->created_on, 'd M , Y - h:i A'); ?></td>
                    <td>
                      <button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
                        view
                      </button>
                      <div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Description</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body m-3">
                              <p class="mb-0"><?php echo $row->answer; ?></p>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </td>
                    <td>
                      <?php if ($row->aud_path == FALSE) { ?>
                        <p>No File exist</p>
                      <?php } else { ?>
                        <span id="tbl_audios<?php echo $row->id ?>">
                          <audio controls>
                            <source src="<?php echo base_url($row->aud_path); ?>" type="audio/mp3">
                            <source src="<?php echo base_url($row->aud_path); ?>" type="audio/mp3">
                            Your browser does not support the audio element.
                          </audio>
                        </span>
                      <?php } ?>
                    </td>
                    <td>
                      <?php if ($row->file_path == FALSE) { ?>
                        <p>No File exist</p>
                      <?php } else { ?>
                        <span id="tbl_docs<?php echo $row->id ?>">
                          <a href="<?php echo base_url($row->file_path); ?>" target="_blank">View</a> | <a href="<?php echo base_url($row->file_path); ?>" download>Download</a>
                        </span>
                        <br>
                      <?php } ?>
                    </td>
                    <td>
                      <?php
                      if ($row->check_status == 0) {
                      ?>
                        <span class="badge badge-info">Not Check</span>
                      <?php } else { ?>
                        <span class="badge badge-success">Checked</span><br><br>
                        <a onclick="viewAnswerRemark('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#remarkModel" class="btn btn-sm btn-outline-faraz" title="View Remark">View Remark</a>
                      <?php } ?>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<div class="modal fade" id="sizedModalMd" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Submit Answer</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="row">
                <div class="col-md-12">
                  <div class="card-body">
                    <form action="<?php echo base_url('Student/submitAnswer/'); ?>" method="post" enctype="multipart/form-data">
                      <input type="hidden" id="b_id" name="b_id" value="<?php echo $_GET['b_id']; ?>">
                      <input type="hidden" id="test" name="test" value="<?php echo $_GET['test']; ?>">
                      <input type="hidden" id="m_type" name="m_type" value="<?php echo $_GET['m_type']; ?>">
                      <input type="hidden" id="sec" name="sec" value="<?php echo $_GET['sec']; ?>">
                      <input type="hidden" id="question_id" name="id" value="<?php echo $row->id; ?>">
                      <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string() . '/?b_id=' . $_GET['b_id'] . '&test=' . $_GET['test'] . '&m_type=' . $_GET['m_type'] . '&sec=' . $_GET['sec']; ?>">
                      <div class="row">
                        <div class="form-group col-md-12 col-sm-12">
                          <label class="form-label sr-only" for="comment">comment </label>
                          <textarea rows="6" class="form-control mb-2 mr-sm-2" id="answer" name="answer" placeholder="Write Your Answer" required></textarea>
                        </div>
                        <div class="form-group col-md-3">
                          <label class="form-label" for="files1">Upload Audio</label>
                          <input type="file" onChange="validateAdio(this.value)" class="form-control mb-2 mr-sm-2 files1" id="files1" name="files1" multiple>
                          <span id="audSizeError" style="color:#000;font-weight:700"></span><span id="audExtError" style="color:#000;font-weight:700"></span>
                        </div>
                        <div class="form-group col-md-4">
                          <label class="form-label" for="files2">Upload File</label>
                          <input type="file" onChange="validateBanner(this.value)" class="form-control mb-2 mr-sm-2 files2" id="files2" name="files2">
                          <span id="bannerSizeError" style="color:#000;font-weight:700"></span><span id="bannerExtError" style="color:#000;font-weight:700"></span>
                        </div>
                        <div class="row">
                          <div class="form-group col-md-4">
                            <button type="submit" class="btn btn-primary mb-2">Submit</button>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="remarkModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Remark</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body m-3">
        <div class="row">
          <div class="col-md-12">
            <div id="allfollowupmodelid">
              <center>
                <div class="spinner-border spinner-border-s text-success mr-2" role="status">
                  <span class="sr-only">Loading...</span>
                </div>
              </center>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<script>
  function viewAnswerRemark(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Student/viewAnswerRemark",
        method: "POST",
        data: {
          q_id: id
        },
        success: function(data) {
          //alert(data);
          $('#allfollowupmodelid').html(data);
        }
      });
    }
  }

  function viewAllFollowUp(id) {
    //alert(id);
    if (id != '') {
      $.ajax({
        url: "<?php echo base_url(); ?>Student/viewAllFollowUp",
        method: "POST",
        data: {
          q_id: id
        },
        success: function(data) {
          //alert(data);
          $('#allfollowupmodelid').html(data);
        }
      });
    }
  }
  CKEDITOR.replace('answer');

  function submitAnswerModel(id) {
    $('#question_id').val(id);
  }


  $(".select2").select2({
    placeholder: "Select Value"
  });

  function validateAdio(file) {
    var ext = file.split(".");
    ext = ext[ext.length - 1].toLowerCase();
    var arrayExtensions = ["mp3", "ogg", "flac", "wav"];

    if (arrayExtensions.lastIndexOf(ext) == -1) {
      //alert("Wrong extension type.");
      $("#audExtError").html("<p style='color:#FF0000'>Wrong extension type. Only mp3 , ogg, flac and wav allowed.</p>");
      $("#files1").val("");
    } else {
      $("#audExtError").html("");
    }
  }

  function validateBanner(file) {
    var ext = file.split(".");
    ext = ext[ext.length - 1].toLowerCase();
    var arrayExtensions = ["jpg", "jpeg", "png", "pdf", "mp3"];

    if (arrayExtensions.lastIndexOf(ext) == -1) {
      //alert("Wrong extension type.");
      $("#bannerExtError").html("<p style='color:#FF0000'>Wrong extension type. Only jpg , jpeg, pdf and png allowed.</p>");
      $("#files2").val("");
    } else {
      $("#bannerExtError").html("");
    }
  }
</script>