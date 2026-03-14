$(document).ready(function () {

    var Today = new Date();
    var Day = ("0" + Today.getDate()).slice(-2);
    var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
    var Year = Today.getFullYear();
    var CurrentDate = Year + "-" + Month + "-" + Day;

    $("#Date").val(CurrentDate);

    let Page_Name = $("#Page_Name").val();

    if (Page_Name == "Student_Fees_List_Page") {


        $.ajax({
            url: baseurl + "Student/FeedBack_Semester",
            type: "POST",
            dataType: "json",

            success: function (response) {

                $("#Semester").empty();
                $("#Semester").append('<option value="">Select Semester</option>');

                if (response && response.length > 0) {

                    response.forEach(function (item) {
                        $("#Semester").append(
                            '<option value="' + item.Semester + '">' +
                            item.Semester +
                            '</option>'
                        );
                    });

                }

            }
        });


        // ================= SEMESTER CHANGE → SUBJECT LOAD =================
        $("#Semester").on("change", function () {

            let Semester = $(this).val();

            if (Semester === "") return;

            $("#Subject_Name").empty().append('<option value="">Select Subject</option>');
            $("#Staff").empty().append('<option value="">Select Staff</option>');

            if (!Semester) return;

            $.ajax({
                url: baseurl + "Student/FeedBack_Subjects",
                type: "POST",
                dataType: "json",
                data: { Semester: Semester },

                success: function (response) {
                    console.log("Subjects Response:", response);

                    if (response && response.length > 0) {

                        response.forEach(function (item) {
                            $("#Subject_Name").append(
                                '<option value="' + item.Subject_Code + '">' +
                                item.Subject_Name +
                                '</option>'
                            );
                        });

                    }

                    $("#Subject_Name").trigger("change");
                }
            });

        });


        $("#Subject_Name").on("change", function () {

            let Subject_Code = $(this).val();
            let Semester = $("#Semester").val();

            $("#Staff").empty().append('<option value="">Select Staff</option>');

            if (!Subject_Code) return;

            $.ajax({
                url: baseurl + "Student/FeedBack_Staff",
                type: "POST",
                dataType: "json",
                data: {
                    Semester: Semester,
                    Subject_Code: Subject_Code
                },

                success: function (response) {

                    if (response && response.length > 0) {

                        response.forEach(function (item) {
                            $("#Staff").append(
                                '<option value="' + item.Faculty_ID + '">' +
                                item.Faculty_Name +
                                '</option>'
                            );
                        });

                    }

                    $("#Staff").trigger("change");
                }
            });

        });

        $("#View_Feedback").on("click", function () {

            let Semester = $("#Semester").val();
            let Subject_Code = $("#Subject_Name").val();
            let Faculty_ID = $("#Staff").val();

            if (!Semester || !Subject_Code || !Faculty_ID) {
                alert("Please select Semester, Subject and Staff");
                return;
            }

            $.ajax({
                url: baseurl + "Student/Get_Feedback_Questions",
                type: "POST",
                dataType: "json",
                data: {
                    Semester: Semester,
                    Subject_Code: Subject_Code,
                    Faculty_ID: Faculty_ID
                },

                success: function (response) {


                    $("#Feedback_Card").hide();
                    $("#Submit_Section").hide();
                    $("#Feedback_Container").empty();


                    if (response.already === true) {

                        swal("Warning", "Your Feedback was Already Submitted", "warning");
                        return;
                    }


                    if (!response.status || !response.data || response.data.length === 0) {

                        swal("Info", "No Questions Found", "info");
                        return;
                    }


                    $("#Feedback_Card").show();

                    let tbody = $("#Feedback_Container");
                    let questionIndex = 1;
                    let subjectHeader = false;
                    let staffHeader = false;

                    response.data.forEach(function (row, index) {

                        let subjectType = (row.Subject || "").trim().toLowerCase();

                        if (subjectType === "subject" && !subjectHeader) {

                            tbody.append(`
                <tr>
                    <td colspan="3">
                        <h5 class="text-danger">
                            Feedback About The Subject
                        </h5>
                    </td>
                </tr>
            `);

                            subjectHeader = true;
                        }

                        if (subjectType === "subject instructor" && !staffHeader) {

                            tbody.append(`
                <tr>
                    <td colspan="3">
                        <h5 class="text-danger">
                            Feedback About The Subject Instructor
                        </h5>
                    </td>
                </tr>
            `);

                            staffHeader = true;
                        }

                        let radioName = "q_" + index;

                        tbody.append(`
            <tr class="question-row">
                <td>${questionIndex++}</td>
                <td class="question-text">${row.Question}</td>
                <td style="white-space:nowrap;">
                            <div class="rating-group">
                                <label>
                                    <input type="radio" name="${radioName}" value="Excellent"> Excellent
                                </label>
                                <label>
                                    <input type="radio" name="${radioName}" value="Very Good"> Very Good
                                </label>
                                <label>
                                    <input type="radio" name="${radioName}" value="Good"> Good
                                </label>
                                <label>
                                    <input type="radio" name="${radioName}" value="Average"> Average
                                </label>
                                <label>
                                    <input type="radio" name="${radioName}" value="Below Average"> Below Average
                                </label>
                            </div>
                        </td>
            </tr>
        `);
                    });

                    $("#Submit_Section").show();
                }
            });

        });

        $("#Submit_Feedback").on("click", function () {

            let Semester = $("#Semester").val();
            let Subject_Code = $("#Subject_Name").val();
            let Faculty_ID = $("#Staff").val();

            if (!Semester || !Subject_Code || !Faculty_ID) {
                swal("Required", "Please select Semester, Subject and Staff", "warning");
                return;
            }

            let feedbackData = [];

            $(".question-row").each(function () {

                let Question_Text = $(this)
                    .find(".question-text")
                    .text()
                    .trim();

                let Rating = $(this)
                    .find("input[type='radio']:checked")
                    .val();

                if (Rating) {

                    Rating = Rating.replace(/\s+/g, "_");

                    feedbackData.push({
                        Question: Question_Text,
                        Rating: Rating
                    });
                }
            });

            if (feedbackData.length === 0) {
                swal("Required", "Please select ratings for questions", "warning");
                return;
            }

            $.ajax({
                url: baseurl + "Student/Save_Feedback",
                type: "POST",
                dataType: "json",
                data: {
                    Semester: Semester,
                    Subject_Code: Subject_Code,
                    Faculty_ID: Faculty_ID,
                    Feedback: feedbackData
                },
                success: function (response) {

                    if (response.status) {

                        swal("Success", response.message || "Feedback Saved Successfully", "success");

                        $("#Feedback_Card").hide();


                        $("#Feedback_Container").empty();


                        $("#Submit_Feedback").prop("disabled", true);

                    } else {

                        swal("Warning", response.message || "Your Feedback was Already Submitted", "warning");
                    }
                },
                error: function () {
                    swal("Error", "Server Error. Please try again.", "error");
                }
            });

        });

        $(document).on("click", "#Subject_FeedBack", function (e) {

            let Department = $("#Department").val();
            let Course_Type = $("#Course_Type").val();
            let Batch = $("#Batch").val();
            let Course_Code = $("#Course").val();
            let Section = $("#Section").val();
            let Semester = $("#Semester").val();
            let View_Type = $("#View_Type").val();

            let errors = [];
            if (!Department) errors.push("Department");
            if (!Course_Type) errors.push("Course Type");
            if (!Batch) errors.push("Batch");
            if (!Course_Code) errors.push("Course");
            if (!Section) errors.push("Section");
            if (!Semester) errors.push("Semester");
            if (!View_Type) errors.push("Report Type");

            if (errors.length > 0) {
                showToastList(errors);
                return;
            }

            $.ajax({
                url: baseurl + "Student/Get_Feedback_Report",
                type: "POST",
                dataType: "json",
                data: {
                    Department: Department,
                    Course_Type: Course_Type,
                    Batch: Batch,
                    Course_Code: Course_Code,
                    Section: Section,
                    Semester: Semester,
                    View_Type: View_Type
                },
                success: function (response) {

                    console.log("Server Response:", response);

                    let tbody = $("#Feedback_Container");
                    tbody.empty();

                    let headerText = "Question";

                    if (View_Type === "Staff") {
                        headerText = "Faculty Name";
                    } else if (View_Type === "Subject") {
                        headerText = "Subject Name";
                    } else if (View_Type === "Overall") {
                        headerText = "Question";
                    }

                    $("#Dynamic_Header").text(headerText);

                    if (!response.status || !response.data || response.data.length === 0) {
                        tbody.append(`
            <tr>
                <td colspan="9" class="text-center text-danger">
                    No Data Found
                </td>
            </tr>
        `);
                        return;
                    }

                    let i = 1;


                    if (View_Type === "Overall") {

                        let subjectHeaderAdded = false;
                        let instructorHeaderAdded = false;

                        response.data.forEach(function (row) {

                            let subjectType = (row.Subject || "").trim().toLowerCase();

                            if (subjectType === "subject" && !subjectHeaderAdded) {
                                tbody.append(`
                    <tr class="section-header">
                        <td colspan="9" class="section-title">
                            Feedback About The Subject
                        </td>
                    </tr>
                `);
                                subjectHeaderAdded = true;
                            }

                            if (subjectType === "subject instructor" && !instructorHeaderAdded) {
                                tbody.append(`
                    <tr class="section-header">
                        <td colspan="9" class="section-title">
                            Feedback About The Subject Instructor
                        </td>
                    </tr>
                `);
                                instructorHeaderAdded = true;
                            }

                            tbody.append(`
                <tr>
                    <td>${i++}</td>
                    <td>${row.Question}</td>
                    <td>${row.P_Excellent} %</td>
                    <td>${row.P_VeryGood} %</td>
                    <td>${row.P_Good} %</td>
                    <td>${row.P_Average} %</td>
                    <td>${row.P_BelowAverage} %</td>
                    <td>${row.Respondent}</td>
                    <td>${row.Total_Student}</td>
                </tr>
            `);
                        });

                        return;
                    }


                    if (View_Type === "Subject") {

                        response.data.forEach(function (row) {

                            tbody.append(`
                <tr>
                    <td>${i++}</td>
                    <td>${row.Question}</td>
                    <td>${row.P_Excellent} %</td>
                    <td>${row.P_VeryGood} %</td>
                    <td>${row.P_Good} %</td>
                    <td>${row.P_Average} %</td>
                    <td>${row.P_BelowAverage} %</td>
                    <td>${row.Respondent}</td>
                    <td>${row.Total_Student}</td>
                </tr>
            `);
                        });

                        return;
                    }


                    if (View_Type === "Staff") {

                        response.data.forEach(function (row) {

                            tbody.append(`
                <tr>
                    <td>${i++}</td>
                    <td>
                       ${row.Faculty_Name}
                    </td>
                    <td>${row.P_Excellent} %</td>
                    <td>${row.P_VeryGood} %</td>
                    <td>${row.P_Good} %</td>
                    <td>${row.P_Average} %</td>
                    <td>${row.P_BelowAverage} %</td>
                    <td>${row.Respondent}</td>
                    <td>${row.Total_Student}</td>
                </tr>
            `);
                        });

                        return;
                    }
                },
                error: function (xhr) {
                    console.log("AJAX Error:", xhr.responseText);
                }
            });

        });



    } else if (Page_Name == "Student_Semester_Attendance_Report") {


        $(document).on("change", "#Semester", function () {

            let Semester = $(this).val();

            let Department = $("#Department").val();
            let Course_Type = $("#Course_Type").val();
            let Batch = $("#Batch").val();
            let Course = $("#Course").val();
            let Section = $("#Section").val();


            $("#Subject_Name").empty().append('<option value="">Select Subject</option>');

            if (!Department || !Course_Type || !Batch || !Course || !Section || !Semester) {
                return;
            }

            $.ajax({
                url: baseurl + "Student/FeedBack_Subjects_CI",
                type: "POST",
                dataType: "json",
                data: {
                    Department: Department,
                    Batch: Batch,
                    Course: Course,
                    Section: Section,
                    Semester: Semester
                },
                success: function (response) {

                    console.log("Subjects Loaded:", response);

                    if (response && response.length > 0) {

                        $.each(response, function (index, item) {

                            $("#Subject_Name").append(
                                '<option value="' + item.Subject_Code + '">' +
                                item.Subject_Name +
                                '</option>'
                            );

                        });

                    }

                },
                error: function (xhr) {
                    console.log("Subject Load Error:", xhr.responseText);
                }
            });

        });

        $(document).ready(function () {

            $('#Pending_Table').DataTable({
                scrollX: true,
                pageLength: 10,
                lengthMenu: [10, 25, 50, 100],
                ordering: true,
                searching: true,
                autoWidth: false,
                responsive: false,

                dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
                    '<"row"<"col-sm-12"tr>>' +
                    '<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',

                language: {
                    emptyTable: "Select Subject to Load Pending Students"
                }
            });

        });

        $(document).on("change", "#Subject_Name", function () {

            let Subject_Code = $(this).val();

            let Department = $("#Department").val();
            let Course_Type = $("#Course_Type").val();
            let Batch = $("#Batch").val();
            let Course = $("#Course").val();
            let Section = $("#Section").val();
            let Semester = $("#Semester").val();

            if (!Subject_Code || !Department || !Course_Type || !Batch || !Course || !Section || !Semester) {
                return;
            }

            $.ajax({
                url: baseurl + "Student/Pending_Feedback_List",
                type: "POST",
                dataType: "json",
                data: {
                    Department: Department,
                    Course_Type: Course_Type,
                    Batch: Batch,
                    Course: Course,
                    Section: Section,
                    Semester: Semester,
                    Subject_Code: Subject_Code
                },
                success: function (response) {

                    console.log("Pending Students:", response);

                    let table = $('#Pending_Table').DataTable();
                    table.clear(); // 🔥 clear old rows

                    if (!response.status || response.data.length === 0) {

                        table.row.add([
                            '',
                            '',
                            'All Students Submitted ✅',
                            ''
                        ]);

                        table.draw();
                        return;
                    }

                    let i = 1;

                    $.each(response.data, function (index, student) {

                        table.row.add([
                            i++,
                            student.Roll_No,
                            student.Student_Name,
                            student.DOB
                        ]);

                    });

                    table.draw();
                },
                error: function (xhr) {
                    console.log("Pending AJAX Error:", xhr.responseText);
                    swal("Error", "Server Error", "error");
                }
            });

        });


        let ClassInchargeTable;

        $(document).ready(function () {

            ClassInchargeTable = $('#Student_Semester_Attendance_Report').DataTable({
                scrollX: true,
                pageLength: 25,
                lengthMenu: [10, 25, 50, 100],
                ordering: true,
                searching: true,
                responsive: false,
                autoWidth: false,

                dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
                    '<"row"<"col-sm-12"tr>>' +
                    '<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',

                language: {
                    emptyTable: "Please click View to load data"
                }
            });

        });

        $(document).on("click", "#Subject_FeedBack", function (e) {

            let Department = $("#Department").val();
            let Course_Type = $("#Course_Type").val();
            let Batch = $("#Batch").val();
            let Course = $("#Course").val();
            let Section = $("#Section").val();
            let Semester = $("#Semester").val();

            let errors = [];

            if (!Department) errors.push("Department");
            if (!Course_Type) errors.push("Course Type");
            if (!Batch) errors.push("Batch");
            if (!Course) errors.push("Course");
            if (!Section) errors.push("Section");
            if (!Semester) errors.push("Semester");

            if (errors.length > 0) {
                showToastList(errors);
                return;
            }

            $.ajax({
                url: baseurl + "Student/Get_Feedback_Report_CI",
                type: "POST",
                dataType: "json",
                data: {
                    Department: Department,
                    Course_Type: Course_Type,
                    Batch: Batch,
                    Course: Course,
                    Section: Section,
                    Semester: Semester
                },
                success: function (response) {

                    console.log("CI Response:", response);


                    ClassInchargeTable.clear();

                    if (!response.status || !response.data || response.data.length === 0) {

                        ClassInchargeTable.row.add([
                            '',
                            'No Data Found',
                            '', '', '', '', '', '', ''
                        ]).draw();

                        return;
                    }

                    let i = 1;

                    response.data.forEach(function (row) {

                        ClassInchargeTable.row.add([
                            i++,
                            row.Subject_Name || '',
                            (row.P_Excellent || 0) + ' %',
                            (row.P_VeryGood || 0) + ' %',
                            (row.P_Good || 0) + ' %',
                            (row.P_Average || 0) + ' %',
                            (row.P_BelowAverage || 0) + ' %',
                            row.Respondent || 0,
                            row.Total_Student || 0
                        ]);

                    });

                    ClassInchargeTable.draw();
                    ClassInchargeTable.columns.adjust();
                },
                error: function (xhr) {
                    console.log("AJAX Error:", xhr.responseText);
                    swal("Error", "Server Error. Please try again.", "error");
                }
            });

        });

    }

    $(document).ready(function () {

        $.ajax({
            url: baseurl + "Student/Get_Academic_Years",
            type: "GET",
            dataType: "json",
            success: function (response) {

                let dropdown = $("#Academic_Year");
                dropdown.empty();

                if (response.status && response.data.length > 0) {

                    response.data.forEach(function (year) {
                        dropdown.append(
                            `<option value="${year}">${year}</option>`
                        );
                    });


                    dropdown.val(response.data[response.data.length - 1]);
                }
            }
        });

    });

    $(document).on("change", "#Academic_Year", function () {

        let Academic_Year = $(this).val();

        if (!Academic_Year) return;

        $.ajax({
            url: baseurl + "Student/Get_Feedback_Semester",
            type: "POST",
            dataType: "json",
            data: { Academic_Year: Academic_Year },
            success: function (response) {

                let dropdown = $("#Semester");
                dropdown.empty();

                if (response.status && response.data.length > 0) {

                    response.data.forEach(function (row) {
                        dropdown.append(
                            `<option value="${row.Semester}">${row.Semester}</option>`
                        );
                    });

                }
            }
        });

    });


    $("#View").click(function () {

        let Academic_Year = $("#Academic_Year").val();
        let Semester_Type = $("#Semester_Type").val();

        if (!Academic_Year || !Semester_Type) {
            alert("Select Academic Year & Semester");
            return;
        }

        $.ajax({
            url: baseurl + "Student/Get_Pie_Chart_Data",
            type: "POST",
            dataType: "json",
            data: {
                Academic_Year: Academic_Year,
                Semester_Type: Semester_Type
            },
            success: function (response) {

                console.log(response); // Debug

                if (!response || !response.status || !response.data || response.data.length === 0) {
                    $("#Feedback_Card").hide();
                    $("#ReportContainer").html(
                        "<div class='text-center text-danger'>No Data Found</div>"
                    );
                    return;
                }

                $("#Feedback_Card").show();

                $("#Report_Title").html(
                    "Student Satisfaction Survey " + Academic_Year + " - Analysis"
                );

                $("#Total_Count").html("( " + (response.total || 0) + " )");

                $("#ReportContainer").html("");

                response.data.forEach(function (row, index) {

                    let chartId = "chart_" + index;

                    // Append container first
                    $("#ReportContainer").append(`
    <div class="col-md-6 mb-4">
        <div class="card p-3 shadow-sm h-100">
            <h6 class="font-weight-bold text-center mb-3">
                ${index + 1}. ${row.Question}
            </h6>
            <div id="${chartId}" style="height:300px;"></div>
        </div>
    </div>
`);

                    // Delay render to ensure DOM ready
                    setTimeout(function () {

                        if (typeof Highcharts === "undefined") {
                            console.error("Highcharts not loaded!");
                            return;
                        }

                        Highcharts.chart(chartId, {
                            chart: {
                                type: 'pie'
                            },
                            title: { text: '' },
                            
                            credits: {         
                                enabled: false
                            },

                            legend: {
                                align: 'right',
                                verticalAlign: 'middle',
                                layout: 'vertical'
                            },
                            plotOptions: {
                                pie: {
                                    size: '65%',
                                    borderWidth: 1,
                                    borderColor: '#ffffff',
                                    dataLabels: {
                                        enabled: true,
                                        style: {
                                            fontWeight: 'bold',
                                            fontSize: '14px'
                                        },
                                        format: '{point.percentage:.1f}%'
                                    }
                                }
                            },
                            series: [{
                                name: 'Ratings',
                                colorByPoint: true,
                                data: [
                                    { name: 'Excellent (85-100)', y: parseFloat(row.Excellent) || 0, color: '#3b6cc3' },
                                    { name: 'Very Good (70-84)', y: parseFloat(row.Very_Good) || 0, color: '#e53935' },
                                    { name: 'Good (55-69)', y: parseFloat(row.Good) || 0, color: '#fb8c00' },
                                    { name: 'Average (30-54)', y: parseFloat(row.Average) || 0, color: '#43a047' },
                                    { name: 'Below Avg (0-29)', y: parseFloat(row.Below_Average) || 0, color: '#8e24aa' }
                                ]
                            }]
                        });

                    }, 100);

                });

            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
            }
        });

    });
});
