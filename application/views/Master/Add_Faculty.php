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

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2" style="color: white;">
                <h5 class="mb-0" style="color: white">New Faculty Registration</h5>
            </div>

            <div class="container-fluid">

                <form method="POST" action="<?php echo base_url('Master/Faculty_Reg_New') ?>" enctype="multipart/form-data">

                    <h5 class="mb-3 py-3">Faculty Details</h5>
                    <div class="form-row">


                        <div class="form-group col-md-3">
                            <label>Faculty ID</label>
                            <input type="text" class="form-control" name="FacultyID" id="FacultyID" value="<?php echo $Faculty_ID ?>" readonly>
                        </div>

                        <div class="form-group col-12 col-md-3">
                            <label>Title</label>
                            <select class="form-control" name="Title" id="Title">
                                <option value="">Select Title</option>
                                <option value="Dr">Dr</option>
                                <option value="Mr">Mr</option>
                                <option value="Ms">Ms</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Initial</label>
                            <input type="text" class="form-control" name="Initial" id="Initial">
                        </div>

                        <div class="form-group col-md-3">
                            <label>First Name</label>
                            <input type="text" class="form-control" name="FirstName" id="FirstName">
                        </div>


                        <div class="form-group col-12 col-md-3">
                            <label>Gender</label>
                            <select class="form-control" name="Gender" id="Gender">
                                <option value="">Select</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Date of Birth</label>
                            <input type="date" class="form-control" name="DOB" id="DOB">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Mobile No</label>
                            <input type="text" maxlength="10" class="form-control" name="MobileNo" id="MobileNo">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Email</label>
                            <input type="email" class="form-control" name="Email" id="Email">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Marital Status</label>
                            <select class="form-control custom-select2" name="MaritalStatus" id="MaritalStatus">
                                <option value="">Select</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Divorced">Divorced</option>
                                <option value="Widowed">Widowed</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Spouse Name</label>
                            <input type="text" class="form-control" name="SpouseName" id="SpouseName">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Spouse Mobile</label>
                            <input type="text" maxlength="10" class="form-control" name="SpouseMobileNo" id="SpouseMobileNo">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Spouse Email</label>
                            <input type="email" class="form-control" name="SpouseEmail" id="SpouseEmail">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Aadhaar No</label>
                            <input type="text" maxlength="12" class="form-control" name="AadhaarNo" id="AadhaarNo">
                        </div>

                        <div class="form-group col-md-3">
                            <label>PAN No</label>
                            <input type="text" maxlength="10" class="form-control" name="PANNo" id="PANNo">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Faculty Image</label>
                            <input type="file" class="form-control" name="Faculty_Image" id="Faculty_Image">
                        </div>

                    </div>

                    <h5 class="mt-4 mb-3">Address Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Present Address</label>
                            <textarea class="form-control" name="PresentAddress" id="PresentAddress"></textarea>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Present City</label>
                            <select class="form-control custom-select2" name="PresentCity" id="PresentCity"></select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Present State</label>
                            <select class="form-control custom-select2" name="PresentState" id="PresentState"></select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Present Country</label>
                            <select class="form-control custom-select2" name="PresentCountry" id="PresentCountry">
                                <option value="India">India</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Present Pincode</label>
                            <input type="number" class="form-control" name="PresentPincode" id="PresentPincode">
                        </div>

                        <div class="form-group col-md-6">
                            <label>Permanent Address</label>
                            <textarea class="form-control" name="PermanentAddress" id="PermanentAddress"></textarea>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Permanent City</label>
                            <select class="form-control custom-select2" name="PermanentCity" id="PermanentCity"></select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Permanent State</label>
                            <select class="form-control custom-select2" name="PermanentState" id="PermanentState"></select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Permanent Country</label>
                            <select class="form-control custom-select2" name="PermanentCountry" id="PermanentCountry">
                                <option value="India">India</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Permanent Pincode</label>
                            <input type="number" class="form-control" name="PermanentPincode" id="PermanentPincode">
                        </div>

                    </div>

                    <h5 class="mt-4 mb-3">Bank Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-3">
                            <label>Bank Name</label>
                            <select class="form-control custom-select2" name="BankName" id="BankName"></select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Branch Name</label>
                            <input type="text" class="form-control" name="BranchName" id="BranchName">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Account No</label>
                            <input type="text" class="form-control" name="AccountNo" id="AccountNo">
                        </div>

                        <div class="form-group col-md-3">
                            <label>IFSC Code</label>
                            <input type="text" class="form-control" name="IFSCCode" id="IFSCCode">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Form16 File</label>
                            <input type="file" class="form-control" name="Form16File" id="Form16File">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Passbook File</label>
                            <input type="file" class="form-control" name="PassbookFile" id="PassbookFile">
                        </div>

                    </div>

                    <h5 class="mt-4 mb-3">Employment Details</h5>
                    <div class="form-row">

                        <div class="form-group col-12 col-md-3">
                            <label>Category</label>
                            <select class="form-control custom-select2" name="Category" id="Category">
                                <option value="Teaching">Teaching</option>
                                <option value="Non-Teaching">Non-Teaching</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Department</label>
                            <select class="form-control custom-select2" name="Department" id="Department"></select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Designation</label>
                            <select class="custom-select2 form-control" name="Designation" id="Designation">
                                <option value="">Select Designation</option>
                                <option value="Professor">Professor</option>
                                <option value="Associate Professor">Associate Professor</option>
                                <option value="Assistant Professor">Assistant Professor</option>
                                <option value="Lecturer">Lecturer</option>
                                <option value="Teaching Assistant">Teaching Assistant</option>
                                <option value="Non-Teaching Staff">Non-Teaching Staff</option>
                            </select>
                        </div>


                        <div class="form-group col-md-3">
                            <label>Status</label>
                            <select class="form-control custom-select2" name="Status" id="Status">
                                <option value="Working">Working</option>
                                <option value="Relieved">Relieved</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Date of Joining</label>
                            <input type="date" class="form-control" name="DOJ" id="DOJ">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Date of Relieving</label>
                            <input type="date" class="form-control" name="DOR" id="DOR" readonly>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Is Active</label>
                            <select class="form-control custom-select2" name="IsActive" id="IsActive">
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>

                    </div>

                    <?php
                    // Ensure $Faculty_Education_Detail is always an array
                    $education = [];
                    if (isset($Faculty_Education_Detail)) {
                        if (is_array($Faculty_Education_Detail)) {
                            $education = $Faculty_Education_Detail;
                        } else {
                            $education = [$Faculty_Education_Detail]; // wrap single object
                        }
                    }

                    // Ensure $Faculty_Work_Exp_Detail is always an array
                    $workexp = [];
                    if (isset($Faculty_Work_Exp_Detail)) {
                        if (is_array($Faculty_Work_Exp_Detail)) {
                            $workexp = $Faculty_Work_Exp_Detail;
                        } else {
                            $workexp = [$Faculty_Work_Exp_Detail];
                        }
                    }
                    ?>

                    <h5 class="mt-4 mb-3">Education Details</h5>
                    <table class="table table-bordered" id="eduTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Qualification</th>
                                <th>University / Board</th>
                                <th>Year of Passing</th>
                                <th>Percentage / CGPA</th>
                                <th>Certificate</th>
                                <th width="80">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($education)) {
                                foreach ($education as $edu) { ?>
                                    <tr>
                                        <td><input type="text" name="Qualification[]" class="form-control" value="<?php echo $edu->Qualification; ?>"></td>
                                        <td><input type="text" name="University[]" class="form-control" value="<?php echo $edu->University; ?>"></td>
                                        <td><input type="number" name="YearOfPassing[]" class="form-control" value="<?php echo $edu->YearOfPassing; ?>"></td>
                                        <td><input type="text" name="Percentage[]" class="form-control" value="<?php echo $edu->Percentage; ?>"></td>
                                        <td><input type="file" name="EduCertificate[]" class="form-control"></td>
                                        <td><button type="button" class="btn btn-danger btn-sm removeRow">-</button></td>
                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td><input type="text" name="Qualification[]" class="form-control"></td>
                                    <td><input type="text" name="University[]" class="form-control"></td>
                                    <td><input type="number" name="YearOfPassing[]" class="form-control"></td>
                                    <td><input type="text" name="Percentage[]" class="form-control"></td>
                                    <td><input type="file" name="EduCertificate[]" class="form-control"></td>
                                    <td><button type="button" class="btn btn-success btn-sm" onclick="addEduRow()">+</button></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <h5 class="mt-4 mb-3">Work Experience</h5>
                    <table class="table table-bordered" id="workTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Organization</th>
                                <th>Designation</th>
                                <th>From Date</th>
                                <th>To Date</th>
                                <th>Experience Certificate</th>
                                <th width="80">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($workexp)) {
                                foreach ($workexp as $exp) { ?>
                                    <tr>
                                        <td><input type="text" name="WorkOrg[]" class="form-control" value="<?php echo $exp->Organization; ?>"></td>
                                        <td><input type="text" name="WorkDesig[]" class="form-control" value="<?php echo $exp->Designation; ?>"></td>
                                        <td><input type="date" name="WorkFrom[]" class="form-control" value="<?php echo $exp->FromDate; ?>"></td>
                                        <td><input type="date" name="WorkTo[]" class="form-control" value="<?php echo $exp->ToDate; ?>"></td>
                                        <td><input type="file" name="WorkFile[]" class="form-control"></td>
                                        <td><button type="button" class="btn btn-danger btn-sm removeRow">-</button></td>
                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td><input type="text" name="WorkOrg[]" class="form-control"></td>
                                    <td><input type="text" name="WorkDesig[]" class="form-control"></td>
                                    <td><input type="date" name="WorkFrom[]" class="form-control"></td>
                                    <td><input type="date" name="WorkTo[]" class="form-control"></td>
                                    <td><input type="file" name="WorkFile[]" class="form-control"></td>
                                    <td><button type="button" class="btn btn-success btn-sm" onclick="addWorkRow()">+</button></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <input type="hidden" name="CreatedBy" value="<?php echo $this->session->userdata('UserID'); ?>">
                    <input type="hidden" name="UpdatedBy" value="<?php echo $this->session->userdata('UserID'); ?>">
                    <input type="hidden" name="CreatedTime" value="<?php echo date('Y-m-d H:i:s'); ?>">
                    <input type="hidden" name="UpdatedTime" value="<?php echo date('Y-m-d H:i:s'); ?>">

                    <div class="form-row mt-4 py-3">
                        <div class="col-md-12 text-center">
                            <button type="submit" class="btn btn-success px-4">Save Faculty</button>
                        </div>
                    </div>

                </form>

            </div>
        </div>




        <script>
            function addEduRow() {
                let row = `
        <tr>
            <td><input type="text" name="Qualification[]" class="form-control"></td>
            <td><input type="text" name="University[]" class="form-control"></td>
            <td><input type="number" name="YearOfPassing[]" class="form-control"></td>
            <td><input type="text" name="Percentage[]" class="form-control"></td>
            <td><input type="file" name="EduCertificate[]" class="form-control"></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">-</button></td>
        </tr>`;
                $("#eduTable tbody").append(row);
            }

            function addWorkRow() {
                let row = `
        <tr>
            <td><input type="text" name="WorkOrg[]" class="form-control"></td>
            <td><input type="text" name="WorkDesig[]" class="form-control"></td>
            <td><input type="date" name="WorkFrom[]" class="form-control"></td>
            <td><input type="date" name="WorkTo[]" class="form-control"></td>
            <td><input type="file" name="WorkFile[]" class="form-control"></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">-</button></td>
        </tr>`;
                $("#workTable tbody").append(row);
            }

            function removeRow(btn) {
                $(btn).closest("tr").remove();
            }


        </script>

        <?php if ($this->session->flashdata('msg_type')): ?>
            <script>
                swal({
                    type: '<?php echo $this->session->flashdata('msg_type'); ?>',
                    title: '<?php echo $this->session->flashdata('msg_text'); ?>',
                    confirmButtonText: 'OK'
                });
            </script>
        <?php endif; ?>

        <script>
             $('.custom-select2').select2({
                width: '100%'
            });
        </script>

        


        <script src="<?= base_url('assets/Script/Master.js?v=' . filemtime(FCPATH . 'assets/Script/Master.js')) ?>"></script>
        <script src="<?= base_url('assets/Script/Dafault.js?v=' . filemtime(FCPATH . 'assets/Script/Dafault.js')) ?>"></script>