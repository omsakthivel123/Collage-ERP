<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;



class Faculty_Attendance extends CI_Controller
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
        $this->load->model('Faculty_Attendance_Model');
    }

    public function index()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Faculty Attendance';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Attendance/Faculty_Attendance_Entry', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Create_Month_Attendance()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Date = $this->input->post('Date');

            $this->data['Create_Month_Attendance'] = $Create_Month_Attendance = $this->Faculty_Attendance_Model->Create_Month_Attendance($CompanyCode, $LocationCode, $Date);
        } else {

            redirect(base_url());
        }
    }


    public function Faculty_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Date = $this->input->post('Date');

            $Faculty_List = $this->Faculty_Attendance_Model->Faculty_List($CompanyCode, $LocationCode, $Date);

            echo json_encode([
                'status' => true,
                'data' => $Faculty_List
            ]);
            exit;
        }

        echo json_encode([
            'status' => false,
            'message' => 'Session expired'
        ]);
    }

    public function Update()
    {
        $Session = $this->session->userdata('sess_array');

        // ✅ Session check (AJAX-safe)
        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode([
                'status' => 0,
                'message' => 'Session expired. Please login again.'
            ]);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        // ✅ Read JSON input
        $data = json_decode(file_get_contents('php://input'), true);

        if (!is_array($data) || empty($data)) {
            echo json_encode([
                'status' => 0,
                'message' => 'Invalid attendance data'
            ]);
            return;
        }

        $updated = 0;

        foreach ($data as $row) {

            // ✅ Validate required fields
            if (
                empty($row['faculty_id']) ||
                empty($row['day_column']) ||
                empty($row['attendance']) ||
                empty($row['full_date'])
            ) {
                continue;
            }

            $faculty_id = $row['faculty_id'];
            $day = (int) $row['day_column'];   // 1–31
            $status = $row['attendance'];         // P / A / L / W
            $date = $row['full_date'];          // yyyy-mm-dd

            // ✅ Date handling
            $dateObj = new DateTime($date);
            $year = $dateObj->format('Y');
            $month = $dateObj->format('F');

            $column = 'DAY_' . $day;

            // ✅ Model update
            $result = $this->Faculty_Attendance_Model->Update_Attendance(
                $CompanyCode,
                $LocationCode,
                $faculty_id,
                $month,
                $year,
                $column,
                $status
            );

            if ($result) {
                $updated++;
            }
        }

        // ✅ Final response for SweetAlert
        if ($updated > 0) {
            echo json_encode([
                'status' => 1,
                'message' => 'Attendance updated successfully'
            ]);
        } else {
            echo json_encode([
                'status' => 0,
                'message' => 'No attendance records were updated'
            ]);
        }
    }

    public function Faculty_Hours()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Concession Amount Report';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Attendance/Faculty_Hours_Attendance', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }


    public function Get_Staff_Attendance_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode([
                "status" => false,
                "message" => "Session expired"
            ]);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $UserName = $Session['Name'];

        $Attendance_Date = $this->input->post('Attendance_Date');

        if (empty($Attendance_Date)) {
            $Attendance_Date = date('Y-m-d');
        }

        $Attendance_Date = date('Y-m-d', strtotime($Attendance_Date));



        $data = $this->Faculty_Attendance_Model->Prepare_And_Get_Attendance(
            $CompanyCode,
            $LocationCode,
            $Attendance_Date,
            $UserName
        );



        if (empty($data)) {
            echo json_encode([
                "status" => false,
                "type" => "holiday",
                "message" => "Today is Holiday"
            ]);
            return;
        }

        echo json_encode([
            "status" => true,
            "data" => $data
        ]);
    }

    public function Update_Working_Hours()
    {
        $Session = $this->session->userdata('sess_array');

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $UserName = $Session['Name'];

        $Faculty_ID = $this->input->post('Faculty_ID');
        $In_Time = $this->input->post('In_Time');
        $Out_Time = $this->input->post('Out_Time');
        $Total_Hours = $this->input->post('Total_Hours');
        $Status = $this->input->post('Status');
        $Remark = $this->input->post('Remark');
        $Date = $this->input->post('Date');

        $this->Faculty_Attendance_Model->Update_Working_Hours(
            $CompanyCode,
            $LocationCode,
            $Faculty_ID,
            $In_Time,
            $Out_Time,
            $Total_Hours,
            $Status,
            $Remark,
            $Date,
            $UserName
        );

        echo json_encode(["status" => true]);
    }

    public function View_Attendance()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {
            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $User_ID = $Session['UserName'];

            $this->data['Attendance_List'] = $Attendance_List = $this->Faculty_Attendance_Model->Attendance_List($CompanyCode, $LocationCode, $User_ID);
            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Attendance/View_Faculty_Attendance', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }

    public function Get_Staff_Attendance_Month_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode([
                "status" => false,
                "message" => "Session expired"
            ]);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $User_ID = $Session['UserName'];

        $Attendance_Month = $this->input->post('Attendance_Month');


        if (empty($Attendance_Month)) {
            $Attendance_Month = date('Y-m');
        }

        $Month = date('m', strtotime($Attendance_Month));
        $Year = date('Y', strtotime($Attendance_Month));


        $data = $this->Faculty_Attendance_Model->Get_Staff_Attendance_By_Month(
            $CompanyCode,
            $LocationCode,
            $User_ID,
            $Month,
            $Year
        );


        if (!empty($data)) {

            echo json_encode([
                "status" => true,
                "data" => $data
            ]);

        } else {

            echo json_encode([
                "status" => false,
                "message" => "No attendance data found"
            ]);

        }
    }


    public function Faculty_Monthly_Attendance()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'Student Monthly Attendance Report';
            $this->data['Login_User'] = $Session['UserRole'];
            $this->data['User_ID'] = $Session['UserName'];
            $this->data['Department'] = $Session['Department'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Attendance/Faculty_Month_Report', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }

    public function Faculty_Monthly_Attendance_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $MonthInput = $this->input->post('Attendance_Month');

            if (!$MonthInput) {
                echo json_encode([
                    'status' => false,
                    'message' => 'Required fields missing'
                ]);
                exit;
            }


            $Year = date('Y', strtotime($MonthInput));
            $Month = date('F', strtotime($MonthInput));


            $Result = $this->Faculty_Attendance_Model->Faculty_Monthly_Attendance_Report(
                $CompanyCode,
                $LocationCode,
                $Month,
                $Year
            );

            echo json_encode([
                'status' => true,
                'data' => $Result
            ]);
            exit;
        }

        echo json_encode([
            'status' => false,
            'message' => 'Session expired'
        ]);
    }



    public function Faculty_Monthly_Attendance_Report_Excel()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $MonthInput = $this->input->get('Month');

        if (empty($MonthInput)) {
            echo "Required parameters missing";
            exit;
        }

        $Year = date('Y', strtotime($MonthInput));
        $Month = date('F', strtotime($MonthInput));

        $list = $this->Faculty_Attendance_Model->Faculty_Monthly_Attendance_Report(
            $CompanyCode,
            $LocationCode,
            $Month,
            $Year
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        /* ================= TITLE ================= */

        $sheet->mergeCells('A1:AO1');
        $sheet->setCellValue('A1', "Annai Velankanni's College of Arts & Science");
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:AO2');
        $sheet->setCellValue('A2', "Faculty Monthly Attendance Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A3:AO3');
        $sheet->setCellValue('A3', "Month : {$Month} {$Year}");
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* ================= HEADER ================= */

        $rowNumber = 5;

        $headers = [
            'S.No',
            'Faculty ID',
            'Faculty Name',
            'Department',
            'Faculty Type',
            'TLD',
            'TAD',
            'TPD',
            'TOD',
            'Attendance Count'
        ];

        for ($d = 1; $d <= 31; $d++) {
            $headers[] = "D{$d}";
        }

        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, $header);

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $col++;
        }

        /* ================= DATA ================= */

        $rowNumber++;
        $i = 1;

        foreach ($list as $row) {

            $TLD = 0;
            $TOD = 0;

            for ($d = 1; $d <= 31; $d++) {

                $key = "D" . $d;
                $val = $row->$key ?? '';

                if ($val == "LA") {
                    $TLD++;
                }

                if ($val == "OD") {
                    $TOD++;
                }
            }

            $TPD = $row->Total_Present ?? 0;
            $TAD = $row->Total_Absent ?? 0;

            $AttendanceCount = $TPD + $TOD;

            $col = 'A';

            $sheet->setCellValue($col++ . $rowNumber, $i++);
            $sheet->setCellValue($col++ . $rowNumber, $row->Faculty_ID);
            $sheet->setCellValue($col++ . $rowNumber, $row->Faculty_Name);
            $sheet->setCellValue($col++ . $rowNumber, $row->Department);
            $sheet->setCellValue($col++ . $rowNumber, $row->CatName);

            $sheet->setCellValue($col++ . $rowNumber, $TLD);
            $sheet->setCellValue($col++ . $rowNumber, $TAD);
            $sheet->setCellValue($col++ . $rowNumber, $TPD);
            $sheet->setCellValue($col++ . $rowNumber, $TOD);
            $sheet->setCellValue($col++ . $rowNumber, $AttendanceCount);

            for ($d = 1; $d <= 31; $d++) {

                $key = 'D' . $d;
                $val = $row->$key ?? '';

                $sheet->setCellValue($col++ . $rowNumber, $val);
            }

            $sheet->getStyle('A' . $rowNumber . ':AO' . $rowNumber)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $rowNumber++;
        }

        /* ================= AUTO SIZE ================= */

        foreach (range('A', 'AO') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(5, 5);
        $sheet->getPageSetup()->setPrintArea("A1:AO{$rowNumber}");

        /* ================= DOWNLOAD ================= */
		
		if (ob_get_length()) {
    ob_end_clean();
}

        $fileName = "Faculty Monthly Attendance {$Month} {$Year}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

}



