<?php
if ($test->section == 'reading') {
  $tp = 'Section';
} else if ($test->section == 'listening') {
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
        <li class="breadcrumb-item"><a href="<?php echo base_url('ExamTest/test_description/' . $test->id); ?>"><?php echo $tp; ?> <?php echo $sec->sec_no; ?></a></li>
        <li class="breadcrumb-item"><a href="<?php echo base_url('ExamTest/questions_group/' . $sec->id); ?>">Question Group</a></li>
        <li class="breadcrumb-item active" aria-current="page">Add Question</li>
      </ol>
    </nav>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title">
              <?php
              echo $this->uri->segment(4) == 'update' ? 'Update' : 'Add New';
              ?> Question</h5>
          </div>
          <div class="row">
            <div class="col-md-12">
              <div class="card-body">
                <form action="<?php echo base_url($this->uri->segment(4) == 'update' ? 'ExamTest/updateQues/' : 'ExamTest/addQues/'); ?>" method="post" enctype="multipart/form-data">
                  <input type="hidden" name="question_group_id" value="<?php echo $this->uri->segment(3); ?>">
                  <input type="hidden" name="ques_type" value="<?php echo $qgd->ques_type; ?>">
                  <input type="hidden" name="test_id" value="<?php echo $test->id; ?>">
                  <?php if ($this->uri->segment(4) == 'update') { ?>
                    <input type="hidden" name="id" id="rowid" value="<?php echo $this->uri->segment(5); ?>">
                  <?php } ?>
                  <div class="row">
                    <div class="form-group col-md-12 col-sm-12 ">
                      <label class="form-label" for="question">Question</label>
                      <textarea name="question" placeholder="Enter Question" class="form-control" id="question" required rows="3" required><?php echo $this->uri->segment(4) == 'update' ? $rec->question : ''; ?></textarea>
                    </div>
                  </div>
                  <?php if ($this->uri->segment(4) != 'update') { ?>
                    <?php if ($qgd->ques_type == 'Objective') { ?>
                      <div class="field_wrapper2">
                        <div class="row">
                          <div class="form-group col-md-10 col-sm-12">
                            <div class="input-group">
                              <input name="answer[]" type="text" class="form-control" placeholder="Enter Answer Option" required>
                              <div class="input-group-prepend">
                                <div class="input-group-text">
                                  <select name="answer_status[]" class="form-control">
                                    <option value="0">False</option>
                                    <option value="1">True</option>
                                  </select>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="form-group col-md-2 col-sm-12">

                          </div>
                        </div>
                        <div class="row">
                          <div class="form-group col-md-10 col-sm-12">
                            <div class="input-group">
                              <input name="answer[]" type="text" class="form-control" placeholder="Enter Answer Option" required>
                              <div class="input-group-prepend">
                                <div class="input-group-text">
                                  <select name="answer_status[]" class="form-control">
                                    <option value="0">False</option>
                                    <option value="1">True</option>
                                  </select>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="form-group col-md-2 col-sm-12">
                            <label class="form-label sr-onl"></label>
                            <a data-toggle="tooltip" href="javascript:void()" class="btn btn-outline-success btn-sm add_button2" title="add row">Add More</a>
                          </div>
                        </div>
                      </div>
                    <?php } ?>
                    <?php if ($qgd->ques_type == 'fill-in-the-blank') { ?>
                      <div class="row">
                        <div class="form-group col-md-12 col-sm-12">
                          <label class="form-label" for="answer">Enter Answer</label>
                          <input name="answer[]" type="text" class="form-control">
                          <input name="answer_status[]" value="1" type="hidden" class="form-control">
                        </div>
                      </div>
                    <?php } ?>
                    <?php if ($qgd->ques_type == 'writing') { ?>
                      <input name="answer[]" type="hidden" class="form-control">
                      <input name="answer_status[]" value="1" type="hidden" class="form-control">
                    <?php } ?>
                  <?php } ?>
                  <div class="row">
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
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Question List</h5>
          </div>
          <div class="card-body">
            <table style="font-size:small" id="datatables-basic" class="table table-striped">
              <thead>
                <tr>
                  <th>S.No.</th>
                  <th>Question</th>
                  <th>Answer</th>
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
                    <td><?php echo $row->question; ?></td>
                    <td>
                      <?php
                      $j = 1;
                      $ans = $this->mm->getDataByOW('id', 'ASC', ['ques_id' => $row->id], 'tbl_test_answers');
                      if ($ans != false) {
                        foreach ($ans as $ans) {
                      ?>
                          <?php echo $j;
                          $j++; ?>. <span class="<?php echo $ans->answer_status == '1' ? 'text-success' : ''; ?>"><?php echo $ans->answer; ?></span><br>
                        <?php } ?>
                      <?php } ?>
                    </td>
                    <td>
                      <a onclick="deleteAjax('<?php echo $row->id ?>')" href="javascript:void()" data-toggle="tooltip" class="btn btn-outline-danger btn-sm" title="Delete"><i class="align-middle" data-feather="trash"></i></a>
                      <a href="<?php echo base_url("ExamTest/questions/" . $this->uri->segment(3) . "/update/" . $row->id); ?>" data-toggle="tooltip" class="btn btn-outline-primary btn-sm" title="Edit"><i class="align-middle" data-feather="edit"></i></a>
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
  $(document).ready(function() {
    var maxField = 6; //Input fields increment limitation
    var addButton = $('.add_button2'); //Add button selector
    var wrapper = $('.field_wrapper2'); //Input field wrapper
    var fieldHTML = '<div class="row options"> <div class="form-group col-md-10 col-sm-12"> <div class="input-group"> <input name="answer[]" type="text" class="form-control" placeholder="Enter Answer Option" required> <div class="input-group-prepend"> <div class="input-group-text"> <select name="answer_status[]" class="form-control"> <option value="0">False</option> <option value="1">True</option> </select> </div></div></div></div><div class="form-group col-md-2 col-sm-12"> <label class="form-label sr-onl"></label><a data-toggle="tooltip" href="javascript:void()" class="btn btn-outline-danger btn-sm remove_button2" title="Remove">Remove</a></div></div>';
    // New input field html
    var x = 1; //Initial field counter is 1
    //Once add button is clicked
    $(addButton).click(function() {
      //Check maximum number of input fields
      if (x < maxField) {
        x++; //Increment field counter
        $(wrapper).append(fieldHTML); //Add field html
      }
    });
    //Once remove button is clicked
    $(wrapper).on('click', '.remove_button2', function(e) {
      e.preventDefault();
      // $(this).parent().parent('div').remove(); //Remove field html
      $(this).closest(".row").remove();
      x--; //Decrement field counter
    });
  });

  CKEDITOR.replace("question");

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
    var tbl = 'tbl_test_questions';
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