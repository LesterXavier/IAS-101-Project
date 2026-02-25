<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Simple Secure App</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; margin: 0; }
        .navbar { background: #007bff; color: white; padding: 15px 30px; display: flex; justify-content: space-between; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; padding: 25px; border-radius: 8px; margin-bottom: 20px; }
        .btn { padding: 10px 20px; background: #dc3545; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .success { background: #d4edda; padding: 15px; border-radius: 4px; color: #155724; margin-bottom: 20px; }
        .admin-badge { background: #ffc107; color: #000; padding: 3px 10px; border-radius: 12px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>🔐 Simple Secure App</h2>
        <div>
            <!-- XSS PREVENTION: Using htmlspecialchars() to escape output -->
            <span>👤 <?= htmlspecialchars($user->name) ?> 
                <?php if($is_admin): ?>
                    <span class="admin-badge">ADMIN</span>
                <?php endif; ?>
            </span>
            <form method="POST" action="/logout" style="display: inline; margin-left: 20px;">
                <?= csrf_field() ?>
                <button class="btn" type="submit">Logout</button>
            </form>
        </div>
    </div>
    
    <div class="container">
        <?php if(session('success')): ?>
            <div class="success"><?= session('success') ?></div>
        <?php endif; ?>
        
        <div class="card">
            <h2>Welcome, <?= htmlspecialchars($user->name) ?>! 👋</h2>
            <p>Email: <?= htmlspecialchars($user->email) ?></p>
            <p>Role: <strong><?= strtoupper($user->role) ?></strong></p>
            <p>2FA Status: <?= $user->two_factor_enabled ? '✅ Enabled' : '❌ Disabled' ?></p>
        </div>
        
        <div class="card">
            <h3>🔐 Two-Factor Authentication</h3>
            <?php if($user->two_factor_enabled): ?>
                <p>✅ Your account is protected with 2FA</p>
                <form method="POST" action="/2fa-disable">
                    <?= csrf_field() ?>
                    <button class="btn" type="submit">Disable 2FA</button>
                </form>
            <?php else: ?>
                <p>⚠️ Enable 2FA for better security</p>
                <a href="/2fa-enable">
                    <button style="padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer;">
                        Enable 2FA
                    </button>
                </a>
            <?php endif; ?>
        </div>
        
        <?php if($is_admin): ?>
        <div class="card">
            <h3>👑 Admin Panel</h3>
            <p>You have administrator privileges.</p>
            <a href="/admin">
                <button style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
                    Go to Admin Panel
                </button>
            </a>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <h3>🛡️ Security Features Active</h3>
            <table>
                <tr>
                    <td>✅ Password Hashing (Bcrypt)</td>
                    <td>Enabled</td>
                </tr>
                <tr>
                    <td>✅ Role-Based Access Control</td>
                    <td>Enabled</td>
                </tr>
                <tr>
                    <td>✅ SQL Injection Prevention</td>
                    <td>Enabled (Eloquent ORM)</td>
                </tr>
                <tr>
                    <td>✅ XSS Prevention</td>
                    <td>Enabled (Output Escaping)</td>
                </tr>
                <tr>
                    <td>✅ CSRF Protection</td>
                    <td>Enabled</td>
                </tr>
                <tr>
                    <td>✅ Session Security</td>
                    <td>Enabled</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
