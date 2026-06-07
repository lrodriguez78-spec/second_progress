<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Otp_email {

    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->library('email');
    }

    public function send_otp($email, $otp)
    {
        $this->CI->email->from('yourgmail@gmail.com', 'ADSSU Election System');
        $this->CI->email->to($email);

        $this->CI->email->subject('Your OTP Verification Code');

        $message = "
            <h3>ADSSU Election System</h3>
            <p>Your OTP code is:</p>
            <h2 style='color:#3498db;'>$otp</h2>
            <p>This code will expire soon.</p>
        ";

        $this->CI->email->message($message);

        return $this->CI->email->send();
    }
}