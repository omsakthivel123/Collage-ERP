<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class  Fees_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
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

    public function Batch_Detail($CompanyCode, $LocationCode, $Course_Type)
    {

        $Sql = "SELECT Batch FROM Batch_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Course_Type = '$Course_Type' AND Status = 'Active'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Semester_Details($CompanyCode, $LocationCode, $Course_Type)
    {

        $Sql = "SELECT Semester FROM Semester_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Course_Type = '$Course_Type'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Fees_Type_Details($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Fees_Type,Fees_ID FROM Fees_Type_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Get_Course_Details($CompanyCode, $LocationCode)
    {
        $Course_Type = $this->input->post('Course_Type');
        $Semester    = $this->input->post('Semester');
        $Batch       = $this->input->post('Batch');
        $Fees_ID     = $this->input->post('Fees_Type');

        $Sql = "SELECT 
                CM.Department,
                CM.Course,
                CM.Course_Code,
                FM.Fees_ID,
                FM.Fees_Type,
                FM.Fees,
                FM.CreatedBy,
                FM.CreatedTime,
                FM.UpdatedBy,
                FM.UpdatedTime
            FROM Course_Mst CM
            LEFT JOIN Fees_Mst FM
                ON CM.Ccode = FM.Ccode
                AND CM.Lcode = FM.Lcode
                AND CM.Department = FM.Department
                AND CM.Course_Type = FM.Course_Type
                AND FM.Batch = '$Batch'
                AND FM.Semester = '$Semester'
                AND FM.Fees_ID = '$Fees_ID'
            WHERE CM.Ccode = '$CompanyCode'
                AND CM.Lcode = '$LocationCode'
                AND CM.Course_Type = '$Course_Type'
                AND CM.IsActive = 'Yes'";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            $Courses = $Query->result();

            $Sql_Fees_Type = "SELECT Fees_Type FROM Fees_Type_Mst 
                          WHERE Ccode = '$CompanyCode' 
                          AND Lcode = '$LocationCode' 
                          AND Fees_ID = '$Fees_ID'";
            $Query_Fees_Type = $this->db->query($Sql_Fees_Type);
            $Fees_Type_Data = $Query_Fees_Type->row();
            $Fees_Type = $Fees_Type_Data ? $Fees_Type_Data->Fees_Type : '';

            foreach ($Courses as $Course) {

                if (empty($Course->Fees_ID)) {

                    $CheckSql = "SELECT 1 FROM Fees_Mst 
                             WHERE Ccode = '$CompanyCode'
                               AND Lcode = '$LocationCode'
                               AND Course_Type = '$Course_Type'
                               AND Batch = '$Batch'
                               AND Semester = '$Semester'
                               AND Department = '{$Course->Department}'
                               AND Course_Code = '{$Course->Course_Code}'
                               AND Fees_ID = '$Fees_ID'";
                    $CheckQuery = $this->db->query($CheckSql);

                    if ($CheckQuery->num_rows() == 0) {

                        $Insert_Data = [
                            'Ccode'       => $CompanyCode,
                            'Lcode'       => $LocationCode,
                            'Course_Type' => $Course_Type,
                            'Batch'       => $Batch,
                            'Semester'    => $Semester,
                            'Department'  => $Course->Department,
                            'Course_Code' => $Course->Course_Code,
                            'Course'      => $Course->Course,
                            'Fees_ID'     => $Fees_ID,
                            'Fees_Type'   => $Fees_Type,
                            'Fees'        => '0',
                            'CreatedBy'   => $this->session->userdata('sess_array')['Name'],
                            'CreatedTime' => date('Y-m-d H:i:s')
                        ];

                        $this->db->insert('Fees_Mst', $Insert_Data);
                    }
                }
            }

            $Sql_Fees_Data = "SELECT 
                            Department,
                            Course_Code,
                            Course,
                            Fees,
                            Fees_ID,
                            Fees_Type,
                            CreatedBy,
                            CreatedTime,
                            UpdatedBy,
                            UpdatedTime
                          FROM Fees_Mst
                          WHERE Ccode = '$CompanyCode'
                            AND Lcode = '$LocationCode'
                            AND Course_Type = '$Course_Type'
                            AND Batch = '$Batch'
                            AND Semester = '$Semester'
                            AND Fees_ID = '$Fees_ID'";

            $Query_Fees_Data = $this->db->query($Sql_Fees_Data);

            if ($Query_Fees_Data->num_rows() > 0) {
                return $Query_Fees_Data->result();
            } else {
                return 0;
            }
        }

        return 0;
    }

    public function Update_Fees_Amount($CompanyCode, $LocationCode, $Login_User_Name)
    {
        $Course_Type  = $this->input->post('Course_Type');
        $Semester     = $this->input->post('Semester');
        $Batch        = $this->input->post('Batch');
        $Fees_ID      = $this->input->post('Fees_ID');
        $Department   = $this->input->post('Department');
        $Course_Code  = $this->input->post('Course_Code');
        $Fees_Amount  = $this->input->post('Fees');

        $Current_Time = date('Y-m-d H:i:s');

        $sql = "UPDATE Fees_Mst
            SET Fees = '$Fees_Amount',
                UpdatedBy = '$Login_User_Name',
                UpdatedTime = ' $Current_Time'
            WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
              AND Fees_ID = '$Fees_ID'
              AND Course_Type = '$Course_Type'
              AND Semester = '$Semester'
              AND Batch = '$Batch'
              AND Department = '$Department'
              AND Course_Code = '$Course_Code'";

        $this->db->query($sql);
    }

    // public function Update_Fees_Student($CompanyCode, $LocationCode, $Login_User_Name)
    // {
    //     $Department   = $this->input->post('Department');
    //     $Course_Type  = $this->input->post('Course_Type');
    //     $Semester     = $this->input->post('Semester');
    //     $Batch        = $this->input->post('Batch');
    //     $Fees_ID      = $this->input->post('Fees_Type');
    //     $Course_Code  = $this->input->post('Course_Code');
    //     $Fees_Amount  = $this->input->post('Fees');

    //     $Insert_Status = false;
    //     $Duplicate_Found = false;

    //     $Sql_Student = "SELECT FirstName,Student_ID,Roll_No,Admission_No,University_Reg_No,Section,DOB 
    // FROM Student_Mst 
    // WHERE Ccode = '$CompanyCode' 
    // AND Lcode = '$LocationCode'
    // AND Department = '$Department' 
    // AND Course_Type = '$Course_Type' 
    // AND Course_Code = '$Course_Code' 
    // AND Batch = '$Batch' 
    // AND Semester = '$Semester'
    // AND Admission_Status = 'Confirm' 
    // AND IsActive = 'Yes'";

    //     $Query_Student = $this->db->query($Sql_Student);

    //     if ($Query_Student->num_rows() > 0) {

    //         $Student_Data = $Query_Student->result();

    //         foreach ($Student_Data as $Student_Datas) {

    //             $Student_Name      = $Student_Datas->FirstName;
    //             $Student_ID        = $Student_Datas->Student_ID;
    //             $Roll_No           = $Student_Datas->Roll_No;
    //             $Admission_No      = $Student_Datas->Admission_No;
    //             $University_Reg_No = $Student_Datas->University_Reg_No;
    //             $Section           = $Student_Datas->Section;
    //             $DOB           = $Student_Datas->DOB;

    //             $Sql_Course = "SELECT Course FROM Course_Mst 
    //         WHERE Ccode = '$CompanyCode' 
    //         AND Lcode = '$LocationCode' 
    //         AND Department = '$Department' 
    //         AND Course_Type = '$Course_Type' 
    //         AND Course_Code = '$Course_Code' 
    //         AND IsActive = 'Yes'";

    //             $Course = $this->db->query($Sql_Course)->row()->Course;

    //             $Sql_Fees_Details = "SELECT Fees_Type FROM Fees_Type_Mst 
    //         WHERE Ccode = '$CompanyCode' 
    //         AND Lcode = '$LocationCode' 
    //         AND Fees_ID = '$Fees_ID'";

    //             $Fees_Type = $this->db->query($Sql_Fees_Details)->row()->Fees_Type;

    //             $Sql_Check = "SELECT ID FROM Student_Fees_Mst 
    //         WHERE Ccode = '$CompanyCode'
    //         AND Lcode = '$LocationCode'
    //         AND Student_ID = '$Student_ID'
    //         AND Fees_ID = '$Fees_ID'
    //         AND Semester = '$Semester'";

    //             $Check_Query = $this->db->query($Sql_Check);

    //             if ($Check_Query->num_rows() == 0) {

    //                 $Insert_Data = array(
    //                     'Ccode'             => $CompanyCode,
    //                     'Lcode'             => $LocationCode,
    //                     'Course_Type'       => $Course_Type,
    //                     'Course_Code'       => $Course_Code,
    //                     'Course'            => $Course,
    //                     'Semester'          => $Semester,
    //                     'Department'        => $Department,
    //                     'Batch'             => $Batch,
    //                     'Section'           => $Section,
    //                     'Admission_No'      => $Admission_No,
    //                     'Roll_No'           => $Roll_No,
    //                     'University_Reg_No' => $University_Reg_No,
    //                     'Student_ID'        => $Student_ID,
    //                     'Student_Name'      => $Student_Name,
    //                     'Fees_ID'           => $Fees_ID,
    //                     'Fees_Type'         => $Fees_Type,
    //                     'Fees'              => $Fees_Amount,
    //                     'Amount'            => $Fees_Amount,
    //                     'Paid_Amount'       => 0,
    //                     'Pending_Amount'    => $Fees_Amount,
    //                     'Payment_Status'    => 'Pending',
    //                     'CreatedBy'         => $Login_User_Name,
    //                     'CreatedTime'       => date('Y-m-d H:i:s')
    //                 );

    //                 if ($this->db->insert('Student_Fees_Mst', $Insert_Data)) {
    //                     $Insert_Status = true;
    //                 }
    //             } else {
    //                 $Duplicate_Found = true;
    //             }
    //         }

    //         if ($Insert_Status == true) {
    //             return 'success';
    //         }

    //         if ($Duplicate_Found == true) {
    //             return 'duplicate';
    //         }
    //     }

    //     return 'error';
    // }




public function Update_Fees_Student($CompanyCode, $LocationCode, $Login_User_Name)
{
    $Department   = $this->input->post('Department');
    $Course_Type  = $this->input->post('Course_Type');
    $Semester     = $this->input->post('Semester');
    $Batch        = $this->input->post('Batch');
    $Fees_ID      = $this->input->post('Fees_Type');
    $Course_Code  = $this->input->post('Course_Code');
    $Fees_Amount  = $this->input->post('Fees');

    $Insert_Status = false;
    $Duplicate_Found = false;

    $Sql_Student = "SELECT FirstName,Student_ID,Roll_No,Admission_No,University_Reg_No,Section,DOB,Mode
    FROM Student_Mst 
    WHERE Ccode = '$CompanyCode' 
    AND Lcode = '$LocationCode'
    AND Department = '$Department' 
    AND Course_Type = '$Course_Type' 
    AND Course_Code = '$Course_Code' 
    AND Batch = '$Batch' 
    AND Admission_Status = 'Confirm' 
    AND IsActive = 'Yes'";

    $Query_Student = $this->db->query($Sql_Student);

    if ($Query_Student->num_rows() > 0) {

        $Student_Data = $Query_Student->result();

        foreach ($Student_Data as $Student_Datas) {

            $Student_Name      = $Student_Datas->FirstName;
            $Student_ID        = $Student_Datas->Student_ID;
            $Roll_No           = $Student_Datas->Roll_No;
            $Admission_No      = $Student_Datas->Admission_No;
            $University_Reg_No = $Student_Datas->University_Reg_No;
            $Section           = $Student_Datas->Section;
            $DOB               = $Student_Datas->DOB;
            $Mode              = $Student_Datas->Mode;   // ⭐ Mode added

            $Sql_Course = "SELECT Course FROM Course_Mst 
            WHERE Ccode = '$CompanyCode' 
            AND Lcode = '$LocationCode' 
            AND Department = '$Department' 
            AND Course_Type = '$Course_Type' 
            AND Course_Code = '$Course_Code' 
            AND IsActive = 'Yes'";

            $Course = $this->db->query($Sql_Course)->row()->Course;

            $Sql_Fees_Details = "SELECT Fees_Type FROM Fees_Type_Mst 
            WHERE Ccode = '$CompanyCode' 
            AND Lcode = '$LocationCode' 
            AND Fees_ID = '$Fees_ID'";

            $Fees_Type = $this->db->query($Sql_Fees_Details)->row()->Fees_Type;

            /* ===== AVCE MODE CONDITION ADDED ===== */

            if ($LocationCode == 'AVCE') {

                if ($Mode == 'Regular' && $Fees_Type != 'Tuition Fee Regular') {
                    continue;
                }

                if ($Mode == 'Irregular' && $Fees_Type != 'Tuition Fee Irregular') {
                    continue;
                }
            }

            /* ===================================== */

            $Sql_Check = "SELECT ID FROM Student_Fees_Mst 
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Student_ID = '$Student_ID'
            AND Fees_ID = '$Fees_ID'
            AND Semester = '$Semester'";

            $Check_Query = $this->db->query($Sql_Check);

            if ($Check_Query->num_rows() == 0) {

                $Insert_Data = array(
                    'Ccode'             => $CompanyCode,
                    'Lcode'             => $LocationCode,
                    'Course_Type'       => $Course_Type,
                    'Course_Code'       => $Course_Code,
                    'Course'            => $Course,
                    'Semester'          => $Semester,
                    'Department'        => $Department,
                    'Batch'             => $Batch,
                    'Section'           => $Section,
                    'Admission_No'      => $Admission_No,
                    'Roll_No'           => $Roll_No,
                    'University_Reg_No' => $University_Reg_No,
                    'Student_ID'        => $Student_ID,
                    'Student_Name'      => $Student_Name,
                    'Fees_ID'           => $Fees_ID,
                    'Fees_Type'         => $Fees_Type,
                    'Fees'              => $Fees_Amount,
                    'Amount'            => $Fees_Amount,
                    'Paid_Amount'       => 0,
                    'Pending_Amount'    => $Fees_Amount,
                    'Payment_Status'    => 'Pending',
                    'CreatedBy'         => $Login_User_Name,
                    'CreatedTime'       => date('Y-m-d H:i:s')
                );

                // ECHO "<pre>";print_r($Insert_Data);exit;

                if ($this->db->insert('Student_Fees_Mst', $Insert_Data)) {
                    $Insert_Status = true;
                }
            } else {
                $Duplicate_Found = true;
            }
        }

        if ($Insert_Status == true) {
            return 'success';
        }

        if ($Duplicate_Found == true) {
            return 'duplicate';
        }
    }

    return 'error';
}


    // public function Student_Fees_Details($CompanyCode, $LocationCode, $Login_User_Name)
    // {
    //     $Department   = $this->input->post('Department');
    //     $Course_Type  = $this->input->post('Course_Type');
    //     $Batch        = $this->input->post('Batch');
    //     $Course_Code  = $this->input->post('Course');
    //     $Section      = $this->input->post('Section');

    //     $Sql_Check = "SELECT 
    //         Student_ID,
    //         Student_Name,
    //         Course_Code,
    //         Department,
    //         Course,
    //         SUM(CAST(Fees AS DECIMAL(18,2)))           AS Total_Fees,
    //         SUM(CAST(Paid_Amount AS DECIMAL(18,2)))    AS Total_Paid_Fees,
    //         SUM(CAST(Pending_Amount AS DECIMAL(18,2))) AS Total_Pending_Fees
    //     FROM Student_Fees_Mst 
    //     WHERE Ccode = '$CompanyCode'
    //     AND Lcode = '$LocationCode'
    //     AND Department = '$Department' 
    //     AND Course_Type = '$Course_Type'
    //     AND Course_Code = '$Course_Code'
    //     AND Batch = '$Batch'
    //     AND Section = '$Section'
    //     GROUP BY 
    //         Student_ID,
    //         Student_Name,
    //         Course_Code,
    //         Department,
    //         Course";

    //     $Check_Query = $this->db->query($Sql_Check);

    //     return $Check_Query->result();   // student-wise totals
    // }

   //     public function Student_Fees_Details($CompanyCode, $LocationCode, $Login_User_Name)
    //     {
    //         $Department   = $this->input->post('Department');
    //         $Course_Type  = $this->input->post('Course_Type');
    //         $Batch        = $this->input->post('Batch');
    //         $Course_Code  = $this->input->post('Course');
    //         $Section      = $this->input->post('Section');

    //         $Sql_Check = "SELECT 
    //     sf.Student_ID,
    //     sf.Student_Name,
    //     sf.Course_Code,
    //     sf.Department,
    //     sf.Course,
    //    sf.Roll_No,
    //     SUM(TRY_CAST(sf.Fees AS DECIMAL(18,2)))               AS Total_Fees,
    //     SUM(TRY_CAST(ISNULL(sf.Concession_Amount,0) AS DECIMAL(18,2))) AS Total_Concession,
    //     SUM(TRY_CAST(sf.Paid_Amount AS DECIMAL(18,2)))        AS Total_Paid_Fees,
    //     SUM(TRY_CAST(sf.Pending_Amount AS DECIMAL(18,2)))     AS Total_Pending_Fees

    // FROM Student_Fees_Mst sf

    // INNER JOIN Student_Mst sm
    //     ON sf.Student_ID = sm.Student_ID
    //     AND sf.Ccode = sm.Ccode
    //     AND sf.Lcode = sm.Lcode

    // WHERE sf.Ccode = '$CompanyCode'
    //   AND sf.Lcode = '$LocationCode'
    //   AND sf.Department = '$Department'
    //   AND sf.Course_Type = '$Course_Type'
    //   AND sf.Course_Code = '$Course_Code'
    //   AND sf.Batch = '$Batch'
    //   AND sf.Section = '$Section'
    //   AND sm.Admission_Status = 'Confirm'

    // GROUP BY 
    //     sf.Student_ID,
    //     sf.Student_Name,
    //     sf.Course_Code,
    //     sf.Department,
    //    sf.Roll_No,
    //     sf.Course";



    //         //  echo "<pre>";print_r($Sql_Check );exit;


    //         $Check_Query = $this->db->query($Sql_Check);

    //         return $Check_Query->result();   // student-wise totals
    //     }



    public function Student_Fees_Details($CompanyCode, $LocationCode, $Login_User_Name)
    {
        $Department   = $this->input->post('Department');
        $Course_Type  = $this->input->post('Course_Type');
        $Batch        = $this->input->post('Batch');
        $Course_Code  = $this->input->post('Course');
        $Section      = $this->input->post('Section');

        $this->db->select("
        sf.Student_ID,
        sf.Student_Name,
        sf.Roll_No,
        sf.Department,
        sf.Course_Type,
        sf.Batch,
        sf.Course_Code,
        sf.Section,
        sf.Course,

        SUM(ISNULL(TRY_CAST(sf.Fees AS DECIMAL(18,2)),0)) AS Total_Fees,
        SUM(ISNULL(TRY_CAST(sf.Concession_Amount AS DECIMAL(18,2)),0)) AS Total_Concession,
        SUM(ISNULL(TRY_CAST(sf.Paid_Amount AS DECIMAL(18,2)),0)) AS Total_Paid_Fees,
        SUM(ISNULL(TRY_CAST(sf.Pending_Amount AS DECIMAL(18,2)),0)) AS Total_Pending_Fees
    ");

        $this->db->from('Student_Fees_Mst sf');

        $this->db->join(
            'Student_Mst sm',
            'sf.Student_ID = sm.Student_ID AND sf.Ccode = sm.Ccode AND sf.Lcode = sm.Lcode',
            'inner'
        );

        $this->db->where('sf.Ccode', $CompanyCode);
        $this->db->where('sf.Lcode', $LocationCode);
        $this->db->where('sf.Department', $Department);
        $this->db->where('sf.Course_Type', $Course_Type);
        $this->db->where('sf.Course_Code', $Course_Code);
        $this->db->where('sf.Batch', $Batch);
        $this->db->where('sf.Section', $Section);
        $this->db->where('sm.Admission_Status', 'Confirm');

        $this->db->group_by([
            'sf.Student_ID',
            'sf.Student_Name',
            'sf.Roll_No',
            'sf.Department',
            'sf.Course_Type',
            'sf.Batch',
            'sf.Course_Code',
            'sf.Section',
            'sf.Course'
        ]);

        $this->db->order_by('sf.Roll_No', 'ASC');

        return $this->db->get()->result();
    }


    public function Student_Fees($CompanyCode, $LocationCode)
    {
        $Student_ID  = $this->input->post('Student_ID');
        $Department  = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch       = $this->input->post('Batch');
        $Course_Code = $this->input->post('Course');
        $Section     = $this->input->post('Section');

        $Sql = "SELECT Semester, Fees_Type, Fees_ID, Fees, Amount, Pending_Amount, Paid_Amount
            FROM Student_Fees_Mst
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Department = '$Department'
            AND Course_Type = '$Course_Type'
            AND Batch = '$Batch'
            AND Course_Code = '$Course_Code'
            AND Section = '$Section'
            AND Student_ID = '$Student_ID'
            AND Payment_Status = 'Pending'";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            $Sql1 = "SELECT Fees AS Concession_Fees,
                        Amount AS Concession_Amount,
                        Semester
                 FROM Concession_Fees_Mst
                 WHERE Ccode = '$CompanyCode'
                 AND Lcode = '$LocationCode'
                 AND Department = '$Department'
                 AND Course_Type = '$Course_Type'
                 AND Batch = '$Batch'
                 AND Course_Code = '$Course_Code'
                 AND Section = '$Section'
                 AND Student_ID = '$Student_ID'
                 AND Fees_Type = 'Concession Fee'
                 AND Semester IN (
                        SELECT DISTINCT Semester
                        FROM Student_Fees_Mst
                        WHERE Ccode = '$CompanyCode'
                        AND Lcode = '$LocationCode'
                        AND Department = '$Department'
                        AND Course_Type = '$Course_Type'
                        AND Batch = '$Batch'
                        AND Course_Code = '$Course_Code'
                        AND Section = '$Section'
                        AND Student_ID = '$Student_ID'
                        AND Payment_Status = 'Pending'
                 )";

            $Query1 = $this->db->query($Sql1);

            return [
                'fees'        => $Query->result(),
                'concession'  => $Query1->result()
            ];
        } else {
            return 0;
        }
    }



    public function Student_Data($CompanyCode, $LocationCode)
    {

        $Student_ID = $this->input->post('Student_ID');
        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course_Code = $this->input->post('Course');
        $Section = $this->input->post('Section');

        $Sql_Student = "SELECT *
                    FROM Student_Mst 
                    WHERE Ccode = '$CompanyCode' 
                    AND Lcode = '$LocationCode'
                    AND Department = '$Department' 
                    AND Course_Type = '$Course_Type' 
                    AND Course_Code = '$Course_Code' 
                    AND Batch = '$Batch' 
                    AND Section = '$Section' 
                    AND Student_ID = '$Student_ID'
                    AND Admission_Status = 'Confirm' 
                    AND IsActive = 'Yes'";
        $Query = $this->db->query($Sql_Student);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Student_Fees_Pending_Semester($CompanyCode, $LocationCode)
    {


        $Student_ID = $this->input->post('Student_ID');
        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course_Code = $this->input->post('Course');
        $Section = $this->input->post('Section');

        $Sql = "SELECT DISTINCT Semester FROM Student_Fees_Mst WHERE Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode' AND Department = '$Department'
        AND Course_Type = '$Course_Type' AND Batch = '$Batch' AND Course_Code = '$Course_Code' AND Section = '$Section'
        AND Student_ID = '$Student_ID' AND Payment_Status = 'Pending'";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Student_Fees_Pending_Fees_Type($CompanyCode, $LocationCode)
    {

        $Student_ID = $this->input->post('Student_ID');
        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course_Code = $this->input->post('Course');
        $Section = $this->input->post('Section');
        $Fees_Pending_Semester = $this->input->post('Fees_Pending_Semester');

        $Sql = "SELECT Fees_ID,Fees_Type FROM Student_Fees_Mst WHERE Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode' AND Department = '$Department'
        AND Course_Type = '$Course_Type' AND Batch = '$Batch' AND Course_Code = '$Course_Code' AND Section = '$Section'
        AND Student_ID = '$Student_ID' AND Semester = '$Fees_Pending_Semester' AND Payment_Status = 'Pending'";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Student_Fees_Amount($CompanyCode, $LocationCode)
    {


        $Student_ID = $this->input->post('Student_ID');
        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course_Code = $this->input->post('Course');
        $Section = $this->input->post('Section');
        $Fees_Pending_Semester = $this->input->post('Fees_Pending_Semester');
        $Pending_Fees_Type = $this->input->post('Pending_Fees_Type');

        $Sql = "SELECT Fees,Amount,Paid_Amount,Pending_Amount FROM Student_Fees_Mst WHERE Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode' AND Department = '$Department'
        AND Course_Type = '$Course_Type' AND Batch = '$Batch' AND Course_Code = '$Course_Code' AND Section = '$Section'
        AND Student_ID = '$Student_ID' AND Semester = '$Fees_Pending_Semester' AND Fees_Type = '$Pending_Fees_Type' AND Payment_Status = 'Pending'";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Concession_Student_Fees_Amount($CompanyCode, $LocationCode)
    {


        $Student_ID = $this->input->post('Student_ID');
        $Department = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch = $this->input->post('Batch');
        $Course_Code = $this->input->post('Course');
        $Section = $this->input->post('Section');
        $Fees_Pending_Semester = $this->input->post('Fees_Pending_Semester');

        $Sql = "SELECT Fees AS Concession_Fees, Amount AS Concession_Amount FROM Concession_Fees_Mst WHERE Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode' AND Department = '$Department'
        AND Course_Type = '$Course_Type' AND Batch = '$Batch' AND Course_Code = '$Course_Code' AND Section = '$Section'
        AND Student_ID = '$Student_ID' AND Semester = '$Fees_Pending_Semester' AND Fees_Type = 'Concession Fee'";

        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }





    //  public function Submit_Payment($CompanyCode, $LocationCode, $Login_User_Name)
    //     {
    //         if ($this->input->post()) {

    //             $Student_ID            = $this->input->post('Student_ID');
    //             $Department            = $this->input->post('Department');
    //             $Course_Code           = $this->input->post('Course');
    //             $Batch                 = $this->input->post('Batch');
    //             $Course_Type           = $this->input->post('Course_Type');
    //             $Studing_Semester      = $this->input->post('Studing_Semester');
    //             $Fees_Pending_Semester = $this->input->post('Fees_Pending_Semester');
    //             $Pending_Fees_Type     = $this->input->post('Pending_Fees_Type');
    //             $Pay_Amount            = $this->input->post('Pay_Amount');
    //             $Payment_Mode          = $this->input->post('Payment_Mode');
    //             $Remarks               = $this->input->post('Remarks');
    //             $Cash_Collecter        = $this->input->post('Cash_Collecter');
    //             $Concession_Amount     = $this->input->post('Concession_Amount');

    //             $Bank_Name           = $this->input->post('Bank_Name');
    //             $Transaction_Date    = $this->input->post('Transaction_Date');
    //             $Transaction_ID      = trim($this->input->post('Transaction_ID'));
    //         }



    //         $Sql_Student = "SELECT *
    //         FROM Student_Mst
    //         WHERE Ccode = '$CompanyCode'
    //           AND Lcode = '$LocationCode'
    //           AND Student_ID = '$Student_ID'
    //           AND Admission_Status = 'Confirm' OR Admission_Status = 'Pending'
    //           AND IsActive = 'Yes'";

    //         $Student_Data = $this->db->query($Sql_Student)->row();

    //         if (!$Student_Data) {
    //             return false;
    //         }

    //         $Roll_No           = $Student_Data->Roll_No;
    //         $Course          = $Student_Data->Course;
    //         $Semester          = $Student_Data->Semester;
    //         $Admission_No      = $Student_Data->Admission_No;
    //         $University_Reg_No = $Student_Data->University_Reg_No;
    //         $Section           = $Student_Data->Section;
    //         $Student_Name      = $Student_Data->FirstName;
    //         $Student_Mobile    = $Student_Data->Student_Mobile;
    //         $Student_Email     = $Student_Data->Student_Email;
    //         $DOB     = $Student_Data->DOB;

    //         $Sql_Fees_Student = "SELECT *
    //         FROM Student_Fees_Mst
    //         WHERE Ccode = '$CompanyCode'
    //           AND Lcode = '$LocationCode'
    //           AND Department = '$Department'
    //           AND Course_Type = '$Course_Type'
    //           AND Course_Code = '$Course_Code'
    //           AND Batch = '$Batch'
    //           AND Semester = '$Fees_Pending_Semester'
    //           AND Fees_Type = '$Pending_Fees_Type'
    //           AND Student_ID = '$Student_ID'";

    //         $Student_Fees_Data = $this->db->query($Sql_Fees_Student)->row();

    //         if (!$Student_Fees_Data) {
    //             return false;
    //         }

    //         $Fees_ID       = $Student_Fees_Data->Fees_ID;
    //         $Total_Amount  = (float) $Student_Fees_Data->Fees;
    //         $Total_Paid    = (float) $Student_Fees_Data->Paid_Amount;
    //         $Total_Pending = (float) $Student_Fees_Data->Pending_Amount;


    //         // echo "<pre>";print_r($Fees_ID);echo "<pre>";print_r($Total_Amount);echo "<pre>";print_r($Total_Paid);exit;


    //         $New_Paid    = $Total_Paid + (float) $Pay_Amount;
    //         $New_Pending = $Total_Amount - $New_Paid - (float) $Concession_Amount;

    //         if ($New_Pending <= 0) {
    //             $Payment_Status = 'Paid';
    //             $New_Pending    = 0;
    //         } elseif ($New_Paid > 0) {
    //             $Payment_Status = 'Pending';
    //         } else {
    //             $Payment_Status = 'Pending';
    //         }

    //         $Payment_ID = 'PAY_' . date('YmdHis') . rand(100, 999);


    //         /* ---------- IDS ---------- */
    //         $Payment_ID = 'PAY_' . date('YmdHis') . rand(100, 999);

    //         if ($Payment_Mode === 'Cash') {
    //             $Final_Transaction_ID = $Payment_ID;
    //             $Final_Bank_Name = null;
    //         } else {
    //             $Final_Transaction_ID = $Transaction_ID;
    //             $Final_Bank_Name = $Bank_Name;
    //         }

    //         $Final_Payment_Date = $Transaction_Date ?: date('Y-m-d');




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
    //             'Roll_No'           => $Roll_No,
    //             'DOB'               => $DOB,
    //             'University_Reg_No' => $University_Reg_No,
    //             'Student_ID'        => $Student_ID,
    //             'Student_Name'      => $Student_Name,
    //             'Student_Mobile'    => $Student_Mobile,
    //             'Student_Email'     => $Student_Email,
    //             'Pending_Semester'  => $Fees_Pending_Semester,
    //             'Fees_ID'           => $Fees_ID,
    //             'Fees_Type'         => $Pending_Fees_Type,
    //             'Fees'              => $Total_Amount,
    //             'Paid_Amount'       => $Pay_Amount,
    //             'Pending_Amount'    => $New_Pending,
    //             'Concession_Amount' => $Concession_Amount,
    //             'Payment_Status'    => 'Paid',
    //             'Payment_Mode'      => $Payment_Mode,
    //             'Payment_Type'      => 'Offline',
    //             'Payment_Attempt'   => '1',
    //             'Attempt_Status'    => 'Success',

    //             'Bank_Name' => $Final_Bank_Name,
    //             'Transaction_No' => $Final_Transaction_ID,
    //             'Payment_Date' => $Final_Payment_Date,


    //             'Receipt_No'        => 'RCPT_' . date('YmdHis'),
    //            'Entry_Date'      => date('Y-m-d'),
    //             'Is_Active'         => '1',
    //             'Is_Cancelled'      => '0',
    //             'CreatedBy'         => $Login_User_Name,
    //             'CreatedTime'       => date('Y-m-d H:i:s'),
    //             'Remarks'           => $Remarks
    //         ];

    //         // echo"<pre>";print_r($Insert_Data);exit;

    //         $this->db->insert('Payment_History_Mst', $Insert_Data);

    //         if ($this->db->affected_rows() > 0) {

    //             $Current_Time = date('Y-m-d H:i:s');

    //             if ($Pending_Fees_Type == 'Tuition Fee') {

    //                 $Fees_Update = "UPDATE Student_Fees_Mst
    //             SET Pending_Amount = '$New_Pending',
    //                 Paid_Amount = '$New_Paid',
    //                 Payment_Status = '$Payment_Status',
    //                 UpdatedBy = '$Login_User_Name',
    //                 UpdatedTime = '$Current_Time'
    //             WHERE Ccode = '$CompanyCode'
    //               AND Lcode = '$LocationCode'
    //               AND Department = '$Department'
    //               AND Course_Type = '$Course_Type'
    //               AND Batch = '$Batch'
    //               AND Course_Code = '$Course_Code'
    //               AND Semester = '$Fees_Pending_Semester'
    //               AND Fees_Type = '$Pending_Fees_Type'
    //               AND Student_ID = '$Student_ID'";

    //                 $this->db->query($Fees_Update);

    //                 if ($this->db->affected_rows() > 0) {

    //                     if ($Concession_Amount > 0) {

    //                         $Fees_Concession_Update = "UPDATE Concession_Fees_Mst
    //                     SET Pending_Amount = '0.00',
    //                         Paid_Amount = '$Concession_Amount',
    //                         Payment_Status = 'Used',
    //                         UpdatedBy = '$Login_User_Name',
    //                         UpdatedTime = '$Current_Time'
    //                     WHERE Ccode = '$CompanyCode'
    //                       AND Lcode = '$LocationCode'
    //                       AND Department = '$Department'
    //                       AND Course_Type = '$Course_Type'
    //                       AND Batch = '$Batch'
    //                       AND Course_Code = '$Course_Code'
    //                       AND Semester = '$Fees_Pending_Semester'
    //                       AND Fees_Type = 'Concession Fee'
    //                       AND Student_ID = '$Student_ID'";

    //                         $this->db->query($Fees_Concession_Update);
    //                     }
    //                 }
    //             } else {

    //                 $Fees_Update = "UPDATE Student_Fees_Mst
    //             SET Pending_Amount = '$New_Pending',
    //                 Paid_Amount = '$New_Paid',
    //                 Payment_Status = '$Payment_Status',
    //                 UpdatedBy = '$Login_User_Name',
    //                 UpdatedTime = '$Current_Time'
    //             WHERE Ccode = '$CompanyCode'
    //               AND Lcode = '$LocationCode'
    //               AND Department = '$Department'
    //               AND Course_Type = '$Course_Type'
    //               AND Batch = '$Batch'
    //               AND Course_Code = '$Course_Code'
    //               AND Semester = '$Fees_Pending_Semester'
    //               AND Fees_Type = '$Pending_Fees_Type'
    //               AND Student_ID = '$Student_ID'";

    //                 $this->db->query($Fees_Update);
    //             }
    //         }






    //         return true;
    // }




    public function Submit_Payment($CompanyCode, $LocationCode, $Login_User_Name)
    {
        if ($this->input->post()) {

            $Student_ID            = $this->input->post('Student_ID');
            $Department            = $this->input->post('Department');
            $Course_Code           = $this->input->post('Course');
            $Batch                 = $this->input->post('Batch');
            $Course_Type           = $this->input->post('Course_Type');
            $Studing_Semester      = $this->input->post('Studing_Semester');
            $Fees_Pending_Semester = $this->input->post('Fees_Pending_Semester');
            $Pending_Fees_Type     = $this->input->post('Pending_Fees_Type');
            $Pay_Amount            = $this->input->post('Pay_Amount');
            $Payment_Mode          = $this->input->post('Payment_Mode');
            $Remarks               = $this->input->post('Remarks');
            $Cash_Collecter        = $this->input->post('Cash_Collecter');
            $Concession_Amount     = $this->input->post('Concession_Amount');

            $Bank_Name           = $this->input->post('Bank_Name');
            $Transaction_Date    = $this->input->post('Transaction_Date');
            $Transaction_ID      = trim($this->input->post('Transaction_ID'));
        }



        $Sql_Student = "SELECT *
        FROM Student_Mst
        WHERE Ccode = '$CompanyCode'
          AND Lcode = '$LocationCode'
          AND Student_ID = '$Student_ID'
AND (Admission_Status = 'Confirm' OR Admission_Status = 'Pending')
          AND IsActive = 'Yes'";

        $Student_Data = $this->db->query($Sql_Student)->row();

        if (!$Student_Data) {
            return false;
        }

        $Roll_No           = $Student_Data->Roll_No;
        $Course          = $Student_Data->Course;
        $Semester          = $Student_Data->Semester;
        $Admission_No      = $Student_Data->Admission_No;
        $University_Reg_No = $Student_Data->University_Reg_No;
        $Section           = $Student_Data->Section;
        $Student_Name      = $Student_Data->FirstName;
        $Student_Mobile    = $Student_Data->Student_Mobile;
        $Student_Email     = $Student_Data->Student_Email;
        $DOB     = $Student_Data->DOB;

        $Sql_Fees_Student = "SELECT *
        FROM Student_Fees_Mst
        WHERE Ccode = '$CompanyCode'
          AND Lcode = '$LocationCode'
          AND Department = '$Department'
          AND Course_Type = '$Course_Type'
          AND Course_Code = '$Course_Code'
          AND Batch = '$Batch'
          AND Semester = '$Fees_Pending_Semester'
          AND Fees_Type = '$Pending_Fees_Type'
          AND Student_ID = '$Student_ID'";

        $Student_Fees_Data = $this->db->query($Sql_Fees_Student)->row();

        if (!$Student_Fees_Data) {
            return false;
        }

        $Fees_ID       = $Student_Fees_Data->Fees_ID;
        $Total_Amount  = (float) $Student_Fees_Data->Fees;
        $Total_Paid    = (float) $Student_Fees_Data->Paid_Amount;
        $Total_Pending = (float) $Student_Fees_Data->Pending_Amount;


        // echo "<pre>";print_r($Fees_ID);echo "<pre>";print_r($Total_Amount);echo "<pre>";print_r($Total_Paid);exit;


        $New_Paid    = $Total_Paid + (float) $Pay_Amount;

        $Allowed_Max = $Total_Amount - (float)$Concession_Amount;

        /* STOP if already fully paid */
        if ($Total_Paid >= $Allowed_Max) {
            return false;
        }

        /* STOP if payment exceeds total fees */
        if ($New_Paid > $Allowed_Max) {
            return false;
        }
        $New_Pending = $Total_Amount - $New_Paid - (float) $Concession_Amount;

        if ($New_Pending <= 0) {
            $Payment_Status = 'Paid';
            $New_Pending    = 0;
        } elseif ($New_Paid > 0) {
            $Payment_Status = 'Pending';
        } else {
            $Payment_Status = 'Pending';
        }

        $Payment_ID = 'PAY_' . date('YmdHis') . rand(100, 999);


        /* ---------- IDS ---------- */
        $Payment_ID = 'PAY_' . date('YmdHis') . rand(100, 999);

        if ($Payment_Mode === 'Cash') {
            $Final_Transaction_ID = $Payment_ID;
            $Final_Bank_Name = null;
        } else {
            $Final_Transaction_ID = $Transaction_ID;
            $Final_Bank_Name = $Bank_Name;
        }

        $Final_Payment_Date = $Transaction_Date ?: date('Y-m-d');




        $Insert_Data = [
            'ID'                => $Payment_ID,
            'Ccode'             => $CompanyCode,
            'Lcode'             => $LocationCode,
            'Academic_Year'     => date('Y'),
            'Course_Type'       => $Course_Type,
            'Course_Code'       => $Course_Code,
            'Course'            => $Course,
            'Semester'          => $Semester,
            'Department'        => $Department,
            'Batch'             => $Batch,
            'Section'           => $Section,
            'Admission_No'      => $Admission_No,
            'Roll_No'           => $Roll_No,
            'DOB'               => $DOB,
            'University_Reg_No' => $University_Reg_No,
            'Student_ID'        => $Student_ID,
            'Student_Name'      => $Student_Name,
            'Student_Mobile'    => $Student_Mobile,
            'Student_Email'     => $Student_Email,
            'Pending_Semester'  => $Fees_Pending_Semester,
            'Fees_ID'           => $Fees_ID,
            'Fees_Type'         => $Pending_Fees_Type,
            'Fees'              => $Total_Amount,
            'Paid_Amount'       => $Pay_Amount,
            'Pending_Amount'    => $New_Pending,
            'Concession_Amount' => $Concession_Amount,
            'Payment_Status'    => 'Paid',
            'Payment_Mode'      => $Payment_Mode,
            'Payment_Type'      => 'Offline',
            'Payment_Attempt'   => '1',
            'Attempt_Status'    => 'Success',

            'Bank_Name'         => $Final_Bank_Name,
            'Transaction_No'    => $Final_Transaction_ID,
            'Payment_Date'      => $Final_Payment_Date,


            'Receipt_No'        => 'RCPT_' . date('YmdHis'),
            'Entry_Date'        => date('Y-m-d'),
            'Is_Active'         => '1',
            'Is_Cancelled'      => '0',
            'CreatedBy'         => $Login_User_Name,
            'CreatedTime'       => date('Y-m-d H:i:s'),
            'Remarks'           => $Remarks
        ];

        // echo"<pre>";print_r($Insert_Data);exit;
        $CheckDuplicate = $this->db->query("
    SELECT ID FROM Payment_History_Mst
    WHERE Student_ID = '$Student_ID'
    AND Fees_ID = '$Fees_ID'
    AND Transaction_No = '$Final_Transaction_ID'
")->row();

        if ($CheckDuplicate) {
            return false;
        }
        $this->db->insert('Payment_History_Mst', $Insert_Data);

        if ($this->db->affected_rows() > 0) {

            $Current_Time = date('Y-m-d H:i:s');

            if ($Pending_Fees_Type == 'Tuition Fee') {

                $Fees_Update = "UPDATE Student_Fees_Mst
            SET Pending_Amount = '$New_Pending',
                Paid_Amount = '$New_Paid',
                Payment_Status = '$Payment_Status',
                UpdatedBy = '$Login_User_Name',
                UpdatedTime = '$Current_Time'
            WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
              AND Department = '$Department'
              AND Course_Type = '$Course_Type'
              AND Batch = '$Batch'
              AND Course_Code = '$Course_Code'
              AND Semester = '$Fees_Pending_Semester'
              AND Fees_Type = '$Pending_Fees_Type'
              AND Student_ID = '$Student_ID'";

                $this->db->query($Fees_Update);

                if ($this->db->affected_rows() > 0) {

                    if ($Concession_Amount > 0) {

                        $Fees_Concession_Update = "UPDATE Concession_Fees_Mst
                    SET Pending_Amount = '0.00',
                        Paid_Amount = '$Concession_Amount',
                        Payment_Status = 'Used',
                        UpdatedBy = '$Login_User_Name',
                        UpdatedTime = '$Current_Time'
                    WHERE Ccode = '$CompanyCode'
                      AND Lcode = '$LocationCode'
                      AND Department = '$Department'
                      AND Course_Type = '$Course_Type'
                      AND Batch = '$Batch'
                      AND Course_Code = '$Course_Code'
                      AND Semester = '$Fees_Pending_Semester'
                      AND Fees_Type = 'Concession Fee'
                      AND Student_ID = '$Student_ID'";

                        $this->db->query($Fees_Concession_Update);
                    }
                }
            } else {

                $Fees_Update = "UPDATE Student_Fees_Mst
            SET Pending_Amount = '$New_Pending',
                Paid_Amount = '$New_Paid',
                Payment_Status = '$Payment_Status',
                UpdatedBy = '$Login_User_Name',
                UpdatedTime = '$Current_Time'
            WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
              AND Department = '$Department'
              AND Course_Type = '$Course_Type'
              AND Batch = '$Batch'
              AND Course_Code = '$Course_Code'
              AND Semester = '$Fees_Pending_Semester'
              AND Fees_Type = '$Pending_Fees_Type'
              AND Student_ID = '$Student_ID'";

                $this->db->query($Fees_Update);
            }
        }






        return true;
    }



    public function Payment_Histroy($CompanyCode, $LocationCode, $Student_ID)
    {


        $Sql = "SELECT * FROM Payment_History_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Student_ID = '$Student_ID'";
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


   //  public function Get_Student_Details($CompanyCode, $LocationCode)
//     {
//         $Department  = $this->input->post('Department');
//         $Course_Type = $this->input->post('Course_Type');
//         $Batch       = $this->input->post('Batch');
//         $Course_Code = $this->input->post('Course');
//         $Section     = $this->input->post('Section');
//         $Semester    = $this->input->post('Semester');

//         $Sql_Student = "SELECT 
//             s.Student_ID,
//             s.FirstName,
//             s.Course,
//             s.Course_Code,
//             s.Semester,
//             s.Department,
//             c.CreatedBy,
//             c.CreatedTime,
//             c.UpdatedBy,
//             c.UpdatedTime,
//             ISNULL(c.Amount, '') AS Amount
//         FROM Student_Mst s
//         LEFT JOIN Concession_Fees_Mst c
//             ON s.Student_ID = c.Student_ID
//             AND s.Semester = c.Semester
//             AND c.Fees_ID = '1017'
//             AND c.Ccode = '$CompanyCode'
//             AND c.Lcode = '$LocationCode'
//         WHERE s.Ccode = '$CompanyCode'
//             AND s.Lcode = '$LocationCode'
//             AND s.Department = '$Department'
//             AND s.Course_Type = '$Course_Type'
//             AND s.Course_Code = '$Course_Code'
//             AND s.Batch = '$Batch'
//             AND s.Section = '$Section'
//             AND s.Semester = '$Semester'
//             AND s.Admission_Status = 'Confirm'
//             AND s.IsActive = 'Yes'
//     ";

//         $Query = $this->db->query($Sql_Student);

//         if ($Query->num_rows() > 0) {
//             return $Query->result();
//         } else {
//             return 0;
//         }
//     }









    public function Get_Student_Details($CompanyCode, $LocationCode)
    {
        $Department  = $this->input->post('Department');
        $Course_Type = $this->input->post('Course_Type');
        $Batch       = $this->input->post('Batch');
        $Course_Code = $this->input->post('Course');
        $Section     = $this->input->post('Section');
        $Semester    = $this->input->post('Semester');

        $Sql_Student = "
SELECT 
    s.Student_ID,
    s.FirstName,
    s.Course,
    s.Course_Code,
    s.Semester,
    s.Department,

    s.IsActive,
    s.Admission_Status,

    ISNULL(c.Amount, '') AS Amount,
    ISNULL(c.Scholarship_Type, '') AS Scholarship_Type,
    ISNULL(c.Referred_By, '') AS Referred_By,

    /* ✅ REQUIRED FOR POPOVER */
    ISNULL(c.CreatedBy, '')   AS CreatedBy,
    ISNULL(c.CreatedTime, '') AS CreatedTime,
    ISNULL(c.UpdatedBy, '')   AS UpdatedBy,
    ISNULL(c.UpdatedTime, '') AS UpdatedTime

FROM Student_Mst s

LEFT JOIN Concession_Fees_Mst c
    ON s.Student_ID = c.Student_ID
    AND s.Semester  = c.Semester
    AND c.Fees_ID   = '1017'
    AND c.Ccode     = '$CompanyCode'
    AND c.Lcode     = '$LocationCode'

WHERE s.Ccode = '$CompanyCode'
    AND s.Lcode = '$LocationCode'
    AND s.Department = '$Department'
    AND s.Course_Type = '$Course_Type'
    AND s.Course_Code = '$Course_Code'
    AND s.Batch = '$Batch'
    AND s.Section = '$Section'
    AND s.Semester = '$Semester'
";

        $Query = $this->db->query($Sql_Student);

        return ($Query->num_rows() > 0) ? $Query->result() : 0;
    }


    public function Get_Scholarship_Types($CompanyCode, $LocationCode)
    {
        $Sql = "
        SELECT DISTINCT Type
        FROM (
            SELECT Type FROM Goverment_Scholarship_Mst
            WHERE Status = 'Active'
              AND Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'

            UNION

            SELECT Type FROM Management_Scholarship_Mst
            WHERE Status = 'Active'
              AND Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'

            UNION

            SELECT Type FROM Charity_Scholarship_Mst
            WHERE Status = 'Active'
              AND Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
        ) AS Types
        ORDER BY Type
    ";

        $Query = $this->db->query($Sql);

        return ($Query->num_rows() > 0) ? $Query->result() : 0;
    }

    //   public function Update_Concession_Amount($CompanyCode, $LocationCode, $Login_User_Name)
    // {
    //     $Department        = $this->input->post('Department');
    //     $Course_Type       = $this->input->post('Course_Type');
    //     $Batch             = $this->input->post('Batch');
    //     $Course_Code       = $this->input->post('Course');
    //     $Section           = $this->input->post('Section');
    //     $Semester          = $this->input->post('Semester');
    //     $Concession_Amount = floatval($this->input->post('Concession_Amount'));
    //     $Student_ID        = $this->input->post('Student_ID');

    //     $Fees_ID = '1017'; // ✅ Concession Fee ID
    //     $now = date('Y-m-d H:i:s');

    //     /* ============================================================
    //        ✅ VALIDATE STUDENT
    //     ============================================================ */

    //     $Student = $this->db->where([
    //         'Ccode'            => $CompanyCode,
    //         'Lcode'            => $LocationCode,
    //         'Department'       => $Department,
    //         'Course_Type'      => $Course_Type,
    //         'Course_Code'      => $Course_Code,
    //         'Batch'            => $Batch,
    //         'Semester'         => $Semester,
    //         'Student_ID'       => $Student_ID,
    //         'Admission_Status' => 'Confirm',
    //         'IsActive'         => 'Yes'
    //     ])->get('Student_Mst')->row();

    //     if (!$Student) {
    //         return ['status' => 'fail', 'message' => 'Student not found'];
    //     }

    //     /* ============================================================
    //        ✅ INSERT / UPDATE CONCESSION LEDGER
    //     ============================================================ */

    //     $Existing = $this->db->where([
    //         'Ccode'      => $CompanyCode,
    //         'Lcode'      => $LocationCode,
    //         'Student_ID' => $Student_ID,
    //         'Fees_ID'    => $Fees_ID,
    //         'Semester'   => $Semester
    //     ])->get('Concession_Fees_Mst')->row();

    //     if (!$Existing) {

    //         /* ✅ INSERT */
    //         $Insert_Data = [
    //             'Ccode'          => $CompanyCode,
    //             'Lcode'          => $LocationCode,
    //             'Department'     => $Department,
    //             'Course_Type'    => $Course_Type,
    //             'Course_Code'    => $Course_Code,
    //             'Semester'       => $Semester,
    //             'Batch'          => $Batch,
    //             'Section'        => $Section,
    //             'Student_ID'     => $Student_ID,
    //             'Student_Name'   => $Student->FirstName,
    //             'Fees_ID'        => $Fees_ID,
    //             'Fees_Type'      => 'Concession Fee',
    //             'Fees'           => $Concession_Amount,
    //             'Amount'         => $Concession_Amount,
    //             'Paid_Amount'    => 0,
    //             'Pending_Amount' => $Concession_Amount,
    //             'Payment_Status' => 'Pending',
    //             'CreatedBy'      => $Login_User_Name,
    //             'CreatedTime'    => $now
    //         ];

    //         $this->db->insert('Concession_Fees_Mst', $Insert_Data);

    //     } else {

    //         /* ✅ UPDATE */
    //         $this->db->where('ID', $Existing->ID)
    //             ->update('Concession_Fees_Mst', [
    //                 'Fees'           => $Concession_Amount,
    //                 'Amount'         => $Concession_Amount,
    //                 'Pending_Amount' => $Concession_Amount - floatval($Existing->Paid_Amount),
    //                 'UpdatedBy'      => $Login_User_Name,
    //                 'UpdatedTime'    => $now
    //             ]);
    //     }

    //     /* ============================================================
    //        ✅ UPDATE STUDENT FEES (MAIN FINANCIAL LOGIC)
    //     ============================================================ */

    //     $Student_Fees = $this->db->where([
    //         'Ccode'      => $CompanyCode,
    //         'Lcode'      => $LocationCode,
    //         'Student_ID' => $Student_ID,
    //         'Semester'   => $Semester,
    //         'Fees_Type !=' => 'Concession Fee'   // ✅ CRITICAL FIX
    //     ])->get('Student_Fees_Mst')->result();

    //     if (!empty($Student_Fees)) {

    //         foreach ($Student_Fees as $feeRow) {

    //             /* ✅ ORIGINAL VALUES */
    //             $Original_Fee = floatval($feeRow->Fees);        // NEVER use Amount
    //             $Paid_Amount  = floatval($feeRow->Paid_Amount);

    //             /* ✅ CORRECT PENDING CALCULATION */
    //             $New_Pending = $Original_Fee - $Paid_Amount - $Concession_Amount;

    //             if ($New_Pending < 0) {
    //                 $New_Pending = 0;
    //             }

    //             /* ✅ BUILD UPDATE ARRAY */
    //             $Update_Array = [
    //                 'Concession_Amount' => $Concession_Amount,
    //                 'Pending_Amount'    => $New_Pending,
    //                 'UpdatedBy'         => $Login_User_Name,
    //                 'UpdatedTime'       => $now
    //             ];

    //             /* ✅ AUTO PAYMENT STATUS */
    //             if ($New_Pending == 0) {
    //                 $Update_Array['Payment_Status'] = 'Paid';
    //             } else {
    //                 $Update_Array['Payment_Status'] = 'Pending';
    //             }

    //             /* ✅ EXECUTE UPDATE */
    //             $this->db->where('ID', $feeRow->ID)
    //                      ->update('Student_Fees_Mst', $Update_Array);
    //         }
    //     }

    //     return [
    //         'status'  => 'success',
    //         'message' => 'Concession updated & fees recalculated successfully'
    //     ];
    // }

    public function Update_Concession_Amount($CompanyCode, $LocationCode, $Login_User_Name)
    {
        $Department        = $this->input->post('Department');
        $Course_Type       = $this->input->post('Course_Type');
        $Batch             = $this->input->post('Batch');
        $Course_Code       = $this->input->post('Course');
        $Section           = $this->input->post('Section');
        $Semester          = $this->input->post('Semester');
        $Concession_Amount = floatval($this->input->post('Concession_Amount'));
        $Student_ID        = $this->input->post('Student_ID');

        /* ✅ NEW INPUTS */
        $Scholarship_Type  = $this->input->post('Scholarship_Type');
        $Referred_By       = $this->input->post('Referred_By');

        $Fees_ID = '1017';
        $now = date('Y-m-d H:i:s');


          $this->db->where([
        'Ccode'      => $CompanyCode,
        'Lcode'      => $LocationCode,
        'Student_ID' => $Student_ID
    ])->update('Student_Mst', [

        'Scholarship_Type' => $Scholarship_Type,

        /* ✅ Pick ONE rule */

        'Charity_Amount'   => $Concession_Amount,
        // 'Charity_Amount' => 0,

        'Referred_By'      => $Referred_By,

        'UpdatedBy'        => $Login_User_Name,
        'UpdatedTime'      => $now
    ]);
    

        /* ============================================================
       ✅ VALIDATE STUDENT
    ============================================================ */

        $Student = $this->db->where([
            'Ccode'            => $CompanyCode,
            'Lcode'            => $LocationCode,
            'Department'       => $Department,
            'Course_Type'      => $Course_Type,
            'Course_Code'      => $Course_Code,
            'Batch'            => $Batch,
            'Semester'         => $Semester,
            'Student_ID'       => $Student_ID,
            'Admission_Status' => 'Confirm',
            'IsActive'         => 'Yes'
        ])->get('Student_Mst')->row();

        if (!$Student) {
            return ['status' => 'fail', 'message' => 'Student not found'];
        }

        /* ============================================================
       ✅ INSERT / UPDATE CONCESSION LEDGER
    ============================================================ */

        $Existing = $this->db->where([
            'Ccode'      => $CompanyCode,
            'Lcode'      => $LocationCode,
            'Student_ID' => $Student_ID,
            'Fees_ID'    => $Fees_ID,
            'Semester'   => $Semester
        ])->get('Concession_Fees_Mst')->row();

        if (!$Existing) {

            /* ✅ INSERT */
            $Insert_Data = [
                'Ccode'          => $CompanyCode,
                'Lcode'          => $LocationCode,
                'Department'     => $Department,
                'Course_Type'    => $Course_Type,
                'Course_Code'    => $Course_Code,
                'Semester'       => $Semester,
                'Batch'          => $Batch,
                'Section'        => $Section,
                'Student_ID'     => $Student_ID,
                'Student_Name'   => $Student->FirstName,
                'Fees_ID'        => $Fees_ID,
                'Fees_Type'      => 'Concession Fee',
                'Fees'           => $Concession_Amount,
                'Amount'         => $Concession_Amount,
                'Paid_Amount'    => 0,
                'Concession_Amount' => $Concession_Amount,
                'Payment_Status' => 'Pending',

                /* ✅ NEW FIELDS */
                'Scholarship_Type' => $Scholarship_Type,
                'Referred_By'      => $Referred_By,

                'CreatedBy'      => $Login_User_Name,
                'CreatedTime'    => $now
            ];

            $this->db->insert('Concession_Fees_Mst', $Insert_Data);
        } else {

            /* ✅ UPDATE */
            $this->db->where('ID', $Existing->ID)
                ->update('Concession_Fees_Mst', [

                    'Fees'           => $Concession_Amount,
                    'Amount'         => $Concession_Amount,
                    'Concession_Amount' => $Concession_Amount - floatval($Existing->Paid_Amount),

                    /* ✅ NEW FIELDS */
                    'Scholarship_Type' => $Scholarship_Type,
                    'Referred_By'      => $Referred_By,

                    'UpdatedBy'      => $Login_User_Name,
                    'UpdatedTime'    => $now
                ]);
        }

        /* ============================================================
       ✅ UPDATE STUDENT FEES (FINANCIAL LOGIC UNCHANGED)
    ============================================================ */

        $Student_Fees = $this->db->where([
            'Ccode'        => $CompanyCode,
            'Lcode'        => $LocationCode,
            'Student_ID'   => $Student_ID,
            'Semester'     => $Semester,
            'Fees_Type !=' => 'Concession Fee'
        ])->get('Student_Fees_Mst')->result();

        if (!empty($Student_Fees)) {

            foreach ($Student_Fees as $feeRow) {

                $Original_Fee = floatval($feeRow->Fees);
                $Paid_Amount  = floatval($feeRow->Paid_Amount);

                $New_Pending = $Original_Fee - $Paid_Amount - $Concession_Amount;

                if ($New_Pending < 0) {
                    $New_Pending = 0;
                }

                $Update_Array = [
                    'Concession_Amount' => $Concession_Amount,
                    'Pending_Amount'    => $New_Pending,
                    'UpdatedBy'         => $Login_User_Name,
                    'UpdatedTime'       => $now
                ];

                if ($New_Pending == 0) {
                    $Update_Array['Payment_Status'] = 'Paid';
                } else {
                    $Update_Array['Payment_Status'] = 'Pending';
                }

                $this->db->where('ID', $feeRow->ID)
                    ->update('Student_Fees_Mst', $Update_Array);
            }
        }

        return [
            'status'  => 'success',
            'message' => 'Concession updated successfully'
        ];
    }


    public function Previous_Payment_Histroy($CompanyCode, $LocationCode, $Student_ID)
    {
        $sql = "SELECT * FROM Transaction_Data_Mst WHERE Student_ID = '$Student_ID'";
        $query = $this->db->query($sql);

        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return [];
        }
    }

    public function Previous_Transaction_By_Student($CompanyCode, $LocationCode, $Student_ID, $Ref_No)
    {
        $sql = " SELECT *FROM Transaction_Data_Mst where Ccode =  '$CompanyCode' AND Lcode  = '$LocationCode' AND  Student_ID = '$Student_ID' and Ref_No = '$Ref_No'";

        $Query = $this->db->query($sql);

        if ($Query->num_rows() > 0) {

            return $Query->row();
        } else {

            return 0;
        }
    }


    public function Fees_Pending_Type($CompanyCode, $LocationCode, $Student_ID)
    {
        $Sql = "SELECT DISTINCT Fees_Type FROM Student_Fees_Mst WHERE  Ccode =  '$CompanyCode' AND Lcode  = '$LocationCode' AND  Student_ID = '$Student_ID' AND Payment_Status = 'Pending'";
        $Query = $this->db->query($Sql);
        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Get_Student_Fees_Details($CompanyCode, $LocationCode, $Student_ID, $Fees_Type)
    {
        $Sql = "SELECT * FROM Student_Fees_Mst WHERE  Ccode =  '$CompanyCode' AND Lcode  = '$LocationCode' AND  Student_ID = '$Student_ID' AND Fees_Type ='$Fees_Type' AND  Payment_Status = 'Pending'";

        // echo "<pre>";print_r($Sql);exit;
        $Query = $this->db->query($Sql);
        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Get_ConsessionFees_Details($CompanyCode, $LocationCode, $Student_ID, $Semester)
    {
        $Sql = "SELECT * FROM Concession_Fees_Mst WHERE  Ccode =  '$CompanyCode' AND Lcode  = '$LocationCode' AND  Student_ID = '$Student_ID' AND Semester ='$Semester' AND Payment_Status = 'Pending'";

        $query = $this->db->query($Sql);
        $q = $query->result();

        if ($query) {
            return $q;
        } else {
            return 0;
        }
    }

    public function Get_fee($CompanyCode, $LocationCode, $Student_ID, $feestype, $semester)
    {
        $Sql = "SELECT * FROM Concession_Fees_Mst WHERE  Ccode =  '$CompanyCode' AND Lcode  = '$LocationCode' AND 
          Student_ID = '$Student_ID' AND Fees_Type ='$feestype' AND Semester ='$semester' AND Payment_Status = 'Pending' ";


        $query = $this->db->query($Sql);

        if ($query) {

            $sql_student = "SELECT * FROM Student_Mst WHERE Student_ID = ?";
            $query_student = $this->db->query($sql_student, array($Student_ID));
            $student_data = $query_student->row();
        }
        return $student_data;
    }

    public function Student_Details($userId)
    {
        $sql = "SELECT * from  Student_Mst  where Student_ID = '$userId'";
        $sql1 = $this->db->query($sql);
        $q = $sql1->result();
        return $q;
    }

    public function check_payment($CompanyCode, $LocationCode, $studentId, $semester, $feeType)
    {

        $sql = "SELECT * FROM Student_Fees_Mst WHERE  Ccode =  '$CompanyCode' AND Lcode  = '$LocationCode' AND Fees_Type = '$feeType' AND Student_ID = '$studentId' AND Semester = '$semester'";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function check_Consession_payment($CompanyCode, $LocationCode, $studentId, $semester, $feeType)
    {

        $sql = "SELECT * FROM Concession_Fees_Mst WHERE  Ccode =  '$CompanyCode' AND Lcode  = '$LocationCode' AND Student_ID = '$studentId' AND Semester = '$semester'";
        $query = $this->db->query($sql);
        return $query->result();
    }



    public function Last_Reciept_id()
    {

        $this->db->select('Receipt_No');
        $this->db->from('Payment_History_Mst');
        $this->db->order_by('Receipt_No', 'DESC');
        $this->db->limit(1);

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            $lastId = $query->row()->Receipt_No;
            $prefix = 'RCPT_';
            if (is_string($lastId) && strpos($lastId, $prefix) === 0) {
                $lastIdNumber = (int) substr($lastId, strlen($prefix));
                $newIdNumber = $lastIdNumber + 1;
                $newId = $prefix . str_pad($newIdNumber, 2, '0', STR_PAD_LEFT);
            } else {

                $newId = $prefix . '000001';
            }
        } else {
            $newId = 'AVCPAYRECEIPT000001';
        }

        return $newId;
    }

    public function generate_payment_id()
    {
        date_default_timezone_set('Asia/Kolkata');
        return 'PAY_' . date('YmdHis') . rand(100, 999);
    }


    public function update_payment($CompanyCode, $LocationCode, $Student_ID, $Semester, $FeesType, $Paid, $Pending, $Total, $concession)
    {
        $status = ($Pending == 0) ? 'Paid' : 'Pending';

        $data = [
            'Paid_Amount'    => $Paid,
            'Pending_Amount' => $Pending,
            'Payment_Status' => $status,
            'Concession_Amount' => $concession,
            'UpdatedBy'      => $this->session->userdata('UserName'),
            'UpdatedTime'    => date('Y-m-d H:i:s')
        ];
        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Student_ID', $Student_ID);
        $this->db->where('Semester', $Semester);
        $this->db->where('Fees_Type', $FeesType);
        $this->db->where('Fees', $Total);

        return $this->db->update('Student_Fees_Mst', $data);
    }


    public function update_Concession_payment($CompanyCode, $LocationCode, $Student_ID, $Semester, $concession)
    {
        $data = [
            'Payment_Status' => 'Paid',
            'UpdatedBy'      => $this->session->userdata('UserName'),
            'UpdatedTime'    => date('Y-m-d H:i:s')
        ];
        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('Student_ID', $Student_ID);
        $this->db->where('Semester', $Semester);


        return $this->db->update('Concession_Fees_Mst', $data);
    }

    public function live_payment_id($payment_id)
    {
        $sql = "SELECT * FROM Payment_History_Mst WHERE Transaction_No = '$payment_id'";
        $query = $this->db->query($sql);
        return $query->result();
    }


    public function Student_info($studentid)
    {
        $this->db->select('*');
        $this->db->from('Student_Mst');
        $this->db->where('Student_ID', $studentid);
        $query = $this->db->get();
        return $query->row();
    }

    public function Student_login($studentid)
    {

        $sql = "SELECT * from Login_Mst Where UserID = '$studentid'";
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function live_payment_reciept($payment_id)
    {
        $sql = "SELECT * FROM Payment_History_Mst WHERE Transaction_No = '$payment_id'";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function Transaction_Exists($CompanyCode, $LocationCode, $txn)
    {
        return $this->db
            ->where('Ccode', $CompanyCode)
            ->where('Lcode', $LocationCode)
            ->where('Transaction_No', $txn)
            ->limit(1)
            ->get('Payment_History_Mst')
            ->num_rows() > 0;
    }
	
	public function Student_Payment(
        $CompanyCode,
        $LocationCode,
        $Student_ID,
        $Department,
        $Batch,
        $Course,
        $Section,
        $Semester
    ) {
        $sql = "SELECT
        ID,
                Student_ID,
                Department,
                Batch,
                Course,
                Section,
                Semester,
                Fees_Type,
                Paid_Amount,
                Payment_Mode,
                Payment_Status,
                Transaction_No,
                CONVERT(VARCHAR(10), Payment_Date, 120) AS Payment_Date,
                CreatedTime
            FROM Payment_History_Mst
            WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
              AND Student_ID = '$Student_ID'
              AND Department = '$Department'
              AND Batch = '$Batch'
              AND Course = '$Course'
              AND Section = '$Section'
              AND Pending_Semester = '$Semester'
            ORDER BY Payment_Date DESC";

        $query = $this->db->query($sql);
        return $query->result();
    }

    public function Get_Receipt_By_ID($CompanyCode, $LocationCode, $ID)
    {
        $sql = "SELECT 
                ID,
                Receipt_No,
                Student_ID,
                Student_Name,
                Student_Mobile,
                Student_Email,
                Course_Code,
                Course,
                Department,
                Batch,
                Section,
                Semester,
                DOB,
                Fees_Type,
                Paid_Amount,
                Payment_Mode,
                Payment_Status,
                Transaction_No,
                CreatedTime,
                Remarks,Pending_Semester
            FROM Payment_History_Mst
            WHERE Ccode = '$CompanyCode'
              AND Lcode = '$LocationCode'
              AND ID = '$ID'
              AND Is_Active = 1";

        $query = $this->db->query($sql);

        return $query->row(); 
    }

    public function Get_Collect_fee($CompanyCode, $LocationCode, $search = null)
    {
        $this->db->from('Student_Fees_Mst');
        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);

        if (!empty($search)) {

            $search = strtolower(trim($search));   // ✅ normalize input

            $this->db->group_start();

            /* ✅ CASE-INSENSITIVE SAFE SEARCH */
            $this->db->like('LOWER(TRIM(Roll_No))', $search);
            $this->db->or_like('LOWER(TRIM(Student_ID))', $search);
            $this->db->or_like('LOWER(TRIM(Student_Name))', $search);

            $this->db->group_end();
        }

        return $this->db->get()->result();
    }

    public function Get_Student_Payments($CompanyCode, $LocationCode, $Department, $Course_Type, $Batch, $Course, $Section, $Semester)
    {
        $sql = "SELECT * FROM Student_Fees_Mst 
            WHERE Ccode = '$CompanyCode'
            AND Lcode = '$LocationCode'
            AND Course_Type = '$Course_Type'
            AND Department = '$Department'
            AND Batch = '$Batch'
            AND Course_Code = '$Course'
            AND Semester = '$Semester'
            AND Section = '$Section' ";



        $query = $this->db->query($sql);
        return $query->result();
    }
    public function getFeesRights($Ccode, $Lcode)
{
    return $this->db
        ->select('Student_Fees_Balance_View')
        ->where('Ccode', $Ccode)
        ->where('Lcode', $Lcode)
        ->get('User_Rights_Settings')
        ->row();
}

    public function Search_Student_Fees($CompanyCode, $LocationCode, $search = null)
{

    $this->db->select("
        Student_ID,
        Roll_No,
        Student_Name,
        Department,
        Course_Type,
        Batch,
        Course_Code,
        Section,

        SUM(ISNULL(TRY_CAST(Fees AS DECIMAL(18,2)),0)) AS Total_Fees,
        SUM(ISNULL(TRY_CAST(Concession_Amount AS DECIMAL(18,2)),0)) AS Total_Concession,
        SUM(ISNULL(TRY_CAST(Paid_Amount AS DECIMAL(18,2)),0)) AS Total_Paid_Fees,
        SUM(ISNULL(TRY_CAST(Pending_Amount AS DECIMAL(18,2)),0)) AS Total_Pending_Fees
    ");

    $this->db->from('Student_Fees_Mst');

    $this->db->where('Ccode', $CompanyCode);
    $this->db->where('Lcode', $LocationCode);

    if (!empty($search)) {

        $search = strtolower(trim($search));

        $this->db->group_start();
        $this->db->like('LOWER(LTRIM(RTRIM(Roll_No)))', $search);
        $this->db->or_like('LOWER(LTRIM(RTRIM(Student_ID)))', $search);
        $this->db->or_like('LOWER(LTRIM(RTRIM(Student_Name)))', $search);
        $this->db->group_end();
    }

    $this->db->group_by([
        'Student_ID',
        'Roll_No',
        'Student_Name',
        'Department',
        'Course_Type',
        'Batch',
        'Course_Code',
        'Section'
    ]);

    $this->db->order_by('Roll_No', 'ASC');

    return $this->db->get()->result();
}
}
