<?php
$std = $this->mm->getAllData3('id', $this->session->userdata('userid'), 'tbl_users');
$class_id = $std->classid;
$cb_id = $std->classbranchid;
$class = $this->mm->getDataById($class_id, 'tbl_classes');
$cb = $this->mm->getDataById($cb_id, 'tbl_classbranch');
?>
<style>
  ul,
  #myUL {
    list-style-type: none;
  }

  #myUL {
    margin: 0;
    padding: 0;
  }

  .caret {
    cursor: pointer;
    -webkit-user-select: none;
    /* Safari 3.1+ */
    -moz-user-select: none;
    /* Firefox 2+ */
    -ms-user-select: none;
    /* IE 10+ */
    user-select: none;
  }

  .caret::before {
    content: "\25B6";
    color: black;
    display: inline-block;
    margin-right: 6px;
  }

  .caret-down::before {
    -ms-transform: rotate(90deg);
    /* IE 9 */
    -webkit-transform: rotate(90deg);
    /* Safari */
    transform: rotate(90deg);
  }

  .nested {
    display: none;
  }

  .active {
    display: block;
  }
</style>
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
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h5 style="display:inline-block;font-size:20px;color:#cd2122" class="card-title"> Book List</h5>
          </div>
          <div class="card-body">
            <?php
            $bid = ['class_id' => $class_id, 'classbranchid' => $cb_id];
            $bd = $this->mm->getAllData7($bid, 'tbl_booksdetails');
            foreach ($bd as $bd) {
            ?>
              <ul id="myUL">
                <li><span class="caret"><?php echo $bd->name; ?></span>
                  <ul class="nested">
                    <?php for ($i = 1; $i <= $class->test; $i++) { ?>
                      <li><span class="caret">Test <?php echo $i; ?></span>
                        <ul class="nested">
                          <?php
                          $qc = $this->mm->getAllData7(['class_id' => $class_id], 'tbl_question_count');
                          foreach ($qc as $qc) {
                          ?>
                            <li><span class="caret"><?php echo ucwords($qc->m_type); ?></span>
                              <ul class="nested">
                                <?php for ($j = 1; $j <= $qc->section_count; $j++) { ?>
                                  <li><a target="_blank" href="<?php echo base_url('Student/Syllabus/?b_id=' . $bd->id . '&test=' . $i . '&m_type=' . $qc->m_type . '&sec=' . $qc->section_name . ' ' . $j); ?>"><?php echo $qc->section_name; ?> <?php echo $j; ?></a></li>
                                <?php } ?>
                              </ul>
                            </li>
                          <?php } ?>
                        </ul>
                      </li>
                    <?php } ?>
                  </ul>
                </li>
              </ul>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>


  </div>
</main>
<script>
  var toggler = document.getElementsByClassName("caret");
  var i;

  for (i = 0; i < toggler.length; i++) {
    toggler[i].addEventListener("click", function() {
      this.parentElement.querySelector(".nested").classList.toggle("active");
      this.classList.toggle("caret-down");
    });
  }
</script>
<script>
  // Treeview Initialization
  $(document).ready(function() {
    $('.treeview-animated').mdbTreeview();
  });

  $(".select2").select2({
    placeholder: "Select Value"
  });

  function DeleteAjax(id) {
    //alert(id);
    var tbl = 'tbl_booksdetails';
    var deleteConfirm = confirm("Are you sure?");
    if (deleteConfirm == true) {
      if (id != '') {
        $.ajax({
          url: "<?php echo base_url(); ?>Common/DeleteAjax",
          method: "POST",
          data: {
            id: id,
            tbl: tbl
          },
          success: function(data) {
            $('#row' + id).fadeOut(500);
          }
        });
      }
    }
  }
</script>