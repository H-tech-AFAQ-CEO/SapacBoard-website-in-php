<?php
require_once 'config.php';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'جميع الحقول مطلوبة';
    } else {
        $db = Database::getInstance();
        $user = $db->fetchOne("SELECT * FROM users WHERE username = ?", [$username]);
        
        if ($user && password_verify($password, $user['password'])) {
            // Login successful - database user
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['login_time'] = time();
            
            // Log the login
            logActivity('login', "تم تسجيل الدخول: {$user['username']}");
            
            // Redirect to admin panel
            redirect('admin.php');
        } elseif ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
            // Login successful - .env admin credentials
            $_SESSION['user_id'] = 0;
            $_SESSION['username'] = ADMIN_USERNAME;
            $_SESSION['full_name'] = 'Administrator';
            $_SESSION['user_role'] = 'admin';
            $_SESSION['login_time'] = time();
            
            // Log the login
            logActivity('login', "تم تسجيل الدخول: " . ADMIN_USERNAME);
            
            // Redirect to admin panel
            redirect('admin.php');
        } else {
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
        }
    }
}

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('admin.php');
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - لوحة التحكم</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;900&family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
:root {
    --gold:          #C9A84C;
    --gold-light:    #E8C97A;
    --gold-dim:      rgba(201,168,76,0.15);
    --navy:          #0B1628;
    --navy-mid:      #112240;
    --navy-card:     #162B4D;
    --navy-border:   rgba(201,168,76,0.18);
    --text-primary:  #F0EDE6;
    --text-secondary:#A8B8D0;
    --text-muted:    #6B829E;
    --danger:        #FF5C5C;
    --danger-bg:     rgba(255,92,92,0.12);
    --radius-sm:     8px;
    --radius-md:     14px;
    --radius-lg:     20px;
    --radius-xl:     28px;
    --shadow-card:   0 4px 24px rgba(0,0,0,0.35), 0 1px 4px rgba(0,0,0,0.2);
    --shadow-hover:  0 12px 40px rgba(0,0,0,0.45);
    --transition:    all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    --font-display:  'Cairo', 'Tajawal', sans-serif;
    --font-body:     'Tajawal', 'Cairo', sans-serif;
}

*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html { scroll-behavior: smooth; }

body {
    font-family: var(--font-body);
    background-color: var(--navy);
    color: var(--text-primary);
    line-height: 1.75;
    direction: rtl;
    min-height: 100vh;
    overflow-x: hidden;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    background-image:
        radial-gradient(ellipse 80% 50% at 50% -20%, rgba(201,168,76,0.06) 0%, transparent 60%),
        radial-gradient(ellipse 60% 40% at 80% 100%, rgba(17,34,64,0.8) 0%, transparent 60%);
}

body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
    pointer-events: none;
    z-index: 0;
    opacity: 0.4;
}

.login-container {
    background: linear-gradient(145deg, var(--navy-card) 0%, var(--navy-mid) 100%);
    border: 1px solid var(--navy-border);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-card), 0 0 40px rgba(201,168,76,0.1);
    padding: 44px 40px;
    width: 100%;
    max-width: 440px;
    position: relative;
    z-index: 1;
    animation: fadeIn 0.6s ease;
    overflow: hidden;
}

.login-container::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--gold), var(--gold-light), var(--gold), transparent);
}

/* Corner accents */
.login-container .corner-tl {
    position: absolute; top: 18px; left: 18px;
    width: 50px; height: 50px;
    border-top: 1px solid rgba(201,168,76,0.35);
    border-left: 1px solid rgba(201,168,76,0.35);
    border-radius: 4px 0 0 0;
}
.login-container .corner-br {
    position: absolute; bottom: 18px; right: 18px;
    width: 50px; height: 50px;
    border-bottom: 1px solid rgba(201,168,76,0.35);
    border-right: 1px solid rgba(201,168,76,0.35);
    border-radius: 0 0 4px 0;
}

.login-header {
    text-align: center;
    margin-bottom: 32px;
}

.icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 68px; height: 68px;
    background: var(--gold-dim);
    border: 1px solid rgba(201,168,76,0.3);
    border-radius: 50%;
    margin: 0 auto 18px;
    font-size: 26px;
    color: var(--gold);
    box-shadow: 0 0 20px rgba(201,168,76,0.15);
    animation: pulse 2.5s infinite;
}

.login-header h1 {
    font-family: var(--font-display);
    font-size: clamp(20px, 4vw, 26px);
    font-weight: 900;
    background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 50%, #A67C35 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 6px;
}

.login-header p {
    font-size: 13px;
    color: var(--text-muted);
    font-weight: 300;
}

.form-group { margin-bottom: 18px; }

label {
    display: block;
    margin-bottom: 7px;
    font-weight: 600;
    font-size: 12px;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-family: var(--font-display);
}

input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: var(--radius-sm);
    font-size: 14px;
    transition: var(--transition);
    background-color: rgba(11,22,40,0.7);
    color: var(--text-primary);
    font-family: var(--font-body);
}
input::placeholder { color: var(--text-muted); }
input:focus {
    outline: none;
    border-color: rgba(201,168,76,0.5);
    box-shadow: 0 0 0 3px rgba(201,168,76,0.08);
    background-color: rgba(17,34,64,0.9);
    transform: translateY(-1px);
}

.login-btn {
    width: 100%;
    background: linear-gradient(135deg, var(--gold) 0%, #A67C35 100%);
    color: var(--navy);
    border: none;
    padding: 14px;
    border-radius: var(--radius-sm);
    cursor: pointer;
    font-size: 15px;
    font-weight: 700;
    font-family: var(--font-display);
    transition: var(--transition);
    margin-top: 8px;
    box-shadow: 0 4px 16px rgba(201,168,76,0.3);
    letter-spacing: 0.3px;
}
.login-btn:hover {
    background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(201,168,76,0.45);
}
.login-btn:active { transform: translateY(0); }

.error-message {
    color: var(--danger);
    text-align: center;
    margin-top: 14px;
    font-size: 13px;
    padding: 11px 14px;
    background: var(--danger-bg);
    border: 1px solid rgba(255,92,92,0.3);
    border-radius: var(--radius-sm);
    animation: shake 0.5s ease;
}

.success-message {
    color: var(--gold-light);
    text-align: center;
    margin-top: 14px;
    font-size: 13px;
    padding: 11px 14px;
    background: var(--gold-dim);
    border: 1px solid rgba(201,168,76,0.3);
    border-radius: var(--radius-sm);
}

.login-footer {
    text-align: center;
    margin-top: 26px;
    padding-top: 18px;
    border-top: 1px solid rgba(255,255,255,0.05);
    color: var(--text-muted);
    font-size: 12px;
    line-height: 1.8;
}

.back-link {
    text-align: center;
    margin-top: 16px;
}
.back-link a {
    color: var(--gold);
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    border-bottom: 1px dashed rgba(201,168,76,0.4);
    transition: var(--transition);
    font-family: var(--font-display);
}
.back-link a:hover {
    color: var(--gold-light);
    border-bottom-color: var(--gold-light);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-18px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes shake {
    0%,20%,40%,60%,80%,100% { transform: translateX(0); }
    10%,30%,50%,70%,90% { transform: translateX(-5px); }
}
@keyframes pulse {
    0%   { box-shadow: 0 0 20px rgba(201,168,76,0.15); }
    50%  { box-shadow: 0 0 30px rgba(201,168,76,0.3); }
    100% { box-shadow: 0 0 20px rgba(201,168,76,0.15); }
}

@media (max-width: 480px) {
    body { align-items: flex-start; padding: 16px; }
    .login-container { padding: 32px 22px; }
    .login-header h1 { font-size: 20px; }
}
    </style>
</head>
<body>
    <div class="login-container">
        <div class="corner-tl"></div>
        <div class="corner-br"></div>
        <div class="login-header">
            <div class="icon"><i class="fa-solid fa-shield-halved"></i></div>
            <h1>تسجيل الدخول</h1>
            <p>لوحة تحكم توصيات مجلس الإدارة</p>
        </div>
        
        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="username">اسم المستخدم</label>
                <input type="text" id="username" name="username" required 
                       placeholder="أدخل اسم المستخدم"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" required 
                       placeholder="أدخل كلمة المرور">
            </div>
            
            <button type="submit" class="login-btn">تسجيل الدخول</button>
            
            <?php if (isset($error)): ?>
                <div class="error-message"><?= $error ?></div>
            <?php endif; ?>
        </form>
        
        <div class="login-footer">
            <p>نظام متابعة توصيات مجلس الإدارة</p>
            <p>© 2024 جميع الحقوق محفوظة</p>
        </div>
        
        <div class="back-link">
            <a href="index.php">← العودة إلى اللوحة الرئيسية</a>
        </div>
    </div>
</body>
</html>