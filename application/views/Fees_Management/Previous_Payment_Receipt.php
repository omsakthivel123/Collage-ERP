<?php
$Receipt = $Receipt ?? new stdClass();
$cashier = $Cash_Collecter ?? '';

$paidAmount = isset($Receipt->Amount)
    ? (float) str_replace(',', '', $Receipt->Amount)
    : 0;

/* AMOUNT TO WORDS (INDIAN SYSTEM) */
function amountToWords($number)
{
    $number = (int)$number;
    if ($number === 0) return 'Zero';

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

        /* FONT SIZES FOR PRINT */
        .print-area {
            font-size: 22px !important;
        }

        .print-area td,
        .print-area th {
            font-size: 20px !important;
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

    /* TABLES */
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

    /* SIGNATURE */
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

<div class="receipt-wrapper print-area">

    <!-- HEADER -->
    <div class="receipt-header">
        <h3>Annai Veilankanni’s College of Arts & Science</h3>
        <p>81, V.G.P Salai, Saidapet, Chennai – 600015</p>
        <p>Affiliated to University of Madras</p>
    </div>

    <div class="receipt-title">PAYMENT RECEIPT</div>

    <!-- META -->
    <div class="meta-info">
        <div><strong>Receipt No:</strong> <?= $Receipt->Ref_No ?? '-' ?></div>
        <div>
            <strong>Date:</strong>
            <?= !empty($Receipt->Generate_Date)
                ? date('d-m-Y', strtotime($Receipt->Generate_Date))
                : '-' ?>
        </div>
    </div>

    <!-- STUDENT DETAILS -->
    <table class="table">
        <tr>
            <th>Student Name</th>
            <td><?= $Receipt->Name ?? '-' ?></td>
            <th>Student ID</th>
            <td><?= $Receipt->Student_ID ?? '-' ?></td>
        </tr>
        <tr>
            <th>Course</th>
            <td><?= $Receipt->Course_Name ?? '-' ?></td>
            <th>Semester</th>
            <td><?= $Receipt->Semester ?? '-' ?></td>
        </tr>
        <tr>
            <th>Batch</th>
            <td><?= $Receipt->Batch ?? '-' ?></td>
            <th>Academic Year</th>
            <td><?= $Receipt->Fin_Year ?? '-' ?></td>
        </tr>
    </table>

    <!-- PARTICULARS -->
    <table class="table particulars-table" style="margin-top:6px;">
        <tr>
            <th width="70%">Description</th>
            <th width="30%">Amount</th>
        </tr>
        <tr>
            <td><?= $Receipt->Description ?? '-' ?></td>
            <td>Rs. <?= number_format($paidAmount, 2) ?></td>
        </tr>
    </table>

    <!-- TOTAL -->
    <table class="table" style="margin-top:6px;">
        <tr>
            <th style="text-align:left;">Total</th>
            <td style="text-align:right;">
                Rs. <?= number_format($paidAmount, 2) ?>
            </td>
        </tr>
    </table>

    <div style="margin-top:6px;">
        <strong>Total (In Words):</strong>
        <?= amountToWords($paidAmount) ?> Rupees Only
    </div>

    <!-- TRANSACTION -->
    <div style="margin-top:6px;">
        <strong>Payment Mode:</strong> <?= $Receipt->Payment_Mode ?? '-' ?>
        &nbsp;&nbsp;
        <strong>Cheque / Txn No:</strong> <?= $Receipt->Cheque_No ?? '-' ?>
    </div>

    <!-- FOOTER -->
    <div class="receipt-footer">
        <div class="signature-box">
            <div><?= $cashier ?: '-' ?></div>
            <div class="signature-line"></div>
            Authorized Signature
        </div>
    </div>

</div>