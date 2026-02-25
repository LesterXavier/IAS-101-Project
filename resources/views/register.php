<!DOCTYPE html>
<html>
<head>
    <title>Register - Simple Secure App</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 50px; }
        .container { max-width: 400px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        h1 { color: #333; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #218838; }
        .error { background: #fee; padding: 10px; border-radius: 4px; color: red; margin-bottom: 10px; }
        .info { background: #e7f3ff; padding: 15px; border-radius: 4px; margin-bottom: 15px; font-size: 13px; }
        a { color: #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Register</h1>
        
        <?php if($errors->any()): ?>
            <div class="error">
                <?php foreach($errors->all() as $error): ?>
                    <?= $error ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <div class="info">
            <strong>Password Requirements:</strong><br>
            • Minimum 8 characters<br>
            • Include uppercase and lowercase<br>
            • Include numbers and special chars
        </div>
        
        <form method="POST" action="/register">
            <?= csrf_field() ?>
            
            <input type="text" name="name" placeholder="Full Name" required value="<?= old('name') ?>">
            <input type="email" name="email" placeholder="Email" required value="<?= old('email') ?>">
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
            
            <button type="submit">Create Account</button>
        </form>
        
        <p style="margin-top: 15px;"><a href="/login">Already have an account? Login</a></p>
    </div>
</body>
</html>
