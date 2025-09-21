(function ($) {
  "use strict";

  $("#label").autocomplete({
    source: "Driver/search",

    select: function (event, ui) {
      $('[name="label"]').val(ui.item.label);
    },
  });

  var linkUrl = "ReportInCom/getIndex/";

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

      linkUrl = "ReportNon/filterManifest/";

      //param = 'payment_status=' + $('#payment_status').val() + '&payment_method=' + $('#payment_method').val();
      param =
        "value=" +
        $("#date_schedule").val();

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
        const months = ["JAN", "FEB", "MAR","APR", "MAY", "JUN", "JUL", "AUG", "SEP", "OCT", "NOV", "DEC"];
        var date_manifest = result[index].date_manifest;
        var code_manifest = result[index].code_manifest;
        var bast_detail = result[index].bast_detail;
        var status_bast_detail = result[index].status_bast_detail;
        var tgl_complete = result[index].tgl_complete;
        var tgl_sptjm = result[index].tgl_sptjm;
        var name_korlap = result[index].name_korlap;
        var kabupaten = result[index].kabupaten;
        var kecamatan = result[index].kecamatan;
        var kelurahan = result[index].kelurahan;
        var no_rw = result[index].no_rw;
        var no_rt = result[index].no_rt;
        var qty = result[index].qty;
        var terupload = result[index].terupload;
        var belum = result[index].belum;
        var upload_kpm = result[index].upload_kpm;
        var value_sptjm = result[index].value_sptjm;

        let tgl_manifest = new Date(date_manifest);
        let tgl_manifest_ok = tgl_manifest.getDate() + "-" + months[tgl_manifest.getMonth()];

        let tgl_up = new Date(upload_kpm);
        let tgl_up_ok = tgl_up.getDate() + "-" + months[tgl_up.getMonth()] + " "+ tgl_up.getHours() + ":" + tgl_up.getMinutes();


        var tgl_upload_new = '';
          if (upload_kpm == '') {
             tgl_upload_new = '';
          }else{
            tgl_upload_new = tgl_up_ok;
          }


        let tgl_sp = new Date(tgl_sptjm);
        let tgl_sp_ok = tgl_sp.getDate() + "-" + months[tgl_sp.getMonth()];

        sno += 1;
          var sptjm_tgl_new = '';
          if (tgl_sptjm == '') {
             sptjm_tgl_new = '';
          }else{
            sptjm_tgl_new = tgl_sp_ok;
          }
        var tr = "<tr>";

        tr += "<td data-field='id' class='no'>" + sno + "</td>";

        tr += "<td>" + tgl_manifest_ok + "</td>";
        tr += "<td>" + code_manifest + "</td>";
        tr += "<td>" + bast_detail + "</td>";
        tr += "<td>" + kelurahan + "</td>";
        tr += "<td>" + no_rw + "</td>";
        tr += "<td>" + no_rt + "</td>";
        tr += "<td>" + qty + "</td>";
        tr += "<td>" + terupload + "</td>";
        tr += "<td>" + tgl_upload_new + "</td>";
        tr += "<td>" + belum + "</td>";
        tr += "<td>" + name_korlap + "</td>";
        tr += "<td>" + value_sptjm + "</td>";
        tr += "<td>" + sptjm_tgl_new + "</td>";
       
       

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
