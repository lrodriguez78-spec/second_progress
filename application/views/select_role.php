<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Your Role</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#17324d,#3ea0f5);
        }

        .role-container{
            background:#fff;
            width:900px;
            max-width:95%;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,.2);
        }

        .role-card{
            border:2px solid transparent;
            border-radius:15px;
            padding:25px 15px;
            text-align:center;
            cursor:pointer;
            transition:.3s;
            background:#f8f9fa;
            height:100%;
        }

        .role-card:hover{
            transform:translateY(-5px);
            border-color:#3498db;
        }

        .role-card.selected{
            border-color:#3498db;
            background:#eef7ff;
        }

        .role-card i{
            font-size:45px;
            color:#3498db;
            margin-bottom:15px;
        }

        .role-card h5{
            font-weight:600;
        }

        .confirm-btn{
            width:220px;
            border-radius:30px;
        }

        input[type=radio]{
            display:none;
        }
    </style>
</head>
<body>

<div class="role-container">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Select Your Role</h1>
        <p class="text-muted">
            Choose your role to access the ADSSU Election System
        </p>
    </div>

    <form action="<?= site_url('confirm-role') ?>" method="post">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
       value="<?= $this->security->get_csrf_hash(); ?>">

        <div class="row g-3">

            <div class="col-md-3">
                <label class="role-card w-100">
                    <input type="radio" name="role" value="student" required>
                    <i class="bi bi-mortarboard"></i>
                    <h5>Student</h5>
                    <small class="text-muted">
                        Cast your vote and participate in elections
                    </small>
                </label>
            </div>

            <div class="col-md-3">
                <label class="role-card w-100">
                    <input type="radio" name="role" value="committee">
                    <i class="bi bi-people"></i>
                    <h5>Committee</h5>
                    <small class="text-muted">
                        Monitor elections and manage voting process
                    </small>
                </label>
            </div>

            <div class="col-md-3">
                <label class="role-card w-100">
                    <input type="radio" name="role" value="admin">
                    <i class="bi bi-shield-lock"></i>
                    <h5>Admin</h5>
                    <small class="text-muted">
                        Manage system and oversee operations
                    </small>
                </label>
            </div>

            <div class="col-md-3">
                <label class="role-card w-100">
                    <input type="radio" name="role" value="candidate">
                    <i class="bi bi-person-badge"></i>
                    <h5>Candidate</h5>
                    <small class="text-muted">
                        Register and manage your candidacy
                    </small>
                </label>
            </div>

        </div>

        <div class="text-center mt-5">
            <button type="submit" class="btn btn-primary confirm-btn">
                <i class="bi bi-check-circle"></i>
                Confirm Role
            </button>
        </div>

    </form>

</div>

<script>
document.querySelectorAll('.role-card').forEach(card=>{
    card.addEventListener('click',function(){
        document.querySelectorAll('.role-card')
            .forEach(c=>c.classList.remove('selected'));

        this.classList.add('selected');
    });
});
</script>

</body>
</html>