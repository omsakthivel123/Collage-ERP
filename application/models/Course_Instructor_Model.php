<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class Course_Instructor_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

      public function getAttendanceEntry($Ccode, $Lcode)
    {
        return $this->db
            ->select('Student_Attendance_Entry')
            ->where('Ccode', $Ccode)
            ->where('Lcode', $Lcode)
            ->get('User_Rights_Settings')
            ->row();
    }

      public function getAttendanceDateRange($Ccode, $Lcode)
    {
        return $this->db
            ->select('Attendance_Date_Range')
            ->where('Ccode', $Ccode)
            ->where('Lcode', $Lcode)
            ->get('User_Rights_Settings')
            ->row();
    }
    public function Get_CourseType($CompanyCode, $LocationCode, $Faculty_ID, $Department)
    {
        $sql = "SELECT DISTINCT Course_Type
            FROM TimeTable_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Faculty_ID = '$Faculty_ID'
            AND Department = '$Department'
            AND Status = 'Active'";

        return $this->db->query($sql)->result();
    }

    public function Get_Batch($CompanyCode, $LocationCode, $Faculty_ID, $Department, $Course_Type)
    {
        $sql = "SELECT DISTINCT Batch
            FROM TimeTable_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Faculty_ID = '$Faculty_ID'
            AND Department = '$Department'
            AND Course_Type = '$Course_Type'
            AND Status = 'Active'";

        return $this->db->query($sql)->result();
    }

    public function Get_Course($CompanyCode, $LocationCode, $Faculty_ID, $Department, $Course_Type, $Batch)
    {
        $sql = "SELECT DISTINCT Course, Course_Code
            FROM TimeTable_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Faculty_ID = '$Faculty_ID'
            AND Department = '$Department'
            AND Course_Type = '$Course_Type'
            AND Batch = '$Batch'
            AND Status = 'Active'";

        return $this->db->query($sql)->result();
    }

    public function Get_Section($CompanyCode, $LocationCode, $Faculty_ID, $Department, $Course_Type, $Batch, $Course)
    {
        $sql = "SELECT DISTINCT Section
            FROM TimeTable_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Faculty_ID = '$Faculty_ID'
            AND Department = '$Department'
            AND Course_Type = '$Course_Type'
            AND Batch = '$Batch'
            AND Course = '$Course'
            AND Status = 'Active'";

        return $this->db->query($sql)->result();
    }

    public function Get_Semester($CompanyCode, $LocationCode, $Faculty_ID, $Department, $Course_Type, $Batch, $Course, $Section)
    {
        $sql = "SELECT DISTINCT Semester
            FROM TimeTable_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Faculty_ID = '$Faculty_ID'
            AND Department = '$Department'
            AND Course_Type = '$Course_Type'
            AND Batch = '$Batch'
            AND Course = '$Course'
            AND Section = '$Section'
            AND Status = 'Active'";

        return $this->db->query($sql)->result();
    }

    public function Get_DayOrder($CompanyCode, $LocationCode, $Faculty_ID, $Department, $Course_Type, $Batch, $Course, $Section, $Semester)
    {
        $sql = "SELECT DISTINCT Day
            FROM TimeTable_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Faculty_ID = '$Faculty_ID'
            AND Department = '$Department'
            AND Course_Type = '$Course_Type'
            AND Batch = '$Batch'
            AND Course = '$Course'
            AND Section = '$Section'
            AND Semester = '$Semester'
            AND Status = 'Active'";

        return $this->db->query($sql)->result();
    }

    // public function Get_Assigned_Hours($CompanyCode, $LocationCode, $Faculty_ID, $Department, $Course_Type, $Batch, $Course, $Section, $Semester, $Day)
    // {
    //     $sql = "SELECT Hour1, Hour2, Hour3, Hour4, Hour5, Hour6
    //         FROM TimeTable_Mst
    //         WHERE Ccode = '$CompanyCode'
    //         AND Lcode = '$LocationCode'
    //         AND Faculty_ID = '$Faculty_ID'
    //         AND Department = '$Department'
    //         AND Course_Type = '$Course_Type'
    //         AND Batch = '$Batch'
    //         AND Course = '$Course'
    //         AND Section = '$Section'
    //         AND Semester = '$Semester'
    //         AND Day = '$Day'
    //         AND Status = 'Active'";

    //         // echo "<pre>";print_r($sql);exit;

    //     $row = $this->db->query($sql)->row();

    //     $Hours = [];

    //     if ($row) {
    //         if (!empty($row->Hour1))
    //             $Hours[] = 1;
    //         if (!empty($row->Hour2))
    //             $Hours[] = 2;
    //         if (!empty($row->Hour3))
    //             $Hours[] = 3;
    //         if (!empty($row->Hour4))
    //             $Hours[] = 4;
    //         if (!empty($row->Hour5))
    //             $Hours[] = 5;
    //         if (!empty($row->Hour6))
    //             $Hours[] = 6;
    //     }

    //     return $Hours;
    // }
public function Get_Assigned_Hours(
    $CompanyCode,
    $LocationCode,
    $Faculty_ID,
    $Department,
    $Course_Type,
    $Batch,
    $Course,
    $Section,
    $Semester,
    $Day
) {

    $sql = "SELECT Hour1, Hour2, Hour3, Hour4, Hour5, Hour6
            FROM TimeTable_Mst
            WHERE Ccode = ?
            AND Lcode = ?
            AND Faculty_ID = ?
            AND Department = ?
            AND Course_Type = ?
            AND Batch = ?
            AND Course = ?
            AND Section = ?
            AND Semester = ?
            AND Day = ?
            AND Status = 'Active'";

    $query = $this->db->query($sql, [
        $CompanyCode,
        $LocationCode,
        $Faculty_ID,
        $Department,
        $Course_Type,
        $Batch,
        $Course,
        $Section,
        $Semester,
        $Day
    ]);

    $results = $query->result();

    $Hours = [];

    foreach ($results as $row) {

        if (!empty($row->Hour1)) $Hours[] = 1;
        if (!empty($row->Hour2)) $Hours[] = 2;
        if (!empty($row->Hour3)) $Hours[] = 3;
        if (!empty($row->Hour4)) $Hours[] = 4;
        if (!empty($row->Hour5)) $Hours[] = 5;
        if (!empty($row->Hour6)) $Hours[] = 6;
    }

    // Remove duplicates (important)
    $Hours = array_unique($Hours);

    // Sort ascending
    sort($Hours);

    return $Hours;
}
    
  public function Student_Attendance_Data(
        $CompanyCode,
        $LocationCode,
        $User_ID,
        $Department,
        $Course_Type,
        $Batch,
        $Course,
        $Section,
        $Attendance_Date,
        $Login_User_Name
    ) {

        /* =====================================================
       ✅ STEP 0 → GET HOURS PER DAY FROM USER RIGHTS
    ===================================================== */

        $hoursConfig = $this->db
            ->select('Attendance_Hours_Per_Day')
            ->where('Ccode', $CompanyCode)
            ->where('Lcode', $LocationCode)
            ->get('User_Rights_Settings')
            ->row();

        $Max_Hours = (!empty($hoursConfig) && $hoursConfig->Attendance_Hours_Per_Day > 0)
            ? (int)$hoursConfig->Attendance_Hours_Per_Day
            : 6;   // default if not set

        /* =====================================================
           ✅ STEP 1 → DATE INITIALIZATION
        ===================================================== */

        $day       = (int)date('d', strtotime($Attendance_Date));
        $monthNum  = (int)date('m', strtotime($Attendance_Date));
        $month     = date('F', strtotime($Attendance_Date));
        $year      = (int)date('Y', strtotime($Attendance_Date));

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $monthNum, $year);

        /* ✅ CRITICAL FIX → ALWAYS 2-DIGIT MONTH */
        $monthFormatted = str_pad($monthNum, 2, '0', STR_PAD_LEFT);

        /* =====================================================
           ✅ STEP 2 → HOLIDAY CHECK (SELECTED DATE)
        ===================================================== */

        $Holiday_Row = $this->db
            ->where('Ccode', $CompanyCode)
            ->where('Lcode', $LocationCode)
            ->where('Date', $Attendance_Date)
            ->get('Holiday_Mst')
            ->row();

        if (!$Holiday_Row) {
            return [
                'error'   => true,
                'message' => 'Working day not assigned'
            ];
        }

        $IsHoliday = ($Holiday_Row->Status == 'Holiday');

        /* =====================================================
           ✅ STEP 3 → CURRENT SEMESTER
        ===================================================== */

        $Batch_Row = $this->db->select('Current_Semester')
            ->where('Ccode', $CompanyCode)
            ->where('Lcode', $LocationCode)
            ->where('Batch', $Batch)
            ->where('Course_Type', $Course_Type)
            ->get('Batch_Mst')
            ->row();

        if (!$Batch_Row) return [];

        $Current_Semester = $Batch_Row->Current_Semester;

        /* =====================================================
           ✅ STEP 4 → FETCH STUDENTS
        ===================================================== */

        $Student_Datas = $this->db->query("
            SELECT *
            FROM Student_Mst
            WHERE Ccode = ?
            AND Lcode = ?
            AND Department = ?
            AND Course_Type = ?
            AND Batch = ?
            AND Course = ?
            AND Section = ?
            AND Admission_Status = 'Confirm'
            AND IsActive = 'Yes'
        ", [
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Section
        ])->result();

        if (empty($Student_Datas)) return [];

        /* =====================================================
           ✅ STEP 5 → FETCH MONTH HOLIDAY MAP (FIXED)
        ===================================================== */

        $Holiday_List = $this->db
            ->where('Ccode', $CompanyCode)
            ->where('Lcode', $LocationCode)
            ->like('Date', "$year-$monthFormatted", 'after')
            ->get('Holiday_Mst')
            ->result();

        $Holiday_Map = [];

        foreach ($Holiday_List as $row) {
            $Holiday_Map[(int)date('j', strtotime($row->Date))] = $row->Status;
        }

        /* =====================================================
           ✅ STEP 6 → BUILD MONTH CALENDAR
        ===================================================== */

        $D_columns = [];
        $Working_Days = 0;
        $Weekdays = 0;

        for ($i = 1; $i <= $daysInMonth; $i++) {

            $loopDate = "$year-$monthFormatted-" . str_pad($i, 2, '0', STR_PAD_LEFT);
            $weekDay  = date('N', strtotime($loopDate));

            if (isset($Holiday_Map[$i])) {

                if ($Holiday_Map[$i] == 'Holiday') {
                    $D_columns['D' . $i] = 'H';
                    continue;
                }

                if (in_array($Holiday_Map[$i], ['Working', 'Working Day'])) {
                    $D_columns['D' . $i] = '';
                    $Working_Days++;
                    continue;
                }
            }

            if ($weekDay >= 6) {
                $D_columns['D' . $i] = 'H';
                $Weekdays++;
            } else {
                $D_columns['D' . $i] = '';
                $Working_Days++;
            }
        }

        /* =====================================================
           ✅ STEP 7 → LOOP STUDENTS
        ===================================================== */

        foreach ($Student_Datas as $Student_Data) {

            /* =====================================================
               ✅ HOURS ATTENDANCE
            ===================================================== */

            $Hours_Row = $this->db->where([
                'Ccode'      => $CompanyCode,
                'Lcode'      => $LocationCode,
                'Student_ID' => $Student_Data->Student_ID,
                'Date'       => $Attendance_Date,
                'Semester'   => $Current_Semester
            ])->get('Hours_Attendance_Mst')->row();

            if (!$Hours_Row) {

                $Insert_Hours = [

                    'Ccode'        => $CompanyCode,
                    'Lcode'        => $LocationCode,
                    'Date'         => $Attendance_Date,

                    'Department'   => $Department,
                    'Course_Type'  => $Course_Type,
                    'Batch'        => $Batch,
                    'Course'       => $Course,
                    'Section'      => $Section,
                    'Semester'     => $Current_Semester,

                    'Student_ID'   => $Student_Data->Student_ID,
                    'Admission_No' => $Student_Data->Admission_No,
                    'Roll_No'      => $Student_Data->Roll_No,
                    'Exam_Reg_No'  => $Student_Data->University_Reg_No,
                    'Student_Name' => $Student_Data->FirstName . " " . $Student_Data->Last_Name,

                    'CreatedBy'    => $Login_User_Name,
                    'CreatedTime'  => date('Y-m-d H:i:s')
                ];

                for ($h = 1; $h <= $Max_Hours; $h++) {
                    $Insert_Hours['H' . $h] = $IsHoliday ? 'H' : '';
                }

                /* Clear remaining unused hours */
                for ($h = $Max_Hours + 1; $h <= 6; $h++) {
                    $Insert_Hours['H' . $h] = NULL;
                }

                if ($IsHoliday) {
                    $Insert_Hours['Attendance_Status'] = 'Holiday';
                    $Insert_Hours['Attendance_Point']  = 0;
                }

                $this->db->insert('Hours_Attendance_Mst', $Insert_Hours);
            }

            /* =====================================================
               ✅ MONTHLY ATTENDANCE
            ===================================================== */

            $existingMonth = $this->db->where([

                'Ccode'      => $CompanyCode,
                'Lcode'      => $LocationCode,

                'Department' => $Department,
                'Course_Type' => $Course_Type,
                'Batch'      => $Batch,
                'Course'     => $Course,
                'Section'    => $Section,
                'Semester'   => $Current_Semester,

                'Student_ID' => $Student_Data->Student_ID,
                'Month'      => $month,
                'Year'       => $year

            ])->get('Month_Attendance_Mst')->row();

            if (!$existingMonth) {

                /* ✅ FIRST TIME MONTH CREATE */

                $Monthly_Row = [

                    'Ccode'        => $CompanyCode,
                    'Lcode'        => $LocationCode,

                    'Department'   => $Department,
                    'Course_Type'  => $Course_Type,
                    'Batch'        => $Batch,
                    'Course'       => $Course,
                    'Section'      => $Section,
                    'Semester'     => $Current_Semester,

                    'Student_ID'   => $Student_Data->Student_ID,
                    'Admission_No' => $Student_Data->Admission_No,
                    'Roll_No'      => $Student_Data->Roll_No,
                    'Exam_Reg_No'  => $Student_Data->University_Reg_No,
                    'Student_Name' => $Student_Data->FirstName . " " . $Student_Data->Last_Name,

                    'Month'        => $month,
                    'Year'         => $year,

                    'Working_Days' => $Working_Days,
                    'Weekdays'     => $Weekdays,

                    'CreatedBy'    => $Login_User_Name,
                    'CreatedTime'  => date('Y-m-d H:i:s')
                ];

                $Monthly_Row = array_merge($Monthly_Row, $D_columns);

                $this->db->insert('Month_Attendance_Mst', $Monthly_Row);
            } else {

                /* ✅ CALENDAR RECONCILIATION */

                $Update_Data = [];

                for ($i = 1; $i <= $daysInMonth; $i++) {

                    $col = 'D' . $i;
                    $oldValue = $existingMonth->$col;
                    $newValue = $D_columns[$col];

                    if ($newValue == 'H') {

                        if ($oldValue != 'H' && empty($oldValue)) {
                            $Update_Data[$col] = 'H';
                        }
                    } else {

                        if ($oldValue == 'H') {
                            $Update_Data[$col] = '';
                        }
                    }
                }

                $Update_Data['Working_Days'] = $Working_Days;
                $Update_Data['Weekdays']     = $Weekdays;

                $Update_Data['Roll_No']      = $Student_Data->Roll_No;
                $Update_Data['Admission_No'] = $Student_Data->Admission_No;
                $Update_Data['Exam_Reg_No']  = $Student_Data->University_Reg_No;
                $Update_Data['Student_Name'] = $Student_Data->FirstName . " " . $Student_Data->Last_Name;

                $Update_Data['UpdatedBy']    = $Login_User_Name;
                $Update_Data['UpdatedTime']  = date('Y-m-d H:i:s');

                if (!empty($Update_Data)) {

                    $this->db->where([
                        'Student_ID' => $Student_Data->Student_ID,
                        'Month'      => $month,
                        'Year'       => $year,
                        'Semester'   => $Current_Semester
                    ])->update('Month_Attendance_Mst', $Update_Data);
                }
            }
        }
        /* =====================================================
       ✅ ENSURE BOTH MONTH & HOURS EXIST FOR EVERY STUDENT
    ===================================================== */

        foreach ($Student_Datas as $stu) {

            /* ================= CHECK MONTH ================= */

            $monthRow = $this->db->where([
                'Ccode'      => $CompanyCode,
                'Lcode'      => $LocationCode,
                'Department' => $Department,
                'Course_Type' => $Course_Type,
                'Batch'      => $Batch,
                'Course'     => $Course,
                'Section'    => $Section,
                'Semester'   => $Current_Semester,
                'Student_ID' => $stu->Student_ID,
                'Month'      => $month,
                'Year'       => $year
            ])->get('Month_Attendance_Mst')->row();

            if (!$monthRow) {

                $Monthly_Row = [
                    'Ccode'        => $CompanyCode,
                    'Lcode'        => $LocationCode,
                    'Department'   => $Department,
                    'Course_Type'  => $Course_Type,
                    'Batch'        => $Batch,
                    'Course'       => $Course,
                    'Section'      => $Section,
                    'Semester'     => $Current_Semester,
                    'Student_ID'   => $stu->Student_ID,
                    'Admission_No' => $stu->Admission_No,
                    'Roll_No'      => $stu->Roll_No,
                    'Exam_Reg_No'  => $stu->University_Reg_No,
                    'Student_Name' => $stu->FirstName . " " . $stu->Last_Name,
                    'Month'        => $month,
                    'Year'         => $year,
                    'Working_Days' => $Working_Days,
                    'Weekdays'     => $Weekdays,
                    'CreatedBy'    => $Login_User_Name,
                    'CreatedTime'  => date('Y-m-d H:i:s')
                ];

                $Monthly_Row = array_merge($Monthly_Row, $D_columns);

                $this->db->insert('Month_Attendance_Mst', $Monthly_Row);
            }

            /* ================= CHECK HOURS ================= */

            $hoursRow = $this->db->where([
                'Ccode'      => $CompanyCode,
                'Lcode'      => $LocationCode,
                'Date'       => $Attendance_Date,
                'Semester'   => $Current_Semester,
                'Student_ID' => $stu->Student_ID
            ])->get('Hours_Attendance_Mst')->row();

            if (!$hoursRow) {

                $Insert_Hours = [
                    'Ccode'        => $CompanyCode,
                    'Lcode'        => $LocationCode,
                    'Date'         => $Attendance_Date,
                    'Department'   => $Department,
                    'Course_Type'  => $Course_Type,
                    'Batch'        => $Batch,
                    'Course'       => $Course,
                    'Section'      => $Section,
                    'Semester'     => $Current_Semester,
                    'Student_ID'   => $stu->Student_ID,
                    'Admission_No' => $stu->Admission_No,
                    'Roll_No'      => $stu->Roll_No,
                    'Exam_Reg_No'  => $stu->University_Reg_No,
                    'Student_Name' => $stu->FirstName . " " . $stu->Last_Name,
                    'CreatedBy'    => $Login_User_Name,
                    'CreatedTime'  => date('Y-m-d H:i:s')
                ];

                for ($h = 1; $h <= $Max_Hours; $h++) {
                    $Insert_Hours['H' . $h] = $IsHoliday ? 'H' : '';
                }

                for ($h = $Max_Hours + 1; $h <= 6; $h++) {
                    $Insert_Hours['H' . $h] = NULL;
                }

                if ($IsHoliday) {
                    $Insert_Hours['Attendance_Status'] = 'Holiday';
                    $Insert_Hours['Attendance_Point']  = 0;
                }

                $this->db->insert('Hours_Attendance_Mst', $Insert_Hours);
            }
        }

        $AttendanceData = $this->db->where([
            'Ccode'      => $CompanyCode,
            'Lcode'      => $LocationCode,
            'Department' => $Department,
            'Course_Type' => $Course_Type,
            'Batch'      => $Batch,
            'Course'     => $Course,
            'Section'    => $Section,
            'Semester'   => $Current_Semester,
            'Date'       => $Attendance_Date
        ])->get('Hours_Attendance_Mst')->result();

        return [
            'status' => true,
            'Max_Hours' => $Max_Hours,
            'Student_Attendance_Data' => $AttendanceData
        ];
    }


public function Update_Student_Attendance(
    $CompanyCode,
            $LocationCode,
            $User_ID,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Section,
            $Attendance_Date,
            $Login_User_Name
) {

    $Student_Attendance_Data = $this->input->post('attendanceData');

    if (empty($Student_Attendance_Data)) {
        return ['success' => false, 'message' => 'No attendance data received.'];
    }

    /* ===== GET CURRENT SEMESTER ===== */

    $Batch_Row = $this->db->select('Current_Semester')
        ->where('Ccode', $CompanyCode)
        ->where('Lcode', $LocationCode)
        ->where('Batch', $Batch)
        ->where('Course_Type', $Course_Type)
        ->get('Batch_Mst')
        ->row();

    if (!$Batch_Row) {
        return ['success' => false, 'message' => 'Semester not found.'];
    }

    $Current_Semester = $Batch_Row->Current_Semester;

    /* ===== GET WEEKLY WORKING DAYS ===== */

    $workingConfig = $this->db
        ->select('Weekly_Working_Days')
        ->where('Ccode', $CompanyCode)
        ->where('Lcode', $LocationCode)
        ->get('User_Rights_Settings')
        ->row();

    $Weekly_Working_Days = (!empty($workingConfig->Weekly_Working_Days))
        ? (int)$workingConfig->Weekly_Working_Days
        : 6;

    foreach ($Student_Attendance_Data as $row) {

        $presentHours = 0;
        $absentHours  = 0;
        $lateHours    = 0;
        $odHours      = 0;
        $totalHours   = 0;

        $Update_Data = [];

        /* ===== CLEAR ALL HOURS ===== */
     $Update_Data = [];

/* ===== UPDATE ONLY SENT HOURS (DO NOT CLEAR OTHERS) ===== */
foreach ($row['hours'] as $key => $value) {

    if ($value !== '' && $value !== null) {

        $Update_Data[$key] = $value;

        if ($value === 'P') {
            $presentHours++;
        } elseif ($value === 'A') {
            $absentHours++;
        } elseif ($value === 'LA') {
            $lateHours++;
        } elseif ($value === 'OD') {
            $odHours++;
            $presentHours++;
        }

        $totalHours++;
    }
}
        /* ===== DAILY STATUS ===== */

        $Attendance_Status =
            ($totalHours > 0 && $presentHours >= ($totalHours / 2))
            ? 'P' : 'A';

        $Day_Percentage = ($totalHours > 0)
            ? round(($presentHours / $totalHours) * 100, 2)
            : 0;

        $Update_Data['Day_Hour']          = $totalHours;
        $Update_Data['Attendance_Point']  = $presentHours;
        $Update_Data['Attendance_Status'] = $Attendance_Status;
        $Update_Data['Day_Percentage']    = $Day_Percentage;
        $Update_Data['UpdatedBy']         = $Login_User_Name;
        $Update_Data['UpdatedTime']       = date('Y-m-d H:i:s');

        /* ===== UPDATE HOURS TABLE ===== */

        $this->db->where([
            'Ccode'      => $CompanyCode,
            'Lcode'      => $LocationCode,
            'Roll_No'    => $row['Roll_No'],
            'Department' => $Department,
            'Course_Type'=> $Course_Type,
            'Batch'      => $Batch,
            'Course'     => $Course,
            'Section'    => $Section,
            'Semester'   => $Current_Semester,
            'Date'       => $Attendance_Date
        ])->update('Hours_Attendance_Mst', $Update_Data);

        /* ===== MONTHLY UPDATE ===== */

        $Month = date('F', strtotime($Attendance_Date));
        $Year  = date('Y', strtotime($Attendance_Date));
        $Day   = intval(date('d', strtotime($Attendance_Date)));
        $dayColumn = 'D' . $Day;

        $monthlyRecord = $this->db->where([
            'Ccode'      => $CompanyCode,
            'Lcode'      => $LocationCode,
            'Roll_No'    => $row['Roll_No'],
            'Department' => $Department,
            'Course_Type'=> $Course_Type,
            'Batch'      => $Batch,
            'Course'     => $Course,
            'Section'    => $Section,
            'Semester'   => $Current_Semester,
            'Month'      => $Month,
            'Year'       => $Year
        ])->get('Month_Attendance_Mst')->row_array();

        if ($monthlyRecord) {

            $monthlyRecord[$dayColumn] = $Attendance_Status;

            /* ===== CALCULATE FULL MONTH SUMMARY ===== */

            $monthNumber = date('m', strtotime($Attendance_Date));
            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $monthNumber, $Year);

            $totalPresent = 0;
            $totalAbsent  = 0;
            $totalLate    = 0;
            $totalOD      = 0;
            $totalHoliday = 0;

            for ($i = 1; $i <= $daysInMonth; $i++) {

                $col = 'D'.$i;

                if (!empty($monthlyRecord[$col])) {

                    if ($monthlyRecord[$col] === 'H') $totalHoliday++;
                    if ($monthlyRecord[$col] === 'P') $totalPresent++;
                    if ($monthlyRecord[$col] === 'A') $totalAbsent++;
                    if ($monthlyRecord[$col] === 'LA') $totalLate++;
                    if ($monthlyRecord[$col] === 'OD') $totalOD++;
                }
            }

            $Working_Days = $daysInMonth - $totalHoliday;

            $Percentage_Present = ($Working_Days > 0)
                ? round(($totalPresent / $Working_Days) * 100, 2)
                : 0;

            $MonthlyData = [
                $dayColumn           => $Attendance_Status,
                'Total_Present'      => $totalPresent,
                'Total_Absent'       => $totalAbsent,
                'Total_Late'         => $totalLate,
                'Total_OD'           => $totalOD,
                'Working_Days'       => $Working_Days,
                'Weekdays'           => $Weekly_Working_Days,
                'Percentage_Present' => $Percentage_Present,
                'UpdatedBy'          => $Login_User_Name,
                'UpdatedTime'        => date('Y-m-d H:i:s')
            ];

            $this->db->where([
                'Ccode'      => $CompanyCode,
                'Lcode'      => $LocationCode,
                'Roll_No'    => $row['Roll_No'],
                'Department' => $Department,
                'Course_Type'=> $Course_Type,
                'Batch'      => $Batch,
                'Course'     => $Course,
                'Section'    => $Section,
                'Semester'   => $Current_Semester,
                'Month'      => $Month,
                'Year'       => $Year
            ])->update('Month_Attendance_Mst', $MonthlyData);
        }
    }

    return [
        'success' => true,
        'message' => 'Attendance updated successfully.'
    ];
}
}
