<?php

if (! defined('BASEPATH')) exit('No direct script access allowed');


class  Authentication_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // public function Verify_Login($UserName, $Password, $UserRole)
    // {

    //     $Sql = "SELECT * FROM Login_Mst WHERE UserID = '$UserName' AND Password = '$Password' AND  UserRole = '$UserRole' AND Status = 'Yes'";
    //     $Query = $this->db->query($Sql);


    //     if ($Query->num_rows() > 0) {

    //         $Login_Details = $Query->row();

    //         $Stored_Password = $Login_Details->Password;

    //         if ($Stored_Password == $Password) {

    //             return 1;

    //         } else {

    //             return 2;
    //         }
    //     } else {

    //         return 0;
    //     }
    // }


    public function Verify_Login($UserName, $Password)
{
    $Sql = "SELECT * FROM Login_Mst 
            WHERE UserID = '$UserName' 
            AND Password = '$Password' 
            AND Status = 'Yes'";

    $Query = $this->db->query($Sql);

    if ($Query->num_rows() > 0) {

        $Login_Details = $Query->row();

        $Stored_Password = $Login_Details->Password;

        if ($Stored_Password == $Password) {
            return 1;
        } else {
            return 2;
        }

    } else {
        return 0;
    }
}



  public function Login_Details_By_User($UserName, $Password)
{
    $Sql = "SELECT * FROM Login_Mst 
            WHERE UserID = '$UserName' 
            AND Password = '$Password' 
            AND Status = 'Yes'";

    $Query = $this->db->query($Sql);

    if ($Query->num_rows() > 0) {
        return $Query->result();   // ✅ RETURN ALL ROWS
    } else {
        return false;
    }
}

 public function Get_Institution()
    {
        $sql = "SELECT * FROM Institution_Mst";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function Get_Institution_By_Lcode($Lcode)
{
    return $this->db
        ->where('Lcode', $Lcode)
        ->get('Institution_Mst')
        ->row();
}

}
