<style>
    .custom-popover {
        color: #fff;
        border: 1px solid #0056b3;
    }

    .custom-popover .popover-header {
        background: #0056b3;
        color: #ffffff;
        font-weight: bold;
    }

    strong {
        color: black;
    }

    td {
        color: #474747ff;
    }


    /* Fix spacing */
    .card-box {
        padding: 0;
    }

    .card-box .card-header {
        border-radius: 8px 8px 0 0;
    }

    .card-box form,
    .card-box .table-responsive {
        padding: 20px;
    }



    /* Optional nowrap if needed */
    #Student_Semester_Attendance_Report th,
    #Student_Semester_Attendance_Report td {
        text-align: center;
        vertical-align: middle;
    }

    #Student_Semester_Attendance_Report td:nth-child(2),
    #Student_Semester_Attendance_Report th:nth-child(2) {
        white-space: normal !important;
        word-break: break-word;
    }

    /* Center ALL headers */
    #Student_Semester_Attendance_Report thead th {
        text-align: center !important;
        vertical-align: middle !important;
    }

    /* Center ALL body cells */
    #Student_Semester_Attendance_Report tbody td {
        text-align: center !important;
        vertical-align: middle !important;
    }

    /* Fix DataTables sort icon alignment */
    table.dataTable thead th {
        position: relative;
    }

    /* Make header & body column width equal */
    .dataTables_wrapper {
        width: 100%;
    }

    .dataTables_scroll {
        overflow: auto !important;
    }

    table.dataTable {
        width: 100% !important;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student FeedBack Report</h6>
            </div>

            <form>
                <div class="container py-2">
                    <div class="row">
                        <input type="hidden" id="Page_Name" value="Student_Semester_Attendance_Report">
                        <!-- ✅ Department -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="custom-select2 form-control" id="Department">
                                    <option value="">Select Department</option>
                                    <?php foreach ($Departments as $dept): ?>
                                        <option value="<?= $dept ?>">
                                            <?= $dept ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- ✅ Course Type -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Course Type</label>
                                <select class="custom-select2 form-control" id="Course_Type">
                                    <option value="">Select Course Type</option>
                                </select>
                            </div>
                        </div>

                        <!-- ✅ Batch -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Batch</label>
                                <select class="custom-select2 form-control" id="Batch">
                                    <option value="">Select Batch</option>
                                </select>
                            </div>
                        </div>

                        <!-- ✅ Course -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Course</label>
                                <select class="custom-select2 form-control" id="Course">
                                    <option value="">Select Course</option>
                                </select>
                            </div>
                        </div>

                        <!-- ✅ Section -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Section</label>
                                <select class="custom-select2 form-control" id="Section">
                                    <option value="">Select Section</option>
                                </select>
                            </div>
                        </div>

                        <!-- ✅ Semester -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Semester</label>
                                <select class="custom-select2 form-control" id="Semester">
                                    <option value="">Select Semester</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Report Type</label>
                                <select class="custom-select2 form-control" id="View_Type">
                                    <option value="Subject" selected>Subject</option>
                                </select>
                            </div>
                        </div>


                        <div style="margin-top: 35px;;">
                            <div class="d-flex justify-content-center">
                                <button type="button" class="btn btn-success btn-sm" id="Subject_FeedBack">View</button>
                            </div>

                        </div>

                    </div>



                </div>
            </form>


            <div id="toastBox" style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px; 
                        background:#ffffff; color:#c0392b; border:1px solid #c0392b; border-radius:6px; 
                        box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600; 
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
            </div>

            <div class="table-responsive">
                <table class="table table-striped" id="Student_Semester_Attendance_Report">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Question</th>
                            <th>85-100</th>
                            <th>70-84</th>
                            <th>55-69</th>
                            <th>30-54</th>
                            <th>0-29</th>
                            <th>Response</th>
                            <th>Total Students</th>
                        </tr>
                    </thead>
                    <tbody id="Feedback_Container"></tbody>
                </table>
            </div>
        </div>


        <script
            src="<?= base_url('assets/Script/Class_Incharge.js?v=' . filemtime(FCPATH . 'assets/Script/Class_Incharge.js')) ?>"></script>
        <script
            src="<?= base_url('assets/Script/Student.js?v=' . filemtime(FCPATH . 'assets/Script/Student.js')) ?>"></script>
        <script>
            $(document).ready(function () {
                $('.custom-select2').select2();
                $('[data-toggle="popover"]').popover();

                $(document).on('click', function (e) {
                    $('[data-toggle="popover"]').each(function () {
                        if (!$(this).is(e.target) && $(this).has(e.target).length === 0 && $('.popover').has(e.target).length === 0) {
                            $(this).popover('hide');
                        }
                    });
                });
            });

            function showToastList(messages) {
                let audio = new Audio('<?php echo base_url("assets/Sounds/Errors/Missing_Feilds.mp3") ?>');
                audio.play();
                let box = document.getElementById("toastBox");
                let html = "<strong>Please fill the following fields:</strong><ul>";
                messages.forEach(msg => html += "<li>" + msg + "</li>");
                html += "</ul>";
                box.innerHTML = html;
                box.style.display = "block";
                box.style.right = "20px";
                setTimeout(() => {
                    box.style.right = "-350px";
                }, 4000);
            }
        </script>