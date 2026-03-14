<?php
$Receipt = $Receipt ?? new stdClass();
$cashier = $Cash_Collecter ?? '';

$paidAmount = isset($Receipt->Paid_Amount)
    ? (float) str_replace(',', '', $Receipt->Paid_Amount)
    : 0;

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


<?php

$college_name = '';
$college_email = '';
$college_phone = '04443523712';
$college_address = '81/33 V.G.P Salai, Saidapet, Chennai - 600015';

switch ($Receipt->Lcode) {

    case 'AVCAS':
        $college_name = "ANNAI VEILANKANNI'S COLLEGE OF ARTS AND SCIENCE";
        $college_email = "annaivelankanni22@gmail.com";
        break;

    case 'AVCE':
        $college_name = "ANNAI VEILANKANNI'S COLLEGE OF EDUCATION";
        $college_email = "Devanand222@gmail.com";
        break;

    case 'AVPC':
        $college_name = "ANNAI VEILANKANNI'S PHARMACY COLLEGE";
        $college_email = "Devanand222@gmail.com";
        break;

    case 'AVCN':
        $college_name = "ANNAI VEILANKANNI'S COLLEGE OF NURSING";
        $college_email = "Devanand222@gmail.com";
        break;
}
?>

<div class="main-container">
    <div class="pd-ltr-20">
        <div class="card-box mb-30">
            <div class="card shadow-sm rounded-lg">

                <!-- ACTION HEADER -->
                <div class="action-header">
                    <h4>Fee Receipt</h4>
                    <div class="action-buttons">
                        <button onclick="window.print()">Print</button>
                        <button><a href="<?= base_url('Fees/Payment_Histroy/' . $Receipt->Student_ID) ?>">Back</a></button>
                    </div>
                </div>

                <div class="receipt-wrapper print-area">
    <div class="receipt-header">
        <h3><?= $college_name ?></h3>
        <p><?= $college_address ?></p>
        <p>Email: <?= $college_email ?></p>
        <p>Phone: <?= $college_phone ?></p>
    </div>

                    <div class="receipt-title">FEE RECEIPT</div>

                    <!-- META -->
                    <div class="meta-info">
                        <div><strong>Receipt No:</strong> <?= $Receipt->Receipt_No ?? '-' ?></div>
                        <div>
                            <strong>Date:</strong>
                            <?= (new DateTime($Receipt->CreatedTime))->format('d-m-Y h:i A'); ?>

                        </div>
                    </div>

                    <!-- STUDENT DETAILS -->
                    <table class="table">
                        <tr>
                            <th>Student Name</th>
                            <td><?= $Receipt->Student_Name ?? '-' ?></td>
                            <th>Class</th>
                            <td><?= $Receipt->Course_Code ?? '-' ?></td>
                        </tr>
                        <tr>
                            <th>Date of Birth</th>
                            <td><?= $Receipt->DOB ?? '-' ?></td>
                            <th>Semester</th>
                            <td><?= $Receipt->Pending_Semester ?? '-' ?></td>
                        </tr>
                        <tr>
                            <th>Student ID</th>
                            <td><?= $Receipt->Student_ID ?? '-' ?></td>
                            <th>Fin-Year</th>
                            <td>2025-2026</td>
                        </tr>

                    </table>

                    <!-- PARTICULARS -->
                    <table class="particulars-table" style="margin-top:6px;">
                        <tr>
                            <th width="70%">Particulars</th>
                            <th width="30%">Amount</th>
                        </tr>
                        <tr>
                            <td><?= $Receipt->Fees_Type ?? '-' ?></td>
                            <td>Rs. <?= $Receipt->Paid_Amount ?? '0' ?></td>
                        </tr>
                    </table>

                    <table style="width:100%; border:1px solid #000; border-collapse:collapse; margin-top:6px;">
                        <tr>
                            <th style="text-align:left; padding:4px;">Total</th>
                            <td style="text-align:right; padding:4px;">
                                <?= $Receipt->Paid_Amount ?? '0' ?>
                            </td>
                        </tr>
                    </table>

                    <div style="margin-top:6px;">
                        <strong>Total :</strong>
                        <b><?= amountToWords($paidAmount) ?> Rupees Only</b>
                    </div>

                    <div style="margin-top:4px;">
                        <strong>Paid By :</strong> <?= $Receipt->Payment_Mode ?? 'Cash' ?> / <strong>Transaction ID :</strong> <?= $Receipt->Transaction_No ?? 'Cash' ?>
                    </div>

                    <!-- FOOTER -->
                    <div class="receipt-footer">
                        <div class="signature-box">
                            <div class="cashier-name"><?= $cashier ?: '-' ?></div>
                            <div class="signature-line"></div>
                            <div class="signature-text">Authorized Signature</div>
                        </div>
                    </div>

                </div>

            </div>
        </div>