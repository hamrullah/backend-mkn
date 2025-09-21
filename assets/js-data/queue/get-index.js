(function ($) {
    "use strict";

    $("#label").autocomplete({
      source: "Driver/search",

      select: function (event, ui) {
        $('[name="label"]').val(ui.item.label);
      },
    });

    var linkUrl = "Queue/getIndex/";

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

      linkUrl = "Queue/search_data/";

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
        let button_delete;
        for (index in result) {
          var id = result[index].id;

          var truck_id = result[index].truck_id;

          var driver_id = result[index].driver_id;

          var queue_no = result[index].queue_no;

          var image = result[index].image;

          var created_date = result[index].created_date;
          var updated_date = result[index].updated_date;
          var create_user = result[index].create_user;
          var update_user = result[index].update_user;
          var status = result[index].status;
          var qty = result[index].qty;
          var warehouse_id = result[index].warehouse_id;
          var name_driver = result[index].name_driver;
          var phone_driver = result[index].phone_driver;
          var no_police = result[index].no_police;
          var code_warehouse = result[index].code_warehouse;
          var name_warehouse = result[index].name_warehouse;
          var expedition = result[index].expedition;
          var queue_date = result[index].queue_date;
          var provinsi = result[index].provinsi;
          var ket_status = '';

          if(status == 1){
            ket_status = 'Di Proses';
            button_delete =
            '<a data-toggle="modal" data-target="#konfirmasi_hapus" data-href="Queue/deleteQueue/?id=' +
            id +
            '" data-message="Are you sure you want to delete " data-name="' +
            queue_no +
            '" style="margin-left: 5px;" >' +
            '<button data-toggle="tooltip" title="delete" class="btn btn-default btn-sm">' +
            '<i class="fa fa-times" style="color: blue;"></i>' +
            "</button>" +
            "</a>";
          }else if(status == 2){
            ket_status = 'Selesai';
            button_delete =
            '<a data-toggle="modal" data-target="#konfirmasi_hapus" data-href="Queue/deleteQueue/?id=' +
            id +
            '" data-message="Are you sure you want to delete " data-name="' +
            queue_no +
            '" style="margin-left: 5px;" >' +
            '<button data-toggle="tooltip" title="delete" class="btn btn-default btn-sm">' +
            '<i class="fa fa-times" style="color: blue;"></i>' +
            "</button>" +
            "</a>";
          }else{
            ket_status = 'Cancel';
            button_delete= `<button type="button"  title="delete" class="btn btn-default btn-sm" data-toggle="modal" data-target="#myModalAntrianCancel">
              <i class="fa fa-times" style="color: blue;"></i>
            </button>`
          }


          sno += 1;

          var tr = "<tr>";

          tr += "<td data-field='id' class='no'>" + sno + "</td>";
          tr += "<td>"+ queue_date +"</td>";
          tr +=
            "<td>" + queue_no.substring(0,queue_no.length-5) + "</td>";

          tr += "<td>"+ no_police +"</td>";

          tr += "<td>"+ name_driver +"</td>";
          tr += "<td>" + name_warehouse + "</td>";
          tr += "<td>" + expedition + "</td>";
          tr += "<td>" + provinsi + "</td>";
          tr += "<td>" + ket_status + "</td>";
          tr += "<td>" + qty + "</td>";
          tr += "<td>" + button_delete + "</td>";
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
    $("#konfirmasi_hapus").on("show.bs.modal", function (event) {
      var button = $(event.relatedTarget);
      var message = button.data("message");
      var name = button.data("name");
      var href = button.data("href");
      var modal = $(this);
      modal.find("#modal-message").text(message);
      modal.find("#modal-name").text(name);
      $("#hapus_data").attr("href", href);
    });

    function rupiah(angka) {
      var reverse = angka.toString().split("").reverse().join(""),
        ribuan = reverse.match(/\d{1,3}/g);

      ribuan = ribuan.join(".").split("").reverse().join("");

      return ribuan;
    }
  })(jQuery);
