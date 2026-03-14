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
        
        overflow: hidden;
       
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

    #Hod_TimeTable_downloadExcel {
        min-width: 130px;
    }
</style>
<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Substitution_Page">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student Hostel Report </h6>
            </div>

            <form>
                <!-- <input type="hidden" name="Department" id="Department" value="<?php echo $Department; ?>"> -->

                <div class="container-fluid py-2">
                    <div class="row">

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Course Type</label>
                                <select class="custom-select2 form-control" name="Course_Type" id="Course_Type">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Batch</label>
                                <select class="custom-select2 form-control" name="Batch" id="Batch">
                                </select>
                            </div>
                        </div>

                        <!-- <div class="col-md-3">
                            <div class="form-group">
                                <label>Course</label>
                                <select class="custom-select2 form-control" name="Course" id="Course">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Section</label>
                                <select class="custom-select2 form-control" name="Section" id="Section">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Semester</label>
                                <select class="custom-select2 form-control" name="Semester" id="Semester">
                                </select>
                            </div>
                        </div> -->
                        <div style="margin-top: 35px;;">
                            <div class="d-flex justify-content-center">
                                <button type="button" class="btn btn-success btn-sm"
                                    id="Hostel_Student_View_Btn">View</button>
                            </div>

                        </div>

                    </div>




                </div>

            </form>


            <div class="container-fluid py-4" id="Student_List_Container">

                <!-- TOP ACTION ROW -->
                <!-- <div class="d-flex justify-content-end align-items-center mb-2">
                    <button id="Hod_TimeTable_downloadExcel" class="btn btn-success btn-sm" disabled>
                        Download Excel
                    </button>
                </div> -->

                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="Hostel_Student_Table">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Application Number</th>
                                <th>Admission Number</th>
                                <th>Roll No</th>
                                <th>Name</th>
                                <th>Course</th>
                                <th>Batch</th>
                                <th>Aadhar Card No</th>
                                <th>Mobile No</th>
                                <th>Email Id</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

            </div>
        </div>


        <script
            src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH . 'assets/Script/Default.js')) ?>"></script>

        <script
            src="<?= base_url('assets/Script/Reports.js?v=' . filemtime(FCPATH . 'assets/Script/Reports.js')) ?>"></script>

        <link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.4.1/css/rowGroup.dataTables.min.css">
        <script src="https://cdn.datatables.net/rowgroup/1.4.1/js/dataTables.rowGroup.min.js"></script>




        <!-- TOAST -->
        <div id="toastBox" style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px;
                background:#fff; color:#c0392b; border:1px solid #c0392b; border-radius:6px;
                box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600;">
        </div>
        <script>
            $(document).ready(function () {
                $('.custom-select2').select2();
            });

            /* ================= TOAST FUNCTION ================= */
            function showToastList(messages) {
                let audio = new Audio('<?= base_url("assets/Sounds/Errors/Missing_Feilds.mp3") ?>');
                audio.play();

                let box = document.getElementById("toastBox");
                let html = "<strong>Please fill the following fields:</strong><ul>";
                messages.forEach(m => html += `<li>${m}</li>`);
                html += "</ul>";

                box.innerHTML = html;
                box.style.display = "block";
                box.style.right = "20px";

                setTimeout(() => {
                    box.style.right = "-350px";
                }, 4000);
            }
        </script>