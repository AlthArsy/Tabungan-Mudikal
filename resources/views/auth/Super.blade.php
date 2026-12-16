<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas</title>
    <link rel="canonical" href="https://preview.colorlib.com/theme/login-forms/forms/minimal/">
    <link rel="icon" type="image/x-icon" href="/img/iconlogo.ico">
    <link rel="stylesheet" href="/css/stylets.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-headers">
                <h2>Sign In</h2>
                <p>Selamat Datang di Aplikasi Tabungan Mudikal</p>
            </div>
            
            <form class="login-form" id="loginForm" method="POST" action="{{ route('super.login.submit') }}">
                @csrf
                <div class="form-groups">
                    <label for="username" class="input-labels">Username</label>
                    <div class="input-wrappers">
                        <input type="text" id="username" name="username" required autocomplete="username" placeholder="username">
                    </div>
                    <span class="error-message" id="usernameError"></span>
                </div>               
                <div class="form-groups">
                    <label for="password" class="input-labels">Password</label>
                    <div class="input-wrappers">
                        <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Password Minimal 8">
                    </div>
                    <label style="display: flex; align-items: center; gap: 7px; margin-top: 8px; font-size: 13px; color: #555; cursor: pointer;">
                        <input type="checkbox" onclick="showHide()" style="width: 15px; height: 15px; accent-color: #3730a3; cursor: pointer;">
                        Tampilkan Password
                    </label>
                    <span class="error-message" id="passwordError"></span>
                </div>
                @error('username')
                    <p style="color:red; text-align:center;">{{ $message }}</p>
                @enderror
                <button type="submit" class="login-btn">
                    <span class="btn-text">Sign In</span>
                    <span class="btn-loader"></span>
                </button>
            </form>
        </div>
    </div>

    <script src="../../shared/js/form-utils.js"></script>
    <script src="/js/scriptts.js"></script>
    <script src="/js/form-utils.js"></script>
</body>
</html>