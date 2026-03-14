<style>
    /* Custom popover styling */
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
        /* Keep content in a single line */
        overflow: hidden;
        /* Hide overflow */
        text-overflow: ellipsis;
        /* Show ... for long content */
    }

    /* Remove container left padding only for download button */
    .left-fixed-btn {
        margin-left: -15px;
        /* cancels bootstrap container padding */
    }

    .nowrap {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #Balance_Fees_downloadExcel {
        min-width: 130px;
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
                <h6 class="mb-0" style="color: white">Student Monthly Attendance List</h6>
            </div>

            <form>
                <div class="container-fluid py-2">
                    <div class="row g-3 align-items-end">

                        <!-- Department -->
                        <div class="col-6 col-md-3">
                            <div class="form-group">
                                <label for="Department">Department</label>
                                <select class="form-control custom-select2" id="Department"></select>
                            </div>
                        </div>

                        <!-- Course Type -->
                        <div class="col-6 col-md-2">
                            <div class="form-group">
                                <label for="Course_Type">Course Type</label>
                                <select class="form-control custom-select2" id="Course_Type"></select>
                            </div>
                        </div>

                        <!-- Batch -->
                        <div class="col-6 col-md-2">
                            <div class="form-group">
                                <label for="Batch">Batch</label>
                                <select class="form-control custom-select2" id="Batch"></select>
                            </div>
                        </div>

                        <!-- Course -->
                        <div class="col-6 col-md-2">
                            <div class="form-group">
                                <label for="Course">Course</label>
                                <select class="form-control custom-select2" id="Course"></select>
                            </div>
                        </div>

                        <!-- Section -->
                        <div class="col-6 col-md-2">
                            <div class="form-group">
                                <label for="Section">Section</label>
                                <select class="form-control custom-select2" id="Section"></select>
                            </div>
                        </div>

                        <!-- Month -->
                        <div class="col-6 col-md-2">
                            <div class="form-group mb-0">
                                <label for="Attendance_Month">Month</label>
                                <input type="month" id="Attendance_Month" class="form-control">
                            </div>
                        </div>

                        <!-- Button -->
                        <div class="col-12 col-md-2 d-flex align-items-end justify-content-start justify-content-md-start mt-2 mt-md-0">
                            <button type="button" class="btn btn-outline-success btn-sm" id="View_Monthly_Attendance">
                                View
                            </button>
                        </div>

                    </div>
                </div>
            </form>


            <div class="container-fluid py-4" id="Student_List_Container">

                <!-- TOP ACTION ROW -->
                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button id="Student_Monthly_Attendance_downloadExcel" class="btn btn-success btn-sm">
                        Download Excel
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="Student_Monthly_Attendance_Table">
                        <thead>
                            <tr>
                                <th>Slno</th>
                                <th>Roll No</th>
                                <th>Name</th>
                                <th>Semester</th>
                                <th>Month</th>
                                <th>Year</th>
                                <th>TLD</th>
                                <th>TPD</th>
                                <th>TD</th>
                                <?php for ($d = 1; $d <= 31; $d++): ?>
                                    <th>D<?= $d ?></th>
                                <?php endfor; ?>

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