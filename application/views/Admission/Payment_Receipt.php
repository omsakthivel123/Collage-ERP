<?php
$Receipt = $Receipt ?? new stdClass();
$cashier = $Cash_Collecter ?? '';

$paidAmount = isset($Receipt->Paid_Amount)
    ? (float) str_replace(',', '', $Receipt->Paid_Amount)
    : 0;

/* ================= AMOUNT TO WORDS ================= */
function amountToWords($number)
{
    $number = (int) $number;
    if ($number === 0)
        return 'Zero';

    $words = [
        0 => '',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety'
    ];

    $result = '';

    if ($number >= 100000) {
        $result .= amountToWords(intval($number / 100000)) . ' Lakh ';
        $number %= 100000;
    }

    if ($number >= 1000) {
        $result .= amountToWords(intval($number / 1000)) . ' Thousand ';
        $number %= 1000;
    }

    if ($number >= 100) {
        $result .= $words[intval($number / 100)] . ' Hundred ';
        $number %= 100;
    }

    if ($number > 0) {
        if ($number < 21) {
            $result .= $words[$number];
        } else {
            $result .= $words[intval($number / 10) * 10] . ' ' . $words[$number % 10];
        }
    }

    return trim($result);
}
?>

<style>
    body {
        font-family: "Times New Roman", serif;
        font-size: 14px !important;
        color: #000;
    }

    /* ACTION HEADER */
    .action-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .action-header h4 {
        margin: 0;
        font-size: 14px;
        font-weight: bold;
    }

    .action-buttons button {
        font-family: "Times New Roman", serif;
        font-size: 12px;
        padding: 4px 10px;
        margin-left: 5px;
        border: 1px solid #000;
        background: #f2f2f2;
        cursor: pointer;
    }

    /* PRINT SETTINGS */
    @media print {

        /* REMOVE ALL OUTER MARGIN/PADDING */
        body,
        .main-container,
        .pd-ltr-20,
        .card-box {
            margin: 0 !important;
            padding: 0 !important;
        }

        @page {
            size: A4 portrait;
            margin: 0;
            /* NO page margins */
        }

        /* HIDE EVERYTHING EXCEPT THE RECEIPT */
        body * {
            visibility: hidden;
        }

        .print-area,
        .print-area * {
            visibility: visible;
        }

        .action-header {
            display: none !important;
        }

        /* FORCE TOP ALIGNMENT */
        .print-area {
            margin-top: 15px !important;
            padding-top: 15px !important;
        }

        /* FONT SETTINGS */
        .print-area,
        .print-area * {
            font-family: "Times New Roman", serif !important;
            color: #000 !important;
        }

        
        .print-area {
            font-size: 15px !important;
        }

        .print-area td,
        .print-area th {
            font-size: 15px !important;
            padding: 4px !important;
        }

        .receipt-header h3 {
            font-size: 22px !important;
        }

        .receipt-header p {
            font-size: 14px !important;
        }
    }


    .receipt-wrapper {
        width: 96%;
        /* increase width */
        margin: 10px auto;
        /* small center margin */
        border: 2px solid #000;
        /* strong border */
        padding: 12px;
        box-sizing: border-box;
    }


    /* HEADER */
    .receipt-header {
        border: 1px solid #000;
        text-align: center;
        padding: 6px;
        margin-bottom: 6px;
    }

    .receipt-header h3 {
        margin: 4px 0;
        font-size: 35px;
    }

    .receipt-header p {
        font-size: 17px;
        margin: 2px 0;
    }

    /* TITLE */
    .receipt-title {
        text-align: center;
        font-size: 13px;
        font-weight: bold;
        text-decoration: underline;
        margin: 6px 0;
    }

    /* META */
    .meta-info {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        margin-bottom: 6px;
    }


    .table,
    .particulars-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 15px;
    }

    .table th,
    .table td,
    .particulars-table th,
    .particulars-table td {
        border: 1px solid #000;
        padding: 4px;
    }

    .particulars-table th:last-child,
    .particulars-table td:last-child {
        text-align: right;
    }

    /* FOOTER */
    .receipt-footer {
        display: flex;
        justify-content: flex-end;
        margin-top: 14px;
        font-size: 11px;
    }

 
    .signature-box {
        text-align: center;
    }

    .cashier-name {
        font-weight: bold;
        margin-bottom: 4px;
    }

    .signature-line {
        width: 120px;
        border-top: 1px solid #000;
        margin: 0 auto 4px;
    }

    .signature-text {
        font-size: 11px;
    }
</style>


<div class="action-header">
    <button onclick="window.print()">Print</button>
    <a href="<?= base_url('Admission/Payment_Histroy/' . $Receipt->Student_ID) ?>">
        <button>Back</button>
    </a>
</div>


<div class="receipt-wrapper print-area">

    <!-- HEADER -->
    <div class="receipt-header">
        <h3>Annai Veilankanni’s College Of Arts & Science</h3>
        <p>81, V.G.P Salai, Saidapet, Chennai – 600015</p>
        <p>Affiliated to University of Madras</p>
        <p>Phone: 044-43523712 | Email: info@annaiveilankannis.com</p>
    </div>

    <div class="receipt-title">PAYMENT RECEIPT</div>

    <!-- META -->
    <div class="meta-info">
        <div><strong>Receipt No:</strong> <?= $Receipt->Receipt_No ?? '-' ?></div>
        <div>
            <strong>Date:</strong>
            <?= !empty($Receipt->Payment_Date)
                ? date('d-m-Y h:i A', strtotime($Receipt->Payment_Date))
                : '-' ?>
        </div>
    </div>

    <!-- STUDENT DETAILS -->
    <table class="table">
        <tr>
            <th>Student Name</th>
            <td><?= $Receipt->Student_Name ?? '-' ?></td>
            <th>Student ID</th>
            <td><?= $Receipt->Student_ID ?? '-' ?></td>
        </tr>
        <tr>
            <th>Course</th>
            <td><?= $Receipt->Course_Code ?? '-' ?></td>
            <th>Department</th>
            <td><?= $Receipt->Department ?? '-' ?></td>
        </tr>
        <tr>
            <th>Semester</th>
            <td><?= $Receipt->Semester ?? '-' ?></td>
            <th>Batch</th>
            <td><?= $Receipt->Batch ?? '-' ?></td>
        </tr>
        <tr>
            <th>Mobile</th>
            <td><?= $Receipt->Student_Mobile ?? '-' ?></td>
            <th>Email</th>
            <td><?= $Receipt->Student_Email ?? '-' ?></td>
        </tr>
    </table>

    <!-- PARTICULARS -->
    <table class="particulars-table">
        <tr>
            <th width="40%">Particulars</th>
            <th width="15%">Fees</th>
            <th width="15%">Concession</th>
            <th width="15%">Paid</th>
            <th width="15%">Status</th>
        </tr>
        <tr>
            <td><?= $Receipt->Fees_Type ?? '-' ?></td>
            <td><?= number_format($Receipt->Fees ?? 0, 2) ?></td>
            <td><?= number_format($Receipt->Concession_Amount ?? 0, 2) ?></td>
            <td><strong><?= number_format($Receipt->Paid_Amount ?? 0, 2) ?></strong></td>
            <td><?= $Receipt->Payment_Status ?? '-' ?></td>
        </tr>
    </table>

    <!-- TOTAL -->
    <table class="table">
        <tr>
            <th style="text-align:left;">Total Paid</th>
            <td style="text-align:right;">
                <?= number_format($Receipt->Paid_Amount ?? 0, 2) ?>
            </td>
        </tr>
    </table>

    <!-- AMOUNT IN WORDS -->
    <div style="margin-top:6px;">
        <strong>Amount in Words:</strong>
        <?= amountToWords($paidAmount) ?> Rupees Only
    </div>

    <!-- TRANSACTION INFO -->
    <div style="margin-top:8px;">
        <strong>Payment Mode:</strong> <?= $Receipt->Payment_Mode ?? '-' ?><br>
        <strong>Transaction ID:</strong> <?= $Receipt->Transaction_No ?? '-' ?><br>
        <strong>Bank Name:</strong> <?= $Receipt->Bank_Name ?? '-' ?><br>
        <strong>Remarks:</strong> <?= $Receipt->Remarks ?? '-' ?>
    </div>

    <!-- SIGNATURE -->
    <div class="receipt-footer">
        <div class="signature-box">
            <div class="cashier-name"><?= $cashier ?: '-' ?></div>
            <div class="signature-line"></div>
            <div class="signature-text">Authorized Signature</div>
        </div>
    </div>
    <script>
        $(document).on("click", ".print-btn", function () {

            let transactionId = $(this).data("id");

            if (!transactionId) {
                alert("Invalid Transaction");
                return;
            }

            window.open(
                baseurl + "Admission/Pdf/" + transactionId,
                "_blank"
            );

        });

    </script>

</div>