<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin phòng</title>
    <!-- Sử dụng bộ font chữ hiện đại, dễ đọc -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1B365D; /* Deep Luxury Navy */
            --primary-light: #2C4E7E;
            --accent: #C9A96E; /* Luxury Gold */
            --accent-hover: #B8975B;
            --bg-body: #F4F6F9;
            --bg-card: #FFFFFF;
            --text-title: #0F172A;
            --text-desc: #334155;
            --text-muted: #64748B;
            --border: #E2E8F0;
            --success: #10B981;
            --danger: #EF4444;
            --radius-sm: 8px;
            --radius-md: 16px;
            --radius-lg: 24px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --shadow-luxury: 0 20px 40px rgba(27, 54, 93, 0.05);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-desc);
            line-height: 1.6;
            min-height: 100vh;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.5rem 1rem;
        }

        @media (min-width: 1024px) {
            .container {
                padding: 2.5rem 2rem;
            }
        }

        /* Brand Header */
        .brand-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--bg-card);
            padding: 1rem 1.5rem;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-luxury);
            margin-bottom: 1.5rem;
            border: 1px solid rgba(27, 54, 93, 0.04);
        }

        .brand-logo {
            font-size: 1.25rem;
            font-weight: 850;
            color: var(--primary);
            letter-spacing: 0.5px;
        }

        .brand-logo .logo-highlight {
            color: var(--accent);
        }

        .back-to-home {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: var(--transition);
        }

        .back-to-home:hover {
            color: var(--accent);
        }

        .back-to-home svg {
            width: 16px;
            height: 16px;
            transition: transform 0.2s ease;
        }

        .back-to-home:hover svg {
            transform: translateX(-3px);
        }

        /* Layout Grid */
        .layout-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        @media (min-width: 1024px) {
            .layout-grid {
                grid-template-columns: 1.6fr 0.9fr;
                gap: 2rem;
            }
        }

        /* Cards & Sections */
        .card-section {
            background: var(--bg-card);
            border-radius: var(--radius-md);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-luxury);
            border: 1px solid rgba(27, 54, 93, 0.04);
        }

        @media (min-width: 640px) {
            .card-section {
                padding: 2rem;
            }
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 750;
            color: var(--primary);
            margin-bottom: 1.25rem;
            position: relative;
            padding-left: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0.15rem;
            bottom: 0.15rem;
            width: 4px;
            background: var(--accent);
            border-radius: 2px;
        }

        /* Title & Meta Details */
        .title-section {
            background: var(--bg-card);
            border-radius: var(--radius-md);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-luxury);
            border: 1px solid rgba(27, 54, 93, 0.04);
        }

        @media (min-width: 640px) {
            .title-section {
                padding: 2rem;
            }
        }

        .badge-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.85rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            border: 1px solid transparent;
            text-transform: uppercase;
        }

        .badge-code {
            background: rgba(201, 169, 110, 0.1);
            color: var(--accent);
            border-color: rgba(201, 169, 110, 0.2);
        }

        .badge-type {
            background: rgba(27, 54, 93, 0.06);
            color: var(--primary);
        }

        .badge-view {
            background: #F1F5F9;
            color: var(--text-muted);
            border-color: var(--border);
        }

        .badge-status-active {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
            border-color: rgba(16, 185, 129, 0.2);
        }

        .badge-status-inactive {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border-color: rgba(239, 68, 68, 0.2);
        }

        h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 0.75rem;
            line-height: 1.25;
        }

        @media (min-width: 640px) {
            h1 {
                font-size: 2rem;
            }
        }

        .address-text {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .address-text svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            color: var(--accent);
        }

        .map-link {
            color: var(--primary-light);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .map-link:hover {
            color: var(--accent);
            text-decoration: underline;
        }

        /* Luxury Gallery */
        .gallery-wrapper {
            margin-bottom: 1.5rem;
            border-radius: var(--radius-md);
            overflow: hidden;
            background: #E2E8F0;
            box-shadow: var(--shadow-luxury);
        }

        .gallery-main-slide {
            position: relative;
            aspect-ratio: 3/2;
            width: 100%;
            overflow: hidden;
            background: #0F172A;
        }

        @media (min-width: 1024px) {
            .gallery-main-slide {
                aspect-ratio: 16/9;
            }
        }

        .gallery-main-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.5s ease;
        }

        .gallery-main-slide img:hover {
            transform: scale(1.02);
        }

        .gallery-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--primary);
            transition: var(--transition);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            z-index: 10;
        }

        .gallery-nav-btn:hover {
            background: #FFFFFF;
            color: var(--accent);
            transform: translateY(-50%) scale(1.05);
        }

        .gallery-nav-btn svg {
            width: 20px;
            height: 20px;
        }

        .prev-btn { left: 1rem; }
        .next-btn { right: 1rem; }

        .gallery-counter {
            position: absolute;
            bottom: 1rem;
            right: 1rem;
            background: rgba(27, 54, 93, 0.85);
            color: #FFFFFF;
            padding: 0.35rem 0.85rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            pointer-events: none;
            backdrop-filter: blur(4px);
            z-index: 10;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .gallery-thumbnails {
            display: flex;
            gap: 0.5rem;
            padding: 0.75rem;
            background: var(--bg-card);
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--accent) transparent;
            border-top: 1px solid var(--border);
        }

        .gallery-thumbnails::-webkit-scrollbar {
            height: 6px;
        }

        .gallery-thumbnails::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 3px;
        }

        .thumb-item {
            width: 70px;
            height: 48px;
            border-radius: var(--radius-sm);
            overflow: hidden;
            flex-shrink: 0;
            cursor: pointer;
            border: 2px solid transparent;
            transition: var(--transition);
            opacity: 0.6;
        }

        @media (min-width: 640px) {
            .thumb-item {
                width: 90px;
                height: 60px;
            }
        }

        .thumb-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .thumb-item.active {
            border-color: var(--accent);
            opacity: 1;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(201, 169, 110, 0.25);
        }

        .thumb-item:hover {
            opacity: 1;
        }

        /* Sticky Sidebar Card */
        .sticky-sidebar-card {
            background: var(--bg-card);
            border-radius: var(--radius-md);
            padding: 1.5rem;
            box-shadow: var(--shadow-luxury);
            border: 1px solid rgba(27, 54, 93, 0.04);
            margin-bottom: 1.5rem;
        }

        @media (min-width: 1024px) {
            .sticky-sidebar-card {
                position: sticky;
                top: 2rem;
                padding: 1.75rem;
                margin-bottom: 0;
            }
        }

        .sidebar-header {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            margin-bottom: 1.25rem;
        }

        .price-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .price-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--accent);
            line-height: 1.2;
        }

        .divider {
            height: 1px;
            background: var(--border);
            margin: 1.25rem 0;
        }

        .quick-specs {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .spec-row {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .spec-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(27, 54, 93, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            flex-shrink: 0;
        }

        .spec-icon svg {
            width: 18px;
            height: 18px;
        }

        .spec-detail {
            display: flex;
            flex-direction: column;
        }

        .spec-title {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .spec-value {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--primary);
        }

        /* Buttons styling */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .btn-primary {
            width: 100%;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: #FFFFFF;
            border: none;
            padding: 0.9rem 1.5rem;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 4px 14px rgba(27, 54, 93, 0.15);
            text-align: center;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(27, 54, 93, 0.25);
        }

        .btn-secondary {
            display: inline-block;
            width: 100%;
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
            padding: 0.8rem 1.5rem;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background: rgba(27, 54, 93, 0.04);
            color: var(--accent);
            border-color: var(--accent);
        }

        .support-info {
            text-align: center;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .hotline-number {
            display: block;
            margin-top: 0.25rem;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--accent);
            text-decoration: none;
            transition: var(--transition);
        }

        .hotline-number:hover {
            color: var(--primary);
        }

        /* Amenities Grid */
        .amenities-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .amenity-tag {
            background: #F1F5F9;
            color: var(--text-desc);
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid var(--border);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }

        .amenity-tag:hover {
            background: #FFFFFF;
            border-color: var(--accent);
            color: var(--primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        /* Rules detail styling */
        .rules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .rule-item {
            background: #F8FAFC;
            padding: 1rem;
            border-radius: 12px;
            border: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .rule-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
        }

        .rule-value {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary);
        }

        .rules-text {
            background: #FFFBEB;
            border-left: 4px solid var(--accent);
            padding: 1rem;
            border-radius: 0 12px 12px 0;
            font-size: 0.9rem;
            color: #78350F;
        }

        .rules-text strong {
            display: block;
            margin-bottom: 0.25rem;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .description-text {
            font-size: 0.975rem;
            color: var(--text-desc);
            line-height: 1.7;
            white-space: pre-line;
        }

        /* Mobile Sticky Footer Bar */
        .bottom-sticky-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #FFFFFF;
            border-top: 1px solid var(--border);
            padding: 0.75rem 1.25rem calc(0.75rem + env(safe-area-inset-bottom));
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 99;
            box-shadow: 0 -10px 25px rgba(0,0,0,0.06);
        }

        @media (min-width: 1024px) {
            .bottom-sticky-bar {
                display: none;
            }
        }

        .mobile-price-info {
            display: flex;
            flex-direction: column;
        }

        .mobile-price-info .price-value {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--accent);
        }

        .mobile-price-info .price-sub {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 600;
        }

        .bottom-sticky-bar .btn-primary {
            width: auto;
            padding: 0.8rem 1.5rem;
            margin-bottom: 0;
        }

        /* Lightbox modal */
        .lightbox-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(15, 23, 42, 0.95);
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(8px);
            padding: 1rem;
        }

        .lightbox-close {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            color: #FFFFFF;
            font-size: 2.5rem;
            font-weight: 300;
            cursor: pointer;
            transition: var(--transition);
            line-height: 1;
            user-select: none;
        }

        .lightbox-close:hover {
            color: var(--accent);
            transform: scale(1.1);
        }

        /* Lightbox Navigation Styles */
        .lightbox-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            z-index: 1010;
        }

        .lightbox-nav-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-50%) scale(1.05);
            color: var(--accent);
        }

        .lightbox-nav-btn svg {
            width: 24px;
            height: 24px;
        }

        .lightbox-prev-btn {
            left: 2rem;
        }

        .lightbox-next-btn {
            right: 2rem;
        }

        .lightbox-counter {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            color: #FFFFFF;
            font-size: 0.9rem;
            font-weight: 600;
            background: rgba(15, 23, 42, 0.8);
            padding: 0.35rem 1rem;
            border-radius: 20px;
            letter-spacing: 0.5px;
            z-index: 1010;
            backdrop-filter: blur(4px);
        }

        @media (max-width: 768px) {
            .lightbox-prev-btn { left: 1rem; }
            .lightbox-next-btn { right: 1rem; }
            .lightbox-nav-btn {
                width: 40px;
                height: 40px;
            }
        }

        .lightbox-content {
            max-width: 95%;
            max-height: 85vh;
            border-radius: var(--radius-sm);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: zoomIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Loading & Error States */
        .state-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 50vh;
            text-align: center;
            background: var(--bg-card);
            border-radius: var(--radius-md);
            padding: 3rem 2rem;
            box-shadow: var(--shadow-luxury);
            border: 1px solid rgba(27, 54, 93, 0.04);
            max-width: 500px;
            margin: 2rem auto;
        }

        .spinner {
            width: 44px;
            height: 44px;
            border: 4px solid rgba(201, 169, 110, 0.1);
            border-top: 4px solid var(--accent);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 1.5rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .state-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        /* Premium Grid Gallery Styles */
        .premium-gallery {
            display: grid;
            gap: 8px;
            border-radius: var(--radius-md);
            overflow: hidden;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-luxury);
        }

        .gallery-grid-1 {
            grid-template-columns: 1fr;
        }

        .gallery-grid-2 {
            grid-template-columns: 1fr 1fr;
            height: 350px;
        }

        .gallery-grid-3 {
            grid-template-columns: 2fr 1fr;
            grid-template-rows: 1fr 1fr;
            height: 400px;
        }
        .gallery-grid-3 .gallery-img-item:first-child {
            grid-row: span 2;
        }

        .gallery-grid-4 {
            grid-template-columns: 2fr 1fr 1fr;
            grid-template-rows: 1fr 1fr;
            height: 400px;
        }
        .gallery-grid-4 .gallery-img-item:first-child {
            grid-row: span 2;
            grid-column: span 1;
        }

        .gallery-grid-5 {
            grid-template-columns: 2fr 1fr 1fr;
            grid-template-rows: 1fr 1fr;
            height: 400px;
        }
        .gallery-grid-5 .gallery-img-item:first-child {
            grid-row: span 2;
        }

        @media (max-width: 768px) {
            .gallery-grid-2, .gallery-grid-3, .gallery-grid-4, .gallery-grid-5 {
                grid-template-columns: 1fr;
                grid-template-rows: auto;
                height: 250px;
            }
            .gallery-grid-3 .gallery-img-item:first-child,
            .gallery-grid-4 .gallery-img-item:first-child,
            .gallery-grid-5 .gallery-img-item:first-child {
                grid-row: span 1;
            }
            .gallery-img-item:not(:first-child) {
                display: none;
            }
        }

        .gallery-img-item {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: #F1F5F9;
        }

        .gallery-img-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
            cursor: pointer;
        }

        .gallery-img-item img:hover {
            transform: scale(1.03);
            filter: brightness(0.9);
        }

        .gallery-overlay-more {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 1.25rem;
            font-weight: 700;
            pointer-events: none;
            backdrop-filter: blur(2px);
        }

        .mobile-gallery-badge {
            position: absolute;
            bottom: 12px;
            right: 12px;
            background: rgba(15, 23, 42, 0.75);
            color: #FFFFFF;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            pointer-events: none;
            display: none;
            z-index: 5;
        }

        @media (max-width: 768px) {
            .mobile-gallery-badge {
                display: block;
            }
        }

        /* Availability Calendar Styles */
        .calendar-section {
            background: var(--bg-card);
            border-radius: var(--radius-md);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-luxury);
            border: 1px solid rgba(27, 54, 93, 0.04);
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
        }

        .calendar-title {
            font-size: 1.1rem;
            font-weight: 750;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .calendar-nav {
            display: flex;
            gap: 0.5rem;
        }

        .calendar-btn {
            background: #F1F5F9;
            border: 1px solid var(--border);
            color: var(--primary);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .calendar-btn:hover {
            background: var(--primary);
            color: #FFFFFF;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
            text-align: center;
        }

        .calendar-day-name {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            padding: 6px 0;
        }

        .calendar-cell {
            aspect-ratio: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            position: relative;
            cursor: pointer;
            transition: var(--transition);
        }

        .cell-empty {
            cursor: default;
        }

        .status-available {
            background: rgba(16, 185, 129, 0.08);
            color: #047857;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }
        .status-available:hover {
            background: rgba(16, 185, 129, 0.15);
        }

        .status-booked {
            background: rgba(239, 68, 68, 0.08);
            color: #B91C1C;
            border: 1px solid rgba(239, 68, 68, 0.2);
            text-decoration: line-through;
        }
        .status-booked:hover {
            background: rgba(239, 68, 68, 0.15);
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.08);
            color: #B45309;
            border: 1px solid rgba(245, 158, 11, 0.2);
        }
        .status-pending:hover {
            background: rgba(245, 158, 11, 0.15);
        }

        .cell-today::after {
            content: '';
            position: absolute;
            bottom: 4px;
            width: 4px;
            height: 4px;
            background: currentColor;
            border-radius: 50%;
        }

        .calendar-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-top: 1.25rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
            justify-content: center;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
        }

        .legend-color {
            width: 14px;
            height: 14px;
            border-radius: 4px;
        }

        .legend-color.available {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .legend-color.booked {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .legend-color.pending {
            background: rgba(245, 158, 11, 0.15);
            border: 1px solid rgba(245, 158, 11, 0.3);
        }
    </style>
</head>
<body>

    <div class="container" id="app">
        <!-- JS sẽ inject nội dung vào đây -->
    </div>

    <!-- Lightbox Modal -->
    <div id="image-lightbox" class="lightbox-modal">
        <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
        
        <button class="lightbox-nav-btn lightbox-prev-btn" onclick="navigateLightbox(-1); event.stopPropagation();" aria-label="Ảnh trước">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" /></svg>
        </button>
        
        <img class="lightbox-content" id="lightbox-img" onclick="event.stopPropagation()">
        
        <button class="lightbox-nav-btn lightbox-next-btn" onclick="navigateLightbox(1); event.stopPropagation();" aria-label="Ảnh tiếp theo">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
        </button>
        
        <div class="lightbox-counter" id="lightbox-counter-label"></div>
    </div>

    <script>
        // Lưu trữ mảng ảnh và chỉ mục ảnh hiện tại cho Slider toàn cục
        let currentImageIndex = 0;
        let roomImages = [];
        const serverRoomData = @json($roomData ?? null);

        // ==========================================
        // 1. MODULE: LẤY ID/TOKEN TỪ URL
        // ==========================================
        function getRoomIdentifierFromUrl() {
            // Trường hợp 1: Dựa vào path URL (VD: /room/123 hoặc /preview-room/token-abc)
            const pathSegments = window.location.pathname.split('/').filter(Boolean);
            
            // Nếu URL có dạng /room/{id} hoặc /preview-room/{token}
            if (pathSegments.length >= 2) {
                const prefix = pathSegments[pathSegments.length - 2];
                if (prefix === 'room' || prefix === 'preview-room') {
                    return pathSegments[pathSegments.length - 1];
                }
            }
            
            // Trường hợp 2: Lấy từ query string (VD: ?roomId=123) - Dự phòng để dễ test
            const urlParams = new URLSearchParams(window.location.search);
            const roomId = urlParams.get('roomId') || urlParams.get('token');
            if (roomId) return roomId;

            return null; // Không tìm thấy định danh phòng trên URL
        }

        // ==========================================
        // 2. MODULE: GỌI API (Có fallback Mock Data chất lượng cao)
        // ==========================================
        async function fetchRoomData(identifier) {
            // Nếu data truyền từ server có sẵn và KHÔNG phải là mock fallback (tức là không phải có code VL001 của mock)
            if (serverRoomData && serverRoomData.code !== 'VL001') {
                return serverRoomData;
            }
            try {
                // Thử kết nối API thật trực tiếp từ client-side
                if (identifier && identifier !== 'demo-123' && identifier !== 'error' && identifier !== 'notfound') {
                    const response = await fetch(`https://api.halong24h.com/properties/public/${identifier}`);
                    if (!response.ok) {
                        if (response.status === 404) return null;
                        throw new Error(`Lỗi server: ${response.status}`);
                    }
                    const resData = await response.json();
                    if (resData.success && resData.data) {
                        return resData.data; 
                    }
                    return null;
                }
            } catch (error) {
                console.warn("Lỗi kết nối API thật, sử dụng Mock Data làm fallback:", error);
            }
            
            // Nếu là demo-123 hoặc lỗi mạng, trả về mock data từ serverRoomData
            if (serverRoomData) {
                return serverRoomData;
            }

            // MOCK DATA ĐỂ TRANG HOẠT ĐỘNG NGAY LẬP TỨC NẾU API CHƯA CHẠY HOẶC OFFLINE
            await new Promise(resolve => setTimeout(resolve, 800)); // Giả lập mạng chậm 0.8s
            
            if (identifier === 'error') throw new Error("Mô phỏng lỗi từ máy chủ");
            if (identifier === 'notfound') return null;

            // Trả về dữ liệu giả định chất lượng cao làm phương án dự phòng cuối cùng
            const mockResponse = {
              "success": true,
              "message": "Property share info retrieved successfully",
              "data": {
                "id": "uuid-property",
                "name": "Villa Hạ Long Luxury Bay View",
                "code": "VHL-LUXURY",
                "type": 0,
                "weekdayPrice": 2850000,
                "weekendPrice": 3850000,
                "holidayPrice": 4850000,
                "address": "Phường Bãi Cháy, Thành phố Hạ Long, Quảng Ninh",
                "latitude": 20.9511,
                "longitude": 107.0748,
                "mapLink": "https://maps.google.com/?q=Bãi+Cháy+Hạ+Long",
                "view": "sea",
                "bedrooms": 4,
                "bathrooms": 3,
                "standardGuests": 8,
                "maxGuests": 12,
                "isHot": true,
                "rating": 4.92,
                "reviewCount": 37,
                "amenities": ["Wifi tốc độ cao", "Bể bơi riêng ngoài trời", "Chỗ đỗ xe miễn phí", "Khu vực bếp BBQ", "Điều hòa trung tâm", "Tivi thông minh 4K", "Bồn tắm nằm", "Máy pha cà phê"],
                "description": "Biệt thự Villa Hạ Long Luxury Bay View mang đến không gian nghỉ dưỡng thượng lưu hoàn hảo. Tọa lạc tại vị trí đắc địa trên đồi Bãi Cháy, biệt thự sở hữu tầm nhìn panorama toàn cảnh tuyệt mỹ ôm trọn kỳ quan thiên nhiên thế giới Vịnh Hạ Long.\n\nĐược thiết kế tinh tế với phong cách hiện đại pha lẫn nét tân cổ điển quý phái, Villa gồm 4 phòng ngủ sang trọng tràn ngập ánh sáng tự nhiên, phòng khách lớn tiện nghi và bể bơi vô cực ngoài trời riêng tư. Đây là lựa chọn lý tưởng hàng đầu cho các chuyến du lịch gia đình cao cấp, nghỉ dưỡng nhóm bạn hoặc tổ chức các buổi tiệc nướng thân mật đầy riêng tư.",
                "rules": "• Quý khách vui lòng xuất trình CCCD hoặc hộ chiếu hợp lệ khi nhận phòng.\n• Vui lòng không hút thuốc lá bên trong các không gian khép kín của biệt thự.\n• Không mang theo vật nuôi, chất cấm hoặc các chất gây cháy nổ vào khuôn viên nghỉ dưỡng.\n• Hạn chế tiếng ồn lớn và giữ gìn trật tự chung sau 22:00 để tôn trọng các hộ gia đình lân cận.",
                "services": ["Xe đưa đón sân bay Vân Đồn/Nội Bài", "Đầu bếp nấu ăn riêng tại villa", "Setup tiệc BBQ hồ bơi", "Đặt vé tàu thăm vịnh Ha Long nhanh"],
                "cancellationPolicy": 0,
                "checkInTime": "14:00",
                "checkOutTime": "12:00",
                "isActive": true,
                "ratingBreakdown": {
                  "overall": 4.92,
                  "cleanliness": 4.9,
                  "location": 4.95,
                  "amenities": 4.8,
                  "service": 4.9,
                  "value": 4.85,
                  "accuracy": 4.95,
                  "count": 37
                },
                "host": {
                  "name": "Nguyễn Văn A",
                  "avatarUrl": "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&q=80&w=150",
                  "isKycVerified": true,
                  "memberSince": "2024-01",
                  "totalProperties": 5,
                  "responseRate": 98
                },
                "images": [
                  {
                    "id": "uuid-img-1",
                    "propertyId": "uuid-property",
                    "imageUrl": "https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&q=80&w=1200",
                    "publicId": "property/uuid/img1",
                    "isCover": true,
                    "order": 0
                  },
                  {
                    "id": "uuid-img-2",
                    "propertyId": "uuid-property",
                    "imageUrl": "https://images.unsplash.com/photo-1582719478250-c89402bb17cb?auto=format&fit=crop&q=80&w=1200",
                    "publicId": "property/uuid/img2",
                    "isCover": false,
                    "order": 1
                  },
                  {
                    "id": "uuid-img-3",
                    "propertyId": "uuid-property",
                    "imageUrl": "https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&q=80&w=1200",
                    "publicId": "property/uuid/img3",
                    "isCover": false,
                    "order": 2
                  },
                  {
                    "id": "uuid-img-4",
                    "propertyId": "uuid-property",
                    "imageUrl": "https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&q=80&w=1200",
                    "publicId": "property/uuid/img4",
                    "isCover": false,
                    "order": 3
                  }
                ]
              }
            };
            return mockResponse.success ? mockResponse.data : null;
        }

        // ==========================================
        // 3. MODULE: RENDER GIAO DIỆN & TRẠNG THÁI
        // ==========================================
        const appContainer = document.getElementById('app');

        function renderLoading() {
            appContainer.innerHTML = `
                <div class="state-container">
                    <div class="spinner"></div>
                    <h2 style="color: var(--primary); font-weight:700;">Đang tải thông tin...</h2>
                    <p style="color: var(--text-muted); margin-top: 0.5rem">Vui lòng chờ trong giây lát</p>
                </div>
            `;
        }

        function renderError(errorMessage) {
            appContainer.innerHTML = `
                <div class="state-container">
                    <div class="state-icon" style="color: var(--danger)">⚠️</div>
                    <h2 style="color: var(--primary); font-weight:700;">Đã xảy ra sự cố</h2>
                    <p style="color: var(--text-muted); margin-top: 0.5rem">${errorMessage}</p>
                </div>
            `;
        }

        function renderNotFound() {
            appContainer.innerHTML = `
                <div class="state-container">
                    <div class="state-icon" style="color: var(--text-muted)">🔍</div>
                    <h2 style="color: var(--primary); font-weight:700;">Không tìm thấy phòng</h2>
                    <p style="color: var(--text-muted); margin-top: 0.5rem">Đường dẫn không hợp lệ hoặc phòng không còn tồn tại trên hệ thống.</p>
                </div>
            `;
        }

        function renderRoomDetails(room) {
            // Tiện ích dịch ngôn ngữ (Đa ngôn ngữ / translation helper)
            const getTranslation = (field, defaultVal = '') => {
                if (!field) return defaultVal;
                if (typeof field === 'string') return field;
                if (typeof field === 'object') {
                    return field.vi || field.en || Object.values(field)[0] || defaultVal;
                }
                return defaultVal;
            };

            // Đảm bảo có danh sách lịch trống
            let calendarsData = room.calendars || [];
            if (calendarsData.length === 0) {
                const today = new Date();
                for (let i = -15; i < 45; i++) {
                    const d = new Date();
                    d.setDate(today.getDate() + i);
                    const dateStr = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
                    const rand = Math.random();
                    let status = 'available';
                    if (rand < 0.25) status = 'booked';
                    else if (rand < 0.35) status = 'pending';
                    calendarsData.push({ date: dateStr, status });
                }
                room.calendars = calendarsData;
            }
            window.roomPreviewData = room;

            // Lưu và sắp xếp mảng ảnh toàn cục phục vụ slider điều khiển ảnh
            roomImages = room.images && room.images.length > 0 
                ? [...room.images].sort((a, b) => a.order - b.order) 
                : [];
            currentImageIndex = 0;

            // Tiện ích format Tiền tệ VND
            const formatPrice = (price) => {
                if (!price && price !== 0) return 'Liên hệ';
                const parsed = typeof price === 'string' ? parseFloat(price) : price;
                if (isNaN(parsed)) return 'Liên hệ';
                return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND', maximumFractionDigits: 0 }).format(parsed);
            };

            // Tự động sinh link bản đồ dựa trên mapLink, tọa độ, hoặc địa chỉ
            const getMapLink = () => {
                const mapLinkVal = getTranslation(room.mapLink);
                if (mapLinkVal && mapLinkVal.trim() !== '') {
                    return mapLinkVal;
                }
                const lat = room.latitude;
                const lng = room.longitude;
                if (lat && lng && typeof lat !== 'object' && typeof lng !== 'object') {
                    const parsedLat = parseFloat(lat);
                    const parsedLng = parseFloat(lng);
                    if (!isNaN(parsedLat) && !isNaN(parsedLng)) {
                        return `https://www.google.com/maps/search/?api=1&query=${parsedLat},${parsedLng}`;
                    }
                }
                const addr = getTranslation(room.address);
                if (addr && addr.trim() !== '') {
                    return `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(addr)}`;
                }
                // Fallback mặc định cho tất cả các phòng để luôn hiển thị bản đồ
                return `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent("Hạ Long, Quảng Ninh")}`;
            };

            // Dịch view hướng phòng
            const rawView = getTranslation(room.view);
            const viewMap = {
                'sea': 'Hướng biển',
                'city': 'Hướng thành phố',
                'garden': 'Hướng vườn',
                'pool': 'Hướng hồ bơi',
                'lake': 'Hướng hồ'
            };
            const viewName = viewMap[rawView] || rawView || 'Hướng biển';

            // Dịch loại chỗ nghỉ
            const typeMap = {
                0: 'Villa',
                1: 'Khách sạn',
                2: 'Resort',
                3: 'Homestay',
                4: 'Căn hộ'
            };
            const typeName = typeMap[room.type] !== undefined ? typeMap[room.type] : 'Phòng';

            // Trạng thái phòng
            const statusHtml = room.isActive 
                ? `<span class="badge badge-status-active">Đang hoạt động</span>`
                : `<span class="badge badge-status-inactive">Tạm ngưng nhận khách</span>`;

            // Tạo Grid Hình ảnh cao cấp thay thế cho Slider cũ (hỗ trợ hiển thị từ 2 đến 10+ ảnh)
            const getGalleryHTML = () => {
                if (roomImages.length === 0) {
                    return `
                        <div class="gallery-wrapper">
                            <div class="gallery-main-slide" style="display:flex; align-items:center; justify-content:center; background:#E2E8F0; border-radius: var(--radius-md); aspect-ratio:16/9;">
                                <span style="color: var(--text-muted)">Hình ảnh đang cập nhật</span>
                            </div>
                        </div>`;
                }

                const totalImages = roomImages.length;
                const displayCount = Math.min(totalImages, 5);
                const gridClass = `gallery-grid-${displayCount}`;

                let itemsHTML = '';
                for (let i = 0; i < displayCount; i++) {
                    const img = roomImages[i];
                    const hasMore = (i === 4 && totalImages > 5);
                    const overlayHTML = hasMore ? `
                        <div class="gallery-overlay-more">
                            +${totalImages - 4} ảnh
                        </div>
                    ` : '';

                    itemsHTML += `
                        <div class="gallery-img-item">
                            <img src="${img.imageUrl}" alt="${getTranslation(room.name)}" onclick="openLightbox('${img.imageUrl}')">
                            ${overlayHTML}
                        </div>
                    `;
                }

                const mobileBadgeHTML = totalImages > 1 ? `
                    <div class="mobile-gallery-badge">
                        1 / ${totalImages} ảnh
                    </div>
                ` : '';

                return `
                    <div class="premium-gallery ${gridClass}" style="position: relative;">
                        ${itemsHTML}
                        ${mobileBadgeHTML}
                    </div>
                `;
            };

            // Tạo danh sách tiện nghi với check icon SVG
            const getAmenitiesHTML = () => {
                const amenities = room.amenities || [];
                const services = room.services || [];
                const allTags = [...amenities, ...services];

                if (allTags.length === 0) return '';
                const tags = allTags.map(item => `
                    <span class="amenity-tag">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="color:var(--accent);"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        ${getTranslation(item)}
                    </span>
                `).join('');
                return `
                    <div class="card-section">
                        <h3 class="section-title">Tiện nghi & Dịch vụ</h3>
                        <div class="amenities-container">${tags}</div>
                    </div>
                `;
            };

            // Tạo Lịch trống của phòng
            const getCalendarHTML = () => {
                return `
                    <div class="calendar-section">
                        <div class="calendar-header">
                            <h3 class="calendar-title">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="margin-right:4px;"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                Lịch trống của phòng
                            </h3>
                            <div class="calendar-nav">
                                <button class="calendar-btn" onclick="changeMonth(-1)">
                                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                                </button>
                                <span id="calendar-month-year" style="font-weight:700; color:var(--primary); font-size: 0.95rem; min-width: 130px; text-align:center; display:inline-block;"></span>
                                <button class="calendar-btn" onclick="changeMonth(1)">
                                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                                </button>
                            </div>
                        </div>

                        <div class="calendar-grid" id="calendar-grid-container">
                            <!-- Calendars grid loaded dynamically -->
                        </div>

                        <div class="calendar-legend">
                            <div class="legend-item">
                                <div class="legend-color available"></div>
                                <span>Ngày trống</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color booked"></div>
                                <span>Đã đặt</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color pending"></div>
                                <span>Giữ phòng</span>
                            </div>
                        </div>
                    </div>
                `;
            };

            // Tạo Layout HTML chính
            appContainer.innerHTML = `
                <div class="luxury-detail-wrapper">
                    <!-- Brand Header -->
                    <header class="brand-header">
                        <div class="brand-logo">
                            <span class="logo-text">HALONG<span class="logo-highlight">24H</span></span>
                        </div>
                    </header>

                    <div class="layout-grid">
                        <!-- Cột Trái: Thông tin chính -->
                        <div class="main-column">
                            <!-- Tiêu đề và địa chỉ -->
                            <div class="title-section">
                                <div class="badge-group">
                                    ${room.code ? `<span class="badge badge-code">Mã: ${room.code}</span>` : ''}
                                    ${typeName ? `<span class="badge badge-type">${typeName}</span>` : ''}
                                    ${viewName ? `<span class="badge badge-view">${viewName}</span>` : ''}
                                    ${statusHtml}
                                    ${room.isHot ? `<span class="badge badge-hot" style="background:#FEF2F2; color:#EF4444; border:1px solid #FCA5A5;">🔥 Hot</span>` : ''}
                                </div>
                                <h1>${getTranslation(room.name)}</h1>
                                <p class="address-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                     ${getMapLink() ? `<a href="${getMapLink()}" target="_blank" class="map-link">${getTranslation(room.address) || 'Đang cập nhật địa chỉ'}</a>` : (getTranslation(room.address) || 'Đang cập nhật địa chỉ')}
                                </p>
                            </div>

                            <!-- Lưới hình ảnh cao cấp (Premium grid gallery) -->
                            ${getGalleryHTML()}

                            <!-- Mô tả -->
                            ${getTranslation(room.description) ? `
                            <div class="card-section">
                                <h3 class="section-title">Giới thiệu chỗ nghỉ</h3>
                                <div class="description-text">${getTranslation(room.description)}</div>
                            </div>
                            ` : ''}

                            <!-- Tiện ích -->
                            ${getAmenitiesHTML()}

                            <!-- Đánh giá & Phản hồi (Rating Breakdown) -->
                            ${room.ratingBreakdown || room.rating ? `
                            <div class="card-section reviews-breakdown-card" style="padding: 1.75rem; border-radius: var(--radius-md); background: #FFFFFF; border: 1px solid var(--border);">
                                <h3 class="section-title" style="margin-bottom: 1.5rem;">Đánh giá từ khách hàng</h3>
                                <div class="reviews-summary-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; align-items: center;">
                                    <div class="overall-rating-box" style="text-align: center; padding: 1.5rem; background: #F8FAFC; border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; border: 1px solid var(--border);">
                                        <div style="font-size: 3rem; font-weight: 900; color: var(--primary); line-height: 1;">${room.rating || (room.ratingBreakdown ? room.ratingBreakdown.overall : '0')}</div>
                                        <div class="stars" style="margin: 0.5rem 0; color: var(--accent); font-size: 1.25rem;">★ ★ ★ ★ ★</div>
                                        <div style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted);">${room.reviewCount || (room.ratingBreakdown ? room.ratingBreakdown.count : '0')} lượt đánh giá</div>
                                    </div>
                                    
                                    ${room.ratingBreakdown ? `
                                    <div class="breakdown-list" style="display: grid; grid-template-columns: 1fr; gap: 0.6rem;">
                                        ${[
                                            { label: 'Độ sạch sẽ', val: room.ratingBreakdown.cleanliness },
                                            { label: 'Vị trí', val: room.ratingBreakdown.location },
                                            { label: 'Tiện nghi', val: room.ratingBreakdown.amenities },
                                            { label: 'Dịch vụ', val: room.ratingBreakdown.service },
                                            { label: 'Giá trị', val: room.ratingBreakdown.value },
                                            { label: 'Độ chính xác', val: room.ratingBreakdown.accuracy }
                                        ].map(item => item.val ? `
                                            <div class="breakdown-item" style="display: flex; flex-direction: column; gap: 0.25rem;">
                                                <div style="display: flex; justify-content: space-between; font-size: 0.825rem; font-weight: 600; color: var(--text-desc);">
                                                    <span>${item.label}</span>
                                                    <span>${item.val}/5</span>
                                                </div>
                                                <div style="height: 6px; background: #E2E8F0; border-radius: 3px; overflow: hidden;">
                                                    <div style="width: ${(item.val / 5) * 100}%; height: 100%; background: var(--accent); border-radius: 3px;"></div>
                                                </div>
                                            </div>
                                        ` : '').join('')}
                                    </div>
                                    ` : ''}
                                </div>
                            </div>
                            ` : ''}

                            <!-- Chủ nhà (Host Info) -->
                            ${room.host ? `
                            <div class="card-section host-card-luxury" style="display: flex; align-items: center; gap: 1.25rem; padding: 1.5rem; border-radius: var(--radius-md); background: linear-gradient(to right, #FFFFFF, #F8FAFC); border: 1px solid var(--border);">
                                <div class="host-avatar-wrapper" style="position: relative;">
                                    <img src="${room.host.avatarUrl || 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&q=80&w=150'}" alt="${room.host.name}" style="width: 65px; height: 65px; border-radius: 50%; object-fit: cover; border: 2px solid var(--accent);">
                                    ${room.host.isKycVerified ? `
                                    <span class="kyc-badge" style="position: absolute; bottom: 0; right: 0; background: var(--success); color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; border: 2px solid white; font-size: 10px; font-weight: bold;" title="Đã xác minh danh tính">✓</span>
                                    ` : ''}
                                </div>
                                <div class="host-details" style="flex: 1;">
                                    <h4 style="font-size: 1.05rem; font-weight: 750; color: var(--primary); margin-bottom: 0.25rem;">Chủ nhà: ${room.host.name}</h4>
                                    <div class="host-meta" style="display: flex; flex-wrap: wrap; gap: 1rem; font-size: 0.85rem; color: var(--text-muted); font-weight: 500;">
                                        ${room.host.memberSince ? `<span>Tham gia từ: ${room.host.memberSince}</span>` : ''}
                                        ${room.host.totalProperties ? `<span>Số chỗ nghỉ: ${room.host.totalProperties}</span>` : ''}
                                        ${room.host.responseRate ? `<span>Tỷ lệ phản hồi: ${room.host.responseRate}%</span>` : ''}
                                    </div>
                                </div>
                            </div>
                            ` : ''}

                            <!-- Lịch trống phòng -->
                            ${getCalendarHTML()}

                            <!-- Quy định và Chính sách -->
                            <div class="card-section">
                                <h3 class="section-title">Quy định & Chính sách</h3>
                                <div class="rules-grid">
                                    <div class="rule-item">
                                        <span class="rule-label">Nhận phòng</span>
                                        <span class="rule-value">Sau ${room.checkInTime || '14:00'}</span>
                                    </div>
                                    <div class="rule-item">
                                        <span class="rule-label">Trả phòng</span>
                                        <span class="rule-value">Trước ${room.checkOutTime || '12:00'}</span>
                                    </div>
                                    <div class="rule-item">
                                        <span class="rule-label">Chính sách hủy</span>
                                        <span class="rule-value">${room.cancellationPolicy === 0 ? 'Hủy miễn phí trước 24h' : 'Tiêu chuẩn'}</span>
                                    </div>
                                </div>
                                ${getTranslation(room.rules) ? `
                                <div class="rules-text">
                                    <strong>Nội quy chỗ nghỉ:</strong>
                                    <p style="white-space: pre-line;">${getTranslation(room.rules)}</p>
                                </div>
                                ` : ''}
                            </div>
                        </div>

                        <!-- Cột Phải: Form đặt phòng & Thông tin tóm tắt -->
                        <div class="sidebar-column">
                            <div class="sticky-sidebar-card">
                                <div class="quick-specs">
                                    <div class="spec-row">
                                        <span class="spec-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                        </span>
                                        <div class="spec-detail">
                                            <span class="spec-title">Sức chứa tối đa</span>
                                            <span class="spec-value">${room.adults || 0} người lớn | ${room.children || 0} trẻ em | Tối đa: ${room.maxGuests || 0} khách</span>
                                        </div>
                                    </div>
                                    <div class="spec-row">
                                        <span class="spec-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                        </span>
                                        <div class="spec-detail">
                                            <span class="spec-title">Bố trí phòng ngủ</span>
                                            <span class="spec-value">${room.bedrooms || 0} Phòng ngủ | ${room.bathrooms || 0} Phòng tắm</span>
                                        </div>
                                    </div>
                                    <div class="spec-row">
                                        <span class="spec-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </span>
                                        <div class="spec-detail">
                                            <span class="spec-title">Khung giờ nhận/trả</span>
                                            <span class="spec-value">${room.checkInTime || '14:00'} - ${room.checkOutTime || '12:00'}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="action-buttons" style="margin-bottom: 0;">
                                    ${getMapLink() ? `<a href="${getMapLink()}" target="_blank" class="btn-secondary">Mở bản đồ đường đi</a>` : ''}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Render lịch trống ngay sau khi giao diện chính được dựng xong
            renderCalendarGrid();
        }

        // ==========================================
        // 4. MODULE: LỊCH TRỐNG PHÒNG (AVAILABILITY CALENDAR)
        // ==========================================
        let currentYear = new Date().getFullYear();
        let currentMonth = new Date().getMonth(); // 0-11

        window.changeMonth = function(direction) {
            currentMonth += direction;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            } else if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            renderCalendarGrid();
        };

        function renderCalendarGrid() {
            const container = document.getElementById('calendar-grid-container');
            const monthYearLabel = document.getElementById('calendar-month-year');
            if (!container || !monthYearLabel) return;

            const monthNames = [
                "Tháng 1", "Tháng 2", "Tháng 3", "Tháng 4", "Tháng 5", "Tháng 6",
                "Tháng 7", "Tháng 8", "Tháng 9", "Tháng 10", "Tháng 11", "Tháng 12"
            ];
            monthYearLabel.innerText = `${monthNames[currentMonth]} - ${currentYear}`;

            const daysOfWeek = ["CN", "T2", "T3", "T4", "T5", "T6", "T7"];
            let gridHTML = daysOfWeek.map(day => `
                <div class="calendar-day-name">${day}</div>
            `).join('');

            const firstDay = new Date(currentYear, currentMonth, 1).getDay();
            const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();

            for (let i = 0; i < firstDay; i++) {
                gridHTML += `<div class="calendar-cell cell-empty"></div>`;
            }

            const todayDate = new Date();
            const calendarsData = window.roomPreviewData?.calendars || [];

            for (let day = 1; day <= daysInMonth; day++) {
                const dateStr = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const dayData = calendarsData.find(c => c.date === dateStr);
                const status = dayData ? dayData.status : 'available';
                
                let statusClass = 'status-available';
                if (status === 'booked') {
                    statusClass = 'status-booked';
                } else if (status === 'pending') {
                    statusClass = 'status-pending';
                }

                const isToday = todayDate.getDate() === day && todayDate.getMonth() === currentMonth && todayDate.getFullYear() === currentYear;
                const todayClass = isToday ? 'cell-today' : '';

                gridHTML += `
                    <div class="calendar-cell ${statusClass} ${todayClass}" title="${dateStr} - ${status === 'available' ? 'Ngày trống' : (status === 'booked' ? 'Đã đặt' : 'Đang giữ phòng')}">
                        ${day}
                    </div>
                `;
            }

            container.innerHTML = gridHTML;
        }

        // Lightbox hiển thị phóng to ảnh
        let currentLightboxIndex = 0;

        window.openLightbox = function(src) {
            const lightbox = document.getElementById('image-lightbox');
            if (lightbox) {
                // Tìm vị trí ảnh đã click trong mảng ảnh
                const foundIndex = roomImages.findIndex(img => img.imageUrl === src);
                currentLightboxIndex = foundIndex !== -1 ? foundIndex : 0;
                
                lightbox.style.display = "flex";
                updateLightboxContent();
            }
        };

        window.closeLightbox = function() {
            const lightbox = document.getElementById('image-lightbox');
            if (lightbox) {
                lightbox.style.display = "none";
            }
        };

        window.navigateLightbox = function(direction) {
            if (roomImages.length === 0) return;
            currentLightboxIndex = (currentLightboxIndex + direction + roomImages.length) % roomImages.length;
            updateLightboxContent();
        };

        function updateLightboxContent() {
            const lightboxImg = document.getElementById('lightbox-img');
            const counterLabel = document.getElementById('lightbox-counter-label');
            if (lightboxImg && roomImages[currentLightboxIndex]) {
                lightboxImg.src = roomImages[currentLightboxIndex].imageUrl;
            }
            if (counterLabel) {
                counterLabel.innerText = `${currentLightboxIndex + 1} / ${roomImages.length}`;
            }
        }

        // Hỗ trợ điều khiển bằng phím mũi tên và Escape
        document.addEventListener('keydown', function(event) {
            const lightbox = document.getElementById('image-lightbox');
            if (lightbox && lightbox.style.display === "flex") {
                if (event.key === "ArrowLeft") {
                    navigateLightbox(-1);
                } else if (event.key === "ArrowRight") {
                    navigateLightbox(1);
                } else if (event.key === "Escape") {
                    closeLightbox();
                }
            }
        });

        // Hỗ trợ vuốt chuyển ảnh trên mobile (Swipe gestures)
        let touchStartX = 0;
        let touchStartY = 0;
        let touchEndX = 0;
        let touchEndY = 0;
        
        const lightboxContainer = document.getElementById('image-lightbox');
        if (lightboxContainer) {
            lightboxContainer.addEventListener('touchstart', function(event) {
                touchStartX = event.changedTouches[0].screenX;
                touchStartY = event.changedTouches[0].screenY;
            }, { passive: true });
            
            lightboxContainer.addEventListener('touchend', function(event) {
                touchEndX = event.changedTouches[0].screenX;
                touchEndY = event.changedTouches[0].screenY;
                handleSwipeGesture();
            }, { passive: true });
        }
        
        function handleSwipeGesture() {
            const threshold = 50; // Khoảng cách vuốt tối thiểu (px)
            const diffX = touchEndX - touchStartX;
            const diffY = touchEndY - touchStartY;
            
            // Chỉ xử lý vuốt ngang khi chuyển động ngang lớn hơn chuyển động dọc
            if (Math.abs(diffX) > Math.abs(diffY)) {
                if (Math.abs(diffX) > threshold) {
                    if (diffX > 0) {
                        // Vuốt sang phải -> Ảnh trước
                        navigateLightbox(-1);
                    } else {
                        // Vuốt sang trái -> Ảnh tiếp theo
                        navigateLightbox(1);
                    }
                }
            }
        }

        // ==========================================
        // 5. MODULE: CHƯƠNG TRÌNH CHÍNH (INIT FLOW)
        // ==========================================
        async function initializeApp() {
            const identifier = getRoomIdentifierFromUrl();
            const finalIdentifier = identifier || 'demo-123'; 

            try {
                renderLoading();
                const roomData = await fetchRoomData(finalIdentifier);
                
                if (!roomData) {
                    renderNotFound();
                    return;
                }
                
                window.roomPreviewData = roomData;
                renderRoomDetails(roomData);
                
            } catch (error) {
                renderError("Không thể kết nối đến máy chủ. Vui lòng thử lại sau.");
            }
        }

        // Khởi động
        document.addEventListener('DOMContentLoaded', initializeApp);
    </script>
</body>
</html>
