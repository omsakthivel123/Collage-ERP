<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

require_once FCPATH . 'vendor/razorpay/razorpay/Razorpay.php';
use Razorpay\Api\Api;
class Fees extends CI_Controller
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
    }

    public function index()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/Index');
            $this->load->view('Layout/footer');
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


            $this->data['Course_Type_Detail'] = $Course_Type = $this->Fees_Model->Course_Type($CompanyCode, $LocationCode);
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

            $this->data['Batch_Details'] = $Batch_Detail = $this->Fees_Model->Batch_Detail($CompanyCode, $LocationCode, $Course_Type);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Semester_Details()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_Type = $this->input->post('Course_Type');

            $this->data['Semester_Details'] = $Semester_Details = $this->Fees_Model->Semester_Details($CompanyCode, $LocationCode, $Course_Type);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Fees_Type_Details()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Fees_Type_Details'] = $Fees_Type_Details = $this->Fees_Model->Fees_Type_Details($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Get_Course_Details()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Get_Course_Details'] = $Get_Course_Details = $this->Fees_Model->Get_Course_Details($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Create()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/Fees_Create');
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Update_Fees_Amount()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Update_Fees_Amount'] = $Update_Fees_Amount = $this->Fees_Model->Update_Fees_Amount($CompanyCode, $LocationCode, $Login_User_Name);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Update_Student()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/Fees_Update_Student');
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Update_Fees_Student()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Update_Fees_Student'] = $Update_Fees_Student = $this->Fees_Model->Update_Fees_Student($CompanyCode, $LocationCode, $Login_User_Name);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Student_Fees_List()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/Student_Fees_List');
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Student_Fees_Details()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Student_Fees_Details'] = $Student_Fees_Details = $this->Fees_Model->Student_Fees_Details($CompanyCode, $LocationCode, $Login_User_Name);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Student()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $this->data['Cash_Collecter'] = $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Student_Fees_Data'] = $Student_Fees_Data = $this->Fees_Model->Student_Fees($CompanyCode, $LocationCode);
            $this->data['Student_Data'] = $Student_Data = $this->Fees_Model->Student_Data($CompanyCode, $LocationCode);


            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/Student_Fees_View', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Student_Fees_Pending_Semester()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Student_Fees_Pending_Semester'] = $Student_Fees_Pending_Semester = $this->Fees_Model->Student_Fees_Pending_Semester($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Student_Fees_Pending_Fees_Type()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Student_Fees_Pending_Fees_Type'] = $Student_Fees_Pending_Fees_Type = $this->Fees_Model->Student_Fees_Pending_Fees_Type($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Student_Fees_Amount()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Pending_Fees_Type = $this->input->post('Pending_Fees_Type');

            if ($Pending_Fees_Type == 'Tuition Fee') {

                $this->data['Concession_Student_Fees_Amount'] = $Concession_Student_Fees_Amount = $this->Fees_Model->Concession_Student_Fees_Amount($CompanyCode, $LocationCode);
            }


            $this->data['Student_Fees_Amount'] = $Student_Fees_Amount = $this->Fees_Model->Student_Fees_Amount($CompanyCode, $LocationCode);


            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Submit_Payment()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $Submit_Payment = $this->Fees_Model->Submit_Payment($CompanyCode, $LocationCode, $Login_User_Name);

            if ($Submit_Payment === true) {

                $this->data['Payment_Status'] = [
                    'Status'  => 'Success',
                    'Message' => 'Payment completed successfully.',
                ];
            } else {

                $this->data['Payment_Status'] = [
                    'Status'  => 'Failed',
                    'Message' => 'Payment could not be completed. Please try again.',
                ];
            }


            echo json_encode($this->data);
        } else {

            redirect(base_url());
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

            $this->data['Payment_Histroy'] = $Payment_Histroy = $this->Fees_Model->Payment_Histroy($CompanyCode, $LocationCode, $Student_ID);
   $this->data['Previous_Payment_Histroy'] = $Previous_Payment_Histroy = $this->Fees_Model->Previous_Payment_Histroy($CompanyCode, $LocationCode, $Student_ID);


            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/Payment_Histroy', $this->data);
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

            $this->data['Receipt'] = $Transaction_ID = $this->Fees_Model->Transaction_ID($CompanyCode, $LocationCode, $Transaction_ID);


            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/Payment_Receipt', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }



    public function Consession_Fees_Assign()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $this->data['Cash_Collecter'] = $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/Concession_Amount_Assign');
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


public function Get_Student_Details()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $this->data['Get_Student_Details'] = $this->Fees_Model->Get_Student_Details($CompanyCode, $LocationCode);
        $this->data['Scholarship_Types']   = $this->Fees_Model->Get_Scholarship_Types($CompanyCode, $LocationCode);

        echo json_encode($this->data);

    } else {
        redirect(base_url());
    }
}

    public function Update_Concession_Amount()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Update_Concession_Amount'] = $Update_Concession_Amount = $this->Fees_Model->Update_Concession_Amount($CompanyCode, $LocationCode,$Login_User_Name);

            echo json_encode($this->data);

        } else {

            redirect(base_url());
        }
    }


 public function Previous_Pdf()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Cash_Collecter'] = $Session['Name'];

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $Student_ID = $this->uri->segment(3);
            $Ref_No     = $this->uri->segment(4);


            $this->data['Receipt'] = $Receipt = $this->Fees_Model->Previous_Transaction_By_Student($CompanyCode, $LocationCode, $Student_ID, $Ref_No);

            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/Previous_Payment_Receipt', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }







  public function Student_Fees_Pay()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Cash_Collecter'] = $Session['Name'];

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/Student_Fees_Pay', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }

    public function Student_FeesType_Details()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Student_ID   = $Session['Student_ID'];

            $Fees_Type_Detail = $this->Fees_Model
                ->Fees_Pending_Type($CompanyCode, $LocationCode, $Student_ID);

            echo json_encode([
                'status' => true,
                'data'   => $Fees_Type_Detail
            ]);
        } else {
            redirect(base_url());
        }
    }
    public function Get_Student_Fees_Details()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || empty($Session['IsOnLogin'])) {
            echo json_encode(['status' => false, 'data' => []]);
            return;
        }

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Student_ID   = $Session['Student_ID'];
        $Fees_Type = $this->input->post("Fees_Type");

        $this->data['Get_Student_Fees_Details'] = $Get_Student_Fees_Details = $this->Fees_Model->Get_Student_Fees_Details($CompanyCode, $LocationCode, $Student_ID, $Fees_Type);

        if (empty($Get_Student_Fees_Details)) {
            echo json_encode(0);
            return;
        }

        $Semester = $Get_Student_Fees_Details[0]->Semester;
        $FeesType = $Get_Student_Fees_Details[0]->Fees_Type;

        $conFeesDetails = $this->Fees_Model->Get_ConsessionFees_Details($CompanyCode, $LocationCode, $Student_ID, $Semester);
        $concession = (isset($conFeesDetails[0]) && is_object($conFeesDetails[0]) && property_exists($conFeesDetails[0], 'Fees'))
            ? $conFeesDetails[0]->Fees
            : 0;

        $amount = $Get_Student_Fees_Details[0]->Fees;
        $amountInPaise = intval($amount) * 100;

        $api_key = $this->config->item('Rayzorpay_api_key');
        $api_secret = $this->config->item('Rayzorpay_secret_key');
        $api = new Api($api_key, $api_secret);

        $orderData = [
            'amount' => $amountInPaise,
            'currency' => 'INR',
            'receipt' => 'order_rcptid_' . time(),
            'payment_capture' => 1
        ];

        $razorpayOrder = $api->order->create($orderData);
        $razorpayOrderId = $razorpayOrder['id'];

        $sample = [
            'concession' =>  $concession,
            'fees_details' => $Get_Student_Fees_Details,
        ];

        echo json_encode($sample);
    }

 //    public function fetch_fee()
//     {

//         $Session = $this->session->userdata('sess_array');
//         if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

//             $CompanyCode  = $Session['Ccode'];
//             $LocationCode = $Session['Lcode'];

//             $semesterJson = $this->input->post('semester');
//             $postedAmount = (float) $this->input->post('totalAmount');

//             $semesterArray = json_decode($semesterJson, true);

//             if (!is_array($semesterArray) || count($semesterArray) === 0) {
//                 echo json_encode(['error' => 'Invalid semester data']);
//                 return;
//             }


//             $calculatedAmount = 0;
//             $feestype = null;
//             $semester = null;

//             foreach ($semesterArray as $row) {
//                 $calculatedAmount += (float) ($row['amount'] ?? 0);

//                 // Take first values for reference
//                 if ($feestype === null) {
//                     $feestype = $row['feestype'] ?? null;
//                 }
//                 if ($semester === null) {
//                     $semester = $row['semester'] ?? null;
//                 }
//             }

//             // Safety check
//             if ($calculatedAmount <= 0 || $calculatedAmount != $postedAmount) {
//                 echo json_encode(['error' => 'Invalid payment amount']);
//                 return;
//             }

//             $amountInPaise = (int) round($calculatedAmount * 100);

//             $studentID = $Session['Student_ID'];
//             $studentdetails = $this->Fees_Model->Get_fee($CompanyCode, $LocationCode, $studentID, $feestype, $semester);

//             // echo"<pre>";print_r($studentdetails);exit;


//             /* =============================
//        RAZORPAY ORDER CREATION
//     ============================= */
//             $keyId = "rzp_live_S6OjgQCHsQ73Kr";
//             $keySecret = "27Rv7wbYviBy6LR3m6X5av5c";
//             $razorpay = new Razorpay\Api\Api($keyId, $keySecret);

//             $orderData = [
//                 'amount' => $amountInPaise,
//                 'currency' => 'INR',
//                 'receipt' => 'fees_' . time(),
//                 'payment_capture' => 1,
//             ];

//             try {
//                 $order = $razorpay->order->create($orderData);
//             } catch (Exception $e) {
//                 echo json_encode(['error' => 'Razorpay order creation failed']);
//                 return;
//             }

//             /* =============================
//        RESPONSE
//     ============================= */
//             echo json_encode([
//                 'data1' => $studentdetails,
//                 'data2' => [
//                     'order_id' => $order['id'],
//                     'amount' => $calculatedAmount,
//                     'fees_type' => $feestype,
//                     'semester' => $semester,
//                 ]
//             ]);
//         } else {

//             redirect(base_url());
//         }
//     }





    public function fetch_fee()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $semesterJson = $this->input->post('semester');
            $postedAmount = (float) $this->input->post('totalAmount');

            $semesterArray = json_decode($semesterJson, true);

            if (!is_array($semesterArray) || count($semesterArray) === 0) {
                echo json_encode(['error' => 'Invalid semester data']);
                return;
            }


            $calculatedAmount = 0;
            $feestype = null;
            $semester = null;

            foreach ($semesterArray as $row) {
                $calculatedAmount += (float) ($row['amount'] ?? 0);

                // Take first values for reference
                if ($feestype === null) {
                    $feestype = $row['feestype'] ?? null;
                }
                if ($semester === null) {
                    $semester = $row['semester'] ?? null;
                }
            }

            // Safety check
            if ($calculatedAmount <= 0 || $calculatedAmount != $postedAmount) {
                echo json_encode(['error' => 'Invalid payment amount']);
                return;
            }

            $amountInPaise = (int) round($calculatedAmount * 100);

            $studentID = $Session['Student_ID'];
            $studentdetails = $this->Fees_Model->Get_fee($CompanyCode, $LocationCode, $studentID, $feestype, $semester);

            // echo"<pre>";print_r($studentdetails);exit;


            /* =============================
       RAZORPAY ORDER CREATION
    ============================= */
            $keyId = "rzp_live_S6OjgQCHsQ73Kr";
            $keySecret = "27Rv7wbYviBy6LR3m6X5av5c";
            $razorpay = new Razorpay\Api\Api($keyId, $keySecret);

            $orderData = [
                'amount' => $amountInPaise,
                'currency' => 'INR',
                'receipt' => 'fees_' . time(),
                'payment_capture' => 1,
            ];

            try {
                $order = $razorpay->order->create($orderData);
            } catch (Exception $e) {
                echo json_encode(['error' => 'Razorpay order creation failed']);
                return;
            }

            /* =============================
       RESPONSE
    ============================= */
            echo json_encode([
                'data1' => $studentdetails,
                'data2' => [
                    'order_id' => $order['id'],
                    'amount' => $calculatedAmount,
                    'fees_type' => $feestype,
                    'semester' => $semester,
                ]
            ]);
        } else {

            redirect(base_url());
        }
    }
  
//   public function callback()
//     {
//         $Session = $this->session->userdata('sess_array');
//         if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

//             /* ================= BASIC DATA ================= */
//             $CompanyCode  = $Session['Ccode'];
//             $LocationCode = $Session['Lcode'];
//             $Student_ID   = $Session['Student_ID'];

//             $payment_id = $this->input->post('payment_id');
//             $order_id   = $this->input->post('order_id');

//             $selectedSemesters = json_decode($this->input->post('selectedSemesters'), true);

//             /* ================= VERIFY PAYMENT ================= */
//             $payment = $this->checkPaymentStatus($payment_id);
//             if (!is_array($payment) || ($payment['status'] ?? '') !== 'captured') {
//                 echo "Payment not captured";
//                 return;
//             }

//             /* ================= RAZORPAY CORE ================= */
//             $rzpMethod   = $payment['method'] ?? null;
//             $rzpAmount   = ($payment['amount'] ?? 0) / 100;
//             $rzpCurrency = $payment['currency'] ?? 'INR';
//             $rzpEmail    = $payment['email'] ?? null;
//             $rzpContact  = $payment['contact'] ?? null;

//             /* ================= STUDENT DETAILS ================= */
//             $student = $this->Fees_Model->Student_Details($Student_ID);
//             if (empty($student)) {
//                 echo "Student not found";
//                 return;
//             }
//             $s = $student[0];

//             /* ================= LOOP FEES ================= */
//             foreach ($selectedSemesters as $row) {

//                 $semester = $row['semester'];
//                 $feeType  = $row['feestype'];
//                 $paidNow  = (float)$row['amount'];

//                 /* ===== Fetch Fees ===== */
//                 $feeRow = $this->Fees_Model->check_payment(
//                     $CompanyCode,
//                     $LocationCode,
//                     $Student_ID,
//                     $semester,
//                     $feeType
//                 );

//                 $conRow = $this->Fees_Model->check_Consession_payment(
//                     $CompanyCode,
//                     $LocationCode,
//                     $Student_ID,
//                     $semester,
//                     $feeType
//                 );

//                 if (empty($feeRow)) continue;

//                 $f = $feeRow[0];
//                 $totalFees  = (float)$f->Fees;
//                 $paidBefore = (float)$f->Paid_Amount;
//                 $concession = !empty($conRow) ? (float)$conRow[0]->Fees : 0;

//                 $newPaid = $paidBefore + $paidNow;
//                 $pending = max($totalFees - $newPaid - $concession, 0);
//                 $status  = ($pending == 0) ? 'Paid' : 'Partial';

//                 /* ================= IDS ================= */
//                 $Payment_ID = $this->Fees_Model->generate_payment_id();   // PAY_20260107185557952
//                 $Receipt_No = 'RCPT_' . date('YmdHis');

//                 /* ================= RAZORPAY DETAILS ================= */
//                 $rzp = [
//                     'Razorpay_Method'   => $rzpMethod,
//                     'Razorpay_Amount'   => $paidNow,
//                     'Razorpay_Currency' => $rzpCurrency,
//                     'Razorpay_Card_ID'  => null,
//                     'Razorpay_Card_Last4' => null,
//                     'Razorpay_Card_Network' => null,
//                     'Razorpay_Card_Type' => null,
//                     'Razorpay_Card_Issuer' => null,
//                     'Razorpay_Card_International' => null,
//                     'Razorpay_UPI_ID'   => null,
//                     'Razorpay_UPI_VPA'  => null,
//                     'Razorpay_UPI_App'  => null,
//                     'Razorpay_UPI_Flow' => null,
//                     'Razorpay_Wallet'  => null,
//                     'Razorpay_Bank_Code' => null,
//                     'Razorpay_Bank_Name' => null
//                 ];

//                 /* ===== METHOD BASED ===== */
//                 switch ($rzpMethod) {

//                     case 'upi':
//                         $rzp['Razorpay_UPI_VPA']  = $payment['upi']['vpa'] ?? null;
//                         $rzp['Razorpay_UPI_App']  = $payment['upi']['payer_app'] ?? null;
//                         $rzp['Razorpay_UPI_Flow'] = $payment['upi']['flow'] ?? null;
//                         break;

//                     case 'netbanking':
//                         $rzp['Razorpay_Bank_Name'] = $payment['bank'] ?? null;
//                         $rzp['Razorpay_Bank_Code'] = $payment['bank'] ?? null;
//                         break;

//                     case 'card':
//                         $rzp['Razorpay_Card_ID'] = $payment['card']['id'] ?? null;
//                         $rzp['Razorpay_Card_Last4'] = $payment['card']['last4'] ?? null;
//                         $rzp['Razorpay_Card_Network'] = $payment['card']['network'] ?? null;
//                         $rzp['Razorpay_Card_Type'] = $payment['card']['type'] ?? null;
//                         $rzp['Razorpay_Card_Issuer'] = $payment['card']['issuer'] ?? null;
//                         $rzp['Razorpay_Card_International'] = $payment['card']['international'] ?? null;
//                         break;

//                     case 'wallet':
//                         $rzp['Razorpay_Wallet'] = $payment['wallet'] ?? null;
//                         break;
//                 }

//                 /* ================= INSERT ================= */
//                 $history = array_merge([
//                     'ID'                => $Payment_ID,
//                     'Ccode'             => $CompanyCode,
//                     'Lcode'             => $LocationCode,
//                     'Academic_Year'     => date('Y'),
//                     'Course_Type'       => $s->Course_Type,
//                     'Course_Code'       => $s->Course_Code,
//                     'Course'            => $s->Course,
//                     'Semester'          => $semester,
//                     'Department'        => $s->Department,
//                     'Batch'             => $s->Batch,
//                     'Section'           => $s->Section,
//                     'Admission_No'      => $s->Admission_No,
//                     'Roll_No'           => $s->Roll_No,
//                     'University_Reg_No' => $s->University_Reg_No,
//                     'Student_ID'        => $s->Student_ID,
//                     'Student_Name'      => trim($s->FirstName),
//                     'Student_Mobile'    => $rzpContact,
//                     'Student_Email'     => $rzpEmail,
//                     'Pending_Semester'  => $semester,
//                     'Fees_ID'           => $f->Fees_ID,
//                     'Fees_Type'         => $feeType,
//                     'Fees'              => $totalFees,
//                     'Paid_Amount'       => $paidNow,
//                     'Pending_Amount'    => $pending,
//                     'Concession_Amount' => $concession,
//                     'Payment_Status'    => $status,
//                     'Payment_Mode'      => 'Online',
//                     'Payment_Type'      => 'Razorpay',
//                     'Transaction_No'    => $payment_id,
//                     'Reference_No'      => $order_id,
//                     'Receipt_No'        => $Receipt_No,
//                     'Payment_Date'      => date('Y-m-d'),
//                     'Razorpay_Order_ID' => $order_id,
//                     'Razorpay_Payment_ID' => $payment_id,
//                     'Is_Active'         => 1,
//                     'Is_Cancelled'      => 0,
//                     'CreatedBy'         => $Session['UserName'],
//                     'CreatedTime'       => date('Y-m-d H:i:s'),
//                     'Remarks'           => $status . ' Payment'
//                 ], $rzp);

//                 // echo "<pre>";print_r($history);exit;

//                 $this->db->insert('Payment_History_Mst', $history);

//                 /* ================= UPDATE STUDENT FEES ================= */
//                 $this->Fees_Model->update_payment(
//                     $CompanyCode,
//                     $LocationCode,
//                     $Student_ID,
//                     $semester,
//                     $feeType,
//                     $newPaid,
//                     $pending,
//                     $totalFees,
//                     $concession
//                 );

//                 $this->Fees_Model->update_Concession_payment(
//                     $CompanyCode,
//                     $LocationCode,
//                     $Student_ID,
//                     $semester,
//                     $concession
//                 );
//             }

//             // ✅ Store Transaction_No (payment_id) in session
//             $this->session->set_userdata('LAST_TRANSACTION_NO', $payment_id);

//             // Redirect
//             redirect('Fees/Student_information');
//         } else {

//             redirect(base_url());
//         }
//     }

  
  
  
  
//     public function callback()
// {
//     $Session = $this->session->userdata('sess_array');

//     if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

//         /* ================= BASIC DATA ================= */
//         $CompanyCode  = $Session['Ccode'];
//         $LocationCode = $Session['Lcode'];
//         $Student_ID   = $Session['Student_ID'];

//         $payment_id = $this->input->post('payment_id');   // pay_xxxxxx
//         $order_id   = $this->input->post('order_id');     // order_xxxxxx

//         $selectedSemesters = json_decode($this->input->post('selectedSemesters'), true);

//         if (empty($payment_id) || empty($order_id)) {
//             echo "Invalid Payment Data";
//             return;
//         }

//         /* ================= VERIFY PAYMENT ================= */
//         $payment = $this->checkPaymentStatus($payment_id);

//         if (!is_array($payment) || ($payment['status'] ?? '') !== 'captured') {
//             echo "Payment not captured";
//             return;
//         }

//         /* ================= BANK RRN EXTRACTION ================= */
//         $bankRRN = null;

//         if (!empty($payment['acquirer_data'])) {

//             $bankRRN =
//                 $payment['acquirer_data']['rrn'] ??
//                 $payment['acquirer_data']['bank_transaction_id'] ??
//                 $payment['acquirer_data']['arn'] ??
//                 null;
//         }

//         /* ================= DATE APPEND LOGIC ================= */
//         $paymentDay = date('d', $payment['created_at']);   // ✅ Real payment day
//         $finalTransactionNo = $bankRRN ? ($bankRRN . $paymentDay) : null;

//         /* ================= RAZORPAY CORE ================= */
//         $rzpMethod   = $payment['method'] ?? null;
//         $rzpCurrency = $payment['currency'] ?? 'INR';
//         $rzpEmail    = $payment['email'] ?? null;
//         $rzpContact  = $payment['contact'] ?? null;

//         /* ================= STUDENT DETAILS ================= */
//         $student = $this->Fees_Model->Student_Details($Student_ID);

//         if (empty($student)) {
//             echo "Student not found";
//             return;
//         }

//         $s = $student[0];

//         /* ================= LOOP FEES ================= */
//         foreach ($selectedSemesters as $row) {

//             $semester = $row['semester'];
//             $feeType  = $row['feestype'];
//             $paidNow  = (float)$row['amount'];

//             $feeRow = $this->Fees_Model->check_payment(
//                 $CompanyCode,
//                 $LocationCode,
//                 $Student_ID,
//                 $semester,
//                 $feeType
//             );

//             $conRow = $this->Fees_Model->check_Consession_payment(
//                 $CompanyCode,
//                 $LocationCode,
//                 $Student_ID,
//                 $semester,
//                 $feeType
//             );

//             if (empty($feeRow)) continue;

//             $f = $feeRow[0];

//             $totalFees  = (float)$f->Fees;
//             $paidBefore = (float)$f->Paid_Amount;
//             $concession = !empty($conRow) ? (float)$conRow[0]->Fees : 0;

//             $newPaid = $paidBefore + $paidNow;

//             $pending = max($totalFees - $newPaid - $concession, 0);
//             $status  = ($pending == 0) ? 'Paid' : 'Partial';

//             /* ================= IDS ================= */
//             $Payment_ID = $this->Fees_Model->generate_payment_id();
//             $Receipt_No = 'RCPT_' . date('YmdHis');

//             /* ================= METHOD DETAILS ================= */
//             $rzpCardID = $rzpLast4 = $rzpNetwork = $rzpType = null;
//             $rzpIssuer = $rzpInternational = null;
//             $rzpUPIVPA = $rzpUPIApp = $rzpUPIFlow = null;
//             $rzpWallet = $rzpBank = null;

//             switch ($rzpMethod) {

//                 case 'upi':
//                     $rzpUPIVPA  = $payment['upi']['vpa'] ?? null;
//                     $rzpUPIApp  = $payment['upi']['payer_app'] ?? null;
//                     $rzpUPIFlow = $payment['upi']['flow'] ?? null;
//                     break;

//                 case 'netbanking':
//                     $rzpBank = $payment['bank'] ?? null;
//                     break;

//                 case 'card':
//                     $rzpCardID        = $payment['card']['id'] ?? null;
//                     $rzpLast4         = $payment['card']['last4'] ?? null;
//                     $rzpNetwork       = $payment['card']['network'] ?? null;
//                     $rzpType          = $payment['card']['type'] ?? null;
//                     $rzpIssuer        = $payment['card']['issuer'] ?? null;
//                     $rzpInternational = $payment['card']['international'] ?? null;
//                     break;

//                 case 'wallet':
//                     $rzpWallet = $payment['wallet'] ?? null;
//                     break;
//             }

//             /* ================= INSERT HISTORY ================= */
//             $history = [

//                 'ID'                => $Payment_ID,
//                 'Ccode'             => $CompanyCode,
//                 'Lcode'             => $LocationCode,
//                 'Academic_Year'     => date('Y'),

//                 'Course_Type'       => $s->Course_Type,
//                 'Course_Code'       => $s->Course_Code,
//                 'Course'            => $s->Course,
//                 'Semester'          => $semester,
//                 'Department'        => $s->Department,
//                 'Batch'             => $s->Batch,
//                 'Section'           => $s->Section,

//                 'Admission_No'      => $s->Admission_No,
//                 'Roll_No'           => $s->Roll_No,
//                 'University_Reg_No' => $s->University_Reg_No,

//                 'Student_ID'        => $s->Student_ID,
//                 'Student_Name'      => trim($s->FirstName),

//                 'Student_Mobile'    => $rzpContact,
//                 'Student_Email'     => $rzpEmail,

//                 'Fees_ID'           => $f->Fees_ID,
//                 'Fees_Type'         => $feeType,

//                 'Fees'              => $totalFees,
//                 'Paid_Amount'       => $paidNow,
//                 'Pending_Amount'    => $pending,
//                 'Concession_Amount' => $concession,

//                 'Payment_Status'    => $status,
//                 'Payment_Mode'      => 'Online',
//                 'Payment_Type'      => 'Razorpay',

//                 /* ✅ FINAL REQUIRED FORMAT */
//                 'Transaction_No'        => $finalTransactionNo,  // ✅ RRN + DAY
//                 'Reference_No'          => $order_id,
//                 'Razorpay_Order_ID'     => $order_id,
//                 'Razorpay_Payment_ID'   => $payment_id,

//                 'Receipt_No'        => $Receipt_No,
//                 'Payment_Date'      => date('Y-m-d'),

//                 'Razorpay_Method'   => $rzpMethod,
//                 'Razorpay_Amount'   => $paidNow,
//                 'Razorpay_Currency' => $rzpCurrency,

//                 'Razorpay_Card_ID'  => $rzpCardID,
//                 'Razorpay_Card_Last4' => $rzpLast4,
//                 'Razorpay_Card_Network' => $rzpNetwork,
//                 'Razorpay_Card_Type' => $rzpType,
//                 'Razorpay_Card_Issuer' => $rzpIssuer,
//                 'Razorpay_Card_International' => $rzpInternational,

//                 'Razorpay_UPI_VPA' => $rzpUPIVPA,
//                 'Razorpay_UPI_App' => $rzpUPIApp,
//                 'Razorpay_UPI_Flow'=> $rzpUPIFlow,

//                 'Razorpay_Wallet'  => $rzpWallet,
//                 'Razorpay_Bank_Name' => $rzpBank,

//                 'Is_Active'         => 1,
//                 'Is_Cancelled'      => 0,

//                 'CreatedBy'         => $Session['UserName'],
//                 'CreatedTime'       => date('Y-m-d H:i:s'),
//                 'Remarks'           => $status . ' Payment'
//             ];

//             $this->db->insert('Payment_History_Mst', $history);

//             /* ================= UPDATE FEES ================= */
//             $this->Fees_Model->update_payment(
//                 $CompanyCode,
//                 $LocationCode,
//                 $Student_ID,
//                 $semester,
//                 $feeType,
//                 $newPaid,
//                 $pending,
//                 $totalFees,
//                 $concession
//             );
//         }

//         redirect('Fees/Student_information');

//     } else {
//         redirect(base_url());
//     }
// }

//  public function callback()
// {
//     $Session = $this->session->userdata('sess_array');

//     if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

//         /* ================= BASIC DATA ================= */
//         $CompanyCode  = $Session['Ccode'];
//         $LocationCode = $Session['Lcode'];
//         $Student_ID   = $Session['Student_ID'];

//         $payment_id = $this->input->post('payment_id');   // pay_xxxxxx
//         $order_id   = $this->input->post('order_id');     // order_xxxxxx

//         $selectedSemesters = json_decode($this->input->post('selectedSemesters'), true);

//         if (empty($payment_id) || empty($order_id)) {
//             echo "Invalid Payment Data";
//             return;
//         }

//         /* ================= VERIFY PAYMENT ================= */
//         $payment = $this->checkPaymentStatus($payment_id);

//         if (!is_array($payment) || ($payment['status'] ?? '') !== 'captured') {
//             echo "Payment not captured";
//             return;
//         }

//         /* ================= BANK RRN EXTRACTION ================= */
//         $bankRRN = null;

//         if (!empty($payment['acquirer_data'])) {

//             $bankRRN =
//                 $payment['acquirer_data']['rrn'] ??
//                 $payment['acquirer_data']['bank_transaction_id'] ??
//                 $payment['acquirer_data']['arn'] ??
//                 null;
//         }

//         /* ================= DATE APPEND LOGIC ================= */
//         $paymentDay = date('d', $payment['created_at']);   // ✅ Real payment day
//         $finalTransactionNo = $bankRRN ? ($bankRRN . $paymentDay) : null;

//         /* ================= RAZORPAY CORE ================= */
//         $rzpMethod   = $payment['method'] ?? null;
//         $rzpCurrency = $payment['currency'] ?? 'INR';
//         $rzpEmail    = $payment['email'] ?? null;
//         $rzpContact  = $payment['contact'] ?? null;

//         /* ================= STUDENT DETAILS ================= */
//         $student = $this->Fees_Model->Student_Details($Student_ID);

//         if (empty($student)) {
//             echo "Student not found";
//             return;
//         }

//         $s = $student[0];

//         /* ================= LOOP FEES ================= */
//         foreach ($selectedSemesters as $row) {

//             $semester = $row['semester'];
//             $feeType  = $row['feestype'];
//             $paidNow  = (float)$row['amount'];

//             $feeRow = $this->Fees_Model->check_payment(
//                 $CompanyCode,
//                 $LocationCode,
//                 $Student_ID,
//                 $semester,
//                 $feeType
//             );

//             $conRow = $this->Fees_Model->check_Consession_payment(
//                 $CompanyCode,
//                 $LocationCode,
//                 $Student_ID,
//                 $semester,
//                 $feeType
//             );

//             if (empty($feeRow)) continue;

//             $f = $feeRow[0];

//             $totalFees  = (float)$f->Fees;
//             $paidBefore = (float)$f->Paid_Amount;
//             $concession = !empty($conRow) ? (float)$conRow[0]->Fees : 0;

//             $newPaid = $paidBefore + $paidNow;

//             $pending = max($totalFees - $newPaid - $concession, 0);
//             $status  = ($pending == 0) ? 'Paid' : 'Partial';

//             /* ================= IDS ================= */
//             $Payment_ID = $this->Fees_Model->generate_payment_id();
//             $Receipt_No = 'RCPT_' . date('YmdHis');

//             /* ================= METHOD DETAILS ================= */
//             $rzpCardID = $rzpLast4 = $rzpNetwork = $rzpType = null;
//             $rzpIssuer = $rzpInternational = null;
//             $rzpUPIVPA = $rzpUPIApp = $rzpUPIFlow = null;
//             $rzpWallet = $rzpBank = null;

//             switch ($rzpMethod) {

//                 case 'upi':
//                     $rzpUPIVPA  = $payment['upi']['vpa'] ?? null;
//                     $rzpUPIApp  = $payment['upi']['payer_app'] ?? null;
//                     $rzpUPIFlow = $payment['upi']['flow'] ?? null;
//                     break;

//                 case 'netbanking':
//                     $rzpBank = $payment['bank'] ?? null;
//                     break;

//                 case 'card':
//                     $rzpCardID        = $payment['card']['id'] ?? null;
//                     $rzpLast4         = $payment['card']['last4'] ?? null;
//                     $rzpNetwork       = $payment['card']['network'] ?? null;
//                     $rzpType          = $payment['card']['type'] ?? null;
//                     $rzpIssuer        = $payment['card']['issuer'] ?? null;
//                     $rzpInternational = $payment['card']['international'] ?? null;
//                     break;

//                 case 'wallet':
//                     $rzpWallet = $payment['wallet'] ?? null;
//                     break;
//             }

//             /* ================= INSERT HISTORY ================= */
//             $history = [

//                 'ID'                => $Payment_ID,
//                 'Ccode'             => $CompanyCode,
//                 'Lcode'             => $LocationCode,
//                 'Academic_Year'     => date('Y'),

//                 'Course_Type'       => $s->Course_Type,
//                 'Course_Code'       => $s->Course_Code,
//                 'Course'            => $s->Course,
//                 'Semester'          => $semester,
//                 'Department'        => $s->Department,
//                 'Batch'             => $s->Batch,
//                 'Section'           => $s->Section,

//                 'Admission_No'      => $s->Admission_No,
//                 'Roll_No'           => $s->Roll_No,
//                 'University_Reg_No' => $s->University_Reg_No,

//                 'Student_ID'        => $s->Student_ID,
//                 'Student_Name'      => trim($s->FirstName),

//                 'Student_Mobile'    => $rzpContact,
//                 'Student_Email'     => $rzpEmail,

//                 'Fees_ID'           => $f->Fees_ID,
//                 'Fees_Type'         => $feeType,

//                 'Fees'              => $totalFees,
//                 'Paid_Amount'       => $paidNow,
//                 'Pending_Amount'    => $pending,
//                 'Concession_Amount' => $concession,

//                 'Payment_Status'    => $status,
//                 'Payment_Mode'      => 'Online',
//                 'Payment_Type'      => 'Razorpay',

//                 /* ✅ FINAL REQUIRED FORMAT */
//                 'Transaction_No'        => $finalTransactionNo,  // ✅ RRN + DAY
//                 'Reference_No'          => $order_id,
//                 'Razorpay_Order_ID'     => $order_id,
//                 'Razorpay_Payment_ID'   => $payment_id,

//                 'Receipt_No'        => $Receipt_No,
//                 'Payment_Date'      => date('Y-m-d'),

//                 'Razorpay_Method'   => $rzpMethod,
//                 'Razorpay_Amount'   => $paidNow,
//                 'Razorpay_Currency' => $rzpCurrency,

//                 'Razorpay_Card_ID'  => $rzpCardID,
//                 'Razorpay_Card_Last4' => $rzpLast4,
//                 'Razorpay_Card_Network' => $rzpNetwork,
//                 'Razorpay_Card_Type' => $rzpType,
//                 'Razorpay_Card_Issuer' => $rzpIssuer,
//                 'Razorpay_Card_International' => $rzpInternational,

//                 'Razorpay_UPI_VPA' => $rzpUPIVPA,
//                 'Razorpay_UPI_App' => $rzpUPIApp,
//                 'Razorpay_UPI_Flow'=> $rzpUPIFlow,

//                 'Razorpay_Wallet'  => $rzpWallet,
//                 'Razorpay_Bank_Name' => $rzpBank,

//                 'Is_Active'         => 1,
//                 'Is_Cancelled'      => 0,

//                 'CreatedBy'         => $Session['UserName'],
//                 'CreatedTime'       => date('Y-m-d H:i:s'),
//                 'Remarks'           => $status . ' Payment'
//             ];

//             $this->db->insert('Payment_History_Mst', $history);

//             /* ================= UPDATE FEES ================= */
//             $this->Fees_Model->update_payment(
//                 $CompanyCode,
//                 $LocationCode,
//                 $Student_ID,
//                 $semester,
//                 $feeType,
//                 $newPaid,
//                 $pending,
//                 $totalFees,
//                 $concession
//             );
//         }

//         redirect('Fees/Student_information');

//     } else {
//         redirect(base_url());
//     }
// }





 public function callback()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

        /* ================= BASIC DATA ================= */
        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Student_ID   = $Session['Student_ID'];

        $payment_id = $this->input->post('payment_id');   // pay_xxxxxx
        $order_id   = $this->input->post('order_id');     // order_xxxxxx

        $selectedSemesters = json_decode($this->input->post('selectedSemesters'), true);

        if (empty($payment_id) || empty($order_id)) {
            echo "Invalid Payment Data";
            return;
        }

        /* ================= VERIFY PAYMENT ================= */
        $payment = $this->checkPaymentStatus($payment_id);

     if (!is_array($payment)) {
    echo "Payment verification failed";
    return;
}

/* Order ID safety check */
if (($payment['order_id'] ?? '') !== $order_id) {
    echo "Order mismatch";
    return;
}

/* Accept both authorized & captured (Test mode safe) */
$status = $payment['status'] ?? '';

if (!in_array($status, ['authorized', 'captured'])) {
    echo "Payment failed. Status: " . $status;
    return;
}

        /* ================= BANK RRN EXTRACTION ================= */
        $bankRRN = null;

        if (!empty($payment['acquirer_data'])) {

            $bankRRN =
                $payment['acquirer_data']['rrn'] ??
                $payment['acquirer_data']['bank_transaction_id'] ??
                $payment['acquirer_data']['arn'] ??
                null;
        }

        /* ================= DATE APPEND LOGIC ================= */
        $paymentDay = date('d', $payment['created_at']);   // ✅ Real payment day
$finalTransactionNo = $bankRRN 
    ? ($bankRRN . $paymentDay) 
    : $payment_id;
        /* ================= RAZORPAY CORE ================= */
        $rzpMethod   = $payment['method'] ?? null;
        $rzpCurrency = $payment['currency'] ?? 'INR';
        $rzpEmail    = $payment['email'] ?? null;
        $rzpContact  = $payment['contact'] ?? null;

        /* ================= STUDENT DETAILS ================= */
        $student = $this->Fees_Model->Student_Details($Student_ID);

        if (empty($student)) {
            echo "Student not found";
            return;
        }

        $s = $student[0];

        /* ================= LOOP FEES ================= */
        foreach ($selectedSemesters as $row) {

            $semester = $row['semester'];
            $feeType  = $row['feestype'];
            $paidNow  = (float)$row['amount'];

            $feeRow = $this->Fees_Model->check_payment(
                $CompanyCode,
                $LocationCode,
                $Student_ID,
                $semester,
                $feeType
            );

            $conRow = $this->Fees_Model->check_Consession_payment(
                $CompanyCode,
                $LocationCode,
                $Student_ID,
                $semester,
                $feeType
            );

            if (empty($feeRow)) continue;

            $f = $feeRow[0];

            $totalFees  = (float)$f->Fees;
            $paidBefore = (float)$f->Paid_Amount;
            $concession = !empty($conRow) ? (float)$conRow[0]->Fees : 0;

            $newPaid = $paidBefore + $paidNow;

            $pending = max($totalFees - $newPaid - $concession, 0);
            $status  = ($pending == 0) ? 'Paid' : 'Partial';

            /* ================= IDS ================= */
            $Payment_ID = $this->Fees_Model->generate_payment_id();
            $Receipt_No = 'RCPT_' . date('YmdHis');

            /* ================= METHOD DETAILS ================= */
            $rzpCardID = $rzpLast4 = $rzpNetwork = $rzpType = null;
            $rzpIssuer = $rzpInternational = null;
            $rzpUPIVPA = $rzpUPIApp = $rzpUPIFlow = null;
            $rzpWallet = $rzpBank = null;

            switch ($rzpMethod) {

                case 'upi':
                    $rzpUPIVPA  = $payment['upi']['vpa'] ?? null;
                    $rzpUPIApp  = $payment['upi']['payer_app'] ?? null;
                    $rzpUPIFlow = $payment['upi']['flow'] ?? null;
                    break;

                case 'netbanking':
                    $rzpBank = $payment['bank'] ?? null;
                    break;

                case 'card':
                    $rzpCardID        = $payment['card']['id'] ?? null;
                    $rzpLast4         = $payment['card']['last4'] ?? null;
                    $rzpNetwork       = $payment['card']['network'] ?? null;
                    $rzpType          = $payment['card']['type'] ?? null;
                    $rzpIssuer        = $payment['card']['issuer'] ?? null;
                    $rzpInternational = $payment['card']['international'] ?? null;
                    break;

                case 'wallet':
                    $rzpWallet = $payment['wallet'] ?? null;
                    break;
            }

            /* ================= INSERT HISTORY ================= */
            $history = [

                'ID'                => $Payment_ID,
                'Ccode'             => $CompanyCode,
                'Lcode'             => $LocationCode,
                'Academic_Year'     => date('Y'),

                'Course_Type'       => $s->Course_Type,
                'Course_Code'       => $s->Course_Code,
                'Course'            => $s->Course,
               'Semester'          => $s->Semester,
                'Pending_Semester'     => $semester,  
                'Department'        => $s->Department,
                'Batch'             => $s->Batch,
                'Section'           => $s->Section,
 'DOB'        => $s->DOB,
                'Admission_No'      => $s->Admission_No,
                'Roll_No'           => $s->Roll_No,
                'University_Reg_No' => $s->University_Reg_No,

                'Student_ID'        => $s->Student_ID,
                'Student_Name'      => trim($s->FirstName),

                'Student_Mobile'    => $rzpContact,
                'Student_Email'     => $rzpEmail,

                'Fees_ID'           => $f->Fees_ID,
                'Fees_Type'         => $feeType,

                'Fees'              => $totalFees,
                'Paid_Amount'       => $paidNow,
                'Pending_Amount'    => $pending,
                'Concession_Amount' => $concession,

                'Payment_Status'    => $status,
                'Payment_Mode'      => 'Online',
                'Payment_Type'      => 'Razorpay',

                /* ✅ FINAL REQUIRED FORMAT */
                'Transaction_No'        => $finalTransactionNo,  // ✅ RRN + DAY
                'Reference_No'          => $order_id,
                'Razorpay_Order_ID'     => $order_id,
                'Razorpay_Payment_ID'   => $payment_id,

                'Receipt_No'        => $Receipt_No,
                'Payment_Date'      => date('Y-m-d'),

                'Razorpay_Method'   => $rzpMethod,
                'Razorpay_Amount'   => $paidNow,
                'Razorpay_Currency' => $rzpCurrency,

                'Razorpay_Card_ID'  => $rzpCardID,
                'Razorpay_Card_Last4' => $rzpLast4,
                'Razorpay_Card_Network' => $rzpNetwork,
                'Razorpay_Card_Type' => $rzpType,
                'Razorpay_Card_Issuer' => $rzpIssuer,
                'Razorpay_Card_International' => $rzpInternational,

                'Razorpay_UPI_VPA' => $rzpUPIVPA,
                'Razorpay_UPI_App' => $rzpUPIApp,
                'Razorpay_UPI_Flow'=> $rzpUPIFlow,

                'Razorpay_Wallet'  => $rzpWallet,
                'Razorpay_Bank_Name' => $rzpBank,

                'Is_Active'         => 1,
                'Is_Cancelled'      => 0,

                'CreatedBy'         => $Session['UserName'],
                'CreatedTime'       => date('Y-m-d H:i:s'),
                'Remarks'           => $status . ' Payment'
            ];

            $this->db->insert('Payment_History_Mst', $history);

            /* ================= UPDATE FEES ================= */
            $this->Fees_Model->update_payment(
                $CompanyCode,
                $LocationCode,
                $Student_ID,
                $semester,
                $feeType,
                $newPaid,
                $pending,
                $totalFees,
                $concession
            );
        }

$this->session->set_userdata('LAST_TRANSACTION_NO', $finalTransactionNo);

redirect('Fees/Student_information');
    } else {
        redirect(base_url());
    }
}
    public function checkPaymentStatus($payment_id)
    {

        // print_r($_POST);exit;
        // $url = 'https://api.razorpay.com/v1/payments/' . $payment_id;
        // $key_id = 'rzp_test_ERi8OTWrDXP06W';
        // $key_secret = 'OKoqpHyItVsgJQVhwckW37j4';

           $url = 'https://api.razorpay.com/v1/payments/' . $payment_id;
        $key_id = 'rzp_live_S6OjgQCHsQ73Kr';
        $key_secret = '27Rv7wbYviBy6LR3m6X5av5c';

        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode($key_id . ':' . $key_secret)
        ));

        // Execute cURL session
        $result = curl_exec($ch);
        $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // Check if request was successful
        if ($http_status === 200) {
            $response_array = json_decode($result, true);
            curl_close($ch); // Close cURL session
            return $response_array;
        } else {
            curl_close($ch); // Close cURL session
            return 'error';
        }
    }

    public function Student_information()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $payment_id = $this->session->userdata('LAST_TRANSACTION_NO');
            if (empty($payment_id)) {
                show_error('Transaction not found');
                return;
            }

            $payment_data = $this->Fees_Model->live_payment_id($payment_id);
            if (empty($payment_data)) {
                show_error('Payment record not found');
                return;
            }

            $studentId = $payment_data[0]->Student_ID;

            $Student_info  = $this->Fees_Model->Student_info($studentId);
            $Student_login = $this->Fees_Model->Student_login($studentId);

            /* ---------- SAFE DATA PASS ---------- */
            $this->data = [
                'result'        => $payment_data,
                'Student_info'  => $Student_info ? $Student_info : null,
                'Student_login' => $Student_login ? $Student_login : null
            ];

            /* ---------- Load views ---------- */
            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/student_info', $this->data);
            $this->load->view('Layout/Footer');
        } else {

            redirect(base_url());
        }
    }


    public function live_payment_reciept()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {


            /* ---------- Transaction ID ---------- */
            $payment_id = $this->session->userdata('LAST_TRANSACTION_NO');
            if (empty($payment_id)) {
                show_error('Transaction not found');
                return;
            }

            $this->data['payment_data'] = $this->Fees_Model->live_payment_reciept($payment_id);

            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/Online_Payment_Receipt', $this->data);
            $this->load->view('Layout/Footer');
        } else {

            redirect(base_url());
        }
    }

    public function payment_reciept_live($Receipt_No = null)
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            if (empty($Receipt_No)) {
                show_error('Receipt number not found');
            }


            // Use Query Builder (SAFE)
            $this->db->where('Receipt_No', $Receipt_No);
            $query = $this->db->get('Payment_History_Mst');
            $this->data['result'] = $query->row();

            if (empty($this->data['result'])) {
                show_error('Receipt details not found');
            }

            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/Instant_Receipt', $this->data);
            $this->load->view('Layout/Footer');
        } else {
            redirect(base_url());
        }
    }

   public function check_Transaction_Id()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {
            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Transaction_ID = $this->input->post('Transaction_ID');


            $exists = $this->Fees_Model->Transaction_Exists($CompanyCode, $LocationCode, $Transaction_ID);

            echo json_encode(['exists' => $exists]);
        } else {

            redirect(base_url());
        }
    }
	
// public function Student_Payment_Details()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

    //         $this->data['Page_Title'] = $Page_Title = 'Student Feedback';
    //         $this->data['Login_User'] = $Login_User = $Session['UserRole'];

    //         $CompanyCode = $Session['Ccode'];
    //         $LocationCode = $Session['Lcode'];

    //         $this->load->view('Layout/Header', $this->data);
    //         $this->load->view('Layout/Sidebar');
    //         $this->load->view('Student/Student_Payment_History', $this->data);
    //         $this->load->view('Layout/footer');
    //     } else {

    //         redirect(base_url());
    //     }
    // }


public function Student_Payment_Details()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        // 🔹 CHECK FEES BALANCE RIGHTS
        $rights = $this->Fees_Model
                       ->getFeesRights($CompanyCode, $LocationCode);

        if (empty($rights) || $rights->Student_Fees_Balance_View == 0) {

            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');

            echo "
            <div class='main-container'>
                <div class='pd-ltr-20 text-center' style='margin-top:120px;'>
                    <h3 style='color:#c0392b; font-weight:700;'>
                        Student Payment Details Blocked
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
        $this->data['Page_Title'] = 'Student Payment Details';
        $this->data['Login_User'] = $Session['UserRole'];

        $this->load->view('Layout/Header', $this->data);
        $this->load->view('Layout/Sidebar');
        $this->load->view('Student/Student_Payment_History', $this->data);
        $this->load->view('Layout/footer');

    } else {
        redirect(base_url());
    }
}


    public function Student_Payment()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Student_ID = $Session['Student_ID'];
            $Department = $Session['Department'];
            $Batch = $Session['Batch'];
            $Course = $Session['Course'];
            $Section = $Session['Section'];
            $Semester = $this->input->post('Semester');

            $data = $this->Fees_Model->Student_Payment(
                $CompanyCode,
                $LocationCode,
                $Student_ID,
                $Department,
                $Batch,
                $Course,
                $Section,
                $Semester
            );

            echo json_encode([
                'status' => true,
                'data' => $data
            ]);

        } else {
            redirect(base_url());
        }
    }

    public function Print_Receipt($ID)
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $data['Receipt'] = $this->Fees_Model
                ->Get_Receipt_By_ID($CompanyCode, $LocationCode, $ID);

            $this->load->view('Student/Receipt_Print_View', $data);
        }
    }

 public function Collect_Fees()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];



            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Fees_Management/Collect_Fees');
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Get_Student_Payments()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department  = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch       = $this->input->post('Batch');
            $Course      = $this->input->post('Course');
            $Section     = $this->input->post('Section');
            $Semester    = $this->input->post('Semester');

            $data = $this->Fees_Model->Get_Student_Payments(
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
                'data'   => $data
            ]);
        }
    }
    public function Search_Collect_Fees()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $search = trim($this->input->post('search'));   // ✅ sanitize

            $data = $this->Fees_Model->Get_Collect_fee(
                $CompanyCode,
                $LocationCode,
                $search
            );

            echo json_encode([
                'status' => true,
                'data'   => $data
            ]);
        }
    }

    public function Search_Student_Fees()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $search = trim($this->input->post('search'));

        $data = $this->Fees_Model->Search_Student_Fees(
            $CompanyCode,
            $LocationCode,
            $search
        );

        echo json_encode([
            'status' => true,
            'data'   => $data
        ]);
    }
}

}
