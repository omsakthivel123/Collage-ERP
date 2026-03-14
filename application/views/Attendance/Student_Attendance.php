	<div class="main-container">
	    <div class="pd-ltr-20">


	        <div class="card-box mb-30">
	            <h5 class="h5 pd-20" style="text-align:center;">Student Attendance</h5>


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
	                            <input class=" form-control" type="date" name="Attendance_date" id="Attendance_date">
	                            </select>
	                        </div>
	                    </div>

	                    <div class="col-md-2" style="margin-top: 36px;">
	                        <button class="button btn btn-secondary btn-sm" id="Student_Attendance_View_Btn">View</button>
	                    </div>

	                </div>
	            </div>

	        </div>




	        <div class="card-box mb-30">
	            <div class="container py-4" id="Student_Attendance_Entry" style="display:none">
	                <h2 style="display: flex; justify-content: center; font-size: 23px;">Attendance Sheet</h2>

	                <div style="overflow-x:auto; width:100%;">
	                    <table class="table hover multiple-select-row data-table-export nowrap" id="student_attendance_entry">
	                        <thead style="background-color: #302c63; color: white;">
	                            <tr>
	                                <th>S.No</th>
	                                <th>Student ID</th>
	                                <th>Admission No</th>
	                                <th>Semester</th>
	                                <th>Name</th>
	                                <th>Hour 1</th>
	                                <th>Hour 2</th>
	                                <th>Hour 3</th>
	                                <th>Hour 4</th>
	                                <th>Hour 5</th>
	                                <th>Hour 6</th>
	                                <th>Action</th>
	                            </tr>
	                        </thead>
	                        <tbody id="Attendance_Entry"></tbody>
	                    </table>
	                </div>

	                <div class="col-md-2 mt-3">
	                    <button class="button btn btn-secondary btn-sm" id="update_attendance">Update</button>
	                </div>
	            </div>
	        </div>




<script src="<?= base_url('assets/Script/Student_Attendance.js?v=' . filemtime(FCPATH.'assets/Script/Student_Attendance.js')) ?>"></script>
