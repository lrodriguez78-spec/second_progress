<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|------------------------------------------------------
| DEFAULT CONTROLLER (LANDING PAGE)
|------------------------------------------------------
*/
$route['default_controller'] = 'landing';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

/*
|------------------------------------------------------
| AUTH ROUTES
|------------------------------------------------------
*/
$route['select-role'] = 'auth/selectRole';
$route['confirm-role'] = 'auth/confirmRole';

/*
|------------------------------------------------------
| REGISTER FLOW
|------------------------------------------------------
*/
$route['register'] = 'auth/register';
$route['register-user'] = 'auth/register_user';

$route['auth/send_otp'] = 'auth/send_otp';
$route['auth/otp_page'] = 'auth/otp_page';
$route['auth/verify_otp'] = 'auth/verify_otp';

/*
|------------------------------------------------------
| LOGIN FLOW
|------------------------------------------------------
*/
$route['login'] = 'auth/login';
$route['auth/authenticate'] = 'auth/authenticate';

$route['auth/login_otp_page'] = 'auth/login_otp_page';
$route['auth/verify_login_otp'] = 'auth/verify_login_otp';

/*
|------------------------------------------------------
| DASHBOARD
|------------------------------------------------------
*/
$route['student/dashboard'] = 'auth/dashboard';

/*
|------------------------------------------------------
| OTHER MODULES
|------------------------------------------------------
*/
$route['elections'] = 'elections';

/*
|------------------------------------------------------
| LANDING ACTION
|------------------------------------------------------
*/
$route['vote-now'] = 'auth/login';