<div class="main-container">
    <div class="pd-ltr-20">

        <div class="card-box mb-30">
            <h5 class="h5 pd-20 text-center">Assigen Course Mentor</h5>

            <div class="container py-2">
                <form id="AssignForm">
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


                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Subject Name</label>
                                <select class="form-control custom-select2" id="Subject_name" name="Subject_name"></select>
                            </div>
                        </div>

                        <!-- Hidden Subject Code -->
                        <input type="hidden" id="Subject_code" name="Subject_code">


                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Faculty Department</label>
                                <select class="form-control custom-select2" id="Depts" name="Depts"></select>
                            </div>
                        </div>


                        <!-- Faculty Name Dropdown -->
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Faculty Name</label>
                                <select class="form-control custom-select2" id="Faculty_name" name="Faculty_name">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Faculty Code</label>
                                <input type="text" class="form-control" id="Faculty_code" name="Faculty_code" readonly>
                            </div>
                        </div>

                        <div class="row justify-content-end" style="margin-top: 35px;">
                            <div class="col-auto">
                                <button type="button" class="btn btn-outline-success btn-sm submit" id="Assigen_Course_Mentor">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card-box mb-30">
        <div class="container py-4">
            <div style="overflow-x:auto; width:100%;">
                <table id='assign_Course_Mentor' class="table hover multiple-select-row data-table-export nowrap">
                    <thead style="background-color: #302c63; color: white;">
                        <tr>
                            <th>S.No</th>
                            <th>Subject Name</th>
                            <th>Teacher Code</th>
                            <th>Teacher Name</th>
                            <th>Course</th>
                            <th>Semester</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody> <!-- ⭐ Add this -->
                </table>
            </div>
        </div>
    </div>

    <script src="<?php echo base_url('assets/Script/Department.js') ?>"></script>
    <script src="<?php echo base_url('assets/Script/IT.js') ?>"></script>