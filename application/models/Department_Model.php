<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class  Department_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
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

        $Sql = "SELECT Batch FROM Batch_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'  AND Status = 'Active'";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }

    public function Get_Semester($CompanyCode, $LocationCode, $Course_type, $Batch, $department, $Course_name)
    {
        $Sql = "SELECT Semester FROM Semester_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND  Course_Type = '$Course_type'";

        // echo "<pre>";print_r($Sql);exit;
        $Query = $this->db->query($Sql);
        return $Query->result();
    }


    public function Insert_Subject_Data($data)
    {
        // Check if subject already assigned with same combinations
        $this->db->where('Ccode', $data['Ccode']);
        $this->db->where('Lcode', $data['Lcode']);
        $this->db->where('Course_type', $data['Course_type']);
        $this->db->where('Batch', $data['Batch']);
        $this->db->where('Department', $data['Department']);
        $this->db->where('Course', $data['Course']);
        $this->db->where('SubjectCode', $data['SubjectCode']);

        $query = $this->db->get("Subjects_Mst");

        if ($query->num_rows() > 0) {
            return false;   // Duplicate found
        }

        // Insert record
        return $this->db->insert("Subjects_Mst", $data);
    }


    public function Get_Assigend_Subject($Ccode, $Lcode, $Course_type, $Batch, $Department, $Course, $Semester)
    {
        $this->db->where('Ccode', $Ccode);
        $this->db->where('Lcode', $Lcode);
        $this->db->where('Course_Type', $Course_type);
        $this->db->where('Batch', $Batch);
        $this->db->where('Department', $Department);
        $this->db->where('Course', $Course);
        $this->db->where('Semester', $Semester);
        $this->db->where('Status', 'Yes');

        $query = $this->db->get("Subjects_Mst");

        return $query->result();
    }



    public function Get_Subjects_List($CompanyCode, $LocationCode, $Course_type, $Batch, $Department, $Course, $Semester)
    {

        $sql = "select SubjectCode,SubjectName from Subjects_Mst where Ccode ='$CompanyCode' and  Lcode = '$LocationCode'
     and Course_Type = '$Course_type' and Batch = '$Batch' and Department = '$Department' and Course = '$Course'
     and Semester = '$Semester' and Status = 'Yes'";
        $query = $this->db->query($sql);
        return $query->result();
    }




    public function Get_Dept_Faculty($department)
    {
        $sql = "select Faculty_ID,FirstName,MiddleName from Faculty_Mst where Department='$department' ";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function  Check_Dup_Sub_Assigen_entry($CompanyCode, $LocationCode, $Course_type, $Batch, $Department, $Course, $Semester, $FacultyID, $SubjectName)
    {
        $sql = " select * from CourseMentor_Mst where Ccode ='$CompanyCode' and  Lcode = '$LocationCode'
     and Course_Type = '$Course_type' and Batch = '$Batch' and Department = '$Department' and Course = '$Course'
     and Semester = '$Semester' and Faculty_Id = '$FacultyID' and SubjectName = '$SubjectName'";
        $query = $this->db->query($sql);
        if ($query->num_rows() >= 1) {

            return 1;
        } else {

            return 0;
        }
    }



    public function Save_Course_Mentor_Ajax()
    {
        $Session = $this->session->userdata('sess_array');

        $data = [
            'Ccode' => $Session['Ccode'],
            'Lcode' => $Session['Lcode'],
            'Course_type' => $this->input->post('Course_type'),
            'Batch' => $this->input->post('Batch'),
            'Department' => $this->input->post('Dept'),
            'Course' => $this->input->post('Course_name'),
            'Semester' => $this->input->post('Semester'),
            'Faculty_Department' => $this->input->post('Depts'),
            'SubjectCode' => $this->input->post('Subject_code'),
            'SubjectName' => $this->input->post('Subject_name'),
            'Faculty_Id' => $this->input->post('Faculty_code'),
            'Faculty_Name' => $this->input->post('Faculty_name'),
            'CreatedBy' => $Session['UserName'],
            'createdTime' => date('Y-m-d H:i:s'),
            'UpdatedBy' => '-',
            'UpdatedOn' => '-'
        ];

        return $this->db->insert('CourseMentor_Mst', $data) ? 1 : 0;
    }



    public function  Get_Assigend_Cours_Mentor_List($CompanyCode, $LocationCode, $Course_type, $Batch, $Department, $Course, $Semester)
    {
        $sql = "select * from  CourseMentor_Mst where Ccode ='$CompanyCode' and  Lcode = '$LocationCode'
                and Course_Type = '$Course_type' and Batch = '$Batch' and Department = '$Department' and Course = '$Course'
                and Semester = '$Semester' ";
        $query = $this->db->query($sql);
        // print_r($sql); exit;
        return $query->result();
    }


    public function Get_Students($studentId) {

        $sql = "SELECT * from  Student_Mst  where Student_ID = '$studentId'";
        $sql1 = $this->db->query($sql);
        $q = $sql1->result();
        return $q;
    }
}
