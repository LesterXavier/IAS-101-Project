<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Simple Secure App</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; margin: 0; }
        .navbar { background: #dc3545; color: white; padding: 15px 30px; display: flex; justify-content: space-between; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; padding: 25px; border-radius: 8px; margin-bottom: 20px; }
        .btn { padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .admin-badge { background: #ffc107; color: #000; padding: 5px 15px; border-radius: 12px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: bold; }
        .badge-admin { background: #dc3545; color: white; padding: 3px 8px; border-radius: 4px; font-size: 12px; }
        .badge-user { background: #28a745; color: white; padding: 3px 8px; border-radius: 4px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>👑 Admin Panel</h2>
        <div>
            <span class="admin-badge">ADMIN ACCESS</span>
            <a href="/dashboard" class="btn" style="margin-left: 15px;">Back to Dashboard</a>
        </div>
    </div>
    
    <div class="container">
        <div class="card">
            <h2>📊 System Statistics</h2>
            <p><strong>Total Users:</strong> <?= $users->count() ?></p>
            <p><strong>Admins:</strong> <?= $users->where('role', 'admin')->count() ?></p>
            <p><strong>Regular Users:</strong> <?= $users->where('role', 'user')->count() ?></p>
            <p><strong>Users with 2FA:</strong> <?= $users->where('two_factor_enabled', true)->count() ?></p>
        </div>
        
        <div class="card">
            <h2>👥 All Users</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>2FA</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                    <tr>
                        <td><?= $user->id ?></td>
                        <td><?= htmlspecialchars($user->name) ?></td>
                        <td><?= htmlspecialchars($user->email) ?></td>
                        <td>
                            <?php if($user->role === 'admin'): ?>
                                <span class="badge-admin">ADMIN</span>
                            <?php else: ?>
                                <span class="badge-user">USER</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $user->two_factor_enabled ? '✅' : '❌' ?></td>
                        <td><?= $user->created_at->diffForHumans() ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="card" style="background: #fff3cd; border: 1px solid #ffc107;">
            <h3>⚠️ Admin-Only Access</h3>
            <p>This page demonstrates role-based access control. Only users with 'admin' role can view this page.</p>
            <p><strong>Try this:</strong> Login as a regular user and try to access <code>/admin</code> - you'll get a 403 Forbidden error!</p>
        </div>
    </div>
</body>
</html>
