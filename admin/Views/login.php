<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Multi Courier Solutions</title>
  
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/components.css">
  
  <style>
    body {
      background: linear-gradient(135deg, var(--primary-navy) 0%, #152238 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
      padding-top: 0;
    }
    
    .login-container {
      width: 100%;
      max-width: 420px;
    }
    
    .login-card {
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: var(--radius-md);
      padding: 3rem 2.5rem;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
      text-align: center;
    }
    
    .login-logo {
      height: 52px;
      margin-bottom: 2rem;
      object-fit: contain;
      filter: brightness(0) invert(1);
    }
    
    .login-title {
      font-size: 1.5rem;
      font-weight: 800;
      color: #ffffff;
      margin-bottom: 0.5rem;
      letter-spacing: -0.01em;
    }
    
    .login-subtitle {
      font-size: 0.9rem;
      color: #94A3B8;
      margin-bottom: 2rem;
    }
    
    .form-group {
      text-align: left;
      margin-bottom: 1.25rem;
    }
    
    .form-label {
      color: #CBD5E1;
      font-weight: 600;
      font-size: 0.85rem;
      margin-bottom: 0.5rem;
      display: block;
    }
    
    .form-control {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      color: #ffffff;
      transition: var(--transition-fast);
    }
    .form-control:focus {
      background: rgba(255, 255, 255, 0.1);
      border-color: var(--primary-sky);
      box-shadow: 0 0 0 3px rgba(74, 163, 217, 0.25);
    }
    
    .alert-error {
      background: rgba(239, 68, 68, 0.1);
      border: 1px solid rgba(239, 68, 68, 0.2);
      color: #FCA5A5;
      font-size: 0.85rem;
      padding: 0.75rem 1rem;
      border-radius: var(--radius-sm);
      margin-bottom: 1.5rem;
      text-align: left;
      font-weight: 600;
    }
  </style>
</head>
<body>

<div class="login-container">
  <div class="login-card">
    <img src="<?= BASE_URL ?>/public/assets/logo.png" alt="Logo" class="login-logo">
    <h1 class="login-title">Control Panel Access</h1>
    <p class="login-subtitle">Sign in to manage logistics configurations</p>
    
    <?php if (!empty($error)): ?>
      <div class="alert-error">
        ✕ <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>
    
    <form action="" method="POST" style="display:flex; flex-direction:column; gap:0.25rem;">
      <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <input type="text" name="username" id="username" class="form-control" placeholder="admin" required autofocus>
      </div>
      
      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div style="position: relative;">
          <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required style="padding-right: 2.75rem;">
          <span id="toggle-password" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #94A3B8; font-size: 0.75rem; user-select: none; font-weight: 800; letter-spacing: 0.05em; transition: color 0.2s;" onmouseover="this.style.color='#ffffff';" onmouseout="this.style.color='#94A3B8';">SHOW</span>
        </div>
      </div>
      
      <button type="submit" class="btn btn-primary btn-magnetic" style="width: 100%; margin-top: 1rem; padding: 0.75rem;">
        Authenticate Terminal &rarr;
      </button>
    </form>
  </div>
</div>

<script>
  // Simple magnetic button effect hover
  document.addEventListener('DOMContentLoaded', () => {
    const btn = document.querySelector('.btn-magnetic');
    if (btn) {
      btn.addEventListener('mousemove', (e) => {
        const rect = btn.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width/2;
        const y = e.clientY - rect.top - rect.height/2;
        btn.style.transform = `translate(${x * 0.15}px, ${y * 0.15}px)`;
      });
      btn.addEventListener('mouseleave', () => {
        btn.style.transform = 'translate(0px, 0px)';
      });
    }

    const togglePassword = document.getElementById('toggle-password');
    const passwordInput = document.getElementById('password');
    if (togglePassword && passwordInput) {
      togglePassword.addEventListener('click', () => {
        if (passwordInput.type === 'password') {
          passwordInput.type = 'text';
          togglePassword.textContent = 'HIDE';
        } else {
          passwordInput.type = 'password';
          togglePassword.textContent = 'SHOW';
        }
      });
    }
  });
</script>

</body>
</html>
