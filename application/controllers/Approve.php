<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class Approve extends CI_Controller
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
    }

    public function Assign_Class_Incharge()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Class_Incharge_Details'] = $Class_Incharge_Details = $this->Approve_Model->Class_Incharge_Details($CompanyCode, $LocationCode, $Login_User_Department);



            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Approve/Assign_Class_Incharge', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


   
    public function Delete_Class_Incharge(
        $Faculty_ID = null,
        $Course_Type = null,
        $Batch = null,
        $Section = null
    ) {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Department   = $Session['Department'];

        if (!$Faculty_ID || !$Course_Type || !$Batch || !$Section) {
            $this->session->set_flashdata('error', 'Invalid request');
            redirect('Approve/Assign_Class_Incharge');
            return;
        }

        $result = $this->Approve_Model->deleteClassIncharge(
            $CompanyCode,
            $LocationCode,
            $Faculty_ID,
            $Department,
            $Course_Type,
            $Batch,
            $Section
        );

        if ($result) {
            $this->session->set_flashdata('success', 'Deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Record not found');
        }

        redirect('Approve/Assign_Class_Incharge');
    }



    public function Faculty_Detail()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');

            $this->data['Faculty_Detail'] = $Faculty_Detail = $this->Approve_Model->Faculty_Detail($CompanyCode, $LocationCode, $Department);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Course_Type()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Course_Type_Detail'] = $Course_Type = $this->Approve_Model->Course_Type($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Batch_Detail()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_Type = $this->input->post('Course_Type');

            $this->data['Batch_Details'] = $Batch_Detail = $this->Approve_Model->Batch_Detail($CompanyCode, $LocationCode, $Course_Type);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Course_Detail()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');

            $this->data['Course_Detail'] = $Course_Detail = $this->Approve_Model->Course_Detail($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }



        public function Department_Course()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $Session['Department'];
            $Course_Type = $this->input->post('Course_Type');

            $this->data['Course_Detail'] = $Department_Course = $this->Approve_Model->Department_Course($CompanyCode, $LocationCode, $Department, $Course_Type);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }




    public function Section_Detail()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');

            $this->data['Section_Detail'] = $Section_Detail = $this->Approve_Model->Section_Detail($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

   public function Save_Assign_Incharge()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Login_User_Name = $Session['Name'];

        // ✅ FORCE LOGIN DEPARTMENT
        $Department = $Session['Department'];

        /* ✅ GET POST VALUES */
        $Faculty_ID   = $this->input->post('Faculty_ID');
        $Course_Type  = $this->input->post('Course_Type');
        $Batch        = $this->input->post('Batch');
        $Course       = $this->input->post('Course');
        $Section      = $this->input->post('Section');
        $Semester     = $this->input->post('Semester');

        /* ✅ SAVE */
        $Save_Assign_Incharge = $this->Approve_Model->Save_Assign_Incharge(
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
        );

        if ($Save_Assign_Incharge == 1) {

            $this->session->set_flashdata('success', 'Class Incharge Assigned Successfully!');
        } elseif ($Save_Assign_Incharge == 2) {

            $this->session->set_flashdata('error', 'Class Incharge already assigned for this Department / Course / Batch / Section / Semester.');
        } else {

            $this->session->set_flashdata('error', 'Save Failed.');
        }

        redirect(base_url('Approve/Assign_Class_Incharge'));
    }


    public function Add_Subject()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $this->data['Department'] = $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            if ($this->input->post()) {


                $this->data['Add_Subject'] = $Add_Subject = $this->Approve_Model->Add_Subject($CompanyCode, $LocationCode, $Login_User_Name);


                if ($Add_Subject == 1) {

                    $this->data['Add_Subject'] = [
                        'Type' => 'Error',
                        'Message' => 'Already This Subject Added Kindly Check It.'
                    ];
                } else {
                    $this->data['Add_Subject'] = [
                        'Type' => 'Success',
                        'Message' => 'Subject Has Been Added Successfully.'
                    ];
                }

                echo json_encode($this->data);
                exit();
            }


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Subject/Add_Subject', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Get_Added_Subject()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Department = $this->input->post('Department');
            $Course = $this->input->post('Course');
            $Semester = $this->input->post('Semester');



            $this->data['Get_Added_Subject'] = $Get_Added_Subject = $this->Approve_Model->Get_Added_Subject($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Semester);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Add_Course_Instructor()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $this->data['Department'] = $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            if ($this->input->post()) {


                $this->data['Add_Subject'] = $Add_Subject = $this->Approve_Model->Add_Subject($CompanyCode, $LocationCode, $Login_User_Name);


                if ($Add_Subject == 1) {

                    $this->data['Add_Subject'] = [
                        'Type' => 'Error',
                        'Message' => 'Already This Subject Added Kindly Check It.'
                    ];
                } else {
                    $this->data['Add_Subject'] = [
                        'Type' => 'Success',
                        'Message' => 'Subject Has Been Added Successfully.'
                    ];
                }

                echo json_encode($this->data);
                exit();
            }


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Subject/Add_Course_Instructor', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Get_Added_Subjects()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Department = $this->input->post('Department');
            $Course = $this->input->post('Course');
            $Semester = $this->input->post('Semester');



            $this->data['Get_Added_Subjects'] = $Get_Added_Subjects = $this->Approve_Model->Get_Added_Subjects($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Semester);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Get_Added_Subjects_Details()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Department = $this->input->post('Department');
            $Course = $this->input->post('Course');
            $Semester = $this->input->post('Semester');
            $Subject_Code = $this->input->post('Subject_Code');



            $this->data['Get_Added_Subjects_Details'] = $Get_Added_Subjects_Details = $this->Approve_Model->Get_Added_Subjects_Details($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Semester, $Subject_Code);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Department()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Department'] = $Department = $this->Approve_Model->Department($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Teaching_Faculty(){

         $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

             $Department = $this->input->post('Department');

            $this->data['Teaching_Faculty'] = $Teaching_Faculty = $this->Approve_Model->Teaching_Faculty($CompanyCode, $LocationCode, $Department);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }


    }


    public function Save_Course_Instructor(){

        
         $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Save_Course_Instructor'] = $Save_Course_Instructor = $this->Approve_Model->Save_Course_Instructor($CompanyCode, $LocationCode,$Login_User_Name,$Login_User_Department);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Course_Instructor_List(){

        
         $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

             $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Department = $this->input->post('Department');
            $Course = $this->input->post('Course');
            $Section = $this->input->post('Section');

            $this->data['Course_Instructor_List'] = $Course_Instructor_List = $this->Approve_Model->Course_Instructor_List($CompanyCode, $LocationCode,$Login_User_Name,$Login_User_Department, $Course_Type, $Course, $Batch,$Section);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }
}
