$(document).ready(function () {


    var Lcode = $("#Campus_ID").val();

    if (Lcode === "") {
        swal({
            title: "No School Selected!",
            type: "warning",
            text: "Your account has no assigned school. Please select one.",
            showCloseButton: true,
            confirmButtonClass: "btn btn-warning",
            confirmButtonText: "OK"
        });
    } 

    $("#Update_Location_Btn").on("click", function () {
        var Compus = $("#Campus_ID").val();

        $.ajax({
            url: baseurl + "IT/Update_Location",
            type: "POST",
            data: { Compus: Compus },
            success: function (response) {
                var data = JSON.parse(response);
                if (data.status == "success") {
                    location.reload();
                }
            }
        });
    });

});
$(document).ready(function () {

    // all your logic here
    console.log('IT.js loaded - NEW VERSION');

});
