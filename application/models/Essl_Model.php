<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Essl_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function Save_Logs($CompanyCode, $LocationCode, $Attendance_Date, $Attendance_Logs)
    {
        $Inserted = false;

        foreach ($Attendance_Logs as $Logs) {

            $Date = new DateTime($Logs['timestamp']);
            $Hour = intval($Date->format('H'));

            if ($Hour >= 8 && $Hour <= 10) {
                $Type = 'IN';
            } elseif ($Hour >= 12.45 && $Hour <= 13.45) {
                $Type = 'OUT';
            } else if($Hour >= 13.45 && $Hour <= 14.30) {
                  $Type = 'IN';
                
            }else if($Hour >= 17.00 && $Hour <= 20.00) {
                  $Type = 'OUT';
            }

            $Essl_Log_Data = [
                'Ccode'       => $CompanyCode,
                'Lcode'       => $LocationCode,
                'IpAddress'   => $Logs['ipaddress'],
                'MachineID'   => $Logs['user_id'],
                'Type'        => $Type,
                'LogTimeDate' => $Logs['timestamp']
            ];

            $this->db->where('MachineID', $Logs['user_id']);
            $this->db->where('LogTimeDate', $Logs['timestamp']);
            $this->db->where('Ccode', $CompanyCode);
            $this->db->where('Lcode', $LocationCode);
            $exists = $this->db->get('Essl_Punching_Logs')->num_rows();

            if ($exists == 0) {
                $this->db->insert('Essl_Punching_Logs', $Essl_Log_Data);
            } else {
                continue;
            }

            if ($this->db->affected_rows() > 0) {
                $Inserted = true;
            }
        }

        if ($Inserted) {

            $Sql_Logs_Data = "SELECT * 
                FROM Essl_Punching_Logs 
                WHERE Ccode = '$CompanyCode' 
                AND Lcode = '$LocationCode'
                AND CONVERT(date, LogTimeDate) = '$Attendance_Date'";

            $Query_Logs_Data = $this->db->query($Sql_Logs_Data);

            if ($Query_Logs_Data->num_rows() > 0) {

                $Logs_Data = $Query_Logs_Data->result();

                foreach ($Logs_Data as $row) {

                    $Logs_Data_insert = [
                        'Ccode'     => $row->Ccode,
                        'Lcode'     => $row->Lcode,
                        'IPAddress' => $row->IpAddress,
                        'Type'      => $row->Type,
                        'MachineID' => $row->MachineID,
                        'Time'      => date('Y-m-d H:i:s', strtotime($row->LogTimeDate)),
                    ];

                    $this->db->insert('LogTime', $Logs_Data_insert);
                }
            }

            return 1;
        }

        return 0;
    }
}
