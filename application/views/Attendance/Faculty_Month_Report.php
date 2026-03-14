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
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Faculty_Month_Attendance_Report_Page">

        <div class="card-box mb-30">


            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student Monthly Attendance List</h6>
            </div>

            <form>
                <div class="container py-2">
                    <div class="row">

                        <div class="col-md-3">
                            <label>Month</label>
                            <input type="month" id="Attendance_Month" name="Month" class="form-control">
                        </div>

                    </div>
                </div>
            </form>


            <div class="container py-4" id="Student_List_Container">

                <!-- TOP ACTION ROW -->
                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button id="Faculty_Monthly_Attendance_downloadExcel" class="btn btn-success btn-sm">
                        Download Excel
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="Faculty_Monthly_Attendance_Table">
                        <thead>
                            <tr>
                                <th>Slno</th>
                                <th>Faculty_ID</th>
                                <th>Faculty Name</th>
                                <th>Department</th>
                                <th>Faculty Type</th>
                                <th>TAD</th>
                                <th>TPD</th>
                                <th>TLD</th>
                                <th>TOD</th>
                                <th>TH-D</th>
                                <th>TML</th>
                                <th>TOOD</th>
                                <th>TPOD</th>
                                <th>TPR</th>
                                <th>Attendance Count</th>
                                <?php for ($d = 1; $d <= 31; $d++): ?>
                                    <th>D<?= $d ?></th>
                                <?php endfor; ?>

                            </tr>
                        </thead>

                        <tbody id="Faculty_Attendance_tbody"></tbody>
                    </table>
                </div>


            </div>

        </div>


        <script
            src="<?= base_url('assets/Script/Faculty_Attendance.js?v=' . filemtime(FCPATH . 'assets/Script/Faculty_Attendance.js')) ?>"></script>

        <script>
            $(document).ready(function () {

                let today = new Date();
                let year = today.getFullYear();
                let month = ("0" + (today.getMonth() + 1)).slice(-2);

                let currentMonth = year + "-" + month;

                $("#Attendance_Month").val(currentMonth);

            });
            $("#Faculty_Monthly_Attendance_downloadExcel").on("click", function () {

                let Month = $("#Attendance_Month").val();

                if (!Month) {

                    Swal.fire({
                        icon: "warning",
                        title: "Required",
                        text: "Please select Month",
                    });

                    return;
                }

                let url =
                    baseurl +
                    "Faculty_Attendance/Faculty_Monthly_Attendance_Report_Excel" +
                    "?Month=" + encodeURIComponent(Month);

                window.location.href = url;

            });
        </script>