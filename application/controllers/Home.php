<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class Home extends CI_Controller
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
        $this->load->model('IT_Model');
        $this->load->model('Hod_Model');
        $this->load->model('Management_Model');
    }

   
    //  public function index()
    // {

    //     $Session = $this->session->userdata('sess_array');
    //     if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

    //         $this->data['Lcode'] = $Lcode = $Session['Lcode'];
    //         $this->data['Page_Title'] = $Page_Title = 'School - Home Page';
    //         $this->data['Login_User'] = $Login_User = $Session['UserRole'];
    //         $this->data['Faculty_ID'] = $Login_User_ID = $Session['Faculty_ID'];


    //         $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

    //         $current_date = date('Y-m-d');

    //         $CompanyCode  = $Session['Ccode'];
    //         $LocationCode = $Session['Lcode'];

    //         $this->data['data'] = $data = $this->IT_Model->Student_datas($CompanyCode, $LocationCode);
    //         // echo "<pre>";print_r($data);exit;


    //         foreach ($data as $student) {
    //             $Student_Semester = $student->Semester;
    //             $Student_Batch = $student->Batch;
    //             $Semester_Starting_Date = $student->Semester_Starting_Date;
    //             $Semester_Ending_Date = $student->Semester_Ending_Date;

    //             $this->data['Semester_data'] = $Semester_data = $this->IT_Model->Semester_data($CompanyCode, $LocationCode, $Student_Semester, $Student_Batch);

    //             if (empty($Semester_data)) {
    //                 //  echo "No semester data found for Semester: $Student_Semester and Batch: $Student_Batch.";
    //                 continue;
    //             }

    //             $Ending_Semester_Date = $Semester_data[0]->Semester_Ending_Date;
    //             if ($current_date == $Ending_Semester_Date) {
    //                 $this->data['update_semester_data'] = $update_semester_data = $this->IT_Model->update_semester_data($CompanyCode, $LocationCode, $Student_Semester, $Semester_Starting_Date, $Ending_Semester_Date);
    //             }
    //         }

    //         if ($Login_User == 'Class Incharge' || $Login_User == 'STAFF') {


    //             $this->data['TimeTable_Data'] = $TimeTable_Datas = $this->Hod_Model->Class_Incharge_TimeTable($CompanyCode, $LocationCode, $Login_User_ID);
    //             $this->data['Stu_TimeTable'] = $Stu_TimeTable = $this->Hod_Model->Stu_TimeTable($CompanyCode, $LocationCode, $Login_User_ID);
    //         }else if ($Login_User == 'Vice Principal' || $Login_User == 'Admin' || $Login_User == 'Cashier') {

    //             $this->data['Staff_Type_Count'] =
    //                 $this->Management_Model->Staff_Type_Wise_Count($CompanyCode, $LocationCode);

    //             $this->data['Dept_Staff_Count'] =
    //                 $this->Management_Model->Department_Wise_Staff_Count($CompanyCode, $LocationCode);

    //             $this->data['Total_Staff_Count'] =
    //                 $this->Management_Model->Total_Staff_Count($CompanyCode, $LocationCode);

    //             $this->data['UG_Batch_Count'] = $this->Management_Model->Batch_Wise_Student_Count($CompanyCode, $LocationCode, 'UG');
    //             $this->data['PG_Batch_Count'] = $this->Management_Model->Batch_Wise_Student_Count($CompanyCode, $LocationCode, 'PG');

               
    //             $this->data['UG_Class_Count'] = $this->Management_Model->Class_Wise_Student_Count($CompanyCode, $LocationCode, 'UG');
    //             $this->data['PG_Class_Count'] = $this->Management_Model->Class_Wise_Student_Count($CompanyCode, $LocationCode, 'PG');


    //         }


    //         $this->load->view('Layout/Header', $this->data);
    //         $this->load->view('Layout/Sidebar');
    //         $this->load->view('Home/Index', $this->data);
    //         $this->load->view('Layout/footer');
    //     } else {

    //         redirect(base_url());
    //     }
    // }


  public function index()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {


            $this->data['Lcode']       = $Lcode       = $Session['Lcode'];
            $this->data['Page_Title'] = $Page_Title  = 'School - Home Page';
            $this->data['Login_User'] = $Login_User  = $Session['UserRole'];

            $this->data['Faculty_ID'] = $Login_User_ID = $Session['Faculty_ID'] ?? null;
            $this->data['Student_ID'] = $Student_ID    = $Session['Student_ID'] ?? null;


            // echo "<pre>";print_r($Login_User);exit;


            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $current_date = date('Y-m-d');

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['data'] = $data = $this->IT_Model->Student_datas($CompanyCode, $LocationCode);
            // echo "<pre>";print_r($data);exit;


            foreach ($data as $student) {
                $Student_Semester = $student->Semester;
                $Student_Batch = $student->Batch;
                $Semester_Starting_Date = $student->Semester_Starting_Date;
                $Semester_Ending_Date = $student->Semester_Ending_Date;

                $this->data['Semester_data'] = $Semester_data = $this->IT_Model->Semester_data($CompanyCode, $LocationCode, $Student_Semester, $Student_Batch);

                if (empty($Semester_data)) {
                    //  echo "No semester data found for Semester: $Student_Semester and Batch: $Student_Batch.";
                    continue;
                }

                $Ending_Semester_Date = $Semester_data[0]->Semester_Ending_Date;
                if ($current_date == $Ending_Semester_Date) {
                    $this->data['update_semester_data'] = $update_semester_data = $this->IT_Model->update_semester_data($CompanyCode, $LocationCode, $Student_Semester, $Semester_Starting_Date, $Ending_Semester_Date);
                }
            }

            if ($Login_User == 'Class Incharge' || $Login_User == 'STAFF') {


                $this->data['TimeTable_Data'] = $TimeTable_Datas = $this->Hod_Model->Class_Incharge_TimeTable($CompanyCode, $LocationCode, $Login_User_ID);
                $this->data['Stu_TimeTable'] = $Stu_TimeTable = $this->Hod_Model->Stu_TimeTable($CompanyCode, $LocationCode, $Login_User_ID);
            } else if ($Login_User == 'Vice Principal' || $Login_User == 'Admin' || $Login_User == 'Cashier') {

                $this->data['Staff_Type_Count'] =
                    $this->Management_Model->Staff_Type_Wise_Count($CompanyCode, $LocationCode);

                $this->data['Dept_Staff_Count'] =
                    $this->Management_Model->Department_Wise_Staff_Count($CompanyCode, $LocationCode);

                $this->data['Total_Staff_Count'] =
                    $this->Management_Model->Total_Staff_Count($CompanyCode, $LocationCode);

                $this->data['UG_Batch_Count'] = $this->Management_Model->Batch_Wise_Student_Count($CompanyCode, $LocationCode, 'UG');
                $this->data['PG_Batch_Count'] = $this->Management_Model->Batch_Wise_Student_Count($CompanyCode, $LocationCode, 'PG');


                $this->data['UG_Class_Count'] = $this->Management_Model->Class_Wise_Student_Count($CompanyCode, $LocationCode, 'UG');
                $this->data['PG_Class_Count'] = $this->Management_Model->Class_Wise_Student_Count($CompanyCode, $LocationCode, 'PG');
            } else if ($Login_User == 'Student') {

                   $Session = $this->session->userdata('sess_array');
                   $StudentID = isset($Session['Student_ID']) ? $Session['Student_ID'] : null;
                    $this->data['State_Details'] = $State = $this->Management_Model->State();
                    $this->data['District_Details'] = $District = $this->Management_Model->District();
                    $this->data['Student_Details'] = $Student_Profile = $this->Management_Model->Student_Profile($CompanyCode, $LocationCode,                     $StudentID);



                // $this->data['Staff_Type_Count'] =
                //     $this->Management_Model->Staff_Type_Wise_Count($CompanyCode, $LocationCode);

                // $this->data['Dept_Staff_Count'] =
                //     $this->Management_Model->Department_Wise_Staff_Count($CompanyCode, $LocationCode);

                // $this->data['Total_Staff_Count'] =
                //     $this->Management_Model->Total_Staff_Count($CompanyCode, $LocationCode);

                // $this->data['UG_Batch_Count'] = $this->Management_Model->Batch_Wise_Student_Count($CompanyCode, $LocationCode, 'UG');
                // $this->data['PG_Batch_Count'] = $this->Management_Model->Batch_Wise_Student_Count($CompanyCode, $LocationCode, 'PG');


                // $this->data['UG_Class_Count'] = $this->Management_Model->Class_Wise_Student_Count($CompanyCode, $LocationCode, 'UG');
                // $this->data['PG_Class_Count'] = $this->Management_Model->Class_Wise_Student_Count($CompanyCode, $LocationCode, 'PG');


            }


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Home/Index', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

}
