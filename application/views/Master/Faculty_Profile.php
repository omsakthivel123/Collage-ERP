<div class="main-container">
    <div class="pd-ltr-20">
        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h5 class="mb-0" style="color: white;">New Faculty Registration</h5>
            </div>

            <div class="container-fluid">
                <form method="POST" action="<?php echo base_url('Master/Faculty_Profile_Update') ?>"
                    enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Faculty ID</label>
                            <input type="text" class="form-control" name="Faculty_ID" id="Faculty_ID"
                                value="<?php echo $Faculty_Details->Faculty_ID; ?>" readonly>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Title</label>
                            <select class="form-control custom-select2" name="Title" id="Title">
                                <option value="">Select Title</option>
                                <option value="Dr" <?php echo ($Faculty_Details->Title == 'Dr') ? 'selected' : ''; ?>>Dr
                                </option>
                                <option value="Mr" <?php echo ($Faculty_Details->Title == 'Mr') ? 'selected' : ''; ?>>Mr
                                </option>
                                <option value="Ms" <?php echo ($Faculty_Details->Title == 'Ms') ? 'selected' : ''; ?>>Ms
                                </option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Initial</label>
                            <input type="text" class="form-control" name="Initial" id="Initial"
                                value="<?php echo $Faculty_Details->Initial; ?>" pattern="[A-Za-z\s]+"
                                title="Only letters allowed">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>First Name</label>
                            <input type="text" class="form-control" name="FirstName" id="FirstName"
                                value="<?php echo $Faculty_Details->FirstName; ?>" pattern="[A-Za-z\s]+"
                                title="Only letters allowed">
                        </div>


                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Middle Name</label>
                            <input type="text" class="form-control" name="MiddleName" id="MiddleName"
                                value="<?php echo $Faculty_Details->MiddleName; ?>" pattern="[A-Za-z\s]+"
                                title="Only letters allowed">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Last Name</label>
                            <input type="text" class="form-control" name="LastName" id="LastName"
                                value="<?php echo $Faculty_Details->LastName; ?>" pattern="[A-Za-z\s]+"
                                title="Only letters allowed">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Gender</label>
                            <select class="custom-select2 form-control" name="Gender" id="Gender">
                                <option value="">Select</option>
                                <option value="Male" <?php echo ($Faculty_Details->Gender == 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($Faculty_Details->Gender == 'Female') ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo ($Faculty_Details->Gender == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>DOB</label>
                            <input type="date" class="form-control" name="DOB" id="DOB"
                                value="<?php echo $Faculty_Details->DOB; ?>">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Mobile No</label>
                            <input type="text" class="form-control" name="MobileNo" id="MobileNo" maxlength="10"
                                value="<?php echo $Faculty_Details->MobileNo; ?>">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Email</label>
                            <input type="email" class="form-control" name="Email" id="Email"
                                value="<?php echo $Faculty_Details->Email; ?>">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Marital Status</label>
                            <select class="custom-select2 form-control" name="MaritalStatus" id="MaritalStatus">
                                <option value="">Select</option>
                                <option value="Single" <?php echo ($Faculty_Details->MaritalStatus == 'Single') ? 'selected' : ''; ?>>Single</option>
                                <option value="Married" <?php echo ($Faculty_Details->MaritalStatus == 'Married') ? 'selected' : ''; ?>>Married</option>
                                <option value="Divorced" <?php echo ($Faculty_Details->MaritalStatus == 'Divorced') ? 'selected' : ''; ?>>Divorced</option>
                                <option value="Widowed" <?php echo ($Faculty_Details->MaritalStatus == 'Widowed') ? 'selected' : ''; ?>>Widowed</option>
                            </select>
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Spouse Name</label>
                            <input type="text" class="form-control" name="SpouseName" id="SpouseName"
                                value="<?php echo $Faculty_Details->SpouseName; ?>">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Spouse Mobile No</label>
                            <input type="text" class="form-control" name="SpouseMobileNo" id="SpouseMobileNo"
                                maxlength="10" value="<?php echo $Faculty_Details->SpouseMobileNo; ?>">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Spouse Email</label>
                            <input type="email" class="form-control" name="SpouseEmail" id="SpouseEmail"
                                value="<?php echo $Faculty_Details->SpouseEmail; ?>">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Aadhaar No</label>
                            <input type="text" class="form-control" name="AadhaarNo" id="AadhaarNo" maxlength="12"
                                value="<?php echo $Faculty_Details->AadhaarNo; ?>">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>PAN No</label>
                            <input type="text" class="form-control" name="PANNo" id="PANNo" maxlength="10"
                                value="<?php echo $Faculty_Details->PANNo; ?>">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Faculty Image</label>

                            <input type="file" class="form-control" name="Faculty_Image">

                            <?php if (!empty($Faculty_Details->Faculty_Image)) { ?>
                                <div style="margin-top:5px;">

                                    <!-- File Name -->
                                    <p style="margin:0; font-size:13px;">
                                        <strong>File:</strong>
                                        <?php echo $Faculty_Details->Faculty_Image; ?>
                                    </p>

                                    <!-- Image Preview -->
                                    <img src="<?php echo base_url('uploads/faculty/' . $Faculty_Details->Faculty_Image); ?>"
                                        alt="Faculty Image"
                                        style="height:80px; border:1px solid #ddd; padding:3px; margin-top:5px;">
                                </div>
                            <?php } ?>
                        </div>
                    </div>

                    <!-- Address Details -->
                    <h5 class="mt-4 mb-3">Address Details</h5>
                    <div class="form-row">
                        <div class="form-group col-12 col-md-6">
                            <label>Present Address</label>
                            <textarea class="form-control" name="PresentAddress" rows="2"
                                id="PresentAddress"><?php echo $Faculty_Details->PresentAddress; ?></textarea>
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>City</label>
                            <select class="custom-select2 form-control" name="PresentCity" id="PresentCity">
                                <option value="<?php echo ($Faculty_Details->PresentCity) ?>" selected>
                                    <?php echo ($Faculty_Details->PresentCity) ?>
                                </option>
                            </select>
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>State</label>
                            <select class="custom-select2 form-control" name="PresentState" id="PresentState">
                                <option value="<?php echo ($Faculty_Details->PresentState) ?>" selected>
                                    <?php echo ($Faculty_Details->PresentState) ?>
                                </option>

                            </select>
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Country</label>
                            <select class="custom-select2 form-control" name="PresentCountry" id="PresentCountry">
                                <option value="India" <?php echo ($Faculty_Details->PresentCountry == 'India') ? 'selected' : ''; ?>>India</option>
                            </select>
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Pincode</label>
                            <input type="number" class="form-control" name="PresentPincode" id="PresentPincode"
                                maxlength="6" value="<?php echo $Faculty_Details->PresentPincode; ?>">
                        </div>

                        <div class="form-group col-12 col-md-6">
                            <label>Permanent Address</label>
                            <textarea class="form-control" name="PermanentAddress" rows="2"
                                id="PermanentAddress"><?php echo $Faculty_Details->PermanentAddress; ?></textarea>
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>City</label>
                            <select class="custom-select2 form-control" name="PermanentCity" id="PermanentCity">
                                <option value="<?php echo ($Faculty_Details->PermanentCity) ?>" selected>
                                    <?php echo ($Faculty_Details->PermanentCity) ?>
                                </option>

                            </select>
                        </div>


                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label for="State">State</label>
                            <select class="custom-select2 form-control" name="PermanentState" id="PermanentState">
                                <option value="<?php echo ($Faculty_Details->PermanentState) ?>" selected>
                                    <?php echo ($Faculty_Details->PermanentState) ?>
                                </option>

                            </select>
                        </div>




                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Country</label>
                            <select class="custom-select2 form-control" name="PermanentCountry" id="PermanentCountry">
                                <option value="India" <?php echo ($Faculty_Details->PermanentCountry == 'India') ? 'selected' : ''; ?>>India</option>
                            </select>
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Pincode</label>
                            <input type="number" class="form-control" name="PermanentPincode" id="PermanentPincode"
                                maxlength="6" value="<?php echo $Faculty_Details->PermanentPincode; ?>">
                        </div>
                    </div>

                    <!-- Bank Details -->
                    <h5 class="mt-4 mb-3">Bank Details</h5>
                    <div class="form-row">

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label for="BankName">Bank Name</label>
                            <input type="hidden" id="EditBankName" value="<?php echo $Faculty_Details->BankName; ?>">

                            <select class="custom-select2 form-control" name="BankName" id="BankName">
                                <option value="">Select Bank</option>
                            </select>
                        </div>



                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Account No</label>
                            <input type="text" class="form-control" name="AccountNo" id="AccountNo"
                                value="<?php echo $Faculty_Details->AccountNo; ?>">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>IFSC Code</label>
                            <input type="text" class="form-control" name="IFSCCode" id="IFSCCode"
                                value="<?php echo $Faculty_Details->IFSCCode; ?>">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Form16 File</label>
                            <input type="file" class="form-control" name="Form16File" id="Form16File">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Passbook File</label>
                            <input type="file" class="form-control" name="PassbookFile" id="PassbookFile">
                        </div>
                    </div>

                    <!-- Employment Details -->
                    <h5 class="mt-4 mb-3">Employment Details</h5>
                    <div class="form-row">
                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Category</label>
                            <select class="custom-select2 form-control" name="Category" id="Category">
                                <option value="Teaching" <?php echo ($Faculty_Details->CatName == 'Teaching') ? 'selected' : ''; ?>>Teaching</option>
                                <option value="Non-Teaching" <?php echo ($Faculty_Details->CatName == 'Non-Teaching') ? 'selected' : ''; ?>>Non-Teaching</option>
                            </select>
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Department</label>

                            <!-- DB value store -->
                            <input type="hidden" id="EditDepartment"
                                value="<?php echo $Faculty_Details->Department ?? ''; ?>">

                            <select class="custom-select2 form-control" name="Department" id="Departments">
                                <option value="">Select Department</option>
                            </select>

                        </div>

                        <div class="form-group col-md-3">
                            <label>Designation</label>
                            <select class="custom-select2 form-control" name="Designation" id="Designation">
                                <option value="">Select Designation</option>
                                <option value="Professor">Professor</option>
                                <option value="Associate Professor">Associate Professor</option>
                                <option value="Assistant Professor">Assistant Professor</option>
                                <option value="Professor(HOD)">Professor(HOD)</option>
                                <option value="Lecturer">Lecturer</option>
                                <option value="Teaching Assistant">Teaching Assistant</option>
                                <option value="Non-Teaching Staff">Non-Teaching Staff</option>
                            </select>
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Date of Joining (DOJ)</label>
                            <input type="date" class="form-control" name="DOJ" id="DOJ"
                                value="<?php echo $Faculty_Details->DOJ; ?>">
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Date of Relieving (DOR)</label>
                            <input type="date" class="form-control" name="DOR" id="DOR"
                                value="<?php echo $Faculty_Details->DOR; ?>" readonly>
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Is Active</label>
                            <select class="custom-select2 form-control" name="IsActive" id="IsActive">
                                <option value="Yes" <?php echo ($Faculty_Details->IsActive == 'Yes' || $Faculty_Details->IsActive == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                <option value="No" <?php echo ($Faculty_Details->IsActive == 'No' || $Faculty_Details->IsActive == 'No') ? 'selected' : ''; ?>>No</option>
                            </select>
                        </div>
                    </div>


                    <h5 class="mt-4 mb-3">User Login Details</h5>
                    <div class="form-row">
                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>UserName</label>
                            <input type="text" class="form-control" name="UserName" id="UserName"
                                value="<?php echo $Faculty_Details->UserName; ?>" readonly>
                        </div>

                        <div class="form-group col-12 col-sm-6 col-md-3">
                            <label>Password</label>
                            <input type="date" class="form-control" name="Password" id="Password"
                                value="<?php echo $Faculty_Details->Password; ?>" readonly>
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
                            <?php if (!empty($Faculty_Education_Detail)) {
                                foreach ($Faculty_Education_Detail as $edu) {
                                    ?>
                                    <tr>
                                        <td><input type="text" name="Qualification[]" class="form-control"
                                                value="<?php echo $edu->Qualification; ?>"></td>
                                        <td><input type="text" name="University[]" class="form-control"
                                                value="<?php echo $edu->University; ?>"></td>
                                        <td><input type="number" name="YearOfPassing[]" class="form-control"
                                                value="<?php echo $edu->YearOfPassing; ?>"></td>
                                        <td><input type="text" name="Percentage[]" class="form-control"
                                                value="<?php echo $edu->Percentage; ?>"></td>
                                        <td>
                                            <?php if (!empty($edu->Certificate)) { ?>
                                                <a href="<?php echo base_url('uploads/education/' . $edu->Certificate); ?>"
                                                    target="_blank">
                                                    <?php echo $edu->Certificate; ?>
                                                </a><br>
                                            <?php } ?>

                                            <input type="file" name="EduCertificate[]" class="form-control">
                                        </td>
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
                                    <td><button type="button" class="btn btn-success btn-sm"
                                            onclick="addEduRow()">+</button></td>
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
                            <?php if (!empty($Faculty_Work_Exp_Detail)) {
                                foreach ($Faculty_Work_Exp_Detail as $exp) { ?>
                                    <tr>
                                        <td><input type="text" name="WorkOrg[]" class="form-control"
                                                value="<?php echo $exp->Organization ?? ''; ?>"></td>

                                        <td><input type="text" name="WorkDesig[]" class="form-control"
                                                value="<?php echo $exp->Designation ?? ''; ?>"></td>

                                        <td><input type="date" name="WorkFrom[]" class="form-control"
                                                value="<?php echo $exp->FromDate ?? ''; ?>"></td>

                                        <td><input type="date" name="WorkTo[]" class="form-control"
                                                value="<?php echo $exp->ToDate ?? ''; ?>"></td>

                                        <td>
                                            <?php if (!empty($exp->ExperienceCertificate)) { ?>
                                                <a href="<?php echo base_url('uploads/education/' . $exp->ExperienceCertificate); ?>"
                                                    target="_blank">
                                                    <?php echo $exp->ExperienceCertificate; ?>
                                                </a><br>
                                            <?php } ?>

                                            <input type="file" name="WorkFile[]" class="form-control">
                                        </td>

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
                                    <td><button type="button" class="btn btn-success btn-sm"
                                            onclick="addWorkRow()">+</button></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <!-- Submit Button -->
                    <div class="form-row mt-4">
                        <div class="form-group col-12 text-center">
                            <button type="submit" class="btn btn-success px-4">Update Faculty</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sweet Alert -->
        <script src="<?php echo base_url('assets/src/plugins/sweetalert2/sweetalert2.all.js') ?>"></script>
        <script src="<?php echo base_url('assets/src/plugins/sweetalert2/sweet-alert.init.js') ?>"></script>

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
            // Add new Education row
            function addEduRow() {
                var row = '<tr>' +
                    '<td><input type="text" name="Qualification[]" class="form-control"></td>' +
                    '<td><input type="text" name="University[]" class="form-control"></td>' +
                    '<td><input type="number" name="YearOfPassing[]" class="form-control"></td>' +
                    '<td><input type="text" name="Percentage[]" class="form-control"></td>' +
                    '<td><input type="file" name="EduCertificate[]" class="form-control"></td>' +
                    '<td><button type="button" class="btn btn-danger btn-sm removeRow">-</button></td>' +
                    '</tr>';
                $('#eduTable tbody').append(row);
            }

            // Add new Work Experience row
            function addWorkRow() {
                var row = '<tr>' +
                    '<td><input type="text" name="WorkOrg[]" class="form-control"></td>' +
                    '<td><input type="text" name="WorkDesig[]" class="form-control"></td>' +
                    '<td><input type="date" name="WorkFrom[]" class="form-control"></td>' +
                    '<td><input type="date" name="WorkTo[]" class="form-control"></td>' +
                    '<td><input type="file" name="WorkFile[]" class="form-control"></td>' +
                    '<td><button type="button" class="btn btn-danger btn-sm removeRow">-</button></td>' +
                    '</tr>';
                $('#workTable tbody').append(row);
            }

            // Remove row
            $(document).on('click', '.removeRow', function () {
                $(this).closest('tr').remove();
            });
        </script>



        <script>
            $(document).ready(function () {

                let SelectedDepartment = ($("#EditDepartment").val() || "").trim();

                $.ajax({
                    url: baseurl + "Master/Department",
                    type: "POST",
                    dataType: "json",
                    success: function (res) {

                        let departments = res.Department_Detail || [];

                        $("#Departments").empty();
                        $("#Departments").append('<option value="">Select Department</option>');

                        $.each(departments, function (i, item) {

                            let deptName = (item.Department || "").trim();

                            let selected = (deptName === SelectedDepartment) ? "selected" : "";

                            $("#Departments").append(
                                '<option value="' + deptName + '" ' + selected + '>' + deptName + '</option>'
                            );

                        });

                        $("#Departments").trigger("change");
                    }
                });

            });
        </script>

        
        <script>
            $(document).ready(function () {



                let facultyID = "<?php echo $Faculty_Details->Faculty_ID; ?>";

                $.ajax({
                    url: baseurl + "Master/Get_Faculty_Designation",
                    type: "POST",
                    dataType: "json",
                    data: { Faculty_ID: facultyID },
                    success: function (res) {

                        if (res && res.Designation) {

                            $('#Designation')
                                .val(res.Designation)
                                .trigger('change');
                        }
                    },
                    error: function (xhr) {
                        console.log("Designation Load Error:", xhr.responseText);
                    }
                });

            });

        </script>


        <script
            src="<?= base_url('assets/Script/Master.js?v=' . filemtime(FCPATH . 'assets/Script/Master.js')) ?>"></script>
        <script
            src="<?= base_url('assets/Script/Dafault.js?v=' . filemtime(FCPATH . 'assets/Script/Dafault.js')) ?>"></script>