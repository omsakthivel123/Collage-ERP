<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class Route extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper('url');
        $this->load->helper('form');
        $this->load->helper('file');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->database();
        $this->load->model('IT_Model');
        $this->load->model('Route_Model');
        $this->data['Campus_Details'] = $this->IT_Model->Campus_Details();
    }


    public function index()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Bus_Details'] = $Bus_Details = $this->Route_Model->Bus_Details($CompanyCode, $LocationCode);



            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Route_Management/Bus_List', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Add_New_Bus()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Add New Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Sql = "SELECT TOP 1 BusID FROM Bus_Mst ORDER BY BusID DESC";
            $Query = $this->db->query($Sql);

            if ($Query->num_rows() > 0) {
                $Last_ID = (int)$Query->row()->BusID;
                $New_ID = $Last_ID + 1;
            } else {
                $New_ID = 1001;
            }

            $this->data['Bus_ID'] = $New_ID;

            $this->data['Bus_Details'] = $Bus_Details = $this->Route_Model->Bus_Details($CompanyCode, $LocationCode);



            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Route_Management/Add_New_Bus', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Reg_New_Bus()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) && $Session['IsOnLogin'] === TRUE) {

            $CompanyCode  = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Login_User   = $Session['UserRole'];

            if ($this->input->post()) {

                $Reg_New_Bus = $this->Route_Model->Reg_New_Bus($CompanyCode, $LocationCode, $Login_User);

                if ($Reg_New_Bus == 1) {

                    $this->session->set_flashdata('success', 'Bus details added successfully.');
                } elseif ($Reg_New_Bus == 0) {

                    $this->session->set_flashdata('error', 'Bus details could not be added. Please try again.');
                } elseif ($Reg_New_Bus == 2) {

                    $this->session->set_flashdata('error', 'Duplicate Bus ID! The Bus ID already exists.');
                }
            }

            redirect('Route/Add_New_Bus');
        } else {

            redirect(base_url());
        }
    }


    public function Bus_Profile()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];
            $Bus_ID = $this->uri->segment(3);

            $this->data['Bus_Details'] = $Bus_Details = $this->Route_Model->Get_Bus_Details($CompanyCode, $LocationCode, $Bus_ID);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Route_Management/Bus_Profile', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Update_Bus_Details()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Update_Bus_Details'] = $Update_Bus_Details = $this->Route_Model->Update_Bus_Details($CompanyCode, $LocationCode, $Login_User);

            if ($Update_Bus_Details['status'] == 'success') {
                $this->session->set_flashdata('success', $Update_Bus_Details['message']);
            } else {
                $this->session->set_flashdata('error', $Update_Bus_Details['message']);
            }

            redirect('Route/Bus_Profile/' . $this->input->post('Bus_ID'));
        } else {

            redirect(base_url());
        }
    }

    public function Mapping()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Bus_Mapping_Details'] = $Bus_Mapping_Details = $this->Route_Model->Bus_Mapping_Details($CompanyCode, $LocationCode);

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Route_Management/Bus_Mapping', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Route_Details()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Route_Details'] = $Route_Details = $this->Route_Model->Route_Details($CompanyCode, $LocationCode);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Bus_Details()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Bus_Details'] = $Bus_Details = $this->Route_Model->Bus_Details($CompanyCode, $LocationCode);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }

    public function Area_Mapping()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Area_Details'] = $Area_Details = $this->Route_Model->Area_List();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Route_Management/Area_Mapping', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Area_Mapping_Save()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Area_Mapping_Save'] = $Area_Mapping_Save = $this->Route_Model->Area_Mapping_Save($CompanyCode, $LocationCode, $Login_User);


            if ($Area_Mapping_Save['status'] == 'success') {
                $this->session->set_flashdata('success', $Area_Mapping_Save['message']);
            } else {
                $this->session->set_flashdata('error', $Area_Mapping_Save['message']);
            }


            redirect('Route/Area_Mapping');
        } else {

            redirect(base_url());
        }
    }


    public function Area_Details()
    {


        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Route = $this->input->post('Route');

            $this->data['Area_Details'] = $Area_Details = $this->Route_Model->Area_Details($CompanyCode, $LocationCode, $Login_User, $Route);
            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Bus_Mapping_Save()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Bus_Mapping_Save'] = $Bus_Mapping_Save = $this->Route_Model->Bus_Mapping_Save($CompanyCode, $LocationCode, $Login_User);
            if ($Bus_Mapping_Save['status'] == 'success') {
                $this->session->set_flashdata('success', $Bus_Mapping_Save['message']);
            } else {
                $this->session->set_flashdata('error', $Bus_Mapping_Save['message']);
            }

            redirect('Route/Mapping');
        } else {

            redirect(base_url());
        }
    }


    public function Student_Bus_Mapping()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Area_Details'] = $Area_Details = $this->Route_Model->Area_List();

            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Route_Management/Student_Bus_Mapping', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }


    public function Mapping_Routes()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Mapping_Routes'] = $Mapping_Routes = $this->Route_Model->Mapping_Routes($CompanyCode, $LocationCode, $Login_User);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Mapping_Area()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Mapping_Route = $this->input->post('Mapping_Route');

            $this->data['Mapping_Area'] = $Mapping_Area = $this->Route_Model->Mapping_Area($CompanyCode, $LocationCode, $Login_User, $Mapping_Route);

            echo json_encode($this->data);
        } else {

            redirect(base_url());
        }
    }


    public function Student_Bus_Mapping_Save()
    {

        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Bus Master Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode = $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $Mapping_Route = $this->input->post('Mapping_Route');
            $Mapping_Area = $this->input->post('Mapping_Area');

            $this->data['Student_Bus_Mapping_Save'] = $Student_Bus_Mapping_Save = $this->Route_Model->Student_Bus_Mapping_Save($CompanyCode, $LocationCode, $Login_User, $Mapping_Route, $Mapping_Area);

            if ($Student_Bus_Mapping_Save['status'] == 'success') {
                $this->session->set_flashdata('success', $Student_Bus_Mapping_Save['message']);
            } else {
                $this->session->set_flashdata('error', $Student_Bus_Mapping_Save['message']);
            }

            redirect('Route/Student_Bus_Mapping');
        } else {

            redirect(base_url());
        }
    }
}
