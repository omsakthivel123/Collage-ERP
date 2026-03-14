  <?php if (! defined('BASEPATH')) exit('No direct script access allowed');

    class  Student_Attendance_Model extends CI_Model
    {
        public function __construct()
        {
            parent::__construct();
            $this->load->database();
        }

public function getAttendanceViewRights($Ccode, $Lcode)
{
    return $this->db
        ->select('Student_Attendance_View')
        ->where('Ccode', $Ccode)
        ->where('Lcode', $Lcode)
        ->get('User_Rights_Settings')
        ->row();
}
        public function Attendance_row_create($CompanyCode, $LocationCode, $Class, $Batch, $Section, $Attendance_Date)
        {
            $Session = $this->session->userdata('sess_array');
            if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

                $this->db->select('*');
                $this->db->from('Student_Mst');
                $this->db->where([
                    'Ccode' => $CompanyCode,
                    'Lcode' => $LocationCode,
                    'Class' => $Class,
                    'Section' => $Section,
                    'Status' => 'Yes'
                ]);

                $query = $this->db->get();
                $Student_rows = $query->result();



                $current_month = date('F', strtotime($Attendance_Date));
                $year = date('Y', strtotime($Attendance_Date));
                $month = date('m', strtotime($Attendance_Date));
                $days_in_month = date('t', strtotime($Attendance_Date));

                $weekdays = 0;
                $weekend = 0;
                $daily_status = [];

                for ($day = 1; $day <= $days_in_month; $day++) {
                    $date = new DateTime("$year-$month-$day");
                    $day_name = $date->format('l');
                    $day_key = "DAY_$day";

                    if ($day_name == 'Sunday') {
                        $daily_status[$day_key] = "-5"; // Weekend (Sunday)
                        $weekend++;
                    } else {
                        $daily_status[$day_key] = "-0"; // Weekday
                        $weekdays++;
                    }
                }

                foreach ($Student_rows as $student) {
                    $StudentID = $student->StudentID;

                    $this->db->select('*');
                    $this->db->from('Student_Monthly_Attendance_Mst');
                    $this->db->where([
                        'Month' => $current_month,
                        'Student_Id' => $StudentID
                    ]);
                    $monthly_query = $this->db->get();
                    $Attendance_data = $monthly_query->row();

                    if (empty($Attendance_data)) {
                        $FullName = $student->MiddleName . " " . $student->FirstName;

                        $common_attendance_data = [
                            'Ccode' => $CompanyCode,
                            'Lcode' => $LocationCode,
                            'Batch' => $Batch,
                            'Class' => $Class,
                            'Section' => $Section,
                            'Gender' => $student->Gender,
                            'Student_Id' => $student->StudentID,
                            'Admission_No' => $student->AdmissionNo,
                            'RollNo' => $student->RollNo,
                            'StudentName' => $FullName,
                            'Month' => $current_month,
                            'Year' => $year,
                            'Total_Present' => 0,
                            'Total_Absent' => 0,
                            'Total_WeekDays' => $weekdays,
                            'Total_WeekEnd' => $weekend,
                            'Percentage' => '',
                            'Status' => 'Active',
                            'Mobile' => $student->StudentMobile,
                            'createdBy' => $Session['UserName'],
                            'createdTime' => date('Y-m-d H:i:s'),
                            'UpdateBy' => '',
                            'UpdatedTime' => '',
                            'Attendance_Status' => '0'
                        ];

                        //          echo "<pre>";
                        // print_r($common_attendance_data);
                        // exit;

                        $shifts = [
                            ['Shift' => 'I', 'Attendance_StartingTime' => '09:30 AM', 'Attendance_EndingTime' => '01:00 PM'],
                            ['Shift' => 'II', 'Attendance_StartingTime' => '01:30 PM', 'Attendance_EndingTime' => '07:00 PM']
                        ];



                        //          echo "<pre>";
                        // print_r($shifts);
                        // exit;
                        foreach ($shifts as $shift) {
                            $attendance_data = $common_attendance_data;
                            $attendance_data['Shift'] = $shift['Shift'];
                            $attendance_data['Attendance_StartingTime'] = $shift['Attendance_StartingTime'];
                            $attendance_data['Attendance_EndingTime'] = $shift['Attendance_EndingTime'];

                            foreach ($daily_status as $day_key => $status_value) {
                                $attendance_data[$day_key] = $status_value;
                            }

                            // Insert attendance data for each student for each shift
                            $this->db->insert('Student_Monthly_Attendance_Mst', $attendance_data);
                        }
                    }
                }
            } else {
                redirect('Auth', 'refresh');
            }
        }



        public function Get_Filtered_Attendance_Row($CompanyCode, $LocationCode, $Class, $Batch, $Section, $Attendance_Date, $CurrentTime)
        {
            if (empty($CurrentTime)) {
                return [];
            }

            $currentDateTime = DateTime::createFromFormat('g:i A', $CurrentTime);
            if (!$currentDateTime) {
                return [];
            }

            $shifts = [
                ['Shift' => 'I', 'Attendance_StartingTime' => '09:30 AM', 'Attendance_EndingTime' => '01:00 PM'],
                ['Shift' => 'II', 'Attendance_StartingTime' => '01:30 PM', 'Attendance_EndingTime' => '07:00 PM']
            ];

            $validShift = null;
            foreach ($shifts as $shift) {
                $shiftStart = DateTime::createFromFormat('g:i A', $shift['Attendance_StartingTime']);
                $shiftEnd   = DateTime::createFromFormat('g:i A', $shift['Attendance_EndingTime']);

                if ($currentDateTime >= $shiftStart && $currentDateTime < $shiftEnd) {
                    $validShift = $shift['Shift'];
                    break;
                }
            }

            if ($validShift === null) {
                return [];
            }

            $date = new DateTime($Attendance_Date);
            $month = $date->format('F');
            $year = $date->format('Y');

            $currentFormattedTime = $currentDateTime->format('h:i A');

            // SQL SERVER FIXED QUERY (NO STR_TO_DATE)
            $sql = "
        SELECT *
        FROM Student_Monthly_Attendance_Mst
        WHERE Ccode = ?
          AND Lcode = ?
          AND Batch = ?
          AND Class = ?
          AND Section = ?
          AND Month = ?
          AND Year = ?
          AND Shift = ?
          AND CONVERT(time, ?, 109)
              BETWEEN CONVERT(time, Attendance_StartingTime, 109)
              AND CONVERT(time, Attendance_EndingTime, 109)
    ";

            $query = $this->db->query($sql, [
                $CompanyCode,
                $LocationCode,
                $Batch,
                $Class,
                $Section,
                $month,
                $year,
                $validShift,
                $currentFormattedTime
            ]);

            return $query->result();
        }



        public function update_attendance($data)
        {

            $Session = $this->session->userdata('sess_array');
            if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {
            }

            $update_successful = true;

            foreach ($data as $Attendance_data) {
                $date_string = $Attendance_data['Attendance_date'];
                $date = new DateTime($date_string);
                $day_number = ltrim($date->format('d'), '0');
                $year = $date->format('Y');
                $month = $date->format('F');
                $shift = isset($Attendance_data['Shift']) ? $Attendance_data['Shift'] : null; // Get the shift value

                $column_name = "DAY_$day_number";
                $attendance_status = isset($Attendance_data[$column_name]) ? $Attendance_data[$column_name] : null;

                // echo"<pre>";
                // print_r($attendance_status);
                // exit; 

                $Student_Id = $Attendance_data['Student_Id'];
                $Ccode = $Attendance_data['Ccode'];
                $Lcode = $Attendance_data['Lcode'];
                $Batch = $Attendance_data['Batch'];
                $Class = $Attendance_data['Class'];
                $Section = $Attendance_data['Section'];

                $this->db->select('*');
                $this->db->from('Student_Mst');
                $this->db->where([
                    'Ccode' => $Ccode,
                    'Lcode' => $Lcode,
                    'Batch' => $Batch,
                    'Class' => $Class,
                    'Section' => $Section,
                    'StudentID' => $Student_Id,
                    'Status' => 'Yes'
                ]);
                $query = $this->db->get();

                if ($query->num_rows() == 1) {
                    $student_data = $query->row();

                    $insert_data = [
                        'Ccode' => $Ccode,
                        'Lcode' => $Lcode,
                        'Batch' => $Batch,
                        'Class' => $Class,
                        'Section' => $Section,
                        'Student_Id' => $Student_Id,
                        'Gender' => $student_data->Gender,
                        'Mobile' => $student_data->FatherMobile,
                        'StudentName' => $student_data->FirstName,
                        'Month' => $month,
                        'Year' => $year,
                        'Status' => 'Active',
                        'UpdateBy' => $Session['UserName'],
                        'UpdatedTime' => date('Y-m-d H:i:s'),
                        $column_name => $attendance_status,
                        'Shift' => $shift
                    ];

                    // echo"<pre>";
                    // print_r($insert_data);
                    // exit; 

                    $this->db->from('Student_Monthly_Attendance_Mst');
                    $this->db->where([
                        'Ccode' => $Ccode,
                        'Lcode' => $Lcode,
                        'Batch' => $Batch,
                        'Class' => $Class,
                        'Section' => $Section,
                        'Student_Id' => $Student_Id,
                        'Month' => $month,
                        'Year' => $year,
                        'Shift' => $shift
                    ]);
                    $record_exists = $this->db->count_all_results() > 0;

                    if ($record_exists) {
                        $this->db->where([
                            'Ccode' => $Ccode,
                            'Lcode' => $Lcode,
                            'Batch' => $Batch,
                            'Class' => $Class,
                            'Section' => $Section,
                            'Student_Id' => $Student_Id,
                            'Month' => $month,
                            'Year' => $year,
                            'Shift' => $shift
                        ]);


                        //   echo"<pre>";
                        //   print_r($record_exists);
                        //   exit;

                        $update_status = $this->db->update('Student_Monthly_Attendance_Mst', $insert_data);

                        if (!$update_status) {
                            $update_successful = false;
                        }

                        $this->calculate_totals($Ccode, $Lcode, $Batch, $Class, $Section, $Student_Id, $month, $year, $shift);
                    } else {
                        $insert_status = $this->db->insert('Student_Monthly_Attendance_Mst', $insert_data);

                        if (!$insert_status) {
                            $update_successful = false;
                        }
                    }
                }
            }

            return $update_successful ? 1 : 0;
        }


        private function calculate_totals($Ccode, $Lcode, $Batch, $Class, $Section, $Student_Id, $month, $year)
        {
            // Assuming $month is now a string representing the month name
            // Convert month to title case to match database format
            $month = ucfirst(strtolower($month)); // e.g., 'October'

            $year = (int) $year;

            // Fetch the attendance records for the student
            $this->db->select('*');
            $this->db->from('Student_Monthly_Attendance_Mst');
            $this->db->where([
                'Ccode' => $Ccode,
                'Lcode' => $Lcode,
                'Batch' => $Batch,
                'Class' => $Class,
                'Section' => $Section,
                'Student_Id' => $Student_Id,
                'Month' => $month, // Use month as string
                'Year' => $year
            ]);
            $query = $this->db->get();
            $attendance_records = $query->result_array();

            if ($attendance_records) {
                $total_present = 0;
                $total_absent_nine = 0; // Counter for how many times '9' is encountered
                $total_weekdays = 0; // Total number of weekdays

                // Separate records for shift I and shift II
                $shift_attendance = [
                    'I' => null,
                    'II' => null
                ];

                foreach ($attendance_records as $record) {
                    if ($record['Shift'] == 'I') {
                        $shift_attendance['I'] = $record;
                    } elseif ($record['Shift'] == 'II') {
                        $shift_attendance['II'] = $record;
                    }
                }

                // Calculate total weekdays (Monday to Friday) for the given month
                $days_in_month = cal_days_in_month(CAL_GREGORIAN, date('m', strtotime($month)), $year); // Using PHP to get the month number
                for ($day = 1; $day <= $days_in_month; $day++) {
                    $date = DateTime::createFromFormat('Y-m-d', "$year-" . date('m', strtotime($month)) . "-$day");
                    if ($date) {
                        $day_of_week = $date->format('N'); // N = ISO-8601 numeric day (1 = Monday, 7 = Sunday)
                        if ($day_of_week <= 5) { // Weekdays are Monday to Friday
                            $total_weekdays++;
                        }
                    }
                }

                // Only proceed if both shifts are available
                if ($shift_attendance['I'] && $shift_attendance['II']) {
                    for ($day = 1; $day <= $days_in_month; $day++) {
                        $day_column = 'DAY_' . $day;

                        if (isset($shift_attendance['I'][$day_column]) && isset($shift_attendance['II'][$day_column])) {
                            $shift_I_status = $shift_attendance['I'][$day_column];
                            $shift_II_status = $shift_attendance['II'][$day_column];

                            if ($shift_I_status == 0.5 && $shift_II_status == 0.5) {
                                $total_present++;
                            } elseif ($shift_I_status == 9 || $shift_II_status == 9) {
                                $total_absent_nine++;
                            }
                        }
                    }

                    $total_absent_nine = min($total_absent_nine, $total_weekdays - $total_present);

                    // Ensure total_present + total_absent doesn't exceed total weekdays
                    if ($total_present + $total_absent_nine > $total_weekdays) {
                        $total_absent_nine = $total_weekdays - $total_present;
                    }

                    // Update totals for both shifts
                    foreach (['I', 'II'] as $shift) {
                        $this->db->where([
                            'Ccode' => $Ccode,
                            'Lcode' => $Lcode,
                            'Batch' => $Batch,
                            'Class' => $Class,
                            'Section' => $Section,
                            'Student_Id' => $Student_Id,
                            'Month' => $month, // Use month as string
                            'Year' => $year,
                            'Shift' => $shift
                        ]);

                        $percentage = $total_weekdays > 0 ? round(($total_present / $total_weekdays) * 100, 2) : 0;

                        $this->db->update('Student_Monthly_Attendance_Mst', [
                            'Total_Present' => $total_present,
                            'Total_Absent' => $total_absent_nine,
                            'Total_WeekDays' => $total_weekdays,
                            'Percentage' => $percentage
                        ]);
                    }
                }
            }
        }


        public function Student_Attendance_Report($Ccode, $Lcode, $Batch, $Class, $Section, $Attendance_Date)
        {
            // FIX: Validate attendance date
            if (empty($Attendance_Date)) {
                // Default to current month
                $date = new DateTime();
            } else {
                $date = new DateTime($Attendance_Date);
            }

            $Month = $date->format('F');
            $Year  = $date->format('Y');

            // Generate dynamic day condition
            $day_checks = [];
            for ($i = 1; $i <= 31; $i++) {
                $day_checks[] = "DAY_$i IN ('0.5','9','8','0.4')";
            }
            $day_condition = implode(' OR ', $day_checks);

            // ------------------ SHIFT II -----------------
            $sql_shift_ii = "
        SELECT *
        FROM Student_Monthly_Attendance_Mst
        WHERE Ccode='$Ccode'
        AND Lcode='$Lcode'
        AND Batch='$Batch'
        AND Class='$Class'
        AND Section='$Section'
        AND Month='$Month'
        AND Year='$Year'
        AND ($day_condition)
        AND Shift='II'
    ";

            $result_shift_ii = $this->db->query($sql_shift_ii)->result();

            if (!empty($result_shift_ii)) {
                return $result_shift_ii;
            }

            // ---------------- SHIFT I (FALLBACK) ----------------
            $sql_shift_i = "
        SELECT *
        FROM Student_Monthly_Attendance_Mst
        WHERE Ccode='$Ccode'
        AND Lcode='$Lcode'
        AND Batch='$Batch'
        AND Class='$Class'
        AND Section='$Section'
        AND Month='$Month'
        AND Year='$Year'
        AND ($day_condition)
        AND Shift='I'
    ";

            $result_shift_i = $this->db->query($sql_shift_i)->result();

            return $result_shift_i ?: [];
        }


        public function Get_Stu_Attendance($CompanyCode, $Batch, $Class, $Section, $StudentID, $Examdate)
 {
 
 $day_number = ltrim(date('d', strtotime($Examdate)), '0'); // Get day without leading zero
 $month_string = date("F", strtotime($Examdate)); // Get month name (e.g., "October")
 $year_string = date("Y", strtotime($Examdate)); // Get year (e.g., "2024")
 
 
 $DAY = "DAY_$day_number";
 
 
 $sql_shift_ii = "
 SELECT *, 'II' AS Shift 
 FROM Student_Monthly_Attendance_Mst 
 WHERE Ccode = '$CompanyCode' 
 AND Class = '$Class'
 AND Batch = '$Batch' 
 AND Section = '$Section' 
 AND Student_Id = '$StudentID' 
 AND Year = '$year_string' 
 AND Month = '$month_string' 
 AND $DAY IN ('0.5', '9')
 AND Shift = 'II'
 ";

 
 
 
 $result_shift_ii = $this->db->query($sql_shift_ii)->result();
 
 
 if (!empty($result_shift_ii)) {
 return $result_shift_ii;
 }
 
 
 $sql_shift_i = "
 SELECT *, 'I' AS Shift 
 FROM Student_Monthly_Attendance_Mst 
 WHERE Ccode = '$CompanyCode' 
 AND Class = '$Class'
 AND Batch = '$Batch' 
 AND Section = '$Section' 
 AND Student_Id = '$StudentID' 
 AND Year = '$year_string' 
 AND Month = '$month_string' 
 AND $DAY IN ('0.5', '9')
 AND Shift = 'I'
 ";
 
 $result_shift_i = $this->db->query($sql_shift_i)->result();
 
 return !empty($result_shift_i) ? $result_shift_i : [];
 }


public function Semester($CompanyCode, $LocationCode)
{
    $this->db->select('Semester');
    $this->db->from('Semester_Mst');
    $this->db->where('Ccode', $CompanyCode);
    $this->db->where('Lcode', $LocationCode);
    $this->db->order_by('Semester', 'ASC');

    $query = $this->db->get();

    return $query->result();
}


// public function getMonthlyAttendance($CompanyCode, $LocationCode, $Semester, $UserRole, $StudentID)
// {
//     $sql = "SELECT m.*
//         FROM Month_Attendance_Mst AS m
//         INNER JOIN Student_Mst AS s 
//             ON s.Student_ID = m.Student_ID
//         WHERE m.Ccode = ?
//         AND m.Lcode = ?
//         AND m.Semester = ?
//         AND s.IsActive = 'Yes'
//         AND s.Admission_Status = 'Confirm'
//     ";

//     $params = array($CompanyCode, $LocationCode, $Semester);
 
//     if ($UserRole == "Student" && !empty($StudentID)) {
//         $sql .= " AND m.Student_ID = ? ";
//         $params[] = $StudentID;
//     }
//     $sql .= " ORDER BY m.Roll_No ASC ";
//     $query = $this->db->query($sql, $params);

//     return $query->result_array();
// }


public function getMonthlyAttendance($CompanyCode, $LocationCode, $Semester, $UserRole, $StudentID)
{
    $sql = "
    SELECT
        m.*,

        ca.Calc_Working_Days,
        ca.Calc_Present,
        ca.Calc_Absent,

        CAST(
            ca.Calc_Present * 100.0 /
            NULLIF(ca.Calc_Working_Days, 0)
        AS DECIMAL(5,2)) AS Calc_Percentage

    FROM Month_Attendance_Mst m

    INNER JOIN Student_Mst s 
        ON s.Student_ID = m.Student_ID

    CROSS APPLY
    (
        SELECT
            COUNT(CASE WHEN v.Status IN ('P','A','AB','L','OD') THEN 1 END) AS Calc_Working_Days,
            COUNT(CASE WHEN v.Status IN ('P','OD') THEN 1 END) AS Calc_Present,
            COUNT(CASE WHEN v.Status IN ('A','AB') THEN 1 END) AS Calc_Absent
        FROM (VALUES
            (m.D1),(m.D2),(m.D3),(m.D4),(m.D5),(m.D6),(m.D7),(m.D8),(m.D9),(m.D10),
            (m.D11),(m.D12),(m.D13),(m.D14),(m.D15),(m.D16),(m.D17),(m.D18),(m.D19),(m.D20),
            (m.D21),(m.D22),(m.D23),(m.D24),(m.D25),(m.D26),(m.D27),(m.D28),(m.D29),(m.D30),(m.D31)
        ) v(Status)
    ) ca

    WHERE
        m.Ccode = ?
        AND m.Lcode = ?
        AND m.Semester = ?
        AND s.IsActive = 'Yes'
        AND s.Admission_Status = 'Confirm'
    ";

    $params = array($CompanyCode, $LocationCode, $Semester);

    if ($UserRole == "Student" && !empty($StudentID)) {
        $sql .= " AND m.Student_ID = ? ";
        $params[] = $StudentID;
    }

    $sql .= " ORDER BY m.Roll_No ASC ";

    return $this->db->query($sql, $params)->result_array();
}
    }
