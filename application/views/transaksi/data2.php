<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css">

<style>
  a.nav-link {

    color: #a5a5a5;

    text-decoration: none;

    background-color: transparent;

  }



  .card-secondary.card-outline-tabs>.card-header a.active {

    border-top: 3px solid #505254;

    color: #505254;

  }
</style>

<div class="content-header">

  <div class="container-fluid" style="margin-top: 8px;">

    <div class="row mb-2">

      <div class="col-lg-2">
        <h3><b><?php echo $title; ?></b></h3>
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
            <div class="col-lg-12">

              <div class="row">

                <div class="col-md-2">
                  <div class="form-group">
                    <label for="">Provinsi :</label>
                    <?php if (!empty($provinsi)): ?>
                      <select class="form-control form-control-sm" name="state" id="state">
                        <?php if (is_array($provinsi)): ?>
                          <?php foreach ($provinsi as $prov): ?>
                            <?php if (is_object($prov) && isset($prov->fullname)): ?>
                              <!-- Case where provinsi is an object from the model -->
                              <option value="<?php echo $prov->fullname; ?>">
                                <?php echo $prov->fullname; ?>
                              </option>
                            <?php else: ?>
                              <!-- Case where provinsi is from the session and does not have fullname -->
                              <option value="<?php echo $prov; ?>">
                                <?php echo $prov; ?>
                              </option>
                            <?php endif; ?>
                          <?php endforeach; ?>
                        <?php else: ?>
                          <!-- Case where provinsi is a single value from the session -->
                          <option value="<?php echo $provinsi; ?>">
                            <?php echo $provinsi; ?>
                          </option>
                        <?php endif; ?>
                      </select>
                    <?php else: ?>
                      <p>No provinces available.</p>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="col-md-2">
                  <div class="form-group">
                    <label for="">Kabupaten/Kota :</label>
                    <select class="form-control form-control-sm" name="city" id="city">
                    </select>
                  </div>
                </div>

                <div class="col-md-2">
                  <div class="form-group">
                    <label for="">Kecamatan :</label>
                    <select class="form-control form-control-sm" name="kecamatan" id="kecamatan"></select>
                  </div>
                </div>

                <input id="type_send" name="type_send" value="2" style="display: none;">

                <div class="col-md-2">

                  <div class="form-group">
                    <label style="color: white;" for="">-</label><br>
                    <button type="submit" onclick="search()" class="btn-color-1 btn btn-custon-four btn-default btn-sm">
                      &nbsp;&nbsp;&nbsp;&nbsp; Cari &nbsp;&nbsp;&nbsp;&nbsp;
                    </button>

                  </div>

                </div>


              </div>

            </div>

          </div>

        </div>

      </div>

      <!-- /.card -->

    </div>

  </div>

  <!-- </div> -->

  <?php echo $this->session->flashdata('notice'); ?>

  <div class="row">

    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

      <?php echo $this->session->flashdata('notice'); ?>

      <?php echo $this->session->flashdata('successMessageInsert'); ?>

      <?php echo $this->session->flashdata('errorMessageInsert'); ?>

      <?php echo $this->session->flashdata('successMessageUpdate'); ?>

      <?php echo $this->session->flashdata('errorMessageUpdate'); ?>

      <?php echo $this->session->flashdata('errorMessageDataNotfound'); ?>

      <?php if ($this->session->flashdata('errorMessageDataNotfoundArray')) {

        $errorMessageDataNotfound = $this->session->flashdata('errorMessageDataNotfoundArray');

        echo '<div class="alert alert-danger alert-mg-b alert-success-style4 alert-st-bg3">

                                <button type="button" class="close sucess-op" data-dismiss="alert" aria-label="Close">

                                    <span class="icon-sc-cl" aria-hidden="true">&times;</span>

                                </button>

                                <i class="fa fa-times edu-danger-error admin-check-pro admin-check-pro-clr3" aria-hidden="true"></i>';

        for ($i = 0; $i < count($errorMessageDataNotfound); $i++) {

          echo '<p><strong>Danger! </strong> nama product <span style="color: red;">' . $errorMessageDataNotfound[$i]['name_product'] . '</span> dan variant <span style="color: red;">' . $errorMessageDataNotfound[$i]['variant'] . '</span> tidak ditemukan di Master Product.</p>';
        }

        echo '</div>';
      } ?>

      <div class="product-status-wrap shadow">





      </div>

    </div>

  </div>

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

                      <td style="border-top-left-radius:10px;">No</td>

                      <td>Provinsi </td>
                      <td>Kabupaten </td>

                      <td>Kecamatan</td>

                      <td>Kelurahan</td>

                      <td>RW</td>

                      <td>RT</td>

                      <td>NIK</td>
                      <td>Kepala Keluarga</td>

                      <td>Alamat</td>

                      <td>Kode Pos</td>

                    </tr>

                  </thead>

                  <tbody id="isitabel" name="isitabel"></tbody>

                </table>

              </div>

              <br>

              <div class="card-tools text-center" id="pagination"></div>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>

  </div>



  <div class="modal fade" id="modal-add-order" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog modal-xl">

      <form role="form" id="quickForm">

        <div class="modal-content">

          <div class="modal-header">

            <h4 class="modal-title">Tambah Order</h4>

          </div>

          <div class="modal-body">

            <div class="row" id="loading_add_order">

              <div class="col-sm-12 text-center">

                <div class="d-flex justify-content-center">

                  <div class="spinner-grow" id="loading-spinner-order" style="width: 5rem; height: 5rem;" role="status">

                    <span class="sr-only">Loading...</span>

                  </div>

                </div>

                <span class="text-secondary" style="text-align: center;" id="text-message-add-order">Mohon Tunggu</span>

              </div>

            </div>

            <div id="content-form">

              <div class="row">

                <div class="col-sm-4">

                  <div class="form-group">

                    <textarea id="new_order" name="new_order" class="form-control " rows="12"
                      placeholder="Masukkan transaksi disini ..."></textarea>

                  </div>

                </div>

                <div class="col-sm-8">

                  <div class="row">

                    <div class="col-sm-6">

                      <div class="form-group">

                        <small>Nama</small>

                        <input type="text" class="form-control" id="nama_order" name="nama_order" readonly="readonly"
                          data-type="text">

                      </div>

                    </div>

                    <div class="col-sm-6">

                      <div class="form-group">

                        <small>Produk</small>

                        <input type="text" class="form-control" id="produk_order" name="produk_order"
                          readonly="readonly" data-type="text">

                      </div>

                    </div>

                  </div>



                  <div class="row">

                    <div class="col-sm-4">

                      <div class="form-group">

                        <small>Payment</small>

                        <input type="text" class="form-control" id="payment_order" name="payment_order"
                          readonly="readonly" data-type="text">

                      </div>

                    </div>

                    <div class="col-sm-4">

                      <div class="form-group">

                        <small>Kurir</small>

                        <input type="text" class="form-control" id="kurir_order" name="kurir_order" readonly="readonly"
                          data-type="text">

                      </div>

                    </div>

                    <div class="col-sm-4">

                      <div class="form-group">

                        <small>Diskon</small>

                        <input type="text" class="form-control" id="diskon_order" name="diskon_order"
                          readonly="readonly" data-type="number">

                      </div>

                    </div>

                  </div>



                  <div class="row">

                    <div class="col-sm-8">

                      <div class="form-group">

                        <small>Alamat</small>

                        <textarea class="form-control" rows="2" id="alamat_order" name="alamat_order"
                          readonly="readonly" data-type="text"></textarea>

                      </div>

                      <div class="form-group" id="pilih_kecamatan">

                        <select class="form-control" id="select-subdistrict"></select>

                      </div>

                    </div>

                    <div class="col-sm-4">

                      <div class="form-group">

                        <small>Kecamatan</small>

                        <input type="text" class="form-control" id="kecamatan_order" name="kecamatan_order"
                          readonly="readonly" data-type="text">

                      </div>

                      <div class="form-group">

                        <small>Ongkir</small>

                        <div class="input-group input-group-sm mb-3">

                          <div class="input-group-prepend" id="loading-ongkir">

                            <span class="input-group-text" id="inputGroup-sizing-sm">

                              <div class="spinner-border spinner-border-sm" role="status">

                                <span class="sr-only">Loading...</span>

                              </div>

                            </span>

                          </div>

                          <input type="text" class="form-control" id="ongkir_data_order" name="ongkir_data_order"
                            readonly="readonly">



                        </div>

                        <input type="hidden" id="code_product">

                        <input type="hidden" id="price_product">

                      </div>

                    </div>

                  </div>



                </div>

              </div>

            </div>

          </div>

          <div class="modal-footer">

            <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>

            <button type="submit" class="btn btn-primary" id="simpan-order">Simpan</button>

          </div>

        </div>

      </form>

    </div>

  </div>



  <div id="konfirmasi_hapus" class="modal modal-edu-general FullColor-popup-DangerModal fade" role="dialog">

    <div class="modal-dialog">

      <div class="modal-content">

        <div class="modal-close-area modal-close-df">

          <a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>

        </div>

        <div class="modal-body">

          <span class="educate-icon educate-warning modal-check-pro information-icon-pro"></span>

          <h2>Peringatan</h2>

          <p style="font-size: 18px;"></p>

          <b style="margin-left: 5px; margin-right: 5px; font-size: 18px; color: red;"></b> <span
            style="font-size: 18px;">?</span>

        </div>

        <div class="modal-footer">

          <a class="btn btn-danger btn-ok" style="background-color: red;"> Ya</a>

          <a class="btn btn-primary" data-dismiss="modal"> Tidak</a>

        </div>

      </div>

    </div>

  </div>



  <div id="konfirmasi_cancel" class="modal modal-edu-general FullColor-popup-DangerModal fade" role="dialog">

    <div class="modal-dialog">

      <div class="modal-content">

        <div class="modal-close-area modal-close-df">

          <a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>

        </div>

        <div class="modal-body">

          <span class="educate-icon educate-warning modal-check-pro information-icon-pro"></span>

          <h2>Peringatan</h2>

          <p>

            <span class="message" style="font-size: 18px;"></span>

            <b class="action" style="margin-left: 5px; margin-right: 5px; font-size: 18px; color: red;"></b> order

            <b class="name" style="margin-left: 5px; margin-right: 5px; font-size: 18px;"></b><span
              style="font-size: 18px;">?</span>

        </div>

        <div class="modal-footer">

          <a class="btn btn-danger btn-ok" style="background-color: red;"> Ya</a>

          <a class="btn btn-primary" data-dismiss="modal"> Tidak</a>

        </div>

      </div>

    </div>

  </div>



  <div id="konfirmasi_success" class="modal modal-edu-general FullColor-popup-DangerModal fade" role="dialog">

    <div class="modal-dialog">

      <div class="modal-content">

        <div class="modal-close-area modal-close-df">

          <a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>

        </div>

        <div class="modal-body">

          <span class="educate-icon educate-warning modal-check-pro information-icon-pro"></span>

          <h2>Peringatan</h2>

          <p>

            <span class="message" style="font-size: 18px;"></span>

            <b class="action" style="margin-left: 5px; margin-right: 5px; font-size: 18px; color: green;"></b>

            <b class="name" style="margin-right: 5px; font-size: 18px;"></b><span style="font-size: 18px;">?</span>

        </div>

        <div class="modal-footer">

          <a class="btn btn-danger btn-ok" style="background-color: red;"> Ya</a>

          <a class="btn btn-primary" data-dismiss="modal"> Tidak</a>

        </div>

      </div>

    </div>

  </div>



</section>



<div class="modal fade" id="modal-upload-excel" data-backdrop="static" data-keyboard="false">

  <div class="modal-dialog modal-dialog-centered">

    <div class="modal-content">

      <div class="modal-header">

        <h5 class="modal-title">Upload Data</h5>

      </div>

      <div class="modal-body">

        <p>

        <div class="d-flex justify-content-center">

          <div class="spinner-border" role="status" id="loading-upload"></div>

          <i class="fa fa-check text-green fa-lg" id="success-upload" style="padding-top: 5px;"></i>

          <i class="fa fa-times text-red fa-lg" id="failed-upload" style="padding-top: 5px;"></i>

          <span id="message-upload" align="center" style="font-size: 16px; margin-left: 20px;"></span>

        </div>

        <p>

      </div>

      <div class="modal-footer" id="modal-footer-upload" style="display: none;">

        <button type="button" class="btn btn-default btn-upload" data-dismiss="modal">Close</button>

      </div>

    </div>

  </div>

</div>



<script src="<?php echo base_url(); ?>assets/js/jquery-1.11.1.min.js"></script>

<script src="<?php echo base_url(); ?>assets/testing/plugins/jquery/jquery.min.js"></script>

<script src="<?php echo base_url(); ?>assets/testing/dist/js/adminlte.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jquery-ui.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/js-data/order/js-data-3.js" id="date"
  data-start="<?php echo date('d-m-Y', strtotime($start)); ?>"
  data-end="<?php echo date('d-m-Y', strtotime($end)); ?>"></script>
<script src="<?php echo base_url(); ?>assets/testing/plugins/jquery-validation/jquery.validate.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.13.5/xlsx.full.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.13.5/jszip.js"></script>
<script src="<?php echo base_url(); ?>assets/js/FileSaver.js"></script>
<script src="<?php echo base_url(); ?>assets/js/jhxlsx.js"></script>
<script type="text/javascript">
  function checkShowHideColumn() {
    $("input:checkbox:not(:checked)").each(function () {
      var column = "table ." + $(this).attr("name");

      $(column).hide();
    });
  }
  $(document).ready(function () {
    //add user pilih kab
    $('#city').on('change', function (e) {
      e.preventDefault();
      const provinsi = $('#state').val();
      const kabupaten = $('#city').val();
      if (provinsi != "") {
        $.ajax({
          type: "POST",
          url: `<?php echo base_url(); ?>Order/getKec`,
          async: true,
          dataType: "json",
          data: {
            provinsi: provinsi,
            kabupaten: kabupaten
          },
          success: function (response) {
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


  });

  function createTable(result, sno) {
    if (result.length > 0) {
      sno = Number(sno);

      $("#isitabel").empty();

      for (index in result) {
        var id = result[index].id;

        var alamat = result[index].alamat;

        var no_rt = result[index].no_rt;

        var no_rw = result[index].no_rw;

        var kelurahan = result[index].kelurahan;

        var kecamatan = result[index].kecamatan;
        var provinsi = result[index].provinsi;
        var kabupaten = result[index].kabupaten;
        var nik_ktp = result[index].nik_ktp;
        var kode_pos = result[index].kode_pos;
        var nama_kep_kel = result[index].nama_kep_kel;

        var jenis_bantuan = result[index].type_send;

        var jml_anggota_aktif = result[index].jml_anggota_aktif;

        sno += 1;

        var tr = "<tr>";

        tr += "<td class='no'>" + sno + "</td>";

        tr += "<td class='id_order'>" + provinsi + "</td>";
        tr += "<td class='id_order'>" + kabupaten + "</td>";

        tr += "<td class='name_user'>" + kecamatan + "</td>";

        tr += "<td class='name_product'>" + kelurahan + "</td>";

        tr += "<td class='bump'>" + no_rw + "</td>";

        tr += "<td class='status'>" + no_rt + "</td>";

        tr += "<td class='coupon'>" + nik_ktp + "</td>";

        tr += "<td class='payment_status'>" + nama_kep_kel + "</td>";

        tr += "<td class='handle'>" + alamat + "</td>";

        tr += "<td class='order_date'>" + kode_pos + "</td>";

        tr += "</tr>";

        $("#isitabel").append(tr);
      }

      checkShowHideColumn();
    } else {
      $("#isitabel").empty();

      var tr = "<tr>";

      tr +=
        "<td colspan='11' class='text-left'><i class='fa fa-search-minus fa-lg text-secondary'><span class='errorFound'>Data kosong</span></i></td>";

      tr += "</tr>";

      $("#isitabel").append(tr);
    }
  }

  function search() {
    var kab = $("#city").val()
    var kec = $("#kecamatan").val()
    $.ajax({
      url: "Order/getSearch/",
      type: "get",
      dataType: "json",
      data: {
        'kab': kab,
        'kec': kec
      },

      success: function (response) {
        linkUrl = response.url;

        param = response.params;

        role = response.role;

        $("#overlay").fadeOut().delay(400);

        setTimeout(function () {
          $("#pagination").html(response.pagination.replace(/\\/g, ""));

          createTable(response.result, response.row);
        }, 500);
      },

      error: function (jqXHR, exception) {
        $("#overlay").fadeOut().delay(400);

        setTimeout(function () {
          $("#data tbody").empty();

          var tr = "";

          if (jqXHR.status === 0) {
            tr = "<tr>";

            tr +=
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Not connect, Verify Network.</span></i></td>";

            tr += "</tr>";
          } else if (jqXHR.status == 404) {
            tr = "<tr>";

            tr +=
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Requested page not found. [404]</span></i></td>";

            tr += "</tr>";
          } else if (jqXHR.status == 500) {
            tr = "<tr>";

            tr +=
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Internal Server Error [500].</span></i></td>";

            tr += "</tr>";
          } else if (exception === "parsererror") {
            tr = "<tr>";

            tr +=
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Requested JSON parse failed.</span></i></td>";

            tr += "</tr>";
          } else if (exception === "timeout") {
            tr = "<tr>";

            tr +=
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Time out error.</span></i></td>";

            tr += "</tr>";
          } else if (exception === "abort") {
            tr = "<tr>";

            tr +=
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Ajax request aborted.</span></i></td>";

            tr += "</tr>";
          } else {
            tr = "<tr>";

            tr +=
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Uncaught Error. " +
              jqXHR.responseText +
              "</span></i></td>";

            tr += "</tr>";
          }

          $("#isitabel").append(tr);
        }, 500);
      },
    });

  }

  function getCities() {
    var state = document.getElementById('state').value;
    if (state) {
      $.ajax({
        url: "<?php echo base_url('Order/getCities'); ?>",
        method: "POST",
        data: { provinsi: state },
        dataType: 'json',
        success: function (data) {
          $('#city').html('<option value="">Pilih Kabupaten/Kota</option>');
          $.each(data, function (key, value) {
            $('#city').append('<option value="' + value.kabupaten + '">' + value.kabupaten + '</option>');
          });
        }
      });
    } else {
      $('#city').html('<option value="">Pilih Kabupaten/Kota</option>');
    }
  }

  $(document).ready(function () {
    $('#state').change(function () {
      getCities();
    });
    $('#city').change(function () {
      getKecamatan();
    });
  });
</script>