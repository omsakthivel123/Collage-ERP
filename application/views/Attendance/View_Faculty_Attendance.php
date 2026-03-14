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
        <input type="hidden" id="Page_Name" value="Faculty_Details_Page">
        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Faculty Hours Attendance Entry</h6>
            </div>

            <div class="container-fluid py-2">
                <div class="row py-2">
                    <div class="form-group col-md-3">
                        <label>Attendance Date</label>
                        <input type="month" class="form-control" name="Attendance_Month" id="Attendance_Month">
                    </div>
                </div>

                <div class="row">
                    <div id="Holiday_Message" class="holiday-box"></div>
                    <div class="table-responsive">
                        <table class="table table-bordered attendance-table" id="Staff_Attendance">
                            <thead>
                                <tr>
                                    <th>Slno</th>
                                    <th>Faculty ID</th>
                                    <th>Faculty Name</th>
                                    <th>Department</th>
                                    <th>Time</th>
                                    <th>Total-Hour</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Remark</th>
                                    <th>Day Count</th>
                                </tr>
                            </thead>
                            <tbody id="Staff_Attendance_tbody">
                                <?php
                                $I = 1;

                                if (!empty($Attendance_List)) {
                                    foreach ($Attendance_List as $Row) {

                                        $StatusClass = ($Row->Status == 'PR')
                                            ? 'badge-success'
                                            : 'badge-danger';

                                        $Time = ($Row->In_Time ?: '-') . " - " . ($Row->Out_Time ?: '-');
                                        ?>
                                        <tr>

                                            <td><?= $I ?></td>

                                            <td>
                                                <span class="badge badge-primary">
                                                    <?= $Row->Faculty_ID ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?= $Row->Title ?>         <?= $Row->Initial ?>         <?= $Row->Faculty_Name ?>
                                            </td>

                                            <td><?= $Row->Department ?: '-' ?></td>

                                            <td><?= $Time ?></td>

                                            <td><?= $Row->Total_Hours ?: '-' ?></td>

                                            <td><?= date('d-m-Y', strtotime($Row->Date)) ?></td>

                                            <td>
                                                <span class="badge <?= $StatusClass ?>">
                                                    <?= $Row->Status ?>
                                                </span>
                                            </td>

                                            <td><?= $Row->Remark ?: '-' ?></td>

                                            <td><?= $Row->Day_Count ?: '0' ?></td>

                                        </tr>
                                        <?php
                                        $I++;
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="10" class="text-center text-danger">
                                            No Attendance Records Found
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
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
        </script>