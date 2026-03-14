<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class  Transfer_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

public function Master_Details($CompanyCode, $LocationCode, $Login_User)
{
    if ($this->input->post()) {

        $Batch  = $this->input->post('Batch');
        $Batch_Starting_Date = $this->input->post('Batch_Starting_Date');
        $Batch_Ending_Date   = $this->input->post('Batch_Ending_Date');
        $Class_Data = $this->input->post('Table_Data');

        $batch_exists = $this->db
            ->where('Ccode', $CompanyCode)
            ->where('Lcode', $LocationCode)
            ->where('Batch', $Batch)
->where('Status', 'Active')
            ->get('Batch_Mst')
            ->row();

        if (!$batch_exists) {
            $Batch_Data = [
                'Ccode' => $CompanyCode,
                'Lcode' => $LocationCode,
                'Batch' => $Batch,
                'Status' => 'Active',
                'CreatedBy' => $Login_User,
                'CreatedTime' => date('Y-m-d H:i:s'),
                'UpdatedBy' => '',
                'UpdatedTime' => ''
            ];
            $this->db->insert('Batch_Mst', $Batch_Data);
        }

        $acad_exists = $this->db
            ->where('Ccode', $CompanyCode)
            ->where('Lcode', $LocationCode)
            ->where('Batch', $Batch)
            ->get('Acadamic_Mst')
            ->row();

        if (!$acad_exists) {
            $Acadamic_Data = [
                'Ccode' => $CompanyCode,
                'Lcode' => $LocationCode,
                'Batch' => $Batch,
                'Start_Date' => $Batch_Starting_Date,
                'End_Date' => $Batch_Ending_Date,
                'Status' => 'Active',
                'CreatedBy' => $Login_User,
                'CreatedTime' => date('Y-m-d H:i:s'),
                'UpdatedBy' => '',
                'UpdatedTime' => ''
            ];
            $this->db->insert('Acadamic_Mst', $Acadamic_Data);
        }

        foreach ($Class_Data as $Section_Data) {
            $sections = ['Section_I', 'Section_II', 'Section_III', 'Section_IV'];

            foreach ($sections as $section_key) {
                if (!empty($Section_Data[$section_key])) {
                    $section_exists = $this->db
                        ->where('Ccode', $CompanyCode)
                        ->where('Lcode', $LocationCode)
                        ->where('Class', $Section_Data['Class'])
                         ->where('Batch', $Batch)
                        ->where('Section', $Section_Data[$section_key])
                        ->get('Section_Mst')
                        ->row();

                    if (!$section_exists) {
                        $this->db->insert('Section_Mst', [
                            'Ccode'       => $CompanyCode,
                            'Lcode'       => $LocationCode,
                            'Class'       => $Section_Data['Class'],
                            'Section'     => $Section_Data[$section_key],
                            'Batch'       => $Batch,
                            'CreatedBy'   => $Login_User,
                            'Status'      => 'Active',
                            'CreatedTime' => date('Y-m-d H:i:s'),
                            'UpdatedBy'   => '',
                            'UpdatedTime' => ''
                        ]);
                    }
                }
            }
        }

        return 1;
    }
}

}
