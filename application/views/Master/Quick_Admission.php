<style>
    .custom-select2 {
        width: 100% !important;
    }

    .custom-select2,
    .select2-container {
        width: 100% !important;
    }

    .select2-container .select2-selection--single {
        height: 38px !important;
        padding: 4px 10px;
    }

    .select2-container {
        display: block !important;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">
        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <!-- Page Header -->
        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Quick Admission</h6>
            </div>
            <div class="container-fluid">
                <!-- Form Body -->
                <div class="card-body px-5 py-4">
                    <form id="QuickAdmissionForm">
                        <div class="row">

                            <!-- Admission No -->
                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label><b>Admission No</b></label>
                                <input type="text" class="form-control" name="Admission_No" id="Admission_No" value="<?php echo $Admission_No; ?>" readonly>


                            </div>

                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label><b>Application No</b></label>
                                <input type="text" class="form-control" id="Application_No"
                                    placeholder="Enter Application No">

                            </div>


                            <!-- Student Name -->
                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label><b>Student Name</b></label>
                                <input type="text" class="form-control" name="FirstName" id="FirstName"
                                    placeholder="Enter Student Name">
                            </div>

                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label><b>Initial</b></label>
                                <input type="text" class="form-control" name="Initial" id="Initial"
                                    placeholder="Enter Student Initial">
                            </div>

                            <!-- Mobile -->
                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label><b>Mobile No</b></label>
                                <input type="text" class="form-control" name="Student_Mobile" id="Student_Mobile"
                                    placeholder="Enter Mobile No">
                            </div>

                            <!-- Alt Mobile -->
                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label><b>Alt Mobile No</b></label>
                                <input type="text" class="form-control" name="Father_Mobile" id="Father_Mobile"
                                    placeholder="Enter Alternate Mobile">
                            </div>

                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label><b>Date of Birth</b></label>
                                <input type="date" class="form-control" name="DOB" id="DOB"
                                    placeholder="Enter DOB">
                            </div>

                           <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label>Department</label>
                                <select class="custom-select2 form-control" name="Department" id="Department">
                                </select>
                            </div>
                     

                      <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label>Course Type</label>
                                <select class="custom-select2 form-control" name="Course_Type" id="Course_Type">
                                </select>
                            </div>
                        

                       <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label>Batch</label>
                                <select class="custom-select2 form-control" name="Batch" id="Batch">
                                </select>
                            
                        </div>
                       <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label>Course</label>
                                <select class="custom-select2 form-control" name="Course" id="Course">
                                </select>
                            </div>
                      

                       <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label>Section</label>
                                <select class="custom-select2 form-control" name="Section" id="Section">
                                </select>
                            
                        </div>
                        <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label>Semester</label>
                                <select class="custom-select2 form-control" name="Semester" id="Semester">
                                </select>
                            </div>
                    

                            <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                <label>Admission Fees</label>
                                <select class="form-control custom-select2" name="Admission_Fees_Type" id="Admission_Fees_Type">
                                    <option value="No">No</option>

                                </select>
                            </div>

   <?php if ($Session['Lcode'] == 'AVCE') { ?>

                                <div class="form-group col-12 col-sm-6 col-md-4 col-lg-3">
                                    <label>Mode</label>
                                    <select class="form-control custom-select2" name="Mode" id="Mode">
                                        <option value="Regular">Regular</option>
                                        <option value="Irregular">Irregular</option>
                                    </select>
                                </div>

                            <?php } ?>

                           <div class="text-right mt-lg-4 mt-0">
                            <button type="button" id="SaveQuickAdmissionBtn" class="btn btn-success ml-2">
                                <i class="icon-copy dw dw-diskette"></i> Save Admission
                            </button>
                        </div>

                        </div>

                        <!-- Footer Buttons -->
                        

                    </form>
                </div>
            </div>
        </div>

        <div id="toastBox"
            style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px; 
                        background:#ffffff; color:#c0392b; border:1px solid #c0392b; border-radius:6px; 
                        box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600; 
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
        </div>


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

            $('.custom-select2').select2({
                width: '100%'
            });
        </script>


        <script src="<?= base_url('assets/Script/Master.js?v=' . filemtime(FCPATH . 'assets/Script/Master.js')) ?>"></script>
     <script
            src="<?= base_url('assets/Script/Fees_Management.js?v=' . filemtime(FCPATH . 'assets/Script/Fees_Management.js')) ?>"></script>

        </script>