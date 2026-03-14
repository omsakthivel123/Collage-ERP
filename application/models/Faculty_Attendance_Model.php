<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Faculty_Attendance_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function Faculty_List($CompanyCode, $LocationCode, $Date)
    {
        $dateObj = new DateTime($Date);
        $year = (int) $dateObj->format('Y');
        $month = $dateObj->format('F');

        $sql = "SELECT * FROM Faculty_Attendance_Mst 
            WHERE Ccode = '$CompanyCode' 
            AND Lcode = '$LocationCode' 
            AND Month = '$month' 
            AND FinYear = '$year'";

        // print_r($sql);
        // exit;

        $query = $this->db->query($sql);
        $result = $query->result();
        return $result;
    }

    public function Create_Month_Attendance($CompanyCode, $LocationCode, $Date)
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->db->select('*');
            $this->db->from('Faculty_Mst');
            $this->db->where('Ccode', $CompanyCode);
            $this->db->where('Lcode', $LocationCode);
            $query = $this->db->get();
            $staffMembers = $query->result();

            $current_month = date('F');
            $year = date('Y');
            $month = date('m');
            $days_in_month = date('t', strtotime("$year-$month-01"));

            foreach ($staffMembers as $staff) {
                $Faculty_ID = $staff->Faculty_ID;

                $this->db->select('*');
                $this->db->from('Faculty_Attendance_Mst');
                $this->db->where('Month', $current_month);
                $this->db->where('Faculty_ID', $Faculty_ID);
                $attendanceQuery = $this->db->get();
                $existingRecord = $attendanceQuery->row();

                if (empty($existingRecord)) {
                    $staffAttendance = array(
                        "Ccode" => $staff->Ccode,
                        "Lcode" => $staff->Lcode,
                        "Department" => $staff->Department,
                        "CatName" => $staff->CatName,
                        "Designation" => $staff->Designation,
                        "Faculty_ID" => $Faculty_ID,
                        "Faculty_Name" => $staff->FirstName,
                        "FinYear" => $year,
                        "Month" => $current_month,

                        "Total_Absent" => '',
                        "Total_Present" => '',
                        "WeekOff" => 0,
                        "createdBy" => $Session['UserName'],
                        "createdTime" => date('Y-m-d H:i:s')
                    );

                    $weekOffCount = 0;
                    $totalPresent = 0;
                    $totalAbsent = 0;
                    $WeekDays = 0;

                    for ($day = 1; $day <= $days_in_month; $day++) {
                        $date = date("$year-$month-" . str_pad($day, 2, '0', STR_PAD_LEFT));
                        $day_name = date('l', strtotime($date));
                        $day_key = "DAY_" . $day;

                        if ($day_name == 'Saturday' || $day_name == 'Sunday') {
                            $staffAttendance[$day_key] = "W";
                            $weekOffCount++;
                        } else {
                            $staffAttendance[$day_key] = "-0";
                            $WeekDays++;
                        }
                    }

                    $staffAttendance["WeekOff"] = $weekOffCount;
                    $staffAttendance["WeekDays"] = $WeekDays;

                    $staffAttendance["Goverment_Leaves"] = "";
                    $staffAttendance["Management_Leaves"] = "";

                    $this->db->insert('Faculty_Attendance_Mst', $staffAttendance);
                }
            }
        } else {

            redirect(base_url());
        }
    }

    public function Update_Attendance($CompanyCode, $LocationCode, $faculty_id, $month, $year, $column, $status)
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $sql = "SELECT * FROM Faculty_Attendance_Mst WHERE 
 Ccode = '$CompanyCode' AND 
 Lcode = '$LocationCode' AND 
 Faculty_ID = '$faculty_id' AND 
 Month = '$month' AND 
 FinYear = '$year'";
            $sql1 = $this->db->query($sql);
            $q = $sql1->num_rows();

            if ($q == 1) {
                $Date = $column;

                $sql = "UPDATE Faculty_Attendance_Mst 
 SET $Date = '$status' 
 WHERE Faculty_ID = '$faculty_id' 
 AND Month = '$month'
 AND Ccode = '$CompanyCode'
 AND Lcode = '$LocationCode'";
                $this->db->query($sql);

                $total_present = 0;
                $total_absent = 0;

                for ($i = 1; $i <= 31; $i++) {
                    $day_column = "DAY_" . $i;
                    $this->db->select($day_column);
                    $this->db->from('Faculty_Attendance_Mst');
                    $this->db->where('Faculty_ID', $faculty_id);
                    $this->db->where('Month', $month);
                    $this->db->where('Ccode', $CompanyCode);
                    $this->db->where('Lcode', $LocationCode);
                    $query = $this->db->get();
                    $result = $query->row();

                    if ($result->$day_column == 'P') {
                        $total_present++;
                    } elseif ($result->$day_column == 'A') {
                        $total_absent++;
                    }
                }

                $sql = "UPDATE Faculty_Attendance_Mst 
 SET Total_Present = '$total_present', 
 Total_Absent = '$total_absent' 
 WHERE Faculty_ID = '$faculty_id' 
 AND Month = '$month'
 AND Ccode = '$CompanyCode'
 AND Lcode = '$LocationCode'";
                $this->db->query($sql);
            }

            return 1;
        } else {

            redirect(base_url());
        }
    }

    public function Get_Staff_List($CompanyCode, $LocationCode)
    {
        $sql = "SELECT 
                Department,
                CatName,
                Faculty_ID,
                Title,
                FirstName,
                Initial
            FROM Faculty_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND IsActive = 'Yes'
            ORDER BY 
                Department ASC,
                CASE 
                    WHEN CatName = 'Teaching' THEN 1
                    WHEN CatName = 'Non-Teaching' THEN 2
                    ELSE 3
                END,
                FirstName ASC";

        return $this->db->query($sql)->result();
    }





    public function Update_Working_Hours(
        $CompanyCode,
        $LocationCode,
        $Faculty_ID,
        $In_Time,
        $Out_Time,
        $Total_Hours,
        $Status,
        $Remark,
        $Date,
        $UserName
    ) {

        $Date = date('Y-m-d', strtotime($Date));

        $day = date('j', strtotime($Date));
        $month = date('F', strtotime($Date));
        $year = date('Y', strtotime($Date));

        $dayColumn = "DAY_" . $day;




        $this->db->query("UPDATE Faculty_Working_Hours_Mst
        SET 
            In_Time = '$In_Time',
            Out_Time = '$Out_Time',
            Total_Hours = '$Total_Hours',
            Status = '$Status',
            Remark = '$Remark',
            UpdatedBy = '$UserName',
            UpdatedTime = GETDATE()
        WHERE Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
        AND Faculty_ID = '$Faculty_ID'
        AND CONVERT(DATE, Date) = '$Date'
    ");



        $monthlyStatus = null;

        if ($Status == 'PR') {
            $monthlyStatus = 'P';
        } elseif ($Status == 'AB') {
            $monthlyStatus = 'A';
        } elseif ($Status == 'OD') {
            $monthlyStatus = 'OD';
        } elseif ($Status == 'CL') {
            $monthlyStatus = 'CL';
        }



        if ($monthlyStatus !== null) {

            $this->db->query("UPDATE Faculty_Attendance_Mst
            SET $dayColumn = '$monthlyStatus',
                UpdatedBy = '$UserName',
                UpdatedTime = GETDATE()
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Faculty_ID = '$Faculty_ID'
            AND Month = '$month'
            AND FinYear = '$year'
        ");
        }

        return true;
    }


    public function Prepare_And_Get_Attendance(
        $CompanyCode,
        $LocationCode,
        $Date,
        $UserName
    ) {

        $Date = date('Y-m-d', strtotime($Date));
        $day = date('j', strtotime($Date));
        $month = date('F', strtotime($Date));
        $year = date('Y', strtotime($Date));
        $dayColumn = "DAY_" . $day;

        $monthNumber = date('m', strtotime($Date));
        $days_in_month = cal_days_in_month(CAL_GREGORIAN, $monthNumber, $year);

        $this->db->trans_start();


        $dayColumns = "";
        $dayValues = "";

        for ($d = 1; $d <= 31; $d++) {

            $column = "DAY_" . $d;
            $dayColumns .= ", $column";

            if ($d <= $days_in_month) {

                $checkDate = date('Y-m-d', mktime(0, 0, 0, $monthNumber, $d, $year));
                $dayName = date('l', strtotime($checkDate));

                if ($dayName == 'Saturday' || $dayName == 'Sunday') {
                    $dayValues .= ", 'H'";
                } else {
                    $dayValues .= ", ''";
                }

            } else {
                $dayValues .= ", ''";
            }
        }

        $this->db->query("INSERT INTO Faculty_Attendance_Mst (
        Ccode, Lcode, Department, CatName,Designation,
        Faculty_ID, Faculty_Name,
        FinYear, Month
        $dayColumns,
        CreatedBy, CreatedTime
    )
    SELECT 
        FM.Ccode,
        FM.Lcode,
        FM.Department,
        FM.CatName,
        FM.Designation,
        FM.Faculty_ID,
        FM.FirstName,
        '$year',
        '$month'
        $dayValues,
        '$UserName',
        GETDATE()
    FROM Faculty_Mst FM
    WHERE FM.Ccode='$CompanyCode'
    AND FM.Lcode='$LocationCode'
    AND FM.IsActive='Yes'
    AND NOT EXISTS (
        SELECT 1 FROM Faculty_Attendance_Mst FA
        WHERE FA.Ccode=FM.Ccode
        AND FA.Lcode=FM.Lcode
        AND FA.Faculty_ID=FM.Faculty_ID
        AND FA.Month='$month'
        AND FA.FinYear='$year'
    )");



        for ($d = 1; $d <= $days_in_month; $d++) {

            $checkDate = date('Y-m-d', mktime(0, 0, 0, $monthNumber, $d, $year));
            $column = "DAY_" . $d;
            $dayName = date('l', strtotime($checkDate));

            $holidayCheck = $this->db->query("
            SELECT Status
            FROM Holiday_Mst
            WHERE Ccode='$CompanyCode'
            AND Lcode='$LocationCode'
            AND Date='$checkDate'
        ")->row();

            if ($holidayCheck && $holidayCheck->Status == 'Holiday') {


                $this->db->query("
                UPDATE Faculty_Attendance_Mst
                SET $column='H'
                WHERE Ccode='$CompanyCode'
                AND Lcode='$LocationCode'
                AND Month='$month'
                AND FinYear='$year'
            ");

            } else {


                if ($dayName != 'Saturday' && $dayName != 'Sunday') {


                    $workingExists = $this->db->query("
                    SELECT 1
                    FROM Faculty_Working_Hours_Mst
                    WHERE Ccode='$CompanyCode'
                    AND Lcode='$LocationCode'
                    AND CONVERT(DATE,Date)='$checkDate'
                ")->row();

                    if ($workingExists) {


                        $this->db->query("
                        UPDATE Faculty_Attendance_Mst
                        SET $column='P'
                        WHERE Ccode='$CompanyCode'
                        AND Lcode='$LocationCode'
                        AND Month='$month'
                        AND FinYear='$year'
                    ");

                    } else {


                        $this->db->query("
                        UPDATE Faculty_Attendance_Mst
                        SET $column=''
                        WHERE Ccode='$CompanyCode'
                        AND Lcode='$LocationCode'
                        AND Month='$month'
                        AND FinYear='$year'
                        AND $column='H'
                    ");
                    }
                }
            }
        }


        $todayHoliday = $this->db->query("SELECT Status
        FROM Holiday_Mst
        WHERE Ccode='$CompanyCode'
        AND Lcode='$LocationCode'
        AND Date='$Date'
    ")->row();

        if ($todayHoliday && $todayHoliday->Status == 'Holiday') {

            $this->db->query("
            UPDATE Faculty_Attendance_Mst
            SET $dayColumn='H',
                UpdatedBy='$UserName',
                UpdatedTime=GETDATE()
            WHERE Ccode='$CompanyCode'
            AND Lcode='$LocationCode'
            AND Month='$month'
            AND FinYear='$year'
        ");

            $this->Recalculate_Month_Totals($CompanyCode, $LocationCode, $month, $year);
            $this->db->trans_complete();
            return [];
        }

        $this->db->query("INSERT INTO Faculty_Working_Hours_Mst (
        Ccode, Lcode, Department, CatName,Designation,
        Faculty_ID, Title, Initial, Faculty_Name,
        In_Time, Out_Time, Total_Hours,
        Date, Status, Day_Count, Remark,
        CreatedBy, CreatedTime
    )
    SELECT
        FM.Ccode,
        FM.Lcode,
        FM.Department,
        FM.CatName,
        FM.Designation,
        FM.Faculty_ID,
        FM.Title,
        FM.Initial,
        FM.FirstName,
        '08:30',
        '15:00',
        '06:30:00',
        '$Date',
        'PR',
        '1.00',
        '',
        '$UserName',
        GETDATE()
    FROM Faculty_Mst FM
    WHERE FM.Ccode='$CompanyCode'
    AND FM.Lcode='$LocationCode'
    AND FM.IsActive='Yes'
    AND NOT EXISTS (
        SELECT 1 FROM Faculty_Working_Hours_Mst FWH
        WHERE FWH.Ccode=FM.Ccode
        AND FWH.Lcode=FM.Lcode
        AND FWH.Faculty_ID=FM.Faculty_ID
        AND CONVERT(DATE,FWH.Date)='$Date'
    )");


        $this->db->query("UPDATE Faculty_Attendance_Mst
        SET $dayColumn='P',
            UpdatedBy='$UserName',
            UpdatedTime=GETDATE()
        WHERE Ccode='$CompanyCode'
        AND Lcode='$LocationCode'
        AND Month='$month'
        AND FinYear='$year'
        AND $dayColumn=''
    ");

        $this->Recalculate_Month_Totals($CompanyCode, $LocationCode, $month, $year);

        $this->db->trans_complete();

        return $this->db->query("SELECT FWH.*, FM.FirstName, FM.Initial, FM.Title
        FROM Faculty_Working_Hours_Mst FWH
        INNER JOIN Faculty_Mst FM
            ON FM.Faculty_ID = FWH.Faculty_ID
        WHERE FWH.Ccode='$CompanyCode'
        AND FWH.Lcode='$LocationCode'
        AND CONVERT(DATE,FWH.Date)='$Date'
        ORDER BY FWH.Department,
        CASE 
            WHEN FWH.CatName='Teaching' THEN 1
            WHEN FWH.CatName='Non-Teaching' THEN 2
            ELSE 3
        END
    ")->result();
    }


    private function Recalculate_Month_Totals($CompanyCode, $LocationCode, $month, $year)
    {
        $facultyList = $this->db->query("SELECT Faculty_ID 
        FROM Faculty_Attendance_Mst
        WHERE Ccode='$CompanyCode'
        AND Lcode='$LocationCode'
        AND Month='$month'
        AND FinYear='$year'
    ")->result();

        foreach ($facultyList as $faculty) {

            $record = $this->db->query("SELECT * 
            FROM Faculty_Attendance_Mst
            WHERE Ccode='$CompanyCode'
            AND Lcode='$LocationCode'
            AND Month='$month'
            AND FinYear='$year'
            AND Faculty_ID='{$faculty->Faculty_ID}'
        ")->row();

            $totalPresent = 0;
            $totalAbsent = 0;
            $weekOff = 0;
            $weekDays = 0;

            for ($i = 1; $i <= 31; $i++) {

                $col = "DAY_" . $i;

                if (!isset($record->$col))
                    continue;

                $val = $record->$col;

                
                $date = $year . '-' . $month . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);

                if (!strtotime($date))
                    continue;

                $dayOfWeek = date('N', strtotime($date)); 

               
                if ($dayOfWeek == 6 || $dayOfWeek == 7) {

                    if ($val == 'W') {
                        $weekDays++; 
                    } else {
                        $weekOff++;
                    }

                } else {
                    $weekDays++;
                }

                if ($val == 'P') {
                    $totalPresent++;
                } elseif ($val == 'A') {
                    $totalAbsent++;
                }
            }

            $this->db->query("UPDATE Faculty_Attendance_Mst
            SET Total_Present='$totalPresent',
                Total_Absent='$totalAbsent',
                WeekDays='$weekDays',
                WeekOff='$weekOff'
            WHERE Ccode='$CompanyCode'
            AND Lcode='$LocationCode'
            AND Month='$month'
            AND FinYear='$year'
            AND Faculty_ID='{$faculty->Faculty_ID}'
        ");
        }
    }



    public function Check_Working_Day($CompanyCode, $LocationCode, $Date)
    {
        $Date = date('Y-m-d', strtotime($Date));

        $sql = "SELECT Status, Working_Day
            FROM Holiday_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Date = '$Date'";

        return $this->db->query($sql)->row();
    }

    public function Attendance_List($CompanyCode, $LocationCode, $User_ID)
    {
        $sql = "SELECT 
                FWH.Department,
                FWH.CatName,
                FWH.Designation,
                FWH.Faculty_ID,
                FWH.Title,
                FWH.Initial,
                FWH.Faculty_Name,
                FWH.In_Time,
                FWH.Out_Time,
                FWH.Total_Hours,
                FWH.Date,
                FWH.Status,
                FWH.Remark,
                FWH.Day_Count
            FROM Faculty_Working_Hours_Mst FWH
            INNER JOIN Faculty_Mst FM 
                ON FM.Faculty_ID = FWH.Faculty_ID
            WHERE FWH.Ccode = '$CompanyCode'
            AND FWH.Lcode = '$LocationCode'
            AND FM.MobileNo = '$User_ID'
            AND MONTH(FWH.Date) = MONTH(GETDATE())
            AND YEAR(FWH.Date) = YEAR(GETDATE())
            ORDER BY 
                FWH.Department ASC,
                CASE 
                    WHEN FWH.CatName = 'Teaching' THEN 1
                    WHEN FWH.CatName = 'Non-Teaching' THEN 2
                    ELSE 3
                END,
                FWH.Faculty_Name ASC,
                FWH.Date ASC";

        return $this->db->query($sql)->result();
    }

    public function Get_Staff_Attendance_By_Month($CompanyCode, $LocationCode, $User_ID, $Month, $Year)
    {
        $sql = "SELECT 
                FWH.Department,
                FWH.CatName,
                FWH.Designation,
                FWH.Faculty_ID,
                FWH.Title,
                FWH.Initial,
                FWH.Faculty_Name,
                FWH.In_Time,
                FWH.Out_Time,
                FWH.Total_Hours,
                FWH.Date,
                FWH.Status,
                FWH.Remark,
                FWH.Day_Count
            FROM Faculty_Working_Hours_Mst FWH
            INNER JOIN Faculty_Mst FM
                ON FM.Faculty_ID = FWH.Faculty_ID
            WHERE FWH.Ccode = '$CompanyCode'
            AND FWH.Lcode = '$LocationCode'
            AND FM.MobileNo = '$User_ID'
            AND MONTH(FWH.Date) = '$Month'
            AND YEAR(FWH.Date) = '$Year'
            ORDER BY 
                FWH.Department ASC,
                CASE 
                    WHEN FWH.CatName = 'Teaching' THEN 1
                    WHEN FWH.CatName = 'Non-Teaching' THEN 2
                    ELSE 3
                END,
                FWH.Faculty_Name ASC,
                FWH.Date ASC";

        return $this->db->query($sql)->result();
    }


    public function Faculty_Monthly_Attendance_Report(
        $CompanyCode,
        $LocationCode,
        $Month,
        $Year
    ) {

        $Sql = "SELECT
        FA.Faculty_ID,
        FA.Faculty_Name,
        FA.Department,
        FA.CatName,
        FA.Designation,
        FA.FinYear,
        FA.Month,

        FA.DAY_1  AS D1,
        FA.DAY_2  AS D2,
        FA.DAY_3  AS D3,
        FA.DAY_4  AS D4,
        FA.DAY_5  AS D5,
        FA.DAY_6  AS D6,
        FA.DAY_7  AS D7,
        FA.DAY_8  AS D8,
        FA.DAY_9  AS D9,
        FA.DAY_10 AS D10,
        FA.DAY_11 AS D11,
        FA.DAY_12 AS D12,
        FA.DAY_13 AS D13,
        FA.DAY_14 AS D14,
        FA.DAY_15 AS D15,
        FA.DAY_16 AS D16,
        FA.DAY_17 AS D17,
        FA.DAY_18 AS D18,
        FA.DAY_19 AS D19,
        FA.DAY_20 AS D20,
        FA.DAY_21 AS D21,
        FA.DAY_22 AS D22,
        FA.DAY_23 AS D23,
        FA.DAY_24 AS D24,
        FA.DAY_25 AS D25,
        FA.DAY_26 AS D26,
        FA.DAY_27 AS D27,
        FA.DAY_28 AS D28,
        FA.DAY_29 AS D29,
        FA.DAY_30 AS D30,
        FA.DAY_31 AS D31,

        FA.Total_Present,
        FA.Total_Absent,
        FA.WeekDays,
        FA.WeekOff,
        FA.Management_Leaves,
        FA.Goverment_Leaves

    FROM Faculty_Attendance_Mst FA

    INNER JOIN Faculty_Mst FM
        ON FM.Faculty_ID = FA.Faculty_ID
        AND FM.Ccode = FA.Ccode
        AND FM.Lcode = FA.Lcode

    WHERE
        FA.Ccode = '$CompanyCode'
        AND FA.Lcode = '$LocationCode'
        AND FA.Month = '$Month'
        AND FA.FinYear = '$Year'
        AND FM.IsActive = 'Yes'

    ORDER BY FA.Faculty_Name
    ";

        return $this->db->query($Sql)->result();
    }
}
