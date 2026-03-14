<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Sso extends CI_Controller
{
    private $secret_key = "MY_SUPER_SECRET_KEY";

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function LoginToPackage()
    {
        $session = $this->session->userdata('sess_array');

        if (!$session) {
            redirect(site_url());
        }

        $payload = [
            "username" => $session['UserName'],
            "role"     => $session['UserRole'],
            "exp"      => time() + 30
        ];

        // print_r($payload);exit;

        $token = base64_encode(json_encode($payload));
        $sig   = hash_hmac('sha256', $token, $this->secret_key);

        redirect("https://application.annaiveilankannis.com/Auth/SsoLogin?token=$token&sig=$sig");
    }
}
