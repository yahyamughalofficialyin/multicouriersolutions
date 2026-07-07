<?php
/**
 * Booking Layout Header
 * Multi Courier Solutions Booking Terminal
 */
$booking_route = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking Terminal | <?= htmlspecialchars($site_name) ?></title>
  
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
      padding-top: 0;
    }
    
    /* Layout Wrapper */
    .booking-wrapper {
      display: flex;
      flex: 1;
    }
    
    /* Sidebar styling */
    .booking-sidebar {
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
    
    .booking-sidebar-logo {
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

    .booking-sidebar-logo img {
      height: 38px;
      object-fit: contain;
      filter: brightness(0) invert(1);
    }
    
    .booking-sidebar-menu {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }
    
    .booking-menu-link {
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
    .booking-menu-link:hover,
    .booking-menu-link.active {
      color: #ffffff;
      background-color: var(--primary-royal);
    }
    
    /* Main panel area */
    .booking-main {
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
    }
    
    /* Booking Top Header */
    .booking-topbar {
      height: 70px;
      background: #ffffff;
      border-bottom: 1px solid var(--border-color);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 2rem;
    }
    
    .booking-topbar-user {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-weight: 700;
      color: var(--primary-navy);
      font-size: 0.95rem;
    }
    
    .booking-topbar-avatar {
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
    .booking-content-inner {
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
  </style>
</head>
<body>

<div class="booking-wrapper">
  <!-- Left Sidebar Navigation -->
  <aside class="booking-sidebar">
    <div class="booking-sidebar-logo">
      <img src="<?= BASE_URL ?>/public/assets/logo.png" alt="Logo">
      <span>Booking Console</span>
    </div>
    
    <nav style="flex: 1;">
      <ul class="booking-sidebar-menu">
        <li>
          <a href="<?= BOOKING_URL ?>/dashboard" class="booking-menu-link <?= in_array($booking_route, ['', 'dashboard']) ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
            Booking Slide Form
          </a>
        </li>
        <li>
          <a href="<?= BOOKING_URL ?>/shipments" class="booking-menu-link <?= ($booking_route === 'shipments' || $booking_route === 'shipment') ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M4 14h6v-4H4v4zm0 5h6v-4H4v4zM4 9h6V5H4v4zm8 5h8v-4h-8v4zm0 5h8v-4h-8v4zM12 5v4h8V5h-8z"/></svg>
            Bookings Directory
          </a>
        </li>
        <li>
          <a href="<?= BOOKING_URL ?>/manifests" class="booking-menu-link <?= ($booking_route === 'manifests') ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H8V4h12v12z"/></svg>
            Handovers Manifest
          </a>
        </li>
        <li>
          <a href="<?= BOOKING_URL ?>/cash_sheets" class="booking-menu-link <?= ($booking_route === 'cash_sheets') ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.76 2.24-5 5-5s5 2.24 5 5c0 1.04-.42 1.99-1.07 2.75z"/></svg>
            Cash Deposit Sheet
          </a>
        </li>
      </ul>
    </nav>
    
    <div style="border-top:1px solid rgba(255,255,255,0.1); padding-top:1rem; display:flex; flex-direction:column; gap:0.5rem;">
      <a href="<?= BASE_URL ?>/" target="_blank" class="booking-menu-link" style="color:#10B981;">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
        Go to Website
      </a>
      <a href="<?= BOOKING_URL ?>/logout" class="booking-menu-link" style="color:#EF4444;">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M13 3h-2v10h2V3zm4 1.84l-1.4 1.4A6.97 6.97 0 0 1 19 12c0 3.87-3.13 7-7 7s-7-3.13-7-7c0-2.06.89-3.92 2.3-5.26L5.9 5.34C3.89 7.07 2.5 9.61 2.5 12.5c0 5.25 4.25 9.5 9.5 9.5s9.5-4.25 9.5-9.5c0-2.89-1.39-5.43-3.4-7.16z"/></svg>
        Sign Out
      </a>
    </div>
  </aside>

  <!-- Right Panel Container -->
  <main class="booking-main">
    <!-- Topbar Area -->
    <header class="booking-topbar">
      <div style="font-weight:700; color:var(--text-muted); font-size: 0.9rem;">
        BOOKING TERMINAL DESK
      </div>
      
      <div class="booking-topbar-user">
        <div class="booking-topbar-avatar">
          <?= strtoupper(substr($employee_name, 0, 1)) ?>
        </div>
        <span>Hello, <?= htmlspecialchars($employee_name) ?></span>
      </div>
    </header>
    
    <!-- Inner Content Area -->
    <div class="booking-content-inner">
      <?php if (isset($_SESSION['flash_msg'])): ?>
        <div class="alert-flash">
          <span><?= htmlspecialchars($_SESSION['flash_msg']) ?></span>
          <button onclick="this.parentElement.remove();" style="background:none; border:none; cursor:pointer; font-size:1.2rem; font-weight:bold; color:inherit;">&times;</button>
        </div>
        <?php unset($_SESSION['flash_msg']); ?>
      <?php endif; ?>
