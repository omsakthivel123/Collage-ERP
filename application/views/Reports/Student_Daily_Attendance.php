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

    .nowrap {
        white-space: nowrap;


        text-overflow: ellipsis;

    }


    .left-fixed-btn {
        margin-left: -15px;

    }

    .nowrap {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #Balance_Fees_downloadExcel {
        min-width: 130px;
    }

    #Student_Daily_Attendance_Table {
        width: 100% !important;
    }

    .dataTables_wrapper {
        width: 100%;
    }

    table.dataTable {
        clear: both;
    }


    .select2-container .select2-selection--single {
        height: 38px !important;
        /* Bootstrap form-control height */
        padding: 6px 12px !important;
        /* Bootstrap input padding */
        line-height: 1.5 !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 24px !important;
        /* vertical text align */
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">


            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student Daily Attendance List</h6>
            </div>

            <form>
                <div class="container-fluid py-2">
                    <div class="row g-3 align-items-end"> <!-- g-3 = gap -->

                        <!-- Department -->
                        <div class="col-6 col-md-2">
                            <div class="form-group">
                                <label for="Department">Department</label>
                                <select class="form-control custom-select2" id="Department">
                                    <option>Select</option>
                                </select>
                            </div>
                        </div>

                        <!-- Course Type -->
                        <div class="col-6 col-md-2">
                            <div class="form-group">
                                <label for="Course_Type">Course Type</label>
                                <select class="form-control custom-select2" id="Course_Type">
                                    <option>Select</option>
                                </select>
                            </div>
                        </div>

                        <!-- Batch -->
                        <div class="col-6 col-md-2">
                            <div class="form-group">
                                <label for="Batch">Batch</label>
                                <select class="form-control custom-select2" id="Batch">
                                    <option>Select</option>
                                </select>
                            </div>
                        </div>

                        <!-- Course -->
                        <div class="col-6 col-md-2">
                            <div class="form-group">
                                <label for="Course">Course</label>
                                <select class="form-control custom-select2" id="Course">
                                    <option>Select</option>
                                </select>
                            </div>
                        </div>

                        <!-- Section -->
                        <div class="col-6 col-md-2">
                            <div class="form-group">
                                <label for="Section">Section</label>
                                <select class="form-control custom-select2" id="Section">
                                    <option>Select</option>
                                </select>
                            </div>
                        </div>

                        <!-- Attendance Date -->
                        <div class="col-6 col-md-2">
                            <div class="form-group">
                                <label for="Attendance_Date">Attendance Date</label>
                                <input type="date" class="form-control" id="Attendance_Date">
                            </div>
                        </div>

                        <!-- Button -->
                        <div class="col-6 col-md d-flex align-items-end justify-content-start justify-content-md-end">
                            <button type="button" class="btn btn-outline-success btn-sm" id="Student_View_Daily_Attendance">
                                View
                            </button>
                        </div>

                    </div>
                </div>
            </form>


            <div class="container-fluid py-4" id="Student_List_Container">

                <!-- TOP ACTION ROW -->
                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button id="Student_Daily_Attendance_downloadExcel" class="btn btn-success btn-sm">
                        Download Excel
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="Student_Daily_Attendance_Table">
                        <thead>
                            <tr>
                                <th>Slno</th>
                                <th>Roll No</th>
                                <th>Student Name</th>
                                <th>Semester</th>
                                <th>Date</th>
                                <th>Hour I</th>
                                <th>Hour II</th>
                                <th>Hour III</th>
                                <th>Hour IV</th>
                                <th>Hour V</th>
                                <th>Hour VI</th>
                                <th>Total Day</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody></tbody>
                    </table>
                </div>


            </div>


        </div>


        <div id="toastBox"
            style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px; 
                        background:#ffffff; color:#c0392b; border:1px solid #c0392b; border-radius:6px; 
                        box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600; 
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
        </div>




        <script>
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



        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let today = new Date().toISOString().split('T')[0]; // YYYY-MM-DD
                document.getElementById("From_Date").value = today;
                document.getElementById("To_Date").value = today;
            });

            $(document).ready(function() {
                $('.custom-select2').select2({
                    width: '100%' // bootstrap col width full
                });
            });
        </script>
        <script src="<?= base_url('assets/Script/Fees_Management.js?v=' . filemtime(FCPATH . 'assets/Script/Fees_Management.js')) ?>"></script>
        <script src="<?= base_url('assets/Script/Reports.js?v=' . filemtime(FCPATH . 'assets/Script/Reports.js')) ?>"></script>