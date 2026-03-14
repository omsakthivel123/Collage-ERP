<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class SMS extends CI_Controller
{

    private $apiKey;
    private $clientId;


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
        $this->load->model('Admin_Model');
        $this->load->model('SMS_Model');

        $this->apiKey = 'fJbsS8zM2mHMKVP1YmUTSdEijduSv3+gfK+lqnsYo9g=';
        $this->clientId = '00362f92-cb23-42a5-8345-9221ab9346a2';
    }


    public function Send()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Fees Mapping List';
            $this->data['Login_User'] = $Session['UserRole'];
            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Assign_Cashier_Details'] = $Assign_Cashier_Details = $this->Admin_Model->Assign_Cashier_Details($CompanyCode, $LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('SMS/Send_SMS', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Balance()
    {
        $url = "https://smsssl.dial4sms.com/api/v2/Balance";
        $params = http_build_query([
            'ApiKey'   => $this->apiKey,
            'ClientId' => $this->clientId
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url . '?' . $params);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $error = curl_error($ch);

        curl_close($ch);

        if ($error) {
            echo json_encode([
                'status' => false,
                'error'  => $error
            ]);
        } else {
            echo $response;
        }
    }


    public function Sender_ID()
    {
        $url = "https://smsssl.dial4sms.com/api/v2/SenderId";
        $params = http_build_query([
            'ApiKey'   => $this->apiKey,
            'ClientId' => $this->clientId
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url . '?' . $params);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $error = curl_error($ch);

        curl_close($ch);

        if ($error) {
            echo json_encode([
                'status' => false,
                'error'  => $error
            ]);
        } else {
            echo $response;
        }
    }

    public function Send_Absent_SMS()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Fees Mapping List';
            $this->data['Login_User'] = $Session['UserRole'];
            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Login_User_Name = $Session['Name'];

            $this->data['Send_Absent_SMS'] = $Send_Absent_SMS = $this->SMS_Model->Send_Absent_SMS($CompanyCode, $LocationCode, $Login_User_Name);
            if ($Send_Absent_SMS) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Absent SMS sent successfully.'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'No students to send SMS or an error occurred.'
                ]);
            }
        } else {

            redirect(base_url());
        }
    }



    public function Send_Report()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Fees Mapping List';
            $this->data['Login_User'] = $Session['UserRole'];
            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            if ($this->input->post()) {

                $this->data['SMS_Send_Report'] = $SMS_Send_Report = $this->SMS_Model->SMS_Send_Report($CompanyCode, $LocationCode);
                echo json_encode($this->data);
                exit();
                
            }


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('SMS/Send_SMS_Report');
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }
}
