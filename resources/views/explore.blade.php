@extends('layouts.app')

@section('title', 'Explore Careers | INDIAN INSTITUTE OF CAREER MANAGEMENT')

@section('styles')
<style>
  /* ─── Explore Page Design System (LIGHT Theme) ─── */
  :root {
    --explore-bg: #f8fafc;
    --explore-card-hover: rgba(26, 86, 219, 0.05);
  }

  body {
    background-color: var(--explore-bg);
    color: var(--text-1);
  }

  /* ─── Hero Section ─── */
  .explore-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #1a56db 100%);
    padding: 80px 0 60px;
    text-align: center;
    position: relative;
    overflow: hidden;
  }

  /* Floating SVG Doodles */
  .explore-doodle {
    position: absolute;
    opacity: 0.12;
    pointer-events: none;
    z-index: 1;
    animation: floatDoodle 6s ease-in-out infinite alternate;
  }

  .ed-1 { top: 15%; left: 8%; animation-delay: 0s; }
  .ed-2 { top: 25%; right: 10%; animation-delay: -2s; }
  .ed-3 { bottom: 15%; left: 20%; animation-delay: -4s; }

  @keyframes floatDoodle {
    0% { transform: translateY(0) rotate(0deg); }
    100% { transform: translateY(-15px) rotate(8deg); }
  }

  .explore-hero-content {
    position: relative;
    z-index: 2;
  }

  .explore-hero h1 {
    font-family: 'Sora', sans-serif;
    font-size: clamp(32px, 5vw, 44px);
    font-weight: 800;
    color: #ffffff;
    margin-bottom: 12px;
    letter-spacing: -0.5px;
  }

  .explore-hero p {
    font-size: 17px;
    color: rgba(255, 255, 255, 0.85);
    margin-bottom: 32px;
  }

  /* Search bar */
  .search-container {
    max-width: 560px;
    margin: 0 auto;
    position: relative;
  }

  .search-input-wrap {
    position: relative;
    display: flex;
    background: #ffffff;
    border-radius: 99px;
    padding: 6px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    border: 1px solid var(--border);
  }

  .search-input-wrap i.search-icon {
    position: absolute;
    left: 20px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-3);
  }

  .search-input-wrap input {
    flex-grow: 1;
    border: none;
    padding: 12px 16px 12px 48px;
    border-radius: 99px;
    font-family: inherit;
    font-size: 15px;
    color: var(--text-1);
  }

  .search-input-wrap input:focus {
    outline: none;
  }

  .btn-search {
    background: var(--brand);
    color: #ffffff;
    border: none;
    padding: 12px 28px;
    border-radius: 99px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.2s;
  }

  .btn-search:hover {
    background: var(--brand-dark);
  }

  /* Autocomplete Suggestions */
  .search-suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
    z-index: 100;
    margin-top: 8px;
    max-height: 450px;
    overflow-y: auto;
    text-align: left;
  }

  .suggestion-section-title {
    padding: 8px 20px;
    font-family: 'Sora', sans-serif;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    color: var(--text-3);
    background: #f8fafc;
    border-bottom: 1px solid var(--border);
    letter-spacing: 0.05em;
  }

  .suggestions-header {
    padding: 10px 20px;
    font-family: 'Sora', sans-serif;
    font-size: 12.5px;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--brand);
    background: #f8fafc;
    border-bottom: 1px solid var(--border);
  }

  .suggestion-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 20px;
    cursor: pointer;
    transition: background 0.2s;
    border-bottom: 1px solid var(--border);
  }

  .suggestion-item:last-child {
    border-bottom: none;
  }

  .suggestion-item:hover {
    background: var(--explore-card-hover);
  }

  .suggestion-icon-wrap {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
  }

  .suggestion-details {
    flex-grow: 1;
  }

  .suggestion-title {
    font-family: 'Sora', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: var(--text-1);
    margin-bottom: 2px;
  }

  .suggestion-meta {
    font-size: 11px;
    color: var(--text-3);
    font-weight: 600;
  }

  .suggestion-badge {
    background: var(--brand-light);
    color: var(--brand);
    padding: 2px 8px;
    border-radius: 99px;
    font-size: 10px;
    font-weight: 700;
  }

  .no-results {
    padding: 24px;
    text-align: center;
    color: var(--text-3);
    font-size: 14.5px;
  }

  /* ─── Browse by Field Section ─── */
  .section-container {
    padding: 80px 0;
  }

  .section-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--brand);
    text-transform: uppercase;
    letter-spacing: 1.5px;
    background: var(--brand-light);
    padding: 6px 14px;
    border-radius: 99px;
    margin-bottom: 16px;
  }

  .section-title {
    font-family: 'Sora', sans-serif;
    font-size: 28px;
    font-weight: 800;
    color: var(--text-1);
    margin-bottom: 10px;
  }

  .section-subtitle {
    font-size: 15.5px;
    color: var(--text-2);
    margin-bottom: 40px;
  }

  /* Categories Grid */
  .fields-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 24px;
    margin-bottom: 60px;
  }

  .field-card {
    background: #ffffff;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-xl);
    display: flex;
    flex-direction: column;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    cursor: pointer;
    overflow: hidden;
  }

  .field-card:hover {
    transform: translateY(-10px) scale(1.05) !important;
    box-shadow: 0 25px 45px rgba(26, 86, 219, 0.15) !important;
    border-color: var(--brand) !important;
  }

  .field-card-cover {
    height: 120px;
    background-size: cover;
    background-position: center;
    position: relative;
    border-bottom: 1px solid var(--border);
  }

  .field-icon-wrap {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    position: absolute;
    bottom: -20px;
    left: 24px;
    box-shadow: var(--shadow-sm);
    border: 3px solid #ffffff;
  }

  .field-card-content {
    padding: 32px 24px 24px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
  }

  .field-card h3 {
    font-family: 'Sora', sans-serif;
    font-size: 16.5px;
    font-weight: 700;
    color: var(--text-1);
    margin-bottom: 4px;
    line-height: 1.3;
  }

  .field-career-count {
    font-size: 12.5px;
    color: var(--text-3);
    font-weight: 600;
  }

  .field-card-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: auto;
    padding-top: 20px;
  }

  .btn-field-action {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    padding: 10px;
    border-radius: var(--radius-md);
    transition: all 0.2s;
  }

  .btn-field-path {
    background: var(--brand-light);
    color: var(--brand);
  }

  .btn-field-path:hover {
    background: var(--brand);
    color: #ffffff;
  }

  .btn-field-guide {
    background: #f1f5f9;
    color: var(--text-2);
    border: 1px solid var(--border);
  }

  .btn-field-guide:hover {
    background: var(--text-2);
    color: #ffffff;
    border-color: var(--text-2);
  }

  /* ─── All Careers Section ─── */
  .all-careers-section {
    padding: 80px 0;
    background: #ffffff;
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
  }

  /* Filter Bar */
  .explore-filter-bar {
    background: #f8fafc;
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    padding: 20px 24px;
    display: flex;
    gap: 16px;
    margin-bottom: 40px;
    flex-wrap: wrap;
  }

  .filter-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    flex-grow: 1;
    min-width: 200px;
  }

  .filter-group label {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--text-3);
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .filter-control {
    width: 100%;
    padding: 10px 14px;
    border-radius: var(--radius-md);
    border: 1.5px solid var(--border);
    font-family: inherit;
    font-size: 14.5px;
    background: #ffffff;
    color: var(--text-1);
    cursor: pointer;
  }

  /* Careers Grid */
  .careers-list-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 28px;
    margin-bottom: 40px;
  }

  .career-item-card {
    background: #ffffff;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-xl);
    padding: 28px;
    display: flex;
    flex-direction: column;
    transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
    position: relative;
    overflow: hidden;
  }

  .career-item-card::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: var(--brand);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s ease;
  }

  .career-item-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-lg);
    border-color: rgba(26, 86, 219, 0.2);
  }

  .career-item-card:hover::after {
    transform: scaleX(1);
  }

  .career-item-header {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 14px;
  }

  .career-icon-circle {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }

  .career-item-header h3 {
    font-family: 'Sora', sans-serif;
    font-size: 17.5px;
    font-weight: 700;
    color: var(--text-1);
    margin-bottom: 4px;
  }

  .career-field-badge {
    display: inline-block;
    background: #f1f5f9;
    color: var(--text-2);
    font-size: 11px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 99px;
  }

  .career-item-desc {
    font-size: 14px;
    color: var(--text-2);
    line-height: 1.55;
    margin-bottom: 20px;
    flex-grow: 1;
  }

  .career-item-meta {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 14px 0;
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    margin-bottom: 20px;
    font-size: 13px;
    color: var(--text-2);
  }

  .meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .meta-item i {
    width: 16px;
    color: var(--text-3);
    text-align: center;
  }

  .badge-demand {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 2px 8px;
    border-radius: 99px;
  }

  .badge-demand-high { background: #dcfce7; color: #166534; }
  .badge-demand-medium { background: #fef3c7; color: #d97706; }
  .badge-demand-moderate { background: #eff6ff; color: #1d4ed8; }
  .badge-demand-low { background: #f1f5f9; color: #475569; }

  .btn-view-roadmap {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: var(--brand-light);
    color: var(--brand);
    padding: 11px;
    border-radius: var(--radius-md);
    font-weight: 700;
    font-size: 13.5px;
    text-decoration: none;
    transition: all 0.2s;
  }

  .career-item-card:hover .btn-view-roadmap {
    background: var(--brand);
    color: #ffffff;
  }

  /* ─── How CareerGyan Works (Horizontal Timeline) ─── */
  .timeline-section {
    padding: 100px 0;
    background: #f8fafc;
    text-align: center;
  }

  .timeline-cards-wrap {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
    position: relative;
    max-width: 1200px;
    margin: 0 auto;
  }

  /* Horizontal connecting line */
  .timeline-connecting-line {
    position: absolute;
    top: 52px;
    left: 10%;
    width: 80%;
    height: 3px;
    background-image: linear-gradient(to right, var(--border) 50%, transparent 50%);
    background-size: 16px 3px;
    z-index: 1;
  }

  .timeline-card-lite {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    padding: 32px 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    text-decoration: none;
    color: inherit;
    cursor: pointer;
    position: relative;
    z-index: 2;
    box-shadow: var(--shadow-sm);
    transition: all 0.3s;
  }

  .timeline-card-lite:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-md);
    border-color: var(--brand);
    text-decoration: none;
    color: inherit;
  }

  .timeline-card-lite p {
    font-size: 13px;
    color: var(--text-2);
    line-height: 1.5;
    margin-bottom: 14px;
    flex: 1;
  }

  .timeline-card-cta {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--brand);
    margin-top: auto;
    transition: gap 0.2s ease;
  }

  .timeline-card-lite:hover .timeline-card-cta {
    gap: 8px;
  }

  .timeline-card-node {
    width: 44px;
    height: 44px;
    background: #ffffff;
    border: 3px solid var(--brand);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Sora', sans-serif;
    font-weight: 800;
    color: var(--brand);
    font-size: 16px;
    margin-bottom: 20px;
    box-shadow: 0 4px 10px rgba(26, 86, 219, 0.1);
  }

  .timeline-card-lite:hover .timeline-card-node {
    background: var(--brand);
    color: #ffffff;
  }

  .timeline-card-lite h4 {
    font-family: 'Sora', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: var(--text-1);
    margin-bottom: 8px;
  }

  .timeline-card-lite p {
    font-size: 13px;
    color: var(--text-2);
    line-height: 1.5;
  }

  /* ─── Responsive ─── */
  @media (max-width: 991px) {
    .timeline-connecting-line {
      display: none;
    }

    .timeline-cards-wrap {
      grid-template-columns: 1fr;
      gap: 24px;
      max-width: 450px;
    }

    .timeline-card-lite {
      padding: 24px;
      flex-direction: row;
      text-align: left;
      gap: 20px;
    }

    .timeline-card-node {
      margin-bottom: 0;
      flex-shrink: 0;
    }
  }

  @media (max-width: 768px) {
    .explore-hero {
      padding: 60px 0 40px;
    }

    .explore-filter-bar {
      flex-direction: column;
      padding: 16px;
      gap: 12px;
    }

    .filter-group {
      width: 100%;
      min-width: 0;
    }
  }

  @media (max-width: 580px) {
    .fields-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 480px) {
    .explore-hero h1 {
      font-size: 28px;
    }

    .search-input-wrap {
      flex-direction: column;
      border-radius: var(--radius-xl);
      padding: 10px;
      gap: 10px;
    }

    .search-input-wrap input {
      padding: 10px 12px 10px 36px;
      width: 100%;
    }

    .search-input-wrap i.search-icon {
      left: 16px;
    }

    .btn-search {
      width: 100%;
      border-radius: var(--radius-md);
      padding: 10px;
    }

    .careers-list-grid {
      grid-template-columns: 1fr;
    }

    .timeline-card-lite {
      flex-direction: column;
      align-items: center;
      text-align: center;
      gap: 12px;
    }
  }

  /* ─── Explore Main Features Section ─── */
  .explore-features-section {
    padding: 60px 0 20px;
  }
  .explore-features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 24px;
  }
  .explore-feature-card {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    padding: 35px;
    display: flex;
    gap: 24px;
    box-shadow: var(--shadow-sm);
    transition: all 0.3s ease;
    align-items: flex-start;
    text-align: left;
  }
  .explore-feature-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-md);
    border-color: rgba(26, 86, 219, 0.15);
  }
  .feature-card-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    flex-shrink: 0;
  }
  .feature-card-details {
    display: flex;
    flex-direction: column;
    gap: 8px;
    flex-grow: 1;
  }
  .feature-card-details h3 {
    font-family: 'Sora', sans-serif;
    font-size: 20px;
    font-weight: 800;
    color: var(--text-1);
    margin: 0;
  }
  .feature-card-details p {
    font-size: 14.5px;
    color: var(--text-2);
    line-height: 1.6;
    margin: 0;
  }
  .feature-card-links {
    display: flex;
    gap: 12px;
    margin-top: 16px;
    flex-wrap: wrap;
  }
  .btn-feature-link {
    font-size: 13px;
    font-weight: 700;
    padding: 10px 18px;
    border-radius: var(--radius-md);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: var(--transition);
    text-decoration: none;
  }
  .btn-feature-primary {
    background: var(--accent);
    color: white;
  }
  .btn-feature-primary:hover {
    filter: brightness(0.9);
  }
  .btn-feature-secondary {
    background: var(--bg);
    color: var(--text-2);
    border: 1px solid var(--border);
  }
  .btn-feature-secondary:hover {
    background: var(--border);
    color: var(--text-1);
  }
  @media (max-width: 768px) {
    .explore-features-grid {
      grid-template-columns: 1fr;
      gap: 20px;
    }
    .explore-feature-card {
      flex-direction: column;
      gap: 16px;
      padding: 24px;
    }
  }

  /* ─── Career Assessments Section (3 Options Side-by-Side) ─── */
  .explore-assessments-section {
    padding: 70px 0 40px;
    background: #f8fafc;
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
  }

  .assessments-header {
    text-align: center;
    margin-bottom: 45px;
  }

  .assessments-grid-3 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
    gap: 28px;
    align-items: stretch;
  }

  .assessment-choice-card {
    background: #ffffff;
    border: 1.5px solid var(--border);
    border-radius: var(--radius-xl);
    padding: 36px 30px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s, border-color 0.3s;
    position: relative;
    overflow: hidden;
  }

  .assessment-choice-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 32px rgba(15, 23, 42, 0.08);
  }

  .assessment-choice-card.highlight {
    border-color: #3b82f6;
    box-shadow: 0 8px 25px rgba(37, 99, 235, 0.08);
  }

  .assessment-choice-card.pro-card {
    border-color: #fbbf24;
    background: linear-gradient(180deg, #ffffff 0%, #fffdfa 100%);
  }

  .assessment-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 18px;
    align-self: flex-start;
  }

  .badge-blue { background: #eff6ff; color: #1d4ed8; }
  .badge-emerald { background: #ecfdf5; color: #047857; }
  .badge-gold { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #92400e; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.2); }

  .assessment-icon-circle {
    width: 58px;
    height: 58px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-bottom: 20px;
  }

  .icon-circle-blue { background: #eff6ff; color: #2563eb; }
  .icon-circle-emerald { background: #ecfdf5; color: #059669; }
  .icon-circle-gold { background: #fef3c7; color: #d97706; }

  .assessment-choice-title {
    font-family: 'Outfit', 'Sora', sans-serif;
    font-size: 22px;
    font-weight: 800;
    color: var(--text-1);
    margin-bottom: 4px;
    line-height: 1.25;
  }

  .assessment-choice-sub {
    font-size: 13px;
    font-weight: 600;
    color: #2563eb;
    margin-bottom: 12px;
  }

  .assessment-choice-desc {
    font-size: 14px;
    color: var(--text-2);
    line-height: 1.6;
    margin-bottom: 22px;
  }

  .assessment-feature-list {
    list-style: none;
    padding: 0;
    margin: 0 0 28px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    border-top: 1px solid #f1f5f9;
    padding-top: 18px;
  }

  .assessment-feature-list li {
    font-size: 13px;
    color: var(--text-1);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .btn-take-assessment {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 13px 20px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.25s;
    text-align: center;
  }

  .btn-sa {
    background: #2563eb;
    color: #ffffff;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
  }
  .btn-sa:hover { background: #1d4ed8; color: #ffffff; transform: translateY(-2px); }

  .btn-aptitude {
    background: #059669;
    color: #ffffff;
    box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25);
  }
  .btn-aptitude:hover { background: #047857; color: #ffffff; transform: translateY(-2px); }

  .btn-pro {
    background: linear-gradient(135deg, #d97706, #b45309);
    color: #ffffff;
    box-shadow: 0 4px 14px rgba(217, 119, 6, 0.3);
  }
  .btn-pro:hover { color: #ffffff; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(217, 119, 6, 0.4); }

  .btn-pro-unlocked {
    background: #f59e0b;
    color: #1e3a8a;
    font-weight: 800;
  }
  .btn-pro-unlocked:hover { background: #d97706; color: #ffffff; }

  /* ─── Explore Colleges Showcase Section ─── */
  .explore-colleges-section {
    padding: 80px 0;
    background: #f8fafc;
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
  }

  .colleges-tabs-nav {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding: 6px 4px 16px;
    margin-bottom: 30px;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
  }

  .colleges-tabs-nav::-webkit-scrollbar {
    height: 6px;
  }
  .colleges-tabs-nav::-webkit-scrollbar-thumb {
    background-color: #cbd5e1;
    border-radius: 99px;
  }

  .college-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ffffff;
    border: 1px solid var(--border);
    padding: 10px 18px;
    border-radius: 99px;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--text-2);
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.2s ease;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
  }

  .college-tab-btn:hover {
    background: #ffffff;
    color: var(--brand);
    border-color: var(--brand);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(26, 86, 219, 0.08);
  }

  .college-tab-btn.active {
    background: var(--brand);
    color: #ffffff;
    border-color: var(--brand);
    box-shadow: 0 4px 14px rgba(26, 86, 219, 0.25);
  }

  .college-tab-btn .tab-count-badge {
    background: #f1f5f9;
    color: var(--text-2);
    font-size: 11px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 99px;
  }

  .college-tab-btn.active .tab-count-badge {
    background: rgba(255, 255, 255, 0.25);
    color: #ffffff;
  }

  .college-tab-pane {
    display: none;
    animation: fadeInTab 0.25s ease;
  }

  .college-tab-pane.active {
    display: block;
  }

  @keyframes fadeInTab {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .college-pane-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
    background: #ffffff;
    padding: 18px 24px;
    border-radius: 16px;
    border: 1px solid var(--border);
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
  }

  .college-pane-header h3 {
    font-family: 'Sora', sans-serif;
    font-size: 20px;
    font-weight: 700;
    color: var(--text-1);
    margin: 0;
  }

  .college-pane-header p {
    font-size: 13.5px;
    color: var(--text-2);
    margin: 4px 0 0;
  }

  .btn-hub-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--brand);
    color: #ffffff;
    padding: 9px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s ease;
    box-shadow: 0 3px 10px rgba(26, 86, 219, 0.2);
  }

  .btn-hub-link:hover {
    background: #1e40af;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(26, 86, 219, 0.3);
  }

  .colleges-showcase-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    margin-bottom: 24px;
  }

  .showcase-college-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid var(--border);
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.25s ease;
    box-shadow: 0 3px 10px rgba(15, 23, 42, 0.03);
  }

  .showcase-college-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
    border-color: rgba(26, 86, 219, 0.3);
  }

  .showcase-card-badges {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    margin-bottom: 12px;
  }

  .sc-badge-rank {
    font-size: 10.5px;
    font-weight: 800;
    padding: 2px 8px;
    border-radius: 6px;
    background: #fef3c7;
    color: #92400e;
  }

  .sc-badge-nirf {
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
    background: #e0f2fe;
    color: #0369a1;
  }

  .sc-badge-type {
    font-size: 10.5px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
    background: #f1f5f9;
    color: var(--text-2);
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .showcase-college-name {
    font-family: 'Sora', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: var(--text-1);
    margin: 0 0 8px;
    line-height: 1.35;
  }

  .showcase-college-loc {
    font-size: 13px;
    color: var(--text-2);
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 14px;
    font-weight: 500;
  }

  .showcase-college-loc i {
    color: #ef4444;
  }

  .showcase-college-meta {
    background: #f8fafc;
    border-radius: 10px;
    padding: 10px 12px;
    margin-bottom: 16px;
    font-size: 12.5px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    color: var(--text-2);
  }

  .showcase-meta-row {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    line-height: 1.4;
  }

  .showcase-meta-row i {
    width: 14px;
    color: var(--brand);
    margin-top: 2px;
    flex-shrink: 0;
  }

  .showcase-card-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 100%;
    padding: 9px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    color: var(--brand);
    background: rgba(26, 86, 219, 0.08);
    transition: all 0.2s;
  }

  .showcase-card-btn:hover {
    background: var(--brand);
    color: #ffffff;
  }

  .showcase-bottom-cta {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
    border-radius: 16px;
    padding: 22px 28px;
    color: #ffffff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 18px;
  }

  .showcase-bottom-cta h4 {
    font-family: 'Sora', sans-serif;
    font-size: 18px;
    font-weight: 700;
    margin: 0 0 6px;
    color: #ffffff;
  }

  .showcase-bottom-cta p {
    font-size: 13.5px;
    color: rgba(255, 255, 255, 0.82);
    margin: 0;
  }

  .showcase-cta-buttons {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }
</style>
@endsection

@section('content')

<!-- Explore Hero -->
<section class="explore-hero">
  <!-- Inline SVG doodles for background decor -->
  <svg class="explore-doodle ed-1" width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M5 25 Q15 5 25 25 T45 25" stroke="#1a56db" stroke-width="2.5" fill="none"/>
  </svg>
  <svg class="explore-doodle ed-2" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
    <rect x="5" y="5" width="30" height="30" rx="8" stroke="#f97316" stroke-width="2" fill="#fff" fill-opacity="0.2"/>
  </svg>
  <svg class="explore-doodle ed-3" width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
    <circle cx="25" cy="25" r="20" stroke="#7c3aed" stroke-width="2" stroke-dasharray="6 4"/>
  </svg>

  <div class="container explore-hero-content">
    <h1>Explore Career Paths & Top Colleges in India</h1>
    <p>Discover 5000+ career choices, roadmap steps, salaries, and over 60,000+ premier colleges & universities across India</p>

    <!-- Autocomplete Search Container -->
    <div class="search-container">
      <div class="search-input-wrap">
        <i class="fa-solid fa-magnifying-glass search-icon"></i>
        <input type="text" id="searchInput" placeholder="Search careers, colleges, or categories (e.g. IIT, Medical, Software)..." autocomplete="off">
        <button onclick="performFieldSearch()" class="btn-search">Search</button>
      </div>

      <!-- Autocomplete Dropdown -->
      <div id="searchSuggestions" class="search-suggestions" style="display: none;">
        <div class="suggestions-header">Suggestions</div>
        <div id="suggestionsList"></div>
        <div id="noResults" class="no-results" style="display: none;">
          <i class="fa-solid fa-triangle-exclamation"></i>
          <span>No matching career, college, or field found.</span>
        </div>
      </div>
    </div>

    <!-- Quick Navigation Pills -->
    <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-top: 22px;">
      <a href="#explore-colleges" style="display: inline-flex; align-items: center; gap: 6px; background: #ffffff; color: #1e3a8a; padding: 8px 18px; border-radius: 99px; font-size: 13.5px; font-weight: 700; text-decoration: none; box-shadow: 0 4px 12px rgba(0,0,0,0.12); transition: all 0.2s;">
        <i class="fa-solid fa-building-columns" style="color: #2563eb;"></i> View Top Colleges (3,000+)
      </a>
      <a href="{{ route('indian-colleges.index') }}" style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); color: #ffffff; border: 1px solid rgba(255,255,255,0.3); padding: 8px 18px; border-radius: 99px; font-size: 13.5px; font-weight: 700; text-decoration: none; transition: all 0.2s;">
        <i class="fa-solid fa-graduation-cap"></i> 60,000+ Colleges Database
      </a>
      <a href="#career-assessments" style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); color: #ffffff; border: 1px solid rgba(255,255,255,0.3); padding: 8px 18px; border-radius: 99px; font-size: 13.5px; font-weight: 700; text-decoration: none; transition: all 0.2s;">
        <i class="fa-solid fa-clipboard-check"></i> Career Tests
      </a>
      <a href="#careersGrid" style="display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); color: #ffffff; border: 1px solid rgba(255,255,255,0.3); padding: 8px 18px; border-radius: 99px; font-size: 13.5px; font-weight: 700; text-decoration: none; transition: all 0.2s;">
        <i class="fa-solid fa-briefcase"></i> 5,000+ Career Paths
      </a>
    </div>
  </div>
</section>

<!-- Main Features Section (Career Paths & Colleges) -->
<section class="explore-features-section">
  <div class="container">
    <div class="explore-features-grid">
      <!-- Feature 1: Career Paths -->
      <div class="explore-feature-card">
        <div class="feature-card-icon" style="background: rgba(249, 115, 22, 0.1); color: var(--accent);">
          <i class="fa-solid fa-compass-drafting"></i>
        </div>
        <div class="feature-card-details">
          <h3>Career Roadmaps</h3>
          <p>Explore step-by-step educational milestones, essential skills, and industry growth outlooks for various professions.</p>
          <div class="feature-card-links">
            <a href="#careersGrid" class="btn-feature-link btn-feature-primary">
              Browse Careers <i class="fa-solid fa-arrow-down"></i>
            </a>
            <a href="#career-assessments" class="btn-feature-link btn-feature-secondary">
              Take Career Test <i class="fa-solid fa-arrow-down"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Feature 2: All India Colleges -->
      <div class="explore-feature-card" style="border: 2px solid rgba(26, 86, 219, 0.35); box-shadow: 0 10px 25px rgba(26, 86, 219, 0.08);">
        <div class="feature-card-icon" style="background: rgba(26, 86, 219, 0.12); color: var(--brand);">
          <i class="fa-solid fa-building-columns"></i>
        </div>
        <div class="feature-card-details">
          <div style="display:inline-block; font-size:11px; font-weight:800; text-transform:uppercase; background:#e0e7ff; color:#3730a3; padding:2px 8px; border-radius:99px; margin-bottom:6px;">Featured Hub</div>
          <h3>Colleges & Universities</h3>
          <p>Explore top government & private colleges across 10 streams and all Indian states with cutoffs, NIRF ranks, and fees.</p>
          <div class="feature-card-links">
            <a href="#explore-colleges" class="btn-feature-link btn-feature-primary" style="background: var(--brand);">
              View Top Colleges <i class="fa-solid fa-arrow-down"></i>
            </a>
            <a href="{{ route('indian-colleges.index') }}" class="btn-feature-link btn-feature-secondary">
              All 60k+ Colleges <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Feature 3: Business Corner -->
      <div class="explore-feature-card">
        <div class="feature-card-icon" style="background: rgba(245, 158, 11, 0.12); color: #d97706;">
          <i class="fa-solid fa-store"></i>
        </div>
        <div class="feature-card-details">
          <h3>Business Corner</h3>
          <p>Explore curated business opportunities across Retail, Wholesale, IT, Software, Electronics & more with initial investments, hard skills, and soft skills.</p>
          <div class="feature-card-links">
            <a href="{{ route('explore.business-corner') }}" class="btn-feature-link btn-feature-primary" style="background: #0f172a;">
              Explore Businesses <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="{{ route('explore.business-corner') }}#launchGuide" class="btn-feature-link btn-feature-secondary">
              Startup Guide <i class="fa-solid fa-lightbulb"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Explore Top Colleges Showcase Section -->
<section class="explore-colleges-section" id="explore-colleges">
  <div class="container">
    <div style="text-align: center; max-width: 760px; margin: 0 auto 36px;">
      <div class="section-label" style="background: #e0e7ff; color: #3730a3; display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 99px; font-size: 13px; font-weight: 700; margin-bottom: 12px;">
        <i class="fa-solid fa-building-columns"></i> Premier Institutes
      </div>
      <h2 class="section-title" style="font-family: 'Sora', sans-serif; font-size: clamp(26px, 4vw, 36px); font-weight: 800; color: var(--text-1); margin-bottom: 12px;">
        Explore Top Colleges & Universities in India
      </h2>
      <p class="section-subtitle" style="font-size: 16px; color: var(--text-2); line-height: 1.6;">
        Discover verified top-ranked government and private institutions across 10 major academic streams and states including Delhi, Karnataka, Maharashtra, Uttar Pradesh, Tamil Nadu, and more.
      </p>
    </div>

    @php
      $showcaseCategories = [
        'technology-engineering' => [
          'title' => 'Engineering & Technology',
          'short' => 'Engineering',
          'icon' => 'fa-laptop-code',
          'route' => 'explore.engineering-colleges',
          'desc' => 'IITs, NITs, BITS, and premier engineering institutes for B.Tech/B.E programs.'
        ],
        'medical' => [
          'title' => 'Medical & MBBS',
          'short' => 'Medical',
          'icon' => 'fa-user-doctor',
          'route' => 'explore.medical-colleges',
          'desc' => 'AIIMS, Government Medical Colleges, and top medical colleges with clinical exposure.'
        ],
        'business' => [
          'title' => 'Management & MBA',
          'short' => 'Management',
          'icon' => 'fa-chart-line',
          'route' => 'explore.management-colleges',
          'desc' => 'IIMs, XLRI, and top B-schools offering MBA, PGDM, and executive management.'
        ],
        'pharmacy' => [
          'title' => 'Pharmacy & Research',
          'short' => 'Pharmacy',
          'icon' => 'fa-prescription-bottle-medical',
          'route' => 'explore.pharmacy-colleges',
          'desc' => 'NIPER and premier institutes offering B.Pharm, M.Pharm, and Pharm.D degrees.'
        ],
        'science' => [
          'title' => 'Science & Pure Sciences',
          'short' => 'Science',
          'icon' => 'fa-flask-vial',
          'route' => 'explore.science-colleges',
          'desc' => 'IISc, IISERs, and premier universities offering B.Sc, M.Sc, and research careers.'
        ],
        'hotel-management' => [
          'title' => 'Hotel & Hospitality Management',
          'short' => 'Hotel Mgmt',
          'icon' => 'fa-hotel',
          'route' => 'explore.hotel-management-colleges',
          'desc' => 'Central IHMs, State IHMs, and top hospitality academies for BHM & Culinary Arts.'
        ],
        'arts-humanities' => [
          'title' => 'Arts, Design & Humanities',
          'short' => 'Arts & Humanities',
          'icon' => 'fa-palette',
          'route' => 'explore.arts-humanities-colleges',
          'desc' => 'Top central universities, DU colleges, and institutes for BA, Psychology & Literature.'
        ],
        'commerce' => [
          'title' => 'Commerce, Banking & Finance',
          'short' => 'Commerce',
          'icon' => 'fa-scale-balanced',
          'route' => 'explore.commerce-colleges',
          'desc' => 'Premier commerce institutions including SRCC, Loyola, and top B.Com/BBA hubs.'
        ],
        'agriculture' => [
          'title' => 'Agriculture & Allied Sciences',
          'short' => 'Agriculture',
          'icon' => 'fa-seedling',
          'route' => 'explore.agriculture-colleges',
          'desc' => 'ICAR-accredited state agricultural universities offering B.Sc Agriculture & Forestry.'
        ],
        'ayush-allied' => [
          'title' => 'AYUSH & Allied Health',
          'short' => 'AYUSH & Allied',
          'icon' => 'fa-heart-pulse',
          'route' => 'explore.non-mbbs-colleges',
          'desc' => 'Premier colleges for BAMS, BHMS, Physiotherapy, Nursing, and Allied Healthcare.'
        ],
      ];
    @endphp

    <!-- Category Tabs Navigation -->
    <div class="colleges-tabs-nav" role="tablist">
      @foreach($showcaseCategories as $catSlug => $catInfo)
        @php
          $catColleges = $featuredColleges[$catSlug] ?? collect();
          $isActive = $loop->first;
        @endphp
        <button type="button" 
                class="college-tab-btn {{ $isActive ? 'active' : '' }}" 
                data-tab="{{ $catSlug }}" 
                onclick="switchExploreCollegeTab('{{ $catSlug }}')"
                role="tab"
                aria-selected="{{ $isActive ? 'true' : 'false' }}">
          <i class="fa-solid {{ $catInfo['icon'] }}"></i>
          <span>{{ $catInfo['short'] }}</span>
          <span class="tab-count-badge">{{ count($catColleges) }}</span>
        </button>
      @endforeach
    </div>

    <!-- Category Tab Content Panes -->
    @foreach($showcaseCategories as $catSlug => $catInfo)
      @php
        $catColleges = $featuredColleges[$catSlug] ?? collect();
        $displayList = $catColleges->take(8);
        $isActive = $loop->first;
      @endphp
      <div class="college-tab-pane {{ $isActive ? 'active' : '' }}" id="college-tab-{{ $catSlug }}" role="tabpanel">
        <div class="college-pane-header">
          <div>
            <h3>Top {{ $catInfo['title'] }} Colleges</h3>
            <p>{{ $catInfo['desc'] }} ({{ count($catColleges) }}+ institutions across all 10 states)</p>
          </div>
          <a href="{{ route($catInfo['route']) }}" class="btn-hub-link">
            Explore All {{ $catInfo['short'] }} Colleges <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>

        <div class="colleges-showcase-grid">
          @forelse($displayList as $c)
            <div class="showcase-college-card">
              <div>
                <div class="showcase-card-badges">
                  @if($c->rank)
                    <span class="sc-badge-rank" title="CareerGyan Rank"><i class="fa-solid fa-trophy"></i> Rank #{{ $c->rank }}</span>
                  @endif
                  @if($c->government_rank)
                    <span class="sc-badge-nirf" title="NIRF Rank"><i class="fa-solid fa-award"></i> NIRF #{{ $c->government_rank }}</span>
                  @endif
                  @if($c->naac_grade)
                    <span class="sc-badge-rank" style="background:#dcfce7; color:#14532d;" title="NAAC Grade">NAAC {{ $c->naac_grade }}</span>
                  @endif
                  <span class="sc-badge-type">{{ $c->type ?: 'Institution' }}</span>
                </div>
                <h4 class="showcase-college-name">{{ $c->name }}</h4>
                <div class="showcase-college-loc">
                  <i class="fa-solid fa-location-dot"></i> {{ $c->location }}{{ $c->state ? ', ' . $c->state : '' }}
                </div>
                <div class="showcase-college-meta">
                  @if($c->popular_branches)
                    <div class="showcase-meta-row">
                      <i class="fa-solid fa-graduation-cap"></i>
                      <div><strong>Courses:</strong> {{ \Illuminate\Support\Str::limit($c->popular_branches, 52) }}</div>
                    </div>
                  @endif
                  @if($c->cutoff)
                    <div class="showcase-meta-row">
                      <i class="fa-solid fa-clipboard-check"></i>
                      <div><strong>Cutoff:</strong> {{ \Illuminate\Support\Str::limit($c->cutoff, 42) }}</div>
                    </div>
                  @endif
                  @if($c->average_package || $c->fees_range)
                    <div class="showcase-meta-row">
                      <i class="fa-solid fa-indian-rupee-sign"></i>
                      <div>
                        @if($c->average_package)
                          <strong>Avg Pkg:</strong> {{ $c->average_package }}
                        @elseif($c->fees_range)
                          <strong>Fees:</strong> {{ $c->fees_range }}
                        @endif
                      </div>
                    </div>
                  @endif
                </div>
              </div>
              <a href="{{ route($catInfo['route']) }}" class="showcase-card-btn">
                View in {{ $catInfo['short'] }} Hub <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: #ffffff; border-radius: 16px; border: 1px solid var(--border);">
              <p style="color: var(--text-2); font-size: 15px;">Colleges are being updated for this category.</p>
            </div>
          @endforelse
        </div>

        <!-- Bottom CTA Bar -->
        <div class="showcase-bottom-cta">
          <div>
            <h4>Looking for more {{ $catInfo['title'] }} Colleges?</h4>
            <p>Access our complete database of {{ count($catColleges) }}+ top colleges with detailed state-by-state filters, cutoffs, and admissions.</p>
          </div>
          <div class="showcase-cta-buttons">
            <a href="{{ route($catInfo['route']) }}" class="btn-hub-link" style="background: #ffffff; color: #0f172a;">
              <i class="fa-solid fa-arrow-up-right-from-square"></i> Open {{ $catInfo['short'] }} Hub
            </a>
            <a href="{{ route('indian-colleges.index') }}" class="btn-hub-link" style="background: rgba(255, 255, 255, 0.15); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.3);">
              <i class="fa-solid fa-database"></i> Search 60,000+ Colleges
            </a>
          </div>
        </div>
      </div>
    @endforeach

  </div>
</section>

<!-- Career Assessments Section: Student Analysis, Aptitude Test, Advanced Test (Membership Only) -->
<section id="career-assessments" class="explore-assessments-section">
  <div class="container">
    <div class="assessments-header">
      <div class="section-label" style="display:inline-flex; align-items:center; gap:8px; background:rgba(37,99,235,0.08); color:var(--brand); padding:6px 16px; border-radius:999px; font-weight:700; font-size:12.5px; text-transform:uppercase; margin-bottom:12px;">
        <i class="fa-solid fa-clipboard-check"></i> Career Tests & Evaluation
      </div>
      <h2 class="section-title" style="font-family:'Outfit','Sora',sans-serif; font-size:32px; font-weight:800; color:var(--text-1); margin-bottom:8px;">
        Choose Your Career Assessment
      </h2>
      <p style="color:var(--text-2); font-size:16px; max-width:680px; margin:0 auto;">
        Discover your ideal path with our three assessment tiers &mdash; comprehensive student profiling, scientific cognitive aptitude test, or exclusive pro evaluations.
      </p>
    </div>

    @php
      $currentUser = auth()->user();
      $isProMember = $currentUser && $currentUser->hasActiveMembership();
    @endphp

    <div class="assessments-grid-3">
      <!-- 1. Student Analysis -->
      <div class="assessment-choice-card highlight">
        <div>
          <div class="assessment-badge-pill badge-blue">
            <i class="fa-solid fa-star"></i> Comprehensive Profiling
          </div>

          <div class="assessment-icon-circle icon-circle-blue">
            <i class="fa-solid fa-clipboard-user"></i>
          </div>

          <h3 class="assessment-choice-title">Student Analysis</h3>
          <div class="assessment-choice-sub">Career & Course Selection Assessment</div>

          <p class="assessment-choice-desc">
            An in-depth 47-question questionnaire analyzing your 3-year academic history, favorite subjects, personality, work habits, and practical goals for targeted career and course suggestions.
          </p>

          <ul class="assessment-feature-list">
            <li><i class="fa-solid fa-circle-check" style="color: #2563eb;"></i> 47-point detailed student questionnaire</li>
            <li><i class="fa-solid fa-circle-check" style="color: #2563eb;"></i> Subject strengths & difficulty mapping</li>
            <li><i class="fa-solid fa-circle-check" style="color: #2563eb;"></i> Personality archetype & work style fit</li>
            <li><i class="fa-solid fa-circle-check" style="color: #2563eb;"></i> Free instant printable analysis report</li>
          </ul>
        </div>

        <a href="{{ route('student-analysis.create') }}" class="btn-take-assessment btn-sa">
          Start Student Analysis <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <!-- 2. Aptitude Test -->
      <div class="assessment-choice-card">
        <div>
          <div class="assessment-badge-pill badge-emerald">
            <i class="fa-solid fa-brain"></i> Scientific Cognitive Test
          </div>

          <div class="assessment-icon-circle icon-circle-emerald">
            <i class="fa-solid fa-brain"></i>
          </div>

          <h3 class="assessment-choice-title">Aptitude Test</h3>
          <div class="assessment-choice-sub">Current Aptitude Evaluation</div>

          <p class="assessment-choice-desc">
            Scientifically measures your cognitive abilities across 5 key dimensions: numerical, logical-analytical, verbal, spatial, and mechanical reasoning to benchmark your technical strengths.
          </p>

          <ul class="assessment-feature-list">
            <li><i class="fa-solid fa-circle-check" style="color: #059669;"></i> 5-Dimension Aptitude Scorecard</li>
            <li><i class="fa-solid fa-circle-check" style="color: #059669;"></i> Timed aptitude challenge format</li>
            <li><i class="fa-solid fa-circle-check" style="color: #059669;"></i> Stream & engineering/medical compatibility</li>
            <li><i class="fa-solid fa-circle-check" style="color: #059669;"></i> Verified aptitude certificate download</li>
          </ul>
        </div>

        <a href="{{ route('test.start') }}" class="btn-take-assessment btn-aptitude">
          Take Aptitude Test <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <!-- 3. Advanced Test (Pro Members Only) -->
      <div class="assessment-choice-card pro-card">
        <div>
          <div class="assessment-badge-pill badge-gold">
            <i class="fa-solid fa-crown" style="color: #d97706;"></i> Pro Member Only
          </div>

          <div class="assessment-icon-circle icon-circle-gold">
            <i class="fa-solid fa-bolt"></i>
          </div>

          <h3 class="assessment-choice-title">Advanced Test</h3>
          <div class="assessment-choice-sub" style="color: #b45309;">Deep-Dive Psychometric & Executive Profiling</div>

          <p class="assessment-choice-desc">
            High-tier assessment modules reserved exclusively for CareerGyan Pro Members. Deep-dive psychometric diagnostics, executive aptitude, and personal counselor review.
          </p>

          <ul class="assessment-feature-list">
            <li><i class="fa-solid fa-crown" style="color: #f59e0b;"></i> Exclusive for Pro Plan Members</li>
            <li><i class="fa-solid fa-lock" style="color: #b45309;"></i> Advanced psychometric modules</li>
            <li><i class="fa-solid fa-user-tie" style="color: #b45309;"></i> Executive leadership & readiness scores</li>
            <li><i class="fa-solid fa-circle-check" style="color: #b45309;"></i> Personal counseling session match</li>
          </ul>
        </div>

        @if($isProMember)
          <a href="{{ route('advanced-test.index') }}" class="btn-take-assessment btn-pro btn-pro-unlocked">
            <i class="fa-solid fa-crown"></i> Open Advanced Test <i class="fa-solid fa-arrow-right"></i>
          </a>
        @else
          <a href="{{ route('membership.index') }}" class="btn-take-assessment btn-pro">
            <i class="fa-solid fa-crown"></i> Unlock with Pro Membership
          </a>
        @endif
      </div>
    </div>
  </div>
</section>

<!-- ========================================================================= -->
<!-- Specialized Aptitude Streams: Spiritual, Artistic, Sports, Business Aptitude -->
<!-- ========================================================================= -->
<section id="specialized-aptitude-streams" class="explore-specialized-section" style="padding: 72px 0 84px; background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 50%, #f8fafc 100%); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
  <div class="container">
    <div style="text-align: center; margin-bottom: 48px;">
      <div style="display:inline-flex; align-items:center; gap:8px; background:rgba(139,92,246,0.1); color:#7c3aed; padding:6px 18px; border-radius:999px; font-weight:700; font-size:12.5px; text-transform:uppercase; margin-bottom:12px;">
        <i class="fa-solid fa-shapes"></i> Specialized Aptitude Streams & Academic Paths
      </div>
      <h2 style="font-family:'Outfit','Sora',sans-serif; font-size:32px; font-weight:800; color:var(--text-1); margin-bottom:10px;">
        Explore Specialized Aptitude & Accredited Courses
      </h2>
      <p style="color:var(--text-2); font-size:16px; max-width:720px; margin:0 auto; line-height: 1.6;">
        Standard tests don't measure every calling. Evaluate your instinctive strengths with our <strong>20-question specialized tests</strong> and discover accredited bachelor's degrees, master's programs, and vocational diplomas in each field.
      </p>
    </div>

    <!-- 4 Specialized Cards Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 24px; margin-bottom: 40px;">

      <!-- 1. Spiritual Aptitude -->
      <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 28px 24px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 4px 20px rgba(0,0,0,0.04); position: relative; overflow: hidden; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);">
        <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: #8b5cf6;"></div>
        <div>
          <div style="width: 54px; height: 54px; border-radius: 14px; background: #f5f3ff; color: #8b5cf6; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 18px;">
            <i class="fa-solid fa-om"></i>
          </div>

          <div style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; background: #f5f3ff; color: #6d28d9; font-size: 11px; font-weight: 700; margin-bottom: 10px;">
            <i class="fa-solid fa-clipboard-check"></i> 20-Q Test (40 Questions Bank) &bull; 6 Courses
          </div>

          <h3 style="font-family:'Outfit',sans-serif; font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">
            Spiritual Aptitude
          </h3>
          <div style="font-size: 13px; font-weight: 700; color: #7c3aed; margin-bottom: 12px;">
            Mindfulness, Ethics & Holistic Health
          </div>

          <p style="font-size: 13.5px; color: #475569; line-height: 1.55; margin-bottom: 18px;">
            Evaluates conscience-driven decision making, equanimity under stress, empathy, mindfulness counseling, and ethical leadership.
          </p>

          <div style="background: #f8fafc; border-radius: 12px; padding: 12px; border: 1px solid #f1f5f9; margin-bottom: 20px; font-size: 12.5px;">
            <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Featured Courses:</div>
            <div style="color: #1e293b; font-weight: 600; line-height: 1.5;">
              &bull; B.Sc in Yoga & Vedic Sciences<br>
              &bull; M.A. in Philosophy & Applied Ethics<br>
              &bull; Diploma in Mindfulness Counseling
            </div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px;">
          <a href="{{ route('specialized-aptitude.quiz', 'spiritual') }}" style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 11px 18px; border-radius: 10px; background: #8b5cf6; color: #fff; font-weight: 700; font-size: 13.5px; text-decoration: none; transition: all 0.2s;">
            <i class="fa-solid fa-pen-to-square"></i> Take 20-Q Assessment
          </a>
          <a href="{{ route('specialized-aptitude.show', 'spiritual') }}" style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 18px; border-radius: 10px; background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; font-weight: 600; font-size: 13px; text-decoration: none;">
            <i class="fa-solid fa-graduation-cap"></i> View Domain & Courses
          </a>
        </div>
      </div>

      <!-- 2. Artistic Aptitude -->
      <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 28px 24px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 4px 20px rgba(0,0,0,0.04); position: relative; overflow: hidden; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);">
        <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: #ec4899;"></div>
        <div>
          <div style="width: 54px; height: 54px; border-radius: 14px; background: #fdf2f8; color: #ec4899; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 18px;">
            <i class="fa-solid fa-palette"></i>
          </div>

          <div style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; background: #fdf2f8; color: #be185d; font-size: 11px; font-weight: 700; margin-bottom: 10px;">
            <i class="fa-solid fa-clipboard-check"></i> 20-Q Test (40 Questions Bank) &bull; 6 Courses
          </div>

          <h3 style="font-family:'Outfit',sans-serif; font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">
            Artistic Aptitude
          </h3>
          <div style="font-size: 13px; font-weight: 700; color: #db2777; margin-bottom: 12px;">
            Visual Aesthetics & Creative Expression
          </div>

          <p style="font-size: 13.5px; color: #475569; line-height: 1.55; margin-bottom: 18px;">
            Measures instinctive color theory, spatial balance, visual storytelling, design hierarchy, and multimedia creative problem solving.
          </p>

          <div style="background: #f8fafc; border-radius: 12px; padding: 12px; border: 1px solid #f1f5f9; margin-bottom: 20px; font-size: 12.5px;">
            <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Featured Courses:</div>
            <div style="color: #1e293b; font-weight: 600; line-height: 1.5;">
              &bull; B.Des in Visual Communication<br>
              &bull; Bachelor of Fine Arts (BFA)<br>
              &bull; Diploma in 3D Animation & VFX
            </div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px;">
          <a href="{{ route('specialized-aptitude.quiz', 'artistic') }}" style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 11px 18px; border-radius: 10px; background: #ec4899; color: #fff; font-weight: 700; font-size: 13.5px; text-decoration: none; transition: all 0.2s;">
            <i class="fa-solid fa-pen-to-square"></i> Take 20-Q Assessment
          </a>
          <a href="{{ route('specialized-aptitude.show', 'artistic') }}" style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 18px; border-radius: 10px; background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; font-weight: 600; font-size: 13px; text-decoration: none;">
            <i class="fa-solid fa-graduation-cap"></i> View Domain & Courses
          </a>
        </div>
      </div>

      <!-- 3. Sports Aptitude -->
      <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 28px 24px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 4px 20px rgba(0,0,0,0.04); position: relative; overflow: hidden; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);">
        <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: #10b981;"></div>
        <div>
          <div style="width: 54px; height: 54px; border-radius: 14px; background: #ecfdf5; color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 18px;">
            <i class="fa-solid fa-medal"></i>
          </div>

          <div style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; background: #ecfdf5; color: #047857; font-size: 11px; font-weight: 700; margin-bottom: 10px;">
            <i class="fa-solid fa-clipboard-check"></i> 20-Q Test (40 Questions Bank) &bull; 6 Courses
          </div>

          <h3 style="font-family:'Outfit',sans-serif; font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">
            Sports Aptitude
          </h3>
          <div style="font-size: 13px; font-weight: 700; color: #059669; margin-bottom: 12px;">
            Athletic Intelligence, Kinesiology & Tactics
          </div>

          <p style="font-size: 13.5px; color: #475569; line-height: 1.55; margin-bottom: 18px;">
            Evaluates kinetic chain biomechanics, tactical court anticipation, periodization, sports psychology, and coaching strategy.
          </p>

          <div style="background: #f8fafc; border-radius: 12px; padding: 12px; border: 1px solid #f1f5f9; margin-bottom: 20px; font-size: 12.5px;">
            <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Featured Courses:</div>
            <div style="color: #1e293b; font-weight: 600; line-height: 1.5;">
              &bull; B.Sc in Sports & Exercise Science<br>
              &bull; Bachelor of Physical Education (B.P.Ed)<br>
              &bull; BBA / MBA in Sports Management
            </div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px;">
          <a href="{{ route('specialized-aptitude.quiz', 'sports') }}" style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 11px 18px; border-radius: 10px; background: #10b981; color: #fff; font-weight: 700; font-size: 13.5px; text-decoration: none; transition: all 0.2s;">
            <i class="fa-solid fa-pen-to-square"></i> Take 20-Q Assessment
          </a>
          <a href="{{ route('specialized-aptitude.show', 'sports') }}" style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 18px; border-radius: 10px; background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; font-weight: 600; font-size: 13px; text-decoration: none;">
            <i class="fa-solid fa-graduation-cap"></i> View Domain & Courses
          </a>
        </div>
      </div>

      <!-- 4. Business Aptitude -->
      <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 28px 24px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 4px 20px rgba(0,0,0,0.04); position: relative; overflow: hidden; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);">
        <div style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: #f59e0b;"></div>
        <div>
          <div style="width: 54px; height: 54px; border-radius: 14px; background: #fffbeb; color: #f59e0b; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-bottom: 18px;">
            <i class="fa-solid fa-briefcase"></i>
          </div>

          <div style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 999px; background: #fffbeb; color: #b45309; font-size: 11px; font-weight: 700; margin-bottom: 10px;">
            <i class="fa-solid fa-clipboard-check"></i> 20-Q Test (40 Questions Bank) &bull; 6 Courses
          </div>

          <h3 style="font-family:'Outfit',sans-serif; font-size: 22px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">
            Business Aptitude
          </h3>
          <div style="font-size: 13px; font-weight: 700; color: #d97706; margin-bottom: 12px;">
            Venture Strategy & Commercial Acumen
          </div>

          <p style="font-size: 13.5px; color: #475569; line-height: 1.55; margin-bottom: 18px;">
            Tests entrepreneurial product-market instincts, unit economics, negotiation leverage, risk mitigation, and enterprise leadership.
          </p>

          <div style="background: #f8fafc; border-radius: 12px; padding: 12px; border: 1px solid #f1f5f9; margin-bottom: 20px; font-size: 12.5px;">
            <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px;">Featured Courses:</div>
            <div style="color: #1e293b; font-weight: 600; line-height: 1.5;">
              &bull; BBA in Entrepreneurship & Innovation<br>
              &bull; Integrated Master of Business Administration<br>
              &bull; Diploma in Digital Business & E-Commerce
            </div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px;">
          <a href="{{ route('specialized-aptitude.quiz', 'business') }}" style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 11px 18px; border-radius: 10px; background: #f59e0b; color: #fff; font-weight: 700; font-size: 13.5px; text-decoration: none; transition: all 0.2s;">
            <i class="fa-solid fa-pen-to-square"></i> Take 20-Q Assessment
          </a>
          <a href="{{ route('specialized-aptitude.show', 'business') }}" style="display: flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 18px; border-radius: 10px; background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; font-weight: 600; font-size: 13px; text-decoration: none;">
            <i class="fa-solid fa-graduation-cap"></i> View Domain & Courses
          </a>
        </div>
      </div>

    </div>

    <!-- Bottom Hub Bar -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px 32px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
      <div style="display: flex; align-items: center; gap: 14px;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 20px;">
          <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <div>
          <div style="font-weight: 800; font-size: 16px; color: #0f172a;">Browse All 24 Verified Degree & Diploma Programs</div>
          <div style="font-size: 13px; color: #64748b;">Compare durations, eligibility, annual fees, and top university cutoffs across India.</div>
        </div>
      </div>
      <div style="display: flex; gap: 10px;">
        <a href="{{ route('specialized-aptitude.courses') }}" style="padding: 10px 20px; border-radius: 10px; background: #0f172a; color: #ffffff; font-weight: 700; font-size: 13.5px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
          <span>Explore All 24 Courses</span> <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Browse by Category Section -->
<section class="section-container">
  <div class="container">
    <div style="text-align: center;">
      <div class="section-label">
        <i class="fa-solid fa-route"></i> Fields
      </div>
      <h2 class="section-title">Browse by Category</h2>
      <p class="section-subtitle">Select a specific sector to explore related paths and college locators</p>
    </div>

    <div class="fields-grid">
      @foreach($fields as $field)
        <!-- Category Card -->
        @php
          $slug = $field->slug;
          $coverMap = [
              'technology-engineering' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&q=80&w=1000',
              'modern-tech' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&q=80&w=1000',
              'gaming-careers' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&q=80&w=1000',
              'medical' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&q=80&w=1000',
              'pharmacy' => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&q=80&w=1000',
              'ayush-allied' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&q=80&w=1000',
              'arts-humanities' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&q=80&w=1000',
              'creative-careers' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&q=80&w=1000',
              'social-media' => 'https://images.unsplash.com/photo-1611162617474-5b21e879e113?auto=format&fit=crop&q=80&w=1000',
              'business' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&q=80&w=1000',
              'commerce' => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?auto=format&fit=crop&q=80&w=1000',
              'agriculture' => 'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?auto=format&fit=crop&q=80&w=1000',
              'science' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&q=80&w=1000',
              'hotel-management' => 'https://images.unsplash.com/photo-1566073171526-8731302eb8ed?auto=format&fit=crop&q=80&w=1000',
              'sports' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&q=80&w=1000',
              'skill-development' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&q=80&w=1000',
              'freelancing' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&q=80&w=1000',
              'government-defence' => 'https://images.unsplash.com/photo-1508182314998-3bd49473002f?auto=format&fit=crop&q=80&w=1000',
              'teaching-law' => 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&q=80&w=1000',
              'small-scale' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&q=80&w=1000',
              'competitive-exams' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&q=80&w=1000',
              'non-traditional' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=1000',
              'traditional' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&q=80&w=1000',
          ];
          $coverImage = $field->cover_image ?: ($coverMap[$slug] ?? 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&q=80&w=1000');
        @endphp
        <div class="field-card" onclick="navigateToField('{{ $field->slug }}')">
          <div class="field-card-cover" style="background-image: url('{{ $coverImage }}');">
            <div class="field-icon-wrap" style="background: {{ $field->bg_color }}; color: {{ $field->color }};">
              <i class="fa-solid {{ $field->icon }}"></i>
            </div>
          </div>

          <div class="field-card-content">
            <div>
              <h3>{{ $field->name }}</h3>
              <span class="field-career-count">{{ $field->careers_count }} Careers</span>
            </div>

          <div class="field-card-actions">
            <!-- Full career path page -->
            @php
              $slugMap = [
                  'modern-tech' => 'modern-tech-ai',
                  'creative-careers' => 'creative-careers',
                  'social-media' => 'social-media-content',
                  'gaming-careers' => 'gaming-esports',
                  'freelancing' => 'freelancing-remote',
                  'competitive-exams' => 'competitive-exams',
                  'hotel-management' => 'hotel-management',
                  'pharmacy' => 'pharmaceutical-sciences',
                  'ayush-allied' => 'ayush-allied-health',
                  'non-traditional' => 'non-traditional-careers'
              ];
              $pathSlug = $slugMap[$field->slug] ?? $field->slug;
            @endphp
            <a href="{{ $field->slug === 'gaming-careers' ? route('career-path.gaming-esports') : route('career.path', $pathSlug) }}" onclick="event.stopPropagation()" class="btn-field-action btn-field-path">
              <i class="fa-solid fa-route"></i> View Career Path
            </a>

            <!-- College locator / sub-guide -->
            @php
              $collegeRoutes = [
                  'technology-engineering' => 'explore.engineering-colleges',
                  'arts-humanities' => 'explore.arts-humanities-colleges',
                  'science' => 'explore.science-colleges',
                  'commerce' => 'explore.commerce-colleges',
                  'agriculture' => 'explore.agriculture-colleges',
                  'medical' => 'explore.medical-colleges',
                  'hotel-management' => 'explore.hotel-management-colleges',
                  'business' => 'explore.management-colleges',
                  'pharmacy' => 'explore.pharmacy-colleges',
                  'ayush-allied' => 'explore.non-mbbs-colleges'
              ];

              $customLabels = [
                  'government-defence' => 'Defense Paths',
                  'teaching-law' => 'Teaching & Law Paths',
                  'modern-tech' => 'AI & Tech Guide',
                  'creative-careers' => 'Creative Careers Guide',
                  'social-media' => 'Content Creation Guide',
                  'gaming-careers' => 'Esports Career Guide',
                  'freelancing' => 'Freelance Guide',
                  'competitive-exams' => 'Exams Roadmap',
                  'non-traditional' => 'Modern Career Guide',
                  'small-scale' => 'Business Corner',
                  'sports' => 'Sports Careers',
                  'skill-development' => 'Skills Hub'
              ];

              $customRoutes = [
                  'government-defence' => 'explore.government-defence',
                  'teaching-law' => 'explore.teaching-law',
                  'modern-tech' => 'explore.modern-tech',
                  'creative-careers' => 'explore.creative-careers',
                  'social-media' => 'explore.social-media',
                  'gaming-careers' => 'explore.gaming-careers',
                  'freelancing' => 'explore.freelancing',
                  'competitive-exams' => 'explore.competitive-exams',
                  'non-traditional' => 'explore.non-traditional-careers',
                  'small-scale' => 'explore.business-corner',
                  'sports' => 'explore.sports-careers',
                  'skill-development' => 'explore.skill-development'
              ];
            @endphp

            @if(isset($collegeRoutes[$field->slug]))
              <a href="{{ route($collegeRoutes[$field->slug]) }}" onclick="event.stopPropagation()" class="btn-field-action btn-field-guide">
                <i class="fa-solid fa-building-columns"></i> View Top Colleges
              </a>
            @elseif(isset($customRoutes[$field->slug]))
              <a href="{{ route($customRoutes[$field->slug]) }}" onclick="event.stopPropagation()" class="btn-field-action btn-field-guide">
                <i class="fa-solid fa-book"></i> {{ $customLabels[$field->slug] }}
              </a>
            @endif
          </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- All Career Paths Section (With Filter Controls) -->
<section class="all-careers-section">
  <div class="container">
    <div style="text-align: center;">
      <div class="section-label" style="background: #eef2f6; color: var(--text-2);">
        <i class="fa-solid fa-list-ul"></i> Database
      </div>
      <h2 class="section-title">All Career Paths</h2>
      <p class="section-subtitle">Use the options below to filter our database in real-time</p>
    </div>

    <!-- Filter Bar -->
    <div class="explore-filter-bar">
      <!-- Filter 1: Field category -->
      <div class="filter-group">
        <label for="fieldFilter">Filter by Field</label>
        <select id="fieldFilter" class="filter-control">
          <option value="all">All Fields</option>
          @foreach($fields as $field)
            <option value="{{ $field->slug }}">{{ $field->name }}</option>
          @endforeach
        </select>
      </div>

      <!-- Filter 2: Demand Level -->
      <div class="filter-group">
        <label for="demandFilter">Filter by Demand Level</label>
        <select id="demandFilter" class="filter-control">
          <option value="all">All Demand Levels</option>
          <option value="high">High Demand</option>
          <option value="medium">Medium Demand</option>
          <option value="moderate">Moderate Demand</option>
          <option value="low">Low Demand</option>
        </select>
      </div>
    </div>

    <!-- Career Cards list -->
    <div class="careers-list-grid" id="careersGrid">
      @foreach($careers as $career)
        @php
          $careerFieldSlug = $career->field->slug ?? 'others';
          $demandLevel = strtolower($career->demand_level ?: 'low');
        @endphp
        <div class="career-item-card" data-field="{{ $careerFieldSlug }}" data-demand="{{ $demandLevel }}">
          <div class="career-item-header">
            <div class="career-icon-circle" style="background: {{ $career->field->bg_color ?? '#e2e8f0' }}; color: {{ $career->field->color ?? '#475569' }};">
              <i class="fa-solid {{ $career->icon ?: 'fa-briefcase' }}"></i>
            </div>
            <div>
              <h3>{{ $career->name }}</h3>
              <span class="career-field-badge">{{ $career->field->name ?? 'General' }}</span>
            </div>
          </div>

          <p class="career-item-desc">{{ Str::limit($career->description, 115) }}</p>

          <div class="career-item-meta">
            <!-- Qualification -->
            <div class="meta-item">
              <i class="fa-solid fa-graduation-cap"></i>
              <span>Req: <strong>{{ $career->qualification ?: 'N/A' }}</strong></span>
            </div>
            <!-- Salary -->
            <div class="meta-item">
              <i class="fa-solid fa-wallet"></i>
              <span>Salary: <strong>{{ $career->salary_range ?: 'N/A' }}</strong></span>
            </div>
            <!-- Demand -->
            <div class="meta-item">
              <i class="fa-solid fa-chart-line"></i>
              <span>Demand: 
                @if($demandLevel == 'high')
                  <span class="badge-demand badge-demand-high">High</span>
                @elseif($demandLevel == 'medium')
                  <span class="badge-demand badge-demand-medium">Medium</span>
                @elseif($demandLevel == 'moderate')
                  <span class="badge-demand badge-demand-moderate">Moderate</span>
                @else
                  <span class="badge-demand badge-demand-low">{{ $career->demand_level ?: 'Low' }}</span>
                @endif
              </span>
            </div>
          </div>

          <!-- View Roadmap -->
          <a href="{{ route('career.detail.page', $career->slug) }}" class="btn-view-roadmap">
            View Roadmap &rarr;
          </a>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- Timeline (How CareerGyan Works) -->
<section class="timeline-section">
  <div class="container">
    <div style="text-align: center;">
      <div class="section-label">
        <i class="fa-solid fa-bolt"></i> Flowchart
      </div>
      <h2 class="section-title" style="color:var(--text-1) !important;">How CareerGyan Works</h2>
      <p style="color:var(--text-2) !important; font-size:16px; margin-bottom: 50px;">Follow our simple roadmap structure to match interests, explore roles, and select colleges.</p>
    </div>

    <div class="timeline-cards-wrap">
      <div class="timeline-connecting-line"></div>
      
      <!-- Card 1 -->
      <a href="{{ route('quick-test.start') }}" class="timeline-card-lite">
        <div class="timeline-card-node">1</div>
        <h4>Take Free Test</h4>
        <p>Assess aptitudes, interests, and personalities scientifically.</p>
        <span class="timeline-card-cta">Take Quick Test <i class="fa-solid fa-arrow-right"></i></span>
      </a>

      <!-- Card 2 -->
      <a href="{{ route('student-analysis.create') }}" class="timeline-card-lite">
        <div class="timeline-card-node">2</div>
        <h4>Get Matches</h4>
        <p>Get personalized recommendations based on quiz scores.</p>
        <span class="timeline-card-cta">Get Recommendations <i class="fa-solid fa-arrow-right"></i></span>
      </a>

      <!-- Card 3 -->
      <a href="#careersGrid" class="timeline-card-lite">
        <div class="timeline-card-node">3</div>
        <h4>Explore Paths</h4>
        <p>Review salaries, roles, required skills, and growth rates.</p>
        <span class="timeline-card-cta">Explore Paths <i class="fa-solid fa-arrow-right"></i></span>
      </a>

      <!-- Card 4 -->
      <a href="{{ route('indian-colleges.index') }}" class="timeline-card-lite">
        <div class="timeline-card-node">4</div>
        <h4>Find Colleges</h4>
        <p>Search institutions by location, stream, and entry criteria.</p>
        <span class="timeline-card-cta">Find Colleges <i class="fa-solid fa-arrow-right"></i></span>
      </a>

      <!-- Card 5 -->
      <a href="{{ route('jobs.index') }}" class="timeline-card-lite">
        <div class="timeline-card-node">5</div>
        <h4>Build Career</h4>
        <p>Establish exact study milestones and enter the job market.</p>
        <span class="timeline-card-cta">Explore Jobs <i class="fa-solid fa-arrow-right"></i></span>
      </a>
    </div>
  </div>
</section>

@endsection

@section('scripts')
<script>
  document.getElementById('searchInput').addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
          e.preventDefault();
          performFieldSearch();
      }
  });

  // ── Autocomplete Search Script ──
  let searchTimeout;
  let currentFieldResults = [];
  let currentCareerResults = [];
  let currentCollegeResults = [];
  let currentBlogResults = [];

  document.getElementById('searchInput').addEventListener('input', function(e) {
      clearTimeout(searchTimeout);
      let q = e.target.value.trim();
      
      if (q.length < 2) {
          hideSuggestions();
          return;
      }
      
      searchTimeout = setTimeout(() => {
          fetchSuggestions(q);
      }, 250);
  });

  document.addEventListener('click', function(e) {
      if (!e.target.closest('.search-container')) {
          hideSuggestions();
      }
  });

  function fetchSuggestions(query) {
      fetch(`/global-search?q=${encodeURIComponent(query)}`)
          .then(r => r.json())
          .then(data => {
              currentFieldResults = data.config_careers || [];
              currentCareerResults = data.db_careers || [];
              currentCollegeResults = data.colleges || [];
              currentBlogResults = data.blogs || [];
              showSuggestions(data);
          })
          .catch(e => {
              console.error('Error fetching suggestions:', e);
              hideSuggestions();
          });
  }

  function showSuggestions(data) {
      const suggestionsDiv = document.getElementById('searchSuggestions');
      const suggestionsList = document.getElementById('suggestionsList');
      const noResults = document.getElementById('noResults');
      
      const fields = data.config_careers || [];
      const careers = data.db_careers || [];
      const colleges = data.colleges || [];
      const blogs = data.blogs || [];
      const businesses = data.businesses || [];
      
      const hasFields = fields.length > 0;
      const hasCareers = careers.length > 0;
      const hasColleges = colleges.length > 0;
      const hasBlogs = blogs.length > 0;
      const hasBusinesses = businesses.length > 0;
      
      if (!hasFields && !hasCareers && !hasColleges && !hasBlogs && !hasBusinesses) {
          suggestionsList.innerHTML = '';
          noResults.style.display = 'block';
      } else {
          noResults.style.display = 'none';
          let html = '';
          
          if (hasFields) {
              html += `<div class="suggestion-section-title">Fields & Streams</div>`;
              html += fields.map(field => `
                  <div class="suggestion-item" onclick="navigateToUrl('${field.url}')">
                      <div class="suggestion-icon-wrap" style="background: ${field.bg_color}; color: ${field.color};">
                          <i class="fa-solid ${field.icon}"></i>
                      </div>
                      <div class="suggestion-details">
                          <div class="suggestion-title">${field.name}</div>
                          <span class="suggestion-meta">Field Category</span>
                      </div>
                  </div>
              `).join('');
          }
          
          if (hasCareers) {
              html += `<div class="suggestion-section-title">Career Paths</div>`;
              html += careers.map(career => `
                  <div class="suggestion-item" onclick="navigateToUrl('${career.url}')">
                      <div class="suggestion-icon-wrap" style="background: ${career.bg_color || '#e2e8f0'}; color: ${career.color || '#475569'};">
                          <i class="fa-solid ${career.icon || 'fa-briefcase'}"></i>
                      </div>
                      <div class="suggestion-details">
                          <div class="suggestion-title">${career.name}</div>
                          <span class="suggestion-meta">${career.field || 'Career Path'}</span>
                      </div>
                  </div>
              `).join('');
          }

          if (hasColleges) {
              html += `<div class="suggestion-section-title">Colleges & Institutes</div>`;
              html += colleges.map(col => `
                  <div class="suggestion-item" onclick="navigateToUrl('${col.url}')">
                      <div class="suggestion-icon-wrap" style="background: var(--brand-light); color: var(--brand);">
                          <i class="fa-solid fa-building-columns"></i>
                      </div>
                      <div class="suggestion-details">
                          <div class="suggestion-title">${col.name}</div>
                          <span class="suggestion-meta">${col.location} | ${col.field}</span>
                      </div>
                  </div>
              `).join('');
          }

          if (hasBlogs) {
              html += `<div class="suggestion-section-title">Blog Articles</div>`;
              html += blogs.map(b => `
                  <div class="suggestion-item" onclick="navigateToUrl('${b.url}')">
                      <div class="suggestion-icon-wrap" style="background: #ffe4e6; color: #e11d48;">
                          <i class="fa-solid fa-newspaper"></i>
                      </div>
                      <div class="suggestion-details">
                          <div class="suggestion-title">${b.title}</div>
                          <span class="suggestion-meta">${b.category}</span>
                      </div>
                  </div>
              `).join('');
          }

          if (hasBusinesses) {
              html += `<div class="suggestion-section-title">Business Opportunities</div>`;
              html += businesses.map(biz => `
                  <div class="suggestion-item" onclick="navigateToUrl('${biz.url}')">
                      <div class="suggestion-icon-wrap" style="background: #fef3c7; color: #d97706;">
                          <i class="fa-solid ${biz.icon}"></i>
                      </div>
                      <div class="suggestion-details">
                          <div class="suggestion-title">${biz.name}</div>
                          <span class="suggestion-meta">${biz.category} • Invest: ${biz.investment}</span>
                      </div>
                  </div>
              `).join('');
          }
          suggestionsList.innerHTML = html;
      }
      suggestionsDiv.style.display = 'block';
  }

  function hideSuggestions() {
      document.getElementById('searchSuggestions').style.display = 'none';
  }

  function navigateToUrl(url) {
      window.location.href = url;
  }

  function performFieldSearch() {
      let q = document.getElementById('searchInput').value.trim();
      if (q.length < 2) return;
      window.location.href = `/search-redirect?q=${encodeURIComponent(q)}`;
  }

  function navigateToField(slug) {
    const collegeRoutes = {
      'technology-engineering': '{{ route("explore.engineering-colleges") }}',
      'medical': '{{ route("explore.medical-colleges") }}',
      'hotel-management': '{{ route("explore.hotel-management-colleges") }}',
      'business': '{{ route("explore.management-colleges") }}',
      'pharmacy': '{{ route("explore.pharmacy-colleges") }}',
      'ayush-allied': '{{ route("explore.non-mbbs-colleges") }}',
      'science': '{{ route("explore.science-colleges") }}',
      'arts-humanities': '{{ route("explore.arts-humanities-colleges") }}',
      'commerce': '{{ route("explore.commerce-colleges") }}',
      'agriculture': '{{ route("explore.agriculture-colleges") }}'
    };
    if (collegeRoutes[slug]) {
      window.location.href = collegeRoutes[slug];
      return;
    }
    const customRoutes = {
      'government-defence': '{{ route("explore.government-defence") }}',
      'teaching-law': '{{ route("explore.teaching-law") }}',
      'modern-tech': '{{ route("explore.modern-tech") }}',
      'creative-careers': '{{ route("explore.creative-careers") }}',
      'social-media': '{{ route("explore.social-media") }}',
      'gaming-careers': '{{ route("explore.gaming-careers") }}',
      'freelancing': '{{ route("explore.freelancing") }}',
      'competitive-exams': '{{ route("explore.competitive-exams") }}',
      'non-traditional': '{{ route("explore.non-traditional-careers") }}',
      'small-scale': '{{ route("explore.business-corner") }}',
      'sports': '{{ route("explore.sports-careers") }}',
      'skill-development': '{{ route("explore.skill-development") }}'
    };
    if (customRoutes[slug]) {
      window.location.href = customRoutes[slug];
      return;
    }
    window.location.href = `/career-path/${slug}`;
  }

  // ── Explore Top Colleges Tab Switcher ──
  function switchExploreCollegeTab(slug) {
    document.querySelectorAll('.college-tab-btn').forEach(btn => {
      const isMatch = btn.getAttribute('data-tab') === slug;
      btn.classList.toggle('active', isMatch);
      btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
    });
    document.querySelectorAll('.college-tab-pane').forEach(pane => {
      pane.classList.toggle('active', pane.getAttribute('id') === 'college-tab-' + slug);
    });
  }

  // ── Client-Side Filter Script ──
  document.addEventListener('DOMContentLoaded', () => {
    const fieldFilter = document.getElementById('fieldFilter');
    const demandFilter = document.getElementById('demandFilter');
    const cards = document.querySelectorAll('.career-item-card');

    function applyFilters() {
      const selectedField = fieldFilter.value;
      const selectedDemand = demandFilter.value;

      cards.forEach(card => {
        const cardField = card.getAttribute('data-field');
        const cardDemand = card.getAttribute('data-demand');

        const fieldMatch = (selectedField === 'all' || cardField === selectedField);
        const demandMatch = (selectedDemand === 'all' || cardDemand === selectedDemand);

        if (fieldMatch && demandMatch) {
          card.style.display = '';
        } else {
          card.style.display = 'none';
        }
      });
    }

    fieldFilter.addEventListener('change', applyFilters);
    demandFilter.addEventListener('change', applyFilters);
  });
</script>
@endsection
