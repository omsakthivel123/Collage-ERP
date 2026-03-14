<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class  Route_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function Bus_Details($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT * FROM Bus_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Reg_New_Bus($CompanyCode, $LocationCode, $Login_User)
    {

        $Bus_Number = $this->input->post('Bus_Number');
        $Bus_ID = $this->input->post('Bus_ID');
        $Bus_Reg_No = $this->input->post('Bus_Registration_Number');

        $this->db->where('Bus_Number', $Bus_Number);
        $this->db->or_where('Bus_Registration_Number', $Bus_Reg_No);
        $duplicate = $this->db->get('Bus_Mst')->num_rows();

        if ($duplicate > 0) {
            return 2;
        }


        $data = array(
            'Ccode'                 => $CompanyCode,
            'Lcode'                 => $LocationCode,
            'Year'                  => date('Y'),
            'Entry_Date'            => date('Y-m-d'),
            'BusID' => $Bus_ID,
            'Bus_Number'            => $Bus_Number,
            'Bus_Registration_Number' => $Bus_Reg_No,
            'Bus_Model'             => $this->input->post('Bus_Model'),
            'Bus_Type'              => $this->input->post('Bus_Type'),
            'Capacity'              => $this->input->post('Capacity'),
            'DriverName'            => $this->input->post('DriverName'),
            'ConductorName'         => $this->input->post('ConductorName'),
            'Status'                => $this->input->post('Status'),
            'Start_Date'            => $this->input->post('Start_Date'),
            'Chassis_Number'        => $this->input->post('Chassis_Number'),
            'Engine_Number'         => $this->input->post('Engine_Number'),
            'Insurance_Number'      => $this->input->post('Insurance_Number'),
            'Insurance_Expiry'      => $this->input->post('Insurance_Expiry'),
            'Permit_Number'         => $this->input->post('Permit_Number'),
            'Last_Service_Date'     => $this->input->post('Last_Service_Date'),
            'Fuel_Type'             => $this->input->post('Fuel_Type'),
            'Route_Type'            => $this->input->post('Route_Type'),
            'CreatedBy'             => $Login_User,
            'CreatedTime'           => date('Y-m-d H:i:s'),
        );

        $insert = $this->db->insert('Bus_Mst', $data);

        if ($insert) {
            return 1;
        } else {
            return 0;
        }
    }


    public function Get_Bus_Details($CompanyCode, $LocationCode, $Bus_ID)
    {

        $Sql = "SELECT * FROM Bus_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND BusID = '$Bus_ID'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Bus_Mapping_Details($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT * FROM Bus_Mapping_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Update_Bus_Details($CompanyCode, $LocationCode, $Login_User)
    {
        $Bus_ID     = $this->input->post('Bus_ID');
        $Bus_Number = $this->input->post('Bus_Number');
        $Bus_Reg_No = $this->input->post('Bus_Registration_Number');

        $Bus_Data = array(
            'Bus_Number'            => $Bus_Number,
            'Bus_Registration_Number' => $Bus_Reg_No,
            'Bus_Model'             => $this->input->post('Bus_Model'),
            'Bus_Type'              => $this->input->post('Bus_Type'),
            'Capacity'              => $this->input->post('Capacity'),
            'DriverName'            => $this->input->post('DriverName'),
            'ConductorName'         => $this->input->post('ConductorName'),
            'Status'                => $this->input->post('Status'),
            'Start_Date'            => $this->input->post('Start_Date'),
            'Chassis_Number'        => $this->input->post('Chassis_Number'),
            'Engine_Number'         => $this->input->post('Engine_Number'),
            'Insurance_Number'      => $this->input->post('Insurance_Number'),
            'Insurance_Expiry'      => $this->input->post('Insurance_Expiry'),
            'Permit_Number'         => $this->input->post('Permit_Number'),
            'Last_Service_Date'     => $this->input->post('Last_Service_Date'),
            'Fuel_Type'             => $this->input->post('Fuel_Type'),
            'Route_Type'            => $this->input->post('Route_Type'),
            'UpdatedBy'             => $Login_User,
            'UpdatedTime'           => date('Y-m-d H:i:s')
        );

        $this->db->where('Ccode', $CompanyCode);
        $this->db->where('Lcode', $LocationCode);
        $this->db->where('BusID', $Bus_ID);

        if ($this->db->update('Bus_Mst', $Bus_Data)) {
            return array(
                'status' => 'success',
                'title'  => 'Success!',
                'message' => 'Bus details updated successfully.'
            );
        } else {
            return array(
                'status' => 'error',
                'title'  => 'Error!',
                'message' => 'Failed to update bus details. Please try again.'
            );
        }
    }


    public function Route_Details($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Route FROM Route_Mst";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function All_Bus_Details($CompanyCode, $LocationCode)
    {

        $Sql = "SELECT Bus_Number FROM Bus_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Status = 'Yes'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Area_Mapping_Save($CompanyCode, $LocationCode, $Login_User)
    {

        $RouteName = $this->input->post('Route');
        $AreaName = $this->input->post('Area');

        $Sql_Route = "SELECT * FROM Route_Mst WHERE Route = '$RouteName'";
        $Query_Route = $this->db->query($Sql_Route);

        if ($Query_Route->num_rows() > 0) {

            $Route_Data = $Query_Route->row();
            $Route_ID = $Route_Data->Route_ID;

            $Sql_Area = "SELECT * FROM Area_Mst ORDER BY Area_ID DESC";
            $Query_Area = $this->db->query($Sql_Area);

            if ($Query_Area->num_rows() > 0) {

                $Last_ID = $Query_Area->row()->Area_ID;
                $New_ID = $Last_ID + 1;
            } else {

                $New_ID = 1001;
            }

            $Area_Mapping_Data = [
                'Ccode' => $CompanyCode,
                'Lcode' => $LocationCode,
                'Route_ID' => $Route_ID,
                'Route' => $RouteName,
                'Area_ID' => $New_ID,
                'Area' => $AreaName,
                'CreatedBy' => $Login_User,
                'CreatedTime' => date('Y-m-d H:i:s')
            ];

            $insert = $this->db->insert('Area_Mst', $Area_Mapping_Data);

            if ($insert) {
                return array(
                    'status' => 'success',
                    'title'  => 'Success!',
                    'message' => 'Area details updated successfully.'
                );
            } else {
                return array(
                    'status' => 'error',
                    'title'  => 'Error!',
                    'message' => 'Failed to update bus details. Please try again.'
                );
            }
        } else {

            return 0;
        }
    }


    public function Area_List()
    {


        $Sql = "SELECT Route_ID,Route,Area,Area_ID FROM Area_Mst";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Area_Details($CompanyCode, $LocationCode, $Login_User, $Route)
    {

        $Sql = "SELECT Area FROM Area_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Route = '$Route'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


    public function Bus_Mapping_Save($CompanyCode, $LocationCode, $Login_User)
    {
        $From_Route = $this->input->post('From_Route');
        $To_Route   = $this->input->post('To_Route');
        $Bus_Number   = $this->input->post('Bus_Name');
        $Area_Data  = $this->input->post('Area');

        $this->db->select('Mapping_ID');
        $this->db->from('Bus_Mapping_Mst');
        $this->db->order_by('Mapping_ID', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();
        $row = $query->row();

        $Sql = "SELECT * FROM Bus_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Bus_Number = '$Bus_Number'";
        $Query = $this->db->Query($Sql);

        $Bus_Data = $Query->row();
        $Bus_ID = $Bus_Data->BusID;
        $Bus_Registration_Number = $Bus_Data->Bus_Registration_Number;

        if ($row && !empty($row->Mapping_ID)) {
            $Mapping_ID = $row->Mapping_ID + 1;
        } else {
            $Mapping_ID = 20251001;
        }

        foreach ($Area_Data as $Area) {
            $Mapping_Data = [
                'Ccode'       => $CompanyCode,
                'Lcode'       => $LocationCode,
                'Mapping_ID'  => $Mapping_ID,
                'Bus_ID' => $Bus_ID,
                'Bus_number' => $Bus_Number,
                'Bus_Name'    => $Bus_Registration_Number,
                'From_Route'  => $From_Route,
                'To_Route'    => $To_Route,
                'Area'        => $Area,
                'Status' => 'Yes',
                'CreatedBy'   => $Login_User,
                'CreatedTime' => date('Y-m-d H:i:s')
            ];

            $Insert = $this->db->insert('Bus_Mapping_Mst', $Mapping_Data);
        }

        if ($Insert) {
            return array(
                'status' => 'success',
                'title'  => 'Success!',
                'message' => 'Bus Mapping details updated successfully.'
            );
        } else {
            return array(
                'status' => 'error',
                'title'  => 'Error!',
                'message' => 'Failed to update bus details. Please try again.'
            );
        }
    }


    public function Mapping_Routes($CompanyCode, $LocationCode, $Login_User)
    {

        $Sql = "SELECT DISTINCT Mapping_ID, From_Route,To_Route FROM Bus_Mapping_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }

    public function Mapping_Area($CompanyCode, $LocationCode, $Login_User, $Mapping_Route){

        $Sql = "SELECT DISTINCT Area FROM Bus_Mapping_Mst WHERE Ccode = '$CompanyCode' AND Lcode = '$LocationCode' AND Mapping_ID = '$Mapping_Route'";
        $Query = $this->db->query($Sql);

        if ($Query->num_rows() > 0) {

            return $Query->result();
        } else {

            return 0;
        }
    }


public function Student_Bus_Mapping_Save($CompanyCode, $LocationCode, $Login_User, $Mapping_Route, $Mapping_Area)
{

    $Sql = "SELECT * FROM Student_Mst 
            WHERE Ccode = '$CompanyCode' 
            AND Lcode = '$LocationCode' 
            AND Area = '$Mapping_Area' 
            AND Status = 'Yes'";
    $Query = $this->db->query($Sql);

    if ($Query->num_rows() > 0) {

        $Sql_Mapping = "SELECT * FROM Bus_Mapping_Mst 
                        WHERE Ccode = '$CompanyCode' 
                        AND Lcode = '$LocationCode' 
                        AND Mapping_ID = '$Mapping_Route' 
                        AND Status = 'Yes'";
        $Query_Mapping = $this->db->query($Sql_Mapping);

        if ($Query_Mapping->num_rows() > 0) {

            $Mapping_Data = $Query_Mapping->row();
            $Bus_Number = $Mapping_Data->Bus_Number;

            $Sql_Update = "UPDATE Student_Mst 
                           SET Bus_Number = '$Bus_Number', 
                               Bus_Status = 'Yes' 
                           WHERE Ccode = '$CompanyCode' 
                           AND Lcode = '$LocationCode'
                           AND Area = '$Mapping_Area' 
                           AND Status = 'Yes'";

            $Query_Update = $this->db->query($Sql_Update);

            return array(
                'status' => 'success',
                'title'  => 'Success!',
                'message' => 'Student Bus Mapping details updated successfully.'
            );

        } else {
            return array(
                'status' => 'error',
                'title'  => 'Error!',
                'message' => 'Failed to update bus details. Please try again.'
            );
        }

    } else {
       return array(
                'status' => 'error',
                'title'  => 'Error!',
                'message' => 'This route students not found. Please try again.'
            );
    }
}

}
