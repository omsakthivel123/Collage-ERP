$(document).ready(function () {

    /* ---------------------------------------------
       SET CURRENT DATE
    --------------------------------------------- */
    var Today = new Date();
    var Day = ("0" + Today.getDate()).slice(-2);
    var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
    var Year = Today.getFullYear();
    var CurrentDate = Year + "-" + Month + "-" + Day;

    $("#Admission_Date").val(CurrentDate);



    /* ---------------------------------------------
       LOAD DEPARTMENT, SECTION, BATCH
    --------------------------------------------- */
    $.ajax({
        url: baseurl + "Master/Department",
        type: "POST",
        success: function (response) {

            let ResponseData = {};

            try {
                ResponseData = JSON.parse(response);
            } catch (e) {
                return;
            }

            let Department_Details = ResponseData.Department_Detail || [];
            let Section_Details = ResponseData.Section_Detail || [];
            let Batch_Details = ResponseData.Batch_Detail || [];

            let SelectedDepartment = "<?php echo $Student_Details->Department ?? ''; ?>";
            let SelectedSection = "<?php echo $Student_Details->Section ?? ''; ?>";
            let SelectedBatch = "<?php echo $Student_Details->Batch ?? ''; ?>";

            $("#Department").html(`<option value="">Select Department</option>`);
            $("#Section").html(`<option value="">Select Section</option>`);
            $("#Batch").html(`<option value="">Select Batch</option>`);

            Department_Details.forEach(function (item) {
                let selected = item.Department == SelectedDepartment ? "selected" : "";
                $("#Department").append(
                    `<option value="${item.Department}" ${selected}>${item.Department}</option>`
                );
            });

            Section_Details.forEach(function (item) {
                let selected = item.Section == SelectedSection ? "selected" : "";
                $("#Section").append(
                    `<option value="${item.Section}" ${selected}>${item.Section}</option>`
                );
            });

            Batch_Details.forEach(function (item) {
                let selected = item.Batch == SelectedBatch ? "selected" : "";
                $("#Batch").append(
                    `<option value="${item.Batch}" ${selected}>${item.Batch}</option>`
                );
            });
        },
    });

    $.ajax({
        url: baseurl + "Master/Course_Type",
        type: "POST",
        success: function (response) {

            var ResponseData = JSON.parse(response);
            var Course_Type_Details = ResponseData.Course_Type_Detail || [];
            var Selected_Course_Type = "<?php echo $Faculty_Details->Course_Type ?? ''; ?>";

            $("#Course_Type").html(`<option value="">Select Type</option>`);

            Course_Type_Details.forEach(function (item) {
                var selected = item.Course_Type == Selected_Course_Type ? "selected" : "";
                $("#Course_Type").append(
                    `<option value="${item.Course_Type}" ${selected}>${item.Course_Type}</option>`
                );
            });
        },
    });



    /* ---------------------------------------------
       ON COURSE TYPE CHANGE → LOAD COURSE, SEMESTER, BATCH
    --------------------------------------------- */
    $("#Course_Type").on("change", function () {

        var Course_Type = $("#Course_Type").val();
        var Department = $("#Department").val();

        $.ajax({
            url: baseurl + "Master/Course",
            type: "POST",
            data: { Course_Type, Department },

            success: function (response) {

                var ResponseData = JSON.parse(response);

                var Course_Details = ResponseData.Course_Detail || [];
                var Semester_Details = ResponseData.Semester_Details || [];
                var Batch_Details = ResponseData.Batch_Details || [];

                var Selected_Course = "<?php echo $Faculty_Details->Course ?? ''; ?>";
                var Selected_Semester = "<?php echo $Faculty_Details->Semester ?? ''; ?>";
                var Selected_Batch = "<?php echo $Faculty_Details->Batch ?? ''; ?>";

                $("#Course").html(`<option value="">Select Course</option>`);
                $("#Semester").html(`<option value="">Select Semester</option>`);
                $("#Batch").html(`<option value="">Select Batch</option>`);

                Course_Details.forEach(function (item) {
                    var selected = item.Course_Code == Selected_Course ? "selected" : "";
                    $("#Course").append(
                        `<option value="${item.Course_Code}" ${selected}>${item.Course_Code}</option>`
                    );
                });

                Semester_Details.forEach(function (item) {
                    var selected = item.Semester == Selected_Semester ? "selected" : "";
                    $("#Semester").append(
                        `<option value="${item.Semester}" ${selected}>${item.Semester}</option>`
                    );
                });

                Batch_Details.forEach(function (item) {
                    var selected = item.Batch == Selected_Batch ? "selected" : "";
                    $("#Batch").append(
                        `<option value="${item.Batch}" ${selected}>${item.Batch}</option>`
                    );
                });
            },
        });
    });




    /* ---------------------------------------------
       STUDENT LIST PAGE – ON DEPARTMENT CHANGE
    --------------------------------------------- */
    var Page_Name = $("#Page_Name").val();

    if (Page_Name == "Student_List_Page") {

        $("#Department").on("change", function () {

            var Department = $("#Department").val();

            // Always clear dependent fields first
            $("#Course").html(`<option value="">Select Course</option>`);
            $("#Course_Type").html(`<option value="">Select Type</option>`);
            $("#Batch").html(`<option value="">Select Batch</option>`);
            $("#Semester").html(`<option value="">Select Semester</option>`);

            $.ajax({
                url: baseurl + "Master/Course",
                type: "POST",
                data: { Department },

                success: function (response) {

                    var ResponseData = JSON.parse(response);
                    var Course_Details = ResponseData.All_Course_Detail || [];

                    Course_Details.forEach(function (item) {
                        $("#Course").append(
                            `<option value="${item.Course}">${item.Course}</option>`
                        );
                    });

                    // Load fresh Course Types
                    $.ajax({
                        url: baseurl + "Master/Course_Type",
                        type: "POST",
                        success: function (response) {

                            var ResponseData = JSON.parse(response);
                            var Course_Type_Details = ResponseData.Course_Type_Detail || [];

                            Course_Type_Details.forEach(function (item) {
                                $("#Course_Type").append(
                                    `<option value="${item.Course_Type}">${item.Course_Type}</option>`
                                );
                            });
                        },
                    });

                },
            });
        });
    }

});
