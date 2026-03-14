<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Stu_Mark_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();

    }


    public function Get_Subject($Class, $Batch)
    {
        $this->db->select('SubjectName, SubjectCode');
        $this->db->from('Assign_Subject');
        $this->db->where('Class', $Class);
        $this->db->where('Batch', $Batch);

        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_subject_details($Subject)
    {

        // $sql ="SELECT Category,Credits,QualifyingGrade FROM Assign_Subject WHERE SubjectName='$Subject'";
        // print_r($sql);exit;
        return $this->db->select('Category, Credits, QualifyingGrade')
            ->from('Assign_Subject')
            ->where('SubjectName', $Subject)
            ->get()
            ->row_array();
    }

    public function Get_Stu_Details($CompanyCode, $LocationCode, $Class, $Batch, $Section)
    {
        $sql = "SELECT * from  Student_Mst  where Ccode = '$CompanyCode' AND Lcode='$LocationCode' AND Class='$Class' AND Batch = '$Batch' AND Section = '$Section' AND Status = 'Yes'";
        // print_r($sql);exit;
        $query = $this->db->query($sql);
        return $query->result();
    }

     public function Get_Sub_Details($CompanyCode, $LocationCode, $Class, $Batch, $Subject)
    {
        $sql = "SELECT Category,Credits,QualifyingGrade,SubjectCode,SubjectName from Assign_Subject where Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND  Class = '$Class'AND Batch = '$Batch' AND SubjectName = '$Subject'";
        // print_r($sql);exit;
        $query = $this->db->query($sql);
        // echo '<pre>'; print_r( $query->result() );exit;
        return $query->result();
    }

  public function Student_Marks_Rows($CompanyCode, $LocationCode, $Class, $Batch, $Section, $Exam_Type, $Subject)
{

    // $sql = "SELECT * FROM Stu_MarkEntry_Mst Where Ccode = '$CompanyCode' AND Lcode ='$LocationCode' and Class='$Class' and 
    // Batch='$Batch' and Section='$Section' and ExamCategory ='$Exam_Type' and SubjectName='$Subject' ";
    // print_r($sql);exit;
    $this->db->where('Ccode', $CompanyCode);
    $this->db->where('Lcode', $LocationCode);
    $this->db->where('Class', $Class);
    $this->db->where('Batch', $Batch);
    $this->db->where('Section', $Section);
    $this->db->where('ExamCategory', $Exam_Type);
    $this->db->where('SubjectName', $Subject);

    $query = $this->db->get('Stu_MarkEntry_Mst');
    return $query->result();
}

    public function check_exam_type($Batch, $Classs, $Subject, $ExamType, $examdate)
{
    $sql = "SELECT * 
            FROM Exam_Schedule_Mst 
            WHERE Batch = '$Batch' 
            AND Class = '$Classs' 
            AND Sub_Name = '$Subject' 
            AND ExamCategory = '$ExamType' 
            AND ExamDate = '$examdate'";

    $query = $this->db->query($sql);

    if ($query->num_rows() > 0) {
        return 1;   // Valid exam entry
    } else {
        return 0;   // No matching exam scheduled
    }
}



public function Student_Mark_Report($CompanyCode, $LocationCode, $Class, $Batch, $Section, $ExamType)
{
    $sql = "
        SELECT 
            sm.Student_Id,
            sm.StudentName,
            sm.Batch,
            sm.Class,
            sm.Section,
            sm.ExamCategory,
            sm.Qualifying_Grade,
            sm.SubjectName,
            sm.Mark,
            ci.Staff_Name AS ClassTeacher
        FROM Stu_MarkEntry_Mst sm
        LEFT JOIN Class_Incharge_Mst ci
            ON ci.Ccode = sm.Ccode
            AND ci.Lcode = sm.Lcode
            AND ci.Batch = sm.Batch
            AND ci.Class = sm.Class
            AND ci.Section = sm.Section
            AND ci.Role = 'Class Teacher'
        WHERE 
            sm.Ccode = ?
            AND sm.Lcode = ?
            AND sm.Batch = ?
            AND sm.Class = ?
            AND sm.Section = ?
            AND sm.ExamCategory = ?
    ";

    // print_r($sql);exit;

    return $this->db->query($sql, [$CompanyCode, $LocationCode, $Batch, $Class, $Section, $ExamType])->result();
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


public function get_mark_data($semester, $student_id)
{
    $this->db->select("
        MAX(Roll_No) AS Roll_No,
        MAX(Student_Name) AS Student_Name,
        MAX(Department) AS Department,
        MAX(Section) AS Section,
        MAX(Batch) AS Batch,
        MAX(Semester) AS Semester,
        Subject_Name,

        MAX(CASE WHEN Exam_Type = 'Internal I' THEN Mark END) AS Internal_I,
        MAX(CASE WHEN Exam_Type = 'Internal II' THEN Mark END) AS Internal_II,
        MAX(CASE WHEN Exam_Type = 'Model' THEN Mark END) AS Model
    ");

    $this->db->from('Student_Mark_Mst');
    $this->db->where('Semester', $semester);
    $this->db->where('Student_ID', $student_id);
    $this->db->where('Status', 'Active');

    $this->db->group_by('Subject_Name');

    return $this->db->get()->result();
}







}