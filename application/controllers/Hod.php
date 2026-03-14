<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class Hod extends CI_Controller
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
        $this->load->model('Hod_Model');
    }

    public function Student_TimeTable()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $this->data['Department'] = $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Hod/Student_TimeTable', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Course_Instructor_List()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Course = $this->input->post('Course');
            $Section = $this->input->post('Section');
            $Semester = $this->input->post('Semester');

            $this->data['Course_Instructor_List'] = $Course_Instructor_List = $this->Hod_Model->Course_Instructor_List($CompanyCode, $LocationCode, $Login_User_Name, $Department, $Course_Type, $Course, $Batch, $Section, $Semester);
            $this->data['Working_Day'] = $this->Hod_Model->Working_Day($CompanyCode, $LocationCode);
            $this->data['TimeTable_Data'] = $TimeTable_Data = $this->Hod_Model->TimeTable_Data($CompanyCode, $LocationCode, $Login_User_Name, $Department, $Course_Type, $Course, $Batch, $Section, $Semester);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Save_TimeTable()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Save_TimeTable'] = $Save_TimeTable = $this->Hod_Model->Save_TimeTable($CompanyCode, $LocationCode, $Login_User_Name);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Substitution_TimeTable()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $this->data['Department'] = $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Hod/Substitution_TimeTable', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Working_Day()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Working_Day'] = $this->Hod_Model->Working_Day($CompanyCode, $LocationCode);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Assigned_Faculty_List()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Course = $this->input->post('Course');
            $Section = $this->input->post('Section');
            $Date = $this->input->post('Date');
            $Hour = $this->input->post('Hour');
            $Day_Order = $this->input->post('Day_Order');

            $this->data['Assigned_Faculty_List'] = $Assigned_Faculty_List = $this->Hod_Model->Assigned_Faculty_List($CompanyCode, $LocationCode, $Login_User_Name, $Department, $Course_Type, $Course, $Batch, $Section, $Date, $Day_Order, $Hour);

            echo json_encode($this->data);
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
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Department = $this->input->post('Department');
            $Course = $this->input->post('Course');
            $Semester = $this->input->post('Semester');



            $this->data['Get_Added_Subjects'] = $Get_Added_Subjects = $this->Hod_Model->Get_Added_Subjects($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Semester);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Get_Available_Faculty()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');
            $Day_Order = $this->input->post('Day_Order');
            $Hour = $this->input->post('Hour');



            $this->data['Get_Available_Faculty'] = $Get_Available_Faculty = $this->Hod_Model->Get_Available_Faculty($CompanyCode, $LocationCode, $Department, $Day_Order, $Hour);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Save_Substitution() {

          $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Save_Substitution'] = $Save_Substitution = $this->Hod_Model->Save_Substitution($CompanyCode, $LocationCode,$Login_User_Name);

            echo json_encode( $this->data);


        } else {

            redirect(base_url());
        }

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
            $this->load->view('Hod/Issue_TC', $this->data);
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

            $Students_List = $this->Hod_Model->Get_Students_List($CompanyCode, $LocationCode, $Course_Type, $Department, $Batch, $Course, $Section);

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

        $exists = $this->Hod_Model
            ->Check_TC_Exists($Student_ID);

        if ($exists) {


            $updateData = [
                'Tc_Received_Date' => $this->input->post('Tc_Received_Date'),
                'UpdatedBy'        => $Session['Name'],
                'UpdatedTime'      => date('Y-m-d H:i:s')
            ];

            $update = $this->Hod_Model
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

        $insert = $this->Hod_Model
            ->Insert_TC_Received($insertData);

        echo json_encode([
            'status' => $insert ? 'inserted' : 'error'
        ]);
    }
	
	 public function Fees_Defaulter()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Issue TC Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Department'] = $Login_User_Department = $Session['Department'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Hod/Fees_Defaulters', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Fees_Defaulters_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Login_User_Department = $Session['Department'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Course = $this->input->post('Course');
            $Semester = $this->input->post('Semester');
            $Section = $this->input->post('Section');

            $this->data['Fees_Defaulters_List'] =
                $this->Hod_Model->Fees_Defaulters_List(
                    $CompanyCode,
                    $LocationCode,
                    $Login_User_Department,
                    $Course_Type,
                    $Batch,
                    $Course,
                    $Semester,
                    $Section
                );

            echo json_encode($this->data);

        } else {
            redirect(base_url());
        }
    }

    public function Fees_Defaulters_Excel()
    {
        $Session = $this->session->userdata('sess_array');
        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Department = $Session['Department'];

        $Course_Type = $this->input->get('Course_Type');
        $Batch = $this->input->get('Batch');
        $Course = $this->input->get('Course');
        $Semester = $this->input->get('Semester');
        $Section = $this->input->get('Section');

        $list = $this->Hod_Model->Fees_Defaulters_List(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Semester,
            $Section
        );

        $fileName = "Fees_Defaulters_" . date('d-m-Y') . ".xls";

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$fileName\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "<table border='1'>";

        echo "
    <tr>
        <td colspan='9' style='text-align:center;font-size:18px;font-weight:bold;'>
            Annai Velankanni's College of Arts & Science
        </td>
    </tr>";

        echo "
    <tr>
        <td colspan='9' style='text-align:center;font-weight:bold;'>
            Student Fees Defaulters Report
        </td>
    </tr>";

        echo "<tr><td colspan='9'>&nbsp;</td></tr>";

        echo "
    <tr style='font-weight:bold;background:#f2f2f2;'>
        <th>S.No</th>
        <th>Roll No</th>
        <th>Student ID</th>
        <th>Student Name</th>
        <th>Fees Type</th>
        <th>Fees</th>
        <th>Concession</th>
        <th>Paid</th>
        <th>Pending</th>
    </tr>";

        $i = 1;
        foreach ($list as $row) {

            echo "
        <tr>
            <td>{$i}</td>
            <td>{$row->Roll_No}</td>
            <td>{$row->Student_ID}</td>
            <td>{$row->Student_Name}</td>
            <td>{$row->Fees_Type}</td>
            <td>{$row->Fees}</td>
            <td>{$row->Concession_Amount}</td>
            <td>{$row->Paid_Amount}</td>
            <td>{$row->Pending_Amount}</td>
        </tr>";

            $i++;
        }

        echo "</table>";
        exit;
    }

}
