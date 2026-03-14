<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class  Hod_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function Course_Instructor_List($CompanyCode, $LocationCode, $Login_User_Name, $Department, $Course_Type, $Course, $Batch, $Section, $Semester)
    {

        $Sql = "SELECT Subject_Code,Subject_Name FROM Course_Instructor_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department' AND Course_Type = '$Course_Type' AND Batch = '$Batch' AND Section = '$Section' AND Course_Code = '$Course' AND Semester = '$Semester'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

   public function Working_Day($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Weekly_Working_Days,Attendance_Hours_Per_Day FROM User_Rights_Settings WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);
        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }




  public function Save_TimeTable($CompanyCode, $LocationCode, $Login_User_Name)
    {
        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course_Code = $this->input->post('Course');
        $Section = $this->input->post('Section');
        $Semester = $this->input->post('Semester');
        $Subject_Code = $this->input->post('Selected_Subject');
        $Day = $this->input->post('Day');
        $Hour = $this->input->post('Hour');

        $allowedHours = array('Hour1', 'Hour2', 'Hour3', 'Hour4', 'Hour5', 'Hour6');
        if (!in_array($Hour, $allowedHours)) {
            return array('status' => false, 'message' => 'Invalid hour.');
        }

        $Sql_Faculty = "SELECT Faculty_ID, Faculty_Name, Faculty_Department, Course, Subject_Name
        FROM Course_Instructor_Mst
        WHERE Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
        AND Department = '$Department'
        AND Course_Type = '$Course_Type'
        AND Batch = '$Batch'
        AND Section = '$Section'
        AND Course_Code = '$Course_Code'
        AND Semester = '$Semester'
        AND Subject_Code = '$Subject_Code'";

        $Query_Faculty = $this->db->query($Sql_Faculty);
        if ($Query_Faculty->num_rows() == 0) {
            return array('status' => false, 'message' => 'Faculty not found.');
        }

        $Faculty_Data = $Query_Faculty->row();
        $Faculty_ID = $Faculty_Data->Faculty_ID;
        $Faculty_Name = $Faculty_Data->Faculty_Name;
        $Faculty_Department = $Faculty_Data->Faculty_Department;
        $Course = $Faculty_Data->Course;
        $Subject_Name = $Faculty_Data->Subject_Name;

        // Check if this faculty is already assigned for this day and hour in any class
        $Sql_Faculty_Assigned = "SELECT * FROM TimeTable_Mst
        WHERE Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
        AND Faculty_ID = '$Faculty_ID'
        AND Day = '$Day'
        AND $Hour IS NOT NULL";

        $Query_Assigned = $this->db->query($Sql_Faculty_Assigned);
        if ($Query_Assigned->num_rows() > 0) {
            $Row = $Query_Assigned->row();
            return array(
                'status' => false,
                'message' => 'Duplicate found.',
                'Day' => $Row->Day,
                'Hour' => $Hour,
                'Faculty_Name' => $Row->Faculty_Name,
                'Course' => $Row->Course,
                'Batch' => $Row->Batch,
                'Section' => $Row->Section
            );
        }

        // Check if a row for this Day exists for this class
        $Sql_Check = "SELECT * FROM TimeTable_Mst
        WHERE Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
        AND Department = '$Department'
        AND Course_Type = '$Course_Type'
        AND Batch = '$Batch'
        AND Course_Code = '$Course_Code'
        AND Course = '$Course'
        AND Section = '$Section'
        AND Semester = '$Semester'
        AND Day = '$Day'
        AND $Hour = $Hour";

        $Query_Check = $this->db->query($Sql_Check);


        $Sql_Hour_Subject = "SELECT TOP 1 $Hour FROM TimeTable_Mst
            WHERE Ccode='$CompanyCode'
            AND Lcode='$LocationCode'
            AND Department='$Department'
            AND Course_Type='$Course_Type'
            AND Batch='$Batch'
            AND Course_Code='$Course_Code'
            AND Course='$Course'
            AND Section='$Section'
            AND Semester='$Semester'
            AND Day='$Day'
            AND $Hour IS NOT NULL";

        $Query_Hour_Subject = $this->db->query($Sql_Hour_Subject)->row();

        $Previous_Hour_Subject = $Query_Hour_Subject->$Hour;

        if ($Query_Check->num_rows() > 0) {
            $Update_Data = array(
                $Hour => $Subject_Code,
                'Faculty_Department' => $Faculty_Department,
                'Faculty_ID' => $Faculty_ID,
                'Faculty_Name' => $Faculty_Name,
                'Subject_Code' => $Subject_Code,
                'Subject_Name' => $Subject_Name,
                'UpdatedBy' => $Login_User_Name,
                'UpdatedTime' => date('Y-m-d H:i:s')
            );

            $this->db->where(array(
                'Ccode' => $CompanyCode,
                'Lcode' => $LocationCode,
                'Department' => $Department,
                'Course_Type' => $Course_Type,
                'Batch' => $Batch,
                'Course_Code' => $Course_Code,
                'Course' => $Course,
                'Section' => $Section,
                'Semester' => $Semester,
                'Day' => $Day,
                $Hour => $Previous_Hour_Subject
            ));

            $this->db->update('TimeTable_Mst', $Update_Data);
        } else {
            $Insert_Data = array(
                'Ccode' => $CompanyCode,
                'Lcode' => $LocationCode,
                'Department' => $Department,
                'Course_Type' => $Course_Type,
                'Batch' => $Batch,
                'Course' => $Course,
                'Course_Code' => $Course_Code,
                'Section' => $Section,
                'Semester' => $Semester,
                'Faculty_Department' => $Faculty_Department,
                'Faculty_ID' => $Faculty_ID,
                'Faculty_Name' => $Faculty_Name,
                'Subject_Code' => $Subject_Code,
                'Subject_Name' => $Subject_Name,
                'Day' => $Day,
                $Hour => $Subject_Code,
                'Status' => 'Active',
                'CreatedBy' => $Login_User_Name,
                'CreatedTime' => date('Y-m-d H:i:s')
            );
            $this->db->insert('TimeTable_Mst', $Insert_Data);
        }

        return array('status' => true, 'message' => 'Time table saved successfully.');
    }






    public function TimeTable_Data($CompanyCode, $LocationCode, $Login_User_Name, $Department, $Course_Type, $Course_Code, $Batch, $Section, $Semester)
    {

        $Sql = "SELECT Day, Hour1, Hour2, Hour3, Hour4, Hour5, Hour6, Subject_Code, Subject_Name,Faculty_ID,Faculty_Name 
            FROM TimeTable_Mst 
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Department = '$Department'
            AND Course_Type = '$Course_Type'
            AND Batch = '$Batch'
            AND Course_Code = '$Course_Code'
            AND Section = '$Section'
            AND Semester = '$Semester'
            AND Status = 'Active'";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() == 0) {
            return 0;
        }

        $Result = array();

        foreach ($Query->result() as $Row) {

            if (!empty($Row->Hour1)) {
                $Result[] = array(
                    'Day' => $Row->Day,
                    'Hour' => 'Hour1',
                    'Subject_Code' => $Row->Hour1,
                    'Subject_Name' => $Row->Subject_Name,
                    'Faculty_ID' => $Row->Faculty_ID,
                    'Faculty_Name' => $Row->Faculty_Name
                );
            }

            if (!empty($Row->Hour2)) {
                $Result[] = array(
                    'Day' => $Row->Day,
                    'Hour' => 'Hour2',
                    'Subject_Code' => $Row->Hour2,
                    'Subject_Name' => $Row->Subject_Name,
                    'Faculty_ID' => $Row->Faculty_ID,
                    'Faculty_Name' => $Row->Faculty_Name
                );
            }

            if (!empty($Row->Hour3)) {
                $Result[] = array(
                    'Day' => $Row->Day,
                    'Hour' => 'Hour3',
                    'Subject_Code' => $Row->Hour3,
                    'Subject_Name' => $Row->Subject_Name,
                    'Faculty_ID' => $Row->Faculty_ID,
                    'Faculty_Name' => $Row->Faculty_Name
                );
            }

            if (!empty($Row->Hour4)) {
                $Result[] = array(
                    'Day' => $Row->Day,
                    'Hour' => 'Hour4',
                    'Subject_Code' => $Row->Hour4,
                    'Subject_Name' => $Row->Subject_Name,
                    'Faculty_ID' => $Row->Faculty_ID,
                    'Faculty_Name' => $Row->Faculty_Name
                );
            }

            if (!empty($Row->Hour5)) {
                $Result[] = array(
                    'Day' => $Row->Day,
                    'Hour' => 'Hour5',
                    'Subject_Code' => $Row->Hour5,
                    'Subject_Name' => $Row->Subject_Name,
                    'Faculty_ID' => $Row->Faculty_ID,
                    'Faculty_Name' => $Row->Faculty_Name
                );
            }

            if (!empty($Row->Hour6)) {
                $Result[] = array(
                    'Day' => $Row->Day,
                    'Hour' => 'Hour6',
                    'Subject_Code' => $Row->Hour6,
                    'Subject_Name' => $Row->Subject_Name,
                    'Faculty_ID' => $Row->Faculty_ID,
                    'Faculty_Name' => $Row->Faculty_Name
                );
            }
        }

        return $Result;
    }


    public function Assigned_Faculty_List($CompanyCode, $LocationCode, $Login_User_Name, $Department, $Course_Type, $Course_Code, $Batch, $Section, $Date, $Day_Order, $Hour)
    {



        $Sql_Check = "SELECT $Hour AS Hour_Value, Subject_Code, Subject_Name, Faculty_Name
                        FROM TimeTable_Mst
                        WHERE Ccode = '$CompanyCode'
                        AND Lcode = '$LocationCode'
                        AND Department = '$Department'
                        AND Course_Type = '$Course_Type'
                        AND Batch = '$Batch'
                        AND Course_Code = '$Course_Code'
                        AND Section = '$Section'
                        AND Day = '$Day_Order'
                        AND $Hour IS NOT NULL
                        AND $Hour != ''";

        $Query = $this->db->query($Sql_Check);
        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Get_Added_Subjects($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Semester)
    {

        $Sql = "SELECT Subject_Name, Subject_Code FROM Course_Instructor_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'  AND Department = '$Department' AND  Course_Type = '$Course_Type' AND Course_Code = '$Course' AND Batch = '$Batch' AND Semester = '$Semester'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Get_Available_Faculty($CompanyCode, $LocationCode, $Department, $Day_Order, $Hour)
    {
        $allowedHours = array('Hour1', 'Hour2', 'Hour3', 'Hour4', 'Hour5', 'Hour6');
        if (!in_array($Hour, $allowedHours)) {
            return 0;
        }

        $Sql = "SELECT FM.Faculty_ID, FM.FirstName , FM.Initial
        FROM Faculty_Mst FM
        WHERE FM.Ccode = '$CompanyCode'
        AND FM.Lcode = '$LocationCode'
        AND FM.Department = '$Department'
        AND FM.CatName = 'Teaching'
        AND FM.IsActive = 'Yes'
        AND FM.Faculty_ID NOT IN (
            SELECT TT.Faculty_ID
            FROM TimeTable_Mst TT
            WHERE TT.Ccode = '$CompanyCode'
            AND TT.Lcode = '$LocationCode'
            AND TT.Day = '$Day_Order'
            AND TT.$Hour IS NOT NULL
        )
        ORDER BY FM.FirstName";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {
            return $Query->result();
        }

        return 0;
    }

public function Save_Substitution($CompanyCode, $LocationCode, $Login_User_Name)
{
    $Date        = $this->input->post('Date');
    $Department  = $this->input->post('Department');
    $Course_Type = $this->input->post('Course_Type');
    $Batch       = $this->input->post('Batch');
    $Course_Code = $this->input->post('Course');
    $Section     = $this->input->post('Section');
    $Semester    = $this->input->post('Semester');
    $Day         = $this->input->post('Day_Order');
    $Hour        = $this->input->post('Hour');

    $Assign_Subject_Code = $this->input->post('Assign_Subject');
    $Faculty_ID          = $this->input->post('Substitution_Assign');

    $allowedHours = ['Hour1','Hour2','Hour3','Hour4','Hour5','Hour6'];
    if (!in_array($Hour, $allowedHours)) {
        return ['status' => false, 'message' => 'Invalid hour'];
    }

    $Faculty_Row = $this->db->get_where('Faculty_Mst', [
        'Ccode'      => $CompanyCode,
        'Lcode'      => $LocationCode,
        'Faculty_ID' => $Faculty_ID,
        'CatName'    => 'Teaching',
        'IsActive'   => 'Yes'
    ])->row();

    if (!$Faculty_Row) {
        return ['status' => false, 'message' => 'Faculty not found'];
    }

    $Current_Faculty_Name = $Faculty_Row->FirstName . $Faculty_Row->Initial;

    $Subject_Row = $this->db->get_where('Course_Instructor_Mst', [
        'Ccode'        => $CompanyCode,
        'Lcode'        => $LocationCode,
        'Department'   => $Department,
        'Course_Code'  => $Course_Code,
        'Course_Type'  => $Course_Type,
        'Batch'        => $Batch,
        'Section'      => $Section,
        'Semester'     => $Semester,
        'Subject_Code' => $Assign_Subject_Code
    ])->row();

    if (!$Subject_Row) {
        return ['status' => false, 'message' => 'Subject not found'];
    }

    $Assingned_Subject_Name = $Subject_Row->Subject_Name;
    $Faculty_Department    = $Subject_Row->Faculty_Department;
    $Course                = $Subject_Row->Course;

    $TimeTable_Row = $this->db->where([
        'Ccode'       => $CompanyCode,
        'Lcode'       => $LocationCode,
        'Department'  => $Department,
        'Course_Type' => $Course_Type,
        'Batch'       => $Batch,
        'Course_Code' => $Course_Code,
        'Section'     => $Section,
        'Semester'    => $Semester,
        'Day'         => $Day
    ])->where("$Hour IS NOT NULL", null, false)
      ->get('TimeTable_Mst')
      ->row();

    if (!$TimeTable_Row) {
        return ['status' => false, 'message' => 'Timetable not found'];
    }

    $Check = $this->db->where([
        'Ccode'      => $CompanyCode,
        'Lcode'      => $LocationCode,
        'Date'       => $Date,
        'Faculty_ID' => $Faculty_ID,
        'Day'        => $Day
    ])->where("$Hour IS NOT NULL", null, false)
      ->get('Substitution_Mst');

    if ($Check->num_rows() > 0) {
        return ['status' => false, 'message' => 'Duplicate found'];
    }

    $Insert_Data = [
        'Ccode'                        => $CompanyCode,
        'Lcode'                        => $LocationCode,
        'Date'                         => $Date,
        'Department'                   => $Department,
        'Course_Type'                  => $Course_Type,
        'Batch'                        => $Batch,
        'Course'                       => $Course,
        'Course_Code'                  => $Course_Code,
        'Section'                      => $Section,
        'Semester'                     => $Semester,
        'Previous_Faculty_Department'  => $TimeTable_Row->Faculty_Department,
        'Previous_Faculty_ID'          => $TimeTable_Row->Faculty_ID,
        'Previous_Faculty_Name'        => $TimeTable_Row->Faculty_Name,
        'Previous_Subject_Code'        => $TimeTable_Row->Subject_Code,
        'Previous_Subject_Name'        => $TimeTable_Row->Subject_Name,
        'Faculty_Department'           => $Faculty_Department,
        'Faculty_ID'                   => $Faculty_ID,
        'Faculty_Name'                 => $Current_Faculty_Name,
        'Day'                          => $Day,
        $Hour                          => $Assign_Subject_Code,
        'Subject_Code'                 => $Assign_Subject_Code,
        'Subject_Name'                 => $Assingned_Subject_Name,
        'Status'                       => 'Active',
        'CreatedBy'                    => $Login_User_Name,
        'CreatedTime'                  => date('Y-m-d H:i:s')
    ];

    $this->db->insert('Substitution_Mst', $Insert_Data);

    if ($this->db->affected_rows() <= 0) {
        return ['status' => false, 'message' => 'Insert failed'];
    }

    $Update_Data = [
        $Hour                => $Assign_Subject_Code,
        'Faculty_Department' => $Faculty_Department,
        'Faculty_ID'         => $Faculty_ID,
        'Faculty_Name'       => $Current_Faculty_Name,
        'Subject_Code'       => $Assign_Subject_Code,
        'Subject_Name'       => $Assingned_Subject_Name,
        'UpdatedBy'          => $Login_User_Name,
        'UpdatedTime'        => date('Y-m-d H:i:s')
    ];

    $this->db->where([
        'Ccode'       => $CompanyCode,
        'Lcode'       => $LocationCode,
        'Department'  => $Department,
        'Course_Type' => $Course_Type,
        'Batch'       => $Batch,
        'Course_Code' => $Course_Code,
        'Course'      => $Course,
        'Section'     => $Section,
        'Semester'    => $Semester,
        'Day'         => $Day
    ]);

    $this->db->update('TimeTable_Mst', $Update_Data);

    return ['status' => true, 'message' => 'Substitution saved successfully'];
}

    // ------------------------------------------------------
       public function Class_Incharge_TimeTable($CompanyCode, $LocationCode, $Login_User_ID)
    {
        $sql = "
            SELECT *
            FROM TimeTable_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Faculty_ID = '$Login_User_ID'
            AND Status = 'Active'
        ";

        return $this->db->query($sql)->result();
    }

     public function Stu_TimeTable($CompanyCode, $LocationCode, $Login_User_ID)
    {
       
        $classSql = "SELECT Department, Course_Type, Batch, Course, Semester, Section
            FROM Class_Incharge_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Faculty_ID = '$Login_User_ID'
            AND IsActive = 'Yes'
        ";

        

        $class = $this->db->query($classSql)->row();

        if (!$class) {
            return [];
        }

       
        $timeSql = "SELECT *
            FROM TimeTable_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Department = '$class->Department'
            AND Course_Type = '$class->Course_Type'
            AND Batch = '$class->Batch'
            AND Course = '$class->Course'
            AND Section = '$class->Section'
            AND Status = 'Active'
        ";

        return $this->db->query($timeSql)->result();
    }

   public function Check_TC_Exists($Student_ID)
    {
        return $this->db
            ->where('Student_ID', $Student_ID)
            ->get('TC_Received_Mst')
            ->row();
    }

    public function Insert_TC_Received($data)
    {
        return $this->db->insert('TC_Received_Mst', $data);
    }

    public function Update_TC_Received($Student_ID, $data)
    {
        return $this->db
            ->where('Student_ID', $Student_ID)
            ->update('TC_Received_Mst', $data);
    }

  public function Get_Students_List( $CompanyCode, $LocationCode,$Course_Type, $Department,  $Batch, $Course, $Section) {
        $sql = "
        SELECT 
            s.Student_ID,
            s.Roll_No,
            s.FirstName,
            s.DOB,
            s.Department,
            s.Course_Type,
            s.Course,
            s.Batch,
            s.Section,
            tc.Tc_Received_Date
        FROM Student_Mst s
        LEFT JOIN TC_Received_Mst tc
            ON s.Student_ID = tc.Student_ID
            AND s.Roll_No = tc.Roll_No
        WHERE 
            s.Ccode = ?
            AND s.Lcode = ?
            AND s.Course_Type = ?
            AND s.Department = ?
            AND s.Batch = ?
            AND s.Course_Code = ?
            AND s.Section = ?
    ";

        return $this->db->query($sql, [
            $CompanyCode,
            $LocationCode,
            $Course_Type,
            $Department,
            $Batch,
            $Course,
            $Section
        ])->result();
    }
	
	public function Fees_Defaulters_List($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course,$Semester, $Section)
    {
        $Sql = "SELECT 
            Student_ID,
            Roll_No,
            Student_Name,
            Course_Code,
            Course,
            Semester,
            Section,
            Fees_Type,
            Fees,
            Concession_Amount,
            Paid_Amount,
            Pending_Amount
        FROM Student_Fees_Mst
        WHERE 
            Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Course_Type = '$Course_Type'
            AND Batch = '$Batch'
            AND Course_Code = '$Course'
            AND Semester = '$Semester'
            AND Section = '$Section'
            AND TRY_CAST(Pending_Amount AS DECIMAL(18,2)) > 0
        ORDER BY Roll_No ASC
    ";
       

        $Query = $this->db->query($Sql);


        if ($Query->num_rows() > 0) {
            return $Query->result();
        } else {
            return 0;
        }
    }


}
