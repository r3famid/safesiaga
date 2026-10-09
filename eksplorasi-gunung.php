<?php
/**
 * SafeSiaga - 3D Interior Volcano Exploration Prototype
 * Model Anatomi Cutaway 3D Presisi Menggunakan Model Gunung Asli SafeSiaga (volcano_island.glb)
 * Profil potongan dicocokkan 100% presisi dengan mesh asli gunung, saluran magma berpendar realistis, dan lapisan geologi terpadu.
 * Mode: LOCALHOST ONLY (Tanpa Deployment / Tanpa Push)
 */
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eksplorasi Interior Gunung Api 3D | SafeSiaga</title>
  <link rel="icon" type="image/png" href="assets/favicon.png?v=2">
  <link rel="shortcut icon" href="favicon.ico?v=2" type="image/x-icon">
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

  <!-- Three.js Import Map -->
  <script type="importmap">
  {
    "imports": {
      "three": "https://unpkg.com/three@0.160.0/build/three.module.js",
      "three/addons/": "https://unpkg.com/three@0.160.0/examples/jsm/"
    }
  }
  </script>

  <style>
    :root {
      --bg-dark: #07090e;
      --panel-bg: rgba(13, 17, 26, 0.90);
      --panel-border: rgba(255, 255, 255, 0.12);
      --magma-core: #ff3700;
      --magma-glow: #ff7700;
      --safesiaga-blue: #0284c7;
      --text-main: #f8fafc;
      --text-muted: #94a3b8;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body, html {
      width: 100%;
      height: 100%;
      overflow: hidden;
      position: fixed;
      inset: 0;
      background-color: var(--bg-dark);
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
      color: var(--text-main);
      user-select: none;
      -webkit-font-smoothing: antialiased;
    }

    #canvas-container {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      z-index: 1;
      cursor: grab;
    }
    #canvas-container:active { cursor: grabbing; }

    /* Loading Overlay */
    #loading-screen {
      position: absolute;
      inset: 0;
      z-index: 50;
      background: #07090e;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 18px;
      transition: opacity 0.5s ease, visibility 0.5s ease;
    }
    #loading-screen.fade-out { opacity: 0; visibility: hidden; }
    .loading-spinner {
      width: 48px;
      height: 48px;
      border: 3px solid rgba(255, 119, 0, 0.2);
      border-top-color: #ff7700;
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .loading-text { font-size: 13px; font-weight: 600; color: #94a3b8; letter-spacing: 0.5px; }

    /* HUD Layer */
    .hud-layer {
      position: fixed;
      inset: 0;
      width: 100vw;
      height: 100vh;
      overflow: hidden;
      pointer-events: none;
      z-index: 10;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 24px 32px;
      box-sizing: border-box;
    }

    .interactive { pointer-events: auto; }

    .top-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
      box-sizing: border-box;
    }
    }

    .brand-wrap {
      display: flex;
      align-items: center;
      gap: 14px;
      background: var(--panel-bg);
      backdrop-filter: blur(14px);
      padding: 8px 18px 8px 12px;
      border-radius: 12px;
      border: 1px solid var(--panel-border);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
    }
    .brand-wrap img { height: 32px; width: auto; object-fit: contain; }

    .brand-text h1 {
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 0.5px;
      color: #ffffff;
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .brand-text p { font-size: 11px; color: var(--text-muted); font-weight: 500; }

    .badge-prototype {
      font-size: 9px;
      font-weight: 700;
      letter-spacing: 0.5px;
      padding: 2px 6px;
      background: rgba(2, 132, 199, 0.2);
      border: 1px solid rgba(2, 132, 199, 0.4);
      color: #38bdf8;
      border-radius: 4px;
    }

    .top-actions { display: flex; align-items: center; gap: 10px; }

    .hud-btn {
      background: var(--panel-bg);
      border: 1px solid var(--panel-border);
      color: #e2e8f0;
      padding: 9px 14px;
      border-radius: 10px;
      font-family: inherit;
      font-size: 12px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
      backdrop-filter: blur(8px);
    }
    .hud-btn:hover {
      background: rgba(30, 41, 59, 0.95);
      border-color: rgba(255, 255, 255, 0.25);
      color: #ffffff;
      transform: translateY(-1px);
    }
    .hud-btn:focus-visible { outline: 2px solid var(--safesiaga-blue); outline-offset: 2px; }
    .hud-btn.active {
      background: rgba(2, 132, 199, 0.25);
      border-color: #38bdf8;
      color: #ffffff;
    }

    /* Vertical Navigation Checkpoints */
    .vertical-nav {
      position: absolute;
      left: 32px;
      top: 50%;
      transform: translateY(-50%);
      display: flex;
      flex-direction: column;
      gap: 16px;
      background: var(--panel-bg);
      backdrop-filter: blur(14px);
      padding: 20px 18px;
      border-radius: 16px;
      border: 1px solid var(--panel-border);
      box-shadow: 0 16px 36px rgba(0, 0, 0, 0.5);
    }

    .nav-track-line {
      position: absolute;
      left: 32px;
      top: 33px;
      bottom: 33px;
      width: 2px;
      background: rgba(255, 255, 255, 0.12);
      border-radius: 2px;
      z-index: 1;
    }

    .nav-track-progress {
      position: absolute;
      left: 32px;
      top: 33px;
      height: 0px;
      width: 2px;
      background: linear-gradient(to bottom, #38bdf8 0%, #ff7700 70%, #ff3700 100%);
      box-shadow: 0 0 8px rgba(255, 119, 0, 0.6);
      border-radius: 2px;
      z-index: 2;
      transition: height 0.08s linear;
    }

    .nav-item {
      position: relative;
      z-index: 3;
      display: flex;
      align-items: center;
      gap: 14px;
      cursor: pointer;
      background: transparent;
      border: none;
      color: var(--text-muted);
      text-align: left;
      font-family: inherit;
      padding: 4px 6px;
      border-radius: 8px;
      transition: all 0.2s ease;
    }
    .nav-item:hover { color: #ffffff; }
    .nav-item:focus-visible { outline: 2px solid var(--safesiaga-blue); }

    .nav-dot {
      width: 18px;
      height: 18px;
      border-radius: 50%;
      background: #111827;
      border: 2px solid rgba(255, 255, 255, 0.25);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
      flex-shrink: 0;
    }

    .nav-dot-inner {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: transparent;
      transition: all 0.3s ease;
    }

    .nav-label { display: flex; flex-direction: column; gap: 2px; }
    .nav-pct {
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
      font-size: 11px;
      color: #64748b;
      font-weight: 600;
      letter-spacing: 0.2px;
      transition: color 0.2s ease;
    }
    .nav-title {
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
      font-size: 13.5px;
      font-weight: 600;
      color: #94a3b8;
      white-space: nowrap;
      letter-spacing: -0.1px;
      transition: color 0.2s ease;
    }

    .nav-item:hover .nav-title { color: #ffffff; }
    .nav-item:hover .nav-pct { color: #94a3b8; }

    .nav-item.active .nav-dot {
      border-color: #ff7700;
      background: #24130b;
      box-shadow: 0 0 12px rgba(255, 119, 0, 0.6);
      transform: scale(1.15);
    }
    .nav-item.active .nav-dot-inner { background: #ffaa00; }
    .nav-item.active .nav-title { color: #ffffff; font-weight: 700; }
    .nav-item.active .nav-pct { color: #ff9900; font-weight: 700; }

    /* Educational Card */
    .edu-panel {
      position: absolute;
      right: 32px;
      top: 50%;
      transform: translateY(-50%);
      width: 400px;
      max-width: calc(100vw - 64px);
      background: var(--panel-bg);
      backdrop-filter: blur(16px);
      border: 1px solid var(--panel-border);
      border-radius: 18px;
      padding: 24px;
      box-shadow: 0 20px 48px rgba(0, 0, 0, 0.6);
      transition: opacity 0.3s ease, transform 0.3s ease;
    }

    .edu-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 12px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      padding-bottom: 12px;
    }

    .edu-tag {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: #ffaa00;
    }
    .edu-tag .material-symbols-outlined { font-size: 16px; }

    .stage-number {
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.3px;
      color: var(--text-muted);
      background: rgba(255, 255, 255, 0.08);
      padding: 3px 10px;
      border-radius: 20px;
    }

    .edu-title { font-size: 20px; font-weight: 800; line-height: 1.3; margin-bottom: 6px; color: #ffffff; }
    .edu-subtitle { font-size: 12px; font-weight: 600; color: #38bdf8; margin-bottom: 12px; }
    .edu-desc { font-size: 13px; line-height: 1.6; color: #cbd5e1; margin-bottom: 16px; }

    .edu-metrics {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
      margin-bottom: 16px;
      background: rgba(0, 0, 0, 0.3);
      padding: 12px;
      border-radius: 10px;
      border: 1px solid rgba(255, 255, 255, 0.04);
    }
    .metric-box { display: flex; flex-direction: column; }
    .metric-label { font-size: 10px; font-weight: 500; color: var(--text-muted); margin-bottom: 4px; }
    .metric-value {
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
      font-size: 12.5px;
      font-weight: 700;
      color: #f8fafc;
      font-variant-numeric: tabular-nums;
    }

    .edu-fact-box {
      background: rgba(255, 120, 0, 0.08);
      border-left: 3px solid #ff7700;
      padding: 10px 12px;
      border-radius: 4px 8px 8px 4px;
    }
    .edu-fact-title {
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: #ffaa00;
      margin-bottom: 3px;
      display: flex;
      align-items: center;
      gap: 4px;
    }
    .edu-fact-text { font-size: 11px; line-height: 1.45; color: #e2e8f0; }

    /* Bottom Control Bar */
    .bottom-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
    }

    .depth-slider-wrap {
      display: flex;
      align-items: center;
      gap: 14px;
      background: var(--panel-bg);
      backdrop-filter: blur(12px);
      padding: 10px 20px;
      border-radius: 14px;
      border: 1px solid var(--panel-border);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
      min-width: 400px;
    }
    .slider-label { font-size: 11px; font-weight: 600; color: var(--text-muted); white-space: nowrap; }
    .custom-range { flex: 1; accent-color: #ff7700; cursor: pointer; height: 6px; border-radius: 3px; }
    .depth-pct-badge {
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
      font-size: 14px;
      font-weight: 800;
      color: #ffaa00;
      min-width: 48px;
      text-align: right;
      font-variant-numeric: tabular-nums;
    }

    .controls-hint {
      display: flex;
      align-items: center;
      gap: 16px;
      background: var(--panel-bg);
      backdrop-filter: blur(12px);
      padding: 10px 18px;
      border-radius: 14px;
      border: 1px solid var(--panel-border);
      font-size: 12px;
      color: var(--text-muted);
    }
    .hint-item { display: flex; align-items: center; gap: 6px; }
    .kbd-chip {
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 6px;
      padding: 2px 7px;
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, sans-serif;
      font-size: 11px;
      font-weight: 600;
      color: #ffffff;
    }

    /* Modal Dialog */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.8);
      backdrop-filter: blur(8px);
      z-index: 100;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .modal-overlay.open { display: flex; }
    .modal-card {
      background: #0d121c;
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 20px;
      width: 100%;
      max-width: 680px;
      max-height: 85vh;
      overflow-y: auto;
      padding: 28px;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.8);
      position: relative;
    }
    .modal-close {
      position: absolute;
      top: 20px;
      right: 20px;
      background: rgba(255, 255, 255, 0.08);
      border: none;
      color: #cbd5e1;
      width: 32px;
      height: 32px;
      border-radius: 8px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s ease;
    }
    .modal-close:hover { background: rgba(255, 255, 255, 0.2); color: #ffffff; }

    /* 3D Hotspot Pin */
    .hotspot-pin {
      position: absolute;
      transform: translate(-50%, -50%);
      pointer-events: auto;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 6px;
      background: rgba(13, 17, 26, 0.90);
      border: 1px solid rgba(255, 119, 0, 0.5);
      padding: 4px 10px;
      border-radius: 20px;
      color: #f8fafc;
      font-size: 11px;
      font-weight: 600;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.6);
      backdrop-filter: blur(6px);
      transition: all 0.2s ease;
      z-index: 5;
    }
    .hotspot-pin:hover {
      background: rgba(255, 119, 0, 0.3);
      border-color: #ffaa00;
      transform: translate(-50%, -50%) scale(1.08);
    }
    .hotspot-pin-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #ff7700;
      box-shadow: 0 0 8px #ff7700;
    }

    @media (max-width: 1024px) {
      .hud-layer {
        padding: 8px 10px;
        padding-top: max(8px, env(safe-area-inset-top));
        padding-bottom: max(8px, env(safe-area-inset-bottom));
        pointer-events: none;
      }
      .vertical-nav { display: none !important; }
      .controls-hint { display: none !important; }
      .bottom-bar { display: none !important; }

      /* Sleek Native Mobile Header */
      .top-header {
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
      }
      .brand-wrap {
        padding: 5px 8px;
        gap: 6px;
        border-radius: 10px;
        background: rgba(10, 14, 24, 0.94);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.6);
        flex-shrink: 0;
        display: flex;
        align-items: center;
      }
      .brand-wrap img { height: 22px; width: auto; }
      .brand-text { display: none; }

      .top-actions {
        gap: 4px;
        flex-wrap: nowrap;
        flex-shrink: 0;
        align-items: center;
      }
      .hud-btn {
        padding: 6px 8px;
        font-size: 11px;
        border-radius: 8px;
        gap: 3px;
        min-height: 32px;
        background: rgba(10, 14, 24, 0.94);
        border: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.5);
      }
      .hud-btn span:not(.material-symbols-outlined) { display: none; }
      .hud-btn .material-symbols-outlined { font-size: 17px !important; }

      /* Allow text badges on mobile for Tour and Language buttons */
      #btn-back-sesi1 span:not(.material-symbols-outlined) { display: none !important; }
      #btn-tour .tour-badge-mobile { display: inline-block !important; font-size: 10px; font-weight: 700; color: #fff; margin-left: 2px; }
      #btn-lang .lang-badge-mobile { display: inline-block !important; font-size: 10.5px; font-weight: 800; color: #ffaa00; margin-left: 2px; }

      /* Tour button accent styling */
      #btn-tour {
        background: rgba(234, 88, 12, 0.28) !important;
        border-color: rgba(249, 115, 22, 0.7) !important;
        color: #ffffff !important;
      }
      #btn-tour.active {
        background: rgba(234, 88, 12, 0.7) !important;
        border-color: #ffaa00 !important;
        box-shadow: 0 0 12px rgba(255, 119, 0, 0.6) !important;
      }

      /* Replace scissors (cutaway) with audio button on mobile */
      #btn-cutaway {
        display: none !important;
      }
      #btn-audio {
        display: inline-flex !important;
      }

      /* Only hide secondary desktop controls on mobile */
      #btn-mode, .hud-btn[href*="dashboard"] {
        display: none !important;
      }

      /* Native Bottom Sheet Drawer */
      .edu-panel {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        top: auto;
        width: 100%;
        max-width: 100%;
        transform: none;
        border-radius: 20px 20px 0 0;
        background: rgba(10, 14, 24, 0.96);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-bottom: none;
        padding: 8px 14px 12px 14px;
        padding-bottom: max(12px, env(safe-area-inset-bottom));
        box-shadow: 0 -12px 36px rgba(0, 0, 0, 0.8);
        z-index: 45;
        transition: max-height 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        max-height: 108px; /* Collapsed Peek Bar by Default */
        overflow: hidden;
      }
      .edu-panel.sheet-expanded {
        max-height: 72vh;
        overflow-y: auto;
      }

      .sheet-drag-handle {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        padding: 2px 0 5px 0;
        cursor: pointer;
      }
      .sheet-handle-bar {
        width: 38px;
        height: 4px;
        border-radius: 2px;
        background: rgba(255, 255, 255, 0.35);
      }

      .mobile-dock-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 7px;
      }
      .dock-stage-info {
        display: flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
      }
      .dock-stage-num {
        font-size: 9.5px;
        font-weight: 700;
        color: #ffaa00;
        background: rgba(255, 170, 0, 0.12);
        border: 1px solid rgba(255, 170, 0, 0.3);
        padding: 1.5px 6px;
        border-radius: 5px;
        flex-shrink: 0;
      }
      .dock-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }
      .btn-sheet-toggle {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 3px 8px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #cbd5e1;
        font-size: 10.5px;
        font-weight: 600;
        cursor: pointer;
        flex-shrink: 0;
      }

      .mobile-scrub-row {
        display: flex;
        align-items: center;
        gap: 6px;
        width: 100%;
      }
      .mobile-step-btn {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
      }
      .mobile-slider-wrap {
        flex: 1;
        display: flex;
        align-items: center;
      }
      .mobile-slider-wrap input[type=range] {
        width: 100%;
        accent-color: #ff7700;
        height: 5px;
      }
      .mobile-pct-text {
        font-size: 12px;
        font-weight: 800;
        color: #ffaa00;
        min-width: 36px;
        text-align: right;
        flex-shrink: 0;
      }

      .sheet-details-content {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        display: none;
      }
      .edu-panel.sheet-expanded .sheet-details-content {
        display: block;
      }

      .edu-metrics {
        gap: 6px;
        padding: 8px 10px;
        margin-bottom: 10px;
      }
      .metric-label { font-size: 8.5px; }
      .metric-value { font-size: 10.5px; }

      .dock-actions {
        display: flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
      }
      .btn-dock-tour {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 3px 8px;
        border-radius: 16px;
        background: rgba(234, 88, 12, 0.28);
        border: 1px solid rgba(249, 115, 22, 0.7);
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 700;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.2s ease;
      }
      .btn-dock-tour.active {
        background: rgba(234, 88, 12, 0.75);
        border-color: #ffaa00;
        box-shadow: 0 0 10px rgba(255, 119, 0, 0.6);
      }

      .btn-sheet-tour-banner {
        width: 100%;
        margin-bottom: 12px;
        padding: 9px 14px;
        border-radius: 12px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.35) 0%, rgba(194, 65, 12, 0.20) 100%);
        border: 1px solid rgba(249, 115, 22, 0.75);
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        cursor: pointer;
        box-shadow: 0 4px 16px rgba(234, 88, 12, 0.25);
        transition: all 0.2s ease;
      }
      .btn-sheet-tour-banner.active {
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.75) 0%, rgba(194, 65, 12, 0.50) 100%);
        border-color: #ffaa00;
        box-shadow: 0 0 16px rgba(255, 119, 0, 0.6);
      }

      .btn-collapse-bottom {
        width: 100%;
        margin-top: 10px;
        padding: 7px 12px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #cbd5e1;
        font-size: 11px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        cursor: pointer;
      }
    }

    @media (min-width: 1025px) {
      .sheet-drag-handle, .mobile-dock-header, .mobile-scrub-row, .btn-collapse-bottom, .btn-dock-tour, .btn-sheet-tour-banner, .tour-badge-mobile, .lang-badge-mobile {
        display: none !important;
      }
      .sheet-details-content {
        display: block !important;
      }
    }

    /* Tour Leader HUD Badge & Equalizer */
    .tour-leader-box {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px 12px;
      background: rgba(234, 88, 12, 0.12);
      border: 1px solid rgba(249, 115, 22, 0.35);
      border-radius: 12px;
      margin-bottom: 12px;
      backdrop-filter: blur(8px);
      transition: all 0.3s ease;
    }
    .tour-leader-box.speaking {
      background: rgba(234, 88, 12, 0.22);
      border-color: rgba(249, 115, 22, 0.75);
      box-shadow: 0 0 16px rgba(249, 115, 22, 0.25);
    }
    .tour-leader-avatar {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: rgba(249, 115, 22, 0.20);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .tour-leader-content {
      flex: 1;
      min-width: 0;
    }
    .tour-leader-name {
      font-size: 10px;
      font-weight: 700;
      color: #fdba74;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .tour-leader-status {
      font-size: 11px;
      color: #cbd5e1;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      margin-top: 1px;
    }
    .tour-equalizer {
      display: none;
      align-items: flex-end;
      gap: 2.5px;
      height: 16px;
      flex-shrink: 0;
    }
    .tour-leader-box.speaking .tour-equalizer {
      display: flex;
    }
    .eq-bar {
      width: 3px;
      background: #f97316;
      border-radius: 2px;
      animation: eqBounce 0.7s ease-in-out infinite alternate;
    }
    .eq-bar:nth-child(1) { height: 6px; animation-delay: 0.1s; }
    .eq-bar:nth-child(2) { height: 15px; animation-delay: 0.25s; }
    .eq-bar:nth-child(3) { height: 9px; animation-delay: 0.15s; }
    .eq-bar:nth-child(4) { height: 13px; animation-delay: 0.35s; }
    @keyframes eqBounce {
      0% { height: 4px; }
      100% { height: 16px; }
    }
  </style>
</head>
<body>

  <!-- Loading Screen -->
  <div id="loading-screen">
    <div class="loading-spinner"></div>
    <div class="loading-text">Memuat Model 3D Gunung Api SafeSiaga...</div>
  </div>

  <!-- Three.js Canvas Container -->
  <div id="canvas-container"></div>

  <!-- 3D Hotspot Overlay -->
  <div id="hotspots-overlay" style="position:fixed;inset:0;width:100vw;height:100vh;overflow:hidden;pointer-events:none;z-index:5;"></div>

  <!-- HUD Interface Layer -->
  <div class="hud-layer">
    
    <!-- Top Header -->
    <header class="top-header">
      <div class="brand-wrap interactive">
        <a href="index.php" style="display:flex;align-items:center;text-decoration:none;" title="Kembali ke Beranda SafeSiaga">
          <img src="assets/logosafesiaga_white.png" alt="SafeSiaga Logo" onerror="this.src='assets/logo.png'">
        </a>
        <div class="brand-text">
          <h1>Eksplorasi Interior Gunung Api <span class="badge-prototype" style="background:#ea580c;color:#fff;">SESI 2: INTERIOR</span></h1>
          <p>Model Anatomi Cutaway 3D Gunung Api Asli SafeSiaga</p>
        </div>
      </div>

      <div class="top-actions interactive">
        <a href="index.php" id="btn-back-sesi1" class="hud-btn" style="text-decoration:none;" title="Kembali ke Sesi 1 (Pendakian Eksterior Gunung)">
          <span class="material-symbols-outlined" style="font-size:18px;">arrow_back</span>
          <span>Sesi 1: Eksterior</span>
        </a>

        <button id="btn-cutaway" class="hud-btn active" title="Ubah tampilan antara potongan interior cutaway dan gunung utuh">
          <span class="material-symbols-outlined" style="font-size:18px;">content_cut</span>
          <span>Potongan Interior: Aktif</span>
        </button>

        <button id="btn-audio" class="hud-btn" title="Nyalakan suara ambient vulkanik (synthesizer)" aria-label="Suara Ambient">
          <span class="material-symbols-outlined" style="font-size:18px;">volume_off</span>
          <span>Audio: Nonaktif</span>
        </button>

        <button id="btn-tour" class="hud-btn" title="Mulai tur otomatis terpandu dari kawah ke kerak bumi">
          <span id="btn-tour-icon" class="material-symbols-outlined" style="font-size:18px;">play_arrow</span>
          <span id="btn-tour-text" class="tour-text-desktop">Tur Terpandu</span>
          <span id="btn-tour-badge-mobile" class="tour-badge-mobile">Tur</span>
        </button>

        <button id="btn-lang" class="hud-btn" title="Ganti Bahasa Audio & Informasi (ID / EN)">
          <span class="material-symbols-outlined" style="font-size:18px;">language</span>
          <span id="btn-lang-text" class="lang-text-desktop">Bahasa: ID</span>
          <span id="btn-lang-badge-mobile" class="lang-badge-mobile">ID</span>
        </button>

        <button id="btn-guide-voice" class="hud-btn active" title="Nyalakan / Nonaktifkan Suara Pemandu Tur Geologi (Tour Leader)">
          <span class="material-symbols-outlined" style="font-size:18px;">record_voice_over</span>
          <span>Pemandu: Aktif</span>
        </button>

        <button id="btn-mode" class="hud-btn" title="Ubah antara mode scroll sinematik atau inspeksi orbit bebas">
          <span class="material-symbols-outlined" style="font-size:18px;">3d_rotation</span>
          <span>Mode: Scroll Sinematik</span>
        </button>

        <button id="btn-info" class="hud-btn" title="Buka panduan geologi & vulkanologi lengkap">
          <span class="material-symbols-outlined" style="font-size:18px;">menu_book</span>
          <span>Panduan Sains</span>
        </button>

        <a href="index.php#dashboard" class="hud-btn active" style="text-decoration:none; background: rgba(234, 88, 12, 0.25); border-color: rgba(249, 115, 22, 0.6); color: #fff;" title="Masuk ke Dashboard Utama SafeSiaga">
          <span class="material-symbols-outlined" style="font-size:18px;">dashboard</span>
          <span>Ke Dashboard</span>
          <span class="material-symbols-outlined" style="font-size:16px;">arrow_forward</span>
        </a>
      </div>
    </header>

    <!-- Vertical Stage Checkpoints (Left Side) -->
    <nav class="vertical-nav interactive" aria-label="Posisi Eksplorasi Interior">
      <div id="nav-track-line" class="nav-track-line"></div>
      <div id="nav-progress-bar" class="nav-track-progress"></div>

      <button class="nav-item active" data-depth="0.0">
        <div class="nav-dot"><div class="nav-dot-inner"></div></div>
        <div class="nav-label">
          <span class="nav-pct">Kedalaman 0%</span>
          <span class="nav-title">Kawah & Kaldera</span>
        </div>
      </button>

      <button class="nav-item" data-depth="0.25">
        <div class="nav-dot"><div class="nav-dot-inner"></div></div>
        <div class="nav-label">
          <span class="nav-pct">Kedalaman 25%</span>
          <span class="nav-title">Tubuh Gunung</span>
        </div>
      </button>

      <button class="nav-item" data-depth="0.50">
        <div class="nav-dot"><div class="nav-dot-inner"></div></div>
        <div class="nav-label">
          <span class="nav-pct">Kedalaman 50%</span>
          <span class="nav-title">Saluran Magma</span>
        </div>
      </button>

      <button class="nav-item" data-depth="0.70">
        <div class="nav-dot"><div class="nav-dot-inner"></div></div>
        <div class="nav-label">
          <span class="nav-pct">Kedalaman 70%</span>
          <span class="nav-title">Ruang Magma</span>
        </div>
      </button>

      <button class="nav-item" data-depth="0.85">
        <div class="nav-dot"><div class="nav-dot-inner"></div></div>
        <div class="nav-label">
          <span class="nav-pct">Kedalaman 85%</span>
          <span class="nav-title">Batuan Dasar & Intrusi</span>
        </div>
      </button>

      <button class="nav-item" data-depth="1.0">
        <div class="nav-dot"><div class="nav-dot-inner"></div></div>
        <div class="nav-label">
          <span class="nav-pct">Kedalaman 100%</span>
          <span class="nav-title">Kerak Bumi & Mantel</span>
        </div>
      </button>
    </nav>

    <!-- Educational Panel (Right Side on Desktop / Native Bottom Sheet on Mobile) -->
    <aside id="edu-card" class="edu-panel interactive" aria-live="polite">
      <!-- Mobile Drag Handle -->
      <div id="sheet-handle" class="sheet-drag-handle">
        <div class="sheet-handle-bar"></div>
      </div>

      <!-- Mobile Dock Summary Header -->
      <div class="mobile-dock-header">
        <div class="dock-stage-info">
          <span id="dock-stage-num" class="dock-stage-num">TAHAP 1 / 6</span>
          <span id="dock-title" class="dock-title">Kawah & Kaldera Puncak</span>
        </div>
        <div class="dock-actions">
          <button id="btn-dock-tour" type="button" class="btn-dock-tour" title="Mulai Tur Terpandu">
            <span id="btn-dock-tour-icon" class="material-symbols-outlined" style="font-size:15px;">play_arrow</span>
            <span id="btn-dock-tour-text">Tur</span>
          </button>
          <button id="btn-sheet-toggle" type="button" class="btn-sheet-toggle">
            <span>Detail Info</span>
            <span class="material-symbols-outlined" style="font-size:16px;">expand_less</span>
          </button>
        </div>
      </div>

      <!-- Mobile Scrub Control Bar -->
      <div class="mobile-scrub-row">
        <button id="btn-prev-stage" type="button" class="mobile-step-btn" title="Tahap Sebelumnya">
          <span class="material-symbols-outlined" style="font-size:18px;">chevron_left</span>
        </button>
        <div class="mobile-slider-wrap">
          <input type="range" id="depth-slider-mobile" class="custom-range" min="0" max="100" value="0" step="0.1" aria-label="Pengatur Kedalaman Eksplorasi">
        </div>
        <button id="btn-next-stage" type="button" class="mobile-step-btn" title="Tahap Berikutnya">
          <span class="material-symbols-outlined" style="font-size:18px;">chevron_right</span>
        </button>
        <span id="depth-pct-mobile" class="mobile-pct-text">0%</span>
      </div>

      <!-- Collapsible Detailed Content (Always open on desktop, collapsible on mobile) -->
      <div id="sheet-details-content" class="sheet-details-content">
        <div class="edu-header">
          <span class="edu-tag">
            <span class="material-symbols-outlined">volcano</span>
            <span id="edu-tag-text">Zona Permukaan</span>
          </span>
          <span id="edu-stage-num" class="stage-number">TAHAP 1 / 6</span>
        </div>

        <!-- Tour Leader Voice HUD Badge -->
        <div id="tour-leader-box" class="tour-leader-box">
          <div class="tour-leader-avatar">
            <span class="material-symbols-outlined" style="font-size:18px;color:#f97316;">support_agent</span>
          </div>
          <div class="tour-leader-content">
            <div class="tour-leader-name">Pemandu Tur Geologi (Maya - SafeSiaga)</div>
            <div id="tour-leader-status" class="tour-leader-status">Siap Memandu Eksplorasi</div>
          </div>
          <div class="tour-equalizer" aria-hidden="true">
            <span class="eq-bar"></span>
            <span class="eq-bar"></span>
            <span class="eq-bar"></span>
            <span class="eq-bar"></span>
          </div>
        </div>

        <!-- Tour Banner CTA inside Expanded Sheet -->
        <button id="btn-sheet-start-tour" type="button" class="btn-sheet-tour-banner">
          <span id="btn-sheet-tour-icon" class="material-symbols-outlined" style="font-size:20px;">play_circle</span>
          <span id="btn-sheet-tour-text">Mulai Tur Terpandu Otomatis (Tahap 1 - 6)</span>
        </button>

        <h2 id="edu-title" class="edu-title">Kawah & Kaldera Puncak</h2>
        <p id="edu-subtitle" class="edu-subtitle">Ketinggian +2.930 m dpl, Ventilasi Puncak & Kubah Lava</p>
        <p id="edu-desc" class="edu-desc">
          Kawah kepundan utama adalah pintu keluar gas vulkanik, abu, dan material piroklastik ke atmosfer. Terbentuk dari ledakan eksplosif atau runtuhnya kubah lava setelah letusan besar.
        </p>

        <div class="edu-metrics">
          <div class="metric-box">
            <span class="metric-label">Kedalaman</span>
            <span id="metric-depth" class="metric-value">+2.930 m</span>
          </div>
          <div class="metric-box">
            <span class="metric-label">Suhu Rata-rata</span>
            <span id="metric-temp" class="metric-value">24°C</span>
          </div>
          <div class="metric-box">
            <span class="metric-label">Tekanan Gas</span>
            <span id="metric-pressure" class="metric-value">1.0 atm</span>
          </div>
        </div>

        <div class="edu-fact-box">
          <div class="edu-fact-title">
            <span class="material-symbols-outlined" style="font-size:14px;">lightbulb</span>
            Fakta Vulkanologi
          </div>
          <p id="edu-fact" class="edu-fact-text">
            Sebagian besar gunung api di Indonesia adalah stratovolcano tipe komposit (seperti Merapi, Sinabung, Kelud) yang dibangun oleh letusan berselang-seling selama puluhan ribu tahun.
          </p>
        </div>

        <button id="btn-collapse-bottom" type="button" class="btn-collapse-bottom">
          <span class="material-symbols-outlined" style="font-size:16px;">expand_more</span>
          <span>Sembunyikan Detail (Lihat 3D Utuh)</span>
        </button>
      </div>
    </aside>

    <!-- Bottom Controls & Scrub Bar -->
    <footer class="bottom-bar">
      <div class="depth-slider-wrap interactive">
        <span class="slider-label">KEDALAMAN EKSPLORASI</span>
        <input type="range" id="depth-slider" class="custom-range" min="0" max="100" value="0" step="0.1" aria-label="Pengatur Kedalaman Eksplorasi">
        <span id="depth-pct-display" class="depth-pct-badge">0%</span>
      </div>

      <div class="controls-hint interactive">
        <div class="hint-item">
          <span class="kbd-chip">Scroll Mouse</span>
          <span>Masuk / Keluar Interior</span>
        </div>
        <div class="hint-item">
          <span class="kbd-chip">↑ / ↓</span>
          <span>Navigasi Kedalaman</span>
        </div>
        <div class="hint-item">
          <span class="kbd-chip">Klik & Drag</span>
          <span>Putar Sudut Pandang</span>
        </div>
      </div>
    </footer>

  </div>

  <!-- Educational Science Modal -->
  <div id="modal-guide" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modal-heading">
    <div class="modal-card">
      <button id="modal-close-btn" class="modal-close" aria-label="Tutup Panduan">
        <span class="material-symbols-outlined">close</span>
      </button>

      <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
        <span class="material-symbols-outlined" style="color:#ffaa00;font-size:28px;">school</span>
        <h2 id="modal-heading" style="font-size:22px;font-weight:800;color:#ffffff;">Struktur Anatomi Interior Gunung Api</h2>
      </div>

      <p style="font-size:13px;color:#94a3b8;line-height:1.6;margin-bottom:20px;">
        Model 3D ini menyajikan potongan melintang (cutaway cross-section) stratovolcano aktif khas Indonesia di sepanjang jalur Busur Cincin Api Pasifik (Ring of Fire).
      </p>

      <div style="display:flex;flex-direction:column;gap:16px;">
        <div style="background:rgba(255,255,255,0.03);padding:14px;border-radius:10px;border-left:3px solid #38bdf8;">
          <h3 style="font-size:14px;font-weight:700;color:#f8fafc;margin-bottom:4px;">1. Kawah & Kaldera Puncak (0% Kedalaman)</h3>
          <p style="font-size:12px;color:#cbd5e1;line-height:1.5;">Kawah terbentuk dari pelepasan gas bertekanan tinggi. Di dasar kawah sering terbentuk kubah lava andesitik kental yang menyumbat saluran hingga tekanan gas memicu letusan eksplosif.</p>
        </div>

        <div style="background:rgba(255,255,255,0.03);padding:14px;border-radius:10px;border-left:3px solid #0284c7;">
          <h3 style="font-size:14px;font-weight:700;color:#f8fafc;margin-bottom:4px;">2. Tubuh Gunung Api / Kerucut Komposit (25% Kedalaman)</h3>
          <p style="font-size:12px;color:#cbd5e1;line-height:1.5;">Tersusun atas perlapisan bergantian antara endapan jatuhan piroklastik (tefra/lapili), breksi lahar, dan leleran lava beku dari siklus erupsi masa lalu.</p>
        </div>

        <div style="background:rgba(255,255,255,0.03);padding:14px;border-radius:10px;border-left:3px solid #f59e0b;">
          <h3 style="font-size:14px;font-weight:700;color:#f8fafc;margin-bottom:4px;">3. Saluran Magma Utama / Pipa Kepundan (50% Kedalaman)</h3>
          <p style="font-size:12px;color:#cbd5e1;line-height:1.5;">Pipa vertikal silindris tempat magma cair naik ke permukaan. Saat magma naik, dekompresi menyebabkan gas volatil (H2O, CO2, SO2) mengembang cepat, menjadi motor utama erupsi eksplosif.</p>
        </div>

        <div style="background:rgba(255,255,255,0.03);padding:14px;border-radius:10px;border-left:3px solid #ff4500;">
          <h3 style="font-size:14px;font-weight:700;color:#f8fafc;margin-bottom:4px;">4. Dapur Magma / Kantong Magma (70% Kedalaman)</h3>
          <p style="font-size:12px;color:#cbd5e1;line-height:1.5;">Reservoir batuan cair bertekanan raksasa di bawah kerak bumi dangkal (kedalaman 3-10 km). Suhu mencapai 900°C hingga 1.250°C dengan sirkulasi konveksi panas aktif.</p>
        </div>

        <div style="background:rgba(255,255,255,0.03);padding:14px;border-radius:10px;border-left:3px solid #ef4444;">
          <h3 style="font-size:14px;font-weight:700;color:#f8fafc;margin-bottom:4px;">5. Batuan Dasar Granitik & Retas Intrusi (85% Kedalaman)</h3>
          <p style="font-size:12px;color:#cbd5e1;line-height:1.5;">Fondasi kristalin kerak benua (granit, genes, dan batuan metamorfik) penopang dapur magma. Diterobos oleh retas vertikal (dike) dan lembaran intrusi horizontal (sill) membara serta zona kontak termal hornfels.</p>
        </div>

        <div style="background:rgba(255,255,255,0.03);padding:14px;border-radius:10px;border-left:3px solid #b91c1c;">
          <h3 style="font-size:14px;font-weight:700;color:#f8fafc;margin-bottom:4px;">6. Kerak Benua & Zona Subduksi Tektonik (100% Kedalaman)</h3>
          <p style="font-size:12px;color:#cbd5e1;line-height:1.5;">Fondasi terdalam litosfer tempat Lempeng Indo-Australia menunjam ke bawah Lempeng Eurasia. Proses dehidrasi lempeng melepaskan fluida yang menurunkan titik leleh mantel atas, memicu pembentukan magma primer Indonesia.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Three.js Cinematic Engine Script -->
  <script type="module">
    import * as THREE from 'three';
    import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
    import { RGBELoader } from 'three/addons/loaders/RGBELoader.js';
    import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

    // Data Stage Edukasi (Bahasa Indonesia & English)
    const STAGES_ID = [
      {
        depth: 0.0,
        tag: 'Zona Permukaan',
        stageNum: 'TAHAP 1 / 6',
        title: 'Kawah & Kaldera Puncak',
        subtitle: 'Ketinggian +2.930 m dpl, Ventilasi Puncak & Kubah Lava',
        desc: 'Pintu keluar gas vulkanik, uap belerang, dan material piroklastik ke atmosfer. Kawah terbentuk dari aktivitas ledakan eksplosif atau runtuhnya kubah lava andesit.',
        metricDepth: '+2.930 m dpl',
        metricTemp: '18°C - 85°C',
        metricPressure: '1.0 atm',
        fact: 'Kawah aktif sering menunjukkan aktivitas solfatara (gas belerang) dan fumarol dengan suhu uap air panas mencapai lebih dari 100°C sebelum fase erupsi.'
      },
      {
        depth: 0.25,
        tag: 'Tubuh Gunung Api',
        stageNum: 'TAHAP 2 / 6',
        title: 'Kerucut Komposit & Strata Batuan',
        subtitle: 'Kedalaman +1.200 m dpl, Perselingan Tefra & Lava',
        desc: 'Potongan melintang memperlihatkan perlapisan piroklastik, abu vulkanik mengeras (tuff), dan lapisan leleran lava andesitik dari ribuan tahun erupsi siklis.',
        metricDepth: '+1.200 m dpl',
        metricTemp: '65°C',
        metricPressure: '280 atm',
        fact: 'Karakteristik berlapis-lapis inilah yang membuat gunung jenis ini disebut Stratovolcano. Lapisan ini rentan longsor dan memicu luncuran awan panas guguran (wedhus gembel).'
      },
      {
        depth: 0.50,
        tag: 'Saluran Magma Utama',
        stageNum: 'TAHAP 3 / 6',
        title: 'Pipa Kepundan (Conduit Vent)',
        subtitle: 'Kedalaman -800 m di bawah permukaan laut, Jalur Tekanan Tinggi',
        desc: 'Saluran vertikal utama tempat magma cair kental terdorong naik oleh ekspansi gelembung gas terlarut. Kecepatan kenaikan magma di pipa ini menentukan intensitas erupsi.',
        metricDepth: '-800 m',
        metricTemp: '850°C',
        metricPressure: '1.250 atm',
        fact: 'Jika viskositas (kekentalan) magma tinggi dan kandungan silika besar, gas sulit keluar sehingga terjadi penumpukan tekanan ekstrem yang memicu letusan plinian dahsyat.'
      },
      {
        depth: 0.70,
        tag: 'Dapur Magma',
        stageNum: 'TAHAP 4 / 6',
        title: 'Kantung Magma (Magma Chamber)',
        subtitle: 'Kedalaman -3.500 m, Reservoir Batuan Cair Pijar',
        desc: 'Ruang raksasa berisi jutaan meter kubik batuan cair bersuhu lebih dari 1.000°C. Di sinilah terjadi diferensiasi magma, asimilasi batuan samping, dan konveksi termal aktif.',
        metricDepth: '-3.500 m',
        metricTemp: '1.180°C',
        metricPressure: '2.800 atm',
        fact: 'Ketika kantung magma mengosongkan isinya secara masif saat letusan kataklismik, puncak gunung di atasnya dapat runtuh ke dalam dan membentuk kaldera raksasa seperti Kaldera Toba atau Krakatau.'
      },
      {
        depth: 0.85,
        tag: 'Struktur Geologi Kerak',
        stageNum: 'TAHAP 5 / 6',
        title: 'Batuan Dasar & Retas Intrusi (Basement Rock Complex)',
        subtitle: 'Kedalaman -5.200 m, Fondasi Kristalin Granit & Retas Magmatik',
        desc: 'Formasi batuan dasar kerak benua (kristalin granit, genes, dan batuan metamorfik) yang membentang kokoh di bawah lempeng vulkanik. Di zona ini, magma dari kantung utama menerobos rekahan batuan dasar melalui retas vertikal (dike) dan lembaran intrusi mendatar (sill) disertai zona kontak termal (hornfels).',
        metricDepth: '-5.200 m',
        metricTemp: '650°C',
        metricPressure: '3.600 atm',
        fact: 'Batuan dasar granitik ini berfungsi sebagai penopang struktural seluruh tubuh gunung api. Ketika tekanan magma meningkat, gesekan dan retakan pada batuan kristalin ini menghasilkan gempa vulkanik dalam tipe A sebelum terjadinya letusan.'
      },
      {
        depth: 1.0,
        tag: 'Kerak Bumi & Mantel',
        stageNum: 'TAHAP 6 / 6',
        title: 'Litosfer & Zona Peleburan Subduksi',
        subtitle: 'Kedalaman -7.000 m ke atas, Asal Mula Magma Indonesia',
        desc: 'Lempeng tektonik samudera menunjam di bawah lempeng benua. Fluida dari lempeng yang menunjam memicu peleburan sebagian mantel bumi menghasilkan magma induk yang mengapung ke atas.',
        metricDepth: '-7.000 m+',
        metricTemp: '1.300°C',
        metricPressure: '4.500 atm+',
        fact: 'Indonesia memiliki 127 gunung api aktif karena letak geografisnya tepat di atas pertemuan zona penunjaman 3 lempeng tektonik aktif dunia: Eurasia, Indo-Australia, dan Pasifik.'
      }
    ];

    const STAGES_EN = [
      {
        depth: 0.0,
        tag: 'Surface Zone',
        stageNum: 'STAGE 1 / 6',
        title: 'Summit Crater & Caldera',
        subtitle: 'Elevation +2,930 m ASL, Summit Vent & Active Lava Dome',
        desc: 'The primary exhaust vent releasing volcanic gases, sulfur vapors, and pyroclastic tephra into the atmosphere. Formed through explosive blasting and repeated collapse of viscous andesitic lava domes.',
        metricDepth: '+2,930 m ASL',
        metricTemp: '18°C - 85°C',
        metricPressure: '1.0 atm',
        fact: 'Active craters feature solfatara vents and fumaroles where superheated steam can exceed 100°C prior to major eruptive phases.'
      },
      {
        depth: 0.25,
        tag: 'Volcano Edifice',
        stageNum: 'STAGE 2 / 6',
        title: 'Composite Cone & Rock Strata',
        subtitle: 'Depth +1,200 m ASL, Alternating Tephra & Andesitic Lava',
        desc: 'Cross-sectional cutaway exposing stratified layers of pyroclastic falls, hardened volcanic tuff, and andesitic lava flows built over tens of thousands of years of cyclical eruptions.',
        metricDepth: '+1,200 m ASL',
        metricTemp: '65°C',
        metricPressure: '280 atm',
        fact: 'These alternating layers define a Stratovolcano. Steep unstable flanks are prone to catastrophic collapse, unleashing lethal pyroclastic flows (nuees ardentes).'
      },
      {
        depth: 0.50,
        tag: 'Central Magma Conduit',
        stageNum: 'STAGE 3 / 6',
        title: 'Central Chimney (Conduit Vent)',
        subtitle: 'Depth -800 m bsl, High Pressure Ascent Channel',
        desc: 'Vertical feeder pipe where gas-charged viscous molten magma is propelled upward by exsolving dissolved volatile gases. Magma ascent velocity dictates eruption explosivity.',
        metricDepth: '-800 m bsl',
        metricTemp: '850°C',
        metricPressure: '1,250 atm',
        fact: 'High silica content creates extreme magma viscosity, trapping expanding gas bubbles until catastrophic overpressure triggers violent Plinian blast columns.'
      },
      {
        depth: 0.70,
        tag: 'Magma Reservoir',
        stageNum: 'STAGE 4 / 6',
        title: 'Giant Magma Chamber',
        subtitle: 'Depth -3,500 m, Subterranean Incandescent Cavern',
        desc: 'Enormous subterranean cavern harboring millions of cubic meters of molten rock exceeding 1,000°C. Active fractional crystallization and buoyant thermal convection occur here.',
        metricDepth: '-3,500 m',
        metricTemp: '1,180°C',
        metricPressure: '2,800 atm',
        fact: 'Cataclysmic chamber evacuation during massive eruptions leaves voids that collapse into giant calderas, such as Lake Toba or Krakatoa.'
      },
      {
        depth: 0.85,
        tag: 'Crustal Geology',
        stageNum: 'STAGE 5 / 6',
        title: 'Basement Rock & Intrusions (Basement Rock Complex)',
        subtitle: 'Depth -5,200 m, Crystalline Granitic Bedrock & Feeder Network',
        desc: 'Ancient crystalline continental bedrock (granite, gneiss, and metamorphic basement) anchoring the volcanic massif. Ascending magma breaches basement joint fractures, producing glowing vertical feeder dikes, horizontal intrusive sills, and thermal contact hornfels aureoles.',
        metricDepth: '-5,200 m',
        metricTemp: '650°C',
        metricPressure: '3,600 atm',
        fact: 'This rigid granitic basement serves as the structural foundation of the volcano. Hydraulic fracturing in this crystalline basement produces deep volcano-tectonic (VT) earthquake swarms that alert volcanologists to impending magma migration.'
      },
      {
        depth: 1.0,
        tag: 'Earth Crust & Mantle',
        stageNum: 'STAGE 6 / 6',
        title: 'Lithosphere & Subduction Melting Zone',
        subtitle: 'Depth -7,000 m+, Birthplace of Indonesian Magma',
        desc: 'Dense oceanic slab plunging beneath continental lithosphere. Dehydration fluids trigger partial melting of the mantle wedge, yielding buoyant primary basaltic-andesitic melts.',
        metricDepth: '-7,000 m+',
        metricTemp: '1,300°C',
        metricPressure: '4,500 atm+',
        fact: 'Indonesia hosts over 127 active volcanoes due to triple-plate convergence between the Eurasian, Indo-Australian, and Pacific tectonic plates.'
      }
    ];

    let currentLang = 'id'; // 'id' | 'en'
    let STAGES = STAGES_ID;

    // State Aplikasi (Mendukung parameter URL depth, misal dari Hotspot Dapur Magma di Sesi 1)
    const urlParams = new URLSearchParams(window.location.search);
    const initialDepthParam = urlParams.has('depth') ? parseFloat(urlParams.get('depth')) : 0.0;
    let currentDepth = isNaN(initialDepthParam) ? 0.0 : Math.min(1.0, Math.max(0.0, initialDepthParam));
    let targetDepth = currentDepth;
    let isAutoTour = false;
    let tourSpeed = 0.0012;
    let tourDirection = 1;
    let isInspectMode = false;
    let isCutawayActive = true;

    // DOM Elements
    const container = document.getElementById('canvas-container');
    const loadingScreen = document.getElementById('loading-screen');
    const hotspotsOverlay = document.getElementById('hotspots-overlay');
    const depthSlider = document.getElementById('depth-slider');
    const depthPctDisplay = document.getElementById('depth-pct-display');
    const navProgressBar = document.getElementById('nav-progress-bar');
    const navButtons = document.querySelectorAll('.nav-item');
    const btnCutaway = document.getElementById('btn-cutaway');
    const btnMode = document.getElementById('btn-mode');
    const btnTour = document.getElementById('btn-tour');
    const btnAudio = document.getElementById('btn-audio');
    const btnGuideVoice = document.getElementById('btn-guide-voice');
    const btnLang = document.getElementById('btn-lang');
    const btnLangText = document.getElementById('btn-lang-text');
    const btnInfo = document.getElementById('btn-info');
    const modalGuide = document.getElementById('modal-guide');
    const modalCloseBtn = document.getElementById('modal-close-btn');

    // Edu Card & Tour Leader elements
    const tourLeaderBox = document.getElementById('tour-leader-box');
    const tourLeaderNameEl = document.querySelector('.tour-leader-name');
    const tourLeaderStatus = document.getElementById('tour-leader-status');
    const eduTagText = document.getElementById('edu-tag-text');
    const eduStageNum = document.getElementById('edu-stage-num');
    const eduTitle = document.getElementById('edu-title');
    const eduSubtitle = document.getElementById('edu-subtitle');
    const eduDesc = document.getElementById('edu-desc');
    const metricDepth = document.getElementById('metric-depth');
    const metricTemp = document.getElementById('metric-temp');
    const metricPressure = document.getElementById('metric-pressure');
    const eduFact = document.getElementById('edu-fact');

    // Setup Three.js Scene
    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0x0e1724);
    scene.fog = new THREE.FogExp2(0x0e1724, 0.20);

    const isMobileDevice = window.innerWidth < 1024 || /Mobi|Android|iPhone/i.test(navigator.userAgent);

    const camera = new THREE.PerspectiveCamera(isMobileDevice ? 58 : 46, window.innerWidth / window.innerHeight, 0.05, 100);
    camera.position.set(0.18, 0.62, 0.85);

    const renderer = new THREE.WebGLRenderer({
      antialias: !isMobileDevice,
      powerPreference: 'high-performance',
      precision: isMobileDevice ? 'mediump' : 'highp',
      stencil: false,
      depth: true
    });
    renderer.setPixelRatio(isMobileDevice ? 1.0 : Math.min(window.devicePixelRatio, 2.0));
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.15;
    renderer.shadowMap.enabled = !isMobileDevice;
    renderer.localClippingEnabled = true;
    container.appendChild(renderer.domElement);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.06;
    controls.enablePan = false;
    controls.minDistance = 0.15;
    controls.maxDistance = 5.0;
    controls.target.set(0.174, 0.25, 0.023);
    controls.enabled = false;

    // Pencahayaan Sinematik SafeSiaga
    const hemiLight = new THREE.HemisphereLight(0xfff1e6, 0x111b2b, 0.95);
    hemiLight.position.set(0, 5, 0);
    scene.add(hemiLight);

    const ambientLight = new THREE.AmbientLight(0xffffff, 0.45);
    scene.add(ambientLight);

    const sunLight = new THREE.DirectionalLight(0xffb066, 2.5);
    sunLight.position.set(4.0, 5.0, 3.5);
    sunLight.castShadow = true;
    scene.add(sunLight);

    const cutawayFillLight = new THREE.DirectionalLight(0xffeedd, 1.8);
    cutawayFillLight.position.set(-1.5, -0.2, 2.5);
    scene.add(cutawayFillLight);

    // Kawah pusat SafeSiaga di x=0.174, z=0.023
    const craterOrigin = new THREE.Vector3(0.174, 0.33, 0.023);

    const craterLight = new THREE.PointLight(0xff4500, 3.5, 1.8, 1.5);
    craterLight.position.set(craterOrigin.x, 0.35, craterOrigin.z);
    scene.add(craterLight);

    const conduitLight = new THREE.PointLight(0xff5500, 4.0, 1.5, 1.2);
    conduitLight.position.set(craterOrigin.x, 0.05, craterOrigin.z);
    scene.add(conduitLight);

    const chamberLight = new THREE.PointLight(0xff4500, 3.6, 2.2, 1.4);
    chamberLight.position.set(craterOrigin.x, -0.65, craterOrigin.z);
    scene.add(chamberLight);

    // Pencahayaan terfokus untuk kerak bumi & lempeng tektonik
    const crustLight = new THREE.PointLight(0xffb866, 1.5, 2.8, 1.4);
    crustLight.position.set(craterOrigin.x + 0.55, -0.80, craterOrigin.z + 0.55);
    scene.add(crustLight);

    // Rim light subtle untuk mempertegas relief kristal batuan kerak bumi
    const subterraneanRimLight = new THREE.DirectionalLight(0x486585, 0.75);
    subterraneanRimLight.position.set(2.5, -0.3, 2.5);
    scene.add(subterraneanRimLight);

    // Clipping Planes untuk Cutaway Gunung Api
    // Memotong tepat di sumbu kawah x = craterOrigin.x dan z = craterOrigin.z
    const cutPlaneX = new THREE.Plane(new THREE.Vector3(-1, 0, 0), craterOrigin.x);
    const cutPlaneZ = new THREE.Plane(new THREE.Vector3(0, 0, -1), craterOrigin.z);

    // Alpha Texture Partikel
    function createCircleAlphaTexture() {
      const canvas = document.createElement('canvas');
      canvas.width = 128; canvas.height = 128;
      const ctx = canvas.getContext('2d');
      const grad = ctx.createRadialGradient(64, 64, 0, 64, 64, 64);
      grad.addColorStop(0, 'rgba(255, 255, 255, 1)');
      grad.addColorStop(0.3, 'rgba(255, 255, 255, 0.7)');
      grad.addColorStop(0.7, 'rgba(255, 255, 255, 0.2)');
      grad.addColorStop(1, 'rgba(255, 255, 255, 0)');
      ctx.fillStyle = grad;
      ctx.fillRect(0, 0, 128, 128);
      return new THREE.CanvasTexture(canvas);
    }
    const circleTexture = createCircleAlphaTexture();

    // Tekstur Strata Geologis Beresolusi Tinggi & Peta Relief
    function createDetailedStrataTextures() {
      const width = 1024, height = 1024;

      const canvas = document.createElement('canvas');
      canvas.width = width; canvas.height = height;
      const ctx = canvas.getContext('2d');

      const bumpCanvas = document.createElement('canvas');
      bumpCanvas.width = width; bumpCanvas.height = height;
      const bumpCtx = bumpCanvas.getContext('2d');

      const emissiveCanvas = document.createElement('canvas');
      emissiveCanvas.width = width; emissiveCanvas.height = height;
      const emCtx = emissiveCanvas.getContext('2d');
      emCtx.fillStyle = '#000000';
      emCtx.fillRect(0, 0, width, height);

      ctx.fillStyle = '#181b22';
      ctx.fillRect(0, 0, width, height);
      bumpCtx.fillStyle = '#808080';
      bumpCtx.fillRect(0, 0, width, height);

      // Definisi lapisan stratigrafi gunung api (dari bawah ke atas)
      const layerDefs = [
        { yStart: 1024, yEnd: 820, baseCol: '#161920', altCol: '#20242c', bumpBase: 70 },   // Batuan dasar kerak benua
        { yStart: 820, yEnd: 620, baseCol: '#2a262e', altCol: '#382f2c', bumpBase: 95 },   // Basal & andesit tua
        { yStart: 620, yEnd: 400, baseCol: '#523425', altCol: '#6c4430', bumpBase: 135 },  // Breksi vulkanik & tefra teroksidasi
        { yStart: 400, yEnd: 200, baseCol: '#2d3038', altCol: '#3e3840', bumpBase: 105 },  // Leleran lava andesit masif
        { yStart: 200, yEnd: 0,   baseCol: '#483c34', altCol: '#655444', bumpBase: 155 }   // Abu vulkanik, lapili & tuf permukaan
      ];

      // Gambar perlapisan geologi melengkung menuruni lereng (stratovolcano cone dip)
      for (let y = height; y >= 0; y -= 4) {
        const dip = (x) => {
          const u = x / width;
          return Math.sin(u * 12.0 + y * 0.04) * 5 + u * 40;
        };

        const lDef = layerDefs.find(l => y <= l.yStart && y >= l.yEnd) || layerDefs[0];
        const isAlt = (Math.floor(y / 16) % 2 === 0);
        ctx.fillStyle = isAlt ? lDef.baseCol : lDef.altCol;

        ctx.beginPath();
        ctx.moveTo(0, y + dip(0));
        for (let x = 16; x <= width; x += 16) {
          ctx.lineTo(x, y + dip(x));
        }
        ctx.lineTo(width, y + 4 + dip(width));
        ctx.lineTo(0, y + 4 + dip(0));
        ctx.closePath();
        ctx.fill();

        const bumpVal = lDef.bumpBase + (isAlt ? 18 : -18) + Math.sin(y * 0.18) * 12;
        bumpCtx.fillStyle = `rgb(${bumpVal},${bumpVal},${bumpVal})`;
        bumpCtx.fillRect(0, y, width, 4);
      }

      // Inklusi bongkahan batu vulkanik (breccia clasts)
      for (let i = 0; i < 400; i++) {
        const rx = Math.random() * width;
        const ry = 200 + Math.random() * 620;
        const rSize = 3 + Math.random() * 8;
        ctx.fillStyle = Math.random() > 0.5 ? '#1a181c' : '#7d5440';
        ctx.beginPath();
        ctx.ellipse(rx, ry, rSize, rSize * 0.65, Math.random() * Math.PI, 0, Math.PI * 2);
        ctx.fill();

        bumpCtx.fillStyle = '#ffffff';
        bumpCtx.beginPath();
        bumpCtx.ellipse(rx, ry, rSize, rSize * 0.65, Math.random() * Math.PI, 0, Math.PI * 2);
        bumpCtx.fill();
      }

      // Butiran noise batuan alami
      const imgData = ctx.getImageData(0, 0, width, height);
      const bumpData = bumpCtx.getImageData(0, 0, width, height);
      const d = imgData.data;
      const bd = bumpData.data;
      for (let i = 0; i < d.length; i += 4) {
        const n = (Math.random() - 0.5) * 26;
        d[i] = Math.min(255, Math.max(0, d[i] + n));
        d[i+1] = Math.min(255, Math.max(0, d[i+1] + n * 0.9));
        d[i+2] = Math.min(255, Math.max(0, d[i+2] + n * 0.8));

        const bn = (Math.random() - 0.5) * 32;
        bd[i] = Math.min(255, Math.max(0, bd[i] + bn));
        bd[i+1] = bd[i];
        bd[i+2] = bd[i];
      }
      ctx.putImageData(imgData, 0, 0);
      bumpCtx.putImageData(bumpData, 0, 0);

      // Zona metamorfisme kontak di sekitar saluran magma (x < 110)
      const contactGrad = ctx.createLinearGradient(0, 0, 110, 0);
      contactGrad.addColorStop(0.0, 'rgba(12, 10, 10, 0.95)');
      contactGrad.addColorStop(0.35, 'rgba(32, 22, 16, 0.85)');
      contactGrad.addColorStop(0.70, 'rgba(64, 38, 26, 0.45)');
      contactGrad.addColorStop(1.0, 'rgba(0, 0, 0, 0.0)');
      ctx.fillStyle = contactGrad;
      ctx.fillRect(0, 0, 110, height);

      // Pendaran termal magma meresap ke batuan samping (x < 45)
      const thermalGrad = ctx.createLinearGradient(0, 0, 45, 0);
      thermalGrad.addColorStop(0.0, 'rgba(255, 80, 10, 0.95)');
      thermalGrad.addColorStop(0.4, 'rgba(255, 45, 0, 0.55)');
      thermalGrad.addColorStop(1.0, 'rgba(255, 20, 0, 0.0)');
      ctx.fillStyle = thermalGrad;
      ctx.fillRect(0, 0, 45, height);

      const emContactGrad = emCtx.createLinearGradient(0, 0, 42, 0);
      emContactGrad.addColorStop(0.0, 'rgba(255, 110, 20, 1.0)');
      emContactGrad.addColorStop(0.45, 'rgba(255, 45, 0, 0.5)');
      emContactGrad.addColorStop(1.0, 'rgba(0, 0, 0, 0.0)');
      emCtx.fillStyle = emContactGrad;
      emCtx.fillRect(0, 0, 42, height);

      // Generator Retas Intrusi Fraktal Alami (Dikes & Sills)
      function generateVeinPoints(x1, y1, x2, y2, iterations = 4, maxDev = 20) {
        let pts = [[x1, y1], [x2, y2]];
        for (let iter = 0; iter < iterations; iter++) {
          const next = [];
          for (let i = 0; i < pts.length - 1; i++) {
            const pA = pts[i];
            const pB = pts[i + 1];
            const midX = (pA[0] + pB[0]) * 0.5;
            const midY = (pA[1] + pB[1]) * 0.5;
            const dx = pB[0] - pA[0];
            const dy = pB[1] - pA[1];
            const len = Math.sqrt(dx * dx + dy * dy);
            const nx = -dy / (len || 1);
            const ny = dx / (len || 1);
            const dev = (Math.random() - 0.5) * maxDev * (1.0 / (iter + 1));
            next.push(pA);
            next.push([midX + nx * dev, midY + ny * dev]);
          }
          next.push(pts[pts.length - 1]);
          pts = next;
        }
        return pts;
      }

      function drawIntrusiveVein(points, lineWidth) {
        // Tepi batas kontak terbakar gelap
        ctx.save();
        ctx.strokeStyle = '#180a04';
        ctx.lineWidth = lineWidth + 4;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.beginPath();
        ctx.moveTo(points[0][0], points[0][1]);
        for (let i = 1; i < points.length; i++) ctx.lineTo(points[i][0], points[i][1]);
        ctx.stroke();

        // Pendaran termal magma
        ctx.strokeStyle = 'rgba(255, 65, 0, 0.70)';
        ctx.lineWidth = lineWidth + 1.5;
        ctx.shadowColor = '#ff5500';
        ctx.shadowBlur = 10;
        ctx.stroke();

        // Arus magma utama
        ctx.strokeStyle = '#ff4400';
        ctx.lineWidth = lineWidth;
        ctx.stroke();

        // Filamen emas cair
        ctx.strokeStyle = '#ffaa11';
        ctx.lineWidth = Math.max(1, lineWidth * 0.45);
        ctx.shadowBlur = 4;
        ctx.stroke();
        ctx.restore();

        // Emissive map channel
        emCtx.save();
        emCtx.strokeStyle = '#ff3700';
        emCtx.lineWidth = lineWidth + 2;
        emCtx.lineCap = 'round';
        emCtx.lineJoin = 'round';
        emCtx.shadowColor = '#ff5500';
        emCtx.shadowBlur = 14;
        emCtx.beginPath();
        emCtx.moveTo(points[0][0], points[0][1]);
        for (let i = 1; i < points.length; i++) emCtx.lineTo(points[i][0], points[i][1]);
        emCtx.stroke();

        emCtx.strokeStyle = '#fff0aa';
        emCtx.lineWidth = Math.max(1, lineWidth * 0.35);
        emCtx.stroke();
        emCtx.restore();

        // Bump map relief
        bumpCtx.save();
        bumpCtx.strokeStyle = '#050505';
        bumpCtx.lineWidth = lineWidth + 3;
        bumpCtx.beginPath();
        bumpCtx.moveTo(points[0][0], points[0][1]);
        for (let i = 1; i < points.length; i++) bumpCtx.lineTo(points[i][0], points[i][1]);
        bumpCtx.stroke();
        bumpCtx.restore();
      }

      // Sill Atas (Cabang intrusi halus organik)
      drawIntrusiveVein(generateVeinPoints(0, 280, 580, 360, 4, 18), 3.8);
      drawIntrusiveVein(generateVeinPoints(260, 310, 480, 260, 3, 14), 2.2);

      // Sill Tengah
      drawIntrusiveVein(generateVeinPoints(0, 520, 720, 580, 4, 22), 4.5);
      drawIntrusiveVein(generateVeinPoints(320, 540, 560, 490, 3, 16), 2.6);

      // Dike Bawah
      drawIntrusiveVein(generateVeinPoints(0, 780, 520, 680, 4, 20), 4.0);
      drawIntrusiveVein(generateVeinPoints(180, 750, 400, 820, 3, 15), 2.4);

      const diffTex = new THREE.CanvasTexture(canvas);
      diffTex.colorSpace = THREE.SRGBColorSpace;
      diffTex.wrapS = THREE.ClampToEdgeWrapping;
      diffTex.wrapT = THREE.ClampToEdgeWrapping;

      const bumpTex = new THREE.CanvasTexture(bumpCanvas);
      bumpTex.wrapS = THREE.ClampToEdgeWrapping;
      bumpTex.wrapT = THREE.ClampToEdgeWrapping;

      const emTex = new THREE.CanvasTexture(emissiveCanvas);
      emTex.wrapS = THREE.ClampToEdgeWrapping;
      emTex.wrapT = THREE.ClampToEdgeWrapping;

      return { map: diffTex, bumpMap: bumpTex, emissiveMap: emTex };
    }
    const strataTextures = createDetailedStrataTextures();

    // Grup Objek 3D
    const worldGroup = new THREE.Group();
    scene.add(worldGroup);

    const volcanoGroup = new THREE.Group();
    worldGroup.add(volcanoGroup);

    const interiorGroup = new THREE.Group();
    worldGroup.add(interiorGroup);

    // ==========================================
    // 1. MEMUAT ASSET ASLI SAFESIAGA
    // ==========================================
    const gltfLoader = new GLTFLoader();
    const textureLoader = new THREE.TextureLoader();
    let loadedAssets = 0;
    const totalAssets = 4;

    function checkAllLoaded() {
      loadedAssets++;
      if (loadedAssets >= totalAssets) {
        setTimeout(() => {
          loadingScreen.classList.add('fade-out');
        }, 300);
      }
    }

    // A. Skybox Sunset HDRI Asli SafeSiaga
    const rgbeLoader = new RGBELoader();
    rgbeLoader.load('volcano/the_sky_is_on_fire_sunset.hdr', (texture) => {
      texture.mapping = THREE.EquirectangularReflectionMapping;
      scene.environment = texture;
      scene.background = texture;
      if (scene.backgroundBlurriness !== undefined) scene.backgroundBlurriness = 0.008;
      if (scene.backgroundIntensity !== undefined) scene.backgroundIntensity = 0.90;
      checkAllLoaded();
    }, undefined, () => {
      scene.background = new THREE.Color(0x0e1724);
      checkAllLoaded();
    });

    // B. Ocean Mesh Asli SafeSiaga (Lautan natural dinamis)
    let oceanMesh = null;
    let oceanMaterial = null;
    const waterNormalTex = textureLoader.load('volcano/ocean_waves_normal.png', (tex) => {
      tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
      tex.repeat.set(24, 24);
    });

    gltfLoader.load('volcano/ocean.glb', (gltf) => {
      oceanMaterial = new THREE.MeshStandardMaterial({
        color: new THREE.Color(0x082030),
        roughness: 0.14,
        metalness: 0.16,
        normalMap: waterNormalTex,
        normalScale: new THREE.Vector2(1.1, 1.1),
        transparent: true,
        opacity: 0.94,
        clippingPlanes: [cutPlaneX, cutPlaneZ],
        clipIntersection: true
      });
      oceanMesh = gltf.scene;
      oceanMesh.traverse((c) => { if (c.isMesh) c.material = oceanMaterial; });
      oceanMesh.scale.set(1.0, 0.038, 1.0);
      oceanMesh.position.set(0, -0.145, 0);
      worldGroup.add(oceanMesh);
      checkAllLoaded();
    }, undefined, () => checkAllLoaded());

    // C. Model Gunung Asli SafeSiaga (volcano_island.glb)
    const darkVolcanoTex = textureLoader.load('volcano/text2.jpg', (tex) => {
      tex.colorSpace = THREE.SRGBColorSpace;
      tex.flipY = false;
    });

    let volcanoIslandMesh = null;
    gltfLoader.load('volcano/volcano_island.glb', (gltf) => {
      volcanoIslandMesh = gltf.scene;
      volcanoIslandMesh.traverse((c) => {
        if (c.isMesh && c.material) {
          c.material = new THREE.MeshStandardMaterial({
            map: darkVolcanoTex,
            roughness: 0.88,
            metalness: 0.04,
            color: new THREE.Color(0.92, 0.92, 0.92),
            clippingPlanes: [cutPlaneX, cutPlaneZ],
            clipIntersection: true,
            side: THREE.DoubleSide
          });
          c.castShadow = true;
          c.receiveShadow = true;
        }
      });
      volcanoGroup.add(volcanoIslandMesh);
      checkAllLoaded();
    }, undefined, () => checkAllLoaded());

    // D. Shader Lava Kawah Asli SafeSiaga (Dipotong presisi agar tidak melayang di udara)
    const rockyLavaTex = textureLoader.load('volcano/rocky_lava_texture.png', (tex) => {
      tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
      tex.colorSpace = THREE.SRGBColorSpace;
    });

    const lavaGeo = new THREE.CircleGeometry(0.098, 48);
    const lavaMaterial = new THREE.ShaderMaterial({
      clippingPlanes: [cutPlaneX, cutPlaneZ],
      clipIntersection: true,
      uniforms: { uLavaTex: { value: rockyLavaTex }, uTime: { value: 0 }, uIntensity: { value: 1.0 } },
      vertexShader: `varying vec2 vUv; void main() { vUv = uv; gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0); }`,
      fragmentShader: `
        uniform sampler2D uLavaTex; uniform float uTime; uniform float uIntensity; varying vec2 vUv;
        void main() {
          vec2 center = vec2(0.5, 0.5); float dist = distance(vUv, center) * 2.0;
          vec2 flow1 = vec2(sin(uTime * 0.14), cos(uTime * 0.10)) * 0.04;
          vec2 flow2 = vec2(-cos(uTime * 0.12), sin(uTime * 0.16)) * 0.04;
          vec4 s1 = texture2D(uLavaTex, (vUv - 0.5) * 1.4 + 0.5 + flow1);
          vec4 s2 = texture2D(uLavaTex, (vUv - 0.5) * 1.7 + 0.5 + flow2);
          vec3 col = mix(s1.rgb, s2.rgb, 0.42);
          float heat = dot(col, vec3(0.40, 0.45, 0.15));
          float isMolten = smoothstep(0.35, 0.75, heat);
          float pulse = 0.88 + 0.22 * sin(uTime * 1.8 + dist * 3.0);
          col += vec3(0.35, 0.18, 0.02) * isMolten * pulse;
          col += vec3(0.20, 0.08, 0.01) * (1.0 - smoothstep(0.0, 0.85, dist)) * isMolten;
          float alpha = smoothstep(1.0, 0.70, dist);
          gl_FragColor = vec4(col * uIntensity, alpha);
        }
      `,
      transparent: true, side: THREE.DoubleSide
    });

    const summitLavaMesh = new THREE.Mesh(lavaGeo, lavaMaterial);
    summitLavaMesh.rotation.x = -Math.PI / 2 + 0.05;
    summitLavaMesh.rotation.y = 0.08;
    summitLavaMesh.position.set(craterOrigin.x, 0.328, craterOrigin.z);
    summitLavaMesh.visible = !isCutawayActive;
    volcanoGroup.add(summitLavaMesh);
    checkAllLoaded();

    // ==========================================
    // 2. STRUKTUR ANATOMI INTERIOR PRESISI 100%
    // ==========================================
    // Profil topografi eksak yang diekstrak langsung dari segitiga mesh volcano_island.glb:
    const wallXProfile = [
      [0.0, 0.352], [0.035, 0.3725], [0.0731, 0.3725], [0.1113, 0.3559], [0.1495, 0.3277],
      [0.1876, 0.2923], [0.2258, 0.2618], [0.2639, 0.2305], [0.3021, 0.2054], [0.3403, 0.1908],
      [0.3784, 0.1612], [0.4166, 0.1415], [0.4548, 0.1221], [0.4929, 0.1055], [0.5311, 0.0921],
      [0.5693, 0.0719], [0.6074, 0.0571], [0.6456, 0.0359], [0.6838, -0.0003], [0.7219, -0.02],
      [0.7601, -0.0334], [0.7983, -0.0468], [0.8364, -0.0553], [0.8746, -0.0639], [0.9128, -0.0756],
      [0.9509, -0.0864], [0.9891, -0.0913], [1.0273, -0.0984], [1.0654, -0.1069], [1.1036, -0.1132],
      [1.1418, -0.1172], [1.1799, -0.1252], [1.2181, -0.1392], [1.2562, -0.15], [1.2944, -0.1534],
      [1.3326, -0.1597], [1.3707, -0.17], [1.4089, -0.1794], [1.4471, -0.1848], [1.4852, -0.1996],
      [1.5043, -0.2028]
    ];

    const wallZProfile = [
      [0.0, 0.352], [0.0217, 0.3197], [0.0562, 0.3197], [0.0907, 0.344], [0.1252, 0.344],
      [0.1597, 0.3078], [0.1942, 0.2906], [0.2286, 0.2602], [0.2631, 0.2291], [0.2976, 0.2161],
      [0.3321, 0.185], [0.3666, 0.1557], [0.4011, 0.1316], [0.4356, 0.1188], [0.4701, 0.0906],
      [0.5046, 0.0587], [0.5391, 0.0459], [0.5736, 0.0278], [0.6081, 0.0088], [0.6426, -0.0072],
      [0.677, -0.0163], [0.7115, -0.0388], [0.746, -0.0545], [0.7805, -0.0699], [0.815, -0.0764],
      [0.8495, -0.089], [0.884, -0.102], [0.9185, -0.102], [0.953, -0.1085], [0.9875, -0.1324],
      [1.022, -0.1454], [1.0565, -0.1459], [1.091, -0.1459], [1.1255, -0.1459], [1.1599, -0.1522],
      [1.1944, -0.1609], [1.2289, -0.1824], [1.2634, -0.198], [1.2979, -0.2017], [1.3324, -0.2082],
      [1.3497, -0.2113]
    ];

    // Pembuatan Bidang Dinding Cutaway 3D Mesh Langsung (Zero-gap, normal menghadap kamera)
    const baseDepth = -1.05;

    function buildCutawayWall3D(profile, isWallX, maxDist, depthBottom) {
      const geom = new THREE.BufferGeometry();
      const numCols = profile.length;
      const numRows = 24;
      const numVerts = numCols * numRows;

      const positions = new Float32Array(numVerts * 3);
      const normals = new Float32Array(numVerts * 3);
      const uvs = new Float32Array(numVerts * 2);
      const indices = [];

      for (let c = 0; c < numCols; c++) {
        const dist = profile[c][0];
        const yTop = profile[c][1];

        for (let r = 0; r < numRows; r++) {
          const vFactor = r / (numRows - 1);
          const y = depthBottom + vFactor * (yTop - depthBottom);
          const vIdx = c * numRows + r;

          let x, z;
          if (isWallX) {
            x = craterOrigin.x;
            z = craterOrigin.z + dist;
            normals[vIdx * 3 + 0] = 1.0;
            normals[vIdx * 3 + 1] = 0.0;
            normals[vIdx * 3 + 2] = 0.0;
          } else {
            x = craterOrigin.x + dist;
            z = craterOrigin.z;
            normals[vIdx * 3 + 0] = 0.0;
            normals[vIdx * 3 + 1] = 0.0;
            normals[vIdx * 3 + 2] = 1.0;
          }

          positions[vIdx * 3 + 0] = x;
          positions[vIdx * 3 + 1] = y;
          positions[vIdx * 3 + 2] = z;

          uvs[vIdx * 2 + 0] = Math.max(0, Math.min(1, dist / maxDist));
          uvs[vIdx * 2 + 1] = Math.max(0, Math.min(1, (y - depthBottom) / (0.42 - depthBottom)));
        }
      }

      for (let c = 0; c < numCols - 1; c++) {
        for (let r = 0; r < numRows - 1; r++) {
          const i00 = c * numRows + r;
          const i01 = c * numRows + (r + 1);
          const i10 = (c + 1) * numRows + r;
          const i11 = (c + 1) * numRows + (r + 1);

          if (isWallX) {
            indices.push(i00, i11, i10);
            indices.push(i00, i01, i11);
          } else {
            indices.push(i00, i10, i11);
            indices.push(i00, i11, i01);
          }
        }
      }

      geom.setAttribute('position', new THREE.BufferAttribute(positions, 3));
      geom.setAttribute('normal', new THREE.BufferAttribute(normals, 3));
      geom.setAttribute('uv', new THREE.BufferAttribute(uvs, 2));
      geom.setIndex(indices);

      const mat = new THREE.MeshStandardMaterial({
        map: strataTextures.map,
        bumpMap: strataTextures.bumpMap,
        bumpScale: 0.025,
        emissiveMap: strataTextures.emissiveMap,
        emissive: new THREE.Color(0xff4400),
        emissiveIntensity: 0.75,
        roughness: 0.82,
        metalness: 0.06,
        side: THREE.DoubleSide
      });

      return new THREE.Mesh(geom, mat);
    }

    // Dinding Potong X (Menghadap sumbu +X, memanjang sepanjang +Z)
    const cutWallXMesh = buildCutawayWall3D(wallXProfile, true, 1.55, baseDepth);
    interiorGroup.add(cutWallXMesh);

    // Dinding Potong Z (Menghadap sumbu +Z, memanjang sepanjang +X)
    const cutWallZMesh = buildCutawayWall3D(wallZProfile, false, 1.40, baseDepth);
    interiorGroup.add(cutWallZMesh);

    // Saluran Magma Utama (Conduit Vent) di Sudut Pertemuan Dinding
    // Tapered column alami yang menghubungkan kawah hingga dapur magma
    const conduitGeo = new THREE.CylinderGeometry(0.034, 0.058, 0.88, 32);
    
    const conduitShaderMat = new THREE.ShaderMaterial({
      uniforms: {
        uLavaTex: { value: rockyLavaTex },
        uTime: { value: 0 }
      },
      vertexShader: `
        varying vec2 vUv;
        varying vec3 vNormal;
        void main() {
          vUv = uv;
          vNormal = normalize(normalMatrix * normal);
          gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
        }
      `,
      fragmentShader: `
        uniform sampler2D uLavaTex;
        uniform float uTime;
        varying vec2 vUv;
        varying vec3 vNormal;
        void main() {
          vec2 flowUv = vec2(vUv.x * 2.5, vUv.y * 3.5 - uTime * 0.22);
          vec4 tex = texture2D(uLavaTex, flowUv);
          float heat = dot(tex.rgb, vec3(0.42, 0.45, 0.13));
          vec3 magma = mix(vec3(0.92, 0.22, 0.02), vec3(1.0, 0.72, 0.18), smoothstep(0.20, 0.70, heat));
          magma += vec3(0.35, 0.18, 0.0) * sin(uTime * 3.2 + vUv.y * 12.0);
          float pulse = 0.90 + 0.15 * sin(uTime * 2.0);
          gl_FragColor = vec4(magma * 1.7 * pulse, 1.0);
        }
      `
    });

    const conduitMesh = new THREE.Mesh(conduitGeo, conduitShaderMat);
    conduitMesh.position.set(craterOrigin.x, -0.08, craterOrigin.z);
    interiorGroup.add(conduitMesh);

    // Dapur Magma Raksasa (Magma Chamber) Sliced Open
    const chamberGeo = new THREE.SphereGeometry(0.26, 32, 24);
    chamberGeo.scale(1.30, 0.80, 1.30);

    const chamberShaderMat = new THREE.ShaderMaterial({
      clippingPlanes: [cutPlaneX, cutPlaneZ],
      clipIntersection: true,
      uniforms: {
        uLavaTex: { value: rockyLavaTex },
        uTime: { value: 0 }
      },
      vertexShader: `
        varying vec2 vUv;
        varying vec3 vNormal;
        void main() {
          vUv = uv;
          vNormal = normalize(normalMatrix * normal);
          gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
        }
      `,
      fragmentShader: `
        uniform sampler2D uLavaTex;
        uniform float uTime;
        varying vec2 vUv;
        varying vec3 vNormal;
        void main() {
          vec2 flow = vec2(sin(uTime * 0.14 + vUv.x * 3.2), cos(uTime * 0.16 + vUv.y * 3.2)) * 0.06;
          vec4 tex = texture2D(uLavaTex, vUv * 2.8 + flow);
          float heat = dot(tex.rgb, vec3(0.45, 0.40, 0.15));
          vec3 magmaCol = mix(vec3(0.22, 0.05, 0.01), vec3(1.0, 0.52, 0.05), smoothstep(0.20, 0.68, heat));
          magmaCol += vec3(0.40, 0.22, 0.0) * (sin(uTime * 2.4) * 0.18 + 0.82);
          gl_FragColor = vec4(magmaCol * 1.6, 1.0);
        }
      `,
      side: THREE.DoubleSide
    });

    const chamberMesh = new THREE.Mesh(chamberGeo, chamberShaderMat);
    chamberMesh.position.set(craterOrigin.x + 0.04, -0.66, craterOrigin.z + 0.04);
    interiorGroup.add(chamberMesh);

    // Inti Magma Paling Pijar di Dapur Magma
    const coreMagmaGeo = new THREE.SphereGeometry(0.12, 24, 16);
    const coreMagmaMat = new THREE.MeshBasicMaterial({ color: 0xfff0aa });
    const coreMagmaMesh = new THREE.Mesh(coreMagmaGeo, coreMagmaMat);
    coreMagmaMesh.position.set(craterOrigin.x + 0.04, -0.66, craterOrigin.z + 0.04);
    interiorGroup.add(coreMagmaMesh);

    // =========================================================================
    // FORMASI BATUAN DASAR & RETAS INTRUSI 3D (BASEMENT ROCK & MAGMATIC SILLS/DIKES)
    // Lapisan ke-5: Pondasi geologis granitik-metamorfik kristalin yang kokoh
    // =========================================================================

    function createDetailedBasementTextures() {
      const width = 1024, height = 1024;

      const canvas = document.createElement('canvas');
      canvas.width = width; canvas.height = height;
      const ctx = canvas.getContext('2d');

      const bumpCanvas = document.createElement('canvas');
      bumpCanvas.width = width; bumpCanvas.height = height;
      const bumpCtx = bumpCanvas.getContext('2d');

      const emissiveCanvas = document.createElement('canvas');
      emissiveCanvas.width = width; emissiveCanvas.height = height;
      const emCtx = emissiveCanvas.getContext('2d');
      emCtx.fillStyle = '#000000';
      emCtx.fillRect(0, 0, width, height);

      // 1. Fondasi Litologi Batuan Dasar (Granit Kratonik, Gneis Metamorfik, dan Batuan Beku Dalam)
      const baseGrad = ctx.createLinearGradient(0, 0, width, height);
      baseGrad.addColorStop(0.0, '#2e333d'); // Granit kelabu berbutir kristalin kasar
      baseGrad.addColorStop(0.25, '#3d363b'); // Granodiorit dengan sentuhan feldspar merah muda
      baseGrad.addColorStop(0.55, '#20262e'); // Gneis metamorfik berfoliasi
      baseGrad.addColorStop(0.80, '#1a1f26'); // Gabro dasar padat
      baseGrad.addColorStop(1.0, '#14171d'); // Batuan beku ultrabasa mantel atas
      ctx.fillStyle = baseGrad;
      ctx.fillRect(0, 0, width, height);

      bumpCtx.fillStyle = '#808080';
      bumpCtx.fillRect(0, 0, width, height);

      // 2. Perlapisan Foliasi Metamorfik & Sesar Tektonik Batuan Dasar (Gneissic Banding)
      for (let i = 0; i < 38; i++) {
        const y = i * 28 + Math.sin(i * 1.8) * 12;
        const isLight = (i % 3 === 0);
        ctx.save();
        ctx.strokeStyle = isLight ? 'rgba(82, 92, 108, 0.42)' : 'rgba(22, 26, 34, 0.58)';
        ctx.lineWidth = 8 + (i % 4) * 3;
        ctx.beginPath();
        ctx.moveTo(0, y);
        ctx.bezierCurveTo(width * 0.35, y + 22, width * 0.65, y - 18, width, y + 14);
        ctx.stroke();

        bumpCtx.strokeStyle = isLight ? '#9a9a9a' : '#686868';
        bumpCtx.lineWidth = 8 + (i % 4) * 3;
        bumpCtx.beginPath();
        bumpCtx.moveTo(0, y);
        bumpCtx.bezierCurveTo(width * 0.35, y + 22, width * 0.65, y - 18, width, y + 14);
        bumpCtx.stroke();
        ctx.restore();
      }

      // 3. Kekar Kolom & Rekahan Vertikal Batuan Dasar (Joint Fractures & Faults)
      for (let j = 0; j < 24; j++) {
        const x = j * 44 + (Math.sin(j * 3.1) * 18);
        ctx.save();
        ctx.strokeStyle = 'rgba(10, 12, 16, 0.70)';
        ctx.lineWidth = 2.5 + Math.random() * 2.2;
        ctx.beginPath();
        ctx.moveTo(x, 0);
        ctx.lineTo(x + (Math.sin(j * 1.7) * 25), height);
        ctx.stroke();

        bumpCtx.strokeStyle = '#383838';
        bumpCtx.lineWidth = 3.2;
        bumpCtx.beginPath();
        bumpCtx.moveTo(x, 0);
        bumpCtx.lineTo(x + (Math.sin(j * 1.7) * 25), height);
        bumpCtx.stroke();
        ctx.restore();
      }

      // 4. Zona Metamorfisme Kontak Termal (Hornfels / Skarn Aureole di sekitar Dapur Magma)
      const aureoleGrad = ctx.createRadialGradient(width * 0.22, height * 0.25, 20, width * 0.22, height * 0.25, width * 0.58);
      aureoleGrad.addColorStop(0.0, 'rgba(15, 10, 10, 0.95)');
      aureoleGrad.addColorStop(0.35, 'rgba(42, 22, 16, 0.72)');
      aureoleGrad.addColorStop(0.70, 'rgba(58, 34, 24, 0.35)');
      aureoleGrad.addColorStop(1.0, 'rgba(0, 0, 0, 0.0)');
      ctx.fillStyle = aureoleGrad;
      ctx.fillRect(0, 0, width, height);

      // Micro-rekahan termal membara di sekitar kontak
      const aureoleEmGrad = emCtx.createRadialGradient(width * 0.22, height * 0.25, 10, width * 0.22, height * 0.25, width * 0.46);
      aureoleEmGrad.addColorStop(0.0, 'rgba(255, 95, 15, 0.88)');
      aureoleEmGrad.addColorStop(0.40, 'rgba(255, 45, 0, 0.38)');
      aureoleEmGrad.addColorStop(1.0, 'rgba(0, 0, 0, 0.0)');
      emCtx.fillStyle = aureoleEmGrad;
      emCtx.fillRect(0, 0, width, height);

      // 5. Retas Intrusi Dike & Sill Magmatik yang Menembus Batuan Dasar
      function drawIntrusiveDike(x1, y1, x2, y2, width) {
        // Pinggiran chilled margin (batuan beku cepat mendingin)
        ctx.save();
        ctx.strokeStyle = '#0e0806';
        ctx.lineWidth = width + 6;
        ctx.lineCap = 'round';
        ctx.beginPath();
        ctx.moveTo(x1, y1);
        ctx.lineTo(x2, y2);
        ctx.stroke();

        // Pendaran panas magma
        ctx.strokeStyle = 'rgba(255, 65, 0, 0.82)';
        ctx.lineWidth = width + 2;
        ctx.shadowColor = '#ff4400';
        ctx.shadowBlur = 12;
        ctx.stroke();

        // Aliran magma silikat panas
        ctx.strokeStyle = '#ff5500';
        ctx.lineWidth = width;
        ctx.stroke();

        // Inti pijar keemasan
        ctx.strokeStyle = '#ffc030';
        ctx.lineWidth = Math.max(1, width * 0.35);
        ctx.stroke();
        ctx.restore();

        // Emissive map
        emCtx.save();
        emCtx.strokeStyle = '#ff4400';
        emCtx.lineWidth = width + 3;
        emCtx.shadowColor = '#ff6600';
        emCtx.shadowBlur = 16;
        emCtx.beginPath();
        emCtx.moveTo(x1, y1);
        emCtx.lineTo(x2, y2);
        emCtx.stroke();

        emCtx.strokeStyle = '#fff0aa';
        emCtx.lineWidth = Math.max(1, width * 0.30);
        emCtx.stroke();
        emCtx.restore();

        // Bump map relief
        bumpCtx.save();
        bumpCtx.strokeStyle = '#202020';
        bumpCtx.lineWidth = width + 4;
        bumpCtx.beginPath();
        bumpCtx.moveTo(x1, y1);
        bumpCtx.lineTo(x2, y2);
        bumpCtx.stroke();
        bumpCtx.restore();
      }

      // Intrusi Dike Vertikal & Miring
      drawIntrusiveDike(80, 120, 360, 480, 5.5);
      drawIntrusiveDike(360, 480, 580, 890, 4.5);
      drawIntrusiveDike(120, 220, 20, 680, 4.0);
      drawIntrusiveDike(420, 380, 780, 280, 3.8);

      // Intrusi Sill Horizontal di antara Lapisan Batuan Dasar
      drawIntrusiveDike(60, 320, 920, 350, 6.0);
      drawIntrusiveDike(120, 620, 880, 650, 5.0);
      drawIntrusiveDike(40, 840, 950, 860, 5.5);

      // 6. Urat Hidrotermal Kuarsa-Pegmatit (Crystalline Quartz Veins)
      for (let v = 0; v < 7; v++) {
        const vx1 = 180 + v * 125;
        const vy1 = 60 + Math.random() * 200;
        const vx2 = vx1 + (Math.random() - 0.5) * 160;
        const vy2 = vy1 + 250 + Math.random() * 250;
        ctx.save();
        ctx.strokeStyle = (v % 2 === 0) ? 'rgba(215, 235, 255, 0.75)' : 'rgba(255, 225, 160, 0.70)';
        ctx.lineWidth = 2.0;
        ctx.beginPath();
        ctx.moveTo(vx1, vy1);
        ctx.lineTo((vx1 + vx2) * 0.5 + (Math.random() - 0.5) * 20, (vy1 + vy2) * 0.5);
        ctx.lineTo(vx2, vy2);
        ctx.stroke();

        bumpCtx.strokeStyle = '#ffffff';
        bumpCtx.lineWidth = 2.5;
        bumpCtx.stroke();
        ctx.restore();
      }

      // 7. Kristal Granit Mikro & Butiran Mineral Tekstur Alami
      const imgData = ctx.getImageData(0, 0, width, height);
      const bumpData = bumpCtx.getImageData(0, 0, width, height);
      const d = imgData.data;
      const bd = bumpData.data;
      for (let i = 0; i < d.length; i += 4) {
        const n = (Math.random() - 0.5) * 36;
        d[i] = Math.min(255, Math.max(0, d[i] + n * 1.1));
        d[i+1] = Math.min(255, Math.max(0, d[i+1] + n * 0.95));
        d[i+2] = Math.min(255, Math.max(0, d[i+2] + n * 0.90));

        const bn = (Math.random() - 0.5) * 44;
        bd[i] = Math.min(255, Math.max(0, bd[i] + bn));
        bd[i+1] = bd[i];
        bd[i+2] = bd[i];
      }
      ctx.putImageData(imgData, 0, 0);
      bumpCtx.putImageData(bumpData, 0, 0);

      const diffTex = new THREE.CanvasTexture(canvas);
      diffTex.colorSpace = THREE.SRGBColorSpace;
      diffTex.wrapS = THREE.ClampToEdgeWrapping;
      diffTex.wrapT = THREE.ClampToEdgeWrapping;

      const bumpTex = new THREE.CanvasTexture(bumpCanvas);
      bumpTex.wrapS = THREE.ClampToEdgeWrapping;
      bumpTex.wrapT = THREE.ClampToEdgeWrapping;

      const emTex = new THREE.CanvasTexture(emissiveCanvas);
      emTex.wrapS = THREE.ClampToEdgeWrapping;
      emTex.wrapT = THREE.ClampToEdgeWrapping;

      return { map: diffTex, bumpMap: bumpTex, emissiveMap: emTex };
    }
    const basementTextures = createDetailedBasementTextures();

    // Grup Formasi Batuan Dasar (Basement Rock Massif Complex)
    const basementMassifGroup = new THREE.Group();
    interiorGroup.add(basementMassifGroup);

    // 1. Plat Batuan Dasar Granitik Utama (Main Continental Bedrock Platform)
    // Berada di kedalaman y = -0.74 hingga -1.05, menyangga dapur magma secara kokoh
    const basementBaseGeo = new THREE.BoxGeometry(1.55, 0.31, 1.55);

    const basementMatCutaway = new THREE.MeshStandardMaterial({
      map: basementTextures.map,
      bumpMap: basementTextures.bumpMap,
      bumpScale: 0.045,
      emissiveMap: basementTextures.emissiveMap,
      emissive: new THREE.Color(0xffffff),
      emissiveIntensity: 0.95,
      roughness: 0.80,
      metalness: 0.08,
      side: THREE.DoubleSide
    });

    const basementMatTop = new THREE.MeshStandardMaterial({
      map: basementTextures.map,
      bumpMap: basementTextures.bumpMap,
      bumpScale: 0.055,
      emissiveMap: basementTextures.emissiveMap,
      emissive: new THREE.Color(0xff4400),
      emissiveIntensity: 0.65,
      roughness: 0.78,
      metalness: 0.10,
      side: THREE.DoubleSide
    });

    // Material faces: [+X, -X, +Y, -Y, +Z, -Z]
    const basementBaseMesh = new THREE.Mesh(basementBaseGeo, [
      basementMatCutaway, // +X
      basementMatCutaway, // -X (cutaway cross-section)
      basementMatTop,     // +Y (top bedrock floor)
      basementMatCutaway, // -Y
      basementMatCutaway, // +Z
      basementMatCutaway  // -Z (cutaway cross-section)
    ]);
    basementBaseMesh.position.set(craterOrigin.x + 0.775, -0.895, craterOrigin.z + 0.775);
    basementMassifGroup.add(basementBaseMesh);

    // 2. Teras Geologi Bertingkat (Stepped Granite Terraces & Fault Blocks)
    // Menghilangkan kesan kosong dan menghadirkan struktur blok sesar alami di sekitar dapur magma
    const terraceBlocksData = [
      { w: 0.65, h: 0.16, d: 0.55, x: 0.38, y: -0.76, z: 0.32, rotY: 0.08 },
      { w: 0.75, h: 0.12, d: 0.60, x: 0.68, y: -0.81, z: 0.28, rotY: -0.05 },
      { w: 0.55, h: 0.14, d: 0.70, x: 0.26, y: -0.79, z: 0.65, rotY: 0.04 },
      { w: 0.85, h: 0.10, d: 0.85, x: 0.75, y: -0.87, z: 0.75, rotY: 0.12 }
    ];

    terraceBlocksData.forEach(tb => {
      const tbGeo = new THREE.BoxGeometry(tb.w, tb.h, tb.d);
      const tbMesh = new THREE.Mesh(tbGeo, basementMatCutaway);
      tbMesh.position.set(craterOrigin.x + tb.x, tb.y, craterOrigin.z + tb.z);
      tbMesh.rotation.y = tb.rotY;
      basementMassifGroup.add(tbMesh);
    });

    // 3. Cincin Kontak Termal (Thermal Contact Aureole / Hornfels Collar)
    // Mengelilingi dasar dapur magma, memperlihatkan batuan samping yang terpanggang
    const aureoleGeo = new THREE.CylinderGeometry(0.38, 0.44, 0.14, 32, 1, true, 0, Math.PI * 1.5);
    const aureoleMat = new THREE.MeshStandardMaterial({
      map: basementTextures.map,
      bumpMap: basementTextures.bumpMap,
      bumpScale: 0.04,
      emissive: new THREE.Color(0xff3300),
      emissiveIntensity: 0.85,
      roughness: 0.86,
      metalness: 0.05,
      side: THREE.DoubleSide
    });
    const aureoleMesh = new THREE.Mesh(aureoleGeo, aureoleMat);
    aureoleMesh.position.set(craterOrigin.x + 0.04, -0.74, craterOrigin.z + 0.04);
    aureoleMesh.rotation.y = Math.PI / 4;
    basementMassifGroup.add(aureoleMesh);

    // 4. Volumetrik 3D Intrusive Dikes (Retas Dike Bercabang Menembus Batuan Dasar)
    const dikeShaderMat = new THREE.ShaderMaterial({
      uniforms: {
        uLavaTex: { value: rockyLavaTex },
        uTime: { value: 0 }
      },
      vertexShader: `
        varying vec2 vUv;
        varying vec3 vNormal;
        void main() {
          vUv = uv;
          vNormal = normalize(normalMatrix * normal);
          gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
        }
      `,
      fragmentShader: `
        uniform sampler2D uLavaTex;
        uniform float uTime;
        varying vec2 vUv;
        varying vec3 vNormal;
        void main() {
          vec2 flow = vec2(vUv.x * 2.0, vUv.y * 3.0 - uTime * 0.18);
          vec4 tex = texture2D(uLavaTex, flow);
          float heat = dot(tex.rgb, vec3(0.40, 0.45, 0.15));
          vec3 magma = mix(vec3(0.85, 0.18, 0.02), vec3(1.0, 0.70, 0.15), smoothstep(0.18, 0.65, heat));
          float edgeFade = smoothstep(0.0, 0.25, vUv.x) * smoothstep(1.0, 0.75, vUv.x);
          magma *= (0.75 + 0.25 * edgeFade);
          float pulse = 0.88 + 0.16 * sin(uTime * 2.4 + vUv.y * 8.0);
          gl_FragColor = vec4(magma * 1.65 * pulse, 1.0);
        }
      `,
      side: THREE.DoubleSide
    });

    // Dike A: Retas Vertikal Pengumpan Magma Dalam (Deep Feeder Dike dari Mantel ke Dapur Magma)
    const feederDikeGeo = new THREE.CylinderGeometry(0.042, 0.065, 0.36, 24);
    const feederDikeMesh = new THREE.Mesh(feederDikeGeo, dikeShaderMat);
    feederDikeMesh.position.set(craterOrigin.x + 0.04, -0.94, craterOrigin.z + 0.04);
    basementMassifGroup.add(feederDikeMesh);

    // Dike B: Retas Miring Menembus Dinding Granit ke Arah +Z
    const diagDikeGeo = new THREE.BoxGeometry(0.038, 0.36, 0.42);
    diagDikeGeo.rotateZ(0.24);
    diagDikeGeo.rotateY(0.40);
    const diagDikeMesh = new THREE.Mesh(diagDikeGeo, dikeShaderMat);
    diagDikeMesh.position.set(craterOrigin.x + 0.22, -0.78, craterOrigin.z + 0.26);
    basementMassifGroup.add(diagDikeMesh);

    // Dike C: Retas Sekunder ke Arah +X
    const secDikeGeo = new THREE.BoxGeometry(0.48, 0.28, 0.035);
    secDikeGeo.rotateX(-0.18);
    const secDikeMesh = new THREE.Mesh(secDikeGeo, dikeShaderMat);
    secDikeMesh.position.set(craterOrigin.x + 0.34, -0.82, craterOrigin.z + 0.16);
    basementMassifGroup.add(secDikeMesh);

    // 5. Volumetrik 3D Intrusive Sills (Lembaran Sill Horizontal)
    // Sill Atas di y = -0.82
    const sillGeoA = new THREE.BoxGeometry(0.72, 0.032, 0.65);
    const sillMeshA = new THREE.Mesh(sillGeoA, dikeShaderMat);
    sillMeshA.position.set(craterOrigin.x + 0.42, -0.82, craterOrigin.z + 0.40);
    basementMassifGroup.add(sillMeshA);

    // Sill Bawah di y = -0.94
    const sillGeoB = new THREE.BoxGeometry(0.88, 0.038, 0.82);
    const sillMeshB = new THREE.Mesh(sillGeoB, dikeShaderMat);
    sillMeshB.position.set(craterOrigin.x + 0.52, -0.94, craterOrigin.z + 0.50);
    basementMassifGroup.add(sillMeshB);

    // 6. Bongkahan Xenolit (Xenolith Blocks Terperangkap di Tepi Magma)
    const xenolithMat = new THREE.MeshStandardMaterial({
      map: basementTextures.map,
      bumpMap: basementTextures.bumpMap,
      bumpScale: 0.04,
      roughness: 0.90,
      metalness: 0.05
    });
    const xenoData = [
      { size: 0.065, x: 0.16, y: -0.62, z: 0.18, rx: 0.4, ry: 0.8 },
      { size: 0.048, x: 0.12, y: -0.72, z: 0.22, rx: -0.5, ry: 0.3 },
      { size: 0.055, x: 0.22, y: -0.68, z: 0.10, rx: 0.7, ry: -0.4 },
      { size: 0.042, x: 0.08, y: -0.75, z: 0.15, rx: 0.2, ry: 0.6 }
    ];
    xenoData.forEach(xd => {
      const xg = new THREE.DodecahedronGeometry(xd.size, 0);
      const xm = new THREE.Mesh(xg, xenolithMat);
      xm.position.set(craterOrigin.x + xd.x, xd.y, craterOrigin.z + xd.z);
      xm.rotation.set(xd.rx, xd.ry, 0);
      basementMassifGroup.add(xm);
    });

    // 7. Pencahayaan Spesifik Batuan Dasar & Intrusi (Basement Bedrock Lighting)
    const basementRockLight = new THREE.PointLight(0xff6611, 2.8, 1.8, 1.3);
    basementRockLight.position.set(craterOrigin.x + 0.35, -0.84, craterOrigin.z + 0.35);
    scene.add(basementRockLight);

    // Generator Tekstur Kerak Bumi & Mantel (Litosfer & Zona Peleburan Subduksi)
    function createDetailedCrustTextures() {
      const width = 1024, height = 1024;

      const canvas = document.createElement('canvas');
      canvas.width = width; canvas.height = height;
      const ctx = canvas.getContext('2d');

      const bumpCanvas = document.createElement('canvas');
      bumpCanvas.width = width; bumpCanvas.height = height;
      const bumpCtx = bumpCanvas.getContext('2d');

      const emissiveCanvas = document.createElement('canvas');
      emissiveCanvas.width = width; emissiveCanvas.height = height;
      const emCtx = emissiveCanvas.getContext('2d');
      emCtx.fillStyle = '#000000';
      emCtx.fillRect(0, 0, width, height);

      // 1. Fondasi Litologi Litosfer & Mantel Atas (Peridotit, Gabro & Basalt Gelap)
      const baseGrad = ctx.createRadialGradient(width * 0.45, height * 0.45, 80, width * 0.5, height * 0.5, width * 0.75);
      baseGrad.addColorStop(0.0, '#1c222a'); // Gabro litosferik
      baseGrad.addColorStop(0.35, '#151d18'); // Peridotit kaya olivin
      baseGrad.addColorStop(0.70, '#12161d'); // Basalt kerak samudera
      baseGrad.addColorStop(1.0, '#0c0f14'); // Batuan ultramafik mantel dalam
      ctx.fillStyle = baseGrad;
      ctx.fillRect(0, 0, width, height);

      bumpCtx.fillStyle = '#808080';
      bumpCtx.fillRect(0, 0, width, height);

      // 2. Zona Stratifikasi & Patahan Metamorfik Alami (Foliation & Shearing Bands)
      for (let i = 0; i < 26; i++) {
        const sy = i * 40 + (Math.sin(i * 1.5) * 16);
        ctx.save();
        ctx.strokeStyle = (i % 2 === 0) ? 'rgba(38, 46, 56, 0.45)' : 'rgba(20, 32, 24, 0.40)';
        ctx.lineWidth = 14 + (i % 5) * 4;
        ctx.beginPath();
        ctx.moveTo(0, sy);
        ctx.bezierCurveTo(width * 0.3, sy + 30, width * 0.7, sy - 25, width, sy + 15);
        ctx.stroke();

        bumpCtx.strokeStyle = (i % 2 === 0) ? '#959595' : '#6b6b6b';
        bumpCtx.lineWidth = 14 + (i % 5) * 4;
        bumpCtx.beginPath();
        bumpCtx.moveTo(0, sy);
        bumpCtx.bezierCurveTo(width * 0.3, sy + 30, width * 0.7, sy - 25, width, sy + 15);
        bumpCtx.stroke();
        bumpCtx.restore();
        ctx.restore();
      }

      // 3. Generator Retakan Sesar Fraktal Alami (Midpoint displacement)
      function generateFractalPoints(x1, y1, x2, y2, iterations = 5, maxDev = 36) {
        let pts = [[x1, y1], [x2, y2]];
        for (let iter = 0; iter < iterations; iter++) {
          const next = [];
          for (let i = 0; i < pts.length - 1; i++) {
            const pA = pts[i];
            const pB = pts[i + 1];
            const midX = (pA[0] + pB[0]) * 0.5;
            const midY = (pA[1] + pB[1]) * 0.5;
            const dx = pB[0] - pA[0];
            const dy = pB[1] - pA[1];
            const len = Math.sqrt(dx * dx + dy * dy);
            const nx = -dy / (len || 1);
            const ny = dx / (len || 1);
            const dev = (Math.random() - 0.5) * maxDev * (1.0 / (iter * 0.85 + 1));
            next.push(pA);
            next.push([midX + nx * dev, midY + ny * dev]);
          }
          next.push(pts[pts.length - 1]);
          pts = next;
        }
        return pts;
      }

      function drawFaultRift(points, width) {
        // Tepi depresi sesar basalt terbakar
        ctx.save();
        ctx.strokeStyle = '#05070a';
        ctx.lineWidth = width + 6;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.beginPath();
        ctx.moveTo(points[0][0], points[0][1]);
        for (let i = 1; i < points.length; i++) ctx.lineTo(points[i][0], points[i][1]);
        ctx.stroke();

        // Pendaran panas termal lava meresap ke batuan samping
        ctx.strokeStyle = 'rgba(255, 60, 0, 0.65)';
        ctx.lineWidth = width + 2;
        ctx.shadowColor = '#ff4500';
        ctx.shadowBlur = 12;
        ctx.stroke();

        // Aliran magma kental membara
        ctx.strokeStyle = '#ff4400';
        ctx.lineWidth = Math.max(2, width * 0.75);
        ctx.shadowColor = '#ff6600';
        ctx.shadowBlur = 8;
        ctx.stroke();

        // Arus lava emas bersuhu 1.300°C
        ctx.strokeStyle = '#ffaa11';
        ctx.lineWidth = Math.max(1.5, width * 0.40);
        ctx.shadowBlur = 4;
        ctx.stroke();

        // Inti pijar putih-panas celah patahan
        ctx.strokeStyle = '#fffadc';
        ctx.lineWidth = Math.max(1, width * 0.18);
        ctx.stroke();
        ctx.restore();

        // Emissive map channel
        emCtx.save();
        emCtx.strokeStyle = '#ff3b00';
        emCtx.lineWidth = width + 3;
        emCtx.lineCap = 'round';
        emCtx.lineJoin = 'round';
        emCtx.shadowColor = '#ff5500';
        emCtx.shadowBlur = 18;
        emCtx.beginPath();
        emCtx.moveTo(points[0][0], points[0][1]);
        for (let i = 1; i < points.length; i++) emCtx.lineTo(points[i][0], points[i][1]);
        emCtx.stroke();

        emCtx.strokeStyle = '#fff5cc';
        emCtx.lineWidth = Math.max(1.2, width * 0.28);
        emCtx.shadowBlur = 6;
        emCtx.stroke();
        emCtx.restore();

        // Bump map relief canyon trench
        bumpCtx.save();
        bumpCtx.strokeStyle = '#0a0a0a';
        bumpCtx.lineWidth = width + 4;
        bumpCtx.lineCap = 'round';
        bumpCtx.lineJoin = 'round';
        bumpCtx.beginPath();
        bumpCtx.moveTo(points[0][0], points[0][1]);
        for (let i = 1; i < points.length; i++) bumpCtx.lineTo(points[i][0], points[i][1]);
        bumpCtx.stroke();
        bumpCtx.restore();
      }

      // Jaringan Sesar & Retakan Patahan Tektonik Litosfer
      const faultNetwork = [
        generateFractalPoints(50, 220, 970, 290, 5, 34),
        generateFractalPoints(240, 250, 720, 970, 5, 38),
        generateFractalPoints(450, 260, 980, 640, 5, 32),
        generateFractalPoints(360, 560, 80, 890, 5, 30),
        generateFractalPoints(680, 510, 770, 970, 5, 30),
        // Cabang-cabang sesar aktif sekunder
        generateFractalPoints(120, 80, 390, 170, 4, 20),
        generateFractalPoints(620, 230, 930, 410, 4, 22),
        generateFractalPoints(260, 410, 140, 630, 4, 18),
        generateFractalPoints(570, 450, 750, 790, 4, 20),
        generateFractalPoints(470, 750, 270, 980, 4, 20),
        generateFractalPoints(410, 170, 610, 330, 4, 18),
        generateFractalPoints(770, 670, 970, 830, 4, 20)
      ];

      faultNetwork.forEach((fault, idx) => {
        const w = (idx < 5) ? (5.5 + (idx % 3)) : (2.4 + (idx % 2));
        drawFaultRift(fault, w);
      });

      // 4. Hotspots Peleburan Mantel Subduksi (Magma Diapirs & Plutons)
      const mantleHotspots = [
        { x: 260, y: 410, r: 56 },
        { x: 570, y: 450, r: 64 },
        { x: 410, y: 570, r: 58 },
        { x: 740, y: 510, r: 48 },
        { x: 450, y: 260, r: 44 }
      ];

      mantleHotspots.forEach(hs => {
        const radGrad = ctx.createRadialGradient(hs.x, hs.y, 0, hs.x, hs.y, hs.r);
        radGrad.addColorStop(0.0, 'rgba(255, 245, 175, 1.0)');
        radGrad.addColorStop(0.25, 'rgba(255, 165, 20, 0.95)');
        radGrad.addColorStop(0.55, 'rgba(255, 60, 5, 0.70)');
        radGrad.addColorStop(0.85, 'rgba(120, 18, 5, 0.30)');
        radGrad.addColorStop(1.0, 'rgba(10, 12, 16, 0.0)');
        ctx.fillStyle = radGrad;
        ctx.beginPath();
        ctx.arc(hs.x, hs.y, hs.r, 0, Math.PI * 2);
        ctx.fill();

        // Pulau kerak beku yang mengapung di atas kolam magma (cooling crust rafts)
        for (let k = 0; k < 6; k++) {
          const crAngle = (k / 6) * Math.PI * 2 + 0.3;
          const crDist = hs.r * (0.35 + (k % 3) * 0.15);
          const cx = hs.x + Math.cos(crAngle) * crDist;
          const cy = hs.y + Math.sin(crAngle) * crDist;
          const crRad = hs.r * (0.16 + (k % 2) * 0.08);

          ctx.fillStyle = '#0c0f14';
          ctx.beginPath();
          ctx.ellipse(cx, cy, crRad, crRad * 0.65, crAngle, 0, Math.PI * 2);
          ctx.fill();

          bumpCtx.fillStyle = '#b0b0b0';
          bumpCtx.beginPath();
          bumpCtx.ellipse(cx, cy, crRad, crRad * 0.65, crAngle, 0, Math.PI * 2);
          bumpCtx.fill();
        }

        const emGrad = emCtx.createRadialGradient(hs.x, hs.y, 0, hs.x, hs.y, hs.r);
        emGrad.addColorStop(0.0, 'rgba(255, 250, 190, 1.0)');
        emGrad.addColorStop(0.35, 'rgba(255, 120, 15, 0.90)');
        emGrad.addColorStop(0.70, 'rgba(220, 45, 0, 0.55)');
        emGrad.addColorStop(1.0, 'rgba(0, 0, 0, 0.0)');
        emCtx.fillStyle = emGrad;
        emCtx.beginPath();
        emCtx.arc(hs.x, hs.y, hs.r, 0, Math.PI * 2);
        emCtx.fill();

        const bumpGrad = bumpCtx.createRadialGradient(hs.x, hs.y, 0, hs.x, hs.y, hs.r);
        bumpGrad.addColorStop(0.0, 'rgb(20, 20, 20)');
        bumpGrad.addColorStop(0.6, 'rgb(45, 45, 45)');
        bumpGrad.addColorStop(1.0, 'rgba(128, 128, 128, 0.0)');
        bumpCtx.fillStyle = bumpGrad;
        bumpCtx.beginPath();
        bumpCtx.arc(hs.x, hs.y, hs.r, 0, Math.PI * 2);
        bumpCtx.fill();
      });

      // 5. Butiran Kristalin & Tekstur Mikroskopis Batuan Geologis
      const imgData = ctx.getImageData(0, 0, width, height);
      const bumpData = bumpCtx.getImageData(0, 0, width, height);
      const d = imgData.data;
      const bd = bumpData.data;
      for (let i = 0; i < d.length; i += 4) {
        const n = (Math.random() - 0.5) * 32;
        // Spektrum warna mineral gelap dengan sentuhan olivin hijau zaitun & feldspar
        d[i] = Math.min(255, Math.max(0, d[i] + n));
        d[i+1] = Math.min(255, Math.max(0, d[i+1] + n * 1.05));
        d[i+2] = Math.min(255, Math.max(0, d[i+2] + n * 0.92));

        const bn = (Math.random() - 0.5) * 38;
        bd[i] = Math.min(255, Math.max(0, bd[i] + bn));
        bd[i+1] = bd[i];
        bd[i+2] = bd[i];
      }
      ctx.putImageData(imgData, 0, 0);
      bumpCtx.putImageData(bumpData, 0, 0);

      const diffTex = new THREE.CanvasTexture(canvas);
      diffTex.colorSpace = THREE.SRGBColorSpace;
      diffTex.wrapS = THREE.ClampToEdgeWrapping;
      diffTex.wrapT = THREE.ClampToEdgeWrapping;

      const bumpTex = new THREE.CanvasTexture(bumpCanvas);
      bumpTex.wrapS = THREE.ClampToEdgeWrapping;
      bumpTex.wrapT = THREE.ClampToEdgeWrapping;

      const emTex = new THREE.CanvasTexture(emissiveCanvas);
      emTex.wrapS = THREE.ClampToEdgeWrapping;
      emTex.wrapT = THREE.ClampToEdgeWrapping;

      return { map: diffTex, bumpMap: bumpTex, emissiveMap: emTex };
    }
    const crustTextures = createDetailedCrustTextures();

    // Fondasi Kerak Benua & Mantel (Litosfer Terdalam)
    // Bertekstur geologis realistis dengan retakan sesar tektonik berpijar
    const crustBaseGeo = new THREE.BoxGeometry(1.60, 0.22, 1.60);

    // Permukaan atas: Lempeng tektonik litosfer dengan sesar aktif & hotspot
    const crustBaseMatTop = new THREE.MeshStandardMaterial({
      map: crustTextures.map,
      bumpMap: crustTextures.bumpMap,
      bumpScale: 0.055,
      emissiveMap: crustTextures.emissiveMap,
      emissive: new THREE.Color(0xffffff),
      emissiveIntensity: 1.0,
      roughness: 0.74,
      metalness: 0.10
    });

    // Dinding samping: Penampang stratifikasi batuan mantel dalam (peridotit & intrusi)
    const crustBaseMatSide = new THREE.MeshStandardMaterial({
      map: strataTextures.map,
      bumpMap: strataTextures.bumpMap,
      bumpScale: 0.035,
      emissiveMap: strataTextures.emissiveMap,
      emissive: new THREE.Color(0xffffff),
      emissiveIntensity: 0.85,
      roughness: 0.84,
      metalness: 0.06
    });

    // Material array untuk BoxGeometry: [Right, Left, Top, Bottom, Front, Back]
    const crustBaseMesh = new THREE.Mesh(crustBaseGeo, [
      crustBaseMatSide,
      crustBaseMatSide,
      crustBaseMatTop,
      crustBaseMatSide,
      crustBaseMatSide,
      crustBaseMatSide
    ]);
    crustBaseMesh.position.set(craterOrigin.x + 0.80, -1.16, craterOrigin.z + 0.80);
    interiorGroup.add(crustBaseMesh);

    // ==========================================
    // 3. PARTIKEL SISTEM: ASAP LEMBUT & BARA API
    // ==========================================
    const smokeCount = isMobileDevice ? 28 : 65;
    const smokeGeo = new THREE.BufferGeometry();
    const smokePositions = new Float32Array(smokeCount * 3);
    const smokeVelocities = [];

    for (let i = 0; i < smokeCount; i++) {
      smokePositions[i * 3 + 0] = craterOrigin.x + (Math.random() - 0.5) * 0.08;
      smokePositions[i * 3 + 1] = craterOrigin.y + Math.random() * 0.6;
      smokePositions[i * 3 + 2] = craterOrigin.z + (Math.random() - 0.5) * 0.08;
      smokeVelocities.push({
        vx: (Math.random() - 0.5) * 0.003 + 0.002,
        vy: 0.004 + Math.random() * 0.006,
        vz: (Math.random() - 0.5) * 0.003
      });
    }
    smokeGeo.setAttribute('position', new THREE.BufferAttribute(smokePositions, 3));

    const smokeMat = new THREE.PointsMaterial({
      map: circleTexture,
      color: 0xf1f5f9,
      size: 0.16,
      transparent: true,
      opacity: 0.45,
      depthWrite: false
    });
    const smokeParticles = new THREE.Points(smokeGeo, smokeMat);
    worldGroup.add(smokeParticles);

    // Bara Magma & Gelembung Gas
    const emberCount = isMobileDevice ? 38 : 90;
    const emberGeo = new THREE.BufferGeometry();
    const emberPositions = new Float32Array(emberCount * 3);
    const emberSpeed = [];

    for (let i = 0; i < emberCount; i++) {
      const r = Math.random() * 0.14;
      const th = Math.random() * Math.PI * 2;
      emberPositions[i * 3 + 0] = craterOrigin.x + Math.cos(th) * r;
      emberPositions[i * 3 + 1] = -0.9 + Math.random() * 1.2;
      emberPositions[i * 3 + 2] = craterOrigin.z + Math.sin(th) * r;
      emberSpeed.push(0.004 + Math.random() * 0.006);
    }
    emberGeo.setAttribute('position', new THREE.BufferAttribute(emberPositions, 3));

    const emberMat = new THREE.PointsMaterial({
      map: circleTexture,
      color: 0xffbb33,
      size: 0.045,
      transparent: true,
      opacity: 0.95,
      blending: THREE.AdditiveBlending
    });
    const emberParticles = new THREE.Points(emberGeo, emberMat);
    interiorGroup.add(emberParticles);

    // ==========================================
    // 4. WAYPOINTS KAMERA SINEMATIK BERIMBANG
    // ==========================================
    // Mengarahkan pandangan langsung ke sudut dalam potongan cutaway
    const cameraWaypoints = [
      { depth: 0.00, pos: new THREE.Vector3(0.18, 0.62, 0.85),   target: new THREE.Vector3(craterOrigin.x, 0.33, craterOrigin.z) },      // 0% Kawah
      { depth: 0.25, pos: new THREE.Vector3(0.72, 0.40, 0.84),   target: new THREE.Vector3(craterOrigin.x + 0.14, 0.08, craterOrigin.z + 0.14) }, // 25% Tubuh Gunung & Strata
      { depth: 0.50, pos: new THREE.Vector3(0.64, 0.04, 0.74),   target: new THREE.Vector3(craterOrigin.x + 0.08, -0.12, craterOrigin.z + 0.08) }, // 50% Saluran Magma
      { depth: 0.70, pos: new THREE.Vector3(0.70, -0.38, 0.80),  target: new THREE.Vector3(craterOrigin.x + 0.06, -0.66, craterOrigin.z + 0.06) }, // 70% Dapur Magma
      { depth: 0.85, pos: new THREE.Vector3(craterOrigin.x + 0.64, -0.74, craterOrigin.z + 0.66),  target: new THREE.Vector3(craterOrigin.x + 0.16, -0.86, craterOrigin.z + 0.16) }, // 85% Batuan Dasar & Retas Intrusi
      { depth: 1.00, pos: new THREE.Vector3(craterOrigin.x + 0.76, -0.76, craterOrigin.z + 0.76), target: new THREE.Vector3(craterOrigin.x + 0.35, -1.05, craterOrigin.z + 0.35) }  // 100% Kerak Bumi & Mantel
    ];

    function getInterpolatedCamera(t) {
      let idx = 0;
      for (let i = 0; i < cameraWaypoints.length - 1; i++) {
        if (t >= cameraWaypoints[i].depth && t <= cameraWaypoints[i + 1].depth) {
          idx = i;
          break;
        }
      }
      const p1 = cameraWaypoints[idx];
      const p2 = cameraWaypoints[idx + 1];
      const factor = (t - p1.depth) / (p2.depth - p1.depth);
      const smoothF = factor * factor * (3 - 2 * factor);

      const eye = new THREE.Vector3().lerpVectors(p1.pos, p2.pos, smoothF);
      const look = new THREE.Vector3().lerpVectors(p1.target, p2.target, smoothF);

      const isMob = window.innerWidth < 1024 || /Mobi|Android|iPhone/i.test(navigator.userAgent);
      if (isMob) {
        // Adjust framing for mobile portrait: pull camera back so volcano fits comfortably, offset upwards to sit above bottom sheet
        const camDir = eye.clone().sub(look);
        camDir.multiplyScalar(1.24);
        eye.copy(look).add(camDir);
        eye.y += 0.08;
        look.y -= 0.04;
      }

      return { eye, look };
    }

    let currentCamPos = new THREE.Vector3().copy(cameraWaypoints[0].pos);
    let currentLookAt = new THREE.Vector3().copy(cameraWaypoints[0].target);

    // ==========================================
    // 5. HOTSPOTS ANNOTATION 3D
    // ==========================================
    const HOTSPOTS = [
      { id: 'hs-kawah', label: 'Kepundan Kawah Puncak', worldPos: new THREE.Vector3(craterOrigin.x, 0.35, craterOrigin.z), depth: 0.0 },
      { id: 'hs-tubuh', label: 'Tubuh Gunung Api Komposit', worldPos: new THREE.Vector3(craterOrigin.x + 0.30, 0.12, craterOrigin.z + 0.30), depth: 0.25 },
      { id: 'hs-conduit', label: 'Saluran Magma (Conduit)', worldPos: new THREE.Vector3(craterOrigin.x, -0.15, craterOrigin.z), depth: 0.50 },
      { id: 'hs-chamber', label: 'Dapur Magma (Magma Chamber)', worldPos: new THREE.Vector3(craterOrigin.x, -0.68, craterOrigin.z), depth: 0.70 },
      { id: 'hs-sill', label: 'Batuan Dasar & Retas Intrusi (Basement Rock)', worldPos: new THREE.Vector3(craterOrigin.x + 0.28, -0.84, craterOrigin.z + 0.28), depth: 0.85 },
      { id: 'hs-crust', label: 'Kerak Bumi & Zona Subduksi', worldPos: new THREE.Vector3(craterOrigin.x + 0.35, -1.25, craterOrigin.z + 0.35), depth: 1.0 }
    ];

    function createHotspots() {
      HOTSPOTS.forEach(hs => {
        const pin = document.createElement('button');
        pin.id = hs.id;
        pin.className = 'hotspot-pin';
        pin.innerHTML = `<span class="hotspot-pin-dot"></span><span>${hs.label}</span>`;
        pin.addEventListener('click', () => {
          targetDepth = hs.depth;
          isAutoTour = false;
          btnTour.classList.remove('active');
          btnTour.innerHTML = `<span class="material-symbols-outlined" style="font-size:18px;">play_arrow</span><span>Tur Otomatis</span>`;
        });
        hotspotsOverlay.appendChild(pin);
      });
    }
    createHotspots();

    function updateHotspots() {
      const isMob = window.innerWidth < 1024 || /Mobi|Android|iPhone/i.test(navigator.userAgent);
      HOTSPOTS.forEach(hs => {
        const el = document.getElementById(hs.id);
        if (!el) return;

        // On mobile, keep screen clean and prevent pins from blocking volcano or causing overflow
        if (isMob) {
          el.style.display = 'none';
          return;
        }
        el.style.display = 'flex';

        const wp = hs.worldPos.clone();
        wp.project(camera);

        if (wp.z < 1.0 && wp.x >= -1.0 && wp.x <= 1.0 && wp.y >= -1.0 && wp.y <= 1.0) {
          const x = (wp.x * 0.5 + 0.5) * window.innerWidth;
          const y = (-wp.y * 0.5 + 0.5) * window.innerHeight;
          el.style.left = `${x}px`;
          el.style.top = `${y}px`;

          const distDepth = Math.abs(currentDepth - hs.depth);
          const opacity = Math.max(0, 1.0 - distDepth * 2.8);
          el.style.opacity = opacity.toFixed(2);
          el.style.pointerEvents = opacity > 0.3 ? 'auto' : 'none';
        } else {
          el.style.opacity = '0';
          el.style.pointerEvents = 'none';
        }
      });
    }

    // ==========================================
    // 6. ATMOSFER & LIGHTING UPDATE
    // ==========================================
    function updateAtmosphere(t) {
      if (t < 0.3) {
        const factor = t / 0.3;
        scene.fog.density = 0.20 + factor * 0.15;
        sunLight.intensity = THREE.MathUtils.lerp(2.5, 0.6, factor);
        cutawayFillLight.intensity = THREE.MathUtils.lerp(1.8, 1.2, factor);
      } else if (t < 0.75) {
        const factor = (t - 0.3) / 0.45;
        scene.fog.density = 0.35 + factor * 0.20;
        sunLight.intensity = THREE.MathUtils.lerp(0.6, 0.0, factor);
        chamberLight.intensity = THREE.MathUtils.lerp(3.0, 5.5, factor);
      } else {
        const factor = (t - 0.75) / 0.25;
        chamberLight.intensity = THREE.MathUtils.lerp(5.5, 3.0, factor);
        crustLight.intensity = THREE.MathUtils.lerp(1.2, 1.6, factor);
      }
    }

    // ==========================================
    // 7. REALISTIC VOLCANIC & OCEAN AUDIO ENGINE (REKAMAN NYATA YOUTUBE)
    // ==========================================
    let audioCtx = null;
    let isAudioPlaying = false;
    let masterGain = null;

    // Kanal Audio Nyata:
    // 1. Lautan (Real Ocean Surf Waves Recording)
    let oceanGain = null;
    let sourceOcean = null;

    // 2. Angin Gunung & Kawah (Real High-Altitude Mountain Wind Recording)
    let windGain = null;
    let sourceWind = null;

    // 3. Aliran & Didih Lava Magma (Real Bubbling & Boiling Lava Flow Recording)
    let lavaGain = null;
    let sourceLava = null;

    // 4. Gemuruh Subtektonik & Erupsi (Real Volcanic Rumble & Quake Recording)
    let rumbleGain = null;
    let sourceRumble = null;

    // Cache Audio Buffer
    const audioBuffers = {
      ocean: null,
      wind: null,
      lava: null,
      rumble: null
    };

    // Bubble Pop Trigger Tracker (Lapisan Gelembung Kental Prosedural Tambahan)
    let bubbleTimeAccumulator = 0;
    let nextBubbleDelay = 0.25;

    async function fetchAndDecodeAudio(url) {
      try {
        const response = await fetch(url);
        const arrayBuffer = await response.arrayBuffer();
        return await audioCtx.decodeAudioData(arrayBuffer);
      } catch (err) {
        console.warn('Gagal memuat rekaman audio:', url, err);
        return null;
      }
    }

    function initVolcanicAudio() {
      if (audioCtx) return;
      const AudioContext = window.AudioContext || window.webkitAudioContext;
      audioCtx = new AudioContext();

      masterGain = audioCtx.createGain();
      masterGain.gain.setValueAtTime(0.75, audioCtx.currentTime);
      masterGain.connect(audioCtx.destination);

      // Inisialisasi Kanal Gain
      oceanGain = audioCtx.createGain();
      oceanGain.gain.setValueAtTime(0.50, audioCtx.currentTime);
      oceanGain.connect(masterGain);

      windGain = audioCtx.createGain();
      windGain.gain.setValueAtTime(0.40, audioCtx.currentTime);
      windGain.connect(masterGain);

      lavaGain = audioCtx.createGain();
      lavaGain.gain.setValueAtTime(0.10, audioCtx.currentTime);
      lavaGain.connect(masterGain);

      rumbleGain = audioCtx.createGain();
      rumbleGain.gain.setValueAtTime(0.08, audioCtx.currentTime);
      rumbleGain.connect(masterGain);

      // Daftar rekaman audio nyata YouTube beresolusi tinggi (stereo 48kHz)
      const audioTracks = [
        { key: 'ocean', url: 'volcano/audio_ocean.m4a', gain: oceanGain },
        { key: 'wind', url: 'volcano/audio_wind.m4a', gain: windGain },
        { key: 'lava', url: 'volcano/audio_lava.m4a', gain: lavaGain },
        { key: 'rumble', url: 'volcano/audio_rumble.m4a', gain: rumbleGain }
      ];

      audioTracks.forEach(track => {
        fetchAndDecodeAudio(track.url).then(buffer => {
          if (!buffer || !audioCtx) return;
          audioBuffers[track.key] = buffer;
          const src = audioCtx.createBufferSource();
          src.buffer = buffer;
          src.loop = true;
          src.connect(track.gain);
          src.start(0);

          if (track.key === 'ocean') sourceOcean = src;
          else if (track.key === 'wind') sourceWind = src;
          else if (track.key === 'lava') sourceLava = src;
          else if (track.key === 'rumble') sourceRumble = src;
        });
      });

      isAudioPlaying = true;
    }

    // Generator Letupan Gelembung Magma Kental Organik (Magma Viscous Bubble Pops)
    function triggerMagmaBubble() {
      if (!audioCtx || !isAudioPlaying || audioCtx.state !== 'running') return;
      if (currentDepth < 0.18) return;

      const now = audioCtx.currentTime;
      const osc = audioCtx.createOscillator();
      const bGain = audioCtx.createGain();
      const bFilter = audioCtx.createBiquadFilter();

      const startFreq = 130 + Math.random() * 110;
      const endFreq = 50 + Math.random() * 35;
      const duration = 0.08 + Math.random() * 0.11;

      osc.type = Math.random() > 0.4 ? 'sine' : 'triangle';
      osc.frequency.setValueAtTime(startFreq, now);
      osc.frequency.exponentialRampToValueAtTime(Math.max(25, endFreq), now + duration);

      bFilter.type = 'bandpass';
      bFilter.frequency.setValueAtTime(startFreq * 1.15, now);
      bFilter.Q.setValueAtTime(2.2, now);

      const depthFactor = Math.min(1.0, Math.max(0.15, (currentDepth - 0.18) / 0.55));
      const peakVol = (0.09 + Math.random() * 0.14) * depthFactor;

      bGain.gain.setValueAtTime(0.001, now);
      bGain.gain.exponentialRampToValueAtTime(peakVol, now + 0.015);
      bGain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

      osc.connect(bFilter);
      bFilter.connect(bGain);
      bGain.connect(masterGain);

      osc.start(now);
      osc.stop(now + duration + 0.03);
    }

    function updateAudioMix(depth) {
      if (!audioCtx || !isAudioPlaying) return;
      const now = audioCtx.currentTime;

      // 1. Lautan (Real Ocean Surf): Sangat dominan di permukaan (0%), meredup saat memasuki lereng & batuan
      const oceanVol = Math.max(0, 0.52 * (1.0 - (depth / 0.28)));
      oceanGain.gain.setTargetAtTime(oceanVol, now, 0.12);

      // 2. Angin Gunung (Real Mountain Wind Ambiance): Menderu di kawah (0%) dan lereng (25%)
      const windVol = Math.max(0, 0.42 * (1.0 - (depth / 0.35)));
      windGain.gain.setTargetAtTime(windVol, now, 0.12);

      // 3. Aliran & Gejolak Didih Lava (Real Boiling Lava Flow): Memuncak di Saluran Magma (50%) & Dapur Magma (70%)
      let lavaVol = 0.10;
      if (depth >= 0.15 && depth <= 0.85) {
        const factor = 1.0 - Math.abs(depth - 0.62) / 0.45;
        lavaVol = 0.12 + Math.max(0, factor) * 0.65;
      } else if (depth > 0.85) {
        lavaVol = 0.28;
      }
      lavaGain.gain.setTargetAtTime(lavaVol, now, 0.12);

      // 4. Gemuruh Vulkanik & Mantel (Real Volcanic Rumble & Quake): Menggetarkan di kedalaman batuan dasar dan kerak bumi
      const rumbleVol = Math.min(0.72, 0.08 + Math.pow(depth, 1.2) * 0.64);
      rumbleGain.gain.setTargetAtTime(rumbleVol, now, 0.12);
    }

    btnAudio.addEventListener('click', () => {
      if (!audioCtx) {
        initVolcanicAudio();
        updateAudioMix(currentDepth);
        btnAudio.classList.add('active');
        btnAudio.innerHTML = `<span class="material-symbols-outlined" style="font-size:18px;">volume_up</span><span>Audio: Aktif</span>`;
      } else if (audioCtx.state === 'suspended') {
        audioCtx.resume();
        updateAudioMix(currentDepth);
        btnAudio.classList.add('active');
        btnAudio.innerHTML = `<span class="material-symbols-outlined" style="font-size:18px;">volume_up</span><span>Audio: Aktif</span>`;
      } else {
        audioCtx.suspend();
        btnAudio.classList.remove('active');
        btnAudio.innerHTML = `<span class="material-symbols-outlined" style="font-size:18px;">volume_off</span><span>Audio: Nonaktif</span>`;
      }
    });

    window.__volcanoAudio = {
      getAudioCtx: () => audioCtx,
      getBuffers: () => audioBuffers,
      getMix: () => ({
        depth: currentDepth,
        oceanVol: oceanGain ? oceanGain.gain.value : 0,
        windVol: windGain ? windGain.gain.value : 0,
        lavaVol: lavaGain ? lavaGain.gain.value : 0,
        rumbleVol: rumbleGain ? rumbleGain.gain.value : 0
      })
    };

    // ==========================================
    // 8. KONTROL UI & CHECKPOINTS
    // ==========================================
    let lastActiveStageIdx = -1;

    function updateUIElements(depth) {
      if (depthSlider) depthSlider.value = (depth * 100).toFixed(1);
      if (depthPctDisplay) depthPctDisplay.textContent = `${Math.round(depth * 100)}%`;
      const depthSliderMobile = document.getElementById('depth-slider-mobile');
      const depthPctMobile = document.getElementById('depth-pct-mobile');
      if (depthSliderMobile) depthSliderMobile.value = (depth * 100).toFixed(1);
      if (depthPctMobile) depthPctMobile.textContent = `${Math.round(depth * 100)}%`;

      // Penyesuaian Garis Navigasi Presisi (Tepat melintasi pusat setiap lingkaran dot)
      const navContainer = document.querySelector('.vertical-nav');
      if (navContainer && navButtons.length) {
        const navTrackLine = document.getElementById('nav-track-line') || document.querySelector('.nav-track-line');
        const firstDot = navButtons[0].querySelector('.nav-dot');
        const lastDot = navButtons[navButtons.length - 1].querySelector('.nav-dot');
        if (firstDot && lastDot) {
          const navRect = navContainer.getBoundingClientRect();
          const firstRect = firstDot.getBoundingClientRect();
          const lastRect = lastDot.getBoundingClientRect();

          const centerX = (firstRect.left + firstRect.width / 2) - navRect.left;
          const startY = (firstRect.top + firstRect.height / 2) - navRect.top;
          const endY = (lastRect.top + lastRect.height / 2) - navRect.top;
          const totalTrackHeight = endY - startY;

          const lineLeft = `${Math.round(centerX) - 1}px`;
          if (navTrackLine) {
            navTrackLine.style.left = lineLeft;
            navTrackLine.style.top = `${startY}px`;
            navTrackLine.style.height = `${totalTrackHeight}px`;
            navTrackLine.style.bottom = 'auto';
          }

          if (navProgressBar) {
            navProgressBar.style.left = lineLeft;
            navProgressBar.style.top = `${startY}px`;

            let currentProgressY = startY;
            for (let i = 0; i < STAGES.length - 1; i++) {
              if (depth >= STAGES[i].depth && depth <= STAGES[i + 1].depth) {
                const dotA = navButtons[i].querySelector('.nav-dot').getBoundingClientRect();
                const dotB = navButtons[i + 1].querySelector('.nav-dot').getBoundingClientRect();
                const yA = (dotA.top + dotA.height / 2) - navRect.top;
                const yB = (dotB.top + dotB.height / 2) - navRect.top;
                const f = (depth - STAGES[i].depth) / (STAGES[i + 1].depth - STAGES[i].depth);
                currentProgressY = yA + f * (yB - yA);
                break;
              }
            }
            if (depth >= 1.0) currentProgressY = endY;
            navProgressBar.style.height = `${Math.max(0, currentProgressY - startY)}px`;
          }
        }
      }

      let closestIdx = 0;
      let minDiff = 999;
      STAGES.forEach((stage, idx) => {
        const diff = Math.abs(depth - stage.depth);
        if (diff < minDiff) {
          minDiff = diff;
          closestIdx = idx;
        }
      });

      navButtons.forEach((btn, idx) => {
        if (idx === closestIdx) btn.classList.add('active');
        else btn.classList.remove('active');
      });

      if (closestIdx !== lastActiveStageIdx) {
        lastActiveStageIdx = closestIdx;
        const curStage = STAGES[closestIdx];

        if (eduTagText) eduTagText.textContent = curStage.tag;
        if (eduStageNum) eduStageNum.textContent = curStage.stageNum;
        if (eduTitle) eduTitle.textContent = curStage.title;
        if (eduSubtitle) eduSubtitle.textContent = curStage.subtitle;
        if (eduDesc) eduDesc.textContent = curStage.desc;
        if (metricDepth) metricDepth.textContent = curStage.metricDepth;
        if (metricTemp) metricTemp.textContent = curStage.metricTemp;
        if (metricPressure) metricPressure.textContent = curStage.metricPressure;
        if (eduFact) eduFact.textContent = curStage.fact;

        // Sinkronisasi info dock mobile
        const dockStageNum = document.getElementById('dock-stage-num');
        const dockTitle = document.getElementById('dock-title');
        if (dockStageNum) dockStageNum.textContent = curStage.stageNum;
        if (dockTitle) dockTitle.textContent = curStage.title;
      }
    }

    btnCutaway.addEventListener('click', () => {
      isCutawayActive = !isCutawayActive;
      renderer.localClippingEnabled = isCutawayActive;
      interiorGroup.visible = isCutawayActive;
      summitLavaMesh.visible = !isCutawayActive;

      if (isCutawayActive) {
        btnCutaway.classList.add('active');
        btnCutaway.innerHTML = `<span class="material-symbols-outlined" style="font-size:18px;">content_cut</span><span>Potongan Interior: Aktif</span>`;
      } else {
        btnCutaway.classList.remove('active');
        btnCutaway.innerHTML = `<span class="material-symbols-outlined" style="font-size:18px;">visibility</span><span>Gunung Utuh</span>`;
      }
    });

    // ==========================================
    // 8.1 PEMANDU TUR SUARA (TOUR LEADER VOICE)
    // ==========================================
    let guideVoiceEnabled = true;
    let tourLeaderAudio = null;
    let tourTimeoutId = null;
    let currentTourStageIdx = 0;

    const STAGE_VOICES_ID = [
      'volcano/tour_stage1.mp3',
      'volcano/tour_stage2.mp3',
      'volcano/tour_stage3.mp3',
      'volcano/tour_stage4.mp3',
      'volcano/tour_stage5.mp3',
      'volcano/tour_stage6.mp3'
    ];

    const STAGE_VOICES_EN = [
      'volcano/tour_stage1_en.mp3',
      'volcano/tour_stage2_en.mp3',
      'volcano/tour_stage3_en.mp3',
      'volcano/tour_stage4_en.mp3',
      'volcano/tour_stage5_en.mp3',
      'volcano/tour_stage6_en.mp3'
    ];

    function getStageVoiceSrc(stageIdx) {
      const list = (currentLang === 'en') ? STAGE_VOICES_EN : STAGE_VOICES_ID;
      return list[stageIdx];
    }

    function getIntroVoiceSrc() {
      return (currentLang === 'en') ? 'volcano/tour_intro_en.mp3' : 'volcano/tour_intro.mp3';
    }

    function stopTourLeaderVoice() {
      if (tourLeaderAudio) {
        tourLeaderAudio.pause();
        tourLeaderAudio.currentTime = 0;
        tourLeaderAudio = null;
      }
      if (tourTimeoutId) {
        clearTimeout(tourTimeoutId);
        tourTimeoutId = null;
      }
      if (tourLeaderBox) tourLeaderBox.classList.remove('speaking');
      if (tourLeaderStatus) {
        if (currentLang === 'en') {
          tourLeaderStatus.textContent = guideVoiceEnabled ? 'Ready to Guide Exploration' : 'Guide Audio Muted';
        } else {
          tourLeaderStatus.textContent = guideVoiceEnabled ? 'Siap Memandu Eksplorasi' : 'Pemandu Suara Hening';
        }
      }
    }

    function playTourLeaderVoice(stageIdx, onEndedCallback) {
      if (stageIdx < 0 || stageIdx >= STAGES.length) {
        if (typeof onEndedCallback === 'function') onEndedCallback();
        return;
      }

      stopTourLeaderVoice();

      if (!guideVoiceEnabled) {
        const stagePrefix = (currentLang === 'en') ? 'Stage ' : 'Tahap ';
        if (tourLeaderStatus) tourLeaderStatus.textContent = stagePrefix + (stageIdx + 1) + ': ' + STAGES[stageIdx].title;
        if (typeof onEndedCallback === 'function') {
          tourTimeoutId = setTimeout(onEndedCallback, 4500);
        }
        return;
      }

      if (tourLeaderBox) tourLeaderBox.classList.add('speaking');
      const explainPrefix = (currentLang === 'en') ? 'Explaining: ' : 'Menjelaskan: ';
      if (tourLeaderStatus) tourLeaderStatus.textContent = explainPrefix + STAGES[stageIdx].title;

      try {
        const audio = new Audio(getStageVoiceSrc(stageIdx));
        tourLeaderAudio = audio;
        audio.volume = 1.0;

        audio.onended = () => {
          if (tourLeaderBox) tourLeaderBox.classList.remove('speaking');
          if (tourLeaderStatus) {
            tourLeaderStatus.textContent = (currentLang === 'en') ? 'Stage Completed • Proceeding...' : 'Tahap Selesai • Bersiap Melanjutkan...';
          }
          tourLeaderAudio = null;
          if (typeof onEndedCallback === 'function') onEndedCallback();
        };

        audio.onerror = (err) => {
          console.warn('Gagal memutar audio pemandu:', err);
          if (tourLeaderBox) tourLeaderBox.classList.remove('speaking');
          if (tourLeaderStatus) {
            tourLeaderStatus.textContent = (currentLang === 'en') ? 'Ready to Guide' : 'Siap Memandu Eksplorasi';
          }
          tourLeaderAudio = null;
          if (typeof onEndedCallback === 'function') onEndedCallback();
        };

        const playPromise = audio.play();
        if (playPromise !== undefined) {
          playPromise.catch(err => {
            console.warn('Autoplay audio dibatasi browser:', err);
            if (tourLeaderBox) tourLeaderBox.classList.remove('speaking');
            if (tourLeaderStatus) {
              tourLeaderStatus.textContent = (currentLang === 'en') ? 'Click guide button to play' : 'Klik tombol pemandu untuk memutar';
            }
            if (typeof onEndedCallback === 'function') {
              tourTimeoutId = setTimeout(onEndedCallback, 4000);
            }
          });
        }
      } catch (err) {
        console.error(err);
        if (typeof onEndedCallback === 'function') onEndedCallback();
      }
    }

    function executeTourStep(stageIdx) {
      if (!isAutoTour) return;
      currentTourStageIdx = stageIdx;
      targetDepth = STAGES[stageIdx].depth;

      // Tunggu kamera bergerak halus ke posisi checkpoint sebelum narasi
      tourTimeoutId = setTimeout(() => {
        if (!isAutoTour) return;
        playTourLeaderVoice(stageIdx, () => {
          if (!isAutoTour) return;
          // Jeda tenang 2 detik untuk menyerap visual sebelum lanjut
          tourTimeoutId = setTimeout(() => {
            if (!isAutoTour) return;
            const nextIdx = stageIdx + 1;
            if (nextIdx < STAGES.length) {
              executeTourStep(nextIdx);
            } else {
              stopAutoTour();
              if (tourLeaderStatus) {
                tourLeaderStatus.textContent = (currentLang === 'en') ?
                  'Tour Completed! Feel free to explore.' :
                  'Tur Selesai! Anda dapat menjelajah bebas.';
              }
            }
          }, 2000);
        });
      }, 700);
    }

    function playIntroVoice(onEndedCallback) {
      stopTourLeaderVoice();

      if (!guideVoiceEnabled) {
        if (tourLeaderStatus) {
          tourLeaderStatus.textContent = (currentLang === 'en') ? 'Starting Guided Tour...' : 'Memulai Tur Terpandu...';
        }
        if (typeof onEndedCallback === 'function') tourTimeoutId = setTimeout(onEndedCallback, 1500);
        return;
      }

      if (tourLeaderBox) tourLeaderBox.classList.add('speaking');
      if (tourLeaderStatus) {
        tourLeaderStatus.textContent = (currentLang === 'en') ?
          'Welcoming: Welcome to SafeSiaga Expedition' :
          'Menyapa: Selamat Datang di Ekspedisi SafeSiaga';
      }

      try {
        const audio = new Audio(getIntroVoiceSrc());
        tourLeaderAudio = audio;
        audio.volume = 1.0;

        audio.onended = () => {
          if (tourLeaderBox) tourLeaderBox.classList.remove('speaking');
          if (tourLeaderStatus) {
            tourLeaderStatus.textContent = (currentLang === 'en') ? 'Starting First Stage...' : 'Memulai Tahap Pertama...';
          }
          tourLeaderAudio = null;
          if (typeof onEndedCallback === 'function') onEndedCallback();
        };

        audio.onerror = () => {
          if (tourLeaderBox) tourLeaderBox.classList.remove('speaking');
          tourLeaderAudio = null;
          if (typeof onEndedCallback === 'function') onEndedCallback();
        };

        const playPromise = audio.play();
        if (playPromise !== undefined) {
          playPromise.catch(() => {
            if (tourLeaderBox) tourLeaderBox.classList.remove('speaking');
            if (typeof onEndedCallback === 'function') tourTimeoutId = setTimeout(onEndedCallback, 2000);
          });
        }
      } catch (err) {
        if (typeof onEndedCallback === 'function') onEndedCallback();
      }
    }

    function updateTourUIState() {
      const isEn = (currentLang === 'en');
      const icon = isAutoTour ? 'pause' : 'play_arrow';
      const textDesktop = isAutoTour ? (isEn ? 'Pause Tour' : 'Jeda Tur') : (isEn ? 'Guided Tour' : 'Tur Terpandu');
      const textMobile = isAutoTour ? (isEn ? 'Jeda' : 'Jeda') : (isEn ? 'Tour' : 'Tur');

      // 1. Top bar tour button
      if (btnTour) {
        if (isAutoTour) btnTour.classList.add('active');
        else btnTour.classList.remove('active');
        const iconEl = document.getElementById('btn-tour-icon');
        const textEl = document.getElementById('btn-tour-text');
        const badgeEl = document.getElementById('btn-tour-badge-mobile');
        if (iconEl) iconEl.textContent = icon;
        if (textEl) textEl.textContent = textDesktop;
        if (badgeEl) badgeEl.textContent = textMobile;
      }

      // 2. Mobile dock tour button
      const btnDockTour = document.getElementById('btn-dock-tour');
      if (btnDockTour) {
        if (isAutoTour) btnDockTour.classList.add('active');
        else btnDockTour.classList.remove('active');
        const dockIcon = document.getElementById('btn-dock-tour-icon');
        const dockText = document.getElementById('btn-dock-tour-text');
        if (dockIcon) dockIcon.textContent = icon;
        if (dockText) dockText.textContent = textMobile;
      }

      // 3. Mobile sheet tour banner
      const btnSheetTour = document.getElementById('btn-sheet-start-tour');
      if (btnSheetTour) {
        if (isAutoTour) btnSheetTour.classList.add('active');
        else btnSheetTour.classList.remove('active');
        const sheetIcon = document.getElementById('btn-sheet-tour-icon');
        const sheetText = document.getElementById('btn-sheet-tour-text');
        if (sheetIcon) sheetIcon.textContent = isAutoTour ? 'pause_circle' : 'play_circle';
        if (sheetText) sheetText.textContent = isAutoTour ?
          (isEn ? 'Pause Automatic Tour' : 'Jeda Tur Terpandu Otomatis') :
          (isEn ? 'Start Automatic Guided Tour (Stage 1 - 6)' : 'Mulai Tur Terpandu Otomatis (Tahap 1 - 6)');
      }
    }

    function startAutoTour() {
      isAutoTour = true;
      updateTourUIState();

      let startIdx = lastActiveStageIdx;
      if (startIdx >= STAGES.length - 1 || startIdx < 0) {
        startIdx = 0;
      }

      // Jika mulai dari awal (puncak), putar suara intro terlebih dahulu
      if (startIdx === 0) {
        targetDepth = 0.0;
        playIntroVoice(() => {
          if (!isAutoTour) return;
          tourTimeoutId = setTimeout(() => {
            if (!isAutoTour) return;
            executeTourStep(0);
          }, 1200);
        });
      } else {
        executeTourStep(startIdx);
      }
    }

    function stopAutoTour() {
      isAutoTour = false;
      updateTourUIState();
      stopTourLeaderVoice();
    }

    navButtons.forEach((btn, idx) => {
      btn.addEventListener('click', () => {
        if (isAutoTour) stopAutoTour();
        targetDepth = parseFloat(btn.dataset.depth);
        if (guideVoiceEnabled) {
          playTourLeaderVoice(idx);
        }
      });
    });

    if (depthSlider) {
      depthSlider.addEventListener('input', (e) => {
        if (isAutoTour) stopAutoTour();
        targetDepth = parseFloat(e.target.value) / 100;
      });
    }

    const depthSliderMobile = document.getElementById('depth-slider-mobile');
    if (depthSliderMobile) {
      depthSliderMobile.addEventListener('input', (e) => {
        if (isAutoTour) stopAutoTour();
        targetDepth = parseFloat(e.target.value) / 100;
      });
    }

    // Native Mobile Drawer Bottom Sheet Toggle & Nav
    const eduCard = document.getElementById('edu-card');
    const btnSheetToggle = document.getElementById('btn-sheet-toggle');
    const sheetHandle = document.getElementById('sheet-handle');
    const btnCollapseBottom = document.getElementById('btn-collapse-bottom');

    function toggleMobileSheet(expand) {
      if (!eduCard) return;
      const willExpand = (expand !== undefined) ? expand : !eduCard.classList.contains('sheet-expanded');
      if (willExpand) {
        eduCard.classList.add('sheet-expanded');
        if (btnSheetToggle) {
          btnSheetToggle.innerHTML = `<span>Tutup</span><span class="material-symbols-outlined" style="font-size:16px;">expand_more</span>`;
        }
      } else {
        eduCard.classList.remove('sheet-expanded');
        if (btnSheetToggle) {
          btnSheetToggle.innerHTML = `<span>Detail Info</span><span class="material-symbols-outlined" style="font-size:16px;">expand_less</span>`;
        }
      }
    }

    if (btnSheetToggle) btnSheetToggle.addEventListener('click', (e) => { e.stopPropagation(); toggleMobileSheet(); });
    if (sheetHandle) sheetHandle.addEventListener('click', (e) => { e.stopPropagation(); toggleMobileSheet(); });
    if (btnCollapseBottom) btnCollapseBottom.addEventListener('click', (e) => { e.stopPropagation(); toggleMobileSheet(false); });

    // Touch swipe gesture for native sheet feel (swipe up to expand, swipe down to collapse)
    let sheetTouchStartY = 0;
    if (eduCard) {
      eduCard.addEventListener('touchstart', (e) => {
        if (e.touches.length === 1) sheetTouchStartY = e.touches[0].clientY;
      }, { passive: true });

      eduCard.addEventListener('touchend', (e) => {
        if (e.changedTouches.length === 1) {
          const deltaY = sheetTouchStartY - e.changedTouches[0].clientY;
          if (deltaY > 45 && !eduCard.classList.contains('sheet-expanded')) {
            toggleMobileSheet(true);
          } else if (deltaY < -45 && eduCard.classList.contains('sheet-expanded') && eduCard.scrollTop <= 5) {
            toggleMobileSheet(false);
          }
        }
      }, { passive: true });
    }

    const btnPrevStage = document.getElementById('btn-prev-stage');
    const btnNextStage = document.getElementById('btn-next-stage');
    if (btnPrevStage) {
      btnPrevStage.addEventListener('click', (e) => {
        e.stopPropagation();
        if (isAutoTour) stopAutoTour();
        if (lastActiveStageIdx > 0) {
          targetDepth = STAGES[lastActiveStageIdx - 1].depth;
        }
      });
    }
    if (btnNextStage) {
      btnNextStage.addEventListener('click', (e) => {
        e.stopPropagation();
        if (isAutoTour) stopAutoTour();
        if (lastActiveStageIdx < STAGES.length - 1) {
          targetDepth = STAGES[lastActiveStageIdx + 1].depth;
        }
      });
    }

    btnMode.addEventListener('click', () => {
      isInspectMode = !isInspectMode;
      controls.enabled = isInspectMode;
      if (isInspectMode) {
        btnMode.classList.add('active');
        btnMode.innerHTML = `<span class="material-symbols-outlined" style="font-size:18px;">travel_explore</span><span>${(currentLang === 'en') ? 'Mode: 360° Free Orbit' : 'Mode: Inspeksi Bebas 360°'}</span>`;
      } else {
        btnMode.classList.remove('active');
        btnMode.innerHTML = `<span class="material-symbols-outlined" style="font-size:18px;">3d_rotation</span><span>${(currentLang === 'en') ? 'Mode: Cinematic Scroll' : 'Mode: Scroll Sinematik'}</span>`;
      }
    });

    btnTour.addEventListener('click', () => {
      if (!isAutoTour) startAutoTour();
      else stopAutoTour();
    });

    const btnDockTour = document.getElementById('btn-dock-tour');
    if (btnDockTour) {
      btnDockTour.addEventListener('click', (e) => {
        e.stopPropagation();
        if (!isAutoTour) startAutoTour();
        else stopAutoTour();
      });
    }

    const btnSheetTour = document.getElementById('btn-sheet-start-tour');
    if (btnSheetTour) {
      btnSheetTour.addEventListener('click', (e) => {
        e.stopPropagation();
        if (!isAutoTour) startAutoTour();
        else stopAutoTour();
      });
    }

    btnGuideVoice.addEventListener('click', () => {
      guideVoiceEnabled = !guideVoiceEnabled;
      if (guideVoiceEnabled) {
        btnGuideVoice.classList.add('active');
        btnGuideVoice.innerHTML = `<span class="material-symbols-outlined" style="font-size:18px;">record_voice_over</span><span>${(currentLang === 'en') ? 'Guide: Active' : 'Pemandu: Aktif'}</span>`;
        if (tourLeaderStatus) {
          tourLeaderStatus.textContent = (currentLang === 'en') ? 'Ready to Guide Exploration' : 'Siap Memandu Eksplorasi';
        }
        if (!isAutoTour && lastActiveStageIdx >= 0) {
          playTourLeaderVoice(lastActiveStageIdx);
        }
      } else {
        btnGuideVoice.classList.remove('active');
        btnGuideVoice.innerHTML = `<span class="material-symbols-outlined" style="font-size:18px;">volume_off</span><span>${(currentLang === 'en') ? 'Guide: Muted' : 'Pemandu: Hening'}</span>`;
        stopTourLeaderVoice();
      }
    });

    if (btnLang) {
      btnLang.addEventListener('click', () => {
        currentLang = (currentLang === 'id') ? 'en' : 'id';
        STAGES = (currentLang === 'en') ? STAGES_EN : STAGES_ID;

        const btnLangText = document.getElementById('btn-lang-text');
        const btnLangBadgeMobile = document.getElementById('btn-lang-badge-mobile');
        if (btnLangText) btnLangText.textContent = (currentLang === 'en') ? 'Language: EN' : 'Bahasa: ID';
        if (btnLangBadgeMobile) btnLangBadgeMobile.textContent = (currentLang === 'en') ? 'EN' : 'ID';

        btnGuideVoice.innerHTML = `<span class="material-symbols-outlined" style="font-size:18px;">record_voice_over</span><span>${(currentLang === 'en') ? 'Guide: ' + (guideVoiceEnabled ? 'Active' : 'Muted') : 'Pemandu: ' + (guideVoiceEnabled ? 'Aktif' : 'Hening')}</span>`;
        if (tourLeaderNameEl) tourLeaderNameEl.textContent = (currentLang === 'en') ? 'Geological Tour Guide (Alice - SafeSiaga)' : 'Pemandu Tur Geologi (Maya - SafeSiaga)';

        updateTourUIState();

        // Update labels rel vertikal
        const NAV_TITLES_ID = ['Kawah & Kaldera', 'Tubuh Gunung', 'Saluran Magma', 'Ruang Magma', 'Batuan Dasar & Intrusi', 'Kerak Bumi & Mantel'];
        const NAV_TITLES_EN = ['Crater & Caldera', 'Volcano Flank', 'Magma Conduit', 'Magma Chamber', 'Basement & Intrusions', 'Earth Crust & Mantle'];
        const titles = (currentLang === 'en') ? NAV_TITLES_EN : NAV_TITLES_ID;
        navButtons.forEach((btn, idx) => {
          const titleEl = btn.querySelector('.nav-title');
          const pctEl = btn.querySelector('.nav-pct');
          if (titleEl && titles[idx]) titleEl.textContent = titles[idx];
          if (pctEl) {
            const depthVal = Math.round(STAGES[idx].depth * 100);
            pctEl.textContent = (currentLang === 'en') ? `Depth ${depthVal}%` : `Kedalaman ${depthVal}%`;
          }
        });

        // Update kartu edukasi secara langsung
        if (lastActiveStageIdx >= 0) {
          const curStage = STAGES[lastActiveStageIdx];
          eduTagText.textContent = curStage.tag;
          eduStageNum.textContent = curStage.stageNum;
          eduTitle.textContent = curStage.title;
          eduSubtitle.textContent = curStage.subtitle;
          eduDesc.textContent = curStage.desc;
          metricDepth.textContent = curStage.metricDepth;
          metricTemp.textContent = curStage.metricTemp;
          metricPressure.textContent = curStage.metricPressure;
          eduFact.textContent = curStage.fact;
        }

        // Jika suara sedang berbicara, putar ulang di bahasa yang baru dipilih
        if (tourLeaderBox && tourLeaderBox.classList.contains('speaking')) {
          if (currentTourStageIdx >= 0 && isAutoTour) {
            playTourLeaderVoice(currentTourStageIdx);
          } else if (lastActiveStageIdx >= 0) {
            playTourLeaderVoice(lastActiveStageIdx);
          }
        }
      });
    }

    btnInfo.addEventListener('click', () => modalGuide.classList.add('open'));
    modalCloseBtn.addEventListener('click', () => modalGuide.classList.remove('open'));
    modalGuide.addEventListener('click', (e) => { if (e.target === modalGuide) modalGuide.classList.remove('open'); });

    window.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') modalGuide.classList.remove('open');
      else if (e.key === 'ArrowDown' || e.key === 'PageDown') {
        if (isAutoTour) stopAutoTour();
        targetDepth = Math.min(1.0, targetDepth + 0.08);
      }
      else if (e.key === 'ArrowUp' || e.key === 'PageUp') {
        if (isAutoTour) stopAutoTour();
        targetDepth = Math.max(0.0, targetDepth - 0.08);
      }
      else if (e.key === 'Home') {
        if (isAutoTour) stopAutoTour();
        targetDepth = 0.0;
      }
      else if (e.key === 'End') {
        if (isAutoTour) stopAutoTour();
        targetDepth = 1.0;
      }
    });

    window.addEventListener('wheel', (e) => {
      if (isInspectMode) return;
      const delta = e.deltaY * 0.00075;
      targetDepth = Math.min(1.0, Math.max(0.0, targetDepth + delta));
      if (isAutoTour) stopAutoTour();
    }, { passive: true });

    let touchStartY = 0;
    window.addEventListener('touchstart', (e) => { if (e.touches.length === 1) touchStartY = e.touches[0].clientY; }, { passive: true });
    window.addEventListener('touchmove', (e) => {
      if (isInspectMode || e.touches.length !== 1) return;
      const touchY = e.touches[0].clientY;
      const diffY = touchStartY - touchY;
      touchStartY = touchY;
      targetDepth = Math.min(1.0, Math.max(0.0, targetDepth + diffY * 0.002));
    }, { passive: true });

    window.addEventListener('resize', () => {
      const mob = window.innerWidth < 1024 || /Mobi|Android|iPhone/i.test(navigator.userAgent);
      camera.fov = mob ? 58 : 46;
      camera.aspect = window.innerWidth / window.innerHeight;
      camera.updateProjectionMatrix();
      renderer.setPixelRatio(mob ? 1.0 : Math.min(window.devicePixelRatio, 2.0));
      renderer.setSize(window.innerWidth, window.innerHeight);
    });

    // ==========================================
    // 9. ANIMATION LOOP UTAMA
    // ==========================================
    const clock = new THREE.Clock();

    function animate() {
      requestAnimationFrame(animate);

      const delta = clock.getDelta();
      const elapsedTime = clock.getElapsedTime();

      currentDepth = THREE.MathUtils.lerp(currentDepth, targetDepth, 0.065);

      updateUIElements(currentDepth);
      updateAtmosphere(currentDepth);
      updateAudioMix(currentDepth);
      updateHotspots();

      if (!isInspectMode) {
        const { eye, look } = getInterpolatedCamera(currentDepth);
        currentCamPos.lerp(eye, 0.08);
        currentLookAt.lerp(look, 0.08);
        camera.position.copy(currentCamPos);
        camera.lookAt(currentLookAt);
      } else {
        controls.update();
      }

      // Animasi Gelombang & Aliran Air Laut Asli SafeSiaga
      if (waterNormalTex) {
        waterNormalTex.offset.x = elapsedTime * 0.022;
        waterNormalTex.offset.y = elapsedTime * 0.016;
      }
      if (oceanMesh) {
        oceanMesh.position.y = -0.145 + Math.sin(elapsedTime * 0.85) * 0.0035;
        oceanMesh.rotation.z = Math.sin(elapsedTime * 0.45) * 0.0012;
        oceanMesh.rotation.x = Math.cos(elapsedTime * 0.38) * 0.0010;
      }

      // Animasi Shader Lava Kawah
      if (lavaMaterial.uniforms && lavaMaterial.uniforms.uTime) {
        lavaMaterial.uniforms.uTime.value = elapsedTime;
      }
      // Animasi Shader Saluran Magma
      if (conduitShaderMat.uniforms && conduitShaderMat.uniforms.uTime) {
        conduitShaderMat.uniforms.uTime.value = elapsedTime;
      }
      // Animasi Shader Dapur Magma
      if (chamberShaderMat.uniforms && chamberShaderMat.uniforms.uTime) {
        chamberShaderMat.uniforms.uTime.value = elapsedTime;
      }
      // Animasi Shader Intrusi Dike & Sill Batuan Dasar
      if (typeof dikeShaderMat !== 'undefined' && dikeShaderMat.uniforms && dikeShaderMat.uniforms.uTime) {
        dikeShaderMat.uniforms.uTime.value = elapsedTime;
      }
      if (typeof basementRockLight !== 'undefined' && basementRockLight) {
        basementRockLight.intensity = 2.8 + Math.sin(elapsedTime * 2.5) * 0.45;
      }

      // Pendaran Lampu Magma
      chamberLight.intensity = 6.5 + Math.sin(elapsedTime * 4.0) * 1.5;

      // Animasi Asap Kawah
      const smokePos = smokeParticles.geometry.attributes.position.array;
      for (let i = 0; i < smokeCount; i++) {
        smokePos[i * 3 + 1] += smokeVelocities[i].vy;
        smokePos[i * 3 + 0] += smokeVelocities[i].vx;
        smokePos[i * 3 + 2] += smokeVelocities[i].vz;

        if (smokePos[i * 3 + 1] > (craterOrigin.y + 0.8)) {
          smokePos[i * 3 + 0] = craterOrigin.x + (Math.random() - 0.5) * 0.06;
          smokePos[i * 3 + 1] = craterOrigin.y + 0.02;
          smokePos[i * 3 + 2] = craterOrigin.z + (Math.random() - 0.5) * 0.06;
        }
      }
      smokeParticles.geometry.attributes.position.needsUpdate = true;

      // Animasi Bara Magma
      const emberArr = emberParticles.geometry.attributes.position.array;
      for (let i = 0; i < emberCount; i++) {
        emberArr[i * 3 + 1] += emberSpeed[i];
        emberArr[i * 3 + 0] += Math.sin(elapsedTime * 3 + i) * 0.001;

        if (emberArr[i * 3 + 1] > (craterOrigin.y + 0.05)) {
          emberArr[i * 3 + 1] = -0.9;
        }
      }
      emberParticles.geometry.attributes.position.needsUpdate = true;

      // Pemicu Suara Letupan Gelembung Magma Kental secara Berkala (Web Audio API)
      if (isAudioPlaying && audioCtx && audioCtx.state === 'running' && currentDepth >= 0.18) {
        bubbleTimeAccumulator += delta;
        if (bubbleTimeAccumulator >= nextBubbleDelay) {
          bubbleTimeAccumulator = 0;
          // Interval adaptif: di Dapur Magma & Saluran Magma lebih padat letupannya
          const magmaDensity = (currentDepth > 0.40 && currentDepth < 0.80) ? 0.16 : 0.32;
          nextBubbleDelay = magmaDensity + Math.random() * 0.28;
          triggerMagmaBubble();
        }
      }

      renderer.render(scene, camera);
    }

    animate();
  </script>
</body>
</html>
