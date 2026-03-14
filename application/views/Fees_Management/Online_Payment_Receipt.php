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

    .btn-pdf-gradient {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
        border: none;
        padding: 6px 15px;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(220, 53, 69, 0.2);
    }

    .btn-pdf-gradient:hover {
        background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(220, 53, 69, 0.3);
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">
            <div class="card-header bg-primary py-2 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 text-white">Payment's History</h6>
                 <a href="<?= base_url('Fees/Student_Fees_Pay'); ?>" class="btn btn-warning btn-sm">Back</a>
            </div>
            <div class="container py-4">
                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="your_table_id">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Payment Date</th>
                                <th>Department</th>
                                <th>Semester</th>
                                <th>Student Id</th>
                                <th>Student Name</th>
                                <th>Fees Type</th>
                                <th>Fees Amount</th>
                                <th>Payment Mode</th>
                                <th>Payment Type</th>
                                <th>Payment Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($payment_data)) {
                                $i = 1;
                                foreach ($payment_data as $row) { ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>

                                        <td class="nowrap">
                                            <?php echo date('d-m-Y', strtotime($row->Payment_Date)); ?>
                                        </td>

                                        <td class="nowrap">
                                            <?php echo $row->Department; ?>
                                        </td>

                                        <td class="nowrap">
                                            <?php echo $row->Semester; ?>
                                        </td>

                                        <td class="nowrap">
                                            <?php echo $row->Student_ID; ?>
                                        </td>

                                        <td class="nowrap">
                                            <?php echo $row->Student_Name; ?>
                                        </td>

                                        <td class="nowrap">
                                            <?php echo $row->Fees_Type; ?>
                                        </td>

                                        <td class="nowrap text-end">
                                            ₹ <?php echo number_format($row->Paid_Amount); ?>
                                        </td>

                                        <td class="nowrap">
                                            <?php echo $row->Payment_Mode; ?>
                                        </td>

                                        <td class="nowrap">
                                            <?php echo $row->Payment_Type; ?>
                                        </td>

                                        <!-- PAYMENT STATUS -->
                                        <td>
                                            <?php if ($row->Payment_Status == "Pending") { ?>
                                                <span class="badge bg-warning">Pending</span>
                                            <?php } else { ?>
                                                <span class="badge bg-success">Paid</span>
                                            <?php } ?>
                                        </td>

                                        <!-- Action -->
                                        <td class="text-center">
                                            <?php if (!empty($row->Receipt_No)) { ?>
                                                <a href="<?= base_url('Fees/payment_reciept_live/' . $row->Receipt_No); ?>"
                                                    class="btn btn-pdf-gradient btn-sm"
                                                    target="_blank">
                                                    <i class="bi bi-file-pdf-fill me-1"></i> Print
                                                </a>
                                            <?php } else { ?>
                                                <span class="text-muted">-</span>
                                            <?php } ?>
                                        </td>



                                    </tr>
                                <?php }
                            } else { ?>
                                <tr>
                                    <td colspan="12" class="text-center text-danger">
                                        No payment records found
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>

                    </table>

                </div>
            </div>
        </div>