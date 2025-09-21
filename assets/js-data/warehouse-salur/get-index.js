(function ($) {
  "use strict";

  var linkUrl = "WarehouseSalur/getIndex/";
  var param = "";
  var role = "";
  callIndex();

  function callIndex() {
    $("#overlay").fadeIn();
    loadPagination(0);
  }

  $("#filter-button").on("click", function (e) {
    if ($("#filter-value").val() != "") {
      $("#overlay").fadeIn();
      linkUrl = "WarehouseSalur/getIndex/";
      param =
        "value=" +
        $("#filter-value").val() +
        "&param=" +
        $("#filter-params").val();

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
          createTable(response.result, response.row, response.warehouse);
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

  function createTable(result, sno, warehouse) {
    if (result.length > 0) {
      sno = Number(sno);
      $("#data tbody").empty();
      var index;
      for (index in result) {
        sno += 1;
        var id          = result[index].id;
        var code_warehouse    = result[index].code_warehouse;
        var name_warehouse = result[index].name_warehouse;
        var date_plan = result[index].date_plan;
        var totalkpm = result[index].totalkpm;
        var salur_plan = result[index].salur_plan;
        var totalsalur = result[index].totalsalur;


        var tr = "<tr data-id='"+id+"'>";
        tr += "<td data-field='id' class='no'>" + code_warehouse + "</td>";
        tr += "<td>" + name_warehouse + "</td>";
        tr += "<td style='padding-left: 1.5em !important;'>" + date_plan + "</td>";
        tr += "<td>" + totalkpm + "</td>";
        tr += "<td>" + salur_plan + "</td>";
        tr += "<td ><span class='span-email caption' data-id='"+id+"'>"+totalsalur+"</span></td>";
        // tr += "<td>" + button_edit + button_delete + "</td>";
        tr += "</tr>";
        $("#data tbody").append(tr);
      }
       // $.ajaxSetup({
        //   type:"get",
        //   cache:false,
        //   dataType: "json"
        // })

        $(document).on("click","td",function(){
          $(this).find("span[class~='caption']").hide();
          $(this).find("input[class~='editor']").fadeIn().focus();
         });


        $(document).on("keydown",".editor",function(e){
          $(this).val($(this).val().toUpperCase());
            if(e.keyCode==13){
            var target=$(e.target);
            var value =target.val();
            var id    =target.attr("data-id");
            var data    ={id:id,value:value};
            if(target.is(".field-priority")){
              data.modul="priority";
            }else if(target.is(".field-email")){
              data.modul="name_warehouse";
              }

        $.ajax({
          cache:false,
          type: "get",
          dataType: "json",
          data:data,
          url:base_url+"WarehouseSalur/updatekolom",
          success: function(response){

            // alert(response.messages_data);
            if (response.messages_data == "BERHASIL UPDATE DUA GUDANG" || response.messages_data == "BERHASIL UPDATE SATU GUDANG" || response.messages_data == "BERHASIL UPDATE PRORITY") {
                // alert(response.messages_data);
                target.hide();
                target.siblings("span[class~='caption']").html(value).fadeIn();
            } else if (response.messages_data == "CODE WAREHOUSE TIDAK DITEMUKAN"){
              // alert(response.messages_data);
              bootbox.alert({
                  title: "Notifikasi",
                  message: "CODE WAREHOUSE YAMG ANDA INPUTKAN SALAH<br><br><br> NOTE : Untuk Gudang Multiple Pastikan Menggunakan Space Untuk Jarak Setiap Code Gudang",
              });
                // target.hide();
                // target.siblings("span[class~='caption']").html(value).fadeIn();
            } else{

              bootbox.alert({
                  title: "Notifikasi",
                  message: "<h1>REFRESH HALAMAN DAN TEKAN CTRL+SHIFT+R(WINDOWS)/COMMAND+SHIFT+R(MAC)<h1>",
              });


            }

          }
        })

        }

        });

    } else {
      $("#data tbody").empty();
      var tr = "<tr>";
      tr +=
        "<td colspan='12' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data empty</span></i></td>";
      tr += "</tr>";
      $("#data tbody").append(tr);
    }
  }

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

  $("#pagination").on("click", "a", function (e) {
    $("#overlay").fadeIn();

    e.preventDefault();

    var pageno = $(this).attr("data-ci-pagination-page");

    loadPagination(pageno);
  });


})(jQuery);
