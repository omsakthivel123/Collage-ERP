<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class Student extends CI_Controller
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
        $this->load->model('Student_Model');
    }

     public function index()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        // 🔹 CHECK FEEDBACK RIGHTS
        $rights = $this->Student_Model
                       ->getFeedbackRights($CompanyCode, $LocationCode);

        if (empty($rights) || $rights->Student_Feedback_Entry == 0) {

            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');

            echo "
            <div class='main-container'>
                <div class='pd-ltr-20 text-center' style='margin-top:120px;'>
                    <h3 style='color:#c0392b; font-weight:700;'>
                        Student Feedback Blocked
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
        $this->data['Page_Title'] = 'Student Feedback';
        $this->data['Login_User'] = $Session['UserRole'];

        $this->load->view('Layout/Header', $this->data);
        $this->load->view('Layout/Sidebar');
        $this->load->view('Student/Student_FeedBack', $this->data);
        $this->load->view('Layout/footer');

    } else {
        redirect(base_url());
    }
}

    public function FeedBack_Semester()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Student_ID = $Session['Student_ID'];
            $Department = $Session['Department'];
            $Batch = $Session['Batch'];
            $Course = $Session['Course'];


            $Semester = $this->Student_Model->FeedBack_Semester($CompanyCode, $LocationCode, $Student_ID, $Department, $Batch, $Course);
            echo json_encode($Semester);
        } else {

            redirect(base_url());
        }
    }

    public function FeedBack_Subjects()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Department = $Session['Department'];
            $Batch = $Session['Batch'];
            $Course = $Session['Course'];
            $Section = $Session['Section'];

            $Semester = $this->input->post('Semester');
            $Subjects = $this->Student_Model->FeedBack_Subjects(
                $CompanyCode,
                $LocationCode,
                $Batch,
                $Department,
                $Course,
                $Section,
                $Semester
            );


            echo json_encode($Subjects);

        } else {
            redirect(base_url());
        }
    }

    public function FeedBack_Staff()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Batch = $Session['Batch'];
            $Department = $Session['Department'];
            $Course = $Session['Course'];
            $Section = $Session['Section'];

            $Semester = $this->input->post('Semester');
            $Subject_Code = $this->input->post('Subject_Code');

            $Staff = $this->Student_Model->FeedBack_Staff(
                $CompanyCode,
                $LocationCode,
                $Batch,
                $Department,
                $Course,
                $Section,
                $Semester,
                $Subject_Code
            );

            echo json_encode($Staff);

        } else {
            redirect(base_url());
        }
    }


    public function Get_Feedback_Questions()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode(['status' => false]);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Batch = $Session['Batch'];
        $Course = $Session['Course'];
        $Section = $Session['Section'];
        $Student_ID = $Session['Student_ID'];

        $Semester = $this->input->post('Semester');
        $Subject_Code = $this->input->post('Subject_Code');
        $Faculty_ID = $this->input->post('Faculty_ID');

        $this->load->model('Student_Model');

        $result = $this->Student_Model->Get_Feedback_Questions(
            $CompanyCode,
            $LocationCode,
            $Batch,
            $Course,
            $Section,
            $Semester,
            $Subject_Code,
            $Faculty_ID,
            $Student_ID
        );


        if (isset($result['already']) && $result['already'] === true) {

            echo json_encode([
                'already' => true
            ]);
            return;
        }


        echo json_encode([
            'status' => true,
            'data' => $result['data']
        ]);
    }


    public function Save_Feedback()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Batch = $Session['Batch'];
            $Course = $Session['Course'];
            $Section = $Session['Section'];
            $Student_ID = $Session['Student_ID'];
            $Student_Name = $Session['Name'];

            $Semester = $this->input->post('Semester');
            $Subject_Code = $this->input->post('Subject_Code');
            $Faculty_ID = $this->input->post('Faculty_ID');
            $Feedback = $this->input->post('Feedback');

            if (empty($Semester) || empty($Subject_Code) || empty($Faculty_ID) || empty($Feedback)) {

                echo json_encode([
                    'status' => false,
                    'message' => 'Required fields missing'
                ]);
                return;
            }

            $result = $this->Student_Model->Save_Feedback(
                $CompanyCode,
                $LocationCode,
                $Batch,
                $Course,
                $Section,
                $Semester,
                $Subject_Code,
                $Faculty_ID,
                $Student_ID,
                $Student_Name,
                $Feedback
            );

            echo json_encode($result);

        } else {
            redirect(base_url());
        }
    }

    public function Subject_FeedBack_HOD()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $this->data['Department'] = $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Student/Subject_FeedBack', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Get_Feedback_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode(['status' => false]);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course_Code = $this->input->post('Course_Code');
        $Section = $this->input->post('Section');
        $Semester = $this->input->post('Semester');
        $View_Type = $this->input->post('View_Type');

        if (
            empty($Department) ||
            empty($Course_Type) ||
            empty($Batch) ||
            empty($Course_Code) ||
            empty($Section) ||
            empty($Semester) ||
            empty($View_Type)
        ) {

            echo json_encode([
                'status' => false,
                'message' => 'Required fields missing'
            ]);
            return;
        }

        $this->load->model('Student_Model');

        $data = $this->Student_Model->Get_Feedback_Report(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course_Code,
            $Section,
            $Semester,
            $View_Type
        );

        echo json_encode([
            'status' => true,
            'data' => $data
        ]);
    }


    // public function Subject_FeedBack_CI()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

    //         $Page_Title = 'School - Home Page';
    //         $Login_User = $Session['UserRole'];
    //         $Login_User_Name = $Session['Name'];
    //         $this->data['Department'] = $Login_User_Department = $Session['Department'];

    //         $CompanyCode = $Session['Ccode'];
    //         $LocationCode = $Session['Lcode'];

    //         $this->load->view('Layout/Header', $this->data);
    //         $this->load->view('Layout/Sidebar');
    //         $this->load->view('Student/Class_Incharge_FeedBack', $this->data);
    //         $this->load->view('Layout/footer');
    //     } else {

    //         redirect(base_url());
    //     }
    // }

    public function Subject_FeedBack_CI()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['User_ID'] = $User_ID = $Session['UserName'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            /* ✅ FETCH ALL CLASS ASSIGNMENTS */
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
            $CourseTypes = [];
            $Batches = [];
            $Courses = [];
            $Sections = [];

            foreach ($Query as $row) {

                $Departments[] = $row->Department;
                $CourseTypes[] = $row->Course_Type;
                $Batches[] = $row->Batch;
                $Courses[] = $row->Course;
                $Sections[] = $row->Section;
            }

            $this->data['Departments'] = array_unique($Departments);


            $this->data['Assignments'] = $Query;
            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Student/Class_Incharge_FeedBack', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }

    public function Get_Feedback_Report_CI()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode(['status' => false]);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course = $this->input->post('Course');
        $Section = $this->input->post('Section');
        $Semester = $this->input->post('Semester');

        $this->load->model('Student_Model');

        $data = $this->Student_Model->Get_Feedback_Report_CI(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Section,
            $Semester
        );

        echo json_encode([
            'status' => true,
            'data' => $data
        ]);
    }



    public function Subject_FeedBack_Admin()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $this->data['Department'] = $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Student/Admin_FeedBack', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    // public function Pending_FeedBack()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

    //         $Page_Title = 'School - Home Page';
    //         $Login_User = $Session['UserRole'];
    //         $Login_User_Name = $Session['Name'];
    //         $this->data['Department'] = $Login_User_Department = $Session['Department'];

    //         $CompanyCode = $Session['Ccode'];
    //         $LocationCode = $Session['Lcode'];

    //         $this->load->view('Layout/Header', $this->data);
    //         $this->load->view('Layout/Sidebar');
    //         $this->load->view('Student/FeedBack_Pending', $this->data);
    //         $this->load->view('Layout/footer');
    //     } else {

    //         redirect(base_url());
    //     }
    // }


    public function Pending_FeedBack()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['User_ID'] = $User_ID = $Session['UserName'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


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

            /* ✅ EXTRACT UNIQUE FILTER VALUES */
            $Departments = [];
            $CourseTypes = [];
            $Batches = [];
            $Courses = [];
            $Sections = [];

            foreach ($Query as $row) {

                $Departments[] = $row->Department;
                $CourseTypes[] = $row->Course_Type;
                $Batches[] = $row->Batch;
                $Courses[] = $row->Course;
                $Sections[] = $row->Section;
            }

            $this->data['Departments'] = array_unique($Departments);


            $this->data['Assignments'] = $Query;


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Student/FeedBack_Pending', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }


    public function FeedBack_Subjects_CI()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $Department = $this->input->post('Department');
            $Batch = $this->input->post('Batch');
            $Course = $this->input->post('Course');
            $Section = $this->input->post('Section');
            $Semester = $this->input->post('Semester');

            if (!$Batch || !$Department || !$Course || !$Section || !$Semester) {
                echo json_encode([]);
                return;
            }

            $Subjects = $this->Student_Model->FeedBack_Subjects(
                $CompanyCode,
                $LocationCode,
                $Batch,
                $Department,
                $Course,
                $Section,
                $Semester
            );

            echo json_encode($Subjects);
            exit;
        }

        echo json_encode([]);
    }


    public function Pending_Feedback_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Course = $this->input->post('Course');
            $Section = $this->input->post('Section');
            $Semester = $this->input->post('Semester');
            $Subject_Code = $this->input->post('Subject_Code');

            $data = $this->Student_Model->Get_Pending_Feedback_Students(
                $CompanyCode,
                $LocationCode,
                $Department,
                $Course_Type,
                $Batch,
                $Course,
                $Section,
                $Semester,
                $Subject_Code
            );

            echo json_encode([
                'status' => true,
                'data' => $data
            ]);
            exit;
        }

        echo json_encode(['status' => false]);
    }


    public function FeedBack_Chart()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $this->data['Department'] = $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Student/FeedBack_Chart', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Get_Academic_Years()
    {
        $currentMonth = date('n');
        $currentYear = date('Y');


        if ($currentMonth >= 6) {
            $startYear = $currentYear;
        } else {
            $startYear = $currentYear - 1;
        }

        $years = [];


        for ($i = 6; $i >= 0; $i--) {
            $year1 = $startYear - $i;
            $year2 = $year1 + 1;
            $years[] = $year1 . "-" . $year2;
        }

        echo json_encode([
            "status" => true,
            "data" => $years
        ]);
    }

    public function Get_Pie_Chart_Data()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode([
                "status" => false,
                "message" => "Session expired"
            ]);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Academic_Year = $this->input->post('Academic_Year');
        $Semester_Type = $this->input->post('Semester_Type');

        if (empty($Academic_Year) || empty($Semester_Type)) {
            echo json_encode([
                "status" => false,
                "message" => "Academic Year and Semester required"
            ]);
            return;
        }

        $data = $this->Student_Model->Get_Question_Wise_Pie_Data(
            $CompanyCode,
            $LocationCode,
            $Academic_Year,
            $Semester_Type
        );

        if (empty($data)) {
            echo json_encode([
                "status" => false,
                "data" => []
            ]);
            return;
        }

        $finalData = [];
        $totalRespondents = 0;

        foreach ($data as $row) {

            $total = (int) $row->Total_Response;

            if ($total == 0)
                continue;

            $totalRespondents += $total;

            $finalData[] = [
                "Question" => $row->Question,

                "Excellent" => round(($row->Excellent_Count / $total) * 100, 1),
                "Very_Good" => round(($row->VeryGood_Count / $total) * 100, 1),
                "Good" => round(($row->Good_Count / $total) * 100, 1),
                "Average" => round(($row->Average_Count / $total) * 100, 1),
                "Below_Average" => round(($row->BelowAverage_Count / $total) * 100, 1),

                "Total_Response" => $total
            ];
        }

        echo json_encode([
            "status" => true,
            "total" => $totalRespondents,
            "data" => $finalData
        ]);
    }


}