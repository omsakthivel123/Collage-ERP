	<div class="main-container">
	    <div class="pd-ltr-20">


	        <div class="card-box mb-30">
	            <h5 class="h5 pd-20" style="text-align:center;">Student Attendance Report</h5>


	            <div class="container py-2">
	                <div class="row">

	                    <div class="col-md-2">
	                         <div class="form-group">
                                <label>Course Type</label>
                                <select class="custom-select2 form-control" id="Course_type" name="Course_type"></select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Batch</label>
                                <select class="custom-select2 form-control" id="Batch" name="Batch"></select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="custom-select2 form-control" id="Dept" name="Dept"></select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Cours Name</label>
                                <select class="custom-select2 form-control" id="Course_name" name="Course_name"></select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Semester</label>
                                <select class="custom-select2 form-control" id="Semester" name="Semester"></select>
                            </div>
                        </div>

	                    <div class="col-md-2">
	                        <div class="form-group">
	                            <label>Section</label>
	                            <select class="custom-select2 form-control" id="Section">
	                            </select>
	                        </div>
	                    </div>
	                    <div class="col-md-2">
	                        <div class="form-group">
	                            <label>Date</label>
	                            <input class=" form-control" type="date" name="date" id="date">
	                            </select>
	                        </div>
	                    </div>

	                    <div class="col-md-2" style="margin-top: 36px;">
	                        <button class="button btn btn-secondary btn-sm" id="Student_Attendance_Report">View</button>
	                    </div>

	                </div>
	            </div>

	        </div>



<div class="card-box mb-30">
    <div class="container py-4" >
        <div class="text-end py-3">
            <button id="downloadBtn" class="btn btn-primary btn-sm">Download Excel</button>
        </div>

       <div style="overflow-x:auto; width:100%;">
            <table class="table hover multiple-select-row data-table-export nowrap">
                <thead style="background-color: #302c63; color: white;">
                    <tr>
                        <th>S.No</th>
                        <th>Student Id</th>
                        <th>Student Name</th>
                        <th>Batch</th>
                        <th>Semester</th>
                        <th>Section</th>
                        <th>H1</th>
                        <th>H2</th>
                        <th>H3</th>
                        <th>H4</th>
                        <th>H5</th>
                        <th>H6</th>
                        <th>Attendance Status</th>
                        <th>Status</th>
                        <th>Info</th>
                    </tr>
                </thead>

                <tbody id="Student_Attendance_Report_tbl"></tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('downloadBtn').addEventListener('click', function () {

        var table = document.querySelector(".data-table-export");
        if (!table) {
            console.error("Attendance table not found!");
            return;
        }

        var rows = Array.from(table.rows);

        var csvContent = rows.map((row, rowIndex) => {
            var cells = Array.from(row.cells);

            // Remove last column (Info icon)
            cells.pop();

            var formattedCells = cells.map((cell, cellIndex) => {
                var value = cell.innerText.trim();

                /*
                   IMPORTANT:
                   Attendance Status column index is ALWAYS column 12 (0-based index: 12)
                   Columns: S.No=0, StudentId=1, ..., H6=11, AttendanceStatus=12
                */
                var ATTENDANCE_STATUS_COL = 12;

                // Only convert Attendance Status column
                if (cellIndex === ATTENDANCE_STATUS_COL) {
                    switch (value) {
                        case "P": return "Present";
                        case "A": return "Absent";
                        case "L": return "Leave";
                        case "PA": return "Permission";
                        case "OD": return "On Duty";
                        default: return value;
                    }
                }

                // For all other columns → return original value
                return value;
            });

            return formattedCells.join(",");
        }).join("\n");

        var blob = new Blob([csvContent], {
            type: "text/csv;charset=utf-8;"
        });

        var link = document.createElement("a");
        link.href = URL.createObjectURL(blob);
        link.download = "Student_Attendance_Report.csv";
        link.style.display = "none";

        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
});
</script>

<script src="<?= base_url('assets/Script/Student_Attendance.js?v=' . filemtime(FCPATH.'assets/Script/Student_Attendance.js')) ?>"></script>

