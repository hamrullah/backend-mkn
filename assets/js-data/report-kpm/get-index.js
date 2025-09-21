(function ($) {
  "use strict";

  $("#label").autocomplete({
    source: "Driver/search",

    select: function (event, ui) {
      $('[name="label"]').val(ui.item.label);
    },
  });

  var linkUrl = "ReportKpm/getIndex/";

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
    if ($("#code_manifest").val() != "" && $("#id_filter").val() != "") {
      $("#overlay").fadeIn();

      linkUrl = "Manifest/filterManifest/";

      //param = 'payment_status=' + $('#payment_status').val() + '&payment_method=' + $('#payment_method').val();
      param =
        "value=" +
        $("#code_manifest").val() +
        "&param=" +
        $("#id_filter").val();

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

        var driver_id = result[index].driver_id;

        var name_driver = result[index].name_driver;

        var phone_driver = result[index].phone_driver;

        var warehouse_id = result[index].warehouse_id;

        var name_warehouse = result[index].name_warehouse;
        var expedisi_id = result[index].expedisi_id;
        var name_expedisi = result[index].name_expedisi;
        var truck_id = result[index].truck_id;
        var no_police = result[index].no_police;
        var capacity = result[index].capacity;
        var merk_truck = result[index].merk_truck;
        var schedule_id = result[index].schedule_id;
        var korlap_id = result[index].korlap_id;
        var name_korlap = result[index].name_korlap;
        var phone_korlap = result[index].phone_korlap;
        var kabupaten = result[index].kabupaten;
        var kecamatan = result[index].kecamatan;
        var kelurahan = result[index].kelurahan;
        var rw = result[index].rw;
        var rt = result[index].rt;
        var qty_manifest = result[index].qty_manifest;
        var status_manifest = result[index].status_manifest;
        var date_manifest = result[index].date_manifest;
        var date_schedule = result[index].date_schedule;
        var status_schedule = result[index].status_schedule;
        var code_manifest = result[index].code_manifest;
        var bast_detail = result[index].bast_detail;
        var imageCom = result[index].imageCom;
        var imageNotCom = result[index].imageNotCom;
        var countSptjm = result[index].countSptjm;
        var countBast = result[index].countBast;
        var total_kpm = result[index].total_kpm;
        //var persen = result[index].persen;

        var persen = (imageCom / total_kpm) * 100;

        var ket_status = "";
        if (status_manifest == 1) {
          ket_status = "Diproses";
        } else if (status_manifest == 2) {
          ket_status = "Diterima Korlap";
        } else if (status_manifest == 3) {
          ket_status = "Dikirim";
        } else if (status_manifest == 4) {
          ket_status = "Selesai";
        } else {
          ket_status = "o";
        }

        var button_edit =
          '<a href="ReportKpm/getBansosMtg/?id=' +
          id +
          '" style="margin-left: 5px;" >' +
          '<button data-toggle="tooltip" title="view List" class="btn btn-default btn-sm">' +
          '<i class="nav-icon fas fa-edit" style="color: blue;"></i>' +
          "</button>" +
          "</a>";

        var button_delete =
          '<a data-toggle="modal" data-target="#konfirmasi_hapus" data-href="Driver/deleteDriver/?id=' +
          id +
          '" data-message="Are you sure want to delete driver ' +
          name_driver +
          '?"  data-name="' +
          name_driver +
          '" style="margin-left: 5px;" >' +
          '<button data-toggle="tooltip" title="delete" class="btn btn-default btn-sm">' +
          '<i class="fa fa-times" style="color: blue;"></i>' +
          "</button>" +
          "</a>";

        sno += 1;

        var tr = "<tr>";

        tr += "<td data-field='id' class='no'>" + sno + "</td>";

        // tr +=
        //   "<td align='center'><a href='Manifest/getBansosMtg/?id=" +
        //   id +
        //   "'>" +
        //   code_manifest +
        //   "</a></td>";

        // tr += "<td>"+ no_police +"</td>";

        // tr += "<td>"+ name_korlap +"</td>";
        // tr += "<td>"+ name_warehouse +"</td>";
        // tr += "<td>"+ name_expedisi +"</td>";
        tr += "<td>" + kabupaten + "</td>";
        tr += "<td>" + kecamatan + "</td>";
        tr += "<td align='center'>" + kelurahan + "</td>";
        // tr += "<td>" + rt + "</td>";
        tr += "<td align='center'>" + total_kpm + "</td>";
        tr += "<td align='center'>" + imageCom + "</td>";
        tr += "<td align='center'>" + imageNotCom + "</td>";
        tr += "<td align='center'>" + countSptjm + "</td>";
        tr += "<td align='center'>" + countBast + "</td>";

        // tr += "<td>"+ '<img src="<?php echo base_url();?>assets/upload/driver/test.png" witdh="50px">'+"</td>";

        tr += "<td align='center'>" + persen.toFixed(2) + "%</td>";
        tr += "<td align='center'>" + button_edit + "</td>";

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
