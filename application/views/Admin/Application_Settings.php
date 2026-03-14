<style>
    /* ================= SWITCH STYLE ================= */

    .switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 22px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #ccc;
        transition: .3s;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 2px;
        bottom: 2px;
        background-color: #fff;
        transition: .3s;
    }/* Selected tag background */
.select2-container--default 
.select2-selection--multiple 
.select2-selection__choice {
    background-color: #007bff !important;   /* Blue */
    border: 1px solid #007bff !important;
    color: #ffffff !important;
    font-weight: 500;
}

/* Remove (X) icon color */
.select2-container--default 
.select2-selection--multiple 
.select2-selection__choice__remove {
    color: #ffffff !important;
    margin-right: 5px;
}

/* Remove hover effect */
.select2-container--default 
.select2-selection--multiple 
.select2-selection__choice__remove:hover {
    color: #ffdddd !important;
}

/* Selection box border */
.select2-container--default 
.select2-selection--multiple {
    border: 1px solid #007bff !important;
    min-height: 38px;
}

    input:checked+.slider {
        background-color: #28a745;
    }

    input:checked+.slider:before {
        transform: translateX(22px);
    }

    .slider.round {
        border-radius: 30px;
    }

    .slider.round:before {
        border-radius: 50%;
    }

    /* ================= TABLE LAYOUT ================= */

    .rights-table {
        table-layout: fixed;
        width: 100%;
    }

    .rights-table th,
    .rights-table td {
        padding: 14px 20px;
        vertical-align: middle;
    }

    .select2-container--default .select2-selection--multiple {
        min-height: 38px;
    }

    /* Column Widths */

    .rights-table th:nth-child(1),
    .rights-table td:nth-child(1) {
        width: 70px;
        text-align: center;
    }

    .rights-table th:nth-child(2),
    .rights-table td:nth-child(2) {
        width: auto;
    }

    .rights-table th:nth-child(3),
    .rights-table td:nth-child(3) {
        width: 420px;
        text-align: right;
    }

    /* ================= SETTINGS ALIGNMENT ================= */

    .setting-wrapper select,
    .setting-wrapper input,
    .setting-wrapper textarea {
        width: 100%;
    }

    .setting-wrapper .switch {
        display: flex;
        justify-content: flex-end;
    }

    .date-flex {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

    #SMS_Template {
        height: 60px;
        resize: vertical;
    }
</style>


<div class="main-container">
    <div class="pd-ltr-20">
        <input type="hidden" id="Page_Name" value="Application_Settings">
        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0 text-white">User Rights - Application Settings</h6>
            </div>

            <div class="table-responsive p-3">
                <table class="table table-bordered rights-table">
                    <thead class="bg-light">
                        <tr>
                            <th style="width:60px">S.No</th>
                            <th>Description</th>
                            <th style="width:500px; text-align:left;">
                                Settings
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        <!-- 1. Attendance Entry -->
                        <tr>
                            <td>1</td>
                            <td><strong>Student Attendance Entry</strong></td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox"
                                        id="Attendance_Entry"
                                        <?= (isset($Student_Attendance_Entry) && $Student_Attendance_Entry == 1) ? 'checked' : '' ?>>
                                    <span class="slider round"></span>
                                </label>
                            </td>
                        </tr>

                        <?php
                        $fromDate = '';
                        $toDate   = '';

                        if (!empty($Attendance_Date_Range) && strpos($Attendance_Date_Range, 'to') !== false) {

                            $parts = preg_split('/\s+to\s+/', $Attendance_Date_Range);

                            $fromDate = isset($parts[0]) ? trim($parts[0]) : '';
                            $toDate   = isset($parts[1]) ? trim($parts[1]) : '';
                        }
                        ?>

                        <tr>
                            <td></td>
                            <td>Attendance Date Range</td>
                            <td>
                                <div style="display:flex; gap:10px; justify-content:flex-end;">
                                    <input type="date"
                                        id="From_Date"
                                        value="<?= htmlspecialchars($fromDate) ?>"
                                        class="form-control form-control-sm">

                                    <input type="date"
                                        id="To_Date"
                                        value="<?= htmlspecialchars($toDate) ?>"
                                        class="form-control form-control-sm">
                                </div>
                            </td>
                        </tr>

                        <!-- Weekly Working Day -->
                        <tr>
                            <td></td>
                            <td>Weekly Working Days</td>
                            <td>
                                <select id="Working_Days"
                                    class="form-control form-control-sm rights-select"
                                    data-column="Weekly_Working_Days">

                                    <option value="5" <?= ($Weekly_Working_Days == 5) ? 'selected' : '' ?>>5 Days</option>
                                    <option value="6" <?= ($Weekly_Working_Days == 6) ? 'selected' : '' ?>>6 Days</option>

                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td></td>
                            <td>Attendance Hours Per Day</td>
                            <td>
                                <select id="Attendance_Hours"
                                    class="form-control form-control-sm rights-select"
                                    data-column="Attendance_Hours_Per_Day">

                                    <option value="5" <?= ($Attendance_Hours_Per_Day == 5) ? 'selected' : '' ?>>5 Hours</option>
                                    <option value="6" <?= ($Attendance_Hours_Per_Day == 6) ? 'selected' : '' ?>>6 Hours</option>
                                    <option value="7" <?= ($Attendance_Hours_Per_Day == 7) ? 'selected' : '' ?>>7 Hours</option>

                                </select>
                            </td>
                        </tr>

                        <tr>
                            <td></td>
                            <td>Disable Batch For Attendance Entry</td>
                            <td>
                          <select id="Disabled_Batches"
        name="Disabled_Batches[]"
        class="form-control"
        multiple>

<?php foreach ($All_Batches as $batch):

    $value = $batch->Course_Type . ' - ' . $batch->Batch;
    $selected = in_array($value, $Disabled_Batches) ? 'selected' : '';
?>

    <option value="<?= $value ?>" <?= $selected ?>>
        <?= $value ?>
    </option>

<?php endforeach; ?>

</select>
                            </td>
                        </tr>

                        <tr>
                            <td></td>
                            <td>Attendance Entered By</td>
                            <td>
                                <select id="Entered_By"
                                    class="form-control form-control-sm rights-select"
                                    data-column="Attendance_Entered_By">

                                    <option value="Class Incharge"
                                        <?= ($Attendance_Entered_By == 'Class Incharge') ? 'selected' : '' ?>>
                                        Class Incharge
                                    </option>

                                    <option value="Course Instructor"
                                        <?= ($Attendance_Entered_By == 'Course Instructor') ? 'selected' : '' ?>>
                                        Course Instructor
                                    </option>

                                </select>
                            </td>
                        </tr>
                        <!-- 2. Student Feedback -->
                        <tr>
                            <td>2</td>
                            <td><strong>Student Feedback Entry</strong></td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox"
                                        class="rights-toggle"
                                        data-key="Student_Feedback_Entry"
                                        <?= (!empty($Student_Feedback_Entry) && $Student_Feedback_Entry == 1) ? 'checked' : '' ?>>
                                    <span class="slider round"></span>
                                </label>
                            </td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td><strong>Student Fees Balance View (Student Login)</strong></td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox"
                                        class="rights-toggle"
                                        data-key="Student_Fees_Balance_View"
                                        <?= (!empty($Student_Fees_Balance_View) && $Student_Fees_Balance_View == 1) ? 'checked' : '' ?>>
                                    <span class="slider round"></span>
                                </label>
                            </td>
                        </tr>

                        <tr>
                            <td>4</td>
                            <td><strong>Student Attendance View</strong></td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox"
                                        class="rights-toggle"
                                        data-key="Student_Attendance_View"
                                        <?= (!empty($Student_Attendance_View) && $Student_Attendance_View == 1) ? 'checked' : '' ?>>
                                    <span class="slider round"></span>
                                </label>
                            </td>
                        </tr>

                        <!-- SMS Template -->
                        <tr>
                            <td>5</td>
                            <td>SMS Template Format</td>
                            <td>
                                <textarea id="SMS_Template"
                                    class="form-control form-control-sm rights-input"
                                    data-key="SMS_Template_Format"
                                    rows="2"><?= isset($SMS_Template_Format) ? $SMS_Template_Format : '' ?></textarea>
                            </td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td>Template ID</td>
                            <td>
                                <input type="text"
                                    id="Template_ID"
                                    class="form-control form-control-sm rights-input"
                                    data-key="Template_ID"
                                    value="<?= isset($Template_ID) ? $Template_ID : '' ?>"
                                    placeholder="Enter SMS Template ID">
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

        </div>
    </div>
    <script src="<?= base_url('assets/Script/Admin_Users.js?v=' . filemtime(FCPATH . 'assets/Script/Admin_Users.js')) ?>"></script>

</div>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {

        $("#Disabled_Batches").select2({
            placeholder: "Select Batches",
            allowClear: true,
            width: "100%",
            closeOnSelect: false // Important for tick style
        });

    });
</script>