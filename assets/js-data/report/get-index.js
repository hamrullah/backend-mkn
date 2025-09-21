(function ($) {
  "use strict";

  $("#label").autocomplete({
    source: "Driver/search",

    select: function (event, ui) {
      $('[name="label"]').val(ui.item.label);
    },
  });

  var linkUrl = "Report/getIndex/";

  var param = "";

  var role = "";

  callIndex();

  function callIndex() {
    $("#overlay").fadeIn();

    loadPagination(0);
  }

  $("#search-code-order").on("click", function (e) {
    if ($("#label").val() != "") {
      $("#overlay").fadeIn();

      linkUrl = "Product/search_data/";

      param = "label=" + $("#label").val();

      loadPagination(0);
    }
  });

  $("#filter-manifest").on("click", function (e) {
    if ($("#date_schedule").val() != "" && $("#id_filter").val() != "") {
      $("#overlay").fadeIn();

      linkUrl = "Report/filterManifest/";

      //param = 'payment_status=' + $('#payment_status').val() + '&payment_method=' + $('#payment_method').val();
      param = "value=" + $("#date_schedule").val();

      loadPagination(0);
    }
  });

  function loadPagination(pagno) {
    $.ajax({
      url: linkUrl + pagno,

      type: "get",

      dataType: "json",

      data: param,

      success: function (response) {
        linkUrl = response.url;

        param = response.params;

        role = response.role;

        $("#overlay").fadeOut().delay(400);

        setTimeout(function () {
          $("#pagination").html(response.pagination);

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
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Not connect, Verify Network.</span></i></td>";

            tr += "</tr>";
          } else if (jqXHR.status == 404) {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested page not found. [404]</span></i></td>";

            tr += "</tr>";
          } else if (jqXHR.status == 500) {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Internal Server Error [500].</span></i></td>";

            tr += "</tr>";
          } else if (exception === "parsererror") {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested JSON parse failed.</span></i></td>";

            tr += "</tr>";
          } else if (exception === "timeout") {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Time out error.</span></i></td>";

            tr += "</tr>";
          } else if (exception === "abort") {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Ajax request aborted.</span></i></td>";

            tr += "</tr>";
          } else {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Uncaught Error. " +
              jqXHR.responseText +
              "</span></i></td>";

            tr += "</tr>";
          }

          $("#data tbody").append(tr);
        }, 500);
      },
    });
  }

  function createTable(result, sno) {
    if (result.length > 0) {
      sno = Number(sno);

      $("#data tbody").empty();

      var index;

      for (index in result) {
        var id = result[index].id;

        var shipping_id = result[index].shipping_id;

        var bansos_id = result[index].bansos_id;

        var bast_detail = result[index].bast_detail;

        var raw_bill = result[index].raw_bill;

        var driver_id = result[index].driver_id;
        var warehouse_id = result[index].warehouse_id;
        var expedisi_id = result[index].expedisi_id;
        var truck_id = result[index].truck_id;
        var code_manifest = result[index].code_manifest;
        var kabupaten = result[index].kabupaten;
        var kecamatan = result[index].kecamatan;
        var kelurahan = result[index].kelurahan;
        var rw = result[index].rw;
        var rt = result[index].rt;
        var status = result[index].status;
        var date_manifest = result[index].date_manifest;
        var alamat = result[index].alamat;
        var bansos_rt = result[index].bansos_rt;
        var bansos_rw = result[index].bansos_rw;
        var bansos_kelurahan = result[index].bansos_kelurahan;
        var bansos_kecamatan = result[index].bansos_kecamatan;
        var bansos_kabupaten = result[index].bansos_kabupaten;
        var bansos_nik_ktp = result[index].bansos_nik_ktp;
        var nama_kep_kel = result[index].nama_kep_kel;
        var bansos_status = result[index].bansos_status;
        var bansos_image = result[index].bansos_image;
        var bansos_flag = result[index].bansos_flag;
        var qty_manifest = result[index].qty_manifest;
        var status_bast_detail = result[index].status_bast_detail;

        var ket_status = "";
        if (status_bast_detail == 0) {
          ket_status = "Diproses";
        } else if (status_bast_detail == 1) {
          ket_status = "Complete";
        } else {
          ket_status = "o";
        }

        var button_edit =
          '<a href="ManifestKorlap/getDetailBast/?detail=' +
          bast_detail +
          "&header=" +
          code_manifest +
          '" style="margin-left: 5px;" >' +
          '<button data-toggle="tooltip" title="view List" class="btn btn-default btn-sm">' +
          '<i class="nav-icon fas fa-edit" style="color: blue;"></i>' +
          "</button>" +
          "</a>";

        var button_delete =
          '<a data-toggle="modal" data-target="#konfirmasi_hapus" data-href="Driver/deleteDriver/?id=' +
          id +
          '" data-message="Are you sure want to delete driver ' +
          nama_kep_kel +
          '?"  data-name="' +
          nama_kep_kel +
          '" style="margin-left: 5px;" >' +
          '<button data-toggle="tooltip" title="delete" class="btn btn-default btn-sm">' +
          '<i class="fa fa-times" style="color: blue;"></i>' +
          "</button>" +
          "</a>";

        sno += 1;

        var tr = "<tr>";

        tr += "<td data-field='id' class='no'>" + sno + "</td>";

        tr += "<td>" + bast_detail + "</td>";

        // tr += "<td>"+ no_police +"</td>";

        // tr += "<td>"+ name_korlap +"</td>";
        // tr += "<td>"+ name_warehouse +"</td>";
        // tr += "<td>"+ name_expedisi +"</td>";
        // tr += "<td>"+ kabupaten +"</td>";
        // tr += "<td>"+ kecamatan +"</td>";
        tr += "<td>" + code_manifest + "</td>";
        // tr += "<td>" + rw + "</td>";
        // tr += "<td>" + rt + "</td>";
        // tr += "<td>"+ date_schedule +"</td>";

        // tr += "<td>"+ '<img src="<?php echo base_url();?>assets/upload/driver/test.png" witdh="50px">'+"</td>";

        tr += "</tr>";

        $("#data tbody").append(tr);
      }
    } else {
      $("#data tbody").empty();

      var tr = "<tr>";

      tr +=
        "<td colspan='10' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data kosong</span></i></td>";

      tr += "</tr>";

      $("#data tbody").append(tr);
    }
  }

  $("#pagination").on("click", "a", function (e) {
    $("#overlay").fadeIn();

    e.preventDefault();

    var pageno = $(this).attr("data-ci-pagination-page");

    loadPagination(pageno);
  });

  function rupiah(angka) {
    var reverse = angka.toString().split("").reverse().join(""),
      ribuan = reverse.match(/\d{1,3}/g);

    ribuan = ribuan.join(".").split("").reverse().join("");

    return ribuan;
  }
})(jQuery);
