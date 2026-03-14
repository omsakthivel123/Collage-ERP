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
        overflow: hidden;
        text-overflow: ellipsis;
    }


    #Faculty_Attendance_Table tbody tr:hover {
        background-color: #fafafa !important;

    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Faculty_Daily_Attendance_Page">

        <div class="card-box mb-30">

            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">
                    Daily Student Absent Report
                </h6>
            </div>

            <!-- FILTER -->
            <form>
                <div class="container-fluid py-2">
                    <div class="row align-items-end">

                        <!-- Attendance Date -->
                        <div class="col-md-2">
                            <div class="form-group mb-0">
                                <label>Attendance Date</label>
                                <input type="date"
                                    class="form-control"
                                    name="Attendance_Date"
                                    id="Attendance_Date"
                                    value="<?= date('Y-m-d') ?>">
                            </div>
                        </div>

                        <div class="col-md-1" style="margin-top: 35px;;">
                            <div class="d-flex justify-content-center">
                                <button type="button"
                                    class="btn btn-success btn-sm w-100"
                                    id="View_Student_Absent_Attendance"
                                    style="margin-top: 32px;">
                                    View
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>


            <div class="container-fluid py-4" id="Faculty_Attendance_Container">

                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button id="Student_Daily_Absent_downloadExcel" class="btn btn-success btn-sm" disabled>
                        Download Excel
                    </button>
                </div>

                <table class="table hover multiple-select-row nowrap" id="Absent_Report_Table">
                    <thead>
                        <tr>
                            <th>Sl No</th>
                            <th>Department</th>
                            <th>Course Name</th>
                            <th>Batch</th> <!-- ✅ NEW -->
                            <th>Semester</th> <!-- ✅ NEW -->
                            <th>Section</th> <!-- ✅ NEW -->
                            <th>Attendance Date</th>
                            <th>Total Student</th>
                            <th>Total Absent</th>
                            <th>Total Late</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="10" class="text-center">
                                Select date and click View
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>




        <script src="<?= base_url('assets/Script/Reports.js?v=' . filemtime(FCPATH . 'assets/Script/Reports.js')) ?>"></script>


        <div id="toastBox" style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px;
                background:#fff; color:#c0392b; border:1px solid #c0392b; border-radius:6px;
                box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600;">
        </div>
        <script>
            $(document).ready(function() {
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