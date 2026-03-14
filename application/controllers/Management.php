<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class Management extends CI_Controller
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
        $this->load->model('Management_Model');
    }

    public function index()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

  $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Page_Title'] = $Page_Title = 'School - Home Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->data['College_Information'] = $College_Information = $this->Management_Model->College_Information($CompanyCode,$LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Management/College_Information', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


       public function RollNo_Student_List()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Home Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Department = $this->input->post('Department');
            $Course_Code = $this->input->post('Course');
            $Batch = $this->input->post('Batch');
            $Course_Type = $this->input->post('Course_Type');

            $this->data['Student_List'] = $Student_List = $this->Management_Model->RollNo_Student_List($CompanyCode, $LocationCode, $Department, $Course_Code, $Batch, $Course_Type);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }



    public function Student_List()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Home Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Department = $this->input->post('Department');
            $Course_Code = $this->input->post('Course');
            $Batch = $this->input->post('Batch');
            $Course_Type = $this->input->post('Course_Type');

            $this->data['Student_List'] = $Student_List = $this->Management_Model->Student_List($CompanyCode, $LocationCode, $Department, $Course_Code, $Batch, $Course_Type);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function College_information()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $data = [
                'CompanyCode' => $CompanyCode,
                'LocationCode' => $LocationCode,
                'InstitutionName' => $this->input->post('InstitutionName'),
                'Address1' => $this->input->post('Address1'),
                'Address2' => $this->input->post('Address2'),
                'PostalCode' => $this->input->post('PostalCode'),
                'PostOfficeName' => $this->input->post('PostOfficeName'),
                'District' => $this->input->post('District'),
                'State' => $this->input->post('State'),
                'EmailId' => $this->input->post('EmailId'),
                'MobileNo' => $this->input->post('MobileNo'),
                'AlternateMobileNo' => $this->input->post('AlternateMobileNo'),
                'Landline' => $this->input->post('Landline'),
                'Website' => $this->input->post('Website'),
                'InstitutionType' => $this->input->post('InstitutionType'),
                'StaffIDPrefix' => $this->input->post('StaffIDPrefix'),
                'UpdatedBy' => $Login_User_Name,
                'UpdatedAt' => date('Y-m-d H:i:s')
            ];

            $this->Management_Model->save_college_information($data);

            $this->session->set_flashdata('msg_type', 'success');  // You can use 'error', 'warning', etc.
            $this->session->set_flashdata('msg_text', 'College information saved successfully!');
            redirect(base_url('Management'));
        } else {
            redirect(base_url());
        }
    }


    public function Department()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Home Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->data['Department_Detatils'] = $Department_Detatils = $this->Management_Model->Department_Detatils($CompanyCode, $LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Management/Department_Information', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Department_Information()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $Department_Data = [
                'Ccode' => $CompanyCode,
                'Lcode' => $LocationCode,
                'Department_ID' => $this->input->post('Department_Code'),
                'Department' => $this->input->post('Department'),
                'CreatedBy' => $Login_User_Name,
                'CreatedTime' => date('Y-m-d H:i:s'),
                'UpdatedBy' => '',
                'UpdatedTime' => '',

            ];

            $this->data['Save_Department_Information'] = $Save_Department_Information = $this->Management_Model->Save_Department_Information($Department_Data);

            $this->session->set_flashdata('msg_type', 'success');
            $this->session->set_flashdata('msg_text', 'Department information saved successfully!');
            redirect(base_url('Management/Department'));
        } else {
            redirect(base_url());
        }
    }


    public function  Semester_Update()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'Collage - Semester Update Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];
            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();
            $this->data['Admission_No'] = $Admission_ID = $this->Master_Model->Admission_No();
            $this->data['Student_Details'] = $Student_Details = $this->Master_Model->Student_Details($CompanyCode, $LocationCode);

            // echo '<pre>';print_r($Student_Details);exit;

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Management/Semester_Update', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }



    public function Semester_List()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Course_Type  = $this->input->post('Course_Type');

            $Semester_List = $this->Management_Model->Semester_List($CompanyCode, $LocationCode, $Course_Type);

            echo json_encode([
                'Semester_List' => $Semester_List
            ]);
        } else {
            redirect(base_url());
        }
    }


    public function Semester_Update_Data()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Course_Type  = $this->input->post('Course_Type');
            $Batch  = $this->input->post('Batch');
            $Semester  = $this->input->post('Semester');
            $Course  = $this->input->post('Course');
            $startDate  = $this->input->post('startDate');
            $endDate  = $this->input->post('endDate');



            $Semester_Update_Data = $this->Management_Model->Semester_Update_Data($CompanyCode, $LocationCode,$Course_Type,$Batch,$Semester,$Course,$startDate,$endDate);

            echo json_encode([
                'Semester_Update_Data' => $Semester_Update_Data
            ]);
        } else {
            redirect(base_url());
        }
    }


        public function Admin_Users()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Add Admin Users Page';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->data['Campus_Details'] = $this->IT_Model->Campus_Details();
            $this->data['Admin_Users']    = $this->Management_Model->Get_Admin_Users();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admin/Create_Admin_User', $this->data);
            $this->load->view('Layout/Footer');
            return;
        }

        redirect(base_url());
    }
   public function Toggle_Admin_Status()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $UserID = $this->input->post('UserID');
            $Status = $this->input->post('Status'); // Yes / No



            if (empty($UserID)) {
                echo json_encode(['success' => false, 'message' => 'Invalid user']);
                return;
            }

            $this->Management_Model->toggleAdminStatus(
                $CompanyCode,
                $LocationCode,
                $UserID,
                $Status
            );

            echo json_encode(['success' => true]);

            
        }

        redirect(base_url());
    }


 public function Toggle_Cashier_Status()
{
    $Session = $this->session->userdata('sess_array');

    if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
        echo json_encode(['success' => false, 'message' => 'Session expired']);
        return;
    }

    $CompanyCode  = $Session['Ccode'];
    $LocationCode = $Session['Lcode'];

    $Department     = $this->input->post('Department');
    $UserID         = $this->input->post('UserName');
    $CashierStatus  = $this->input->post('CashierStatus'); // Active / Inactive
    $LoginStatus    = $this->input->post('LoginStatus');   // Yes / No

    if (empty($Department) || empty($UserID)) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        return;
    }

    $this->Management_Model->toggleCashierStatus(
        $CompanyCode,
        $LocationCode,
        $Department,
        $UserID,
        $CashierStatus,
        $LoginStatus
    );

    echo json_encode(['success' => true]);
}

public function Toggle_Hod_Status()
{
    $Session = $this->session->userdata('sess_array');

    if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
        echo json_encode(['success' => false, 'message' => 'Session expired']);
        return;
    }

    $CompanyCode  = $Session['Ccode'];
    $LocationCode = $Session['Lcode'];

    $Faculty_ID  = $this->input->post('Faculty_ID');
    $Department  = $this->input->post('Department');
    $UserID      = $this->input->post('UserName');
    $HodStatus   = $this->input->post('HodStatus');   // Active / Inactive
    $LoginStatus = $this->input->post('LoginStatus'); // Yes / No

    if (empty($Faculty_ID) || empty($Department) || empty($UserID)) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        return;
    }

    $this->Management_Model->toggleHodStatus(
        $CompanyCode,
        $LocationCode,
        $Faculty_ID,
        $Department,
        $UserID,
        $HodStatus,
        $LoginStatus
    );

    echo json_encode(['success' => true]);
}

    public function Departments()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Departments = $this->Management_Model->Departments($CompanyCode, $LocationCode);

            echo json_encode([
                'Departments' => $Departments
            ]);
            return;
        }

        redirect(base_url());
    }

    public function Faculty()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Department   = $this->input->post('Department');

            $Faculty = $this->Management_Model->Faculty_List(
                $CompanyCode,
                $LocationCode,
                $Department
            );

            echo json_encode([
                'Faculty' => $Faculty
            ]);
            return;
        }

        redirect(base_url());
    }

    public function Asigen_Admin()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Department   = $this->input->post('Department');
            $Faculty      = $this->input->post('Faculty');
            $Faculty_ID   = $this->input->post('Faculty_ID');

            $result = $this->Management_Model->Asigen_Admin(
                $CompanyCode,
                $LocationCode,
                $Department,
                $Faculty,
                $Faculty_ID
            );

            echo json_encode($result);
            return;
        }

        echo json_encode([
            'status'  => false,
            'message' => 'Session expired'
        ]);
    }

  public function Issue_TC()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Issue TC Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Department'] = $Login_User_Department = $Session['Department'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Management/Issue_TC', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Get_Students_List()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_Type = $this->input->post('Course_Type');
            $Department = $this->input->post('Department');
            $Batch = $this->input->post('Batch');
            $Course = $this->input->post('Course');
            $Section = $this->input->post('Section');

            // print_r($Department);exit;

            $Students_List = $this->Management_Model->Get_Students_List($CompanyCode, $LocationCode, $Course_Type, $Department, $Batch, $Course, $Section);

            echo json_encode($Students_List);
        } else {

            redirect(base_url());
        }
    }

    public function Save_TC_Received_Date()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $Student_ID = $this->input->post('Student_ID');

        $exists = $this->Management_Model
            ->Check_TC_Exists($Student_ID);

        if ($exists) {


            $updateData = [
                'Tc_Received_Date' => $this->input->post('Tc_Received_Date'),
                'UpdatedBy'        => $Session['Name'],
                'UpdatedTime'      => date('Y-m-d H:i:s')
            ];

            $update = $this->Management_Model
                ->Update_TC_Received($Student_ID, $updateData);

            echo json_encode([
                'status' => $update ? 'updated' : 'error'
            ]);
            return;
        }

        $insertData = [
            'Ccode'            => $Session['Ccode'],
            'Lcode'            => $Session['Lcode'],
            'Student_ID'       => $Student_ID,
            'Roll_No'          => $this->input->post('Roll_No'),
            'Student_Name'     => $this->input->post('Student_Name'),
            'DOB'              => $this->input->post('DOB'),
            'Course_Type'      => $this->input->post('Course_Type'),
            'Department'       => $this->input->post('Department'),
            'Course'           => $this->input->post('Course'),
            'Batch'            => $this->input->post('Batch'),
            'Section'          => $this->input->post('Section'),
            'Tc_Received_Date' => $this->input->post('Tc_Received_Date'),
            'CreatedBy'        => $Session['Name'],
            'CreatedTime'      => date('Y-m-d H:i:s')
        ];

        $insert = $this->Management_Model
            ->Insert_TC_Received($insertData);

        echo json_encode([
            'status' => $insert ? 'inserted' : 'error'
        ]);
    }

public function Update_RollNumber()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['User_ID'] = $User_ID = $Session['UserName'];

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            /* ✅ FETCH ALL CLASS ASSIGNMENTS */
            $Sql = "SELECT *
                FROM Class_Incharge_Mst
                WHERE Lcode = '$LocationCode'
                AND Ccode = '$CompanyCode'
                AND UserName = '$User_ID'
                AND IsActive = 'Yes'";

            $Query = $this->db->query($Sql)->result();   // ✅ FIXED

            /* ✅ SAFETY CHECK */
            if (empty($Query)) {

                show_error('No class assigned to this Class Incharge');
                return;
            }

            /* ✅ EXTRACT UNIQUE FILTER VALUES */
            $Departments  = [];
            $CourseTypes  = [];
            $Batches      = [];
            $Courses      = [];
            $Sections     = [];

            foreach ($Query as $row) {

                $Departments[] = $row->Department;
                $CourseTypes[] = $row->Course_Type;
                $Batches[]     = $row->Batch;
                $Courses[]     = $row->Course;
                $Sections[]    = $row->Section;
            }

            $this->data['Departments'] = array_unique($Departments);

            /* ✅ OPTIONAL (if needed later) */
            $this->data['Assignments'] = $Query;

            /* ✅ LOAD VIEW */
            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Management/Update_RollNumber', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }


  public function  Add_Course()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'Collage - Semester Update Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];
            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->data['Admission_Student'] = $Admission_Student = $this->Management_Model->Course_List($CompanyCode, $LocationCode);
            // echo '<pre>';print_r($Admission_Student);exit;

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Management/Course', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Add_Course_Details()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Duration_Year = $this->input->post('Duration_Year');
            $Department = $this->input->post('Department');
            $Course_Code = $this->input->post('Course_Code');
            $Course = $this->input->post('Course');
            $Course_Type = $this->input->post('Course_Type');



            $Add_Course_Details = $this->Management_Model->Add_Course_Details($CompanyCode, $LocationCode, $Course_Type, $Department, $Duration_Year, $Course, $Course_Code);



            echo json_encode($Add_Course_Details);
        } else {

            redirect(base_url());
        }
    }
    public function Delete_Course()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode(['status' => false]);
            return;
        }

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department  = $this->input->post('Department');
        $Course_Code = $this->input->post('Course_Code');
        $Course_Type = $this->input->post('Course_Type');


        if (empty($Department) || empty($Course_Code) || empty($Course_Type)) {
            echo json_encode(['status' => false]);
            return;
        }

        $Result = $this->Management_Model->Delete_Course(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Code,
            $Course_Type
        );

        echo json_encode($Result);
    }

 public function  Add_Batch()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'Collage - Semester Update Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];
            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->data['Batch_List'] = $Batch_List = $this->Management_Model->Batch_List($CompanyCode, $LocationCode);
            // echo '<pre>';print_r($Batch_List);exit;

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Management/Batch', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Insert_Batch()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || !$Session['IsOnLogin']) {
            echo json_encode([
                'status'  => false,
                'message' => 'Session expired'
            ]);
            return;
        }

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Login_User   = $Session['Name'];

        $Batch_Date_Range = $this->input->post('Batch_Date_Range');
        $Batch            = $this->input->post('Batch');
        $Course_Type      = $this->input->post('Course_Type');

        $Result = $this->Management_Model->Insert_Batch(
            $CompanyCode,
            $LocationCode,
            $Batch_Date_Range,
            $Batch,
            $Course_Type,
            $Login_User
        );

        echo json_encode($Result);
    }
    public function Update_Batch_Semester()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || !$Session['IsOnLogin']) {
            echo json_encode(['status' => false, 'message' => 'Session expired']);
            return;
        }

        $Batch       = $this->input->post('Batch');
        $Course_Type = $this->input->post('Course_Type');
        $Semester    = $this->input->post('Semester');

        $Result = $this->Management_Model->Update_Batch_Semester(
            $Session['Ccode'],
            $Session['Lcode'],
            $Batch,
            $Course_Type,
            $Semester,
            $Session['Name']
        );

        echo json_encode($Result);
    }
    public function Update_Batch_Status()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || !$Session['IsOnLogin']) {
            echo json_encode(['status' => false]);
            return;
        }

        $Batch       = $this->input->post('Batch');
        $Course_Type = $this->input->post('Course_Type');
        $Status      = $this->input->post('Status');

        $Result = $this->Management_Model->Update_Batch_Status(
            $Session['Ccode'],
            $Session['Lcode'],
            $Batch,
            $Course_Type,
            $Status,
            $Session['Name']
        );

        echo json_encode($Result);
    }
public function Holiday()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $CurrentYear = date('Y');

        // 🔹 GET WEEKLY WORKING DAYS
        $rights = $this->Management_Model
                       ->getWeeklyWorkingDays($CompanyCode, $LocationCode);

        $this->data['Weekly_Working_Days'] =
            !empty($rights) ? (int)$rights->Weekly_Working_Days : 6; // default 6

        $this->data['Holiday_List'] =
            $this->Management_Model
                 ->Holiday_List($CompanyCode, $LocationCode, $CurrentYear);

        $this->load->view('Layout/Header', $this->data);
        $this->load->view('Layout/Sidebar');
        $this->load->view('Management/Holiday', $this->data);
        $this->load->view('Layout/footer');

    } else {
        redirect(base_url());
    }
}
    public function Filter_Holiday_By_Year()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session)) {
            echo json_encode(['status' => false]);
            return;
        }

        $Year = $this->input->post('Year');

        $Holiday_List = $this->Management_Model->Holiday_List(
            $Session['Ccode'],
            $Session['Lcode'],
            $Year
        );

        echo json_encode([
            'status' => true,
            'Holiday_List' => $Holiday_List
        ]);
    }

    public function Insert_Holiday()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session)) {

            $Date         = $this->input->post('Date');
            $Working_Type = $this->input->post('Working_Type');
            $Day          = $this->input->post('Day');

            // echo "<pre>";print_r($Working_Type);exit;

            // ✅ Force Current Year
            $Year = date('Y');

            $Result = $this->Management_Model->Insert_Holiday(
                $Session['Ccode'],
                $Session['Lcode'],
                $Date,
                $Working_Type,
                $Day,
                $Year,
                $Session['Name']
            );

            echo json_encode($Result);
        } else {
            redirect(base_url());
        }
    }
    public function Delete_Holiday()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session)) {

            $Date = $this->input->post('Date');

            $Result = $this->Management_Model->Delete_Holiday(
                $Session['Ccode'],
                $Session['Lcode'],
                $Date
            );

            echo json_encode($Result);
        } else {
            redirect(base_url());
        }
    }
}
