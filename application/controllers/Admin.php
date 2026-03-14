<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

if (function_exists('opcache_reset')) {
    opcache_reset();
}

require FCPATH . 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;


class Admin extends CI_Controller
{
    public $data = array();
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
        $this->load->model('Master_Model');
        $this->load->model('Admin_Model');
    }


    public function index()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Fees Mapping List';
            $this->data['Login_User'] = $Session['UserRole'];
            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Campus_Details'] = $this->IT_Model->Campus_Details();


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admin/Assign_Hod', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Assign_HOD()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Fees Mapping List';
            $this->data['Login_User'] = $Session['UserRole'];
            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Assign_HOD_Details'] = $Assign_HOD_Details = $this->Admin_Model->Assign_HOD_Details($CompanyCode, $LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admin/Assign_Hod', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Department()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Department_Detail'] = $Department = $this->Admin_Model->Department($CompanyCode, $LocationCode);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Faculty_Details()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Department = $this->input->post('Department');

            $this->data['Faculty_Details'] = $Faculty_Details = $this->Admin_Model->Faculty_Details($CompanyCode, $LocationCode, $Department);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Assign_Faculty()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];


            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Department = $this->input->post('Department');
            $Faculty_ID = $this->input->post('Faculty_ID');

            $this->data['Assign_Faculty'] = $Assign_Faculty = $this->Admin_Model->Assign_Faculty($CompanyCode, $LocationCode, $Department, $Faculty_ID, $Login_User_Name);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Assign_Cashier()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - Fees Mapping List';
            $this->data['Login_User'] = $Session['UserRole'];
            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Assign_Cashier_Details'] = $Assign_Cashier_Details = $this->Admin_Model->Assign_Cashier_Details($CompanyCode, $LocationCode);


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admin/Assign_Cashier', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Save_Cashier()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Department = $this->input->post('Department');
            $Faculty_ID = $this->input->post('Faculty_ID');

            $this->data['Save_Cashier'] = $Save_Cashier = $this->Admin_Model->Save_Cashier($CompanyCode, $LocationCode, $Department, $Faculty_ID, $Login_User_Name);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Get_Absent_List()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Page_Title = 'School - Home Page';
            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Get_Absent_List'] = $Get_Absent_List = $this->Admin_Model->Get_Absent_List($CompanyCode, $LocationCode);
            echo json_encode($this->data);

        } else {

            redirect(base_url());
        }
    }


    public function Get_Event_Category()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Category_List'] =
                $this->Admin_Model->Get_Event_Category($CompanyCode, $LocationCode);

            echo json_encode($this->data);

        } else {
            redirect(base_url());
        }
    }

    public function Get_Event_Sub_Category()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Category = $this->input->post('Category');

            $this->data['Sub_Category_List'] =
                $this->Admin_Model->Get_Event_Sub_Category($CompanyCode, $LocationCode, $Category);

            echo json_encode($this->data);

        } else {
            redirect(base_url());
        }
    }
    public function Insert_Event()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode(['status' => 'session_expired']);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $UserName = $Session['UserName'];

        $from_date = $this->input->post('Event_From_Date', true);
        $to_date = $this->input->post('Event_To_Date', true);


        $from_date_formatted = !empty($from_date)
            ? date('d-m-Y', strtotime($from_date))
            : NULL;

        $to_date_formatted = !empty($to_date)
            ? date('d-m-Y', strtotime($to_date))
            : NULL;

        // Get form data
        $postData = [
            'Category' => $this->input->post('Category', true),
            'Sub_Category' => $this->input->post('Sub_Category', true),
            'Programme_Type' => $this->input->post('Programme_Type', true),
            'Participation' => $this->input->post('Participation', true),
            'Event_From_Date' => $from_date_formatted,
            'Event_To_Date' => $to_date_formatted,
            'Venue' => $this->input->post('Venue', true),
            'Name_Of_Event' => $this->input->post('Name_Of_Event', true),
            'Title_Of_The_Book' => $this->input->post('Title_Of_The_Book', true),
            'ISSN_ISBN_No' => $this->input->post('ISSN_ISBN_No', true),
            'Chief_Guest' => $this->input->post('Chief_Guest', true),
            'Year_Of_Edition' => $this->input->post('Year_Of_Edition', true),
            'Publisher_Name' => $this->input->post('Publisher_Name', true),
            'Topic' => $this->input->post('Topic', true),
            'Report' => $this->input->post('Report', true),
            'Level' => $this->input->post('Level', true),
            'Criteria' => $this->input->post('Criteria', true),
            'Status' => 'Saved'
        ];

        $result = $this->Admin_Model->Insert_Event_Data(
            $CompanyCode,
            $LocationCode,
            $UserName,
            $postData
        );

        echo json_encode(['status' => $result]);
    }



    public function Add_Event()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - MIS Event Entry';
            $this->data['Login_User'] = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Category_List'] =
                $this->Admin_Model->Get_Event_Category($CompanyCode, $LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admin/Add_Events', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }


    public function View_Event()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - MIS Event Entry';
            $this->data['Login_User'] = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Category_List'] =
                $this->Admin_Model->Get_Event_Category($CompanyCode, $LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admin/View_Events', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }
    public function Get_Event_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (
            !empty($Session) &&
            isset($Session['IsOnLogin']) &&
            $Session['IsOnLogin'] === TRUE
        ) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Category = $this->input->post('Category');
            $Sub_Category = $this->input->post('Sub_Category');
            $Event_From_Date = $this->input->post('Event_From_Date');
            $Event_To_Date = $this->input->post('Event_To_Date');


            $from_date = !empty($Event_From_Date) ? $Event_From_Date : NULL;
            $to_date = !empty($Event_To_Date) ? $Event_To_Date : NULL;

            $result = $this->Admin_Model->Get_Event_List(
                $CompanyCode,
                $LocationCode,
                $Category,
                $Sub_Category,
                $from_date,
                $to_date
            );

            echo json_encode([
                "status" => !empty($result) ? true : false,
                "data" => $result ? $result : []
            ]);

        } else {
            redirect(base_url());
        }
    }


    public function Get_Event_By_ID()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $id = $this->input->post('id');

            $this->db->where([
                'Event_ID' => $id,
                'Ccode' => $CompanyCode,
                'Lcode' => $LocationCode
            ]);

            $query = $this->db->get('Event_Mst');

            if ($query->num_rows() > 0) {

                echo json_encode([
                    'status' => true,
                    'data' => $query->row()
                ]);

            } else {

                echo json_encode(['status' => false]);

            }

        } else {
            redirect(base_url());
        }
    }
    public function Update_Event()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode(['status' => 'session_expired']);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $UserName = $Session['UserName'];

        $Event_ID = $this->input->post('Event_ID', true);

        if (empty($Event_ID)) {
            echo json_encode(['status' => 'invalid']);
            return;
        }


        $Report = $this->input->post('Report');
        $Criteria = $this->input->post('Criteria');

        $from_date = $this->input->post('Event_From_Date', true);
        $to_date = $this->input->post('Event_To_Date', true);

        $from_date_formatted = !empty($from_date)
            ? date('d-m-Y', strtotime($from_date))
            : NULL;

        $to_date_formatted = !empty($to_date)
            ? date('d-m-Y', strtotime($to_date))
            : NULL;

        $postData = [

            'Category' => $this->input->post('Category', true),
            'Sub_Category' => $this->input->post('Sub_Category', true),
            'Programme_Type' => $this->input->post('Programme_Type', true),
            'Participation' => $this->input->post('Participation', true),
            'Event_From_Date' => $from_date_formatted,
            'Event_To_Date' => $to_date_formatted,
            'Venue' => $this->input->post('Venue', true),
            'Name_Of_Event' => $this->input->post('Name_Of_Event', true),
            'Title_Of_The_Book' => $this->input->post('Title_Of_The_Book', true),
            'ISSN_ISBN_No' => $this->input->post('ISSN_ISBN_No', true),
            'Chief_Guest' => $this->input->post('Chief_Guest', true),
            'Year_Of_Edition' => $this->input->post('Year_Of_Edition', true),
            'Publisher_Name' => $this->input->post('Publisher_Name', true),

            'Topic' => $this->input->post('Topic', true),
            'Report' => !empty($Report) ? implode(',', $Report) : '',
            'Level' => $this->input->post('Level', true),
            'Criteria' => !empty($Criteria) ? implode(',', $Criteria) : '',

        ];

        $result = $this->Admin_Model->Update_Event_Data(
            $CompanyCode,
            $LocationCode,
            $Event_ID,
            $UserName,
            $postData
        );

        echo json_encode([
            'status' => $result,
            'event_id' => $Event_ID
        ]);
    }
    public function Delete_Event()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode(['status' => false, 'message' => 'Session Expired']);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Event_ID = $this->input->post('Event_ID');

        if (empty($Event_ID)) {
            echo json_encode(['status' => false, 'message' => 'Event ID Missing']);
            return;
        }

        $delete = $this->Admin_Model
            ->Delete_Event_By_ID($CompanyCode, $LocationCode, $Event_ID);

        if ($delete) {
            echo json_encode(['status' => true, 'message' => 'Event Deleted Successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Delete Failed']);
        }
    }

    public function Edit_Event($Event_ID = null)
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            if (empty($Event_ID)) {
                show_error("Event ID Missing");
            }

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Event = $this->Admin_Model
                ->Get_Event_By_ID($CompanyCode, $LocationCode, $Event_ID);

            if (!$Event) {
                show_error("Event Not Found");
            }

            $data['Event_Details'] = $Event;

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admin/Update_Events', $data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }


    public function Event_List_Excel()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            redirect(base_url());
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Category = $this->input->get('Category');
        $Sub_Category = $this->input->get('Sub_Category');
        $From_Date = $this->input->get('Event_From_Date');
        $To_Date = $this->input->get('Event_To_Date');

        $list = $this->Admin_Model->Get_Event_List(
            $CompanyCode,
            $LocationCode,
            $Category,
            $Sub_Category,
            $From_Date,
            $To_Date
        );

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        /* ================= PAGE SETUP ================= */

        $sheet->getPageSetup()
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4)
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

        /* ================= TITLE ================= */

        $sheet->mergeCells('A1:J1');
        $sheet->setCellValue('A1', "Annai Veilankanni's College of Arts & Science");
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(18);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:J2');
        $sheet->setCellValue('A2', "Event Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A3:J3');
        $sheet->setCellValue('A3', "From : " . date('d-m-Y', strtotime($From_Date)) . "  To : " . date('d-m-Y', strtotime($To_Date)));
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        /* ================= HEADER ================= */

        $rowNumber = 5;

        $headers = [
            'S.No',
            'Date',
            'Programme Type',
            'Venue',
            'Name Of Event',
            'Topic',
            'Level',
            'ISSN / ISBN',
            'Chief Guest',
            'Participation'
        ];

        $col = 'A';

        foreach ($headers as $header) {

            $sheet->setCellValue($col . $rowNumber, $header);

            $sheet->getStyle($col . $rowNumber)->getFont()->setBold(true);

            $sheet->getStyle($col . $rowNumber)
                ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $sheet->getStyle($col . $rowNumber)
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $col++;
        }

        /* ================= DATA ================= */

        $rowNumber++;
        $i = 1;

        foreach ($list as $row) {

            $sheet->setCellValue('A' . $rowNumber, $i++);
            $sheet->setCellValue('B' . $rowNumber, $row->Event_From_Date . " - " . $row->Event_To_Date);
            $sheet->setCellValue('C' . $rowNumber, $row->Programme_Type);
            $sheet->setCellValue('D' . $rowNumber, $row->Venue);
            $sheet->setCellValue('E' . $rowNumber, $row->Name_Of_Event);
            $sheet->setCellValue('F' . $rowNumber, $row->Topic);
            $sheet->setCellValue('G' . $rowNumber, $row->Level);
            $sheet->setCellValue('H' . $rowNumber, $row->ISSN_ISBN_No);
            $sheet->setCellValue('I' . $rowNumber, $row->Chief_Guest);
            $sheet->setCellValue('J' . $rowNumber, $row->Participation);

            $sheet->getStyle("A{$rowNumber}:J{$rowNumber}")
                ->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

            $rowNumber++;
        }

        /* ================= ALIGNMENT ================= */

        $sheet->getStyle("A6:A{$rowNumber}")
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle("B6:J{$rowNumber}")
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

        /* ================= AUTO WIDTH ================= */

        foreach (range('A', 'J') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= PRINT ================= */

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(5, 5);
        $sheet->getPageSetup()->setPrintArea("A1:J{$rowNumber}");

        /* ================= DOWNLOAD ================= */

        if (ob_get_length()) {
            ob_end_clean();
        }

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "MIS Report For Category {$Category} SubCategory {$Sub_Category} Report Timing {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }



    public function Add_Event_File()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode(['status' => false, 'message' => 'Session Expired']);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Login_User = $Session['UserName'];

        $Event_ID = $this->input->post('Event_ID');
        $File_Type = $this->input->post('File_Type');

        if (empty($Event_ID) || empty($File_Type)) {
            echo json_encode(['status' => false, 'message' => 'Missing Data']);
            return;
        }

        $uploadPath = FCPATH . 'assets/Images/Event_Files/';

        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $config = [
            'upload_path' => $uploadPath,
            'allowed_types' => 'pdf|doc|docx|jpg|jpeg|png',
            'max_size' => 5120,
        ];

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('Upload_File')) {
            echo json_encode([
                'status' => false,
                'message' => strip_tags($this->upload->display_errors())
            ]);
            return;
        }

        $uploadData = $this->upload->data();

        $data = [
            'Ccode' => $CompanyCode,
            'Lcode' => $LocationCode,
            'Event_ID' => $Event_ID,
            'File_Type' => $File_Type,
            'File_Name' => $uploadData['file_name'],
            'File_Path' => 'assets/Images/Event_Files/' . $uploadData['file_name'],
            'CreatedBy' => $Login_User,
            'CreatedTime' => date('Y-m-d H:i:s')
        ];

        $this->load->model('Admin_Model');

        if ($this->Admin_Model->Insert_Event_File($data)) {
            echo json_encode(['status' => true, 'message' => 'File Uploaded Successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Database Insert Failed']);
        }
    }
    public function Get_Event_Files()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode(['status' => false, 'data' => []]);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Event_ID = $this->input->post('Event_ID');

        $this->load->model('Admin_Model');

        $files = $this->Admin_Model->Get_Event_Files(
            $CompanyCode,
            $LocationCode,
            $Event_ID
        );

        echo json_encode(['status' => true, 'data' => $files]);
    }
    public function Delete_Event_File()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode(['status' => false, 'message' => 'Session Expired']);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $File_ID = $this->input->post('File_ID');
        $Event_ID = $this->input->post('Event_ID');

        if (empty($File_ID) || empty($Event_ID)) {
            echo json_encode(['status' => false, 'message' => 'Invalid Request']);
            return;
        }

        $this->load->model('Admin_Model');

        $file = $this->Admin_Model->Get_File_By_ID(
            $File_ID,
            $Event_ID,
            $CompanyCode,
            $LocationCode
        );

        if (!$file) {
            echo json_encode(['status' => false, 'message' => 'File Not Found']);
            return;
        }

        $fullPath = FCPATH . $file->File_Path;

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }

        if (
            $this->Admin_Model->Delete_File(
                $File_ID,
                $Event_ID,
                $CompanyCode,
                $LocationCode
            )
        ) {
            echo json_encode(['status' => true, 'message' => 'File Deleted Successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Delete Failed']);
        }
    }


    public function Student_Mark_Analysis_Print()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Course_Type = $this->input->post('Course_Type');
            $Department = $this->input->post('Department');
            $Batch = $this->input->post('Batch');
            $Course = $this->input->post('Course');
            $Semester = $this->input->post('Semester');
            $Section = $this->input->post('Section');
            $Exam_Type = $this->input->post('Exam_Type');

            $this->load->model('Exam_Schedule_model');

            $reportData = $this->Admin_Model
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

            $subjects = [];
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
                        'Roll_No' => $row->Roll_No,
                        'Student_Name' => $row->Student_Name,
                        'marks' => []
                    ];
                }

                $markValue = "";

                if ($Exam_Type == 'Internal I') {

                    if ($row->Internal_I_Att == 'A') {
                        $markValue = "AB";
                    } elseif ($row->Internal_I_Att == 'OD') {
                        $markValue = "OD";
                    } elseif (is_numeric($row->Internal_I)) {
                        $markValue = (int) $row->Internal_I;
                    }

                } elseif ($Exam_Type == 'Internal II') {

                    if ($row->Internal_II_Att == 'A') {
                        $markValue = "AB";
                    } elseif ($row->Internal_II_Att == 'OD') {
                        $markValue = "OD";
                    } elseif (is_numeric($row->Internal_II)) {
                        $markValue = (int) $row->Internal_II;
                    }

                } elseif ($Exam_Type == 'Model') {

                    if ($row->Model_Att == 'A') {
                        $markValue = "AB";
                    } elseif ($row->Model_Att == 'OD') {
                        $markValue = "OD";
                    } elseif (is_numeric($row->Model)) {
                        $markValue = (int) $row->Model;
                    }
                }

                $students[$row->Student_ID]['marks'][$row->Subject_Code] = $markValue;
            }

            /* =========================================
               STEP 3 → SUMMARY CALCULATION
            ========================================= */

            $summary = [];
            $passMark = 30; // FIXED DEFAULT PASS MARK

            foreach ($subjects as $code => $name) {

                $onRoll = 0;
                $absent = 0;
                $present = 0;
                $pass = 0;
                $fail = 0;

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
                    'onRoll' => $onRoll,
                    'present' => $present,
                    'absent' => $absent,
                    'pass' => $pass,
                    'fail' => $fail,
                    'percentage' => $percentage,
                    'faculty' => $instructorMap[$code] ?? ''
                ];
            }

            /* ========================================= */

            $data = [
                'subjects' => $subjects,
                'students' => $students,
                'summary' => $summary,
                'Department' => $Department,
                'Batch' => $Batch,
                'Course' => $Course,
                'Semester' => $Semester,
                'Section' => $Section,
                'Exam_Type' => $Exam_Type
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



            $this->data['Student_Mark_Analysis'] = $this->Admin_Model->Student_Mark_Analysis_Report(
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
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->load->view('Layout/Header');
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admin/Student_Mark_Analysis', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }



    public function Get_Student_Mark_Analysis_Admin()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $Login_User = $Session['UserRole'];
            $Login_User_Name = $Session['Name'];
            $Login_User_Department = $Session['Department'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];



            $this->data['Student_Mark_Analysis'] = $this->Admin_Model->Student_Mark_Analysis_Report_CH(
                $CompanyCode,
                $LocationCode
            );


            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Student_Details_Export()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - MIS Event Entry';
            $this->data['Login_User'] = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Category_List'] =
                $this->Admin_Model->Get_Event_Category($CompanyCode, $LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admin/Student_Details_Export', $this->data);
            $this->load->view('Layout/Footer');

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

            $Student_List = $this->Admin_Model->Student_List(
                $CompanyCode,
                $LocationCode,
                $Department,
                $Course_Code,
                $Batch,
                $Course_Type,
                $Section
            );

            echo json_encode([
                'status' => true,
                'data' => $Student_List
            ]);
            exit;
        }

        echo json_encode(['status' => false, 'data' => []]);
    }

        public function Student_List_Excel()
    {

        if (ob_get_length()) {
            ob_end_clean();
        }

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

        $data = $this->Admin_Model->Student_List(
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

        /* PAGE SETUP */

        $sheet->getPageSetup()
            ->setPaperSize(PageSetup::PAPERSIZE_A4)
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);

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
        $sheet->mergeCells('A1:EZ1');
$sheet->setCellValue('A1', $CollegeName);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);

        $sheet->mergeCells('A2:EZ2');
        $sheet->setCellValue('A2', "Student List Report");
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(14);

        $sheet->setCellValue('A3', "Department : " . $Department);
        $sheet->setCellValue('M3', "Generated On : " . date('d-m-Y h:i A'));

        $sheet->mergeCells('A4:EZ4');
        $sheet->setCellValue('A4', "Batch : {$Batch} | Course : {$Course} | Section : {$Section}");

        /* COLUMN LIST */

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

        /* HEADER */

        $headerRow = 6;

        foreach ($columns as $index => $column) {

            $colLetter = Coordinate::stringFromColumnIndex($index + 1);

            $sheet->setCellValue($colLetter . $headerRow, ucwords(str_replace('_', ' ', $column)));

            $sheet->getStyle($colLetter . $headerRow)->getFont()->setBold(true);
            $sheet->getStyle($colLetter . $headerRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        }

        /* DATA */

        $rowNumber = $headerRow + 1;

        if (!empty($data)) {

            foreach ($data as $row) {

                foreach ($columns as $index => $column) {

                    $colLetter = Coordinate::stringFromColumnIndex($index + 1);

                    $value = $row->$column ?? '';

                    if (in_array($column, ['DOB', 'Admission_Date', 'Relieving_Date']) && !empty($value)) {
                        $value = date('d-m-Y', strtotime($value));
                    }

                    if (in_array($column, ['Aadhaar_No', 'Student_Mobile'])) {

                        $sheet->setCellValueExplicit(
                            $colLetter . $rowNumber,
                            $value,
                            \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                        );

                    } else {

                        $sheet->setCellValue($colLetter . $rowNumber, $value);

                    }

                    $sheet->getStyle($colLetter . $rowNumber)
                        ->getBorders()->getAllBorders()
                        ->setBorderStyle(Border::BORDER_THIN);
                }

                $rowNumber++;
            }

        } else {

            $sheet->setCellValue('A7', 'No Records Found');

        }

        /* AUTO SIZE FIX */

        $columnCount = count($columns);

        for ($i = 1; $i <= $columnCount; $i++) {

            $columnID = Coordinate::stringFromColumnIndex($i);
            $sheet->getColumnDimension($columnID)->setAutoSize(true);

        }

        /* DOWNLOAD */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Student List Batch{$Batch} Class {$Course} Section {$Section} As On {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function Download_Student_Photos()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            exit;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course = $this->input->post('Course');
        $Section = $this->input->post('Section');

        $students = $this->Admin_Model->Student_List(
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course,
            $Batch,
            $Course_Type,
            $Section
        );

        if (empty($students)) {
            exit;
        }

        $zipFileName = "Student_Photos_" . $Batch . ".zip";
        $zipPath = FCPATH . $zipFileName;

        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            exit;
        }

        foreach ($students as $student) {

            if (!empty($student->Photo_Path)) {

                $file_path = FCPATH . 'assets/Images/Student/Student_Profile/' . $student->Photo_Path;

                if (file_exists($file_path)) {

                    $FullName = trim(
                        $student->FirstName . ' ' .
                        $student->Middle_Name . ' ' .
                        $student->Last_Name
                    );

                    // Remove special characters
                    $FullName = preg_replace('/[^A-Za-z0-9 ]/', '', $FullName);

                    $newFileName = $FullName . " (" . $student->Roll_No . ").jpg";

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

    public function Student_ID_Card_Excel()
    {
        if (ob_get_length()) {
            ob_end_clean();
        }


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

        $data = $this->Admin_Model->Student_List(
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

        /* ================= TABLE HEADER ================= */

        $rowNumber = 1;

        $headers = [
            'Student ID',
            'Name',
            'Course Name',
            'Batch',
            'Blood Group',
            'Address',
            'Mobile No',
            'Image Name'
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

        if (!empty($data)) {

            foreach ($data as $row) {

                $FullName = trim(
                    ($row->FirstName ?? '') . ' ' .
                    ($row->Middle_Name ?? '') . ' ' .
                    ($row->Last_Name ?? '')
                );

                $Address = trim(
                    ($row->Address_Line1 ?? '') . ' ' .
                    ($row->Address_Line2 ?? '') . ' ' .
                    ($row->Area ?? '') . ' ' .
                    ($row->City ?? '') . ' ' .
                    ($row->State ?? '') . ' ' .
                    ($row->Pincode ?? '')
                );

                $MobileNo = trim(
                    ($row->Student_Mobile ?? '') .
                    (!empty($row->Father_Mobile) ? ' , ' . $row->Father_Mobile : '')
                );

                $ImageName = $FullName .
                    (!empty($row->Roll_No) ? ' (' . $row->Roll_No . ')' : '');

                $sheet->setCellValueExplicit('A' . $rowNumber, $row->Student_ID, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValue('B' . $rowNumber, $FullName);
                $sheet->setCellValue('C' . $rowNumber, $row->Course ?? '');
                $sheet->setCellValue('D' . $rowNumber, $row->Batch ?? '');
                $sheet->setCellValue('E' . $rowNumber, $row->Blood_Group ?? '');
                $sheet->setCellValue('F' . $rowNumber, $Address);
                $sheet->setCellValueExplicit('G' . $rowNumber, $MobileNo, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                $sheet->setCellValue('H' . $rowNumber, $ImageName);

                $sheet->getStyle("A{$rowNumber}:H{$rowNumber}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                $rowNumber++;
            }

        } else {

            $sheet->setCellValue('A' . $rowNumber, 'No Records Found');
        }

        /* ================= AUTO SIZE ================= */

        foreach (range('A', 'H') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        /* ================= DOWNLOAD ================= */

        $date = date('d.m.Y');
        $time = date('h.i A');

        $fileName = "Student ID Card Report Batch{$Batch} Class {$Course} Section {$Section} As On {$date} {$time}.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;

    }

    public function Application_Form()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = 'School - MIS Event Entry';
            $this->data['Login_User'] = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];


            $this->data['Category_List'] =
                $this->Admin_Model->Get_Event_Category($CompanyCode, $LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admin/Application_Form', $this->data);
            $this->load->view('Layout/Footer');

        } else {
            redirect(base_url());
        }
    }


    public function Add_Application_Form()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {


            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $CreatedBy = $Session['UserName'];


            $Application_No = $this->input->post('Application_No');
            $Course_Type = $this->input->post('Course_Type');
            $Department = $this->input->post('Department');
            $Course = $this->input->post('Course');
            $Student_Name = $this->input->post('Student_Name');
            $Student_Mobile = $this->input->post('Student_Mobile');
            $Alternative_Mobile_No = $this->input->post('Alternative_Mobile_No');


            if (
                empty($Application_No) ||
                empty($Student_Name) ||
                empty($Student_Mobile) ||
                empty($Department) ||
                empty($Course_Type) ||
                empty($Course)
            ) {

                echo json_encode([
                    'status' => false,
                    'message' => 'All fields are required'
                ]);
                return;
            }


            $this->load->model('Admin_Model');

            $result = $this->Admin_Model->Insert_Application_Form(
                $CompanyCode,
                $LocationCode,
                $Application_No,
                $Course_Type,
                $Department,
                $Course,
                $Student_Name,
                $Student_Mobile,
                $Alternative_Mobile_No,
                $CreatedBy
            );

            if ($result == "duplicate") {

                echo json_encode([
                    'status' => false,
                    'message' => 'Application Number Already Exists'
                ]);

            } elseif ($result == "success") {

                echo json_encode([
                    'status' => true,
                    'message' => 'Application Added Successfully'
                ]);

            } else {

                echo json_encode([
                    'status' => false,
                    'message' => 'Insert Failed'
                ]);
            }

        } else {

            echo json_encode([
                'status' => false,
                'message' => 'Session Expired'
            ]);

            redirect(base_url());
        }
    }

    public function Get_Application_List()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Year = $this->input->post('Year');

            $this->load->model('Admin_Model');

            $data = $this->Admin_Model->Get_Application_List_By_Year(
                $CompanyCode,
                $LocationCode,
                $Year
            );

            echo json_encode([
                'status' => true,
                'data' => $data
            ]);
        }
    }


    public function Update_Application_Remarks()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Application_No = $this->input->post('Application_No');
            $Remarks = $this->input->post('Remarks');

            $this->load->model('Admin_Model');

            $result = $this->Admin_Model->Update_Application_Remarks(
                $CompanyCode,
                $LocationCode,
                $Application_No,
                $Remarks
            );

            if ($result) {
                echo json_encode(['status' => true]);
            } else {
                echo json_encode(['status' => false, 'message' => 'Update Failed']);
            }

        } else {
            echo json_encode(['status' => false, 'message' => 'Session Expired']);
        }
    }

    public function Update_Application_Form()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $UpdatedBy = $Session['UserName'];

            $Old_Application_No = $this->input->post('Old_Application_No');
            $New_Application_No = $this->input->post('Application_No');
            $Student_Name = $this->input->post('Student_Name');
            $Student_Mobile = $this->input->post('Student_Mobile');
            $Alternative_Mobile_No = $this->input->post('Alternative_Mobile_No');
            $Status = $this->input->post('Status');

            if (empty($New_Application_No) || empty($Student_Name) || empty($Student_Mobile)) {

                echo json_encode([
                    'status' => false,
                    'message' => 'Required fields missing'
                ]);
                return;
            }

            $this->load->model('Admin_Model');

            $result = $this->Admin_Model->Update_Application_Form(
                $CompanyCode,
                $LocationCode,
                $Old_Application_No,
                $New_Application_No,
                $Student_Name,
                $Student_Mobile,
                $Alternative_Mobile_No,
                $Status,
                $UpdatedBy
            );

            if ($result == "duplicate") {

                echo json_encode([
                    'status' => false,
                    'message' => 'Application Number Already Exists'
                ]);

            } elseif ($result == "success") {

                echo json_encode([
                    'status' => true,
                    'message' => 'Application Updated Successfully'
                ]);

            } else {

                echo json_encode([
                    'status' => false,
                    'message' => 'Update Failed'
                ]);
            }

        } else {

            echo json_encode([
                'status' => false,
                'message' => 'Session Expired'
            ]);

            redirect(base_url());
        }
    }

    public function Get_Application_By_ID()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Application_No = $this->input->post('Application_No');

            $this->load->model('Admin_Model');

            $data = $this->Admin_Model->Get_Application_By_ID(
                $CompanyCode,
                $LocationCode,
                $Application_No
            );

            if ($data) {
                echo json_encode([
                    'status' => true,
                    'data' => $data
                ]);
            } else {
                echo json_encode([
                    'status' => false
                ]);
            }

        } else {

            echo json_encode([
                'status' => false,
                'message' => 'Session Expired'
            ]);
        }
    }


    public function Application_Settings()
    {
        $Session = $this->session->userdata('sess_array');

        if (!empty($Session) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Page_Title'] = 'College - Application Settings';
            $this->data['Login_User'] = $Session['UserRole'];

            // ✅ Get User Rights
            $row = $this->Admin_Model
                ->getAllUserRights($CompanyCode, $LocationCode);

            // ✅ Get All Batch Master
            $this->data['All_Batches'] = $this->Admin_Model
                ->getAllBatches($CompanyCode, $LocationCode);

            // ✅ Disabled batches (explode for auto select)
            $this->data['Disabled_Batches'] =
                (!empty($row) && !empty($row->Disabled_Batches))
                ? explode(',', $row->Disabled_Batches)
                : [];

            // Settings Values
            $this->data['Attendance_Date_Range'] =
                !empty($row) ? $row->Attendance_Date_Range : '';

            $this->data['Weekly_Working_Days'] =
                !empty($row) ? $row->Weekly_Working_Days : 6;

            $this->data['Attendance_Hours_Per_Day'] =
                !empty($row) ? $row->Attendance_Hours_Per_Day : 6;

            $this->data['Attendance_Entered_By'] =
                !empty($row) ? $row->Attendance_Entered_By : 'Class Incharge';

            // Switch Values
            $this->data['Student_Attendance_Entry'] =
                !empty($row) ? $row->Student_Attendance_Entry : 0;

            $this->data['Student_Feedback_Entry'] =
                !empty($row) ? $row->Student_Feedback_Entry : 0;

            $this->data['Student_Fees_Balance_View'] =
                !empty($row) ? $row->Student_Fees_Balance_View : 0;

            $this->data['Student_Attendance_View'] =
                !empty($row) ? $row->Student_Attendance_View : 0;
            $this->data['SMS_Template_Format'] = $row->SMS_Template_Format;
            $this->data['Template_ID'] = $row->Template_ID;
            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Admin/Application_Settings', $this->data);
            $this->load->view('Layout/footer');
        } else {
            redirect(base_url());
        }
    }


    public function Save_Application_Settings()
    {
        if (!$this->input->is_ajax_request()) {
            exit;
        }

        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || $Session['IsOnLogin'] !== TRUE) {
            echo json_encode(['status' => false]);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];

        $Disabled_Batches = $this->input->post('Disabled_Batches');

        $result = $this->Admin_Model
            ->updateDisabledBatches(
                $CompanyCode,
                $LocationCode,
                $Disabled_Batches
            );

        echo json_encode([
            'status' => $result ? true : false
        ]);
    }

    public function updateUserRights()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || empty($Session['IsOnLogin'])) {
            echo json_encode(['status' => 'error']);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Login_User = $Session['Name'];

        $column = $this->input->post('column');
        $status = $this->input->post('status');

        $allowed = [
            'Student_Attendance_Entry',
            'Student_Feedback_Entry',
            'Student_Fees_Balance_View',
            'Student_Attendance_View'
        ];

        if (!in_array($column, $allowed)) {
            echo json_encode(['status' => 'error']);
            return;
        }

        $update = $this->Admin_Model
            ->updateUserRights($CompanyCode, $LocationCode, $column, $status, $Login_User);

        echo json_encode(['status' => $update ? 'success' : 'error']);
    }

    public function updateAttendanceDateRange()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || empty($Session['IsOnLogin'])) {
            echo json_encode(['status' => 'error']);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Login_User = $Session['Name'];

        $dateRange = $this->input->post('Attendance_Date_Range');

        $update = $this->Admin_Model
            ->updateAttendanceDateRange(
                $CompanyCode,
                $LocationCode,
                $dateRange,
                $Login_User
            );

        echo json_encode(['status' => $update ? 'success' : 'error']);
    }
    public function updateUserRightsSettings()
    {
        $Session = $this->session->userdata('sess_array');

        if (empty($Session) || empty($Session['IsOnLogin'])) {
            echo json_encode(['status' => 'error']);
            return;
        }

        $CompanyCode = $Session['Ccode'];
        $LocationCode = $Session['Lcode'];
        $Login_User = $Session['Name'];

        $column = $this->input->post('column');
        $value = $this->input->post('value');

        $allowed = [
            'Weekly_Working_Days',
            'Attendance_Hours_Per_Day',
            'Attendance_Entered_By'
        ];

        if (!in_array($column, $allowed)) {
            echo json_encode(['status' => 'error']);
            return;
        }

        $update = $this->Admin_Model
            ->updateUserRightsSettings(
                $CompanyCode,
                $LocationCode,
                $column,
                $value,
                $Login_User
            );

        echo json_encode(['status' => $update ? 'success' : 'error']);
    }




}
