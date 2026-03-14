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
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">
            <div class="card-header bg-primary py-2 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 text-white">Student Fees List</h6>
                <a href="<?php echo base_url('Fees');  ?>" class="btn btn-warning btn-sm">Back</a>
            </div>


            <form>

                <div class="container-fluid py-2">
                    <div class="row">


                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="custom-select2 form-control" name="Department" id="Department">
                                </select>
                            </div>
                        </div>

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
                                <label>Section</label>
                                <select class="custom-select2 form-control" name="Section" id="Section">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-1" style="margin-top: 35px;;">
                            <div class="d-flex justify-content-center">
                                <button type="button" class="btn btn-success btn-sm" id="Student_Fees_List_Btn">View</button>
                            </div>

                        </div>

                    </div>

                </div>

            </form>


            <div class="container-fluid py-4" id="Student_Fees_Table_Container" >
   <div class="d-flex justify-content-end mb-2">
        <input type="text"
            id="StudentFees_Search"
            class="form-control form-control-sm"
            placeholder="Enter Roll No / Student ID / Name"
            style="width:280px;">
    </div>
                <div style="width:100%; overflow-x:auto;">
                    <table class="table table-striped table-bordered"
                        id="Student_Fees_Table"
                        style=" border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th style="width:70px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    S.NO
                                </th>

                                <th style="width:150px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    Student ID
                                </th>
                                <th style="width:150px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    Roll No
                                </th>
                                <th style="width:150px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    Student Name
                                </th>
                                <th style="width:150px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    Total Fees
                                </th>
                                <th style="width:150px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    Concession
                                </th>
                                <th style="width:150px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    Paid
                                </th>
                                <th style="width:150px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:8px;">
                                    Pending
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