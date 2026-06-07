<!DOCTYPE html>
<html>
<head>
    <title>OTP Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

   <style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#0c2f4f,#1f6ea9);
}

/* OTP Modal */
.card{
    width:340px;
    background:#fff;
    border:none;
    border-radius:14px;
    padding:30px 25px;
    text-align:center;
    box-shadow:0 15px 40px rgba(0,0,0,.25);
    position:relative;
}

/* Close button */
.card::after{
    content:"×";
    position:absolute;
    top:12px;
    right:15px;
    color:#aaa;
    font-size:18px;
    cursor:pointer;
}

/* Shield Icon */
.card::before{
    content:"🛡️";
    display:block;
    font-size:24px;
    margin-bottom:8px;
}

/* Heading */
.card h4{
    font-size:26px;
    font-weight:700;
    color:#333;
    margin-bottom:10px;
}

/* Description */
.card p{
    color:#777;
    font-size:12px;
    line-height:1.5;
    margin-bottom:18px;
}

/* OTP Input */
.form-control{
    height:20px;
    border:2px solid #e5e5e5;
    border-radius:8px;
    text-align:center;
    font-size:18px;
    box-shadow:none;
    margin-bottom:15px;
}
.otp-box{
    width:35px;
    height:40px;
    border:2px solid #e5e5e5;
    border-radius:6px;
    text-align:center;
    font-size:18px;
}

.otp-box:first-child{
    border-color:#47a9e8;
}

.form-control:focus{
    border-color:#47a9e8;
    box-shadow:none;
}

/* Button */
.btn-primary{
    background:#2d98e6;
    border:none;
    border-radius:5px;
    height:42px;
    font-weight:600;
    font-size:14px;
}

.btn-primary:hover{
    background:#2489d3;
}

/* Resend Link */
a{
    color:#2d98e6;
    text-decoration:none;
    font-size:13px;
    font-weight:600;
}

a:hover{
    text-decoration:none;
}

/* Alert */
.alert{
    font-size:13px;
    border-radius:6px;
}
</style>
</head>
<body>

<div class="card text-center">

    <h4>Enter OTP Code</h4>
    <p>We've sent a 6-digit code to your email address. Please enter it below.</p>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('auth/verify_otp') ?>">

    <input type="hidden"
        name="<?= $this->security->get_csrf_token_name(); ?>"
        value="<?= $this->security->get_csrf_hash(); ?>">

    <div class="d-flex justify-content-center gap-2 mb-3">
    <input type="text" maxlength="1" class="otp-box">
    <input type="text" maxlength="1" class="otp-box">
    <input type="text" maxlength="1" class="otp-box">
    <input type="text" maxlength="1" class="otp-box">
    <input type="text" maxlength="1" class="otp-box">
    <input type="text" maxlength="1" class="otp-box">
</div>

<input type="hidden" name="otp" id="otp">

    <button type="submit" class="btn btn-primary w-100">
        Verify & Register
    </button>

</form>

    <a href="<?= site_url('auth/resend_otp') ?>" class="d-block mt-3">
        Didn't receive code? Resend
    </a>

</div>
<script>
const boxes = document.querySelectorAll('.otp-box');
const hidden = document.getElementById('otp');

boxes.forEach((box,index)=>{
    box.addEventListener('input',()=>{
        if(box.value.length===1 && index<boxes.length-1){
            boxes[index+1].focus();
        }
        hidden.value = [...boxes].map(b=>b.value).join('');
    });
});
</script>

</body>
</html>