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

    .mark-input.is-invalid {
        border: 2px solid #dc3545 !important;
        background-color: #fff5f5;
    }

    .mark-input.is-valid {
        border: 2px solid #28a745 !important;
        background-color: #f6fff8;
    }

    .row-success {
        background-color: #d4edda !important;
        transition: 0.3s;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <!-- <input type="hidden" id="Page_Name" value="Student_Mark_Entry_Page"> -->

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student Mark Entry</h6>
            </div>

            <form>
                <!-- <input type="hidden" name="Department" id="Department" value="<?php echo $Department;  ?>"> -->

                <div class="container-fluid py-2">
                    <div class="row">
                        <input type="hidden" id="Page_Name" value="Student_Mark_Entry">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="custom-select2 form-control" id="Department">
                                    <option value="">Select Department</option>
                                    <?php foreach ($Departments as $dept): ?>
                                        <option value="<?= $dept ?>">
                                            <?= $dept ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <!-- ✅ Course Type -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Course Type</label>
                                <select class="custom-select2 form-control" id="Course_Type">
                                    <option value="">Select Course Type</option>
                                </select>
                            </div>
                        </div>

                        <!-- ✅ Batch -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Batch</label>
                                <select class="custom-select2 form-control" id="Batch">
                                    <option value="">Select Batch</option>
                                </select>
                            </div>
                        </div>

                        <!-- ✅ Course -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Course</label>
                                <select class="custom-select2 form-control" id="Course">
                                    <option value="">Select Course</option>
                                </select>
                            </div>
                        </div>

                        <!-- ✅ Section -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Section</label>
                                <select class="custom-select2 form-control" id="Section">
                                    <option value="">Select Section</option>
                                </select>
                            </div>
                        </div>



                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Semester</label>
                                <select class="custom-select2 form-control" name="Semester" id="Semester">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Subject</label>
                                <select type="text" class="custom-select2 form-control" name="Subject_Name" id="Subject_Name">

                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Subject Code</label>
                                <input type="text" class="form-control" name="Subject_Code" id="Subject_Code" readonly>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Credit</label>
                                <input type="text" class="form-control" name="Subject_Credit" id="Subject_Credit" readonly>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Subject Type</label>
                                <input type="text" class="form-control" name="Subject_Type" id="Subject_Type" readonly>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Mininum Pass Mark</label>
                                <input type="text" class="form-control" name="Min_Pass_Mark" id="Min_Pass_Mark" readonly>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Examp Type</label>
                                <select class="custom-select2 form-control" name="Exam_Type" id="Exam_Type">
                                    <option value=""></option>
                                    <option value="Internal I">Internal I</option>
                                    <option value="Internal II">Internal II</option>
                                    <option value="Model">Model</option>
                                </select>
                            </div>
                        </div>


                        <div class="col-md-1" style="margin-top: 36px;">
                            <div>
                                <button type="button" class="btn btn-secondary btn-sm" id="Exam_Student_List_Btn">View</button>
                            </div>
                        </div>

                    </div>




                </div>

            </form>

            <!-- Student_List_Container -->

            <div class="container-fluid py-4" id="Student_Mark_Entry_Table_Container" style="display: none;">
                <div class="table-responsive">
                    <table class="table table-responsive table-striped" id="Student_Mark_Entry_Table" style="table-layout: fixed; width: 100%; border-collapse: collapse; overflow-x: auto;">
                        <thead>
                            <tr>
                                <th>S.NO</th>
                                <th>Roll No</th>
                                <th>Student Name</th>
                                <th>Section</th>
                                <th>Semester</th>
                                <th>Exam Type</th>
                                <th>Mark</th>
                                <th>Attendance</th>
                                <th>Action</th>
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

        <script src="<?= base_url('assets/Script/Add_Course_Instructor.js?v=' . filemtime(FCPATH . 'assets/Script/Add_Course_Instructor.js')) ?>"></script>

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

        <?php if ($this->session->flashdata('swal')):
            $swal = $this->session->flashdata('swal'); ?>

            <script>
                swal({
                    title: "<?php echo $swal['title']; ?>",
                    text: "<?php echo $swal['message']; ?>",
                    type: "<?php echo $swal['type']; ?>",
                    confirmButtonClass: "btn btn-success",
                    buttonsStyling: false
                });
            </script>

        <?php endif; ?>