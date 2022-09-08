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
    <?php echo $qgd->ques_type; ?>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url($this->uri->segment(1)); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo base_url('ExamTest/programs'); ?>">Programs</a></li>
        <li class="breadcrumb-item active"><?php echo strtoupper($test->program); ?> (<?php echo strtoupper($test->program_branch); ?> - <?php echo strtoupper($test->section); ?>)</li>
        <li class="breadcrumb-item"><a href="<?php echo base_url('ExamTest/tests/' . $test->program . '/' . $test->program_branch . '/' . $test->section); ?>">Tests <?php echo $test->test_no; ?></a></li>
        <li class="breadcrumb-item active" aria-current="page">View Test</li>
      </ol>
    </nav>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:#fff">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"></h5>
          </div>
          <div class="card-body">
            <?php
            $q = 1;
            $ts = $this->mm->getDataByOW('sec_no', 'ASC', ['test_id' => $test->id], 'tbl_test_description');
            foreach ($ts as $ts) {
            ?>
              <h3><?php echo $ts->test_name; ?></h3>

              <?php if ($row->aud_path != '') { ?>
                <span id="tbl_audios">
                  <audio controls>
                    <source src="<?php echo base_url($row->aud_path); ?>" type="audio/mp3">
                    <source src="<?php echo base_url($row->aud_path); ?>" type="audio/mp3">
                    Your browser does not support the audio element.
                  </audio>
                </span>
              <?php } ?>
              <br>
              <div class="row">
                <div class="col-md-12 col-lg-12 col-sm-12">
                  <embed src="<?php echo base_url($ts->file_path); ?>" style="width:100%; height:500px;" />
                </div>
              </div>
              <br>
              <p><?php echo $ts->test_description; ?></p>

              <hr>
              <?php
              $tbl = 'tbl_test_question_description';
              $where = ['sec_id' => $ts->id];
              $rows = $this->mm->getDataByOW('id', 'ASC', $where, $tbl);
              foreach ($rows as $row) {
                $tbl = 'tbl_test_questions';
                $where = ['question_group_id' => $row->id];
                $ques = $this->mm->getDataByOW('id', 'ASC', $where, $tbl);
              ?>
                <p><?php echo $row->question_description; ?></p>
                <hr>
                <?php
                foreach ($ques as $ques) {
                  $where = ['ques_id' => $ques->id];
                  $opt = $this->mm->getDataByOW('id', 'ASC', $where, 'tbl_test_answers');
                ?>
                  <h4><?php echo $q; ?>. <?php echo $ques->question; ?></h4>
                  <?php if ($row->ques_type == 'Objective') { ?>
                    <div class="row">
                      <div class="col-md-2">
                        <select name="" id="" class="form-control select2">
                          <option value="">Select</option>
                          <?php
                          foreach ($opt as $opt) {
                          ?>
                            <option><?php echo $opt->answer; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>
                  <?php } ?>
                  <?php if ($row->ques_type == 'fill-in-the-blank') { ?>
                    <div class="row">
                      <div class="col-md-2">
                        <input type="text" name="" id="" class="form-control">
                      </div>
                    </div>
                  <?php } ?>
                  <?php if ($row->ques_type == 'writing') { ?>
                    <div class="row">
                      <div class="col-md-12 col-sm-12 col-lg-12">
                        <div class="form-group">
                          <label for="">Type Your Answer</label>
                          <textarea rows="10" name="" id="" class="form-control" placeholder="Type your answer here"></textarea>
                        </div>
                      </div>
                    </div>
                  <?php } ?>
                  <br>
                <?php
                  $q++;
                }
                ?>
                <hr>
              <?php } ?>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<script>

</script>