(function ($) {
    "use strict";
  
    $("#label").autocomplete({
      source: "Arko/search",
  
      select: function (event, ui) {
        $('[name="label"]').val(ui.item.label);
      },
    });
  
    var linkUrl = "Pkh/getIndex/";
  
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
  
        linkUrl = "Pkh/search_data/";
  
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
      var tr = "";
  
      $.ajax({
        url: linkUrl + pagno,
  
        type: "get",
  
        dataType: "json",
  
        data: param,
  
        success: function (response) {
          if (response == "31") {
            $("#overlay").fadeOut().delay(400);
            $("#data tbody").empty();
            tr = "<tr>";
  
            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data kosong</span></i></td>";
  
            tr += "</tr>";
            $("#data tbody").append(tr);
          } else {
            linkUrl = response.url;
  
            param = response.params;
  
            $("#overlay").fadeOut().delay(400);
  
            setTimeout(function () {
              $("#pagination").html(response.pagination);
  
              createTable(response.result, response.row);
            }, 500);
          }
        },
  
        error: function (jqXHR, exception) {
          $("#overlay").fadeOut().delay(400);
  
          setTimeout(function () {
            $("#data tbody").empty();
  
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
  
          var name_pkh = result[index].name_pkh;
  
          var phone = result[index].phone;
  
          var created_date = result[index].created_date;
  
          var updated_date = result[index].updated_date;
  
          var provinsi = result[index].provinsi;
          
          var provinsi_data = '';
          if (provinsi != null) {
              provinsi_data = provinsi;
          }
  
          
  
          var button_edit =
            '<a href="Pkh/edit/?id=' +
            id +
            '" style="margin-left: 5px;" >' +
            '<button data-toggle="tooltip" title="edit" class="btn btn-default btn-sm">' +
            '<i class="nav-icon fas fa-edit" style="color: blue;"></i>' +
            "</button>" +
            "</a>";
  
          var button_korlap =
            '<a href="Arko/addKorlap/?id=' +
            id +
            '" style="margin-left: 5px;" >' +
            '<button data-toggle="tooltip" title="Tambah Korlap" class="btn btn-default btn-sm">' +
            '<i class="fa fa-users" style="color: blue;"></i>' +
            "</button>" +
            "</a>";
  
          var button_arko =
            '<a href="Pkh/addArkoArea/?id=' +
            id +
            '" style="margin-left: 5px;" >' +
            '<button data-toggle="tooltip" title="Tambah PKH Area" class="btn btn-default btn-sm">' +
            '<i class="fa fa-map" style="color: blue;"></i>' +
            "</button>" +
            "</a>";
  
          var button_delete =
            '<a data-toggle="modal" data-target="#konfirmasi_hapus" data-href="Pkh/deleteArko/?id=' +
            id +
            '" data-message="Are you sure want to delete Arko ' +
            name_pkh +
            '?"  data-id="' +
            id +
            '" style="margin-left: 5px;" >' +
            '<button data-toggle="tooltip" title="delete" class="btn btn-default btn-sm">' +
            '<i class="fa fa-times" style="color: blue;"></i>' +
            "</button>" +
            "</a>";
  
          sno += 1;
  
          var tr = "<tr>";
  
          tr += "<td data-field='id' class='no'>" + sno + "</td>";
  
          tr += "<td>" + name_pkh + "</td>";
  
          tr += "<td>" + phone + "</td>";
  
          tr += "<td>" + provinsi_data + "</td>";
  
          tr += "<td>" + created_date + "</td>";
  
          tr +=
            "<td>" +
            button_edit +
            button_arko +
            button_delete +
            "</td>";
  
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
  })(jQuery);
  