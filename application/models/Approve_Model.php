<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class  Approve_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function Faculty_Detail($CompanyCode, $LocationCode, $Department)
    {


        $Sql = "SELECT  Initial,FirstName,Faculty_ID FROM Faculty_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department' AND IsActive = 'Yes' AND CatName = 'Teaching'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Course_Type($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Course_Type FROM Course_Type_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' ";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Batch_Detail($CompanyCode, $LocationCode, $Course_Type)
    {

        $Sql = "SELECT Batch FROM Batch_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Course_Type = '$Course_Type' AND Status = 'Active'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Course_Detail($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch)
    {

        $Sql = "SELECT Course,Course_Code FROM Course_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department' AND Course_Type = '$Course_Type'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Department_Course($CompanyCode, $LocationCode, $Department, $Course_Type)
    {

        $Sql = "SELECT Course,Course_Code FROM Course_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department' AND  Course_Type = '$Course_Type' AND IsActive = 'Yes'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }



    public function Section_Detail($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Section FROM Section_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Semester_Detail($CompanyCode, $LocationCode, $Course_Type, $Batch, $Department, $Course, $Section)
    {

        $Sql = "SELECT Semester FROM Semster_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


 
 public function Save_Assign_Incharge(
    $CompanyCode,
    $LocationCode,
    $Login_User_Name,
    $Department,
    $Faculty_ID,
    $Course_Type,
    $Batch,
    $Course,
    $Section,
    $Semester
) {

    $CurrentTime = date('Y-m-d H:i:s');

    /* ✅ FACULTY FETCH */
    $Faculty_Data = $this->db
        ->select('FirstName, Initial, Title, MobileNo, DOB')
        ->where('Ccode', $CompanyCode)
        ->where('Lcode', $LocationCode)
        ->where('Faculty_ID', $Faculty_ID)
        ->get('Faculty_Mst')
        ->row();

    if (!$Faculty_Data) {
        return 0;
    }

    /* ✅ SAFE FULL NAME */
    $Full_Name = trim(
        ($Faculty_Data->Title ?? '') . " " .
        ($Faculty_Data->FirstName ?? '') . " " .
        ($Faculty_Data->Initial ?? '')
    );

    /* ✅ INSERT ONLY ⭐⭐⭐ */
    $insert = $this->db->insert('Class_Incharge_Mst', [

        'Ccode'        => $CompanyCode,
        'Lcode'        => $LocationCode,
        'Faculty_ID'   => $Faculty_ID,
        'Faculty_Name' => $Full_Name,
        'Department'   => $Department,
        'Course_Type'  => $Course_Type,
        'Batch'        => $Batch,
        'Course'       => $Course,
        'Section'      => $Section,
        'Semester'     => $Semester,
        'UserRole'     => 'Class Incharge',
        'UserName'     => $Faculty_Data->MobileNo,
        'Password'     => $Faculty_Data->DOB,
        'CreatedBy'    => $Login_User_Name,
        'CreatedTime'  => $CurrentTime,
        'IsActive'     => 'Yes'
    ]);

    if (!$insert) {
        return 0;
    }

    /* ✅ LOGIN HANDLING (SAFE / NO PASSWORD CHANGE) ⭐⭐⭐ */

    $UserName = $Faculty_Data->MobileNo;

    $existingLogin = $this->db
        ->where('UserName', $UserName)
        ->where('UserRole', 'Class Incharge')
        ->get('Login_Mst')
        ->row();

    if ($existingLogin) {

        /* ✅ ONLY ACTIVATE LOGIN */
        $this->db->where('UserName', $UserName)
            ->where('UserRole', 'Class Incharge')
            ->update('Login_Mst', [
                'Status'      => 'Yes',
                'UpdatedBy'   => $Login_User_Name,
                'UpdatedTime' => $CurrentTime
            ]);

    } else {

        /* ✅ CREATE LOGIN IF NOT EXISTS */
        $this->db->insert('Login_Mst', [

            'Ccode'            => $CompanyCode,
            'Lcode'            => $LocationCode,
            'Department'       => $Department,
            'UserRole'         => 'Class Incharge',
            'UserID'           => $UserName,
            'UserName'         => $UserName,
            'Password'         => md5($Faculty_Data->DOB),
            'Confirm_Password' => md5($Faculty_Data->DOB),
            'Status'           => 'Yes',
            'CreatedBy'        => $Login_User_Name,
            'CreatedTime'      => $CurrentTime
        ]);
    }

    return 1;
}

    public function Class_Incharge_Details($CompanyCode, $LocationCode, $Login_User_Department)
    {

        $Sql = "SELECT Batch, Faculty_Name, Course_Type, Course, Section, CreatedBy, CreatedTime, UpdatedBy,UpdatedTime,Faculty_ID FROM Class_Incharge_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Login_User_Department' AND IsActive = 'Yes'";

        //  echo "<pre>";print_r($Sql);exit;
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }




  
    public function deleteClassIncharge(
        $CompanyCode,
        $LocationCode,
        $Faculty_ID,
        $Department,
        $Course_Type,
        $Batch,
        $Section
    ) {

        /* ✅ FIND EXACT RECORD */
        $query = $this->db->where([
            'Ccode'       => $CompanyCode,
            'Lcode'       => $LocationCode,
            'Faculty_ID'  => $Faculty_ID,
            'Department'  => $Department,
            'Course_Type' => $Course_Type,
            'Batch'       => $Batch,
            'Section'     => $Section,
            'IsActive'    => 'Yes'
        ])->get('Class_Incharge_Mst');

        if ($query->num_rows() == 0) {

            // print_r("error");exit;
            return false;
        }
        //   print_r("work");exit;
        $UserName = $query->row()->UserName;

        /* ✅ SOFT DELETE ONLY THAT ROW */
        $this->db->where([
            'Ccode'       => $CompanyCode,
            'Lcode'       => $LocationCode,
            'Faculty_ID'  => $Faculty_ID,
            'Department'  => $Department,
            'Course_Type' => $Course_Type,
            'Batch'       => $Batch,
            'Section'     => $Section
        ])->update('Class_Incharge_Mst', [
            'IsActive' => 'No'
        ]);

        $stillActive = $this->db->where([
            'UserName' => $UserName,
            'IsActive' => 'Yes'
        ])->count_all_results('Class_Incharge_Mst');

        $hodActive = $this->db->where([
            'UserName' => $UserName,
            'Status'   => 'Active'
        ])->count_all_results('Hod_Mst');

        if ($stillActive == 0 && $hodActive == 0) {
            $this->db->where('UserName', $UserName)
                ->update('Login_Mst', ['Status' => 'No']);
        }

        return true;
    }



   public function Assign_Course_Type($CompanyCode, $LocationCode, $Department, $User_ID)
{
    $Sql = "SELECT DISTINCT Course_Type
            FROM Class_Incharge_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Department = '$Department'
            AND UserName = '$User_ID'
            AND IsActive = 'Yes'";

    return $this->db->query($Sql)->result();
}
 public function Assign_Batch($CompanyCode, $LocationCode, $Department, $Course_Type, $User_ID)
    {
        $Sql = "
        SELECT DISTINCT B.Batch
        FROM Class_Incharge_Mst CI

        INNER JOIN Batch_Mst B
            ON B.Ccode = CI.Ccode
            AND B.Lcode = CI.Lcode
            AND B.Batch = CI.Batch
            AND B.Course_Type = CI.Course_Type

        WHERE CI.Ccode = ?
        AND CI.Lcode = ?
        AND CI.Department = ?
        AND CI.Course_Type = ?
        AND CI.UserName = ?
        AND CI.IsActive = 'Yes'
        AND B.Status = 'Active'      -- ✅ ONLY ACTIVE BATCH
    ";

        return $this->db->query($Sql, [
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $User_ID
        ])->result();
    }



public function Assign_Batch_Attendance(
    $CompanyCode,
    $LocationCode,
    $Department,
    $Course_Type,
    $User_ID
) {

    // 🔹 Get Disabled Batches
    $DisabledRow = $this->db
        ->select('Disabled_Batches')
        ->where('Ccode', $CompanyCode)
        ->where('Lcode', $LocationCode)
        ->get('User_Rights_Settings')
        ->row();

    $DisabledList = [];

    if (!empty($DisabledRow->Disabled_Batches)) {
        $DisabledList = array_map('trim',
            explode(',', $DisabledRow->Disabled_Batches)
        );
    }

    // 🔹 Get Assigned Batches
    $Sql = "
        SELECT DISTINCT B.Batch, B.Course_Type
        FROM Class_Incharge_Mst CI
        INNER JOIN Batch_Mst B
            ON B.Ccode = CI.Ccode
            AND B.Lcode = CI.Lcode
            AND B.Batch = CI.Batch
            AND B.Course_Type = CI.Course_Type
        WHERE CI.Ccode = ?
        AND CI.Lcode = ?
        AND CI.Department = ?
        AND CI.Course_Type = ?
        AND CI.UserName = ?
        AND CI.IsActive = 'Yes'
        AND B.Status = 'Active'
    ";

    $Result = $this->db->query($Sql, [
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $User_ID
    ])->result();

    $Filtered = [];

    foreach ($Result as $row) {

        // 🔥 Proper matching format
        $MatchFormat = $row->Course_Type . ' - ' . $row->Batch;

        if (!in_array($MatchFormat, $DisabledList)) {
            $Filtered[] = $row;
        }
    }

    return $Filtered;
}

public function Assign_Course($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $User_ID)
{
    $Sql = "SELECT DISTINCT Course
            FROM Class_Incharge_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Department = '$Department'
            AND Course_Type = '$Course_Type'
            AND Batch = '$Batch'
            AND UserName = '$User_ID'
            AND IsActive = 'Yes'";

    return $this->db->query($Sql)->result();
}
public function Assign_Section($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $User_ID)
{
    $Sql = "SELECT DISTINCT Section
            FROM Class_Incharge_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Department = '$Department'
            AND Course_Type = '$Course_Type'
            AND Batch = '$Batch'
            AND Course = '$Course'
            AND UserName = '$User_ID'
            AND IsActive = 'Yes'";

    return $this->db->query($Sql)->result();
}

   
    public function Assign_Semester($CompanyCode, $LocationCode, $Course_Type, $Batch, $Department, $Course, $Section, $User_ID)
    {

        $Sql = "SELECT DISTINCT Semester FROM Semester_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'  AND Course_Type = '$Course_Type'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function add_subject($CompanyCode, $LocationCode, $Login_User_Name)
    {
        $data = [
            'Ccode'          => $CompanyCode,
            'Lcode'          => $LocationCode,
            'Department'     => $this->input->post('Department'),
            'Course_Type'    => $this->input->post('Course_Type'),
            'Batch'          => $this->input->post('Batch'),
            'Course'         => $this->input->post('Course'),
            'Semester'       => $this->input->post('Semester'),
            'Subject_Name'   => $this->input->post('Subject_Name'),
            'Subject_Code'   => $this->input->post('Subject_Code'),
            'Subject_Type'   => $this->input->post('Subject_Type'),
            'Subject_Credit' => $this->input->post('Subject_Credit'),
            'Min_Pass_Mark'  => $this->input->post('Min_Pass_Mark'),
            'Status'         => 'Active',
            'CreatedBy'      => $Login_User_Name,
            'CreatedTime'    => date('Y-m-d H:i:s')
        ];

        $this->db->where([
            'Ccode'        => $CompanyCode,
            'Lcode'        => $LocationCode,
            'Department'   => $data['Department'],
            'Course_Type'  => $data['Course_Type'],
            'Batch'        => $data['Batch'],
            'Course'       => $data['Course'],
            'Semester'     => $data['Semester'],
            'Subject_Code' => $data['Subject_Code']
        ]);

        $query = $this->db->get('Subject_Mst');

        if ($query->num_rows() > 0) {
            return 1;
        }

        $this->db->insert('Subject_Mst', $data);

        return 0;
    }


    public function Get_Added_Subject($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Semester)
    {

        $Sql = "SELECT Department,Course_Type,Batch,Course,Semester,Subject_Name, Subject_Code,Subject_Credit,Subject_Type,CreatedBy,CreatedTime,UpdatedBy,UpdatedTime  FROM Subject_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'  AND Course_Type = '$Course_Type' AND Course = '$Course' AND Batch = '$Batch' AND Semester = '$Semester'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Get_Added_Subjects($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Semester)
    {

        $Sql = "SELECT Subject_Name, Subject_Code FROM Subject_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'  AND Department = '$Department' AND  Course_Type = '$Course_Type' AND Course = '$Course' AND Batch = '$Batch' AND Semester = '$Semester'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Get_Added_Subjects_Details($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Semester, $Subject_Code)
    {

        $Sql = "SELECT Subject_Code,Subject_Credit,Subject_Type,Min_Pass_Mark FROM Subject_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'  AND Department = '$Department' AND  Course_Type = '$Course_Type' AND Course = '$Course' AND Batch = '$Batch' AND Semester = '$Semester' AND Subject_Code = '$Subject_Code'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Department($CompanyCode, $LocationCode)
    {


        $Sql = "SELECT * FROM Department_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Type = 'Teaching'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Teaching_Faculty($CompanyCode, $LocationCode, $Department)
    {

        $Sql = "SELECT FirstName,Faculty_ID,Initial,Title FROM Faculty_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department' AND CatName = 'Teaching'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Save_Course_Instructor($CompanyCode, $LocationCode, $Login_User_Name, $Login_User_Department)
    {
        if (!$this->input->post()) {
            return;
        }

        $Department = $Login_User_Department;
        $Batch = $this->input->post('Batch');
        $Course_Type = $this->input->post('Course_Type');
        $Course = $this->input->post('Course');
        $Section = $this->input->post('Section');
        $Semester = $this->input->post('Semester');
        $Subject_Code = $this->input->post('Subject_Code');

        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Batch', $Batch);
        $this->db->where('Course', $Course);
        $this->db->where('Semester', $Semester);
        $this->db->where('Subject_Code', $Subject_Code);
        $this->db->where('Section', $Section);

        if ($this->db->get('Course_Instructor_Mst')->num_rows() > 0) {

            return 2;
        }

        $Faculty_ID = $this->input->post('Faculty_ID');

        $Sql_Faculty = "SELECT * FROM Faculty_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Faculty_ID = '$Faculty_ID' AND IsActive = 'Yes'";
        $Query_Faculty = $this->db->query($Sql_Faculty);
        $Faculty_Data = $Query_Faculty->row();
        $Title = $Faculty_Data->Title ?? '';
        $FirstName = $Faculty_Data->FirstName ?? '';
        $Initial = $Faculty_Data->Initial ?? '';

        if (!empty($Title)) {
            $Faculty_Name = trim($Title . ' ' . $FirstName . ' ' . $Initial);
        } else {
            $Faculty_Name = trim($FirstName . ' ' . $Initial);
        }


        $Sql_Course = "SELECT * FROM Course_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Login_User_Department' AND Course_Type = '$Course_Type' AND Course = '$Course'";
        $Query_Course = $this->db->query($Sql_Course);
        $Course_Data = $Query_Course->row();
        $Course_Code  = $Course_Data->Course_Code;


        $Sql_Subject = "SELECT * FROM Subject_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department' AND Course_Type = '$Course_Type' AND Batch = '$Batch' AND Course = '$Course' AND Subject_Code = '$Subject_Code' AND Status = 'Active'";
        $Query_Subject = $this->db->query($Sql_Subject);
        $Subject_Data = $Query_Subject->row();
        $Subject_Name  = $Subject_Data->Subject_Name;


        $data = array(
            'Ccode' => $CompanyCode,
            'Lcode' => $LocationCode,
            'Course_Type' => $this->input->post('Course_Type'),
            'Batch' => $Batch,
            'Department' => $Login_User_Department,
            'Course' => $Course,
            'Course_Code' => $Course_Code,
            'Section' => $Section,
            'Semester' => $Semester,
            'Faculty_Department' => $this->input->post('Course_Instructor_Department'),
            'Faculty_ID' => $this->input->post('Faculty_ID'),
            'Faculty_Name' => $Faculty_Name,
            'Subject_Code' => $Subject_Code,
            'Subject_Name' => $Subject_Name,
            'Subject_Type'  => $this->input->post('Subject_Type'),
            'Subject_Credit'  => $this->input->post('Subject_Credit'),
            'Min_Pass_Mark'  => $this->input->post('Min_Pass_Mark'),
            'Status' => 'Active',
            'CreatedBy' => $Login_User_Name,
            'CreatedTime' => date('Y-m-d H:i:s')
        );

        $this->db->insert('Course_Instructor_Mst', $data);

        return 1;
    }

    public function Course_Instructor_List($CompanyCode, $LocationCode, $Login_User_Name, $Login_User_Department, $Course_Type, $Course, $Batch, $Section)
    {


        $Sql = "SELECT Course_Code,Semester,Section,Subject_Name,Subject_Code,Subject_Credit,Subject_Type,Faculty_Name,CreatedBy,CreatedTime,UpdatedBy,UpdatedTime FROM Course_Instructor_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Login_User_Department' AND Course_Type = '$Course_Type' AND Batch = '$Batch' AND Section = '$Section' AND Course = '$Course'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }
}
