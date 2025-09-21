<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css">

<style type="text/css">
    .text-error {
        font-size: 12px;
        font-style: italic;
        color: red;
        letter-spacing: 0.7px;
        margin-top: 5px;
    }

    .mandatory {
        font-size: 15px;
        color: red;
    }

    #search-target {
        left: 165px;
    }
</style>

<link href="<?php echo base_url(); ?>assets/css/gijgo.min.css" rel="stylesheet" type="text/css" />

<div class="section__content section__content--p30">

    <div class="container-fluid">

        <div class="row">

            <!--<br><br> -->

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                <div class="breadcome-list single-page-breadcome shadow">

                    <div class="row">

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                            <div class="breadcome-heading">



                            </div>

                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                            <ul class="breadcome-menu">



                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </div>



    </div>

    <!-- Main content -->

    <section class="content">

        <div class="container-fluid">

            <div class="row">

                <!-- left column -->

                <div class="col-md-12">

                    <!-- general form elements -->

                    <div class="card card-primary">

                        <div class="card-header" style="background: #2dbac3;color: white;">

                            <h3 class="card-title">Tambah Users</h3>

                        </div>

                        <div class="card-body">
                            <form role="form" action="<?php echo base_url('users/addData') ?>" method="post" enctype="multipart/form-data" class="add-department" autocomplete="off">

                                <div class="row clearfix">
                                    <div class="col-sm-6">
                                        <label>Username</label>
                                        <input name="username" id="username" class="form-control" placeholder="username">
                                        <span class="text-error" id="txt_username"></span>
                                    </div>
                                    <div class="col-sm-6">
                                        <label>Password</label>
                                        <input type="password" name="password" id="password" class="form-control" placeholder="password">
                                        <span class="text-error" id="txt_password"></span>
                                    </div>
                                </div>
                                <div class="row clearfix">
                                    <div class="col-sm-4">
                                        <label>Role</label>
                                        <select name="role_name" class="form-control" id="role_name">
                                            <option value="0">-select-</option>
                                            <?php foreach ($role as $list_role) { ?>
                                                <option value="<?php echo $list_role->role ?>"><?php echo $list_role->role ?></option>
                                            <?php } ?>
                                        </select>
                                        <span class="text-error" id="txt_role"></span>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Provinsi</label>
                                        <select name="provinsi" class="form-control" id="provinsi">
                                            <option value="0">-select-</option>
                                            <?php foreach ($list_provinsi as $provinsi) { ?>
                                                <option value="<?php echo $provinsi->provinsi ?>">
                                                    <?php echo $provinsi->provinsi ?>
                                                </option>
                                            <?php } ?>
                                        </select> <span class="text-error" id="txt_provinsi"></span>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Kabupaten</label>
                                        <select class="form-control form-control-sm" name="kabupaten" id="kabupaten">

                                        </select> <span class="text-error" id="txt_gudang"></span>
                                    </div>
                                </div>
                                <div class="row clearfix">
                                    <div class="col-sm-4">
                                        <label>Kecamatan</label>
                                        <select class="form-control form-control-sm" name="kecamatan" id="kecamatan">

                                        </select>
                                        <span class="text-error" id="txt_role"></span>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Kelurahan</label>
                                        <select class="form-control form-control-sm" name="kelurahan" id="kelurahan">

                                        </select> <span class="text-error" id="txt_provinsi"></span>
                                    </div>
                                    <div class="col-sm-4">
                                        <label>Gudang</label>
                                        <select name="gudang" class="form-control" id="gudang">
                                            <option value="">-select-</option>
                                            <?php foreach ($list_warehouse as $gd) { ?>
                                                <option value="<?php echo $gd->id ?>">
                                                    <?php echo $gd->code_warehouse; ?>
                                                </option>
                                            <?php } ?>
                                        </select> <span class="text-error" id="txt_gudang"></span>
                                    </div>
                                </div>

                                <p>
                                <div class="row clearfix">
                                    <div class="col-sm-2">
                                        <a href="<?php echo base_url('Users') ?>" class="btn btn-sm btn-danger" style="margin-left: 5px;">Back</a>

                                        <button type="button" class="btn btn-sm btn-default btn-color-1" id="send_edit">Save</button>
                                        <button type="submit" class="btn bg-blue waves-effect" style="display:none;" id="kirim_edit">Save</button>
                                    </div>
                                </div>
                                <p>
                            </form>


                        </div>

                    </div>
                </div>
            </div>
        </div>
</div><!-- /.container-fluid -->

</section>

<script src="<?php echo base_url(); ?>assets/js/jquery-1.11.1.min.js"></script>
<script src="<?php echo base_url(); ?>assets/testing/plugins/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/testing/dist/js/adminlte.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery-ui.js" type="text/javascript"></script>
<script type="text/javascript">
    $(document).ready(function() {
        $("#send_edit").click(function() {
            if ($('#username').val().length == 0) {
                $('#txt_username').text('Username tidak boleh kosong');
            } else {
                $('#txt_username').text('');
            }

            if ($('#password').val().length == 0) {
                $('#txt_password').text('Password tidak boleh kosong');
            } else {
                $('#txt_password').text('');
            }
            if ($('#role_name').val() == 0) {
                $('#txt_role').text('Role tidak boleh kosong');
            } else {
                $('#txt_role').text('');
            }

            if ($('#gudang').val() == 0) {
                $('#txt_gudang').text('Gudang tidak boleh kosong');
            } else {
                $('#txt_gudang').text('');
            }

            if ($('#provinsi').val() == 0) {
                $('#txt_provinsi').text('Provinsi tidak boleh kosong');
            } else {
                $('#txt_provinsi').text('');
            }

            if ($('#username').val().length > 0 &&
                $('#password').val().length > 0 &&
                $('#role_name').val().length > 1 &&
                $('#provinsi').val().length > 1 &&
                $('#gudang').val().length > 0) {
                $("#kirim_edit").click();
            } else {
                // alert($('#gudang').val().length);
            }
        });

        //add users pilih provinsi
        $('#provinsi').on('change', function(e) {
            e.preventDefault();
            const provinsi = $('#provinsi').val();
            if (provinsi != "") {
                $.ajax({
                    type: "POST",
                    url: `<?php echo base_url(); ?>Users/getKab`,
                    async: true,
                    dataType: "json",
                    data: {
                        provinsi: provinsi
                    },
                    success: function(response) {
                        let data = response.list;
                        var html = "";
                        var i;
                        html += '<option value="">Pilih Kabupaten</option>';
                        for (i = 0; i < data.length; i++) {
                            html += `<option value='${data[i].kabupaten}'>${data[i].kabupaten}</option>`;
                        }
                        $('#kabupaten').html(html);
                    },
                });
            } else {

                Swal.fire(
                    'Gagal Get Kecamatan',
                    'Silahkan Pilih Type Send, Warehouse & Kabupaten',
                    'error'
                )
            }
        });
        //add user pilih kab
        $('#kabupaten').on('change', function(e) {
            e.preventDefault();
            const provinsi = $('#provinsi').val();
            const kabupaten = $('#kabupaten').val();
            if (provinsi != "") {
                $.ajax({
                    type: "POST",
                    url: `<?php echo base_url(); ?>Users/getKec`,
                    async: true,
                    dataType: "json",
                    data: {
                        provinsi: provinsi,
                        kabupaten: kabupaten
                    },
                    success: function(response) {
                        let data = response.list;
                        var html = "";
                        var i;
                        html += '<option value="">Pilih Kecamatan</option>';
                        for (i = 0; i < data.length; i++) {
                            html += `<option value='${data[i].kecamatan}'>${data[i].kecamatan}</option>`;
                        }
                        $('#kecamatan').html(html);
                    },
                });
            } else {

                Swal.fire(
                    'Gagal Get Kecamatan',
                    'Silahkan Pilih Type Send, Warehouse & Kabupaten',
                    'error'
                )
            }
        });

        //add user pilih kecamatan
        $('#kecamatan').on('change', function(e) {
            e.preventDefault();
            const provinsi = $('#provinsi').val();
            const kabupaten = $('#kabupaten').val();
            const kecamatan = $('#kecamatan').val();
            if (provinsi != "") {
                $.ajax({
                    type: "POST",
                    url: `<?php echo base_url(); ?>Users/getKel`,
                    async: true,
                    dataType: "json",
                    data: {
                        provinsi: provinsi,
                        kabupaten: kabupaten,
                        kecamatan: kecamatan
                    },
                    success: function(response) {
                        let data = response.list;
                        var html = "";
                        var i;
                        html += '<option value="">Pilih Kelurahan</option>';
                        for (i = 0; i < data.length; i++) {
                            html += `<option value='${data[i].kelurahan}'>${data[i].kelurahan}</option>`;
                        }
                        $('#kelurahan').html(html);
                    },
                });
            } else {

                Swal.fire(
                    'Gagal Get Kecamatan',
                    'Silahkan Pilih Type Send, Warehouse & Kabupaten',
                    'error'
                )
            }
        });

    })
</script>