<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class Course_Instructor extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper('url');
        $this->load->helper('form');
        $this->load->helper('file');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->database();
        $this->load->model('IT_Model');
        $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();
        $this->load->model('Course_Instructor_Model');
    }

    public function Student_Attendance_Entry()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $MobileNo = trim($Session['UserName']);


            
            // 🔹 CHECK USER RIGHTS FIRST
            $rights = $this->Course_Instructor_Model
                ->getAttendanceEntry($CompanyCode, $LocationCode);

            if (empty($rights) || $rights->Student_Attendance_Entry == 0) {

                // ❌ BLOCK ACCESS
                $this->load->view('Layout/Header');
                $this->load->view('Layout/Sidebar');
                echo "
                <div class='main-container'>
                    <div class='pd-ltr-20'>
                        <div class='alert alert-danger text-center mt-5'
                             style='font-size:18px; font-weight:600;'>
                             Attendance Entry Blocked by Administrator
                        </div>
                    </div>
                </div>
            ";
                $this->load->view('Layout/footer');
                return;
            }


            $FacultySql = "SELECT Faculty_ID
                   FROM Faculty_Mst
                   WHERE Ccode = '$CompanyCode'
                   AND Lcode = '$LocationCode'
                   AND MobileNo = '$MobileNo'
                   AND IsActive = 'Yes'";

            $Faculty = $this->db->query($FacultySql)->row();

            if (!$Faculty) {
                show_error('Access Denied - You are not a Course Instructor');
                return;
            }

            $Faculty_ID = $Faculty->Faculty_ID;


            $AssignSql = "SELECT COUNT(*) AS Total
                  FROM TimeTable_Mst
                  WHERE Ccode = '$CompanyCode'
                  AND Lcode = '$LocationCode'
                  AND Faculty_ID = '$Faculty_ID'
                  AND Status = 'Active'";

            $AssignCheck = $this->db->query($AssignSql)->row();

            if ($AssignCheck->Total == 0) {
                show_error('No Class Assigned To You');
                return;
            }


            $DeptSql = "SELECT DISTINCT Department
                FROM TimeTable_Mst
                WHERE Ccode = '$CompanyCode'
                AND Lcode = '$LocationCode'
                AND Faculty_ID = '$Faculty_ID'
                AND Status = 'Active'";

            $Departments = $this->db->query($DeptSql)->result();

            if (empty($Departments)) {
                show_error('No Department Assigned');
                return;
            }

              // 🔹 GET DATE RANGE
            $dateRow = $this->Course_Instructor_Model
                ->getAttendanceDateRange($CompanyCode, $LocationCode);

            $fromDate = '';
            $toDate   = '';

            if (!empty($dateRow) && !empty($dateRow->Attendance_Date_Range)) {

                $parts = preg_split('/\s+to\s+/', $dateRow->Attendance_Date_Range);

                $fromDate = $parts[0] ?? '';
                $toDate   = $parts[1] ?? '';
            }

            $this->data['Attendance_From_Date'] = $fromDate;
            $this->data['Attendance_To_Date']   = $toDate;



            $this->data['Departments'] = $Departments;
            $this->data['Faculty_ID'] = $Faculty_ID;

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Course_Instructor/Student_Course_Instructor_Attendance', $this->data);
            $this->load->view('Layout/footer');


        } else {
            redirect(base_url());
        }

    }


    public function Get_CourseType()
    {
        $Session = $this->session->userdata('sess_array');
        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Faculty_ID = $this->GetFacultyID();

        $Department = $this->input->post('Department');

        $data = $this->Course_Instructor_Model->Get_CourseType($CompanyCode, $LocationCode, $Faculty_ID, $Department);

        // echo "<pre>";print_r($data);exit;

        echo json_encode($data);
    }

    public function Get_Batch()
    {
        $Session = $this->session->userdata('sess_array');
        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Faculty_ID = $this->GetFacultyID();

        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');

        $data = $this->Course_Instructor_Model->Get_Batch($CompanyCode, $LocationCode, $Faculty_ID, $Department, $Course_Type);

        echo json_encode($data);
    }


    private function GetFacultyID()
    {
        $Session = $this->session->userdata('sess_array');
        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $MobileNo = trim($Session['UserName']);

        $sql = "SELECT Faculty_ID
            FROM Faculty_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND MobileNo = '$MobileNo'
            AND IsActive = 'Yes'";

        $row = $this->db->query($sql)->row();
        return $row->Faculty_ID;
    }

    public function Get_Course()
    {
        $Session = $this->session->userdata('sess_array');
        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Faculty_ID = $this->GetFacultyID();

        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');

        $data = $this->Course_Instructor_Model->Get_Course($CompanyCode, $LocationCode, $Faculty_ID, $Department, $Course_Type, $Batch);

        echo json_encode($data);
    }

    public function Get_Section()
    {
        $Session = $this->session->userdata('sess_array');
        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Faculty_ID = $this->GetFacultyID();

        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course = $this->input->post('Course');

        $data = $this->Course_Instructor_Model->Get_Section($CompanyCode, $LocationCode, $Faculty_ID, $Department, $Course_Type, $Batch, $Course);
           
        echo json_encode($data);
    }

    public function Get_Semester()
    {
        $Session = $this->session->userdata('sess_array');
        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Faculty_ID = $this->GetFacultyID();

        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course = $this->input->post('Course');
        $Section = $this->input->post('Section');

        // print_r($Course);exit;

        $data = $this->Course_Instructor_Model->Get_Semester($CompanyCode, $LocationCode, $Faculty_ID, $Department, $Course_Type, $Batch, $Course, $Section);

        echo json_encode($data);
    }


    public function Get_DayOrder()
    {
        $Session = $this->session->userdata('sess_array');

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Faculty_ID = $this->GetFacultyID();

        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course = $this->input->post('Course');
        $Section = $this->input->post('Section');
        $Semester = $this->input->post('Semester');

        $data = $this->Course_Instructor_Model->Get_DayOrder(
            $CompanyCode,
            $LocationCode,
            $Faculty_ID,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Section,
            $Semester
        );

        echo json_encode($data);
    }


    public function Get_Assigned_Hours()
    {
        $Session = $this->session->userdata('sess_array');

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Faculty_ID = $this->GetFacultyID();

        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course = $this->input->post('Course');
        $Section = $this->input->post('Section');
        $Semester = $this->input->post('Semester');
        $Day = $this->input->post('Day');

        $data = $this->Course_Instructor_Model->Get_Assigned_Hours(
            $CompanyCode,
            $LocationCode,
            $Faculty_ID,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Section,
            $Semester,
            $Day
        );

        //  echo "<pre>";print_r($data);exit;
        echo json_encode($data);
    }


      public function Student_Attendance_Data()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

        $Login_User_Name = $Session['Name'];
        $User_ID         = $Session['UserName'];

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department      = $this->input->post('Department');
        $Course_Type     = $this->input->post('Course_Type');
        $Batch           = $this->input->post('Batch');
        $Course          = $this->input->post('Course');
        $Section         = $this->input->post('Section');
        $Attendance_Date = $this->input->post('Attendance_Date');

        // echo '<pre>';print_r($Course);exit;

        $result = $this->Course_Instructor_Model->Student_Attendance_Data(
            $CompanyCode,
            $LocationCode,
            $User_ID,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Section,
            $Attendance_Date,
            $Login_User_Name
        );


        // echo '<pre>';print_r($result);exit;

        // Calendar error check
        if (isset($result['error'])) {
            echo json_encode([
                'status'  => false,
                'type'    => 'calendar_missing',
                'message' => $result['message']
            ]);
            return;
        }

        echo json_encode($result);
    } else {

        echo json_encode([
            'status'  => false,
            'type'    => 'session_expired',
            'message' => 'Session expired. Please login again.'
        ]);
    }
}
public function Update_Student_Attendance()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

        $Login_User_Name = $Session['Name'];
        $User_ID         = $Session['UserName'];

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Course_Type     = $this->input->post('Course_Type');
        $Batch           = $this->input->post('Batch');
        $Department      = $this->input->post('Department');
        $Course          = $this->input->post('Course');
        $Section         = $this->input->post('Section');
        $Attendance_Date = $this->input->post('Attendance_Date');

        $result = $this->Course_Instructor_Model->Update_Student_Attendance(
            $CompanyCode,
            $LocationCode,
            $User_ID,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Section,
            $Attendance_Date,
            $Login_User_Name
        );

        echo json_encode($result); // ✅ DIRECT RETURN
    }
    else {
        echo json_encode([
            'success' => false,
            'message' => 'Session expired'
        ]);
    }
}
}