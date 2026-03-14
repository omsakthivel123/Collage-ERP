<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Essl extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->helper('form');
        $this->load->helper('file');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->model('Essl_Model');
        $this->load->database();
    }

    public function index()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Essl/Essl_Attendance_Download', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Logs()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {


            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            if ($this->input->post()) {

                $Attendance_Date = $this->input->post('Attendance_Date'); // YYYY-MM-DD

                $python  = "C:\\Python313\\python.exe";
                $script = "D:\\Essl\\download_punch_data.py";

                $json = shell_exec("$python $script $Attendance_Date");

                $Attendance_Logs = json_decode($json, true);

                if (isset($data['error'])) {
                    echo "Python Error: " . $data['error'];
                    return;
                }

                $this->data['Save_Logs'] = $Save_Logs = $this->Essl_Model->Save_Logs($CompanyCode, $LocationCode, $Attendance_Date, $Attendance_Logs);

                if ($Save_Logs == 1) {
                    $this->session->set_flashdata('success', 'Attendance logs saved successfully!');
                } else {
                    $this->session->set_flashdata('error', 'No logs saved or an error occurred.');
                }


                redirect('Essl');
            }

            echo "No date selected.";
        } else {
            redirect(base_url());
        }
    }
}
