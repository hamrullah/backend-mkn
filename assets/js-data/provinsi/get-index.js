(function ($) {
    "use strict";
    setTimeout(function() {
        $("div.alert").remove();
    }, 5000);
    let linkUrl = base_url + "Provinsi/getIndex?";
    let param;

    callIndex();

    function callIndex() {
        $("#overlay").fadeIn();
        loadPagination(0);
    }

    $("#filter-button").on("click", function(e) {
       
            $("#overlay").fadeIn();
            linkUrl = base_url + "Provinsi/getIndex?";
            param = "paramx=" + $("#filter-params").val();
            loadPagination(0);
    });

    $("#btnDelete").on("click", function(e) {
        e.preventDefault();
        $('#btnDelete').text('Delete...');
        $('#btnDelete').attr('disabled', true);

        let url;
        url = base_url + "Provinsi/updateProvinsi";
        let formData = new FormData($('#formHapus')[0]);
        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "JSON",
            success: function (res) {
               console.log('res',res.status)
           // if (res.status == 200) {
                Swal.fire(
                'Delete Data',
                'Sukses',
                'success'
                )
                $('#DeleteBastModal').modal('hide');
                callIndex();
            //} 

            $('#btnDelete').text('Delete');
            $('#btnDelete').attr('disabled', false);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                Swal.fire(
                    'Gagal',
                    'Delete Data',
                    'error'
                );
                $('#btnDelete').text('Delete');
                $('#btnDelete').attr('disabled', false);
            }
        });
    });

    function loadPagination(pagno) {
        $.ajax({
            url: linkUrl + pagno,
            type: "get",
            dataType: "json",
            data: param,
            success: function(response) {
                linkUrl = response.url;
                param = response.params;
                $("#overlay").fadeOut().delay(400);
                setTimeout(function() {
                    $("#pagination").html(response.pagination);
                    createTable(response.result, response.row);
                }, 500);
            },

            error: function(jqXHR, exception) {
                $("#overlay").fadeOut().delay(400);
                setTimeout(function() {
                    $("#data tbody").empty();
                    let tr = "";
                    if (jqXHR.status === 0) {
                        tr = `<tr>
                                <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Not connect, Verify Network.</span></i></td>
                            </tr>`;
                    } else if (jqXHR.status == 404) {
                        tr = `<tr>
                                <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested page not found. [404]</span></i></td>
                            </tr>`;
                    } else if (jqXHR.status == 500) {
                        tr = `<tr>
                                <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Internal Server Error [500].</span></i></td>
                            </tr>`
                    } else if (exception === "parsererror") {
                        tr = `<tr>
                                <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested JSON parse failed.</span></i></td>
                            </tr>`;
                    } else if (exception === "timeout") {
                        tr = `<tr>
                                <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Time out error.</span></i></td>
                            </tr>`;
                    } else if (exception === "abort") {
                        tr = `<tr>
                                <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Ajax request aborted.</span></i></td>
                            </tr>`;
                    } else {
                        tr = `<tr>
                                <td colspan='12' class='text-center' > <i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Uncaught Error. ${jqXHR.responseText}</span></i></td>
                                </tr>`;
                    }
                    $("#data tbody").append(tr);
                }, 500);
            },
        });
    }

    function createTable(result, sno) {
        let tr;
        if (result.length > 0) {
            sno = Number(sno);
            $("#data tbody").empty();
            let index;
            for (index in result) {
                let id = result[index].id;
                let fullname = result[index].fullname;
                let expedition = result[index].expedition;
                let expedition_id= result[index].expedition_id;
                
                let button_delete_ok =`<button  data-toggle="modal" data-target="#DeleteBastModal" class="delete_data btn btn-sm btn-default" type="button" title="Delete Bast" data-id='${id}' data-expedition='${expedition}' data-expedition_id='${expedition_id}'><i class="fas fa-edit"  style="color: red;"></i></button>`;
                sno += 1;
                tr = `<tr>
                            <td align="center">${sno}</td>
                            <td>${fullname}</td>
                            <td>${expedition}</td>
                            <td>${button_delete_ok}</td>
                        </tr>`;
                $("#data tbody").append(tr);
            }
        } else {
            $("#data tbody").empty();
            tr = `<tr>
                    <td colspan='12' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data kosong</span></i></td>
                </tr>`;
            $("#data tbody").append(tr);
        }
    }


    $("#pagination").on("click", "a", function(e) {
        $("#overlay").fadeIn();

        e.preventDefault();

        let pageno = $(this).attr("data-ci-pagination-page");

        loadPagination(pageno);
    });

})(jQuery);
