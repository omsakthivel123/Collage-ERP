<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class  Attendance_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function Faculty_Details($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT FacultyID,FirstName,LastName FROM Faculty_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Attendance_Log($CompanyCode, $LocationCode, $Date, $Faculty_ID)
    {
        if (empty($Date)) {
            $Date = date('Y-m-d');
        }

        $StartOfMonth = date('Y-m-01', strtotime($Date));
        $EndOfMonth   = date('Y-m-t', strtotime($Date));

        $Sql = "SELECT 
            CAST(Time AS DATE) AS PunchDate,
            MIN(Time) AS FirstPunch,
            MAX(Time) AS LastPunch
        FROM LogTime
        WHERE MachineID = '$Faculty_ID'
        AND Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
        AND Time >= '$StartOfMonth 00:00:00'
        AND Time <= '$EndOfMonth 23:59:59'
        GROUP BY CAST(Time AS DATE)
        ORDER BY PunchDate ASC";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {
            return $Query->result();
        } else {
            return [];
        }
    }


    public function Get_Course_Type($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT Course_Type FROM Course_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }

    public function Get_Department($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Department FROM Department_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }

    public function Get_Course_Name($CompanyCode, $LocationCode, $Course_type, $department)
    {
        $Sql = "SELECT Course FROM Course_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND  Course_Type = '$Course_type' AND Department = '$department'";

        // echo "<pre>";print_r($Sql);exit;
        $Query = $this->db->query($Sql);
        return $Query->result();
    }




    public function Batch($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Batch FROM Batch_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Status = 'Active' ";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }

    public function Get_Semester($CompanyCode, $LocationCode, $Course_type, $Batch, $department, $Course_name)
    {
        $Sql = "SELECT Semester FROM Semester_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND  Course_Type = '$Course_type'";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }

    public function  Get_Section($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Section FROM Section_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }


    public function  Get_Students($CompanyCode, $LocationCode, $Course_type, $Batch, $Department, $Course_name, $Section, $Semester)
    {

        $sql = " select * from Student_Mst where Ccode ='$CompanyCode' and  Lcode = '$LocationCode'
     and Course_Type = '$Course_type' and Batch = '$Batch' and Department = '$Department' and Course = '$Course_name'
     and Semester = '$Semester' AND Section= '$Section' AND IsActive = 'Yes' ";
        $sql1 = $this->db->query($sql);
        $q = $sql1->result();
        return $q;
    }


    public function Get_Students_Id($studentId)
    {
        $sql = "SELECT * from  Student_Mst  where Student_ID = '$studentId'";
        $sql1 = $this->db->query($sql);
        $q = $sql1->result();
        return $q;
    }


    public function save_record_hours($records)
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            foreach ($records as $record) {

                // Extract Attendance data
                $attendanceData = $record['Attendance'];

                // Prepare hour-wise attendance
                $attendance = [];
                for ($hour = 1; $hour <= 6; $hour++) {
                    $hourKey = 'hour_' . $hour;
                    $attendance[$hourKey] = $attendanceData[$hourKey] ?? null;
                }

                // Prepare data for Student_Hour_Attendance_Mst
                $data = [
                    'Ccode' => $CompanyCode,
                    'Lcode' => $LocationCode,
                    'CourseType' => $record['CourseType'],
                    'Batch' => $record['Batch'],
                    'Department' => $record['Department'],
                    'Course' => $record['CourseName'],
                    'Semester' => $record['Semester'],
                    'Section' => $record['Section'],
                    'StudentId' => $record['StudentId'],
                    'Admission_No' => $record['Admission_No'],
                    'StudentName' => $record['StudentName'],
                    'Date' => $record['Date'],
                    'Status' => 'ACTIVE',
                    'CreatedBy' => $Session['UserRole'],
                    'CreatedTime' => date('Y-m-d H:i:s'),
                    'AttendanceStatus' => $record['AttendanceStatus'],
                    'Gender' => $record['Gender'],
                    'Mobile' => $record['Mobile'],
                ];

                // Merge hour attendance
                $data = array_merge($data, $attendance);

                // Check if record exists for this student and date
                $this->db->where('Date', $record['Date']);
                $this->db->where('StudentId', $record['StudentId']);
                $query = $this->db->get('Student_Hour_Attendance_Mst');

                if ($query->num_rows() >= 1) {
                    // Update existing record
                    $this->db->where('Date', $record['Date']);
                    $this->db->where('StudentId', $record['StudentId']);
                    $this->db->update('Student_Hour_Attendance_Mst', $data);
                } else {
                    // Insert new record
                    $this->db->insert('Student_Hour_Attendance_Mst', $data);
                }
            }

            return ($this->db->affected_rows() > 0) ? 1 : 0;
        } else {
            redirect('Auth', 'refresh');
        }
    }


    public function save_record_day($records)
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $success_count = 0; // Counter to track successful updates or inserts

            foreach ($records as $record) {
                // Initialize arrays for days and dates
                $days = [];
                $dates = [];

                // Extract DAY_1 to DAY_31 values based on the Date
                for ($i = 1; $i <= 31; $i++) {
                    $day_column = 'DAY_' . $i;
                    $days[$day_column] = isset($record[$day_column]) ? $record[$day_column] : '';
                }

                $date_string = $record['Date'];
                $day_number = ltrim(date('d', strtotime($date_string)), '0'); // Remove leading zeros
                $column_name = "DAY_$day_number";
                $dates[$column_name] = $record['AttendanceStatus'];

                $date = new DateTime($date_string);
                $month_name = $date->format('F');
                $year = $date->format('Y');

                // Calculate total weekdays and weekends of the month
                $total_weekdays = 0;
                $total_weekends = 0;
                $days_in_month = cal_days_in_month(CAL_GREGORIAN, $date->format('m'), $year);
                for ($d = 1; $d <= $days_in_month; $d++) {
                    $current_day = strtotime("$year-" . $date->format('m') . "-$d");
                    $weekday = date('N', $current_day); // 1 (Mon) - 7 (Sun)
                    if ($weekday >= 1 && $weekday <= 5) {
                        $total_weekdays++;
                    } else {
                        $total_weekends++;
                    }
                }

                // Prepare data arrays
                $data = [
                    'Ccode' => $CompanyCode,
                    'Lcode' => $LocationCode,
                    'CourseType' => $record['CourseType'],
                    'Batch' => $record['Batch'],
                    'Department' => $record['Department'],
                    'Course' => $record['CourseName'],
                    'Semester' => $record['Semester'],
                    'Section' => $record['Section'],
                    'StudentId' => $record['StudentId'],
                    'Admission_No' => $record['Admission_No'],
                    'StudentName' => $record['StudentName'],
                    'Month' => $record['Month'],
                    'Year' => $year,
                    'Total_Days' => '',
                    'Total_Present' => '',
                    'Total_Absent' => '',
                    'Total_WeekDays' => $total_weekdays,
                    'Total_WeekEnd' => $total_weekends,
                    'Status' => 'ACTIVE',
                    'CreatedBy' => $Session['UserRole'],
                    'CreatedTime' => date('Y-m-d H:i:s'),
                    'Gender' => $record['Gender'],
                    'Mobile' => $record['Mobile'],
                ];

                $data1 = array_merge($data, $dates); // For update, merge current day's attendance
                $data_insert = array_merge($data, $days); // For insert, merge all days

                // Check if record exists
                $this->db->where('Month', $month_name);
                $this->db->where('Year', $year);
                $this->db->where('StudentId', $record['StudentId']);
                $query = $this->db->get('Student_Monthly_Attendance_Mst');

                if ($query->num_rows() >= 1) {
                    // Update existing record
                    $this->db->where('Month', $month_name);
                    $this->db->where('Year', $year);
                    $this->db->where('StudentId', $record['StudentId']);
                    $this->db->update('Student_Monthly_Attendance_Mst', $data1);

                    // Recalculate total present and absent
                    $this->db->where([
                        'Ccode' => $CompanyCode,
                        'Lcode' => $LocationCode,
                        'CourseType' => $record['CourseType'],
                        'Batch' => $record['Batch'],
                        'Department' => $record['Department'],
                        'Course' => $record['CourseName'],
                        'Semester' => $record['Semester'],
                        'Section' => $record['Section'],
                        'Month' => $month_name,
                        'Year' => $year,
                        'StudentId' => $record['StudentId']
                    ]);
                    $present_result = $this->db->get('Student_Monthly_Attendance_Mst');
                    $present_row = $present_result->row();

                    $total_present = 0;
                    $total_absent = 0;
                    for ($day = 1; $day <= 31; $day++) {
                        $dateKey = 'DAY_' . $day;
                        if (isset($present_row->$dateKey)) {
                            if ($present_row->$dateKey == 'P') $total_present++;
                            elseif ($present_row->$dateKey == 'A') $total_absent++;
                        }
                    }
                    $total_days = $total_present + $total_absent;

                    $this->db->where('Month', $month_name);
                    $this->db->where('Year', $year);
                    $this->db->where('StudentId', $record['StudentId']);
                    $this->db->update('Student_Monthly_Attendance_Mst', [
                        'Total_Days' => $total_days,
                        'Total_Present' => $total_present,
                        'Total_Absent' => $total_absent
                    ]);
                } else {
                    // Insert new record
                    $this->db->insert('Student_Monthly_Attendance_Mst', $data_insert);
                }

                if ($this->db->affected_rows() > 0) {
                    $success_count++;
                }
            }

            return ($success_count == count($records)) ? 1 : 0;
        } else {
            redirect('Auth', 'refresh');
        }
    }

    public function Get_Student_Attendance_Report($CompanyCode, $LocationCode, $Course_type, $Batch, $Department, $Course_name, $Semester,$Section,$Date)
    {

        $sql = "SELECT * from Student_Hour_Attendance_Mst where 
    Ccode = '$CompanyCode'
    AND Lcode = '$LocationCode'
    AND CourseType = '$Course_type'
    AND Batch = '$Batch'
    AND Department = '$Department'
    AND Course = '$Course_name'
    AND Semester = '$Semester'
    AND Section = '$Section'
    AND Date = '$Date'";

    // echo "<pre>";print_r($sql);exit;
        $query = $this->db->query($sql);
        return $query->result();

    }


public function Get_Department_Attendance_Summary(
    $CompanyCode,
    $LocationCode,
    $Date,
    $Department = null
) {
    $day   = (int) date('d', strtotime($Date));
    $month = date('F', strtotime($Date));
    $year  = date('Y', strtotime($Date));

    $dayColumn = "D" . $day;

 $sql = "
SELECT 
    ROW_NUMBER() OVER (
        ORDER BY Department, Course, Semester, Section, Batch
    ) AS Slno,

    Department AS Department_Name,
    Course,
    Semester,
    Section,
    Batch,

    COUNT(Student_ID) AS Student_Count,

    CASE
        -- ✅ ALL EMPTY → Not-Done
        WHEN SUM(
            CASE
                WHEN ISNULL($dayColumn, '') = '' THEN 1
                ELSE 0
            END
        ) = COUNT(Student_ID)
        THEN 'Not-Done'

        -- ✅ ALL WEEK OFF → Week-Off
        WHEN SUM(
            CASE
                WHEN $dayColumn = 'W' THEN 1
                ELSE 0
            END
        ) = COUNT(Student_ID)
        THEN 'Week-Off'

        -- ✅ OTHERWISE → Done
        ELSE 'Done'
    END AS Status

FROM Month_Attendance_Mst

WHERE Ccode = ?
  AND Lcode = ?
  AND Month = ?
  AND Year = ?

  -- ✅ ONLY ACTIVE STUDENTS
  AND EXISTS (
        SELECT 1
        FROM Student_Mst S
        WHERE S.Student_ID = Month_Attendance_Mst.Student_ID
        AND S.IsActive = 'Yes'
  )
";
    $params = [$CompanyCode, $LocationCode, $month, $year];

    if ($Department !== null) {
        $sql .= " AND Department = ? ";
        $params[] = $Department;
    }

    $sql .= "
    GROUP BY Department, Course, Semester, Section, Batch
    ORDER BY Department, Course, Semester, Section, Batch
    ";

    return $this->db->query($sql, $params)->result_array();
}

}
