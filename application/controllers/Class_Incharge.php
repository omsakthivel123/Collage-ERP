<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class Class_Incharge extends CI_Controller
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
        $this->load->model('Approve_Model');
        $this->load->model('Class_Incharge_Model');
    $this->load->model('Master_Model');
    }

 //    public function Student_Attendance_Entry()
    // {
    //     $Session = $this->session->userdata('sess_array');

    //     if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

    //         $this->data['User_ID'] = $User_ID = $Session['UserName'];

    //         $CompanyCode  = $Session['Ccode'];
    //         $LocationCode = $Session['Lcode'];

    //         /* ✅ FETCH ALL CLASS ASSIGNMENTS */
    //         $Sql = "SELECT *
    //                 FROM Class_Incharge_Mst
    //                 WHERE Lcode = '$LocationCode'
    //                 AND Ccode = '$CompanyCode'
    //                 AND UserName = '$User_ID'
    //                 AND IsActive = 'Yes'";

    //         $Query = $this->db->query($Sql)->result();   // ✅ FIXED

    //         /* ✅ SAFETY CHECK */
    //         if (empty($Query)) {

    //             show_error('No class assigned to this Class Incharge');
    //             return;
    //         }

    //         /* ✅ EXTRACT UNIQUE FILTER VALUES */
    //         $Departments  = [];
    //         $CourseTypes  = [];
    //         $Batches      = [];
    //         $Courses      = [];
    //         $Sections     = [];

    //         foreach ($Query as $row) {

    //             $Departments[] = $row->Department;
    //             $CourseTypes[] = $row->Course_Type;
    //             $Batches[]     = $row->Batch;
    //             $Courses[]     = $row->Course;
    //             $Sections[]    = $row->Section;
    //         }

    //         $this->data['Departments'] = array_unique($Departments);

    //         /* ✅ OPTIONAL (if needed later) */
    //         $this->data['Assignments'] = $Query;

    //         /* ✅ LOAD VIEW */
    //         $this->load->view('Layout/Header', $this->data);
    //         $this->load->view('Layout/Sidebar');
    //         $this->load->view('Class_Incharge/Student_Attendance_Entry', $this->data);
    //         $this->load->view('Layout/footer');
    //     } 
    //     else {
    //         redirect(base_url());
    //     }
    // }

    public function Student_Attendance_Entry()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            // 🔹 CHECK USER RIGHTS FIRST
            $rights = $this->Class_Incharge_Model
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

            // ✅ ALLOWED → CONTINUE NORMAL FLOW
            $this->data['User_ID'] = $User_ID = $Session['UserName'];

            $Sql = "SELECT *
                FROM Class_Incharge_Mst
                WHERE Lcode = '$LocationCode'
                AND Ccode = '$CompanyCode'
                AND UserName = '$User_ID'
                AND IsActive = 'Yes'";

            $Query = $this->db->query($Sql)->result();

            if (empty($Query)) {
                show_error('No class assigned to this Class Incharge');
                return;
            }

            $Departments = [];

            foreach ($Query as $row) {
                $Departments[] = $row->Department;
            }

            // 🔹 GET DATE RANGE
            $dateRow = $this->Class_Incharge_Model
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

            $this->data['Departments'] = array_unique($Departments);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Class_Incharge/Student_Attendance_Entry', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }

    public function Assign_Course_Type()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $User_ID = $Session['UserName'];

            $Department = $this->input->post('Department');

            $this->data['Assign_Course_Type'] =
                $this->Approve_Model->Assign_Course_Type(
                    $CompanyCode,
                    $LocationCode,
                    $Department,
                    $User_ID
                );

            echo json_encode($this->data);
        }
    }


    public function Assign_Batch()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $User_ID = $Session['UserName'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');

            $this->data['Assign_Batch'] =
                $this->Approve_Model->Assign_Batch(
                    $CompanyCode,
                    $LocationCode,
                    $Department,
                    $Course_Type,
                    $User_ID
                );

            echo json_encode($this->data);
        }
    }


    public function Assign_Batch_Attendance()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $User_ID      = $Session['UserName'];

        $Department  = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');

        $data['Assign_Batch'] =
            $this->Approve_Model->Assign_Batch_Attendance(
                $CompanyCode,
                $LocationCode,
                $Department,
                $Course_Type,
                $User_ID
            );

        echo json_encode($data);
    }
}

    public function Assign_Course()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $User_ID = $Session['UserName'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');

            $this->data['Assign_Course'] =
                $this->Approve_Model->Assign_Course(
                    $CompanyCode,
                    $LocationCode,
                    $Department,
                    $Course_Type,
                    $Batch,
                    $User_ID
                );

            echo json_encode($this->data);
        }
    }

    public function Assign_Section()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $User_ID = $Session['UserName'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Course = $this->input->post('Course');
              $this->data['Semester_Details'] = $Course_Semester = $this->Master_Model->Semester($CompanyCode, $LocationCode, $Course_Type);

            $this->data['Assign_Section'] =
                $this->Approve_Model->Assign_Section(
                    $CompanyCode,
                    $LocationCode,
                    $Department,
                    $Course_Type,
                    $Batch,
                    $Course,
                    $User_ID
                );

            echo json_encode($this->data);
        }
    }



    public function Assign_Semester()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $this->data['User_ID'] = $User_ID = $Session['UserName'];
            $this->data['Department'] = $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Department = $this->input->post('Department');
            $Course = $this->input->post('Course');
            $Section = $this->input->post('Section');

            $this->data['Assign_Semester'] = $Assign_Semester = $this->Approve_Model->Assign_Semester($CompanyCode, $LocationCode, $Course_Type, $Batch, $Department, $Course, $Section, $User_ID);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

 
//  public function Student_Attendance_Data()
// {
//     $Session = $this->session->userdata('sess_array');

//     if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

//         $Login_User_Name = $Session['Name'];
//         $User_ID         = $Session['UserName'];

//         $CompanyCode  = $Session['Ccode'];
//         $LocationCode = $Session['Lcode'];

//         $Department      = $this->input->post('Department');
//         $Course_Type     = $this->input->post('Course_Type');
//         $Batch           = $this->input->post('Batch');
//         $Course          = $this->input->post('Course');
//         $Section         = $this->input->post('Section');
//         $Attendance_Date = $this->input->post('Attendance_Date');

//         $Student_Attendance_Data = $this->Class_Incharge_Model->Student_Attendance_Data(
//             $CompanyCode,
//             $LocationCode,
//             $User_ID,
//             $Department,
//             $Course_Type,
//             $Batch,
//             $Course,
//             $Section,
//             $Attendance_Date,
//             $Login_User_Name
//         );

//         /* ✅ CALENDAR VALIDATION ERROR */
//         if (isset($Student_Attendance_Data['error'])) {

//             echo json_encode([
//                 'status'  => false,
//                 'type'    => 'calendar_missing',
//                 'message' => $Student_Attendance_Data['message']
//             ]);
//             return;
//         }

//         /* ✅ NORMAL RESPONSE */
//         echo json_encode([
//             'status' => true,
//             'Student_Attendance_Data' => $Student_Attendance_Data
//         ]);

//     } else {

//         echo json_encode([
//             'status'  => false,
//             'type'    => 'session_expired',
//             'message' => 'Session expired. Please login again.'
//         ]);
//     }
// }   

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

        $result = $this->Class_Incharge_Model->Student_Attendance_Data(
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


//   public function Update_Student_Attendance()
//     {


//         $Session = $this->session->userdata('sess_array');
//         if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

//             $Page_Title = 'School - Home Page';
//             $Login_User = $Session['UserRole'];
//             $Login_User_Name = $Session['Name'];
//             $this->data['User_ID'] = $User_ID = $Session['UserName'];
//             $this->data['Department'] = $Login_User_Department = $Session['Department'];

//             $CompanyCode = $Session['Ccode'];
//             $LocationCode = $Session['Lcode'];

//             $Course_Type = $this->input->post('Course_Type');
//             $Batch = $this->input->post('Batch');
//             $Department = $this->input->post('Department');
//             $Course = $this->input->post('Course');
//             $Section = $this->input->post('Section');
//             $Attendance_Date = $this->input->post('Attendance_Date');


//             $this->data['Update_Student_Attendance'] = $Update_Student_Attendance = $this->Class_Incharge_Model->Update_Student_Attendance($CompanyCode, $LocationCode, $User_ID, $Department, $Course_Type, $Batch, $Course, $Section, $Attendance_Date,  $Login_User_Name);

//             echo json_encode($this->data);
//         } else {

//             redirect(base_url());
//         }
//     }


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

        $result = $this->Class_Incharge_Model->Update_Student_Attendance(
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

public function Daily_Attendance_Report()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $User_ID      = $Session['UserName'];

        /* ✅ AJAX REQUEST */
        if ($this->input->post()) {

            $Department       = $this->input->post('Department');
            $Course_Type      = $this->input->post('Course_Type');
            $Batch            = $this->input->post('Batch');
            $Course           = $this->input->post('Course');
            $Section          = $this->input->post('Section');
            $Attendance_Date  = $this->input->post('Attendance_Date');

            /* ✅ SAFETY CHECK */
            if (
                empty($Department) ||
                empty($Course_Type) ||
                empty($Batch) ||
                empty($Course) ||
                empty($Section) ||
                empty($Attendance_Date)
            ) {
                echo json_encode([
                    'status'  => false,
                    'message' => 'Missing required filters'
                ]);
                return;
            }

            /* ✅ FETCH REPORT */
            $Report = $this->Class_Incharge_Model->Daily_Attendance_Report(
                $CompanyCode,
                $LocationCode,
                $User_ID,
                $Department,
                $Course_Type,
                $Batch,
                $Course,
                $Section,
                $Attendance_Date
            );

            echo json_encode([
                'status' => true,
                'Daily_Attendance_Report' => $Report
            ]);

            return;
        }

        /* ✅ PAGE LOAD (Fetch Departments Like Attendance Entry) */

        $Sql = "SELECT DISTINCT Department
                FROM Class_Incharge_Mst
                WHERE Ccode = '$CompanyCode'
                AND Lcode = '$LocationCode'
                AND UserName = '$User_ID'
                AND IsActive = 'Yes'";

        $this->data['Departments'] = $this->db->query($Sql)->result_array();

        $this->load->view('Layout/Header', $this->data);
        $this->load->view('Layout/Sidebar');
        $this->load->view('Class_Incharge/Student_Daily_Attendace_Report', $this->data);
        $this->load->view('Layout/footer');
    } 
    else {
        redirect(base_url());
    }
}

  public function Month_Attendance_Report()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $User_ID      = $Session['UserName'];

        /* ✅ AJAX REQUEST */
        if ($this->input->post()) {

            $Department        = $this->input->post('Department');
            $Course_Type       = $this->input->post('Course_Type');
            $Batch             = $this->input->post('Batch');
            $Course            = $this->input->post('Course');
            $Section           = $this->input->post('Section');
            $Attendance_Month  = $this->input->post('Attendance_Month');

            /* ✅ SAFETY CHECK */
            if (
                empty($Department) ||
                empty($Course_Type) ||
                empty($Batch) ||
                empty($Course) ||
                empty($Section) ||
                empty($Attendance_Month)
            ) {
                echo json_encode([
                    'status'  => false,
                    'message' => 'Missing required filters'
                ]);
                return;
            }

            /* ✅ FETCH REPORT */
            $Report = $this->Class_Incharge_Model->Month_Attendance_Report(
                $CompanyCode,
                $LocationCode,
                $User_ID,
                $Department,
                $Course_Type,
                $Batch,
                $Course,
                $Section,
                $Attendance_Month
            );

            echo json_encode([
                'status' => true,
                'Month_Attendance_Report' => $Report
            ]);

            return;
        }

        /* ✅ PAGE LOAD — FETCH DEPARTMENTS */

        $Sql = "SELECT DISTINCT Department
                FROM Class_Incharge_Mst
                WHERE Ccode = '$CompanyCode'
                AND Lcode = '$LocationCode'
                AND UserName = '$User_ID'
                AND IsActive = 'Yes'";

        $this->data['Departments'] = $this->db->query($Sql)->result();

        $this->load->view('Layout/Header', $this->data);
        $this->load->view('Layout/Sidebar');
        $this->load->view('Class_Incharge/Student_Month_Attendace_Report', $this->data);
        $this->load->view('Layout/footer');
    } 
    else {
        redirect(base_url());
    }
}

public function Semester_Attendance_Report()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $User_ID      = $Session['UserName'];

        /* ✅ AJAX REQUEST */
        if ($this->input->post()) {

            $Department  = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch       = $this->input->post('Batch');
            $Course      = $this->input->post('Course');
            $Section     = $this->input->post('Section');
            $Semester    = $this->input->post('Semester');

            /* ✅ SAFETY CHECK */
            if (
                empty($Department) ||
                empty($Course_Type) ||
                empty($Batch) ||
                empty($Course) ||
                empty($Section) ||
                empty($Semester)
            ) {
                echo json_encode([
                    'status'  => false,
                    'message' => 'Missing required filters'
                ]);
                return;
            }

            $Report = $this->Class_Incharge_Model->Semester_Attendance_Report(
                $CompanyCode,
                $LocationCode,
                $User_ID,
                $Department,
                $Course_Type,
                $Batch,
                $Course,
                $Section,
                $Semester
            );

            echo json_encode([
                'status' => true,
                'Semester_Attendance_Report' => $Report
            ]);

            return;
        }

        /* ✅ PAGE LOAD — FETCH DEPARTMENTS */

        $Sql = "SELECT DISTINCT Department
                FROM Class_Incharge_Mst
                WHERE Ccode = '$CompanyCode'
                AND Lcode = '$LocationCode'
                AND UserName = '$User_ID'
                AND IsActive = 'Yes'";

        $this->data['Departments'] = $this->db->query($Sql)->result();

        $this->load->view('Layout/Header', $this->data);
        $this->load->view('Layout/Sidebar');
        $this->load->view('Class_Incharge/Student_Semester_Attendace_Report', $this->data);
        $this->load->view('Layout/footer');
    } 
    else {
        redirect(base_url());
    }
}

}
