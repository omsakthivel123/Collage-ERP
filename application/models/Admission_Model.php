<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class  Admission_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function Admission_Student($CompanyCode, $LocationCode)
    {


        $Sql = "SELECT  * FROM Quick_Admission_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Student_List($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Section, $Semester)
    {

        $Sql = "SELECT * FROM Quick_Admission_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Department = '$Department' AND Course_Type = '$Course_Type' AND Batch = '$Batch' AND Course_Code = '$Course' AND Section = '$Section' AND Semester = '$Semester' AND Admission_Status = 'Pending'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Student_Fees($CompanyCode, $LocationCode, $Student_ID, $Department, $Batch, $Course, $Section)
    {

        $Sql = "SELECT * FROM Student_Fees_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'
                AND Department = '$Department' AND Batch = '$Batch'  AND Course = '$Course' 
                AND Section = '$Section' AND Admission_No = '$Student_ID' ";

        // print_r($Sql);exit;

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }




    //     public function Submit_Payment($CompanyCode, $LocationCode, $Login_User_Name)
    //     {

    //         $Admission_No        = $this->input->post('Student_ID');
    //         $Department          = $this->input->post('Department');
    //         $Course_Code         = $this->input->post('Course');
    //         $Batch               = $this->input->post('Batch');
    //         $Course_Type         = $this->input->post('Course_Type');
    //         $Studing_Semester    = $this->input->post('Studing_Semester');
    //         $Pending_Fees_Type   = $this->input->post('Pending_Fees_Type');
    //         $Pay_Amount          = $this->input->post('Pay_Amount');
    //         $Payment_Mode        = $this->input->post('Payment_Mode');
    //         $Remarks             = $this->input->post('Remarks');
    //         $Cash_Collecter      = $this->input->post('Cash_Collecter');
    //         $Concession_Amount   = $this->input->post('Concession_Amount');

    //         // ✅ NEW FIELDS
    //         $Bank_Name         = $this->input->post('Bank_Name');
    //         $Transaction_Date  = $this->input->post('Transaction_Date');
    //         $Transaction_ID    = $this->input->post('Transaction_ID');

    //         $Sql_Student_ID = "
    //     SELECT MAX(TRY_CAST(Student_ID AS BIGINT)) AS MaxStudentID
    //     FROM Student_Mst
    //     WHERE Ccode = ?
    //     AND Lcode = ?
    // ";


    //         $StudentID_Row = $this->db->query($Sql_Student_ID, [
    //             $CompanyCode,
    //             $LocationCode
    //         ])->row();

    //         if (!empty($StudentID_Row->MaxStudentID)) {

    //             $New_Student_ID = $StudentID_Row->MaxStudentID + 1;
    //         } else {

    //             // ✅ FIRST STUDENT LOGIC
    //             $New_Student_ID = 2025000001;
    //         }


    //         $Sql_Student = "SELECT * FROM Quick_Admission_Mst 
    //                     WHERE Ccode='$CompanyCode' 
    //                       AND Lcode='$LocationCode'
    //                       AND Admission_No='$Admission_No'
    //                       AND Admission_Status='Pending'";

    //         /* ---------- STUDENT ---------- */
    //         $Student = $this->db->get_where('Quick_Admission_Mst', [
    //             'Ccode' => $CompanyCode,
    //             'Lcode' => $LocationCode,
    //             'Admission_No' => $Admission_No
    //         ])->row();

    //         if (!$Student) {
    //             return ['status' => false, 'message' => 'Student record not found'];
    //         }

    //         // 🚫 Prevent duplicate Admission Fee payment
    //         if ($Pending_Fees_Type === 'Admission Fee' && $Student->Admission_Status !== 'Pending') {
    //             return ['status' => false, 'message' => 'Admission fee already paid for this student'];
    //         }



    //         $Student_Data = $this->db->query($Sql_Student)->row();
    //         if (!$Student_Data) return false;

    //         $Semester       = $Student_Data->Semester;
    //         $Section        = $Student_Data->Section;
    //         $Student_Name   = $Student_Data->FirstName;
    //         $Student_Mobile = $Student_Data->Student_Mobile;
    //         $Course         = $Student_Data->Course;



    //         $Sql_Fees_Student = "SELECT * FROM Student_Fees_Mst 
    //                          WHERE Ccode='$CompanyCode'
    //                            AND Lcode='$LocationCode'
    //                            AND Department='$Department'
    //                            AND Course_Type='$Course_Type'
    //                            AND Course_Code='$Course_Code'
    //                            AND Batch='$Batch'
    //                            AND Semester='$Studing_Semester'
    //                            AND Fees_Type='$Pending_Fees_Type'
    //                            AND Admission_No='$Admission_No'";

    //         $Student_Fees_Data = $this->db->query($Sql_Fees_Student)->row();
    //         if (!$Student_Fees_Data) return false;

    //         $Fees_ID       = $Student_Fees_Data->Fees_ID;
    //         $Total_Amount  = (float)$Student_Fees_Data->Fees;
    //         $Total_Paid    = (float)$Student_Fees_Data->Paid_Amount;
    //         $New_Paid      = $Total_Paid + (float)$Pay_Amount;
    //         $New_Pending   = $Total_Amount - $New_Paid - (float)$Concession_Amount;

    //         $Payment_Status = ($New_Pending <= 0) ? 'Paid' : 'Pending';
    //         if ($New_Pending < 0) $New_Pending = 0;

    //         $Payment_ID = 'PAY_' . date('YmdHis') . rand(100, 999);

    //         // ✅ CORE FIX
    //         if ($Payment_Mode === 'Cash') {
    //             $Final_Transaction_ID = $Payment_ID;   // auto assign
    //             $Final_Bank_Name      = null;
    //         } else {
    //             $Final_Transaction_ID = $Transaction_ID; // user entered
    //             $Final_Bank_Name      = $Bank_Name;
    //         }
    //         $Final_Payment_Date = !empty($Transaction_Date)
    //             ? $Transaction_Date : date('Y-m-d');

    //         $Insert_Data = [
    //             'ID'                => $Payment_ID,
    //             'Ccode'             => $CompanyCode,
    //             'Lcode'             => $LocationCode,
    //             'Academic_Year'     => date('Y'),
    //             'Course_Type'       => $Course_Type,
    //             'Course_Code'       => $Course_Code,
    //             'Course'            => $Course,
    //             'Semester'          => $Semester,
    //             'Department'        => $Department,
    //             'Batch'             => $Batch,
    //             'Section'           => $Section,
    //             'Admission_No'      => $Admission_No,
    //             'Student_ID'        => $New_Student_ID,
    //             'Student_Name'      => $Student_Name,
    //             'Student_Mobile'    => $Student_Mobile,
    //             'Fees_ID'           => $Fees_ID,
    //             'Fees_Type'         => $Pending_Fees_Type,
    //             'Fees'              => $Total_Amount,
    //             'Paid_Amount'       => $Pay_Amount,
    //             'Pending_Amount'    => $New_Pending,
    //             'Concession_Amount' => $Concession_Amount,
    //             'Payment_Status'    => $Payment_Status,
    //             'Payment_Mode'      => $Payment_Mode,
    //             'Payment_Type'      => 'Offline',
    //             // ✅ FINAL, CORRECT VALUES
    //             'Bank_Name'         => $Final_Bank_Name,
    //             'Transaction_No'    => $Final_Transaction_ID,
    //             'Payment_Date'      => $Final_Payment_Date,
    //             'Attempt_Status'    => 'Success',

    //             'Receipt_No'        => 'RCPT_' . date('YmdHis'),
    //             'Entry_Date'      => date('Y-m-d'),
    //             'CreatedBy'         => $Login_User_Name,
    //             'CreatedTime'       => date('Y-m-d H:i:s'),
    //             'Remarks'           => $Remarks
    //         ];

    //         // echo "<pre>";
    //         // print_r($Insert_Data);
    //         // exit;

    //         $this->db->insert('payment_history_mst', $Insert_Data);

    //         if ($this->db->affected_rows() <= 0) return false;


    //         $Current_Time = date('Y-m-d H:i:s');

    //         $Fees_Update = "UPDATE Student_Fees_Mst SET 
    //                         Pending_Amount='$New_Pending',
    //                         Paid_Amount='$New_Paid',
    //                         Payment_Status='$Payment_Status',
    //                         UpdatedBy='$Login_User_Name',
    //                         UpdatedTime='$Current_Time'
    //                     WHERE Fees_ID='$Fees_ID'";
    //         // Update Student_Fees_Mst
    //         $this->db->query($Fees_Update);

    //         if ($Pending_Fees_Type == 'Admission Fee' && $New_Pending == 0) {

    //             // Update only that Admission_No row
    //             $this->db->query(" UPDATE Quick_Admission_Mst SET IsActive='Yes', Admission_Status = 'Active' ,
    //             UpdatedTime='$Current_Time', UpdatedBy='$Login_User_Name' WHERE Admission_No='$Admission_No'");

    //             // Fetch ONLY the current updated row
    //             $GetRow = $this->db->query("SELECT * FROM Quick_Admission_Mst  WHERE Admission_No='$Admission_No'")->row();

    //             $Insert_Student_MST = [
    //                 'Ccode'          => $GetRow->Ccode,
    //                 'Lcode'          => $GetRow->Lcode,
    //                 'Admission_No'   => $GetRow->Admission_No,
    //                 'Student_ID'     => $New_Student_ID,   // ✅ FIXED
    //                 'FirstName'      => $GetRow->FirstName,
    //                 'Student_Mobile' => $GetRow->Student_Mobile,
    //                 'Father_Mobile'  => $GetRow->Father_Mobile,
    //                 'Course_Type'    => $GetRow->Course_Type,
    //                 'Course_Code'    => $GetRow->Course_Code,
    //                 'Course'         => $GetRow->Course,
    //                 'Department'     => $GetRow->Department,
    //                 'Batch'          => $GetRow->Batch,
    //                 'Section'        => $GetRow->Section,
    //                 'Semester'       => $GetRow->Semester,
    //                 'Student_Mobile' => $GetRow->Student_Mobile,
    //                 'IsActive'       => 'Yes',
    //                 'Admission_Status' => 'Confirm',
    //                 'CreatedBy'      => $Login_User_Name,
    //                 'CreatedTime'    => $Current_Time
    //             ];

    //             $this->db->insert('Student_Mst', $Insert_Student_MST);
    //         }


    //         return true;
    //     }

   
   public function Submit_Payment($CompanyCode, $LocationCode, $Login_User_Name)
    {
        $this->db->trans_start(); // Transaction start

        $Admission_No      = $this->input->post('Student_ID');
        $Department        = $this->input->post('Department');
        $Course_Code       = $this->input->post('Course');
        $Batch             = $this->input->post('Batch');
        $Course_Type       = $this->input->post('Course_Type');
        $Studing_Semester  = $this->input->post('Studing_Semester');
        $Pending_Fees_Type = $this->input->post('Pending_Fees_Type');
        $Pay_Amount        = (float)$this->input->post('Pay_Amount');
        $Payment_Mode      = $this->input->post('Payment_Mode');
        $Remarks           = $this->input->post('Remarks');
        $Concession_Amount = (float)$this->input->post('Concession_Amount');

        $Bank_Name        = $this->input->post('Bank_Name');
        $Transaction_Date = $this->input->post('Transaction_Date');
        $Transaction_ID   = $this->input->post('Transaction_ID');



        // 🔥 GENERATE NEW STUDENT_ID (MAX + 1)
        $MaxRow = $this->db->query("
                SELECT MAX(CAST(Student_ID AS BIGINT)) AS MaxStudentID
                FROM Student_Mst
                WHERE Ccode = ? AND Lcode = ?
            ", [$CompanyCode, $LocationCode])->row();

        if (!empty($MaxRow->MaxStudentID)) {
            $New_Student_ID = $MaxRow->MaxStudentID + 1;
        } else {
            $New_Student_ID = 2025000001;
        }


        // ---------- GET STUDENT ----------
        $Student = $this->db->get_where('Quick_Admission_Mst', [
            'Ccode'        => $CompanyCode,
            'Lcode'        => $LocationCode,
            'Admission_No' => $Admission_No
        ])->row();

        if (!$Student) {
            $this->db->trans_complete();
            return false;
        }

        // Prevent duplicate admission payment
        if ($Pending_Fees_Type === 'Admission Fee' && $Student->Admission_Status !== 'Pending') {
            $this->db->trans_complete();
            return ['status' => false, 'message' => 'Admission fee already paid'];
        }

        // ---------- GET FEES ----------
        $Fees = $this->db->get_where('Student_Fees_Mst', [
            'Ccode'        => $CompanyCode,
            'Lcode'        => $LocationCode,
            'Admission_No' => $Admission_No,
            'Fees_Type'    => $Pending_Fees_Type
        ])->row();

        if (!$Fees) {
            $this->db->trans_complete();
            return false;
        }

        $Total_Amount = (float)$Fees->Fees;
        $Total_Paid   = (float)$Fees->Paid_Amount;

        $New_Paid    = $Total_Paid + $Pay_Amount;
        $New_Pending = $Total_Amount - $New_Paid - $Concession_Amount;

        if ($New_Pending < 0) $New_Pending = 0;

        $Payment_Status = ($New_Pending == 0) ? 'Paid' : 'Pending';

        $Payment_ID = 'PAY_' . date('YmdHis') . rand(100, 999);


        $year  = date('Y');
        $month = date('m');

        if ($month >= 6) {
            $Academic_Year = $year . '-' . ($year + 1);
        } else {
            $Academic_Year = ($year - 1) . '-' . $year;
        }



        // ---------- INSERT PAYMENT HISTORY ----------
        $this->db->insert('payment_history_mst', [
            'ID'             => $Payment_ID,
            'Ccode'          => $CompanyCode,
            'Lcode'          => $LocationCode,
            'Admission_No'   => $Admission_No,
            'Fees_ID'        => $Fees->Fees_ID,
            'Fees_Type'      => $Pending_Fees_Type,
            'Fees'           => $Pay_Amount,
            'Amount'          => $Pay_Amount,
            'Payment_Status'    => 'Paid',
            'Payment_Status'    => 'Offline',
            'Attempt_Status'    => 'Success',
            'Entry_Date'      => date('Y-m-d'),
            'Paid_Amount'    => $Pay_Amount,
            'Pending_Amount' => $New_Pending,
            'Payment_Mode'   => $Payment_Mode,
            'Student_ID'   => $New_Student_ID,
            'Course_Type'   => $Student->Course_Type,
            'Course_Code'        => $Student->Course_Code,
            'Remarks'        => $Remarks,
            'Student_Name'    => $Student->FirstName,
            'Student_Mobile'   => $Student->Student_Mobile,
            'Department'   => $Student->Department,
            'Batch'        => $Student->Batch,
            'Section'      => $Student->Section,
            'Course'       => $Student->Course,
            'Semester'     => $Student->Semester,
            'Academic_Year'   => $Academic_Year,   // ✅ ADDED
            'Transaction_No' => ($Payment_Mode == 'Cash') ? $Payment_ID : $Transaction_ID,
            'Bank_Name'      => ($Payment_Mode == 'Cash') ? null : $Bank_Name,
            'Payment_Date'   => !empty($Transaction_Date) ? $Transaction_Date : date('Y-m-d'),
            'CreatedBy'      => $Login_User_Name,
            'CreatedTime'    => date('Y-m-d H:i:s')
        ]);

        // ---------- UPDATE FEES ----------
        $this->db->where('Fees_ID', $Fees->Fees_ID)->update('Student_Fees_Mst', [
            'Student_ID'      => $New_Student_ID,
            'Paid_Amount'    => $New_Paid,
            // 'Academic_Year'   => $Academic_Year,
            'Pending_Amount' => $New_Pending,
            'Payment_Status' => $Payment_Status,
            'UpdatedBy'      => $Login_User_Name,
            'UpdatedTime'    => date('Y-m-d H:i:s')
        ]);

        // ---------- IF ADMISSION FEE FULLY PAID ----------
        if ($Pending_Fees_Type == 'Admission Fee' && $New_Pending == 0) {

            // Activate admission
            $this->db->where('Admission_No', $Admission_No)
                ->update('Quick_Admission_Mst', [
                    'IsActive'         => 'Yes',
                    'Admission_Status' => 'Active',
                    'UpdatedBy'        => $Login_User_Name,
                    'UpdatedTime'      => date('Y-m-d H:i:s')
                ]);

            // Check if student already exists
            $Existing = $this->db->get_where('Student_Mst', [
                'Ccode'        => $CompanyCode,
                'Lcode'        => $LocationCode,
                'Admission_No' => $Admission_No
            ])->row();

            if (!$Existing) {

                $Course  = $Student->Course;
                  $Stdent_Formatted_DOB = date('d-m-Y', strtotime($Student->DOB));

                $Formatted_DOB = date('d/m/Y', strtotime($Student->DOB));

                //  echo "<pre>";print_r($Formatted_DOB);exit;


                $this->db->insert('Student_Mst', [

                    'Ccode'            => $CompanyCode,
                    'Lcode'            => $LocationCode,

                    'Admission_No'     => $Admission_No,
                    'Student_ID'       => $New_Student_ID,

                    'FirstName'        => $Student->FirstName,
                    'Student_Mobile'   => $Student->Student_Mobile,   // ✅ ADDED
                    'Father_Mobile'    => $Student->Father_Mobile,    // ✅ ADDED
                    'DOB'              => $Stdent_Formatted_DOB,
                    'Admission_Date'   => $Student->Admission_Date,   // ✅ ADDED

                    'Course_Type'      => $Student->Course_Type,
                    'Department'       => $Student->Department,
                    'Course_Code'      => $Student->Course_Code,
                    'Course'           => $Course,

                    'Batch'            => $Student->Batch,
                    'Semester'         => $Student->Semester,
                    'Section'          => $Student->Section,
                    // 'UserName'         => $New_Student_ID,
                    'Password'         => $Formatted_DOB,

                    'Admission_Status' => 'Confirm',
                    'IsActive'         => 'Yes',
                    'Academic_Year'    => $Academic_Year,   // ✅ ADDED
                    'CreatedBy'        => $Login_User_Name,
                    'CreatedTime'      => date('Y-m-d H:i:s'),

                    'UpdatedBy'        => null,   // ✅ Optional (Clean Insert)
                    'UpdatedTime'      => null,



                ]);



                $this->db->insert('Student_Login_Mst', [

                    'Ccode'            => $CompanyCode,
                    'Lcode'            => $LocationCode,

                    'Admission_No'     => $Admission_No,
                    'Student_ID'       => $New_Student_ID,

                    'FirstName'        => $Student->FirstName,
                    'Student_Mobile'   => $Student->Student_Mobile,
                    'Father_Mobile'    => $Student->Father_Mobile,
                    'Course_Type'      => $Student->Course_Type,
                    'Department'       => $Student->Department,
                    'Course_Code'      => $Student->Course_Code,
                    'Course'           => $Student->Course,

                    'Batch'            => $Student->Batch,
                    'Semester'         => $Student->Semester,
                    'Section'          => $Student->Section,

                    'UserName'         => "",
                    'Password'         => $Formatted_DOB,   // ✅ 18/04/2002
                    'UserRole'         => 'Student',
                    'IsActive'         => 'Yes',
                    'CreatedBy'        => $Login_User_Name,
                    'CreatedTime'      => date('Y-m-d H:i:s')
                ]);

                $DefaultPassword = md5($Formatted_DOB);

                $this->db->insert('Login_Mst', [

                    'Ccode'              => $CompanyCode,
                    'Lcode'              => $LocationCode,
                    'Department'         => $Student->Department,
                    'UserRole'           => 'Student',
                    'Student_ID'         => $New_Student_ID,
                    'UserID'             => '',
                    'UserName'           => $Student->FirstName,
                    'Password'           => $DefaultPassword,
                    'Confirm_Password'   => $DefaultPassword,
                    'Status'             => 'Yes',
                    'CreatedBy'          => $Login_User_Name,
                    'CreatedTime'        => date('Y-m-d H:i:s')
                ]);
            }
        }

        $this->db->trans_complete();



        if ($this->db->trans_status() === FALSE) {

            return [
                'status'  => false,
                'message' => 'Database transaction failed'
            ];
        }


        return [
            'status'        => true,
            'Student_ID'    => $New_Student_ID,
            'Admission_No'  => $Admission_No,
            'Department'    => $Student->Department,
            'Course'        => $Student->Course,
            'Batch'         => $Student->Batch,
            'Semester'      => $Student->Semester,
            'Section'       => $Student->Section
        ];
    }

    // public function Submit_Payment($CompanyCode, $LocationCode, $Login_User_Name)
    // {
    //     /* ---------------- INPUTS ---------------- */
    //     $Admission_No        = $this->input->post('Student_ID');
    //     $Department          = $this->input->post('Department');
    //     $Course_Code         = $this->input->post('Course');
    //     $Batch               = $this->input->post('Batch');
    //     $Course_Type         = $this->input->post('Course_Type');
    //     $Studing_Semester    = $this->input->post('Studing_Semester');
    //     $Pending_Fees_Type   = $this->input->post('Pending_Fees_Type');
    //     $Pay_Amount          = (float)$this->input->post('Pay_Amount');
    //     $Payment_Mode        = $this->input->post('Payment_Mode');
    //     $Remarks             = $this->input->post('Remarks');
    //     $Cash_Collecter      = $this->input->post('Cash_Collecter');
    //     $Concession_Amount   = (float)$this->input->post('Concession_Amount');

    //     // Payment inputs
    //     $Bank_Name        = $this->input->post('Bank_Name');
    //     $Transaction_Date = $this->input->post('Transaction_Date');
    //     $Transaction_ID   = trim($this->input->post('Transaction_ID'));

    //     /* ---------------- FETCH STUDENT ---------------- */
    //     $Student_Data = $this->db->get_where('Quick_Admission_Mst', [
    //         'Ccode' => $CompanyCode,
    //         'Lcode' => $LocationCode,
    //         'Admission_No' => $Admission_No
    //     ])->row();

    //     if (!$Student_Data) return false;

    //     /* ---------------- FETCH FEES ---------------- */
    //     $Student_Fees_Data = $this->db->get_where('Student_Fees_Mst', [
    //         'Ccode' => $CompanyCode,
    //         'Lcode' => $LocationCode,
    //         'Department' => $Department,
    //         'Course_Type' => $Course_Type,
    //         'Course_Code' => $Course_Code,
    //         'Batch' => $Batch,
    //         'Semester' => $Studing_Semester,
    //         'Fees_Type' => $Pending_Fees_Type,
    //         'Admission_No' => $Admission_No
    //     ])->row();

    //     if (!$Student_Fees_Data) return false;

    //     /* ---------------- CALCULATIONS ---------------- */
    //     $Total_Amount = (float)$Student_Fees_Data->Fees;
    //     $Total_Paid   = (float)$Student_Fees_Data->Paid_Amount;
    //     $New_Paid     = $Total_Paid + $Pay_Amount;
    //     $New_Pending  = max(0, $Total_Amount - $New_Paid - $Concession_Amount);

    //     $Payment_Status = ($New_Pending <= 0) ? 'Paid' : 'Pending';

    //     /* ---------------- IDS ---------------- */
    //     $Payment_ID = 'PAY_' . date('YmdHis') . rand(100, 999);

    //     // ✅ CORE FIX
    //     if ($Payment_Mode === 'Cash') {
    //         $Final_Transaction_ID = $Payment_ID;   // auto assign
    //         $Final_Bank_Name      = null;
    //     } else {
    //         $Final_Transaction_ID = $Transaction_ID; // user entered
    //         $Final_Bank_Name      = $Bank_Name;
    //     }

    //     $Final_Payment_Date = !empty($Transaction_Date)
    //         ? $Transaction_Date
    //         : date('Y-m-d');

    //     /* ---------------- INSERT PAYMENT HISTORY ---------------- */
    //     $Insert_Data = [
    //         'ID'                => $Payment_ID,
    //         'Ccode'             => $CompanyCode,
    //         'Lcode'             => $LocationCode,
    //         'Academic_Year'     => date('Y'),
    //         'Course_Type'       => $Course_Type,
    //         'Course_Code'       => $Course_Code,
    //         'Course'            => $Student_Data->Course,
    //         'Semester'          => $Student_Data->Semester,
    //         'Department'        => $Department,
    //         'Batch'             => $Batch,
    //         'Section'           => $Student_Data->Section,
    //         'Admission_No'      => $Admission_No,
    //         'Student_ID'        => $Admission_No,
    //         'Student_Name'      => $Student_Data->FirstName,
    //         'Student_Mobile'    => $Student_Data->Student_Mobile,
    //         'Fees_ID'           => $Student_Fees_Data->Fees_ID,
    //         'Fees_Type'         => $Pending_Fees_Type,
    //         'Fees'              => $Total_Amount,
    //         'Paid_Amount'       => $Pay_Amount,
    //         'Pending_Amount'    => $New_Pending,
    //         'Concession_Amount' => $Concession_Amount,
    //         'Payment_Status'    => $Payment_Status,
    //         'Payment_Mode'      => $Payment_Mode,
    //         'Payment_Type'      => 'Offline',

    //         // ✅ FINAL, CORRECT VALUES
    //         'Bank_Name'         => $Final_Bank_Name,
    //         'Transaction_No'    => $Final_Transaction_ID,
    //         'Payment_Date'      => $Final_Payment_Date,

    //         'Attempt_Status'    => 'Success',
    //         'Receipt_No'        => 'RCPT_' . date('YmdHis'),
    //         'CreatedBy'         => $Login_User_Name,
    //         'CreatedTime'       => date('Y-m-d H:i:s'),
    //         'Remarks'           => $Remarks
    //     ];


    //     //  echo "<pre>";
    //     //     print_r($Insert_Data);
    //     //     exit;

    //     $this->db->insert('payment_history_mst', $Insert_Data);

    //     if ($this->db->affected_rows() <= 0) return false;

    //     /* ---------------- UPDATE FEES ---------------- */
    //     $this->db->where('Fees_ID', $Student_Fees_Data->Fees_ID);
    //     $this->db->update('Student_Fees_Mst', [
    //         'Paid_Amount'    => $New_Paid,
    //         'Pending_Amount' => $New_Pending,
    //         'Payment_Status' => $Payment_Status,
    //         'UpdatedBy'      => $Login_User_Name,
    //         'UpdatedTime'    => date('Y-m-d H:i:s')
    //     ]);

    //     return true;
    // }


    public function Payment_Histroy($CompanyCode, $LocationCode, $Student_ID)
    {


        $Sql = "SELECT * FROM Payment_History_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Student_ID = '$Student_ID'";

        // print_r($Sql);
        // exit;


        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Transaction_ID($CompanyCode, $LocationCode, $Transaction_ID)
    {

        $Sql = "SELECT * FROM Payment_History_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Transaction_No = '$Transaction_ID'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->row();
        } else {

            return 0;
        }
    }
}
