<style>
  div.card:hover {
    background-color: #fff0b3;
    border: 1px solid orange;
    border-radius: 5px;
    box-shadow: 1px 1px;
  }

  div.card {
    background-color: #fff;
    border: 1px solid orange;
  }

  div.carda {
    cursor: pointer;
  }
</style>
<main class="content">
  <div class="container-fluid p-0">
    <?php if ($this->session->flashdata('smsg')) { ?>
      <div class="alert alert-success alert-outline-coloured alert-dismissible" role="alert">
        <div class="alert-icon"><i class="far fa-fw fa-bell"></i></div>
        <div class="alert-message">
          <strong><?php echo $this->session->flashdata('smsg'); ?></strong>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
    <?php } ?>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?php echo base_url($this->uri->segment(1)); ?>">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="<?php echo base_url('ExamTest/programs'); ?>">Programs</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?php echo strtoupper($this->uri->segment(2)); ?></li>
      </ol>
    </nav>
    <?php
    $cls = $this->mm->getAllData3('name', $this->uri->segment(2), 'tbl_classes');
    $cb = $this->mm->getAllData7(['class_id' => $cls->id], 'tbl_classbranch');
    foreach ($cb as $cb) {
    ?>
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xl-12">
          <h2><?php echo $cb->class_branch; ?></h2>
        </div>
        <?php
        $whr = ['program' => 'ielts', 'section' => 'reading', 'program_branch' => $cb->slug];
        $count = $this->mm->getCount($whr, 'tbl_tests');
        ?>
        <div class="col-md-3 col-sm-3 col-xl-3">
          <div class="card flex-fill carda">
            <div class="card-body py-4">
              <h3 class="mb-2">Reading</h3>
              <div class="row">
                <div class="col-6 ml-auto text-right">
                </div>
                <div class="col-6 ml-auto text-right">
                  <a target="_blank" href="<?php echo base_url('ExamTest/tests/ielts/' . $cb->slug . '/reading'); ?>" class="btn btn btn-outline-danger">Test ( <?php echo $count; ?> )</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php
        $whr = ['program' => 'ielts', 'section' => 'listening', 'program_branch' => $cb->slug];
        $count = $this->mm->getCount($whr, 'tbl_tests');
        ?>
        <div class="col-md-3 col-sm-3 col-xl-3">
          <div class="card flex-fill carda">
            <div class="card-body py-4">
              <h3 class="mb-2">Listening</h3>
              <div class="row">
                <div class="col-6 ml-auto text-right">
                  <!-- <div class="mb-0">Tests</div> -->
                </div>
                <div class="col-6 ml-auto text-right">
                  <a target="_blank" href="<?php echo base_url('ExamTest/tests/ielts/' . $cb->slug . '/listening'); ?>" class="btn btn btn-outline-danger">Test ( <?php echo $count; ?> )</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php
        $whr = ['program' => 'ielts', 'section' => 'writing', 'program_branch' => $cb->slug];
        $count = $this->mm->getCount($whr, 'tbl_tests');
        ?>
        <div class="col-md-3 col-sm-3 col-xl-3">
          <div class="card flex-fill carda">
            <div class="card-body py-4">
              <h3 class="mb-2">Writing</h3>
              <div class="row">
                <div class="col-6 ml-auto text-right">
                  <!-- <div class="mb-0">Tests</div> -->
                </div>
                <div class="col-6 ml-auto text-right">
                  <a target="_blank" href="<?php echo base_url('ExamTest/tests/ielts/' . $cb->slug . '/writing'); ?>" class="btn btn btn-outline-danger">Test ( <?php echo $count; ?> )</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php
        $whr = ['program' => 'ielts', 'section' => 'speaking', 'program_branch' => $cb->slug];
        $count = $this->mm->getCount($whr, 'tbl_tests');
        ?>
        <div class="col-md-3 col-sm-3 col-xl-3">
          <div class="card flex-fill carda">
            <div class="card-body py-4">
              <h3 class="mb-2">Speaking</h3>
              <div class="row">
                <div class="col-6 ml-auto text-right">
                  <!-- <div class="mb-0">Tests</div> -->
                </div>
                <div class="col-6 ml-auto text-right">
                  <a target="_blank" href="<?php echo base_url('ExamTest/tests/ielts/' . $cb->slug . '/speaking'); ?>" class="btn btn btn-outline-danger">Test ( <?php echo $count; ?> )</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</main>