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
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Add_Subject_Page">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Add Subject</h6>
            </div>

            <form>
                <input type="hidden" name="Department" id="Department" value="<?php echo $Department;  ?>">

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

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Course</label>
                                <select class="custom-select2 form-control" name="Course" id="Course">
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

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Subject Code</label>
                                <input type="text" class="form-control" name="Subject_Code" id="Subject_Code">
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Subject</label>
                                <input type="text" class="form-control" name="Subject_Name" id="Subject_Name">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Credit</label>
                                <select type="text" class="custom-select2 form-control" name="Subject_Credit" id="Subject_Credit">
                                    <option value=""></option>
                                    <option value="01">01</option>
                                    <option value="02">02</option>
                                    <option value="03">03</option>
                                    <option value="04">04</option>
                                    <option value="05">05</option>
                                    <option value="06">06</option>
                                    <option value="07">07</option>
                                    <option value="08">08</option>
                                    <option value="09">09</option>
                                    <option value="10">10</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Subject Type</label>
                                <select class="custom-select2 form-control" name="Subject_Type" id="Subject_Type">
                                    <option value=""></option>
                                    <option value="Core">Core</option>
                                    <option value="Soft_Skills">Soft Skills</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Mininum Pass Mark</label>
                                <input type="text" class="form-control" name="Min_Pass_Mark" id="Min_Pass_Mark">
                            </div>
                        </div>

                    <div class="col-md-1" style="margin-top: 36px;">
                        <button type="button" class="btn btn-secondary btn-sm" id="Add_Subject_Btn">Save</button>
                    </div>

                    </div>

                    


                </div>

            </form>


            <div class="container-fluid py-4" id="Add_Subject_Table_Container" style="display: none;">
                <div class="table-responsive">
                    <table class="table table-responsive table-striped" id="Add_Subject_Table">
                        <thead>
                            <tr>
                                <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">S.NO</th>
                                <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">Batch</th>
                                <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">Course</th>
                                <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">Semester</th>
                                <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">Subject</th>
                                <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">Subject Code</th>
                                <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">Subject Credit</th>
                                <th style="white-space: nowrap; overflow: hidden;  text-align: center; padding: 8px;">Subject Type</th>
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


<script src="<?= base_url('assets/Script/Approve.js?v=' . filemtime(FCPATH.'assets/Script/Approve.js')) ?>"></script>
<script src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH.'assets/Script/Default.js')) ?>"></script>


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