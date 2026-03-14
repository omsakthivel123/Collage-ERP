<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class SMS_Model extends CI_Model
{
    private $apiKey;
    private $clientId;
    private $templateId;

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->apiKey     = 'fJbsS8zM2mHMKVP1YmUTSdEijduSv3+gfK+lqnsYo9g=';
        $this->clientId   = '00362f92-cb23-42a5-8345-9221ab9346a2';
        $this->templateId = '1707176778719796159';
    }

    // public function Send_Absent_SMS($CompanyCode, $LocationCode, $Login_User_Name)
    // {
    //     $Date        = $this->input->post('Date');
    //     $Course_Type = $this->input->post('Course_Type');
    //     $Sender_ID   = $this->input->post('Sender_ID');
    //     $Absent_List = json_decode($this->input->post('Absent_List'), true);

    //     if (empty($Absent_List)) return false;

    //     $createdTime = date('Y-m-d H:i:s');

    //     foreach ($Absent_List as $student) {
    //         $Roll_No = $student['Roll_No'];

    //         $Query_Student = $this->db->where([
    //             'Ccode'   => $CompanyCode,
    //             'Lcode'   => $LocationCode,
    //             'Student_ID' => $Roll_No
    //         ])->get('Student_Mst')->row();

    //         if (!$Query_Student) continue;

    //         $Student_ID   = $Roll_No;
    //         $Student_Name = $Query_Student->FirstName;
    //         $Semester     = $Query_Student->Semester;
    //         $Course_Code  = $Query_Student->Course_Code;
    //         $Section      = $Query_Student->Section;
    //         $Department   = $Query_Student->Department;
    //         $Batch        = $Query_Student->Batch;
    //         $Course       = $Query_Student->Course;
	// 		$Year       = $Query_Student->Year;

    //         $Mobile = preg_replace('/\D/', '', $student['Father_Mobile']);
    //         if (strlen($Mobile) != 10) continue;

    //         $Hours = $this->db->where([
    //             'Ccode'      => $CompanyCode,
    //             'Lcode'      => $LocationCode,
    //             'Student_ID' => $Student_ID,
    //             'Date'       => $Date
    //         ])->get('Hours_Attendance_Mst')->row();

    //         $Absent_Hours = [];
    //         if ($Hours) {
    //             for ($i = 1; $i <= 6; $i++) {
    //                 if ($Hours->{'H' . $i} == 'A') {
    //                     $Absent_Hours[] = $i;
    //                 }
    //             }
    //         }

    //         $Hours_Text = $Absent_Hours ? implode(',', $Absent_Hours) : 'NA';

    //         $Message = "Dear parent, {$Student_Name} class {$Year} {$Course_Code} {$Section} Absent for Hours {$Hours_Text} on "
    //                  . date('d-M-Y', strtotime($Date)) . " AVCWAS";

    //         $this->db->insert('SMS_Mst', [
    //             'Ccode'         => $CompanyCode,
    //             'Lcode'         => $LocationCode,
    //             'Department'    => $Department,
    //             'Batch'         => $Batch,
    //             'Course_Type'   => $Course_Type,
    //             'Course'        => $Course,
    //             'Course_Code'   => $Course_Code,
    //             'Semester'      => $Semester,
    //             'Section'       => $Section,
    //             'Student_ID'    => $Student_ID,
    //             'FirstName'     => $Student_Name,
    //             'Roll_No'       => $Roll_No,
    //             'Father_Mobile' => $Mobile,
    //             'Message'       => $Message,
    //             'Status'        => 'PENDING',
    //             'Sender_ID'     => $Sender_ID,
    //             'Date'          => $Date,
    //             'Month'         => date('m', strtotime($Date)),
    //             'Year'          => date('Y', strtotime($Date)),
    //             'CreatedBy'     => $Login_User_Name,
    //             'CreatedTime'   => $createdTime
    //         ]);

    //         $Sms_Response = $this->Send_SMS_API($Mobile, $Message, $Sender_ID);

    //         $this->db->where([
    //             'Student_ID' => $Student_ID,
    //             'Date'       => $Date
    //         ])->update('SMS_Mst', [
    //             'Status'       => $Sms_Response['success'] ? 'DELIVERED' : 'FAILED',
    //             'Api_Response' => json_encode($Sms_Response),
    //             'UpdatedBy'    => $Login_User_Name,
    //             'UpdatedTime'  => date('Y-m-d H:i:s')
    //         ]);
    //     }

    //     return true;
    // }

public function Send_Absent_SMS($CompanyCode, $LocationCode, $Login_User_Name)
{
    $Date        = $this->input->post('Date');
    $Course_Type = $this->input->post('Course_Type');
    $Sender_ID   = $this->input->post('Sender_ID');
    $Absent_List = json_decode($this->input->post('Absent_List'), true);

    // echo "<pre>";print_r($Absent_List);exit;

    if (empty($Absent_List)) {
        return false;
    }

    // ✅ Remove duplicate Student_ID
    $unique_students = [];

    foreach ($Absent_List as $student) {

        if (!isset($student['Student_ID'])) continue;

        $unique_students[$student['Student_ID']] = $student;
    }

    $Absent_List = array_values($unique_students);

    foreach ($Absent_List as $student) {

        $Student_ID = $student['Student_ID'];

        // ✅ Get Student Details
        $Query_Student = $this->db->where([
            'Ccode'      => $CompanyCode,
            'Lcode'      => $LocationCode,
            'Student_ID' => $Student_ID
        ])->get('Student_Mst')->row();

        if (!$Query_Student) continue;

        // ✅ Clean Mobile Number
        $Mobile = preg_replace('/\D/', '', $student['Father_Mobile']);

        if (!preg_match('/^[6-9][0-9]{9}$/', $Mobile)) {
            continue; // Skip invalid numbers
        }

        // ✅ Get Absent Hours
        $Hours = $this->db->where([
            'Ccode'      => $CompanyCode,
            'Lcode'      => $LocationCode,
            'Student_ID' => $Student_ID,
            'Date'       => $Date
        ])->get('Hours_Attendance_Mst')->row();

        $Absent_Hours = [];

        if ($Hours) {
            for ($i = 1; $i <= 6; $i++) {
                if ($Hours->{'H' . $i} == 'A') {
                    $Absent_Hours[] = $i;
                }
            }
        }

        if (empty($Absent_Hours)) continue;

        $Hours_Text = implode(',', $Absent_Hours);

        // ✅ Message Format
        $Message = "Dear parent, {$Query_Student->FirstName} class {$Query_Student->Semester} "
                 . "{$Query_Student->Course_Code} {$Query_Student->Section} "
                 . "Absent for Hours {$Hours_Text} on "
                 . date('d-M-Y', strtotime($Date)) . " AVCWAS";

        // ✅ Insert Data
        $insertData = [
            'Ccode'         => $CompanyCode,
            'Lcode'         => $LocationCode,
            'Batch'         => $Query_Student->Batch,
            'Course_Type'   => $Course_Type,
            'Department'    => $Query_Student->Department,
            'Course'        => $Query_Student->Course,
            'Course_Code'   => $Query_Student->Course_Code,
            'Semester'      => $Query_Student->Semester,
            'Section'       => $Query_Student->Section,
            'Student_ID'    => $Student_ID,
            'FirstName'     => $Query_Student->FirstName,
            'Roll_No'       => NULL,
            'Father_Mobile' => $Mobile,
            'Attendance_Status' => 'AB',
            'Message'       => $Message,
            'Status'        => 'PENDING',
            'Sender_ID'     => $Sender_ID,
            'Date'          => $Date,
            'Month'         => date('m', strtotime($Date)),
            'Year'          => date('Y', strtotime($Date)),
            'CreatedBy'     => $Login_User_Name,
            'CreatedTime'   => date('Y-m-d H:i:s')
        ];

        try {

            // ✅ Insert
            $insert = $this->db->insert('SMS_Mst', $insertData);

            if ($insert) {

                // ✅ Send SMS AFTER insert success
                $Sms_Response = $this->Send_SMS_API($Mobile, $Message, $Sender_ID);

                // ✅ Update Status
                $this->db->where([
                    'Ccode'      => $CompanyCode,
                    'Lcode'      => $LocationCode,
                    'Student_ID' => $Student_ID,
                    'Date'       => $Date
                ])->update('SMS_Mst', [
                    'Status'       => $Sms_Response['success'] ? 'DELIVERED' : 'FAILED',
                    'Api_Response' => json_encode($Sms_Response),
                    'UpdatedBy'    => $Login_User_Name,
                    'UpdatedTime'  => date('Y-m-d H:i:s')
                ]);
            }

        } catch (Exception $e) {

            // ✅ Log real DB error
            log_message('error', 'SMS ERROR: ' . $e->getMessage());
            continue;
        }
    }

    return true;
}




private function Send_SMS_API($Mobile, $Message, $Sender_ID)
{
    $params = [
        'SenderId'      => $Sender_ID,
        'Message'       => $Message,
        'MobileNumbers' => $Mobile,
        'TemplateId'    => $this->templateId,
        'ApiKey'        => $this->apiKey,
        'ClientId'      => $this->clientId
    ];

    $url = "https://smsssl.dial4sms.com/api/v2/SendSMS?" . http_build_query($params);

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_SSL_VERIFYPEER => false
    ]);

    $response = curl_exec($ch);
    $error    = curl_error($ch);

    curl_close($ch);

    if ($error) {
        return ['success' => false, 'error' => $error];
    }

    return [
        'success'  => (strpos($response, 'Success') !== false),
        'response' => $response
    ];
}



    public function SMS_Send_Report($CompanyCode, $LocationCode){

        $Date = $this->input->post('SMS_Send_Date');

        $Sql = "SELECT * FROM SMS_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Date = '$Date'";
        return $query = $this->db->query($Sql)->result();

    }
}
