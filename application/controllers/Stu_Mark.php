<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Stu_Mark extends CI_Controller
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
        $this->load->model('TimeTable_Model');
        $this->load->model('Stu_Mark_Model');
        $this->load->model('Exam_Schedule_Model');
        $this->load->model('Student_Attendance_Model');
    }


    public function Stu_Mark()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Student Mark';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Stu_Mark_Module/Stu_Mark', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Get_Subject()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Class = $this->input->post('Class');
            $Batch = $this->input->post('Batch');
            $Exam_Category = $this->input->post('Exam_Category'); // If you need later

            $get_subjects = $this->Stu_Mark_Model->Get_Subject($Class, $Batch);

            echo json_encode($get_subjects);

        } else {
            redirect('Auth', 'refresh');
        }
    }


    public function getSubjectDetails()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {
            $Subject = $this->input->post('Subject');

            // $this->load->model('Subject_Model');
            $data = $this->Stu_Mark_Model->get_subject_details($Subject);

            echo json_encode($data);

        }

    }



    public function Create_Mark_Table()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $UserName = $Session['UserName'];

            $Class = $this->input->post('Class');
            $Batch = $this->input->post('Batch');
            $Section = $this->input->post('Section');
            $Exam_Type = $this->input->post('Exam_Type');
            // print_r($Exam_Type);
            $Subject = $this->input->post('Subject');


            $Student_details = $this->Stu_Mark_Model->Get_Stu_Details($CompanyCode, $LocationCode, $Class, $Batch, $Section);

            if (empty($Student_details)) {
                echo json_encode(['error' => 'No student details found.']);
                exit();
            }

            $get_sub_details = $this->Stu_Mark_Model->Get_Sub_Details($CompanyCode, $LocationCode, $Class, $Batch, $Subject);

            if (empty($get_sub_details)) {
                echo json_encode(['error' => 'No subject details found.']);
                exit();
            }

            foreach ($Student_details as $data) {
                $this->data['FirstName'] = $data->FirstName;
                $this->data['StudentID'] = $data->StudentID;
                $StudentID = $data->StudentID;

                $get_exam_date = $this->Exam_Schedule_Model->Get_Exam_Date($CompanyCode, $LocationCode, $Class, $Batch, $Subject, $Exam_Type);

                if (empty($get_exam_date) || !isset($get_exam_date[0]->ExamDate)) {
                    echo json_encode(['error' => 'The exam date is not set. Please ensure the exam type matches the scheduled exam.']);
                    exit();
                }

                $Examdate = $get_exam_date[0]->ExamDate;
                // print_r($Examdate);exit;

                $get_student_attendance = $this->Student_Attendance_Model->Get_Stu_Attendance($CompanyCode, $Batch, $Class, $Section, $StudentID, $Examdate);

                if (empty($get_student_attendance)) {
                    echo json_encode(['error' => 'No attendance data found for the specified date.']);
                    exit();
                }

                $date_obj = new DateTime($Examdate);
                $day = $date_obj->format('j');
                $day_key = "DAY_$day";

                $attendanceStatus = 'Not Marked';

                if (isset($get_student_attendance[0]->$day_key)) {
                    $status = $get_student_attendance[0]->$day_key;
                    $attendanceStatus = ($status === '0.5') ? 'P' : (($status === '9') ? 'A' : 'Not Marked');
                }

                if ($Subject !== $get_exam_date[0]->Sub_Name || $Exam_Type !== $get_exam_date[0]->ExamCategory) {
                    echo json_encode(['error' => 'Error: The subject name/code or exam type does not match the scheduled exam.']);
                    exit();
                }

                $Mark_Entry = [
                    'Ccode' => $CompanyCode,
                    'Lcode' => $LocationCode,
                    'Class' => $Class,
                    'Batch' => $Batch,
                    'Section' => $Section,
                    'ExamCategory' => $get_exam_date[0]->ExamCategory,
                    'SubjectCode' => $get_exam_date[0]->Sub_Code,
                    'SubjectName' => $get_exam_date[0]->Sub_Name,
                    'Category' => $get_sub_details[0]->Category,
                    'Credits' => $get_sub_details[0]->Credits,
                    'Qualifying_Grade' => $get_sub_details[0]->QualifyingGrade,
                    'ExamDate' => $Examdate,
                    'Attendance' => $attendanceStatus,
                    'Student_Id' => $data->StudentID,
                    'Exam_Registration_No' => '',
                    'StudentName' => $data->LastName . " " . $data->FirstName,
                    'Mark' => '',
                    'Result' => '',
                    'Percentage' => '',
                    'CreatedBy' => $UserName,
                    'CreatedTime' => date('Y-m-d H:i:s'),
                    'ModifiedOn' => '',
                    'ModifiedBy' => ''
                ];

                // echo"<pre>";
                // print_r($Mark_Entry);
                // exit;

                if ($attendanceStatus == '9') {
                    $Mark_Entry['Mark'] = '0';
                    $Mark_Entry['Result'] = '9';
                    $Mark_Entry['Percentage'] = '0';
                } else {
                    $Mark_Entry['Mark'] = '';
                    $Mark_Entry['Result'] = '';
                    $Mark_Entry['Percentage'] = '';
                }

                //   echo"<pre>";
                // print_r($Mark_Entry);
                // exit;


                // Check for duplicates (uncomment if needed)
                $this->db->where('Student_Id', $data->StudentID);
                $this->db->where('ExamCategory', $get_exam_date[0]->ExamCategory);
                $this->db->where('SubjectCode', $get_exam_date[0]->Sub_Code);
                $this->db->where('ExamDate', $Examdate);
                $query = $this->db->get('Stu_MarkEntry_Mst');

                if ($query->num_rows() == 0) {
                    $this->db->insert('Stu_MarkEntry_Mst', $Mark_Entry);
                    $inserted = true;
                }
            }

            if ($inserted) {
                echo json_encode(['success' => 'Mark entry added successfully']);
            } else {
                echo json_encode(['msg' => 'Already inserted']);
            }

        }


    }



    public function Student_Marks_Rows()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $UserName = $Session['UserName'];

            $Class = $this->input->post('Class');
            $Batch = $this->input->post('Batch');
            $Section = $this->input->post('Section');
            $Exam_Type = $this->input->post('Exam_Type');
            $Subject = $this->input->post('Subject');


            $this->data['Student_Marks_Rows'] = $Student_Marks_Rows = $this->Stu_Mark_Model->Student_Marks_Rows($CompanyCode, $LocationCode, $Class, $Batch, $Section, $Exam_Type, $Subject);

            //     ECHO "<PRE>";
            //   print_r($Student_Marks_Rows);
            //   exit;

            echo json_encode($this->data);
        } else {
            redirect('Auth', 'refresh');
        }
    }

    public function Update_Mark()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect('Auth', 'refresh');
        }

        $UserName = $Session['UserName'];

        $json_data = file_get_contents('php://input');
        $data = json_decode($json_data, true);

        if (!isset($data['updatedData'])) {
            echo json_encode(['error' => 'Invalid data']);
            return;
        }

        foreach ($data['updatedData'] as $entry) {

            $Batch = $entry['batch'];
            $Classs = $entry['classs'];
            $Section = $entry['section'];
            $StudentId = $entry['studentId'];
            $Subject = $entry['subject'];
            $ExamType = $entry['examType'];
            $examdate = $entry['examdate'];
            $Mark = $entry['mark'];
            $Attendance = $entry['attendance'];
            $Result = $entry['result'];

            // validation
            $check_exam_type = $this->Stu_Mark_Model->check_exam_type(
                $Batch,
                $Classs,
                $Subject,
                $ExamType,
                $examdate
            );

            if ($check_exam_type == 0) {
                echo json_encode(['error' => 'Exam type mismatch']);
                return;
            }

            $percentage = $Mark . "%";

            $this->db->where([
                'Batch' => $Batch,
                'Class' => $Classs,
                'Section' => $Section,
                'Student_Id' => $StudentId,
                'SubjectName' => $Subject,
                'ExamCategory' => $ExamType,
                'ExamDate' => $examdate
            ]);

            $this->db->update('Stu_MarkEntry_Mst', [
                'Mark' => $Mark,
                'Percentage' => $percentage,
                'Attendance' => $Attendance,
                'Result' => $Result,
                'ModifiedBy' => $UserName,
                'ModifiedOn' => date('Y-m-d H:i:s')
            ]);
        }

        echo json_encode(['success' => true]);
    }



    public function Stu_Mark_Report()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Student Mark Report';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Stu_Mark_Module/Stu_Mark_Report', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Reports()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $UserName = $Session['UserName'];

            $Class = $this->input->post('Class');
            $Batch = $this->input->post('Batch');
            $Section = $this->input->post('Section');
            $ExamType = $this->input->post('Exam_Type');


            $this->data['Student_Mark_Report'] = $this->Stu_Mark_Model->Student_Mark_Report($CompanyCode,$LocationCode, $Class,$Batch,  $Section, $ExamType);


            echo json_encode($this->data);
        }
    }

 public function View_Stu_Mark()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Student Mark';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Student/Internal_Mark', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

       public function Semester()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Semester = $this->Stu_Mark_Model->Semester($CompanyCode, $LocationCode);

        echo json_encode([
            "status" => true,
            "Semester_Details" => $Semester
        ]);

    } else {
        echo json_encode(["status" => false]);
    }
}


    public function get_student_mark() {


         $Session = $this->session->userdata('sess_array');

        $semester = $this->input->post('semester');

       $StudentID = isset($Session['Student_ID']) ? $Session['Student_ID'] : null;
        // print_R($StudentID);exit;
        $data = $this->Stu_Mark_Model->get_mark_data($semester, $StudentID);

        if (!empty($data)) {
            echo json_encode([
                "status" => true,
                "data" => $data
            ]);
        } else {
            echo json_encode([
                "status" => false
            ]);
        }
    }





}