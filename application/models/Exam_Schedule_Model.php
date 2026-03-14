<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class Exam_Schedule_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function Exam_Details_With_Schedule($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Semester, $Exam_Type)
    {

        $Sql = "SELECT 
                CI.Subject_Name,
                CI.Subject_Code, 
                EM.Date,
                EM.Exam_Type,
                EM.Session
            FROM Course_Instructor_Mst CI
            LEFT JOIN Exam_Mst EM 
                ON CI.Subject_Code = EM.Subject_Code
                AND CI.Ccode = EM.Ccode
                AND CI.Lcode = EM.Lcode
                AND CI.Department = EM.Department
                AND CI.Course_Type = EM.Course_Type
                AND CI.Batch = EM.Batch
                AND CI.Course_Code = EM.Course_Code
                AND CI.Semester = EM.Semester
                 AND EM.Exam_Type = '$Exam_Type'
            WHERE CI.Ccode = '$CompanyCode'
                AND CI.Lcode = '$LocationCode'
                AND CI.Department = '$Department'
                AND CI.Course_Type = '$Course_Type'
                AND CI.Batch = '$Batch'
                AND CI.Course_Code = '$Course'
                AND CI.Semester = '$Semester'";

        // echo "<pre>";print_r($Sql);exit;

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {
            return $Query->result();
        } else {
            return 0;
        }
    }

    public function Exam_Schedule_Save($CompanyCode, $LocationCode, $Login_User)
    {
        $Course_Type  = $this->input->post('Course_Type');
        $Batch        = $this->input->post('Batch');
        $Department   = $this->input->post('Department');
        $Course_Code  = $this->input->post('Course');
        $Semester     = $this->input->post('Semester');
        $Exam_Type    = $this->input->post('Exam_Type');
        $Exam_Date    = $this->input->post('Exam_Date');
        $Session      = $this->input->post('Session');
        $Subject_Name = $this->input->post('Subject_Name');
        $Subject_Code = $this->input->post('Subject_Code');

        // 🔹 Get Course Name
        $Sql = "SELECT Course FROM Course_Mst 
            WHERE Ccode = '$CompanyCode' 
            AND Lcode = '$LocationCode' 
            AND Department = '$Department' 
            AND Course_Type = '$Course_Type' 
            AND Course_Code = '$Course_Code'";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() == 0) {
            return 0;
        }

        $Course = $Query->row()->Course;

        // 🔹 Check if exam schedule already exists
        $CheckSql = "SELECT * FROM Exam_Mst 
        WHERE Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
        AND Department = '$Department'
        AND Course_Type = '$Course_Type'
        AND Batch = '$Batch'
        AND Course_Code = '$Course_Code'
        AND Semester = '$Semester'
        AND Exam_Type = '$Exam_Type'
        AND Subject_Code = '$Subject_Code'";

        $CheckQuery = $this->db->query($CheckSql);

        $Current_DateTime = date('Y-m-d H:i:s');

        // 🔁 UPDATE
        if ($CheckQuery->num_rows() > 0) {

            $UpdateSql = "UPDATE Exam_Mst SET
                Date = '$Exam_Date',
                Session = '$Session',
                Subject_Name = '$Subject_Name',
                UpdatedBy = '$Login_User',
                UpdatedTime = '$Current_DateTime'
            WHERE Ccode = '$CompanyCode'
                AND Lcode = '$LocationCode'
                AND Department = '$Department'
                AND Course_Type = '$Course_Type'
                AND Batch = '$Batch'
                AND Course_Code = '$Course_Code'
                AND Semester = '$Semester'
                AND Exam_Type = '$Exam_Type'
                AND Subject_Code = '$Subject_Code'";

            $this->db->query($UpdateSql);

            return "updated";
        }
        // ➕ INSERT
        else {

            $Exam_Data = array(
                'Ccode'        => $CompanyCode,
                'Lcode'        => $LocationCode,
                'Department'   => $Department,
                'Batch'        => $Batch,
                'Course_Type'  => $Course_Type,
                'Course_Code'  => $Course_Code,
                'Course'       => $Course,
                'Semester'     => $Semester,
                'Exam_Type'    => $Exam_Type,
                'Date'         => $Exam_Date,
                'Session'      => $Session,
                'Subject_Code' => $Subject_Code,
                'Subject_Name' => $Subject_Name,
                'Status'       => 'Active',
                'CreatedBy'    =>  $Login_User,
                'CreatedTime'  => date('Y-m-d H:i:s')
            );

            $this->db->insert('Exam_Mst', $Exam_Data);

            return "inserted";
        }
    }

    // public function Student_Mark_Entry_Save($CompanyCode, $LocationCode, $Login_User, $Login_User_Department, $Login_User_Name)
    // {
    //     $Department     = $this->input->post('Department');
    //     $Course_Type    = $this->input->post('Course_Type');
    //     $Batch          = $this->input->post('Batch');
    //     $Course         = $this->input->post('Course');
    //     $Section        = $this->input->post('Section');
    //     $Semester       = $this->input->post('Semester');
    //     $Exam_Type      = $this->input->post('Exam_Type');
    //     $Subject_Code   = $this->input->post('Subject_Code');
    //     $Subject_Credit = $this->input->post('Subject_Credit');
    //     $Subject_Type   = $this->input->post('Subject_Type');
    //     $Min_Pass_Mark  = $this->input->post('Min_Pass_Mark');

    //     $response = [
    //         'status' => false,
    //         'message' => '',
    //         'errors' => []
    //     ];

    //     // Get Instructor
    //     $Sql_Instructor = "SELECT Faculty_ID, Faculty_Name FROM Course_Instructor_Mst 
    //                    WHERE Ccode = '$CompanyCode' 
    //                      AND Lcode = '$LocationCode'  
    //                      AND Department = '$Department' 
    //                      AND Course_Type = '$Course_Type' 
    //                      AND Course = '$Course' 
    //                      AND Batch = '$Batch' 
    //                      AND Semester = '$Semester' 
    //                      AND Subject_Code = '$Subject_Code'
    //                      AND Section = '$Section'";


    //     $Query_Instructor = $this->db->query($Sql_Instructor);
    //     $Course_Instructor_Data = $Query_Instructor->row();
    //     $Course_Instructor_Name = $Course_Instructor_Data->Faculty_Name ?? '';
    //     $Course_Instructor_ID   = $Course_Instructor_Data->Faculty_ID ?? '';

    //     // Get Subject Name
    //     $Sql_Subject = "SELECT Subject_Name FROM Subject_Mst 
    //                 WHERE Ccode = '$CompanyCode' 
    //                   AND Lcode = '$LocationCode'  
    //                   AND Department = '$Department' 
    //                   AND Course_Type = '$Course_Type' 
    //                   AND Course = '$Course' 
    //                   AND Batch = '$Batch' 
    //                   AND Subject_Code = '$Subject_Code' 
    //                   AND Semester = '$Semester'";

    //     $Query_Subject = $this->db->query($Sql_Subject);
    //     $Subject_Data = $Query_Subject->row();
    //     $Subject_Name = $Subject_Data->Subject_Name ?? '';

    //     // Get Course Code
    //     $Sql_Course = "SELECT Course_Code FROM Course_Mst 
    //                WHERE Ccode = '$CompanyCode' 
    //                  AND Lcode = '$LocationCode'  
    //                  AND Department = '$Department' 
    //                  AND Course_Type = '$Course_Type' 
    //                  AND Course = '$Course'";


    //     $Query_Course = $this->db->query($Sql_Course);
    //     $Course_Data = $Query_Course->row();
    //     $Course_Code = $Course_Data->Course_Code ?? '';

    //     // Get students
    //     $Sql = "SELECT FirstName, Student_ID, Roll_No, Admission_No, University_Reg_No 
    //         FROM Student_Mst 
    //         WHERE Ccode = '$CompanyCode' 
    //           AND Lcode = '$LocationCode' 
    //           AND Department = '$Department'
    //           AND Course_Type = '$Course_Type' 
    //           AND Batch = '$Batch' 
    //           AND Course = '$Course' 
    //           AND Section = '$Section' 
    //           AND Semester = '$Semester'
    //           AND Admission_Status = 'Confirm' 
    //           AND IsActive = 'Yes'";


    //     $Query = $this->db->query($Sql);

    //     if ($Query->num_rows() == 0) {
    //         $response['message'] = "No students found for the selected course, batch, section, or semester.";
    //         return json_encode($response);
    //     }

    //     $Student_Data = $Query->result();

    //     foreach ($Student_Data as $Student_Datas) {
    //         $Student_Name       = $Student_Datas->FirstName;
    //         $Student_ID         = $Student_Datas->Student_ID;
    //         $Roll_No            = $Student_Datas->Roll_No;
    //         $Admission_No       = $Student_Datas->Admission_No;
    //         $University_Reg_No  = $Student_Datas->University_Reg_No;

    //         // Get Exam data
    //         $Sql_Exam_Data = "SELECT Date, Session 
    //                       FROM Exam_Mst 
    //                       WHERE Ccode = '$CompanyCode'
    //                         AND Lcode = '$LocationCode'
    //                         AND Department = '$Department'
    //                         AND Course_Type = '$Course_Type'
    //                         AND Batch = '$Batch'
    //                         AND Semester = '$Semester'
    //                         AND Exam_Type = '$Exam_Type'
    //                         AND Subject_Code = '$Subject_Code'";

    //         // ECHO "<PRE>";print_r($Sql_Exam_Data);exit;

    //         $Query_Exam_Data = $this->db->query($Sql_Exam_Data);
    //         if ($Query_Exam_Data->num_rows() == 0) {
    //             $response['errors'][] = "Exam data not found for Subject_Code: $Subject_Code, Exam_Type: $Exam_Type";
    //             continue;
    //         }
    //         $Exam_Data = $Query_Exam_Data->row();
    //         $Exam_Date = $Exam_Data->Date;
    //         $Exam_Session = $Exam_Data->Session;

    //         $Current_DateTime = date('Y-m-d H:i:s');
    //         $Month = date('F', strtotime($Exam_Date));
    //         $Year = date('Y', strtotime($Exam_Date));
    //         $Day = date('j', strtotime($Exam_Date));
    //         $Column = 'D' . $Day;

    //         // Get attendance
    //         $Student_Attendance_Sql = "SELECT $Column FROM Month_Attendance_Mst 
    //                                WHERE Ccode = '$CompanyCode'
    //                                  AND Lcode = '$LocationCode'
    //                                  AND Department = '$Department'
    //                                  AND Course_Type = '$Course_Type'
    //                                  AND Batch = '$Batch'
    //                                  AND Section = '$Section'
    //                                  AND Semester = '$Semester'
    //                                  AND Student_ID = '$Student_ID'
    //                                  AND Year = '$Year'
    //                                  AND Month = '$Month'
    //                                 AND ($Column = 'A' OR $Column = 'P')";

    //         $Student_Attendance_Query = $this->db->query($Student_Attendance_Sql);

    //         $Student_Attendance_Data = $Student_Attendance_Query->row();
    //         $Student_Attendance_Status = $Student_Attendance_Data->$Column ?? '';

    //         // Check if record already exists
    //         $Check_Exist = $this->db->get_where('Student_Mark_Mst', [
    //             'Ccode'       => $CompanyCode,
    //             'Lcode'       => $LocationCode,
    //             'Student_ID'  => $Student_ID,
    //             'Subject_Code' => $Subject_Code,
    //             'Exam_Type'   => $Exam_Type
    //         ])->num_rows();

    //         $Mark_Status = $Student_Attendance_Status;

    //         $Mark_Value = ($Mark_Status == 'A') ? 'AB' : '';

    //         $Insert_Data = array(
    //             'Ccode'                  => $CompanyCode,
    //             'Lcode'                  => $LocationCode,
    //             'Department'             => $Department,
    //             'Course_Type'            => $Course_Type,
    //             'Batch'                  => $Batch,
    //             'Course_Code'            => $Course_Code,
    //             'Course'                 => $Course,
    //             'Section'                => $Section,
    //             'Semester'               => $Semester,
    //             'Student_Name'           => $Student_Name,
    //             'Student_ID'             => $Student_ID,
    //             'Admission_No'           => $Admission_No,
    //             'Roll_No'                => $Roll_No,
    //             'University_Exam_No'     => $University_Reg_No,
    //             'Subject_Code'           => $Subject_Code,
    //             'Subject_Name'           => $Subject_Name,
    //             'Subject_Credit'         => $Subject_Credit,
    //             'Subject_Type'           => $Subject_Type,
    //             'Sub_Min_Pass_Mark'      => $Min_Pass_Mark,
    //             'Course_Instructor_ID'   => $Course_Instructor_ID,
    //             'Course_Instructor_Name' => $Course_Instructor_Name,
    //             'Exam_Session'           => $Exam_Session,
    //             'Exam_Date'              => $Exam_Date,
    //             'Exam_Type'              => $Exam_Type,
    //             'Mark'                   => $Mark_Value,
    //             'Percentance'            => '',
    //             'Exam_Status'            => '',
    //             'Mark_Entry_Date'        => $Current_DateTime,
    //             'Attendance_Status'      => $Student_Attendance_Status,
    //             'Status'                 => 'Active',
    //             'CreatedBy'              => $Login_User_Name,
    //             'CreatedTime'            => $Current_DateTime,
    //             'UpdatedBy'              => $Login_User_Name,
    //             'UpdatedTime'            => $Current_DateTime
    //         );



    //         if ($Check_Exist) {
    //             // $this->db->where('Student_ID', $Check_Exist->Student_ID);
    //             // if (!$this->db->update('Student_Mark_Mst', $Insert_Data)) {
    //             //     $response['errors'][] = "Failed to update record for Student_ID: $Student_ID, Subject_Code: $Subject_Code";
    //             // }
    //         } else {
    //             if (!$this->db->insert('Student_Mark_Mst', $Insert_Data)) {
    //                 $response['errors'][] = "Failed to insert record for Student_ID: $Student_ID, Subject_Code: $Subject_Code";
    //             }
    //         }
    //     }

    //     if (empty($response['errors'])) {
    //         $response['status'] = true;
    //         $Sql_Student_Mark_List = "SELECT Student_ID,Roll_No,Student_Name,Exam_Date, Section, Exam_Session,Subject_Name,Subject_Code,Batch,Semester,Exam_Type,Mark,Attendance_Status,CreatedBy,CreatedTime,UpdatedBy,UpdatedTime 
    //                       FROM Student_Mark_Mst 
    //                       WHERE Ccode = '$CompanyCode'
    //                         AND Lcode = '$LocationCode'
    //                         AND Department = '$Department'
    //                         AND Course_Type = '$Course_Type'
    //                         AND Batch = '$Batch'
    //                         AND Semester = '$Semester'
    //                         AND Exam_Type = '$Exam_Type'
    //                         AND Section = '$Section'
    //                         AND Subject_Code = '$Subject_Code'";
    //         $Query_Student_Mark_List = $this->db->query($Sql_Student_Mark_List);
    //         $response['Student_Mark_List'] = $Query_Student_Mark_List->result();

    //         return $response;
    //     } else {
    //         $response['status'] = false;
    //         $response['message'] = "Some errors occurred while saving student marks.";
    //     }
    // }





    
     
  public function Student_Mark_Entry_Save(
        $CompanyCode,
        $LocationCode,
        $Login_User,
        $Login_User_Department,
        $Login_User_Name
    ) {

        $Department     = $this->input->post('Department');
        $Course_Type    = $this->input->post('Course_Type');
        $Batch          = $this->input->post('Batch');
        $Course         = $this->input->post('Course');
        $Section        = $this->input->post('Section');
        $Semester       = $this->input->post('Semester');
        $Exam_Type      = $this->input->post('Exam_Type');
        $Subject_Code   = $this->input->post('Subject_Code');
        $Subject_Credit = $this->input->post('Subject_Credit');
        $Subject_Type   = $this->input->post('Subject_Type');
        $Min_Pass_Mark  = $this->input->post('Min_Pass_Mark');

        $Current_DateTime = date('Y-m-d H:i:s');

        /* =========================================================
       ✅ STEP 1 — GET EXISTING RECORDS (REOPEN SAFE)
    ========================================================= */

        $Existing_List = $this->db->get_where('Student_Mark_Mst', [
            'Ccode'        => $CompanyCode,
            'Lcode'        => $LocationCode,
            'Department'   => $Department,
            'Course_Type'  => $Course_Type,
            'Batch'        => $Batch,
            'Semester'     => $Semester,
            'Course'     => $Course,
            'Exam_Type'    => $Exam_Type,
            'Section'      => $Section,
            'Subject_Code' => $Subject_Code
        ])->result();

        /* =========================================================
       ✅ STEP 2 — IF EXISTS → SMART SYNC ONLY 🔥
    ========================================================= */

        if (!empty($Existing_List)) {

            $Exam_Date = $Existing_List[0]->Exam_Date;

            $Month  = date('F', strtotime($Exam_Date));
            $Year   = date('Y', strtotime($Exam_Date));
            $Day    = date('j', strtotime($Exam_Date));
            $Column = 'D' . $Day;

           foreach ($Existing_List as $row) {

    $Attendance = $this->db->query("
        SELECT $Column
        FROM Month_Attendance_Mst
        WHERE Ccode = ?
        AND Lcode = ?
        AND Student_ID = ?
        AND Year = ?
        AND Month = ?
    ", [
        $CompanyCode,
        $LocationCode,
        $row->Student_ID,
        $Year,
        $Month
    ])->row();

    /* Default Present */
    $Attendance_Status = 'P';

    if ($Attendance && isset($Attendance->$Column)) {
        $Attendance_Status = $Attendance->$Column ?: 'P';
    }

    $New_Mark = $row->Mark; // keep old mark

    if ($Attendance_Status == 'A') {
        $New_Mark = 'AB';
    } elseif ($Attendance_Status == 'OD') {
        $New_Mark = 'OD';
    } else {
        // If now Present and mark was AB/OD → remove
        if ($row->Mark == 'AB' || $row->Mark == 'OD') {
            $New_Mark = NULL;
        }
    }

    // Update only if something changed
    if ($row->Attendance_Status != $Attendance_Status || $row->Mark != $New_Mark) {

        $this->db->where([
            'Ccode' => $CompanyCode,
            'Lcode' => $LocationCode,
            'Student_ID' => $row->Student_ID,
            'Subject_Code' => $Subject_Code,
            'Exam_Type' => $Exam_Type
        ])->update('Student_Mark_Mst', [

            'Attendance_Status' => $Attendance_Status,
            'Mark' => $New_Mark,
            'UpdatedBy' => $Login_User_Name,
            'UpdatedTime' => $Current_DateTime
        ]);
    }
}

            /* =========================================================
   ✅ NEW STUDENT CHECK (MISSING STUDENT INSERT FIX)
========================================================= */

            // Get all existing student IDs in mark table
            $existingStudentIDs = array_column($Existing_List, 'Student_ID');

            // Get all active students from Student_Mst
            $All_Students = $this->db->query("
    SELECT FirstName, Student_ID, Roll_No, Admission_No, University_Reg_No
    FROM Student_Mst
    WHERE Ccode = ?
    AND Lcode = ?
    AND Department = ?
    AND Course_Type = ?
    AND Batch = ?
    AND Course = ?
    AND Section = ?
    AND Semester = ?
    AND Admission_Status = 'Confirm'
    AND IsActive = 'Yes'
", [
                $CompanyCode,
                $LocationCode,
                $Department,
                $Course_Type,
                $Batch,
                $Course,
                $Section,
                $Semester
            ])->result();

            foreach ($All_Students as $Student) {

                if (!in_array($Student->Student_ID, $existingStudentIDs)) {

                    // Attendance Check
                    $Attendance = $this->db->query("
            SELECT $Column
            FROM Month_Attendance_Mst
            WHERE Ccode = ?
            AND Lcode = ?
            AND Student_ID = ?
            AND Year = ?
            AND Month = ?
        ", [
                        $CompanyCode,
                        $LocationCode,
                        $Student->Student_ID,
                        $Year,
                        $Month
                    ])->row();

                    $Student_Attendance_Status = 'P';

                    if ($Attendance && isset($Attendance->$Column)) {
                        $Student_Attendance_Status = $Attendance->$Column ?: 'P';
                    }

                    if ($Student_Attendance_Status == 'A') {
                        $Mark_Value = 'AB';
                    } elseif ($Student_Attendance_Status == 'OD') {
                        $Mark_Value = 'OD';
                    } else {
                        $Mark_Value = NULL;
                    }
                    $this->db->insert('Student_Mark_Mst', [

                        'Ccode' => $CompanyCode,
                        'Lcode' => $LocationCode,
                        'Department' => $Department,
                        'Course_Type' => $Course_Type,
                        'Batch' => $Batch,
                        'Course' => $Course,
                        'Section' => $Section,
                        'Semester' => $Semester,
                        'Student_Name' => $Student->FirstName,
                        'Student_ID' => $Student->Student_ID,
                        'Admission_No' => $Student->Admission_No,
                        'Roll_No' => $Student->Roll_No,
                        'University_Exam_No' => $Student->University_Reg_No,
                        'Subject_Code' => $Subject_Code,
                        'Subject_Credit' => $Subject_Credit,
                        'Subject_Type' => $Subject_Type,
                        'Sub_Min_Pass_Mark' => $Min_Pass_Mark,
                        'Exam_Session' => $Exam_Date,
                        'Exam_Date' => $Exam_Date,
                        'Exam_Type' => $Exam_Type,
                        'Mark' => $Mark_Value,
                        'Attendance_Status' => $Student_Attendance_Status,
                        'Status' => 'Active',
                        'CreatedBy' => $Login_User_Name,
                        'CreatedTime' => $Current_DateTime,
                        'UpdatedBy' => $Login_User_Name,
                        'UpdatedTime' => $Current_DateTime
                    ]);
                }
            }



            $Final_List = $this->db->get_where('Student_Mark_Mst', [
                'Ccode'        => $CompanyCode,
                'Lcode'        => $LocationCode,
                'Department'   => $Department,
                'Course_Type'  => $Course_Type,
                'Batch'        => $Batch,
                'Semester'     => $Semester,
                'Course'       => $Course,
                'Exam_Type'    => $Exam_Type,
                'Section'      => $Section,
                'Subject_Code' => $Subject_Code
            ])->result();

            return [
                'status' => true,
                'Student_Mark_List' => $Final_List
            ];
        }

        /* =========================================================
       ✅ ✅ ✅ EXAM VALIDATION ADDED HERE 🔥🔥🔥
    ========================================================= */

        $Exam_Check = $this->db->query("
        SELECT Date, Session
        FROM Exam_Mst
        WHERE Ccode = ?
        AND Lcode = ?
        AND Department = ?
        AND Course_Type = ?
        AND Batch = ?
        AND Course = ?
        AND Semester = ?
        AND Exam_Type = ?
        AND Subject_Code = ?
        AND Status = 'Active'
    ", [
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Semester,
            $Exam_Type,
            $Subject_Code
        ])->row();

        if (!$Exam_Check) {

            return [
                'status'  => false,
                'message' => 'Exam not scheduled for selected subject'
            ];
        }

        /* =========================================================
       ✅ STEP 3 — NORMAL INSERT FLOW
    ========================================================= */

        $this->db->trans_start();

        $Instructor = $this->db->query("
        SELECT Faculty_ID, Faculty_Name
        FROM Course_Instructor_Mst
        WHERE Ccode = ?
        AND Lcode = ?
        AND Course = ?
        AND Batch = ?
        AND Semester = ?
        AND Subject_Code = ?
        AND Section = ?
    ", [
            $CompanyCode,
            $LocationCode,
            $Course,
            $Batch,
            $Semester,
            $Subject_Code,
            $Section
        ])->row();

        $Course_Instructor_ID   = $Instructor->Faculty_ID ?? '';
        $Course_Instructor_Name = $Instructor->Faculty_Name ?? '';

        $Subject = $this->db->query("
        SELECT Subject_Name
        FROM Subject_Mst
        WHERE Ccode = ?
        AND Lcode = ?
        AND Subject_Code = ?
    ", [
            $CompanyCode,
            $LocationCode,
            $Subject_Code
        ])->row();

        $Subject_Name = $Subject->Subject_Name ?? '';

        $CourseRow = $this->db->query("
        SELECT Course_Code
        FROM Course_Mst
        WHERE Ccode = ?
        AND Lcode = ?
        AND Course = ?
    ", [
            $CompanyCode,
            $LocationCode,
            $Course
        ])->row();

        $Course_Code = $CourseRow->Course_Code ?? '';

        $Exam_Date    = $Exam_Check->Date;
        $Exam_Session = $Exam_Check->Session;

        $Students = $this->db->query("
        SELECT FirstName, Student_ID, Roll_No, Admission_No, University_Reg_No
        FROM Student_Mst
        WHERE Ccode = ?
        AND Lcode = ?
        AND Department = ?
        AND Course_Type = ?
        AND Batch = ?
        AND Course = ?
        AND Section = ?
        AND Semester = ?
        AND Admission_Status = 'Confirm'
        AND IsActive = 'Yes'
    ", [
            $CompanyCode,
            $LocationCode,
            $Department,
            $Course_Type,
            $Batch,
            $Course,
            $Section,
            $Semester
        ])->result();

        if (empty($Students)) {
            return [
                'status'  => false,
                'message' => 'No students found'
            ];
        }

        $Month  = date('F', strtotime($Exam_Date));
        $Year   = date('Y', strtotime($Exam_Date));
        $Day    = date('j', strtotime($Exam_Date));
        $Column = 'D' . $Day;

        foreach ($Students as $Student) {

            $Attendance = $this->db->query("
            SELECT $Column
            FROM Month_Attendance_Mst
            WHERE Ccode = ?
            AND Lcode = ?
            AND Student_ID = ?
            AND Year = ?
            AND Month = ?
        ", [
                $CompanyCode,
                $LocationCode,
                $Student->Student_ID,
                $Year,
                $Month
            ])->row();

            $Student_Attendance_Status = 'P';

            if ($Attendance && isset($Attendance->$Column)) {
                $Student_Attendance_Status = $Attendance->$Column ?: 'P';
            }

            if ($Student_Attendance_Status == 'A') {
                $Mark_Value = 'AB';
            } elseif ($Student_Attendance_Status == 'OD') {
                $Mark_Value = 'OD';
            } else {
                $Mark_Value = NULL;
            }
            $this->db->insert('Student_Mark_Mst', [

                'Ccode' => $CompanyCode,
                'Lcode' => $LocationCode,
                'Department' => $Department,
                'Course_Type' => $Course_Type,
                'Batch' => $Batch,
                'Course_Code' => $Course_Code,
                'Course' => $Course,
                'Section' => $Section,
                'Semester' => $Semester,
                'Student_Name' => $Student->FirstName,
                'Student_ID' => $Student->Student_ID,
                'Admission_No' => $Student->Admission_No,
                'Roll_No' => $Student->Roll_No,
                'University_Exam_No' => $Student->University_Reg_No,
                'Subject_Code' => $Subject_Code,
                'Subject_Name' => $Subject_Name,
                'Subject_Credit' => $Subject_Credit,
                'Subject_Type' => $Subject_Type,
                'Sub_Min_Pass_Mark' => $Min_Pass_Mark,
                'Course_Instructor_ID' => $Course_Instructor_ID,
                'Course_Instructor_Name' => $Course_Instructor_Name,
                'Exam_Session' => $Exam_Session,
                'Exam_Date' => $Exam_Date,
                'Exam_Type' => $Exam_Type,
                'Mark' => $Mark_Value,
                'Attendance_Status' => $Student_Attendance_Status,
                'Status' => 'Active',
                'CreatedBy' => $Login_User_Name,
                'CreatedTime' => $Current_DateTime,
                'UpdatedBy' => $Login_User_Name,
                'UpdatedTime' => $Current_DateTime
            ]);
        }

        $this->db->trans_complete();

        $Final_List = $this->db->get_where('Student_Mark_Mst', [
            'Ccode'        => $CompanyCode,
            'Lcode'        => $LocationCode,
            'Department'   => $Department,
            'Course_Type'  => $Course_Type,
            'Batch'        => $Batch,
            'Semester'     => $Semester,
            'Course'       => $Course,
            'Exam_Type'    => $Exam_Type,
            'Section'      => $Section,
            'Subject_Code' => $Subject_Code
        ])->result();

        return [
            'status' => true,
            'Student_Mark_List' => $Final_List
        ];
    }
public function Save_Student_Marks($CompanyCode, $LocationCode, $Login_User, $Login_User_Department, $Login_User_Name)
{
    $Department    = $this->input->post('Department');
    $Course_Type   = $this->input->post('Course_Type');
    $Batch         = $this->input->post('Batch');
    $Course        = $this->input->post('Course');
    $Section       = $this->input->post('Section');
    $Semester      = $this->input->post('Semester');
    $Exam_Type     = $this->input->post('Exam_Type');
    $Subject_Code  = $this->input->post('Subject_Code');
    $Student_ID    = $this->input->post('Student_ID');
    $Mark          = $this->input->post('Mark');

    $response = [
        'status'  => false,
        'message' => ''
    ];

    if (empty($Student_ID)) {
        $response['message'] = "Student ID missing.";
        return $response;
    }

    /* ✅ SAFE NUMERIC MARK */
    $Numeric_Mark = is_numeric($Mark) ? (float)$Mark : 0;

    /* ✅ 100 BASED PERCENTAGE */
    $Percentance = $Numeric_Mark . "%";

    $this->db->where([
        'Ccode'        => $CompanyCode,
        'Lcode'        => $LocationCode,
        'Department'   => $Department,
        'Course_Type'  => $Course_Type,
        'Course'       => $Course,
        'Batch'        => $Batch,
        'Section'      => $Section,
        'Semester'     => $Semester,
        'Exam_Type'    => $Exam_Type,
        'Subject_Code' => $Subject_Code,
        'Student_ID'   => $Student_ID
    ]);

    $Student_Mark_Data = [
        'Mark'            => $Mark,
        'Percentance'     => $Percentance,
        'Exam_Status'     => 'Completed',
        'Mark_Entry_Date' => date('Y-m-d H:i:s'),   // ⭐ FIXED
        'UpdatedBy'       => $Login_User_Name,
        'UpdatedTime'     => date('Y-m-d H:i:s'),
        'Status'          => 'Active'
    ];

    $this->db->update('Student_Mark_Mst', $Student_Mark_Data);

    $response['status']  = true;
    $response['message'] = 'Mark updated successfully';

    return $response;
}

     public function Student_Mark_Report(
        $CompanyCode,
        $LocationCode,
        $Department,
        $Course_Type,
        $Batch,
        $Course,
        $Semester,
        $Section,
        $Subject_Code
    ) {

      $Sql = "SELECT 
    Student_ID,
    Roll_No,
    Student_Name,
    Section,
    Subject_Name,
    Subject_Code,
    Sub_Min_Pass_Mark,   -- ✅ IMPORTANT

    MAX(CASE WHEN Exam_Type = 'Internal I' THEN Mark END) AS Internal_I,
    MAX(CASE WHEN Exam_Type = 'Internal II' THEN Mark END) AS Internal_II,
    MAX(CASE WHEN Exam_Type = 'Model' THEN Mark END) AS Model,

    MAX(CASE WHEN Exam_Type = 'Internal I' THEN Attendance_Status END) AS Internal_I_Att,
    MAX(CASE WHEN Exam_Type = 'Internal II' THEN Attendance_Status END) AS Internal_II_Att,
    MAX(CASE WHEN Exam_Type = 'Model' THEN Attendance_Status END) AS Model_Att

FROM Student_Mark_Mst
WHERE Ccode = '$CompanyCode'
  AND Lcode = '$LocationCode'
  AND Department = '$Department'
  AND Course_Type = '$Course_Type'
  AND Batch = '$Batch'
  AND Course = '$Course'
  AND Semester = '$Semester'
  AND Section = '$Section'
  AND Subject_Code = '$Subject_Code'

GROUP BY 
    Student_ID,
    Roll_No,
    Student_Name,
    Section,
    Subject_Name,
    Subject_Code,
    Sub_Min_Pass_Mark

ORDER BY Roll_No";


        // echo "<pre>";print_r($Sql);exit;

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {
            return $Query->result();
        } else {
            return 0;
        }
    }

    public function Student_Mark_Analysis_Report($CompanyCode, $LocationCode)
    {
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course = $this->input->post('Course');
        $Semester = $this->input->post('Semester');
        $Section = $this->input->post('Section');
        $Exam_Type = $this->input->post('Exam_Type');

        $Sql = "SELECT 
        Student_ID,
        Roll_No,
        Student_Name,
        Section,
        Subject_Name,
        Subject_Code,
        Course_Instructor_Name,
        Sub_Min_Pass_Mark,

        MAX(CASE WHEN Exam_Type = 'Internal I' THEN Mark END) AS Internal_I,
        MAX(CASE WHEN Exam_Type = 'Internal II' THEN Mark END) AS Internal_II,
        MAX(CASE WHEN Exam_Type = 'Model' THEN Mark END) AS Model,

        MAX(CASE WHEN Exam_Type = 'Internal I' THEN Attendance_Status END) AS Internal_I_Att,
        MAX(CASE WHEN Exam_Type = 'Internal II' THEN Attendance_Status END) AS Internal_II_Att,
        MAX(CASE WHEN Exam_Type = 'Model' THEN Attendance_Status END) AS Model_Att

    FROM Student_Mark_Mst
    WHERE 
        Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
        AND Course_Type = '$Course_Type'
        AND Batch = '$Batch'
        AND Course = '$Course'
        AND Semester = '$Semester'
        AND Section = '$Section'
        AND Exam_Type = '$Exam_Type'

    GROUP BY 
        Student_ID,
        Roll_No,
        Student_Name,
        Section,
        Subject_Name,
        Subject_Code,
        Course_Instructor_Name,
        Sub_Min_Pass_Mark

    ORDER BY Roll_No
    ";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {
            return $Query->result();
        } else {
            return [];
        }
    }


    public function Student_Mark_Analysis_Report_CH($CompanyCode, $LocationCode)
    {
        $Course_Type = $this->input->post('Course_Type');
        $Department = $this->input->post('Department');
        $Batch = $this->input->post('Batch');
        $Course = $this->input->post('Course');
        $Semester = $this->input->post('Semester');
        $Section = $this->input->post('Section');
        $Exam_Type = $this->input->post('Exam_Type');

        $Sql = "SELECT 
        Student_ID,
        Roll_No,
        Student_Name,
        Section,
        Subject_Name,
        Subject_Code,
        Course_Instructor_Name,
        Sub_Min_Pass_Mark,

        MAX(CASE WHEN Exam_Type = 'Internal I' THEN Mark END) AS Internal_I,
        MAX(CASE WHEN Exam_Type = 'Internal II' THEN Mark END) AS Internal_II,
        MAX(CASE WHEN Exam_Type = 'Model' THEN Mark END) AS Model,

        MAX(CASE WHEN Exam_Type = 'Internal I' THEN Attendance_Status END) AS Internal_I_Att,
        MAX(CASE WHEN Exam_Type = 'Internal II' THEN Attendance_Status END) AS Internal_II_Att,
        MAX(CASE WHEN Exam_Type = 'Model' THEN Attendance_Status END) AS Model_Att

    FROM Student_Mark_Mst
    WHERE 
        Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
          AND Course_Type = '$Course_Type'
        AND Department = '$Department'
        AND Batch = '$Batch'
        AND Course = '$Course'
        AND Semester = '$Semester'
        AND Section = '$Section'
        AND Exam_Type = '$Exam_Type'

    GROUP BY 
        Student_ID,
        Roll_No,
        Student_Name,
        Section,
        Subject_Name,
        Subject_Code,
        Course_Instructor_Name,
        Sub_Min_Pass_Mark

    ORDER BY Roll_No
    ";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {
            return $Query->result();
        } else {
            return [];
        }
    }


public function Student_Mark_Analysis_Report_CH_Report(
        $CompanyCode,
        $LocationCode,
        $Course_Type,
        $Department,
        $Batch,
        $Course,
        $Semester,
        $Section,
        $Exam_Type   // ⭐⭐⭐ ADD THIS
    ) {

        $Sql = "SELECT 
        Student_ID,
        Roll_No,
        Student_Name,
        Section,
        Subject_Name,
        Subject_Code,
        Course_Instructor_Name,
        Sub_Min_Pass_Mark,

        MAX(CASE WHEN Exam_Type = 'Internal I' THEN Mark END) AS Internal_I,
        MAX(CASE WHEN Exam_Type = 'Internal II' THEN Mark END) AS Internal_II,
        MAX(CASE WHEN Exam_Type = 'Model' THEN Mark END) AS Model,

        MAX(CASE WHEN Exam_Type = 'Internal I' THEN Attendance_Status END) AS Internal_I_Att,
        MAX(CASE WHEN Exam_Type = 'Internal II' THEN Attendance_Status END) AS Internal_II_Att,
        MAX(CASE WHEN Exam_Type = 'Model' THEN Attendance_Status END) AS Model_Att

    FROM Student_Mark_Mst
    WHERE 
        Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode'
          AND Course_Type = '$Course_Type'
        AND Department = '$Department'
        AND Batch = '$Batch'
        AND Course = '$Course'
        AND Semester = '$Semester'
        AND Section = '$Section'
        AND Exam_Type = '$Exam_Type'

    GROUP BY 
        Student_ID,
        Roll_No,
        Student_Name,
        Section,
        Subject_Name,
        Subject_Code,
        Course_Instructor_Name,
        Sub_Min_Pass_Mark

    ORDER BY Roll_No
    ";
        // echo "<pre>";print_r($Sql);exit;


        $Query = $this->db->query($Sql);

        return ($Query->num_rows() > 0) ? $Query->result() : [];
    }
}
