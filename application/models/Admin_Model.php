    <?php if (! defined('BASEPATH')) exit('No direct script access allowed');


    class  Admin_Model extends CI_Model
    {
        public function __construct()
        {
            parent::__construct();
            $this->load->database();
        }

        public function Department($CompanyCode, $LocationCode)
        {

            $Sql = "SELECT  Department FROM Department_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
            $Query = $this->db->query($Sql);

            if ($Query->num_rows() > 0) {

                return $Query->result();
            } else {

                return 0;
            }
        }

        public function Faculty_Details($CompanyCode, $LocationCode, $Department)
        {


            $Sql = "SELECT  Faculty_ID,FirstName,Initial FROM Faculty_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department' AND IsActive = 'Yes'";
            $Query = $this->db->query($Sql);

            if ($Query->num_rows() > 0) {

                return $Query->result();
            } else {

                return 0;
            }
        }


        public function Assign_Faculty($CompanyCode, $LocationCode, $Department, $Faculty_ID, $Login_User_Name)
        {
            $Sql_Duplicate = "SELECT * FROM HOD_Mst 
                        WHERE Ccode = '$CompanyCode' 
                        AND Lcode = '$LocationCode' 
                        AND Faculty_ID = '$Faculty_ID'";
            $Query_Duplicate = $this->db->query($Sql_Duplicate);

            if ($Query_Duplicate->num_rows() > 0) {
                return 'duplicate';
            }

            $Sql_Faculty = "SELECT * FROM Faculty_Mst 
                        WHERE Ccode = '$CompanyCode' 
                        AND Lcode = '$LocationCode' 
                        AND Department = '$Department' 
                        AND Faculty_ID = '$Faculty_ID'";
            $Query_Faculty = $this->db->query($Sql_Faculty)->row();

            if (!$Query_Faculty) {
                return 'not_found';
            }

            $Sql_Department = "SELECT Department_ID 
                        FROM Department_Mst 
                        WHERE Ccode = '$CompanyCode' 
                        AND Lcode = '$LocationCode' 
                        AND Department = '$Department'";
            $Query_Department = $this->db->query($Sql_Department)->row();

            if (!$Query_Department) {
                return 'department_not_found';
            }

            $Department_ID = $Query_Department->Department_ID;
            $Faculty_FullName = $Query_Faculty->FirstName . '. ' . $Query_Faculty->Initial;
            $UserName = $Query_Faculty->MobileNo;
            $Password = $Query_Faculty->DOB;

            $Insert_Data = [
                'Ccode'         => $CompanyCode,
                'Lcode'         => $LocationCode,
                'Department'    => $Department,
                'Department_ID' => $Department_ID,
                'Faculty_Name'  => $Faculty_FullName,
                'Faculty_ID'    => $Faculty_ID,
                'UserName'      => $UserName,
                'Password'      => $Password,
                'Status'        => 'Active',
                'CreatedBy'     => $Login_User_Name,
                'CreatedTime'   => date('Y-m-d H:i:s')
            ];

            $this->db->insert('HOD_Mst', $Insert_Data);

            if ($this->db->affected_rows() > 0) {

                $Sql_Check_Login = "SELECT * FROM Login_Mst 
                                WHERE Ccode = '$CompanyCode' 
                                AND Lcode = '$LocationCode' 
                                AND UserID = '$UserName' 
                                AND Status = 'Yes'";
                $Query_Check_Login = $this->db->query($Sql_Check_Login)->num_rows();

                if ($Query_Check_Login == 0) {

                    $Login_Details = [
                        'Ccode'            => $CompanyCode,
                        'Lcode'            => $LocationCode,
                        'Department'       => $Department,
                        'UserRole'         => 'Hod',
                        'UserID'           => $UserName,
                        'UserName'         => $UserName,
                        'Password'         => md5($Password),
                        'Confirm_Password' => md5($Password),
                        'CreatedBy'        => $Login_User_Name,
                        'CreatedTime'      => date('Y-m-d H:i:s'),
                        'Status'           => 'Yes'
                    ];

                    $this->db->insert('Login_Mst', $Login_Details);
                }
            }

            return 'success';
        }



        public function Assign_HOD_Details($CompanyCode, $LocationCode)
        {

            $Sql = "SELECT  * FROM HOD_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
            return $Query = $this->db->query($Sql)->result();
        }






        public function Save_Cashier($CompanyCode, $LocationCode, $Department, $Faculty_ID,  $Login_User_Name)
        {


            $Sql_Duplicate = "SELECT * FROM Cashier_Mst 
                        WHERE Ccode = '$CompanyCode' 
                        AND Lcode = '$LocationCode' 
                        AND Faculty_ID = '$Faculty_ID'";
            $Query_Duplicate = $this->db->query($Sql_Duplicate);

            if ($Query_Duplicate->num_rows() > 0) {
                return 'duplicate';
            }

            $Sql_Faculty = "SELECT * FROM Faculty_Mst 
                        WHERE Ccode = '$CompanyCode' 
                        AND Lcode = '$LocationCode' 
                        AND Department = '$Department' 
                        AND Faculty_ID = '$Faculty_ID'";
            $Query_Faculty = $this->db->query($Sql_Faculty)->row();

            if (!$Query_Faculty) {
                return 'not_found';
            }

            $Sql_Department = "SELECT Department_ID 
                        FROM Department_Mst 
                        WHERE Ccode = '$CompanyCode' 
                        AND Lcode = '$LocationCode' 
                        AND Department = '$Department'";
            $Query_Department = $this->db->query($Sql_Department)->row();

            if (!$Query_Department) {
                return 'department_not_found';
            }

            $Department_ID = $Query_Department->Department_ID;
            $Faculty_FullName = $Query_Faculty->FirstName . '. ' . $Query_Faculty->Initial;
            $UserName = $Query_Faculty->MobileNo;
            $Password = $Query_Faculty->DOB;

            $Insert_Data = [
                'Ccode'         => $CompanyCode,
                'Lcode'         => $LocationCode,
                'Department'    => $Department,
                'Department_ID' => $Department_ID,
                'Faculty_Name'  => $Faculty_FullName,
                'Faculty_ID'    => $Faculty_ID,
                'UserName'      => $UserName,
                'Password'      => $Password,
                'Status'        => 'Active',
                'CreatedBy'     => $Login_User_Name,
                'CreatedTime'   => date('Y-m-d H:i:s')
            ];

            $this->db->insert('Cashier_Mst', $Insert_Data);

            if ($this->db->affected_rows() > 0) {

                $Sql_Check_Login = "SELECT * FROM Login_Mst 
                                WHERE Ccode = '$CompanyCode' 
                                AND Lcode = '$LocationCode' 
                                AND UserID = '$UserName'
 AND UserRole = 'Cashier' 
                                AND Status = 'Yes'";
                $Query_Check_Login = $this->db->query($Sql_Check_Login)->num_rows();

                if ($Query_Check_Login == 0) {

                    $Login_Details = [
                        'Ccode'            => $CompanyCode,
                        'Lcode'            => $LocationCode,
                        'Department'       => $Department,
                        'UserRole'         => 'Cashier',
                        'UserID'           => $UserName,
                        'UserName'         => $UserName,
                        'Password'         => md5($Password),
                        'Confirm_Password' => md5($Password),
                        'CreatedBy'        => $Login_User_Name,
                        'CreatedTime'      => date('Y-m-d H:i:s'),
                        'Status'           => 'Yes'
                    ];

                    $this->db->insert('Login_Mst', $Login_Details);
                }
            }

            return 'success';
        }


        public function Assign_Cashier_Details($CompanyCode, $LocationCode)
        {

            $Sql = "SELECT  * FROM Cashier_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
            return $Query = $this->db->query($Sql)->result();
        }

       public function Get_Absent_List($CompanyCode, $LocationCode)
        {
            $Date = $this->input->post('Date');
            $Course_Type = $this->input->post('Course_Type');

            $Day = date('j', strtotime($Date));
            $DayColumn = 'D' . $Day;
            $Month = date('F', strtotime($Date));
            $Year  = date('Y', strtotime($Date));

           
           $Sql_Absent_Student = "
SELECT H.Student_ID, H.CreatedBy, H.CreatedTime, H.UpdatedBy, H.UpdatedTime
FROM Hours_Attendance_Mst H
JOIN Batch_Mst B 
    ON B.Ccode = H.Ccode
    AND B.Lcode = H.Lcode
    AND B.Course_Type = H.Course_Type
    AND B.Batch = H.Batch
    AND B.Current_Semester = H.Semester
WHERE H.Ccode = '$CompanyCode'
AND H.Lcode = '$LocationCode'
AND H.Course_Type = '$Course_Type'
AND H.Date = '$Date'
AND (
    H.H1 = 'A' OR
    H.H2 = 'A' OR
    H.H3 = 'A' OR
    H.H4 = 'A' OR
    H.H5 = 'A' OR
    H.H6 = 'A'
)";


            $Sql_Absent_Student = $this->db->query($Sql_Absent_Student)->result();

            $Absent_Data = array();

            foreach ($Sql_Absent_Student as $Absent_Student) {

                $Student_ID = $Absent_Student->Student_ID;
                $CreatedBy = $Absent_Student->CreatedBy;
                $CreatedTime = $Absent_Student->CreatedTime;
                $UpdatedBy = $Absent_Student->UpdatedBy;
                $UpdatedTime = $Absent_Student->UpdatedTime;

                $SmsCheck = "SELECT * FROM SMS_Mst 
                        WHERE Student_ID = '$Student_ID' 
                        AND Date = '$Date'";
                $Sms_Sent = $this->db->query($SmsCheck)->row();

                if (!$Sms_Sent) {

                    $Sql_Student = "SELECT Roll_No,Student_ID, FirstName, Father_Mobile, Year, Course_Code, Section, Semester, Gender 
                                FROM Student_Mst 
                                WHERE Student_ID = '$Student_ID'";
                    $Query_Student = $this->db->query($Sql_Student)->row();

                    $Absent_Data[] = array(
                        'Student_ID'       => $Query_Student->Student_ID,
                        'FirstName'     => $Query_Student->FirstName,
                        'Father_Mobile' => $Query_Student->Father_Mobile,
                        'Course'        => $Query_Student->Year . " " . $Query_Student->Course_Code . " " . $Query_Student->Section,
                        'Semester'      => $Query_Student->Semester,
                        'Gender'        => $Query_Student->Gender,
                        'Attendance_Status' => 'AB',
                        'CreatedBy'  => $CreatedBy,
                        'CreatedTime' => $CreatedTime,
                        'UpdatedBy' => $UpdatedBy,
                        'UpdatedTime' => $UpdatedTime


                    );
                }
            }

            return $Absent_Data;
        }

		
       public function Get_Event_Category($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT DISTINCT Category 
            FROM Event_Mst 
            WHERE Ccode = '$CompanyCode' 
            AND Lcode = '$LocationCode'
            ORDER BY Category ASC";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {
            return $Query->result();
        } else {
            return 0;
        }
    }

    public function Get_Event_Sub_Category($CompanyCode, $LocationCode, $Category)
    {
        $Sql = "SELECT DISTINCT Sub_Category 
            FROM Event_Mst 
            WHERE Ccode = '$CompanyCode' 
            AND Lcode = '$LocationCode'
            AND Category = '$Category'
            ORDER BY Sub_Category ASC";

        $Query = $this->db->query($Sql);


        if ($Query->num_rows() > 0) {
            return $Query->result();
        } else {
            return 0;
        }
    }

    public function Insert_Event_Data($CompanyCode, $LocationCode, $UserName, $postData)
    {

        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Name_Of_Event', $postData['Name_Of_Event']);
        $this->db->where('Event_From_Date', $postData['Event_From_Date']);

        $duplicate = $this->db->get('Event_Mst')->row();

        if ($duplicate) {
            return 'duplicate';
        }


        $this->db->select('Event_ID');
        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->order_by('Event_ID', 'DESC');
        $this->db->limit(1);

        $query = $this->db->get('Event_Mst');

        if ($query->num_rows() > 0) {

            $lastID = trim($query->row()->Event_ID);
            $number = (int) substr($lastID, 3);
            $newNumber = $number + 1;
            $newEventID = 'EVN' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        } else {

            $newEventID = 'EVN001';
        }


        $data = array_merge($postData, [
            'Ccode' => $CompanyCode,
            'Lcode' => $LocationCode,
            'Event_ID' => $newEventID,
            'CreatedBy' => $UserName,
            'CreatedTime' => date('Y-m-d H:i:s')
        ]);

        $insert = $this->db->insert('Event_Mst', $data);

        return $insert ? 'success' : 'error';
    }

    public function Update_Event_Data($CompanyCode, $LocationCode, $Event_ID, $UserName, $postData)
    {

        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Name_Of_Event', $postData['Name_Of_Event']);
        $this->db->where('Event_From_Date', $postData['Event_From_Date']);
        $this->db->where('Event_ID !=', $Event_ID);

        $duplicate = $this->db->get('Event_Mst')->row();

        if ($duplicate) {
            return 'duplicate';
        }

        $postData['UpdatedBy'] = $UserName;
        $postData['UpdatedTime'] = date('Y-m-d H:i:s');

        $this->db->where('Event_ID', $Event_ID);
        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);

        $update = $this->db->update('Event_Mst', $postData);

        return $update ? 'success' : 'error';
    }

    public function Delete_Event_By_ID($CompanyCode, $LocationCode, $Event_ID)
    {
        $this->db->where([
            'Event_ID' => $Event_ID,
            'Ccode' => $CompanyCode,
            'Lcode' => $LocationCode
        ]);

        return $this->db->delete('Event_Mst');
    }



        public function Get_Event_List($CompanyCode, $LocationCode, $Category, $Sub_Category, $Event_From_Date, $Event_To_Date)
    {
        $Sql = "SELECT *
        FROM Event_Mst
        WHERE 
            Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Category = '$Category'
            AND Sub_Category = '$Sub_Category'
            AND (
                CONVERT(DATE, LTRIM(RTRIM(Event_From_Date)),105) <= '$Event_To_Date'
                AND
                CONVERT(DATE, LTRIM(RTRIM(Event_To_Date)),105) >= '$Event_From_Date'
            )
        ORDER BY CONVERT(DATE, Event_From_Date,105) DESC
    ";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {
            return $Query->result();
        } else {
            return 0;
        }
    }


    public function Get_Event_Details($CompanyCode, $LocationCode, $Event_ID)
    {
        $Sql = "SELECT * FROM Event_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Event_ID = '$Event_ID'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {
            return $Query->row();
        } else {
            return 0;
        }
    }

    public function Get_Event_By_ID($CompanyCode, $LocationCode, $Event_ID)
    {
        $sql = "SELECT * FROM Event_Mst
            WHERE Ccode = ?
            AND Lcode = ?
            AND Event_ID = ?";

        $query = $this->db->query($sql, [
            $CompanyCode,
            $LocationCode,
            $Event_ID
        ]);

        return $query->row();


    }
public function Insert_Event_File($data)
{
    return $this->db->insert('Event_File_Mst', $data);
}
		
		
public function Get_Event_Files($CompanyCode, $LocationCode, $Event_ID)
{
    return $this->db->get_where('Event_File_Mst', [
        'Ccode'    => $CompanyCode,
        'Lcode'    => $LocationCode,
        'Event_ID' => $Event_ID
    ])->result();
}
		
		
public function Delete_File($File_ID, $Event_ID, $CompanyCode, $LocationCode)
{
    return $this->db->delete('Event_File_Mst', [
        'File_ID'  => $File_ID,
        'Event_ID' => $Event_ID,
        'Ccode'    => $CompanyCode,
        'Lcode'    => $LocationCode
    ]);
}
		
		
public function Get_File_By_ID($File_ID, $Event_ID, $CompanyCode, $LocationCode)
{
    return $this->db->get_where('Event_File_Mst', [
        'File_ID'  => $File_ID,
        'Event_ID' => $Event_ID,
        'Ccode'    => $CompanyCode,
        'Lcode'    => $LocationCode
    ])->row();
}


		
		public function Student_Mark_Report(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Course,
        $Semester,
        $Section,
        $Subject_Code
    ) {

        $Sql = "SELECT 
    Student_ID,
    Roll_No,
    Student_Name,
    Section,
    Subject_Name,
    Subject_Code,
    Sub_Min_Pass_Mark,  

    MAX(CASE WHEN Exam_Type = 'Internal I' THEN Mark END) AS Internal_I,
    MAX(CASE WHEN Exam_Type = 'Internal II' THEN Mark END) AS Internal_II,
    MAX(CASE WHEN Exam_Type = 'Model' THEN Mark END) AS Model,

    MAX(CASE WHEN Exam_Type = 'Internal I' THEN Attendance_Status END) AS Internal_I_Att,
    MAX(CASE WHEN Exam_Type = 'Internal II' THEN Attendance_Status END) AS Internal_II_Att,
    MAX(CASE WHEN Exam_Type = 'Model' THEN Attendance_Status END) AS Model_Att

FROM Student_Mark_Mst
WHERE Ccode = '$CompanyCode'
  AND Lcode = '$LocationCode'
  AND Department = '$Department'
  AND Course_Type = '$Course_Type'
  AND Batch = '$Batch'
  AND Course = '$Course'
  AND Semester = '$Semester'
  AND Section = '$Section'
  AND Subject_Code = '$Subject_Code'

GROUP BY 
    Student_ID,
    Roll_No,
    Student_Name,
    Section,
    Subject_Name,
    Subject_Code,
    Sub_Min_Pass_Mark

ORDER BY Roll_No";



        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {
            return $Query->result();
        } else {
            return 0;
        }
    }
		
		
		
		   public function Student_Mark_Analysis_Report($CompanyCode, $LocationCode)
    {
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course = $this->input->post('Course');
        $Semester = $this->input->post('Semester');
        $Section = $this->input->post('Section');
        $Exam_Type = $this->input->post('Exam_Type');

        $Sql = "SELECT 
        Student_ID,
        Roll_No,
        Student_Name,
        Section,
        Subject_Name,
        Subject_Code,
        Course_Instructor_Name,
        Sub_Min_Pass_Mark,

        MAX(CASE WHEN Exam_Type = 'Internal I' THEN Mark END) AS Internal_I,
        MAX(CASE WHEN Exam_Type = 'Internal II' THEN Mark END) AS Internal_II,
        MAX(CASE WHEN Exam_Type = 'Model' THEN Mark END) AS Model,

        MAX(CASE WHEN Exam_Type = 'Internal I' THEN Attendance_Status END) AS Internal_I_Att,
        MAX(CASE WHEN Exam_Type = 'Internal II' THEN Attendance_Status END) AS Internal_II_Att,
        MAX(CASE WHEN Exam_Type = 'Model' THEN Attendance_Status END) AS Model_Att

    FROM Student_Mark_Mst
    WHERE 
        Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
        AND Course_Type = '$Course_Type'
        AND Batch = '$Batch'
        AND Course = '$Course'
        AND Semester = '$Semester'
        AND Section = '$Section'
        AND Exam_Type = '$Exam_Type'

    GROUP BY 
        Student_ID,
        Roll_No,
        Student_Name,
        Section,
        Subject_Name,
        Subject_Code,
        Course_Instructor_Name,
        Sub_Min_Pass_Mark

    ORDER BY Roll_No
    ";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {
            return $Query->result();
        } else {
            return [];
        }
    }


    public function Student_Mark_Analysis_Report_CH($CompanyCode, $LocationCode)
    {
        $Course_Type = $this->input->post('Course_Type');
        $Department = $this->input->post('Department');
        $Batch = $this->input->post('Batch');
        $Course = $this->input->post('Course');
        $Semester = $this->input->post('Semester');
        $Section = $this->input->post('Section');
        $Exam_Type = $this->input->post('Exam_Type');

        $Sql = "SELECT 
        Student_ID,
        Roll_No,
        Student_Name,
        Section,
        Subject_Name,
        Subject_Code,
        Course_Instructor_Name,
        Sub_Min_Pass_Mark,

        MAX(CASE WHEN Exam_Type = 'Internal I' THEN Mark END) AS Internal_I,
        MAX(CASE WHEN Exam_Type = 'Internal II' THEN Mark END) AS Internal_II,
        MAX(CASE WHEN Exam_Type = 'Model' THEN Mark END) AS Model,

        MAX(CASE WHEN Exam_Type = 'Internal I' THEN Attendance_Status END) AS Internal_I_Att,
        MAX(CASE WHEN Exam_Type = 'Internal II' THEN Attendance_Status END) AS Internal_II_Att,
        MAX(CASE WHEN Exam_Type = 'Model' THEN Attendance_Status END) AS Model_Att

    FROM Student_Mark_Mst
    WHERE 
        Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
          AND Course_Type = '$Course_Type'
        AND Department = '$Department'
        AND Batch = '$Batch'
        AND Course_Code = '$Course'
        AND Semester = '$Semester'
        AND Section = '$Section'
        AND Exam_Type = '$Exam_Type'

    GROUP BY 
        Student_ID,
        Roll_No,
        Student_Name,
        Section,
        Subject_Name,
        Subject_Code,
        Course_Instructor_Name,
        Sub_Min_Pass_Mark

    ORDER BY Roll_No
    ";


        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {
            return $Query->result();
        } else {
            return [];
        }
    }


    public function Student_Mark_Analysis_Report_CH_Report(
        $CompanyCode,
        $LocationCode,
        $Course_Type,
        $Department,
        $Batch,
        $Course,
        $Semester,
        $Section,
        $Exam_Type
    ) {

        $Sql = "SELECT 
        Student_ID,
        Roll_No,
        Student_Name,
        Section,
        Subject_Name,
        Subject_Code,
        Course_Instructor_Name,
        Sub_Min_Pass_Mark,

        MAX(CASE WHEN Exam_Type = 'Internal I' THEN Mark END) AS Internal_I,
        MAX(CASE WHEN Exam_Type = 'Internal II' THEN Mark END) AS Internal_II,
        MAX(CASE WHEN Exam_Type = 'Model' THEN Mark END) AS Model,

        MAX(CASE WHEN Exam_Type = 'Internal I' THEN Attendance_Status END) AS Internal_I_Att,
        MAX(CASE WHEN Exam_Type = 'Internal II' THEN Attendance_Status END) AS Internal_II_Att,
        MAX(CASE WHEN Exam_Type = 'Model' THEN Attendance_Status END) AS Model_Att

    FROM Student_Mark_Mst
    WHERE 
        Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
          AND Course_Type = '$Course_Type'
        AND Department = '$Department'
        AND Batch = '$Batch'
        AND Course_Code = '$Course'
        AND Semester = '$Semester'
        AND Section = '$Section'
        AND Exam_Type = '$Exam_Type'

    GROUP BY 
        Student_ID,
        Roll_No,
        Student_Name,
        Section,
        Subject_Name,
        Subject_Code,
        Course_Instructor_Name,
        Sub_Min_Pass_Mark

    ORDER BY Roll_No
    ";

        $Query = $this->db->query($Sql);

        return ($Query->num_rows() > 0) ? $Query->result() : [];
    }
		
		    public function Student_List($CompanyCode, $LocationCode, $Department, $Course_Code, $Batch, $Course_Type, $Section)
    {
        $Sql = "SELECT * FROM Student_Mst WHERE Ccode = '$CompanyCode' 
        AND Lcode = '$LocationCode' 
        AND Department = '$Department' 
        AND Course_Code  = '$Course_Code' 
        AND Batch = '$Batch' 
        AND Course_Type = '$Course_Type' 
        AND Section = '$Section' 
        AND IsActive = 'Yes' 
        AND Admission_Status = 'Confirm'";

        $Query = $this->db->query($Sql);
        return $Query->result();
    }
    public function Insert_Application_Form(
        $CompanyCode,
        $LocationCode,
        $Application_No,
        $Course_Type,
        $Department,
        $Course,
        $Student_Name,
        $Student_Mobile,
        $Alternative_Mobile_No,
        $CreatedBy
    ) {


        $checkSql1 = "SELECT Application_No 
                  FROM Application_Form_Mst 
                  WHERE Ccode = '$CompanyCode'
                  AND Lcode = '$LocationCode'
                  AND Application_No = '$Application_No'";

        $checkQuery1 = $this->db->query($checkSql1);

        if ($checkQuery1->num_rows() > 0) {
            return "duplicate";
        }

        $checkSql2 = "SELECT Application_No 
                  FROM Student_Mst 
                  WHERE Ccode = '$CompanyCode'
                  AND Lcode = '$LocationCode'
                  AND Application_No = '$Application_No'";

        $checkQuery2 = $this->db->query($checkSql2);

        if ($checkQuery2->num_rows() > 0) {
            return "duplicate";
        }


        $sql = "INSERT INTO Application_Form_Mst (
                Ccode,
                Lcode,
                Application_No,
                Course_Type,
                Department,
                Course,
                Student_Name,
                Student_Mobile,
                Alternative_Mobile_No,
                CreatedBy,
                CreatedTime
            ) VALUES (
                '$CompanyCode',
                '$LocationCode',
                '$Application_No',
                '$Course_Type',
                '$Department',
                '$Course',
                '$Student_Name',
                '$Student_Mobile',
                '$Alternative_Mobile_No',
                '$CreatedBy',
                GETDATE()
            )";

        $this->db->query($sql);

        return "success";
    }
		
		public function Get_Application_List_By_Year($CompanyCode, $LocationCode, $Year)
    {
        $sql = "SELECT 
                A.Application_No,
                A.Student_Name,
                A.Student_Mobile,
                A.Alternative_Mobile_No,
                A.Course_Type,
                A.Department,
                A.Course,
                A.Remarks,

                CASE 
                    WHEN S.Application_No IS NOT NULL 
                         AND S.Student_Mobile IS NOT NULL
                    THEN 'Joined'
                    ELSE 'Not Joined'
                END AS Status,

                A.CreatedBy,
                CONVERT(VARCHAR(20), A.CreatedTime, 120) AS CreatedTime,
                ISNULL(A.UpdatedBy, 'N/A') AS UpdatedBy,
                ISNULL(CONVERT(VARCHAR(20), A.UpdatedTime, 120), 'N/A') AS UpdatedTime

            FROM Application_Form_Mst A

            LEFT JOIN Student_Mst S
                ON A.Application_No = S.Application_No
                AND A.Student_Mobile = S.Student_Mobile
                AND S.Ccode = A.Ccode
                AND S.Lcode = A.Lcode

            WHERE A.Ccode = '$CompanyCode'
            AND A.Lcode = '$LocationCode'
            AND YEAR(A.CreatedTime) = '$Year'

            ORDER BY A.CreatedTime DESC";

        $query = $this->db->query($sql);
        return $query->result();
    }
		
		 public function Update_Application_Remarks(
        $CompanyCode,
        $LocationCode,
        $Application_No,
        $Remarks
    ) {

        $sql = "UPDATE Application_Form_Mst
            SET Remarks = '$Remarks'
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Application_No = '$Application_No'";

        return $this->db->query($sql);
    }
		
		public function Update_Application_Form(
        $CompanyCode,
        $LocationCode,
        $Old_Application_No,
        $New_Application_No,
        $Student_Name,
        $Student_Mobile,
        $Alternative_Mobile_No,
        $Status,
        $UpdatedBy
    ) {


        if ($Old_Application_No != $New_Application_No) {

            $checkSql = "SELECT Application_No 
                     FROM Application_Form_Mst 
                     WHERE Ccode = '$CompanyCode'
                     AND Lcode = '$LocationCode'
                     AND Application_No = '$New_Application_No'";

            $checkQuery = $this->db->query($checkSql);

            if ($checkQuery->num_rows() > 0) {
                return "duplicate";
            }
        }


        $sql = "UPDATE Application_Form_Mst
            SET Application_No = '$New_Application_No',
                Student_Name = '$Student_Name',
                Student_Mobile = '$Student_Mobile',
                Alternative_Mobile_No = '$Alternative_Mobile_No',
                Status = '$Status',
                UpdatedBy = '$UpdatedBy',
                UpdatedTime = GETDATE()
            WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
              AND Application_No = '$Old_Application_No'";

        $this->db->query($sql);

        return "success";
    }

    public function Get_Application_By_ID(
        $CompanyCode,
        $LocationCode,
        $Application_No
    ) {

        $sql = "SELECT *
            FROM Application_Form_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Application_No = '$Application_No'";

        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            return $query->row();
        } else {
            return false;
        }
    }




   public function getAllUserRights($Ccode, $Lcode)
        {
            return $this->db
                ->where('Ccode', $Ccode)
                ->where('Lcode', $Lcode)
                ->get('User_Rights_Settings')
                ->row();
        }

        public function updateUserRights($Ccode, $Lcode, $column, $status, $Login_User)
        {
            $exists = $this->db
                ->where('Ccode', $Ccode)
                ->where('Lcode', $Lcode)
                ->get('User_Rights_Settings')
                ->row();

            if ($exists) {

                $this->db->where('Ccode', $Ccode);
                $this->db->where('Lcode', $Lcode);

                return $this->db->update('User_Rights_Settings', [
                    $column       => $status,
                    'UpdatedBy'   => $Login_User,
                    'UpdatedTime' => date('Y-m-d H:i:s')
                ]);
            } else {

                return $this->db->insert('User_Rights_Settings', [
                    'Ccode'                        => $Ccode,
                    'Lcode'                        => $Lcode,
                    $column                        => $status,
                    'CreatedBy'                    => $Login_User,
                    'CreatedTime'                  => date('Y-m-d H:i:s')
                ]);
            }
        }

        public function updateAttendanceDateRange($Ccode, $Lcode, $dateRange, $Login_User)
{
    $exists = $this->db
        ->where('Ccode', $Ccode)
        ->where('Lcode', $Lcode)
        ->get('User_Rights_Settings')
        ->row();

    if ($exists) {

        $this->db->where('Ccode', $Ccode);
        $this->db->where('Lcode', $Lcode);

        return $this->db->update('User_Rights_Settings', [
            'Attendance_Date_Range' => $dateRange,
            'UpdatedBy'             => $Login_User,
            'UpdatedTime'           => date('Y-m-d H:i:s')
        ]);

    } else {

        return $this->db->insert('User_Rights_Settings', [
            'Ccode'                  => $Ccode,
            'Lcode'                  => $Lcode,
            'Attendance_Date_Range'  => $dateRange,
            'CreatedBy'              => $Login_User,
            'CreatedTime'            => date('Y-m-d H:i:s')
        ]);
    }
}public function updateUserRightsSettings($Ccode, $Lcode, $column, $value, $Login_User)
{
    $exists = $this->db
        ->where('Ccode', $Ccode)
        ->where('Lcode', $Lcode)
        ->get('User_Rights_Settings')
        ->row();

    if ($exists) {

        $this->db->where('Ccode', $Ccode);
        $this->db->where('Lcode', $Lcode);

        return $this->db->update('User_Rights_Settings', [
            $column       => $value,
            'UpdatedBy'   => $Login_User,
            'UpdatedTime' => date('Y-m-d H:i:s')
        ]);

    } else {

        return $this->db->insert('User_Rights_Settings', [
            'Ccode'       => $Ccode,
            'Lcode'       => $Lcode,
            $column       => $value,
            'CreatedBy'   => $Login_User,
            'CreatedTime' => date('Y-m-d H:i:s')
        ]);
    }
}


	public function getAllBatches($CompanyCode, $LocationCode)
{
    return $this->db
        ->where('Ccode', $CompanyCode)
        ->where('Lcode', $LocationCode)
        ->order_by('Course_Type')
        ->order_by('Batch')
        ->get('Batch_Mst')
        ->result();
}

public function updateDisabledBatches($CompanyCode, $LocationCode, $Disabled_Batches_Array)
{
    $Disabled_Batches_String = !empty($Disabled_Batches_Array)
        ? implode(',', $Disabled_Batches_Array)
        : '';

    $this->db->where('Ccode', $CompanyCode);
    $this->db->where('Lcode', $LocationCode);

    return $this->db->update('User_Rights_Settings', [
        'Disabled_Batches' => $Disabled_Batches_String
    ]);
}	
		
		

    }
