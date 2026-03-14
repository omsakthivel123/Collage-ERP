<?php if (! defined('BASEPATH')) exit('No direct script access allowed');


class Transfer extends CI_Controller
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
        $this->data['Campus_Details'] = $this->IT_Model->Campus_Details();
        $this->load->model('Master_Model');
        $this->load->model('Transfer_Model');
    }

    public function Master()
    {
        $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = 'School - Master Update Page';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];


            $this->load->view('Layout/Header', $this->data);
            $this->load->view('Layout/Sidebar');
            $this->load->view('Transfer/Master_Update', $this->data);
            $this->load->view('Layout/footer');
        } else {

            redirect(base_url());
        }
    }

    public function Master_Details(){

         $Session = $this->session->userdata('sess_array');
        if (!empty($Session) && isset($Session['IsOnLogin']) &&  $Session['IsOnLogin'] === TRUE) {

            $this->data['Page_Title'] = $Page_Title = '';
            $this->data['Login_User'] = $Login_User = $Session['UserRole'];

            $CompanyCode =  $Session['Ccode'];
            $LocationCode = $Session['Lcode'];

            $this->data['Master_Details'] = $Master_Details = $this->Transfer_Model->Master_Details($CompanyCode, $LocationCode, $Login_User);
            echo json_encode($this->data);

        
        } else {

            redirect(base_url());
        }

    }

}