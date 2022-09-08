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
      </ol>
    </nav>
    <div class="row">
      <div class="col-md-4 col-sm-4 col-xl-4">
        <div class="card flex-fill carda">
          <div class="card-body py-4">
            <div class="row">
              <div class="col-6 ml-auto text-left">
                <h3 class="mb-2"><a href="<?php echo base_url('ExamTest/ielts'); ?>">IELTS</a></h3>
              </div>
              <div class="col-6 ml-auto text-left">

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>