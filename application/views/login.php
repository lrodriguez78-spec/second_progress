<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ADSSU Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script defer src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    <style>
        :root {
            --primary-color: #2c3e50;
            --accent-color: #3498db;
            --light-bg: #ecf0f1;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-container {
            background: white;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 900px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .login-left {
            background: linear-gradient(135deg, var(--accent-color) 0%, #2980b9 100%);
            padding: 4rem 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }

        .login-left::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            bottom: -80px;
            left: -80px;
        }

        .login-illustration {
            font-size: 120px;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        .login-left h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .login-left p {
            font-size: 1rem;
            text-align: center;
            opacity: 0.95;
            position: relative;
            z-index: 1;
            line-height: 1.6;
        }

        .login-right {
            padding: 4rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header {
            margin-bottom: 1.25rem;
        }

        .login-header h1 {
            font-size: 1.8rem;
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: #666;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-group input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .role-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--accent-color), #2980b9);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
            width: 100%;
            text-align: center;
        }

        .login-btn {
            background: linear-gradient(135deg, var(--accent-color), #2980b9);
            color: white;
            border: none;
            padding: 0.85rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(52, 152, 219, 0.3);
        }

        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e0e0e0;
        }

        .login-footer p {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        .login-footer a {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .login-footer a:hover {
            color: #2980b9;
        }

        .error-message {
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }

        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .login-left {
                padding: 2rem;
                min-height: 250px;
            }

            .login-left h2 {
                font-size: 1.5rem;
            }

            .login-right {
                padding: 2rem;
            }

            .login-illustration {
                font-size: 80px;
                margin-bottom: 1rem;
            }
        }

        .google-btn {
            width: 100%;
            padding: 0.75rem 2rem;
            border: 2px solid #e0e0e0;
            background: white;
            color: #444;
            font-size: 0.95rem;
            font-weight: 600;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .google-btn:hover {
            border-color: #db4437;
            background: #fafafa;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(219, 68, 55, 0.15);
        }

        .divider {
            text-align: center;
            margin: 1rem 0;
            position: relative;
            color: #999;
            font-size: 0.9rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 45%;
            height: 1px;
            background: #e0e0e0;
        }

        .divider::before {
            left: 0;
        }

        .divider::after {
            right: 0;
        }

        .input-icon-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            font-size: 1rem;
            pointer-events: none;
        }

        .input-icon-wrap input {
            padding-left: 2.5rem;
        }

        .input-icon-wrap.password-wrap input {
            padding-right: 2.75rem;
        }

        .password-toggle {
            position: absolute;
            right: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #777;
            font-size: 1.1rem;
            line-height: 1;
            padding: 0.25rem;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .password-toggle:hover,
        .password-toggle:focus {
            color: var(--accent-color);
            outline: none;
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
            font-size: 0.9rem;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: #555;
            cursor: pointer;
            margin: 0;
            font-weight: 400;
        }

        .remember-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: var(--accent-color);
            cursor: pointer;
        }

        .forgot-link {
            color: var(--accent-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .forgot-link:hover {
            color: #2980b9;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Section -->
        <div class="login-left">
            <div class="login-illustration">
                <?php 
                    $selectedRole = in_array(($role ?? ''), ['student', 'committee', 'candidate', 'admin'], true) ? $role : null;
                    $displayRole = $selectedRole ?? 'account';
                    $icons = [
                        'student' => '<i class="bi bi-mortarboard"></i>',
                        'committee' => '<i class="bi bi-people"></i>',
                        'candidate' => '<i class="bi bi-person-badge"></i>',
                        'admin' => '<i class="bi bi-shield-lock"></i>',
                        'account' => '<i class="bi bi-person-circle"></i>',
                    ];
                    echo $icons[$displayRole] ?? $icons['account'];
                ?>
            </div>
            <h2>ADSSU Election System</h2>
            <p>Secure and transparent voting platform for ADSSU students. Cast your vote with confidence.</p>
        </div>

        <!-- Right Section -->
        <div class="login-right">
            <div class="login-header">
                <h1>Log In</h1>
                <p>Enter your credentials to access your account</p>
            </div>

            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
        <?= $this->session->flashdata('error'); ?>
    </div>
<?php endif; ?>

            <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <?= $this->session->flashdata('success'); ?>
    </div>
<?php endif; ?>

            <?php if ($this->session->flashdata('info')): ?>
    <div class="alert alert-info">
        <?= $this->session->flashdata('info'); ?>
    </div>
<?php endif; ?>

            <?php if (!empty($selectedRole)): ?>
                <div class="role-badge">
                    <i class="bi bi-check-circle me-2"></i>Role: <span class="text-capitalize"><?= ucfirst($selectedRole) ?></span>
                </div>
            <?php endif; ?>

            <button type="button" class="google-btn" onclick="handleGoogleSignIn('<?= htmlspecialchars($selectedRole ?? '', ENT_QUOTES, 'UTF-8') ?>')">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" width="20" height="20">
                    <path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.1 7.9 2.9l5.7-5.7C34.5 6.5 29.5 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20c11 0 20-9 20-20 0-1.3-.1-2.7-.4-3.9z"/>
                    <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.6 16 19 13 24 13c3.1 0 5.8 1.1 7.9 2.9l5.7-5.7C34.5 6.5 29.5 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
                    <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.3 35.3 26.8 36 24 36c-5.3 0-9.7-3.3-11.3-8H6.2C9.6 35.5 16.3 44 24 44z"/>
                    <path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.3-2.3 4.3-4.2 5.6l6.2 5.2C41.5 35.3 44 30 44 24c0-1.3-.1-2.7-.4-3.9z"/>
                </svg>
                Sign in with Google
            </button>

            <div class="divider">or</div>

            <form id="loginForm" method="post" action="<?= site_url('auth/authenticate') ?>">

    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
           value="<?= $this->security->get_csrf_hash(); ?>">

    <?php if (!empty($selectedRole)): ?>
        <input type="hidden" name="role" value="<?= htmlspecialchars($selectedRole, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>

                <div class="form-group">
                    <label for="login">Email Address or Student ID</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-person-vcard input-icon"></i>
                       <input type="text" id="login" name="login"
placeholder="your@email.com or M25-01-0014"
       value="<?= set_value('login') ?>" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-icon-wrap password-wrap">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        <button type="button" class="password-toggle" id="togglePassword" aria-label="Show password" title="Show password">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="remember-row">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" id="remember" value="1" required checked>
                        Remember me
                    </label>
                    <a href="<?= base_url('auth/forgot-password') ?>" class="forgot-link">Forgot password?</a>
                </div>

                <div id="loginError" class="error-message" style="margin-bottom:.75rem;display:none;"></div>

                <button type="submit" class="login-btn" id="loginBtn">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </button>
            </form>

            <div class="login-footer">
                <p>Don't have an account?<a href="<?= site_url('register') ?>">Register here</a>
</p>
        </div>
    </div>

    <!-- OTP Modal -->
    <div id="otpOverlay" class="otp-overlay" style="display:none;">
        <div class="otp-modal">
            <button class="otp-close" id="otpClose" title="Close">&times;</button>
            <div class="otp-icon"><i class="bi bi-shield-lock-fill"></i></div>
            <h2 class="otp-title">Enter OTP Code</h2>
            <p class="otp-subtitle">We've sent a 6-digit code to your email address. Please enter it below.</p>
            <div id="otpError" class="error-message" style="margin-bottom:.75rem;display:none;text-align:center;"></div>
            <div class="otp-inputs" id="otpInputs">
                <input class="otp-box" type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" autocomplete="off" aria-label="OTP digit 1">
                <input class="otp-box" type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" autocomplete="off" aria-label="OTP digit 2">
                <input class="otp-box" type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" autocomplete="off" aria-label="OTP digit 3">
                <input class="otp-box" type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" autocomplete="off" aria-label="OTP digit 4">
                <input class="otp-box" type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" autocomplete="off" aria-label="OTP digit 5">
                <input class="otp-box" type="text" inputmode="numeric" maxlength="1" pattern="[0-9]" autocomplete="off" aria-label="OTP digit 6">
            </div>

            <button class="login-btn" id="otpVerifyBtn" style="margin-top:1.25rem;">
                <i class="bi bi-check-circle me-2"></i>Verify &amp; Login
            </button>
            <p class="otp-resend">Didn't receive code? <a href="#" id="otpResendLink">Resend</a></p>
        </div>
    </div>

    <!-- Face Recognition Modal (shown after OTP if face enrolled) -->
    <div id="faceOverlay" class="otp-overlay" style="display:none;">
        <div class="otp-modal" style="max-width:480px;">
            <div class="otp-icon"><i class="bi bi-camera-fill" style="color:#3498db;"></i></div>
            <h2 class="otp-title">Face Verification</h2>
            <p class="otp-subtitle">Look at the camera to verify your identity.</p>
            <div id="faceError" class="error-message" style="margin-bottom:.75rem;display:none;text-align:center;"></div>

            <div style="position:relative;display:inline-block;margin-bottom:12px;">
                <video id="loginFaceVideo" width="300" height="225" autoplay muted playsinline
                       style="border-radius:12px;border:3px solid #e2e8f0;display:block;background:#0f172a;"></video>
                <canvas id="loginFaceCanvas" width="300" height="225"
                        style="position:absolute;top:0;left:0;pointer-events:none;border-radius:12px;"></canvas>
                <!-- Corner brackets overlay -->
                <div style="position:absolute;top:0;left:0;width:300px;height:225px;border-radius:12px;pointer-events:none;">
                    <div style="position:absolute;top:14px;left:14px;width:32px;height:32px;border-top:3px solid #22d3ee;border-left:3px solid #22d3ee;border-radius:4px 0 0 0;"></div>
                    <div style="position:absolute;top:14px;right:14px;width:32px;height:32px;border-top:3px solid #22d3ee;border-right:3px solid #22d3ee;border-radius:0 4px 0 0;"></div>
                    <div style="position:absolute;bottom:14px;left:14px;width:32px;height:32px;border-bottom:3px solid #22d3ee;border-left:3px solid #22d3ee;border-radius:0 0 0 4px;"></div>
                    <div style="position:absolute;bottom:14px;right:14px;width:32px;height:32px;border-bottom:3px solid #22d3ee;border-right:3px solid #22d3ee;border-radius:0 0 4px 0;"></div>
                </div>
            </div>

            <!-- Progress bar -->
            <div id="faceLoginProgress" style="display:none;width:100%;background:#e2e8f0;border-radius:999px;height:8px;margin-bottom:8px;overflow:hidden;">
                <div id="faceLoginProgressBar" style="height:100%;width:0%;background:linear-gradient(90deg,#3498db,#27ae60);border-radius:999px;transition:width .3s;"></div>
            </div>

            <div id="faceLoginStatus" style="font-size:.9rem;font-weight:600;color:#64748b;margin-bottom:12px;min-height:24px;">
                <span class="spinner-border spinner-border-sm me-1"></span>Loading face models...
            </div>

            <div id="faceLoginModelNote" style="font-size:.78rem;color:#94a3b8;margin-bottom:10px;display:none;">
                First-time load may take a few seconds. Models are cached for future use.
            </div>

            <div style="margin-top:8px;display:flex;gap:8px;justify-content:center;">
                <button type="button" id="faceLoginRetryBtn"
                        style="display:none;background:linear-gradient(135deg,var(--accent-color),#2980b9);color:#fff;border:none;padding:8px 20px;border-radius:.5rem;font-size:.85rem;font-weight:600;cursor:pointer;">
                    <i class="bi bi-arrow-clockwise me-1"></i>Try Again
                </button>
                <button type="button" id="faceLoginCancelBtn" style="display:none;background:#f1f5f9;color:#475569;border:none;padding:8px 20px;border-radius:.5rem;font-size:.85rem;font-weight:600;cursor:pointer;">
                    <i class="bi bi-x me-1"></i>Cancel
                </button>
            </div>
        </div>
    </div>

    <!-- Face Enrollment Modal (shown after OTP for users with no face data) -->
    <div id="faceEnrollOverlay" class="otp-overlay" style="display:none;">
        <div class="otp-modal" style="max-width:480px;">
            <div class="otp-icon"><i class="bi bi-person-badge-fill" style="color:#8b5cf6;"></i></div>
            <h2 class="otp-title">Set Up Face Recognition</h2>
            <p class="otp-subtitle">Your account doesn't have face data yet. Please scan your face once to enable face login for future sessions.</p>
            <div id="faceEnrollError" class="error-message" style="margin-bottom:.75rem;display:none;text-align:center;"></div>

            <div style="position:relative;display:inline-block;margin-bottom:12px;">
                <video id="enrollFaceVideo" width="300" height="225" autoplay muted playsinline
                       style="border-radius:12px;border:3px solid #e2e8f0;display:block;background:#0f172a;"></video>
                <canvas id="enrollFaceCanvas" width="300" height="225"
                        style="position:absolute;top:0;left:0;pointer-events:none;border-radius:12px;"></canvas>
                <div style="position:absolute;top:0;left:0;width:300px;height:225px;border-radius:12px;pointer-events:none;">
                    <div style="position:absolute;top:14px;left:14px;width:32px;height:32px;border-top:3px solid #8b5cf6;border-left:3px solid #8b5cf6;border-radius:4px 0 0 0;"></div>
                    <div style="position:absolute;top:14px;right:14px;width:32px;height:32px;border-top:3px solid #8b5cf6;border-right:3px solid #8b5cf6;border-radius:0 4px 0 0;"></div>
                    <div style="position:absolute;bottom:14px;left:14px;width:32px;height:32px;border-bottom:3px solid #8b5cf6;border-left:3px solid #8b5cf6;border-radius:0 0 0 4px;"></div>
                    <div style="position:absolute;bottom:14px;right:14px;width:32px;height:32px;border-bottom:3px solid #8b5cf6;border-right:3px solid #8b5cf6;border-radius:0 0 4px 0;"></div>
                </div>
            </div>

            <div id="enrollFaceProgress" style="display:none;width:100%;background:#e2e8f0;border-radius:999px;height:8px;margin-bottom:8px;overflow:hidden;">
                <div id="enrollFaceProgressBar" style="height:100%;width:0%;background:linear-gradient(90deg,#8b5cf6,#ec4899);border-radius:999px;transition:width .3s;"></div>
            </div>

            <div id="enrollFaceStatus" style="font-size:.9rem;font-weight:600;color:#64748b;margin-bottom:12px;min-height:24px;">
                <span class="spinner-border spinner-border-sm me-1"></span>Loading face models...
            </div>
        </div>
    </div>

    <style>
        .otp-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.55);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            animation: fadeIn .2s ease;
        }
        @keyframes fadeIn { from { opacity:0 } to { opacity:1 } }
        .otp-modal {
            background: #fff;
            border-radius: 1.25rem;
            padding: 2.25rem 2rem 1.75rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            position: relative;
            text-align: center;
            animation: slideUp .25s ease;
        }
        @keyframes slideUp { from { transform:translateY(30px);opacity:0 } to { transform:translateY(0);opacity:1 } }
        .otp-close {
            position: absolute;
            top: .85rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 1.4rem;
            color: #999;
            cursor: pointer;
            line-height: 1;
            padding: 0;
        }
        .otp-close:hover { color: #333; }
        .otp-icon {
            font-size: 2.5rem;
            color: var(--accent-color);
            margin-bottom: .5rem;
        }
        .otp-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: .35rem;
        }
        .otp-subtitle {
            font-size: .88rem;
            color: #666;
            margin-bottom: 1.25rem;
            line-height: 1.5;
        }
        .otp-inputs {
            display: flex;
            gap: .5rem;
            justify-content: center;
            margin-bottom: .25rem;
        }
        .otp-box {
            width: 46px;
            height: 52px;
            text-align: center;
            font-size: 1.4rem;
            font-weight: 700;
            border: 2px solid #ddd;
            border-radius: .5rem;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            color: var(--primary-color);
        }
        .otp-box:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(52,152,219,.15);
        }
        .otp-box.filled {
            border-color: var(--accent-color);
            background: rgba(52,152,219,.05);
        }
        .otp-resend {
            margin-top: 1rem;
            font-size: .88rem;
            color: #666;
        }
        .otp-resend a {
            color: var(--accent-color);
            font-weight: 700;
            text-decoration: none;
        }
        .otp-resend a:hover { text-decoration: underline; }
    </style>

    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script>
        let googleRole = '<?= htmlspecialchars($selectedRole ?? '', ENT_QUOTES, 'UTF-8') ?>';
        const serverGoogleRedirect = '<?= base_url('auth/google-redirect') ?>';
        window.googleClientId = '<?= env("GOOGLE_CLIENT_ID") ?: "" ?>';
        const CSRF_NAME  = '<?= csrf_token() ?>';
        const CSRF_HASH  = '<?= csrf_hash() ?>';

        // -- CSRF helper (refresh from meta if present) ----------------------
        function getCsrf() {
            return { name: CSRF_NAME, hash: document.querySelector('meta[name="csrf-hash"]')?.content || CSRF_HASH };
        }
        function csrfData() {
            const c = getCsrf();
            const d = new FormData();
            d.append(c.name, c.hash);
            return d;
        }

        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const togglePasswordIcon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function() {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            togglePasswordIcon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
            togglePassword.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
            togglePassword.setAttribute('title', isHidden ? 'Hide password' : 'Show password');
        });

        // -- Login form submit (AJAX) ------------------------------------------
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const btn = document.getElementById('loginBtn');
            const errDiv = document.getElementById('loginError');
            const rememberInput = document.getElementById('remember');
            errDiv.style.display = 'none';

            if (!rememberInput.checked) {
                errDiv.textContent = 'Please check Remember me before logging in.';
                errDiv.style.display = 'block';
                rememberInput.focus();
                return;
            }

            const fd = new FormData(this);

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Please wait...';

            try {
                const res  = await fetch('<?= site_url('auth/authenticate') ?>', { method: 'POST', body: fd });
                const data = await res.json();

              if (data.success) {

    if (data.otp_required && data.redirect) {
        window.location.href = data.redirect;
        return;
    }

    if (data.face_required) {
        startFaceLogin();
        return;
    }

    if (data.redirect) {
        window.location.href = data.redirect;
        return;
    }
  if (data.success && data.otp_required) {
    window.location.href = data.redirect;
    return;
}
                } else if (data.success && data.face_required) {
                    hideOtpModal();
                    startFaceLogin();
                } else if (data.success && data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    errDiv.textContent  = data.message || 'Login failed. Please try again.';
                    errDiv.style.display = 'block';
                }
            } catch (err) {
                errDiv.textContent  = 'Network error. Please try again.';
                errDiv.style.display = 'block';
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Login';
            }
        });

        // -- OTP Modal --------------------------------------------------------
        function showOtpModal() {
            document.getElementById('otpOverlay').style.display = 'flex';
            const boxes = document.querySelectorAll('.otp-box');
            boxes.forEach(b => { b.value = ''; b.classList.remove('filled'); });
            boxes[0].focus();
        }

        function hideOtpModal() {
            document.getElementById('otpOverlay').style.display = 'none';
            document.getElementById('otpError').style.display   = 'none';
        }

        document.getElementById('otpClose').addEventListener('click', hideOtpModal);
        document.getElementById('otpOverlay').addEventListener('click', function(e) {
            if (e.target === this) hideOtpModal();
        });

        function getOtpCode() {
            return [...document.querySelectorAll('.otp-box')].map(b => b.value).join('');
        }

        function scheduleOtpAutoVerify() {
            const btn = document.getElementById('otpVerifyBtn');
            if (btn.disabled || getOtpCode().length !== 6) return;

            setTimeout(function() {
                if (getOtpCode().length === 6 && !btn.disabled) {
                    verifyOtpCode();
                }
            }, 120);
        }

        // Auto-advance OTP inputs after manual entry, then verify when complete.
        document.querySelectorAll('.otp-box').forEach(function(box, idx, boxes) {
            box.addEventListener('input', function() {
                this.value = this.value.replace(/\D/g, '').slice(-1);
                this.classList.toggle('filled', this.value !== '');
                if (this.value && idx < boxes.length - 1) boxes[idx + 1].focus();
                scheduleOtpAutoVerify();
            });
            box.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && !this.value && idx > 0) boxes[idx - 1].focus();
            });
            box.addEventListener('paste', function(e) {
                e.preventDefault();
                const text = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
                [...text].slice(0, 6).forEach(function(ch, i) {
                    if (boxes[i]) { boxes[i].value = ch; boxes[i].classList.add('filled'); }
                });
                const next = Math.min(text.length, 5);
                boxes[next].focus();
                scheduleOtpAutoVerify();
            });
        });

        async function verifyOtpCode() {
            const verifyBtn = document.getElementById('otpVerifyBtn');
            const boxes = document.querySelectorAll('.otp-box');
            const code  = getOtpCode();
            const errDiv = document.getElementById('otpError');
            errDiv.style.display = 'none';
            errDiv.style.color = '#e74c3c';

            if (code.length < 6) {
                errDiv.textContent  = 'Please enter all 6 digits.';
                errDiv.style.display = 'block';
                return;
            }

            verifyBtn.disabled = true;
            verifyBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Verifying...';

            const fd = csrfData();
            fd.append('otp_code', code);

            try {
                const res  = await fetch('<?= site_url('auth/verify-login-otp') ?>', { method: 'POST', body: fd });
                const data = await res.json();

                if (data.success && data.redirect) {
                    window.location.href = data.redirect;
                } else if (data.success && data.face_required) {
                    hideOtpModal();
                    startFaceLogin();
                } else if (data.success && data.face_enroll_required) {
                    hideOtpModal();
                    startFaceEnroll();
                } else {
                    errDiv.textContent  = data.message || 'Verification failed. Try again.';
                    errDiv.style.display = 'block';
                    boxes.forEach(b => { b.value = ''; b.classList.remove('filled'); });
                    boxes[0].focus();
                }
            } catch (err) {
                errDiv.textContent  = 'Network error. Please try again.';
                errDiv.style.display = 'block';
            } finally {
                verifyBtn.disabled = false;
                verifyBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Verify &amp; Login';
            }
        }

        // OTP Verify button
        document.getElementById('otpVerifyBtn').addEventListener('click', verifyOtpCode);

        // Resend OTP
        document.getElementById('otpResendLink').addEventListener('click', async function(e) {
            e.preventDefault();
            const errDiv = document.getElementById('otpError');
            errDiv.style.display = 'none';
            this.textContent = 'Sending...';

            const fd = csrfData();

            try {
                const res  = await fetch('<?= site_url('auth/resend-login-otp') ?>', { method: 'POST', body: fd });
                const data = await res.json();
                errDiv.style.color   = data.success ? '#27ae60' : '#e74c3c';
                errDiv.textContent   = data.message || (data.success ? 'OTP resent!' : 'Failed to resend.');
                errDiv.style.display = 'block';
                if (data.success) {
                    const boxes = document.querySelectorAll('.otp-box');
                    boxes.forEach(b => { b.value = ''; b.classList.remove('filled'); });
                    boxes[0].focus();
                }
            } catch (err) {
                errDiv.style.color   = '#e74c3c';
                errDiv.textContent   = 'Network error.';
                errDiv.style.display = 'block';
            } finally {
                this.textContent = 'Resend';
            }
        });

        // -- Google Sign-In ----------------------------------------------------
        function isGsiAvailable() {
            return typeof window.google !== 'undefined' && window.google && window.google.accounts && window.google.accounts.id;
        }

        window.addEventListener('load', function() {
            try {
                if (!window.googleClientId) {
                    console.warn('GOOGLE_CLIENT_ID not set; using server-side OAuth fallback.');
                } else if (isGsiAvailable()) {
                    google.accounts.id.initialize({ client_id: window.googleClientId, callback: handleCredentialResponse, auto_select: false });
                }
            } catch (e) {
                console.warn('GSI init error', e);
            }
        });

        function handleGoogleSignIn(role) {
            googleRole = role || '';
            const roleQuery = googleRole ? '?role=' + encodeURIComponent(googleRole) : '';
            window.location.href = serverGoogleRedirect + roleQuery;
        }

        function handleCredentialResponse(response) {
            if (!response || !response.credential) {
                const errDiv = document.getElementById('loginError');
                errDiv.textContent = 'Google sign-in was cancelled or unavailable. Please try again.';
                errDiv.style.display = 'block';
                return;
            }

            // Send the JWT token to backend for verification
            fetch('<?= base_url("auth/google-login") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    token: response.credential,
                    role: googleRole
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    const errDiv = document.getElementById('loginError');
                    errDiv.textContent = 'Google sign-in failed: ' + (data.message || 'Unknown error');
                    errDiv.style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const errDiv = document.getElementById('loginError');
                errDiv.textContent = 'Google sign-in failed: An unexpected error occurred.';
                errDiv.style.display = 'block';
            });
        }
    </script>

    <!-- -- Face Recognition Login Logic ----------------------------------- -->
    <script>
    (function () {
        const MODEL_URL       = 'https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js@0.22.0/weights';
        const MATCH_THRESHOLD = 0.42;   // Euclidean distance: lower = stricter
        const REQUIRED_MATCHES = 4;     // Consecutive high-quality successful matches
        const MIN_DETECTION_SCORE = 0.82;
        const MIN_FACE_AREA_RATIO = 0.12;
        const MAX_CENTER_OFFSET_RATIO = 0.24;
        const MIN_FACE_CLARITY = 420;
        const FACE_LOGIN_TIMEOUT_MS = 150000; // Stop trying after 2.5 minutes.
        const FACE_DESCRIPTOR_URL  = '<?= site_url('auth/face-descriptor') ?>';
        const COMPLETE_FACE_URL    = '<?= site_url('auth/complete-face-login') ?>';

        let faceVideo       = null;
        let faceCanvas      = null;
        let faceStream      = null;
        let verifyInterval  = null;
        let faceLoginTimeout = null;
        let modelsReady     = false;
        let storedDesc      = null;
        let successCount    = 0;

        // Preload models in the background as soon as the page loads
        window.addEventListener('load', function () {
            if (typeof faceapi === 'undefined') return;
            setTimeout(function () {
                faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL)
                    .then(() => faceapi.nets.faceLandmark68TinyNet.loadFromUri(MODEL_URL))
                    .then(() => faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL))
                    .then(() => { modelsReady = true; })
                    .catch(err => console.warn('Face model preload failed:', err));
            }, 2000); // Delay so page loads first
        });

        const faceLoginRetryBtn  = document.getElementById('faceLoginRetryBtn');
        const faceLoginCancelBtn = document.getElementById('faceLoginCancelBtn');

        if (faceLoginRetryBtn) faceLoginRetryBtn.addEventListener('click', function () {
            faceLoginRetryBtn.style.display  = 'none';
            faceLoginCancelBtn.style.display = 'none';
            document.getElementById('faceError').style.display = 'none';
            window.startFaceLogin();
        });
        if (faceLoginCancelBtn) faceLoginCancelBtn.addEventListener('click', function () {
            stopFaceCamera();
            document.getElementById('faceOverlay').style.display = 'none';
            document.getElementById('faceError').style.display   = 'none';
            faceLoginRetryBtn.style.display  = 'none';
            faceLoginCancelBtn.style.display = 'none';
            // Re-show OTP overlay so user can try again from OTP step
            document.getElementById('otpOverlay').style.display = 'flex';
        });

        window.startFaceLogin = async function () {
            faceVideo  = document.getElementById('loginFaceVideo');
            faceCanvas = document.getElementById('loginFaceCanvas');
            const statusEl   = document.getElementById('faceLoginStatus');
            const progressEl = document.getElementById('faceLoginProgress');
            const progressBar= document.getElementById('faceLoginProgressBar');
            const errorEl    = document.getElementById('faceError');
            const noteEl     = document.getElementById('faceLoginModelNote');

            document.getElementById('faceOverlay').style.display = 'flex';
            successCount = 0;
            errorEl.style.display            = 'none';
            faceLoginRetryBtn.style.display  = 'none';
            faceLoginCancelBtn.style.display = 'none';

            function showFaceError(msg) {
                statusEl.textContent             = '';
                errorEl.textContent              = msg;
                errorEl.style.display            = 'block';
                faceLoginRetryBtn.style.display  = 'inline-block';
                faceLoginCancelBtn.style.display = 'inline-block';
                stopFaceCamera();
            }

            if (faceLoginTimeout) clearTimeout(faceLoginTimeout);
            faceLoginTimeout = setTimeout(function() {
                showFaceError('Face verification timed out. Please try again, improve lighting, or cancel to return to OTP.');
            }, FACE_LOGIN_TIMEOUT_MS);

            try {
                // Wait for face-api.js (loaded with defer - may not be ready immediately)
                if (typeof faceapi === 'undefined') {
                    statusEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Waiting for face library\u2026';
                    await new Promise((res, rej) => {
                        let tries = 0;
                        const t = setInterval(() => {
                            if (typeof faceapi !== 'undefined') { clearInterval(t); res(); }
                            if (++tries > 80) { clearInterval(t); rej(new Error('Face library unavailable. Please refresh the page.')); }
                        }, 250);
                    });
                }

                if (!modelsReady) {
                    statusEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Loading face models\u2026';
                    noteEl.style.display = 'block';
                    await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
                    await faceapi.nets.faceLandmark68TinyNet.loadFromUri(MODEL_URL);
                    await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
                    modelsReady = true;
                    noteEl.style.display = 'none';
                }

                statusEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Starting camera\u2026';

                // Start camera
                faceStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                faceVideo.srcObject = faceStream;
                await new Promise(r => faceVideo.addEventListener('loadedmetadata', r, { once: true }));

                // Fetch stored descriptor for this pending user
                statusEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Loading face profile\u2026';
                const resp = await fetch(FACE_DESCRIPTOR_URL);
                const data = await resp.json();

                if (!data.enrolled || !Array.isArray(data.descriptor) || data.descriptor.length !== 128) {
                    showFaceError('Face profile not found. Please contact the administrator or try logging in again.');
                    return;
                }

                storedDesc = new Float32Array(data.descriptor);
                successCount = 0;
                progressEl.style.display = 'block';
                statusEl.textContent = 'Look at the camera to verify your identity\u2026';
                statusEl.style.color = '#3498db';

                runVerificationLoop(statusEl, progressEl, progressBar, errorEl);

            } catch (err) {
                showFaceError((err.message || 'An error occurred.') + ' Please try again.');
            }
        };

        function runVerificationLoop(statusEl, progressEl, progressBar, errorEl) {
            if (verifyInterval) clearInterval(verifyInterval);
            verifyInterval = setInterval(async function () {
                if (!faceVideo || faceVideo.readyState < 2) return;

                const detection = await faceapi
                    .detectSingleFace(faceVideo, new faceapi.TinyFaceDetectorOptions())
                    .withFaceLandmarks(true)
                    .withFaceDescriptor();

                const ctx = faceCanvas.getContext('2d');
                ctx.clearRect(0, 0, faceCanvas.width, faceCanvas.height);

                if (!detection) {
                    successCount = 0;
                    progressBar.style.width = '0%';
                    statusEl.textContent = 'No face detected - please face the camera.';
                    statusEl.style.color = '#f59e0b';
                    return;
                }

                const { x, y, width, height } = detection.detection.box;
                const quality = getFaceFrameQuality(detection);

                if (!quality.ok) {
                    successCount = 0;
                    progressBar.style.width = '0%';
                    ctx.strokeStyle = '#f59e0b';
                    ctx.lineWidth = 2;
                    ctx.strokeRect(x, y, width, height);
                    statusEl.textContent = quality.message;
                    statusEl.style.color = '#f59e0b';
                    return;
                }

                ctx.strokeStyle = '#22c55e';
                ctx.lineWidth   = 2;
                ctx.strokeRect(x, y, width, height);

                const distance = faceapi.euclideanDistance(detection.descriptor, storedDesc);

                if (distance <= MATCH_THRESHOLD) {
                    successCount++;
                    const pct = Math.min(100, Math.round((successCount / REQUIRED_MATCHES) * 100));
                    progressBar.style.width = pct + '%';
                    statusEl.textContent = 'Clear match... (' + successCount + '/' + REQUIRED_MATCHES + ')';
                    statusEl.style.color = '#27ae60';

                    if (successCount >= REQUIRED_MATCHES) {
                        clearInterval(verifyInterval);
                        statusEl.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Identity verified! Logging in...';
                        stopFaceCamera();
                        await completeFaceLogin();
                    }
                } else {
                    if (successCount > 0) successCount--;
                    const pct = Math.min(100, Math.round((successCount / REQUIRED_MATCHES) * 100));
                    progressBar.style.width = pct + '%';
                    statusEl.textContent = 'Face not matching (distance: ' + distance.toFixed(2) + '). Adjust position...';
                    statusEl.style.color = '#ef4444';
                }
            }, 600);
        }

        function getFaceFrameQuality(detection) {
            const box = detection.detection.box;
            const videoWidth = faceVideo.videoWidth || faceVideo.width || 300;
            const videoHeight = faceVideo.videoHeight || faceVideo.height || 225;
            const score = detection.detection.score || 0;
            const faceAreaRatio = (box.width * box.height) / (videoWidth * videoHeight);
            const faceCenterX = box.x + box.width / 2;
            const faceCenterY = box.y + box.height / 2;
            const centerOffsetRatio = Math.hypot(
                (faceCenterX - videoWidth / 2) / videoWidth,
                (faceCenterY - videoHeight / 2) / videoHeight
            );
            const clarity = measureFaceClarity(box);

            if (score < MIN_DETECTION_SCORE) {
                return { ok: false, message: 'Face is not clear enough. Improve lighting and face the camera.' };
            }
            if (faceAreaRatio < MIN_FACE_AREA_RATIO) {
                return { ok: false, message: 'Move closer to the camera for verification.' };
            }
            if (centerOffsetRatio > MAX_CENTER_OFFSET_RATIO) {
                return { ok: false, message: 'Center your face inside the camera frame.' };
            }
            if (clarity < MIN_FACE_CLARITY) {
                return { ok: false, message: 'Image is blurry. Hold still and improve lighting.' };
            }

            return { ok: true, message: '' };
        }

        function measureFaceClarity(box) {
            const sampleSize = 48;
            const canvas = document.createElement('canvas');
            canvas.width = sampleSize;
            canvas.height = sampleSize;
            const ctx = canvas.getContext('2d', { willReadFrequently: true });
            const sx = Math.max(0, Math.floor(box.x));
            const sy = Math.max(0, Math.floor(box.y));
            const sw = Math.max(1, Math.floor(box.width));
            const sh = Math.max(1, Math.floor(box.height));

            try {
                ctx.drawImage(faceVideo, sx, sy, sw, sh, 0, 0, sampleSize, sampleSize);
                const data = ctx.getImageData(0, 0, sampleSize, sampleSize).data;
                let sum = 0;
                let sumSq = 0;
                let n = 0;
                for (let i = 0; i < data.length; i += 4) {
                    const luma = data[i] * 0.299 + data[i + 1] * 0.587 + data[i + 2] * 0.114;
                    sum += luma;
                    sumSq += luma * luma;
                    n++;
                }
                const mean = sum / Math.max(1, n);
                return (sumSq / Math.max(1, n)) - (mean * mean);
            } catch (err) {
                return 0;
            }
        }

        async function completeFaceLogin() {
            const errorEl = document.getElementById('faceError');
            try {
                const fd = csrfData();
                const res  = await fetch(COMPLETE_FACE_URL, { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success && data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    errorEl.textContent = data.message || 'Login failed. Please try again.';
                    errorEl.style.display = 'block';
                }
            } catch (err) {
                errorEl.textContent = 'Network error. Please try again.';
                errorEl.style.display = 'block';
            }
        }

        function stopFaceCamera() {
            if (faceLoginTimeout) {
                clearTimeout(faceLoginTimeout);
                faceLoginTimeout = null;
            }
            if (faceStream) {
                faceStream.getTracks().forEach(t => t.stop());
                faceStream = null;
            }
            if (verifyInterval) {
                clearInterval(verifyInterval);
                verifyInterval = null;
            }
        }
    })();
    </script>

    <!-- -- Face Enrollment Login Logic (for users without face data) ------- -->
    <script>
    (function () {
        const MODEL_URL           = 'https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js@0.22.0/weights';
        const ENROLL_SAMPLES      = 5;   // consecutive detections to capture a stable descriptor
        const ENROLL_FACE_URL     = '<?= site_url('auth/enroll-face-login') ?>';

        let enrollVideo    = null;
        let enrollCanvas   = null;
        let enrollStream   = null;
        let enrollInterval = null;
        let enrollCount    = 0;
        let enrollDescriptors = [];

        window.startFaceEnroll = async function () {
            enrollVideo  = document.getElementById('enrollFaceVideo');
            enrollCanvas = document.getElementById('enrollFaceCanvas');
            const statusEl  = document.getElementById('enrollFaceStatus');
            const progressEl= document.getElementById('enrollFaceProgress');
            const progressBar = document.getElementById('enrollFaceProgressBar');
            const errorEl   = document.getElementById('enrollFaceError');

            document.getElementById('faceEnrollOverlay').style.display = 'flex';
            enrollCount = 0;
            enrollDescriptors = [];

            try {
                if (typeof faceapi === 'undefined') {
                    errorEl.textContent = 'Face recognition library not loaded. Please refresh.';
                    errorEl.style.display = 'block';
                    return;
                }

                // Load models if needed (may already be loaded by face login logic)
                if (!faceapi.nets.tinyFaceDetector.isLoaded) {
                    statusEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Loading face models...';
                    await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
                    await faceapi.nets.faceLandmark68TinyNet.loadFromUri(MODEL_URL);
                    await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
                }

                statusEl.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Starting camera...';
                enrollStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                enrollVideo.srcObject = enrollStream;
                await new Promise(r => enrollVideo.addEventListener('loadedmetadata', r, { once: true }));

                progressEl.style.display = 'block';
                statusEl.textContent = 'Position your face in the frame...';
                statusEl.style.color = '#8b5cf6';

                enrollInterval = setInterval(async function () {
                    if (!enrollVideo || enrollVideo.readyState < 2) return;

                    const detection = await faceapi
                        .detectSingleFace(enrollVideo, new faceapi.TinyFaceDetectorOptions())
                        .withFaceLandmarks(true)
                        .withFaceDescriptor();

                    const ctx = enrollCanvas.getContext('2d');
                    ctx.clearRect(0, 0, enrollCanvas.width, enrollCanvas.height);

                    if (!detection) {
                        enrollCount = 0;
                        enrollDescriptors = [];
                        progressBar.style.width = '0%';
                        statusEl.textContent = 'No face detected - look directly at the camera.';
                        statusEl.style.color = '#f59e0b';
                        return;
                    }

                    // Draw box
                    const { x, y, width, height } = detection.detection.box;
                    ctx.strokeStyle = '#8b5cf6';
                    ctx.lineWidth   = 2;
                    ctx.strokeRect(x, y, width, height);

                    enrollDescriptors.push(Array.from(detection.descriptor));
                    enrollCount++;
                    const pct = Math.min(100, Math.round((enrollCount / ENROLL_SAMPLES) * 100));
                    progressBar.style.width = pct + '%';
                    statusEl.textContent = 'Scanning... (' + enrollCount + '/' + ENROLL_SAMPLES + ')';
                    statusEl.style.color = '#8b5cf6';

                    if (enrollCount >= ENROLL_SAMPLES) {
                        clearInterval(enrollInterval);
                        enrollInterval = null;

                        // Average the descriptors for a more stable representation
                        const avg = new Array(128).fill(0);
                        enrollDescriptors.forEach(d => d.forEach((v, i) => { avg[i] += v; }));
                        avg.forEach((v, i) => { avg[i] = v / enrollDescriptors.length; });

                        statusEl.innerHTML = '<i class="bi bi-check-circle-fill me-1" style="color:#8b5cf6;"></i>Face captured! Saving...';
                        stopEnrollCamera();

                        await submitEnrollment(avg, statusEl, errorEl);
                    }
                }, 500);

            } catch (err) {
                errorEl.textContent = 'Camera error: ' + err.message + '. Please allow camera access and try again.';
                errorEl.style.display = 'block';
                statusEl.textContent = '';
            }
        };

        async function submitEnrollment(descriptor, statusEl, errorEl) {
            try {
                const res  = await fetch(ENROLL_FACE_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify({ descriptor: descriptor })
                });
                const data = await res.json();
                if (data.success && data.redirect) {
                    statusEl.innerHTML = '<i class="bi bi-check-circle-fill me-1" style="color:#27ae60;"></i>Enrolled! Logging in...';
                    window.location.href = data.redirect;
                } else {
                    errorEl.textContent = data.message || 'Enrollment failed. Please try again.';
                    errorEl.style.display = 'block';
                }
            } catch (err) {
                errorEl.textContent = 'Network error. Please try again.';
                errorEl.style.display = 'block';
            }
        }

        function stopEnrollCamera() {
            if (enrollStream) {
                enrollStream.getTracks().forEach(t => t.stop());
                enrollStream = null;
            }
            if (enrollInterval) {
                clearInterval(enrollInterval);
                enrollInterval = null;
            }
        }
    })();
    </script>
</body>
</html>
