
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

    .holiday-row {
        background-color: #fff6f6;
    }

   .attendance-table {
    table-layout: fixed;
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px; /* important for scroll */
}

.attendance-table th,
.attendance-table td {
    text-align: center;
    vertical-align: middle;
    padding: 6px 4px;
    white-space: nowrap;
    font-size: 14px;
}

/* Scroll container */
.table-scroll {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Optional: nicer scroll bar */
.table-scroll::-webkit-scrollbar {
    height: 6px;
}

.table-scroll::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 10px;
}

/* Mobile optimization */
@media (max-width: 768px) {

    .attendance-table {
        min-width: 1100px;  /* force scroll */
    }

    .attendance-table th,
    .attendance-table td {
        font-size: 13px;
        padding: 5px 3px;
    }

    .attendance-table select {
        width: 65px;
        height: 28px;
        font-size: 12px;
    }
}

</style>

<div class="main-container">
    <div class="pd-ltr-20">


        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0 text-white">Student Attendance Entry</h6>
            </div>

            <div class="container-fluid">
                <div class="row">
                    <input type="hidden" id="Page_Name" value="Student_Attendance_Entry">
                    <!-- ✅ Department (MANDATORY NOW) -->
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
                    <div class="col-md-2">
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

                    <!-- ✅ Date -->
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Date</label>
                            <input class="form-control"
                                type="date"
                                id="Attendance_Date"
                                min="<?= $Attendance_From_Date ?>"
                                max="<?= $Attendance_To_Date ?>">
                        </div>
                    </div>

                    <!-- ✅ Totals -->
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Total Present</label>
                            <input class="form-control" type="text" id="Total_Present" readonly>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Total Absent</label>
                            <input class="form-control" type="text" id="Total_Absent" readonly>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label> Late</label>
                            <input class="form-control" type="text" id="Total_Late" readonly>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label> OD</label>
                            <input class="form-control" type="text" id="Total_OD" readonly>
                        </div>
                    </div>

                    <!-- ✅ Buttons -->
                    <div class="col-md-1" style="margin-top: 35px;">
                        <button type="button" class="btn btn-secondary btn-sm" id="Attendance_List_Btn">
                            View
                        </button>
                    </div>

                    <div class="col-md-1" style="margin-top: 35px;">
                        <button type="button" class="btn btn-success btn-sm" id="Attendance_Update_Btn">
                            Submit
                        </button>
                    </div>

                </div>
            </div>



            <div id="toastBox"
                style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px; 
                        background:#ffffff; color:#c0392b; border:1px solid #c0392b; border-radius:6px; 
                        box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600; 
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
            </div>

           <div class="attendance-table-wrapper" id="attendance_table_wrapper" style="display:none;">

    <div class="table-scroll">
        <table class="table table-striped attendance-table"
            id="Student_Attendance_Entry">

            <thead>
                <tr id="attendance_header">
                    <th>S.No</th>
                    <th>Roll No</th>
                    <th>Student Name</th>
                    <th>Exam Reg No</th>
                    <th>Semester</th>
                    <th>Date</th>
                    <!-- Dynamic Hours -->
                    <th>Action</th>
                </tr>
            </thead>

            <tbody></tbody>
        </table>
    </div>

</div>
        </div>


        <script src="<?= base_url('assets/Script/Class_Incharge.js?v=' . filemtime(FCPATH . 'assets/Script/Class_Incharge.js')) ?>"></script>
        <script>
            $(document).ready(function() {
                $('.custom-select2').select2();
                $('[data-toggle="popover"]').popover();

                $(document).on('click', function(e) {
                    $('[data-toggle="popover"]').each(function() {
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