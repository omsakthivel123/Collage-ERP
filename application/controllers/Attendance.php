<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class Attendance extends CI_Controller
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
        $this->load->model('Route_Model');
        $this->load->model('Attendance_Model');
        $this->load->model('Student_Attendance_Model');
        $this->data['Campus_Details'] = $this->IT_Model->Campus_Details();
    }


    public function index()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Bus_Details'] = $Bus_Details = $this->Route_Model->Bus_Details($CompanyCode, $LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Attendance/Faculty_Attendance_Entry', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Check()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Bus_Details'] = $Bus_Details = $this->Route_Model->Bus_Details($CompanyCode, $LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Attendance/Faculty_Month_Attendance', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Faculty_Details()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Faculty_Details'] = $Faculty_Details = $this->Attendance_Model->Faculty_Details($CompanyCode, $LocationCode);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Attendance_Log()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Month = $this->input->post('Selected_Month');
            $Faculty_ID = $this->input->post('Faculty_ID');

            $this->data['Attendance_Log'] = $Attendance_Log = $this->Attendance_Model->Attendance_Log($CompanyCode, $LocationCode, $Month, $Faculty_ID);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }



    public function Apply_Leave()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Leave Management';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Bus_Details'] = $Bus_Details = $this->Route_Model->Bus_Details($CompanyCode, $LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Leave_Management/Faculty_Leave_Apply', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }



    public function Student_Attendance()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School -Student Attendance Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Attendance/Student_Attendance', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function  Course_Type()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Get_Course_Type'] = $Get_Course_Type = $this->Attendance_Model->Get_Course_Type($CompanyCode, $LocationCode);

            // echo "<pre>";print_r($Get_Course_Type);exit;

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Get_Department()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Get_Department'] = $Get_Department = $this->Attendance_Model->Get_Department($CompanyCode, $LocationCode);

            // echo "<pre>";print_r($Get_Department);exit;

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Get_Course_Name()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_type = $this->input->post('Course_type');
            $department = $this->input->post('Dept');


            $this->data['Get_Course_Name'] = $Get_Course_Name = $this->Attendance_Model->Get_Course_Name($CompanyCode, $LocationCode, $Course_type, $department);

            // echo "<pre>";print_r($Get_Course_Name);exit;

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Get_Semester()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_type = $this->input->post('Course_type');
            $Batch = $this->input->post('Batch');
            $department = $this->input->post('Dept');
            $Course_name = $this->input->post('Course_name');



            $this->data['Get_Semester'] = $Get_Semester = $this->Attendance_Model->Get_Semester($CompanyCode, $LocationCode, $Course_type, $Batch, $department, $Course_name);

            // echo "<pre>";print_r($Get_Course_Name);exit;

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }



    public function Batch()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Batch_Details'] = $Batch = $this->Attendance_Model->Batch($CompanyCode, $LocationCode);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }




    public function Get_Section()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Get_Section'] = $Get_Section = $this->Attendance_Model->Get_Section($CompanyCode, $LocationCode);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Get_Student()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_type  = $this->input->post('Course_type');
            $Batch        = $this->input->post('Batch');
            $Department   = $this->input->post('Department');
            $Course_name  = $this->input->post('Course_name');
            $Section      = $this->input->post('Section');
            $Semester     = $this->input->post('Semester');

            $Get_Students = $this->Attendance_Model
                ->Get_Students($CompanyCode, $LocationCode, $Course_type, $Batch, $Department, $Course_name, $Section, $Semester);

            echo json_encode($Get_Students);  // IMPORTANT FIX
        } else {
            redirect(base_url());
        }
    }


    public function Student_Attendance_Update()
    {
        $Session = $this->session->userdata('sess_array');
        if (empty($Session) || !isset($Session['IsOnLogin']) || $Session['IsOnLogin'] !== TRUE) {
            redirect('Auth', 'refresh');
            return;
        }

        if ($_POST && isset($_POST['rows']) && is_array($_POST['rows'])) {
            $rows = $_POST['rows'];

            //         	echo '<pre>';
            // print_r($rows);exit;


            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $records = [];

            foreach ($rows as $row) {
                $studentId    = $row['StudentId'];
                $Admission_No = $row['Admission_No'];
                $studentName  = $row['Name'];
                $semester     = $row['Semester'];
                $CourseType   = $row['Course_type'];
                $Department   = $row['Department'];
                $Batch        = $row['Batch'];
                $CourseName   = $row['Course_name'];
                $Section      = $row['Section'];
                $date = $row['date'];
                $attendanceValues = $row['AttendanceValues'];

                // Transform AttendanceValues into hour-based array
                $hourData = [];
                foreach ($attendanceValues as $hour => $status) {
                    $hourData["hour_" . ($hour + 1)] = $status; // Generate hour labels dynamically
                }

                // Get month from the date
                $dateTime = new DateTime($date);
                $Month = $dateTime->format('F');

                // Get day of month for header name
                $dayOfMonth = (int) $dateTime->format('j');
                $HeaderName = 'DAY_' . $dayOfMonth;

                // Calculate total present hours
                $totalPresent = 0;
                foreach ($attendanceValues as $hour => $value) {
                    if ($value == 1 || $value == -1 || $value == -2) {
                        $totalPresent += 1;
                    }
                }

                // Determine attendance status based on total present values
                if ($totalPresent >= 3) {
                    $status = "P";
                    $convertday = 1;
                    $aconvertday = 0;
                } else {
                    $status = "A";
                    $convertday = 0;
                    $aconvertday = 1;
                }



                $std = $this->Attendance_Model->Get_Students_Id($studentId);
                $gender = $std[0]->Gender;
                $parent_mobile = $std[0]->Student_Mobile;


                $records[] = [
                    'CompanyCode' => $CompanyCode,
                    'LocationCode' => $LocationCode,
                    'CourseType'  => $CourseType,
                    'Department' => $Department,
                    'Batch'       => $Batch,
                    'Section'     => $Section,
                    'CourseName'  => $CourseName,
                    'Semester'    => $semester,
                    'StudentId'   => $studentId,
                    'Admission_No' => $Admission_No,
                    'StudentName' => $studentName,
                    'Date'        => $date,
                    'Attendance' => $hourData,
                    'AttendanceStatus' => $status,
                    'TotalPresent' => $convertday,
                    'TotalAbsent' => $aconvertday,
                    'Month' => $Month,
                    'Gender'      => $gender,
                    'Mobile'      => $parent_mobile,
                    $HeaderName   => $status
                ];
            }

            // echo '<pre>';
            // print_r($records);exit;


            if (!empty($records)) {

                $query1 = $this->Attendance_Model->save_record_hours($records);
                $query2 = $this->Attendance_Model->save_record_day($records);


                // Assuming save_record_hours and save_record_day return true/false or some meaningful result
                if ($query1 && $query2) {
                    echo json_encode($query2);
                    exit;
                }
            }
        }
        exit; // Ensure script execution stops after sending JSON response

    }


    public function Student_Attendance_Report()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School -Student Attendance Report';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Attendance/Student_Attendance_Report', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Get_Student_Attendance_Report()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Course_type  = $this->input->post('Course_type');
        $Batch        = $this->input->post('Batch');
        $Department   = $this->input->post('Department');
        $Course_name  = $this->input->post('Course_name');
        $Semester     = $this->input->post('Semester');
        $Section      = $this->input->post('Section');
        $Date         = $this->input->post('date');

        $result = $this->Attendance_Model
            ->Get_Student_Attendance_Report(
                $CompanyCode,
                $LocationCode,
                $Course_type,
                $Batch,
                $Department,
                $Course_name,
                $Semester,
                $Section,
                $Date
            );


    // echo "<pre>";print_r($sql);exit;
        echo json_encode($result);
    } else {
        redirect(base_url());
    }
}


   public function Attendance_Complition_Report()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';

            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $this->data['User_ID'] = $User_ID = $Session['UserName'];
            $this->data['Department'] = $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            if ($this->input->post()) {

                $Course_Type = $this->input->post('Course_Type');
                $Batch = $this->input->post('Batch');
                $Department = $this->input->post('Department');
                $Course = $this->input->post('Course');
                $Section = $this->input->post('Section');
                $Semester = $this->input->post('Semester');

                $this->data['Semester_Attendance_Report'] = $Semester_Attendance_Report = $this->Class_Incharge_Model->Semester_Attendance_Report($CompanyCode, $LocationCode, $User_ID, $Department, $Course_Type, $Batch, $Course, $Section, $Semester);
                echo json_encode($this->data);
                exit();
            }

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Attendance/Attendance_Complition_Report', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


   public function OverAll_Attendance_Student_Data()
{
    $Session = $this->session->userdata('sess_array');
    if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Date       = $this->input->post('Date');
        $Department = $this->input->post('Department'); 

        if ($Department === "" || $Department === null) {
            $Department = null;
        }

        $data = $this->Attendance_Model
            ->Get_Department_Attendance_Summary(
                $CompanyCode,
                $LocationCode,
                $Date,
                $Department
            );

        echo json_encode($data);
    } else {
        redirect(base_url());
    }
}

}
