<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class Master extends CI_Controller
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
        $this->load->model('Master_Model');
    }

    public function School_List()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Home Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Master/School_List', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function New_Student()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Add New Student Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();
            $this->data['Admission_NO'] = $Application_No = $this->Master_Model->Admission_NO();


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Master/Add_Student', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Student()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Add New Student Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];
            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();
            $this->data['Admission_No'] = $Admission_ID = $this->Master_Model->Admission_No();
            $this->data['Student_Details'] = $Student_Details = $this->Master_Model->Student_Details($CompanyCode, $LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Master/Student_List', $this->data);
            $this->load->view('Layout/footer');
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

            $Course_Type = $this->input->post('Course_Type');

            $this->data['Batch_Details'] = $Batch = $this->Master_Model->Batch($CompanyCode, $LocationCode, $Course_Type);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Semester()
    {

        $Session = $this->session->userdata('sess_array');


        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {


            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];


            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $CourseType = $this->input->post('Course_Type');

            // print_r($CourseType);exit;
            $this->data['Semester_Details'] = $Semester = $this->Master_Model->Semester($CompanyCode, $LocationCode, $CourseType);

            echo json_encode($this->data);
        } else {
            redirect(base_url());
        }
    }


    public function Section()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Class = $this->input->post('Class');
            $Batch = $this->input->post('Batch');

            $this->data['Section_Details'] = $Section = $this->Master_Model->Section($CompanyCode, $LocationCode, $Class, $Batch);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }
 public function updateSingleRoll()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $studentId = $this->input->post('Student_ID');
            $rollNo    = $this->input->post('Roll_No');

            if (empty($studentId) || empty($rollNo)) {
                echo json_encode(['status' => false]);
                return;
            }
            $result = $this->Master_Model->updateRollById($CompanyCode, $LocationCode, $studentId, $rollNo);
            echo json_encode($result);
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

            $this->data['Student_List'] = $Student_List = $this->Master_Model->Student_List($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Section, $Semester);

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

    public function State()
    {

        $this->data['State_Details'] = $State = $this->Master_Model->State();

        echo json_encode($this->data);
    }


    public function District()
    {


        $this->data['District_Details'] = $District = $this->Master_Model->District();

        echo json_encode($this->data);
    }


    // public function Admission_New()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

    //         $this->data['Page_Title'] = $Page_Title = '';
    //         $this->data['Login_User'] = $Login_User = $Session['UserRole'];

    //         $CompanyCode =  $Session['Ccode'];
    //         $LocationCode = $Session['Lcode'];


    //         if ($this->input->post()) {


    //             echo"<pre>";print_r($_POST);exit;


    //             $result = $this->Master_Model->Admission_New($CompanyCode, $LocationCode, $Login_User);

    //             if ($result == "image_exists") {
    //                 $this->session->set_flashdata('msg_type', 'error');
    //                 $this->session->set_flashdata('msg_text', 'Image already exists!');
    //             } elseif ($result == "upload_failed") {
    //                 $this->session->set_flashdata('msg_type', 'error');
    //                 $this->session->set_flashdata('msg_text', 'Image upload failed!');
    //             } elseif ($result == "student_exists") {
    //                 $this->session->set_flashdata('msg_type', 'warning');
    //                 $this->session->set_flashdata('msg_text', 'Student already exists!');
    //             } elseif ($result == "insert_failed") {
    //                 $this->session->set_flashdata('msg_type', 'error');
    //                 $this->session->set_flashdata('msg_text', 'Student not inserted!');
    //             } elseif ($result == "success") {
    //                 $this->session->set_flashdata('msg_type', 'success');
    //                 $this->session->set_flashdata('msg_text', 'Student Added Successfully!');
    //             }

    //             redirect('Master/New_Student');
    //         }
    //     } else {
    //         redirect(base_url());
    //     }
    // }



    public function Admission_New()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            if ($this->input->post()) {


                $result = $this->Master_Model->Admission_New($CompanyCode, $LocationCode, $Login_User);

                if ($result == "update_success") {
                    $this->session->set_flashdata('msg_type', 'success');
                    $this->session->set_flashdata('msg_text', 'Student Updated Successfully!');
                } elseif ($result == "no_record_found") {
                    $this->session->set_flashdata('msg_type', 'error');
                    $this->session->set_flashdata('msg_text', 'No record found to update!');
                } elseif ($result == "no_change") {
                    $this->session->set_flashdata('msg_type', 'info');
                    $this->session->set_flashdata('msg_text', 'No changes detected!');
                }

                redirect('Master/Student_Profile/' . $this->input->post('Admission_No'));
            }
        } else {
            redirect(base_url());
        }
    }


    public function Faculty()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Faculty Details Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Master/Faculty_List', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Faculty_List()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Faculty_Type = $this->input->post('Faculty_Type');


            $this->data['Faculty_List'] = $Faculty_List = $this->Master_Model->Faculty_List($CompanyCode, $LocationCode, $Faculty_Type);

            if ($Faculty_List  == 0) {

                $this->data['Faculty_List'] = $Message = [
                    'Icon' => 'Error',
                    'Status' => 'Warning',
                    'Message' => 'Faculty details could not be found.'

                ];

                echo json_encode($this->data);
            } else {

                echo json_encode($this->data);
            }
        } else {

            redirect(base_url());
        }
    }

  public function Toggle_Faculty_Status()
{
    $Session = $this->session->userdata('sess_array');

    if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
        echo json_encode(['success' => false, 'message' => 'Session expired']);
        return;
    }

    

    $this->Master_Model->toggleFacultyStatus(
        $Session['Ccode'],
        $Session['Lcode'],
        $this->input->post('Faculty_ID'),
        $this->input->post('MobileNo'),   // UserID
        $this->input->post('Department'),
        $this->input->post('FacultyActive'),
        $this->input->post('HodStatus'),
        $this->input->post('ClassInchargeActive'),
        $this->input->post('LoginStatus'),
        $Session['UserRole']               // UpdatedBy
    );

    echo json_encode(['success' => true]);
}


    public function New_Faculty()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Add New Student Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();
            $this->data['Faculty_ID'] = $Faculty_ID = $this->Master_Model->Faculty_ID();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Master/Add_Faculty', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Department()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Department_Detail'] = $Department_Details = $this->Master_Model->Department($CompanyCode, $LocationCode);
            $this->data['Section_Detail'] = $Section_Details = $this->Master_Model->Section($CompanyCode, $LocationCode);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Bank()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Bank_Details'] = $Bank_Details = $this->Master_Model->Bank();

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Faculty_Reg_New()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            if ($this->input->post()) {

                $result = $this->Master_Model->Faculty_Reg_New($CompanyCode, $LocationCode, $Login_User);

                if ($result == "image_exists") {
                    $this->session->set_flashdata('msg_type', 'error');
                    $this->session->set_flashdata('msg_text', 'Image already exists!');
                } elseif ($result == "upload_failed") {
                    $this->session->set_flashdata('msg_type', 'error');
                    $this->session->set_flashdata('msg_text', 'Image upload failed!');
                } elseif ($result == "student_exists") {
                    $this->session->set_flashdata('msg_type', 'warning');
                    $this->session->set_flashdata('msg_text', 'Faculty already exists!');
                } elseif ($result == "insert_failed") {
                    $this->session->set_flashdata('msg_type', 'error');
                    $this->session->set_flashdata('msg_text', 'Faculty not inserted!');
                } elseif ($result == "success") {
                    $this->session->set_flashdata('msg_type', 'success');
                    $this->session->set_flashdata('msg_text', 'Faculty Added Successfully!');
                }

                redirect('Master/New_Faculty');
            }
        } else {
            redirect(base_url());
        }
    }


    public function Student_Profile()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $StudentID = $this->uri->segment(3);

            $this->data['State_Details'] = $State = $this->Master_Model->State();
            $this->data['District_Details'] = $District = $this->Master_Model->District();
            $this->data['Student_Details'] = $Student_Profile = $this->Master_Model->Student_Profile($CompanyCode, $LocationCode, $StudentID);


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Master/Student_Profile', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Student_Profile_Update()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            if ($this->input->post()) {

                $AdmissionNo = $this->input->post('AdmissionNo');

                $result = $this->Master_Model->Student_Profile_Update($CompanyCode, $LocationCode, $Login_User);

                if ($result == "image_exists") {
                    $this->session->set_flashdata('msg_type', 'error');
                    $this->session->set_flashdata('msg_text', 'Image already exists!');
                } elseif ($result == "upload_failed") {
                    $this->session->set_flashdata('msg_type', 'error');
                    $this->session->set_flashdata('msg_text', 'Image upload failed!');
                } elseif ($result == "student_exists") {
                    $this->session->set_flashdata('msg_type', 'warning');
                    $this->session->set_flashdata('msg_text', 'Faculty already exists!');
                } elseif ($result == "insert_failed") {
                    $this->session->set_flashdata('msg_type', 'error');
                    $this->session->set_flashdata('msg_text', 'Faculty not inserted!');
                } elseif ($result == "success") {
                    $this->session->set_flashdata('msg_type', 'success');
                    $this->session->set_flashdata('msg_text', 'Faculty Details Updated Successfully!');
                }

                redirect('Master/Student_Profile/' . $AdmissionNo);
            }
        }
    }

        public function Faculty_Profile()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Faculty_ID = $this->uri->segment(3);

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();
            $this->data['State_Details'] = $State = $this->Master_Model->State();
            $this->data['District_Details'] = $District = $this->Master_Model->District();
            $this->data['Faculty_Details'] = $Faculty_Profile = $this->Master_Model->Faculty_Profile($CompanyCode, $LocationCode, $Faculty_ID);
            $this->data['Faculty_Education_Detail'] = $Faculty_Education_Detail = $this->Master_Model->Faculty_Education($CompanyCode, $LocationCode, $Faculty_ID);
            $this->data['Faculty_Work_Exp_Detail'] = $Faculty_Work_Exp_Detail = $this->Master_Model->Faculty_Work_Exp($CompanyCode, $LocationCode, $Faculty_ID);
			
			$this->data['Bank_List'] = $this->Master_Model->Get_Bank_List();


        //    echo '<pre>'; print_r($Faculty_Profile); echo '</pre>'; 

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Master/Faculty_Profile', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Faculty_Profile_Update()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];
            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();


            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            if ($this->input->post()) {

                $Faculty_ID = $this->input->post('Faculty_ID');

                $result = $this->Master_Model->Faculty_Profile_Update($CompanyCode, $LocationCode, $Login_User);

                if ($result == "image_exists") {
                    $this->session->set_flashdata('msg_type', 'error');
                    $this->session->set_flashdata('msg_text', 'Image already exists!');
                } elseif ($result == "upload_failed") {
                    $this->session->set_flashdata('msg_type', 'error');
                    $this->session->set_flashdata('msg_text', 'Image upload failed!');
                } elseif ($result == "student_exists") {
                    $this->session->set_flashdata('msg_type', 'warning');
                    $this->session->set_flashdata('msg_text', 'Faculty already exists!');
                } elseif ($result == "insert_failed") {
                    $this->session->set_flashdata('msg_type', 'error');
                    $this->session->set_flashdata('msg_text', 'Faculty not inserted!');
                } elseif ($result == "success") {
                    $this->session->set_flashdata('msg_type', 'success');
                    $this->session->set_flashdata('msg_text', 'Faculty Details Updated Successfully!');
                }

                redirect('Master/Faculty_Profile/' . $Faculty_ID);
            }
        }
    }

	
	public function Get_Faculty_Designation()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Faculty_ID = $this->input->post('Faculty_ID');

            $data = $this->db
                ->select('Designation')
                ->where('Ccode', $CompanyCode)
                ->where('Lcode', $LocationCode)
                ->where('Faculty_ID', $Faculty_ID)
                ->get('Faculty_Mst')
                ->row();

            echo json_encode($data);
        }
    }


    public function Area_Details()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Area_Details'] = $Area_Details = $this->Master_Model->Area_List($CompanyCode, $LocationCode);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    // Upload Leave Details 
    public function Upload_Leave_Details()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Upload Leave Details';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Master/Upload_Leave_Details', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Upload_Excel()
    {
        $response = ['status' => 'error', 'message' => 'Something went wrong'];

        if (isset($_FILES['leave_excel_file']['name'])) {

            $path = $_FILES['leave_excel_file']['tmp_name'];

            // Load PhpSpreadsheet library
            require FCPATH . 'vendor/autoload.php';
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
            $sheet = $spreadsheet->getActiveSheet()->toArray();

            $data = [];
            foreach ($sheet as $index => $row) {
                if ($index == 0)
                    continue; // Skip header row

                $data[] = [
                    'Ccode' => $row[0],
                    'Lcode' => $row[1],
                    'Holiday_Name' => $row[2],
                    'Holiday_Type' => $row[3],
                    'Holiday_Date' => date('Y-m-d', strtotime($row[4])),
                    'Year' => $row[5],
                    'Description' => isset($row[6]) ? $row[6] : '',
                    'Applied_By' => $this->session->userdata('username'),
                    'Uploaded_On' => date('Y-m-d H:i:s')
                ];
            }

            if (!empty($data)) {

                // call model with duplicate validation
                $result = $this->Master_Model->insert_batch($data);

                // Make sure 'inserted' and 'skipped' are always integers
                $inserted = isset($result['inserted']) ? $result['inserted'] : 0;
                $skipped = isset($result['skipped']) ? $result['skipped'] : 0;

                $response = [
                    "status" => "success",
                    "message" => "Excel Uploaded",
                    "inserted" => $inserted,
                    "skipped" => $skipped
                ];
            } else {
                $response = [
                    'status' => 'error',
                    'message' => 'Excel file is empty',
                    "inserted" => 0,
                    "skipped" => 0
                ];
            }
        }

        echo json_encode($response);
    }


    public function Get_Leave_Records()
    {
        $records = $this->db
            ->order_by('Holiday_Date', 'DESC')
            ->get('Leave_Details_Mst')
            ->result_array();

        echo json_encode($records);
    }



    public function Course_Type()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {


            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Page_Title'] = $Page_Title = 'School - Upload Leave Details';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Course_Type_Detail'] = $Course_Type = $this->Master_Model->Course_Type($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Course()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {


            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Page_Title'] = $Page_Title = 'School - Upload Leave Details';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];


            $Course_Type = $this->input->post('Course_Type');
            $Department = $this->input->post('Department');

            $this->data['Course_Detail'] = $Course_Detail = $this->Master_Model->Course($CompanyCode, $LocationCode, $Course_Type, $Department);
            $this->data['Semester_Details'] = $Course_Semester = $this->Master_Model->Semester($CompanyCode, $LocationCode, $Course_Type);
            $this->data['Batch_Details'] = $Batch_Semester = $this->Master_Model->Batch($CompanyCode, $LocationCode, $Course_Type);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }



    public function All_Course()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {


            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Page_Title'] = $Page_Title = 'School - Upload Leave Details';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $Department = $this->input->post('Department');

            $this->data['All_Course_Detail'] = $All_Course_Detail = $this->Master_Model->All_Course_Detail($CompanyCode, $LocationCode, $Department);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Scholarship_Details()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Page_Title'] = $Page_Title = 'School - Upload Leave Details';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Goverment_Scholarship'] = $Goverment_Scholarship = $this->Master_Model->Goverment_Scholarship($CompanyCode, $LocationCode);
            $this->data['Management_Scholarship'] = $Management_Scholarship = $this->Master_Model->Management_Scholarship($CompanyCode, $LocationCode);
            $this->data['Charity_Scholarship'] = $Charity_Scholarship = $this->Master_Model->Charity_Scholarship($CompanyCode, $LocationCode);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }





    public function Quick_Admission()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {
  $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $this->data['Admission_No'] = $Admission_ID = $this->Master_Model->Quick_Admission_No($CompanyCode,$LocationCode);


$this->data['Session'] = $Session;
            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Master/Quick_Admission', $this->data);
            $this->load->view('Layout/Footer');
        } else {
            redirect(base_url());
        }
    }

    public function Get_New_Admission_No()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $New_No = $this->Master_Model->Quick_Admission_No();
            echo json_encode(['Admission_No' => $New_No]);
        } else {
            redirect(base_url());
        }
    }


  // public function Save_Ouick_Admission()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (!$Session || $Session['IsOnLogin'] !== TRUE) {
    //         echo json_encode(['status' => 'error', 'message' => 'Not authorized']);
    //         return;
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];
    //     $Login_User = $Session['UserRole'];
    //     $Login_User_Name = $Session['Name'];

    //     $this->data['Save_Quick_Admission'] = $Save_Quick_Admission = $this->Master_Model->Save_Quick_Admission($CompanyCode, $LocationCode, $Login_User_Name);

    //     echo json_encode($this->data);
    // }



    public function Save_Ouick_Admission()
    {
        
        $Session = $this->session->userdata('sess_array');

        if (!$Session || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode([
                'status'  => false,
                'message' => 'Not authorized'
            ]);
            return;
        }

  
        $CompanyCode     = $Session['Ccode'];
        $LocationCode    = $Session['Lcode'];
        $Login_User_Name = $Session['Name'];


        $Result = $this->Master_Model->Save_Quick_Admission(
            $CompanyCode,
            $LocationCode,
            $Login_User_Name
        );

        echo json_encode([
            'status' => $Result
        ]);
    }


    public function Quota()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Quota_Details'] = $Quota = $this->Master_Model->Quota($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Medium()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Medium_Details'] = $Medium = $this->Master_Model->Medium($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }



    public function Religion()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Religion_Details'] = $Religion = $this->Master_Model->Religion($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Community()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Community_Details'] = $Community = $this->Master_Model->Community($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function BloodGroup()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['BloodGroup_Details'] = $Community = $this->Master_Model->BloodGroup($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }






      public function updateSingleExamRegNo()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $studentId = $this->input->post('Student_ID');
        $examNo    = $this->input->post('University_Reg_No');

        if (empty($studentId) || empty($examNo)) {
            echo json_encode(['status' => false]);
            return;
        }

        $result = $this->Master_Model->updateExamRegNoById(
            $CompanyCode,
            $LocationCode,
            $studentId,
            $examNo
        );

        echo json_encode($result);
    }
}

   public function Transfer_Certificate()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'Collage - Transfer Certificate Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Department'] = $Login_User_Department = $Session['Department'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Master/Transfer_Certificate', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }
    public function TC_Print()
    {
        $Session = $this->session->userdata('sess_array');
        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $this->data['Print_Type']      = $this->input->post('Print_Type'); // COPY / ORIGINAL
        $this->data['Date_Of_Leaving'] = $this->input->post('Date_Of_Leaving');
        $this->data['Print_Date']      = $this->input->post('Print_Date');

        $this->data['Students'] = $this->Master_Model->Get_Students_Tc_Documents(
            $CompanyCode,
            $LocationCode,
            $this->input->post('Course_Type'),
            $this->input->post('Department'),
            $this->input->post('Batch'),
            $this->input->post('Course'),
            $this->input->post('Section')
        );

        if (empty($this->data['Students'])) {
            show_error('No students found');
            return;
        }

        $this->load->view('Master/TC_Print_Template', $this->data);
    }

public function View_Add_Fees()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Add New Fees Type Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];
            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();
            $this->data['Admission_No'] = $Admission_ID = $this->Master_Model->Admission_No();
            $this->data['Student_Details'] = $Student_Details = $this->Master_Model->Student_Details($CompanyCode, $LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Master/Add_Fees', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }



    public function saveFeesType()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {
            $data = [
                'Ccode' => $Session['Ccode'],
                'Lcode' => $Session['Lcode'],
                'Fees_ID' => $this->Master_Model->getNextId(),
                'Fees_Type' => $this->input->post('Fees_Type'),
                'CreatedBy' => $Session['UserName'],
                'CreatedTime' => date('Y-m-d H:i:s')
            ];

            $this->Master_Model->insertFeesType($data);

            echo json_encode([
                'Status' => 'Success',
                'Message' => 'Fees Type Saved Successfully'
            ]);
        } else {

            redirect(base_url());
        }
    }


    public function getFeesType()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {
            $data = $this->Master_Model->getAllFeesType(
                $Session['Ccode'],
                $Session['Lcode']
            );

            echo json_encode($data);
        } else {

            redirect(base_url());
        }
    }
    public function deleteFeesType()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $id = $this->input->post('id');

            if (empty($id)) {
                echo json_encode([
                    'Status' => 'Error',
                    'Message' => 'Invalid ID'
                ]);
                return;
            }

            $delete = $this->Master_Model->deleteFeesType($id);

            if ($delete) {
                echo json_encode([
                    'Status' => 'Success',
                    'Message' => 'Fees Type Deleted Successfully'
                ]);
            } else {
                echo json_encode([
                    'Status' => 'Error',
                    'Message' => 'Delete Failed'
                ]);
            }
        } else {

            redirect(base_url());
        }
    }



}
