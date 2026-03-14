<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class TimeTable_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function Cls_Subject($CompanyCode, $LocationCode, $Class, $Batch)
    {
        $sql = "SELECT Class, SubjectName, SubjectCode
            FROM Assign_Subject
            WHERE Ccode = ?
            AND Lcode = ?
            AND Class = ?
            AND Batch = ?";

        return $this->db->query($sql, [
            $CompanyCode,
            $LocationCode,
            $Class,
            $Batch
        ])->result();
    }

    public function Get_Course_Montor($CompanyCode, $LocationCode, $Class, $Batch)
    {
        $sql = "SELECT 
                Faculty_Id,
                Faculty_Name,
                Faculty_Department
            FROM CourseMentor_Mst 
            WHERE Ccode = ?
            AND Lcode = ?
            AND Class = ?
            AND Batch = ?";

        return $this->db->query($sql, [
            $CompanyCode,
            $LocationCode,
            $Class,
            $Batch
        ])->result();
    }


    public function Student_TimeTable($CompanyCode, $LocationCode, $Class, $Batch, $Section)
    {
        $sql = "SELECT * 
            FROM Stu_TimeTable_Mst
            WHERE Ccode = ?
            AND Lcode = ?
            AND Class = ?
            AND Batch = ?
            AND Section = ?";

        return $this->db->query($sql, [
            $CompanyCode,
            $LocationCode,
            $Class,
            $Batch,
            $Section
        ])->result();
    }


    // public function Get_Mentor_By_Subject($CompanyCode, $LocationCode, $SubjectName)
    // {
    //     $SubjectName = trim($SubjectName ?? '');

    //     $this->db->select('*');
    //     $this->db->from('CourseMentor_Mst');
    //     $this->db->where('Ccode', trim($CompanyCode));
    //     $this->db->where('Lcode', trim($LocationCode));
    //     $this->db->where('SubjectName', $SubjectName); // ✅ use correct column

    //     $query = $this->db->get();

    //     // Debug logs
    //     log_message('error', 'SQL: ' . $this->db->last_query());
    //     log_message('error', 'Rows: ' . $query->num_rows());

    //     return $query->row();
    // }

    public function Get_Mentor_By_Subject($Ccode, $Lcode, $subjectName)
    {
        $sql = "SELECT Faculty_Id, Faculty_Name, Faculty_Department 
            FROM CourseMentor_Mst 
            WHERE Ccode = ? AND Lcode = ? AND SubjectName = ?";

        $query = $this->db->query($sql, [$Ccode, $Lcode, $subjectName]);
        return $query->row();
    }

    public function Get_Subject_Name($SubCode)
    {
        $this->db->select('Subject_Name');
        $this->db->from('Subject_Mst');
        $this->db->where('Subject_Code', $SubCode);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row()->Subject_Name;
        } else {
            return $SubCode; // Already subject name
        }
    }



    public function Get_Saved_Timetable($CompanyCode, $LocationCode, $Class, $Batch, $Section)
    {
        $sql = "SELECT 
                    DAY, HOUR_1, HOUR_2, HOUR_3, HOUR_4,
                    HOUR_5, HOUR_6, HOUR_7, HOUR_8,
                    Sub_Code, Subject
                FROM Stu_TimeTable_Mst
                WHERE Ccode = ?
                AND Lcode = ?
                AND Class = ?
                AND Batch = ?
                AND Section = ?
                ORDER BY DAY ASC";

        return $this->db->query($sql, [
            $CompanyCode,
            $LocationCode,
            $Class,
            $Batch,
            $Section
        ])->result();
    }

    public function get_mentor_list($CompanyCode, $LocationCode, $Class, $Batch, $Section, $Date, $Day_Order, $Hour)
    {

        $sql = "SELECT Subject, Course_Mentor_Name FROM Stu_TimeTable_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Class = '$Class' AND Batch = '$Batch'  AND Section = '$Section' AND $Hour != ' ' AND DAY = '$Day_Order'";
        // print_r($sql);exit;
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function Course_Mentor_Departments($CompanyCode, $LocationCode)
    {

        $sql = "SELECT  Faculty_Department FROM CourseMentor_Mst WHERE Ccode = '$CompanyCode' AND Lcode='$LocationCode'";
        $query = $this->db->query($sql);
        return $query->result();
    }


    public function get_mentor_by_department($CompanyCode, $LocationCode, $Department)
    {
        $sql = "SELECT Faculty_Name 
            FROM CourseMentor_Mst 
            WHERE Ccode = '$CompanyCode' 
              AND Lcode = '$LocationCode'
              AND Faculty_Department = '$Department'";


        $query = $this->db->query($sql);
        return $query->result();
    }


    public function get_Faculty_id($Class, $Batch, $Subject, $Absent_Mentor, $Section, $Day, $Hour)
    {
        $this->db->select('Faculty_Id');
        $this->db->from('CourseMentor_Mst');
        $this->db->where('Class', $Class);
        $this->db->where('Batch', $Batch);
        $this->db->where('SubjectName', $Subject);
        $this->db->where('Faculty_Name', $Absent_Mentor);
        $this->db->where('Section', $Section);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row();   // return object
        } else {
            return null;            // return null if no result
        }
    }


    public function get_assign_course_mentor_id($Course_Mentor, $Course_Mentor_Department)
    {

        // $sql = "select Course_Mentor_Id,Course_Mentor_Name,Sub_Code from Stu_TimeTable_Mst where Course_Mentor_Name ='$Course_Mentor' and Course_Mentor_Department='$Course_Mentor_Department'";

        // print_r($sql);exit;
        $this->db->select('Course_Mentor_Id, Course_Mentor_Name, Sub_Code');
        $this->db->from('Stu_TimeTable_Mst');
        $this->db->where('Course_Mentor_Name', $Course_Mentor);
        $this->db->where('Course_Mentor_Department', $Course_Mentor_Department);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return null;
        }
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


 public function getStudentTimeTable($StudentID, $semester)
{

    $student_sql = "
        SELECT TOP 1 Department, Section
        FROM Student_Mst
        WHERE Student_ID = ?
        AND IsActive = 'Yes'
        AND Admission_Status = 'Confirm'
    ";
    $student = $this->db->query($student_sql, array($StudentID))->row();

    if (!$student) {
      
        return [];
    }


    $timetable_sql = "
        SELECT Day, Hour1, Hour2, Hour3, Hour4, Hour5, Hour6, Subject_Code, Subject_Name
        FROM TimeTable_Mst
        WHERE LTRIM(RTRIM(Department)) = LTRIM(RTRIM(?))
        AND LTRIM(RTRIM(Section)) = LTRIM(RTRIM(?))
        AND LTRIM(RTRIM(Semester)) = LTRIM(RTRIM(?))
        AND LTRIM(RTRIM(Status)) = 'Active'
        ORDER BY Day
    ";
    $query = $this->db->query($timetable_sql, array(
        $student->Department,
        $student->Section,
        $semester
    ));

    return $query->result();
}


}
