<style>
.text-red {
    color: red;
    font-weight: 600;
}

.status-red {
    color: red;
    font-weight: bold;
}

.status-black {
    color: #000;
    font-weight: bold;
}

td small {
    color: #555;
    font-size: 12px;
}
</style>




<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Attendance_Entry">
        <input type="hidden" id="Department" value="<?php echo $Department; ?>">
        <input type="hidden" id="User_ID" value="<?php echo $User_ID; ?>">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Attendance Complition Report</h6>
            </div>

            <form>
                <div class="container-fluid py-2">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Date</label>
                                <input class="form-control" type="Date" id="Date">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="custom-select2 form-control" id="Dept"></select>
                            </div>
                        </div>

                        <div class="col-md-1" style="margin-top: 35px;;">
                            <div class="d-flex justify-content-center">
                                <button type="button" class="btn btn-success btn-sm" id="Attendance_Student_Data">View</button>
                            </div>

                        </div>

                    </div>

                </div>
            </form>
            <div class="table-responsive">
                <table class="table nowrap" id="Students_List">
                    <thead>
                        <tr>
                            <th>Slno</th>
                            <th>Department Name</th>
                            <th>Course Name</th>
                            <th>Batch</th>
                            <th>Count</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>



        </div>


  <script>$(document).ready(function () {
    let today = new Date().toISOString().split('T')[0];
    $("#Date").val(today);
});

</script>

<script src="<?= base_url('assets/Script/Student_Attendance.js?v=' . filemtime(FCPATH.'assets/Script/Student_Attendance.js')) ?>"></script>
