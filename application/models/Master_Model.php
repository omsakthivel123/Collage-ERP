<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class  Master_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function Campus_Details()
    {


        $Sql = "SELECT * FROM Campus_Mst";
        $Query = $this->db->query($Sql);

        return $Query->result();
    }

    public function Batch($CompanyCode, $LocationCode, $Course_Type)
    {

        $Sql = "SELECT Batch FROM Batch_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Course_Type = '$Course_Type'  AND Status = 'Active'";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }


    public function Class($CompanyCode, $LocationCode)
    {


        $Sql = "SELECT Class FROM Class_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }

    public function Section($CompanyCode, $LocationCode)
    {


        $Sql = "SELECT Section FROM Section_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);
        return $Query->result();
    }

  public function Student_Details($CompanyCode, $LocationCode)
{
    $Sql = "
        SELECT 
            S.FirstName,
            S.Last_Name,
            S.Department,
            S.Course,
            S.Course_Code,
            S.DOB,
            S.Roll_No,
            S.Student_ID,
            S.Year,
            S.Batch,
            S.Section,
            S.Admission_No

        FROM Student_Mst S

        INNER JOIN Batch_Mst B
            ON B.Ccode = S.Ccode
            AND B.Lcode = S.Lcode
            AND B.Batch = S.Batch
            AND B.Course_Type = S.Course_Type

        WHERE 
            S.Ccode = ?
            AND S.Lcode = ?
            AND S.IsActive = 'Yes'
            AND S.Admission_Status = 'Confirm'
            AND B.Status = 'Active'
    ";

    $Query = $this->db->query($Sql, [$CompanyCode, $LocationCode]);

    return ($Query->num_rows() > 0) ? $Query->result() : [];
}


    public function Student_List($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Section, $Semester)
    {

        $Sql = "SELECT Student_ID,FirstName,Last_Name,Department,Course,Admission_Status FROM Student_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department' AND Course_Type = '$Course_Type' AND Batch = '$Batch' AND Course_Code = '$Course' AND Section = '$Section' AND Semester = '$Semester' AND Admission_Status = 'Pending'";


        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function State()
    {

        $Sql = "SELECT * FROM State_Mst";
        $Query = $this->db->query($Sql);

        return $Query->result();
    }


    public function District()
    {

        $Sql = "SELECT * FROM District_Mst";
        $Query = $this->db->query($Sql);

        return $Query->result();
    }


    public function Admission_NO()
    {

        $Sql = "SELECT Admission_NO FROM Student_Mst ORDER BY Admission_NO DESC";
        $Query = $this->db->query($Sql);


        if ($Query->num_rows() > 0) {

            $Data =  $Query->row();
            $Last_ID = $Data->Admission_NO;

            $New_ID = (int)$Last_ID + 1;

            return $New_ID;
        } else {

            return '';
        }
    }




    // public function Admission_New($CompanyCode, $LocationCode, $Login_User)
    // {
    //     $AdmissionNo = $this->input->post('Admission_No');

    //     $this->db->where('Student_ID', $AdmissionNo);
    //     $this->db->where('Ccode', $CompanyCode);
    //     $this->db->where('Lcode', $LocationCode);
    //     $query = $this->db->get('Student_Mst');
    //     if ($query->num_rows() > 0) {
    //         return "student_exists";
    //     }



    //     $Student_Data = array(
    //         'Ccode'                 => $CompanyCode,
    //         'Lcode'                 => $LocationCode,
    //         'Admission_No' => $AdmissionNo,
    //         'Student_ID'            => $AdmissionNo,
    //         'University_Reg_No'     => $this->input->post('University_Reg_No'),
    //         'College_Code'          => $this->input->post('College_Code'),
    //         'Course_Type'           => $this->input->post('Course_Type'),
    //         'Course'                => $this->input->post('Course'),
    //         'Department'            => $this->input->post('Department'),
    //         'Branch'                => $this->input->post('Branch'),
    //         'Semester'              => $this->input->post('Semester'),
    //         'Academic_Year'         => $this->input->post('Academic_Year'),
    //         'Batch'                 => $this->input->post('Batch'),
    //         'Section'               => $this->input->post('Section'),
    //         'Roll_No'               => $this->input->post('Roll_No'),
    //         'Mode_of_Admission'     => $this->input->post('Mode_of_Admission'),
    //         'Quota'                 => $this->input->post('Quota'),
    //         'Medium'                => $this->input->post('Medium'),
    //         'Study_Group'           => $this->input->post('Study_Group'),
    //         'Admission_Date'        => $this->input->post('Admission_Date'),
    //         'Relieving_Date'        => $this->input->post('Relieving_Date'),
    //         'FirstName'            => $this->input->post('First_Name'),
    //         'Middle_Name'           => $this->input->post('Middle_Name'),
    //         'Last_Name'             => $this->input->post('Last_Name'),
    //         'Gender'                => $this->input->post('Gender'),
    //         'DOB'                   => $this->input->post('DOB'),
    //         'Blood_Group'           => $this->input->post('Blood_Group'),
    //         'Aadhaar_No'            => $this->input->post('Aadhaar_No'),
    //         'Nationality'           => $this->input->post('Nationality'),
    //         'Mother_Tongue'         => $this->input->post('Mother_Tongue'),
    //         'Religion'              => $this->input->post('Religion'),
    //         'Community'             => $this->input->post('Community'),
    //         'Category'              => $this->input->post('Category'),
    //         'Disability'            => $this->input->post('Disability'),
    //         'Student_Mobile'        => $this->input->post('Student_Mobile'),
    //         'Student_Email'         => $this->input->post('Student_Email'),
    //         'Address_Line1'         => $this->input->post('Address_Line1'),
    //         'Address_Line2'         => $this->input->post('Address_Line2'),
    //         'Area'                  => $this->input->post('Area'),
    //         'City'                  => $this->input->post('City'),
    //         'State'                 => $this->input->post('State'),
    //         'Country'               => $this->input->post('Country'),
    //         'Pincode'               => $this->input->post('Pincode'),
    //         'Father_Name'           => $this->input->post('Father_Name'),
    //         'Father_Mobile'         => $this->input->post('Father_Mobile'),
    //         'Father_Email'          => $this->input->post('Father_Email'),
    //         'Father_Occupation'     => $this->input->post('Father_Occupation'),
    //         'Father_Education'      => $this->input->post('Father_Education'),
    //         'Mother_Name'           => $this->input->post('Mother_Name'),
    //         'Mother_Mobile'         => $this->input->post('Mother_Mobile'),
    //         'Mother_Email'          => $this->input->post('Mother_Email'),
    //         'Mother_Occupation'     => $this->input->post('Mother_Occupation'),
    //         'Mother_Education'      => $this->input->post('Mother_Education'),
    //         'Guardian_Name'         => $this->input->post('Guardian_Name'),
    //         'Guardian_Mobile'       => $this->input->post('Guardian_Mobile'),
    //         'Guardian_Address'      => $this->input->post('Guardian_Address'),
    //         'Hostel_Status'         => $this->input->post('Hostel_Status'),
    //         'Hostel_Block'          => $this->input->post('Hostel_Block'),
    //         'Hostel_Room_No'        => $this->input->post('Hostel_Room_No'),
    //         'Bus_Status'            => $this->input->post('Bus_Status'),
    //         'Bus_Number'            => $this->input->post('Bus_Number'),
    //         'Route_Number'          => $this->input->post('Route_Number'),
    //         'Pickup_Point'          => $this->input->post('Pickup_Point'),
    //         'Tenth_Board'           => $this->input->post('Tenth_Board'),
    //         'Tenth_School'          => $this->input->post('Tenth_School'),
    //         'Tenth_Year'            => $this->input->post('Tenth_Year'),
    //         'Tenth_Roll_No'         => $this->input->post('Tenth_Roll_No'),
    //         'Tenth_Subject1'        => $this->input->post('Tenth_Subject1'),
    //         'Tenth_Subject1_Marks'  => $this->input->post('Tenth_Subject1_Marks'),
    //         'Tenth_Subject2'        => $this->input->post('Tenth_Subject2'),
    //         'Tenth_Subject2_Marks'  => $this->input->post('Tenth_Subject2_Marks'),
    //         'Tenth_Subject3'        => $this->input->post('Tenth_Subject3'),
    //         'Tenth_Subject3_Marks'  => $this->input->post('Tenth_Subject3_Marks'),
    //         'Tenth_Subject4'        => $this->input->post('Tenth_Subject4'),
    //         'Tenth_Subject4_Marks'  => $this->input->post('Tenth_Subject4_Marks'),
    //         'Tenth_Subject5'        => $this->input->post('Tenth_Subject5'),
    //         'Tenth_Subject5_Marks'  => $this->input->post('Tenth_Subject5_Marks'),
    //         'Tenth_Subject6'        => $this->input->post('Tenth_Subject6'),
    //         'Tenth_Subject6_Marks'  => $this->input->post('Tenth_Subject6_Marks'),
    //         'Tenth_Total_Marks'     => $this->input->post('Tenth_Total_Marks'),
    //         'Tenth_Max_Marks'       => $this->input->post('Tenth_Max_Marks'),
    //         'Tenth_Percentage'      => $this->input->post('Tenth_Percentage'),
    //         'Tenth_Grade'           => $this->input->post('Tenth_Grade'),
    //         'Twelfth_Board'         => $this->input->post('Twelfth_Board'),
    //         'Twelfth_School'        => $this->input->post('Twelfth_School'),
    //         'Twelfth_Year'          => $this->input->post('Twelfth_Year'),
    //         'Twelfth_Roll_No'       => $this->input->post('Twelfth_Roll_No'),
    //         'Twelfth_Stream'        => $this->input->post('Twelfth_Stream'),
    //         'Twelfth_Subject1'      => $this->input->post('Twelfth_Subject1'),
    //         'Twelfth_Subject1_Marks' => $this->input->post('Twelfth_Subject1_Marks'),
    //         'Twelfth_Subject2'      => $this->input->post('Twelfth_Subject2'),
    //         'Twelfth_Subject2_Marks' => $this->input->post('Twelfth_Subject2_Marks'),
    //         'Twelfth_Subject3'      => $this->input->post('Twelfth_Subject3'),
    //         'Twelfth_Subject3_Marks' => $this->input->post('Twelfth_Subject3_Marks'),
    //         'Twelfth_Subject4'      => $this->input->post('Twelfth_Subject4'),
    //         'Twelfth_Subject4_Marks' => $this->input->post('Twelfth_Subject4_Marks'),
    //         'Twelfth_Subject5'      => $this->input->post('Twelfth_Subject5'),
    //         'Twelfth_Subject5_Marks' => $this->input->post('Twelfth_Subject5_Marks'),
    //         'Twelfth_Subject6'      => $this->input->post('Twelfth_Subject6'),
    //         'Twelfth_Subject6_Marks' => $this->input->post('Twelfth_Subject6_Marks'),
    //         'Twelfth_Total_Marks'   => $this->input->post('Twelfth_Total_Marks'),
    //         'Twelfth_Max_Marks'     => $this->input->post('Twelfth_Max_Marks'),
    //         'Twelfth_Percentage'    => $this->input->post('Twelfth_Percentage'),
    //         'Twelfth_Grade'         => $this->input->post('Twelfth_Grade'),
    //         'Photo_Path'            => '',
    //         'Signature_Path'        => '',
    //         'RFID_Number'           => $this->input->post('RFID_Number'),
    //         'Library_Card_Number'   => $this->input->post('Library_Card_Number'),
    //         'LMS_ID'                => $this->input->post('LMS_ID'),
    //         'Phone_Verified'        => $this->input->post('Phone_Verified'),
    //         'Email_Verified'        => $this->input->post('Email_Verified'),
    //         'Previous_Qualification' => $this->input->post('Previous_Qualification'),
    //         'Previous_School_College' => $this->input->post('Previous_School_College'),
    //         'Entrance_Exam_Name'    => $this->input->post('Entrance_Exam_Name'),
    //         'Entrance_Rank'         => $this->input->post('Entrance_Rank'),
    //         'Fee_Category'          => $this->input->post('Fee_Category'),
    //         'Fee_Status'            => $this->input->post('Fee_Status'),
    //         'Scholarship_Eligible'  => $this->input->post('Scholarship_Eligible'),
    //         'Goverment_Scholarship  '  => $this->input->post('Goverment_Scholarship'),
    //         'Charity_Scholarship'  => $this->input->post('Charity_Scholarship'),
    //         'Management_Scholarship'  => $this->input->post('Management_Scholarship'),
    //         'Scholarship_Remarks'  => $this->input->post('Scholarship_Remarks'),
    //         'Charity_Amount'  => $this->input->post('Charity_Amount'),

    //         'Admission_Status'      => 'Pending',
    //         'IsActive'              => $this->input->post('IsActive'),
    //         'CreatedBy'             => $Login_User,
    //         'CreatedTime'           => date('Y-m-d H:i:s'),
    //         'UpdatedBy'             => $Login_User,
    //         'UpdatedTime'           => date('Y-m-d H:i:s')
    //     );


    //         echo"<pre>";print_r($Student_Data);exit;


    //     $this->db->insert('Student_Mst', $Student_Data);
    //     if ($this->db->affected_rows() == 0) {
    //         return "insert_failed";
    //     }

    //     $Course      = $this->input->post('Course');
    //     $Department  = $this->input->post('Department');
    //     $Batch       = $this->input->post('Batch');
    //     $Course_Type = $this->input->post('Course_Type');

    //     $Sql = "SELECT * FROM Fees_Mst 
    //         WHERE Ccode = '$CompanyCode' 
    //           AND Lcode = '$LocationCode' 
    //           AND Course_Type = '$Course_Type' 
    //           AND Batch = '$Batch' 
    //           AND Department = '$Department' 
    //           AND Fees_Type = 'Admission Fee' 
    //           AND Course = '$Course'";

    //     $Fees_Data = $this->db->query($Sql)->row();
    //     if ($Fees_Data) {
    //         $this->db->where('Student_ID', $AdmissionNo);
    //         $this->db->where('Fees_ID', $Fees_Data->Fees_ID);
    //         $existing_fee = $this->db->get('Student_Fees_Mst');
    //         if ($existing_fee->num_rows() == 0) {

    //             $Insert_Fees = [
    //                 'Ccode'          => $CompanyCode,
    //                 'Lcode'          => $LocationCode,
    //                 'Course_Type'    => $Course_Type,
    //                 'Course'         => $Course,
    //                 'Semester'       => $this->input->post('Semester'),
    //                 'Department'     => $Department,
    //                 'Batch'          => $Batch,
    //                 'Section'        => $this->input->post('Section'),
    //                 'Student_ID'     => $AdmissionNo,
    //                 'Student_Name'   => $this->input->post('First_Name') . ' ' . $this->input->post('Last_Name'),
    //                 'Fees_ID'        => $Fees_Data->Fees_ID,
    //                 'Fees_Type'      => "Admission Fee",
    //                 'Term'           => $Fees_Data->Term,
    //                 'Fees'           => $Fees_Data->Fees,
    //                 'Amount'         => $Fees_Data->Fees,
    //                 'Paid_Amount'    => 0,
    //                 'Pending_Amount' => $Fees_Data->Fees,
    //                 'Payment_Status' => "Pending",
    //                 'CreatedBy'      => $Login_User,
    //                 'CreatedTime'    => date('Y-m-d H:i:s'),
    //                 'UpdatedBy'      => $Login_User,
    //                 'UpdatedTime'    => date('Y-m-d H:i:s')
    //             ];



    //             $this->db->insert('Student_Fees_Mst', $Insert_Fees);
    //         }
    //     }

    //     return "success";
    // }



            public function Admission_New($CompanyCode, $LocationCode, $Login_User)
    {

        $AdmissionNo = $this->input->post('Admission_No');

        // CHECK IF STUDENT RECORD ALREADY EXIST
        $this->db->where('Admission_No', $AdmissionNo);
        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $CheckExist = $this->db->get('Student_Mst')->row();

        if (!$CheckExist) {
            return "no_record_found";  // Not found to update
        }

        /* ================= PHOTO UPLOAD ================= */

        /* ================= PHOTO UPLOAD ================= */

        $PhotoPath = $CheckExist->Photo_Path; // old photo

        if (!empty($_FILES['StudentImage']['name'])) {

            $StudentID = $CheckExist->Student_ID;
            $RollNo = $CheckExist->Roll_No;

            $uploadPath = FCPATH . 'assets/Images/Students/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }


            $extension = strtolower(pathinfo($_FILES['StudentImage']['name'], PATHINFO_EXTENSION));


            $FileName = $StudentID . ' (' . $RollNo . ').' . $extension;


            $FileName = preg_replace('/[^A-Za-z0-9\-\(\)\. ]/', '', $FileName);

            $config = [
                'upload_path' => $uploadPath,
                'allowed_types' => 'jpg|jpeg|png',
                'max_size' => 2048,
                'file_name' => $FileName,
                'overwrite' => TRUE
            ];

            $this->load->library('upload');
            $this->upload->initialize($config);

            if ($this->upload->do_upload('StudentImage')) {

                $PhotoPath = $FileName;

            }

        }

        $BasePath = FCPATH . 'assets/Images/Student_Documents/';

        $document_fields = [
            'Aadhaar_Card' => ['column' => 'Aadhaar_Card_Document', 'folder' => 'Aadhaar_Card_Details'],
            'Admission_Form' => ['column' => 'Admission_Form', 'folder' => 'Admission_Form'],
            'Bank_Pass_Book' => ['column' => 'Bank_Pass_Book', 'folder' => 'Bank_Pass_Book'],
            'Community_Certificate' => ['column' => 'Community_Certificate', 'folder' => 'Community_Certificate'],
            'Transfer_Certificate' => ['column' => 'Transfer_Certificate', 'folder' => 'Transfer_Certificate'],
            'SSLC_MarkSheet' => ['column' => 'SSLC_MarkSheet', 'folder' => 'SSLC_Mark_Sheet'],
            'HSC_XI_MarkSheet' => ['column' => 'HSC_XI_MarkSheet', 'folder' => 'HSC_XI_Marksheet'],
            'HSC_XII_MarkSheet' => ['column' => 'HSC_XII_MarkSheet', 'folder' => 'HSC_XII_Marksheet']
        ];

        $Uploaded_Documents = [];

        foreach ($document_fields as $input_name => $details) {

            if (!empty($_FILES[$input_name]['name'])) {

                $StudentID = $CheckExist->Student_ID;

                $folderPath = $BasePath . $details['folder'] . '/';

                if (!is_dir($folderPath)) {
                    mkdir($folderPath, 0777, true);
                }

                $originalName = pathinfo($_FILES[$input_name]['name'], PATHINFO_FILENAME);
                $extension = strtolower(pathinfo($_FILES[$input_name]['name'], PATHINFO_EXTENSION));

                $originalName = preg_replace('/[^A-Za-z0-9\-_]/', '', $originalName);

                $NewFileName = $StudentID . '_' . $originalName . '.' . $extension;

                $config = [
                    'upload_path' => $folderPath,
                    'allowed_types' => '*',
                    'max_size' => 4096,
                    'file_name' => $NewFileName,
                    'overwrite' => TRUE
                ];
                $this->load->library('upload');
                $this->upload->initialize($config);

                if ($this->upload->do_upload($input_name)) {
                    $Uploaded_Documents[$details['column']] = $NewFileName;
                }
            }
        }


        $Course_Code = $this->input->post('Courses');
        $sql = "SELECT DISTINCT Course 
        FROM Course_Mst 
        WHERE Ccode = '$CompanyCode' 
        AND Lcode = '$LocationCode' 
        AND Course_Code = '$Course_Code'";

        $Query = $this->db->query($sql, array($CompanyCode, $LocationCode, $Course_Code));
        $Result = $Query->row();

        $Course_Name = !empty($Result) ? $Result->Course : '';


        $Student_Data = array(
            // 'Ccode'                 => $CompanyCode,
            // 'Lcode'                 => $LocationCode,
            // 'Admission_No' => $AdmissionNo,
            // 'Student_ID'            => $AdmissionNo,
            // 'University_Reg_No' => $this->input->post('University_Reg_No'),
            // 'College_Code' => $this->input->post('College_Code'),
            'Course_Type' => $this->input->post('Course_Types'),
            'Course_Code' => $Course_Code,
            'Course' => $Course_Name,
            'Department' => $this->input->post('Departments'),
            // 'Branch' => $this->input->post('Branch'),
            'Semester' => $this->input->post('Semester'),
            // 'Academic_Year' => $this->input->post('Academic_Year'),
            'Batch' => $this->input->post('Batch'),
            'Section' => $this->input->post('Section'),
            'Roll_No' => $this->input->post('Roll_No'),
            'Mode_of_Admission' => $this->input->post('Mode_of_Admission'),
            'Quota' => $this->input->post('Quota'),
            'University_Reg_No' => $this->input->post('University_Reg_No'),
            'Medium' => $this->input->post('Medium'),
            'Study_Group' => $this->input->post('Study_Group'),
            'UMIS_No' => $this->input->post('UMIS_No'),
            'APAAR' => $this->input->post('APAAR'),
            // 'Admission_Date' => $this->input->post('Admission_Date'),
            'Relieving_Date' => $this->input->post('Relieving_Date'),
            'Co_Curricular_Activities' => $this->input->post('Co_Curricular_Activities'),
            'FirstName' => $this->input->post('First_Name'),
            'Middle_Name' => $this->input->post('Middle_Name'),
            'Last_Name' => $this->input->post('Last_Name'),
            'Gender' => $this->input->post('Gender'),
            'DOB' => $this->input->post('DOB'),
            'Age' => $this->input->post('Age'),
            'Blood_Group' => $this->input->post('Blood_Group'),
            'Aadhaar_No' => $this->input->post('Aadhaar_No'),
            'Nationality' => $this->input->post('Nationality'),
            'Mother_Tongue' => $this->input->post('Mother_Tongue'),
            'Religion' => $this->input->post('Religion'),
            'Community' => $this->input->post('Community'),
            'Category' => $this->input->post('Category'),
            'Volunteers' => $this->input->post('Volunteers'),
            'Disability' => $this->input->post('Disability'),
            'Student_Mobile' => $this->input->post('Student_Mobile'),
            'Student_Email' => $this->input->post('Student_Email'),
            'Place_Of_Birth' => $this->input->post('Place_Of_Birth'),
            'Address_Line1' => $this->input->post('Address_Line1'),
            'Address_Line2' => $this->input->post('Address_Line2'),
            'Area' => $this->input->post('Area'),
            'Post_Office' => $this->input->post('Post_Office'),
            'City' => $this->input->post('City'),
            'State' => $this->input->post('State'),
            'Country' => $this->input->post('Country'),
            'Pincode' => $this->input->post('Pincode'),
            'Father_Name' => $this->input->post('Father_Name'),
            'Father_Mobile' => $this->input->post('Father_Mobile'),
            'Father_Email' => $this->input->post('Father_Email'),
            'Father_Occupation' => $this->input->post('Father_Occupation'),
            'Father_Income' => $this->input->post('Father_Income'),
            'Father_Education' => $this->input->post('Father_Education'),
            'Mother_Name' => $this->input->post('Mother_Name'),
            'Mother_Mobile' => $this->input->post('Mother_Mobile'),
            'Mother_Email' => $this->input->post('Mother_Email'),
            'Mother_Occupation' => $this->input->post('Mother_Occupation'),
            'Mother_Income' => $this->input->post('Mother_Income'),
            'Mother_Education' => $this->input->post('Mother_Education'),
            'Siblings_Status' => $this->input->post('Siblings_Status'),
            'Siblings_Details' => $this->input->post('Siblings_Details'),
            'Guardian_Name' => $this->input->post('Guardian_Name'),
            'Guardian_Mobile' => $this->input->post('Guardian_Mobile'),
            'Guardian_Address' => $this->input->post('Guardian_Address'),
            'Hostel_Status' => $this->input->post('Hostel_Status'),
            'Hostel_Block' => $this->input->post('Hostel_Block'),
            'Hostel_Room_No' => $this->input->post('Hostel_Room_No'),
            'Bus_Status' => $this->input->post('Bus_Status'),
            'Bus_Number' => $this->input->post('Bus_Number'),
            'Route_Number' => $this->input->post('Route_Number'),
            'Mode_Of_Transport' => $this->input->post('Mode_Of_Transport'),
            'Pickup_Point' => $this->input->post('Pickup_Point'),
            'Tenth_Board' => $this->input->post('Tenth_Board'),
            'Tenth_School' => $this->input->post('Tenth_School'),
            'Tenth_Year' => $this->input->post('Tenth_Year'),
            'Tenth_Roll_No' => $this->input->post('Tenth_Roll_No'),
            'Tenth_Subject1' => $this->input->post('Tenth_Subject1'),
            'Tenth_Subject1_Marks' => $this->input->post('Tenth_Subject1_Marks'),
            'Tenth_Subject2' => $this->input->post('Tenth_Subject2'),
            'Tenth_Subject2_Marks' => $this->input->post('Tenth_Subject2_Marks'),
            'Tenth_Subject3' => $this->input->post('Tenth_Subject3'),
            'Tenth_Subject3_Marks' => $this->input->post('Tenth_Subject3_Marks'),
            'Tenth_Subject4' => $this->input->post('Tenth_Subject4'),
            'Tenth_Subject4_Marks' => $this->input->post('Tenth_Subject4_Marks'),
            'Tenth_Subject5' => $this->input->post('Tenth_Subject5'),
            'Tenth_Subject5_Marks' => $this->input->post('Tenth_Subject5_Marks'),
            'Tenth_Subject6' => $this->input->post('Tenth_Subject6'),
            'Tenth_Subject6_Marks' => $this->input->post('Tenth_Subject6_Marks'),
            'Tenth_Total_Marks' => $this->input->post('Tenth_Total_Marks'),
            'Tenth_Max_Marks' => $this->input->post('Tenth_Max_Marks'),
            'Tenth_Percentage' => $this->input->post('Tenth_Percentage'),
            'Tenth_Grade' => $this->input->post('Tenth_Grade'),
            'Twelfth_Board' => $this->input->post('Twelfth_Board'),
            'Twelfth_School' => $this->input->post('Twelfth_School'),
            'Twelfth_Year' => $this->input->post('Twelfth_Year'),
            'Twelfth_Roll_No' => $this->input->post('Twelfth_Roll_No'),
            'Twelfth_Stream' => $this->input->post('Twelfth_Stream'),
            'Twelfth_Subject1' => $this->input->post('Twelfth_Subject1'),
            'Twelfth_Subject1_Marks' => $this->input->post('Twelfth_Subject1_Marks'),
            'Twelfth_Subject2' => $this->input->post('Twelfth_Subject2'),
            'Twelfth_Subject2_Marks' => $this->input->post('Twelfth_Subject2_Marks'),
            'Twelfth_Subject3' => $this->input->post('Twelfth_Subject3'),
            'Twelfth_Subject3_Marks' => $this->input->post('Twelfth_Subject3_Marks'),
            'Twelfth_Subject4' => $this->input->post('Twelfth_Subject4'),
            'Twelfth_Subject4_Marks' => $this->input->post('Twelfth_Subject4_Marks'),
            'Twelfth_Subject5' => $this->input->post('Twelfth_Subject5'),
            'Twelfth_Subject5_Marks' => $this->input->post('Twelfth_Subject5_Marks'),
            'Twelfth_Subject6' => $this->input->post('Twelfth_Subject6'),
            'Twelfth_Subject6_Marks' => $this->input->post('Twelfth_Subject6_Marks'),
            'Twelfth_Total_Marks' => $this->input->post('Twelfth_Total_Marks'),
            'Twelfth_Max_Marks' => $this->input->post('Twelfth_Max_Marks'),
            'Twelfth_Percentage' => $this->input->post('Twelfth_Percentage'),
            'Twelfth_Grade' => $this->input->post('Twelfth_Grade'),
            'Entrance_Exam_Name' => $this->input->post('Entrance_Exam_Name'),
            'Photo_Path' => $PhotoPath,
            'Signature_Path' => '',
            'RFID_Number' => $this->input->post('RFID_Number'),
            'Library_Card_Number' => $this->input->post('Library_Card_Number'),
            'LMS_ID' => $this->input->post('LMS_ID'),
            'Phone_Verified' => $this->input->post('Phone_Verified'),
            'Email_Verified' => $this->input->post('Email_Verified'),
            'Previous_Qualification' => $this->input->post('Previous_Qualification'),
            'Previous_School_College' => $this->input->post('Previous_School_College'),
            'Examination_Passed' => $this->input->post('Examination_Passed'),
            'Entrance_Rank' => $this->input->post('Entrance_Rank'),
            'Fee_Category' => $this->input->post('Fee_Category'),
            'Fee_Status' => $this->input->post('Fee_Status'),
            'Scholarship_Eligible' => $this->input->post('Scholarship_Eligible'),
            'Goverment_Scholarship' => $this->input->post('Goverment_Scholarship'),
            'Charity_Scholarship' => $this->input->post('Charity_Scholarship'),
            'Management_Scholarship' => $this->input->post('Management_Scholarship'),
            'Scholarship_Remarks' => $this->input->post('Scholarship_Remarks'),
            'Referred_by' => $this->input->post('Referred_by'),
            'Charity_Amount' => $this->input->post('Charity_Amount'),
            'Document_Enclosed' => !empty($this->input->post('Document_Enclosed'))
                ? implode(',', $this->input->post('Document_Enclosed'))
                : '',
            'IsActive' => $this->input->post('IsActive'),
            'Reason_For_Relieving' => $this->input->post('Reason_For_Relieving'),
            'IFSC_Code' => $this->input->post('IFSC_Code'),
            'Bank_Name' => $this->input->post('Bank_Name'),
            'Bank_Address' => $this->input->post('Bank_Address'),
            'MICR_No' => $this->input->post('MICR_No'),
            'Account_No' => $this->input->post('Account_No'),
			'UG_Degree_Type' => $this->input->post('UG_Degree_Type'),
            'UG_Degree' => $this->input->post('UG_Degree'),
            'UG_Year_Of_Passing' => $this->input->post('UG_Year_Of_Passing'),
            'UG_University_Name' => $this->input->post('UG_University_Name'),
            'UG_Institution_Name' => $this->input->post('UG_Institution_Name'),
            'UG_Mode' => $this->input->post('UG_Mode'),
            'UG_Pass_Percentage' => $this->input->post('UG_Pass_Percentage'),
            'UG_Specialization' => $this->input->post('UG_Specialization'),
            'UpdatedBy' => $Login_User,
            'UpdatedTime' => date('Y-m-d H:i:s')
        );

        $Student_Data = array_merge($Student_Data, $Uploaded_Documents);



        

        // RUN UPDATE
        $this->db->where('Admission_No', $AdmissionNo);
        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);

        if ($this->db->update('Student_Mst', $Student_Data)) {
            return "update_success";
        } else {
            return "no_change";
        }


    }


    public function Faculty_List($CompanyCode, $LocationCode, $Faculty_Type)
    {

        $Sql = "SELECT * FROM Faculty_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND CatName = '$Faculty_Type' ";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Department($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Department FROM Department_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Bank()
    {

        $Sql = "SELECT * FROM Bank_Mst";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Faculty_ID()
    {
        $Sql = "SELECT TOP 1 Faculty_ID 
            FROM Faculty_Mst 
            WHERE Faculty_ID LIKE 'AVCW%' 
            ORDER BY Faculty_ID DESC";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            $Last_ID = $Query->row()->Faculty_ID;

            $Number = (int) substr($Last_ID, 4);

            $Next_Number = $Number + 1;

            return 'AVCW' . str_pad($Next_Number, 5, '0', STR_PAD_LEFT);
        } else {

            return 'AVCW00001';
        }
    }



  public function Faculty_Reg_New($CompanyCode, $LocationCode, $Login_User)
    {
        $FacultyID = $this->input->post('FacultyID');

        $Faculty_Image = '';
        if (!empty($_FILES['Faculty_Image']['name'])) {
            $ext = pathinfo($_FILES['Faculty_Image']['name'], PATHINFO_EXTENSION);
            $file_name = $FacultyID . '.' . $ext;
            $path = './assets/Images/Faculty/Faculty_Profile/';

            $config['upload_path'] = $path;
            $config['allowed_types'] = '*';
            $config['max_size'] = '0';
            $config['file_name'] = $file_name;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('Faculty_Image')) {
                $Faculty_Image = $file_name;
            }
        }

        $Form16File = '';
        if (!empty($_FILES['Form16File']['name'])) {
            $config2['upload_path'] = './assets/Images/Faculty/Faculty_Form_16/';
            $config2['allowed_types'] = '*';
            $config2['max_size'] = '0';
            $config2['file_name'] = $FacultyID . "_Form16";

            $this->upload->initialize($config2);

            if ($this->upload->do_upload('Form16File')) {
                $Form16File = $this->upload->data('file_name');
            }
        }

        $PassbookFile = '';
        if (!empty($_FILES['PassbookFile']['name'])) {
            $config3['upload_path'] = './assets/Images/Faculty/Faculty_Passbook/';
            $config3['allowed_types'] = '*';
            $config3['max_size'] = '0';
            $config3['file_name'] = $FacultyID . "_Passbook";

            $this->upload->initialize($config3);

            if ($this->upload->do_upload('PassbookFile')) {
                $PassbookFile = $this->upload->data('file_name');
            }
        }


        $Initial    = trim($this->input->post('Initial'));
        $FirstName  = trim($this->input->post('FirstName'));

        $FullName = $Initial . " " . $FirstName;



        $Faculty_Data = array(
            'Ccode'           => $CompanyCode,
            'Lcode'           => $LocationCode,
            'CatName'         => $this->input->post('Category'),
            'Department'      => $this->input->post('Department'),
            'Faculty_ID'      => $FacultyID,
            'FirstName'       => $this->input->post('FirstName'),
            'Title'           => $this->input->post('Title'),
            'Initial'         => $this->input->post('Initial'),
            'Gender'          => $this->input->post('Gender'),
            'DOB'             => $this->input->post('DOB'),
            'MobileNo'        => $this->input->post('MobileNo'),
            'Email'           => $this->input->post('Email'),
            'MaritalStatus'   => $this->input->post('MaritalStatus'),
            'SpouseName'      => $this->input->post('SpouseName'),
            'SpouseMobileNo'  => $this->input->post('SpouseMobileNo'),
            'SpouseEmail'     => $this->input->post('SpouseEmail'),
            'PresentAddress'  => $this->input->post('PresentAddress'),
            'PresentCity'     => $this->input->post('PresentCity'),
            'PresentState'    => $this->input->post('PresentState'),
            'PresentCountry'  => $this->input->post('PresentCountry'),
            'PresentPincode'  => $this->input->post('PresentPincode'),
            'PermanentAddress' => $this->input->post('PermanentAddress'),
            'PermanentCity'   => $this->input->post('PermanentCity'),
            'PermanentState'  => $this->input->post('PermanentState'),
            'PermanentCountry' => $this->input->post('PermanentCountry'),
            'PermanentPincode' => $this->input->post('PermanentPincode'),
            'AadhaarNo'       => $this->input->post('AadhaarNo'),
            'PANNo'           => $this->input->post('PANNo'),
            'Form16File'      => $Form16File,
            'BankName'        => $this->input->post('BankName'),
            'BranchName'      => $this->input->post('BranchName'),
            'AccountNo'       => $this->input->post('AccountNo'),
            'IFSCCode'        => $this->input->post('IFSCCode'),
            'PassbookFile'    => $PassbookFile,
            'DOJ'             => $this->input->post('DOJ'),
            'DOR'             => $this->input->post('DOR'),
            'Faculty_Image'   => $Faculty_Image,
            'Designation'     => $this->input->post('Designation'),
            'Status'          => $this->input->post('Status'),
            'IsActive'        => $this->input->post('IsActive'),
            'CreatedBy'       => $Login_User,
            'CreatedTime'     => date('Y-m-d H:i:s'),
            'UpdatedBy'       => $Login_User,
            'UpdatedTime'     => date('Y-m-d H:i:s'),
            'UserName'         =>  $this->input->post('MobileNo'),
            'Password'        => $this->input->post('DOB'),
        );

        // echo "<pre>";print_r($Faculty_Data);exit;

        $this->db->insert('Faculty_Mst', $Faculty_Data);


        $Faculty_Login_Data = array(
            'Ccode'           => $CompanyCode,
            'Lcode'           => $LocationCode,
            'Department'      => $this->input->post('Department'),
            'UserRole'        => 'STAFF',
            'Designation'     => $this->input->post('Designation'),
            'UserID'          => $this->input->post('MobileNo'),
            'Faculty_ID'      => $FacultyID,
            'UserName'         => $this->input->post('FirstName'),
            'Password'        => $this->input->post('DOB'),
            'Confirm_Password'     => $this->input->post('DOB'),
            'Status'          => 'Yes',
            'CreatedBy'       => $Login_User,
            'CreatedTime'     => date('Y-m-d H:i:s'),
            'UpdatedBy'       => $Login_User,
            'UpdatedTime'     => date('Y-m-d H:i:s')
        );

        $this->db->insert('Faculty_Login_Mst', $Faculty_Login_Data);

        $Password = $this->input->post('DOB');
        $HashedPassword = md5($Password);


        $Faculty_Login_Main_Data = array(
            'Ccode'           => $CompanyCode,
            'Lcode'           => $LocationCode,
            'Department'      => $this->input->post('Department'),
            'UserRole'        => 'STAFF',
            'UserID'          => $this->input->post('MobileNo'),
            'UserName'        => $this->input->post('FirstName'),
            // ✅ FIXED PASSWORD
            'Password'         => $HashedPassword,
            'Confirm_Password' => $HashedPassword,
            'Status'          => 'Yes',
            'CreatedBy'       => $Login_User,
            'CreatedTime'     => date('Y-m-d H:i:s'),
            'UpdatedBy'       => $Login_User,
            'UpdatedTime'     => date('Y-m-d H:i:s')
        );

        $this->db->insert('Login_Mst', $Faculty_Login_Main_Data);


        $Qualifications  = $this->input->post('Qualification');
        $Universities    = $this->input->post('University');
        $Years           = $this->input->post('YearOfPassing');
        $Percentages     = $this->input->post('Percentage');

        if (is_array($Qualifications)) {

            for ($i = 0; $i < count($Qualifications); $i++) {

                if (trim($Qualifications[$i]) == '') continue;

                $EduCertFile = '';

                if (!empty($_FILES['EduCertificate']['name'][$i])) {

                    $_FILES['singleEdu']['name']     = $_FILES['EduCertificate']['name'][$i];
                    $_FILES['singleEdu']['type']     = $_FILES['EduCertificate']['type'][$i];
                    $_FILES['singleEdu']['tmp_name'] = $_FILES['EduCertificate']['tmp_name'][$i];
                    $_FILES['singleEdu']['error']    = $_FILES['EduCertificate']['error'][$i];
                    $_FILES['singleEdu']['size']     = $_FILES['EduCertificate']['size'][$i];

                    $config_edu = array(
                        'upload_path'   => './assets/Images/Faculty/Faculty_Education/',
                        'allowed_types' => '*',
                        'max_size'      => 0,
                        'file_name'     => $FacultyID . "_Edu_" . $i
                    );

                    $this->load->library('upload');
                    $this->upload->initialize($config_edu, TRUE); 

                    if ($this->upload->do_upload('singleEdu')) {
                        $EduCertFile = $this->upload->data('file_name');
                    }
                }

                $eduData = array(
                    'Ccode'         => $CompanyCode,
                    'Lcode'         => $LocationCode,
                    'Faculty_ID'    => $FacultyID,
                    'Qualification' => $Qualifications[$i],
                    'University'    => $Universities[$i] ?? '',
                    'YearOfPassing' => $Years[$i] ?? '',
                    'Percentage'    => $Percentages[$i] ?? '',
                    'Certificate'   => $EduCertFile
                );

                $this->db->insert('Faculty_Education_Mst', $eduData);
            }
        }

        $WorkOrg   = $this->input->post('WorkOrg');
        $WorkDesig = $this->input->post('WorkDesig');
        $WorkFrom  = $this->input->post('WorkFrom');
        $WorkTo    = $this->input->post('WorkTo');

        if (is_array($WorkOrg)) {

            for ($i = 0; $i < count($WorkOrg); $i++) {

                if (trim($WorkOrg[$i]) == '') continue;

                $WorkCertFile = '';

                if (!empty($_FILES['WorkFile']['name'][$i])) {

                    $_FILES['singleWork']['name']     = $_FILES['WorkFile']['name'][$i];
                    $_FILES['singleWork']['type']     = $_FILES['WorkFile']['type'][$i];
                    $_FILES['singleWork']['tmp_name'] = $_FILES['WorkFile']['tmp_name'][$i];
                    $_FILES['singleWork']['error']    = $_FILES['WorkFile']['error'][$i];
                    $_FILES['singleWork']['size']     = $_FILES['WorkFile']['size'][$i];

                    $config_work = array(
                        'upload_path'   => './assets/Images/Faculty/Faculty_WorkExp/',
                        'allowed_types' => '*',
                        'max_size'      => 0,
                        'file_name'     => $FacultyID . "_Work_" . $i
                    );

                    $this->load->library('upload');
                    $this->upload->initialize($config_work, TRUE); 

                    if ($this->upload->do_upload('singleWork')) {
                        $WorkCertFile = $this->upload->data('file_name');
                    }
                }

                $workData = array(
                    'Ccode'        => $CompanyCode,
                    'Lcode'        => $LocationCode,
                    'Faculty_ID'   => $FacultyID,
                    'Organization' => $WorkOrg[$i],
                    'Designation'  => $WorkDesig[$i] ?? '',
                    'FromDate'     => $WorkFrom[$i] ?? '',
                    'ToDate'       => $WorkTo[$i] ?? '',
                    'ExperienceCertificate' => $WorkCertFile
                );

                $this->db->insert('Faculty_WorkExp_Mst', $workData);
            }
        }

        return "success";
    }




    public function Student_Profile($CompanyCode, $LocationCode, $StudentID)
    {

        $Sql = "SELECT * FROM Student_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Admission_No = '$StudentID'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->row();
        } else {

            return 0;
        }
    }


    public function Student_Profile_Update($CompanyCode, $LocationCode, $Login_User)
    {
        $AdmissionNo = $this->input->post('AdmissionNo');
        $this->db->where('StudentID', $AdmissionNo);
        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $query = $this->db->get('Student_Mst');

        if ($query->num_rows() > 0) {

            $Student_Data = array(
                'FirstName' => $this->input->post('FirstName'),
                'MiddleName' => $this->input->post('MiddleName'),
                'LastName' => $this->input->post('LastName'),
                'Gender' => $this->input->post('Gender'),
                'DOB' => $this->input->post('DOB'),
                'BloodGroup' => $this->input->post('BloodGroup'),
                'AadhaarNo' => $this->input->post('AadhaarNo'),
                'StudentMobile' => $this->input->post('StudentMobile'),
                'StudentEmail' => $this->input->post('StudentEmail'),
                'FatherName' => $this->input->post('FatherName'),
                'FatherMobile' => $this->input->post('FatherMobile'),
                'FatherOccupation' => $this->input->post('FatherOccupation'),
                'FatherEducation' => $this->input->post('FatherEducation'),
                'MotherName' => $this->input->post('MotherName'),
                'MotherMobile' => $this->input->post('MotherMobile'),
                'MotherOccupation' => $this->input->post('MotherOccupation'),
                'MotherEducation' => $this->input->post('MotherEducation'),
                'GuardianName' => $this->input->post('GuardianName'),
                'GuardianMobile' => $this->input->post('GuardianMobile'),
                'Religion' => $this->input->post('Religion'),
                'Community' => $this->input->post('Community'),
                'Address' => $this->input->post('Address'),
                'City' => $this->input->post('District'),
                'State' => $this->input->post('State'),
                'Pincode' => $this->input->post('Pincode'),
                'AdmissionDate' => $this->input->post('AdmissionDate'),
                'RelievingDate' => $this->input->post('RelievingDate'),
                'Medium' => $this->input->post('MediumInstitution'),
                'Disability' => $this->input->post('DisabilityGroupName'),
                'Status' => $this->input->post('Status'),
                'UpdatedBy' => $Login_User,
                'UpdatedTime' => date('Y-m-d H:i:s'),
            );

            $this->db->where('StudentID', $AdmissionNo);
            $this->db->where('Ccode', $CompanyCode);
            $this->db->where('Lcode', $LocationCode);
            $this->db->update('Student_Mst', $Student_Data);

            return "success";
        }
    }

    public function Faculty_Profile($CompanyCode, $LocationCode, $Faculty_ID)
    {

        $Sql = "SELECT * FROM Faculty_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Faculty_ID = '$Faculty_ID'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->row();
        } else {

            return 0;
        }
    }

  public function Faculty_Education($CompanyCode, $LocationCode, $Faculty_ID)
    {

        $Sql = "SELECT * FROM Faculty_Education_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Faculty_ID = '$Faculty_ID'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {
        }
    }

    public function Faculty_Work_Exp($CompanyCode, $LocationCode, $Faculty_ID)
    {

        $Sql = "SELECT * FROM Faculty_WorkExp_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Faculty_ID = '$Faculty_ID'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {
        }
    }

     public function Faculty_Profile_Update($CompanyCode, $LocationCode, $Login_User)
    {
        $FacultyID = $this->input->post('Faculty_ID');
		 
		$Title = $this->input->post('Title');
        $FirstName = $this->input->post('FirstName');
        $Initial = $this->input->post('Initial');
		 
		 $Faculty_Name = trim($Title . ' ' . $FirstName . ' ' . $Initial);

        // Prepare data array
         $Faculty_Data = array(
            'Department' => $this->input->post('Department'),
            'Title' => $Title,
            'FirstName' => $FirstName,
            'MiddleName' => $this->input->post('MiddleName'),
            'LastName' => $this->input->post('LastName'),
            'Initial' => $Initial,
            'Gender' => $this->input->post('Gender'),
            'DOB' => $this->input->post('DOB'),
            'MobileNo' => $this->input->post('MobileNo'),
            'Email' => $this->input->post('Email'),
            'MaritalStatus' => $this->input->post('MaritalStatus'),
            'SpouseName' => $this->input->post('SpouseName'),
            'SpouseMobileNo' => $this->input->post('SpouseMobileNo'),
            'SpouseEmail' => $this->input->post('SpouseEmail'),
            'PresentAddress' => $this->input->post('PresentAddress'),
            'PresentCity' => $this->input->post('PresentCity'),
            'PresentState' => $this->input->post('PresentState'),
            'PresentCountry' => $this->input->post('PresentCountry'),
            'PresentPincode' => $this->input->post('PresentPincode'),
            'PermanentAddress' => $this->input->post('PermanentAddress'),
            'PermanentCity' => $this->input->post('PermanentCity'),
            'PermanentState' => $this->input->post('PermanentState'),
            'PermanentCountry' => $this->input->post('PermanentCountry'),
            'PermanentPincode' => $this->input->post('PermanentPincode'),
            'AadhaarNo' => $this->input->post('AadhaarNo'),
            'PANNo' => $this->input->post('PANNo'),
            'BankName' => $this->input->post('BankName'),
            'BranchName' => $this->input->post('BranchName'),
            'AccountNo' => $this->input->post('AccountNo'),
            'IFSCCode' => $this->input->post('IFSCCode'),
            'DOJ' => $this->input->post('DOJ'),
            'DOR' => $this->input->post('DOR'),
            'Designation' => $this->input->post('Designation'),
            'Status' => $this->input->post('Status'),
            'IsActive' => $this->input->post('IsActive'),
            'UpdatedBy' => $this->session->userdata('UserID'),
            'UpdatedTime' => date('Y-m-d H:i:s')
        );

        // echo '<pre>';
        // print_r($Faculty_Data);exit;



        if (!empty($_FILES['Faculty_Image']['name'])) {
            $Faculty_Data['Faculty_Image'] = $this->upload->data('file_name');
        }

        if (!empty($_FILES['Form16File']['name'])) {
            $Faculty_Data['Form16File'] = $this->upload->data('Form16File');
        }

        if (!empty($_FILES['PassbookFile']['name'])) {
            $Faculty_Data['PassbookFile'] = $this->upload->data('PassbookFile');
        }


        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Faculty_ID', $FacultyID);
        $this->db->update('Faculty_Mst', $Faculty_Data);
		 
		$Class_Incharge_Update = array(
            'Faculty_Name' => $Faculty_Name
        );

        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Faculty_ID', $FacultyID);
        $this->db->update('Class_Incharge_Mst', $Class_Incharge_Update);

       
        $HOD_Update = array(
            'Faculty_Name' => $Faculty_Name
        );

        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Faculty_ID', $FacultyID);
        $this->db->update('HOD_Mst', $HOD_Update);

        return "success";
    }




    public function Area_List($CompanyCode, $LocationCode)
    {


        $Sql = "SELECT Route_ID,Route,Area,Area_ID FROM Area_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function insert_batch($data)
    {
        $insert_data = [];
        $skipped = 0;

        foreach ($data as $row) {

            $this->db->where('Ccode', $row['Ccode']);
            $this->db->where('Lcode', $row['Lcode']);
            $this->db->where('Holiday_Date', $row['Holiday_Date']);
            $query = $this->db->get("Leave_Details_Mst");

            if ($query->num_rows() == 0) {

                $insert_data[] = $row;
            } else {

                $skipped++;
            }
        }

        if (!empty($insert_data)) {
            $this->db->insert_batch("Leave_Details_Mst", $insert_data);
        }

        return [
            "inserted" => count($insert_data),
            "skipped"  => $skipped
        ];
    }


    public function Course_Type($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Course_Type FROM Course_Type_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Course($CompanyCode, $LocationCode, $Course_Type, $Department)
    {

        $Sql = "SELECT Course_Code FROM Course_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Course_Type = '$Course_Type' AND Department = '$Department'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Semester($CompanyCode, $LocationCode, $Course_Type)
    {

        $Sql = "SELECT Semester FROM Semester_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Course_Type = '$Course_Type'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function All_Course_Detail($CompanyCode, $LocationCode, $Department)
    {

        $Sql = "SELECT Course_Code FROM Course_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Goverment_Scholarship($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Type FROM Goverment_Scholarship_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Management_Scholarship($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Type FROM Management_Scholarship_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }



    public function Charity_Scholarship($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Type FROM Charity_Scholarship_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Application_No()
    {

        $Sql = "SELECT Admission_No FROM Student_Mst ORDER BY Admission_No DESC";
        $Query = $this->db->query($Sql);


        if ($Query->num_rows() > 0) {

            $Data = $Query->row();
            $Last_ID = $Data->Admission_No;

            $New_ID = (int)$Last_ID + 1;

            return $New_ID;
        } else {
            return 2025;
        }
    }


    public function Ouick_Admission($CompanyCode, $LocationCode, $Login_User)
    {

        $StudentID = $this->input->post('Student_ID');
        $FirstName = $this->input->post('FirstName');
        $Mobile = $this->input->post('Student_Mobile');
        $AltMobile = $this->input->post('Father_Mobile');
        $CourseType = $this->input->post('Course_Type');
        $Department = $this->input->post('Department');
        $CourseName = $this->input->post('Course');


        $checkSql = "SELECT * FROM Student_Mst WHERE Student_ID = '$StudentID' AND Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";

        print_r($checkSql);
        exit;
        $Query = $this->db->query($checkSql);

        if ($Query->num_rows() > 0) {
            return "student_exists";
        }


        $insertSql = "INSERT INTO Student_Mst (
            Student_ID,
            FirstName,
            Student_Mobile,
            Father_Mobile,
            Course_Type,
            Department,
            Course,
            Ccode,
            Lcode,
            Admission_Date,
            Admission_Status,
            IsActive,
            CreatedBy,
            CreatedTime,
            UpdatedBy,
            UpdatedTime
        ) VALUES (
            '$StudentID',
            '$FirstName',
            '$Mobile',
            '$AltMobile',
            '$CourseType',
            '$Department',
            '$CourseName',
            '$CompanyCode',
            '$LocationCode',
            '" . date('Y-m-d') . "',
            'Pending',
            1,
            '$Login_User',
            '" . date('Y-m-d H:i:s') . "',
            '$Login_User',
            '" . date('Y-m-d H:i:s') . "'
        )";


        $result = $this->db->query($insertSql);

        if ($result === false) {
            error_log("Query Error: " . $this->db->error());
            return "insert_failed";
        }

        return "success";
    }


public function Quick_Admission_No($CompanyCode, $LocationCode)
{
    $Sql = "SELECT TOP 1 Admission_No
            FROM Quick_Admission_Mst
            WHERE Ccode = ?
            AND Lcode = ?
            ORDER BY Admission_No DESC";

    $Query = $this->db->query($Sql, [$CompanyCode, $LocationCode]);

    if ($Query->num_rows() > 0) {

        $Data = $Query->row();

        $Last_Admission_No = intval($Data->Admission_No);

        $New_Admission_No = $Last_Admission_No + 1;

    } else {

        // ✅ FIRST VALUE
        $New_Admission_No = 1000;
    }

    return $New_Admission_No;
}




    // public function Save_Quick_Admission($CompanyCode, $LocationCode, $Login_User_Name)
    // {
    //     $Admission_No = $this->input->post('Admission_No');
    //     $FirstName    = $this->input->post('Student_Name');
    //     $Mobile       = $this->input->post('Mobile_No');
    //     $AltMobile    = $this->input->post('Alt_Mobile');
    //     $Course_Type  = $this->input->post('Course_Type');
    //     $Department   = $this->input->post('Department');
    //     $Course_Code  = $this->input->post('Course');
    //     $Batch        = $this->input->post('Batch');
    //     $Section      = $this->input->post('Section');
    //     $Semester     = $this->input->post('Semester');
    //     $DOB          = $this->input->post('DOB');
    //     $Initial      = $this->input->post('Initial');
    //     $Admission_Fees_Type = $this->input->post('Admission_Fees_Type');

    //     $Admission_Date = date('Y-m-d');


    //             // echo "<pre>";print_r($Admission_Fees_Type);exit;

    //     // ✅ Academic Year (MOVED OUTSIDE)
    //     $year  = date('Y');
    //     $month = date('m');

    //     if ($month >= 6) {
    //         $Academic_Year = $year . '-' . ($year + 1);
    //     } else {
    //         $Academic_Year = ($year - 1) . '-' . $year;
    //     }

    //     // ✅ Duplicate Check
    //     $Existing = $this->db->get_where('Quick_Admission_Mst', [
    //         'Admission_No' => $Admission_No,
    //         'Ccode'        => $CompanyCode,
    //         'Lcode'        => $LocationCode
    //     ]);

    //     if ($Existing->num_rows() > 0) {
    //         return "student_exists";
    //     }

    //     // ✅ Course Validation
    //     $Course_Data = $this->db->query("
    //     SELECT Course 
    //     FROM Course_Mst
    //     WHERE Ccode=? AND Lcode=? 
    //     AND Department=? AND Course_Code=? 
    //     AND IsActive='Yes'
    // ", [$CompanyCode, $LocationCode, $Department, $Course_Code])->row();

    //     if (!$Course_Data) {
    //         return "course_not_found";
    //     }

    //     $Course = $Course_Data->Course;

    //     $this->db->trans_start();

    //     // ✅ INSERT QUICK ADMISSION (ALWAYS)
    //     $insertData = [
    //         'Ccode'            => $CompanyCode,
    //         'Lcode'            => $LocationCode,
    //         'Admission_No'     => $Admission_No,
    //         'Student_ID'       => $Admission_No,
    //         'FirstName'        => strtoupper($FirstName . ' ' . $Initial),
    //         'Student_Mobile'   => $Mobile,
    //         'Father_Mobile'    => $AltMobile,
    //         'Admission_Date'   => $Admission_Date,
    //         'Course_Type'      => $Course_Type,
    //         'Department'       => $Department,
    //         'Course_Code'      => $Course_Code,
    //         'Course'           => $Course,
    //         'Batch'            => $Batch,
    //         'Semester'         => $Semester,
    //         'Section'          => $Section,
    //         'DOB'              => $DOB,
    //         'Admission_Status' => 'Pending',
    //         'IsActive'         => 'No',
    //         'CreatedBy'        => $Login_User_Name,
    //         'CreatedTime'      => date('Y-m-d H:i:s')
    //     ];

    //     $this->db->insert('Quick_Admission_Mst', $insertData);

    //     // =========================================================
    //     // ✅ FEES FLOW
    //     // =========================================================

    //     if ($Admission_Fees_Type == 'Yes') {

    //         $Admission_Fees_Data = $this->db->query("
    //         SELECT Fees_ID, Fees_Type, Fees
    //         FROM Fees_Mst
    //         WHERE Ccode=? AND Lcode=? 
    //         AND Department=? AND Course_Code=? 
    //         AND Batch=? AND Course_Type=? 
    //         AND Semester=? 
    //         AND Fees_Type='Admission Fee'
    //     ", [
    //             $CompanyCode,
    //             $LocationCode,
    //             $Department,
    //             $Course_Code,
    //             $Batch,
    //             $Course_Type,
    //             $Semester
    //         ])->row();

    //         if (!$Admission_Fees_Data) {
    //             $this->db->trans_complete();
    //             return "fees_not_found";
    //         }

    //         if ($Admission_Fees_Data->Fees <= 0) {
    //             $this->db->trans_complete();
    //             return "fees_zero";
    //         }

    //         $Fees_Insert = [
    //             'Ccode'          => $CompanyCode,
    //             'Lcode'          => $LocationCode,
    //             'Course_Type'    => $Course_Type,
    //             'Course_Code'    => $Course_Code,
    //             'Course'         => $Course,
    //             'Semester'       => $Semester,
    //             'Department'     => $Department,
    //             'Batch'          => $Batch,
    //             'Section'        => $Section,
    //             'Admission_No'   => $Admission_No,
    //             'Student_Name'   => strtoupper($FirstName),
    //             'Fees_ID'        => $Admission_Fees_Data->Fees_ID,
    //             'Fees_Type'      => $Admission_Fees_Data->Fees_Type,
    //             'Fees'           => $Admission_Fees_Data->Fees,
    //             'Amount'         => $Admission_Fees_Data->Fees,
    //             'Paid_Amount'    => 0,
    //             'Pending_Amount' => $Admission_Fees_Data->Fees,
    //             'Payment_Status' => 'Pending',
    //             'CreatedBy'      => $Login_User_Name,
    //             'CreatedTime'    => date('Y-m-d H:i:s')
    //         ];

    //         $this->db->insert('Student_Fees_Mst', $Fees_Insert);
    //     }

    //     // =========================================================
    //     // ✅ NO FEES → ACTIVATE + CREATE STUDENT
    //     // =========================================================

    //     if ($Admission_Fees_Type == 'No') {

    //         $MaxRow = $this->db->query("
    //     SELECT MAX(CAST(Student_ID AS BIGINT)) AS MaxStudentID
    //     FROM Student_Mst
    //     WHERE Ccode=? AND Lcode=?
    // ", [$CompanyCode, $LocationCode])->row();

    //         $New_Student_ID = !empty($MaxRow->MaxStudentID)
    //             ? $MaxRow->MaxStudentID + 1
    //             : 2025000001;

    //         // ✅ NEW FORMAT
    //         $DOB_DB_Format       = date('Y/m/d', strtotime($DOB));   // 2022/02/12
    //         $DOB_Password_Format = date('Y/m/d', strtotime($DOB));   // 2022/02/12
    //         $EncryptedPassword   = md5($DOB_Password_Format);

    //         $this->db->where('Admission_No', $Admission_No)
    //             ->update('Quick_Admission_Mst', [
    //                 'IsActive'         => 'Yes',
    //                 'Admission_Status' => 'Active',
    //                 'UpdatedBy'        => $Login_User_Name,
    //                 'UpdatedTime'      => date('Y-m-d H:i:s')
    //             ]);

    //         // ✅ Student Table
    //         $this->db->insert('Student_Mst', [

    //             'Ccode'            => $CompanyCode,
    //             'Lcode'            => $LocationCode,

    //             'Admission_No'     => $Admission_No,
    //             'Student_ID'       => $New_Student_ID,

    //             'FirstName'        => strtoupper($FirstName . ' ' . $Initial),
    //             'Student_Mobile'   => $Mobile,
    //             'Father_Mobile'    => $AltMobile,

    //             'DOB'              => $DOB_DB_Format,   // ✅ 2022/02/12
    //             'Admission_Date'   => $Admission_Date,

    //             'Course_Type'      => $Course_Type,
    //             'Department'       => $Department,
    //             'Course_Code'      => $Course_Code,
    //             'Course'           => $Course,

    //             'Batch'            => $Batch,
    //             'Semester'         => $Semester,
    //             'Section'          => $Section,

    //             'Password'         => $DOB_Password_Format,
    //             'Academic_Year'    => $Academic_Year,

    //             'Admission_Status' => 'Confirm',
    //             'IsActive'         => 'Yes',

    //             'CreatedBy'        => $Login_User_Name,
    //             'CreatedTime'      => date('Y-m-d H:i:s')
    //         ]);



         
    //         $this->db->insert('Student_Login_Mst', [

    //             'Ccode'            => $CompanyCode,
    //             'Lcode'            => $LocationCode,

    //             'Admission_No'     => $Admission_No,
    //             'Student_ID'       => $New_Student_ID,

    //             'FirstName'        => strtoupper($FirstName . ' ' . $Initial),
    //             'Student_Mobile'   => $Mobile,
    //             'Father_Mobile'    => $AltMobile,

    //             'Course_Type'      => $Course_Type,
    //             'Department'       => $Department,
    //             'Course_Code'      => $Course_Code,
    //             'Course'           => $Course,

    //             'Batch'            => $Batch,
    //             'Semester'         => $Semester,
    //             'Section'          => $Section,

    //             'UserName'         => $Admission_No,
    //             'Password'         => $DOB_Password_Format,

    //             'UserRole'         => 'Student',
    //             'IsActive'         => 'Yes',

    //             'CreatedBy'        => $Login_User_Name,
    //             'CreatedTime'      => date('Y-m-d H:i:s')
    //         ]);

    //         // ✅ Main Login
    //         $this->db->insert('Login_Mst', [

    //             'Ccode'            => $CompanyCode,
    //             'Lcode'            => $LocationCode,
    //             'Department'       => $Department,

    //             'UserRole'         => 'Student',
    //             'Student_ID'       => $New_Student_ID,

    //             'UserID'           => '',
    //             'UserName'         => $Admission_No,

    //             'Password'         => $EncryptedPassword,
    //             'Confirm_Password' => $EncryptedPassword,

    //             'Status'           => 'Yes',
    //             'CreatedBy'        => $Login_User_Name,
    //             'CreatedTime'      => date('Y-m-d H:i:s')
    //         ]);
    //     }

    //     $this->db->trans_complete();

    //     return $this->db->trans_status() ? true : false;
    // }


       public function Save_Quick_Admission($CompanyCode, $LocationCode, $Login_User_Name)
{
  $Admission_No = $this->input->post('Admission_No');
    $FirstName    = $this->input->post('Student_Name');
    $Mobile       = $this->input->post('Mobile_No');
    $AltMobile    = $this->input->post('Alt_Mobile');
    $Course_Type  = $this->input->post('Course_Type');
    $Department   = $this->input->post('Department');
    $Course_Code  = $this->input->post('Course');
    $Batch        = $this->input->post('Batch');
    $Section      = $this->input->post('Section');
    $Semester     = $this->input->post('Semester');   // ✅ KEEP TEXT
    $DOB          = $this->input->post('DOB');
    $Initial      = $this->input->post('Initial');
    $Admission_Fees_Type = $this->input->post('Admission_Fees_Type');
$Application_No = $this->input->post('Application_No');
    $Mode = $this->input->post('Mode');
    $Admission_Date = date('Y-m-d');

    // =========================================================
    // ✅ SEMESTER CONVERSION (ONLY FOR YEAR LOGIC)
    // =========================================================

    $Semester_Text = strtoupper(trim($Semester));

    $Semester_Map = [
        'SEMESTER I'   => 1,
        'SEMESTER II'  => 2,
        'SEMESTER III' => 3,
        'SEMESTER IV'  => 4,
        'SEMESTER V'   => 5,
        'SEMESTER VI'  => 6,
    ];

    if (!isset($Semester_Map[$Semester_Text])) {
        return "invalid_semester";
    }

    $Semester_No = $Semester_Map[$Semester_Text];   // ✅ TEMP NUMBER

    // =========================================================
    // ✅ Academic Year (UNCHANGED)
    // =========================================================

    $year  = date('Y');
    $month = date('m');

    if ($month >= 6) {
        $Academic_Year = $year . '-' . ($year + 1);
    } else {
        $Academic_Year = ($year - 1) . '-' . $year;
    }

    // =========================================================
    // ✅ YEAR CALCULATION (USING NUMBER)
    // =========================================================

    $Year = '';

    switch ($Course_Type) {

        case 'UG':
            if ($Semester_No <= 2)      $Year = 'I';
            elseif ($Semester_No <= 4)  $Year = 'II';
            else                        $Year = 'III';
            break;

        case 'PG':
            if ($Semester_No <= 2)      $Year = 'I';
            else                        $Year = 'II';
            break;
    }

    // =========================================================
    // ✅ DOB Format (UNCHANGED)
    // =========================================================

    $DOB_DB_Format       = date('Y-m-d', strtotime($DOB));
    $DOB_Password_Format = date('Y-m-d', strtotime($DOB));
    $EncryptedPassword   = md5($DOB_Password_Format);

    // =========================================================
    // ✅ Duplicate Check (UNCHANGED)
    // =========================================================

    $Existing = $this->db->get_where('Quick_Admission_Mst', [
        'Admission_No' => $Admission_No,
        'Ccode'        => $CompanyCode,
        'Lcode'        => $LocationCode
    ]);

    if ($Existing->num_rows() > 0) {
        return "student_exists";
    }

    // =========================================================
    // ✅ Course Validation (UNCHANGED)
    // =========================================================

    $Course_Data = $this->db->query("
        SELECT Course 
        FROM Course_Mst
        WHERE Ccode=? AND Lcode=? 
        AND Department=? AND Course_Code=? 
        AND IsActive='Yes'
    ", [$CompanyCode, $LocationCode, $Department, $Course_Code])->row();

    if (!$Course_Data) {
        return "course_not_found";
    }

    $Course = $Course_Data->Course;


    $this->db->trans_start();
  $CurrentYear = date('Y');

        $MaxRow = $this->db->query("
SELECT MAX(CAST(Student_ID AS BIGINT)) AS MaxStudentID
FROM Student_Mst
WHERE Ccode = ?
AND Lcode = ?
AND LEFT(Student_ID,4) = ?
", [$CompanyCode, $LocationCode, $CurrentYear])->row();

        if ($MaxRow && $MaxRow->MaxStudentID) {

            $NextID = $MaxRow->MaxStudentID + 1;
        } else {

            $NextID = $CurrentYear . "400001";
        }

        $New_Student_ID = $NextID;





    $insertData = [
        'Ccode'            => $CompanyCode,
        'Lcode'            => $LocationCode,
        'Admission_No'     => $Admission_No,
        'Student_ID'       => $New_Student_ID,
        'FirstName'        => strtoupper($FirstName . ' ' . $Initial),
        'Student_Mobile'   => $Mobile,
        'Father_Mobile'    => $AltMobile,
        'Admission_Date'   => $Admission_Date,
        'Course_Type'      => $Course_Type,
        'Department'       => $Department,
        'Course_Code'      => $Course_Code,
        'Course'           => $Course,
        'Batch'            => $Batch,
        'Semester'         => $Semester,   // ✅ SAVED AS TEXT
        'Section'          => $Section,
        'Year'             => $Year,
        'DOB'              => $DOB_DB_Format,
        'Admission_Status' => 'Pending',
        'IsActive'         => 'No',
        'CreatedBy'        => $Login_User_Name,
'Application_No' => $Application_No,
        
        'CreatedTime'      => date('Y-m-d H:i:s')
    ];

    // echo "<pre>";print_r($insertData);exit;

    $this->db->insert('Quick_Admission_Mst', $insertData);

    // =========================================================
    // ✅ FEES FLOW
    // =========================================================

    if ($Admission_Fees_Type == 'Yes') {

        $Admission_Fees_Data = $this->db->query("
            SELECT Fees_ID, Fees_Type, Fees
            FROM Fees_Mst
            WHERE Ccode=? AND Lcode=? 
            AND Department=? AND Course_Code=? 
            AND Batch=? AND Course_Type=? 
            AND Semester=? 
            AND Fees_Type='Admission Fee'
        ", [
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Code,
            $Batch,
            $Course_Type,
            $Semester
        ])->row();

        if (!$Admission_Fees_Data) {
            $this->db->trans_complete();
            return "fees_not_found";
        }

        if ($Admission_Fees_Data->Fees <= 0) {
            $this->db->trans_complete();
            return "fees_zero";
        }

        $Fees_Insert = [
            'Ccode'          => $CompanyCode,
            'Lcode'          => $LocationCode,
            'Course_Type'    => $Course_Type,
            'Course_Code'    => $Course_Code,
            'Course'         => $Course,
            'Semester'       => $Semester,
            'Department'     => $Department,
            'Batch'          => $Batch,
            'Section'        => $Section,
             'Student_ID'       => $New_Student_ID,
            'Admission_No'   => $Admission_No,
            'Student_Name'   => strtoupper($FirstName),
            'Fees_ID'        => $Admission_Fees_Data->Fees_ID,
            'Fees_Type'      => $Admission_Fees_Data->Fees_Type,
            'Fees'           => $Admission_Fees_Data->Fees,
            'Amount'         => $Admission_Fees_Data->Fees,
            'Paid_Amount'    => 0,
            'Pending_Amount' => $Admission_Fees_Data->Fees,
            'Payment_Status' => 'Pending',
            'CreatedBy'      => $Login_User_Name,
            'CreatedTime'    => date('Y-m-d H:i:s')
        ];

        $this->db->insert('Student_Fees_Mst', $Fees_Insert);
    }

    // =========================================================
    // ✅ NO FEES FLOW → CREATE STUDENT + LOGINS
    // =========================================================

    if ($Admission_Fees_Type == 'No') {

      $CurrentYear = date('Y');

        $MaxRow = $this->db->query("
SELECT MAX(CAST(Student_ID AS BIGINT)) AS MaxStudentID
FROM Student_Mst
WHERE Ccode = ?
AND Lcode = ?
AND LEFT(Student_ID,4) = ?
", [$CompanyCode, $LocationCode, $CurrentYear])->row();

        if ($MaxRow && $MaxRow->MaxStudentID) {

            $NextID = $MaxRow->MaxStudentID + 1;
        } else {

            $NextID = $CurrentYear . "400001";
        }

        $New_Student_ID = $NextID;




        // ✅ Activate Admission
        $this->db->where('Admission_No', $Admission_No)
                 ->update('Quick_Admission_Mst', [
                     'IsActive'         => 'Yes',
                     'Admission_Status' => 'Active'
                 ]);

        // ✅ Student Table
        $this->db->insert('Student_Mst', [

            'Ccode'            => $CompanyCode,
            'Lcode'            => $LocationCode,

            'Admission_No'     => $Admission_No,
            'Student_ID'       => $New_Student_ID,

            'FirstName'        => strtoupper($FirstName . ' ' . $Initial),
            'Student_Mobile'   => $Mobile,
            'Father_Mobile'    => $AltMobile,

            'DOB'              => $DOB_DB_Format,
            'Admission_Date'   => $Admission_Date,

            'Course_Type'      => $Course_Type,
            'Department'       => $Department,
            'Course_Code'      => $Course_Code,
            'Course'           => $Course,

            'Batch'            => $Batch,
            'Semester'         => $Semester,
            'Section'          => $Section,
            'Year'             => $Year,
'Application_No' => $Application_No,
            'Password'         => $DOB_Password_Format,
            'Academic_Year'    => $Academic_Year,

            'Admission_Status' => 'Confirm',
            'IsActive'         => 'Yes',
 'Mode'         => $Mode,
            'CreatedBy'        => $Login_User_Name,
            'CreatedTime'      => date('Y-m-d H:i:s')
        ]);

        // ✅ Student Login Table
        $this->db->insert('Student_Login_Mst', [

            'Ccode'            => $CompanyCode,
            'Lcode'            => $LocationCode,

            'Admission_No'     => $Admission_No,
            'Student_ID'       => $New_Student_ID,

            'FirstName'        => strtoupper($FirstName . ' ' . $Initial),
            'Student_Mobile'   => $Mobile,
            'Father_Mobile'    => $AltMobile,

            'Course_Type'      => $Course_Type,
            'Department'       => $Department,
            'Course_Code'      => $Course_Code,
            'Course'           => $Course,

            'Batch'            => $Batch,
            'Semester'         => $Semester,
            'Section'          => $Section,
            'Year'             => $Year,

            'UserName'         => $Admission_No,
            'Password'         => $DOB_Password_Format,

            'UserRole'         => 'Student',
            'IsActive'         => 'Yes',

            'CreatedBy'        => $Login_User_Name,
            'CreatedTime'      => date('Y-m-d H:i:s')
        ]);

        // ✅ Main Login Table
        $this->db->insert('Login_Mst', [

            'Ccode'            => $CompanyCode,
            'Lcode'            => $LocationCode,
            'Department'       => $Department,

            'UserRole'         => 'Student',
            'Student_ID'       => $New_Student_ID,

            'UserID'           => '',
            'UserName'         => strtoupper($FirstName . ' ' . $Initial),

            'Password'         => $EncryptedPassword,
            'Confirm_Password' => $EncryptedPassword,

            'Status'           => 'Yes',
            'CreatedBy'        => $Login_User_Name,
            'CreatedTime'      => date('Y-m-d H:i:s')
        ]);
    }

    $this->db->trans_complete();

    return $this->db->trans_status() ? true : false;
}
    public function Quota($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT DISTINCT Quota FROM Student_Mst where Ccode = '$CompanyCode' AND LCode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Medium($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT DISTINCT Medium from Student_Mst where Ccode ='$CompanyCode'AND Lcode = '$LocationCode' ";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

 
    // public function updateRollById($CompanyCode, $LocationCode, $Student_ID, $Roll_No)
    // {
    //     $this->db->where('Ccode', $CompanyCode);
    //     $this->db->where('Lcode', $LocationCode);
    //     $this->db->where('Roll_No', $Roll_No);
    //     $this->db->where('Student_ID !=', $Student_ID);
    //     $exists = $this->db->get('Student_Mst')->num_rows();

    //     if ($exists > 0) {
    //         return ['status' => false, 'type' => 'duplicate'];
    //     }
    //     $this->db->where('Ccode', $CompanyCode);
    //     $this->db->where('Lcode', $LocationCode);
    //     $this->db->where('Student_ID', $Student_ID);
    //     $this->db->update('Student_Mst', [
    //         'Roll_No' => $Roll_No
    //     ]);

    //     return ['status' => true];
    // }


    public function updateRollById($CompanyCode, $LocationCode, $Student_ID, $Roll_No)
{
    $this->db->trans_start();

    /* ===============================
       CHECK DUPLICATE ROLL NUMBER
    =============================== */

    $this->db->where('Ccode', $CompanyCode);
    $this->db->where('Lcode', $LocationCode);
    $this->db->where('Roll_No', $Roll_No);
    $this->db->where('Student_ID !=', $Student_ID);

    $exists = $this->db->get('Student_Mst')->num_rows();

    // echo "<pre>";print_r($exists);exit;

    if ($exists > 0) {
        return ['status' => false, 'type' => 'duplicate'];
    }

    /* ===============================
       UPDATE Student_Mst
    =============================== */

    $this->db->where('Ccode', $CompanyCode);
    $this->db->where('Lcode', $LocationCode);
    $this->db->where('Student_ID', $Student_ID);
    $this->db->update('Student_Mst', [
        'Roll_No' => $Roll_No,
        'UserName' => $Roll_No
    ]);

    /* ===============================
       UPDATE Student_Login_Mst
    =============================== */

    $this->db->where('Ccode', $CompanyCode);
    $this->db->where('Lcode', $LocationCode);
    $this->db->where('Student_ID', $Student_ID);
    $this->db->update('Student_Login_Mst', [
        'Roll_No' => $Roll_No,
       'UserName' => $Roll_No
    ]);

    /* ===============================
       UPDATE Login_Mst
       (Only if Roll_No column exists)
    =============================== */

    $this->db->where('Ccode', $CompanyCode);
    $this->db->where('Lcode', $LocationCode);
    $this->db->where('Student_ID', $Student_ID);
    $this->db->update('Login_Mst', [
        'UserID' => $Roll_No
    ]);


$this->db->where('Ccode', $CompanyCode);
    $this->db->where('Lcode', $LocationCode);
    $this->db->where('Student_ID', $Student_ID);
    $this->db->update('Student_Fees_Mst', [
        'Roll_No' => $Roll_No,
    ]);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        return ['status' => false];
    }

    return ['status' => true];
}


   // public function updateExamRegNoById($CompanyCode, $LocationCode, $Student_ID, $Exam_No)
    // {
    //     $this->db->where('Ccode', $CompanyCode);
    //     $this->db->where('Lcode', $LocationCode);
    //     $this->db->where('University_Reg_No', $Exam_No);
    //     $this->db->where('Student_ID !=', $Student_ID);

    //     $exists = $this->db->get('Student_Mst')->num_rows();

    //     if ($exists > 0) {
    //         return ['status' => false, 'type' => 'duplicate'];
    //     }

    //     $this->db->where('Ccode', $CompanyCode);
    //     $this->db->where('Lcode', $LocationCode);
    //     $this->db->where('Student_ID', $Student_ID);

    //     $this->db->update('Student_Mst', [
    //         'University_Reg_No' => $Exam_No
    //     ]);

    //     return ['status' => true];
    // }



    public function updateExamRegNoById($CompanyCode, $LocationCode, $Student_ID, $Exam_No)
{
    $this->db->trans_start();

    /* ===============================
       NORMALIZE VALUE
    =============================== */

    $Exam_No = trim($Exam_No);

    // Empty → NULL (CRITICAL FIX)
    if ($Exam_No === '') {
        $Exam_No = NULL;
    }

    /* ===============================
       DUPLICATE CHECK (ONLY if NOT NULL)
    =============================== */

    if (!empty($Exam_No)) {

        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('University_Reg_No', $Exam_No);
        $this->db->where('Student_ID !=', $Student_ID);

        $exists = $this->db->get('Student_Mst')->num_rows();

        if ($exists > 0) {
            return ['status' => false, 'type' => 'duplicate'];
        }
    }

    /* ===============================
       UPDATE Student_Mst
    =============================== */

    $this->db->where([
        'Ccode'      => $CompanyCode,
        'Lcode'      => $LocationCode,
        'Student_ID' => $Student_ID
    ])->update('Student_Mst', [
        'University_Reg_No' => $Exam_No
    ]);

    /* ===============================
       UPDATE Student_Fees_Mst
    =============================== */

    $this->db->where([
        'Ccode'      => $CompanyCode,
        'Lcode'      => $LocationCode,
        'Student_ID' => $Student_ID
    ])->update('Student_Fees_Mst', [
        'University_Reg_No' => $Exam_No   // ✅ FIXED
    ]);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        return ['status' => false];
    }

    return ['status' => true];
}



    public function Religion($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT DISTINCT Religion from Student_Mst where Ccode ='$CompanyCode'AND Lcode = '$LocationCode' AND Religion IS NOT NULL";
        $Query = $this->db->query($Sql);



        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Community($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT DISTINCT Community from Student_Mst where Ccode ='$CompanyCode' AND Lcode = '$LocationCode'AND Religion IS NOT NULL ";
        $Query = $this->db->query($Sql);


        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function BloodGroup($CompanyCode, $LocationCode)
    {
        $Sql = "SELECT DISTINCT Blood_Group from Student_Mst where Ccode ='$CompanyCode' AND Lcode = '$LocationCode'AND Blood_Group IS NOT NULL ";
        $Query = $this->db->query($Sql);


        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Get_Students_Tc_Documents($CompanyCode, $LocationCode, $Course_Type, $Department, $Batch, $Course,  $Section)
    {
        return $this->db->where([
            'Ccode' => $CompanyCode,
            'Lcode' => $LocationCode,
            'Course_Type' => $Course_Type,
            'Department' => $Department,
            'Batch' => $Batch,
            'Course_Code' => $Course,
            'Section' => $Section,
            'Admission_Status' => 'Confirm',
            'IsActive' => 'Yes'
        ])->get('Student_Mst')->result();
    }

    public function toggleFacultyStatus(
        $Ccode,
        $Lcode,
        $Faculty_ID,
        $UserID,
        $Department,
        $FacultyActive,
        $HodStatus,
        $ClassInchargeActive,
        $LoginStatus,
        $UpdatedBy
    ) {
        $now = date('Y-m-d H:i:s');

        /* ================= FACULTY MASTER ================= */
        $this->db->where([
            'Ccode'      => $Ccode,
            'Lcode'      => $Lcode,
            'Faculty_ID' => $Faculty_ID
        ])->update('Faculty_Mst', [
            'IsActive'    => $FacultyActive,
            'UpdatedBy'   => $UpdatedBy,
            'UpdatedTime' => $now
        ]);

        /* ================= HOD MASTER (SAFE) ================= */
        $hodExists = $this->db->where([
            'Ccode'      => $Ccode,
            'Lcode'      => $Lcode,
            'Faculty_ID' => $Faculty_ID
        ])->count_all_results('HOD_Mst');

        if ($hodExists > 0) {
            $this->db->where([
                'Ccode'      => $Ccode,
                'Lcode'      => $Lcode,
                'Faculty_ID' => $Faculty_ID
            ])->update('HOD_Mst', [
                'Status'      => $HodStatus,
                'UpdatedBy'   => $UpdatedBy,
                'UpdatedTime' => $now
            ]);
        }

        /* ================= CLASS INCHARGE (SAFE) ================= */
        $ciExists = $this->db->where([
            'Ccode'      => $Ccode,
            'Lcode'      => $Lcode,
            'Faculty_ID' => $Faculty_ID
        ])->count_all_results('Class_Incharge_Mst');

        if ($ciExists > 0) {
            $this->db->where([
                'Ccode'      => $Ccode,
                'Lcode'      => $Lcode,
                'Faculty_ID' => $Faculty_ID
            ])->update('Class_Incharge_Mst', [
                'IsActive'    => $ClassInchargeActive,
                'UpdatedBy'   => $UpdatedBy,
                'UpdatedTime' => $now
            ]);
        }

        /* ================= LOGIN MASTER ================= */
        $this->db->where([
            'Ccode'  => $Ccode,
            'Lcode'  => $Lcode,
            'UserID' => $UserID
        ]);
        $this->db->where_in('UserRole', [
            'Faculty',
            'Class Incharge',
            'Hod',
            'Admin',
            'Cashier'
        ]);
        $this->db->update('Login_Mst', [
            'Status'      => $LoginStatus,
            'UpdatedBy'   => $UpdatedBy,
            'UpdatedTime' => $now
        ]);


        /* ================= ADMIN USER MASTER (NEW) ================= */
        $adminExists = $this->db->where([
            'Ccode'    => $Ccode,
            'Lcode'    => $Lcode,
            'UserID'   => $UserID,
            'UserRole' => 'Admin'
        ])->count_all_results('Admin_User_Mst');

        if ($adminExists > 0) {
            $this->db->where([
                'Ccode'    => $Ccode,
                'Lcode'    => $Lcode,
                'UserID'   => $UserID,
                'UserRole' => 'Admin'
            ])->update('Admin_User_Mst', [
                'Status'      => $LoginStatus,   // Yes / No
                'UpdatedBy'   => $UpdatedBy,
                'UpdatedTime' => $now
            ]);
        }


        return true;
    }

   public function insertFeesType($data)
    {
        return $this->db->insert('Fees_Type_Mst', $data);
    }


    public function getAllFeesType($Ccode, $Lcode)
    {

        $this->db->where('Ccode', $Ccode);
        $this->db->where('Lcode', $Lcode);
        $this->db->order_by('Fees_ID', 'DESC');

        return $this->db->get('Fees_Type_Mst')->result_array();
    }

    public function getNextId()
    {

        $this->db->select_max('Fees_ID');
        $row = $this->db->get('Fees_Type_Mst')->row();

        return ($row->Fees_ID ?? 1000) + 1;
    }

    public function deleteFeesType($id)
    {
        $this->db->where('Fees_ID', $id);
        return $this->db->delete('Fees_Type_Mst');
    }
	
	public function Get_Bank_List()
    {
        $this->db->select('BankID, Bank');
        $this->db->from('Bank_Mst');
        $this->db->order_by('Bank', 'ASC');
        return $this->db->get()->result();
    }


}
