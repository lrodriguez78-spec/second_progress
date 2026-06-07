<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    // =========================
    // ROLE SELECTION
    // =========================
    public function selectRole()
    {
        $this->load->view('select_role');
    }

    public function confirmRole()
    {
        $role = $this->input->post('role');

        if ($role == 'student') {
            redirect('login');
        } elseif ($role == 'committee') {
            redirect('committee/login');
        } elseif ($role == 'admin') {
            redirect('admin/login');
        } elseif ($role == 'candidate') {
            redirect('candidate/login');
        } else {
            redirect('selectRole');
        }
    }

    // =========================
    // REGISTER PAGE
    // =========================
    public function register()
    {
        $this->load->view('register');
    }

    // =========================
    // REGISTER USER (STEP 1)
    // =========================
    public function register_user()
{
    $this->load->library('form_validation');

    $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('register');
        return;
    }

    $email = trim($this->input->post('email'));

    // 🔥 DEBUG (optional but useful)
    log_message('error', 'REGISTER EMAIL: ' . $email);

    $this->session->set_userdata([
        'first_name'  => $this->input->post('first_name'),
        'middle_name' => $this->input->post('middle_name'),
        'last_name'   => $this->input->post('last_name'),
        'suffix'      => $this->input->post('suffix'),
        'email'       => $email,
        'student_id'  => $this->input->post('student_id'),
        'department'  => $this->input->post('department'),
        'password'    => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
    ]);

    redirect('auth/send_otp');
}

    // =========================
    // SEND REGISTRATION OTP
    // =========================
    public function send_otp()
{
    $email = $this->session->userdata('email');

    // ❌ STOP if empty
    if (empty($email)) {
        echo "<h3 style='color:red;'>ERROR: Email is NOT in session</h3>";
        echo "<p>Registration step failed. Please go back and register again.</p>";

        echo "<pre>";
        print_r($this->session->userdata());
        echo "</pre>";
        return;
    }

    $otp = rand(100000, 999999);
    $this->session->set_userdata('otp', $otp);

    $this->load->library('email');

    $this->email->from('lrodriguez78@adssu.edu.ph', 'ADSSU System');
    $this->email->to($email);
    $this->email->subject('OTP Verification');

    $this->email->message("
        <h3>Registration OTP</h3>
        <h1>$otp</h1>
    ");

    if ($this->email->send()) {
        redirect('auth/otp_page');
    } else {
        echo $this->email->print_debugger();
    }
}

    // =========================
    // OTP PAGE (REGISTRATION)
    // =========================
    public function otp_page()
    {
        $this->load->view('otp_verify');
    }

    // =========================
    // VERIFY REGISTRATION OTP
    // =========================
    public function verify_otp()
    {
        $input_otp = $this->input->post('otp');
        $session_otp = $this->session->userdata('otp');

        if ($input_otp == $session_otp) {

            // CHECK DUPLICATE EMAIL
            $email = $this->session->userdata('email');

            $existing = $this->db->get_where('users', [
                'email' => $email
            ])->row();

            if ($existing) {
                $this->session->set_flashdata('error', 'Email already registered. Please login.');
                redirect('login');
                return;
            }

            // INSERT USER
            $data = [
                'first_name' => $this->session->userdata('first_name'),
                'middle_name' => $this->session->userdata('middle_name'),
                'last_name'  => $this->session->userdata('last_name'),
                'suffix'     => $this->session->userdata('suffix'),
                'email'      => $email,
                'student_id' => $this->session->userdata('student_id'),
                'department' => $this->session->userdata('department'),
                'password'   => $this->session->userdata('password'),
                'role'       => 'student'
            ];

            $this->db->insert('users', $data);

            $this->session->unset_userdata([
                'otp',
                'first_name',
                'middle_name',
                'last_name',
                'suffix',
                'email',
                'student_id',
                'department',
                'password'
            ]);

            $this->session->set_flashdata('success', 'Account created! Please login.');
            redirect('login');

        } else {
            $this->session->set_flashdata('error', 'Invalid OTP');
            redirect('auth/otp_page');
        }
    }

    // =========================
    // LOGIN PAGE
    // =========================
    public function login()
    {
        $this->load->view('login');
    }

    // =========================
    // LOGIN STEP 1 (AUTH + SEND OTP)
    // =========================
public function authenticate()
{
    $login = trim($this->input->post('login'));
    $password = $this->input->post('password');

    $user = $this->db
        ->where('email', $login)
        ->or_where('student_id', $login)
        ->get('users')
        ->row();

    if (!$user) {
        echo json_encode([
            'success' => false,
            'message' => 'User not found'
        ]);
        return;
    }

    if (!password_verify($password, $user->password)) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid password'
        ]);
        return;
    }

    // SAVE TEMP SESSION
    $this->session->set_userdata([
        'login_user_id' => $user->id,
        'login_email'   => $user->email
    ]);

    // GENERATE OTP
    $otp = rand(100000, 999999);
    $this->session->set_userdata('login_otp', $otp);

    // SEND EMAIL
    $this->load->library('email');

    $this->email->from('lrodriguez78@adssu.edu.ph', 'ADSSU System');
    $this->email->to($user->email);
    $this->email->subject('Login OTP');

    $this->email->message("Your OTP is: $otp");

    if (!$this->email->send()) {
        echo json_encode([
            'success' => false,
            'message' => $this->email->print_debugger()
        ]);
        return;
    }

    // 🔥 IMPORTANT FIX HERE
    echo json_encode([
        'success' => true,
        'otp_required' => true,
        'redirect' => site_url('auth/login_otp_page') // ADD THIS
    ]);
}
    // =========================
    // LOGIN OTP PAGE
    // =========================
    public function login_otp_page()
    {
        $this->load->view('login_otp_verify');
    }

    // =========================
    // VERIFY LOGIN OTP
    // =========================
    public function verify_login_otp()
{
    $input_otp = $this->input->post('otp_code');
    $session_otp = $this->session->userdata('login_otp');

    if ($input_otp != $session_otp) {

        echo json_encode([
            'success' => false,
            'message' => 'Invalid OTP'
        ]);
        return;
    }

    $user_id = $this->session->userdata('login_user_id');

    $user = $this->db->get_where('users', [
        'id' => $user_id
    ])->row();

    if (!$user) {
        echo json_encode([
            'success' => false,
            'message' => 'User not found'
        ]);
        return;
    }

    // Final login session
    $this->session->set_userdata([
        'user_id'   => $user->id,
        'email'     => $user->email,
        'role'      => $user->role,
        'logged_in' => true
    ]);

    // Remove temporary session
    $this->session->unset_userdata([
        'login_otp',
        'login_user_id',
        'login_email'
    ]);

    echo json_encode([
        'success' => true,
        'redirect' => site_url('student/dashboard')
    ]);
}

    // =========================
    // DASHBOARD
    // =========================
   public function dashboard()
{
    if (!$this->session->userdata('logged_in')) {
        redirect('login');
    }

    $this->load->view('student/dashboard');
}
}