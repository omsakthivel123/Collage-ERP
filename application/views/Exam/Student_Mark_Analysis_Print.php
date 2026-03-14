<!DOCTYPE html>
<html>
<head>
    <title>Student Mark Analysis</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 6mm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12px;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: auto;
        }

        th, td {
            border: 1px solid #000;
            padding: 3px;
            text-align: center;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

        .no-border td {
            border: none;
        }

        .left {
            text-align: left;
            padding-left: 6px;
        }

        .college-name {
            font-size: 16px;
            font-weight: bold;
        }

        .title {
            font-size: 11px;
            font-weight: bold;
        }
    </style>
</head>

<body onload="window.print()">

<!-- ✅ HEADER -->
<table class="no-border">
    <tr>
        <td style="width:70px;">
            <img src="<?= base_url('assets/Images/Background/College_Logo.png'); ?>" height="55">
        </td>

        <td>
            <div class="college-name">
                Annai Veilankanni's College of Arts & Science
            </div>
            Saidapet, Chennai - 600015
            <br>
            <?php
                if (trim($Exam_Type) == 'Model') {
                    echo '<div class="title">Model</div>';
                } else {
                    $parts = explode(' ', trim($Exam_Type));
                    $OnlyExam = end($parts);
                    echo '<div class="title">Continuous Internal Assessment ' . $OnlyExam . '</div>';
                }
            ?>
        </td>

        <td style="width:70px;"></td>
    </tr>
</table>

<!-- ✅ COURSE DETAILS -->
<table>
    <tr>
        <td class="left"><strong>Department:</strong> <?= $Department ?></td>
        <td><strong>Batch:</strong> <?= $Batch ?></td>
        <td><strong>Class:</strong> <?= $Course ?></td>
        <td><strong>Section:</strong> <?= $Section ?></td>
        <td><strong>Semester:</strong> <?= $Semester ?></td>
    </tr>
</table>

<br>

<!-- ✅ SUBJECT LIST -->
<table>
    <thead>
        <tr>
            <th style="width:40px;">Sl.No</th>
            <th class="left">Subject Name</th>
        </tr>
    </thead>

    <tbody>
        <?php 
        ksort($subjects);
        $sno = 1; 
        foreach ($subjects as $code => $name): ?>
            <tr>
                <td><?= $sno++ ?></td>
                <td class="left"><?= $code ?> - <?= $name ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<br>

<!-- ✅ MARK GRID -->
<table>
    <thead>
        <tr>
            <th style="width:40px;">Sl.No</th>
            <th style="width:90px;">Roll No</th>
            <th style="width:180px;">Name</th>

            <?php foreach ($subjects as $code => $name): ?>
                <th><?= $code ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>

    <tbody>
        <?php $i = 1; ?>
        <?php foreach ($students as $student): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $student['Roll_No'] ?></td>
                <td class="left"><?= $student['Student_Name'] ?></td>

                <?php foreach ($subjects as $code => $name): ?>
                    <td>
                        <?= isset($student['marks'][$code]) 
                                ? $student['marks'][$code] 
                                : "" ?>
                    </td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<br><br>

<!-- ✅ SUMMARY SECTION -->
<table>
    <thead>
        <tr>
            <th style="width:40px;">Sl.No</th>
            <th class="left">Description</th>

            <?php foreach ($subjects as $code => $name): ?>
                <th><?= $code ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>

    <tbody>

        <tr>
            <td>1</td>
            <td class="left">NO ON ROLL</td>
            <?php foreach ($summary as $s): ?>
                <td><?= $s['onRoll'] ?></td>
            <?php endforeach; ?>
        </tr>

        <tr>
            <td>2</td>
            <td class="left">NO PRESENT</td>
            <?php foreach ($summary as $s): ?>
                <td><?= $s['present'] ?></td>
            <?php endforeach; ?>
        </tr>

        <tr>
            <td>3</td>
            <td class="left">NO ABSENT</td>
            <?php foreach ($summary as $s): ?>
                <td><?= $s['absent'] ?></td>
            <?php endforeach; ?>
        </tr>

        <tr>
            <td>4</td>
            <td class="left">NO PASS</td>
            <?php foreach ($summary as $s): ?>
                <td><?= $s['pass'] ?></td>
            <?php endforeach; ?>
        </tr>

        <tr>
            <td>5</td>
            <td class="left">NO FAIL</td>
            <?php foreach ($summary as $s): ?>
                <td><?= $s['fail'] ?></td>
            <?php endforeach; ?>
        </tr>

        <tr>
            <td>6</td>
            <td class="left">PASS PERCENTAGE</td>
            <?php foreach ($summary as $s): ?>
                <td><?= $s['percentage'] ?>%</td>
            <?php endforeach; ?>
        </tr>

        <tr>
            <td>7</td>
            <td class="left">COURSE INSTRUCTOR</td>
            <?php foreach ($summary as $s): ?>
                <td><?= $s['faculty'] ?></td>
            <?php endforeach; ?>
        </tr>

    </tbody>
</table>

<br><br>

<!-- ✅ SIGNATURE -->
<table class="no-border">
    <tr>
        <td>Class Incharge</td>
        <td>HOD</td>
        <td>Principal</td>
    </tr>
</table>

</body>
</html>