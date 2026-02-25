<!DOCTYPE html>
<html>
<head>
    <title>Enable 2FA - Simple Secure App</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 50px; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; text-align: center; }
        h1 { color: #333; }
        .qr-code { margin: 20px 0; padding: 20px; background: #f8f9fa; border-radius: 8px; }
        .secret { background: #e7f3ff; padding: 15px; border-radius: 4px; margin: 20px 0; font-family: monospace; font-size: 16px; letter-spacing: 2px; }
        input { padding: 12px; font-size: 20px; text-align: center; letter-spacing: 5px; width: 200px; border: 2px solid #ddd; border-radius: 4px; }
        button { padding: 12px 30px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; margin-top: 15px; }
        button:hover { background: #218838; }
        .error { background: #fee; padding: 10px; border-radius: 4px; color: red; margin-bottom: 15px; }
        .steps { text-align: left; margin: 20px 0; padding: 20px; background: #f8f9fa; border-radius: 4px; }
        .steps h3 { margin-top: 0; }
        .steps ol { margin-left: 20px; }
        .steps li { margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Enable Two-Factor Authentication</h1>
        
        <div class="steps">
            <h3>Setup Steps:</h3>
            <ol>
                <li>Install <strong>Google Authenticator</strong> or <strong>Authy</strong> on your phone</li>
                <li>Scan the QR code below with the app</li>
                <li>Enter the 6-digit code to verify</li>
                <li>Save your backup codes in a safe place</li>
            </ol>
        </div>
        
        <div class="qr-code">
            <h3>Scan this QR Code:</h3>
            <!-- Simple text-based QR representation for demo -->
            <div style="font-size: 12px; margin: 20px 0;">
                📱 QR Code URL:<br>
                <code style="word-break: break-all; font-size: 10px;"><?= htmlspecialchars($qrCode) ?></code>
            </div>
            <p style="font-size: 12px; color: #666;">
                (In production, this would display an actual QR code image)<br>
                Use the secret key below if you can't scan:
            </p>
        </div>
        
        <div class="secret">
            <strong>Secret Key:</strong><br>
            <?= $secret ?>
        </div>
        
        <?php if(isset($errors) && $errors->any()): ?>
            <div class="error">
                <?php foreach($errors->all() as $error): ?>
                    <?= $error ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="/2fa-verify">
            <?= csrf_field() ?>
            <p><strong>Enter the 6-digit code from your app:</strong></p>
            <input type="text" name="code" maxlength="6" pattern="[0-9]{6}" placeholder="000000" required autofocus>
            <br>
            <button type="submit">Verify & Enable 2FA</button>
        </form>
        
        <p style="margin-top: 20px;">
            <a href="/dashboard" style="color: #007bff;">Cancel and go back</a>
        </p>
    </div>
</body>
</html>
