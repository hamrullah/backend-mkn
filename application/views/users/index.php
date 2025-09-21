<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css">
<div class="content-header">
  <div class="container-fluid" style="margin-top: 8px;">
    <div class="row mb-2">
      <div class="col-lg-2">
        <h3><b><?php echo $title; ?></b></h3>
      </div>
      <div class="col-lg-10">
        <div class="row float-right">
          <a href="<?php echo base_url('Users/addUsers') ?>">
            <button type="button" class="btn btn-default btn-sm btn-color-1">
              <i class="fa fa-add" aria-hidden="true"></i> Tambah User
            </button>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card card-secondary card-outline card-outline-tabs">
          <div class="card-body">
            <div class="tab-content" id="custom-tabs-one-tabContent">
              <div class="tab-pane fade show active" id="custom-tabs-one-home" role="tabpanel" aria-labelledby="custom-tabs-one-home-tab">
                <div class="col-lg-12">
                  <div class="row">
                    <div class="col-md-2">
                      <div class="form-group">
                        <select class="form-control form-control-sm" name="status" id="id_filter">
                          <option value="0">--Filter--</option>
                          <option value="1">Username</option>
                          <option value="2">Role</option>
                          <option value="3">Provinsi</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-2">
                      <input type="text" class="form-control form-control-sm" id="parameter" name="code_manifest" placeholder="Parameter">
                    </div>

                    <div class="col-md-3">
                      <button type="submit" class="btn btn-default btn-sm btn-color-1" id="filter-users">
                        &nbsp;&nbsp;&nbsp;&nbsp; Cari &nbsp;&nbsp;&nbsp;&nbsp;
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php echo $this->session->flashdata('notice'); ?>
    <div class="row">
      <div class="col-md-12">
        <div class="row">
          <div class="col-md-12">
            <div class="card" style="border-radius:10px;">
              <div class="card-body p-0" style="border-radius:10px;">
                <div class="table-responsive">
                  <table class="table table-striped projects" id="data">
                    <thead>
                      <tr class="table_color">
                        <td style="border-top-left-radius:10px;" width="5%">No</td>
                        <td>Username</td>
                        <td>Role</td>
                        <td>Provinsi</td>
                        <td>Status</td>
                        <td width="35%" style=" border-top-right-radius:10px;">Action</td>
                      </tr>
                    </thead>
                    <tbody></tbody>
                  </table>
                </div>
                <div class="card-tools text-center" id="pagination"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div id="konfirmasi_hapus" class="modal modal-edu-general FullColor-popup-DangerModal fade" role="dialog">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-close-area modal-close-df">
            <a class="close" data-dismiss="modal" href="#" style="margin: 1rem 1rem 0 0;"><i class="fa fa-times"></i></a>
          </div>
          <div class="modal-body">
            <span class="educate-icon educate-warning modal-check-pro information-icon-pro"></span>
            <h2>Warning</h2>
            <p style="font-size: 18px;">
              <span id="modal-message"></span><b id="modal-name"></b><span>?</span>
            </p>
          </div>
          <div class="modal-footer">
            <a class="btn btn-danger btn-ok" style="background-color: red; cursor:pointer;" id="hapus_data">Submit</a>
            <a class="btn btn-primary" style=" cursor:pointer;" data-dismiss="modal">Cancel</a>
          </div>
        </div>
      </div>
    </div>

    <div id="konfirmasi_hapus_aktif" class="modal modal-edu-general FullColor-popup-DangerModal fade" role="dialog">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-close-area modal-close-df">
            <a class="close" data-dismiss="modal" href="#" style="margin: 1rem 1rem 0 0;"><i class="fa fa-times"></i></a>
          </div>
          <div class="modal-body">
            <span class="educate-icon educate-warning modal-check-pro information-icon-pro"></span>
            <h2>Warning</h2>
            <p style="font-size: 18px;">
              <span id="modal-message_aktif"></span><b id="modal-name_aktif"></b><span>?</span>
            </p>
          </div>
          <div class="modal-footer">
            <a class="btn btn-danger btn-ok" style="background-color: red; cursor:pointer;" id="hapus_data_aktif">Submit</a>
            <a class="btn btn-primary" style=" cursor:pointer;" data-dismiss="modal">Cancel</a>
          </div>
        </div>
      </div>
    </div>


</section>

<script src="<?php echo base_url(); ?>assets/js/jquery-1.11.1.min.js"></script>
<script src="<?php echo base_url(); ?>assets/testing/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/testing/dist/js/adminlte.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery-ui.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/js-data/users/get-index.js" id="date" data-start="<?php echo date('d-m-Y', strtotime($start)); ?>" data-end="<?php echo date('d-m-Y', strtotime($end)); ?>"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.13.5/xlsx.full.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.13.5/jszip.js"></script>
<script type="text/javascript">
  setTimeout(function() {
    $("div.alert").remove();
  }, 5000);
</script>