<?php
// $bid = $_GET['b_id'];
// $bd = $this->mm->getDataById($bid, 'tbl_booksdetails');
// $class_id = $bd->class_id;
// $std_id = $this->session->userdata('userid');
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
    <!-- <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#"><?php echo $bd->name; ?></a></li>
        <li class="breadcrumb-item active">Test <?php echo $_GET['test']; ?></li>
        <li class="breadcrumb-item active"><?php echo ucwords($_GET['m_type']); ?></li>
        <?php if ($_GET['sec']) { ?>
          <li class="breadcrumb-item active"><?php echo ucwords($_GET['sec']); ?></li>
        <?php } ?>
      </ol>
    </nav> -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Answer List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Student</th>
                  <th>Class</th>
                  <th>Other</th>
                  <th>Answer</th>
                  <th>Audio</th>
                  <th>File</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                $whr = ['check_status' => 0];
                $st = $this->mm->getAllData7($whr, 'tbl_student_answers');
                foreach ($st as $row) {
                  $std = $this->mm->getDataById($row->std_id, 'tbl_users');
                  $qd = $this->mm->getDataById($row->question_id, 'tbl_syllabus');
                  $book = $this->mm->getDataById($qd->b_id, 'tbl_booksdetails');
                  $class = $this->mm->getDataById($qd->class_id, 'tbl_classes');
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $std->name; ?></td>
                    <td><?php echo $class->name; ?></td>
                    <td>
                      Class : <?php echo $class->name; ?><br>
                      Book : <?php echo $book->name; ?><br>
                      Test <?php echo $qd->test; ?> -> <?php echo $qd->m_type; ?> -> <?php echo $qd->sec; ?><br>
                    </td>
                    <td>
                      <button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" title="Click to view" data-target="#courseOverview<?php echo $row->id; ?>">
                        view
                      </button>
                      <div class="modal fade" id="courseOverview<?php echo $row->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Answer Remark</h5>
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
                      <?php if ($row->aud_path == '') { ?>
                        No Audio Exist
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
                      <?php if ($row->file_path == '') { ?>
                        <p>No File exist</p>
                      <?php } else { ?>
                        <span id="tbl_docs<?php echo $row->id ?>">
                          <a href="<?php echo base_url($row->file_path); ?>" target="_blank">View</a> | <a href="<?php echo base_url($row->file_path); ?>" download>Download</a>
                        </span>
                        <br>
                      <?php } ?>
                    </td>
                    <td>
                      <a onclick="submitAnswerModel('<?php echo $row->id; ?>')" href="javascript:void()" data-toggle="modal" data-target="#sizedModalMd" class="btn btn-sm btn-outline-umair" title="Submit Answer">Submit Remark</a>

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
        <h5 class="modal-title">Submit Remark</h5>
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
                    <form action="<?php echo base_url('Tutor/submitRemark/'); ?>" method="post" enctype="multipart/form-data">
                      <input type="hidden" id="question_id" name="ans_id" value="<?php echo $row->id; ?>">
                      <input type="hidden" name="retpath" value="<?php echo $this->uri->uri_string(); ?>">
                      <div class="row">
                        <div class="form-group col-md-12 col-sm-12">
                          <label class="form-label sr-only" for="remark">Remark </label>
                          <textarea rows="6" class="form-control mb-2 mr-sm-2" id="remark" name="remark" placeholder="Write Your remark" required></textarea>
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
<script>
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