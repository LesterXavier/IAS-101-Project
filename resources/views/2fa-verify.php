<!DOCTYPE html>
<html>
<head>
    <title>Two-Factor Authentication - Simple Secure App</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 50px; }
        .container { max-width: 400px; margin: 0 auto; background: white; padding: 40px; border-radius: 8px; text-align: center; }
        h1 { color: #333; }
        .icon { font-size: 60px; margin-bottom: 20px; }
        .subtitle { color: #666; margin-bottom: 30px; line-height: 1.6; }
        input { padding: 15px; font-size: 24px; text-align: center; letter-spacing: 8px; width: 250px; border: 2px solid #ddd; border-radius: 4px; }
        input:focus { outline: none; border-color: #007bff; }
        button { width: 100%; padding: 15px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; margin-top: 20px; }
        button:hover { background: #0056b3; }
        .error { background: #fee; padding: 12px; border-radius: 4px; color: red; margin-bottom: 20px; }
        .info { background: #e7f3ff; padding: 15px; border-radius: 4px; margin-bottom: 20px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">🔐</div>
        <h1>Two-Factor Authentication</h1>
        <p class="subtitle">
            Enter the 6-digit code from your<br>
            authenticator app to continue
        </p>
        
        <?php if($errors->any()): ?>
            <div class="error">
                <?php foreach($errors->all() as $error): ?>
                    <?= $error ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <div class="info">
            💡 Open Google Authenticator or Authy to get your code
        </div>
        
        <form method="POST" action="/2fa-verify">
            <?= csrf_field() ?>
            <input 
                type="text" 
                name="code" 
                maxlength="6" 
                pattern="[0-9]{6}" 
                placeholder="000000" 
                required 
                autofocus
                id="codeInput"
            >
            <button type="submit">Verify Code</button>
        </form>
        
        <p style="margin-top: 20px;">
            <a href="/login" style="color: #007bff;">← Back to login</a>
        </p>
    </div>
    
    <script>
        // Auto-submit when 6 digits are entered
        document.getElementById('codeInput').addEventListener('input', function(e) {
            if (e.target.value.length === 6) {
                e.target.form.submit();
            }
        });
    </script>
</body>
</html>
