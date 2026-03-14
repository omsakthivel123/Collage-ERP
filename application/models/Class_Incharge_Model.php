<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class  Class_Incharge_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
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





//  public function Student_Attendance_Data(
//         $CompanyCode,
//         $LocationCode,
//         $User_ID,
//         $Department,
//         $Course_Type,
//         $Batch,
//         $Course,
//         $Section,
//         $Attendance_Date,
//         $Login_User_Name
//     ) {

//         /* =====================================================
//        ✅ STEP 1 → DATE INITIALIZATION
//     ===================================================== */

//         $day       = (int)date('d', strtotime($Attendance_Date));
//         $monthNum  = (int)date('m', strtotime($Attendance_Date));
//         $month     = date('F', strtotime($Attendance_Date));
//         $year      = (int)date('Y', strtotime($Attendance_Date));

//         $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $monthNum, $year);

//         /* ✅ CRITICAL FIX → ALWAYS 2-DIGIT MONTH */
//         $monthFormatted = str_pad($monthNum, 2, '0', STR_PAD_LEFT);

//         /* =====================================================
//        ✅ STEP 2 → HOLIDAY CHECK (SELECTED DATE)
//     ===================================================== */

//         $Holiday_Row = $this->db
//             ->where('Ccode', $CompanyCode)
//             ->where('Lcode', $LocationCode)
//             ->where('Date', $Attendance_Date)
//             ->get('Holiday_Mst')
//             ->row();

//         if (!$Holiday_Row) {
//             return [
//                 'error'   => true,
//                 'message' => 'Working day not assigned'
//             ];
//         }

//         $IsHoliday = ($Holiday_Row->Status == 'Holiday');

//         /* =====================================================
//        ✅ STEP 3 → CURRENT SEMESTER
//     ===================================================== */

//         $Batch_Row = $this->db->select('Current_Semester')
//             ->where('Ccode', $CompanyCode)
//             ->where('Lcode', $LocationCode)
//             ->where('Batch', $Batch)
//             ->where('Course_Type', $Course_Type)
//             ->get('Batch_Mst')
//             ->row();

//         if (!$Batch_Row) return [];

//         $Current_Semester = $Batch_Row->Current_Semester;

//         /* =====================================================
//        ✅ STEP 4 → FETCH STUDENTS
//     ===================================================== */

//         $Student_Datas = $this->db->query("
//         SELECT *
//         FROM Student_Mst
//         WHERE Ccode = ?
//         AND Lcode = ?
//         AND Department = ?
//         AND Course_Type = ?
//         AND Batch = ?
//         AND Course = ?
//         AND Section = ?
//         AND Admission_Status = 'Confirm'
//         AND IsActive = 'Yes'
//     ", [
//             $CompanyCode,
//             $LocationCode,
//             $Department,
//             $Course_Type,
//             $Batch,
//             $Course,
//             $Section
//         ])->result();

//         if (empty($Student_Datas)) return [];

//         /* =====================================================
//        ✅ STEP 5 → FETCH MONTH HOLIDAY MAP (FIXED)
//     ===================================================== */

//         $Holiday_List = $this->db
//             ->where('Ccode', $CompanyCode)
//             ->where('Lcode', $LocationCode)
//             ->like('Date', "$year-$monthFormatted", 'after')
//             ->get('Holiday_Mst')
//             ->result();

//         $Holiday_Map = [];

//         foreach ($Holiday_List as $row) {
//             $Holiday_Map[(int)date('j', strtotime($row->Date))] = $row->Status;
//         }

//         /* =====================================================
//        ✅ STEP 6 → BUILD MONTH CALENDAR
//     ===================================================== */

//         $D_columns = [];
//         $Working_Days = 0;
//         $Weekdays = 0;

//         for ($i = 1; $i <= $daysInMonth; $i++) {

//             $loopDate = "$year-$monthFormatted-" . str_pad($i, 2, '0', STR_PAD_LEFT);
//             $weekDay  = date('N', strtotime($loopDate));

//             if (isset($Holiday_Map[$i])) {

//                 if ($Holiday_Map[$i] == 'Holiday') {
//                     $D_columns['D' . $i] = 'H';
//                     continue;
//                 }

//                 if (in_array($Holiday_Map[$i], ['Working', 'Working Day'])) {
//                     $D_columns['D' . $i] = '';
//                     $Working_Days++;
//                     continue;
//                 }
//             }

//             if ($weekDay >= 6) {
//                 $D_columns['D' . $i] = 'H';
//                 $Weekdays++;
//             } else {
//                 $D_columns['D' . $i] = '';
//                 $Working_Days++;
//             }
//         }

//         /* =====================================================
//        ✅ STEP 7 → LOOP STUDENTS
//     ===================================================== */

//         foreach ($Student_Datas as $Student_Data) {

//             /* =====================================================
//            ✅ HOURS ATTENDANCE
//         ===================================================== */

//             $Hours_Row = $this->db->where([
//                 'Ccode'      => $CompanyCode,
//                 'Lcode'      => $LocationCode,
//                 'Student_ID' => $Student_Data->Student_ID,
//                 'Date'       => $Attendance_Date,
//                 'Semester'   => $Current_Semester
//             ])->get('Hours_Attendance_Mst')->row();

//             if (!$Hours_Row) {

//                 $Insert_Hours = [

//                     'Ccode'        => $CompanyCode,
//                     'Lcode'        => $LocationCode,
//                     'Date'         => $Attendance_Date,

//                     'Department'   => $Department,
//                     'Course_Type'  => $Course_Type,
//                     'Batch'        => $Batch,
//                     'Course'       => $Course,
//                     'Section'      => $Section,
//                     'Semester'     => $Current_Semester,

//                     'Student_ID'   => $Student_Data->Student_ID,
//                     'Admission_No' => $Student_Data->Admission_No,
//                     'Roll_No'      => $Student_Data->Roll_No,
//                     'Exam_Reg_No'  => $Student_Data->University_Reg_No,
//                     'Student_Name' => $Student_Data->FirstName . " " . $Student_Data->Last_Name,

//                     'CreatedBy'    => $Login_User_Name,
//                     'CreatedTime'  => date('Y-m-d H:i:s')
//                 ];

//                 for ($h = 1; $h <= 6; $h++) {
//                     $Insert_Hours['H' . $h] = $IsHoliday ? 'H' : '';
//                 }

//                 if ($IsHoliday) {
//                     $Insert_Hours['Attendance_Status'] = 'Holiday';
//                     $Insert_Hours['Attendance_Point']  = 0;
//                 }

//                 $this->db->insert('Hours_Attendance_Mst', $Insert_Hours);
//             }

//             /* =====================================================
//            ✅ MONTHLY ATTENDANCE
//         ===================================================== */

//             $existingMonth = $this->db->where([

//                 'Ccode'      => $CompanyCode,
//                 'Lcode'      => $LocationCode,

//                 'Department' => $Department,
//                 'Course_Type' => $Course_Type,
//                 'Batch'      => $Batch,
//                 'Course'     => $Course,
//                 'Section'    => $Section,
//                 'Semester'   => $Current_Semester,

//                 'Student_ID' => $Student_Data->Student_ID,
//                 'Month'      => $month,
//                 'Year'       => $year

//             ])->get('Month_Attendance_Mst')->row();

//             if (!$existingMonth) {

//                 /* ✅ FIRST TIME MONTH CREATE */

//                 $Monthly_Row = [

//                     'Ccode'        => $CompanyCode,
//                     'Lcode'        => $LocationCode,

//                     'Department'   => $Department,
//                     'Course_Type'  => $Course_Type,
//                     'Batch'        => $Batch,
//                     'Course'       => $Course,
//                     'Section'      => $Section,
//                     'Semester'     => $Current_Semester,

//                     'Student_ID'   => $Student_Data->Student_ID,
//                     'Admission_No' => $Student_Data->Admission_No,
//                     'Roll_No'      => $Student_Data->Roll_No,
//                     'Exam_Reg_No'  => $Student_Data->University_Reg_No,
//                     'Student_Name' => $Student_Data->FirstName . " " . $Student_Data->Last_Name,

//                     'Month'        => $month,
//                     'Year'         => $year,

//                     'Working_Days' => $Working_Days,
//                     'Weekdays'     => $Weekdays,

//                     'CreatedBy'    => $Login_User_Name,
//                     'CreatedTime'  => date('Y-m-d H:i:s')
//                 ];

//                 $Monthly_Row = array_merge($Monthly_Row, $D_columns);

//                 $this->db->insert('Month_Attendance_Mst', $Monthly_Row);
//             } else {

//                 /* ✅ CALENDAR RECONCILIATION */

//                 $Update_Data = [];

//                 for ($i = 1; $i <= $daysInMonth; $i++) {

//                     $col = 'D' . $i;
//                     $oldValue = $existingMonth->$col;
//                     $newValue = $D_columns[$col];

//                     if ($newValue == 'H') {

//                         if ($oldValue != 'H' && empty($oldValue)) {
//                             $Update_Data[$col] = 'H';
//                         }
//                     } else {

//                         if ($oldValue == 'H') {
//                             $Update_Data[$col] = '';
//                         }
//                     }
//                 }

//                 $Update_Data['Working_Days'] = $Working_Days;
//                 $Update_Data['Weekdays']     = $Weekdays;

//                 $Update_Data['Roll_No']      = $Student_Data->Roll_No;
//                 $Update_Data['Admission_No'] = $Student_Data->Admission_No;
//                 $Update_Data['Exam_Reg_No']  = $Student_Data->University_Reg_No;
//                 $Update_Data['Student_Name'] = $Student_Data->FirstName . " " . $Student_Data->Last_Name;

//                 $Update_Data['UpdatedBy']    = $Login_User_Name;
//                 $Update_Data['UpdatedTime']  = date('Y-m-d H:i:s');

//                 if (!empty($Update_Data)) {

//                     $this->db->where([
//                         'Student_ID' => $Student_Data->Student_ID,
//                         'Month'      => $month,
//                         'Year'       => $year,
//                         'Semester'   => $Current_Semester
//                     ])->update('Month_Attendance_Mst', $Update_Data);
//                 }
//             }
//         }
//         /* =====================================================
//    ✅ ENSURE BOTH MONTH & HOURS EXIST FOR EVERY STUDENT
// ===================================================== */

//         foreach ($Student_Datas as $stu) {

//             /* ================= CHECK MONTH ================= */

//             $monthRow = $this->db->where([
//                 'Ccode'      => $CompanyCode,
//                 'Lcode'      => $LocationCode,
//                 'Department' => $Department,
//                 'Course_Type' => $Course_Type,
//                 'Batch'      => $Batch,
//                 'Course'     => $Course,
//                 'Section'    => $Section,
//                 'Semester'   => $Current_Semester,
//                 'Student_ID' => $stu->Student_ID,
//                 'Month'      => $month,
//                 'Year'       => $year
//             ])->get('Month_Attendance_Mst')->row();

//             if (!$monthRow) {

//                 $Monthly_Row = [
//                     'Ccode'        => $CompanyCode,
//                     'Lcode'        => $LocationCode,
//                     'Department'   => $Department,
//                     'Course_Type'  => $Course_Type,
//                     'Batch'        => $Batch,
//                     'Course'       => $Course,
//                     'Section'      => $Section,
//                     'Semester'     => $Current_Semester,
//                     'Student_ID'   => $stu->Student_ID,
//                     'Admission_No' => $stu->Admission_No,
//                     'Roll_No'      => $stu->Roll_No,
//                     'Exam_Reg_No'  => $stu->University_Reg_No,
//                     'Student_Name' => $stu->FirstName . " " . $stu->Last_Name,
//                     'Month'        => $month,
//                     'Year'         => $year,
//                     'Working_Days' => $Working_Days,
//                     'Weekdays'     => $Weekdays,
//                     'CreatedBy'    => $Login_User_Name,
//                     'CreatedTime'  => date('Y-m-d H:i:s')
//                 ];

//                 $Monthly_Row = array_merge($Monthly_Row, $D_columns);

//                 $this->db->insert('Month_Attendance_Mst', $Monthly_Row);
//             }

//             /* ================= CHECK HOURS ================= */

//             $hoursRow = $this->db->where([
//                 'Ccode'      => $CompanyCode,
//                 'Lcode'      => $LocationCode,
//                 'Date'       => $Attendance_Date,
//                 'Semester'   => $Current_Semester,
//                 'Student_ID' => $stu->Student_ID
//             ])->get('Hours_Attendance_Mst')->row();

//             if (!$hoursRow) {

//                 $Insert_Hours = [
//                     'Ccode'        => $CompanyCode,
//                     'Lcode'        => $LocationCode,
//                     'Date'         => $Attendance_Date,
//                     'Department'   => $Department,
//                     'Course_Type'  => $Course_Type,
//                     'Batch'        => $Batch,
//                     'Course'       => $Course,
//                     'Section'      => $Section,
//                     'Semester'     => $Current_Semester,
//                     'Student_ID'   => $stu->Student_ID,
//                     'Admission_No' => $stu->Admission_No,
//                     'Roll_No'      => $stu->Roll_No,
//                     'Exam_Reg_No'  => $stu->University_Reg_No,
//                     'Student_Name' => $stu->FirstName . " " . $stu->Last_Name,
//                     'CreatedBy'    => $Login_User_Name,
//                     'CreatedTime'  => date('Y-m-d H:i:s')
//                 ];

//                 for ($h = 1; $h <= 6; $h++) {
//                     $Insert_Hours['H' . $h] = $IsHoliday ? 'H' : '';
//                 }

//                 if ($IsHoliday) {
//                     $Insert_Hours['Attendance_Status'] = 'Holiday';
//                     $Insert_Hours['Attendance_Point']  = 0;
//                 }

//                 $this->db->insert('Hours_Attendance_Mst', $Insert_Hours);
//             }
//         }

//         return $this->db->where([
//             'Ccode'      => $CompanyCode,
//             'Lcode'      => $LocationCode,
//             'Department' => $Department,
//             'Course_Type' => $Course_Type,
//             'Batch'      => $Batch,
//             'Course'     => $Course,
//             'Section'    => $Section,
//             'Semester'   => $Current_Semester,
//             'Date'       => $Attendance_Date
//         ])->get('Hours_Attendance_Mst')->result();
//     }

   

//   public function Update_Student_Attendance(
//     $CompanyCode,
//     $LocationCode,
//     $User_ID,
//     $Department,
//     $Course_Type,
//     $Batch,
//     $Course,
//     $Section,
//     $Attendance_Date,
//     $Login_User_Name
// ) {

//     $Student_Attendance_Data = $this->input->post('attendanceData');

//     if (!$Department || !$Course_Type || !$Batch || !$Course || !$Section || !$Attendance_Date || empty($Student_Attendance_Data)) {
//         return ['success' => false, 'message' => 'Missing required fields.'];
//     }

//     /* ================= GET DAY HOURS FROM USER RIGHTS ================= */

//     $hoursConfig = $this->db
//         ->select('Attendance_Hours_Per_Day')
//         ->where('Ccode', $CompanyCode)
//         ->where('Lcode', $LocationCode)
//         ->get('User_Rights_Settings')
//         ->row();

//     $Day_Hour = (!empty($hoursConfig) && $hoursConfig->Attendance_Hours_Per_Day > 0)
//         ? (int)$hoursConfig->Attendance_Hours_Per_Day
//         : 6;

//     foreach ($Student_Attendance_Data as $row) {

//         $Where_Data = [
//             'Ccode' => $CompanyCode,
//             'Lcode' => $LocationCode,
//             'Roll_No' => $row['Roll_No'],
//             'Department' => $Department,
//             'Course_Type' => $Course_Type,
//             'Batch' => $Batch,
//             'Course' => $Course,
//             'Section' => $Section,
//             'Date' => $Attendance_Date
//         ];

//         /* ================= COUNT HOURS ================= */

//         $presentHours = 0;
//         $absentHours  = 0;
//         $lateHours    = 0;
//         $odHours      = 0;

//         for ($i = 1; $i <= $Day_Hour; $i++) {

//             $value = $row['hours']['H'.$i] ?? '';

//             if ($value === 'P')  $presentHours++;
//             if ($value === 'A')  $absentHours++;
//             if ($value === 'LA') {
//                 $lateHours++;
//                 $presentHours++;   // Late counts as present
//             }
//             if ($value === 'OD') {
//                 $odHours++;
//                 $presentHours++;   // OD counts as present
//             }
//         }

//         /* ================= FINAL STATUS (50% RULE) ================= */

//         if ($presentHours >= ceil($Day_Hour / 2)) {
//             $Attendance_Status = 'P';
//         } else {
//             $Attendance_Status = 'A';
//         }

//         /* ================= DAY PERCENTAGE ================= */

//         $Day_Percentage = round(($presentHours / $Day_Hour), 2);

//         /* ================= PREPARE UPDATE DATA ================= */

//         $Update_Data = [];

//         for ($i = 1; $i <= 6; $i++) {
//             $Update_Data['H'.$i] = $row['hours']['H'.$i] ?? NULL;
//         }

//         $Update_Data['Day_Hour']         = $Day_Hour;
//         $Update_Data['Attendance_Point'] = $presentHours;
//         $Update_Data['Attendance_Status']= $Attendance_Status;
//         $Update_Data['Day_Percentage']   = $Day_Percentage;
//         $Update_Data['UpdatedBy']        = $Login_User_Name;
//         $Update_Data['UpdatedTime']      = date('Y-m-d H:i:s');

//         $this->db->where($Where_Data);
//         $this->db->update('Hours_Attendance_Mst', $Update_Data);

//         /* ============================================================
//            MONTHLY UPDATE (NO REMOVAL — YOUR ORIGINAL LOGIC SAFE)
//         ============================================================ */

//         $Month = date('F', strtotime($Attendance_Date));
//         $Year  = date('Y', strtotime($Attendance_Date));
//         $Day   = intval(date('d', strtotime($Attendance_Date)));
//         $dayColumn = 'D' . $Day;

//         $monthlyRecord = $this->db->where([
//             'Ccode' => $CompanyCode,
//             'Lcode' => $LocationCode,
//             'Roll_No' => $row['Roll_No'],
//             'Department' => $Department,
//             'Course_Type' => $Course_Type,
//             'Batch' => $Batch,
//             'Course' => $Course,
//             'Section' => $Section,
//             'Month' => $Month,
//             'Year' => $Year
//         ])->get('Month_Attendance_Mst')->row_array();

//         if ($monthlyRecord) {

//             $monthlyRecord[$dayColumn] = $Attendance_Status;

//             $totalPresent = 0;
//             $totalAbsent  = 0;

//             for ($i = 1; $i <= 31; $i++) {
//                 $col = 'D' . $i;
//                 if (!empty($monthlyRecord[$col])) {
//                     if ($monthlyRecord[$col] === 'P') $totalPresent++;
//                     if ($monthlyRecord[$col] === 'A') $totalAbsent++;
//                 }
//             }

//             $MonthlyData = [
//                 $dayColumn => $Attendance_Status,
//                 'Total_Present' => $totalPresent,
//                 'Total_Absent'  => $totalAbsent,
//                 'UpdatedBy'     => $Login_User_Name,
//                 'UpdatedTime'   => date('Y-m-d H:i:s')
//             ];

//             $this->db->where([
//                 'Ccode' => $CompanyCode,
//                 'Lcode' => $LocationCode,
//                 'Roll_No' => $row['Roll_No'],
//                 'Department' => $Department,
//                 'Course_Type' => $Course_Type,
//                 'Batch' => $Batch,
//                 'Course' => $Course,
//                 'Section' => $Section,
//                 'Month' => $Month,
//                 'Year' => $Year
//             ])->update('Month_Attendance_Mst', $MonthlyData);
//         }
//     }

//     return ['success' => true, 'message' => 'Attendance updated successfully.'];
// }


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

        if (!$Department || !$Course_Type || !$Batch || !$Course || !$Section || !$Attendance_Date || empty($Student_Attendance_Data)) {
            return ['success' => false, 'message' => 'Missing required fields.'];
        }

        /* ================= GET DAY HOURS ================= */

        $hoursConfig = $this->db
            ->select('Attendance_Hours_Per_Day')
            ->where('Ccode', $CompanyCode)
            ->where('Lcode', $LocationCode)
            ->get('User_Rights_Settings')
            ->row();

        $Day_Hour = (!empty($hoursConfig) && $hoursConfig->Attendance_Hours_Per_Day > 0)
            ? (int)$hoursConfig->Attendance_Hours_Per_Day
            : 6;


            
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

        foreach ($Student_Attendance_Data as $row) {

            $Where_Data = [
                'Ccode' => $CompanyCode,
                'Lcode' => $LocationCode,
                'Roll_No' => $row['Roll_No'],
                'Department' => $Department,
                'Course_Type' => $Course_Type,
                'Batch' => $Batch,
                'Course' => $Course,
                'Section' => $Section,
                'Semester'   => $Current_Semester,   // ✅ CRITICAL FIX
                'Date' => $Attendance_Date
            ];

            /* ================= COUNT HOURS ================= */

            $presentHours = 0;
            $absentHours  = 0;
            $lateHours    = 0;
            $odHours      = 0;

            for ($i = 1; $i <= $Day_Hour; $i++) {

                $value = $row['hours']['H' . $i] ?? '';

                if ($value === 'P') {
                    $presentHours += 1;
                } elseif ($value === 'A') {
                    $absentHours += 1;
                } elseif ($value === 'LA') {
                    $lateHours += 1;
                    // ❌ DO NOT ADD TO PRESENT
                } elseif ($value === 'OD') {
                    $odHours += 1;
                    $presentHours += 1;
                }
            }

            /* ================= FINAL STATUS (50% RULE) ================= */

            if ($presentHours >= ($Day_Hour / 2)) {
                $Attendance_Status = 'P';
            } else {
                $Attendance_Status = 'A';
            }

            /* ================= DAY PERCENTAGE ================= */

            $Day_Percentage = round(($presentHours / $Day_Hour) * 100, 2);

            /* ================= PREPARE UPDATE DATA ================= */

            $Update_Data = [];

            // Update only configured hours
            for ($i = 1; $i <= $Day_Hour; $i++) {
                $Update_Data['H' . $i] = $row['hours']['H' . $i] ?? NULL;
            }

            // Clear remaining hours if less than 6
            for ($i = $Day_Hour + 1; $i <= 6; $i++) {
                $Update_Data['H' . $i] = NULL;
            }

            $Update_Data['Day_Hour']          = $Day_Hour;
            $Update_Data['Attendance_Point']  = $presentHours;
            $Update_Data['Attendance_Status'] = $Attendance_Status;
            $Update_Data['Day_Percentage']    = $Day_Percentage;
            $Update_Data['UpdatedBy']         = $Login_User_Name;
            $Update_Data['UpdatedTime']       = date('Y-m-d H:i:s');

            $this->db->where($Where_Data);
            $this->db->update('Hours_Attendance_Mst', $Update_Data);

            /* ================= MONTHLY UPDATE ================= */

            $Month = date('F', strtotime($Attendance_Date));
            $Year  = date('Y', strtotime($Attendance_Date));
            $Day   = intval(date('d', strtotime($Attendance_Date)));
            $dayColumn = 'D' . $Day;

            $monthlyRecord = $this->db->where([
                'Ccode' => $CompanyCode,
                'Lcode' => $LocationCode,
                'Roll_No' => $row['Roll_No'],
                'Department' => $Department,
                'Course_Type' => $Course_Type,
                'Batch' => $Batch,
                'Course' => $Course,
                'Section' => $Section,
              'Semester'   => $Current_Semester,   
                'Month' => $Month,
                'Year' => $Year
            ])->get('Month_Attendance_Mst')->row_array();

            if ($monthlyRecord) {

    $monthlyRecord[$dayColumn] = $Attendance_Status;

    /* ===== GET Weekly Working Days FROM USER RIGHTS ===== */

    $workingConfig = $this->db
        ->select('Weekly_Working_Days')
        ->where('Ccode', $CompanyCode)
        ->where('Lcode', $LocationCode)
        ->get('User_Rights_Settings')
        ->row();

    $Weekly_Working_Days = (!empty($workingConfig->Weekly_Working_Days))
        ? (int)$workingConfig->Weekly_Working_Days
        : 6;



    /* ===== TOTAL DAYS IN MONTH ===== */

    $monthNumber = date('m', strtotime($Attendance_Date));
    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $monthNumber, $Year);

    $totalPresent = 0;
    $totalAbsent  = 0;
    $totalLate    = 0;
    $totalOD      = 0;
    $totalHoliday = 0;

    for ($i = 1; $i <= $daysInMonth; $i++) {

        $col = 'D' . $i;

        if (!empty($monthlyRecord[$col])) {

            if ($monthlyRecord[$col] === 'H') {
                $totalHoliday++;
            }

            if ($monthlyRecord[$col] === 'P') {
                $totalPresent++;
            }

            if ($monthlyRecord[$col] === 'A') {
                $totalAbsent++;
            }

            if ($monthlyRecord[$col] === 'LA') {
                $totalLate++;
            }

            if ($monthlyRecord[$col] === 'OD') {
                $totalOD++;
            }
        }
    }

    /* ===== WORKING DAYS = TOTAL DAYS - HOLIDAY ===== */

    $Working_Days = $daysInMonth - $totalHoliday;

    /* ===== CALCULATE PERCENTAGE ===== */

    $Percentage_Present = 0;

    if ($Working_Days > 0) {
        $Percentage_Present = round(
            ($totalPresent / $Working_Days) * 100,
            2
        );
    }


    /* ===== FINAL UPDATE ===== */

    $MonthlyData = [
        $dayColumn           => $Attendance_Status,
        'Total_Present'      => $totalPresent,
        'Total_Absent'       => $totalAbsent,
        'Total_Late'         => $totalLate,
        'Total_OD'           => $totalOD,
        'Working_Days'       => $Working_Days,          // 31 - H
        'Weekdays'           => $Weekly_Working_Days,   // From user rights
        'Percentage_Present' => $Percentage_Present,
        'UpdatedBy'          => $Login_User_Name,
        'UpdatedTime'        => date('Y-m-d H:i:s')
    ];

    $this->db->where([
        'Ccode' => $CompanyCode,
        'Lcode' => $LocationCode,
        'Roll_No' => $row['Roll_No'],
        'Department' => $Department,
        'Course_Type' => $Course_Type,
        'Batch' => $Batch,
        'Course' => $Course,
        'Section' => $Section,
         'Semester'   => $Current_Semester,   // ✅ CRITICAL FIX
        'Month' => $Month,
        'Year' => $Year
    ])->update('Month_Attendance_Mst', $MonthlyData);
}
        }

        return ['success' => true, 'message' => 'Attendance updated successfully.'];
    }

   public function Daily_Attendance_Report(
    $CompanyCode,
    $LocationCode,
    $User_ID,
    $Department,
    $Course_Type,
    $Batch,
    $Course,
    $Section,
    $Attendance_Date
)
{
    /* =========================================
       STEP 1 → CHECK HOLIDAY TABLE FIRST
    ========================================= */

   $holidaySql = "SELECT TOP 1 Status
               FROM Holiday_Mst
               WHERE Ccode = ?
               AND Lcode = ?
               AND Date = ?";

$holidayQuery = $this->db->query($holidaySql, [
    $CompanyCode,
    $LocationCode,
    $Attendance_Date
]);

    if ($holidayQuery->num_rows() > 0) {

        $holidayRow = $holidayQuery->row();

        if (strtolower($holidayRow->Status) === "holiday") {

            return [
                [
                    'Attendance_Status' => 'Holiday',
                    'Date' => $Attendance_Date
                ]
            ];
        }
    }

    /* =========================================
       STEP 2 → IF NOT HOLIDAY → GET ATTENDANCE
    ========================================= */

    $Sql = "SELECT Date,
                   Roll_No,
                   Student_Name,
                   Exam_Reg_No,
                   Semester,
                   H1,H2,H3,H4,H5,H6,
                   Attendance_Status,
                   CreatedBy,
                   CreatedTime,
                   UpdatedBy,
                   UpdatedTime
            FROM Hours_Attendance_Mst
            WHERE Ccode = ?
            AND Lcode = ?
            AND Date = ?
            AND Department = ?
            AND Course_Type = ?
            AND Batch = ?
            AND Course = ?
            AND Section = ?
            ORDER BY Roll_No ASC";

    $Query = $this->db->query($Sql, [
        $CompanyCode,
        $LocationCode,
        $Attendance_Date,
        $Department,
        $Course_Type,
        $Batch,
        $Course,
        $Section
    ]);

    if ($Query->num_rows() > 0) {
        return $Query->result();
    } else {
        return [];
    }
}


    public function Month_Attendance_Report($CompanyCode, $LocationCode, $User_ID, $Department, $Course_Type, $Batch, $Course, $Section, $Attendance_Month)
    {

        $timestamp = strtotime($Attendance_Month . '-01');
        $Month = date('F', $timestamp);
        $Year = date('Y', $timestamp);

        $Sql = "SELECT 
    Date,
    Roll_No,
    Student_Name,
    Exam_Reg_No,
    Semester,Month,Year,
    D1, D2, D3, D4, D5, D6, D7, D8, D9, D10,
    D11, D12, D13, D14, D15, D16, D17, D18, D19, D20,
    D21, D22, D23, D24, D25, D26, D27, D28, D29, D30, D31,
    Total_Present,
    Total_Absent,
    Total_Late,
    Total_OD,
    Working_Days,
    Weekdays,
    Percentage_Present,
    Attendance_Status,
    CreatedBy,
    CreatedTime,
    UpdatedBy,
    UpdatedTime
FROM Month_Attendance_Mst
WHERE 
    Ccode = '$CompanyCode'
    AND Lcode = '$LocationCode'
    AND Month = '$Month'
    AND Year = '$Year'
    AND Department = '$Department'
    AND Course_Type = '$Course_Type'
    AND Batch = '$Batch'
    AND Course = '$Course'
    AND Section = '$Section'";
        $Query = $this->db->query($Sql);
        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Semester_Attendance_Report($CompanyCode, $LocationCode, $User_ID, $Department, $Course_Type, $Batch, $Course, $Section, $Semester)
    {

          $Sql = "SELECT 
                Roll_No,
                Student_Name,
                Section,
                Semester,
                Course,
                SUM(Total_Present) AS Total_Present_Days,
                SUM(Total_Absent) AS Total_Leave_Days,
                SUM(Working_Days) AS Total_Working_Days
            FROM Month_Attendance_Mst
            WHERE 
                Ccode = '$CompanyCode'
                AND Lcode = '$LocationCode'
                AND Department = '$Department'
                AND Course_Type = '$Course_Type'
                AND Batch = '$Batch'
                AND Course = '$Course'
                AND Section = '$Section'
                AND Semester = '$Semester'
            GROUP BY Roll_No, Student_Name, Section, Semester, Course";

        $Query = $this->db->query($Sql);

        $Result = [];
        if ($Query->num_rows() > 0) {
            foreach ($Query->result() as $row) {
                $Attendance_Percentage = 0;

                if ($row->Total_Working_Days > 0) {
                    $Attendance_Percentage = round(($row->Total_Present_Days / $row->Total_Working_Days) * 100, 2);
                }

                $Result[] = [
                    'Roll_No' => $row->Roll_No,
                    'Student_Name' => $row->Student_Name,
                    'Student_Course' => $row->Course,
                    'Student_Section' => $row->Section,
                    'Student_Semester' => $row->Semester,
                    'Total_Present_Days' => $row->Total_Present_Days,
                    'Total_Leave_Days' => $row->Total_Leave_Days,
                    'Total_Working_Days' => $row->Total_Working_Days,
                    'Attendance_Percentage' => $Attendance_Percentage
                ];
            }

            return $Result;
        } else {
            return [];
        }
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
}
