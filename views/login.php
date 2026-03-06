<div class="login-card">
    <div class="login-header">
        <div class="logo-circle">
            <span style="font-size: 24px;">🏨</span>
        </div>
        <?php
        $hour = (int) date('G');
        $greeting = 'Good Evening';
        if ($hour < 12)
            $greeting = 'Good Morning';
        elseif ($hour < 17)
            $greeting = 'Good Afternoon';
        ?>
        <h1><?= $greeting ?></h1>
        <p>Please enter your credentials to access the portal</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="error-banner">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span>⚠️</span>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        </div>
    <?php endif; ?>

    <form method="post" action="/login.php" class="login-form">
        <div class="form-group">
            <label>Email or Username</label>
            <div class="input-wrapper">
                <span class="input-icon">👤</span>
                <input type="text" name="email" required placeholder="Enter your identity">
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-wrapper">
                <span class="input-icon">🔐</span>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
        </div>

        <button type="submit" class="login-btn">
            <span>Sign In to Dashboard</span>
            <span class="btn-arrow">→</span>
        </button>
    </form>

    <div class="login-footer">
        <p>&copy; <?= date('Y') ?> Shehroze Hotel Management System</p>
    </div>
</div>

<style>
    .login-card {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(24px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 24px;
        padding: 48px;
        width: 100%;
        max-width: 460px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        color: white;
        animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .logo-circle {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-2) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
    }

    .login-header h1 {
        font-size: 28px;
        font-weight: 800;
        margin: 0 0 8px;
        letter-spacing: -0.02em;
        background: linear-gradient(to right, #fff, #cbd5e1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .login-header p {
        color: #94a3b8;
        font-size: 15px;
        margin: 0;
    }

    .login-form {
        display: grid;
        gap: 24px;
    }

    .form-group {
        display: grid;
        gap: 8px;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 600;
        color: #cbd5e1;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding-left: 4px;
    }

    .input-wrapper {
        position: relative;
    }

    .input-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 18px;
        opacity: 0.7;
    }

    .login-form input {
        width: 100%;
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 14px 16px 14px 48px;
        color: white;
        font-size: 15px;
        transition: all 0.3s ease;
        outline: none;
    }

    .login-form input:focus {
        border-color: var(--accent);
        background: rgba(15, 23, 42, 0.8);
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
    }

    .error-banner {
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #fca5a5;
        padding: 12px 16px;
        border-radius: 12px;
        margin-bottom: 24px;
        font-size: 14px;
        font-weight: 500;
    }

    .login-btn {
        background: linear-gradient(135deg, var(--accent) 0%, var(--accent-2) 100%);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 16px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.3s ease;
        margin-top: 8px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
    }

    .login-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.4);
        filter: brightness(1.1);
    }

    .login-btn:active {
        transform: translateY(0);
    }

    .btn-arrow {
        transition: transform 0.3s ease;
    }

    .login-btn:hover .btn-arrow {
        transform: translateX(4px);
    }

    .login-footer {
        text-align: center;
        margin-top: 40px;
        padding-top: 24px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .login-footer p {
        font-size: 12px;
        color: #64748b;
        margin: 0;
    }

    @media (max-width: 480px) {
        .login-card {
            padding: 32px 24px;
            border-radius: 0;
            max-width: none;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
    }
</style>