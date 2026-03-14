<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class Admission extends CI_Controller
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
        $this->load->model('Fees_Model');
        $this->load->model('Master_Model');
        $this->load->model('Admission_Model');
    }


    public function index()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Fees Mapping List';
            $this->data['Login_User'] = $Session['UserRole'];
            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Campus_Details'] = $this->IT_Model->Campus_Details();

            $this->data['Admission_Student'] = $Admission_Student = $this->Admission_Model->Admission_Student($CompanyCode, $LocationCode);


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admission/Admission_Fees', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Student_List()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Course = $this->input->post('Course');
            $Section = $this->input->post('Section');
            $Semester = $this->input->post('Semester');

            $this->data['Student_List'] = $Student_List = $this->Admission_Model->Student_List($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Section, $Semester);

            if ($Student_List  == 0) {

                $this->data['Student_List'] = $Message = [
                    'Icon' => 'Error',
                    'Status' => 'Warning',
                    'Message' => 'Student details could not be found.'

                ];

                echo json_encode($this->data);
            } else {

                echo json_encode($this->data);
            }
        } else {

            redirect(base_url());
        }
    }

    public function Student()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $this->data['Cash_Collecter'] = $Login_User_Name = $Session['Name'];

            // Receiving GET values
            $Student_ID = $this->input->get('Student_ID');
            $Department = $this->input->get('Department');
            $Batch = $this->input->get('Batch');
            $Course = $this->input->get('Course');
            $Section = $this->input->get('Section');

            $this->data['Student_Fees_Data'] = $Student_Fees_Data = $this->Admission_Model->Student_Fees($CompanyCode, $LocationCode, $Student_ID, $Department, $Batch, $Course, $Section);

            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admission/Student_Fees_View', $this->data);
            $this->load->view('Layout/Footer');
        } else {
            redirect(base_url());
        }
    }

    public function Submit_Payment()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || !$Session['IsOnLogin']) {
            echo json_encode([
                'Payment_Status' => [
                    'Status'  => 'Failed',
                    'Message' => 'Session expired. Please login again.'
                ]
            ]);
            return;
        }

        $result = $this->Admission_Model->Submit_Payment(
            $Session['Ccode'],
            $Session['Lcode'],
            $Session['Name']
        );

        //    echo "<pre>";print_r($result);exit;
        if (is_array($result)) {

            if ($result['status'] === true) {

                echo json_encode([
                    'Payment_Status' => [
                        'Status'  => 'Success',
                        'Message' => 'Payment completed successfully',
                        'Data'    => $result   // 🔥 FULL STUDENT DETAILS
                    ]
                ]);
            } else {

                echo json_encode([
                    'Payment_Status' => [
                        'Status'  => 'Failed',
                        'Message' => $result['message']
                    ]
                ]);
            }
        } else {

            echo json_encode([
                'Payment_Status' => [
                    'Status'  => 'Failed',
                    'Message' => 'Unexpected system error'
                ]
            ]);
        }
    }



    public function Payment_Histroy()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $this->data['Cash_Collecter'] = $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Student_ID = $this->uri->segment(3);

            // print_r($Student_ID);exit;

            $this->data['Payment_Histroy'] = $Payment_Histroy = $this->Admission_Model->Payment_Histroy($CompanyCode, $LocationCode, $Student_ID);

            // echo "<pre>"; print_r($Payment_Histroy);exit;

            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admission/Payment_Histroy', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Pdf()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $this->data['Cash_Collecter'] = $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Transaction_ID = $this->uri->segment(3);

            $this->data['Receipt'] = $Transaction_ID = $this->Admission_Model->Transaction_ID($CompanyCode, $LocationCode, $Transaction_ID);

            // echo "<pre>"; print_r($Transaction_ID);exit;


            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admission/Payment_Receipt', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }
}
