<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class Student_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    public function getFeedbackRights($Ccode, $Lcode)
{
    return $this->db
        ->select('Student_Feedback_Entry')
        ->where('Ccode', $Ccode)
        ->where('Lcode', $Lcode)
        ->get('User_Rights_Settings')
        ->row();
}
    public function FeedBack_Semester($CompanyCode, $LocationCode, $Student_ID)
    {
        $sql = "SELECT DISTINCT SM.Semester
            FROM Semester_Mst SM
            INNER JOIN Student_Mst ST 
                ON ST.Course_Type = SM.Course_Type
            WHERE ST.Ccode = '$CompanyCode'
              AND ST.Lcode = '$LocationCode'
              AND ST.Student_ID = '$Student_ID'
            ORDER BY SM.Semester";

        $query = $this->db->query($sql);

        return $query->result();
    }



    public function FeedBack_Subjects($CompanyCode, $LocationCode, $Batch, $Department, $Course, $Section, $Semester)
    {
        $sql = "SELECT DISTINCT Subject_Code, Subject_Name
            FROM Course_Instructor_Mst
            WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
              AND Batch = '$Batch'
              AND Department = '$Department'
              AND Course = '$Course'
              AND Section = '$Section'
              AND Semester = '$Semester'
              AND Status = 'Active'
            ORDER BY Subject_Name";

        $query = $this->db->query($sql);
        return $query->result();
    }

    public function FeedBack_Staff($CompanyCode, $LocationCode, $Batch, $Department, $Course, $Section, $Semester, $Subject_Code)
    {
        $sql = "SELECT DISTINCT Faculty_ID, Faculty_Name
            FROM Course_Instructor_Mst
            WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
              AND Batch = '$Batch'
              AND Department = '$Department'
              AND Course = '$Course'
              AND Section = '$Section'
              AND Semester = '$Semester'
              AND Subject_Code = '$Subject_Code'
              AND Status = 'Active'";

        $query = $this->db->query($sql);

        return $query->result();
    }

    public function Get_Feedback_Questions(
        $CompanyCode,
        $LocationCode,
        $Batch,
        $Course,
        $Section,
        $Semester,
        $Subject_Code,
        $Faculty_ID,
        $Student_ID
    ) {


        $totalRow = $this->db->query("SELECT COUNT(*) AS Total
        FROM Question_Mst
        WHERE Ccode = '$CompanyCode'
          AND Lcode = '$LocationCode'
    ")->row();

        $Total_Questions = $totalRow ? $totalRow->Total : 0;



        $answeredRow = $this->db->query("SELECT COUNT(DISTINCT Question) AS Answered
        FROM FeedBack_Mst
        WHERE Ccode = '$CompanyCode'
          AND Lcode = '$LocationCode'
          AND Batch = '$Batch'
          AND Course = '$Course'
          AND Section = '$Section'
          AND Semester = '$Semester'
          AND Subject_Code = '$Subject_Code'
          AND Faculty_ID = '$Faculty_ID'
          AND Student_ID = '$Student_ID'
    ")->row();

        $Answered_Count = $answeredRow ? $answeredRow->Answered : 0;


        if ($Answered_Count >= $Total_Questions && $Total_Questions > 0) {

            return [
                'already' => true
            ];
        }

        $sql = "SELECT Subject, Question
            FROM Question_Mst
            WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
            ORDER BY 
                CASE 
                    WHEN Subject = 'Subject' THEN 1
                    WHEN Subject = 'Subject Instructor' THEN 2
                    ELSE 3
                END,
                Question ASC";

        $query = $this->db->query($sql);

        return [
            'already' => false,
            'data' => $query->result()
        ];
    }

    public function Save_Feedback(
        $CompanyCode,
        $LocationCode,
        $Batch,
        $Course,
        $Section,
        $Semester,
        $Subject_Code,
        $Faculty_ID,
        $Student_ID,
        $Student_Name,
        $Feedback
    ) {


        $alreadySubmitted = $this->db->query("SELECT TOP 1 Student_ID
        FROM FeedBack_Mst
        WHERE Ccode = '$CompanyCode'
          AND Lcode = '$LocationCode'
          AND Batch = '$Batch'
          AND Course = '$Course'
          AND Section = '$Section'
          AND Semester = '$Semester'
          AND Subject_Code = '$Subject_Code'
          AND Faculty_ID = '$Faculty_ID'
          AND Student_ID = '$Student_ID'
    ")->row();

        if ($alreadySubmitted) {
            return [
                'status' => false,
                'message' => 'Your Feedback was Already Submitted'
            ];
        }


        $stu = $this->db->query("SELECT Course_Type, Department
    FROM Student_Mst 
    WHERE Student_ID = '$Student_ID'
      AND Batch = '$Batch'
      AND Course = '$Course'
")->row();

        $Course_Type = $stu ? $stu->Course_Type : '';
        $Department = $stu ? $stu->Department : '';

        $sub = $this->db->query("SELECT TOP 1 Subject_Name 
        FROM Course_Instructor_Mst 
        WHERE Subject_Code = '$Subject_Code'
    ")->row();

        $Subject_Name = $sub ? $sub->Subject_Name : '';


        $fac = $this->db->query("SELECT TOP 1 Faculty_Name 
        FROM Course_Instructor_Mst 
        WHERE Faculty_ID = '$Faculty_ID'
    ")->row();

        $Faculty_Name = $fac ? $fac->Faculty_Name : '';


        foreach ($Feedback as $row) {

            $Question_Text = isset($row['Question']) ? $row['Question'] : '';
            $Rating = isset($row['Rating']) ? $row['Rating'] : '';

            $Excellent = 0;
            $Very_Good = 0;
            $Good = 0;
            $Average = 0;
            $Below_Average = 0;

            if ($Rating == 'Excellent') {
                $Excellent = 100;
            } elseif ($Rating == 'Very_Good') {
                $Very_Good = 80;
            } elseif ($Rating == 'Good') {
                $Good = 60;
            } elseif ($Rating == 'Average') {
                $Average = 40;
            } elseif ($Rating == 'Below_Average') {
                $Below_Average = 20;
            }

            $sql = "INSERT INTO FeedBack_Mst
            (
                Ccode, Lcode,
                Student_ID, Student_Name,
                Course_Type, Batch, Department, Course, Section, Semester,
                Subject_Code, Subject_Name,
                Faculty_ID, Faculty_Name,
                Question,
                Excellent, Very_Good, Good, Average, Below_Average,
                CreatedBy, CreatedTime
            )
            VALUES
            (
                '$CompanyCode', '$LocationCode',
                '$Student_ID', '$Student_Name',
                '$Course_Type', '$Batch', '$Department', '$Course', '$Section', '$Semester',
                '$Subject_Code', '$Subject_Name',
                '$Faculty_ID', '$Faculty_Name',
                '$Question_Text',
                '$Excellent', '$Very_Good', '$Good', '$Average', '$Below_Average',
                '$Student_ID', GETDATE()
            )
        ";

            $this->db->query($sql);
        }

        return [
            'status' => true,
            'message' => 'Feedback Saved Successfully'
        ];
    }

    public function Get_Feedback_Report(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Course_Code,
        $Section,
        $Semester,
        $View_Type
    ) {


        $courseRow = $this->db->query("SELECT Course
        FROM Course_Mst
        WHERE Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
        AND Course_Code = '$Course_Code'
    ")->row();

        $Course = $courseRow ? $courseRow->Course : '';



        $studentRow = $this->db->query("SELECT COUNT(*) AS Total_Student
        FROM Student_Mst
        WHERE Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
        AND Department = '$Department'
        AND Course_Type = '$Course_Type'
        AND Batch = '$Batch'
        AND Course = '$Course'
        AND Section = '$Section'
        AND Admission_Status = 'Confirm'
        AND IsActive = 'Yes'
    ")->row();

        $Total_Student = $studentRow ? $studentRow->Total_Student : 0;



        if ($View_Type == "Overall") {

            $sql = "SELECT 
        F.Subject_Name,
        Q.Subject,
        Q.Question,

        ISNULL(SUM(CASE WHEN F.Excellent = 100 THEN 1 ELSE 0 END),0) AS Excellent_Count,
        ISNULL(SUM(CASE WHEN F.Very_Good = 80 THEN 1 ELSE 0 END),0) AS VeryGood_Count,
        ISNULL(SUM(CASE WHEN F.Good = 60 THEN 1 ELSE 0 END),0) AS Good_Count,
        ISNULL(SUM(CASE WHEN F.Average = 40 THEN 1 ELSE 0 END),0) AS Average_Count,
        ISNULL(SUM(CASE WHEN F.Below_Average = 20 THEN 1 ELSE 0 END),0) AS BelowAverage_Count,
        COUNT(*) AS Total_Answers,
        COUNT(DISTINCT F.Student_ID) AS Respondent

    FROM FeedBack_Mst F

    INNER JOIN Question_Mst Q
        ON Q.Question = F.Question
        AND Q.Ccode = F.Ccode
        AND Q.Lcode = F.Lcode

    WHERE F.Ccode = '$CompanyCode'
    AND F.Lcode = '$LocationCode'
    AND F.Department = '$Department'
    AND F.Course_Type = '$Course_Type'
    AND F.Batch = '$Batch'
    AND F.Course = '$Course'
    AND F.Section = '$Section'
    AND F.Semester = '$Semester'

    GROUP BY F.Subject_Name, Q.Subject, Q.Question, Q.CreatedTime

    ORDER BY 
        CASE 
            WHEN Q.Subject = 'Subject' THEN 1
            WHEN Q.Subject = 'Subject Instructor' THEN 2
        END,
        Q.CreatedTime ASC";

            $query = $this->db->query($sql);
            $result = $query->result();
        }


        if ($View_Type == "Subject") {

            $sql = "SELECT 
            F.Subject_Name AS Question,

            SUM(CASE WHEN F.Excellent = 100 THEN 1 ELSE 0 END) AS Excellent_Count,
            SUM(CASE WHEN F.Very_Good = 80 THEN 1 ELSE 0 END) AS VeryGood_Count,
            SUM(CASE WHEN F.Good = 60 THEN 1 ELSE 0 END) AS Good_Count,
            SUM(CASE WHEN F.Average = 40 THEN 1 ELSE 0 END) AS Average_Count,
            SUM(CASE WHEN F.Below_Average = 20 THEN 1 ELSE 0 END) AS BelowAverage_Count,
            COUNT(*) AS Total_Answers,
            COUNT(DISTINCT F.Student_ID) AS Respondent

        FROM FeedBack_Mst F

        WHERE F.Ccode = '$CompanyCode'
        AND F.Lcode = '$LocationCode'
        AND F.Department = '$Department'
        AND F.Course_Type = '$Course_Type'
        AND F.Batch = '$Batch'
        AND F.Course = '$Course'
        AND F.Section = '$Section'
        AND F.Semester = '$Semester'
        AND F.Question IN (
            SELECT Question FROM Question_Mst WHERE Subject = 'Subject'
        )

        GROUP BY F.Subject_Name
        ORDER BY F.Subject_Name ASC";

            $query = $this->db->query($sql);
            $result = $query->result();
        }



        if ($View_Type == "Staff") {

            $sql = "SELECT 
            F.Faculty_Name,
            F.Subject_Name AS Question,

            SUM(CASE WHEN F.Excellent = 100 THEN 1 ELSE 0 END) AS Excellent_Count,
            SUM(CASE WHEN F.Very_Good = 80 THEN 1 ELSE 0 END) AS VeryGood_Count,
            SUM(CASE WHEN F.Good = 60 THEN 1 ELSE 0 END) AS Good_Count,
            SUM(CASE WHEN F.Average = 40 THEN 1 ELSE 0 END) AS Average_Count,
            SUM(CASE WHEN F.Below_Average = 20 THEN 1 ELSE 0 END) AS BelowAverage_Count,
            COUNT(*) AS Total_Answers,
            COUNT(DISTINCT F.Student_ID) AS Respondent

        FROM FeedBack_Mst F

        WHERE F.Ccode = '$CompanyCode'
        AND F.Lcode = '$LocationCode'
        AND F.Department = '$Department'
        AND F.Course_Type = '$Course_Type'
        AND F.Batch = '$Batch'
        AND F.Course = '$Course'
        AND F.Section = '$Section'
        AND F.Semester = '$Semester'
        AND F.Question IN (
            SELECT Question FROM Question_Mst WHERE Subject = 'Subject Instructor'
        )

        GROUP BY F.Faculty_Name, F.Subject_Name
        ORDER BY F.Faculty_Name ASC";

            $query = $this->db->query($sql);
            $result = $query->result();
        }



        foreach ($result as $row) {

            if ($View_Type == "Overall") {


                $divisor = $row->Respondent > 0 ? $row->Respondent : 1;

            } else {


                $Total_Answers =
                    $row->Excellent_Count +
                    $row->VeryGood_Count +
                    $row->Good_Count +
                    $row->Average_Count +
                    $row->BelowAverage_Count;

                $divisor = $Total_Answers > 0 ? $Total_Answers : 1;
            }

            $row->P_Excellent = round(($row->Excellent_Count / $divisor) * 100);
            $row->P_VeryGood = round(($row->VeryGood_Count / $divisor) * 100);
            $row->P_Good = round(($row->Good_Count / $divisor) * 100);
            $row->P_Average = round(($row->Average_Count / $divisor) * 100);
            $row->P_BelowAverage = round(($row->BelowAverage_Count / $divisor) * 100);

            $row->Total_Student = $Total_Student;
        }

        return $result;
    }


    public function Get_Feedback_Report_CI(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Course,
        $Section,
        $Semester
    ) {

        $studentRow = $this->db->query("SELECT COUNT(*) AS Total_Student
        FROM Student_Mst
        WHERE Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
        AND Department = '$Department'
        AND Course_Type = '$Course_Type'
        AND Batch = '$Batch'
        AND Course = '$Course'
        AND Section = '$Section'
        AND Admission_Status = 'Confirm'
        AND IsActive = 'Yes'
    ")->row();

        $Total_Student = $studentRow ? $studentRow->Total_Student : 0;



        $sql = "SELECT 
            CI.Subject_Name,

            ISNULL(SUM(CASE WHEN F.Excellent = 100 THEN 1 ELSE 0 END),0) AS Excellent_Count,
            ISNULL(SUM(CASE WHEN F.Very_Good = 80 THEN 1 ELSE 0 END),0) AS VeryGood_Count,
            ISNULL(SUM(CASE WHEN F.Good = 60 THEN 1 ELSE 0 END),0) AS Good_Count,
            ISNULL(SUM(CASE WHEN F.Average = 40 THEN 1 ELSE 0 END),0) AS Average_Count,
            ISNULL(SUM(CASE WHEN F.Below_Average = 20 THEN 1 ELSE 0 END),0) AS BelowAverage_Count,

            COUNT(DISTINCT F.Student_ID) AS Respondent

        FROM Course_Instructor_Mst CI

        LEFT JOIN FeedBack_Mst F
            ON F.Subject_Code = CI.Subject_Code
            AND F.Semester = '$Semester'
            AND F.Batch = '$Batch'
            AND F.Section = '$Section'
            AND F.Course = '$Course'
            AND F.Department = '$Department'
            AND F.Ccode = '$CompanyCode'
            AND F.Lcode = '$LocationCode'

        WHERE CI.Ccode = '$CompanyCode'
        AND CI.Lcode = '$LocationCode'
        AND CI.Batch = '$Batch'
        AND CI.Course = '$Course'
        AND CI.Section = '$Section'
        AND CI.Semester = '$Semester'

        GROUP BY CI.Subject_Name
        ORDER BY CI.Subject_Name ASC
    ";

        $result = $this->db->query($sql)->result();

        foreach ($result as $row) {

            $Total_Answers =
                $row->Excellent_Count +
                $row->VeryGood_Count +
                $row->Good_Count +
                $row->Average_Count +
                $row->BelowAverage_Count;

            $divisor = $Total_Answers > 0 ? $Total_Answers : 1;

            $row->P_Excellent = round(($row->Excellent_Count / $divisor) * 100);
            $row->P_VeryGood = round(($row->VeryGood_Count / $divisor) * 100);
            $row->P_Good = round(($row->Good_Count / $divisor) * 100);
            $row->P_Average = round(($row->Average_Count / $divisor) * 100);
            $row->P_BelowAverage = round(($row->BelowAverage_Count / $divisor) * 100);

            $row->Total_Student = $Total_Student;
        }

        return $result;
    }


    public function Get_Pending_Feedback_Students(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Course,
        $Section,
        $Semester,
        $Subject_Code
    ) {

        $sql = "SELECT 
            S.Student_ID,
            S.Roll_No,
            S.FirstName AS Student_Name,
            S.DOB

        FROM Student_Mst S

        WHERE S.Ccode = '$CompanyCode'
        AND S.Lcode = '$LocationCode'
        AND S.Department = '$Department'
        AND S.Course_Type = '$Course_Type'
        AND S.Batch = '$Batch'
        AND S.Course = '$Course'
        AND S.Section = '$Section'
        AND S.Admission_Status = 'Confirm'
        AND S.IsActive = 'Yes'

        AND NOT EXISTS (
            SELECT 1
            FROM FeedBack_Mst F
            WHERE F.Student_ID = S.Student_ID
            AND F.Subject_Code = '$Subject_Code'
            AND F.Semester = '$Semester'
            AND F.Batch = '$Batch'
            AND F.Section = '$Section'
            AND F.Course = '$Course'
            AND F.Department = '$Department'
            AND F.Ccode = '$CompanyCode'
            AND F.Lcode = '$LocationCode'
        )

        ORDER BY S.Roll_No ASC
    ";

        return $this->db->query($sql)->result();
    }


    public function Get_Question_Wise_Pie_Data(
        $CompanyCode,
        $LocationCode,
        $Academic_Year,
        $Semester_Type
    ) {

        if ($Semester_Type == 'ODD') {

            $semesterCondition = "AND MONTH(CONVERT(DATETIME, F.CreatedTime)) BETWEEN 6 AND 11";

        } else {

            $semesterCondition = "AND (
            MONTH(CONVERT(DATETIME, F.CreatedTime)) = 12
            OR MONTH(CONVERT(DATETIME, F.CreatedTime)) BETWEEN 1 AND 5
        )";
        }

        $Sql = "SELECT 
                Q.Question,

                SUM(CASE WHEN F.Excellent = 100 THEN 1 ELSE 0 END) AS Excellent_Count,
                SUM(CASE WHEN F.Very_Good = 80 THEN 1 ELSE 0 END) AS VeryGood_Count,
                SUM(CASE WHEN F.Good = 60 THEN 1 ELSE 0 END) AS Good_Count,
                SUM(CASE WHEN F.Average = 40 THEN 1 ELSE 0 END) AS Average_Count,
                SUM(CASE WHEN F.Below_Average = 20 THEN 1 ELSE 0 END) AS BelowAverage_Count,

                COUNT(F.Question) AS Total_Response

            FROM Question_Mst Q

            INNER JOIN FeedBack_Mst F
                ON Q.Question = F.Question
                AND Q.Ccode = F.Ccode
                AND Q.Lcode = F.Lcode

            WHERE Q.Ccode = '$CompanyCode'
            AND Q.Lcode = '$LocationCode'
            AND Q.Subject = 'Subject Instructor'

            AND (
                CASE 
                    WHEN MONTH(CONVERT(DATETIME, F.CreatedTime)) >= 6 
                        THEN CAST(YEAR(CONVERT(DATETIME, F.CreatedTime)) AS VARCHAR) 
                             + '-' + 
                             CAST(YEAR(CONVERT(DATETIME, F.CreatedTime)) + 1 AS VARCHAR)

                    ELSE CAST(YEAR(CONVERT(DATETIME, F.CreatedTime)) - 1 AS VARCHAR) 
                         + '-' + 
                         CAST(YEAR(CONVERT(DATETIME, F.CreatedTime)) AS VARCHAR)
                END
            ) = '$Academic_Year'

            $semesterCondition

            GROUP BY Q.Question
            ORDER BY Q.Question ASC";

        $Query = $this->db->query($Sql);

        return $Query->result();
    }


}