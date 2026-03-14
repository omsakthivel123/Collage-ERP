<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Reports extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper(['url', 'form', 'file']);
        $this->load->library(['session', 'form_validation']);
        $this->load->database();
        $this->load->model(['IT_Model', 'Route_Model', 'Reports_Model', 'Master_Model', 'Approve_Model']);

        $this->data['Campus_Details'] = $this->IT_Model->Campus_Details();
    }

    public function Days_Fees()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Day Fees Report Page';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Days_Fees_Report', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }

    public function Fees_Date_Wies()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || empty($Session['IsOnLogin'])) {
            echo json_encode(['status' => false, 'data' => []]);
            return;
        }

        $Fees_Type = $this->input->post('Fees_Type', true);
        $From_Date = $this->input->post('From_Date', true);
        $To_Date = $this->input->post('To_Date', true);

        if (!$Fees_Type || !$From_Date || !$To_Date) {
            echo json_encode(['status' => false, 'data' => []]);
            return;
        }

        $list = $this->Reports_Model->Days_Wies_Fess_List(
            $Session['Ccode'],
            $Session['Lcode'],
            $From_Date,
            $To_Date,
            $Fees_Type
        );

        echo json_encode(['status' => true, 'data' => $list]);
    }


    // public function Fees_Date_Wies_Excel()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //     }

    //     $Fees_Type = $this->input->get('Fees_Type');
    //     $From_Date = $this->input->get('From_Date');
    //     $To_Date   = $this->input->get('To_Date');

    //     $data = $this->Reports_Model->Days_Wies_Fess_List_Excel(
    //         $Session['Ccode'],
    //         $Session['Lcode'],
    //         $From_Date,
    //         $To_Date,
    //         $Fees_Type
    //     );

    //     /* ================= EXCEL HEADERS ================= */
    //     $fileName = "Payment_Report_{$From_Date}_to_{$To_Date}.xls";
    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     echo "<table width='100%' cellspacing='0' cellpadding='4'>";

    //     /* ================= MAIN HEADING ================= */
    //     echo "
    //     <tr>
    //         <td colspan='12' style='text-align:center;font-size:20px;font-weight:bold;border:none;'>
    //             Annai Velankanni's College of Arts & Science
    //         </td>
    //     </tr>";

    //     /* ================= SUB HEADING ================= */
    //     echo "
    //     <tr>
    //         <td colspan='12' style='text-align:center;font-size:14px;font-weight:bold;border:none;'>
    //             Payment Report
    //         </td>
    //     </tr>";

    //     /* ================= META INFO (FIXED ALIGNMENT) ================= */
    //     echo "
    //     <tr>
    //         <td colspan='6' style='border:none;text-align:left;'>
    //             <strong>Fees Type:</strong> {$Fees_Type}
    //         </td>
    //         <td colspan='6' style='border:none;text-align:right;white-space:nowrap;'>
    //             <strong>Generated On:</strong> " . date('d-m-Y h:i A') . "
    //         </td>
    //     </tr>";

    //     echo "
    //     <tr>
    //         <td colspan='12' style='border:none;'>
    //             <strong>Date Range:</strong> " . date('d-m-Y', strtotime($From_Date)) . " to " . date('d-m-Y', strtotime($To_Date)) . "
    //         </td>
    //     </tr>";

    //     echo "<tr><td colspan='12' style='border:none;'>&nbsp;</td></tr>";

    //     /* ================= TABLE HEADER ================= */
    //     echo "
    //     <tr style='font-weight:bold;background:#f2f2f2;'>
    //         <th style='border:1px solid #000;'>S.No</th>
    //         <th style='border:1px solid #000;'>Roll No</th>
    //         <th style='border:1px solid #000;'>Student Name</th>
    //         <th style='border:1px solid #000;'>Student ID</th>
    //         <th style='border:1px solid #000;'>Batch</th>
    //         <th style='border:1px solid #000;'>Course</th>
    //         <th style='border:1px solid #000;'>Semester</th>
    //         <th style='border:1px solid #000;'>Payment Mode</th>
    //         <th style='border:1px solid #000;'>Transaction No</th>
    //         <th style='border:1px solid #000;'>Payment Date</th>
    //         <th style='border:1px solid #000;'>Paid Amount</th>
    //         <th style='border:1px solid #000;'>Pending Amount</th>
    //     </tr>";

    //     /* ================= TABLE DATA ================= */
    //     $i = 1;
    //     foreach ($data as $row) {
    //         echo "
    //         <tr>
    //             <td style='border:1px solid #000;'>{$i}</td>
    //             <td style='border:1px solid #000;'>{$row->Roll_No}</td>
    //             <td style='border:1px solid #000;'>{$row->Student_Name}</td>
    //             <td style='border:1px solid #000;'>{$row->Student_ID}</td>
    //             <td style='border:1px solid #000;'>{$row->Batch}</td>
    //             <td style='border:1px solid #000;'>{$row->Course}</td>
    //             <td style='border:1px solid #000;'>{$row->Semester}</td>
    //             <td style='border:1px solid #000;'>{$row->Payment_Mode}</td>
    //             <td style='border:1px solid #000;'>{$row->Transaction_No}</td>
    //             <td style='border:1px solid #000;'>{$row->Payment_Date}</td>
    //             <td style='border:1px solid #000;text-align:right;'>{$row->Paid_Amount}</td>
    //             <td style='border:1px solid #000;text-align:right;'>{$row->Pending_Amount}</td>
    //         </tr>";
    //         $i++;
    //     }

    //     echo "</table>";
    //     exit;
    // }



    public function Fees_Date_Wies_Excel()
    {
        $Session = $this->session->userdata('sess_array');
        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
        }

        $Fees_Type = $this->input->get('Fees_Type');
        $From_Date = $this->input->get('From_Date');
        $To_Date = $this->input->get('To_Date');

        $data = $this->Reports_Model->Days_Wies_Fess_List_Excel(
            $Session['Ccode'],
            $Session['Lcode'],
            $From_Date,
            $To_Date,
            $Fees_Type
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= A4 PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(false);

        /* ================= TITLE ================= */
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $sheet->mergeCells('A1:L1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:L2');
        $sheet->setCellValue('A2', "Daily Payment Report (Date-Wise)");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A3', "Fees Type : " . $Fees_Type);
        $sheet->setCellValue('H3', "Generated On : " . date('d-m-Y h:i A'));

        $sheet->mergeCells('A4:L4');
        $sheet->setCellValue('A4', "Date Range : " . date('d-m-Y', strtotime($From_Date)) . " to " . date('d-m-Y', strtotime($To_Date)));


        $rowNumber = 6;

        $headers = [
            'S.No',
            'Roll No',
            'Student Name',
            'Student ID',
            'Batch',
            'Course',
            'Semester',
            'Payment Mode',
            'Transaction No',
            'Payment Date',
            'Paid Amount',
            'Pending Amount'
        ];

        $col = 'A';
        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, $header);

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $col++;
        }

        /* ================= DATA ================= */

        $rowNumber++;
        $dataStartRow = $rowNumber;

        $i = 1;

        $OnlineTotal = 0;
        $OfflineTotal = 0;
        $GrandTotal = 0;

        foreach ($data as $row) {

            $sheet->setCellValue('A' . $rowNumber, $i++);
            $sheet->setCellValue('B' . $rowNumber, $row->Roll_No);
            $sheet->setCellValue('C' . $rowNumber, $row->Student_Name);
            $sheet->setCellValue('D' . $rowNumber, $row->Student_ID);
            $sheet->setCellValue('E' . $rowNumber, $row->Batch);
            $sheet->setCellValue('F' . $rowNumber, $row->Course);
            $sheet->setCellValue('G' . $rowNumber, $row->Semester);
            $sheet->setCellValue('H' . $rowNumber, $row->Payment_Mode);
            $sheet->setCellValue('I' . $rowNumber, $row->Transaction_No);
            $sheet->setCellValue('J' . $rowNumber, $row->Payment_Date);
            $sheet->setCellValue('K' . $rowNumber, $row->Paid_Amount);
            $sheet->setCellValue('L' . $rowNumber, $row->Pending_Amount);

            $mode = strtolower(trim($row->Payment_Mode));

            if (in_array($mode, ['online', 'upi', 'bank'])) {
                $OnlineTotal += $row->Paid_Amount;
            } elseif ($mode == 'cash') {
                $OfflineTotal += $row->Paid_Amount;
            }

            $GrandTotal += $row->Paid_Amount;

            $sheet->getStyle('A' . $rowNumber . ':L' . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $rowNumber++;
        }

        $dataEndRow = $rowNumber - 1;

        /* ================= EMPTY ROW ================= */

        $rowNumber++;

        /* ================= TOTALS ================= */

        $sheet->setCellValue('J' . $rowNumber, "Online Total");
        $sheet->setCellValue('K' . $rowNumber, $OnlineTotal);

        $rowNumber++;

        $sheet->setCellValue('J' . $rowNumber, "Offline Total");
        $sheet->setCellValue('K' . $rowNumber, $OfflineTotal);

        $rowNumber++;

        $sheet->setCellValue('J' . $rowNumber, "Grand Total");
        $sheet->setCellValue('K' . $rowNumber, $GrandTotal);

        $sheet->getStyle("J" . ($rowNumber - 2) . ":K" . $rowNumber)
            ->getFont()->setBold(true);

        $sheet->getStyle("J" . ($rowNumber - 2) . ":K" . $rowNumber)
            ->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        /* ================= FORMAT ================= */

        $sheet->getStyle("K{$dataStartRow}:K{$rowNumber}")
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        foreach (range('A', 'L') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(6, 6);
        $sheet->getPageSetup()->setPrintArea("A1:L{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Payment Report (Date-Wise) {$From_Date}_to_{$To_Date} As on {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
    public function Get_Student_Pending_Fees()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {


            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Department = $this->input->post('Department');
            $Course_Code = $this->input->post('Course');
            $Batch = $this->input->post('Batch');
            $Course_Type = $this->input->post('Course_Type');
            $Section = $this->input->post('Section');

            $data = $this->Reports_Model->Get_Student_Pending_Fees($CompanyCode, $LocationCode, $Department, $Course_Code, $Batch, $Course_Type, $Section);

            echo json_encode($data);
        } else {

            redirect(base_url());
        }
    }

    // public function Student_Pending_Fees_Excel()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];

    //     $Department  = $this->input->get('Department');
    //     $Course      = $this->input->get('Course');
    //     $Batch       = $this->input->get('Batch');
    //     $Course_Type = $this->input->get('Course_Type');
    //     $Section     = $this->input->get('Section');

    //     $data = $this->Reports_Model->Get_Student_Pending_Fees_Excel($CompanyCode, $LocationCode, $Department, $Course, $Batch, $Course_Type, $Section);

    //     /* ===== EXCEL HEADERS ===== */
    //     $fileName = "Pending_Fees_Report_" . date('d-m-Y') . ".xls";
    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     echo "<table width='100%' cellspacing='0' cellpadding='4'>";

    //     /* ===== TITLE ===== */
    //     echo "
    // <tr>
    //     <td colspan='9' style='text-align:center;font-size:18px;font-weight:bold;border:none;'>
    //         Annai Velankanni's College of Arts & Science
    //     </td>
    // </tr>
    // <tr>
    //     <td colspan='9' style='text-align:center;font-size:14px;font-weight:bold;border:none;'>
    //         Student Pending Fees Report
    //     </td>
    // </tr>
    // <tr>
    //     <td colspan='4' style='border:none;text-align:left;'>
    //         <strong>Department:</strong> {$Department}
    //     </td>
    //     <td colspan='5' style='border:none;text-align:right;white-space:nowrap;'>
    //         <strong>Generated On:</strong> " . date('d-m-Y h:i A') . "
    //     </td>
    // </tr>
    // <tr><td colspan='9' style='border:none;'>&nbsp;</td></tr>";

    //     /* ===== TABLE HEADER ===== */
    //     echo "
    //     <tr style='font-weight:bold;background:#f2f2f2;'>
    //     <th style='border:1px solid #000;'>S.No</th>
    //     <th style='border:1px solid #000;'>Roll No</th>
    //     <th style='border:1px solid #000;'>Student Name</th>
    //     <th style='border:1px solid #000;'>Deoartment</th>
    //     <th style='border:1px solid #000;'>Course</th>
    //     <th style='border:1px solid #000;'>Batch</th>
    //     <th style='border:1px solid #000;'>Semester</th>
    //     <th style='border:1px solid #000;'>Section</th>
    //     <th style='border:1px solid #000;'>Father Mobile</th>
    //     <th style='border:1px solid #000;'>Mother Mobile</th>
    //     <th style='border:1px solid #000;'>Student Mobile</th>
    //     <th style='border:1px solid #000;'>Balance</th>
    // </tr>";

    //     /* ===== TABLE DATA ===== */
    //     $i = 1;
    //     foreach ($data as $row) {
    //         echo "
    //     <tr>
    //         <td style='border:1px solid #000;'>{$i}</td>
    //         <td style='border:1px solid #000;'>{$row->Roll_No}</td>
    //         <td style='border:1px solid #000;'>{$row->Student_Name}</td>
    //         <td style='border:1px solid #000;'>{$row->Department}</td>
    //         <td style='border:1px solid #000;'>{$row->Course}</td>
    //         <td style='border:1px solid #000;'>{$row->Semester}</td>
    //         <td style='border:1px solid #000;'>{$row->Batch}</td>
    //         <td style='border:1px solid #000;'>{$row->Section}</td>
    //         <td style='border:1px solid #000;'>{$row->Father_Mobile}</td>
    //         <td style='border:1px solid #000;'>{$row->Mother_Mobile}</td>
    //         <td style='border:1px solid #000;'>{$row->Student_Mobile}</td>
    //         <td style='border:1px solid #000;text-align:right;'>{$row->Pending_Amount}</td>
    //     </tr>";
    //         $i++;
    //     }

    //     echo "</table>";
    //     exit;
    // }



    public function Student_Pending_Fees_Excel()
    {
        $Session = $this->session->userdata('sess_array');
        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->get('Department');
        $Course = $this->input->get('Course');
        $Batch = $this->input->get('Batch');
        $Course_Type = $this->input->get('Course_Type');
        $Section = $this->input->get('Section');

        $data = $this->Reports_Model->Get_Student_Pending_Fees_Excel(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course,
            $Batch,
            $Course_Type,
            $Section
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $sheet->mergeCells('A1:L1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:L2');
        $sheet->setCellValue('A2', "Student Pending Fees Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A3', "Department : " . $Department);
        $sheet->setCellValue('H3', "Generated On : " . date('d-m-Y h:i A'));

        $sheet->mergeCells('A4:L4');
        $sheet->setCellValue('A4', "Batch : " . $Batch . " | Course : " . $Course . " | Section : " . $Section);


        $rowNumber = 6;

        $headers = [
            'S.No',
            'Roll No',
            'Student Name',
            'Department',
            'Course',
            'Batch',
            'Semester',
            'Section',
            'Father Mobile',
            'Mother Mobile',
            'Student Mobile',
            'Pending Amount'
        ];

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

        /* DATA */
        $rowNumber++;
        $i = 1;

        foreach ($data as $row) {

            $sheet->setCellValue('A' . $rowNumber, $i++);
            $sheet->setCellValue('B' . $rowNumber, $row->Roll_No);
            $sheet->setCellValue('C' . $rowNumber, $row->Student_Name);
            $sheet->setCellValue('D' . $rowNumber, $row->Department);
            $sheet->setCellValue('E' . $rowNumber, $row->Course);
            $sheet->setCellValue('F' . $rowNumber, $row->Batch);
            $sheet->setCellValue('G' . $rowNumber, $row->Semester);
            $sheet->setCellValue('H' . $rowNumber, $row->Section);
            $sheet->setCellValue('I' . $rowNumber, $row->Father_Mobile);
            $sheet->setCellValue('J' . $rowNumber, $row->Mother_Mobile);
            $sheet->setCellValue('K' . $rowNumber, $row->Student_Mobile);
            $sheet->setCellValue('L' . $rowNumber, $row->Pending_Amount);

            $sheet->getStyle('A' . $rowNumber . ':L' . $rowNumber)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $rowNumber++;
        }

        /* AUTO SIZE */
        foreach (range('A', 'L') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* FILE NAME */
        $fileName = "Student_Pending_Fees_Report_" . date('d-m-Y') . ".xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }


    public function BatchWise()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Day Fees Report Page';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/BatchWise_Fees_Report', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }

    public function Fees_Batch_Wise()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || empty($Session['IsOnLogin'])) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $From_Date = $this->input->post('From_Date'); // YYYY-MM-DD
        $To_Date = $this->input->post('To_Date');   // YYYY-MM-DD

        // ✅ CORRECT FUNCTION CALL (7 PARAMS ONLY)
        $list = $this->Reports_Model->Get_Student_Fees_Batch_Wise(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $From_Date,
            $To_Date
        );

        // echo '<pre>';
        // print_r($data);
        // exit;
        echo json_encode(['status' => true, 'data' => $list]);
    }


    // public function Fees_Batch_Wise_Excel()


    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //         return;
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];

    //     $Department = $this->input->get('Department');
    //     $Course_Type = $this->input->get('Course_Type');
    //     $Batch = $this->input->get('Batch');
    //     $From_Date = $this->input->get('From_Date');
    //     $To_Date = $this->input->get('To_Date');

    //     $data = $this->Reports_Model->Get_Student_Fees_Batch_Wise(
    //         $CompanyCode,
    //         $LocationCode,
    //         $Department,
    //         $Course_Type,
    //         $Batch,
    //         $From_Date,
    //         $To_Date
    //     );

    //     /* ================= EXCEL HEADERS ================= */
    //     $fileName = "Batch_Wise_Fees_Report_{$From_Date}_to_{$To_Date}.xls";
    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     echo "<table border='1' width='100%' cellpadding='5'>";

    //     /* ================= TITLE ================= */
    //     echo "
    // <tr>
    //     <td colspan='12' style='text-align:center;font-size:18px;font-weight:bold;'>
    //         Annai Velankanni's College of Arts & Science
    //     </td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='12' style='text-align:center;font-size:14px;font-weight:bold;'>
    //         Batch Wise Fees Report
    //     </td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='6'><strong>Department:</strong> {$Department}</td>
    //     <td colspan='6'><strong>Batch:</strong> {$Batch}</td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='12'>
    //         <strong>Date Range:</strong> " .
    //         date('d-m-Y', strtotime($From_Date)) . " to " .
    //         date('d-m-Y', strtotime($To_Date)) . "
    //     </td>
    // </tr>";

    //     echo "<tr><td colspan='12'></td></tr>";

    //     /* ================= TABLE HEADER ================= */
    //     echo "
    // <tr style='background:#f2f2f2;font-weight:bold;'>
    //     <th>S.No</th>
    // 	<th>Roll No</th>
    //     <th>Student ID</th>
    //     <th>Student Name</th>
    //     <th>Department</th>
    //     <th>Course</th>
    //     <th>Semester</th>
    //     <th>Batch</th>
    //     <th>Payment Mode</th>
    //     <th>Payment Date</th>
    //     <th>Paid Amount</th>
    // </tr>";

    //     /* ================= TABLE DATA ================= */
    //     $i = 1;
    //     foreach ($data as $row) {
    //         echo "
    //     <tr>
    //         <td>{$i}</td>
    // 		<td>{$row->Roll_No}</td>
    //         <td>{$row->Student_ID}</td>
    //         <td>{$row->Student_Name}</td>
    //         <td>{$row->Department}</td>
    //         <td>{$row->Course}</td>
    //         <td>{$row->Semester}</td>
    //         <td>{$row->Batch}</td>
    //         <td>{$row->Payment_Mode}</td>
    //         <td>{$row->Payment_Date}</td>
    //         <td style='text-align:right;'>{$row->Paid_Amount}</td>
    //     </tr>";
    //         $i++;
    //     }

    //     echo "</table>";
    //     exit;
    // }



    public function Fees_Batch_Wise_Excel()
    {
        $Session = $this->session->userdata('sess_array');
        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->get('Department');
        $Course_Type = $this->input->get('Course_Type');
        $Batch = $this->input->get('Batch');
        $From_Date = $this->input->get('From_Date');
        $To_Date = $this->input->get('To_Date');

        $data = $this->Reports_Model->Get_Student_Fees_Batch_Wise(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $From_Date,
            $To_Date
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= A4 PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getPageSetup()->setFitToWidth(1);

        /* ================= TITLE ================= */
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $sheet->mergeCells('A1:K1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue('A2', "Batch Wise Fees Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A3', "Department : " . $Department);
        $sheet->setCellValue('F3', "Batch : " . $Batch);
        $sheet->setCellValue('J3', "Generated On : " . date('d-m-Y h:i A'));

        $sheet->mergeCells('A4:K4');
        $sheet->setCellValue(
            'A4',
            "Date Range : " . date('d-m-Y', strtotime($From_Date)) . " to " . date('d-m-Y', strtotime($To_Date))
        );

        /* ================= HEADER ================= */

        $rowNumber = 6;

        $headers = [
            'S.No',
            'Roll No',
            'Student ID',
            'Student Name',
            'Department',
            'Course',
            'Semester',
            'Batch',
            'Payment Mode',
            'Payment Date',
            'Paid Amount'
        ];

        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, $header);

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $sheet->getStyle($col . $rowNumber)
                ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $col++;
        }

        /* ================= DATA ================= */

        $rowNumber++;
        $dataStartRow = $rowNumber;

        $i = 1;
        $TotalAmount = 0;

        foreach ($data as $row) {

            $sheet->setCellValue('A' . $rowNumber, $i++);
            $sheet->setCellValue('B' . $rowNumber, $row->Roll_No);
            $sheet->setCellValue('C' . $rowNumber, $row->Student_ID);
            $sheet->setCellValue('D' . $rowNumber, $row->Student_Name);
            $sheet->setCellValue('E' . $rowNumber, $row->Department);
            $sheet->setCellValue('F' . $rowNumber, $row->Course);
            $sheet->setCellValue('G' . $rowNumber, $row->Semester);
            $sheet->setCellValue('H' . $rowNumber, $row->Batch);
            $sheet->setCellValue('I' . $rowNumber, $row->Payment_Mode);
            $sheet->setCellValue('J' . $rowNumber, $row->Payment_Date);
            $sheet->setCellValue('K' . $rowNumber, $row->Paid_Amount);

            $TotalAmount += $row->Paid_Amount;

            $sheet->getStyle('A' . $rowNumber . ':K' . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $rowNumber++;
        }

        $dataEndRow = $rowNumber - 1;

        /* ================= EMPTY ROW ================= */

        $rowNumber++;

        /* ================= TOTAL ================= */

        $sheet->setCellValue('J' . $rowNumber, "Total Amount");
        $sheet->setCellValue('K' . $rowNumber, $TotalAmount);

        $sheet->getStyle("J{$rowNumber}:K{$rowNumber}")
            ->getFont()->setBold(true);

        $sheet->getStyle("J{$rowNumber}:K{$rowNumber}")
            ->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        /* ================= FORMAT ================= */

        $sheet->getStyle("K{$dataStartRow}:K{$rowNumber}")
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        foreach (range('A', 'K') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(6, 6);
        $sheet->getPageSetup()->setPrintArea("A1:K{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Batch Wise Fees Report Batch {$Batch} {$From_Date}_to_{$To_Date} As on {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }


    public function Fees_Balance()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Day Fees Report Page';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Balance_Fees_Report', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }

    public function Get_Fees_Balance()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || empty($Session['IsOnLogin'])) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course = $this->input->post('Course');
        $Semester = $this->input->post('Semester');
        $Section = $this->input->post('Section');


        // ✅ CORRECT FUNCTION CALL (7 PARAMS ONLY)
        $list = $this->Reports_Model->Get_Fees_Balance($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Semester, $Section);

        // echo '<pre>';
        // print_r($list);
        // exit;
        echo json_encode(['status' => true, 'data' => $list]);
    }

    // public function Fees_Balance_Excel()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //         return;
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];

    //     $Department = $this->input->get('Department');
    //     $Course_Type = $this->input->get('Course_Type');
    //     $Batch = $this->input->get('Batch');
    //     $Course = $this->input->get('Course');
    //     $Semester = $this->input->get('Semester');
    //     $Section = $this->input->get('Section');

    //     $data = $this->Reports_Model->Get_Fees_Balance(
    //         $CompanyCode,
    //         $LocationCode,
    //         $Department,
    //         $Course_Type,
    //         $Batch,
    //         $Course,
    //         $Semester,
    //         $Section
    //     );

    //     /* ================= EXCEL HEADERS ================= */
    //     $fileName = "Fees Balance Report Batch {$Batch} Class {$Course}_Section_{$Section}_Semester_{$Semester}.xls";
    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     echo "<table border='1' width='100%' cellpadding='5'>";

    //     /* ================= TITLE ================= */
    //     echo "
    // <tr>
    //     <td colspan='11' style='text-align:center;font-size:18px;font-weight:bold;'>
    //         Annai Velankanni's College of Arts & Science
    //     </td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='11' style='text-align:center;font-size:14px;font-weight:bold;'>
    //         Student Balance Fees Report
    //     </td>
    // </tr>";

    //     /* ================= META INFO ================= */
    //     echo "
    // <tr>
    //     <td colspan='6'><strong>Department:</strong> {$Department}</td>
    //     <td colspan='5'><strong>Batch:</strong> {$Batch}</td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='6'><strong>Course:</strong> {$Course}</td>
    //     <td colspan='5'><strong>Semester:</strong> {$Semester}</td>
    // </tr>";

    //     echo "<tr><td colspan='11'></td></tr>";

    //     /* ================= TABLE HEADER ================= */
    //     echo "
    // <tr style='background:#f2f2f2;font-weight:bold;'>
    //     <th>S.No</th>
    //     <th>Roll No</th>
    //     <th>Student ID</th>
    //     <th>Student Name</th>
    //     <th>Department</th>
    //     <th>Course</th>
    //     <th>Semester</th>
    //     <th>Fees Amount</th>
    //     <th>Concession Amount</th>
    //     <th>Paid Amount</th>
    //     <th>Pending Amount</th>
    // </tr>";

    //     /* ================= TABLE DATA ================= */
    //     $i = 1;
    //     foreach ($data as $row) {
    //         echo "
    //     <tr>
    //         <td>{$i}</td>
    //         <td>{$row->Roll_No}</td>
    //         <td>{$row->Student_ID}</td>
    //         <td>{$row->Student_Name}</td>
    //         <td>{$row->Department}</td>
    //         <td>{$row->Course}</td>
    //         <td>{$row->Semester}</td>
    //         <td style='text-align:right;'>{$row->Fees}</td>
    //         <td style='text-align:right;'>{$row->Concession_Amount}</td>
    //         <td style='text-align:right;'>{$row->Paid_Amount}</td>
    //         <td style='text-align:right;'>{$row->Pending_Amount}</td>
    //     </tr>";
    //         $i++;
    //     }

    //     echo "</table>";
    //     exit;
    // }



    public function Fees_Balance_Excel()
    {
        $Session = $this->session->userdata('sess_array');
        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->get('Department');
        $Course_Type = $this->input->get('Course_Type');
        $Batch = $this->input->get('Batch');
        $Course = $this->input->get('Course');
        $Semester = $this->input->get('Semester');
        $Section = $this->input->get('Section');

        $data = $this->Reports_Model->Get_Fees_Balance(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Semester,
            $Section
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= A4 PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getPageSetup()->setFitToWidth(1);
        $sheet->getPageSetup()->setFitToHeight(false);

        $sheet->getPageMargins()->setTop(0.5);
        $sheet->getPageMargins()->setBottom(0.5);
        $sheet->getPageMargins()->setLeft(0.5);
        $sheet->getPageMargins()->setRight(0.5);

        $sheet->getPageSetup()->setHorizontalCentered(true);

        /* ================= REPORT TITLE ================= */
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $sheet->mergeCells('A1:K1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue('A2', "Student Balance Fees Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* ================= FILTER DETAILS ================= */

        $sheet->setCellValue('A3', "Department : " . $Department);
        $sheet->setCellValue('E3', "Batch : " . $Batch);
        $sheet->setCellValue('H3', "Generated On : " . date('d-m-Y h:i A'));

        $sheet->setCellValue('A4', "Course : " . $Course);
        $sheet->setCellValue('E4', "Semester : " . $Semester);
        $sheet->setCellValue('H4', "Section : " . $Section);

        /* ================= TABLE HEADER ================= */

        $rowNumber = 6;

        $headers = [
            'S.No',
            'Roll No',
            'Student ID',
            'Student Name',
            'Department',
            'Course',
            'Semester',
            'Fees Amount',
            'Concession Amount',
            'Paid Amount',
            'Pending Amount'
        ];

        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, $header);

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $sheet->getStyle($col . $rowNumber)
                ->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $col++;
        }

        /* ================= DATA ================= */

        $rowNumber++;
        $i = 1;
        $dataStartRow = $rowNumber;

        foreach ($data as $row) {

            $sheet->setCellValue('A' . $rowNumber, $i++);
            $sheet->setCellValue('B' . $rowNumber, $row->Roll_No);
            $sheet->setCellValue('C' . $rowNumber, $row->Student_ID);
            $sheet->setCellValue('D' . $rowNumber, $row->Student_Name);
            $sheet->setCellValue('E' . $rowNumber, $row->Department);
            $sheet->setCellValue('F' . $rowNumber, $row->Course);
            $sheet->setCellValue('G' . $rowNumber, $row->Semester);
            $sheet->setCellValue('H' . $rowNumber, $row->Fees);
            $sheet->setCellValue('I' . $rowNumber, $row->Concession_Amount);
            $sheet->setCellValue('J' . $rowNumber, $row->Paid_Amount);
            $sheet->setCellValue('K' . $rowNumber, $row->Pending_Amount);

            $sheet->getStyle('A' . $rowNumber . ':K' . $rowNumber)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $rowNumber++;
        }

        /* ================= GRAND TOTAL ================= */

        $dataEndRow = $rowNumber - 1;

        /* leave two empty rows */
        $rowNumber += 1;

        $sheet->setCellValue('G' . $rowNumber, 'Grand Total');

        $sheet->setCellValue('H' . $rowNumber, "=SUM(H7:H{$dataEndRow})");
        $sheet->setCellValue('I' . $rowNumber, "=SUM(I7:I{$dataEndRow})");
        $sheet->setCellValue('J' . $rowNumber, "=SUM(J7:J{$dataEndRow})");
        $sheet->setCellValue('K' . $rowNumber, "=SUM(K7:K{$dataEndRow})");

        /* style grand total */
        $sheet->getStyle("G{$rowNumber}:K{$rowNumber}")
            ->getFont()
            ->setBold(true);

        $sheet->getStyle("G{$rowNumber}:K{$rowNumber}")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        /* currency format */
        $sheet->getStyle("H7:K{$rowNumber}")
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');
        /* ================= AUTO COLUMN WIDTH ================= */

        foreach (range('A', 'K') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT SETTINGS ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(6, 6);
        $sheet->getPageSetup()->setPrintArea("A1:K{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Fees Balance Report Batch {$Batch} Class {$Course} Section {$Section} {$Semester} As on {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }


    public function Fees_Type_Balance()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Day Fees Report Page';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/FeesType_Balance_Report', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }

    public function Get_FeesType_Balance()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || empty($Session['IsOnLogin'])) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course = $this->input->post('Course');
        $Semester = $this->input->post('Semester');
        $Section = $this->input->post('Section');
        $Fees_Type = $this->input->post('Fees_Type');


        // ✅ CORRECT FUNCTION CALL (7 PARAMS ONLY)
        $list = $this->Reports_Model->Get_FeesType_Balance($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Semester, $Section, $Fees_Type);

        // echo '<pre>';
        // print_r($list);
        // exit;
        echo json_encode(['status' => true, 'data' => $list]);
    }


    // public function Fees_Type_Balance_Excel()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //         return;
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];

    //     $Department = $this->input->get('Department');
    //     $Course_Type = $this->input->get('Course_Type');
    //     $Batch = $this->input->get('Batch');
    //     $Course = $this->input->get('Course');
    //     $Semester = $this->input->get('Semester');
    //     $Section = $this->input->get('Section');
    //     $Fees_Type = $this->input->get('Fees_Type');

    //     $data = $this->Reports_Model->Get_FeesType_Balance(
    //         $CompanyCode,
    //         $LocationCode,
    //         $Department,
    //         $Course_Type,
    //         $Batch,
    //         $Course,
    //         $Semester,
    //         $Section,
    //         $Fees_Type
    //     );

    //     /* ================= EXCEL HEADERS ================= */
    //     $fileName = "FeesType_Balance_Report_{$Batch}.xls";
    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     echo "<table width='100%' cellspacing='0' cellpadding='4'>";

    //     /* ================= MAIN HEADING ================= */
    //     echo "
    // <tr>
    //     <td colspan='13' style='text-align:center;font-size:20px;font-weight:bold;border:none;'>
    //         Annai Velankanni's College of Arts & Science
    //     </td>
    // </tr>";

    //     /* ================= SUB HEADING ================= */
    //     echo "
    // <tr>
    //     <td colspan='13' style='text-align:center;font-size:14px;font-weight:bold;border:none;'>
    //         Fees Type Wise Balance Fees Report
    //     </td>
    // </tr>";

    //     /* ================= META INFO ================= */
    //     echo "
    // <tr>
    //     <td colspan='7' style='border:none;text-align:left;'>
    //         <strong>Department:</strong> {$Department}
    //     </td>
    //     <td colspan='6' style='border:none;text-align:right;white-space:nowrap;'>
    //         <strong>Fees Type:</strong> {$Fees_Type}
    //     </td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='7' style='border:none;text-align:left;'>
    //         <strong>Course:</strong> {$Course}
    //     </td>
    //     <td colspan='6' style='border:none;text-align:right;white-space:nowrap;'>
    //         <strong>Batch:</strong> {$Batch}
    //     </td>
    // </tr>";

    //     echo "<tr><td colspan='13' style='border:none;'>&nbsp;</td></tr>";

    //     /* ================= TABLE HEADER ================= */
    //     echo "
    // <tr style='font-weight:bold;background:#f2f2f2;'>
    //     <th style='border:1px solid #000;'>S.No</th>
    //     <th style='border:1px solid #000;'>Roll No</th>
    //     <th style='border:1px solid #000;'>Student Name</th>
    //     <th style='border:1px solid #000;'>Student ID</th>
    //     <th style='border:1px solid #000;'>Department</th>
    //     <th style='border:1px solid #000;'>Course</th>
    //     <th style='border:1px solid #000;'>Semester</th>
    //     <th style='border:1px solid #000;'>Section</th>
    //     <th style='border:1px solid #000;'>Fees Type</th>
    //     <th style='border:1px solid #000;'>Fees Amount</th>
    //     <th style='border:1px solid #000;'>Concession Amount</th>
    //     <th style='border:1px solid #000;'>Paid Amount</th>
    //     <th style='border:1px solid #000;'>Pending Amount</th>
    // </tr>";

    //     /* ================= TABLE DATA ================= */
    //     $i = 1;
    //     foreach ($data as $row) {
    //         echo "
    //     <tr>
    //         <td style='border:1px solid #000;'>{$i}</td>
    //         <td style='border:1px solid #000;'>{$row->Roll_No}</td>
    //         <td style='border:1px solid #000;'>{$row->Student_Name}</td>
    //         <td style='border:1px solid #000;'>{$row->Student_ID}</td>
    //         <td style='border:1px solid #000;'>{$row->Department}</td>
    //         <td style='border:1px solid #000;'>{$row->Course}</td>
    //         <td style='border:1px solid #000;'>{$row->Semester}</td>
    //         <td style='border:1px solid #000;'>{$row->Section}</td>
    //         <td style='border:1px solid #000;'>{$row->Fees_Type}</td>
    //         <td style='border:1px solid #000;text-align:right;'>{$row->Fees}</td>
    //         <td style='border:1px solid #000;text-align:right;'>{$row->Concession_Amount}</td>
    //         <td style='border:1px solid #000;text-align:right;'>{$row->Paid_Amount}</td>
    //         <td style='border:1px solid #000;text-align:right;'>{$row->Pending_Amount}</td>
    //     </tr>";
    //         $i++;
    //     }

    //     echo "</table>";
    //     exit;
    // }


    public function Fees_Type_Balance_Excel()
    {
        $Session = $this->session->userdata('sess_array');
        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->get('Department');
        $Course_Type = $this->input->get('Course_Type');
        $Batch = $this->input->get('Batch');
        $Course = $this->input->get('Course');
        $Semester = $this->input->get('Semester');
        $Section = $this->input->get('Section');
        $Fees_Type = $this->input->get('Fees_Type');

        $data = $this->Reports_Model->Get_FeesType_Balance(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Semester,
            $Section,
            $Fees_Type
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* PAGE SETUP */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getPageSetup()->setFitToWidth(1);

        /* TITLE */
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $sheet->mergeCells('A1:M1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:M2');
        $sheet->setCellValue('A2', "Fees Type Wise Balance Fees Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* FILTER DETAILS */

        $sheet->setCellValue('A3', "Department : " . $Department);
        $sheet->setCellValue('E3', "Course : " . $Course);
        $sheet->setCellValue('I3', "Fees Type : " . $Fees_Type);

        $sheet->setCellValue('A4', "Batch : " . $Batch);
        $sheet->setCellValue('E4', "Semester : " . $Semester);
        $sheet->setCellValue('I4', "Section : " . $Section);

        // $sheet->setCellValue('L3', "Generated On : " . date('d-m-Y h:i A'));

        /* TABLE HEADER */

        $rowNumber = 6;

        $headers = [
            'S.No',
            'Roll No',
            'Student Name',
            'Student ID',
            'Department',
            'Course',
            'Semester',
            'Section',
            'Fees Type',
            'Fees Amount',
            'Concession Amount',
            'Paid Amount',
            'Pending Amount'
        ];

        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, $header);

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $sheet->getStyle($col . $rowNumber)
                ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $col++;
        }

        /* DATA */

        $rowNumber++;
        $dataStartRow = $rowNumber;

        $i = 1;

        $totalFees = 0;
        $totalConcession = 0;
        $totalPaid = 0;
        $totalPending = 0;

        foreach ($data as $row) {

            $fees = (float) str_replace(',', '', $row->Fees ?? 0);
            $concession = (float) str_replace(',', '', $row->Concession_Amount ?? 0);
            $paid = (float) str_replace(',', '', $row->Paid_Amount ?? 0);
            $pending = (float) str_replace(',', '', $row->Pending_Amount ?? 0);

            $sheet->setCellValue('A' . $rowNumber, $i++);
            $sheet->setCellValue('B' . $rowNumber, $row->Roll_No);
            $sheet->setCellValue('C' . $rowNumber, $row->Student_Name);
            $sheet->setCellValue('D' . $rowNumber, $row->Student_ID);
            $sheet->setCellValue('E' . $rowNumber, $row->Department);
            $sheet->setCellValue('F' . $rowNumber, $row->Course);
            $sheet->setCellValue('G' . $rowNumber, $row->Semester);
            $sheet->setCellValue('H' . $rowNumber, $row->Section);
            $sheet->setCellValue('I' . $rowNumber, $row->Fees_Type);
            $sheet->setCellValue('J' . $rowNumber, $fees);
            $sheet->setCellValue('K' . $rowNumber, $concession);
            $sheet->setCellValue('L' . $rowNumber, $paid);
            $sheet->setCellValue('M' . $rowNumber, $pending);

            $totalFees += $fees;
            $totalConcession += $concession;
            $totalPaid += $paid;
            $totalPending += $pending;

            $sheet->getStyle("A{$rowNumber}:M{$rowNumber}")
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $rowNumber++;
        }

        

        $rowNumber++;

       

        $sheet->setCellValue('I' . $rowNumber, "Total");

        $sheet->setCellValue('J' . $rowNumber, $totalFees);
        $sheet->setCellValue('K' . $rowNumber, $totalConcession);
        $sheet->setCellValue('L' . $rowNumber, $totalPaid);
        $sheet->setCellValue('M' . $rowNumber, $totalPending);

        $sheet->getStyle("I{$rowNumber}:M{$rowNumber}")
            ->getFont()->setBold(true);

        $sheet->getStyle("I{$rowNumber}:M{$rowNumber}")
            ->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        

        $sheet->getStyle("J{$dataStartRow}:M{$rowNumber}")
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        foreach (range('A', 'M') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(6, 6);
        $sheet->getPageSetup()->setPrintArea("A1:M{$rowNumber}");

       

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Fees_Type Balance Report Batch {$Batch} Class {$Course} Section {$Section} {$Semester} As on {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }


    public function Export_Student_Details()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $User_ID = $Session['UserName'];
            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            /* ✅ GET CLASS INCHARGE DETAILS */
            $Sql = "SELECT * FROM Class_Incharge_Mst 
                WHERE Lcode = '$LocationCode'
                AND Ccode = '$CompanyCode'
                AND UserName = '$User_ID'
                AND IsActive = 'Yes'";

            $Query = $this->db->query($Sql)->row();

            $Class_Incharge_Department =
                (!empty($Query) && !empty($Query->Department))
                ? $Query->Department
                : '';

            /* ✅ IMPORTANT FIX ⭐⭐⭐⭐⭐ */
            /* Send ONLY Class Incharge Department */

            if (!empty($Class_Incharge_Department)) {

                $this->data['Departments'] = [$Class_Incharge_Department];

            } else {

                /* fallback → load all departments */
                $this->data['Departments'] = $this->Approve_Model->Get_All_Departments(
                    $CompanyCode,
                    $LocationCode
                );
            }

            /* ✅ Load Student Data */
            $this->data['Class_Incharge_Details'] =
                $this->Approve_Model->Class_Incharge_Details(
                    $CompanyCode,
                    $LocationCode,
                    $Class_Incharge_Department
                );

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Student_Details_Report', $this->data);
            $this->load->view('Layout/footer');

        } else {

            redirect(base_url());
        }
    }

    public function Student_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');
            $Course_Code = $this->input->post('Course');
            $Batch = $this->input->post('Batch');
            $Course_Type = $this->input->post('Course_Type');
            $Section = $this->input->post('Section');

            $Student_List = $this->Reports_Model->Student_List(
                $CompanyCode,
                $LocationCode,
                $Department,
                $Course_Code,
                $Batch,
                $Course_Type,
                $Section
            );

            // ✅ FORMAT DOB (dd-mm-yyyy)
            foreach ($Student_List as $row) {
                if (!empty($row->DOB)) {
                    $row->DOB = date('d-m-Y', strtotime($row->DOB));
                }
            }

            echo json_encode([
                'status' => true,
                'data' => $Student_List
            ]);
            exit;
        }

        echo json_encode(['status' => false, 'data' => []]);
    }

    // public function Student_List_Excel()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //         return;
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];

    //     $Department = $this->input->get('Department');
    //     $Course_Type = $this->input->get('Course_Type');
    //     $Batch = $this->input->get('Batch');
    //     $Course = $this->input->get('Course');
    //     $Section = $this->input->get('Section');

    //     $data = $this->Reports_Model->Student_List(
    //         $CompanyCode,
    //         $LocationCode,
    //         $Department,
    //         $Course,
    //         $Batch,
    //         $Course_Type,
    //         $Section
    //     );

    //     /* ================= COLUMN ORDER ================= */
    //     $columns = [
    //         'Ccode',
    //         'Lcode',
    //         'Student_ID',
    //         'Application_No',
    //         'Admission_No',
    //         'University_Reg_No',
    //         'Application_Serial_No',
    //         'Roll_No',
    //         'College_Code',
    //         'Year',
    //         'Course_Type',
    //         'Course_Code',
    //         'Course',
    //         'Department',
    //         'Semester',
    //         'Academic_Year',
    //         'Batch',
    //         'Section',
    //         'Mode_of_Admission',
    //         'Quota',
    //         'Medium',
    //         'Study_Group',
    //         'Admission_Date',
    //         'Relieving_Date',
    //         'FirstName',
    //         'Middle_Name',
    //         'Last_Name',
    //         'Gender',
    //         'DOB',
    //         'Blood_Group',
    //         'Aadhaar_No',
    //         'Nationality',
    //         'Mother_Tongue',
    //         'Religion',
    //         'Community',
    //         'Category',
    //         'Disability',
    //         'Student_Mobile',
    //         'Student_Email',
    //         'Address_Line1',
    //         'Address_Line2',
    //         'Area',
    //         'City',
    //         'State',
    //         'Country',
    //         'Pincode',
    //         'Father_Name',
    //         'Father_Mobile',
    //         'Father_Email',
    //         'Father_Occupation',
    //         'Father_Education',
    //         'Mother_Name',
    //         'Mother_Mobile',
    //         'Mother_Email',
    //         'Mother_Occupation',
    //         'Mother_Education',
    //         'Guardian_Name',
    //         'Guardian_Mobile',
    //         'Guardian_Address',
    //         'Hostel_Status',
    //         'Hostel_Block',
    //         'Hostel_Room_No',
    //         'Bus_Status',
    //         'Bus_Number',
    //         'Route_Number',
    //         'Pickup_Point',
    //         'Tenth_Board',
    //         'Tenth_School',
    //         'Tenth_Year',
    //         'Tenth_Roll_No',
    //         'Tenth_Subject1',
    //         'Tenth_Subject1_Marks',
    //         'Tenth_Subject2',
    //         'Tenth_Subject2_Marks',
    //         'Tenth_Subject3',
    //         'Tenth_Subject3_Marks',
    //         'Tenth_Subject4',
    //         'Tenth_Subject4_Marks',
    //         'Tenth_Subject5',
    //         'Tenth_Subject5_Marks',
    //         'Tenth_Subject6',
    //         'Tenth_Subject6_Marks',
    //         'Tenth_Total_Marks',
    //         'Tenth_Max_Marks',
    //         'Tenth_Percentage',
    //         'Tenth_Grade',
    //         'Twelfth_Board',
    //         'Twelfth_School',
    //         'Twelfth_Year',
    //         'Twelfth_Roll_No',
    //         'Twelfth_Stream',
    //         'Twelfth_Subject1',
    //         'Twelfth_Subject1_Marks',
    //         'Twelfth_Subject2',
    //         'Twelfth_Subject2_Marks',
    //         'Twelfth_Subject3',
    //         'Twelfth_Subject3_Marks',
    //         'Twelfth_Subject4',
    //         'Twelfth_Subject4_Marks',
    //         'Twelfth_Subject5',
    //         'Twelfth_Subject5_Marks',
    //         'Twelfth_Subject6',
    //         'Twelfth_Subject6_Marks',
    //         'Twelfth_Total_Marks',
    //         'Twelfth_Max_Marks',
    //         'Twelfth_Percentage',
    //         'Twelfth_Grade',
    //         'Photo_Path',
    //         'Signature_Path',
    //         'RFID_Number',
    //         'Library_Card_Number',
    //         'LMS_ID',
    //         'Phone_Verified',
    //         'Email_Verified',
    //         'Previous_Qualification',
    //         'Previous_School_College',
    //         'Entrance_Exam_Name',
    //         'Entrance_Rank',
    //         'Fee_Category',
    //         'Fee_Status',
    //         'Scholarship_Eligible',
    //         'Scholarship_Type',
    //         'Goverment_Scholarship',
    //         'Management_Scholarship',
    //         'Scholarship_Remarks',
    //         'Charity_Scholarship',
    //         'Charity_Amount',
    //         'Admission_Status',
    //         'IsActive'
    //     ];

    //     $TOTAL_COLS = count($columns);

    //     /* ================= EXCEL HEADERS ================= */
    //     $fileName = "Student_List_{$Batch}.xls";
    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     echo "<table width='100%' border='1' cellpadding='4' cellspacing='0'>";

    //     /* ================= MAIN HEADING ================= */
    //     echo "
    //  <tr>
    //     <td colspan='13' style='text-align:center;font-size:20px;font-weight:bold;border:none;'>
    //         Annai Velankanni's College of Arts & Science
    //     </td>
    // </tr>";

    //     /* ================= SUB HEADING ================= */
    //     echo "
    // <tr>
    //     <td colspan='13' style='text-align:center;font-size:20px;font-weight:bold;border:none;'>
    //         Student List Full Details Report
    //     </td>
    // </tr>";

    //     echo "<tr><td colspan='{$TOTAL_COLS}' style='border:none;'>&nbsp;</td></tr>";

    //     /* ================= META INFO (PERFECT ALIGNMENT) ================= */
    //     echo "
    // <tr>
    //     <td colspan='6' style='border:none;text-align:left;'>
    //         <strong>Department:</strong> {$Department}
    //     </td>
    //     <td colspan='6' style='border:none;text-align:left;'>
    //         <strong>Course:</strong> {$Course}
    //     </td>
    //     <td colspan='" . ($TOTAL_COLS - 12) . "' style='border:none;'></td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='6' style='border:none;text-align:left;'>
    //         <strong>Batch:</strong> {$Batch}
    //     </td>
    //     <td colspan='6' style='border:none;text-align:left;'>
    //         <strong>Section:</strong> {$Section}
    //     </td>
    //     <td colspan='" . ($TOTAL_COLS - 12) . "' style='border:none;'></td>
    // </tr>";

    //     echo "<tr><td colspan='{$TOTAL_COLS}' style='border:none;'>&nbsp;</td></tr>";

    //     /* ================= COLUMN HEADERS (REMOVE UNDERSCORE) ================= */
    //     echo "<tr style='font-weight:bold;background:#f2f2f2;'>";
    //     foreach ($columns as $col) {
    //         $header = ucwords(str_replace('_', ' ', $col));
    //         echo "<th>{$header}</th>";
    //     }
    //     echo "</tr>";

    //     /* ================= DATA ROWS ================= */
    //     foreach ($data as $row) {
    //         echo "<tr>";
    //         foreach ($columns as $col) {

    //             $value = isset($row->$col) ? $row->$col : '';

    //             if (
    //                 in_array($col, [
    //                     'DOB',
    //                     'Admission_Date',
    //                     'Relieving_Date',
    //                     'Semester_Starting_Date',
    //                     'Semester_Ending_Date'
    //                 ]) && !empty($value)
    //             ) {
    //                 $value = date('d-m-Y', strtotime($value));
    //             }

    //             echo "<td>{$value}</td>";
    //         }
    //         echo "</tr>";
    //     }

    //     echo "</table>";
    //     exit;
    // }



    public function Student_List_Excel()
    {
        $Session = $this->session->userdata('sess_array');
        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->get('Department');
        $Course_Type = $this->input->get('Course_Type');
        $Batch = $this->input->get('Batch');
        $Course = $this->input->get('Course');
        $Section = $this->input->get('Section');

        $data = $this->Reports_Model->Student_List(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course,
            $Batch,
            $Course_Type,
            $Section
        );

        $columns = [
            'Ccode',
            'Lcode',
            'Student_ID',
            'Application_No',
            'Admission_No',
            'University_Reg_No',
            'Application_Serial_No',
            'Roll_No',
            'College_Code',
            'Year',
            'Course_Type',
            'Course_Code',
            'Course',
            'Department',
            'Semester',
            'Academic_Year',
            'Batch',
            'Section',
            'Mode_of_Admission',
            'Quota',
            'Medium',
            'Study_Group',
            'Admission_Date',
            'Relieving_Date',
            'FirstName',
            'Middle_Name',
            'Last_Name',
            'Gender',
            'DOB',
            'Blood_Group',
            'Aadhaar_No',
            'Nationality',
            'Mother_Tongue',
            'Religion',
            'Community',
            'Category',
            'Disability',
            'Student_Mobile',
            'Student_Email',
            'Address_Line1',
            'Address_Line2',
            'Area',
            'City',
            'State',
            'Country',
            'Pincode',
            'Father_Name',
            'Father_Mobile',
            'Father_Email',
            'Father_Occupation',
            'Father_Education',
            'Mother_Name',
            'Mother_Mobile',
            'Mother_Email',
            'Mother_Occupation',
            'Mother_Education',
            'Guardian_Name',
            'Guardian_Mobile',
            'Guardian_Address',
            'Hostel_Status',
            'Hostel_Block',
            'Hostel_Room_No',
            'Bus_Status',
            'Bus_Number',
            'Route_Number',
            'Pickup_Point',
            'Tenth_Board',
            'Tenth_School',
            'Tenth_Year',
            'Tenth_Roll_No',
            'Tenth_Subject1',
            'Tenth_Subject1_Marks',
            'Tenth_Subject2',
            'Tenth_Subject2_Marks',
            'Tenth_Subject3',
            'Tenth_Subject3_Marks',
            'Tenth_Subject4',
            'Tenth_Subject4_Marks',
            'Tenth_Subject5',
            'Tenth_Subject5_Marks',
            'Tenth_Subject6',
            'Tenth_Subject6_Marks',
            'Tenth_Total_Marks',
            'Tenth_Max_Marks',
            'Tenth_Percentage',
            'Tenth_Grade',
            'Twelfth_Board',
            'Twelfth_School',
            'Twelfth_Year',
            'Twelfth_Roll_No',
            'Twelfth_Stream',
            'Twelfth_Subject1',
            'Twelfth_Subject1_Marks',
            'Twelfth_Subject2',
            'Twelfth_Subject2_Marks',
            'Twelfth_Subject3',
            'Twelfth_Subject3_Marks',
            'Twelfth_Subject4',
            'Twelfth_Subject4_Marks',
            'Twelfth_Subject5',
            'Twelfth_Subject5_Marks',
            'Twelfth_Subject6',
            'Twelfth_Subject6_Marks',
            'Twelfth_Total_Marks',
            'Twelfth_Max_Marks',
            'Twelfth_Percentage',
            'Twelfth_Grade',
            'Photo_Path',
            'Signature_Path',
            'RFID_Number',
            'Library_Card_Number',
            'LMS_ID',
            'Phone_Verified',
            'Email_Verified',
            'Previous_Qualification',
            'Previous_School_College',
            'Entrance_Exam_Name',
            'Entrance_Rank',
            'Fee_Category',
            'Fee_Status',
            'Scholarship_Eligible',
            'Scholarship_Type',
            'Goverment_Scholarship',
            'Management_Scholarship',
            'Scholarship_Remarks',
            'Charity_Scholarship',
            'Charity_Amount',
            'Admission_Status',
            'IsActive'
        ];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getPageSetup()->setFitToWidth(1);

        /* ================= TITLE ================= */
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($columns));

        $sheet->mergeCells("A1:{$lastColumn}1");
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells("A2:{$lastColumn}2");
        $sheet->setCellValue('A2', "Student List Full Details Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A3', "Department : " . $Department);
        $sheet->setCellValue('F3', "Course : " . $Course);
        $sheet->setCellValue('K3', "Batch : " . $Batch);
        $sheet->setCellValue('P3', "Section : " . $Section);

        /* ================= TABLE HEADER ================= */

        $rowNumber = 6;
        $colIndex = 1;

        foreach ($columns as $col) {

            $header = ucwords(str_replace('_', ' ', $col));

            $sheet->setCellValueByColumnAndRow($colIndex, $rowNumber, $header);

            $sheet->getStyleByColumnAndRow($colIndex, $rowNumber)
                ->getFont()->setBold(true);

            $sheet->getStyleByColumnAndRow($colIndex, $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $sheet->getStyleByColumnAndRow($colIndex, $rowNumber)
                ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $colIndex++;
        }

        /* ================= DATA ================= */

        $rowNumber++;

        foreach ($data as $row) {

            $colIndex = 1;

            foreach ($columns as $col) {

                $value = isset($row->$col) ? $row->$col : '';

                if (in_array($col, ['DOB', 'Admission_Date', 'Relieving_Date']) && !empty($value)) {
                    $value = date('d-m-Y', strtotime($value));
                }

                $sheet->setCellValueByColumnAndRow($colIndex, $rowNumber, $value);

                $sheet->getStyleByColumnAndRow($colIndex, $rowNumber)
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $colIndex++;
            }

            $rowNumber++;
        }

        /* ================= AUTO WIDTH ================= */

        for ($i = 1; $i <= count($columns); $i++) {

            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);

            $sheet->getColumnDimension($columnLetter)->setAutoSize(true);
        }

        /* ================= PRINT SETTINGS ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(6, 6);
        $sheet->getPageSetup()->setPrintArea("A1:{$lastColumn}{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Student List{$Batch}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }


    public function Department_TimeTable()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'Department Time Table';
            $this->data['Login_User'] = $Session['UserRole'];
            $this->data['Department'] = $Login_User_Department = $Session['Department'];
            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/TimeTable_Report', $this->data);
            $this->load->view('Layout/footer');

        } else {
            redirect(base_url());
        }
    }



    public function Get_TimeTable_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || empty($Session['IsOnLogin'])) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->post('Department');
        $Course_Code = $this->input->post('Course');
        $Batch = $this->input->post('Batch');
        $Course_Type = $this->input->post('Course_Type');
        $Section = $this->input->post('Section');
        $Semester = $this->input->post('Semester');

        $list = $this->Reports_Model->Get_TimeTable_List($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course_Code, $Semester, $Section);

        echo json_encode(['status' => true, 'data' => $list]);

    }


    public function Hod_TimeTable_Excel()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->get('Department');
        $Course_Code = $this->input->get('Course');
        $Batch = $this->input->get('Batch');
        $Course_Type = $this->input->get('Course_Type');
        $Section = $this->input->get('Section');
        $Semester = $this->input->get('Semester');

        $list = $this->Reports_Model->Get_TimeTable_List(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course_Code,
            $Semester,
            $Section
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getPageSetup()->setFitToWidth(1);

        /* ================= TITLE ================= */
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $sheet->mergeCells('A1:H1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', "Time Table Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* ================= META DATA ================= */

        $sheet->setCellValue('A3', "Department : " . $Department);
        $sheet->setCellValue('F3', "Section : " . $Section);

        $sheet->setCellValue('A4', "Batch : " . $Batch);
        $sheet->setCellValue('F4', "Semester : " . $Semester);

        /* ================= HEADER ================= */

        $rowNumber = 6;

        $headers = [
            'S.No',
            'Day Name',
            'Hour-I',
            'Hour-II',
            'Hour-III',
            'Hour-IV',
            'Hour-V',
            'Hour-VI'
        ];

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

            $sheet->setCellValue('A' . $rowNumber, $i++);
            $sheet->setCellValue('B' . $rowNumber, $row->Day);
            $sheet->setCellValue('C' . $rowNumber, $row->Hour1);
            $sheet->setCellValue('D' . $rowNumber, $row->Hour2);
            $sheet->setCellValue('E' . $rowNumber, $row->Hour3);
            $sheet->setCellValue('F' . $rowNumber, $row->Hour4);
            $sheet->setCellValue('G' . $rowNumber, $row->Hour5);
            $sheet->setCellValue('H' . $rowNumber, $row->Hour6);

            $sheet->getStyle('A' . $rowNumber . ':H' . $rowNumber)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $rowNumber++;
        }

        /* ================= AUTO SIZE ================= */

        foreach (range('A', 'H') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(6, 6);
        $sheet->getPageSetup()->setPrintArea("A1:H{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "TimeTable Report {$Batch} {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function Faculty_Daily_Attendance_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Date = $this->input->post('Date');

            if (empty($Date)) {
                echo json_encode([
                    'status' => false,
                    'message' => 'Date is required'
                ]);
                exit;
            }

            $Result = $this->Reports_Model
                ->Faculty_Daily_Attendance_List(
                    $CompanyCode,
                    $LocationCode,
                    $Date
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

    public function Faculty_Daily_Attendance()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Faculty Attendance';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Daily_Attendance_Report', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    // public function Faculty_Daily_Attendance_Excel()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //         return;
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];

    //     $Date = $this->input->get('Date');

    //     $list = $this->Reports_Model->Faculty_Daily_Attendance_List(
    //         $CompanyCode,
    //         $LocationCode,
    //         $Date
    //     );

    //     $fileName = "Faculty_Daily_Attendance_" . date('d-m-Y', strtotime($Date)) . ".xls";

    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     echo "<table width='100%' cellspacing='0' cellpadding='4'>";

    //     /* ================= MAIN HEADING ================= */
    //     echo "
    // <tr>
    //     <td colspan='8' style='text-align:center;font-size:20px;font-weight:bold;border:none;'>
    //         Annai Veilankanni's College of Arts & Science
    //     </td>
    // </tr>";

    //     /* ================= SUB HEADING ================= */
    //     echo "
    // <tr>
    //     <td colspan='8' style='text-align:center;font-size:14px;font-weight:bold;border:none;'>
    //         Faculty Daily Attendance Report
    //     </td>
    // </tr>";

    //     /* ================= DATE ================= */
    //     echo "
    // <tr>
    //     <td colspan='8' style='text-align:center;border:none;'>
    //         <strong>Date :</strong> " . date('d-m-Y', strtotime($Date)) . "
    //     </td>
    // </tr>";

    //     echo "<tr><td colspan='8' style='border:none;'>&nbsp;</td></tr>";

    //     /* ================= TABLE HEADER ================= */
    //     echo "
    // <tr style='font-weight:bold;background:#f2f2f2;'>
    //     <th style='border:1px solid #000;'>S.No</th>
    //     <th style='border:1px solid #000;'>Department</th>
    //     <th style='border:1px solid #000;'>Category</th>
    //     <th style='border:1px solid #000;'>Designation</th>
    //     <th style='border:1px solid #000;'>Faculty ID</th>
    //     <th style='border:1px solid #000;'>Faculty Name</th>
    //     <th style='border:1px solid #000;'>Month</th>
    //     <th style='border:1px solid #000;'>Status</th>
    // </tr>";

    //     /* ================= TABLE DATA ================= */
    //     $i = 1;
    //     foreach ($list as $row) {

    //         $status = '';
    //         if ($row->Today_Status == 'P') {
    //             $status = 'Present';
    //         } elseif ($row->Today_Status == 'A') {
    //             $status = 'Absent';
    //         } elseif ($row->Today_Status == 'OD') {
    //             $status = 'On Duty';
    //         } else {
    //             $status = '-';
    //         }

    //         echo "
    //     <tr>
    //         <td style='border:1px solid #000;'>{$i}</td>
    //         <td style='border:1px solid #000;'>{$row->Department}</td>
    //         <td style='border:1px solid #000;'>{$row->CatName}</td>
    //         <td style='border:1px solid #000;'>{$row->Designation}</td>
    //         <td style='border:1px solid #000;'>{$row->Faculty_ID}</td>
    //         <td style='border:1px solid #000;'>{$row->Faculty_Name}</td>
    //         <td style='border:1px solid #000;'>{$row->Month}</td>
    //         <td style='border:1px solid #000;'>{$status}</td>
    //     </tr>";
    //         $i++;
    //     }

    //     echo "</table>";
    //     exit;
    // }


    public function Faculty_Daily_Attendance_Excel()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Date = $this->input->get('Date');

        $list = $this->Reports_Model->Faculty_Daily_Attendance_List(
            $CompanyCode,
            $LocationCode,
            $Date
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        /* ================= TITLE ================= */
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $sheet->mergeCells('A1:H1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(18);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', "Faculty Daily Attendance Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A3:H3');
        $sheet->setCellValue('A3', "Date : " . date('d-m-Y', strtotime($Date)));
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* ================= HEADER ================= */

        $rowNumber = 5;

        $headers = [
            'S.No',
            'Department',
            'Category',
            'Designation',
            'Faculty ID',
            'Faculty Name',
            'Month',
            'Status'
        ];

        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, $header);

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $col++;
        }

        /* ================= DATA ================= */

        $rowNumber++;
        $i = 1;

        foreach ($list as $row) {

            if ($row->Today_Status == 'P') {
                $status = 'Present';
            } elseif ($row->Today_Status == 'A') {
                $status = 'Absent';
            } elseif ($row->Today_Status == 'OD') {
                $status = 'On Duty';
            } else {
                $status = '-';
            }

            $sheet->setCellValue('A' . $rowNumber, $i++);
            $sheet->setCellValue('B' . $rowNumber, $row->Department);
            $sheet->setCellValue('C' . $rowNumber, $row->CatName);
            $sheet->setCellValue('D' . $rowNumber, $row->Designation);
            $sheet->setCellValue('E' . $rowNumber, $row->Faculty_ID);
            $sheet->setCellValue('F' . $rowNumber, $row->Faculty_Name);
            $sheet->setCellValue('G' . $rowNumber, $row->Month);
            $sheet->setCellValue('H' . $rowNumber, $status);

            $sheet->getStyle("A{$rowNumber}:H{$rowNumber}")
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $rowNumber++;
        }

        /* ================= ALIGNMENT ================= */

        $sheet->getStyle("A6:A{$rowNumber}")
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle("B6:F{$rowNumber}")
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

        $sheet->getStyle("G6:H{$rowNumber}")
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* ================= AUTO WIDTH ================= */

        foreach (range('A', 'H') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(5, 5);
        $sheet->getPageSetup()->setPrintArea("A1:H{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Faculty Daily Attendance {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }



    public function Student_Daily_Absent_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Date = $this->input->post('Date');

            if (empty($Date)) {
                echo json_encode(['status' => false]);
                exit;
            }

            /* ✅ HOLIDAY CHECK */
            $holiday = $this->db
                ->where('Ccode', $CompanyCode)
                ->where('Lcode', $LocationCode)
                ->where('Date', $Date)
                ->where('Status', 'Holiday')
                ->get('Holiday_Mst')
                ->row();

            if ($holiday) {

                echo json_encode([
                    'status' => true,
                    'isHoliday' => true,
                    'message' => "$Date is declared as HOLIDAY"
                ]);
                exit;
            }

            $Result = $this->Reports_Model
                ->Student_Daily_Absent_Report(
                    $CompanyCode,
                    $LocationCode,
                    $Date
                );

            echo json_encode([
                'status' => true,
                'isHoliday' => false,
                'data' => $Result
            ]);
            exit;
        }

        echo json_encode(['status' => false]);
    }


    public function Student_Daily_Absent()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Student Daily Absent Report';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $this->data['Campus_Details'] = $Campus_Details = $this->IT_Model->Campus_Details();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Student_Absent_Report', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }

    }
    // public function Student_Daily_Absent_Report_Excel()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //         return;
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];

    //     $Date = $this->input->get('Date');

    //     if (empty($Date)) {
    //         echo "Date is required";
    //         exit;
    //     }

    //     $list = $this->Reports_Model->Student_Daily_Absent_Report(
    //         $CompanyCode,
    //         $LocationCode,
    //         $Date
    //     );

    //     $fileName = "Student_Daily_Absent_Report_" . date('d-m-Y', strtotime($Date)) . ".xls";

    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     echo "<table width='100%' cellspacing='0' cellpadding='4'>";

    //     /* ================= MAIN HEADING ================= */
    //     echo "
    // <tr>
    //     <td colspan='7' style='text-align:center;font-size:20px;font-weight:bold;border:none;'>
    //         Annai Veilankanni's College of Arts & Science
    //     </td>
    // </tr>";

    //     /* ================= SUB HEADING ================= */
    //     echo "
    // <tr>
    //     <td colspan='7' style='text-align:center;font-size:14px;font-weight:bold;border:none;'>
    //         Student Daily Absent Report
    //     </td>
    // </tr>";

    //     /* ================= DATE ================= */
    //     echo "
    // <tr>
    //     <td colspan='7' style='text-align:center;border:none;'>
    //         <strong>Date :</strong> " . date('d-m-Y', strtotime($Date)) . "
    //     </td>
    // </tr>";

    //     echo "<tr><td colspan='7' style='border:none;'>&nbsp;</td></tr>";

    //     /* ================= TABLE HEADER ================= */
    //     echo "
    // <tr style='font-weight:bold;background:#f2f2f2;'>
    //     <th style='border:1px solid #000;'>S.No</th>
    //     <th style='border:1px solid #000;'>Batch</th>
    //     <th style='border:1px solid #000;'>Semester</th>
    //     <th style='border:1px solid #000;'>Section</th>
    //     <th style='border:1px solid #000;'>Total Students</th>
    //     <th style='border:1px solid #000;'>Total Absent</th>
    //     <th style='border:1px solid #000;'>Total Late</th>
    // </tr>";

    //     /* ================= GROUPING LOGIC ================= */

    //     $groupedData = [];

    //     foreach ($list as $row) {

    //         $groupedData[$row->Department][$row->Course][] = $row;
    //     }

    //     $i = 1;

    //     foreach ($groupedData as $department => $courses) {

    //         /* ===== Department Row ===== */
    //         echo "
    //     <tr>
    //         <td colspan='7' style='border:1px solid #000;font-weight:bold;background:#d9edf7;'>
    //             {$department}
    //         </td>
    //     </tr>";

    //         foreach ($courses as $course => $records) {

    //             /* ===== Course Row ===== */
    //             echo "
    //         <tr>
    //             <td colspan='7' style='border:1px solid #000;font-weight:bold;color:#d9534f;'>
    //                 {$course}
    //             </td>
    //         </tr>";

    //             foreach ($records as $row) {

    //                 echo "
    //             <tr>
    //                 <td style='border:1px solid #000;'>{$i}</td>
    //                 <td style='border:1px solid #000;'>{$row->Batch}</td>
    //                 <td style='border:1px solid #000;'>{$row->Semester}</td>
    //                 <td style='border:1px solid #000;'>{$row->Section}</td>
    //                 <td style='border:1px solid #000;text-align:center;'>{$row->Total_Student}</td>
    //                 <td style='border:1px solid #000;text-align:center;color:red;font-weight:bold;'>{$row->Total_Absent}</td>
    //                 <td style='border:1px solid #000;text-align:center;color:#b58900;font-weight:bold;'>{$row->Total_Late}</td>
    //             </tr>";

    //                 $i++;
    //             }
    //         }
    //     }

    //     echo "</table>";
    //     exit;
    // }


    public function Student_Daily_Absent_Report_Excel()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Date = $this->input->get('Date');

        if (empty($Date)) {
            echo "Date is required";
            exit;
        }

        $list = $this->Reports_Model->Student_Daily_Absent_Report(
            $CompanyCode,
            $LocationCode,
            $Date
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        /* ================= TITLE ================= */
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $sheet->mergeCells('A1:G1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(18);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:G2');
        $sheet->setCellValue('A2', "Student Daily Absent Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A3:G3');
        $sheet->setCellValue('A3', "Date : " . date('d-m-Y', strtotime($Date)));
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* ================= HEADER ================= */

        $rowNumber = 5;

        $headers = [
            'S.No',
            'Batch',
            'Semester',
            'Section',
            'Total Students',
            'Total Absent',
            'Total Late'
        ];

        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, $header);

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $col++;
        }

        /* ================= GROUPING ================= */

        $groupedData = [];

        foreach ($list as $row) {
            $groupedData[$row->Department][$row->Course][] = $row;
        }

        $rowNumber++;
        $i = 1;

        foreach ($groupedData as $department => $courses) {

            /* ===== Department Row ===== */

            $sheet->mergeCells("A{$rowNumber}:G{$rowNumber}");
            $sheet->setCellValue("A{$rowNumber}", $department);

            $sheet->getStyle("A{$rowNumber}:G{$rowNumber}")->getFont()->setBold(true);

            $sheet->getStyle("A{$rowNumber}:G{$rowNumber}")
                ->getFill()->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('D9EDF7');

            $rowNumber++;

            foreach ($courses as $course => $records) {

                /* ===== Course Row ===== */

                $sheet->mergeCells("A{$rowNumber}:G{$rowNumber}");
                $sheet->setCellValue("A{$rowNumber}", $course);

                $sheet->getStyle("A{$rowNumber}:G{$rowNumber}")
                    ->getFont()->setBold(true)
                    ->getColor()->setRGB('C00000');

                $rowNumber++;

                foreach ($records as $row) {

                    $sheet->setCellValue('A' . $rowNumber, $i++);
                    $sheet->setCellValue('B' . $rowNumber, $row->Batch);
                    $sheet->setCellValue('C' . $rowNumber, $row->Semester);
                    $sheet->setCellValue('D' . $rowNumber, $row->Section);
                    $sheet->setCellValue('E' . $rowNumber, $row->Total_Student);
                    $sheet->setCellValue('F' . $rowNumber, $row->Total_Absent);
                    $sheet->setCellValue('G' . $rowNumber, $row->Total_Late);

                    $sheet->getStyle("A{$rowNumber}:G{$rowNumber}")
                        ->getBorders()->getAllBorders()
                        ->setBorderStyle(Border::BORDER_THIN);

                    $rowNumber++;
                }
            }
        }

        /* ================= ALIGNMENT ================= */

        $sheet->getStyle("A6:A{$rowNumber}")
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle("B6:D{$rowNumber}")
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

        $sheet->getStyle("E6:G{$rowNumber}")
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* ================= AUTO SIZE ================= */

        foreach (range('A', 'G') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(5, 5);
        $sheet->getPageSetup()->setPrintArea("A1:G{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Student Daily Absent Report {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }


    public function Student_Daily_Attendance_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Course = $this->input->post('Course');
            $Section = $this->input->post('Section');
            $Date = $this->input->post('Date');

            if (
                empty($Department) ||
                empty($Course_Type) ||
                empty($Batch) ||
                empty($Course) ||
                empty($Section) ||
                empty($Date)
            ) {
                echo json_encode([
                    'status' => false,
                    'message' => 'Required fields missing'
                ]);
                exit;
            }

            $Result = $this->Reports_Model->Student_Daily_Attendance_Report(
                $CompanyCode,
                $LocationCode,
                $Department,
                $Course_Type,
                $Batch,
                $Course,
                $Section,
                $Date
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


    public function Student_Daily_Attendance()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'Student Daily Attendance Report';
            $this->data['Login_User'] = $Session['UserRole'];
            $this->data['User_ID'] = $User_ID = $Session['UserName'];
            $this->data['Department'] = $Login_User_Department = $Session['Department'];


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Student_Daily_Attendance', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }


    //     public function Student_Daily_Attendance_Report_Excel()
//     {
//         $Session = $this->session->userdata('sess_array');
//         if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
//             redirect(base_url());
//             return;
//         }

    //         $CompanyCode = $Session['Ccode'];
//         $LocationCode = $Session['Lcode'];
//         $Department = $this->input->get('Department');
//         $Course_Type = $this->input->get('Course_Type');
//         $Batch = $this->input->get('Batch');
//         $Course = $this->input->get('Course');
//         $Section = $this->input->get('Section');
//         $Date = $this->input->get('Date');

    //         if (empty($Department) || empty($Course_Type) || empty($Batch) || empty($Course) || empty($Section) || empty($Date)) {
//             echo "Required parameters missing";
//             exit;
//         }

    //         $list = $this->Reports_Model->Student_Daily_Attendance_Report(
//             $CompanyCode,
//             $LocationCode,
//             $Department,
//             $Course_Type,
//             $Batch,
//             $Course,
//             $Section,
//             $Date
//         );

    //         $fileName = "Student_Daily_Attendance_" . date('d-m-Y', strtotime($Date)) . ".xls";

    //         header("Content-Type: application/vnd.ms-excel");
//         header("Content-Disposition: attachment; filename=\"$fileName\"");
//         header("Pragma: no-cache");
//         header("Expires: 0");

    //         /* ===== A4 LANDSCAPE + TABLE STYLE ===== */
//         echo "
//     <style>
//         @page {
//             size: A4 landscape;
//             margin: 15mm;
//         }

    //         table {
//             width: 100%;
//             border-collapse: collapse;
//             font-size: 11px;
//         }

    //         th, td {
//             border: 1px solid #000;
//             padding: 4px;
//             text-align: center;
//         }

    //         th {
//             background: #f2f2f2;
//             font-weight: bold;
//         }
//     </style>
//     ";

    //         echo "<table>";

    //         /* ===== COLLEGE NAME ===== */
//         echo "
//     <tr>
//         <td colspan='13' style='border:none;text-align:center;font-size:20px;font-weight:bold;'>
//             Annai Veilankanni's College of Arts & Science
//         </td>
//     </tr>";

    //         /* ===== TITLE ===== */
//         echo "
//     <tr>
//         <td colspan='13' style='border:none;text-align:center;font-size:14px;font-weight:bold;'>
//             Student Daily Attendance Report
//         </td>
//     </tr>";
//         echo "
// <tr>
//     <td colspan='13' style='border:none;text-align:center;font-size:13px;'>
//         <strong>Department :</strong> {$Department}
//     </td>
// </tr>";


    //         /* ===== DATE ===== */
//         echo "
//     <tr>
//         <td colspan='13' style='border:none;text-align:center;'>
//             <strong>Date :</strong> " . date('d-m-Y', strtotime($Date)) . "
//         </td>
//     </tr>";

    //         echo "<tr><td colspan='13' style='border:none;'>&nbsp;</td></tr>";

    //         /* ===== TABLE HEADER (13 columns EXACT) ===== */
//         echo "
//     <tr>
//         <th>S.No</th>
//         <th>Roll No</th>
//         <th>Student Name</th>
//         <th>Semester</th>
//         <th>Date</th>
//         <th>Hour I</th>
//         <th>Hour II</th>
//         <th>Hour III</th>
//         <th>Hour IV</th>
//         <th>Hour V</th>
//         <th>Hour VI</th>
//         <th>Total Day</th>
//         <th>Status</th>
//     </tr>";

    //         /* ===== DATA ===== */
//         $i = 1;
//         foreach ($list as $row) {

    //             $hours = [$row->H1, $row->H2, $row->H3, $row->H4, $row->H5, $row->H6];
//             $absentCount = 0;
//             $odCount = 0;

    //             foreach ($hours as $h) {
//                 if ($h == 'A' || $h == 'AB' || $h == 'LA')
//                     $absentCount++;
//                 if ($h == 'OD')
//                     $odCount++;
//             }

    //             if ($odCount > 0)
//                 $totalDay = '-';
//             else if ($absentCount > 3)
//                 $totalDay = 0;
//             else
//                 $totalDay = 1;

    //             echo "
//         <tr>
//             <td>{$i}</td>
//             <td>{$row->Roll_No}</td>
//             <td>{$row->Student_Name}</td>
//             <td>{$row->Semester}</td>
//             <td>{$row->Date}</td>
//             <td>{$row->H1}</td>
//             <td>{$row->H2}</td>
//             <td>{$row->H3}</td>
//             <td>{$row->H4}</td>
//             <td>{$row->H5}</td>
//             <td>{$row->H6}</td>
//             <td style='font-weight:bold;'>{$totalDay}</td>
//             <td style='font-weight:bold;'>{$row->Attendance_Status}</td>
//         </tr>";
//             $i++;
//         }

    //         echo "</table>";
//         exit;
//     }



    public function Student_Daily_Attendance_Report_Excel()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->get('Department');
        $Course_Type = $this->input->get('Course_Type');
        $Batch = $this->input->get('Batch');
        $Course = $this->input->get('Course');
        $Section = $this->input->get('Section');
        $Date = $this->input->get('Date');

        if (
            empty($Department) ||
            empty($Course_Type) ||
            empty($Batch) ||
            empty($Course) ||
            empty($Section) ||
            empty($Date)
        ) {
            echo "Required parameters missing";
            exit;
        }

        $list = $this->Reports_Model->Student_Daily_Attendance_Report(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Section,
            $Date
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= PAGE SETUP ================= */
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        /* ================= TITLE ================= */

        $sheet->mergeCells('A1:M1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:M2');
        $sheet->setCellValue('A2', "Student Daily Attendance Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A3:M3');
        $sheet->setCellValue('A3', "Department : {$Department}");
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A4:M4');
        $sheet->setCellValue('A4', "Batch : {$Batch}                Course : {$Course}");
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A5:M5');
        $sheet->setCellValue('A5', "Section : {$Section}            Date : " . date('d-m-Y', strtotime($Date)));
        $sheet->getStyle('A5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* ================= HEADER ================= */

        $rowNumber = 6;

        $headers = [
            'S.No',
            'Roll No',
            'Student Name',
            'Semester',
            'Date',
            'Hour I',
            'Hour II',
            'Hour III',
            'Hour IV',
            'Hour V',
            'Hour VI',
            'Total Day',
            'Status'
        ];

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

            $hours = [$row->H1, $row->H2, $row->H3, $row->H4, $row->H5, $row->H6];

            $absentCount = 0;
            $odCount = 0;

            foreach ($hours as $h) {

                if ($h == 'A' || $h == 'AB' || $h == 'LA')
                    $absentCount++;

                if ($h == 'OD')
                    $odCount++;
            }

            if ($odCount > 0)
                $totalDay = '-';
            elseif ($absentCount > 3)
                $totalDay = 0;
            else
                $totalDay = 1;

            $sheet->setCellValue('A' . $rowNumber, $i++);
            $sheet->setCellValue('B' . $rowNumber, $row->Roll_No);
            $sheet->setCellValue('C' . $rowNumber, $row->Student_Name);
            $sheet->setCellValue('D' . $rowNumber, $row->Semester);
            $sheet->setCellValue('E' . $rowNumber, $row->Date);

            $sheet->setCellValue('F' . $rowNumber, $row->H1);
            $sheet->setCellValue('G' . $rowNumber, $row->H2);
            $sheet->setCellValue('H' . $rowNumber, $row->H3);
            $sheet->setCellValue('I' . $rowNumber, $row->H4);
            $sheet->setCellValue('J' . $rowNumber, $row->H5);
            $sheet->setCellValue('K' . $rowNumber, $row->H6);

            $sheet->setCellValue('L' . $rowNumber, $totalDay);
            $sheet->setCellValue('M' . $rowNumber, $row->Attendance_Status);

            $sheet->getStyle("A{$rowNumber}:M{$rowNumber}")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $rowNumber++;
        }

        /* ================= AUTO WIDTH ================= */

        foreach (range('A', 'M') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(6, 6);
        $sheet->getPageSetup()->setPrintArea("A1:M{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Daily Attendance Report Batch {$Batch} Class {$Course} Section {$Section} As on {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function Student_Monthly_Attendance_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Course_Code = $this->input->post('Course_Code');
            $Section = $this->input->post('Section');
            $MonthInput = $this->input->post('Month');

            if (!$Course_Type || !$Batch || !$Course_Code || !$Section || !$MonthInput) {
                echo json_encode(['status' => false, 'message' => 'Required fields missing']);
                exit;
            }

            $Year = date('Y', strtotime($MonthInput));
            $Month = date('F', strtotime($MonthInput));

            $CourseRow = $this->db->query("SELECT Course 
            FROM Course_Mst
            WHERE Ccode='$CompanyCode'
              AND Lcode='$LocationCode'
              AND Course_Code='$Course_Code'
              AND IsActive='Yes'
        ")->row();

            if (!$CourseRow) {
                echo json_encode(['status' => false, 'message' => 'Invalid Course']);
                exit;
            }

            $Course = $CourseRow->Course;

            $Result = $this->Reports_Model->Student_Monthly_Attendance_Report(
                $CompanyCode,
                $LocationCode,
                $Department,
                $Course_Type,
                $Batch,
                $Course,
                $Section,
                $Month,
                $Year
            );

            echo json_encode(['status' => true, 'data' => $Result]);
            exit;
        }

        echo json_encode(['status' => false, 'message' => 'Session expired']);
    }



    public function Student_Monthly_Attendance()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'Student Monthly Attendance Report';
            $this->data['Login_User'] = $Session['UserRole'];
            $this->data['User_ID'] = $Session['UserName'];
            $this->data['Department'] = $Session['Department'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Month_Attendance_Report', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }


    //     public function Student_Monthly_Attendance_Report_Excel()
//     {
//         $Session = $this->session->userdata('sess_array');
//         if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
//             redirect(base_url());
//             return;
//         }

    //         $CompanyCode = $Session['Ccode'];
//         $LocationCode = $Session['Lcode'];

    //         $Course_Type = $this->input->get('Course_Type');
//         $Department = $this->input->get('Department');
//         $Batch = $this->input->get('Batch');
//         $Course_Code = $this->input->get('Course');
//         $Section = $this->input->get('Section');
//         $MonthInput = $this->input->get('Month');

    //         if (empty($Course_Type) || empty($Batch) || empty($Course_Code) || empty($Section) || empty($MonthInput)) {
//             echo "Required parameters missing";
//             exit;
//         }

    //         $Year = date('Y', strtotime($MonthInput));
//         $Month = date('F', strtotime($MonthInput));

    //         /* Course Name */
//         $CourseRow = $this->db->query("SELECT Course 
//         FROM Course_Mst
//         WHERE Ccode='$CompanyCode'
//           AND Lcode='$LocationCode'
//           AND Course_Code='$Course_Code'
//           AND IsActive='Yes'
//     ")->row();

    //         if (!$CourseRow) {
//             echo "Invalid Course";
//             exit;
//         }

    //         $Course = $CourseRow->Course;

    //         /* Data */
//         $list = $this->Reports_Model->Student_Monthly_Attendance_Report(
//             $CompanyCode,
//             $LocationCode,
//             $Department,
//             $Course_Type,
//             $Batch,
//             $Course,
//             $Section,
//             $Month,
//             $Year
//         );

    //         $fileName = "Student_Monthly_Attendance_{$Month}_{$Year}.xls";

    //         header("Content-Type: application/vnd.ms-excel");
//         header("Content-Disposition: attachment; filename=\"$fileName\"");
//         header("Pragma: no-cache");
//         header("Expires: 0");

    //         /* ===== STYLE ===== */
//         echo "
//     <style>
//         @page {
//             size: A4 landscape;
//             margin: 15mm;
//         }
//         table {
//             width: 100%;
//             border-collapse: collapse;
//             font-size: 10px;
//         }
//         th, td {
//             border: 1px solid #000;
//             padding: 4px;
//             text-align: center;
//         }
//         th {
//             background: #f2f2f2;
//             font-weight: bold;
//         }
//     </style>
//     ";

    //         echo "<table>";

    //         /* ===== COLLEGE NAME ===== */
//         echo "
//     <tr>
//         <td colspan='40' style='border:none;text-align:center;font-size:20px;font-weight:bold;'>
//             Annai Veilankanni's College of Arts & Science
//         </td>
//     </tr>";

    //         /* ===== TITLE ===== */
//         echo "
//     <tr>
//         <td colspan='40' style='border:none;text-align:center;font-size:14px;font-weight:bold;'>
//             Student Monthly Attendance Report
//         </td>
//     </tr>";

    //         echo "
// <tr>
//     <td colspan='40' style='border:none;text-align:center;font-size:13px;'>
//         <strong>Department :</strong> {$Department}
//     </td>
// </tr>";


    //         /* ===== MONTH ===== */
//         echo "
//     <tr>
//         <td colspan='40' style='border:none;text-align:center;'>
//             <strong>Month :</strong> {$Month} {$Year}
//         </td>
//     </tr>";

    //         echo "<tr><td colspan='40' style='border:none;'>&nbsp;</td></tr>";

    //         /* ===== TABLE HEADER ===== */
//         echo "<tr>
//         <th>S.No</th>
//         <th>Roll No</th>
//         <th>Student Name</th>
//         <th>Semester</th>
//         <th>TLD</th>
//         <th>TPD</th>
//         <th>TD</th>";

    //         for ($d = 1; $d <= 31; $d++) {
//             echo "<th>D{$d}</th>";
//         }

    //         echo "</tr>";

    //         /* ===== DATA ===== */
//         $i = 1;
//         foreach ($list as $row) {

    //             echo "<tr>
//             <td>{$i}</td>
//             <td>{$row->Roll_No}</td>
//             <td>{$row->Student_Name}</td>
//             <td>{$row->Semester}</td>
//             <td>{$row->Total_Late}</td>       
//             <td>{$row->Total_Present}</td>     
//             <td>{$row->Working_Days}</td>";

    //             for ($d = 1; $d <= 31; $d++) {
//                 $key = 'D' . $d;
//                 $val = $row->$key ?? '';
//                 echo "<td>{$val}</td>";
//             }

    //             echo "</tr>";
//             $i++;
//         }

    //         echo "</table>";
//         exit;
//     }


    public function Student_Monthly_Attendance_Report_Excel()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Course_Type = $this->input->get('Course_Type');
        $Department = $this->input->get('Department');
        $Batch = $this->input->get('Batch');
        $Course_Code = $this->input->get('Course');
        $Section = $this->input->get('Section');
        $MonthInput = $this->input->get('Month');

        if (empty($Course_Type) || empty($Batch) || empty($Course_Code) || empty($Section) || empty($MonthInput)) {
            echo "Required parameters missing";
            exit;
        }

        $Year = date('Y', strtotime($MonthInput));
        $Month = date('F', strtotime($MonthInput));


        $CourseRow = $this->db->query("SELECT Course
        FROM Course_Mst
        WHERE Ccode='$CompanyCode'
        AND Lcode='$LocationCode'
        AND Course_Code='$Course_Code'
        AND IsActive='Yes'
    ")->row();

        if (!$CourseRow) {
            echo "Invalid Course";
            exit;
        }

        $Course = $CourseRow->Course;

        /* Data */
        $list = $this->Reports_Model->Student_Monthly_Attendance_Report(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Section,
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
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $sheet->mergeCells('A1:AL1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:AL2');
        $sheet->setCellValue('A2', "Student Monthly Attendance Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A3:AL3');
        $sheet->setCellValue('A3', "Department : {$Department}");
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A4:AL4');
        $sheet->setCellValue('A4', "Batch : {$Batch} | Course : {$Course} | Section : {$Section}");
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A5:AL5');
        $sheet->setCellValue('A5', "Month : {$Month} {$Year}");
        $sheet->getStyle('A5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* ================= HEADER ================= */

        $rowNumber = 7;

        $headers = [
            'S.No',
            'Roll No',
            'Student Name',
            'Semester',
            'TLD',
            'TPD',
            'TD'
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

            $col = 'A';

            $sheet->setCellValue($col++ . $rowNumber, $i++);
            $sheet->setCellValue($col++ . $rowNumber, $row->Roll_No);
            $sheet->setCellValue($col++ . $rowNumber, $row->Student_Name);
            $sheet->setCellValue($col++ . $rowNumber, $row->Semester);
            $sheet->setCellValue($col++ . $rowNumber, $row->Total_Late);
            $sheet->setCellValue($col++ . $rowNumber, $row->Total_Present);
            $sheet->setCellValue($col++ . $rowNumber, $row->Working_Days);

            for ($d = 1; $d <= 31; $d++) {

                $key = 'D' . $d;
                $val = $row->$key ?? '';

                $sheet->setCellValue($col++ . $rowNumber, $val);
            }

            $sheet->getStyle("A{$rowNumber}:AL{$rowNumber}")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $rowNumber++;
        }

        /* ================= AUTO WIDTH ================= */

        foreach (range('A', 'AL') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(7, 7);
        $sheet->getPageSetup()->setPrintArea("A1:AL{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Monthly Attendance Report Batch {$Batch} Class {$Course} Section {$Section} As on {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function Student_Semester_Attendance_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Course_Code = $this->input->post('Course_Code');
            $Section = $this->input->post('Section');
            $Semester = $this->input->post('Semester');

            if (
                !$Department || !$Course_Type || !$Batch ||
                !$Course_Code || !$Section || !$Semester
            ) {
                echo json_encode(['status' => false, 'message' => 'Required fields missing']);
                exit;
            }

            $CourseRow = $this->db->query(" SELECT Course 
            FROM Course_Mst
            WHERE Ccode='$CompanyCode'
              AND Lcode='$LocationCode'
              AND Course_Code='$Course_Code'
              AND IsActive='Yes'
        ")->row();

            if (!$CourseRow) {
                echo json_encode(['status' => false, 'message' => 'Invalid Course']);
                exit;
            }

            $Course = $CourseRow->Course;

            $Result = $this->Reports_Model->Student_Semester_Attendance_Report(
                $CompanyCode,
                $LocationCode,
                $Department,
                $Course_Type,
                $Batch,
                $Course,
                $Section,
                $Semester
            );

            echo json_encode(['status' => true, 'data' => $Result]);
            exit;
        }

        echo json_encode(['status' => false, 'message' => 'Session expired']);
    }


    public function Student_Semester_Attendance()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'Student Semester Attendance Report';
            $this->data['Login_User'] = $Session['UserRole'];
            $this->data['User_ID'] = $Session['UserName'];
            $this->data['Department'] = $Session['Department'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Semester_Attendance_Report', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }

    }


    // public function Student_Semester_Attendance_Report_Excel()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //         return;
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];

    //     $Department = $this->input->get('Department');
    //     $Course_Type = $this->input->get('Course_Type');
    //     $Batch = $this->input->get('Batch');
    //     $Course_Code = $this->input->get('Course_Code');
    //     $Section = $this->input->get('Section');
    //     $Semester = $this->input->get('Semester');

    //     if (
    //         empty($Department) || empty($Course_Type) || empty($Batch) ||
    //         empty($Course_Code) || empty($Section) || empty($Semester)
    //     ) {
    //         echo "Required parameters missing";
    //         exit;
    //     }

    //     /* ===== Course Name ===== */
    //     $CourseRow = $this->db->query("
    //     SELECT Course 
    //     FROM Course_Mst
    //     WHERE Ccode='$CompanyCode'
    //       AND Lcode='$LocationCode'
    //       AND Course_Code='$Course_Code'
    //       AND IsActive='Yes'
    // ")->row();

    //     if (!$CourseRow) {
    //         echo "Invalid Course";
    //         exit;
    //     }

    //     $Course = $CourseRow->Course;

    //     /* ===== DATA ===== */
    //     $list = $this->Reports_Model->Student_Semester_Attendance_Report(
    //         $CompanyCode,
    //         $LocationCode,
    //         $Department,
    //         $Course_Type,
    //         $Batch,
    //         $Course,
    //         $Section,
    //         $Semester
    //     );

    //     $fileName = "Student_Semester_Attendance_{$Semester}.xls";

    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     /* ===== STYLE ===== */
    //     echo "
    // <style>
    //     table {
    //         width: 100%;
    //         border-collapse: collapse;
    //         font-size: 11px;
    //     }
    //     th, td {
    //         border: 1px solid #000;
    //         padding: 4px;
    //         text-align: center;
    //     }
    //     th {
    //         background: #f2f2f2;
    //         font-weight: bold;
    //     }
    // </style>";

    //     echo "<table>";

    //     /* ===== COLLEGE NAME ===== */
    //     echo "
    // <tr>
    //     <td colspan='11' style='border:none;text-align:center;font-size:18px;font-weight:bold;'>
    //         Annai Veilankanni's College of Arts & Science
    //     </td>
    // </tr>";

    //     /* ===== TITLE ===== */
    //     echo "
    // <tr>
    //     <td colspan='11' style='border:none;text-align:center;font-size:14px;font-weight:bold;'>
    //         Student Semester Attendance Report
    //     </td>
    // </tr>";

    //     /* ===== FILTER INFO ===== */
    //     echo "
    // <tr>
    //     <td colspan='11' style='border:none;text-align:center;'>
    //         <strong>Course :</strong> {$Course} |
    //         <strong>Semester :</strong> {$Semester} |
    //         <strong>Section :</strong> {$Section}
    //     </td>
    // </tr>";

    //     echo "<tr><td colspan='11' style='border:none;'>&nbsp;</td></tr>";

    //     /* ===== HEADER ===== */
    //     echo "<tr>
    //     <th>S.No</th>
    //     <th>Roll No</th>
    //     <th>Student ID</th>
    //     <th>Student Name</th>
    //     <th>Course</th>
    //     <th>Section</th>
    //     <th>Semester</th>
    //     <th>Total Leave</th>
    //     <th>Total Present</th>
    //     <th>Total Days</th>
    //     <th>Attendance %</th>
    // </tr>";

    //     /* ===== DATA ===== */
    //     $i = 1;
    //     foreach ($list as $row) {

    //         echo "<tr>
    //         <td>{$i}</td>
    //         <td>{$row->Roll_No}</td>
    //         <td>{$row->Student_ID}</td>
    //         <td>{$row->Student_Name}</td>
    //         <td>{$row->Course}</td>
    //         <td>{$row->Section}</td>
    //         <td>{$row->Semester}</td>
    //         <td>{$row->Total_Leave_Taken}</td>
    //         <td>{$row->Total_Present_Day}</td>
    //         <td>{$row->Total_Day}</td>
    //         <td>{$row->Attendance_Percentage}</td>
    //     </tr>";

    //         $i++;
    //     }

    //     echo "</table>";
    //     exit;
    // }



    public function Student_Semester_Attendance_Report_Excel()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->get('Department');
        $Course_Type = $this->input->get('Course_Type');
        $Batch = $this->input->get('Batch');
        $Course_Code = $this->input->get('Course_Code');
        $Section = $this->input->get('Section');
        $Semester = $this->input->get('Semester');

        if (
            empty($Department) || empty($Course_Type) || empty($Batch) ||
            empty($Course_Code) || empty($Section) || empty($Semester)
        ) {
            echo "Required parameters missing";
            exit;
        }

        /* ===== Course Name ===== */

        $CourseRow = $this->db->query("
        SELECT Course 
        FROM Course_Mst
        WHERE Ccode='$CompanyCode'
        AND Lcode='$LocationCode'
        AND Course_Code='$Course_Code'
        AND IsActive='Yes'
    ")->row();

        if (!$CourseRow) {
            echo "Invalid Course";
            exit;
        }

        $Course = $CourseRow->Course;

        /* ===== DATA ===== */

        $list = $this->Reports_Model->Student_Semester_Attendance_Report(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Section,
            $Semester
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        /* ================= TITLE ================= */

        $sheet->mergeCells('A1:K1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue('A2', "Student Semester Attendance Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A3:K3');
        $sheet->setCellValue('A3', "Department : {$Department}");
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A4:K4');
        $sheet->setCellValue('A4', "Batch : {$Batch} | Course : {$Course} | Section : {$Section} | Semester : {$Semester}");
        $sheet->getStyle('A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* ================= HEADER ================= */

        $rowNumber = 6;

        $headers = [
            'S.No',
            'Roll No',
            'Student ID',
            'Student Name',
            'Course',
            'Section',
            'Semester',
            'Total Leave',
            'Total Present',
            'Total Days',
            'Attendance %'
        ];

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

            $sheet->setCellValue('A' . $rowNumber, $i++);
            $sheet->setCellValue('B' . $rowNumber, $row->Roll_No);
            $sheet->setCellValue('C' . $rowNumber, $row->Student_ID);
            $sheet->setCellValue('D' . $rowNumber, $row->Student_Name);
            $sheet->setCellValue('E' . $rowNumber, $row->Course);
            $sheet->setCellValue('F' . $rowNumber, $row->Section);
            $sheet->setCellValue('G' . $rowNumber, $row->Semester);
            $sheet->setCellValue('H' . $rowNumber, $row->Total_Leave_Taken);
            $sheet->setCellValue('I' . $rowNumber, $row->Total_Present_Day);
            $sheet->setCellValue('J' . $rowNumber, $row->Total_Day);
            $sheet->setCellValue('K' . $rowNumber, $row->Attendance_Percentage);

            $sheet->getStyle("A{$rowNumber}:K{$rowNumber}")
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $rowNumber++;
        }

        /* ================= AUTO WIDTH ================= */

        foreach (range('A', 'K') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(6, 6);
        $sheet->getPageSetup()->setPrintArea("A1:K{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Student Semester Attendance Report Batch {$Batch} Class {$Course} Section {$Section} Semester {$Semester} As on {$date} {$time}.xlsx";


        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function Concession_Amount_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Concession Amount Report';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Concession_Amount_Report', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }


    public function Get_Concession_Amount_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || empty($Session['IsOnLogin'])) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course = $this->input->post('Course');
        $Semester = $this->input->post('Semester');
        $Section = $this->input->post('Section');

        $list = $this->Reports_Model->Get_Concession_Amount_Report(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Semester,
            $Section
        );

        echo json_encode([
            'status' => !empty($list),
            'data' => $list
        ]);
    }


    // public function Concession_Fees_Report_Excel()
    // {
    //     $Session = $this->session->userdata('sess_array');
    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //         return;
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];

    //     $Department = $this->input->get('Department');
    //     $Course_Type = $this->input->get('Course_Type');
    //     $Batch = $this->input->get('Batch');
    //     $Course = $this->input->get('Course');
    //     $Semester = $this->input->get('Semester');
    //     $Section = $this->input->get('Section');

    //     $data = $this->Reports_Model->Get_Concession_Amount_Report(
    //         $CompanyCode,
    //         $LocationCode,
    //         $Department,
    //         $Course_Type,
    //         $Batch,
    //         $Course,
    //         $Semester,
    //         $Section
    //     );

    //     /* ================= EXCEL HEADERS ================= */
    //     $fileName = "Concession_Fees_Report_{$Batch}.xls";
    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     echo "<table width='100%' cellspacing='0' cellpadding='4'>";

    //     /* ================= MAIN HEADING ================= */
    //     echo "
    // <tr>
    //     <td colspan='12' style='text-align:center;font-size:20px;font-weight:bold;border:none;'>
    //         Annai Velankanni's College of Arts & Science
    //     </td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='12' style='text-align:center;font-size:14px;font-weight:bold;border:none;'>
    //         Concession Amount Report
    //     </td>
    // </tr>";

    //     /* ================= FILTER INFO ================= */
    //     echo "
    // <tr>
    //     <td colspan='6' style='border:none;text-align:left;'>
    //         <strong>Department:</strong> {$Department}
    //     </td>
    //     <td colspan='6' style='border:none;text-align:right;'>
    //         <strong>Batch:</strong> {$Batch}
    //     </td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='6' style='border:none;text-align:left;'>
    //         <strong>Course:</strong> {$Course}
    //     </td>
    //     <td colspan='6' style='border:none;text-align:right;'>
    //         <strong>Semester:</strong> {$Semester}
    //     </td>
    // </tr>";

    //     echo "<tr><td colspan='12' style='border:none;'>&nbsp;</td></tr>";

    //     /* ================= TABLE HEADER ================= */
    //     echo "
    // <tr style='font-weight:bold;background:#f2f2f2;'>
    //     <th style='border:1px solid #000;'>S.No</th>
    //     <th style='border:1px solid #000;'>Roll No</th>
    //     <th style='border:1px solid #000;'>Student ID</th>
    //     <th style='border:1px solid #000;'>Student Name</th>
    //     <th style='border:1px solid #000;'>Department</th>
    //     <th style='border:1px solid #000;'>Course</th>
    //     <th style='border:1px solid #000;'>Semester</th>
    //     <th style='border:1px solid #000;'>Section</th>
    //     <th style='border:1px solid #000;'>Fees Type</th>
    //     <th style='border:1px solid #000;'>Concession Amount</th>
    //     <th style='border:1px solid #000;'>Paid Amount</th>
    //     <th style='border:1px solid #000;'>Pending Amount</th>
    // </tr>";

    //     /* ================= DATA ================= */
    //     $i = 1;
    //     foreach ($data as $row) {

    //         echo "
    //     <tr>
    //         <td style='border:1px solid #000;'>{$i}</td>
    //         <td style='border:1px solid #000;'>{$row->Roll_No}</td>
    //         <td style='border:1px solid #000;'>{$row->Student_ID}</td>
    //         <td style='border:1px solid #000;'>{$row->Student_Name}</td>
    //         <td style='border:1px solid #000;'>{$row->Department}</td>
    //         <td style='border:1px solid #000;'>{$row->Course}</td>
    //         <td style='border:1px solid #000;'>{$row->Semester}</td>
    //         <td style='border:1px solid #000;'>{$row->Section}</td>
    //         <td style='border:1px solid #000;'>{$row->Fees_Type}</td>
    //         <td style='border:1px solid #000;text-align:right;'>{$row->Concession_Amount}</td>
    //         <td style='border:1px solid #000;text-align:right;'>{$row->Paid_Amount}</td>
    //         <td style='border:1px solid #000;text-align:right;'>{$row->Pending_Amount}</td>
    //     </tr>";

    //         $i++;
    //     }

    //     echo "</table>";
    //     exit;
    // }




    public function Concession_Fees_Report_Excel()
    {
        $Session = $this->session->userdata('sess_array');
        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->get('Department');
        $Course_Type = $this->input->get('Course_Type');
        $Batch = $this->input->get('Batch');
        $Course = $this->input->get('Course');
        $Semester = $this->input->get('Semester');
        $Section = $this->input->get('Section');

        $data = $this->Reports_Model->Get_Concession_Amount_Report(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Semester,
            $Section
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= A4 PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getPageSetup()->setFitToWidth(1);

        /* ================= TITLE ================= */
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $sheet->mergeCells('A1:L1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:L2');
        $sheet->setCellValue('A2', "Concession Amount Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A3', "Department : " . $Department);
        $sheet->setCellValue('F3', "Batch : " . $Batch);
        $sheet->setCellValue('J3', "Generated On : " . date('d-m-Y h:i A'));

        $sheet->setCellValue('A4', "Course : " . $Course);
        $sheet->setCellValue('F4', "Semester : " . $Semester);
        $sheet->setCellValue('J4', "Section : " . $Section);

        /* ================= TABLE HEADER ================= */

        $rowNumber = 6;

        $headers = [
            'S.No',
            'Roll No',
            'Student ID',
            'Student Name',
            'Department',
            'Course',
            'Semester',
            'Section',
            'Fees Type',
            'Concession Amount',
            'Paid Amount',
            'Pending Amount'
        ];

        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, $header);

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $sheet->getStyle($col . $rowNumber)
                ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $col++;
        }

        /* ================= DATA ================= */

        $rowNumber++;
        $dataStartRow = $rowNumber;

        $i = 1;

        $totalConcession = 0;
        $totalPaid = 0;
        $totalPending = 0;

        foreach ($data as $row) {

            $sheet->setCellValue('A' . $rowNumber, $i++);
            $sheet->setCellValue('B' . $rowNumber, $row->Roll_No);
            $sheet->setCellValue('C' . $rowNumber, $row->Student_ID);
            $sheet->setCellValue('D' . $rowNumber, $row->Student_Name);
            $sheet->setCellValue('E' . $rowNumber, $row->Department);
            $sheet->setCellValue('F' . $rowNumber, $row->Course);
            $sheet->setCellValue('G' . $rowNumber, $row->Semester);
            $sheet->setCellValue('H' . $rowNumber, $row->Section);
            $sheet->setCellValue('I' . $rowNumber, $row->Fees_Type);
            $sheet->setCellValue('J' . $rowNumber, $row->Concession_Amount);
            $sheet->setCellValue('K' . $rowNumber, $row->Paid_Amount);
            $sheet->setCellValue('L' . $rowNumber, $row->Pending_Amount);

            $totalConcession += $row->Concession_Amount;
            $totalPaid += $row->Paid_Amount;
            $totalPending += $row->Pending_Amount;

            $sheet->getStyle("A{$rowNumber}:L{$rowNumber}")
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $rowNumber++;
        }

        /* ================= EMPTY ROW ================= */

        $rowNumber++;

        /* ================= TOTAL ROW ================= */

        $sheet->setCellValue('I' . $rowNumber, "Total");

        $sheet->setCellValue('J' . $rowNumber, $totalConcession);
        $sheet->setCellValue('K' . $rowNumber, $totalPaid);
        $sheet->setCellValue('L' . $rowNumber, $totalPending);

        $sheet->getStyle("I{$rowNumber}:L{$rowNumber}")
            ->getFont()->setBold(true);

        $sheet->getStyle("I{$rowNumber}:L{$rowNumber}")
            ->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        /* ================= FORMAT ================= */

        $sheet->getStyle("J{$dataStartRow}:L{$rowNumber}")
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        foreach (range('A', 'L') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT SETTINGS ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(6, 6);
        $sheet->getPageSetup()->setPrintArea("A1:L{$rowNumber}");

        /* ================= FILE DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Concession Amount Report Batch {$Batch} Class {$Course} Section {$Section} {$Semester} As on {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function Print_Pdf()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $this->data['Cash_Collecter'] = $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Transaction_ID = $this->uri->segment(3);

            $this->data['Receipt'] = $Transaction_ID = $this->Reports_Model->Transaction_ID($CompanyCode, $LocationCode, $Transaction_ID);

            $this->load->view('Reports/Payment_Receipt_Print', $this->data);

        } else {
            redirect(base_url());
        }
    }

    public function Student_Status_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Concession Amount Report';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Student_Status_Report', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }

    public function Get_All_Student_List_Admin()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Status = $this->input->post('Status');

            $data = $this->Reports_Model->Get_All_Student_List(
                $CompanyCode,
                $LocationCode,
                $Department,
                $Course_Type,
                $Batch,
                $Status
            );

            if ($data != 0) {
                echo json_encode([
                    "status" => true,
                    "data" => $data
                ]);
            } else {
                echo json_encode([
                    "status" => false,
                    "data" => []
                ]);
            }

        } else {
            redirect(base_url());
        }
    }


    //     public function Student_Status_Excel()
//     {
//         $Session = $this->session->userdata('sess_array');

    //         if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
//             redirect(base_url());
//             return;
//         }

    //         $CompanyCode = $Session['Ccode'];
//         $LocationCode = $Session['Lcode'];

    //         $Department = $this->input->get('Department');
//         $Course_Type = $this->input->get('Course_Type');
//         $Batch = $this->input->get('Batch');
//         $Status = $this->input->get('Status');

    //         $list = $this->Reports_Model->Get_All_Student_List(
//             $CompanyCode,
//             $LocationCode,
//             $Department,
//             $Course_Type,
//             $Batch,
//             $Status
//         );

    //         $fileName = "Student_List_" . date('d-m-Y') . ".xls";

    //         header("Content-Type: application/vnd.ms-excel");
//         header("Content-Disposition: attachment; filename=\"$fileName\"");
//         header("Pragma: no-cache");
//         header("Expires: 0");

    //         echo "<table border='1'>";

    //         /* ===== Heading ===== */

    //         echo "
//     <tr>
//         <td colspan='10' style='text-align:center;font-size:18px;font-weight:bold;'>
//             Annai Velankanni's College of Arts & Science
//         </td>
//     </tr>";

    //         echo "
//     <tr>
//         <td colspan='10' style='text-align:center;font-weight:bold;'>
//             Student List Report
//         </td>
//     </tr>";

    //         echo "
//     <tr>
//         <td colspan='5'><strong>Department:</strong> " . ($Department ?? '') . "</td>
//         <td colspan='5' style='text-align:right;'>
//             <strong>Generated On:</strong> " . date('d-m-Y h:i A') . "
//         </td>
//     </tr>";

    //         echo "<tr><td colspan='10'>&nbsp;</td></tr>";

    //         /* ===== Table Header ===== */

    //         echo "
// <tr style='font-weight:bold;background:#f2f2f2;'>
//     <th>S.No</th>
//     <th>Application No</th>
//     <th>Admission No</th>
//     <th>Roll No</th>
//     <th>Name</th>
//     <th>Course</th>
//     <th>Batch</th>
//     <th>Aadhaar No</th>
//     <th>Mobile No</th>
//     <th>Email</th>
// </tr>";

    //         $i = 1;

    //         if (!empty($list)) {
//             foreach ($list as $row) {

    //                 echo "
//         <tr>
//             <td>{$i}</td>
//             <td>" . ($row->Application_No ?? '') . "</td>
//             <td>" . ($row->Admission_No ?? '') . "</td>
//             <td>" . ($row->Roll_No ?? '') . "</td>
//             <td>" . ($row->Name ?? '') . "</td>
//             <td>" . ($row->Course ?? '') . "</td>
//             <td>" . ($row->Batch ?? '') . "</td>
//             <td style=\"mso-number-format:'\\@';\">" . ($row->Aadhaar_No ?? '') . "</td>
//             <td style=\"mso-number-format:'\\@';\">" . ($row->Student_Mobile ?? '') . "</td>
//             <td>" . ($row->Student_Email ?? '') . "</td>
//         </tr>";

    //                 $i++;
//             }
//         } else {

    //             echo "
//     <tr>
//         <td colspan='10' style='text-align:center;'>No Records Found</td>
//     </tr>";
//         }

    //         echo "</table>";
//         exit;



    //     }



    public function Student_Status_Excel()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->get('Department');
        $Course_Type = $this->input->get('Course_Type');
        $Batch = $this->input->get('Batch');
        $Status = $this->input->get('Status');

        $list = $this->Reports_Model->Get_All_Student_List(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Status
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getPageSetup()->setFitToWidth(1);

        /* ================= TITLE ================= */
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $sheet->mergeCells('A1:J1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:J2');
        $sheet->setCellValue('A2', "Student List Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* ================= FILTER DETAILS ================= */

        $sheet->setCellValue('A3', "Department : " . $Department);
        $sheet->setCellValue('E3', "Batch : " . $Batch);
        $sheet->setCellValue('H3', "Status : " . $Status);

        $sheet->setCellValue('I4', "Generated On : " . date('d-m-Y h:i A'));

        /* ================= TABLE HEADER ================= */

        $rowNumber = 6;

        $headers = [
            'S.No',
            'Application No',
            'Admission No',
            'Roll No',
            'Name',
            'Course',
            'Batch',
            'Aadhaar No',
            'Mobile No',
            'Email'
        ];

        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, $header);

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $sheet->getStyle($col . $rowNumber)
                ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $col++;
        }

        /* ================= DATA ================= */

        $rowNumber++;
        $dataStartRow = $rowNumber;

        $i = 1;

        if (!empty($list)) {

            foreach ($list as $row) {

                $sheet->setCellValue('A' . $rowNumber, $i++);
                $sheet->setCellValue('B' . $rowNumber, $row->Application_No);
                $sheet->setCellValue('C' . $rowNumber, $row->Admission_No);
                $sheet->setCellValue('D' . $rowNumber, $row->Roll_No);
                $sheet->setCellValue('E' . $rowNumber, $row->Name);
                $sheet->setCellValue('F' . $rowNumber, $row->Course);
                $sheet->setCellValue('G' . $rowNumber, $row->Batch);

                $sheet->setCellValueExplicit(
                    'H' . $rowNumber,
                    $row->Aadhaar_No,
                    \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                );

                $sheet->setCellValueExplicit(
                    'I' . $rowNumber,
                    $row->Student_Mobile,
                    \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                );

                $sheet->setCellValue('J' . $rowNumber, $row->Student_Email);

                $sheet->getStyle("A{$rowNumber}:J{$rowNumber}")
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $rowNumber++;
            }

        } else {

            $sheet->mergeCells("A{$rowNumber}:J{$rowNumber}");
            $sheet->setCellValue("A{$rowNumber}", "No Records Found");
            $sheet->getStyle("A{$rowNumber}")
                ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        $dataEndRow = $rowNumber - 1;

        /* ================= COLUMN AUTO SIZE ================= */

        foreach (range('A', 'J') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT SETTINGS ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(6, 6);
        $sheet->getPageSetup()->setPrintArea("A1:J{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Student Status Report {$Batch} {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
    public function Student_Admission_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Concession Amount Report';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Student_Admission_Report', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }


    public function Get_Admission_Date_Wise_Students_Admin()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Admission_Date = $this->input->post('Admission_Date');

            if (empty($Admission_Date)) {
                echo json_encode([
                    "status" => false,
                    "message" => "Please select Admission Date",
                    "data" => []
                ]);
                return;
            }

            $data = $this->Reports_Model->Get_Admission_Date_Wise_Students(
                $CompanyCode,
                $LocationCode,
                $Department,
                $Course_Type,
                $Batch,
                $Admission_Date
            );

            if ($data != 0) {
                echo json_encode([
                    "status" => true,
                    "data" => $data
                ]);
            } else {
                echo json_encode([
                    "status" => false,
                    "data" => []
                ]);
            }

        } else {
            redirect(base_url());
        }
    }


    // public function Admission_Details_Excel()
    // {
    //     $Session = $this->session->userdata('sess_array');

    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //         return;
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];

    //     $Department = $this->input->get('Department');
    //     $Course_Type = $this->input->get('Course_Type');
    //     $Batch = $this->input->get('Batch');
    //     $Admission_Date = $this->input->get('Admission_Date');

    //     $list = $this->Reports_Model->Get_Admission_Date_Wise_Students(
    //         $CompanyCode,
    //         $LocationCode,
    //         $Department,
    //         $Course_Type,
    //         $Batch,
    //         $Admission_Date
    //     );

    //     $fileName = "Admission_Details_" . date('d-m-Y') . ".xls";

    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     echo "<table border='1'>";

    //     echo "
    // <tr>
    //     <td colspan='11' style='text-align:center;font-size:18px;font-weight:bold;'>
    //         Annai Veilankanni's College of Arts & Science
    //     </td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='11' style='text-align:center;font-weight:bold;'>
    //         Admission Details Report
    //     </td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='6'><strong>Department:</strong> $Department</td>
    //     <td colspan='5' style='text-align:right;'>
    //         <strong>Generated On:</strong> " . date('d-m-Y h:i A') . "
    //     </td>
    // </tr>";

    //     echo "<tr><td colspan='11'>&nbsp;</td></tr>";

    //     /* ===== Header Row ===== */

    //     echo "
    // <tr style='font-weight:bold;background:#f2f2f2;'>
    //     <th>S.No</th>
    //     <th>Application Number</th>
    //     <th>Admission Number</th>
    //     <th>Roll No</th>
    //     <th>Name</th>
    //     <th>Department</th>
    //     <th>Course With Year & Section</th>
    //     <th>Batch</th>
    //     <th>Aadhar Card No</th>
    //     <th>Mobile No</th>
    //     <th>Email Id</th>
    // </tr>";

    //     $i = 1;

    //     if (!empty($list)) {

    //         foreach ($list as $row) {

    //             echo "
    //     <tr>
    //         <td>{$i}</td>
    //         <td>" . ($row->Application_No ?? '') . "</td>
    //         <td>" . ($row->Admission_No ?? '') . "</td>
    //         <td>" . ($row->Roll_No ?? '') . "</td>
    //         <td>" . ($row->Name ?? '') . "</td>
    //         <td>" . ($row->Department ?? '') . "</td>
    //         <td>" . ($row->Course ?? '') . "</td>
    //         <td>" . ($row->Batch ?? '') . "</td>
    //         <td style=\"mso-number-format:'\\@';\">" . ($row->Aadhaar_No ?? '') . "</td>
    //         <td style=\"mso-number-format:'\\@';\">" . ($row->Student_Mobile ?? '') . "</td>
    //         <td>" . ($row->Student_Email ?? '') . "</td>
    //     </tr>";

    //             $i++;
    //         }

    //     } else {

    //         echo "
    // <tr>
    //     <td colspan='11' style='text-align:center;'>No Records Found</td>
    // </tr>";
    //     }

    //     echo "</table>";
    //     exit;
    // }



    public function Admission_Details_Excel()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->get('Department');
        $Course_Type = $this->input->get('Course_Type');
        $Batch = $this->input->get('Batch');
        $Admission_Date = $this->input->get('Admission_Date');

        $list = $this->Reports_Model->Get_Admission_Date_Wise_Students(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Admission_Date
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getPageSetup()->setFitToWidth(1);

        /* ================= TITLE ================= */
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}
        $sheet->mergeCells('A1:K1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue('A2', "Admission Details Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A3', "Department : " . $Department);
        $sheet->setCellValue('H3', "Generated On : " . date('d-m-Y h:i A'));

        /* ================= HEADER ================= */

        $headers = [
            'S.No',
            'Application Number',
            'Admission Number',
            'Roll No',
            'Name',
            'Department',
            'Course With Year & Section',
            'Batch',
            'Aadhar Card No',
            'Mobile No',
            'Email Id'
        ];

        $rowNumber = 5;
        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, $header);

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $sheet->getStyle($col . $rowNumber)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $col++;
        }

        /* ================= DATA ================= */

        $rowNumber++;
        $i = 1;

        if (!empty($list)) {

            foreach ($list as $row) {

                $sheet->setCellValue('A' . $rowNumber, $i++);
                $sheet->setCellValue('B' . $rowNumber, $row->Application_No ?? '');
                $sheet->setCellValue('C' . $rowNumber, $row->Admission_No ?? '');
                $sheet->setCellValue('D' . $rowNumber, $row->Roll_No ?? '');
                $sheet->setCellValue('E' . $rowNumber, $row->Name ?? '');
                $sheet->setCellValue('F' . $rowNumber, $row->Department ?? '');
                $sheet->setCellValue('G' . $rowNumber, $row->Course ?? '');
                $sheet->setCellValue('H' . $rowNumber, $row->Batch ?? '');

                /* Aadhaar number text format */
                $sheet->setCellValueExplicit(
                    'I' . $rowNumber,
                    $row->Aadhaar_No ?? '',
                    \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                );

                /* Mobile number text format */
                $sheet->setCellValueExplicit(
                    'J' . $rowNumber,
                    $row->Student_Mobile ?? '',
                    \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                );

                $sheet->setCellValue('K' . $rowNumber, $row->Student_Email ?? '');

                $sheet->getStyle('A' . $rowNumber . ':K' . $rowNumber)
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $rowNumber++;
            }

        } else {

            $sheet->mergeCells('A' . $rowNumber . ':K' . $rowNumber);
            $sheet->setCellValue('A' . $rowNumber, "No Records Found");
            $sheet->getStyle('A' . $rowNumber)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        /* ================= COLUMN AUTO SIZE ================= */

        foreach (range('A', 'K') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(5, 5);
        $sheet->getPageSetup()->setPrintArea("A1:K{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Admission Details {$Batch} As on {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$fileName\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function Student_Concession_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Concession Amount Report';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Concession_Report', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }


    public function Get_Scholarship_Type()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Scholarship_List = $this->Reports_Model->Get_Scholarship_Type(
                $CompanyCode,
                $LocationCode
            );

            echo json_encode([
                'status' => true,
                'data' => $Scholarship_List
            ]);
            exit;
        }

        echo json_encode(['status' => false, 'data' => []]);
    }

    public function Get_Scholarship_Student_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');
            $Semester = $this->input->post('Semester');
            $Scholarship_Type = $this->input->post('Scholorship_Type');

            $Student_List = $this->Reports_Model->Get_Scholarship_Student_List(
                $CompanyCode,
                $LocationCode,
                $Department,
                $Course_Type,
                $Batch,
                $Semester,
                $Scholarship_Type
            );

            echo json_encode([
                'status' => true,
                'data' => $Student_List
            ]);
            exit;
        }

        echo json_encode(['status' => false, 'data' => []]);
    }

    // public function Concession_Report_Excel()
    // {
    //     $Session = $this->session->userdata('sess_array');

    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //         return;
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];

    //     $Department = $this->input->get('Department');
    //     $Course_Type = $this->input->get('Course_Type');
    //     $Batch = $this->input->get('Batch');
    //     $Semester = $this->input->get('Semester');
    //     $Scholarship_Type = $this->input->get('Scholorship_Type');

    //     $list = $this->Reports_Model->Get_Scholarship_Student_List(
    //         $CompanyCode,
    //         $LocationCode,
    //         $Department,
    //         $Course_Type,
    //         $Batch,
    //         $Semester,
    //         $Scholarship_Type
    //     );

    //     $fileName = "Concession_Report_" . date('d-m-Y') . ".xls";

    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     echo "<table border='1' style='border-collapse:collapse;width:100%;'>";

    //     /* ===== College Heading ===== */

    //     echo "
    // <tr>
    //     <td colspan='10' style='text-align:center;font-size:18px;font-weight:bold;padding:10px;'>
    //         Annai Veilankanni's College of Arts & Science
    //     </td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='10' style='text-align:center;font-weight:bold;padding:6px;'>
    //         Student Concession Report
    //     </td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='5'><strong>Department:</strong> $Department</td>
    //     <td colspan='5' style='text-align:right;'>
    //         <strong>Generated On:</strong> " . date('d-m-Y h:i A') . "
    //     </td>
    // </tr>";

    //     echo "<tr><td colspan='10'>&nbsp;</td></tr>";

    //     /* ===== Header Row ===== */

    //     echo "
    // <tr style='font-weight:bold;background:#f2f2f2;text-align:center;'>
    //     <th>S.No</th>
    //     <th>Roll Number</th>
    //     <th>Std ID</th>
    //     <th>Name</th>
    //     <th>Course</th>
    //     <th>Scholar Ship Type</th>
    //     <th>Department</th>
    //     <th>Concession Semester</th>
    //     <th>Remark</th>
    //     <th>Concession Amount</th>
    // </tr>";

    //     $i = 1;

    //     if (!empty($list)) {
    //         foreach ($list as $row) {

    //             echo "
    //         <tr>
    //             <td>{$i}</td>
    //             <td>" . htmlspecialchars($row->Roll_No ?? '') . "</td>
    //             <td>" . htmlspecialchars($row->Student_ID ?? '') . "</td>
    //             <td>" . htmlspecialchars($row->Name ?? '') . "</td>
    //             <td>" . htmlspecialchars($row->Course ?? '') . "</td>
    //             <td>" . htmlspecialchars($row->Scholarship_Type ?? '') . "</td>
    //             <td>" . htmlspecialchars($row->Department ?? '') . "</td>
    //             <td>" . htmlspecialchars($row->Semester ?? '') . "</td>
    //             <td>" . htmlspecialchars($row->Remarks ?? '') . "</td>
    //             <td style='text-align:right;'>" . number_format($row->Concession_Amount ?? 0, 2) . "</td>
    //         </tr>";

    //             $i++;
    //         }
    //     } else {
    //         echo "
    //     <tr>
    //         <td colspan='10' style='text-align:center;'>No Records Found</td>
    //     </tr>";
    //     }

    //     echo "</table>";
    //     exit;
    // }


    public function Concession_Report_Excel()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->get('Department');
        $Course_Type = $this->input->get('Course_Type');
        $Batch = $this->input->get('Batch');
        $Semester = $this->input->get('Semester');
        $Scholarship_Type = $this->input->get('Scholorship_Type');

        $list = $this->Reports_Model->Get_Scholarship_Student_List(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Semester,
            $Scholarship_Type
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getPageSetup()->setFitToWidth(1);
$CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}

/* ================= TITLE ================= */

        $sheet->mergeCells('A1:J1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:J2');
        $sheet->setCellValue('A2', "Student Concession Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A3', "Department : " . $Department);
        $sheet->setCellValue('H3', "Generated On : " . date('d-m-Y h:i A'));

        /* ================= HEADER ================= */

        $headers = [
            'S.No',
            'Roll Number',
            'Student ID',
            'Name',
            'Course',
            'Scholarship Type',
            'Department',
            'Concession Semester',
            'Remark',
            'Concession Amount'
        ];

        $rowNumber = 5;
        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, $header);

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $sheet->getStyle($col . $rowNumber)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $col++;
        }

        /* ================= DATA ================= */

        $rowNumber++;
        $i = 1;

        if (!empty($list)) {

            foreach ($list as $row) {

                $sheet->setCellValue('A' . $rowNumber, $i++);
                $sheet->setCellValue('B' . $rowNumber, $row->Roll_No ?? '');


                $sheet->setCellValueExplicit(
                    'C' . $rowNumber,
                    $row->Student_ID ?? '',
                    \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                );

                $sheet->setCellValue('D' . $rowNumber, $row->Name ?? '');
                $sheet->setCellValue('E' . $rowNumber, $row->Course ?? '');
                $sheet->setCellValue('F' . $rowNumber, $row->Scholarship_Type ?? '');
                $sheet->setCellValue('G' . $rowNumber, $row->Department ?? '');
                $sheet->setCellValue('H' . $rowNumber, $row->Semester ?? '');
                $sheet->setCellValue('I' . $rowNumber, $row->Remarks ?? '');
                $sheet->setCellValue('J' . $rowNumber, $row->Concession_Amount ?? 0);

                $sheet->getStyle('A' . $rowNumber . ':J' . $rowNumber)
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $rowNumber++;
            }

        } else {

            $sheet->mergeCells('A' . $rowNumber . ':J' . $rowNumber);
            $sheet->setCellValue('A' . $rowNumber, "No Records Found");
            $sheet->getStyle('A' . $rowNumber)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        /* ================= FORMAT ================= */

        $sheet->getStyle("J6:J{$rowNumber}")
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        foreach (range('A', 'J') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(5, 5);
        $sheet->getPageSetup()->setPrintArea("A1:J{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Concession Report As on {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$fileName\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }



    public function Student_Scholarship_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Concession Amount Report';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Student_Scholarship_Report', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }

    public function Get_Government_Scholarship_Type()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Scholarship_List = $this->Reports_Model->Get_Government_Scholarship_Type(
                $CompanyCode,
                $LocationCode
            );

            echo json_encode([
                'status' => true,
                'data' => $Scholarship_List
            ]);
            exit;
        }

        echo json_encode(['status' => false, 'data' => []]);
    }


    public function Get_Charity_Scholarship_Type()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Scholarship_List = $this->Reports_Model->Get_Charity_Scholarship_Type(
                $CompanyCode,
                $LocationCode
            );

            echo json_encode([
                'status' => true,
                'data' => $Scholarship_List
            ]);
            exit;
        }

        echo json_encode(['status' => false, 'data' => []]);
    }


    public function Get_Management_Scholarship_Type()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Scholarship_List = $this->Reports_Model->Get_Management_Scholarship_Type(
                $CompanyCode,
                $LocationCode
            );

            echo json_encode([
                'status' => true,
                'data' => $Scholarship_List
            ]);
            exit;
        }

        echo json_encode(['status' => false, 'data' => []]);
    }

    public function Scholarship_Student_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Department = $this->input->post('Department');
            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');

            $Government_Scholarship = $this->input->post('Government_Scholarship');
            $Charity_Scholarship = $this->input->post('Charity_Scholarship');
            $Management_Scholarship = $this->input->post('Management_Scholarship');

            $data = $this->Reports_Model->Scholarship_Student_List(
                $CompanyCode,
                $LocationCode,
                $Department,
                $Course_Type,
                $Batch,
                $Government_Scholarship,
                $Charity_Scholarship,
                $Management_Scholarship
            );

            if ($data != 0) {
                echo json_encode([
                    "status" => true,
                    "data" => $data
                ]);
            } else {
                echo json_encode([
                    "status" => false,
                    "data" => []
                ]);
            }

        } else {
            redirect(base_url());
        }
    }


    // public function Scholarship_Student_Excel()
    // {
    //     $Session = $this->session->userdata('sess_array');

    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //         return;
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];

    //     $Department = $this->input->get('Department');
    //     $Course_Type = $this->input->get('Course_Type');
    //     $Batch = $this->input->get('Batch');

    //     $Government_Scholarship = $this->input->get('Government_Scholarship');
    //     $Charity_Scholarship = $this->input->get('Charity_Scholarship');
    //     $Management_Scholarship = $this->input->get('Management_Scholarship');

    //     $list = $this->Reports_Model->Scholarship_Student_List(
    //         $CompanyCode,
    //         $LocationCode,
    //         $Department,
    //         $Course_Type,
    //         $Batch,
    //         $Government_Scholarship,
    //         $Charity_Scholarship,
    //         $Management_Scholarship
    //     );

    //     $fileName = "Scholarship_Student_Report_" . date('d-m-Y') . ".xls";

    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     echo "<table border='1'>";

    //     echo "
    // <tr>
    //     <td colspan='10' style='text-align:center;font-size:18px;font-weight:bold;'>
    //         Annai Veilankanni's College of Arts & Science
    //     </td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='10' style='text-align:center;font-weight:bold;'>
    //         Scholarship Student Report
    //     </td>
    // </tr>";

    //     echo "
    // <tr>
    //     <td colspan='5'><strong>Department:</strong> $Department</td>
    //     <td colspan='5' style='text-align:right;'>
    //         <strong>Generated On:</strong> " . date('d-m-Y h:i A') . "
    //     </td>
    // </tr>";

    //     echo "<tr><td colspan='10'>&nbsp;</td></tr>";

    //     /* ===== Table Header ===== */

    //     echo "
    // <tr style='font-weight:bold;background:#f2f2f2;'>
    //     <th>S.No</th>
    //     <th>Roll Number</th>
    //     <th>Student ID</th>
    //     <th>Name</th>
    //     <th>Department</th>
    //     <th>Course</th>
    //     <th>Government Scholarship</th>
    //     <th>Management Scholarship</th>
    //     <th>Charity Scholarship</th>
    //     <th>Charity Amount</th>
    // </tr>";

    //     $i = 1;

    //     if (!empty($list)) {

    //         foreach ($list as $row) {

    //             echo "
    //         <tr>
    //             <td>{$i}</td>
    //             <td>" . ($row->Roll_No ?? '') . "</td>
    //             <td style=\"mso-number-format:'\\@';\">" . ($row->Student_ID ?? '') . "</td>
    //             <td>" . ($row->Name ?? '') . "</td>
    //             <td>" . ($row->Department ?? '') . "</td>
    //             <td>" . ($row->Course ?? '') . "</td>
    //             <td>" . ($row->Goverment_Scholarship ?? '') . "</td>
    //             <td>" . ($row->Management_Scholarship ?? '') . "</td>
    //             <td>" . ($row->Charity_Scholarship ?? '') . "</td>
    //             <td>" . number_format((float) ($row->Charity_Amount ?? 0), 2) . "</td>
    //         </tr>";

    //             $i++;
    //         }

    //     } else {

    //         echo "
    //     <tr>
    //         <td colspan='10' style='text-align:center;'>No Records Found</td>
    //     </tr>";
    //     }

    //     echo "</table>";
    //     exit;
    // }


    public function Scholarship_Student_Excel()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->get('Department');
        $Course_Type = $this->input->get('Course_Type');
        $Batch = $this->input->get('Batch');

        $Government_Scholarship = $this->input->get('Government_Scholarship');
        $Charity_Scholarship = $this->input->get('Charity_Scholarship');
        $Management_Scholarship = $this->input->get('Management_Scholarship');

        $list = $this->Reports_Model->Scholarship_Student_List(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Government_Scholarship,
            $Charity_Scholarship,
            $Management_Scholarship
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getPageSetup()->setFitToWidth(1);

        $CollegeName = '';

switch ($Session['Lcode']) {

    case 'AVCAS':
        $CollegeName = "Annai Veilankanni's College of Arts & Science";
        break;

    case 'AVCE':
        $CollegeName = "Annai Veilankanni's College of Education";
        break;

    case 'AVPC':
        $CollegeName = "Annai Veilankanni's Pharmacy College";
        break;

    case 'AVCN':
        $CollegeName = "Annai Veilankanni's College of Nursing";
        break;

    default:
        $CollegeName = "Annai Veilankanni's Institutions";
}

        $sheet->mergeCells('A1:J1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:J2');
        $sheet->setCellValue('A2', "Scholarship Student Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A3', "Department : " . $Department);
        $sheet->setCellValue('H3', "Generated On : " . date('d-m-Y h:i A'));

        /* ================= HEADER ================= */

        $headers = [
            'S.No',
            'Roll Number',
            'Student ID',
            'Name',
            'Department',
            'Course',
            'Government Scholarship',
            'Management Scholarship',
            'Charity Scholarship',
            'Charity Amount'
        ];

        $rowNumber = 5;
        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, $header);

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $col++;
        }

        /* ================= DATA ================= */

        $rowNumber++;
        $i = 1;

        if (!empty($list)) {

            foreach ($list as $row) {

                $sheet->setCellValue('A' . $rowNumber, $i++);

                $sheet->setCellValue('B' . $rowNumber, $row->Roll_No ?? '');

                /* Student ID text format */
                $sheet->setCellValueExplicit(
                    'C' . $rowNumber,
                    $row->Student_ID ?? '',
                    \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                );

                $sheet->setCellValue('D' . $rowNumber, $row->Name ?? '');
                $sheet->setCellValue('E' . $rowNumber, $row->Department ?? '');
                $sheet->setCellValue('F' . $rowNumber, $row->Course ?? '');
                $sheet->setCellValue('G' . $rowNumber, $row->Goverment_Scholarship ?? '');
                $sheet->setCellValue('H' . $rowNumber, $row->Management_Scholarship ?? '');
                $sheet->setCellValue('I' . $rowNumber, $row->Charity_Scholarship ?? '');
                $sheet->setCellValue('J' . $rowNumber, $row->Charity_Amount ?? 0);

                $sheet->getStyle('A' . $rowNumber . ':J' . $rowNumber)
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $rowNumber++;
            }

        } else {

            $sheet->mergeCells('A' . $rowNumber . ':J' . $rowNumber);
            $sheet->setCellValue('A' . $rowNumber, "No Records Found");
            $sheet->getStyle('A' . $rowNumber)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        /* ================= FORMAT ================= */

        $sheet->getStyle("J6:J{$rowNumber}")
            ->getNumberFormat()
            ->setFormatCode('#,##0.00');

        foreach (range('A', 'J') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(5, 5);
        $sheet->getPageSetup()->setPrintArea("A1:J{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Scholarship Student ReportAs on {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$fileName\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }


    public function Staff_Details_Export()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Concession Amount Report';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Staff_Export_Details', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }


    public function Get_Faculty_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Faculty_List = $this->Reports_Model->Get_Faculty_List(
                $CompanyCode,
                $LocationCode
            );

            echo json_encode([
                'status' => true,
                'data' => $Faculty_List
            ]);
            exit;
        }

        echo json_encode([
            'status' => false,
            'data' => []
        ]);
    }


    // public function Staff_List_Excel()
    // {
    //     $Session = $this->session->userdata('sess_array');

    //     if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
    //         redirect(base_url());
    //         return;
    //     }

    //     $CompanyCode = $Session['Ccode'];
    //     $LocationCode = $Session['Lcode'];

    //     $Sql = "SELECT *
    //         FROM Faculty_Mst
    //         WHERE Ccode = '$CompanyCode'
    //         AND Lcode = '$LocationCode'
    //         AND IsActive = 'Yes'
    //         ORDER BY Faculty_ID ASC";

    //     $query = $this->db->query($Sql);
    //     $data = $query->result();

    //     $fileName = "Active_Staff_List_" . date('d-m-Y') . ".xls";

    //     header("Content-Type: application/vnd.ms-excel");
    //     header("Content-Disposition: attachment; filename=\"$fileName\"");
    //     header("Pragma: no-cache");
    //     header("Expires: 0");

    //     echo "<table border='1'>";

    //     $columns = [
    //         'Ccode',
    //         'Lcode',
    //         'CatName',
    //         'Designation',
    //         'Department',
    //         'Faculty_ID',
    //         'Title',
    //         'Initial',
    //         'FirstName',
    //         'MiddleName',
    //         'LastName',
    //         'Gender',
    //         'DOB',
    //         'MobileNo',
    //         'Email',
    //         'MaritalStatus',
    //         'SpouseName',
    //         'SpouseMobileNo',
    //         'SpouseEmail',
    //         'PresentAddress',
    //         'PresentCity',
    //         'PresentState',
    //         'PresentCountry',
    //         'PresentPincode',
    //         'PermanentAddress',
    //         'PermanentCity',
    //         'PermanentState',
    //         'PermanentCountry',
    //         'PermanentPincode',
    //         'AadhaarNo',
    //         'PANNo',
    //         'Form16File',
    //         'BankName',
    //         'BranchName',
    //         'AccountNo',
    //         'IFSCCode',
    //         'PassbookFile',
    //         'DOJ',
    //         'DOR',
    //         'Faculty_Image',
    //         'Status',
    //         'IsActive',
    //         'CreatedBy',
    //         'CreatedTime',
    //         'UpdatedBy',
    //         'UpdatedTime'
    //     ];

    //     echo "<tr style='font-weight:bold;background:#f2f2f2;'>";
    //     foreach ($columns as $col) {
    //         echo "<th>" . ucwords(str_replace('_', ' ', $col)) . "</th>";
    //     }
    //     echo "</tr>";

    //     if (!empty($data)) {

    //         foreach ($data as $row) {

    //             if (empty($row->Faculty_ID)) {
    //                 continue;
    //             }

    //             echo "<tr>";

    //             foreach ($columns as $col) {

    //                 $value = $row->$col ?? '';

    //                 if (in_array($col, ['DOB', 'DOJ', 'DOR']) && !empty($value)) {
    //                     $value = date('d-m-Y', strtotime($value));
    //                 }

    //                 if (in_array($col, ['MobileNo', 'SpouseMobileNo', 'AadhaarNo', 'AccountNo'])) {
    //                     echo "<td style=\"mso-number-format:'\\@';\">$value</td>";
    //                 } else {
    //                     echo "<td>$value</td>";
    //                 }
    //             }

    //             echo "</tr>";
    //         }

    //     } else {

    //         echo "<tr>
    //             <td colspan='" . count($columns) . "' style='text-align:center;'>
    //                 No Active Staff Found
    //             </td>
    //           </tr>";
    //     }

    //     echo "</table>";
    //     exit;
    // }



    public function Staff_List_Excel()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Sql = "SELECT *
            FROM Faculty_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND IsActive = 'Yes'
            ORDER BY Faculty_ID ASC";

        $query = $this->db->query($Sql);
        $data = $query->result();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        $sheet->getPageSetup()->setFitToWidth(1);

        /* ================= HEADERS ================= */

        $headers = [
            'Ccode',
            'Lcode',
            'CatName',
            'Designation',
            'Department',
            'Faculty_ID',
            'Title',
            'Initial',
            'FirstName',
            'MiddleName',
            'LastName',
            'Gender',
            'DOB',
            'MobileNo',
            'Email',
            'MaritalStatus',
            'SpouseName',
            'SpouseMobileNo',
            'SpouseEmail',
            'PresentAddress',
            'PresentCity',
            'PresentState',
            'PresentCountry',
            'PresentPincode',
            'PermanentAddress',
            'PermanentCity',
            'PermanentState',
            'PermanentCountry',
            'PermanentPincode',
            'AadhaarNo',
            'PANNo',
            'Form16File',
            'BankName',
            'BranchName',
            'AccountNo',
            'IFSCCode',
            'PassbookFile',
            'DOJ',
            'DOR',
            'Faculty_Image',
            'Status',
            'IsActive',
            'CreatedBy',
            'CreatedTime',
            'UpdatedBy',
            'UpdatedTime'
        ];

        $rowNumber = 1;
        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, ucwords(str_replace('_', ' ', $header)));

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $col++;
        }

        /* ================= DATA ================= */

        $rowNumber++;

        foreach ($data as $row) {

            if (empty($row->Faculty_ID)) {
                continue;
            }

            $col = 'A';

            foreach ($headers as $field) {

                $value = $row->$field ?? '';

                if (in_array($field, ['DOB', 'DOJ', 'DOR']) && !empty($value)) {
                    $value = date('d-m-Y', strtotime($value));
                }

                /* Aadhaar number fix */
                if ($field == 'AadhaarNo' && !empty($value)) {
                    $sheet->setCellValueExplicit(
                        $col . $rowNumber,
                        $value,
                        \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                    );
                } else {
                    $sheet->setCellValue($col . $rowNumber, $value);
                }

                $sheet->getStyle($col . $rowNumber)
                    ->getBorders()->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $col++;
            }

            $rowNumber++;
        }

        /* ================= COLUMN AUTO SIZE ================= */

        foreach (range('A', 'AT') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');


        $fileName = "Active Staff Report As on {$date} {$time}.xlsx";
		
		if (ob_get_length()) {
    ob_end_clean();
}

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"$fileName\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }


    public function Download_Staff_Photos()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            exit;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Sql = "SELECT Faculty_ID, FirstName, MiddleName, LastName, Faculty_Image
            FROM Faculty_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND IsActive = 'Yes'";

        $query = $this->db->query($Sql);
        $staff = $query->result();

        if (empty($staff)) {
            exit;
        }

        $zipFileName = "Staff_Photos_" . date('d-m-Y') . ".zip";
        $zipPath = FCPATH . $zipFileName;

        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            exit;
        }

        foreach ($staff as $row) {

            if (!empty($row->Faculty_Image)) {

                $file_path = FCPATH . 'assets/Images/Faculty/Faculty_Profile/' . $row->Faculty_Image;

                if (file_exists($file_path)) {

                    $FullName = trim(
                        $row->FirstName . ' ' .
                        $row->MiddleName . ' ' .
                        $row->LastName
                    );

                    $FullName = preg_replace('/[^A-Za-z0-9 ]/', '', $FullName);

                    $extension = pathinfo($file_path, PATHINFO_EXTENSION);

                    $newFileName = $FullName . " (" . $row->Faculty_ID . ")." . $extension;

                    $zip->addFile($file_path, $newFileName);
                }
            }
        }

        $zip->close();

        if (!file_exists($zipPath)) {
            exit;
        }

        if (ob_get_length()) {
            ob_end_clean();
        }

        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $zipFileName . '"');
        header('Content-Length: ' . filesize($zipPath));
        header("Pragma: no-cache");
        header("Expires: 0");

        readfile($zipPath);
        unlink($zipPath);
        exit;
    }


    public function Staff_Status_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Concession Amount Report';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Staff_Status_Report', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }


    public function Get_Faculty_Status()
    {
        $Session = $this->session->userdata('sess_array');

        if (
            !empty($Session) &&
            isset($Session['IsOnLogin']) &&
            $Session['IsOnLogin'] === TRUE
        ) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Status = $this->input->post('Status');

            $Faculty_List = $this->Reports_Model->Get_Faculty_Status(
                $CompanyCode,
                $LocationCode,
                $Status
            );

            echo json_encode([
                'status' => true,
                'data' => $Faculty_List
            ]);
            exit;
        }

        echo json_encode([
            'status' => false,
            'data' => []
        ]);
    }

    public function Hostel_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Concession Amount Report';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Hostel_Report', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }



    public function Get_Hostel_Student_Report()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_Type = $this->input->post('Course_Type');
            $Batch = $this->input->post('Batch');

            $Student_List = $this->Reports_Model->Get_Hostel_Student_Report(
                $CompanyCode,
                $LocationCode,
                $Course_Type,
                $Batch
            );

            echo json_encode([
                'status' => true,
                'data' => $Student_List
            ]);
            exit;
        }

        echo json_encode([
            'status' => false,
            'data' => []
        ]);
    }

    public function Transfer_Group()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Concession Amount Report';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Transfer_Group', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }

    public function Add_Transaction_Group()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Login_User = $Session['Name'];

            $Group_Name = $this->input->post('Group_Name');
            $Transaction_Type = $this->input->post('Transaction_Type');

            if (empty($Group_Name) || empty($Transaction_Type)) {
                echo json_encode(['status' => false]);
                exit;
            }

            $data = $this->Reports_Model->Insert_Transaction_Group(
                $CompanyCode,
                $LocationCode,
                $Group_Name,
                $Transaction_Type,
                $Login_User
            );

            echo json_encode([
                'status' => true,
                'data' => $data
            ]);
            exit;
        }

        echo json_encode(['status' => false]);
    }

    public function Get_Transaction_Group_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $data = $this->Reports_Model
                ->Get_Transaction_Group_List($CompanyCode, $LocationCode);

            echo json_encode([
                'status' => true,
                'data' => $data
            ]);
            exit;
        }

        echo json_encode(['status' => false]);
    }


    public function Delete_Transaction_Group()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $TG_ID = $this->input->post('TG_ID');

            if (empty($TG_ID)) {
                echo json_encode(['status' => false]);
                exit;
            }

            $this->Reports_Model->Delete_Transaction_Group(
                $CompanyCode,
                $LocationCode,
                $TG_ID
            );

            echo json_encode(['status' => true]);
            exit;
        }

        echo json_encode(['status' => false]);
    }

    public function Add_Transation()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Concession Amount Report';
            $this->data['Login_User'] = $Session['UserRole'];

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Reports/Add_Transation', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }


    public function Get_Credit_Total()
    {
        $Session = $this->session->userdata('sess_array');

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Month = $this->input->post('Month');

        $data = $this->Reports_Model->Get_Credit_Total(
            $CompanyCode,
            $LocationCode,
            $Month
        );

        if (!empty($data)) {

            echo json_encode([
                "status" => true,
                "total" => $data->Total_Credit
            ]);

        } else {

            echo json_encode([
                "status" => false,
                "total" => 0
            ]);
        }
    }












}
