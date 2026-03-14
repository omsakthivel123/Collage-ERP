<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class TimeTable extends CI_Controller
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
    }

    public function Add_Stu_TimeTable()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Add New TimeTable';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('TimeTable/TimeTable', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Student_Timetable_Data()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {
            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $UserName = $Session['UserName'];

            $Class = $this->input->post('Class');
            $Batch = $this->input->post('Batch');
            $Section = $this->input->post('Section');

            //Get Subject
            $this->data['Cls_Subject'] = $this->TimeTable_Model->Cls_Subject($CompanyCode, $LocationCode, $Class, $Batch);

            $this->data['Course_Montor'] = $this->TimeTable_Model->Get_Course_Montor($CompanyCode, $LocationCode, $Class, $Batch);

            //Student class time Table
            $this->data['Student_timetable'] = $this->TimeTable_Model->Student_TimeTable($CompanyCode, $LocationCode, $Class, $Batch, $Section);

            echo json_encode($this->data);
        } else {
            redirect('Auth', 'refresh');
        }


    }


    // public function Save_Student_Timetable()
// {
//     $Session = $this->session->userdata('sess_array');
//     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
//         redirect('Auth', 'refresh');
//     }

    //     $CompanyCode  = $Session['Ccode'];
//     $LocationCode = $Session['Lcode'];
//     $UserName     = $Session['UserName'];

    //     $Class     = $this->input->post('Class');
//     $Batch     = $this->input->post('Batch');
//     $Section   = $this->input->post('Section');
//     $timetable = $this->input->post('timetable'); // [{Day, Hour, Subject, Sub_Code}, ...]

    //     if (empty($timetable)) {
//         echo json_encode(['status' => 'error', 'message' => 'No timetable data received']);
//         return;
//     }

    //     // Delete existing timetable for this class/batch/section
//     $this->db->where([
//         'Ccode'   => $CompanyCode,
//         'Lcode'   => $LocationCode,
//         'Class'   => $Class,
//         'Batch'   => $Batch,
//         'Section' => $Section
//     ])->delete('Stu_TimeTable_Mst');

    //     $insertData = [];

    //     foreach ($timetable as $row) {
//         $subjectName = trim($row['Subject'] ?? '');
//         $hour        = $row['Hour'] ?? '';

    //         if (empty($subjectName) || empty($hour)) {
//             continue; // skip invalid rows
//         }

    //         // Fetch mentor for this subject
//         $mentor = $this->TimeTable_Model->Get_Mentor_By_Subject(
//             $CompanyCode,
//             $LocationCode,
//             $subjectName
//         );

    //         $data = [
//             'Ccode'   => $CompanyCode,
//             'Lcode'   => $LocationCode,
//             'Class'   => $Class,
//             'Batch'   => $Batch,
//             'Section' => $Section,
//             'DAY'     => $row['Day'] ?? '',

    //             // Only the selected hour gets subject
//             'HOUR_1' => ($hour == 'HOUR_1') ? $subjectName : '',
//             'HOUR_2' => ($hour == 'HOUR_2') ? $subjectName : '',
//             'HOUR_3' => ($hour == 'HOUR_3') ? $subjectName : '',
//             'HOUR_4' => ($hour == 'HOUR_4') ? $subjectName : '',
//             'HOUR_5' => ($hour == 'HOUR_5') ? $subjectName : '',
//             'HOUR_6' => ($hour == 'HOUR_6') ? $subjectName : '',
//             'HOUR_7' => ($hour == 'HOUR_7') ? $subjectName : '',
//             'HOUR_8' => ($hour == 'HOUR_8') ? $subjectName : '',

    //             'Subject'  => $subjectName,
//             'Sub_Code' => $row['Sub_Code'] ?? '',

    //             // Mentor details (only for this subject)
//             'Course_Mentor_Id'         => $mentor->Faculty_Id ?? 0,
//             'Course_Mentor_Name'       => $mentor->Faculty_Name ?? 'N/A',
//             'Course_Mentor_Department' => $mentor->Faculty_Department ?? 'N/A',

    //             'Status'      => 1,
//             'CreatedBy'   => $UserName,
//             'CreatedTime' => date('Y-m-d H:i:s')
//         ];

    //         $insertData[] = $data;
//     }

    //     if (!empty($insertData)) {
//         $this->db->insert_batch('Stu_TimeTable_Mst', $insertData);
//     }

    //     echo json_encode(['status' => 'success']);
// }

    public function Save_Student_Timetable()
    {
        $Session = $this->session->userdata('sess_array');
        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect('Auth', 'refresh');
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $UserName = $Session['UserName'];

        $Class = $this->input->post('Class');
        $Batch = $this->input->post('Batch');
        $Section = $this->input->post('Section');
        $timetable = $this->input->post('timetable');

        if (empty($timetable)) {
            echo json_encode(['status' => 'error', 'message' => 'No timetable data received']);
            return;
        }

        // Delete old data
        $this->db->where([
            'Ccode' => $CompanyCode,
            'Lcode' => $LocationCode,
            'Class' => $Class,
            'Batch' => $Batch,
            'Section' => $Section
        ])->delete('Stu_TimeTable_Mst');

        $insertData = [];

        foreach ($timetable as $sub) {

            $subjectName = trim($sub['Subject'] ?? '');
            $hour = $sub['Hour'] ?? '';
            $subCode = $sub['Sub_Code'] ?? '';
            $day = $sub['Day'] ?? '';

            if (empty($subjectName) || empty($hour))
                continue;

            // --- GET MENTOR ---
            $mentor = $this->TimeTable_Model->Get_Mentor_By_Subject(
                $CompanyCode,
                $LocationCode,
                $subjectName    // Tamil / English etc
            );

            $data = [
                'Ccode' => $CompanyCode,
                'Lcode' => $LocationCode,
                'Class' => $Class,
                'Batch' => $Batch,
                'Section' => $Section,
                'DAY' => $day,

                'HOUR_1' => '',
                'HOUR_2' => '',
                'HOUR_3' => '',
                'HOUR_4' => '',
                'HOUR_5' => '',
                'HOUR_6' => '',
                'HOUR_7' => '',
                'HOUR_8' => '',
            ];

            $data[$hour] = $subjectName;

            $data['Subject'] = $subjectName;
            $data['Sub_Code'] = $subCode;

            // --- APPLY MENTOR DETAILS ---
            $data['Course_Mentor_Id'] = $mentor->Faculty_Id ?? 0;
            $data['Course_Mentor_Name'] = $mentor->Faculty_Name ?? "N/A";
            $data['Course_Mentor_Department'] = $mentor->Faculty_Department ?? "N/A";

            $data['Status'] = 1;
            $data['CreatedBy'] = $UserName;
            $data['CreatedTime'] = date('Y-m-d H:i:s');

            $insertData[] = $data;
        }

        if (!empty($insertData)) {
            $this->db->insert_batch('Stu_TimeTable_Mst', $insertData);
        }

        echo json_encode(['status' => 'success']);
    }



    public function Get_Student_Timetable()
    {
        $Class = $this->input->post('Class');
        $Batch = $this->input->post('Batch');
        $Section = $this->input->post('Section');

        $result = $this->db->where([
            'Class' => $Class,
            'Batch' => $Batch,
            'Section' => $Section
        ])->get('Stu_TimeTable_Mst')->result();

        echo json_encode($result);
    }
    public function Get_Saved_Timetable()
    {
        $Session = $this->session->userdata('sess_array');

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Class = $this->input->post('Class');
        $Batch = $this->input->post('Batch');
        $Section = $this->input->post('Section');

        $data = $this->TimeTable_Model->Get_Saved_Timetable($CompanyCode, $LocationCode, $Class, $Batch, $Section);

        echo json_encode($data);
    }

    public function Assign_Sustitution()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Assign Substitution';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('TimeTable/Assign_Sustitution', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }



    public function Get_Mentor()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Assign Substitution';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Class = $this->input->post('Class');
            $Batch = $this->input->post('Batch');
            $Section = $this->input->post('Section');
            $Date = $this->input->post('Date');
            $Day_Order = $this->input->post('Day_Order');
            $Hour = $this->input->post('Hour');

            $this->data['get_mentor_list'] = $this->TimeTable_Model->get_mentor_list($CompanyCode, $LocationCode, $Class, $Batch, $Section, $Date, $Day_Order, $Hour);
            $this->data['Course_Mentor_Departments'] = $this->TimeTable_Model->Course_Mentor_Departments($CompanyCode, $LocationCode);
            echo json_encode($this->data);
        } else {
            redirect('Auth', 'refresh');
        }
    }

    public function Get_Mentor_By_Department()
    {
        $Session = $this->session->userdata('sess_array');
        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect('Auth', 'refresh');
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->post('Department');

        $result = $this->TimeTable_Model->get_mentor_by_department(
            $CompanyCode,
            $LocationCode,
            $Department
        );

        echo json_encode($result);
    }


    public function Create_Substitution()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $UserName = $Session['UserName'];

            if ($_POST) {

                $Class = $this->input->post('Class');
                $Batch = $this->input->post('Batch');
                $Section = $this->input->post('Section');
                $Date = $this->input->post('Date');
                $Day = $this->input->post('Day_Order');
                $Hour = $this->input->post('Hour');
                $Subject = $this->input->post('Subject');
                $Absent_Mentor = $this->input->post('Absent_Mentor');
                $Course_Mentor_Department = $this->input->post('Course_Mentor_Department');
                $Course_Mentor = $this->input->post('Course_Mentor');

                // Faculty ID fetch
                $data = $this->TimeTable_Model->get_Faculty_id($Class, $Batch, $Subject, $Absent_Mentor, $Section, $Day, $Hour);
                $data1 = $this->TimeTable_Model->get_assign_course_mentor_id($Course_Mentor, $Course_Mentor_Department);

                if (!$data) {
                    echo json_encode("FACULTY_NOT_FOUND");
                    exit;
                }
                if (!$data1) {
                    echo json_encode("ASSIGN_MENTOR_NOT_FOUND");
                    exit;
                }

                $Assign_Course_Mentor_Id = $data1->Course_Mentor_Id;
                $Assign_Mentor_Name = $data1->Course_Mentor_Name;
                $Subject_Code = $data1->Sub_Code;
                $Absent_Faculty_Id = $data->Faculty_Id;

                // Prepare row
                $Substitution_Row = [
                    'Ccode' => $CompanyCode,
                    'Lcode' => $LocationCode,
                    'Class' => $Class,
                    'Batch' => $Batch,
                    'Section' => $Section,
                    'Day' => $Day,
                    'Hour' => $Hour,
                    'Date' => $Date,
                    'Subject' => $Subject,
                    'Absent_Faculty_Id' => $Absent_Faculty_Id,
                    'Absent_Mentor' => $Absent_Mentor,
                    'Course_Mentor_Department' => $Course_Mentor_Department,
                    'Course_Mentor_Id' => $Assign_Course_Mentor_Id,
                    'Course_Mentor_Name' => $Assign_Mentor_Name,
                    'Updated_By' => $UserName,
                    'Updated_Time' => date('Y-m-d H:i:s')
                ];

                // ====== CHECK ROW EXISTS ======
                $this->db->where('Batch', $Batch)
                    ->where('Class', $Class)
                    ->where('Section', $Section)
                    ->where('Day', $Day)
                    ->where('Hour', $Hour);

                $query = $this->db->get('Substitution_Mst');

                if ($query->num_rows() > 0) {

                    // UPDATE EXISTING ROW
                    $this->db->where('Batch', $Batch)
                        ->where('Class', $Class)
                        ->where('Section', $Section)
                        ->where('Day', $Day)
                        ->where('Hour', $Hour);

                    $this->db->update('Substitution_Mst', $Substitution_Row);

                    $Action = "Updated";

                } else {

                    // INSERT NEW ROW
                    $Substitution_Row['Created_By'] = $UserName;
                    $Substitution_Row['Created_Time'] = date('Y-m-d H:i:s');

                    $this->db->insert('Substitution_Mst', $Substitution_Row);
                    $Action = "Inserted";
                }

                // ===========================
                // UPDATE Stu_TimeTable_Mst
                // ===========================

                $Hour_Column_Map = [
                    'Hour_1' => 'Hour_1',
                    'Hour_2' => 'Hour_2',
                    'Hour_3' => 'Hour_3',
                    'Hour_4' => 'Hour_4',
                    'Hour_5' => 'Hour_5',
                    'Hour_6' => 'Hour_6',
                    'Hour_7' => 'Hour_7',
                    'Hour_8' => 'Hour_8'
                ];

                $Hour_Column = $Hour_Column_Map[$Hour];

                $Update_Data = [
                    $Hour_Column => $Course_Mentor_Department,
                    'Subject' => $Course_Mentor_Department,
                    'Sub_Code' => $Subject_Code,
                    'Course_Mentor_Id' => $Assign_Course_Mentor_Id,
                    'Course_Mentor_Name' => $Assign_Mentor_Name,
                    'Course_Mentor_Department' => $Course_Mentor_Department,
                    'UpdatedBy' => $UserName,
                    'UpdatedTime' => date('Y-m-d H:i:s')
                ];

                $this->db->where('Batch', $Batch)
                    ->where('Class', $Class)
                    ->where('Section', $Section)
                    ->where('DAY', $Day)
                    ->where($Hour_Column . ' !=', '');

                $this->db->update('Stu_TimeTable_Mst', $Update_Data);

                echo json_encode($Action);
                exit;
            }

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('TimeTable/Assign_Sustitution', $this->data);
            $this->load->view('Layout/footer');

        } else {
            redirect('Auth', 'refresh');
        }
    }

 public function View_Stu_TimeTable()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Assign Substitution';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Student/Stu_TimeTable', $this->data);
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

        $Semester = $this->TimeTable_Model->Semester($CompanyCode, $LocationCode);

        echo json_encode([
            "status" => true,
            "Semester_Details" => $Semester
        ]);

    } else {
        echo json_encode(["status" => false]);
    }
}


    public function getStudentTimeTable()
    {
        
     $Session = $this->session->userdata('sess_array');

      $StudentID = isset($Session['Student_ID']) ? $Session['Student_ID'] : null;

        $semester   = $this->input->post('Semester');

        if (empty($StudentID) || empty($semester)) {
            echo json_encode([]);
            return;
        }

        $data = $this->TimeTable_Model
                     ->getStudentTimeTable($StudentID, $semester);

        echo json_encode($data);
    }










}