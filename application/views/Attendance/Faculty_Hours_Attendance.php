<style>
    .attendance-dropdown {
        min-width: 70px;
        height: 38px;
        padding: 4px 10px;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;

        background-image: none !important;
    }

    .attendance-table {
        width: 100%;
        min-width: 1700px;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .attendance-table th,
    .attendance-table td {
        vertical-align: middle;
        text-align: center;
        padding: 10px 8px;
    }

    
    .attendance-table td:nth-child(3),
    .attendance-table th:nth-child(3) {
        white-space: normal;
        word-break: break-word;
    }

    .attendance-table th {
        background: #f1f3f5;
        font-weight: 600;
    }

    .attendance-table input,
    .attendance-table select {
        width: 100%;
        min-width: unset;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .dept-row td {
        text-align: left !important;
        font-weight: bold;
        background: #e9ecef;
        padding-left: 15px;
    }

    .desig-row td {
        text-align: left !important;
        font-weight: 600;
        padding-left: 30px;

    }

    .holiday-box {
        display: none;
        width: 100%;
        text-align: center;
        margin-top: 40px;

        font-family: "Times New Roman", Times, serif;
        font-size: 28px;
        font-weight: bold;
        color: #dc3545;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">
        <input type="hidden" id="Page_Name" value="Fees_Create_Page">
        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Faculty Hours Attendance Entry</h6>
            </div>

            <div class="container py-2">
                <div class="row py-2">
                    <div class="form-group col-md-3">
                        <label>Attendance Date</label>
                        <input type="date" class="form-control" name="Attendance_Date" id="Attendance_Date">
                    </div>
                    <div class="col-md-5" style="margin-top: 36px;">
                        <button class="button btn btn-success btn-sm" id="Faculty_Attendance_View_Btn">View</button>
                    </div>
                </div>

                <div class="row">
                    <div id="Holiday_Message" class="holiday-box"></div>
                    <div class="table-responsive">
                        <table class="table table-bordered attendance-table" id="Staff_Attendance_Table">
                            <thead>
                                <tr>
                                    <th>Slno</th>
                                    <th>Faculty ID</th>
                                    <th>Faculty Name</th>
                                    <th>In-Time</th>
                                    <th>Out-Time</th>
                                    <th>Total-Hour</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Day Count</th>
                                    <th>Remark</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>


        <script
            src="<?= base_url('assets/Script/Faculty_Attendance.js?v=' . filemtime(FCPATH . 'assets/Script/Faculty_Attendance.js')) ?>"></script>

        <script>
            $(document).on("input change", ".in_time, .out_time", function () {

                let row = $(this).closest("tr");

                let inTime = row.find(".in_time").val();
                let outTime = row.find(".out_time").val();

                if (!inTime || !outTime) {
                    row.find(".total_hours").text("00:00:00");
                    return;
                }

                let [inHour, inMin] = inTime.split(":").map(Number);
                let [outHour, outMin] = outTime.split(":").map(Number);

                let startMinutes = inHour * 60 + inMin;
                let endMinutes = outHour * 60 + outMin;

                if (endMinutes < startMinutes) {
                    endMinutes += 24 * 60;
                }

                let diffMinutes = endMinutes - startMinutes;

                let hours = Math.floor(diffMinutes / 60);
                let minutes = diffMinutes % 60;

                let total =
                    String(hours).padStart(2, '0') + ":" +
                    String(minutes).padStart(2, '0') + ":00";

                row.find(".total_hours").text(total);
            });

            function formatToAMPM(time24) {
                let [hour, minute] = time24.split(":");
                hour = parseInt(hour);

                let ampm = hour >= 12 ? "PM" : "AM";
                hour = hour % 12 || 12;

                return String(hour).padStart(2, '0') + ":" + minute + " " + ampm;
            }
        </script>