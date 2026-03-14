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

        <input type="hidden" id="Page_Name" value="Student_Fees_Update_Page">

        <div class="card-box mb-30">
            <div class="card-header bg-primary py-2 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 text-white">Student Fees Update</h6>
                <a href="<?php echo base_url('Fees');  ?>" class="btn btn-warning btn-sm">Back</a>
            </div>


            <form>

                <div class="container-fluid py-2">
                    <div class="row">


                        <!-- <div class="col-md-3">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="custom-select2 form-control" name="Department" id="Department">
                                </select>
                            </div>
                        </div> -->

                        <div class="col-md-3">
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
                                <label>Semester</label>
                                <select class="custom-select2 form-control" name="Semester" id="Semester">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Fees Type</label>
                                <select class="custom-select2 form-control" name="Fees_Type" id="Fees_Type">
                                </select>
                            </div>
                        </div>



                    </div>




                </div>

            </form>


            <div class="container-fluid py-4" id="Fees_Update_Table_Container" style="display:none;">
                <div style="width:100%; overflow-x:auto;">
                    <table class="table table-striped table-bordered"
                        id="Fees_Update_Table"
                        style="table-layout:fixed; width:100%; min-width:900px; border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th style="width:70px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    S.NO
                                </th>
                                <th style="width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    Department
                                </th>
                                <th style="width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    Course
                                </th>
                                <th style="width:150px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    Fees Amount
                                </th>
                                <th style="width:150px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    Update
                                </th>
                                <th style="width:100px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    Action
                                </th>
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


        <script src="<?= base_url('assets/Script/Fees_Management.js?v=' . filemtime(FCPATH . 'assets/Script/Fees_Management.js')) ?>"></script>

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