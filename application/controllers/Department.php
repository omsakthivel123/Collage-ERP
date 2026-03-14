<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Department extends CI_Controller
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
        $this->load->model('Department_Model');
    }


    protected function set_rule1()
    {
        $rules = array(
            array(
                'field' => 'Batch',
                'label' => 'Batch',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Class',
                'label' => 'Class',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Section',
                'label' => 'Section',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Dept',
                'label' => 'Department',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Class_teacher_name',
                'label' => 'Class Teacher Name',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Class_teacher_code',
                'label' => 'Class Teacher Code',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'User_role',
                'label' => 'User Role',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Username',
                'label' => 'Username',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Password',
                'label' => 'Password',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Confirm_Password',
                'label' => 'Confirm Password',
                'rules' => 'trim|required|matches[Password]'
            )
        );

        return $rules;
    }


    protected function set_rule()
    {
        $rules = array(
            array(
                'field' => 'Course_type',
                'label' => 'Course Type',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Batch',
                'label' => 'Batch',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Dept',
                'label' => 'Department',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Course_name',
                'label' => 'Course Name',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Semester',
                'label' => 'Semester',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Subject_name',
                'label' => 'Subject Name',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Faculty_name',
                'label' => 'Faculty Name',
                'rules' => 'trim|required'
            ),
            array(
                'field' => 'Faculty_code',
                'label' => 'Faculty Code',
                'rules' => 'trim|required'
            )
        );

        return $rules;
    }


    public function  Course_Type()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Get_Course_Type'] = $Get_Course_Type = $this->Department_Model->Get_Course_Type($CompanyCode, $LocationCode);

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

            $this->data['Get_Department'] = $Get_Department = $this->Department_Model->Get_Department($CompanyCode, $LocationCode);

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


            $this->data['Get_Course_Name'] = $Get_Course_Name = $this->Department_Model->Get_Course_Name($CompanyCode, $LocationCode, $Course_type, $department);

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



            $this->data['Get_Semester'] = $Get_Semester = $this->Department_Model->Get_Semester($CompanyCode, $LocationCode, $Course_type, $Batch, $department, $Course_name);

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

            $this->data['Batch_Details'] = $Batch = $this->Department_Model->Batch($CompanyCode, $LocationCode);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }




    public function Add_Subject()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Add New Subject Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Department/Assign_Sub', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }



    public function Insert_Subject_Data()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $current_time = date('Y-m-d H:i:s');

            $data = [
                "Ccode"          => $CompanyCode,
                "Lcode"          => $LocationCode,
                "Course_type"    => $this->input->post("Course_type"),
                "Batch"          => $this->input->post("Batch"),
                "Department"     => $this->input->post("Dept"),
                "Course"     => $this->input->post("Course_name"),
                "Semester"     => $this->input->post("Semester"),
                "SubjectCode"    => $this->input->post("SubCode"),
                "SubjectName"    => $this->input->post("SubName"),
                "Category"       => $this->input->post("Category"),
                "Credits"        => $this->input->post("Credits"),
                "QualifyingGrade" => $this->input->post("Qualifying_Grade"),
                'Status' => 'Yes',
                'createdBy' => $Session['UserName'],
                'CreatedTime' => $current_time,
                'UpdatedBy' => '-',
                'UpdatedTime' => '-',
            ];

            $res = $this->Department_Model->Insert_Subject_Data($data);

            if ($res === false) {
                echo json_encode([
                    "status" => "error",
                    "message" => "Subject already assigned for this class!"
                ]);
            } else {
                echo json_encode([
                    "status" => "success",
                    "message" => "Subject assigned successfully!"
                ]);
            }
        }
    }



    public function Get_Assigend_Subject()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $Ccode       = $Session['Ccode'];
            $Lcode       = $Session['Lcode'];

            $Course_type = $this->input->post('Course_type');
            $Batch       = $this->input->post('Batch');
            $Department  = $this->input->post('Dept');
            $Course      = $this->input->post('Course_name');
            $Semester    = $this->input->post('Semester');

            $result = $this->Department_Model->Get_Assigend_Subject(
                $Ccode,
                $Lcode,
                $Course_type,
                $Batch,
                $Department,
                $Course,
                $Semester
            );

            echo json_encode($result);
        } else {
            redirect(base_url());
        }
    }




    public function Assign_Subject_Teacher()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'Colllage - Assigen Course Mentor ';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];


            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Department/Assign_Sub_Teacher', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }




    public function Get_Subjects_List()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {


            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];



            $Course_type = $this->input->post('Course_type');
            $Batch       = $this->input->post('Batch');
            $Department  = $this->input->post('Dept');
            $Course      = $this->input->post('Course_name');
            $Semester    = $this->input->post('Semester');

            $this->data['Get_Subjects_List'] = $Get_Subjects_List = $this->Department_Model->Get_Subjects_List($CompanyCode, $LocationCode, $Course_type, $Batch, $Department, $Course, $Semester);
            // echo "<pre>";print_r($Get_Subjects_List);exit;

            echo json_encode($this->data);
        } else {
            redirect(base_url());
        }
    }


    public function Get_Dept_Teachers()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $department = $this->input->post('Department');

            $this->data['get_teacher'] = $get_teacher = $this->Department_Model->Get_Dept_Faculty($department);

            // echo "<pre>";print_r($get_teacher);exit;

            echo json_encode($get_teacher);
        } else {
            redirect(base_url());
        }
    }



public function Insert_Course_Mentor()
{
    $Session = $this->session->userdata('sess_array');

    if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
        echo json_encode(['status' => 'error', 'message' => 'Session expired']);
        return;
    }

    // Validation
    $this->form_validation->set_rules('Course_type', 'Course Type', 'required');
    $this->form_validation->set_rules('Batch', 'Batch', 'required');
    $this->form_validation->set_rules('Dept', 'Department', 'required');
    $this->form_validation->set_rules('Course_name', 'Course', 'required');
    $this->form_validation->set_rules('Semester', 'Semester', 'required');
    $this->form_validation->set_rules('Subject_name', 'Subject Name', 'required');
    $this->form_validation->set_rules('Faculty_name', 'Faculty Name', 'required');

    if ($this->form_validation->run() == FALSE) {
        echo json_encode([
            'status' => 'error',
            'message' => strip_tags(validation_errors())
        ]);
        return;
    }

    // Values
    $CompanyCode  = $Session['Ccode'];
    $LocationCode = $Session['Lcode'];

    $Course_type = $this->input->post('Course_type');
    $Batch       = $this->input->post('Batch');
    $Department  = $this->input->post('Dept');
    $Course      = $this->input->post('Course_name');
    $Semester    = $this->input->post('Semester');
    $SubjectName = $this->input->post('Subject_name');
    $FacultyID   = $this->input->post('Faculty_code');

    // Check duplicate
    $check = $this->Department_Model->Check_Dup_Sub_Assigen_entry(
        $CompanyCode, $LocationCode, $Course_type, $Batch, $Department,
        $Course, $Semester, $FacultyID, $SubjectName
    );

    if ($check == 1) {
        echo json_encode([
            'status' => 'error',
            'message' => 'This Course Mentor is already assigned!'
        ]);
        return;
    }

    // Save
    $save = $this->Department_Model->Save_Course_Mentor_Ajax();

    if ($save == 1) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Course Mentor Assigned Successfully!'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database Error! Please try again.'
        ]);
    }
}






    public function Get_Assigend_Cours_Mentor_List()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {


            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $CompanyCode = $CompanyCode;
            $LocationCode = $LocationCode;
            $Course_type = $this->input->post('Course_type');
            $Batch       = $this->input->post('Batch');
            $Department  = $this->input->post('Dept');
            $Course      = $this->input->post('Course_name');
            $Semester    = $this->input->post('Semester');

            $this->data['Mentor_assign_list'] =  $Mentor_assign_list = $this->Department_Model->Get_Assigend_Cours_Mentor_List($CompanyCode, $LocationCode, $Course_type, $Batch, $Department, $Course, $Semester);

            echo  json_encode($Mentor_assign_list);
        } else {
            redirect(base_url());
        }
    }
}
