<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Exam_Schedule extends CI_Controller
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
        $this->load->model('Exam_Schedule_Model');
    }


    public function index()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {
            $this->data['Department'] = $Login_User_Department = $Session['Department'];
            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admin/Exam_Schedule', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Exam_Details_Get()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Department = $this->input->post('Department');
            $Course = $this->input->post('Course');
            $Semester = $this->input->post('Semester');
            $Exam_Type = $this->input->post('Exam_Type');

            $this->data['Exam_Details_With_Schedule'] = $Exam_Details_With_Schedule = $this->Exam_Schedule_Model->Exam_Details_With_Schedule($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Semester, $Exam_Type);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }



    public function Exam_Schedule_Save()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Exam_Schedule_Save'] = $Exam_Schedule_Save = $this->Exam_Schedule_Model->Exam_Schedule_Save($CompanyCode, $LocationCode, $Login_User);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Student_Mark_Entry()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $User_ID = $Session['UserName'];

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            /* ✅ FETCH CLASS INCHARGE ASSIGNMENTS */
            $Sql_Class = "SELECT *
                      FROM Class_Incharge_Mst
                      WHERE Lcode = '$LocationCode'
                      AND Ccode = '$CompanyCode'
                      AND UserName = '$User_ID'
                      AND IsActive = 'Yes'";

            $Class_Assignments = $this->db->query($Sql_Class)->result();

            /* ✅ FETCH HOD ASSIGNMENTS */
            $Sql_HOD = "SELECT *
                    FROM Hod_Mst
                    WHERE Lcode = '$LocationCode'
                    AND Ccode = '$CompanyCode'
                    AND UserName = '$User_ID'
                    AND Status = 'Active'";

            $HOD_Assignments = $this->db->query($Sql_HOD)->result();

            /* ✅ MERGE BOTH ROLES */
            $Assignments = array_merge($Class_Assignments, $HOD_Assignments);

            if (empty($Assignments)) {

                show_error('No class / department assigned');
                return;
            }

            /* ✅ EXTRACT UNIQUE FILTER VALUES */
            $Departments = [];
            $CourseTypes = [];
            $Batches     = [];
            $Courses     = [];
            $Sections    = [];
            $Semesters   = [];

            foreach ($Assignments as $row) {

                if (!empty($row->Department))   $Departments[] = $row->Department;
                if (!empty($row->Course_Type))  $CourseTypes[] = $row->Course_Type;
                if (!empty($row->Batch))        $Batches[]     = $row->Batch;
                if (!empty($row->Course))       $Courses[]     = $row->Course;
                if (!empty($row->Section))      $Sections[]    = $row->Section;
                if (!empty($row->Semester))     $Semesters[]   = $row->Semester;
            }

            $this->data['Departments'] = array_unique($Departments);
            $this->data['Assignments'] = $Assignments;

            /* ✅ LOAD VIEW */
            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Exam/Student_Mark_Entry', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Student_Mark_Entry_Save()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];



            $this->data['Student_Mark_Entry_Save'] = $Student_Mark_Entry_Save = $this->Exam_Schedule_Model->Student_Mark_Entry_Save($CompanyCode, $LocationCode, $Login_User, $Login_User_Department, $Login_User_Name);


            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


  public function Save_Student_Marks()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

        $Login_User = $Session['UserRole'];
        $Login_User_Name = $Session['Name'];
        $Login_User_Department = $Session['Department'];

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $result = $this->Exam_Schedule_Model->Save_Student_Marks(
            $CompanyCode,
            $LocationCode,
            $Login_User,
            $Login_User_Department,
            $Login_User_Name
        );

        /* ✅ CLEAN JSON RESPONSE */
        echo json_encode($result);

    } else {
        redirect(base_url());
    }
}
     public function Student_Mark_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $User_ID = $Session['UserName'];

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            /* ✅ FETCH CLASS INCHARGE ASSIGNMENTS */
            $Sql_Class = "SELECT *
                      FROM Class_Incharge_Mst
                      WHERE Lcode = '$LocationCode'
                      AND Ccode = '$CompanyCode'
                      AND UserName = '$User_ID'
                      AND IsActive = 'Yes'";

            $Class_Assignments = $this->db->query($Sql_Class)->result();

            /* ✅ FETCH HOD ASSIGNMENTS */
            $Sql_HOD = "SELECT *
                    FROM Hod_Mst
                    WHERE Lcode = '$LocationCode'
                    AND Ccode = '$CompanyCode'
                    AND UserName = '$User_ID'
                    AND Status = 'Active'";

            $HOD_Assignments = $this->db->query($Sql_HOD)->result();

            /* ✅ MERGE BOTH ROLES */
            $Assignments = array_merge($Class_Assignments, $HOD_Assignments);

            if (empty($Assignments)) {

                show_error('No class / department assigned');
                return;
            }

            /* ✅ EXTRACT UNIQUE FILTER VALUES */
            $Departments = [];
            $CourseTypes = [];
            $Batches     = [];
            $Courses     = [];
            $Sections    = [];
            $Semesters   = [];

            foreach ($Assignments as $row) {

                if (!empty($row->Department))   $Departments[] = $row->Department;
                if (!empty($row->Course_Type))  $CourseTypes[] = $row->Course_Type;
                if (!empty($row->Batch))        $Batches[]     = $row->Batch;
                if (!empty($row->Course))       $Courses[]     = $row->Course;
                if (!empty($row->Section))      $Sections[]    = $row->Section;
                if (!empty($row->Semester))     $Semesters[]   = $row->Semester;
            }

            $this->data['Departments'] = array_unique($Departments);
            $this->data['Assignments'] = $Assignments;

            /* ✅ LOAD VIEW */
            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Exam/Student_Mark_Report', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


   

    public function Mark_Analysis()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $this->data['Department'] = $Login_User_Department = $Session['Department'];

            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Exam/Mark_Analysis', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }

    public function Get_Student_Mark_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

           $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Course = $this->input->post('Course');
            $Semester = $this->input->post('Semester');
            $Section = $this->input->post('Section');
            $Subject_Code = $this->input->post('Subject_Code');
            $Exam_Type = $this->input->post('Exam_Type');
            $Course_Instructor = $this->input->post('Course_Instructor');


            $this->data['Student_Mark_Report'] =
                $this->Exam_Schedule_Model->Student_Mark_Report(
                    $CompanyCode,
                    $LocationCode,
                    $Department,
                    $Course_Type,
                    $Batch,
                    $Course,
                    $Semester,
                    $Section,
                    $Subject_Code,

                );

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }



   public function Student_Mark_Report_Excel()
    {
        /* ✅ FORCE CLEAN BUFFER FIRST */
        if (ob_get_length()) ob_end_clean();

        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        /* ✅ GET FILTERS */
        $Department   = $this->input->get('Department');
        $Course_Type  = $this->input->get('Course_Type');
        $Batch        = $this->input->get('Batch');
        $Course       = $this->input->get('Course');
        $Semester     = $this->input->get('Semester');
        $Section      = $this->input->get('Section');
        $Subject_Code = $this->input->get('Subject_Code');

        $list = $this->Exam_Schedule_Model->Student_Mark_Report(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Semester,
            $Section,
            $Subject_Code
        );

        if (empty($list)) {
            exit("No Data Found");
        }

        /* ✅ SAFE FILE NAME */
        $SubjectName = preg_replace('/[^A-Za-z0-9\-]/', '_', $list[0]->Subject_Name);

        $fileName = "Mark_Report_{$Batch}_{$Semester}_{$Section}_{$SubjectName}.xls";

        /* ✅ HEADERS — NOTHING BEFORE THIS */
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$fileName\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "<table border='1'>";

        echo "<tr style='font-weight:bold;background:#f2f2f2;'>
            <th>S.NO</th>
            <th>Roll No</th>
            <th>Student Name</th>
            <th>Section</th>
            <th>Internal I</th>
            <th>Internal II</th>
            <th>Model</th>
            <th>H1</th>
            <th>H2</th>
            <th>Total</th>
            <th>Percentage</th>
          </tr>";

        $i = 1;

        foreach ($list as $row) {
            $passMark = (int)$row->Sub_Min_Pass_Mark;

            $internal1 = ($row->Internal_I_Att == 'A') ? 'AB' : $row->Internal_I;
            $internal2 = ($row->Internal_II_Att == 'A') ? 'AB' : $row->Internal_II;
            $model     = ($row->Model_Att == 'A') ? 'AB' : $row->Model;

            $numericMarks = [];

            if (is_numeric($row->Internal_I))  $numericMarks[] = (int)$row->Internal_I;
            if (is_numeric($row->Internal_II)) $numericMarks[] = (int)$row->Internal_II;
            if (is_numeric($row->Model))       $numericMarks[] = (int)$row->Model;

            rsort($numericMarks);

            $H1 = $numericMarks[0] ?? '-';
            $H2 = $numericMarks[1] ?? '-';

            $Total = (is_numeric($H1) && is_numeric($H2))
                ? ($H1 + $H2) / 2
                : '-';

            $Percentage = (is_numeric($Total))
                ? number_format($Total, 2) . '%'
                : '-';

            $failStyle = (is_numeric($Total) && $Total < $passMark)
                ? "style='color:red;font-weight:bold;'"
                : "";

            echo "<tr>
                <td>{$i}</td>
                <td>{$row->Roll_No}</td>
                <td>{$row->Student_Name}</td>
                <td>{$row->Section}</td>

                <td>" . $this->ExcelMarkColor($internal1, $passMark) . "</td>
                <td>" . $this->ExcelMarkColor($internal2, $passMark) . "</td>
                <td>" . $this->ExcelMarkColor($model, $passMark) . "</td>

                <td>{$H1}</td>
                <td>{$H2}</td>

                <td {$failStyle}>" . (is_numeric($Total) ? number_format($Total, 2) : '-') . "</td>
                <td {$failStyle}>{$Percentage}</td>
              </tr>";

            $i++;
        }

        echo "</table>";
        exit;
    }


    private function ExcelMarkColor($mark, $passMark)
    {
        if ($mark === 'AB') {
            return "<span style='color:red;font-weight:bold;'>AB</span>";
        }

        if (is_numeric($mark) && $mark < $passMark) {
            return "<span style='color:red;font-weight:bold;'>{$mark}</span>";
        }

        return $mark ?: '-';
    }






    public function Download_Mark_Report_Print()
    {
        $data['students'] = $this->db->query("SELECT Roll_No, Student_Name, Section, Subject_Name,
                   MAX(CASE WHEN Exam_Type='Internal I' THEN Mark END) AS Internal_I,
                   MAX(CASE WHEN Exam_Type='Internal II' THEN Mark END) AS Internal_II,
                   MAX(CASE WHEN Exam_Type='Model' THEN Mark END) AS Model
            FROM Student_Mark_Mst
            WHERE Status='Active'
            GROUP BY Roll_No, Student_Name, Section, Subject_Name
            ORDER BY Roll_No
        ")->result();

        $this->load->view('Exam/Student_Mark_Analysis', $data);
    }






 
   public function Student_Mark_Analysis_Print()
{
    $Session = $this->session->userdata('sess_array');

    if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

        $CompanyCode  = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Course_Type = $this->input->post('Course_Type');
        $Department  = $this->input->post('Department');
        $Batch       = $this->input->post('Batch');
        $Course      = $this->input->post('Course');
        $Semester    = $this->input->post('Semester');
        $Section     = $this->input->post('Section');
        $Exam_Type   = $this->input->post('Exam_Type');

        $this->load->model('Exam_Schedule_model');

        $reportData = $this->Exam_Schedule_Model
            ->Student_Mark_Analysis_Report_CH_Report(
                $CompanyCode,
                $LocationCode,
                $Course_Type,
                $Department,
                $Batch,
                $Course,
                $Semester,
                $Section,
                $Exam_Type
            );

        if (empty($reportData)) {
            echo "No Data Found";
            exit;
        }

        /* =========================================
           STEP 1 → SUBJECT + INSTRUCTOR MAP
        ========================================= */

        $subjects      = [];
        $instructorMap = [];

        foreach ($reportData as $row) {

            $subjects[$row->Subject_Code] = $row->Subject_Name;

            if (!empty($row->Course_Instructor_Name)) {
                $instructorMap[$row->Subject_Code] = $row->Course_Instructor_Name;
            }
        }

        /* SORT SUBJECT CODES LIKE AJAX */
        ksort($subjects);

        /* =========================================
           STEP 2 → STUDENT MARK MAP
        ========================================= */

        $students = [];

        foreach ($reportData as $row) {

            if (!isset($students[$row->Student_ID])) {
                $students[$row->Student_ID] = [
                    'Roll_No'      => $row->Roll_No,
                    'Student_Name' => $row->Student_Name,
                    'marks'        => []
                ];
            }

            $markValue = "";

            if ($Exam_Type == 'Internal I') {

                if ($row->Internal_I_Att == 'A') {
                    $markValue = "AB";
                } elseif ($row->Internal_I_Att == 'OD') {
                    $markValue = "OD";
                } elseif (is_numeric($row->Internal_I)) {
                    $markValue = (int)$row->Internal_I;
                }

            } elseif ($Exam_Type == 'Internal II') {

                if ($row->Internal_II_Att == 'A') {
                    $markValue = "AB";
                } elseif ($row->Internal_II_Att == 'OD') {
                    $markValue = "OD";
                } elseif (is_numeric($row->Internal_II)) {
                    $markValue = (int)$row->Internal_II;
                }

            } elseif ($Exam_Type == 'Model') {

                if ($row->Model_Att == 'A') {
                    $markValue = "AB";
                } elseif ($row->Model_Att == 'OD') {
                    $markValue = "OD";
                } elseif (is_numeric($row->Model)) {
                    $markValue = (int)$row->Model;
                }
            }

            $students[$row->Student_ID]['marks'][$row->Subject_Code] = $markValue;
        }

        /* =========================================
           STEP 3 → SUMMARY CALCULATION
        ========================================= */

        $summary  = [];
        $passMark = 30; // FIXED DEFAULT PASS MARK

        foreach ($subjects as $code => $name) {

            $onRoll  = 0;
            $absent  = 0;
            $present = 0;
            $pass    = 0;
            $fail    = 0;

            foreach ($students as $stu) {

                if (!isset($stu['marks'][$code]))
                    continue;

                $onRoll++;

                $val = $stu['marks'][$code];

                if ($val === "AB") {
                    $absent++;
                    continue;
                }

                if ($val === "OD") {
                    continue; // OD not counted
                }

                $present++;

                if (is_numeric($val)) {

                    if ($val >= $passMark)
                        $pass++;
                    else
                        $fail++;
                }
            }

            $percentage = ($present > 0)
                ? round(($pass / $present) * 100)
                : 0;

            $summary[] = [
                'subject_code' => $code,
                'subject_name' => $name,
                'onRoll'       => $onRoll,
                'present'      => $present,
                'absent'       => $absent,
                'pass'         => $pass,
                'fail'         => $fail,
                'percentage'   => $percentage,
                'faculty'      => $instructorMap[$code] ?? ''
            ];
        }

        /* ========================================= */

        $data = [
            'subjects'    => $subjects,
            'students'    => $students,
            'summary'     => $summary,
            'Department'  => $Department,
            'Batch'       => $Batch,
            'Course'      => $Course,
            'Semester'    => $Semester,
            'Section'     => $Section,
            'Exam_Type'   => $Exam_Type
        ];

        $this->load->view('Exam/Student_Mark_Analysis_Print', $data);

    } else {
        redirect(base_url());
    }
}
    public function Get_Student_Mark_Analysis()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];



            $this->data['Student_Mark_Analysis'] = $this->Exam_Schedule_Model->Student_Mark_Analysis_Report(
                $CompanyCode,
                $LocationCode
            );


            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


     public function Student_Mark_Analysis()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $User_ID = $Session['UserName'];

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            /* ✅ FETCH CLASS INCHARGE ASSIGNMENTS */
            $Sql_Class = "SELECT *
                      FROM Class_Incharge_Mst
                      WHERE Lcode = '$LocationCode'
                      AND Ccode = '$CompanyCode'
                      AND UserName = '$User_ID'
                      AND IsActive = 'Yes'";

            $Class_Assignments = $this->db->query($Sql_Class)->result();

            /* ✅ FETCH HOD ASSIGNMENTS */
            $Sql_HOD = "SELECT *
                    FROM Hod_Mst
                    WHERE Lcode = '$LocationCode'
                    AND Ccode = '$CompanyCode'
                    AND UserName = '$User_ID'
                    AND Status = 'Active'";

            $HOD_Assignments = $this->db->query($Sql_HOD)->result();

            /* ✅ MERGE BOTH ROLES */
            $Assignments = array_merge($Class_Assignments, $HOD_Assignments);

            if (empty($Assignments)) {

                show_error('No class / department assigned');
                return;
            }

            /* ✅ EXTRACT UNIQUE FILTER VALUES */
            $Departments = [];
            $CourseTypes = [];
            $Batches     = [];
            $Courses     = [];
            $Sections    = [];
            $Semesters   = [];

            foreach ($Assignments as $row) {

                if (!empty($row->Department))   $Departments[] = $row->Department;
                if (!empty($row->Course_Type))  $CourseTypes[] = $row->Course_Type;
                if (!empty($row->Batch))        $Batches[]     = $row->Batch;
                if (!empty($row->Course))       $Courses[]     = $row->Course;
                if (!empty($row->Section))      $Sections[]    = $row->Section;
                if (!empty($row->Semester))     $Semesters[]   = $row->Semester;
            }

            $this->data['Departments'] = array_unique($Departments);
            $this->data['Assignments'] = $Assignments;

            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Exam/Student_Mark_Analysis', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }


    
    public function Get_Student_Mark_Analysis_CH()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];



            $this->data['Student_Mark_Analysis'] = $this->Exam_Schedule_Model->Student_Mark_Analysis_Report_CH(
                $CompanyCode,
                $LocationCode
            );


            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

}
