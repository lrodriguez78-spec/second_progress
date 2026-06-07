<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - ADSSU Voting System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
body {
    background: linear-gradient(135deg, #2c3e50, #3498db);
    min-height: 100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family: Arial;
}

/* MAIN CARD */
.container-box {
    background:white;
    width:900px;
    display:grid;
    grid-template-columns: 1fr 1fr;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 20px 60px rgba(0,0,0,.3);
}

/* LEFT SIDE */
.left {
    background:#3498db;
    color:white;
    padding:40px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    position:relative;
    text-align:center;
    overflow:hidden;
}

/* ICON */
.icon-big {
    font-size:130px;
    margin-bottom:15px;
}

/* 🔵 UPDATED CIRCLES (ONLY CHANGE) */
.left::before {
    content:"";
    position:absolute;
    width:350px;
    height:350px;
    background:rgba(255,255,255,0.15);
    border-radius:50%;
    top:-80px;
    right:-80px;
}

.left::after {
    content:"";
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(255,255,255,0.10);
    border-radius:50%;
    bottom:-90px;
    left:-90px;
}

/* RIGHT SIDE */
.right {
    padding:40px;
}

input, select {
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border:1px solid #ddd;
    border-radius:8px;
}

.btn-primary {
    width:100%;
    padding:10px;
}

.link {
    text-align:center;
    margin-top:10px;
}
</style>
</head>

<body>

<div class="container-box">

    <!-- LEFT SIDE -->
    <div class="left">

        <div class="icon-big">
            <i class="bi bi-person-plus-fill"></i>
        </div>

        <h2>Join ADSSU</h2>

        <p>
            Create your account to participate in student elections and cast your vote securely.
        </p>

    </div>

    <!-- RIGHT SIDE -->
    <div class="right">

        <h4>Register Account</h4>
        <p>Fill in your details to create a new account</p>

        <!-- ERROR -->
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?php echo $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <!-- FORM -->
        <form method="post" action="<?= site_url('register-user') ?>">

            <input type="hidden"
                name="<?= $this->security->get_csrf_token_name(); ?>"
                value="<?= $this->security->get_csrf_hash(); ?>">

            <input type="text" name="first_name" placeholder="First Name">
            <input type="text" name="middle_name" placeholder="Middle Name">
            <input type="text" name="last_name" placeholder="Last Name">
            <input type="text" name="suffix" placeholder="Suffix">

            <input type="email" name="email" placeholder="Email">
            <input type="text" name="student_id" placeholder="Student ID">

            <select name="department">
                <option value="">-- Select Department --</option>
                <option>BSIT</option>
                <option>BSCS</option>
                <option>BSED</option>
            </select>

            <input type="password" name="password" placeholder="Password (min 6 chars)">
            <input type="password" name="confirm_password" placeholder="Confirm Password">

            <button type="submit" class="btn btn-primary">
                Create Account
            </button>

        </form>

        <div class="link">
            <p>or</p>

            <button class="btn btn-outline-danger w-100">
                <i class="bi bi-google"></i> Sign up with Google
            </button>

            <p style="margin-top:10px;">
                Already have an account?
                <a href="<?= site_url('login') ?>">Login here</a>
            </p>
        </div>

    </div>

</div>

</body>
</html>