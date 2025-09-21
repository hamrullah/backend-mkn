(function ($) {
  var url = location.href;
  var index = url.search("QcBackOffice");

  ("use strict");
  var linkUrl = "QcBackOffice/getIndex/";

  var param = "";

  var role = "";

  $("#search-queue").on("click", function (e) {
    if ($("#kabupaten").val() != "" && $("#kecamatan").val() != "") {
      $("#overlay").fadeIn();
      linkUrl = "QcBackOffice/filterQcBackOffice/";
      param =
        "state=" +
        $("#state").val() +
        "&kabupaten=" +
        $("#city").val() +
        "&kecamatan=" +
        $("#kecamatan").val();
      $.ajax({
        url: linkUrl,
        type: "get",
        dataType: "json",
        data: param,
        success: function (response) {
          linkUrl = response.url;
          param = response.params;
          role = response.role;
          count_verifikasi = response.kecamatan_verifikasi;
          $("#check-all").prop("checked", false);
          $("#overlay").fadeOut().delay(400);
          setTimeout(function () {
            $("#pagination").html(response.pagination);
            createTable(response.result, response.row, count_verifikasi);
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
                "<td colspan='17' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Not connect, Verify Network.</span></i></td>";
              tr += "</tr>";
            } else if (jqXHR.status == 404) {
              tr = "<tr>";
              tr +=
                "<td colspan='17' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested page not found. [404]</span></i></td>";
              tr += "</tr>";
            } else if (jqXHR.status == 500) {
              tr = "<tr>";
              tr +=
                "<td colspan='17' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Internal Server Error [500].</span></i></td>";
              tr += "</tr>";
            } else if (exception === "parsererror") {
              tr = "<tr>";
              tr +=
                "<td colspan='17' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested JSON parse failed.</span></i></td>";
              tr += "</tr>";
            } else if (exception === "timeout") {
              tr = "<tr>";
              tr +=
                "<td colspan='17' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Time out error.</span></i></td>";
              tr += "</tr>";
            } else if (exception === "abort") {
              tr = "<tr>";
              tr +=
                "<td colspan='17' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Ajax request aborted.</span></i></td>";
              tr += "</tr>";
            } else {
              tr = "<tr>";
              tr +=
                "<td colspan='17' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Uncaught Error. " +
                jqXHR.responseText +
                "</span></i></td>";
              tr += "</tr>";
            }

            $("#data tbody").append(tr);
          }, 500);
        },
      });
    }
  });

  function createTable(result, sno, count_verifikasi) {
    if (result.length > 0) {
      $("#data tbody").empty();
      sno = Number(sno);
      var index;
      var total_COUNT_DRIVER = 0;
      var total_COUNT_KEL = 0;
      var total_COUNT_BO_DRIVER = 0;
      var total_COUNT_BO_KEL = 0;
      var total_ALL_KPM = 0;
      var total_COUNT_FTNOTCOMPLETE = 0;
      var total_COUNT_FTCOMPLETE = 0;

      for (index in result) {
        sno += 1;
        var PROVINSI = result[index].PROVINSI;
        var KABUPATEN = result[index].KABUPATEN;
        var KECAMATAN = result[index].KECAMATAN;
        var KELURAHAN = result[index].KELURAHAN;
        var TARGET_KPM = result[index].TARGET_KPM;
        var TOTAL_KPM_BLMFOTO = result[index].TOTAL_KPM_BLMFOTO;
        var COUNT_DRIVER = result[index].COUNT_DRIVER;
        var COUNT_KEL = result[index].COUNT_KEL;
        var COUNT_BO_DRIVER = result[index].COUNT_BO_DRIVER;
        var COUNT_BO_KEL = result[index].COUNT_BO_KEL;
        var qty_penerima = result[index].qty_penerima;
        var qty_sptjm = result[index].qty_sptjm;
        var qty_diwakilkan = result[index].qty_diwakilkan;
        var count_sptjm = result[index].count_sptjm;
        var count_diwakilkan = result[index].count_diwakilkan;
        var totkpm_complete = TARGET_KPM - TOTAL_KPM_BLMFOTO;
        var totpenerima = totkpm_complete - qty_sptjm;

        con_driver = COUNT_DRIVER != null ? COUNT_DRIVER : "0";
        con_kel = COUNT_KEL != null ? COUNT_KEL : "0";
        con_bodriver = COUNT_BO_DRIVER != null ? COUNT_BO_DRIVER : "0";
        con_bokel = COUNT_BO_KEL != null ? COUNT_BO_KEL : "0";

        total_COUNT_DRIVER += parseInt(con_driver);
        total_COUNT_KEL += parseInt(con_kel);
        total_COUNT_BO_DRIVER += parseInt(con_bodriver);
        total_COUNT_BO_KEL += parseInt(con_bokel);
        total_ALL_KPM += parseInt(TARGET_KPM);
        total_COUNT_FTNOTCOMPLETE += parseInt(TOTAL_KPM_BLMFOTO);
        total_COUNT_FTCOMPLETE += parseInt(totkpm_complete);

        var btn_driver =
          total_COUNT_DRIVER == total_COUNT_BO_DRIVER &&
          total_COUNT_KEL == total_COUNT_BO_KEL &&
          total_ALL_KPM == total_COUNT_FTCOMPLETE
            ? '<button formtarget="_blank" id="btn-bast-bansos' +
              sno +
              '" data-toggle="tooltip" title="Detail" class="btn btn-primary btn-sm">Detail</button>'
            : '<button id="btn-bast-bansos" data-toggle="tooltip" title="Detail" class="btn btn-default btn-sm" disabled>Detail</button>';

        var btn_bast =
          '<button formtarget="_blank" id="btn-bast-bansosa' +
          sno +
          '" name="bastkel" value="' +
          KELURAHAN +
          '" title="Detail" class="btn btn-default" type="submit" class="btn btn-default"><i style="color: blue;" class="fa fa-eye"></i></button>';

        var tr = "<tr>";
        tr += "<td data-field='id' class='no'>" + sno + "</td>";
        tr += "<td class='text-center'>" + KELURAHAN + "</td>";
        tr += "<td class='text-center'>" + TARGET_KPM + "</td>";
        tr += "<td class='text-center'>" + TOTAL_KPM_BLMFOTO + "</td>";
        tr += "<td class='text-center'>" + totkpm_complete + "</td>";
        tr += "<td class='text-center'>" + totpenerima + "</td>";
        tr += "<td class='text-center'>" + qty_diwakilkan + "</td>";
        tr += "<td class='text-center'>" + qty_sptjm + "</td>";
        tr += "<td class='text-center'>" + con_driver + "</td>";
        tr += "<td class='text-center'>" + con_kel + "</td>";
        tr += "<td class='text-center'>" + qty_diwakilkan + "</td>";
        tr += "<td class='text-center'>" + qty_sptjm + "</td>";
        tr += "<td class='text-center'>" + con_bodriver + "</td>";
        tr += "<td class='text-center'>" + con_bokel + "</td>";
        tr += "<td class='text-center'>" + count_diwakilkan + "</td>";
        tr += "<td class='text-center'>" + count_sptjm + "</td>";
        tr += "<td class='text-center'>" + btn_bast + "</td>";
        tr += "</tr>";
        $("#data tbody").append(tr);

        $("#btn-bast-bansosa" + sno).click(function () {
          document.getElementById("add-product").action =
            base_url + "QcBackOffice/getDetailBastNotIn/";
        });
      }

      $("#btn-verifikasi").click(function () {
        bootbox.confirm({
          title: "Verification",
          message: "<b>Verification Data ?<b>",
          buttons: {
            cancel: {
              label: '<i class="fa fa-times"></i> Cancel',
            },
            confirm: {
              label: '<i class="fa fa-check"></i> Confirm',
            },
          },
          callback: function (result) {
            if (result == true) {
              $("#add-product").submit();
            }
          },
        });
        document.getElementById("add-product").action =
          base_url + "QcBackOffice/save_verification/";
      });

      $("#btn-bast-bansos").click(function () {
        document.getElementById("add-product").action =
          base_url + "QcBackOffice/getDetail/";
      });

      $("#totalA").empty();
      var tr = "<table class='table table-striped projects'><thead>";
      tr += "<td width='6%'></td>";
      tr +=
        "<td class='text-center' width='14%'>Total<input type='hidden' name='in_kabupaten' value='" +
        KABUPATEN +
        "'><input type='hidden' name='in_kecamatan' value='" +
        KECAMATAN +
        "'></td>";
      tr += "<td class='text-center' width='7%' >" + total_ALL_KPM + "</td>";
      tr +=
        "<td class='text-center' width='7%' >" +
        total_COUNT_FTNOTCOMPLETE +
        "</td>";
      tr +=
        "<td class='text-center' width='7%' >" +
        total_COUNT_FTCOMPLETE +
        "</td>";
      tr +=
        "<td class='text-center' width='10%' >" +
        total_COUNT_DRIVER +
        "<input type='hidden' name='condriver' value='" +
        total_COUNT_DRIVER +
        "'></td>";
      tr +=
        "<td class='text-center' width='10%' >" +
        total_COUNT_KEL +
        "<input type='hidden' name='conkelurahan' value=''></td>";
      tr +=
        "<td class='text-center' width='14%' >" +
        total_COUNT_BO_DRIVER +
        "<input type='hidden' name='conbodriver' value=''></td>";
      tr +=
        "<td class='text-center' width='14%' >" +
        total_COUNT_BO_KEL +
        "<input type='hidden' name='conbokel' value=''></td>";
      tr += "<td class='text-center' width='6%' ></td>";
      tr += "</thead></table><br>";
      $("#totalA").append(tr);

      if (count_verifikasi != 0) {
        document.getElementById("btn-verifikasi").disabled = true;
        document.getElementById("btn-download").disabled = false;
        document.getElementById("btn-bast-bansos").disabled = false;
      } else {
        if (
          total_COUNT_DRIVER == total_COUNT_BO_DRIVER &&
          total_COUNT_KEL == total_COUNT_BO_KEL &&
          total_ALL_KPM == total_COUNT_FTCOMPLETE
        ) {
          document.getElementById("btn-verifikasi").disabled = false;
          document.getElementById("btn-download").disabled = true;
          document.getElementById("btn-bast-bansos").disabled = false;
        }
      }
    } else {
      $("#data tbody").empty();
      var tr = "<tr>";
      tr +=
        "<td colspan='10' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data empty</span></i></td>";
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
})(jQuery);
