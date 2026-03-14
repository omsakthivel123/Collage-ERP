<?php
function dmy($date)
{
    return (!empty($date) && $date != '0000-00-00')
        ? date('d/F/Y', strtotime($date)) : '';
}

function dob_words($date)
{
    if (empty($date)) return '';
    $day   = (int)date('j', strtotime($date));
    $month = date('F', strtotime($date));
    $year  = date('Y', strtotime($date));

    $days = [
        1 => 'First',
        2 => 'Second',
        3 => 'Third',
        4 => 'Fourth',
        5 => 'Fifth',
        6 => 'Sixth',
        7 => 'Seventh',
        8 => 'Eighth',
        9 => 'Ninth',
        10 => 'Tenth',
        11 => 'Eleventh',
        12 => 'Twelfth',
        13 => 'Thirteenth',
        14 => 'Fourteenth',
        15 => 'Fifteenth',
        16 => 'Sixteenth',
        17 => 'Seventeenth',
        18 => 'Eighteenth',
        19 => 'Nineteenth',
        20 => 'Twentieth',
        21 => 'Twenty First',
        22 => 'Twenty Second',
        23 => 'Twenty Third',
        24 => 'Twenty Fourth',
        25 => 'Twenty Fifth',
        26 => 'Twenty Sixth',
        27 => 'Twenty Seventh',
        28 => 'Twenty Eighth',
        29 => 'Twenty Ninth',
        30 => 'Thirtieth',
        31 => 'Thirty First'
    ];

    return $days[$day] . " " . $month . " " . $year;
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <style>
        @page {
            size: A4;
            margin: 12mm 15mm 18mm 15mm;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: "Times New Roman", serif;
            font-size: 13px;
            line-height: 1.35;
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .tc-page {
            min-height: calc(100vh - 30mm);
            display: flex;
            flex-direction: column;
            position: relative;
            page-break-after: always;
        }

        .tc-content {
            flex: 1;
        }

        .tc-table {
            width: 100%;
            border-collapse: collapse;
        }

        .tc-table td {
            padding: 4px 6px;
            vertical-align: top;
        }

        .tc-q {
            width: 55%;
        }

        .tc-colon {
            width: 2%;
        }

        .tc-val {
            width: 43%;
            border-bottom: 1px solid #000;
            font-weight: bold;
        }

        .printtc {
            position: absolute;
            top: 1mm;
            left: 15mm;
            /* moved to LEFT corner */
            font-size: 11px;
        }


        .copy-text {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        /* Declaration fixed at bottom */
        .declaration-block {
            margin-top: auto;
            page-break-inside: avoid;
        }

        /* STUDENT SIGNATURE – extra gap ABOVE for signing */
        .student-signature {
            text-align: right;
            margin-top: 55px;
            /* FIXED */
        }

        .print-datetime {
            position: absolute;
            top: 1mm;
            right: 15mm;
            font-size: 11px;
        }
    </style>
</head>

<body>

    <?php foreach ($Students as $student): ?>
        <div class="tc-page">
            <?php
            date_default_timezone_set('Asia/Kolkata');
            $printDateTime = date('n/j/y, g:i A');
            ?>

            <div class="tc-content">

                <?php if ($Print_Type === 'COPY'): ?>
                    <div class="print-datetime">
                        <?= $printDateTime ?>
                    </div>

                    <span class="printtc">PrintTC</span>
                    <p class="center copy-text">(COPY)</p>
                <?php endif; ?>



                <p class="center bold" style="font-size:18px;margin-top:4px;">
                    ANNAI VEILANKANNI'S COLLEGE FOR WOMEN
                </p>

                <p class="center bold" style="font-size:12px;margin-top:4px;">
                    81/33 V.G.P Salai, Saidapet, Chennai – 600015<br>
                    Phone: 04443523712 | Web: www.annaiveilankannis.com<br>
                    Approved by the Govt.of Tamil Nadu G.O.Ms.No. 296 Higher Education Date 10-07-2020,<br>
                    G.O.Ms. 26 Higher Education Dated 09 - 02 - 2004 Affilated to the University of Madras.
                </p>

                <table width="100%" style="margin-top:8px;">
                    <tr>
                        <td><b>Admission No</b> : <?= $student->Admission_No ?></td>
                        <td align="center"><b>Roll No</b> : <?= $student->Roll_No ?></td>
                        <td align="right"><b>Sl.No</b> : <?= $student->Batch ?>/<?= $student->Application_Serial_No ?></td>
                    </tr>
                </table>

                <p class="center bold" style="font-size:16px;margin-top:12px;">
                    TRANSFER CERTIFICATE
                </p>

                <table class="tc-table">
                    <tr>
                        <td class="tc-q">1. Name of the Student</td>
                        <td class="tc-colon">:</td>
                        <td class="tc-val"><?= strtoupper($student->FirstName) ?></td>
                    </tr>
                    <tr>
                        <td class="tc-q">2. Father / Mother</td>
                        <td class="tc-colon">:</td>
                        <td class="tc-val"><?= strtoupper($student->Father_Name) ?> / <?= strtoupper($student->Mother_Name) ?></td>
                    </tr>
                    <tr>
                        <td class="tc-q">3. Nationality / Religion / Caste</td>
                        <td class="tc-colon">:</td>
                        <td class="tc-val">INDIAN / <?= strtoupper($student->Religion) ?> / <?= strtoupper($student->Category) ?></td>
                    </tr>
                    <tr>
                        <td class="tc-q">4. Community</td>
                        <td class="tc-colon">:</td>
                        <td class="tc-val"><?= strtoupper($student->Community) ?></td>
                    </tr>
                    <tr>
                        <td class="tc-q">5. Date of Birth</td>
                        <td class="tc-colon">:</td>
                        <td class="tc-val"><?= dmy($student->DOB) ?><br><?= dob_words($student->DOB) ?></td>
                    </tr>
                    <tr>
                        <td class="tc-q">6. Gender</td>
                        <td class="tc-colon">:</td>
                        <td class="tc-val"><?= strtoupper($student->Gender) ?></td>
                    </tr>
                    <tr>
                        <td class="tc-q">7. Admission & Course</td>
                        <td class="tc-colon">:</td>
                        <td class="tc-val"><?= dmy($student->Admission_Date) ?> / <?= strtoupper($student->Course) ?></td>
                    </tr>
                    <tr>
                        <td class="tc-q">8. EMIS No</td>
                        <td class="tc-colon">:</td>
                        <td class="tc-val"><?= isset($student->EMIS_No) && $student->EMIS_No !== '' ? $student->EMIS_No : '-' ?></td>
                    </tr>
                    <tr>
                        <td class="tc-q">9. Class at leaving</td>
                        <td class="tc-colon">:</td>
                        <td class="tc-val"><?= $student->Year ?> <?= strtoupper($student->Course_Code) ?></td>
                    </tr>
                    <tr>
                        <td class="tc-q">a) Language</td>
                        <td class="tc-colon">:</td>
                        <td class="tc-val"><?= $student->Mother_Tongue ?></td>
                    </tr>
                    <tr>
                        <td class="tc-q">b) Medium</td>
                        <td class="tc-colon">:</td>
                        <td class="tc-val"><?= $student->Medium ?></td>
                    </tr>
                    <tr>
                        <td class="tc-q">10. Date of Leaving</td>
                        <td class="tc-colon">:</td>
                        <td class="tc-val"><?= dmy($Date_Of_Leaving) ?></td>
                    </tr>
                    <tr>
                        <td class="tc-q">Conduct & Character</td>
                        <td class="tc-colon">:</td>
                        <td class="tc-val">GOOD</td>
                    </tr>
                </table>

                <table width="100%" style="margin-top:45px;">
                    <tr style="height:70px;vertical-align:bottom;">
                        <td width="33%">Date : <?= dmy($Print_Date) ?></td>
                        <td width="34%" align="center">College Seal</td>
                        <td width="33%" align="right">Principal</td>
                    </tr>
                </table>

                <div style="font-size:12px; margin-top:12px;">
                    <span style="font-weight:bold;">Note:</span>
                    <span style="margin-left:6px;">
                        1. Erasures and unauthenticated fraudulent alterations in certificate will lead to cancellation
                    </span><br>
                    <span style="margin-left:36px;">
                        2. Should be signed in ink by the Head of the Institution who will be held responsible for the correctness of the entries
                    </span>
                </div>

            </div>

            <div class="declaration-block">
                <p class="center bold">DECLARATION BY THE STUDENT</p>
                <p class="center" style="font-size:12px;">
                    <span style="margin-left:60px;"> I hereby declare that the particulars recorded against items 2 to 10 are correct and final that no change
                        will be demanded by me in future. </span>
                </p>
                <p class="student-signature">SIGNATURE OF THE STUDENT</p>
            </div>

        </div>
    <?php endforeach; ?>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>

</body>

</html>