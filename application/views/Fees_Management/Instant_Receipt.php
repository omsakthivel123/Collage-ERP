<?php
$Receipt  = $Receipt ?? new stdClass();
$cashier  = $Cash_Collecter ?? '';
?>

<style>
    body {
        background: #f5f6fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
        line-height: 1.5;
    }

    @media print {
        @page {
            size: A4;
            margin: 12mm;
        }

        body * {
            visibility: hidden;
        }

        .print-area,
        .print-area * {
            visibility: visible;
        }

        .print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        body {
            background: #fff !important;
        }
    }

    .receipt-wrapper {
        max-width: 900px;
        margin: auto;
        background: #fff;
        border-radius: 10px;
        padding: 30px 40px;
    }

    .receipt-header {
        border-bottom: 2px solid #0d6efd;
        padding-bottom: 15px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .receipt-header img {
        max-height: 80px;
    }

    .college-details {
        flex: 1;
    }

    .college-name {
        font-size: 1.6rem;
        font-weight: 700;
        color: #0d6efd;
    }

    .college-address {
        font-size: 0.9rem;
        color: #555;
    }

    .receipt-title {
        text-align: center;
        font-size: 1.4rem;
        font-weight: 700;
        color: #0d6efd;
        margin-top: 10px;
        letter-spacing: 1px;
    }

    .section-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-top: 25px;
        margin-bottom: 10px;
        color: #0d6efd;
        border-left: 5px solid #0d6efd;
        padding-left: 10px;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .table th,
    .table td {
        border: 1px solid #dee2e6;
        padding: 10px;
        text-align: center;
    }

    .table th {
        background-color: #f1f4f8;
        font-weight: 600;
    }

    .meta-info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        font-size: 0.95rem;
    }

    .receipt-footer {
        margin-top: 40px;
        padding-top: 15px;
        border-top: 2px dashed #ccc;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        font-size: 0.95rem;
    }

    .signature-box {
        text-align: center;
    }

    .signature-line {
        margin-top: 50px;
        width: 200px;
        margin-left: auto;
        margin-right: auto;
        border-top: 1px solid #000;
    }

    .college-contact {
        text-align: center;
        margin-top: 20px;
        font-size: 0.9rem;
        color: #444;
    }

    .thank-you {
        margin-top: 20px;
        text-align: center;
        font-size: 1.2rem;
        font-weight: 600;
        color: #0d6efd;
    }

    .affiliation {
        font-size: 0.9rem;
        color: #555;
        text-align: center;
        margin-top: 5px;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">
        <div class="card-box mb-30">
            <div class="card shadow-sm rounded-lg">

                <!-- SCREEN HEADER -->
                <div class="card-header bg-primary py-2 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 text-white">Student Payment History</h6>
                    <a href="<?= base_url('Fees/Payment_Histroy/' . ($Receipt->Student_ID ?? '')) ?>" class="btn btn-warning btn-sm">Back</a>
                </div>

                <div class="card-body">

                    <div class="text-end mb-3">
                        <a href="<?= base_url('Fees/Student_Fees_Pay') ?>" class="btn btn-danger btn-sm">Back</a>
                        <button onclick="window.print()" class="btn btn-success btn-sm">Print / Save PDF</button>
                    </div>

                    <!-- PRINT AREA -->
                    <div class="receipt-wrapper print-area">

                        <!-- HEADER -->
                        <div class="receipt-header">
                            <img src="<?= base_url('assets/Images/Background/Login/Header-Logo.png') ?>" alt="AVCAS Logo">
                            <div class="college-details">
                                <div class="college-name">Annai Veilankanni’s College of Arts & Science </div>
                                <div class="college-address">
                                    81, V.G.P. Salai, Saidapet, Chennai – 600015, Tamil Nadu, India
                                </div>
                            </div>
                        </div>

                        <div class="affiliation">Affiliated to University of Madras</div>
                        <div class="receipt-title">PAYMENT RECEIPT</div>


                        <!-- META -->
                        <div class="meta-info">
                            <div><strong>Receipt No:</strong> <?= $result->Receipt_No ?? '-' ?></div>
                            <div><strong>Date:</strong>
                                <?= !empty($result->Payment_Date) ? date('d M Y', strtotime($result->Payment_Date)) : '-' ?>
                            </div>
                        </div>

                        <div class="section-title">Student Details</div>
                        <table class="table">
                            <tr>
                                <th>Student Name</th>
                                <td><?= $result->Student_Name ?? '-' ?></td>
                                <th>Student ID</th>
                                <td><?= $result->Student_ID ?? '-' ?></td>
                            </tr>
                            <tr>
                                <th>Department</th>
                                <td><?= $result->Department ?? '-' ?></td>
                                <th>Course</th>
                                <td><?= $result->Course ?? '-' ?></td>
                            </tr>
                            <tr>
                                <th>Semester</th>
                                <td><?= $result->Semester ?? '-' ?></td>
                                <th>Admission No</th>
                                <td><?= $result->Admission_No ?? '-' ?></td>
                            </tr>
                        </table>

                        <!-- PAYMENT DETAILS -->
                        <div class="section-title">Payment Details</div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th>Payment Mode</th>
                                    <th>Transaction No</th>
                                    <th>Paid Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?= $result->Fees_Type ?? '-' ?></td>
                                    <td><?= $result->Payment_Mode ?? '-' ?></td>
                                    <td><?= $result->Transaction_No ?? '-' ?></td>
                                    <td><strong>₹ <?= number_format($result->Paid_Amount ?? 0, 2) ?></strong></td>
                                    <td><span style="color:green;font-weight:600;">PAID</span></td>
                                </tr>
                            </tbody>
                        </table>


                        <div class="receipt-footer">
                            <div>
                                <strong>Generated On:</strong>
                                <?= !empty($result->CreatedTime) ? date('d M Y', strtotime($result->CreatedTime)) : '-' ?>
                            </div>
                            <div>
                                <div class="signature-line"></div>
                                Authorized Signature
                            </div>
                        </div>

                        <div class="college-contact">
                            Contact: +91 98765 43210 | Email: info@annaiveilankannis.com
                        </div>

                        <div class="thank-you">Thank you for your payment!</div>
                    </div>
                </div>
            </div>
        </div>
    </div>