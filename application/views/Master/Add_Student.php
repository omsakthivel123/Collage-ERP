<div class="main-container">
    <div class="pd-ltr-20">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2" style="color: white;">
                <h6 class="mb-0" style="color: white">New Student Registration</h>
            </div>

            <div class="container-fluid">

                <form method="POST" action="<?php echo base_url('Master/Admission_New') ?>" enctype="multipart/form-data">

                    <!-- ========================================================= -->
                    <!-- STUDENT INFORMATION -->
                    <!-- ========================================================= -->
                    <h5 class="mb-3 py-3">Student Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-3">
                            <label>Admission No</label>
                            <input type="text" class="form-control" name="Admission_No" value="<?php echo $Admission_NO; ?>" readonly>
                        </div>

                        <!-- <div class="form-group col-md-3">
                            <label>University Reg No</label>
                            <input type="text" class="form-control" name="University_Reg_No">
                        </div>

                        <div class="form-group col-md-3">
                            <label>College Code</label>
                            <input type="text" class="form-control" name="College_Code">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Roll No</label>
                            <input type="text" class="form-control" name="Roll_No" readonly>
                        </div> -->

                        <div class="form-group col-md-3">
                            <label>First Name</label>
                            <input type="text" class="form-control" name="First_Name">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Middle Name</label>
                            <input type="text" class="form-control" name="Middle_Name">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Last Name</label>
                            <input type="text" class="form-control" name="Last_Name">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Gender</label>
                            <select class="form-control custom-select2" name="Gender">
                                <option value="">Select</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>DOB</label>
                            <input type="date" class="form-control" name="DOB">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Blood Group</label>
                            <select class="form-control custom-select2" name="Blood_Group">
                                <option value="">Select</option>
                                <option>A+</option>
                                <option>A-</option>
                                <option>B+</option>
                                <option>B-</option>
                                <option>O+</option>
                                <option>O-</option>
                                <option>AB+</option>
                                <option>AB-</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Aadhaar No</label>
                            <input type="text" class="form-control" name="Aadhaar_No" maxlength="12">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Nationality</label>
                            <input type="text" class="form-control" name="Nationality">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Mother Tongue</label>
                            <input type="text" class="form-control" name="Mother_Tongue">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Religion</label>
                            <select class="form-control custom-select2" name="Religion">
                                <option value="">Select</option>
                                <option>Hindu</option>
                                <option>Muslim</option>
                                <option>Christian</option>
                                <option>Sikh</option>
                                <option>Buddhist</option>
                                <option>Jain</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Community</label>
                            <select class="form-control custom-select2" name="Community">
                                <option value="">Select</option>
                                <option>OC</option>
                                <option>BC</option>
                                <option>MBC</option>
                                <option>SC</option>
                                <option>ST</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Category</label>
                            <input type="text" class="form-control" name="Category">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Disability</label>
                            <input type="text" class="form-control" name="Disability">
                        </div>

                    </div>

                    <!-- ========================================================= -->
                    <!-- ACADEMIC DETAILS  -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">Academic Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-3">
                            <label>Department</label>
                            <select class="form-control custom-select2" name="Department" id="Department">

                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Course Type</label>
                            <select class="form-control custom-select2" name="Course_Type" id="Course_Type">

                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Course</label>
                            <select class="form-control custom-select2" name="Course" id="Course">

                            </select>
                        </div>


                        <div class="form-group col-md-3">
                            <label>Semester</label>
                            <select class="form-control custom-select2" name="Semester" id="Semester">

                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Section</label>
                            <select class="form-control custom-select2" name="Section" id="Section">

                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Batch</label>
                            <select class="form-control custom-select2" name="Batch" id="Batch">
                            </select>
                        </div>


                        <div class="form-group col-md-3">
                            <label>Mode of Admission</label>
                            <select class="form-control custom-select2" name="Mode_of_Admission">
                                <option value="">Select Mode</option>
                                <option value="Regular">Regular</option>
                                <option value="Lateral">Lateral</option>
                                <option value="Transfer">Transfer</option>
                                <!-- Add more options as needed -->
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Quota</label>
                            <select class="form-control custom-select2" name="Quota">
                                <option value="">Select Quota</option>
                                <option value="General">General</option>
                                <option value="SC">SC</option>
                                <option value="ST">ST</option>
                                <option value="OBC">OBC</option>
                                <!-- Add more options as needed -->
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Medium</label>
                            <select class="form-control custom-select2" name="Medium">
                                <option value="">Select Medium</option>
                                <option value="English">English</option>
                                <option value="Hindi">Hindi</option>
                                <option value="Regional">Regional</option>
                                <!-- Add more options as needed -->
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Admission Date</label>
                            <input type="date" class="form-control" name="Admission_Date" id="Admission_Date">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Relieving Date</label>
                            <input type="date" class="form-control" name="Relieving_Date" readonly>
                        </div>

                    </div>


                    <!-- ========================================================= -->
                    <!-- CONTACT DETAILS -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">Contact Information</h5>
                    <div class="form-row">

                        <div class="form-group col-md-4">
                            <label>Student Mobile</label>
                            <input type="text" class="form-control" name="Student_Mobile" maxlength="10">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Student Email</label>
                            <input type="email" class="form-control" name="Student_Email">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Photo Upload</label>
                            <input type="file" class="form-control" name="StudentImage">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Signature Upload</label>
                            <input type="file" class="form-control" name="Signature_Path">
                        </div>

                    </div>

                    <!-- ========================================================= -->
                    <!-- ADDRESS -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">Address Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Address Line 1</label>
                            <input type="text" class="form-control" name="Address_Line1">
                        </div>

                        <div class="form-group col-md-6">
                            <label>Address Line 2</label>
                            <input type="text" class="form-control" name="Address_Line2">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Area</label>
                            <input type="text" class="form-control" name="Area">
                        </div>

                        <div class="form-group col-md-3">
                            <label>City</label>
                            <input type="text" class="form-control" name="City">
                        </div>

                        <div class="form-group col-md-3">
                            <label>State</label>
                            <input type="text" class="form-control" name="State">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Country</label>
                            <input type="text" class="form-control" name="Country">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Pincode</label>
                            <input type="text" class="form-control" name="Pincode" maxlength="6">
                        </div>

                    </div>

                    <!-- ========================================================= -->
                    <!-- PARENT DETAILS -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">Parent / Guardian Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-4">
                            <label>Father Name</label>
                            <input type="text" class="form-control" name="Father_Name">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Father Mobile</label>
                            <input type="text" class="form-control" name="Father_Mobile">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Father Email</label>
                            <input type="email" class="form-control" name="Father_Email">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Father Occupation</label>
                            <input type="text" class="form-control" name="Father_Occupation">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Father Education</label>
                            <input type="text" class="form-control" name="Father_Education">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Mother Name</label>
                            <input type="text" class="form-control" name="Mother_Name">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Mother Mobile</label>
                            <input type="text" class="form-control" name="Mother_Mobile">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Mother Email</label>
                            <input type="email" class="form-control" name="Mother_Email">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Mother Occupation</label>
                            <input type="text" class="form-control" name="Mother_Occupation">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Mother Education</label>
                            <input type="text" class="form-control" name="Mother_Education">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Guardian Name</label>
                            <input type="text" class="form-control" name="Guardian_Name">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Guardian Mobile</label>
                            <input type="text" class="form-control" name="Guardian_Mobile">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Guardian Address</label>
                            <input type="text" class="form-control" name="Guardian_Address">
                        </div>

                    </div>

                    <!-- ========================================================= -->
                    <!-- HOSTEL & TRANSPORT -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">Hostel / Transport Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-3">
                            <label>Hostel Status</label>
                            <select class="form-control custom-select2" name="Hostel_Status">
                                <option value="">Select</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Hostel Block</label>
                            <input type="text" class="form-control" name="Hostel_Block">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Hostel Room No</label>
                            <input type="text" class="form-control" name="Hostel_Room_No">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Bus Status</label>
                            <select class="form-control custom-select2" name="Bus_Status">
                                <option value="">Select</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Bus Number</label>
                            <input type="text" class="form-control" name="Bus_Number">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Route Number</label>
                            <input type="text" class="form-control" name="Route_Number">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Pickup Point</label>
                            <input type="text" class="form-control" name="Pickup_Point">
                        </div>

                    </div>

                    <!-- ========================================================= -->
                    <!-- 10th DETAILS -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">10th Standard Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-4">
                            <label>Board</label>
                            <input type="text" class="form-control" name="Tenth_Board">
                        </div>

                        <div class="form-group col-md-4">
                            <label>School</label>
                            <input type="text" class="form-control" name="Tenth_School">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Year</label>
                            <input type="number" class="form-control" name="Tenth_Year">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Roll No</label>
                            <input type="text" class="form-control" name="Tenth_Roll_No">
                        </div>

                        <!-- SUBJECTS -->
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                            <div class="form-group col-md-3">
                                <label>Subject <?= $i ?></label>
                                <input type="text" class="form-control" name="Tenth_Subject<?= $i ?>">
                            </div>
                            <div class="form-group col-md-3">
                                <label>Marks</label>
                                <input type="number" class="form-control" name="Tenth_Subject<?= $i ?>_Marks">
                            </div>
                        <?php endfor; ?>

                        <div class="form-group col-md-3">
                            <label>Total Marks</label>
                            <input type="number" class="form-control" name="Tenth_Total_Marks">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Max Marks</label>
                            <input type="number" class="form-control" name="Tenth_Max_Marks">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Percentage</label>
                            <input type="text" class="form-control" name="Tenth_Percentage">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Grade</label>
                            <input type="text" class="form-control" name="Tenth_Grade">
                        </div>

                    </div>

                    <!-- ========================================================= -->
                    <!-- 12th DETAILS -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">12th Standard Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-4">
                            <label>Board</label>
                            <input type="text" class="form-control" name="Twelfth_Board">
                        </div>

                        <div class="form-group col-md-4">
                            <label>School</label>
                            <input type="text" class="form-control" name="Twelfth_School">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Year</label>
                            <input type="number" class="form-control" name="Twelfth_Year">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Roll No</label>
                            <input type="text" class="form-control" name="Twelfth_Roll_No">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Stream</label>
                            <input type="text" class="form-control" name="Twelfth_Stream">
                        </div>

                        <!-- SUBJECTS -->
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                            <div class="form-group col-md-3">
                                <label>Subject <?= $i ?></label>
                                <input type="text" class="form-control" name="Twelfth_Subject<?= $i ?>">
                            </div>
                            <div class="form-group col-md-3">
                                <label>Marks</label>
                                <input type="number" class="form-control" name="Twelfth_Subject<?= $i ?>_Marks">
                            </div>
                        <?php endfor; ?>

                        <div class="form-group col-md-3">
                            <label>Total Marks</label>
                            <input type="number" class="form-control" name="Twelfth_Total_Marks">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Max Marks</label>
                            <input type="number" class="form-control" name="Twelfth_Max_Marks">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Percentage</label>
                            <input type="text" class="form-control" name="Twelfth_Percentage">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Grade</label>
                            <input type="text" class="form-control" name="Twelfth_Grade">
                        </div>

                    </div>

                    <!-- ========================================================= -->
                    <!-- OTHER DETAILS -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">Other Information</h5>
                    <div class="form-row">

                        <div class="form-group col-md-3">
                            <label>RFID Number</label>
                            <input type="text" class="form-control" name="RFID_Number">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Library Card Number</label>
                            <input type="text" class="form-control" name="Library_Card_Number">
                        </div>

                        <div class="form-group col-md-3">
                            <label>LMS ID</label>
                            <input type="text" class="form-control" name="LMS_ID">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Phone Verified</label>
                            <select class="form-control custom-select2" name="Phone_Verified">
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Email Verified</label>
                            <select class="form-control custom-select2" name="Email_Verified">
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Previous Qualification</label>
                            <input type="text" class="form-control" name="Previous_Qualification">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Previous School / College</label>
                            <input type="text" class="form-control" name="Previous_School_College">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Entrance Exam Name</label>
                            <input type="text" class="form-control" name="Entrance_Exam_Name">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Entrance Rank</label>
                            <input type="text" class="form-control" name="Entrance_Rank">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Fee Category</label>
                            <input type="text" class="form-control" name="Fee_Category">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Fee Status</label>
                            <input type="text" class="form-control" name="Fee_Status">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Scholarship Eligible</label>
                            <select class="form-control custom-select2" name="Scholarship_Eligible">
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Admission Status</label>
                            <input type="text" class="form-control" name="Admission_Status">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Is Active</label>
                            <select class="form-control custom-select2" name="IsActive">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                    </div>


                    <h5 class="mt-4 mb-3">Scholarship Information</h5>
                    <div class="form-row">



                        <div class="form-group col-md-3">
                            <label>Scholarship Eligible</label>
                            <select class="form-control custom-select2" name="Scholarship_Eligible" id="Scholarship_Eligible">
                                <option value="">Select Mode</option>
                                <option value="Yes">No</option>
                                <option value="No">Yes</option>
                            </select>
                        </div>


                        <div class="form-group col-md-3">
                            <label>Goverment Scholarship</label>
                            <select class="form-control custom-select2" name="Goverment_Scholarship" id="Goverment_Scholarship">

                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Charity Scholarship</label>
                            <select class="form-control custom-select2" name="Charity_Scholarship" id="Charity_Scholarship">

                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Management Scholarship</label>
                            <select class="form-control custom-select2" name="Management_Scholarship" id="Management_Scholarship">

                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Remarks</label>
                            <input type="text" class="form-control" name="Scholarship_Remarks">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Charity Amount</label>
                            <input type="amount" class="form-control" name="Charity_Amount">
                        </div>

                    </div>

                    <!-- SUBMIT BUTTON -->
                    <div class="mt-4 text-center p-3">
                        <button type="submit" class="btn btn-success px-4">Save Student</button>
                    </div>


                </form>

            </div>
        </div>

<script src="<?= base_url('assets/Script/Master.js?v=' . filemtime(FCPATH.'assets/Script/Master.js')) ?>"></script>
<script src="<?= base_url('assets/Script/IT.js?v=' . filemtime(FCPATH.'assets/Script/IT.js')) ?>"></script>
<script src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH.'assets/Script/Default.js')) ?>"></script>


        <?php if ($this->session->flashdata('msg_type')): ?>
            <script>
                swal({
                    type: '<?php echo $this->session->flashdata('msg_type'); ?>',
                    title: '<?php echo $this->session->flashdata('msg_text'); ?>',
                    confirmButtonText: 'OK'
                });
            </script>
        <?php endif; ?>