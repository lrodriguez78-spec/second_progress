<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['protocol']  = 'smtp';
$config['smtp_host'] = 'smtp.gmail.com';
$config['smtp_port'] = 587;
$config['smtp_user'] = 'lrodriguez78@adssu.edu.ph'; // change this
$config['smtp_pass'] = 'kjbr pdrz qwes oomo';    // IMPORTANT (not your real password)
$config['smtp_crypto'] = 'tls';
$config['mailtype'] = 'html';
$config['charset']  = 'utf-8';
$config['newline']  = "\r\n";
$config['crlf']     = "\r\n";
$config['wordwrap'] = TRUE;
$config['smtp_timeout'] = 30;