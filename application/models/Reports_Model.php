<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class  Reports_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }


   public function Days_Wies_Fess_List($CompanyCode, $LocationCode, $From_Date, $To_Date, $Fees_Type)
{
    $sql = "SELECT
        P.Student_ID,
        P.Student_Name,
        P.Roll_No,
        P.Department,
        P.Course,
        P.Semester,
        P.Payment_Mode,
        P.Paid_Amount,
        P.Transaction_No,
        P.Receipt_No,
        P.CreatedTime,
        S.IsActive,
        CONVERT(VARCHAR(10), P.Payment_Date, 120) AS Payment_Date
    FROM Payment_History_Mst P
    LEFT JOIN Student_Mst S
        ON S.Student_ID = P.Student_ID
        AND S.Ccode = P.Ccode
        AND S.Lcode = P.Lcode
    WHERE P.Ccode = '$CompanyCode'
    AND P.Lcode = '$LocationCode'
    AND P.Fees_Type = '$Fees_Type'
    AND CAST(P.Payment_Date AS DATE) 
        BETWEEN '$From_Date' AND '$To_Date'
    ORDER BY P.Roll_No ASC
    ";

    return $this->db->query($sql)->result();
}
	
	
    public function Days_Wies_Fess_List_Excel($CompanyCode, $LocationCode, $From_Date, $To_Date, $Fees_Type)
    {
        $sql = "
        SELECT *
        FROM Payment_History_Mst
        WHERE Ccode = ?
          AND Lcode = ?
          AND Fees_Type = ?
          AND Payment_Date >= ?
          AND Payment_Date < DATEADD(DAY, 1, ?)
        ORDER BY Payment_Date DESC
    ";

        return $this->db->query($sql, [
            $CompanyCode,
            $LocationCode,
            $Fees_Type,
            $From_Date,
            $To_Date
        ])->result();
    }

    public function Get_Student_Pending_Fees($CompanyCode, $LocationCode, $Department, $Course_Code, $Batch, $Course_Type, $Section)
    {
        $sql = "
        SELECT 
            SF.Roll_No,
            SF.Student_Name,
            SF.Semester,
            SF.Pending_Amount,
            SF.Payment_Status,

            SM.Father_Mobile,
            SM.Mother_Mobile,
            SM.Student_Mobile

        FROM Student_Fees_Mst SF
        LEFT JOIN Student_Mst SM 
            ON SF.Student_ID = SM.Student_ID

        WHERE 
            SF.Ccode = ?
            AND SF.Lcode = ?
            AND SF.Department = ?
            AND SF.Course_Code = ?
            AND SF.Batch = ?
            AND SF.Course_Type = ?
            AND SF.Section = ?
            AND SF.Payment_Status = 'Pending'
    ";

        return $this->db->query($sql, [
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Code,
            $Batch,
            $Course_Type,
            $Section
        ])->result();
    }

    public function Get_Student_Pending_Fees_Excel(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Code,
        $Batch,
        $Course_Type,
        $Section
    ) {
        $sql = "
        SELECT
           *
        FROM Student_Fees_Mst SF
        LEFT JOIN Student_Mst SM
            ON SF.Student_ID = SM.Student_ID
        WHERE
            SF.Ccode = ?
            AND SF.Lcode = ?
            AND SF.Department = ?
            AND SF.Course_Code = ?
            AND SF.Batch = ?
            AND SF.Course_Type = ?
            AND SF.Section = ?
            AND SF.Payment_Status = 'Pending'
    ";

        return $this->db->query($sql, [
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Code,
            $Batch,
            $Course_Type,
            $Section
        ])->result();
    }

public function Get_Student_Fees_Batch_Wise(
    $CompanyCode,
    $LocationCode,
    $Department,
    $Course_Type,
    $Batch,
    $From_Date,
    $To_Date
) {

    $sql = "SELECT 
        P.*,
        S.IsActive
    FROM Payment_History_Mst P
    LEFT JOIN Student_Mst S
        ON S.Student_ID = P.Student_ID
        AND S.Ccode = P.Ccode
        AND S.Lcode = P.Lcode
    WHERE P.Ccode = '$CompanyCode'
      AND P.Lcode = '$LocationCode'
      AND P.Course_Type = '$Course_Type'
      AND P.Department = '$Department'
      AND P.Batch = '$Batch'
      AND P.Payment_Date >= CAST('$From_Date' AS DATE)
      AND P.Payment_Date < DATEADD(DAY, 1, CAST('$To_Date' AS DATE))
    ORDER BY P.Roll_No ASC
    ";

    return $this->db->query($sql)->result();
}
public function Get_Fees_Balance(
    $CompanyCode,
    $LocationCode,
    $Department,
    $Course_Type,
    $Batch,
    $Course,
    $Semester,
    $Section
) {

    $Sql = "SELECT 
        F.*,
        S.IsActive,
        S.Roll_No
    FROM Student_Fees_Mst F
    LEFT JOIN Student_Mst S
        ON S.Student_ID = F.Student_ID
        AND S.Ccode = F.Ccode
        AND S.Lcode = F.Lcode
    WHERE F.Ccode = '$CompanyCode'
      AND F.Lcode = '$LocationCode'
      AND F.Course_Type = '$Course_Type'
      AND F.Department = '$Department'
      AND F.Batch = '$Batch'
      AND F.Course_Code = '$Course'
      AND F.Semester = '$Semester'
      AND F.Section = '$Section'
      AND F.Payment_Status = 'Pending'
    ORDER BY S.Roll_No ASC
    ";

    return $this->db->query($Sql)->result();
}

    public function Get_FeesType_Balance(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Course,
        $Semester,
        $Section,
        $Fees_Type
    ) {

        $Sql = "SELECT 
            F.*,
            S.IsActive
        FROM Student_Fees_Mst F
        LEFT JOIN Student_Mst S
            ON S.Student_ID = F.Student_ID
            AND S.Ccode = F.Ccode
            AND S.Lcode = F.Lcode
        WHERE F.Ccode = '$CompanyCode'
          AND F.Lcode = '$LocationCode'
          AND F.Course_Type = '$Course_Type'
          AND F.Department = '$Department'
          AND F.Batch = '$Batch'
          AND F.Course_Code = '$Course'
          AND F.Semester = '$Semester'
          AND F.Section = '$Section'
          AND F.Fees_Type = '$Fees_Type'
          AND F.Payment_Status = 'Pending'
        ORDER BY F.Roll_No ASC
    ";

        return $this->db->query($Sql)->result();
    }

    public function Student_List($CompanyCode, $LocationCode, $Department, $Course_Code, $Batch, $Course_Type, $Section)
    {
        $Sql = "SELECT * FROM Student_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department' AND Course = '$Course_Code' AND Batch = '$Batch' AND Course_Type = '$Course_Type' AND Section = '$Section' AND IsActive = 'Yes' AND Admission_Status = 'Confirm'";

        $Query = $this->db->query($Sql);
        return $Query->result();
    }
	
	
	    public function Get_TimeTable_List(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Course_Code,
        $Semester,
        $Section
    ) {
        $Sql = "SELECT 
        T.Day,

        MAX(S1.Subject_Name) AS Hour1,
        MAX(S2.Subject_Name) AS Hour2,
        MAX(S3.Subject_Name) AS Hour3,
        MAX(S4.Subject_Name) AS Hour4,
        MAX(S5.Subject_Name) AS Hour5,
        MAX(S6.Subject_Name) AS Hour6

    FROM TimeTable_Mst T

    LEFT JOIN Subject_Mst S1 ON S1.Subject_Code = T.Hour1
    LEFT JOIN Subject_Mst S2 ON S2.Subject_Code = T.Hour2
    LEFT JOIN Subject_Mst S3 ON S3.Subject_Code = T.Hour3
    LEFT JOIN Subject_Mst S4 ON S4.Subject_Code = T.Hour4
    LEFT JOIN Subject_Mst S5 ON S5.Subject_Code = T.Hour5
    LEFT JOIN Subject_Mst S6 ON S6.Subject_Code = T.Hour6

    WHERE 
        T.Ccode = '$CompanyCode'
        AND T.Lcode = '$LocationCode'
        AND T.Department = '$Department'
        AND T.Course_Type = '$Course_Type'
        AND T.Batch = '$Batch'
        AND T.Course_Code = '$Course_Code'
        AND T.Semester = '$Semester'
        AND T.Section = '$Section'

    GROUP BY T.Day
    ORDER BY CAST(REPLACE(T.Day,'Day-','') AS INT)
    ";
   
        return $this->db->query($Sql)->result();
    }
	
	    public function Faculty_Daily_Attendance_List($CompanyCode, $LocationCode, $Date)
    {
        $dateObj = new DateTime($Date);

        $year = (int) $dateObj->format('Y');
        $month = $dateObj->format('F');
        $day = (int) $dateObj->format('d');


        $dayColumn = 'DAY_' . $day;

        $Sql = "SELECT 
            Ccode,
            Lcode,
            Department,
            CatName,
            Designation,
            Faculty_ID,
            Faculty_Name,
            FinYear,
            Month,
            $dayColumn AS Today_Status
        FROM Faculty_Attendance_Mst
        WHERE 
            Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Month = '$month'
            AND FinYear = '$year'
        ORDER BY 
            Department,
            CatName,
            Designation,
            Faculty_Name
    ";

        $Query = $this->db->query($Sql);
        return $Query->result();
    }
	
	 public function Student_Daily_Absent_Report($CompanyCode, $LocationCode, $Date)
{
    $dateObj = new DateTime($Date);

    $day   = (int) $dateObj->format('d');
    $month = $dateObj->format('F');
    $year  = (int) $dateObj->format('Y');

    $dayColumn = 'D' . $day;

    $Sql = "SELECT 
        Department,
        Course,
        Section,
        Semester,
        Batch,

        COUNT(Student_ID) AS Total_Student,

        SUM(CASE WHEN $dayColumn IN ('A','AB') THEN 1 ELSE 0 END) AS Total_Absent,

        SUM(CASE WHEN $dayColumn = 'L' THEN 1 ELSE 0 END) AS Total_Late

    FROM Month_Attendance_Mst

    WHERE 
        Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
        AND Month = '$month'
        AND Year = '$year'

    GROUP BY 
        Department, Course, Section, Semester, Batch

    ORDER BY 
        Department, Course, Section, Semester, Batch";

    return $this->db->query($Sql)->result();
}
	
	 public function Student_Daily_Attendance_Report(
    $CompanyCode,
    $LocationCode,
    $Department,
    $Course_Type,
    $Batch,
    $Course_Code,
    $Section,
    $Date
) {

    /* =========================================
       STEP 1 → CHECK HOLIDAY TABLE
    ========================================= */

    $holidaySql = "
        SELECT TOP 1 Status
        FROM Holiday_Mst
        WHERE Ccode = ?
        AND Lcode = ?
        AND CAST(Date AS DATE) = ?
    ";

    $holidayQuery = $this->db->query($holidaySql, [
        $CompanyCode,
        $LocationCode,
        $Date
    ]);

    if ($holidayQuery && $holidayQuery->num_rows() > 0) {

        $holidayRow = $holidayQuery->row();

        if (isset($holidayRow->Status) &&
            strtolower(trim($holidayRow->Status)) === 'holiday') {

            return [
                [
                    'Attendance_Status' => 'Holiday',
                    'Date' => $Date
                ]
            ];
        }
    }

    /* =========================================
       STEP 2 → FETCH ATTENDANCE (WORKING DAY)
    ========================================= */

    $attendanceSql = "
        SELECT DISTINCT
            H.Student_ID,
            H.Admission_No,
            H.Roll_No,
            H.Exam_Reg_No,
            H.Student_Name,
            H.Semester,
            H.Date,
            H.H1,
            H.H2,
            H.H3,
            H.H4,
            H.H5,
            H.H6,
            H.Attendance_Status,
            H.CreatedBy,
            H.CreatedTime
        FROM Hours_Attendance_Mst H
        INNER JOIN Course_Mst C
            ON C.Ccode = H.Ccode
            AND C.Lcode = H.Lcode
            AND C.Course_Type = H.Course_Type
            AND C.Course = H.Course
            AND C.IsActive = 'Yes'
        WHERE
            H.Ccode = ?
            AND H.Lcode = ?
            AND H.Department = ?
            AND H.Course_Type = ?
            AND H.Batch = ?
            AND C.Course_Code = ?
            AND H.Section = ?
            AND CAST(H.Date AS DATE) = ?
        ORDER BY H.Roll_No
    ";

    $attendanceQuery = $this->db->query($attendanceSql, [
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Course_Code,
        $Section,
        $Date
    ]);

    if ($attendanceQuery && $attendanceQuery->num_rows() > 0) {
        return $attendanceQuery->result();
    }

    return [];
}


     public function Student_Monthly_Attendance_Report(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Course,
        $Section,
        $Month,
        $Year
    ) {

        $Sql = "SELECT
        M.Student_ID,
        M.Admission_No,
        M.Roll_No,
        M.Exam_Reg_No,
        M.Student_Name,
        M.Semester,
        M.Month,
        M.Year,
        M.Total_Present,
        M.Total_Absent,
        M.Total_Late,
        M.Working_Days,
        M.Percentage_Present,
        M.Attendance_Status,

        M.D1  AS D1,
        M.D2  AS D2,
        M.D3  AS D3,
        M.D4  AS D4,
        M.D5  AS D5,
        M.D6  AS D6,
        M.D7  AS D7,
        M.D8  AS D8,
        M.D9  AS D9,
        M.D10 AS D10,
        M.D11 AS D11,
        M.D12 AS D12,
        M.D13 AS D13,
        M.D14 AS D14,
        M.D15 AS D15,
        M.D16 AS D16,
        M.D17 AS D17,
        M.D18 AS D18,
        M.D19 AS D19,
        M.D20 AS D20,
        M.D21 AS D21,
        M.D22 AS D22,
        M.D23 AS D23,
        M.D24 AS D24,
        M.D25 AS D25,
        M.D26 AS D26,
        M.D27 AS D27,
        M.D28 AS D28,
        M.D29 AS D29,
        M.D30 AS D30,
        M.D31 AS D31

    FROM Month_Attendance_Mst M
    WHERE
        M.Ccode = '$CompanyCode'
        AND M.Lcode = '$LocationCode'
        AND M.Department = '$Department'
        AND M.Course_Type = '$Course_Type'
        AND M.Batch = '$Batch'
        AND LTRIM(RTRIM(M.Course)) = LTRIM(RTRIM('$Course'))
        AND M.Section = '$Section'
        AND M.Month = '$Month'
        AND M.Year = '$Year'
    ORDER BY M.Roll_No
    ";

        return $this->db->query($Sql)->result();
    }


  // public function Student_Semester_Attendance_Report(
    //     $CompanyCode,
    //     $LocationCode,
    //     $Department,
    //     $Course_Type,
    //     $Batch,
    //     $Course,
    //     $Section,
    //     $Semester
    // ) {

    //     $Sql = "SELECT
    //         M.Student_ID,
    //         M.Admission_No,
    //         M.Roll_No,
    //         M.Exam_Reg_No,
    //         M.Student_Name,
    //         M.Course,
    //         M.Section,
    //         M.Semester,

    //         SUM(M.Total_Present)      AS Total_Present_Day,
    //         SUM(M.Total_Absent)       AS Total_Leave_Taken,
    //         SUM(M.Working_Days)       AS Total_Day,

    //         CASE 
    //             WHEN SUM(M.Working_Days) = 0 THEN 0
    //             ELSE 
    //                 CAST(
    //                     (SUM(M.Total_Present) * 100.0 / SUM(M.Working_Days))
    //                 AS DECIMAL(5,2))
    //         END AS Attendance_Percentage

    //     FROM Month_Attendance_Mst M
    //     WHERE
    //         M.Ccode = '$CompanyCode'
    //         AND M.Lcode = '$LocationCode'
    //         AND M.Department = '$Department'
    //         AND M.Course_Type = '$Course_Type'
    //         AND M.Batch = '$Batch'
    //         AND LTRIM(RTRIM(M.Course)) = LTRIM(RTRIM('$Course'))
    //         AND M.Section = '$Section'
    //         AND M.Semester = '$Semester'

    //     GROUP BY
    //         M.Student_ID,
    //         M.Admission_No,
    //         M.Roll_No,
    //         M.Exam_Reg_No,
    //         M.Student_Name,
    //         M.Course,
    //         M.Section,
    //         M.Semester

    //     ORDER BY M.Roll_No
    // ";

    //     return $this->db->query($Sql)->result();
    // }


    public function Student_Semester_Attendance_Report(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Course,
        $Section,
        $Semester
    ) {

        $Sql = "
    SELECT
        Student_ID,
        Admission_No,
        Roll_No,
        Exam_Reg_No,
        Student_Name,
        Course,
        Section,
        Semester,

        COUNT(CASE WHEN Status IN ('P','A','AB','L','OD') THEN 1 END) AS Total_Day,

        COUNT(CASE WHEN Status IN ('P','OD') THEN 1 END) AS Total_Present_Day,

        COUNT(CASE WHEN Status IN ('A','AB') THEN 1 END) AS Total_Leave_Taken,

        CAST(
            COUNT(CASE WHEN Status IN ('P','OD') THEN 1 END) * 100.0 /
            NULLIF(COUNT(CASE WHEN Status IN ('P','A','AB','L','OD') THEN 1 END), 0)
        AS DECIMAL(5,2)) AS Attendance_Percentage

    FROM Month_Attendance_Mst

    UNPIVOT
    (
        Status FOR DayCol IN
        (D1,D2,D3,D4,D5,D6,D7,D8,D9,D10,
         D11,D12,D13,D14,D15,D16,D17,D18,D19,D20,
         D21,D22,D23,D24,D25,D26,D27,D28,D29,D30,D31)
    ) AS U

    WHERE
        Ccode = ?
        AND Lcode = ?
        AND Department = ?
        AND Course_Type = ?
        AND Batch = ?
        AND LTRIM(RTRIM(Course)) = LTRIM(RTRIM(?))
        AND Section = ?
        AND Semester = ?

    GROUP BY
        Student_ID,
        Admission_No,
        Roll_No,
        Exam_Reg_No,
        Student_Name,
        Course,
        Section,
        Semester

    ORDER BY Roll_No
    ";

        return $this->db->query($Sql, [
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Section,
            $Semester
        ])->result();
    }

	    public function Get_Concession_Amount_Report(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Course,
        $Semester,
        $Section
    ) {

        $Sql = "SELECT 
            F.*,
            S.IsActive
        FROM Student_Fees_Mst F
        LEFT JOIN Student_Mst S
            ON S.Student_ID = F.Student_ID
            AND S.Ccode = F.Ccode
            AND S.Lcode = F.Lcode
        WHERE F.Ccode = '$CompanyCode'
          AND F.Lcode = '$LocationCode'
          AND F.Course_Type = '$Course_Type'
          AND F.Department = '$Department'
          AND F.Batch = '$Batch'
          AND F.Course_Code = '$Course'
          AND F.Semester = '$Semester'
          AND F.Section = '$Section'
          AND ISNULL(F.Concession_Amount,0) > 0
        ORDER BY F.Roll_No ASC
    ";

        return $this->db->query($Sql)->result();
    }
	    public function Transaction_ID($CompanyCode, $LocationCode, $Transaction_ID)
    {

        $Sql = "SELECT * FROM Payment_History_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Transaction_No = '$Transaction_ID'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->row();
        } else {

            return 0;
        }
    }
	
	
	    public function Get_All_Student_List(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Status
    ) {


        if ($Status == "Active") {
            $IsActive = "Yes";
        } elseif ($Status == "InActive") {
            $IsActive = "No";
        } else {
            $IsActive = "";
        }

        $sql = "SELECT
                Application_No,
                Admission_No,
                Roll_No,
                Student_ID,
                FirstName AS Name,
                Course,
                Batch,
                Aadhaar_No,
                Student_Mobile,
                Student_Email,
                Department,
                Course_Type,
                IsActive,
                CreatedBy,
                CreatedTime,
                UpdatedBy,
                UpdatedTime 
            FROM Student_Mst
            WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'";

        if (!empty($Department)) {
            $sql .= " AND Department = '$Department'";
        }

        if (!empty($Course_Type)) {
            $sql .= " AND Course_Type = '$Course_Type'";
        }

        if (!empty($Batch)) {
            $sql .= " AND Batch = '$Batch'";
        }

        if (!empty($IsActive)) {
            $sql .= " AND IsActive = '$IsActive'";
        }

        $sql .= " ORDER BY Roll_No DESC";

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return 0;
        }
    }


    public function Get_Admission_Date_Wise_Students(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Admission_Date
    ) {

        $sql = "SELECT 
                Application_No,
                Admission_No,
                Roll_No,
                FirstName AS Name,
                Department,
                Course,
                Batch,
                Aadhaar_No,
                Student_Mobile,
                Student_Email,
                CreatedBy,
                CreatedTime,
                UpdatedBy,
                UpdatedTime                
            FROM Student_Mst
            WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
              AND Department = '$Department'
              AND Course_Type = '$Course_Type'
              AND Batch = '$Batch'
              AND (
                    TRY_CONVERT(DATE, Admission_Date, 105) = TRY_CONVERT(DATE, '$Admission_Date')
                 OR TRY_CONVERT(DATE, Admission_Date, 23)  = TRY_CONVERT(DATE, '$Admission_Date')
                  )
              AND Admission_Status = 'Confirm'
              AND IsActive = 'Yes'
            ORDER BY Admission_No ASC";

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return 0;
        }
    }

    public function Get_Scholarship_Type($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT DISTINCT Type FROM (
            SELECT Type FROM Management_Scholarship_Mst 
            WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'

            UNION

            SELECT Type FROM Goverment_Scholarship_Mst 
            WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'

            UNION

            SELECT Type FROM Charity_Scholarship_Mst 
            WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'
        ) AS AllTypes
        ORDER BY Type ASC
    ";

        $Query = $this->db->query($Sql);
        return $Query->result();
    }


    public function Get_Scholarship_Student_List(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Semester,
        $Scholarship_Type
    ) {

        $Sql = "SELECT 
                Student_ID,
                Roll_No,
                FirstName AS Name,
                Course,
                Department,
                Semester,
                Scholarship_Remarks,
                Charity_Amount,
                CASE 
                    WHEN Goverment_Scholarship = '$Scholarship_Type' THEN Goverment_Scholarship
                    WHEN Management_Scholarship = '$Scholarship_Type' THEN Management_Scholarship
                    WHEN Charity_Scholarship = '$Scholarship_Type' THEN Charity_Scholarship
                END AS Scholarship_Type
            FROM Student_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Department = '$Department'
            AND Course_Type = '$Course_Type'
            AND Batch = '$Batch'
            AND Semester = '$Semester'
            AND (
                Goverment_Scholarship = '$Scholarship_Type'
                OR Management_Scholarship = '$Scholarship_Type'
                OR Charity_Scholarship = '$Scholarship_Type'
            )
            AND Admission_Status = 'Confirm'
            AND IsActive = 'Yes'
            ORDER BY Student_ID ASC";

        $Query = $this->db->query($Sql);
        return $Query->result();
    }
    public function Get_Government_Scholarship_Type($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT DISTINCT Type 
            FROM Goverment_Scholarship_Mst
            WHERE Ccode = '$CompanyCode' 
            AND Lcode = '$LocationCode'
            ORDER BY Type ASC";

        $Query = $this->db->query($Sql);
        return $Query->result();
    }



    public function Get_Charity_Scholarship_Type($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT DISTINCT Type 
            FROM Charity_Scholarship_Mst
            WHERE Ccode = '$CompanyCode' 
            AND Lcode = '$LocationCode'
            ORDER BY Type ASC";

        $Query = $this->db->query($Sql);
        return $Query->result();
    }


    public function Get_Management_Scholarship_Type($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT DISTINCT Type 
            FROM Management_Scholarship_Mst
            WHERE Ccode = '$CompanyCode' 
            AND Lcode = '$LocationCode'
            ORDER BY Type ASC";

        $Query = $this->db->query($Sql);
        return $Query->result();
    }


    public function Scholarship_Student_List(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Government_Scholarship,
        $Charity_Scholarship,
        $Management_Scholarship
    ) {

        if (
            empty($Government_Scholarship) ||
            empty($Charity_Scholarship) ||
            empty($Management_Scholarship)
        ) {

            return 0;
        }

        $Sql = "SELECT 
            Student_ID,
            Roll_No,
            FirstName AS Name,
            Department,
            Course,
            Goverment_Scholarship,
            Management_Scholarship,
            Charity_Scholarship,
            Charity_Amount,
            Scholarship_Remarks
        FROM Student_Mst
        WHERE Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
        AND Department = '$Department'
        AND Course_Type = '$Course_Type'
        AND Batch = '$Batch'
        AND Admission_Status = 'Confirm'
        AND IsActive = 'Yes'
        AND Goverment_Scholarship = '$Government_Scholarship'
        AND Charity_Scholarship = '$Charity_Scholarship'
        AND Management_Scholarship = '$Management_Scholarship'
        ORDER BY FirstName ASC";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {
            return $Query->result();
        } else {
            return 0;
        }
    }

    public function Get_Faculty_List($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT *
            FROM Faculty_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            ORDER BY Faculty_ID ASC";

        $query = $this->db->query($Sql);
        return $query->result();
    }


    public function Get_Faculty_Status($CompanyCode, $LocationCode, $Status)
    {
        $Sql = "SELECT *
            FROM Faculty_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'";

        if (!empty($Status)) {

            if ($Status == 'Active') {
                $Sql .= " AND IsActive = 'Yes'";
            }

            if ($Status == 'InActive') {
                $Sql .= " AND IsActive = 'No'";
            }
        }

        $Sql .= "ORDER BY Faculty_ID ASC";

        $query = $this->db->query($Sql);
        return $query->result();
    }
	
	
	    public function Get_Hostel_Student_Report($CompanyCode, $LocationCode, $Course_Type, $Batch)
    {
        $Sql = "SELECT 
                Department,
                Application_No,
                Admission_No,
                Roll_No,
                FirstName + ' ' + ISNULL(Last_Name,'') AS Name,
                Course,
                Batch,
                Aadhaar_No,
                Student_Mobile,
                Student_Email
            FROM Student_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Hostel_Status = 'Yes'
            AND Admission_Status = 'Confirm'
            AND IsActive = 'Yes'";

        if (!empty($Course_Type)) {
            $Sql .= " AND Course_Type = '$Course_Type'";
        }

        if (!empty($Batch)) {
            $Sql .= " AND Batch = '$Batch'";
        }

        $Sql .= " ORDER BY Department ASC, Roll_No ASC";

        $Query = $this->db->query($Sql);
        return $Query->result();
    }
	
	
	    public function Insert_Transaction_Group(
        $CompanyCode,
        $LocationCode,
        $Group_Name,
        $Transaction_Type,
        $Login_User
    ) {

        $Sql_ID = "SELECT TOP 1 TG_ID 
               FROM Transaction_Group_Mst
               WHERE Ccode = '$CompanyCode'
               AND Lcode = '$LocationCode'
               ORDER BY TG_ID DESC";

        $Query_ID = $this->db->query($Sql_ID);

        if ($Query_ID->num_rows() > 0) {
            $Last_ID = $Query_ID->row()->TG_ID;
            $Number = intval(substr($Last_ID, 2)) + 1;
            $TG_ID = 'TG' . str_pad($Number, 3, '0', STR_PAD_LEFT);
        } else {
            $TG_ID = 'TG001';
        }

        $CreatedTime = date('Y-m-d H:i:s');

        $Sql = "INSERT INTO Transaction_Group_Mst
        (Ccode, Lcode, TG_ID, Group_Name, Transaction_Type, CreatedBy, CreatedTime)
        VALUES
        ('$CompanyCode',
         '$LocationCode',
         '$TG_ID',
         '$Group_Name',
         '$Transaction_Type',
         '$Login_User',
         '$CreatedTime')";

        $this->db->query($Sql);

        return [
            'TG_ID' => $TG_ID,
            'Group_Name' => $Group_Name,
            'Transaction_Type' => $Transaction_Type,
            'CreatedTime' => $CreatedTime
        ];
    }


    public function Get_Transaction_Group_List($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT TG_ID,
                   Group_Name,
                   Transaction_Type,
                   CreatedTime
            FROM Transaction_Group_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            ORDER BY CreatedTime DESC";

        $Query = $this->db->query($Sql);
        return $Query->result();
    }

    public function Delete_Transaction_Group($CompanyCode, $LocationCode, $TG_ID)
    {
        $Sql = "DELETE FROM Transaction_Group_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND TG_ID = '$TG_ID'";

        $this->db->query($Sql);

        return true;
    }
	
	        public function Get_Credit_Total($CompanyCode, $LocationCode, $Month = null)
    {
        if (empty($Month)) {

            
            $sql = "SELECT 
                    ISNULL(SUM(TRY_CAST(Paid_Amount AS DECIMAL(18,2))), 0) AS Total_Credit
                FROM Payment_History_Mst
                WHERE Ccode = '$CompanyCode'
                AND Lcode = '$LocationCode'
                AND CAST(Payment_Date AS DATE) = CAST(GETDATE() AS DATE)";

        } else {

            
            $StartDate = $Month . "-01";

            if (date('Y-m') == $Month) {

                
                $sql = "SELECT 
                        ISNULL(SUM(TRY_CAST(Paid_Amount AS DECIMAL(18,2))), 0) AS Total_Credit
                    FROM Payment_History_Mst
                    WHERE Ccode = '$CompanyCode'
                    AND Lcode = '$LocationCode'
                    AND CAST(Payment_Date AS DATE) 
                        BETWEEN '$StartDate' AND CAST(GETDATE() AS DATE)";

            } else {

                $sql = "SELECT 
                        ISNULL(SUM(TRY_CAST(Paid_Amount AS DECIMAL(18,2))), 0) AS Total_Credit
                    FROM Payment_History_Mst
                    WHERE Ccode = '$CompanyCode'
                    AND Lcode = '$LocationCode'
                    AND YEAR(Payment_Date) = YEAR('$StartDate')
                    AND MONTH(Payment_Date) = MONTH('$StartDate')";
            }
        }

        return $this->db->query($sql)->row();
    }
	
	
}
