(function ($) {
  "use strict";

  $("#label").autocomplete({
    source: "Driver/search",

    select: function (event, ui) {
      $('[name="label"]').val(ui.item.label);
    },
  });

  var linkUrl = "BastRw/getIndex/";

  var param = "";

  var role = "";

  callIndex();

  function callIndex() {
    $("#overlay").fadeIn();

    loadPagination(0);
  }

  $("#filter-manifest").on("click", function (e) {
    if ($("#code_manifest").val() != "" && $("#id_filter").val() != "") {
      $("#overlay").fadeIn();

      linkUrl = "BastRw/filterManifest/";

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
              "<td colspan='11' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Not connect, Verify Network.</span></i></td>";
            tr += "</tr>";
          } else if (jqXHR.status == 404) {
            tr = "<tr>";
            tr +=
              "<td colspan='11' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested page not found. [404]</span></i></td>";
            tr += "</tr>";
          } else if (jqXHR.status == 500) {
            tr = "<tr>";
            tr +=
              "<td colspan='11' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Internal Server Error [500].</span></i></td>";
            tr += "</tr>";
          } else if (exception === "parsererror") {
            tr = "<tr>";
            tr +=
              "<td colspan='11' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested JSON parse failed.</span></i></td>";
            tr += "</tr>";
          } else if (exception === "timeout") {
            tr = "<tr>";
            tr +=
              "<td colspan='11' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Time out error.</span></i></td>";
            tr += "</tr>";
          } else if (exception === "abort") {
            tr = "<tr>";
            tr +=
              "<td colspan='11' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Ajax request aborted.</span></i></td>";
            tr += "</tr>";
          } else {
            tr = "<tr>";
            tr +=
              "<td colspan='11' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Uncaught Error. " +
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
        var bastRw = result[index].bast_rw;
        var kabupaten = result[index].kabupaten;
        var kecamatan = result[index].kecamatan;
        var kelurahan = result[index].kelurahan;
        var no_rw = result[index].no_rw;
        var total_kpm = result[index].total_kpm;
        var kpm_terima = result[index].kpm_sudah;
        var kpm_belum = result[index].kpm_belum;
        var is_complete = result[index].is_complete;
        var sptjm = result[index].sptjm;
        var bast = result[index].bast;
        var ket = "";
        if (is_complete == 0) {
          ket = "Belum Complete";
        } else {
          ket = "Sudah Complete";
        }

        var button_edit =
          '<a href="BastRw/getBastRw/?id=' +
          id +
          '" style="margin-left: 5px;" >' +
          '<button data-toggle="tooltip" title="view List" class="btn btn-default btn-sm">' +
          '<i class="nav-icon fas fa-edit" style="color: blue;"></i>' +
          "</button>" +
          "</a>";
        sno += 1;
        var tr = "<tr>";
        tr += "<td data-field='id' class='no'>" + sno + "</td>";
        tr +=
          "<td><a href='BastRw/getBastRw/?id=" +
          id +
          "'>" +
          bastRw +
          "</a></td>";

        tr += "<td>" + kabupaten + "</td>";
        tr += "<td>" + kecamatan + "</td>";
        tr += "<td>" + kelurahan + "</td>";
        tr += "<td>" + no_rw + "</td>";
        tr += "<td align='right'>" + total_kpm + "</td>";
        tr += "<td align='right'>" + kpm_terima + "</td>";
        tr += "<td align='right'>" + kpm_belum + "</td>";
        tr += "<td align='right'>" + sptjm + "</td>";
        tr += "<td align='right'>" + bast + "</td>";
        tr += "<td>" + ket + "</td>";
        tr += "<td>" + button_edit + "</td>";
        tr += "</tr>";

        $("#data tbody").append(tr);
      }
    } else {
      $("#data tbody").empty();

      var tr = "<tr>";

      tr +=
        "<td colspan='11' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data kosong</span></i></td>";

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
