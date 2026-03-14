<style>
    /* ===== TIMETABLE TABLE ===== */
    .timetable-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        background: #fff;
    }

    .timetable-table th {
        background: #f2f2f2;
        border: 1px solid #dcdcdc;
        padding: 8px;
        font-weight: 600;
        text-align: center;
    }

    .timetable-table td {
        border: 1px solid #dcdcdc;
        padding: 6px;
        vertical-align: top;
        min-height: 85px;
    }

    /* Subject box (cyan like screenshot) */
    .tt-box {
        background: #ff7ab8ff;
        color: #fff;
        padding: 6px;
        border-radius: 3px;
        font-size: 12px;
        line-height: 1.4;
        text-align: left;
    }

    .tt-course {
        font-weight: 600;
    }

    .tt-subject {
        font-size: 12px;
    }

    .tt-faculty {
        font-size: 11px;
    }

    /* Day column */
    .timetable-table td:first-child {
        background: #f7f7f7;
        font-weight: 600;
        width: 90px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .timetable-table {
            font-size: 12px;
        }
    }
input[readonly] {
    background-color: #fff !important;
    opacity: 1 !important;
}
</style>



<div class="main-container">
    <div class="pd-ltr-20">

        <?php if ($Login_User == 'Class Incharge' || $Login_User == 'STAFF') { ?>

            <div class="container-fluid mt-3">

                <!-- ================= STUDENT TIMETABLE ================= -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-center py-2">
                        <h6 class="mb-0 text-white">Student Time Table</h6>
                    </div>

                    <div class="card-body table-responsive">

                        <?php
                        $tt = [];

                        foreach ($Stu_TimeTable as $row) {
                            $day = $row->Day;

                            if (!isset($tt[$day])) {
                                $tt[$day] = array_fill(1, 6, '');
                            }

                            /* ===== SEMESTER → YEAR ===== */
                            $semester =  $row->Semester;

                            if ($semester == 'Semester I' || $semester == 'Semester II') {
                                $yearText = 'I';
                            } elseif ($semester == 'Semester III' || $semester == 'Semester IV') {
                                $yearText = 'II';
                            } elseif ($semester == 'Semester V' || $semester == 'VI') {
                                $yearText = 'III';
                            } else {
                                $yearText = '';
                            }

                            for ($i = 1; $i <= 6; $i++) {
                                $hourCol = 'Hour' . $i;
                                if (!empty($row->$hourCol)) {
                                    $tt[$day][$i] = "
                    <div class='tt-box'>
                        <div class='tt-course'>
{$yearText} - {$row->Course_Code} - ({$row->Section})                        </div>
                        <div class='tt-subject'>{$row->Subject_Name}</div>
                        <div class='tt-faculty'>{$row->Faculty_Name}</div>
                    </div>";
                                }
                            }
                        }

                        /* ===== FORCE DAY ORDER ===== */
                        ksort($tt, SORT_NATURAL);
                        ?>

                        <table class="table table-bordered timetable-table text-center">
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Hour I</th>
                                    <th>Hour II</th>
                                    <th>Hour III</th>
                                    <th>Hour IV</th>
                                    <th>Hour V</th>
                                    <th>Hour VI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tt as $day => $hours) { ?>
                                    <tr>
                                        <td><b><?= $day ?></b></td>
                                        <?php for ($i = 1; $i <= 6; $i++) { ?>
                                            <td><?= $hours[$i] ?></td>
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>

            <!-- ================= CLASS INCHARGE TIMETABLE ================= -->
            <div class="container-fluid mt-3 py-4">
                <div class="card">
                    <div class="card-header bg-primary text-center py-2">
                        <h6 class="mb-0 text-white">Class Incharge Time Table</h6>
                    </div>

                    <div class="card-body table-responsive">

                        <?php
                        $tt2 = [];

                        foreach ($TimeTable_Data as $row) {
                            $day = $row->Day;

                            if (!isset($tt2[$day])) {
                                $tt2[$day] = array_fill(1, 6, '');
                            }

                            /* ===== SEMESTER → YEAR ===== */
                            $semester = $row->Semester;

                            if ($semester == 'Semester I' || $semester == 'Semester II') {
                                $yearText = 'I';
                            } elseif ($semester == 'Semester III' || $semester == 'Semester IV') {
                                $yearText = 'II';
                            } elseif ($semester == 'Semester V' || $semester == 'VI') {
                                $yearText = 'III';
                            } else {
                                $yearText = '';
                            }

                            for ($i = 1; $i <= 6; $i++) {
                                $hourCol = 'Hour' . $i;
                                if (!empty($row->$hourCol)) {
                                    $tt2[$day][$i] = "
                    <div class='tt-box'>
                        <div class='tt-course'>
                           {$yearText} - {$row->Course_Code} - ({$row->Section})
                        </div>
                        <div class='tt-subject'>{$row->Subject_Name}</div>
                    </div>";
                                }
                            }
                        }

                        /* ===== FORCE DAY ORDER ===== */
                        ksort($tt2, SORT_NATURAL);
                        ?>

                        <table class="table table-bordered timetable-table text-center">
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Hour I</th>
                                    <th>Hour II</th>
                                    <th>Hour III</th>
                                    <th>Hour IV</th>
                                    <th>Hour V</th>
                                    <th>Hour VI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tt2 as $day => $hours) { ?>
                                    <tr>
                                        <td><b><?= $day ?></b></td>
                                        <?php for ($i = 1; $i <= 6; $i++) { ?>
                                            <td><?= $hours[$i] ?></td>
                                        <?php } ?>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>





        <?php } else if ($Login_User == 'Vice Principal'  || $Login_User == 'Admin'  || $Login_User == 'Cashier') { ?>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">


                        <div class="card-header text-center font-weight-bold bg-primary text-light">
                            Total Faculty Count
                        </div>

                        <div class="card-body">
                            <div class="row">


                                <div class="col-md-6">
                                    <div class="card mb-3">
                                        <div class="card-header text-center font-weight-bold">
                                            Total Faculty In College
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Slno</th>
                                                        <th>Faculty Type</th>
                                                        <th>Total Faculty</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $i = 1;
                                                    $total = 0;

                                                    foreach ($Staff_Type_Count as $row) {
                                                        $total += $row->Total;
                                                    ?>
                                                        <tr>
                                                            <td><?= $i++; ?></td>
                                                            <td><?= $row->Staff_Type; ?></td>
                                                            <td><?= $row->Total; ?></td>
                                                        </tr>
                                                    <?php } ?>

                                                    <tr class="font-weight-bold"
                                                        style="background-color:#91bef6ff;color:#fff">
                                                        <td colspan="2">Total</td>
                                                        <td style="font-size:18px;"><?= $total; ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>



                                <div class="col-md-6">
                                    <div class="card mb-3">
                                        <div class="card-header text-center font-weight-bold ">
                                            Total Faculty Count Department Wise
                                        </div>
                                        <div class="card-body">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Slno</th>
                                                        <th>Department</th>
                                                        <th>Count</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $i = 1;
                                                    $grand_total = 0;

                                                    foreach ($Dept_Staff_Count as $row) {
                                                        $grand_total += $row->Staff_Count;
                                                    ?>
                                                        <tr>
                                                            <td><?= $i++; ?></td>
                                                            <td><?= htmlspecialchars($row->Department); ?></td>
                                                            <td><?= $row->Staff_Count; ?></td>
                                                        </tr>
                                                    <?php } ?>

                                                    <tr class="font-weight-bold"
                                                        style="background-color:#91bef6ff;color:#fff">
                                                        <td colspan="2">Total</td>
                                                        <td style="font-size:18px;"><?= $grand_total; ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>


            <div class="card mt-5 mb-5">


                <div class="card-header text-center font-weight-bold bg-primary text-light">
                    Total Students Count
                </div>

                <div class="card-body">
                    <div class="row">


                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header text-center font-weight-bold">
                                    UG - Batch Wise Student Count
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Slno</th>
                                                <th>Batch</th>
                                                <th>Total Students</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 1;
                                            $total = 0;
                                            foreach ($UG_Batch_Count as $row) {
                                                $total += $row->Total_Students; ?>
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= htmlspecialchars($row->Batch ?? ''); ?></td>
                                                    <td><?= $row->Total_Students; ?></td>
                                                </tr>
                                            <?php } ?>
                                            <tr class="font-weight-bold" style="background-color:#91bef6ff;color:#fff">
                                                <td colspan="2">Total</td>
                                                <td style="font-size:18px;"><?= $total; ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header text-center font-weight-bold">
                                    PG - Batch Wise Student Count
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Slno</th>
                                                <th>Batch</th>
                                                <th>Total Students</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 1;
                                            $total = 0;
                                            foreach ($PG_Batch_Count as $row) {
                                                $total += $row->Total_Students; ?>
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= htmlspecialchars($row->Batch ?? ''); ?></td>
                                                    <td><?= $row->Total_Students; ?></td>
                                                </tr>
                                            <?php } ?>
                                            <tr class="font-weight-bold" style="background-color:#91bef6ff;color:#fff">
                                                <td colspan="2">Total</td>
                                                <td style="font-size:18px;"><?= $total; ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="row">


                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header text-center font-weight-bold">
                                    UG - Class Wise Student Count
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Slno</th>
                                                <th>Class</th>
                                                <th>Total Students</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 1;
                                            $total = 0;
                                            foreach ($UG_Class_Count as $row) {
                                                $total += $row->Total_Students; ?>
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= htmlspecialchars($row->Class ?? ''); ?></td>
                                                    <td><?= $row->Total_Students; ?></td>
                                                </tr>
                                            <?php } ?>
                                            <tr class="font-weight-bold" style="background-color:#91bef6ff;color:#fff">
                                                <td colspan="2">Total</td>
                                                <td style="font-size:18px;"><?= $total; ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header text-center font-weight-bold">
                                    PG - Class Wise Student Count
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Slno</th>
                                                <th>Class</th>
                                                <th>Total Students</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 1;
                                            $total = 0;
                                            foreach ($PG_Class_Count as $row) {
                                                $total += $row->Total_Students; ?>
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= htmlspecialchars($row->Class ?? ''); ?></td>
                                                    <td><?= $row->Total_Students; ?></td>
                                                </tr>
                                            <?php } ?>
                                            <tr class="font-weight-bold" style="background-color:#91bef6ff;color:#fff">
                                                <td colspan="2">Total</td>
                                                <td style="font-size:18px;"><?= $total; ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

           <?php } else if ($Login_User == 'Student') { ?>
 <div class="main-container2">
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

                                    <div class="row">
                                        <div class="col-md-9">
                                            <!-- Your form-row starts here -->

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
                                                value="<?php echo $Student_Details->Application_No; ?>" readonly>
                                        </div>

                


                                        <div class="form-group col-md-3">
                                            <label>Application Serial No</label>
                                            <input type="text" class="form-control" name="Application_Serial_No"
                                                value="<?php echo $Student_Details->Application_Serial_No; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Roll No</label>
                                            <input type="text" class="form-control" name="Roll_No"
                                                value="<?php echo $Student_Details->Roll_No; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>First Name</label>
                                            <input type="text" class="form-control" name="First_Name"
                                                value="<?php echo $Student_Details->FirstName; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Middle Name</label>
                                            <input type="text" class="form-control" name="Middle_Name"
                                                value="<?php echo $Student_Details->Middle_Name; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Last Name</label>
                                            <input type="text" class="form-control" name="Last_Name"
                                                value="<?php echo $Student_Details->Last_Name; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Gender</label>
                                            <input type="text" class="form-control" name="Gender"
                                                value="<?php echo $Student_Details->Gender; ?>" readonly>
                                        </div>


                                        <div class="form-group col-md-3">
                                            <label>DOB</label>
                                            <input type="date" class="form-control" id="DOB" name="DOB"
                                                value="<?php echo !empty($Student_Details->DOB) ? date('Y-m-d', strtotime($Student_Details->DOB)) : ''; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Age</label>
                                            <input type="text" class="form-control" id="Age" name="Age"
                                                value="<?php echo $Student_Details->Age; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Blood Group</label>
                                            <input type="text" 
                                                class="form-control" 
                                                value="<?php echo $Student_Details->Blood_Group; ?>" 
                                                readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Aadhaar No</label>
                                            <input type="text" class="form-control" name="Aadhaar_No" maxlength="12"
                                                value="<?php echo $Student_Details->Aadhaar_No; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Nationality</label>
                                            <input type="text" class="form-control" name="Nationality"
                                                value="<?php echo $Student_Details->Nationality; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Mother Tongue</label>
                                            <input type="text" class="form-control" name="Mother_Tongue"
                                                value="<?php echo $Student_Details->Mother_Tongue; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Religion</label>
                                            <input type="text" class="form-control" id="SelectedReligion"
                                                value="<?php echo htmlspecialchars(trim($Student_Details->Religion ?? '')); ?>" readonly>
                
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Place Of Birth</label>
                                            <input type="text" class="form-control" name="Middle_Name"
                                                value="<?php echo $Student_Details->Middle_Name; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Community</label>
                                            <input type="text" class="form-control" id="SelectedCommunity"
                                                value="<?php echo htmlspecialchars(trim($Student_Details->Community ?? '')); ?>" readonly>
                                        </div>


                                        <div class="form-group col-md-3">
                                            <label>Category</label>
                                            <input type="text" class="form-control" name="Category"
                                                value="<?php echo $Student_Details->Category; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Volunteers</label>
                                             <input type="text" class="form-control" id="SelectedVolunteers"
                                                value="<?php echo htmlspecialchars(trim($Student_Details->Volunteers ?? '')); ?>" readonly> 
                                          
                                        </div>


                                        <div class="form-group col-md-3">
                                            <label>Disability</label>
                                            <input type="text" class="form-control" id="SelectedDisability"
                                                value="<?php echo htmlspecialchars(trim($Student_Details->Disability ?? '')); ?>" readonly>
                                        </div>

                                    </div>
                                        </div>

                                        <div class="col-md-3 text-center">
                                           
                                            <div>
                                                <label for="imageUpload" style="cursor:pointer;">
                                                    <img src="<?php echo base_url('assets/Images/Student/Student_Profile/') . $Student_Details->Photo_Path ?>" 
                                                        class="img-fluid rounded"
                                                        style="height:160px; width:140px; object-fit:cover; border:2px solid #ccc;">
                                                </label>
                                                <input type="file" id="imageUpload" name="StudentImage" 
                                                    style="display:none;" accept="image/*"
                                                    onchange="previewImage(event)">
                                            </div>
                                        </div>
                                    </div>
                            

                                    <!-- ========================================================= -->
                                    <!-- ACADEMIC DETAILS  -->
                                    <!-- ========================================================= -->
                                    <h5 class="mt-4 mb-3">Academic Details</h5>
                                    <div class="form-row">

                                        <div class="form-group col-md-3">
                                            <label>Course Type</label>
                                            <input type="text" class="form-control" id="SelectedCourseType"
                                                value="<?php echo htmlspecialchars(trim($Student_Details->Course_Type)); ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Department</label>
                                            <input type="text" class="form-control" id="SelectedDepartment"
                                                value="<?php echo htmlspecialchars(trim($Student_Details->Department)); ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Course</label>
                                            <input type="text" class="form-control" id="SelectedCourse"
                                                value="<?php echo htmlspecialchars(trim($Student_Details->Course_Code)); ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Semester</label>
                                            <input type="text" class="form-control" id="SelectedSemester"
                                                value="<?php echo htmlspecialchars(trim($Student_Details->Semester)); ?>" readonly>
                                           
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Section</label>
                                            <input type="text" class="form-control" id="SelectedSection"
                                                value="<?php echo htmlspecialchars(trim($Student_Details->Section)); ?>" readonly>
                                        </div>


                                        <div class="form-group col-md-3">
                                            <label>Batch</label>
                                            <input type="text"  class="form-control" id="SelectedBatch"
                                                value="<?php echo htmlspecialchars((string) ($Student_Details->Blood_Group)); ?>" readonly>
                                        </div>




                                        <div class="form-group col-md-3">
                                            <label>Mode of Admission</label>
                                            <input type="text"  class="form-control" id="SelectedBatch"
                                                value="<?php echo htmlspecialchars((string) ($Student_Details->Mode_of_Admission)); ?>" readonly>
                                    
                                        </div>


                                        <div class="form-group col-md-3">
                                            <label>Quota</label>
                                            <input type="text" class="form-control" id="SelectedQuota"
                                                value="<?php echo htmlspecialchars(trim((string) $Student_Details->Quota)); ?>" readonly>
                                        </div>


                                        <div class="form-group col-md-3">
                                            <label>Exam Registeration No</label>
                                            <input type="text" class="form-control" name="University_Reg_No"
                                                value="<?php echo $Student_Details->University_Reg_No; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>UMIS No</label>
                                            <input type="text" class="form-control" name="UMIS_No"
                                                value="<?php echo $Student_Details->UMIS_No; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>APAAR</label>
                                            <input type="text" class="form-control" name="APAAR"
                                                value="<?php echo $Student_Details->APAAR; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>If your Bro/Sis Studying In This College</label>
                                             <input type="text" class="form-control" name="Siblings_Status"
                                                value="<?php echo $Student_Details->Siblings_Status; ?>" readonly>
                                            
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Name and Batch</label>
                                            <input type="text" class="form-control" name="Siblings_Details" id="Siblings_Details"
                                                value="<?php echo $Student_Details->Siblings_Details; ?>" readonly>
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
                                                value="<?php echo $Student_Details->Student_Mobile; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Student Email</label>
                                            <input type="email" class="form-control" name="Student_Email"
                                                value="<?php echo $Student_Details->Student_Email; ?>" readonly>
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
                                                value="<?php echo $Student_Details->Address_Line1; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>Address Line 2</label>
                                            <input type="text" class="form-control" name="Address_Line2"
                                                value="<?php echo $Student_Details->Address_Line2; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Area</label>
                                            <input type="text" class="form-control" name="Area"
                                                value="<?php echo $Student_Details->Area; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Post Office Name</label>
                                            <input type="text" class="form-control" name="Post_Office"
                                                value="<?php echo $Student_Details->Post_Office; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Pincode</label>
                                            <input type="text" class="form-control" name="Pincode" maxlength="6"
                                                value="<?php echo $Student_Details->Pincode; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>City</label>
                                            <input type="text" class="form-control" name="City"
                                                value="<?php echo $Student_Details->City; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>State</label>
                                            <input type="text" class="form-control" name="State"
                                                value="<?php echo $Student_Details->State; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Country</label>
                                            <input type="text" class="form-control" name="Country"
                                                value="<?php echo $Student_Details->Country; ?>" readonly>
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
                                                value="<?php echo $Student_Details->Father_Name; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Father Mobile</label>
                                            <input type="text" class="form-control" name="Father_Mobile"
                                                value="<?php echo $Student_Details->Father_Mobile; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Father Email</label>
                                            <input type="email" class="form-control" name="Father_Email"
                                                value="<?php echo $Student_Details->Father_Email; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Father Occupation</label>
                                            <input type="text" class="form-control" name="Father_Occupation"
                                                value="<?php echo $Student_Details->Father_Occupation; ?>" readonly>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label>Father Income</label>
                                            <input type="text" class="form-control" name="Father_Income"
                                                value="<?php echo $Student_Details->Father_Income; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Father Education</label>
                                            <input type="text" class="form-control" name="Father_Education"
                                                value="<?php echo $Student_Details->Father_Education; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Mother Name</label>
                                            <input type="text" class="form-control" name="Mother_Name"
                                                value="<?php echo $Student_Details->Mother_Name; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Mother Mobile</label>
                                            <input type="text" class="form-control" name="Mother_Mobile"
                                                value="<?php echo $Student_Details->Mother_Mobile; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Mother Email</label>
                                            <input type="email" class="form-control" name="Mother_Email"
                                                value="<?php echo $Student_Details->Mother_Email; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Mother Occupation</label>
                                            <input type="text" class="form-control" name="Mother_Occupation"
                                                value="<?php echo $Student_Details->Mother_Occupation; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Mother Income</label>
                                            <input type="text" class="form-control" name="Mother_Income"
                                                value="<?php echo $Student_Details->Mother_Income; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Mother Education</label>
                                            <input type="text" class="form-control" name="Mother_Education"
                                                value="<?php echo $Student_Details->Mother_Education; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Guardian Name</label>
                                            <input type="text" class="form-control" name="Guardian_Name"
                                                value="<?php echo $Student_Details->Guardian_Name; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Guardian Mobile</label>
                                            <input type="text" class="form-control" name="Guardian_Mobile"
                                                value="<?php echo $Student_Details->Guardian_Mobile; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Guardian Address</label>
                                            <input type="text" class="form-control" name="Guardian_Address"
                                                value="<?php echo $Student_Details->Guardian_Address; ?>" readonly>
                                        </div>

                                    </div>

                                    <!-- ========================================================= -->
                                    <!-- HOSTEL & TRANSPORT -->
                                    <!-- ========================================================= -->
                                    <h5 class="mt-4 mb-3">Hostel / Transport Details</h5>
                                    <div class="form-row">

                                        <div class="form-group col-md-3">
                                            <label>Hostel Status</label>
                                            <input type="text" class="form-control" name="Hostel_Status"
                                                value="<?php echo $Student_Details->Hostel_Status; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Hostel Block</label>
                                            <input type="text" class="form-control" name="Hostel_Block"
                                                value="<?php echo $Student_Details->Hostel_Block; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Hostel Room No</label>
                                            <input type="text" class="form-control" name="Hostel_Room_No"
                                                value="<?php echo $Student_Details->Hostel_Room_No; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Mode Of Transport</label>
                                            <input type="text" class="form-control" name="Mode_Of_Transport"
                                                value="<?php echo $Student_Details->Mode_Of_Transport; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Bus Status</label>
                                            <input type="text" class="form-control" name="Bus_Status"
                                                value="<?php echo $Student_Details->Bus_Status; ?>" readonly>
                                            
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Bus Number</label>
                                            <input type="text" class="form-control" name="Bus_Number"
                                                value="<?php echo $Student_Details->Bus_Number; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Route Number</label>
                                            <input type="text" class="form-control" name="Route_Number"
                                                value="<?php echo $Student_Details->Route_Number; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Pickup Point</label>
                                            <input type="text" class="form-control" name="Pickup_Point"
                                                value="<?php echo $Student_Details->Pickup_Point; ?>" readonly>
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
                                                value="<?php echo $Student_Details->Tenth_Board; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>School</label>
                                            <input type="text" class="form-control" name="Tenth_School"
                                                value="<?php echo $Student_Details->Tenth_School; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Year</label>
                                            <input type="number" class="form-control" name="Tenth_Year"
                                                value="<?php echo $Student_Details->Tenth_Year; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Roll No</label>
                                            <input type="text" class="form-control" name="Tenth_Roll_No"
                                                value="<?php echo $Student_Details->Tenth_Roll_No; ?>" readonly        >
                                        </div>

                                        <!-- SUBJECTS -->
                                        <?php for ($i = 1; $i <= 6; $i++): ?>
                                            <div class="form-group col-md-3">
                                                <label>Subject <?= $i ?></label>
                                                <input type="text" class="form-control" name="Tenth_Subject<?= $i ?>"
                                                    value="<?php echo $Student_Details->{"Tenth_Subject" . $i}; ?>" readonly>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label>Marks</label>
                                                <input type="number" class="form-control" name="Tenth_Subject<?= $i ?>_Marks"
                                                    value="<?php echo $Student_Details->{"Tenth_Subject" . $i . "_Marks"}; ?>" readonly>
                                            </div>
                                        <?php endfor; ?>

                                        <div class="form-group col-md-3">
                                            <label>Total Marks</label>
                                            <input type="number" class="form-control" name="Tenth_Total_Marks"
                                                value="<?php echo $Student_Details->Tenth_Total_Marks; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Max Marks</label>
                                            <input type="number" class="form-control" name="Tenth_Max_Marks"
                                                value="<?php echo $Student_Details->Tenth_Max_Marks; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Percentage</label>
                                            <input type="text" class="form-control" name="Tenth_Percentage" value="<?php echo $Student_Details->Tenth_Percentage; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Grade</label>
                                            <input type="text" class="form-control" name="Tenth_Grade"
                                                value="<?php echo $Student_Details->Tenth_Grade; ?>" readonly>
                                        </div>

                                    </div>

                                    <!-- ========================================================= -->
                                    <!-- 12th DETAILS -->
                                    <!-- ========================================================= -->
                                    <h5 class="mt-4 mb-3">12th Standard Details</h5>
                                    <div class="form-row">

                                        <div class="form-group col-md-4">
                                            <label>Board</label>
                                            <input type="text" class="form-control" name="Twelfth_Board"
                                                value="<?php echo $Student_Details->Twelfth_Board; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>School</label>
                                            <input type="text" class="form-control" name="Twelfth_School"
                                                value="<?php echo $Student_Details->Twelfth_School; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Year</label>
                                            <input type="number" class="form-control" name="Twelfth_Year"
                                                value="<?php echo $Student_Details->Twelfth_Year; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Roll No</label>
                                            <input type="text" class="form-control" name="Twelfth_Roll_No"
                                                value="<?php echo $Student_Details->Twelfth_Roll_No; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label>Stream</label>
                                            <input type="text" class="form-control" name="Twelfth_Stream"
                                                value="<?php echo $Student_Details->Twelfth_Stream; ?>" readonly>
                                        </div>

                                        <!-- SUBJECTS -->
                                        <?php for ($i = 1; $i <= 6; $i++): ?>
                                            <div class="form-group col-md-3">
                                                <label>Subject <?= $i ?></label>
                                                <input type="text" class="form-control" name="Twelfth_Subject<?= $i ?>"
                                                    value="<?php echo $Student_Details->{"Twelfth_Subject" . $i}; ?>" readonly>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label>Marks</label>
                                                <input type="number" class="form-control" name="Twelfth_Subject<?= $i ?>_Marks"
                                                    value="<?php echo $Student_Details->{"Twelfth_Subject" . $i . "_Marks"}; ?>" readonly>
                                            </div>
                                        <?php endfor; ?>

                                        <div class="form-group col-md-3">
                                            <label>Total Marks</label>
                                            <input type="number" class="form-control" name="Twelfth_Total_Marks"
                                                value="<?php echo $Student_Details->Twelfth_Total_Marks; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Max Marks</label>
                                            <input type="number" class="form-control" name="Twelfth_Max_Marks"
                                                value="<?php echo $Student_Details->Twelfth_Max_Marks; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Percentage</label>
                                            <input type="text" class="form-control" name="Twelfth_Percentage"
                                                value="<?php echo $Student_Details->Twelfth_Percentage; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Grade</label>
                                            <input type="text" class="form-control" name="Twelfth_Grade"
                                                value="<?php echo $Student_Details->Twelfth_Grade; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>EMIS No</label>
                                            <input type="text" class="form-control" name="EMIS_No"
                                                value="<?php echo $Student_Details->EMIS_No; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Medium</label>
                                            <input type="text" class="form-control" id="SelectedMedium"
                                                value="<?php echo htmlspecialchars(trim((string) $Student_Details->Medium)); ?>" readonly>                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Examination Passed</label>
                                             <input type="text" class="form-control" id="Examination_Passed"
                                                value="<?php echo htmlspecialchars(trim((string) $Student_Details->Examination_Passed)); ?>" readonly>
                                            
                                        </div>

                                    </div>

                                    <!-- ========================================================= -->
                                    <!-- OTHER DETAILS -->
                                    <!-- ========================================================= -->
                                    <h5 class="mt-4 mb-3">Other Information</h5>
                                    <div class="form-row">

                                        <div class="form-group col-md-3">
                                            <label>RFID Number</label>
                                            <input type="text" class="form-control" name="RFID_Number"
                                                value="<?php echo $Student_Details->RFID_Number; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Library Card Number</label>
                                            <input type="text" class="form-control" name="Library_Card_Number"
                                                value="<?php echo $Student_Details->Library_Card_Number; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>LMS ID</label>
                                            <input type="text" class="form-control" name="LMS_ID"
                                                value="<?php echo $Student_Details->LMS_ID; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Phone Verified</label>
                                             <input type="text" class="form-control" name="Phone_Verified"
                                                value="<?php echo $Student_Details->Phone_Verified; ?>" readonly>
                                           
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Email Verified</label>
                                             <input type="text" class="form-control" name="Email_Verified"
                                                value="<?php echo $Student_Details->Email_Verified; ?>" readonly>
                                            
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Previous Qualification</label>
                                            <input type="text" class="form-control" name="Previous_Qualification"
                                                value="<?php echo $Student_Details->Previous_Qualification; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Previous School / College</label>
                                            <input type="text" class="form-control" name="Previous_School_College"
                                                value="<?php echo $Student_Details->Previous_School_College; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Entrance Exam Name</label>
                                            <input type="text" class="form-control" name="Entrance_Exam_Name"
                                                value="<?php echo $Student_Details->Entrance_Exam_Name; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Entrance Rank</label>
                                            <input type="text" class="form-control" name="Entrance_Rank"
                                                value="<?php echo $Student_Details->Entrance_Rank; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Fee Category</label>
                                            <input type="text" class="form-control" name="Fee_Category"
                                                value="<?php echo $Student_Details->Fee_Category; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Fee Status</label>
                                            <input type="text" class="form-control" name="Fee_Status"
                                                value="<?php echo $Student_Details->Fee_Status; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Scholarship Eligible</label>
                                             <input type="text" class="form-control" name="Scholarship_Eligible"
                                                value="<?php echo $Student_Details->Scholarship_Eligible; ?>" readonly>
                                           
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Admission Status</label>
                                            <input type="text" class="form-control" name="Admission_Status"
                                                value="<?php echo $Student_Details->Admission_Status; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Is Active</label>
                                            <input type="text" class="form-control" name="IsActive"
                                                value="<?php echo $Student_Details->IsActive; ?>" readonly >
                                           
                                        </div>

                                        <div class="col-md-12 p-0" id="releave_section" style="display:none;">
                                            <div class="form-row">

                                                <div class="form-group col-md-3">
                                                    <label>Relieving Date</label>
                                                    <input type="date" class="form-control" name="Relieving_Date"
                                                        value="<?php echo $Student_Details->Relieving_Date; ?>" readonly>
                                                </div>


                                                <div class="form-group col-md-3">
                                                    <label>Reason of Relieving</label>
                                                    <input type="text" name="Reason_For_Relieving" class="form-control"
                                                        value="<?= $Student_Details->Reason_For_Relieving; ?>" readonly>
                                                </div>

                                            </div>
                                        </div>


                                    </div>


                                    <h5 class="mt-4 mb-3 px-3">Bank Information</h5>

                                    <div class="form-row px-3">

                                        <div class="form-group col-md-3">
                                            <label>IFSC</label>
                                            <input type="text" class="form-control" name="IFSC_Code"
                                                value="<?php echo $Student_Details->IFSC_Code; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Bank Name</label>
                                            <input type="text" class="form-control" name="Bank_Name"
                                                value="<?php echo $Student_Details->Bank_Name; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Bank Address</label>
                                            <input type="text" class="form-control" name="Bank_Address"
                                                value="<?php echo $Student_Details->Bank_Address; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>MICR No</label>
                                            <input type="text" class="form-control" name="MICR_No"
                                                value="<?php echo $Student_Details->MICR_No; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Account No</label>
                                            <input type="text" class="form-control" name="Account_No"
                                                value="<?php echo $Student_Details->Account_No; ?>" readonly>
                                        </div>
                                    </div>

                                    <h5 class="mt-4 mb-3 px-3">Scholarship Information</h5>
                                    <div class="form-row px-3">
                                        <div class="form-group col-md-3">
                                            <label>Scholarship Eligible</label>
                                             <input type="text" class="form-control" name="Scholarship_Eligible"
                                                value="<?php echo $Student_Details->Scholarship_Eligible; ?>" readonly>
                        
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Government Scholarship</label>
                                            <input type="text" class="form-control" name="Goverment_Scholarship"
                                                value="<?php echo $Student_Details->Goverment_Scholarship; ?>" readonly>
                                           
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Charity Scholarship</label>
                                            <input type="text" class="form-control" name="Charity_Scholarship"
                                                value="<?php echo $Student_Details->Charity_Scholarship; ?>" readonly>
                                         
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Management Scholarship</label>
                                            <input type="text" class="form-control" name="Management_Scholarship"
                                                value="<?php echo $Student_Details->Management_Scholarship; ?>" readonly>
                                           
                                        </div>


                                        <div class="form-group col-md-6">
                                            <label>Remarks</label>
                                            <input type="text" class="form-control" name="Scholarship_Remarks"
                                                value="<?php echo $Student_Details->Scholarship_Remarks; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Referred By</label>
                                            <input type="text" class="form-control" name="Referred_by"
                                                value="<?php echo $Student_Details->Referred_by; ?>" readonly>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label>Charity Amount</label>
                                            <input type="amount" class="form-control" name="Charity_Amount"
                                                value="<?php echo $Student_Details->Charity_Amount; ?>" readonly>
                                        </div>

                                    </div>
                                </form>

                            </div>
</div>




        <?php } ?>