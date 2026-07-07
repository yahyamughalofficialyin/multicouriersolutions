<?php
/**
 * Operation Layout Header
 * Multi Courier Solutions Operations Terminal
 */
$operation_route = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Operations Console | <?= htmlspecialchars($site_name) ?></title>
  
  <!-- Reuse existing frontend style sheets -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/components.css">
  
  <style>
    :root {
      --sidebar-width: 260px;
    }
    body {
      background: var(--bg-soft-white);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      padding-top: 0;
    }
    
    /* Layout Wrapper */
    .op-wrapper {
      display: flex;
      flex: 1;
    }
    
    /* Sidebar styling */
    .op-sidebar {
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
    
    .op-sidebar-logo {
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

    .op-sidebar-logo img {
      height: 38px;
      object-fit: contain;
      filter: brightness(0) invert(1);
    }
    
    .op-sidebar-menu {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }
    
    .op-menu-link {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.8rem 1rem;
      border-radius: var(--radius-sm);
      font-weight: 600;
      font-size: 0.9rem;
      color: #94A3B8;
      transition: var(--transition-fast);
      text-decoration: none;
    }
    .op-menu-link:hover,
    .op-menu-link.active {
      color: #ffffff;
      background-color: var(--primary-royal);
    }
    
    /* Main panel area */
    .op-main {
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
    }
    
    /* Topbar Header */
    .op-topbar {
      height: 70px;
      background: #ffffff;
      border-bottom: 1px solid var(--border-color);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 2rem;
    }
    
    .op-topbar-user {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-weight: 700;
      color: var(--primary-navy);
      font-size: 0.95rem;
    }
    
    .op-topbar-avatar {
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
    .op-content-inner {
      padding: 2.5rem 2rem;
      flex: 1;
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

    .alert-flash-error {
      background: #FDE8E8;
      color: #9B1C1C;
      border: 1px solid #F8B4B4;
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

<div class="op-wrapper">
  <!-- Left Sidebar Navigation -->
  <aside class="op-sidebar">
    <div class="op-sidebar-logo">
      <img src="<?= BASE_URL ?>/public/assets/logo.png" alt="Logo">
      <span>Operations</span>
    </div>
    
    <nav style="flex: 1;">
      <ul class="op-sidebar-menu">
        <li>
          <a href="<?= OPERATION_URL ?>/pickup" class="op-menu-link <?= in_array($operation_route, ['', 'pickup', 'pickup/create_manifest']) ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
            Needs to Pickup
          </a>
        </li>
        <li>
          <a href="<?= OPERATION_URL ?>/deliver" class="op-menu-link <?= in_array($operation_route, ['deliver', 'deliver/create_manifest']) ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M20 8H4c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2v-8c0-1.1-.9-2-2-2zm-9 9H5v-2h6v2zm6 0h-4v-2h4v2zm3-4H5V11h15v2zM6 4h12v2H6V4z"/></svg>
            Needs to Deliver
          </a>
        </li>
        <li>
          <a href="<?= OPERATION_URL ?>/manifests" class="op-menu-link <?= in_array($operation_route, ['manifests', 'manifests/arrive']) ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H8V4h12v12z"/></svg>
            Handovers Manifest
          </a>
        </li>
        <li>
          <a href="<?= OPERATION_URL ?>/arrived" class="op-menu-link <?= in_array($operation_route, ['arrived', 'arrived/remanifest']) ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
            Arrived in Origin
          </a>
        </li>
        <li>
          <a href="<?= OPERATION_URL ?>/operation_manifests" class="op-menu-link <?= in_array($operation_route, ['operation_manifests', 'operation_manifests/save_routes', 'operation_manifests/reach']) ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
            Operation Manifests
          </a>
        </li>
      </ul>
    </nav>
    
    <div style="border-top:1px solid rgba(255,255,255,0.1); padding-top:1rem; display:flex; flex-direction:column; gap:0.5rem;">
      <a href="<?= BASE_URL ?>/" target="_blank" class="op-menu-link" style="color:#10B981;">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
        Go to Website
      </a>
      <a href="<?= OPERATION_URL ?>/logout" class="op-menu-link" style="color:#EF4444;">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M13 3h-2v10h2V3zm4 1.84l-1.4 1.4A6.97 6.97 0 0 1 19 12c0 3.87-3.13 7-7 7s-7-3.13-7-7c0-2.06.89-3.92 2.3-5.26L5.9 5.34C3.89 7.07 2.5 9.61 2.5 12.5c0 5.25 4.25 9.5 9.5 9.5s9.5-4.25 9.5-9.5c0-2.89-1.39-5.43-3.4-7.16z"/></svg>
        Sign Out
      </a>
    </div>
  </aside>

  <!-- Right Panel Container -->
  <main class="op-main">
    <!-- Topbar Area -->
    <header class="op-topbar">
      <div style="font-weight:700; color:var(--text-muted); font-size: 0.9rem; text-transform:uppercase; letter-spacing:0.02em;">
        Operations Terminal Desk
      </div>
      
      <div class="op-topbar-user">
        <div class="op-topbar-avatar">
          <?= strtoupper(substr($employee_name, 0, 1)) ?>
        </div>
        <span>Hello, <?= htmlspecialchars($employee_name) ?></span>
      </div>
    </header>
    
    <!-- Inner Content Area -->
    <div class="op-content-inner">
      <?php if (isset($_SESSION['flash_msg'])): ?>
        <?php
          $flashClass = 'alert-flash';
          if (strpos($_SESSION['flash_msg'], 'Error') === 0) {
              $flashClass = 'alert-flash-error';
          }
        ?>
        <div class="<?= $flashClass ?>">
          <span><?= htmlspecialchars($_SESSION['flash_msg']) ?></span>
          <button onclick="this.parentElement.remove();" style="background:none; border:none; cursor:pointer; font-size:1.2rem; font-weight:bold; color:inherit;">&times;</button>
        </div>
        <?php unset($_SESSION['flash_msg']); ?>
      <?php endif; ?>
