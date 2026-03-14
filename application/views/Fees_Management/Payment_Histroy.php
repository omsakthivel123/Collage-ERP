<div class="main-container">
    <div class="pd-ltr-20">

        <div class="card-box mb-30">
            <div class="card shadow-sm rounded-lg">

                <!-- Card Header with Back button -->
                <div class="card-header bg-primary py-2 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-white">Student Payment History</h6>

                    <?php if (!empty($Payment_Histroy)) : ?>
                        <form action="<?= base_url('Fees/Student') ?>" method="post" style="display:inline;">
                            <input type="hidden" name="Student_ID" value="<?= $Payment_Histroy[0]->Student_ID ?>">
                            <input type="hidden" name="Department" value="<?= $Payment_Histroy[0]->Department ?>">
                            <input type="hidden" name="Course_Type" value="<?= $Payment_Histroy[0]->Course_Type ?>">
                            <input type="hidden" name="Batch" value="<?= $Payment_Histroy[0]->Batch ?>">
                            <input type="hidden" name="Course" value="<?= $Payment_Histroy[0]->Course_Code ?>">
                            <input type="hidden" name="Section" value="<?= $Payment_Histroy[0]->Section ?>">
                            <button type="submit" class="btn btn-warning btn-sm">Back</button>
                        </form>
                    <?php endif; ?>

                </div>

                <!-- Card Body with Payment History Table -->
                <div class="card-body">
                    <div class="row mt-4">
                        <div class="table-responsive" style="overflow-x:auto;">
                            <table class="table table-striped table-bordered table-sm"
                                style="min-width:1000px; white-space:nowrap; table-layout:fixed;">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width:50px;">S.NO</th>
                                        <th style="width:120px;">Semester</th>
                                        <th style="width:120px;">Fees Type</th>
                                        <th style="width:130px;">Payment Date</th>
                                        <th style="width:80px;">Fees</th>
                                        <th style="width:80px;">Paid</th>
                                        <th style="width:100px;">Status</th>
                                        <th style="width:80px;">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php if (!empty($Payment_Histroy)) : 
                                        $i = 1;
                                        foreach ($Payment_Histroy as $Fees_Data) : ?>
                                            <tr>
                                                <td><?= $i++; ?></td>
                                                <td><?= $Fees_Data->Pending_Semester; ?></td>
                                                <td><?= $Fees_Data->Fees_Type; ?></td>
                                                <td><?= $Fees_Data->Payment_Date; ?></td>
                                                <td><?= $Fees_Data->Fees; ?></td>
                                                <td><?= $Fees_Data->Paid_Amount; ?></td>
                                                <td><?= $Fees_Data->Payment_Status; ?></td>
                                               <td style="text-align:center;">
    <a href="javascript:void(0);"
       class="btn btn-pdf-gradient"
       onclick="printReceipt('<?= base_url('Fees/Pdf/' . $Fees_Data->Transaction_No); ?>')">
       <i class="bi bi-file-pdf-fill me-1"></i> Print
    </a>
</td>

                                            </tr>
                                        <?php endforeach; 
                                    else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center">No payment history found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


   <div class="card-header bg-primary py-2 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-white">Previous Payment History</h6>
                </div>

                <div class="card-body">
                    <div class="row mt-4">
                        <div class="table-responsive" style="overflow-x:auto;">
                            <table class="table table-striped table-bordered table-sm"
                                style="min-width:1000px; white-space:nowrap; table-layout:fixed;">

                                <thead class="table-dark">
                                    <tr>
                                        <th style="width:50px;">S.NO</th>
                                        <th style="width:120px;">Semester</th>
                                        <th style="width:130px;">Payment Date</th>
                                        <th style="width:100px;">Amount</th>
                                        <th style="width:120px;">Payment Mode</th>
                                        <th style="width:100px;">Status</th>
                                        <th style="width:90px;">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    if (!empty($Previous_Payment_Histroy) && is_array($Previous_Payment_Histroy)) :
                                        $i = 1;
                                        foreach ($Previous_Payment_Histroy as $Fees_Datas) :

                                            // SAFETY CHECK (very important)
                                            if (!is_object($Fees_Datas)) {
                                                continue;
                                            }
                                    ?>
                                            <tr>
                                                <!-- S.NO -->
                                                <td><?= $i++; ?></td>

                                                <!-- Semester -->
                                                <td><?= $Fees_Datas->Semester ?? '-' ?></td>

                                                <!-- Payment Date -->
                                                <td>
                                                    <?= !empty($Fees_Datas->Generate_Date)
                                                        ? date('d-m-Y', strtotime($Fees_Datas->Generate_Date))
                                                        : '-' ?>
                                                </td>

                                                <!-- Amount -->
                                                <td><?= number_format((float)($Fees_Datas->Amount ?? 0), 2); ?></td>

                                                <!-- Payment Mode -->
                                                <td><?= $Fees_Datas->Payment_Mode ?? '-' ?></td>

                                                <!-- Status -->
                                                <td>
                                                    <span class="badge bg-success">PAID</span>
                                                </td>

                                                <!-- Action -->
                                                                   <td class="text-center">
    <a href="javascript:void(0);"
       class="btn btn-pdf-gradient btn-sm"
       onclick="printReceipt('<?= base_url(
            'Fees/Previous_Pdf/' .
            ($Fees_Datas->Student_ID ?? '') . '/' .
            ($Fees_Datas->Ref_No ?? '')
       ); ?>')">
        <i class="bi bi-file-pdf-fill me-1"></i> Print
    </a>
</td>
                                            </tr>

                                        <?php
                                        endforeach;
                                    else :
                                        ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">
                                                No payment history found.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

        <style>
            .card-box { border-radius: 10px; }
            .table th { background-color: #f8f9fa; font-weight: 600; color: black; }
            .semester-section { border-left: 4px solid #0d6efd; padding-left: 15px; }
            .btn-lg { padding: 0.5rem 1rem; font-size: 1rem; }
            .table-hover tbody tr:hover { background-color: rgba(13, 110, 253, 0.05); }
            .btn-pdf-gradient {
                background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
                color: white; border: none; padding: 6px 15px; border-radius: 25px;
                font-size: 14px; font-weight: 500; transition: all 0.3s ease;
                box-shadow: 0 4px 6px rgba(220, 53, 69, 0.2);
            }
            .btn-pdf-gradient:hover {
                background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
                transform: translateY(-2px);
                box-shadow: 0 6px 12px rgba(220, 53, 69, 0.3);
            }
        </style>
		
		<script>
function printReceipt(url) {

    // create hidden iframe
    let iframe = document.createElement('iframe');
    iframe.style.position = 'fixed';
    iframe.style.right = '0';
    iframe.style.bottom = '0';
    iframe.style.width = '0';
    iframe.style.height = '0';
    iframe.style.border = '0';

    iframe.src = url;
    document.body.appendChild(iframe);

    iframe.onload = function () {
        iframe.contentWindow.focus();
        iframe.contentWindow.print();

        // remove iframe after printing
        setTimeout(() => {
            document.body.removeChild(iframe);
        }, 1000);
    };
}
</script>


 