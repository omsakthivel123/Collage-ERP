<?php
// ================= SAFE VARIABLE INITIALIZATION (MUST BE AT TOP) =================
$result        = $result ?? [];
$Student_info  = $Student_info ?? null;
$Student_login = $Student_login ?? null;

$r = isset($result[0]) ? $result[0] : null;
?>

<style>
    .profile-image-container {
        width: 250px;
        height: 250px;
        border-radius: 8px;
        overflow: hidden;
        border: 3px solid #ddd;
        margin: auto;
    }

    .img-thumbnail {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .alert {
        position: fixed;
        bottom: 20px;
        right: 20px;
        padding: 12px 18px;
        border-radius: 5px;
        background-color: #d4edda;
        color: #155724;
        box-shadow: 0 2px 6px rgba(0, 0, 0, .15);
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">

            <!-- ================= HEADER ================= -->
            <div class="card-header bg-primary py-2 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 text-white">Student Fees Details</h6>
                <a href="<?= base_url('Fees/Student_Fees_Pay'); ?>" class="btn btn-warning btn-sm">Back</a>
            </div>

            <!-- ================= BODY ================= -->
            <div class="container py-4">
                <div class="row">

                    <!-- ================= LEFT COLUMN ================= -->
                    <div class="col-md-6">

                        <div class="mb-3">
                            <label>Admission No</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($r->Admission_No ?? '') ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label>Student ID</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($r->Student_ID ?? '') ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label>Student Name</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($r->Student_Name ?? '') ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label>DOB</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($Student_info->DOB ?? '') ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label>User Name</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($Student_info->UserName ?? '') ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($Student_info->Password ?? '') ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label>Application Status</label><br>
                            <?php if (!empty($Student_info) && ($Student_info->Admission_Status ?? '') === 'Confirm'): ?>
                                <span class="badge bg-success">Confirmed</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Pending</span>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label>Status</label><br>
                            <?php if (!empty($Student_info) && ($Student_info->IsActive ?? '') === 'Yes'): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Inactive</span>
                            <?php endif; ?>
                        </div>

                    </div>

                    <!-- ================= RIGHT COLUMN ================= -->
                    <div class="col-md-6 text-center">

                        <label class="fw-bold mb-3 d-block">Student Profile Image</label>

                       <div class="profile-image-container mb-3">
                            <img src="<?= base_url('assets/Images/Student/Student_Profile/' . ($Student_info->Photo_Path ?? 'default.png')); ?>"
                                class="img-thumbnail">
                        </div>

                        <h5 class="mt-2"><?= htmlspecialchars($r->Student_Name ?? '') ?></h5>

                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- ================= SUCCESS ALERT ================= -->
<div class="alert">
    <strong>Success!</strong> Please note the username and password.
</div>
