<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class Authentication extends CI_Controller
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
        $this->load->model('Authentication_Model');
    }

    public function index()
    {

        $this->load->view('Authentication/Login');
    }


    //     public function Verify()
    //     {
    //         if ($this->input->post()) {

    //             $UserName = $this->input->post('UserName');
    //             $Password = md5($this->input->post('Password'));

    //             $Login_Details = $this->Authentication_Model->Login_Details_By_User($UserName, $Password);

    //             if ($Login_Details) {

    //                 if ($Login_Details->UserRole == 'Scoto') {

    //                     $sess_array = [
    //                         'Ccode' => '',
    //                         'Lcode' => '',
    //                         'UserRole' => $Login_Details->UserRole,
    //                         'UserName' => $UserName,
    //                         'IsOnLogin' => true
    //                     ];

    //                     $this->session->set_userdata('sess_array', $sess_array);
    //                     $this->session->set_userdata('logged_in', true);

    //                     redirect('Home');
    //                 } else {

    //                     $session_data = [
    //                         'Ccode' => $Login_Details->Ccode,
    //                         'Lcode' => $Login_Details->Lcode,
    //                         'UserRole' => $Login_Details->UserRole,
    //                         'UserName' => $UserName,
    // 'Login_Department' => $Login_Details->Department,
    //                         'IsOnLogin' => true
    //                     ];



    //                     if (
    //                         $Login_Details->UserRole == 'Admin' ||
    //                         $Login_Details->UserRole == 'Hod' ||
    //                         $Login_Details->UserRole == 'Faculty' ||
    //                         $Login_Details->UserRole == 'Class Incharge' ||
    //                          $Login_Details->UserRole == 'Cashier'
    //                     ) {

    //                         $CompanyCode = $Login_Details->Ccode;
    //                         $LocationCode = $Login_Details->Lcode;

    //                         $Sql = "SELECT * FROM Faculty_Mst WHERE Ccode = '$CompanyCode' AND  Lcode = '$LocationCode' AND MobileNo = '$UserName' AND IsActive = 'Yes'";
    //                         $Query = $this->db->query($Sql);

    //                         if ($Query->num_rows() > 0) {
    //                             $Data = $Query->row();
    //                             $session_data['Name'] = $Data->FirstName;
    //                             $session_data['Initial'] = $Data->Initial;
    //                             $session_data['Faculty_ID'] = $Data->Faculty_ID;
    //                             $session_data['Department'] = $Data->Department;
    //                             $session_data['User_ID'] =  $UserName;
    //                         }
    //                 } elseif ($Login_Details->UserRole == 'Student') {



    //                         $Query = $this->db->query("SELECT * FROM Student_Mst 
    //                         WHERE Ccode = '{$Login_Details->Ccode}'
    //                         AND Lcode = '{$Login_Details->Lcode}'
    //                         AND Roll_No = '$UserName'
    //                         AND IsActive = 'Yes'");



    //                         if ($Query->num_rows() > 0) {
    //                             $Data = $Query->row();
    //                             $session_data['Name'] = $Data->FirstName;
    //                             $session_data['Initial'] = $Data->Last_Name;
    //                             $session_data['Student_ID'] = $Data->Student_ID;
    //                             $session_data['Department'] = $Data->Department;
    //                             $session_data['Course'] = $Data->Course;
    //                             $session_data['Semester'] = $Data->Semester;
    //                             $session_data['Section'] = $Data->Section;
    //                             $session_data['Batch'] = $Data->Batch;
    //                         }
    //                     }

    //                     $this->session->set_userdata('sess_array', $session_data);
    //                     $this->session->set_userdata('logged_in', true);

    //                     redirect('Home');
    //                 }
    //             } else {

    //                 $this->session->set_flashdata('error_message', 'Invalid username or password');
    //                 redirect(base_url());
    //             }
    //         } else {
    //             redirect(base_url());
    //         }
    //     }


    public function Verify()
    {
        if ($this->input->post()) {

            $UserName = $this->input->post('UserName');
            $Password = md5($this->input->post('Password'));

            $Login_Details = $this->Authentication_Model->Login_Details_By_User($UserName, $Password);

            // ❌ Invalid Login
            if (!$Login_Details) {
                $this->session->set_flashdata('error_message', 'Invalid username or password');
                redirect(base_url());
            }

            $isAdmin = 0;
            $isCashier = 0;
            $LoginRow = null;

            foreach ($Login_Details as $row) {

                $LoginRow = $row;

                if ($row->UserRole == 'Admin') {
                    $isAdmin = 1;
                }

                if ($row->UserRole == 'Cashier') {
                    $isCashier = 1;
                }
            }

            // SCOTO LOGIN
            if ($LoginRow->UserRole == 'Scoto') {

                $sess_array = [
                    'Ccode' => '',
                    'Lcode' => '',
                    'UserRole' => $LoginRow->UserRole,
                    'UserName' => $UserName,
                    'IsOnLogin' => true
                ];

                $this->session->set_userdata('sess_array', $sess_array);
                $this->session->set_userdata('logged_in', true);

                redirect('Home');
            }

            // NORMAL LOGIN SESSION
            $session_data = [
                'Ccode' => $LoginRow->Ccode,
                'Lcode' => $LoginRow->Lcode,
                'UserRole' => $LoginRow->UserRole,
                'UserName' => $UserName,
                'Login_Department' => $LoginRow->Department,
                'IsOnLogin' => true,

                'IsAdmin' => $isAdmin,
                'IsCashier' => $isCashier
            ];

            // STAFF / ADMIN / CASHIER DETAILS
            if (
                $LoginRow->UserRole == 'Admin' ||
                $LoginRow->UserRole == 'Hod' ||
                $LoginRow->UserRole == 'Faculty' ||
                $LoginRow->UserRole == 'Class Incharge' ||
                $LoginRow->UserRole == 'Cashier'
            ) {

                $CompanyCode = $LoginRow->Ccode;
                $LocationCode = $LoginRow->Lcode;

                $Sql = "SELECT * FROM Faculty_Mst 
                    WHERE Ccode = '$CompanyCode' 
                    AND Lcode = '$LocationCode' 
                    AND MobileNo = '$UserName' 
                    AND IsActive = 'Yes'";

                $Query = $this->db->query($Sql);

                if ($Query->num_rows() > 0) {

                    $Data = $Query->row();

                    $session_data['Name'] = $Data->FirstName;
                    $session_data['Initial'] = $Data->Initial;
                    $session_data['Faculty_ID'] = $Data->Faculty_ID;
                    $session_data['Department'] = $Data->Department;
                    $session_data['User_ID'] = $UserName;
                }
            }

            // STUDENT LOGIN
            elseif ($LoginRow->UserRole == 'Student') {

                $Query = $this->db->query("SELECT * FROM Student_Mst
            WHERE Ccode = '{$LoginRow->Ccode}'
            AND Lcode = '{$LoginRow->Lcode}'
            AND Roll_No = '$UserName'
            AND IsActive = 'Yes'");

                if ($Query->num_rows() > 0) {

                    $Data = $Query->row();

                    $session_data['Name'] = $Data->FirstName;
                    $session_data['Initial'] = $Data->Last_Name;
                    $session_data['Student_ID'] = $Data->Student_ID;
                    $session_data['Department'] = $Data->Department;
                    $session_data['Course'] = $Data->Course;
                    $session_data['Semester'] = $Data->Semester;
                    $session_data['Section'] = $Data->Section;
                    $session_data['Batch'] = $Data->Batch;
                }
            }

            // SET SESSION
            $this->session->set_userdata('sess_array', $session_data);
            $this->session->set_userdata('logged_in', true);

            redirect('Home');
        } else {

            redirect(base_url());
        }
    }


    public function Change_Institution()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || !isset($Session['IsCashier']) || $Session['IsCashier'] != 1) {
            redirect('Home');
        }

        $this->data['institutions'] = $this->Authentication_Model->Get_Institution();

        $this->load->view('Layout/Header');
        $this->load->view('Layout/Sidebar');
        $this->load->view('Home/Institution', $this->data);
        $this->load->view('Layout/Footer');
    }
    public function Switch_Institution($Lcode)
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || !isset($Session['IsCashier']) || $Session['IsCashier'] != 1) {
            redirect(base_url());
        }

        $inst = $this->Authentication_Model->Get_Institution_By_Lcode($Lcode);

        if (!$inst) {
            show_error('Invalid Institution');
        }

        $Session['Ccode'] = $inst->Ccode;
        $Session['Lcode'] = $inst->Lcode;

        $this->session->set_userdata('sess_array', $Session);

        redirect('Home');
    }


    public function Logout()
    {

        $this->session->set_flashdata('logout_message', 'Thank you for using E-Master. Have a good day!');
        $this->session->sess_destroy();
        redirect(base_url());
    }
}
