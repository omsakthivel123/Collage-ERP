<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class  IT_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function Campus_Details()
    {


        $Sql = "SELECT Lcode FROM Campus_Mst";
        $Query = $this->db->query($Sql);

        return $Query->result();
    }

    public function Student_datas($CompanyCode, $LocationCode)
    {
        $sql = "SELECT Semester,Batch,Semester_Starting_Date,Semester_Ending_Date from Student_Mst where Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Admission_Status = 'Confirm' AND IsActive = 'Yes'";
        $query = $this->db->query($sql);
        $row = $query->result();
        return $row;
    }
	
	



    public function Semester_data($CompanyCode, $LocationCode, $Student_Semester, $Student_Batch)
    {
        $sql = "SELECT * from Transfer_Mst 
        where Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode' 
        AND Batch = '$Student_Batch' 
        AND Semester = '$Student_Semester'";
        $sql1 = $this->db->query($sql);
        $q = $sql1->result();
        return $q;
    }

    public function update_semester_data($CompanyCode, $LocationCode, $Student_Semester, $Semester_Starting_Date, $Ending_Semester_Date)
    {
        $sql = "SELECT * FROM Student_Mst 
        where Ccode = '$CompanyCode'
        AND Lcode = '$LocationCode' 
        AND Semester = '$Student_Semester' 
        AND Admission_Status = 'Confirm'";
        $query = $this->db->query($sql);
        $student_data = $query->result();

        $semesters = [
            'Semester I',
            'Semester II',
            'Semester III',
            'Semester IV',
            'Semester V',
            'Semester VI',

        ];

        foreach ($student_data as $student) {

            $current_index = array_search($Student_Semester, $semesters);
            if ($current_index !== false && $current_index < count($semesters) - 1) {
                $next_semester = $semesters[$current_index + 1];

            } else {
                $next_semester = null;
            }

            $update_data = [
                'Semester' => $next_semester,
                'Pursuing_Semester' => $next_semester,
                'Post_Semester' => $Student_Semester,
                'Semester_Starting_Date' => '',
                'Semester_Ending_Date' => '',
            ];

        //                echo '<pre>';
        // print_r($update_data);exit;

            $this->db->where('Ccode', $CompanyCode);
            $this->db->where('Lcode', $LocationCode);
            $this->db->where('Semester', $Student_Semester);
            $this->db->update('Student_Mst', $update_data);

              $this->db->where('Ccode', $CompanyCode);
            $this->db->where('Lcode', $LocationCode);
            $this->db->where('Semester', $Student_Semester);
            $this->db->update('Student_Mst', $update_data);
            
        }

        if ($this->db->affected_rows() > 0) {
            return 1;
        } else {
            return 0;
        }
    }


//   public function update_semester_data(
//     $CompanyCode,
//     $LocationCode,
//     $Student_Semester,
//     $Semester_Starting_Date,
//     $Ending_Semester_Date
// ) {
//     // Normalize input
//     $Student_Semester = trim($Student_Semester);

//     // Semester flow map (SAFE)
//     $semester_map = [
//         'I Semester'   => 'II Semester',
//         'II Semester'  => 'III Semester',
//         'III Semester' => 'IV Semester',
//         'IV Semester'  => 'V Semester',
//         'V Semester'   => 'VI Semester'
//     ];

//     // Check if next semester exists
//     if (!isset($semester_map[$Student_Semester])) {
//                echo '<pre>';
//         print_r("not ");exit;
//         return 0; // VI Semester or invalid
             
//     }

//     $next_semester = $semester_map[$Student_Semester];

//                echo '<pre>';
//         print_r( $next_semester);exit;

//     // UPDATE Student_Mst
//     $this->db->where('Ccode', $CompanyCode);
//     $this->db->where('Lcode', $LocationCode);
//     $this->db->where('Semester', $Student_Semester);
//     $this->db->where('Admission_Status', 'Confirm');

//     $this->db->update('Student_Mst', [
//         'Semester'               => $next_semester,
//         'Pursuing_Semester'      => $next_semester,
//         'Post_Semester'          => $Student_Semester,
//         'Semester_Starting_Date' => $Semester_Starting_Date,
//         'Semester_Ending_Date'   => $Ending_Semester_Date
//     ]);

//     return ($this->db->affected_rows() > 0) ? 1 : 0;
// }



}
