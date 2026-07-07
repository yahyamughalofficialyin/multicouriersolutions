<?php
/**
 * Admin Layout Header
 * Multi Courier Solutions Dashboard
 */
$admin_route = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | <?= htmlspecialchars($site_name) ?></title>
  
  <!-- Reuse existing frontend style sheets -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/components.css">
  
  <style>
    :root {
      --sidebar-width: 250px;
    }
    body {
      background: var(--bg-soft-white);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      padding-top: 0; /* Override frontend header spacing */
    }
    
    /* Layout Wrapper */
    .admin-wrapper {
      display: flex;
      flex: 1;
    }
    
    /* Sidebar styling */
    .admin-sidebar {
      width: var(--sidebar-width);
      background-color: var(--primary-navy);
      color: #ffffff;
      padding: 2rem 1.25rem;
      display: flex;
      flex-direction: column;
      gap: 2rem;
      border-right: 1px solid rgba(255, 255, 255, 0.1);
      position: sticky;
      top: 0;
      height: 100vh;
      overflow-y: auto;
    }
    
    .admin-sidebar-logo {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 900;
      font-size: 1.1rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding-bottom: 1rem;
    }

    .admin-sidebar-logo img {
      height: 38px;
      object-fit: contain;
      filter: brightness(0) invert(1);
    }
    
    .admin-sidebar-menu {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }
    
    .admin-menu-link {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.8rem 1rem;
      border-radius: var(--radius-sm);
      font-weight: 600;
      font-size: 0.9rem;
      color: #94A3B8;
      transition: var(--transition-fast);
    }
    .admin-menu-link:hover,
    .admin-menu-link.active {
      color: #ffffff;
      background-color: var(--primary-royal);
    }
    
    /* Main panel area */
    .admin-main {
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
    }
    
    /* Admin Top Header */
    .admin-topbar {
      height: 70px;
      background: #ffffff;
      border-bottom: 1px solid var(--border-color);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 2rem;
    }
    
    .admin-topbar-user {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-weight: 700;
      color: var(--primary-navy);
      font-size: 0.95rem;
    }
    
    .admin-topbar-avatar {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: var(--bg-light-gray);
      color: var(--primary-royal);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      border: 2px solid var(--primary-royal);
    }
    
    /* Content Container */
    .admin-content-inner {
      padding: 2.5rem 2rem;
      flex: 1;
    }
    
    /* Metric Cards Grid */
    .metrics-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2.5rem;
    }
    
    .metric-card {
      background: #ffffff;
      border: 1px solid var(--border-color);
      border-radius: var(--radius-md);
      padding: 1.5rem;
      box-shadow: var(--shadow-sm);
      transition: var(--transition-smooth);
    }
    .metric-card:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow-md);
    }
    
    .metric-card-title {
      font-size: 0.8rem;
      color: var(--text-muted);
      font-weight: 700;
      text-transform: uppercase;
      margin-bottom: 0.5rem;
      letter-spacing: 0.05em;
    }
    
    .metric-card-value {
      font-size: 1.85rem;
      font-weight: 900;
      color: var(--primary-navy);
    }

    /* Flash Alerts styling */
    .alert-flash {
      background: #DEF7EC;
      color: #03543F;
      border: 1px solid #BCF0DA;
      border-radius: var(--radius-sm);
      padding: 1rem;
      margin-bottom: 2rem;
      font-weight: 600;
      font-size: 0.9rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
  </style>
</head>
<body>

<div class="admin-wrapper">
  <!-- Left Sidebar Navigation -->
  <aside class="admin-sidebar">
    <div class="admin-sidebar-logo">
      <img src="<?= BASE_URL ?>/public/assets/logo.png" alt="Logo">
      <span>Admin Console</span>
    </div>
    
    <nav style="flex: 1;">
      <ul class="admin-sidebar-menu">
        <li>
          <a href="<?= ADMIN_URL ?>/dashboard" class="admin-menu-link <?= in_array($admin_route, ['', 'dashboard']) ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
            Dashboard
          </a>
        </li>
        <li>
          <a href="<?= ADMIN_URL ?>/shipments" class="admin-menu-link <?= in_array($admin_route, ['shipments', 'shipment/edit']) ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M20 8h-3V4H3v12h2v3h12v-3h3V8zM6 15H5v-2h1v2zm0-4H5V9h1v2zm0-4H5V5h1v2zm9 8h-2v-2h2v2zm0-4h-2V9h2v2zm0-4h-2V5h2v2zm3 8h-1v-2h1v2zm0-4h-1V9h1v2z"/></svg>
            Waybills / Shipments
          </a>
        </li>
        <li>
          <a href="<?= ADMIN_URL ?>/content" class="admin-menu-link <?= ($admin_route === 'content') ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>
            CMS Copy Editor
          </a>
        </li>
        <li>
          <a href="<?= ADMIN_URL ?>/faqs" class="admin-menu-link <?= ($admin_route === 'faqs') ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 16h-2v-2h2v2zm1.07-7.75l-.9.92C12.45 11.9 12 12.5 12 14h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H7c0-2.76 2.24-5 5-5s5 2.24 5 5c0 1.04-.42 1.99-1.07 2.75z"/></svg>
            FAQs Manager
          </a>
        </li>
        <li>
          <a href="<?= ADMIN_URL ?>/careers" class="admin-menu-link <?= ($admin_route === 'careers') ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-6 0h-4V4h4v2z"/></svg>
            Jobs Postings
          </a>
        </li>
        <li>
          <a href="<?= ADMIN_URL ?>/applications" class="admin-menu-link <?= ($admin_route === 'applications') ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
            Submitted Resumes
          </a>
        </li>
        <li>
          <a href="<?= ADMIN_URL ?>/employees" class="admin-menu-link <?= ($admin_route === 'employees') ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
            Employee Directory
          </a>
        </li>
        <li>
          <a href="<?= ADMIN_URL ?>/settings" class="admin-menu-link <?= ($admin_route === 'settings') ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58c.18-.14.23-.41.12-.61l-1.92-3.32c-.12-.22-.37-.29-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54c-.04-.24-.24-.41-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96c-.22-.08-.47 0-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.09.63-.09.94s.02.64.07.94l-2.03 1.58c-.18.14-.23.41-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/></svg>
            Global Settings
          </a>
        </li>
      </ul>
    </nav>
    
    <div style="border-top:1px solid rgba(255,255,255,0.1); padding-top:1rem; display:flex; flex-direction:column; gap:0.5rem;">
      <a href="<?= BASE_URL ?>/" target="_blank" class="admin-menu-link" style="color:#10B981;">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
        Go to Frontend
      </a>
      <a href="<?= ADMIN_URL ?>/logout" class="admin-menu-link" style="color:#EF4444;">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M13 3h-2v10h2V3zm4 1.84l-1.4 1.4A6.97 6.97 0 0 1 19 12c0 3.87-3.13 7-7 7s-7-3.13-7-7c0-2.06.89-3.92 2.3-5.26L5.9 5.34C3.89 7.07 2.5 9.61 2.5 12.5c0 5.25 4.25 9.5 9.5 9.5s9.5-4.25 9.5-9.5c0-2.89-1.39-5.43-3.4-7.16z"/></svg>
        Sign Out
      </a>
    </div>
  </aside>

  <!-- Right Panel Container -->
  <main class="admin-main">
    <!-- Topbar Area -->
    <header class="admin-topbar">
      <div style="font-weight:700; color:var(--text-muted); font-size: 0.9rem;">
        LOGISTICS CONTROL CONTROL PANEL
      </div>
      
      <div class="admin-topbar-user">
        <div class="admin-topbar-avatar">
          <?= strtoupper(substr($admin_username, 0, 1)) ?>
        </div>
        <span>Hello, <?= htmlspecialchars($admin_username) ?></span>
      </div>
    </header>
    
    <!-- Inner Content Area -->
    <div class="admin-content-inner">
      <?php if (isset($_SESSION['flash_msg'])): ?>
        <div class="alert-flash">
          <span><?= htmlspecialchars($_SESSION['flash_msg']) ?></span>
          <button onclick="this.parentElement.remove();" style="background:none; border:none; cursor:pointer; font-size:1.2rem; font-weight:bold; color:inherit;">&times;</button>
        </div>
        <?php unset($_SESSION['flash_msg']); ?>
      <?php endif; ?>
