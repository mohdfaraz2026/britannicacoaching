<?php
if ($test->section == 'reading') {
  $tp = 'Section';
} else if ($test->section == 'listening' || $test->section == 'speaking') {
  $tp = 'Part';
} else if ($test->section == 'writing') {
  $tp = 'Task';
}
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
        <li class="breadcrumb-item"><a href="<?php echo base_url($this->uri->segment(1)); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo base_url('ExamTest/programs'); ?>">Programs</a></li>
        <li class="breadcrumb-item active"><?php echo strtoupper($test->program); ?> (<?php echo strtoupper($test->program_branch); ?> - <?php echo strtoupper($test->section); ?>)</li>
        <li class="breadcrumb-item"><a href="<?php echo base_url('ExamTest/tests/' . $test->program . '/' . $test->program_branch . '/' . $test->section); ?>">Tests <?php echo $test->test_no; ?></a></li>
        <li class="breadcrumb-item"><a href="<?php echo base_url('ExamTest/test_description/' . $test->id); ?>"><?php echo $tp . 's'; ?> <?php echo $td->sec_no; ?></a></li>
        <li class="breadcrumb-item active" aria-current="page">Add Question Group</li>
      </ol>
    </nav>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
              <?php
              echo $this->uri->segment(4) == 'update' ? 'Update' : 'Create New';
              ?> Question Group</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(4) == 'update' ? 'ExamTest/updateQuesGroup/' : 'ExamTest/addQuesGroup/'); ?>" method="post" enctype="multipart/form-data">
                  <input type="hidden" name="sec_id" value="<?php echo $this->uri->segment(3); ?>">
                  <?php if ($this->uri->segment(4) == 'update') { ?>
                    <input type="hidden" name="id" id="rowid" value="<?php echo $this->uri->segment(5); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-12 col-sm-12 ">
                      <label class="form-label" for="question_description">Questions Instruction</label>
                      <textarea name="question_description" placeholder="Enter Remark" class="form-control" id="question_description" required rows="3" required><?php echo $this->uri->segment(4) == 'update' ? $rec->question_description : ''; ?></textarea>
                    </div>
                    <?php if ($test->section == 'writing' || $test->section == 'speaking') { ?>
                      <input type="hidden" name="ques_type" value="<?php echo $test->section; ?>">
                    <?php } else { ?>
                      <div class="form-group col-md-2 col-sm-12">
                        <label class="form-label" for="ques_type">Question Type</label>
                        <select name="ques_type" placeholder="Enter Test No" class="form-control select2" type="number" id="ques_type" required>
                          <option value="">Select...</option>
                          <option value="Objective" <?php echo $rec->ques_type == 'Objective' ? 'Selected' : ''; ?>>Objective</option>
                          <option value="fill-in-the-blank" <?php echo $rec->ques_type == 'fill-in-the-blank' ? 'Selected' : ''; ?>>fill-in-the-blank</option>
                        </select>
                      </div>
                    <?php } ?>
                    <div class="form-group col-md-12 col-sm-12">
                      <button type="submit" class="btn btn-primary mb-2">
                        <?php echo $this->uri->segment(4) == 'update' ? 'Update' : 'Save'; ?>
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Question Group List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Question Type</th>
                  <th>Description</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $i = 1;
                foreach ($rows as $row) {
                ?>
                  <tr id="row<?php echo $row->id; ?>">
                    <td><?php echo $i;
                        $i++; ?></td>
                    <td><?php echo $row->ques_type; ?></td>
                    <td><?php echo $row->question_description; ?></td>
                    <td>
                      <?php if ($test->section != 'writing' && $test->section != 'speaking') { ?>
                        <a href="<?php echo base_url("ExamTest/questions/" . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-faraz btn-sm" title="Add Question"><i class="align-middle" data-feather="plus"></i></a>
                      <?php } ?>
                      <a onclick="deleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("ExamTest/questions_group/" . $this->uri->segment(3) . "/update/" . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
<script>
  CKEDITOR.replace("question_description");

  $(".select2").select2({
    placeholder: "Select Value"
  });

  function deleteFile(id, path, tbl) {
    var deleteConfirm = confirm("Are you sure ?");
    if (deleteConfirm == true) {
      if (id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/deleteFile",
          method: "POST",
          data: {
            id: id,
            path: path,
            tbl: tbl,
          },
          success: function(data) {
            $('#' + tbl + id).remove();
          }
        });
      }
    }
  }

  function deleteAjax(id) {
    var tbl = 'tbl_test_question_description';
    var deleteConfirm = confirm("Are you sure ?");
    if (deleteConfirm == true) {
      if (id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/deleteAjax",
          method: "POST",
          data: {
            id: id,
            tbl: tbl
          },
          success: function(data) {
            $('#row' + id).remove();
          }
        });
      }
    }
  }
</script>