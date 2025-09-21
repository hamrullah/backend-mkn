(function ($) {
    "use strict";
const linkUrl  = base_url + "BastPengiriman/getDetailBast";

loadData();

function loadData() {
    let id = $("#idBast").data('id');
    console.log(linkUrl);
    $.ajax({
        url: linkUrl,
        type: "post",
        data:{
            id : id
        },
        dataType: "json",
        success: function (response) {
            let res = response.result;
            $("#bastdownload").attr("href", `${base_url}BastPengiriman/pdfBast/?id=${res.id}`)
            $('#qtyBast').val(res.qty);
            $('#namewh').val(res.name_warehouse);
            $('#codebast').val(res.code_bast);
            $('#kecamatan').val(res.kecamatan);
            $('#kelurahan').val(res.kelurahan);
            $('#kabupaten').val(res.kabupaten);

            $('#type_send').val(res.type_send);
            $('#driver').val(res.name_driver);
            $('#truck').val(res.no_police);
        },
        error: function (jqXHR, exception) {

        },
    });
}


})(jQuery);
