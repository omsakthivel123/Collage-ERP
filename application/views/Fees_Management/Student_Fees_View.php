    <div class="main-container">
        <div class="pd-ltr-20">



            <input type="hidden" name="Page_Name" id="Page_Name" value="Student_Payment_Section_Page">



            <div class="card-box mb-30">
                <div class="card-header bg-primary py-2 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-white">Student Fees List</h6>
                    <a href="<?php echo base_url('Fees/Student_Fees_List');  ?>" class="btn btn-warning btn-sm">Back</a>
                </div>
                <div class="card shadow-lg rounded-4 overflow-hidden">
                    <div class="row g-0">

                        <!-- Left Column: Image and Basic Info -->
                        <div class="col-lg-4 text-center text-white p-4 d-flex flex-column align-items-center justify-content-center"
                            style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
                            <?php if (!empty($Student_Data[0]->Photo_Path)): ?>
                                <img src="<?= base_url('assets/Images/Student/Student_Profile/' . $Student_Data[0]->Photo_Path); ?>"
                                    class="img-thumbnail rounded-circle mb-3 border-4 border-white"
                                    style="width:180px; height:180px; object-fit:cover;"
                                    alt="<?= htmlspecialchars($Student_Data[0]->FirstName ?? 'Student Photo'); ?>">
                            <?php else: ?>
                                <div class="rounded-circle mb-3 border-4 border-white d-flex align-items-center justify-content-center"
                                    style="width:180px; height:180px; background: rgba(255,255,255,0.2);">
                                    <i class="bi bi-person" style="font-size: 4rem;"></i>
                                </div>
                            <?php endif; ?>

                            <h4 class="fw-bold"><?= htmlspecialchars($Student_Data[0]->FirstName ?? 'N/A'); ?></h4>
                            <p class="mb-1"><?= htmlspecialchars($Student_Data[0]->Department ?? 'N/A'); ?></p>
                            <?php if (!empty($Student_Data[0]->Admission_Status)): ?>
                                <?php
                                $statusClass = $Student_Data[0]->Admission_Status == 'Approved' ? 'bg-success' : ($Student_Data[0]->Admission_Status == 'Pending' ? 'bg-warning' : 'bg-secondary');
                                $statusText = $Student_Data[0]->Admission_Status == 'Approved' ? 'Approved' : ($Student_Data[0]->Admission_Status == 'Pending' ? 'Pending' : $Student_Data[0]->Admission_Status);
                                ?>
                                <span class="badge <?= $statusClass; ?>"><?= $statusText; ?></span>
                            <?php endif; ?>
                        </div>

                        <input type="hidden" id="Student_ID" value="<?php echo $Student_Data[0]->Student_ID; ?>">
                        <input type="hidden" id="Course_Code" value="<?php echo $Student_Data[0]->Course_Code; ?>">
                        <input type="hidden" id="Course_Type" value="<?php echo $Student_Data[0]->Course_Type; ?>">
                        <input type="hidden" id="Course" value="<?php echo $Student_Data[0]->Course; ?>">
                        <input type="hidden" id="Department" value="<?php echo $Student_Data[0]->Department; ?>">
                        <input type="hidden" id="Section" value="<?php echo $Student_Data[0]->Section; ?>">
                        <input type="hidden" id="Batch" value="<?php echo $Student_Data[0]->Batch; ?>">
                        <input type="hidden" id="Semester" value="<?php echo $Student_Data[0]->Semester; ?>">
                        <input type="hidden" id="Cash_Collecter" value="<?php echo $Cash_Collecter ?>">

                        <!-- Right Column: Detailed Table Info -->
                        <div class="col-lg-8 p-4">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <tbody>
                                        <tr>
                                            <th width="25%">Student ID</th>
                                            <td width="25%" class="nowrap"><?= htmlspecialchars($Student_Data[0]->Student_ID ?? 'N/A'); ?></td>
                                            <th width="25%">Admission No</th>
                                            <td width="25%" class="nowrap"><?= htmlspecialchars($Student_Data[0]->Admission_No ?? 'N/A'); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Course</th>
                                            <td class="nowrap"><?= htmlspecialchars($Student_Data[0]->Course ?? 'N/A'); ?></td>
                                            <th>Section</th>
                                            <td class="nowrap"><?= htmlspecialchars($Student_Data[0]->Section ?? 'N/A'); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Semester</th>
                                            <td class="nowrap"><?= htmlspecialchars($Student_Data[0]->Semester ?? 'N/A'); ?></td>
                                            <th>Batch</th>
                                            <td class="nowrap"><?= htmlspecialchars($Student_Data[0]->Batch ?? 'N/A'); ?></td>
                                        </tr>
                                        <tr>
                                            <th>DOB</th>
                                            <td class="nowrap"><?= !empty($Student_Data[0]->DOB) ? date('d-m-Y', strtotime($Student_Data[0]->DOB)) : 'N/A'; ?></td>
                                            <th>Gender</th>
                                            <td class="nowrap"><?= htmlspecialchars($Student_Data[0]->Gender ?? 'N/A'); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Community</th>
                                            <td class="nowrap"><?= htmlspecialchars($Student_Data[0]->Community ?? 'N/A'); ?></td>
                                            <th>Aadhaar ID</th>
                                            <td class="nowrap"><?= htmlspecialchars($Student_Data[0]->Aadhaar_No ?? 'N/A'); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Mobile</th>
                                            <td class="nowrap"><?= htmlspecialchars($Student_Data[0]->Student_Mobile ?? 'N/A'); ?></td>
                                            <th>Quota</th>
                                            <td class="nowrap"><?= htmlspecialchars($Student_Data[0]->Quota ?? 'N/A'); ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Action Buttons -->
                            <div class="row mt-4 g-3">
                                <div class="col-md-12 col-6">
                                    <a href="<?= base_url('Fees/Payment_Histroy/' . $Student_Data[0]->Student_ID); ?>"
                                        class="btn btn-warning w-100 btn-lg btn-sm">
                                        <i class="bi bi-clock-history"></i> Payment History
                                    </a>
                                </div>
                            </div> <!-- End Right Column -->
                        </div> <!-- End Row -->

                    </div> <!-- End Card -->

                    <!-- Semester-wise Pending Fees Section -->
                    <div class="card-box mt-4">
                        <div class="card shadow-lg rounded-4 overflow-hidden">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0 text-white">
                                    <i class="bi bi-cash-coin"></i> Semester-wise Pending Fees
                                </h5>
                            </div>

                            <div class="card-body">

                                <?php
                                $feesData       = $Student_Fees_Data['fees'] ?? [];
                                $concessionData = $Student_Fees_Data['concession'] ?? [];

                                /* ======================
   Create Concession Map
====================== */
                                $concessionMap = [];

                                if (!empty($concessionData)) {
                                    foreach ($concessionData as $con) {
                                        $concessionMap[$con->Semester] = floatval($con->Concession_Amount);
                                    }
                                }

                                /* ======================
   Group Fees by Semester
====================== */
                                $semesterFees = [];

                                if (!empty($feesData)) {
                                    foreach ($feesData as $fee) {
                                        $semesterFees[$fee->Semester][] = $fee;
                                    }
                                }

                                ksort($semesterFees);
                                ?>

                                <?php if (!empty($semesterFees)) : ?>

                                    <?php foreach ($semesterFees as $semester => $fees) : ?>

                                        <div class="semester-section mb-4">
                                            <h6 class="mt-3 mb-2 p-2 bg-light rounded">
                                                <i class="bi bi-book"></i> Semester: <?= htmlspecialchars($semester); ?>
                                            </h6>

                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-hover">
                                                    <thead class="table-dark">
                                                        <tr>
                                                            <th class="text-center">S.No</th>
                                                            <th class="text-center">Fees Type</th>
                                                            <th class="text-center">Total Fees</th>
                                                            <th class="text-center">Concession Amount</th>
                                                            <th class="text-center">Paid Amount</th>
                                                            <th class="text-center">Pending Amount</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>

                                                        <?php
                                                        $sn = 1;

                                                        $totalAmount     = 0;
                                                        $totalConcession = 0;
                                                        $totalPaid       = 0;
                                                        $totalPending    = 0;

                                                        foreach ($fees as $fee):

                                                            $amount = floatval($fee->Amount ?? 0);
                                                            $paid   = floatval($fee->Paid_Amount ?? 0);

                                                            // Get concession for this semester
                                                            $concession = isset($concessionMap[$semester])
                                                                ? $concessionMap[$semester]
                                                                : 0;

                                                            // Net amount after concession
                                                            $netAmount = $amount - $concession;

                                                            // Pending calculation
                                                            $pending = $netAmount - $paid;

                                                            // Totals
                                                            $totalAmount     += $amount;
                                                            $totalConcession += $concession;
                                                            $totalPaid       += $paid;
                                                            $totalPending    += $pending;
                                                        ?>

                                                            <tr>
                                                                <td class="text-center"><?= $sn++; ?></td>

                                                                <td class="text-center">
                                                                    <?= htmlspecialchars($fee->Fees_Type ?? 'N/A'); ?>
                                                                </td>

                                                                <td class="text-center">
                                                                    ₹ <?= number_format($amount, 2); ?>
                                                                </td>

                                                                <td class="text-center text-warning fw-bold">
                                                                    ₹ <?= number_format($concession, 2); ?>
                                                                </td>

                                                                <td class="text-center <?= $paid > 0 ? 'text-success fw-bold' : ''; ?>">
                                                                    ₹ <?= number_format($paid, 2); ?>
                                                                </td>

                                                                <td class="text-center <?= $pending > 0 ? 'text-danger fw-bold' : 'text-success fw-bold'; ?>">
                                                                    ₹ <?= number_format($pending, 2); ?>
                                                                </td>
                                                            </tr>

                                                        <?php endforeach; ?>

                                                        <tr class="table-secondary fw-bold">
                                                            <td colspan="2" class="text-end">Total</td>

                                                            <td class="text-center">
                                                                ₹ <?= number_format($totalAmount, 2); ?>
                                                            </td>

                                                            <td class="text-center">
                                                                ₹ <?= number_format($totalConcession, 2); ?>
                                                            </td>

                                                            <td class="text-center">
                                                                ₹ <?= number_format($totalPaid, 2); ?>
                                                            </td>

                                                            <td class="text-center">
                                                                ₹ <?= number_format($totalPending, 2); ?>
                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                    <?php endforeach; ?>

                                <?php else : ?>

                                    <div class="alert alert-info text-center">
                                        <i class="bi bi-info-circle"></i> No fee data available for this student.
                                    </div>

                                <?php endif; ?>

                            </div>
                        </div>
                    </div>









                    <!-- Semester-wise Pending Fees Section -->
                    <div class="card-box mt-4">
                        <div class="card shadow-lg rounded-4 overflow-hidden">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-white">
                                    <i class="bi bi-cash-coin"></i> Student Payment Section
                                </h5>

                                <span id="currentDateTime" class="fw-semibold"></span>
                            </div>

                            <div class="card-body">
                                <input type="hidden" name="Student_ID" value="<?= htmlspecialchars($Student_Data[0]->Student_ID ?? ''); ?>">

                                <div class="row g-3">

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Semester</label>
                                            <select class="form-control custom-select2" name="Fees_Pending_Semester" id="Fees_Pending_Semester"></select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Fees Type</label>
                                            <select class="form-control custom-select2" name="Pending_Fees_Type" id="Pending_Fees_Type"></select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Total Amount</label>
                                            <input type="number" class="form-control" name="Total_Amount" id="Total_Amount" readonly>
                                        </div>
                                    </div>

                                    <div class="col-md-2" style="display:none" id="Concession_Fee_Section">
                                        <div class="form-group">
                                            <label>Concession Fee</label>
                                            <input type="number" class="form-control" name="Concession_Amount" id="Concession_Amount" readonly>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Paid Amount</label>
                                            <input type="number" class="form-control" name="Paid_Amount" id="Paid_Amount" readonly>
                                        </div>
                                    </div>

                                    <div class="col-md-2 ">
                                        <div class="form-group">
                                            <label>Pending Amount</label>
                                            <input type="number" class="form-control" name="Pending_Amount" id="Pending_Amount" readonly>
                                            <input type="hidden" name="Original_Amount" id="Original_Amount">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Pay Amount</label>
                                            <input type="number" class="form-control" name="Pay_Amount" id="Pay_Amount">
                                        </div>
                                    </div>


                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Payment Mode</label>
                                            <select class="form-control custom-select2" name="Payment_Mode" id="Payment_Mode">
                                                <option value="">Select Mode</option>
                                                <option value="Cash">Cash</option>
                                                <option value="Card">Card</option>
                                                <option value="UPI">UPI</option>
                                                <option value="Bank">Bank Transfer</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Transaction Date</label>
                                            <input type="date" class="form-control"
                                                name="Transaction_Date"
                                                id="Transaction_Date"
                                                value="<?= date('Y-m-d'); ?>">
                                        </div>
                                    </div>




                                    <div class="col-md-3 payment-extra d-none">
                                        <div class="form-group">
                                            <label>Bank Name</label>
                                            <select class="form-control custom-select2"
                                                name="Bank_Name"
                                                id="Bank_Name">
                                            </select>
                                        </div>
                                    </div>



                                    <div class="col-md-3 d-none" id="Other_Bank_Wrap">
                                        <div class="form-group">
                                            <label>Other Bank Name</label>
                                            <input type="text"
                                                class="form-control"
                                                name="Other_Bank_Name"
                                                id="Other_Bank_Name"
                                                placeholder="Enter bank name">
                                        </div>
                                    </div>


                                    <div class="col-md-3 payment-extra d-none">
                                        <div class="form-group">
                                            <label>Transaction ID</label>
                                            <input type="text"
                                                class="form-control"
                                                name="Transaction_ID"
                                                id="Transaction_ID">
                                            <small id="txn_error" class="text-danger d-none">
                                                Transaction ID already exists
                                            </small>
                                        </div>
                                    </div>


                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Remarks</label>
                                            <select class="form-control custom-select2" name="Remarks">
                                                <option value="">Select Remarks</option>
                                                <option value="Partial Payment">Partial Payment</option>
                                                <option value="Full Payment">Full Payment</option>
                                                <option value="Advance">Advance</option>
                                                <option value="Late Fee">Late Fee</option>
                                                <option value="Adjustment">Adjustment</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>

                                <!-- Submit + Reset Buttons -->
                                <div class="row mt-4">
                                    <div class="col-12 d-flex justify-content-center gap-3">
                                        <button type="button" class="btn btn-success" id="Pay_Button">
                                            <i class="bi bi-check-circle me-1"></i> Submit Payment
                                        </button> &nbsp;
                                        <button type="reset" class="btn btn-outline-danger">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Payment Verification Modal -->
                <div class="modal fade" id="paymentConfirmModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content border-0 rounded-5 shadow-lg">

                            <!-- Modal Header -->
                            <div class="modal-header bg-gradient-primary text-white border-0 py-3 px-4 rounded-top-5">
                                <h5 class="modal-title fw-bold fs-5">
                                    <i class="bi bi-shield-check me-2"></i> Payment Verification
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <!-- Modal Body -->
                            <div class="modal-body p-3">

                                <!-- Info Alert -->
                                <div class="alert alert-info d-flex align-items-center rounded-3 mb-3 shadow-sm fs-6">
                                    <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                                    <span class="fw-semibold">Please verify all payment details before confirming.</span>
                                </div>

                                <div class="row g-3">

                                    <!-- Student Details Card -->
                                    <div class="col-md-6">
                                        <div class="card glass-card shadow-sm h-100 border-0 rounded-4 hover-glass">
                                            <div class="card-header bg-gradient-primary text-white fw-bold rounded-top-4 d-flex align-items-center">
                                                <i class="bi bi-person-badge me-2"></i> Student Details
                                            </div>
                                            <div class="card-body p-3 fs-6">
                                                <p><i class="bi bi-person-fill text-primary me-1"></i>&nbsp;&nbsp;<strong>ID:</strong> <span id="mStudentID"></span></p>
                                                <p><i class="bi bi-building text-primary me-1"></i>&nbsp;&nbsp;<strong>Department:</strong> <span id="mDepartment"></span></p>
                                                <p><i class="bi bi-journal-bookmark-fill text-primary me-1"></i>&nbsp;&nbsp;<strong>Course:</strong> <span id="mCourse"></span></p>
                                                <p><i class="bi bi-calendar-event-fill text-primary me-1"></i>&nbsp;&nbsp;<strong>Batch:</strong> <span id="mBatch"></span></p>
                                                <p><i class="bi bi-calendar-week-fill text-primary me-1"></i>&nbsp;&nbsp;<strong>Semester:</strong> <span id="mSemester"></span></p>
                                                <p><i class="bi bi-credit-card-fill text-primary me-1"></i>&nbsp;&nbsp;<strong>Fees Type:</strong> <span id="mFeesType"></span></p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Payment Summary Card -->
                                    <div class="col-md-6">
                                        <div class="card glass-card shadow-sm h-100 border-0 rounded-4 hover-glass">
                                            <div class="card-header bg-gradient-success text-white fw-bold rounded-top-4 d-flex align-items-center">
                                                <i class="bi bi-cash-coin me-2"></i> Payment Summary
                                            </div>
                                            <div class="card-body p-3 fs-6">

                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span>Total Amount</span>
                                                    <span class="badge bg-gradient-primary fs-6">₹ <span id="mTotalAmount"></span></span>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span>Concession</span>
                                                    <span class="badge bg-gradient-primary fs-6">₹ <span id="mConcession_Amount"></span></span>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span>Balance</span>
                                                    <span class="badge bg-gradient-danger fs-6">₹ <span id="mPendingAmount"></span></span>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span>Pay Amount</span>
                                                    <span class="badge bg-gradient-success fs-6">₹ <span id="mPayAmount"></span></span>
                                                </div>

                                                <hr class="my-2">
                                                <!-- Bank Name -->
                                                <p class="mb-1 d-none" id="bankRow">
                                                    <i class="bi bi-bank2 text-success me-1"></i>
                                                    <strong>Bank:</strong>
                                                    <span id="mBankName"></span>
                                                </p>

                                                <!-- Transaction Date -->
                                                <p class="mb-1 d-none" id="txnDateRow">
                                                    <i class="bi bi-calendar-check text-success me-1"></i>
                                                    <strong>Transaction Date:</strong>
                                                    <span id="mTransactionDate"></span>
                                                </p>

                                                <!-- Transaction ID -->
                                                <p class="mb-1 d-none" id="txnIdRow">
                                                    <i class="bi bi-hash text-success me-1"></i>
                                                    <strong>Transaction ID:</strong>
                                                    <span id="mTransactionID"></span>
                                                </p>
                                                <p class="mb-1"><i class="bi bi-wallet-fill text-success me-1"></i>&nbsp;&nbsp;<strong>Payment Mode:</strong> <span id="mPaymentMode"></span></p>
                                                <p class="mb-1"><i class="bi bi-chat-left-text-fill text-success me-1"></i>&nbsp;&nbsp;<strong>Remarks:</strong> <span id="mRemarks"></span></p>
                                                <p class="mb-0"><i class="bi bi-person-check-fill text-success me-1"></i>&nbsp;&nbsp;<strong>Cashier:</strong> <span id="mCash_Collecter"></span></p>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Modal Footer -->
                            <div class="modal-footer border-0 bg-light py-2 px-3">
                                <button type="button" class="btn btn-outline-secondary fw-semibold" data-bs-dismiss="modal">
                                    Cancel
                                </button>
                                <button type="button" class="btn btn-success fw-bold" id="ConfirmPaymentBtn">
                                    <i class="bi bi-check-circle me-1"></i> Confirm Payment
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Custom CSS -->
                <style>
                    /* Glass Card Effect */
                    .glass-card {
                        background: rgba(255, 255, 255, 0.9);
                        backdrop-filter: blur(15px);
                        transition: transform 0.3s, box-shadow 0.3s;
                    }

                    /* Hover Glass Shadow */
                    .hover-glass:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 1.2rem 2.5rem rgba(0, 0, 0, 0.25);
                    }

                    /* Gradient Backgrounds */
                    .bg-gradient-primary {
                        background: linear-gradient(135deg, #4dabf7, #1c7ed6) !important;
                    }

                    .bg-gradient-success {
                        background: linear-gradient(135deg, #63e6be, #20c997) !important;
                    }

                    .bg-gradient-danger {
                        background: linear-gradient(135deg, #ff6b6b, #fa5252) !important;
                    }

                    /* Smooth Modal Slide */
                    .modal.fade .modal-dialog {
                        transform: translateY(-20px);
                        transition: transform 0.3s ease-out;
                    }

                    .modal.fade.show .modal-dialog {
                        transform: translateY(0);
                    }

                    /* Typography */
                    .modal-title {
                        font-size: 1.3rem;
                    }

                    .card-body p {
                        font-size: 0.95rem;
                        margin-bottom: 0.5rem;
                    }

                    .alert {
                        font-size: 0.95rem;
                    }

                    .badge {
                        font-size: 0.9rem;
                        padding: 0.35em 0.7em;
                    }

                    /* Responsive Cards Stack */
                    @media (max-width: 768px) {
                        .col-md-6 {
                            flex: 0 0 100%;
                            max-width: 100%;
                        }
                    }
                </style>




                <div id="toastBox"
                    style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px; 
                            background:#ffffff; color:#c0392b; border:1px solid #c0392b; border-radius:6px; 
                            box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600; 
                            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
                </div>

            </div>
            <!-- Add Bootstrap Icons if not already included -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
            <script src="<?= base_url('assets/Script/Fees_Management.js?v=' . filemtime(FCPATH . 'assets/Script/Fees_Management.js')) ?>"></script>

            <!-- Add Bootstrap Icons if not already included -->

            <style>
                .card-box {
                    border-radius: 10px;
                }

                .table th {
                    background-color: #f8f9fa;
                    font-weight: 600;
                }

                th {
                    color: black;
                }

                .semester-section {
                    border-left: 4px solid #0d6efd;
                    padding-left: 15px;
                }

                .btn-lg {
                    padding: 0.5rem 1rem;
                    font-size: 1rem;
                }

                .table-hover tbody tr:hover {
                    background-color: rgba(13, 110, 253, 0.05);
                }

                .nowrap {
                    white-space: nowrap;
                    /* Keep content in a single line */
                    overflow: hidden;
                    /* Hide extra content if too long */
                    text-overflow: ellipsis;
                    /* Add ... if text is too long */
                }
            </style>

            <script>
                function updateDateTime() {
                    const now = new Date();
                    const options = {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: true
                    };

                    document.getElementById('currentDateTime').innerText =
                        now.toLocaleString('en-IN', options);
                }

                updateDateTime();
                setInterval(updateDateTime, 1000);
            </script>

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