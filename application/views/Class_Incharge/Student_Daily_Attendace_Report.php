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
    }.nowrap-table {
    table-layout: auto;
    width: 100%;
}

.nowrap-table th,
.nowrap-table td {
    white-space: nowrap;
    text-align: center;
    vertical-align: middle;
}

.holiday-row {
    background-color: #fff6f6;
}
</style>

<div class="main-container">
    <div class="pd-ltr-20">




        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student Daily Attendance Report</h6>
            </div>

            <form>
                <div class="container-fluid py-2">
                    <div class="row">
                        <input type="hidden" id="Page_Name" value="Student_Daily_Attendance_Report">
                        <!-- ✅ Department (MANDATORY NOW) -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="custom-select2 form-control" id="Department">
                                    <option value="">Select Department</option>
                                    <?php foreach ($Departments as $dept): ?>
                                        <option value="<?= $dept['Department'] ?>">
                                            <?= $dept['Department'] ?>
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

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Date</label>
                                <input class="form-control" type="date" id="Attendance_Date">
                            </div>
                        </div>





                        <div style="margin-top: 35px;;">
                            <div class="d-flex justify-content-center">
                                <button type="button" class="btn btn-success btn-sm" id="Student_Attendance_View_Btn">View</button>
                            </div>

                        </div>
                    </div>



                </div>
            </form>

            <div id="toastBox"
                style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px; 
                        background:#ffffff; color:#c0392b; border:1px solid #c0392b; border-radius:6px; 
                        box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600; 
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
            </div>

            <table class="table table-responsive table-striped" id="Student_Daily_Attendance_Report"
                style="table-layout: fixed; width: 100%; border-collapse: collapse; overflow-x: auto; display:none;">
                <thead>
                    <tr>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">S.No</th>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">Roll No</th>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">Student Name</th>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">Exam Reg No</th>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">Semester</th>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">Date</th>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px; width: 60px;">Hour 1</th>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px; width: 60px;">Hour 2</th>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px; width: 60px;">Hour 3</th>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px; width: 60px;">Hour 4</th>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px; width: 60px;">Hour 5</th>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px; width: 60px;">Hour 6</th>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px; width: 60px;">Status</th>
                        <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px; width: 60px;">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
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