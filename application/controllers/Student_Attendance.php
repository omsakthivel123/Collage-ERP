<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class Student_Attendance extends CI_Controller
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
        $this->load->model('Student_Attendance_Model');
    }

    public function index()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Student Attendance';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Attendance/Student_Attendance', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Attendance_row_create()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Student Attendance';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Class = $this->input->post('Class');
            $Batch = $this->input->post('Batch');
            $Section = $this->input->post('Section');
            $Attendance_Date = $this->input->post('Attendance_date');



            $this->data['Attendance_row'] =  $Attendance_row = $this->Student_Attendance_Model->Attendance_row_create($CompanyCode, $LocationCode, $Class, $Batch, $Section, $Attendance_Date);
            echo  json_encode($Attendance_row);
        } else {
            redirect('Auth', 'refresh');
        }
    }


    public function Grt_Student_Attendance()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Batch = $this->input->post('Batch');
            $Class = $this->input->post('Class');
            $Section = $this->input->post('Section');
            $Attendance_Date = $this->input->post('Attendance_date');
            $CurrentTime = $this->input->post('CurrentTime');

            $this->data['Attendance_row'] = $Attendance_row = $this->Student_Attendance_Model->Get_Filtered_Attendance_Row($CompanyCode, $LocationCode, $Class, $Batch, $Section, $Attendance_Date, $CurrentTime);


            // echo "<pre>";
            // print_r($this->data);
            // exit;

            echo json_encode($this->data);
        } else {
            redirect(base_url());
        }
    }

    public function Update_Attendance()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $json_data = file_get_contents('php://input');
            $data = json_decode($json_data, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                echo json_encode(['error' => 'Invalid JSON input']);
                return;
            }

            if (isset($data['attendance']) && is_array($data['attendance'])) {
                $processed_data = [];

                foreach ($data['attendance'] as $Attendance_data) {
                    // Ensure that required fields are present
                    if (empty($Attendance_data['Attendance_date']) || empty($Attendance_data['Student_Id'])) {
                        continue;
                    }

                    $CompanyCode =  $Session['Ccode'];
                    $LocationCode = $Session['Lcode'];

                    $batch = $Attendance_data['Batch'] ?? null;
                    $class = $Attendance_data['Class'] ?? null;
                    $section = $Attendance_data['Section'] ?? null;
                    $student_id = $Attendance_data['Student_Id'] ?? null;
                    $shift = $Attendance_data['Shift'] ?? null;

                    if (!$batch || !$class || !$student_id) {
                        continue;
                    }

                    $date_string = $Attendance_data['Attendance_date'];
                    $attendanceStatuses = $Attendance_data['Statuses'];

                    // echo "<pre>";
                    // print_r($attendanceStatuses);
                    // echo "</pre>";
                    // exit;

                    foreach ($attendanceStatuses as $day => $status) {
                        $day_number = ltrim($day, '0');
                        $column_name = "DAY_$day_number";

                        $processed_data[] = [
                            'Ccode' => $CompanyCode,
                            'Lcode' => $LocationCode,
                            'Batch' => $batch,
                            'Class' => $class,
                            'Section' => $section,
                            'Student_Id' => $student_id,
                            'Attendance_date' => $date_string,
                            'Shift' => $shift,
                            $column_name => $status
                        ];
                        // echo "<pre>";
                        // print_r($processed_data);
                        // echo "</pre>";
                    }
                }

                // Print out the processed data for debugging
                // echo "<pre>";
                // print_r($processed_data);
                // echo "</pre>";

                $Attendance_update = $this->Student_Attendance_Model->Update_Attendance($processed_data);
                echo json_encode($Attendance_update);
            } else {
                echo json_encode(['error' => 'Attendance data not found']);
                return;
            }
        } else {
            redirect(base_url());
        }
    }

    public function Report()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();



            if ($_POST) {

                if ($Login_User == 'Parent') {

                    $Institution = $this->input->post('Institution');
                    $Attendance_Date = $this->input->post('Month');


                    $this->data['student_data'] = $student_datas =  $this->Student_model->Student_datas($Institution, $UserId);
                    $Batch = $student_datas->Batch;
                    $Class = $student_datas->ClassName;
                    $Section = $student_datas->Section;
                    $Education_Level = $student_datas->Education_Level;

                    $this->data['Student_Report'] =  $Student_Report = $this->Student_Attendance_Model->Student_Report($Institution, $Education_Level, $Batch, $Class, $Section, $Attendance_Date, $UserId);
                    echo json_encode($this->data);
                    exit;
                } else {

                    $Ccode = $CompanyCode;
                    $Lcode = $LocationCode;
                    $Batch = $this->input->post('Batch');
                    $Class = $this->input->post('Class');
                    $Section =  $this->input->post('Section');
                    $Attendance_Date = $this->input->post('Month');

                    $this->data['Report'] =  $Report = $this->Student_Attendance_Model->Student_Attendance_Report($Ccode, $Lcode, $Batch, $Class, $Section, $Attendance_Date);

                    //      echo "<pre>";
                    // print_r($Report);
                    // echo "</pre>";
                    // exit;
                    echo json_encode($this->data);
                    exit;
                }
            }


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Attendance/Student_Attendance_Report', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }

   public function View_Student_Attendance()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            // 🔹 CHECK ATTENDANCE VIEW RIGHTS
            $rights = $this->Student_Attendance_Model
                ->getAttendanceViewRights($CompanyCode, $LocationCode);

            if (empty($rights) || $rights->Student_Attendance_View == 0) {

                $this->load->view('Layout/Header');
                $this->load->view('Layout/Sidebar');

                echo "
            <div class='main-container'>
                <div class='pd-ltr-20 text-center' style='margin-top:120px;'>
                    <h3 style='color:#c0392b; font-weight:700;'>
                        Student Attendance View Blocked
                    </h3>
                    <p style='font-size:16px;'>
                        This module has been disabled by Administrator.
                    </p>
                </div>
            </div>
            ";

                $this->load->view('Layout/footer');
                return;
            }

            // ✅ ALLOWED
            $this->data['Page_Title'] = 'School - Student Attendance';
            $this->data['Login_User'] = $Session['UserRole'];
            $this->data['Campus_Details'] = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Student/Student_Atten', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }


    public function Semester()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Semester = $this->Student_Attendance_Model->Semester($CompanyCode, $LocationCode);

        echo json_encode([
            "status" => true,
            "Semester_Details" => $Semester
        ]);

    } else {
        echo json_encode(["status" => false]);
    }
}


// public function getMonthlyAttendance()
// {
//     $Session = $this->session->userdata('sess_array');

//     if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

//         $CompanyCode = $Session['Ccode'];
//         $LocationCode = $Session['Lcode'];
//         $Semester = $this->input->post('Semester');

//         $UserRole = $Session['UserRole']; 
//         $StudentID = isset($Session['Student_ID']) ? $Session['Student_ID'] : null;

//         $result = $this->Student_Attendance_Model
//                        ->getMonthlyAttendance($CompanyCode, $LocationCode, $Semester, $UserRole, $StudentID);

//         if (!empty($result)) {

           
//             $total_days = 0;
//             $total_present = 0;
//             $total_leave = 0;

//             foreach($result as $row){
//                 $total_days += $row['Working_Days'];
//                 $total_present += $row['Total_Present'];

              
//                 $total_leave += $row['Total_Absent'];
//             }

//             $attendance_percentage = $total_days > 0 ? round(($total_present / $total_days) * 100, 2) : 0;

//             echo json_encode([
//                 "status" => true,
//                 "data"   => $result,
//                 "total_days" => $total_days,
//                 "total_present" => $total_present,
//                 "total_leave" => $total_leave,
//                 "attendance_percentage" => $attendance_percentage
//             ]);

//         } else {
//             echo json_encode(["status" => false]);
//         }
//     } else {
//         echo json_encode(["status" => false]);
//     }
// }


public function getMonthlyAttendance()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Semester = $this->input->post('Semester');

        $UserRole = $Session['UserRole']; 
        $StudentID = isset($Session['Student_ID']) ? $Session['Student_ID'] : null;

        $result = $this->Student_Attendance_Model
                       ->getMonthlyAttendance($CompanyCode, $LocationCode, $Semester, $UserRole, $StudentID);

        if (!empty($result)) {

            $total_days = 0;
            $total_present = 0;
            $total_leave = 0;

            foreach ($result as $row) {

                $total_days += $row['Calc_Working_Days'];
                $total_present += $row['Calc_Present'];
                $total_leave += $row['Calc_Absent'];
            }

            $attendance_percentage = $total_days > 0
                ? round(($total_present / $total_days) * 100, 2)
                : 0;

            echo json_encode([
                "status" => true,
                "data"   => $result,
                "total_days" => $total_days,
                "total_present" => $total_present,
                "total_leave" => $total_leave,
                "attendance_percentage" => $attendance_percentage
            ]);

        } else {
            echo json_encode(["status" => false]);
        }

    } else {
        echo json_encode(["status" => false]);
    }
}



}
