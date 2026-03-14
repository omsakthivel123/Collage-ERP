
<div class="main-container">
    <div class="pd-ltr-20">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2" style="color: white;">
                <h6 class="mb-0" style="color: white">Student Profile</h>
            </div>

            <div class="container-fluid">

                <form method="POST" action="<?php echo base_url('Master/Admission_New') ?>"
                    enctype="multipart/form-data">

                    <!-- ========================================================= -->
                    <!-- STUDENT INFORMATION -->
                    <!-- ========================================================= -->
                    <h5 class="mb-3 py-3">Student Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-3">
                            <label>Admission No</label>
                            <input type="text" class="form-control" name="Admission_No"
                                value="<?php echo $Student_Details->Admission_No; ?>" readonly>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Student ID</label>
                            <input type="text" class="form-control" name="Student_ID"
                                value="<?php echo $Student_Details->Student_ID; ?>" readonly>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Application No</label>
                            <input type="text" class="form-control" name="Application_No"
                                value="<?php echo $Student_Details->Application_No; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Application Serial No</label>
                            <input type="text" class="form-control" name="Application_Serial_No"
                                value="<?php echo $Student_Details->Application_Serial_No; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Roll No</label>
                            <input type="text" class="form-control" name="Roll_No"
                                value="<?php echo $Student_Details->Roll_No; ?>" readonly>
                        </div>

                        <div class="form-group col-md-3">
                            <label>First Name</label>
                            <input type="text" class="form-control" name="First_Name"
                                value="<?php echo $Student_Details->FirstName; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Middle Name</label>
                            <input type="text" class="form-control" name="Middle_Name"
                                value="<?php echo $Student_Details->Middle_Name; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Last Name</label>
                            <input type="text" class="form-control" name="Last_Name"
                                value="<?php echo $Student_Details->Last_Name; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Gender</label>
                            <select class="form-control custom-select2" name="Gender">
                                <option value="">Select</option>

                                <option value="Female" <?php echo ($Student_Details->Gender === 'Female') ? 'selected' : ''; ?>>
                                    Female
                                </option>
                                <option value="Male" <?php echo ($Student_Details->Gender === 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Others" <?php echo ($Student_Details->Gender === 'Others') ? 'selected' : ''; ?>>Others</option>

                            </select>
                        </div>


                        <div class="form-group col-md-3">
                            <label>DOB</label>
                            <input type="date" class="form-control" id="DOB" name="DOB"
                                value="<?php echo !empty($Student_Details->DOB) ? date('Y-m-d', strtotime($Student_Details->DOB)) : ''; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Age</label>
                            <input type="text" class="form-control" id="Age" name="Age"
                                value="<?php echo $Student_Details->Age; ?>" readonly>
                        </div>

                        <div class="form-group col-md-3">

    <label>Blood Group</label>

    <select class="form-control custom-select2" name="Blood_Group" id="Blood_Group">

        <option value="">Select Blood Group</option>

        <?php

        $BloodGroups = [
            "A+", "A-",
            "A1+", "A1-",
            "A2+", "A2-",
            "B+", "B-",
            "AB+", "AB-",
            "A1B+", "A1B-",
            "A2B+", "A2B-",
            "O+", "O-"
        ];

        $SelectedBloodGroup = "";

        if (isset($Student_Details->Blood_Group)) {
            $SelectedBloodGroup = trim($Student_Details->Blood_Group);
        }

        foreach ($BloodGroups as $group) {

            $selected = "";

            if ($group == $SelectedBloodGroup) {
                $selected = "selected";
            }

            ?>

            <option value="<?php echo $group; ?>" <?php echo $selected; ?>>
                <?php echo $group; ?>
            </option>

            <?php
        }
        ?>

    </select>

</div>
                        <div class="form-group col-md-3">
                            <label>Aadhaar No</label>
                            <input type="text" class="form-control" name="Aadhaar_No" maxlength="12"
                                value="<?php echo $Student_Details->Aadhaar_No; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Nationality</label>
                            <input type="text" class="form-control" name="Nationality"
                                value="<?php echo $Student_Details->Nationality; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Mother Tongue</label>
                            <input type="text" class="form-control" name="Mother_Tongue"
                                value="<?php echo $Student_Details->Mother_Tongue; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Religion</label>
                            <input type="hidden" id="SelectedReligion"
                                value="<?php echo htmlspecialchars(trim($Student_Details->Religion ?? '')); ?>">
                            <select class="form-control custom-select2" name="Religion" id="Religion"></select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Extra Curricular Activities</label>
                            <input type="text" class="form-control" name="Co_Curricular_Activities"
                                value="<?php echo $Student_Details->Co_Curricular_Activities; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Place Of Birth</label>
                            <input type="text" class="form-control" name="Place_Of_Birth"
                                value="<?php echo $Student_Details->Place_Of_Birth; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Community</label>
                            <input type="hidden" id="SelectedCommunity"
                                value="<?php echo htmlspecialchars(trim($Student_Details->Community ?? '')); ?>">
                            <select class="form-control custom-select2" name="Community" id="Community"></select>
                        </div>


                        <div class="form-group col-md-3">
                            <label>Category</label>
                            <input type="text" class="form-control" name="Category"
                                value="<?php echo $Student_Details->Category; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Volunteers</label>
                            <select name="Volunteers" class="form-control custom-select2">
                                <option value="">Select</option>
                                <option value="NSS" <?php if ($Student_Details->Volunteers == "NSS")
                                    echo "selected"; ?>>
                                    NSS</option>
                                <option value="RRC" <?php if ($Student_Details->Volunteers == "RRC")
                                    echo "selected"; ?>>RRC
                                </option>
                                <option value="YRC" <?php if ($Student_Details->Volunteers == "YRC")
                                    echo "selected"; ?>>
                                    YRC</option>
                                <option value="No" <?php if ($Student_Details->Volunteers == "No")
                                    echo "selected"; ?>>No
                                </option>
                            </select>
                        </div>


                        <div class="form-group col-md-3">
                            <label>Disability</label>
                            <select name="Disability" class="form-control custom-select2">
                                <option value="">Select</option>
                                <option value="Yes" <?php if ($Student_Details->Disability == "Yes")
                                    echo "selected"; ?>>
                                    Yes</option>
                                <option value="No" <?php if ($Student_Details->Disability == "No")
                                    echo "selected"; ?>>No
                                </option>
                            </select>
                        </div>

                    </div>

                    <!-- ========================================================= -->
                    <!-- ACADEMIC DETAILS  -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">Academic Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-3">
                            <label>Course Type</label>
                            <input type="hidden" id="SelectedCourseType"
                                value="<?php echo htmlspecialchars(trim($Student_Details->Course_Type)); ?>">
                            <select class="form-control custom-select2" name="Course_Types" id="Course_Types"></select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Department</label>
                            <input type="hidden" id="SelectedDepartment"
                                value="<?php echo htmlspecialchars(trim($Student_Details->Department)); ?>">
                            <select class="form-control custom-select2" name="Departments" id="Departments"></select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Course</label>
                            <input type="hidden" id="SelectedCourse"
                                value="<?php echo htmlspecialchars(trim($Student_Details->Course_Code)); ?>">
                            <select class="form-control custom-select2" name="Courses" id="Courses"></select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Semester</label>
                            <input type="hidden" id="SelectedSemester"
                                value="<?php echo htmlspecialchars(trim($Student_Details->Semester)); ?>">
                            <select class="form-control custom-select2" name="Semester" id="Semester"
                                value="<?php echo $Student_Details->Semester; ?>">
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Section</label>
                            <input type="hidden" id="SelectedSection"
                                value="<?php echo htmlspecialchars(trim($Student_Details->Section)); ?>">
                            <select class="form-control custom-select2" name="Section" id="Section"></select>
                        </div>


                        <div class="form-group col-md-3">
                            <label>Batch</label>
                            <input type="hidden" id="SelectedBatch"
                                value="<?php echo htmlspecialchars((string) ($Student_Details->Blood_Group)); ?>">
                            <select class="form-control custom-select2" name="Batch" id="Batch"></select>
                        </div>




                        <div class="form-group col-md-3">
                            <label>Mode of Admission</label>
                            <select class="form-control custom-select2" name="Mode_of_Admission">
                                <option value="">Select Mode</option>

                                <option value="Regular" <?php if ($Student_Details->Mode_of_Admission == 'Regular')
                                    echo 'selected'; ?>>
                                    Regular
                                </option>

                                <option value="Lateral" <?php if ($Student_Details->Mode_of_Admission == 'Lateral')
                                    echo 'selected'; ?>>
                                    Lateral
                                </option>

                                <option value="Transfer" <?php if ($Student_Details->Mode_of_Admission == 'Transfer')
                                    echo 'selected'; ?>>
                                    Transfer
                                </option>
                            </select>
                        </div>


                       <div class="form-group col-md-3">

<label>Quota</label>

<select class="form-control custom-select2" name="Quota" id="Quota">

<option value="">Select Quota</option>

<?php

$Quotas = [
"Management",
"Government",
"Any other",
"Lateral Entry",
"Private"
];

$SelectedQuota = "";

if(isset($Student_Details->Quota)){
    $SelectedQuota = trim($Student_Details->Quota);
}

foreach($Quotas as $quota){

    $selected = ($quota == $SelectedQuota) ? "selected" : "";

    echo "<option value='$quota' $selected>$quota</option>";
}

?>

</select>

</div>


                        <div class="form-group col-md-3">
                            <label>Exam Registeration No</label>
                            <input type="text" class="form-control" name="University_Reg_No"
                                value="<?php echo $Student_Details->University_Reg_No; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>UMIS No</label>
                            <input type="text" class="form-control" name="UMIS_No"
                                value="<?php echo $Student_Details->UMIS_No; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>APAAR</label>
                            <input type="text" class="form-control" name="APAAR"
                                value="<?php echo $Student_Details->APAAR; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>If your Bro/Sis Studying In This College</label>
                            <select class="form-control custom-select2" name="Siblings_Status" id="Siblings_Status">
                                <option value="">Select</option>
                                <option value="Yes" <?php if ($Student_Details->Siblings_Status == "Yes")
                                    echo "selected"; ?>>Yes</option>
                                <option value="No" <?php if ($Student_Details->Siblings_Status == "No")
                                    echo "selected"; ?>>No</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Name and Batch</label>
                            <input type="text" class="form-control" name="Siblings_Details" id="Siblings_Details"
                                value="<?php echo $Student_Details->Siblings_Details; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Admission Date</label>
                            <input type="date" class="form-control" name="DOJ" id="DOJ"
                                value="<?php echo $Student_Details->Admission_Date; ?>" readonly>
                        </div>



                    </div>

                    <!-- ========================================================= -->
                    <!-- CONTACT DETAILS -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">Contact Information</h5>
                    <div class="form-row">

                        <div class="form-group col-md-4">
                            <label>Student Mobile</label>
                            <input type="text" class="form-control" name="Student_Mobile" maxlength="10"
                                value="<?php echo $Student_Details->Student_Mobile; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Student Email</label>
                            <input type="email" class="form-control" name="Student_Email"
                                value="<?php echo $Student_Details->Student_Email; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Photo Upload</label>
                            <input type="file" class="form-control" name="StudentImage"
                                value="<?php echo $Student_Details->Photo_Path; ?>">
                        </div>



                    </div>

                    <!-- ========================================================= -->
                    <!-- ADDRESS -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">Address Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-6">
                            <label>Address Line 1</label>
                            <input type="text" class="form-control" name="Address_Line1"
                                value="<?php echo $Student_Details->Address_Line1; ?>">
                        </div>

                        <div class="form-group col-md-6">
                            <label>Address Line 2</label>
                            <input type="text" class="form-control" name="Address_Line2"
                                value="<?php echo $Student_Details->Address_Line2; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Area</label>
                            <input type="text" class="form-control" name="Area"
                                value="<?php echo $Student_Details->Area; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Post Office Name</label>
                            <input type="text" class="form-control" name="Post_Office"
                                value="<?php echo $Student_Details->Post_Office; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Pincode</label>
                            <input type="text" class="form-control" name="Pincode" maxlength="6"
                                value="<?php echo $Student_Details->Pincode; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>City</label>
                            <input type="text" class="form-control" name="City"
                                value="<?php echo $Student_Details->City; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>State</label>
                            <input type="text" class="form-control" name="State"
                                value="<?php echo $Student_Details->State; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Country</label>
                            <input type="text" class="form-control" name="Country"
                                value="<?php echo $Student_Details->Country; ?>">
                        </div>

                    </div>

                    <!-- ========================================================= -->
                    <!-- PARENT DETAILS -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">Parent / Guardian Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-4">
                            <label>Father Name</label>
                            <input type="text" class="form-control" name="Father_Name"
                                value="<?php echo $Student_Details->Father_Name; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Father Mobile</label>
                            <input type="text" class="form-control" name="Father_Mobile"
                                value="<?php echo $Student_Details->Father_Mobile; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Father Email</label>
                            <input type="email" class="form-control" name="Father_Email"
                                value="<?php echo $Student_Details->Father_Email; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Father Occupation</label>
                            <input type="text" class="form-control" name="Father_Occupation"
                                value="<?php echo $Student_Details->Father_Occupation; ?>">
                        </div>
                        <div class="form-group col-md-4">
                            <label>Father Income</label>
                            <input type="text" class="form-control" name="Father_Income"
                                value="<?php echo $Student_Details->Father_Income; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Father Education</label>
                            <input type="text" class="form-control" name="Father_Education"
                                value="<?php echo $Student_Details->Father_Education; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Mother Name</label>
                            <input type="text" class="form-control" name="Mother_Name"
                                value="<?php echo $Student_Details->Mother_Name; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Mother Mobile</label>
                            <input type="text" class="form-control" name="Mother_Mobile"
                                value="<?php echo $Student_Details->Mother_Mobile; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Mother Email</label>
                            <input type="email" class="form-control" name="Mother_Email"
                                value="<?php echo $Student_Details->Mother_Email; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Mother Occupation</label>
                            <input type="text" class="form-control" name="Mother_Occupation"
                                value="<?php echo $Student_Details->Mother_Occupation; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Mother Income</label>
                            <input type="text" class="form-control" name="Mother_Income"
                                value="<?php echo $Student_Details->Mother_Income; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Mother Education</label>
                            <input type="text" class="form-control" name="Mother_Education"
                                value="<?php echo $Student_Details->Mother_Education; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Guardian Name</label>
                            <input type="text" class="form-control" name="Guardian_Name"
                                value="<?php echo $Student_Details->Guardian_Name; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Guardian Mobile</label>
                            <input type="text" class="form-control" name="Guardian_Mobile"
                                value="<?php echo $Student_Details->Guardian_Mobile; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Guardian Address</label>
                            <input type="text" class="form-control" name="Guardian_Address"
                                value="<?php echo $Student_Details->Guardian_Address; ?>">
                        </div>

                    </div>

                    <!-- ========================================================= -->
                    <!-- HOSTEL & TRANSPORT -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">Hostel / Transport Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-3">
                            <label>Hostel Status</label>
                            <select class="form-control custom-select2" name="Hostel_Status"
                                value="<?php echo $Student_Details->Hostel_Status; ?>">
                                <option value="">Select</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Hostel Block</label>
                            <input type="text" class="form-control" name="Hostel_Block"
                                value="<?php echo $Student_Details->Hostel_Block; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Hostel Room No</label>
                            <input type="text" class="form-control" name="Hostel_Room_No"
                                value="<?php echo $Student_Details->Hostel_Room_No; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Mode Of Transport</label>
                            <select class="form-control custom-select2" name="Mode_Of_Transport">
                                <option value="">Select</option>

                                <option value="Private" <?php if ($Student_Details->Mode_Of_Transport == "Private")
                                    echo "selected"; ?>>
                                    Private
                                </option>

                                <option value="College" <?php if ($Student_Details->Mode_Of_Transport == "College")
                                    echo "selected"; ?>>
                                    College
                                </option>

                                <option value="Anyother" <?php if ($Student_Details->Mode_Of_Transport == "Anyother")
                                    echo "selected"; ?>>
                                    Anyother
                                </option>

                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Bus Status</label>
                            <select class="form-control custom-select2" name="Bus_Status"
                                value="<?php echo $Student_Details->Bus_Status; ?>">
                                <option value="">Select</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Bus Number</label>
                            <input type="text" class="form-control" name="Bus_Number"
                                value="<?php echo $Student_Details->Bus_Number; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Route Number</label>
                            <input type="text" class="form-control" name="Route_Number"
                                value="<?php echo $Student_Details->Route_Number; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Pickup Point</label>
                            <input type="text" class="form-control" name="Pickup_Point"
                                value="<?php echo $Student_Details->Pickup_Point; ?>">
                        </div>

                    </div>

                    <!-- ========================================================= -->
                    <!-- 10th DETAILS -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">10th Standard Details</h5>
                    <div class="form-row">

                        <div class="form-group col-md-4">
                            <label>Board</label>
                            <input type="text" class="form-control" name="Tenth_Board"
                                value="<?php echo $Student_Details->Tenth_Board; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>School</label>
                            <input type="text" class="form-control" name="Tenth_School"
                                value="<?php echo $Student_Details->Tenth_School; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Year</label>
                            <input type="number" class="form-control" name="Tenth_Year"
                                value="<?php echo $Student_Details->Tenth_Year; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Roll No</label>
                            <input type="text" class="form-control" name="Tenth_Roll_No"
                                value="<?php echo $Student_Details->Tenth_Roll_No; ?>">
                        </div>

                        <!-- SUBJECTS -->
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                            <div class="form-group col-md-3">
                                <label>Subject <?= $i ?></label>
                                <input type="text" class="form-control" name="Tenth_Subject<?= $i ?>"
                                    value="<?php echo $Student_Details->{"Tenth_Subject" . $i}; ?>">
                            </div>
                            <div class="form-group col-md-3">
                                <label>Marks</label>
                                <input type="number" class="form-control" name="Tenth_Subject<?= $i ?>_Marks"
                                    value="<?php echo $Student_Details->{"Tenth_Subject" . $i . "_Marks"}; ?>">
                            </div>
                        <?php endfor; ?>

                        <div class="form-group col-md-3">
                            <label>Total Marks</label>
                            <input type="number" class="form-control" name="Tenth_Total_Marks"
                                value="<?php echo $Student_Details->Tenth_Total_Marks; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Max Marks</label>
                            <input type="number" class="form-control" name="Tenth_Max_Marks"
                                value="<?php echo $Student_Details->Tenth_Max_Marks; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Percentage</label>
                            <input type="text" class="form-control" name="Tenth_Percentage" value>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Grade</label>
                            <input type="text" class="form-control" name="Tenth_Grade"
                                value="<?php echo $Student_Details->Tenth_Grade; ?>">
                        </div>

                    </div>

                    <!-- ========================================================= -->
                    <!-- 12th DETAILS -->
                    <!-- ========================================================= -->
                                        <?php 
$DegreeType = $Student_Details->Course_Type;
?>

<?php if($DegreeType != "PG"){ ?>

<!-- ================= 12th STANDARD DETAILS ================= -->

<h5 class="mt-4 mb-3">12th Standard Details</h5>
<div class="form-row">

<div class="form-group col-md-4">
<label>Board</label>
<input type="text" class="form-control" name="Twelfth_Board"
value="<?php echo $Student_Details->Twelfth_Board; ?>">
</div>

<div class="form-group col-md-4">
<label>School</label>
<input type="text" class="form-control" name="Twelfth_School"
value="<?php echo $Student_Details->Twelfth_School; ?>">
</div>

<div class="form-group col-md-4">
<label>Year</label>
<input type="number" class="form-control" name="Twelfth_Year"
value="<?php echo $Student_Details->Twelfth_Year; ?>">
</div>

<div class="form-group col-md-4">
<label>Roll No</label>
<input type="text" class="form-control" name="Twelfth_Roll_No"
value="<?php echo $Student_Details->Twelfth_Roll_No; ?>">
</div>

<div class="form-group col-md-4">
<label>Stream</label>
<input type="text" class="form-control" name="Twelfth_Stream"
value="<?php echo $Student_Details->Twelfth_Stream; ?>">
</div>

<!-- SUBJECTS -->

<?php for ($i = 1; $i <= 6; $i++): ?>

<div class="form-group col-md-3">
<label>Subject <?= $i ?></label>
<input type="text" class="form-control" name="Twelfth_Subject<?= $i ?>"
value="<?php echo $Student_Details->{"Twelfth_Subject".$i}; ?>">
</div>

<div class="form-group col-md-3">
<label>Marks</label>
<input type="number" class="form-control"
name="Twelfth_Subject<?= $i ?>_Marks"
value="<?php echo $Student_Details->{"Twelfth_Subject".$i."_Marks"}; ?>">
</div>

<?php endfor; ?>

<div class="form-group col-md-3">
<label>Total Marks</label>
<input type="number" class="form-control"
name="Twelfth_Total_Marks"
value="<?php echo $Student_Details->Twelfth_Total_Marks; ?>">
</div>

<div class="form-group col-md-3">
<label>Max Marks</label>
<input type="number" class="form-control"
name="Twelfth_Max_Marks"
value="<?php echo $Student_Details->Twelfth_Max_Marks; ?>">
</div>

<div class="form-group col-md-3">
<label>Percentage</label>
<input type="text" class="form-control"
name="Twelfth_Percentage"
value="<?php echo $Student_Details->Twelfth_Percentage; ?>">
</div>

<div class="form-group col-md-3">
<label>Grade</label>
<input type="text" class="form-control"
name="Twelfth_Grade"
value="<?php echo $Student_Details->Twelfth_Grade; ?>">
</div>

<div class="form-group col-md-3">
<label>EMIS No</label>
<input type="text" class="form-control"
name="EMIS_No"
value="<?php echo $Student_Details->EMIS_No; ?>">
</div>

</div>

<?php } ?>



<?php if($DegreeType == "PG"){ ?>

<!-- ================= COLLEGE DETAILS ================= -->

<h5 class="mt-4 mb-3">College Details</h5>

<div class="form-row">

<div class="form-group col-md-3">
<label>Degree Type</label>

<select class="form-control custom-select2" name="UG_Degree_Type">

<option value="">Select Degree Type</option>

<option value="UG"
<?php if($Student_Details->UG_Degree_Type=='UG') echo 'selected'; ?>>UG</option>

<option value="PG"
<?php if($Student_Details->UG_Degree_Type=='PG') echo 'selected'; ?>>PG</option>

<option value="Tamil Nadu H.S.C"
<?php if($Student_Details->UG_Degree_Type=='Tamil Nadu H.S.C') echo 'selected'; ?>>Tamil Nadu H.S.C</option>

<option value="Delhi-A.I.S.S.C"
<?php if($Student_Details->UG_Degree_Type=='Delhi-A.I.S.S.C') echo 'selected'; ?>>Delhi-A.I.S.S.C</option>

<option value="I.S.C"
<?php if($Student_Details->UG_Degree_Type=='I.S.C') echo 'selected'; ?>>I.S.C</option>

<option value="CBSE"
<?php if($Student_Details->UG_Degree_Type=='CBSE') echo 'selected'; ?>>CBSE</option>

</select>

</div>


<div class="form-group col-md-3">

<label>Degree</label>

<select class="form-control custom-select2" name="UG_Degree">

<option value="">Select Degree</option>

<option value="B.Tech" <?php if($Student_Details->UG_Degree=='B.Tech') echo 'selected'; ?>>B.Tech</option>

<option value="B.E" <?php if($Student_Details->UG_Degree=='B.E') echo 'selected'; ?>>B.E</option>

<option value="B.Sc" <?php if($Student_Details->UG_Degree=='B.Sc') echo 'selected'; ?>>B.Sc</option>

<option value="B.A" <?php if($Student_Details->UG_Degree=='B.A') echo 'selected'; ?>>B.A</option>

<option value="B.Com" <?php if($Student_Details->UG_Degree=='B.Com') echo 'selected'; ?>>B.Com</option>

<option value="PGDM" <?php if($Student_Details->UG_Degree=='PGDM') echo 'selected'; ?>>PGDM</option>

<option value="M.Tech" <?php if($Student_Details->UG_Degree=='M.Tech') echo 'selected'; ?>>M.Tech</option>

<option value="M.E" <?php if($Student_Details->UG_Degree=='M.E') echo 'selected'; ?>>M.E</option>

<option value="M.Sc" <?php if($Student_Details->UG_Degree=='M.Sc') echo 'selected'; ?>>M.Sc</option>

<option value="M.A" <?php if($Student_Details->UG_Degree=='M.A') echo 'selected'; ?>>M.A</option>

<option value="M.Com" <?php if($Student_Details->UG_Degree=='M.Com') echo 'selected'; ?>>M.Com</option>

<option value="Others" <?php if($Student_Details->UG_Degree=='Others') echo 'selected'; ?>>Others</option>

</select>

</div>

<div class="form-group col-md-3">

<label>Year Of Passing</label>

<input type="text" class="form-control"
name="UG_Year_Of_Passing"
value="<?php echo $Student_Details->UG_Year_Of_Passing; ?>">

</div>

<div class="form-group col-md-3">

<label>University Name</label>

<input type="text" class="form-control"
name="UG_University_Name"
value="<?php echo $Student_Details->UG_University_Name; ?>">

</div>

<div class="form-group col-md-3">

<label>Institution Name</label>

<input type="text" class="form-control"
name="UG_Institution_Name"
value="<?php echo $Student_Details->UG_Institution_Name; ?>">

</div>

<div class="form-group col-md-3">

<label>Mode</label>

<select class="form-control custom-select2" name="UG_Mode">

<option value="">Select Mode</option>

<option value="Regular"
<?php if($Student_Details->UG_Mode=='Regular') echo 'selected'; ?>>Regular</option>

<option value="Distance Education"
<?php if($Student_Details->UG_Mode=='Distance Education') echo 'selected'; ?>>Distance Education</option>

</select>

</div>

<div class="form-group col-md-3">

<label>Pass Percentage</label>

<input type="text"
class="form-control"
name="UG_Pass_Percentage"
value="<?php echo $Student_Details->UG_Pass_Percentage; ?>">

</div>

<div class="form-group col-md-3">

<label>Specialization</label>

<input type="text"
class="form-control"
name="UG_Specialization"
value="<?php echo $Student_Details->UG_Specialization; ?>">

</div>

</div>

<?php } ?>

                    <!-- ========================================================= -->
                    <!-- OTHER DETAILS -->
                    <!-- ========================================================= -->
                    <h5 class="mt-4 mb-3">Other Information</h5>
                    <div class="form-row">

                        <div class="form-group col-md-3">
                            <label>RFID Number</label>
                            <input type="text" class="form-control" name="RFID_Number"
                                value="<?php echo $Student_Details->RFID_Number; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Library Card Number</label>
                            <input type="text" class="form-control" name="Library_Card_Number"
                                value="<?php echo $Student_Details->Library_Card_Number; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>LMS ID</label>
                            <input type="text" class="form-control" name="LMS_ID"
                                value="<?php echo $Student_Details->LMS_ID; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Phone Verified</label>
                            <select class="form-control custom-select2" name="Phone_Verified"
                                value="<?php echo $Student_Details->Phone_Verified; ?>">
                                <option value="No">No</option>
                                <option value="Yes">Yes</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Email Verified</label>
                            <select class="form-control custom-select2" name="Email_Verified"
                                value="<?php echo $Student_Details->Email_Verified; ?>">
                                <option value="No">No</option>
                                <option value="Yes">Yes</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Previous Qualification</label>
                            <input type="text" class="form-control" name="Previous_Qualification"
                                value="<?php echo $Student_Details->Previous_Qualification; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Previous School / College</label>
                            <input type="text" class="form-control" name="Previous_School_College"
                                value="<?php echo $Student_Details->Previous_School_College; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Entrance Exam Name</label>
                            <input type="text" class="form-control" name="Entrance_Exam_Name"
                                value="<?php echo $Student_Details->Entrance_Exam_Name; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Entrance Rank</label>
                            <input type="text" class="form-control" name="Entrance_Rank"
                                value="<?php echo $Student_Details->Entrance_Rank; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Fee Category</label>
                            <input type="text" class="form-control" name="Fee_Category"
                                value="<?php echo $Student_Details->Fee_Category; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Fee Status</label>
                            <input type="text" class="form-control" name="Fee_Status"
                                value="<?php echo $Student_Details->Fee_Status; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Scholarship Eligible</label>
                            <select class="form-control custom-select2" name="Scholarship_Eligible"
                                value="<?php echo $Student_Details->Scholarship_Eligible; ?>">
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Admission Status</label>
                            <input type="text" class="form-control" name="Admission_Status"
                                value="<?php echo $Student_Details->Admission_Status; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Is Active</label>
                            <select class="form-control custom-select2" name="IsActive" id="IsActive">
                                <option value="Yes" <?= ($Student_Details->IsActive == "Yes") ? "selected" : ""; ?>>Active
                                </option>
                                <option value="No" <?= ($Student_Details->IsActive == "No") ? "selected" : ""; ?>>In Active
                                </option>
                            </select>
                        </div>

                        <div class="col-md-12 p-0" id="releave_section" style="display:none;">
                            <div class="form-row">

                                <div class="form-group col-md-3">
                                    <label>Relieving Date</label>
                                    <input type="date" class="form-control" name="Relieving_Date"
                                        value="<?php echo $Student_Details->Relieving_Date; ?>">
                                </div>


                                <div class="form-group col-md-3">
                                    <label>Reason of Relieving</label>
                                    <input type="text" name="Reason_For_Relieving" class="form-control"
                                        value="<?= $Student_Details->Reason_For_Relieving; ?>">
                                </div>

                            </div>
                        </div>


                    </div>


                    <h5 class="mt-4 mb-3">Bank Information</h5>

                    <div class="form-row">

                        <div class="form-group col-md-3">
                            <label>IFSC</label>
                            <input type="text" class="form-control" name="IFSC_Code"
                                value="<?php echo $Student_Details->IFSC_Code; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Bank Name</label>
                            <input type="text" class="form-control" name="Bank_Name"
                                value="<?php echo $Student_Details->Bank_Name; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Bank Address</label>
                            <input type="text" class="form-control" name="Bank_Address"
                                value="<?php echo $Student_Details->Bank_Address; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>MICR No</label>
                            <input type="text" class="form-control" name="MICR_No"
                                value="<?php echo $Student_Details->MICR_No; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Account No</label>
                            <input type="text" class="form-control" name="Account_No"
                                value="<?php echo $Student_Details->Account_No; ?>">
                        </div>
                    </div>

                    <h5 class="mt-4 mb-3">Scholarship Information</h5>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label>Scholarship Eligible</label>
                            <select class="form-control custom-select2" id="Scholarship_Eligible"
                                name="Scholarship_Eligible">
                                <option value="Yes" <?= ($Student_Details->Scholarship_Eligible == 'Yes') ? 'selected' : '' ?>>Yes</option>
                                <option value="No" <?= ($Student_Details->Scholarship_Eligible == 'No') ? 'selected' : '' ?>>No</option>
                            </select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Government Scholarship</label>
                            <select class="form-control custom-select2" id="Goverment_Scholarship"
                                name="Goverment_Scholarship"></select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Charity Scholarship</label>
                            <select class="form-control custom-select2" id="Charity_Scholarship"
                                name="Charity_Scholarship"></select>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Management Scholarship</label>
                            <select class="form-control custom-select2" id="Management_Scholarship"
                                name="Management_Scholarship"></select>
                        </div>


                        <div class="form-group col-md-6">
                            <label>Remarks</label>
                            <input type="text" class="form-control" name="Scholarship_Remarks"
                                value="<?php echo $Student_Details->Scholarship_Remarks; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Referred By</label>
                            <input type="text" class="form-control" name="Referred_by"
                                value="<?php echo $Student_Details->Referred_by; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Charity Amount</label>
                            <input type="amount" class="form-control" name="Charity_Amount"
                                value="<?php echo $Student_Details->Charity_Amount; ?>">
                        </div>

                    </div>

                    <h5 class="mt-4 mb-3">Student Documents</h5>

                    <div class="form-row">


                        <div class="form-group col-md-4">
                            <label>Aadhaar Card</label>
                            <input type="file" class="form-control" name="Aadhaar_Card">

                            <?php if (!empty($Student_Details->Aadhaar_Card_Document)) { ?>
                                <small class="text-success">
                                    Uploaded:
                                    <a href="<?php echo base_url('assets/Images/Student_Documents/Aadhaar_Card_Details/' . $Student_Details->Aadhaar_Card_Document); ?>"
                                        target="_blank">
                                        <?php echo $Student_Details->Aadhaar_Card_Document; ?>
                                    </a>
                                </small>
                            <?php } ?>
                        </div>


                        <div class="form-group col-md-4">
                            <label>Admission Form</label>
                            <input type="file" class="form-control" name="Admission_Form">

                            <?php if (!empty($Student_Details->Admission_Form)) { ?>
                                <small class="text-success">
                                    Uploaded:
                                    <a href="<?php echo base_url('assets/Images/Student_Documents/Admission_Form/' . $Student_Details->Admission_Form); ?>"
                                        target="_blank">
                                        <?php echo $Student_Details->Admission_Form; ?>
                                    </a>
                                </small>
                            <?php } ?>
                        </div>


                        <div class="form-group col-md-4">
                            <label>Bank Pass Book</label>
                            <input type="file" class="form-control" name="Bank_Pass_Book">

                            <?php if (!empty($Student_Details->Bank_Pass_Book)) { ?>
                                <small class="text-success">
                                    Uploaded:
                                    <a href="<?php echo base_url('assets/Images/Student_Documents/Bank_Pass_Book/' . $Student_Details->Bank_Pass_Book); ?>"
                                        target="_blank">
                                        <?php echo $Student_Details->Bank_Pass_Book; ?>
                                    </a>
                                </small>
                            <?php } ?>
                        </div>


                        <div class="form-group col-md-4">
                            <label>Community Certificate</label>
                            <input type="file" class="form-control" name="Community_Certificate">

                            <?php if (!empty($Student_Details->Community_Certificate)) { ?>
                                <small class="text-success">
                                    Uploaded:
                                    <a href="<?php echo base_url('assets/Images/Student_Documents/Community_Certificate/' . $Student_Details->Community_Certificate); ?>"
                                        target="_blank">
                                        <?php echo $Student_Details->Community_Certificate; ?>
                                    </a>
                                </small>
                            <?php } ?>
                        </div>


                        <div class="form-group col-md-4">
                            <label>Transfer Certificate</label>
                            <input type="file" class="form-control" name="Transfer_Certificate">

                            <?php if (!empty($Student_Details->Transfer_Certificate)) { ?>
                                <small class="text-success">
                                    Uploaded:
                                    <a href="<?php echo base_url('assets/Images/Student_Documents/Transfer_Certificate/' . $Student_Details->Transfer_Certificate); ?>"
                                        target="_blank">
                                        <?php echo $Student_Details->Transfer_Certificate; ?>
                                    </a>
                                </small>
                            <?php } ?>
                        </div>


                        <div class="form-group col-md-4">
                            <label>SSLC Mark Sheet</label>
                            <input type="file" class="form-control" name="SSLC_MarkSheet">

                            <?php if (!empty($Student_Details->SSLC_MarkSheet)) { ?>
                                <small class="text-success">
                                    Uploaded:
                                    <a href="<?php echo base_url('assets/Images/Student_Documents/SSLC_Mark_Sheet/' . $Student_Details->SSLC_MarkSheet); ?>"
                                        target="_blank">
                                        <?php echo $Student_Details->SSLC_MarkSheet; ?>
                                    </a>
                                </small>
                            <?php } ?>
                        </div>


                        <div class="form-group col-md-4">
                            <label>HSC (11th) Mark Sheet</label>
                            <input type="file" class="form-control" name="HSC_XI_MarkSheet">

                            <?php if (!empty($Student_Details->HSC_XI_MarkSheet)) { ?>
                                <small class="text-success">
                                    Uploaded:
                                    <a href="<?php echo base_url('assets/Images/Student_Documents/HSC_XI_Marksheet/' . $Student_Details->HSC_XI_MarkSheet); ?>"
                                        target="_blank">
                                        <?php echo $Student_Details->HSC_XI_MarkSheet; ?>
                                    </a>
                                </small>
                            <?php } ?>
                        </div>


                        <div class="form-group col-md-4">
                            <label>HSC (12th) Mark Sheet</label>
                            <input type="file" class="form-control" name="HSC_XII_MarkSheet">

                            <?php if (!empty($Student_Details->HSC_XII_MarkSheet)) { ?>
                                <small class="text-success">
                                    Uploaded:
                                    <a href="<?php echo base_url('assets/Images/Student_Documents/HSC_XII_Marksheet/' . $Student_Details->HSC_XII_MarkSheet); ?>"
                                        target="_blank">
                                        <?php echo $Student_Details->HSC_XII_MarkSheet; ?>
                                    </a>
                                </small>
                            <?php } ?>
                        </div>

                        <div class="form-group col-md-4">
    <label>Document Enclosed</label>

    <?php
    $selectedDocs = !empty($Student_Details->Document_Enclosed)
        ? explode(',', $Student_Details->Document_Enclosed)
        : [];
    ?>

    <div class="dropdown">
        <button class="form-control text-left dropdown-toggle"
                type="button"
                id="docDropdown"
                data-toggle="dropdown">
            Select Documents
        </button>

        <div class="dropdown-menu p-3"
             style="width:100%; max-height:250px; overflow-y:auto;">

            <?php
            $documents = [
                "Aadhar Card",
                "Bank Pass Book",
                "Community Certificate",
                "Transfer Certificate",
                "X th Mark Sheet",
                "XI th Mark Sheet",
                "XII th Mark Sheet"
            ];

            foreach ($documents as $doc) {
            ?>
                <div class="form-check">
                    <input class="form-check-input doc-check"
                           type="checkbox"
                           name="Document_Enclosed[]"
                           value="<?php echo $doc; ?>"
                           <?php if(in_array($doc, $selectedDocs)) echo "checked"; ?>>
                    <label class="form-check-label">
                        <?php echo $doc; ?>
                    </label>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
</div>

                   

                    <!-- <div class="mt-4 text-center p-2">
                        <button type="submit" class="btn btn-primary px-4">Add / Update Documents</button>
                    </div> -->


                    <h5 class="mt-4 mb-3">Log In Information</h5>
                    <div class="form-row">
                        <div class="form-group col-md-3 ">
                            <label>UserName</label>
                            <input type="text" class="form-control" name="UserName"
                                value="<?php echo $Student_Details->UserName; ?>" readonly>
                        </div>

                        <div class="form-group col-md-3">
                            <label>Password</label>
                            <input type="text" class="form-control" name="Password"
                                value="<?php echo $Student_Details->Password; ?>" readonly>
                        </div>

                    </div>

                    <!-- SUBMIT BUTTON -->
                    <div class="mt-4 text-center p-3">
                        <button type="submit" class="btn btn-success px-4">Save Student</button>
                    </div>


                </form>

            </div>
        </div>


        <script
            src="<?= base_url('assets/Script/Master.js?v=' . filemtime(FCPATH . 'assets/Script/Master.js')) ?>"></script>
        <script
            src="<?= base_url('assets/Script/Append.js?v=' . filemtime(FCPATH . 'assets/Script/Append.js')) ?>"></script>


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
            const DB_GOV = "<?= $Student_Details->Goverment_Scholarship ?? '' ?>";
            const DB_CHAR = "<?= $Student_Details->Charity_Scholarship ?? '' ?>";
            const DB_MGMT = "<?= $Student_Details->Management_Scholarship ?? '' ?>";
        </script>


        <script>
            $(document).ready(function () {

                function toggleReleaveSection() {
                    var status = $("#IsActive").val();

                    if (status === "No") {
                        $("#releave_section").show();
                    } else {
                        $("#releave_section").hide();
                    }
                }


                toggleReleaveSection();


                $("#IsActive").on("change", function () {
                    toggleReleaveSection();
                });

            });

            $(document).ready(function () {

                function toggleSiblingsDetails() {
                    let status = $("#Siblings_Status").val();

                    if (status === "Yes") {
                        $("#Siblings_Details").prop("disabled", false);
                    } else {
                        $("#Siblings_Details").prop("disabled", true);
                        $("#Siblings_Details").val("");
                    }
                }


                toggleSiblingsDetails();


                $("#Siblings_Status").on("change", function () {
                    toggleSiblingsDetails();
                });

            });



function calculateAge(dob) {

    let birthDate = new Date(dob);
    let today = new Date();

    if (isNaN(birthDate)) {
        $("#Age").val("");
        return;
    }

    let years = today.getFullYear() - birthDate.getFullYear();
    let months = today.getMonth() - birthDate.getMonth();
    let days = today.getDate() - birthDate.getDate();

    if (days < 0) {
        months--;
        let prevMonth = new Date(today.getFullYear(), today.getMonth(), 0);
        days += prevMonth.getDate();
    }

    if (months < 0) {
        years--;
        months += 12;
    }

    $("#Age").val(years + " years, " + months + " months, " + days + " days");
}

$(document).ready(function () {

    // Page load la DOB iruntha age calculate pannum
    let dob = $("#DOB").val();

    if (dob !== "") {
        calculateAge(dob);
    }

    // DOB change panna age update pannum
    $("#DOB").on("change", function () {
        calculateAge($(this).val());
    });

    // select2
    $('.custom-select2').select2({
        width: '100%'
    });

});




            function updateDropdownText() {
                let checked = document.querySelectorAll('.doc-check:checked');
                let button = document.getElementById('docDropdown');

                if (checked.length === 0) {
                    button.innerText = "Select Documents";
                    return;
                }

                let first = checked[0].value;

                if (checked.length === 1) {
                    button.innerText = first;
                } else {
                    button.innerText = first + " (+" + (checked.length - 1) + " others)";
                }
            }

            document.querySelectorAll('.doc-check').forEach(function (checkbox) {
                checkbox.addEventListener('change', updateDropdownText);
            });

            
            updateDropdownText();

        </script>