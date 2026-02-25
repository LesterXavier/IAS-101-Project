<!DOCTYPE html>
<html>
<head>
    <title>Login - Simple Secure App</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 50px; }
        .container { max-width: 400px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        h1 { color: #333; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { background: #fee; padding: 10px; border-radius: 4px; color: red; margin-bottom: 10px; }
        .success { background: #efe; padding: 10px; border-radius: 4px; color: green; margin-bottom: 10px; }
        a { color: #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Login</h1>
        
        <?php if(session('success')): ?>
            <div class="success"><?= session('success') ?></div>
        <?php endif; ?>
        
        <?php if($errors->any()): ?>
            <div class="error">
                <?php foreach($errors->all() as $error): ?>
                    <?= $error ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="/login">
            <?= csrf_field() ?>
            
            <input type="email" name="email" placeholder="Email" required value="<?= old('email') ?>">
            <input type="password" name="password" placeholder="Password" required>
            
            <button type="submit">Login</button>
        </form>
        
        <p><a href="/register">Don't have an account? Register</a></p>
        
        <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 4px; font-size: 14px;">
            <strong>Test Accounts:</strong><br>
            Admin: <a href="/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="bbdadfd6d2d5fbcfdec8cf95d8d4d6">[email&#160