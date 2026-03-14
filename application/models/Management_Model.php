<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class  Management_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

public function getWeeklyWorkingDays($Ccode, $Lcode)
{
    return $this->db
        ->select('Weekly_Working_Days')
        ->where('Ccode', $Ccode)
        ->where('Lcode', $Lcode)
        ->get('User_Rights_Settings')
        ->row();
}
        public function RollNo_Student_List($CompanyCode, $LocationCode, $Department, $Course_Code, $Batch, $Course_Type)
    {

        $Sql = "SELECT * FROM Student_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department' AND Course= '$Course_Code' AND Batch = '$Batch' AND Course_Type = '$Course_Type' AND IsActive = 'Yes' AND Admission_Status = 'Confirm'";
      
        // echo "<pre>";print_r($Sql);exit;
      
        $Query = $this->db->query($Sql);
        return $Query->result();
    }

    public function Student_List($CompanyCode, $LocationCode, $Department, $Course_Code, $Batch, $Course_Type)
    {

        $Sql = "SELECT * FROM Student_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department' AND Course_Code = '$Course_Code' AND Batch = '$Batch' AND Course_Type = '$Course_Type' AND IsActive = 'Yes' AND Admission_Status = 'Confirm'";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }

    public function save_college_information($data)
    {
        $CompanyCode = $data['CompanyCode'];
        $LocationCode = $data['LocationCode'];

        $this->db->where('CompanyCode', $CompanyCode);
        $this->db->where('LocationCode', $LocationCode);
        $query = $this->db->get('College_Information');

        if ($query->num_rows() > 0) {
            $this->db->where('CompanyCode', $CompanyCode);
            $this->db->where('LocationCode', $LocationCode);
            return $this->db->update('College_Information', $data);
        } else {
            return $this->db->insert('College_Information', $data);
        }
    }

    public function College_Information($CompanyCode,$LocationCode)
    {

        $Sql = "SELECT * FROM College_Information  WHERE CompanyCode = '$CompanyCode' AND LocationCode = '$LocationCode'";
        $Query = $this->db->query($Sql);
        if ($Query->num_rows() > 0) {

            return $Query->row();
        } else {

            return 0;
        }
    }

    public function Save_Department_Information($Department_Data)
    {

        $this->db->insert('Department_Mst', $Department_Data);

        if ($this->db->affected_rows()) {

            return 1;
        }
    }


    public function Department_Detatils($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT * FROM Department_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);
        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Semester_List($CompanyCode, $LocationCode, $Course_Type)
    {
        $Sql = "SELECT Semester,Batch,Course FROM Student_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Course_Type = '$Course_Type'";

        $Query = $this->db->query($Sql);
        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Semester_Update_Data($CompanyCode, $LocationCode, $Course_Type, $Batch, $Semester, $Course, $startDate, $endDate)
    {
        $currentDateTime = date('Y-m-d H:i:s');
        $Session = $this->session->userdata('sess_array');


        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Course_Type', $Course_Type);
        $this->db->where('Batch', $Batch);
        $this->db->where('Semester', $Semester);
        $this->db->where('Course', $Course);
        $this->db->where('IsActive', 'Yes');
        $this->db->where('Admission_Status', 'Confirm');

        $this->db->update('Student_Mst', [
            'Semester_Starting_Date' => $startDate,
            'Semester_Ending_Date'   => $endDate,
            'UpdatedBy'              => $Session['UserRole'],
            'UpdatedTime'            => $currentDateTime
        ]);


        $Sql = "
SELECT *
FROM Transfer_Mst
WHERE Ccode = '$CompanyCode'
  AND Lcode = '$LocationCode'
  AND Course_Type = '$Course_Type'
  AND Batch = '$Batch'
  AND Course = '$Course'
  AND Semester = '$Semester'
";

        $query = $this->db->query($Sql);
        $exists = $query->num_rows();

        if ($exists > 0) {



            $this->db->where('Ccode', $CompanyCode);
            $this->db->where('Lcode', $LocationCode);
            $this->db->where('Course_Type', $Course_Type);
            $this->db->where('Batch', $Batch);
            $this->db->where('Course', $Course);
            $this->db->where('Semester', $Semester);

            $this->db->update('Transfer_Mst', [
                'Semester_Starting_Date' => $startDate,
                'Semester_Ending_Date'   => $endDate,
                'UpdatedBy'              => $Session['UserRole'],
                'UpdatedTime'            => $currentDateTime,
                'Status'                 => ''
            ]);
        } else {

            $this->db->insert('Transfer_Mst', [
                'Ccode'                   => $CompanyCode,
                'Lcode'                   => $LocationCode,
                'Course_Type'             => $Course_Type,
                'Batch'                   => $Batch,
                'Course'                  => $Course,
                'Semester'                => $Semester,
                'Semester_Starting_Date'  => $startDate,
                'Semester_Ending_Date'    => $endDate,
                'CreatedBy'               => $Session['UserRole'],
                'CreatedTime'             => $currentDateTime
            ]);
        }

        return true;
    }



    public function Staff_Type_Wise_Count($CompanyCode, $LocationCode)
{
    $sql = "SELECT 
                CatName AS Staff_Type,
                COUNT(*) AS Total
            FROM Faculty_Mst
            WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
            GROUP BY CatName
            ORDER BY CatName";
    return $this->db->query($sql)->result();
}


public function Department_Wise_Staff_Count($CompanyCode, $LocationCode)
{
    $sql = "SELECT 
                Department,
                COUNT(*) AS Staff_Count
            FROM Faculty_Mst
             WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
            GROUP BY Department
            ORDER BY Department";

    return $this->db->query($sql)->result();
}

public function Total_Staff_Count($CompanyCode, $LocationCode)
{
    $sql = "SELECT COUNT(*) AS Total
            FROM Faculty_Mst
             WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
              AND Status = 'Active'";

    return $this->db->query($sql)->row()->Total;
}

public function Batch_Wise_Student_Count($CompanyCode, $LocationCode, $CourseType)
    {
        $this->db->select('Batch, COUNT(*) as Total_Students');
        $this->db->from('Student_Mst');
        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Course_Type', $CourseType);
        $this->db->group_by('Batch');
        $this->db->order_by('Batch', 'ASC');

        return $this->db->get()->result();
    }

   
    public function Class_Wise_Student_Count($CompanyCode, $LocationCode, $CourseType)
    {
        $this->db->select('Course_Code as Class, COUNT(*) as Total_Students');
        $this->db->from('Student_Mst');
        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Course_Type', $CourseType);
        $this->db->group_by('Course_Code');
        $this->db->order_by('Course_Code', 'ASC');

        return $this->db->get()->result();
    }


       public function Get_Admin_Users()
    {
        $Sql = "SELECT * FROM Admin_User_Mst";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }

    public function  Departments($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT Department FROM Department_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }

    public function  Faculty_List($CompanyCode, $LocationCode, $Department)
    {
        $Sql = "SELECT FirstName,Initial,Faculty_ID FROM Faculty_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department'";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }

    public function Asigen_Admin($CompanyCode, $LocationCode, $Department, $Faculty, $Faculty_ID)
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            return [
                'status'  => false,
                'message' => 'Session expired'
            ];
        }

        $FacultyRow = $this->db->get_where('Faculty_Mst', [
            'Ccode'      => $CompanyCode,
            'Lcode'      => $LocationCode,
            'Department' => $Department,
            'Faculty_ID' => $Faculty_ID
        ])->row();

        if (!$FacultyRow) {
            return [
                'status'  => false,
                'message' => 'Invalid faculty selected'
            ];
        }

        $UserID    = $FacultyRow->MobileNo;
        $UserName  = trim($FacultyRow->FirstName . ' ' . $FacultyRow->Initial);
        $CreatedBy = $Session['Name'];

        $AdminExists = $this->db->get_where('Admin_User_Mst', [
            'Ccode'  => $CompanyCode,
            'Lcode'  => $LocationCode,
            'UserID' => $UserID,
'UserRole' => 'Admin'
        ])->row();

        $LoginExists = $this->db->get_where('Login_Mst', [
            'Ccode'  => $CompanyCode,
            'Lcode'  => $LocationCode,
            'UserID' => $UserID,
'UserRole' => 'Admin'
        ])->row();

        if ($AdminExists || $LoginExists) {
            return [
                'status'  => false,
                'message' => 'User already exists'
            ];
        }

        if (!empty($FacultyRow->DOB)) {
            $PlainPassword = $FacultyRow->DOB;
        } else {
            $PlainPassword = '1234';
        }

        $Password = md5($PlainPassword);
        $Now      = date('Y-m-d H:i:s');


        $this->db->trans_start();

        $AdminUser = [
            'Ccode'            => $CompanyCode,
            'Lcode'            => $LocationCode,
            'Department'       => $Department,
            'UserRole'         => 'Admin',
            'UserID'           => $UserID,
            'UserName'         => $UserName,
            'Password'         => $PlainPassword,
            'Confirm_Password' => $Password,
            'Status'           => 'Yes',
            'CreatedBy'        => $CreatedBy,
            'CreatedTime'      => $Now,
            'UpdatedBy'        => $CreatedBy,
            'UpdatedTime'      => $Now
        ];
        $this->db->insert('Admin_User_Mst', $AdminUser);

        $LoginUser = [
            'Ccode'            => $CompanyCode,
            'Lcode'            => $LocationCode,
            'Department'       => $Department,
            'UserRole'         => 'Admin',
            'UserID'           => $UserID,
            'UserName'         => $UserName,
            'Password'         => $Password,
            'Confirm_Password' => $Password,
            'Status'           => 'Yes',
            'CreatedBy'        => $CreatedBy,
            'CreatedTime'      => $Now,

        ];
        $this->db->insert('Login_Mst', $LoginUser);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return [
                'status'  => false,
                'message' => 'Failed to assign admin role'
            ];
        }

        return [
            'status'  => true,
            'message' => 'Admin user assigned successfully'
        ];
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


public function toggleAdminStatus($CompanyCode, $LocationCode, $UserID, $Status)
{
    // 🔹 Update Admin_User_Mst (Admin users only)
    $this->db->where([
        'Ccode'    => $CompanyCode,
        'Lcode'    => $LocationCode,
        'UserID'   => $UserID,
        'UserRole' => 'Admin'
    ])->update('Admin_User_Mst', [
        'Status'      => $Status,
        'UpdatedTime' => date('Y-m-d H:i:s')
    ]);

    // 🔹 Update Login_Mst (Admin role only)
    $this->db->where([
        'Ccode'    => $CompanyCode,
        'Lcode'    => $LocationCode,
        'UserID'   => $UserID,
        'UserRole' => 'Admin'
    ])->update('Login_Mst', [
        'Status'      => $Status,
        'UpdatedTime' => date('Y-m-d H:i:s')
    ]);
}
 public function toggleCashierStatus(
        $CompanyCode,
        $LocationCode,
        $Department,
        $UserID,
        $CashierStatus,
        $LoginStatus
    ) {

        $Session = $this->session->userdata('sess_array');

        // 🔹 Assign_Cashier_Mst → Active / Inactive
        $this->db->where([
            'Ccode'      => $CompanyCode,
            'Lcode'      => $LocationCode,
            'Department' => $Department,
            'UserName'     => $UserID
        ])->update('Cashier_Mst', [
            'Status'      => $CashierStatus,
            'UpdatedBy'              => $Session['UserRole'],
            'UpdatedTime' => date('Y-m-d H:i:s')
        ]);

        // 🔹 Login_Mst → Yes / No (Cashier role only)
        $this->db->where([
            'Ccode'      => $CompanyCode,
            'Lcode'      => $LocationCode,
            'Department' => $Department,
            'UserID'     => $UserID,
            'UserRole'   => 'Cashier',

        ])->update('Login_Mst', [
            'Status'      => $LoginStatus,
            'UpdatedBy'      => $Session['UserRole'],
            'UpdatedTime' => date('Y-m-d H:i:s')
        ]);

        return true;
    }


    // public function toggleHodStatus(
    //     $CompanyCode,
    //     $LocationCode,
    //     $Faculty_ID,
    //     $Department,
    //     $UserID,
    //     $HodStatus,
    //     $LoginStatus
    // ) {

    //     $Session = $this->session->userdata('sess_array');

    //     $this->db->where([
    //         'Ccode'      => $CompanyCode,
    //         'Lcode'      => $LocationCode,
    //         'Faculty_ID' => $Faculty_ID,
    //         'Department' => $Department,
    //         'UserName'     => $UserID
    //     ])->update('HOD_Mst', [
    //         'Status'      => $HodStatus,
    //         'UpdatedBy'      => $Session['UserRole'],
    //         'UpdatedTime' => date('Y-m-d H:i:s')
    //     ]);


    //     $this->db->where([
    //         'Ccode'    => $CompanyCode,
    //         'Lcode'    => $LocationCode,
    //         'Department' => $Department,
    //         'UserID'   => $UserID,
    //         'UserRole' => 'Hod'
    //     ])->update('Login_Mst', [
    //         'Status'      => $LoginStatus,
    //         'UpdatedBy'      => $Session['UserRole'],
    //         'UpdatedTime' => date('Y-m-d H:i:s')
    //     ]);

    //     return true;
    // }


    public function toggleHodStatus(
    $CompanyCode,
    $LocationCode,
    $Faculty_ID,
    $Department,
    $UserID,
    $HodStatus,
    $LoginStatus
) {

    $Session = $this->session->userdata('sess_array');
    $CurrentTime = date('Y-m-d H:i:s');

    /* ✅ UPDATE HOD */
    $this->db->where([
        'Ccode'      => $CompanyCode,
        'Lcode'      => $LocationCode,
        'Faculty_ID' => $Faculty_ID,
        'Department' => $Department,
        'UserName'   => $UserID
    ])->update('HOD_Mst', [
        'Status'      => $HodStatus,
        'UpdatedBy'   => $Session['UserRole'],
        'UpdatedTime' => $CurrentTime
    ]);

    /* ✅ CHECK ACTIVE ROLES ⭐⭐⭐ */

    $activeRoles = 0;

    // ✅ HOD ACTIVE?
    $activeRoles += $this->db->where([
        'UserName' => $UserID,
        'Status'   => 'Active'
    ])->count_all_results('HOD_Mst');

    // ✅ CLASS INCHARGE ACTIVE?
    $activeRoles += $this->db->where([
        'UserName' => $UserID,
        'IsActive' => 'Yes'
    ])->count_all_results('Class_Incharge_Mst');

    // ✅ STAFF ACTIVE?
    // $activeRoles += $this->db->where([
    //     'UserName' => $UserID,
    //     'Status'   => 'Active'
    // ])->count_all_results('Staff_Mst');

    // ✅ CASHIER ACTIVE?
    $activeRoles += $this->db->where([
        'UserName' => $UserID,
        'Status'   => 'Active'
    ])->count_all_results('Cashier_Mst');

    // ✅ ADMIN USER ACTIVE?
    $activeRoles += $this->db->where([
        'UserID' => $UserID,
        'Status' => 'Yes'
    ])->count_all_results('Admin_User_Mst');

    /* ✅ LOGIN STATUS DECISION ⭐⭐⭐ */

    if ($activeRoles == 0) {

        // ✅ SAFE TO DISABLE LOGIN
        $this->db->where([
            'UserName' => $UserID
        ])->update('Login_Mst', [
            'Status'      => 'No',
            'UpdatedBy'   => $Session['UserRole'],
            'UpdatedTime' => $CurrentTime
        ]);

    } else {

        // ✅ KEEP LOGIN ACTIVE
        $this->db->where([
            'UserName' => $UserID
        ])->update('Login_Mst', [
            'Status'      => 'Yes',
            'UpdatedBy'   => $Session['UserRole'],
            'UpdatedTime' => $CurrentTime
        ]);
    }

    return true;
}


  public function Course_List($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT * FROM Course_Mst where Ccode= '$CompanyCode' and Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }

    public function Add_Course_Details($CompanyCode, $LocationCode, $Course_Type, $Department, $Duration_Year, $Course, $Course_Code)
    {
        /* ===============================
       DUPLICATE CHECK
    =============================== */

        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Department', $Department);
        $this->db->where('Course_Code', $Course_Code);
        $this->db->where('Course_Type', $Course_Type);
  $this->db->where('IsActive', 'Yes');

        $exists = $this->db->get('Course_Mst')->num_rows();

        if ($exists > 0) {
            return ['status' => false, 'type' => 'duplicate'];
        }

        /* ===============================
       INSERT COURSE
    =============================== */
        $Session = $this->session->userdata('sess_array');
        $Insert_Data = [
            'Ccode'        => $CompanyCode,
            'Lcode'        => $LocationCode,
            'Department'   => $Department,
            'Course_Type'  => $Course_Type,
            'Course_Code'  => $Course_Code,
            'Course'       => $Course,
            'Duration_Year'        => $Duration_Year,   // Duration / Year
            'IsActive'     => 'Yes',
            'CreatedBy'    => $Session['UserRole'],
            'CreatedTime'  => date('Y-m-d H:i:s')
        ];

        $this->db->insert('Course_Mst', $Insert_Data);

        if ($this->db->affected_rows() > 0) {
            return ['status' => true];
        }

        return ['status' => false];
    }
    public function Delete_Course($CompanyCode, $LocationCode, $Department, $Course_Code, $Course_Type)
    {
        $Session = $this->session->userdata('sess_array');

        $Update_Data = [
            'IsActive'    => 'No',
            'UpdatedBy'   => $Session['UserRole'],
            'UpdatedTime' => date('Y-m-d H:i:s')
        ];

        $sql = "
        UPDATE Course_Mst
        SET IsActive = 'No',
            UpdatedBy = ?,
            UpdatedTime = ?
        WHERE Ccode = ?
        AND Lcode = ?
        AND LTRIM(RTRIM(Department)) = LTRIM(RTRIM(?))
        AND LTRIM(RTRIM(Course_Code)) = LTRIM(RTRIM(?))
        AND LTRIM(RTRIM(Course_Type)) = LTRIM(RTRIM(?))
    ";

        $this->db->query($sql, [
            $Session['UserRole'],
            date('Y-m-d H:i:s'),
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Code,
            $Course_Type
        ]);

        if ($this->db->error()['code'] != 0) {
            return ['status' => false];
        }

        return ['status' => true];
    }


  public function Batch_List($CompanyCode, $LocationCode)
    {
        $Sql = "
        SELECT 
            B.*,

            (
                SELECT TOP 1 S.Semester
                FROM Student_Mst S
                WHERE 
                    S.Ccode = B.Ccode
                    AND S.Lcode = B.Lcode
                    AND S.Batch = B.Batch
                    AND S.Course_Type = B.Course_Type
                    AND S.IsActive = 'Yes'
                    AND S.Semester IS NOT NULL
                ORDER BY S.Semester DESC
            ) AS Current_Semester

        FROM Batch_Mst B
        WHERE 
            B.Ccode = ?
            AND B.Lcode = ?

        ORDER BY 
            CASE 
                WHEN B.Course_Type = 'UG' THEN 1
                WHEN B.Course_Type = 'PG' THEN 2
                ELSE 3
            END,

            CAST(LEFT(B.Batch, 4) AS INT) ASC
    ";

        return $this->db->query($Sql, [$CompanyCode, $LocationCode])->result();
    }

    public function Insert_Batch($CompanyCode, $LocationCode, $Batch_Date_Range, $Batch, $Course_Type, $Login_User)
    {
        $Batch       = trim($Batch);
        $Course_Type = trim($Course_Type);

        /*
    -----------------------------------
    1️⃣ DUPLICATE CHECK
    -----------------------------------
    */

        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Batch', $Batch);
        $this->db->where('Course_Type', $Course_Type);

        if ($this->db->get('Batch_Mst')->num_rows() > 0) {

            return [
                'status'  => false,
                'type'    => 'duplicate',
                'message' => 'Batch already exists for this Course Type'
            ];
        }

        /*
    -----------------------------------
    2️⃣ EXTRACT DATES
    -----------------------------------
    */

        $dates = explode(' - ', $Batch_Date_Range);

        $From_Date = date('Y-m-d', strtotime(str_replace('/', '-', $dates[0])));
        $To_Date   = date('Y-m-d', strtotime(str_replace('/', '-', $dates[1])));

        /*
    -----------------------------------
    3️⃣ INSERT
    -----------------------------------
    */

        $Insert_Data = [
            'Ccode'       => $CompanyCode,
            'Lcode'       => $LocationCode,
            'Course_Type' => $Course_Type,
            'Batch'       => $Batch,
			'Current_Semester'=>'Semester I',
            'From_Date'   => $From_Date,
            'To_Date'     => $To_Date,
            'Status'      => 'Active',
            'CreatedBy'   => $Login_User,
            'CreatedTime' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('Batch_Mst', $Insert_Data);

        if ($this->db->affected_rows() > 0) {

            return [
                'status'  => true,
                'message' => 'Batch Added Successfully'
            ];
        }

        return [
            'status'  => false,
            'message' => 'Batch Insert Failed'
        ];
    }
    public function Update_Batch_Status($Ccode, $Lcode, $Batch, $Course_Type, $Status, $User)
    {
        $this->db->where('Ccode', $Ccode);
        $this->db->where('Lcode', $Lcode);
        $this->db->where('Batch', $Batch);
        $this->db->where('Course_Type', $Course_Type);

        $this->db->update('Batch_Mst', [
            'Status'      => $Status,
            'UpdatedBy'   => $User,
            'UpdatedTime' => date('Y-m-d H:i:s')
        ]);

        if ($this->db->affected_rows() > 0) {
            return ['status' => true];
        }

        return ['status' => false];
    }
   public function Update_Batch_Semester($Ccode, $Lcode, $Batch, $Course_Type, $Semester, $User)
    {
        $this->db->trans_start();

        // =========================================================
        // ✅ SEMESTER → YEAR CALCULATION
        // =========================================================

        $Semester_Text = strtoupper(trim($Semester));

        $Semester_Map = [
            'SEMESTER I'   => 1,
            'SEMESTER II'  => 2,
            'SEMESTER III' => 3,
            'SEMESTER IV'  => 4,
            'SEMESTER V'   => 5,
            'SEMESTER VI'  => 6,
        ];

        if (!isset($Semester_Map[$Semester_Text])) {
            return ['status' => false, 'message' => 'Invalid Semester'];
        }

        $Semester_No = $Semester_Map[$Semester_Text];

        // ✅ Year Logic
        $Year = '';

        switch ($Course_Type) {

            case 'UG':
                if ($Semester_No <= 2)      $Year = 'I';
                elseif ($Semester_No <= 4)  $Year = 'II';
                else                        $Year = 'III';
                break;

            case 'PG':
                if ($Semester_No <= 2)      $Year = 'I';
                else                        $Year = 'II';
                break;
        }

        // =========================================================
        // ✅ UPDATE ALL TABLES
        // =========================================================

        $tables = [
            'Student_Mst',
            'Student_Login_Mst',
            // 'Student_Fees_Mst',
            // 'Payment_History_Mst',
            // 'Fees_Mst',
            // 'Concession_Fees_Mst',
        ];

        foreach ($tables as $table) {

            if ($this->db->field_exists('Semester', $table)) {

                $this->db->where('Ccode', $Ccode);
                $this->db->where('Lcode', $Lcode);
                $this->db->where('Batch', $Batch);
                $this->db->where('Course_Type', $Course_Type);

                $this->db->update($table, [
                    'Semester'    => $Semester,   // ✅ TEXT SAVED
                    'Year'        => $Year,       // ✅ YEAR UPDATED
                    'UpdatedBy'   => $User,
                    'UpdatedTime' => date('Y-m-d H:i:s')
                ]);
            }
        }

        // =========================================================
        // ✅ UPDATE Batch_Mst
        // =========================================================

        $this->db->where('Ccode', $Ccode);
        $this->db->where('Lcode', $Lcode);
        $this->db->where('Batch', $Batch);
        $this->db->where('Course_Type', $Course_Type);

        $this->db->update('Batch_Mst', [
            'Current_Semester' => $Semester,
            'Year'             => $Year,   // ✅ IMPORTANT FIX
            'UpdatedBy'        => $User,
            'UpdatedTime'      => date('Y-m-d H:i:s')
        ]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return ['status' => false];
        }

        return ['status' => true];
    }
  public function Holiday_List($CompanyCode, $LocationCode, $Year)
    {
        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('YEAR(Date)', $Year);
        $this->db->order_by('Date', 'DESC');

        return $this->db->get('Holiday_Mst')->result();
    }

    public function Insert_Holiday($CompanyCode, $LocationCode, $Date, $Working_Type, $Day, $Year, $Login_User)
    {
        $Formatted_Date = date('Y-m-d', strtotime($Date));
        $Month = date('F', strtotime($Formatted_Date));

        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Date', $Formatted_Date);

        if ($this->db->get('Holiday_Mst')->num_rows() > 0) {
            return [
                'status' => false,
                'message' => 'This date already exists'
            ];
        }
        // echo "<pre>";
        // print_r($Day);
        // exit;

        $Working_Day = ($Working_Type == 'Holiday') ? 'No' : $Day;


        $Insert_Data = [
            'Ccode'       => $CompanyCode,
            'Lcode'       => $LocationCode,
            'Month'       => $Month,
            'Date'        => $Formatted_Date,
            'Status'      => $Working_Type,
            'Working_Day' => $Working_Day,
            'CreatedBy'   => $Login_User,
            'CreatedTime' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('Holiday_Mst', $Insert_Data);

        return [
            'status' => true,
            'message' => 'Day Added Successfully'
        ];
    }
    public function Delete_Holiday($CompanyCode, $LocationCode, $Date)
    {
        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Date', $Date);
        $this->db->delete('Holiday_Mst');

        return [
            'status' => true,
            'message' => 'Day Deleted'
        ];
    }


  public function State()
    {

        $Sql = "SELECT * FROM State_Mst";
        $Query = $this->db->query($Sql);

        return $Query->result();
    }

      public function District()
    {

        $Sql = "SELECT * FROM District_Mst";
        $Query = $this->db->query($Sql);

        return $Query->result();
    }

 public function Student_Profile($CompanyCode, $LocationCode, $StudentID)
{
    $Sql = "SELECT * FROM Student_Mst 
            WHERE Ccode = ? 
            AND Lcode = ? 
            AND Student_ID = ?";

    $Query = $this->db->query($Sql, array(
        $CompanyCode,
        $LocationCode,
        $StudentID
    ));

    return $Query->row(); 
}

}
