<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) && $page_title ? esc($page_title) . ' - ADSSU' : 'ADSSU Voting System'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --color-blue: #1E3A8A; /* Primary */
            --color-blue-2: #1E40AF; /* Gradient pair */
            --color-white: #FFFFFF; /* Secondary */
            --color-gold: #FACC15; /* Accent */
            --accent-color: #FACC15;
            --light-bg: #F8F9FA;
            --dark-text: #333333;
        }

        body {
            margin: 0;
            background: #ffffff;
        }

        .role-dropdown a:hover {
            background-color: rgba(255,255,255,0.06);
            color: var(--color-gold);
            padding-left: 1.2rem;
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(135deg, var(--color-blue) 0%, var(--color-blue-2) 55%, #1a56db 100%);
            color: var(--color-white);
            min-height: calc(100vh - 62px);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('data:image/svg+xml,<svg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"><g fill="none" fill-rule="evenodd"><g fill="%23ffffff" fill-opacity="0.05"><path d="M36 34v-4h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/></g></g></svg>') repeat;
            opacity: 0.06;
            pointer-events: none;
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 420px;
            height: 420px;
            right: -150px;
            top: 10%;
            border-radius: 50%;
            background:
                radial-gradient(circle at 35% 35%, rgba(250,204,21,0.28), transparent 44%),
                radial-gradient(circle at 65% 65%, rgba(255,255,255,0.14), transparent 50%);
            filter: blur(2px);
            opacity: 0.7;
            animation: heroGlowDrift 9s ease-in-out infinite alternate;
            pointer-events: none;
        }

        /* -- Split layout -- */
        .hero-inner {
            display: flex;
            align-items: center;
            gap: 2.5rem;
            width: 100%;
            position: relative;
            z-index: 1;
            padding: 60px 0;
        }

        .landing-navbar .container-fluid {
            flex-wrap: nowrap;
            gap: 0.75rem;
            padding-inline: clamp(0.85rem, 3vw, 2.5rem);
        }

        .landing-navbar .navbar-toggler {
            flex: 0 0 auto;
        }

        .brand-title {
            display: inline-block;
        }

        /* Left text column */
        .hero-left {
            flex: 0 0 48%;
            max-width: 48%;
        }

        .landing-motion-ready .hero-eyebrow,
        .landing-motion-ready .hero-left h1,
        .landing-motion-ready .hero-left p,
        .landing-motion-ready .hero-buttons,
        .landing-motion-ready .hero-right {
            opacity: 0;
            transform: translateY(22px);
            animation: heroRise 0.75s cubic-bezier(.2,.8,.2,1) forwards;
        }

        .landing-motion-ready .hero-eyebrow { animation-delay: 0.08s; }
        .landing-motion-ready .hero-left h1 { animation-delay: 0.18s; }
        .landing-motion-ready .hero-left p { animation-delay: 0.30s; }
        .landing-motion-ready .hero-buttons { animation-delay: 0.42s; }
        .landing-motion-ready .hero-right { animation-delay: 0.54s; }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--color-gold);
            border: 1px solid rgba(250,204,21,0.4);
            border-radius: 20px;
            padding: 4px 14px;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            margin-bottom: 1.2rem;
            background: rgba(250,204,21,0.08);
        }

        .hero-left h1 {
            font-size: clamp(2rem, 3.5vw, 3rem);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 1.2rem;
            color: var(--color-white) !important;
            text-shadow: 0 2px 12px rgba(0,0,0,0.25);
        }

        .hero-left h1 span {
            color: var(--color-gold);
        }

        .hero-left p {
            font-size: 1.05rem;
            margin-bottom: 2rem;
            opacity: 0.9;
            color: rgba(255,255,255,0.9) !important;
            line-height: 1.7;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-hero {
            padding: 0.75rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-hero-primary {
            background-color: var(--color-gold);
            color: #111111;
            font-weight: 700;
        }

        .btn-hero-primary:hover {
            background-color: #e6b80f;
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.14);
        }

        .btn-hero-secondary {
            background-color: transparent;
            color: var(--color-white);
            border: 2px solid rgba(255,255,255,0.32);
        }

        .btn-hero-secondary:hover {
            background-color: rgba(255,255,255,0.1);
            color: var(--color-white);
            transform: translateY(-3px);
            border-color: var(--color-white);
        }

        /* Right carousel column */
        .hero-right {
            flex: 1;
            min-width: 0;
            position: relative;
        }

        /* Decorative background shape behind carousel */
        .hero-right::before {
            content: '';
            position: absolute;
            top: -30px; right: -60px; bottom: -30px;
            width: 90%;
            background: rgba(255,255,255,0.06);
            border-radius: 1.6rem;
            pointer-events: none;
            animation: softFloat 7s ease-in-out infinite;
        }

        /* Carousel card */
        .hero-carousel-card {
            border-radius: 1.2rem;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0,0,0,0.35);
            background: #fff;
            position: relative;
        }

        .hero-carousel-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            object-position: top center;
            display: block;
        }

        .hero-carousel-img-placeholder {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, #0f1f55, #1E3A8A);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-carousel-img-placeholder i {
            font-size: 5rem;
            color: rgba(250,204,21,0.35);
        }

        .hero-carousel-body {
            padding: 1.25rem 1.4rem 1.4rem;
            background: #fff;
        }

        .hero-carousel-date-badge {
            background: #1E3A8A;
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 3px 10px;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 0.55rem;
        }

        .hero-carousel-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 20px;
            padding: 3px 10px;
            margin-left: 6px;
        }

        .hero-carousel-status.active  { background: #d1fae5; color: #065f46; }
        .hero-carousel-status.upcoming { background: #fef3c7; color: #92400e; }
        .hero-carousel-status.ended   { background: #f3f4f6; color: #6b7280; }

        .hero-carousel-status .dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: currentColor;
            display: inline-block;
        }

        .hero-carousel-title {
            font-size: 1.12rem;
            font-weight: 700;
            color: #111;
            margin: 0.35rem 0 0.4rem;
            line-height: 1.4;
        }

        .hero-carousel-meta {
            font-size: 0.8rem;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Hero carousel controls (dots + arrows) */
        .hero-carousel-wrap .carousel-indicators {
            position: static;
            margin: 0.9rem 0 0;
            justify-content: center;
            gap: 5px;
        }

        .hero-carousel-wrap .carousel-indicators [data-bs-target] {
            width: 8px; height: 8px;
            border-radius: 50%;
            border: none;
            background: rgba(255,255,255,0.4);
            opacity: 1;
            transition: background 0.3s, width 0.3s;
        }

        .hero-carousel-wrap .carousel-indicators .active {
            background: var(--color-gold);
            width: 22px;
            border-radius: 4px;
        }

        .hero-carousel-wrap .carousel-control-prev,
        .hero-carousel-wrap .carousel-control-next {
            width: 36px; height: 36px;
            background: var(--color-gold);
            border-radius: 50%;
            top: calc(180px / 2);
            transform: translateY(-50%);
            opacity: 1;
        }

        .hero-carousel-wrap .carousel-control-prev { left: -18px; }
        .hero-carousel-wrap .carousel-control-next { right: -18px; }

        .hero-carousel-wrap .carousel-control-prev-icon,
        .hero-carousel-wrap .carousel-control-next-icon {
            filter: brightness(0);
            width: 14px; height: 14px;
        }

        /* Responsive hero */
        @media (max-width: 991px) {
            .hero-inner { flex-direction: column; padding: 48px 0 36px; gap: 2rem; }
            .hero-left, .hero-right { flex: none; max-width: 100%; width: 100%; }
            .hero-left { text-align: center; }
            .hero-buttons { justify-content: center; }
            .hero-right::before { display: none; }
        }

        @media (max-width: 575px) {
            .hero {
                min-height: auto;
            }

            .hero-inner {
                padding: 36px 0 28px;
                gap: 1.5rem;
            }

            .hero-eyebrow {
                font-size: 0.66rem;
                padding: 4px 10px;
                letter-spacing: 0.04em;
            }

            .hero-left h1 {
                font-size: 1.85rem;
                line-height: 1.22;
            }

            .hero-left p {
                font-size: 0.95rem;
                line-height: 1.6;
                margin-bottom: 1.35rem;
            }
        }

        @keyframes slideInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes urgentPulse {
            0%, 100% { border-color: #ef4444; }
            50%       { border-color: rgba(239,68,68,0.3); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }
        @keyframes heroRise {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes softFloat {
            0%, 100% { transform: translate3d(0, 0, 0); }
            50%      { transform: translate3d(-10px, 14px, 0); }
        }
        @keyframes heroGlowDrift {
            from { transform: translate3d(0, 0, 0) scale(1); }
            to   { transform: translate3d(-36px, 24px, 0) scale(1.08); }
        }
        @keyframes underlinePulse {
            0%, 100% { width: 60px; opacity: 1; }
            50%      { width: 86px; opacity: 0.72; }
        }
        @keyframes iconPop {
            0%   { transform: translateY(0) scale(1); }
            45%  { transform: translateY(-5px) scale(1.08); }
            100% { transform: translateY(0) scale(1); }
        }

        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(28px);
            transition:
                opacity 0.7s cubic-bezier(.2,.8,.2,1),
                transform 0.7s cubic-bezier(.2,.8,.2,1);
            transition-delay: var(--reveal-delay, 0ms);
            will-change: opacity, transform;
        }

        .reveal-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-on-scroll.reveal-scale {
            transform: translateY(24px) scale(0.97);
        }

        .reveal-on-scroll.reveal-scale.is-visible {
            transform: translateY(0) scale(1);
        }

        .reveal-on-scroll.is-visible.election-card:hover,
        .reveal-on-scroll.is-visible.feature-card:hover,
        .reveal-on-scroll.is-visible.partylist-card:hover {
            transform: translateY(-10px) scale(1);
        }

        .reveal-on-scroll.is-visible.ann-hero-card:hover {
            transform: translateY(-6px) scale(1.01);
        }

        .landing-navbar {
            transition: box-shadow .25s ease, background-color .25s ease;
        }

        .landing-navbar.navbar-scrolled {
            box-shadow: 0 10px 30px rgba(2, 6, 23, 0.22) !important;
        }

        /* -- Announcement carousel (hero-right) -- */
        .ann-carousel-wrap {
            position: relative;
            padding: 0 52px;
        }
        .ann-indicators {
            position: static;
            margin: 0 0 0.9rem;
            justify-content: center;
            gap: 6px;
        }
        .ann-indicators button {
            width: 8px; height: 8px;
            border-radius: 50%;
            border: none;
            background: rgba(255,255,255,0.3);
            opacity: 1;
            padding: 0;
            transition: background 0.3s, width 0.3s;
        }
        .ann-indicators button.active {
            background: var(--color-gold);
            width: 24px;
            border-radius: 4px;
        }
        .ann-carousel-wrap .carousel-control-prev,
        .ann-carousel-wrap .carousel-control-next {
            width: 42px; height: 42px;
            background: var(--color-gold);
            border-radius: 50%;
            top: calc(50% - 30px);
            transform: translateY(-50%);
            opacity: 1;
        }
        .ann-carousel-wrap .carousel-control-prev { left: 0; }
        .ann-carousel-wrap .carousel-control-next { right: 0; }
        .ann-carousel-wrap .carousel-control-prev-icon,
        .ann-carousel-wrap .carousel-control-next-icon {
            filter: brightness(0);
            width: 14px; height: 14px;
        }
        @media (max-width: 991px) {
            .ann-carousel-wrap { padding: 0 40px; }
        }
        @media (max-width: 768px) {
            .ann-carousel-wrap { padding: 0 36px; }
        }

        @media (max-width: 575px) {
            .ann-carousel-wrap {
                padding: 0;
            }

            .ann-carousel-wrap .carousel-control-prev,
            .ann-carousel-wrap .carousel-control-next {
                width: 34px;
                height: 34px;
                top: 95px;
            }

            .ann-carousel-wrap .carousel-control-prev { left: 8px; }
            .ann-carousel-wrap .carousel-control-next { right: 8px; }
        }

        /* -- Portrait announcement card -- */
        .ann-hero-card {
            border-radius: 1.2rem;
            overflow: hidden;
            background: #0d1a4a;
            box-shadow: 0 16px 48px rgba(0,0,0,0.38);
            position: relative;
            cursor: pointer;
            transition: transform .22s ease, box-shadow .22s ease;
        }
        .ann-hero-card:hover {
            transform: translateY(-6px) scale(1.01);
            box-shadow: 0 22px 60px rgba(0,0,0,0.48);
        }
        .ann-hero-card.ann-urgent {
            animation: urgentPulse 2s ease-in-out infinite;
        }
        .ann-hero-img-area {
            position: relative;
            height: 200px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(160deg, rgba(250,204,21,0.07), rgba(250,204,21,0.02));
        }
        .ann-hero-img-area img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .8s ease;
        }
        .ann-hero-card:hover .ann-hero-img-area img {
            transform: scale(1.06);
        }
        .ann-hero-type-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.72rem;
            font-weight: 800;
            color: #fff;
            border-radius: 8px;
            padding: 5px 13px;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            box-shadow: 0 2px 10px rgba(0,0,0,0.35);
        }
        .ann-hero-info {
            background: #fff;
            padding: 18px 20px 20px;
        }
        .ann-hero-election-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.7rem;
            font-weight: 700;
            background: rgba(30,58,138,0.08);
            color: var(--color-blue);
            border: 1px solid rgba(30,58,138,0.15);
            border-radius: 20px;
            padding: 3px 10px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 8px;
        }
        .ann-hero-title {
            font-size: 1.08rem;
            font-weight: 800;
            color: #0d1a4a;
            line-height: 1.3;
            margin-bottom: 6px;
        }
        .ann-hero-body {
            font-size: 0.84rem;
            color: #475569;
            line-height: 1.6;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            margin-bottom: 10px;
        }
        .ann-hero-date {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.83rem;
            font-weight: 600;
            color: #334155;
        }

        @media (max-width: 575px) {
            .ann-hero-card {
                border-radius: 0.9rem;
            }

            .ann-hero-img-area {
                height: 170px;
            }

            .ann-hero-type-badge {
                top: 10px;
                left: 10px;
                max-width: calc(100% - 20px);
                font-size: 0.64rem;
                padding: 5px 9px;
                letter-spacing: 0.04em;
            }

            .ann-hero-info {
                padding: 15px 16px 17px;
            }

            .ann-hero-title {
                font-size: 1rem;
            }
        }

        /* SECTIONS */
        section {
            padding: 80px 0;
            scroll-margin-top: 82px;
        }

        section h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 3rem;
            text-align: center;
            color: var(--color-blue);
            position: relative;
            padding-bottom: 1.5rem;
        }

        section h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
            animation: underlinePulse 3s ease-in-out infinite;
        }

        /* ELECTIONS SECTION */
        .elections-section {
            background-color: var(--light-bg);
        }

        .election-card {
            background: var(--color-white);
            border: none;
            border-radius: 0.8rem;
            box-shadow: 0 6px 24px rgba(2,6,23,0.06);
            transition: all 0.28s ease;
            height: 100%;
            overflow: hidden;
        }

        .election-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .election-card-header {
            background: var(--color-blue);
            color: var(--color-white);
            padding: 1.5rem;
        }

        .election-card-body {
            padding: 1.5rem;
        }

        .election-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0;
        }

        .election-date {
            font-size: 0.95rem;
            margin: 1rem 0 0.5rem 0;
            color: #555;
        }

        .status-badge {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            border-radius: 0.3rem;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 1rem;
        }

        .status-ongoing {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-upcoming {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .status-closed {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .no-elections {
            text-align: center;
            padding: 3rem;
            color: #666;
            font-size: 1.1rem;
        }

        /* FEATURES SECTION */
        .features-section {
            background: var(--light-bg);
        }

        .feature-card {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 0.8rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .feature-card:hover .feature-icon,
        .step:hover .step-number {
            animation: iconPop .42s ease both;
        }

        .feature-icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 1.25rem;
            background: var(--color-gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: #111;
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--dark-text);
        }

        .feature-description {
            color: #666;
            line-height: 1.7;
        }

        /* ═══════════════════════════════════════
           WINNERS BANNER CAROUSEL SECTION
        ═══════════════════════════════════════ */
        .winners-section {
            background: linear-gradient(135deg, #060d2e 0%, #0f1f55 50%, #1E3A8A 100%);
            padding: 70px 0;
        }

        .winners-section h2 {
            color: #fff !important;
        }
        .winners-section h2::after {
            background: var(--color-gold);
        }

        /* -- Outer wrapper -- */
        .winners-carousel-wrapper {
            position: relative;
        }

        /* -- Banner slide card -- */
        .winner-banner-card {
            border-radius: 1.4rem;
            overflow: hidden;
            position: relative;
            min-height: 420px;
            display: flex;
            background: #0d1a4a;
            box-shadow: 0 20px 60px rgba(0,0,0,0.45);
            cursor: pointer;
        }

        .winner-banner-card:focus-visible {
            outline: 3px solid var(--color-gold);
            outline-offset: 4px;
        }

        /* Left content panel */
        .winner-banner-left {
            flex: 0 0 60%;
            max-width: 60%;
            padding: 2.5rem 2.8rem 2.5rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 0.7rem;
            position: relative;
            z-index: 2;
        }

        /* Right photo panel */
        .winner-banner-right {
            flex: 0 0 40%;
            max-width: 40%;
            position: relative;
            overflow: hidden;
        }

        .winner-banner-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            display: block;
        }

        /* Gradient overlay: photo fades to dark on left edge */
        .winner-banner-right::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, #0d1a4a 0%, rgba(13,26,74,0.35) 40%, transparent 100%);
            pointer-events: none;
        }

        /* Placeholder when no photo */
        .winner-photo-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(160deg, rgba(250,204,21,0.08), rgba(250,204,21,0.02));
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .winner-photo-placeholder i {
            font-size: 7rem;
            color: rgba(250,204,21,0.25);
        }

        /* -- Text elements -- */
        .winner-election-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.75rem;
            font-weight: 700;
            background: rgba(250,204,21,0.14);
            color: var(--color-gold);
            border: 1px solid rgba(250,204,21,0.32);
            border-radius: 20px;
            padding: 3px 12px;
            width: fit-content;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .winner-official-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(90deg, #facc15, #f59e0b);
            border-radius: 8px;
            padding: 4px 14px;
            width: fit-content;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            box-shadow: 0 2px 10px rgba(250,204,21,0.4);
        }

        .winner-position-name {
            font-size: clamp(1.1rem, 2.5vw, 1.45rem);
            font-weight: 700;
            color: var(--color-gold);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin: 0;
            line-height: 1.2;
        }

        .winner-candidate-name {
            font-size: clamp(1.8rem, 4vw, 2.6rem);
            font-weight: 900;
            color: #fff;
            line-height: 1.1;
            margin: 0;
            text-shadow: 0 2px 12px rgba(0,0,0,0.4);
        }

        .winner-party-row {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .winner-party-logo {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--color-gold);
            flex-shrink: 0;
        }

        .winner-party-logo-placeholder {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--color-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #111;
            font-size: 0.95rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .winner-party-label {
            font-size: 0.88rem;
            font-weight: 600;
            color: rgba(255,255,255,0.88);
        }

        .winner-vote-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.78rem;
            font-weight: 700;
            background: rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.75);
            border: 1px solid rgba(255,255,255,0.14);
            border-radius: 20px;
            padding: 3px 12px;
            width: fit-content;
        }

        .winner-divider {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.12);
            margin: 0.1rem 0;
        }

        .winner-platform-label {
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--color-gold);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.15rem;
        }

        .winner-platform-text {
            font-size: 0.88rem;
            color: rgba(255,255,255,0.74);
            line-height: 1.65;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            line-clamp: 3;
            -webkit-box-orient: vertical;
        }

        .winner-detail-photo {
            width: 100%;
            height: 100%;
            min-height: 300px;
            object-fit: cover;
            object-position: top center;
            background: #162351;
            display: block;
        }

        .winner-detail-photo-placeholder {
            height: 100%;
            min-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(160deg, #0d1a4a, #1E3A8A);
            color: rgba(250,204,21,0.35);
            font-size: clamp(3.2rem, 7vh, 5rem);
        }

        .winner-detail-header {
            background: linear-gradient(135deg, #0d1a4a, #1E3A8A);
            color: #fff;
        }

        .winner-detail-header-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(320px, 0.85fr);
            min-height: 300px;
        }

        .winner-detail-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2rem 2.1rem;
        }

        .winner-detail-media {
            position: relative;
            min-height: 300px;
            overflow: hidden;
            background: #162351;
        }

        .winner-detail-media::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: 1;
            background: linear-gradient(to right, #1d347e 0%, rgba(29,52,126,.38) 38%, transparent 72%);
            pointer-events: none;
        }

        .winner-detail-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border-radius: 999px;
            padding: 5px 11px;
            background: rgba(250,204,21,0.14);
            color: var(--color-gold);
            border: 1px solid rgba(250,204,21,0.28);
            font-size: 0.76rem;
            font-weight: 700;
        }

        .winner-detail-section {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 14px 16px;
            background: #f8fafc;
        }

        .winner-detail-section-title {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 7px;
            color: var(--color-blue);
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .winner-detail-copy {
            color: #334155;
            line-height: 1.7;
            white-space: pre-line;
            margin: 0;
        }

        .winner-detail-meta-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,.15);
            color: #fff;
            font-size: .72rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
        }

        .winner-profile-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.25fr) minmax(360px, .95fr);
            gap: 16px;
            align-items: start;
        }

        .winner-profile-stack {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .winner-profile-card {
            background: #fff;
            border-radius: 14px;
            padding: 16px 18px;
            border: 1px solid #e2e8f0;
        }

        .winner-profile-card-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 14px;
            font-size: .94rem;
            border-bottom: 2px solid #eff6ff;
            padding-bottom: 8px;
        }

        .winner-profile-card-title i {
            color: var(--color-blue);
        }

        .winner-profile-platform-item {
            padding-bottom: 15px;
            margin-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .winner-profile-platform-item:last-child {
            padding-bottom: 0;
            margin-bottom: 0;
            border-bottom: 0;
        }

        .winner-profile-platform-title {
            font-weight: 800;
            color: var(--color-blue);
            font-size: .9rem;
            margin-bottom: 5px;
        }

        .winner-profile-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .winner-profile-list li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-bottom: 10px;
            font-size: .87rem;
            color: #475569;
            line-height: 1.55;
        }

        .winner-profile-list li:last-child {
            margin-bottom: 0;
        }

        .winner-profile-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--color-blue);
            flex-shrink: 0;
            margin-top: 7px;
        }

        .winner-profile-quote {
            background: var(--color-blue);
            border-radius: 14px;
            padding: 16px 18px;
            color: #fff;
        }

        .winner-profile-quote i {
            font-size: 1.6rem;
            opacity: .38;
            display: block;
            margin-bottom: 6px;
        }

        .winner-profile-quote p {
            color: #fff !important;
            font-size: .88rem;
            line-height: 1.8;
            margin: 0 0 12px;
            font-style: italic;
        }

        @media (max-width: 991px) {
            .winner-profile-grid {
                grid-template-columns: 1fr;
            }

            .winner-profile-card {
                padding: 14px 15px;
            }

            .winner-detail-header-layout {
                grid-template-columns: 1fr;
            }

            .winner-detail-media {
                order: -1;
                min-height: 220px;
            }

            .winner-detail-photo,
            .winner-detail-photo-placeholder {
                min-height: 220px;
            }

            .winner-detail-info {
                padding: 1.25rem 1.1rem;
            }

            .winner-detail-media::before {
                background: linear-gradient(to top, #1d347e 0%, rgba(29,52,126,.18) 44%, transparent 78%);
            }
        }

        #landingWinnerModal .modal-dialog {
            max-width: min(1540px, calc(100vw - 24px));
            margin-top: 10px;
            margin-bottom: 10px;
        }

        #landingWinnerModal .modal-content {
            max-height: calc(100vh - 20px);
        }

        #landingWinnerModal .modal-body {
            max-height: 58vh;
            overflow-y: auto;
            padding: 1.35rem 1.6rem !important;
        }

        #landingWinnerModal .winner-detail-pill {
            padding: 4px 10px;
            font-size: .72rem;
        }

        #landingWinnerName {
            font-size: clamp(1.55rem, 2.2vw, 2.15rem);
        }

        #landingWinnerPosition {
            font-size: clamp(1rem, 1.25vw, 1.25rem);
        }

        @media (max-width: 768px) {
            #landingWinnerModal {
                overflow-y: auto;
            }

            #landingWinnerModal .modal-dialog {
                max-width: calc(100vw - 14px);
                margin: 7px auto;
                min-height: auto;
                display: block;
            }

            #landingWinnerModal .modal-content {
                max-height: none;
                overflow: visible;
            }

            #landingWinnerModal .modal-body {
                max-height: none;
                overflow-y: visible;
                padding: 0.85rem !important;
            }

            .winner-detail-header-layout {
                min-height: auto;
            }

            .winner-detail-media {
                min-height: 170px;
            }

            .winner-detail-photo,
            .winner-detail-photo-placeholder {
                min-height: 170px;
                max-height: 210px;
            }

            .winner-detail-info {
                padding: 1rem 1rem 1.05rem;
            }

            #landingWinnerName {
                font-size: 1.55rem;
                line-height: 1.12;
            }

            #landingWinnerPosition {
                font-size: 1rem;
            }

            #landingWinnerElection {
                font-size: .86rem !important;
            }

            #landingWinnerMeta {
                gap: 0.45rem !important;
            }

            .winner-detail-meta-chip {
                max-width: 100%;
                white-space: normal;
                line-height: 1.25;
                font-size: .68rem;
                padding: 4px 9px;
            }

            .winner-detail-pill {
                font-size: .68rem;
            }

            .winner-profile-grid,
            .winner-profile-stack {
                gap: 0.75rem;
            }

            .winner-profile-card {
                border-radius: 12px;
                padding: 12px 13px;
            }

            .winner-profile-card-title {
                font-size: .86rem;
                margin-bottom: 10px;
                padding-bottom: 7px;
            }

            .winner-detail-copy,
            .winner-profile-list li {
                font-size: .9rem;
                line-height: 1.6;
            }

            .winner-profile-quote {
                padding: 14px 15px;
                border-radius: 12px;
            }

        }

        /* Slide indicators */
        .winners-indicators {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-top: 1.5rem;
        }

        .winners-indicators button {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            border: none;
            background: rgba(255,255,255,0.3);
            padding: 0;
            transition: background 0.3s, width 0.3s;
        }

        .winners-indicators button.active {
            background: var(--color-gold);
            width: 24px;
            border-radius: 4px;
        }

        /* Carousel nav arrows */
        .winners-carousel-wrapper .carousel-control-prev,
        .winners-carousel-wrapper .carousel-control-next {
            width: 46px;
            height: 46px;
            background: var(--color-gold);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 1;
        }

        .winners-carousel-wrapper .carousel-control-prev { left: -62px; }
        .winners-carousel-wrapper .carousel-control-next { right: -62px; }

        .winners-carousel-wrapper .carousel-control-prev-icon,
        .winners-carousel-wrapper .carousel-control-next-icon {
            filter: brightness(0);
        }

        @media (max-width: 992px) {
            .winner-banner-left { padding: 1.8rem 1.6rem; }
            .winners-carousel-wrapper .carousel-control-prev { left: -46px; }
            .winners-carousel-wrapper .carousel-control-next { right: -46px; }
        }

        @media (max-width: 768px) {
            .winners-section {
                padding: 52px 0;
            }

            .winners-section h2 {
                font-size: 1.75rem;
                margin-bottom: 1.6rem;
            }

            .winners-carousel-wrapper {
                padding-left: 0 !important;
                padding-right: 0 !important;
            }

            .winner-banner-card {
                flex-direction: column-reverse;
                min-height: auto;
                border-radius: 1rem;
            }
            .winner-banner-left,
            .winner-banner-right {
                flex: none;
                max-width: 100%;
                width: 100%;
            }
            .winner-banner-right {
                height: 260px;
                background: #162351;
            }

            .winner-banner-right img {
                height: 100%;
                object-fit: cover;
                object-position: top center;
            }

            .winner-banner-right::after {
                background: linear-gradient(to top, rgba(13,26,74,0.62) 0%, rgba(13,26,74,0.12) 44%, transparent 100%);
            }

            .winner-banner-left {
                padding: 1.35rem 1.25rem 1.55rem;
                justify-content: flex-start;
                gap: 0.65rem;
            }

            .winner-election-tag,
            .winner-official-badge {
                font-size: 0.68rem;
                max-width: 100%;
                line-height: 1.35;
            }

            .winner-position-name {
                font-size: 1.05rem;
                line-height: 1.25;
                word-break: break-word;
            }

            .winner-candidate-name {
                font-size: 1.75rem;
                line-height: 1.15;
                word-break: break-word;
            }

            .winner-party-row {
                align-items: flex-start;
                flex-wrap: wrap;
            }

            .winner-vote-badge {
                margin-left: 0;
            }

            .winner-platform-text {
                -webkit-line-clamp: unset;
                line-clamp: unset;
                display: block;
                margin-bottom: 0;
            }

            .winners-carousel-wrapper .carousel-control-prev,
            .winners-carousel-wrapper .carousel-control-next {
                width: 36px;
                height: 36px;
                top: 130px;
            }
            .winners-carousel-wrapper .carousel-control-prev { left: 10px; }
            .winners-carousel-wrapper .carousel-control-next { right: 10px; }
        }

        @media (max-width: 420px) {
            .winner-banner-right {
                height: 230px;
            }

            .winner-banner-left {
                padding: 1.2rem 1rem 1.35rem;
            }

            .winner-candidate-name {
                font-size: 1.55rem;
            }

            .winners-carousel-wrapper .carousel-control-prev,
            .winners-carousel-wrapper .carousel-control-next {
                top: 115px;
            }
        }

        /* PARTYLIST CAROUSEL SECTION */
        .partylist-carousel-section {
            background-color: var(--color-white);
        }

        .partylist-carousel-wrapper {
            position: relative;
        }

        .carousel-inner {
            background: transparent;
        }

        .partylist-carousel-item {
            min-height: 400px;
        }

        /* PARTYLIST CARD */
        .partylist-card {
            background: var(--color-white);
            border: 1px solid #e5e7eb;
            border-radius: 0.8rem;
            box-shadow: 0 2px 12px rgba(30, 58, 138, 0.08);
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .partylist-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 12px 24px rgba(30, 58, 138, 0.12);
            border-color: var(--color-gold);
        }

        /* PARTYLIST LOGO CONTAINER */
        .partylist-logo-container {
            background: linear-gradient(135deg, #f0f4f8, #e2e8f0);
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .partylist-logo-container::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('data:image/svg+xml,<svg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg"><path d="M0 0h40v40H0z" fill="%23ffffff" fill-opacity="0.03"/></svg>');
            pointer-events: none;
        }

        .partylist-logo {
            max-width: 100%;
            max-height: 140px;
            width: auto;
            height: auto;
            object-fit: contain;
            z-index: 1;
        }

        .no-logo {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--color-gold), #f59e0b);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            z-index: 1;
        }

        /* PARTYLIST CARD BODY */
        .partylist-card-body {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .partylist-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--color-blue);
            margin: 0 0 1rem 0;
            line-height: 1.4;
        }

        .partylist-description {
            font-size: 0.95rem;
            color: #555;
            line-height: 1.6;
            margin: 0 0 1.25rem 0;
            flex-grow: 1;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .partylist-btn-view {
            background-color: var(--color-gold);
            color: #111;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 0.4rem;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            align-self: flex-start;
        }

        .partylist-btn-view:hover {
            background-color: #e6b80f;
            transform: translateX(4px);
            box-shadow: 0 4px 12px rgba(250, 204, 21, 0.4);
            color: #111;
        }

        .partylist-btn-view:active {
            transform: translateX(2px);
        }

        /* CAROUSEL CONTROLS */
        .carousel-control-prev,
        .carousel-control-next {
            width: 50px;
            height: 50px;
            background-color: var(--color-gold);
            border: none;
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.9;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            opacity: 1;
            background-color: #e6b80f;
            box-shadow: 0 6px 20px rgba(250, 204, 21, 0.4);
        }

        .carousel-control-prev {
            left: -70px;
        }

        .carousel-control-next {
            right: -70px;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            filter: brightness(0);
        }

        /* NO PARTYLISTS MESSAGE */
        .no-partylists {
            text-align: center;
            padding: 4rem 2rem;
            color: #666;
            font-size: 1.1rem;
        }

        .no-partylists i {
            font-size: 3.5rem;
            color: var(--color-gold);
            opacity: 0.6;
            margin-bottom: 1rem;
        }

        /* RESPONSIVE CAROUSEL ADJUSTMENTS */
        @media (max-width: 992px) {
            .carousel-control-prev {
                left: -50px;
            }

            .carousel-control-next {
                right: -50px;
            }
        }

        @media (max-width: 768px) {
            .partylist-card {
                margin: 1rem auto;
                max-width: 400px;
            }

            .carousel-control-prev,
            .carousel-control-next {
                width: 40px;
                height: 40px;
                top: calc(50% + 60px);
            }

            .carousel-control-prev {
                left: calc(50% - 100px);
            }

            .carousel-control-next {
                right: calc(50% - 100px);
            }

            .partylist-name {
                font-size: 1.1rem;
            }

            .partylist-description {
                font-size: 0.9rem;
            }
        }

        /* HOW IT WORKS SECTION */
        .how-it-works {
            background-color: white;
        }

        .steps-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 2rem;
            position: relative;
        }

        .step {
            flex: 1;
            text-align: center;
            position: relative;
        }

        .step-number {
            width: 60px;
            height: 60px;
            background: var(--color-gold);
            color: #111;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0 auto 1.5rem;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }

        .step-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--dark-text);
        }

        .step-description {
            color: #666;
            line-height: 1.7;
            font-size: 0.95rem;
        }

        .step::after {
            content: '';
            position: absolute;
            top: 30px;
            left: calc(100% + 1rem);
            width: 2rem;
            height: 2px;
            background: var(--accent-color);
        }

        .step:last-child::after {
            display: none;
        }

        @media (max-width: 768px) {
            .steps-container {
                flex-direction: column;
                gap: 2rem;
            }

            .step::after {
                display: none;
            }

            .step::before {
                content: '↓';
                position: absolute;
                bottom: -2rem;
                left: 50%;
                transform: translateX(-50%);
                font-size: 1.5rem;
                color: var(--accent-color);
            }

            .step:last-child::before {
                display: none;
            }
        }

        /* CTA SECTION */
        .cta-section {
            background: linear-gradient(135deg, var(--color-blue), var(--color-blue-2));
            color: var(--color-white);
            text-align: center;
            padding: 80px 0;
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--color-white) !important;
        }

        .cta-description {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
            color: rgba(255,255,255,0.94) !important;
        }

        .btn-cta {
            background-color: var(--color-white);
            color: var(--color-blue);
            padding: 0.75rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 0.5rem;
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-cta:hover {
            background-color: var(--color-gold);
            transform: translateY(-3px);
            box-shadow: 0 8px 26px rgba(2,6,23,0.12);
            color: #111;
        }

        /* FOOTER */
        footer {
            background-color: var(--color-blue);
            color: var(--color-white);
            padding: 3rem 0 1rem;
            margin-top: 0;
        }

        .footer-content {
            margin-bottom: 2rem;
        }

        .footer-brand {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--color-white);
        }

        .footer-description {
            font-size: 0.95rem;
            color: rgba(255,255,255,0.86) !important;
            line-height: 1.6;
        }

        .footer-description a {
            color: rgba(255,255,255,0.88) !important;
        }

        .footer-description a:hover {
            color: var(--color-gold) !important;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 2rem;
            text-align: center;
            font-size: 0.9rem;
            color: rgba(255,255,255,0.78);
        }

        .footer-bottom p {
            color: rgba(255,255,255,0.78) !important;
            margin-bottom: 0;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 0.82rem;
                max-width: calc(100vw - 104px);
                margin-left: 0 !important;
                gap: 0.55rem !important;
            }

            .nav-link {
                margin-left: 0;
                margin-top: 0.5rem;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .btn-hero {
                width: 100%;
            }

            section h2 {
                font-size: 1.8rem;
            }

            .cta-title {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 420px) {
            .navbar-brand {
                font-size: 0.74rem;
                line-height: 1.15;
            }

            .navbar-brand .logo-wrap {
                width: 36px;
                height: 36px;
            }

            .navbar-brand .logo-wrap img {
                width: 32px;
                height: 32px;
            }

            .brand-title {
                max-width: 210px;
            }
        }

        /* SMOOTH SCROLL */
        html {
            scroll-behavior: smooth;
        }

        /* Navbar link hover (gold highlight) */
        .navbar .nav-link:hover {
            color: var(--color-gold) !important;
        }

        /* Ensure navbar text/brand are visible on blue background */
        .navbar .nav-link {
            color: rgba(255,255,255,0.92) !important;
        }

        .navbar-brand {
            color: var(--color-white) !important;
            max-width: min(820px, 70vw);
            white-space: normal;
            line-height: 1.2;
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-weight: 600;
            font-size: 1.1rem;
        }

        /* Logo wrapper: circular white badge slightly smaller than the logo */
        .navbar-brand .logo-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--color-white);
            padding: 2px;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .navbar-brand .logo-wrap img {
            height: 40px;
            width: 40px;
            display: block;
            object-fit: contain;
            border-radius: 50%;
        }

        /* Add spacing on the right so nav items aren't flush to the edge */
        .navbar .navbar-nav {
            margin-right: 1.5rem;
        }

        @media (max-width: 991px) {
            .navbar .navbar-collapse {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: var(--color-blue);
                padding: 0.45rem 1rem 0.75rem;
                box-shadow: 0 14px 28px rgba(2, 6, 23, 0.18);
                z-index: 1030;
            }

            .navbar .navbar-nav {
                margin-right: 0;
            }

            .navbar .nav-link {
                margin: 0;
                padding: 0.55rem 0.25rem;
            }

            .navbar .nav-item:last-child .nav-link {
                display: inline-flex;
                align-items: center;
                width: auto;
                padding-top: 0.45rem !important;
                padding-bottom: 0.2rem !important;
            }
        }

        @media (max-width: 768px) {
            .landing-navbar .container-fluid {
                padding-inline: 0.85rem;
            }

            .navbar-brand {
                font-size: 0.82rem;
                max-width: calc(100vw - 104px);
                gap: 0.55rem;
            }
        }

        @media (max-width: 420px) {
            .navbar-brand {
                font-size: 0.74rem;
                line-height: 1.15;
            }

            .navbar-brand .logo-wrap {
                width: 36px;
                height: 36px;
            }

            .navbar-brand .logo-wrap img {
                width: 32px;
                height: 32px;
            }

            .brand-title {
                max-width: 210px;
            }
        }

        /* Headings and body text */
        body, p, .feature-description, .election-date {
            color: var(--dark-text);
        }

        h1, h2, h3, h4, h5 {
            color: var(--color-blue);
        }

        .hero h1,
        .hero p,
        .cta-section h2,
        .cta-section p,
        footer,
        footer p {
            color: var(--color-white) !important;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }

            .reveal-on-scroll,
            .landing-motion-ready .hero-eyebrow,
            .landing-motion-ready .hero-left h1,
            .landing-motion-ready .hero-left p,
            .landing-motion-ready .hero-buttons,
            .landing-motion-ready .hero-right {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm landing-navbar" style="background-color: var(--color-blue);">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url() ?>">
                 <span class="logo-wrap" aria-hidden="true">
                    <img src="<?= base_url('assets/images/logo.png') ?>" alt="Logo">
                 </span>
                 <span class="brand-title">AGUSAN DEL SUR STATE UNIVERSITY ELECTION SYSTEM</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <?php if (!empty($winners ?? [])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="#winners">Winners</a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="#elections">Elections</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#partylists">Partylists</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('selectRole') ?>" style="padding: 0.5rem 0.75rem;">
                            <i class="bi bi-person-circle" style="font-size: 1.3rem; color: var(--color-gold);"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-inner">

                <!-- -- LEFT: Text -- -->
                <div class="hero-left">
                    <div class="hero-eyebrow">
                        <i class="bi bi-stars"></i> AI-Powered Election System
                    </div>
                    <h1>Secure and <span>Transparent</span><br>Student Elections</h1>
                    <p>Development of an AI-Powered Web-Based Student Election and Voting Management System for Department and School-Level Positions at Agusan del Sur State University (ADSSU).</p>
                    <div class="hero-buttons">
                       <a href="<?= site_url('auth/selectRole') ?>" class="btn btn-hero btn-hero-primary">
    <i class="bi bi-check-circle me-1"></i> Vote Now
</a>
                        <button class="btn btn-hero btn-hero-secondary" onclick="document.getElementById('elections').scrollIntoView({behavior:'smooth'})">
                            <i class="bi bi-calendar-event me-1"></i> View Elections
                        </button>
                    </div>
                </div>

                <!-- -- RIGHT: Announcements carousel -- -->
                <div class="hero-right">
                    <?php
                    use App\Models\AnnouncementModel as AnnModel;
                    $announcements = $announcements ?? [];
                    $annTypeColors = ['filing_candidacy'=>'#3b82f6','campaign_period'=>'#8b5cf6','election_day'=>'#10b981','results'=>'#f59e0b','general'=>'#6b7280','urgent'=>'#ef4444'];
                    $annTypeIcons  = ['filing_candidacy'=>'bi-clipboard2-check','campaign_period'=>'bi-megaphone','election_day'=>'bi-ballot','results'=>'bi-trophy','general'=>'bi-bell','urgent'=>'bi-exclamation-triangle'];
                    ?>

                    <div class="ann-carousel-wrap">

                        <!-- Dot indicators -->
                        <?php if (count($announcements) > 1): ?>
                        <div class="carousel-indicators ann-indicators">
                            <?php foreach ($announcements as $ai => $__): ?>
                                <button type="button" data-bs-target="#annCarousel"
                                        data-bs-slide-to="<?= $ai ?>"
                                        class="<?= $ai === 0 ? 'active' : '' ?>"
                                        aria-label="Slide <?= $ai + 1 ?>"></button>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <div id="annCarousel" class="carousel slide"
                             data-bs-ride="<?= count($announcements) > 1 ? 'carousel' : 'false' ?>"
                             data-bs-interval="5000">
                            <div class="carousel-inner">

                            <?php if (empty($announcements)): ?>
                                <div class="carousel-item active">
                                    <div class="ann-hero-card">
                                        <div class="ann-hero-img-area">
                                            <i class="bi bi-bell-slash" style="font-size:5rem;color:rgba(250,204,21,0.2);"></i>
                                        </div>
                                        <div class="ann-hero-info">
                                            <div class="ann-hero-title">No announcements yet.</div>
                                            <p class="ann-hero-body">Check back soon for upcoming events.</p>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <?php foreach ($announcements as $ai => $ann):
                                    $annColor = $annTypeColors[$ann['type']] ?? '#6b7280';
                                    $annIcon  = $annTypeIcons[$ann['type']]  ?? 'bi-bell';
                                    $isUrgent = $ann['type'] === 'urgent';
                                ?>
                                <div class="carousel-item <?= $ai === 0 ? 'active' : '' ?>">
                                    <div class="ann-hero-card<?= $isUrgent ? ' ann-urgent' : '' ?>"
                                         onclick="openAnnLandingModal(<?= (int)$ann['id'] ?>)"
                                         role="button" tabindex="0"
                                         onkeydown="if(event.key==='Enter') openAnnLandingModal(<?= (int)$ann['id'] ?>)">

                                        <!-- Top: cover image or icon placeholder -->
                                        <div class="ann-hero-img-area">
                                            <?php if (!empty($ann['cover_image'])): ?>
                                                <img src="<?= base_url('img/announcement/' . (int)$ann['id']) ?>" alt="<?= esc((string)$ann['title']) ?>">
                                            <?php else: ?>
                                                <i class="bi <?= $annIcon ?>" style="font-size:5.5rem;color:rgba(250,204,21,0.22);"></i>
                                            <?php endif; ?>
                                            <!-- Type badge overlaid top-left -->
                                            <div class="ann-hero-type-badge" style="background:linear-gradient(90deg,<?= $annColor ?>,<?= $annColor ?>cc);">
                                                <i class="bi <?= $annIcon ?>"></i>
                                                <?= esc(AnnModel::typeLabel($ann['type'])) ?>
                                            </div>
                                        </div>

                                        <!-- Bottom: white info panel -->
                                        <div class="ann-hero-info">
                                            <div class="ann-hero-title"><?= esc((string)$ann['title']) ?></div>
                                            <?php if (!empty($ann['body'])): ?>
                                            <p class="ann-hero-body"><?= esc((string)$ann['body']) ?></p>
                                            <?php endif; ?>
                                            <?php if (!empty($ann['event_date'])): ?>
                                            <div class="ann-hero-date">
                                                <i class="bi bi-calendar2" style="color:<?= $annColor ?>;"></i>
                                                <?= esc(date('M d, Y', strtotime($ann['event_date']))) ?>
                                                <?php if (!empty($ann['event_end_date']) && $ann['event_end_date'] !== $ann['event_date']): ?>
                                                &ndash; <?= esc(date('M d, Y', strtotime($ann['event_end_date']))) ?>
                                                <?php endif; ?>
                                            </div>
                                            <?php endif; ?>
                                        </div><!-- /.ann-hero-info -->

                                    </div><!-- /.ann-hero-card -->
                                </div><!-- /.carousel-item -->
                                <?php endforeach; ?>
                            <?php endif; ?>

                            </div><!-- /.carousel-inner -->

                            <!-- Arrow controls -->
                            <?php if (count($announcements) > 1): ?>
                            <button class="carousel-control-prev" type="button"
                                    data-bs-target="#annCarousel" data-bs-slide="prev" aria-label="Previous">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            </button>
                            <button class="carousel-control-next" type="button"
                                    data-bs-target="#annCarousel" data-bs-slide="next" aria-label="Next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            </button>
                            <?php endif; ?>

                        </div><!-- /#annCarousel -->

                    </div><!-- /.ann-carousel-wrap -->
                </div><!-- /.hero-right -->

            </div><!-- /.hero-inner -->
        </div><!-- /.container -->
    </section>

    <!-- WINNERS SHOWCASE CAROUSEL -->
    <?php $winners = $winners ?? []; ?>
    <?php if (!empty($winners)): ?>
    <section class="winners-section" id="winners">
        <div class="container">

            <h2 style="color:#fff; text-align:center;">
                <i class="bi bi-trophy-fill me-2" style="color:var(--color-gold);"></i>
                Official Election Winners
            </h2>
            <p style="color:rgba(255,255,255,0.65); text-align:center; margin-bottom:2.5rem; font-size:.93rem;">
                Congratulations to all the elected officials
            </p>

            <div class="winners-carousel-wrapper px-5">
                <?php $winnerSlides = $winnerSlides ?? []; ?>
                <div id="winnersCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000">

                    <!-- Dot indicators -->
                    <?php if (count($winnerSlides) > 1): ?>
                    <div class="carousel-indicators winners-indicators">
                        <?php foreach ($winnerSlides as $si => $__): ?>
                            <button type="button"
                                    data-bs-target="#winnersCarousel"
                                    data-bs-slide-to="<?= $si; ?>"
                                    class="<?= $si === 0 ? 'active' : ''; ?>"
                                    aria-label="Slide <?= $si + 1; ?>"></button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <div class="carousel-inner">
                        <?php foreach ($winnerSlides as $si => $slide): ?>
                        <div class="carousel-item <?= $si === 0 ? 'active' : ''; ?>">
                            <div class="winner-banner-card"
                                 role="button"
                                 tabindex="0"
                                 onclick="openWinnerLandingModal(<?= (int)$slide['candidate_id']; ?>)"
                                 onkeydown="if(event.key==='Enter' || event.key===' ') { event.preventDefault(); openWinnerLandingModal(<?= (int)$slide['candidate_id']; ?>); }">

                                <!-- -- LEFT: Text content -- -->
                                <div class="winner-banner-left">

                                    <!-- Election tag -->
                                    <div class="winner-election-tag">
                                        <i class="bi bi-calendar-event"></i>
                                        <?= esc((string)($slide['election_title'] ?? 'Election')); ?>
                                    </div>

                                    <!-- Official Winner badge -->
                                    <div class="winner-official-badge">
                                        <i class="bi bi-trophy-fill"></i> Official Winner
                                    </div>

                                    <!-- Position -->
                                    <p class="winner-position-name">
                                        <?= esc((string)$slide['position_name']); ?>
                                    </p>

                                    <!-- Candidate name (big) -->
                                    <h3 class="winner-candidate-name">
                                        <?= esc((string)$slide['candidate_name']); ?>
                                    </h3>

                                    <!-- Partylist -->
                                    <div class="winner-party-row">
                                        <?php
                                        $plLogo = (string)($slide['partylist_logo'] ?? '');
                                        if ($plLogo):
                                        ?>
                                            <img src="<?= base_url('img/partylist/' . (int)$slide['partylist_id']) ?>" class="winner-party-logo" alt="Party logo">
                                        <?php else: ?>
                                            <div class="winner-party-logo-placeholder">
                                                <?= mb_strtoupper(mb_substr((string)($slide['partylist_name'] ?? 'P'), 0, 1)); ?>
                                            </div>
                                        <?php endif; ?>
                                        <span class="winner-party-label">
                                            <?= esc((string)($slide['partylist_name'] ?? '')); ?>
                                        </span>
                                        <span class="winner-vote-badge">
                                            <i class="bi bi-check2-circle"></i>
                                            <?= number_format((int)($slide['vote_count'] ?? 0)); ?> votes
                                        </span>
                                    </div>

                                    <hr class="winner-divider">

                                    <!-- Platform summary -->
                                    <?php
                                    $platform = trim((string)($slide['platform_summary'] ?? ''));
                                    $bio      = trim((string)($slide['bio']             ?? ''));
                                    $goals    = trim((string)($slide['goals']           ?? ''));
                                    $advocacy = trim((string)($slide['advocacy_areas']  ?? ''));
                                    $showText = $platform ?: $bio ?: $goals ?: $advocacy;
                                    ?>
                                    <?php if ($showText): ?>
                                        <div>
                                            <div class="winner-platform-label">
                                                <i class="bi bi-journal-text me-1"></i>Platform
                                            </div>
                                            <p class="winner-platform-text"><?= esc($showText); ?></p>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($advocacy && $advocacy !== $showText): ?>
                                        <div>
                                            <div class="winner-platform-label">
                                                <i class="bi bi-heart me-1"></i>Advocacy
                                            </div>
                                            <p class="winner-platform-text"><?= esc($advocacy); ?></p>
                                        </div>
                                    <?php endif; ?>

                                </div><!-- /.winner-banner-left -->

                                <!-- -- RIGHT: Candidate photo -- -->
                                <div class="winner-banner-right">
                                    <?php
                                    $cPhoto = (string)($slide['candidate_photo'] ?? '');
                                    if ($cPhoto):
                                    ?>
                                        <img src="<?= base_url('img/candidate/' . (int)$slide['candidate_id']) ?>"
                                             alt="<?= esc((string)$slide['candidate_name']); ?>">
                                    <?php else: ?>
                                        <div class="winner-photo-placeholder">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                    <?php endif; ?>
                                </div><!-- /.winner-banner-right -->

                            </div><!-- /.winner-banner-card -->
                        </div><!-- /.carousel-item -->
                        <?php endforeach; ?>
                    </div><!-- /.carousel-inner -->

                    <!-- Arrow controls -->
                    <?php if (count($winnerSlides) > 1): ?>
                    <button class="carousel-control-prev" type="button"
                            data-bs-target="#winnersCarousel" data-bs-slide="prev" aria-label="Previous">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button"
                            data-bs-target="#winnersCarousel" data-bs-slide="next" aria-label="Next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                    <?php endif; ?>

                </div><!-- /#winnersCarousel -->
            </div><!-- /.winners-carousel-wrapper -->

        </div><!-- /.container -->
    </section>
    <?php endif; ?>

    <!-- ACTIVE ELECTIONS SECTION -->
    <section class="elections-section" id="elections">
        <div class="container">
            <h2>Active Elections</h2>

            <?php if (!empty($elections)): ?>
                <div class="row">
                    <?php foreach ($elections as $election): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <?php
                                $electionId = isset($election['id']) ? $election['id'] : '';
                                $redirectTarget = 'selectRole?election=' . rawurlencode($electionId);
                                $href = session()->get('user_id') ? base_url($redirectTarget) : base_url('auth/login?redirect=' . rawurlencode($redirectTarget));
                            ?>
                            <a href="<?= $href ?>" class="card election-card text-decoration-none text-reset">
                                <div class="election-card-header">
                                    <h5 class="election-title"><?= htmlspecialchars($election['title']) ?></h5>
                                </div>
                                <div class="election-card-body">
                                    <p class="election-date">
                                        <i class="bi bi-calendar"></i>
                                        <?= date('M d, Y', strtotime($election['start_date'])) ?> - 
                                        <?= date('M d, Y', strtotime($election['end_date'])) ?>
                                    </p>
                                    <p class="text-muted"><?= htmlspecialchars($election['description']) ?></p>
                                    
                                    <?php
                                        $nowTs = time();
                                        $startValue = (string) ($election['start_date'] ?? '');
                                        $endValue = (string) ($election['end_date'] ?? '');
                                        $startTs = $startValue !== '' ? strtotime(\App\Models\ElectionModel::normalizeStartDateTime($startValue)) : false;
                                        $endTs = $endValue !== '' ? strtotime(\App\Models\ElectionModel::normalizeEndDateTime($endValue)) : false;
                                        $status = (string) ($election['status'] ?? 'draft');
                                        $isClosed = in_array($status, ['ended', 'closed', 'cancelled'], true)
                                            || ($endTs !== false && $endTs < $nowTs);
                                        $isUpcoming = !$isClosed && ($status === 'draft' || ($startTs !== false && $startTs > $nowTs));
                                        $isOngoing = !$isClosed && !$isUpcoming && $status === 'active';
                                    ?>
                                    <?php if ($isOngoing): ?>
                                        <span class="status-badge status-ongoing">
                                            <i class="bi bi-check-circle-fill"></i> Ongoing
                                        </span>
                                    <?php elseif ($isUpcoming): ?>
                                        <span class="status-badge status-upcoming">
                                            <i class="bi bi-clock"></i> Upcoming
                                        </span>
                                    <?php else: ?>
                                        <span class="status-badge status-closed">
                                            <i class="bi bi-x-circle-fill"></i> Closed
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-elections">
                    <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.5;"></i>
                    <p style="margin-top: 1rem;">No active elections at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- PARTYLIST CAROUSEL SECTION -->
    <section class="partylist-carousel-section" id="partylists">
        <div class="container">
            <h2>Participating Partylists</h2>

            <?php if (!empty($partylists)): ?>
                <!-- Carousel Container with padding for controls -->
                <div class="partylist-carousel-wrapper px-5">
                    <!-- Bootstrap Carousel -->
                    <div id="partylistCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php
                            // Group partylists into slides (3 per slide on desktop, 2 on tablet, 1 on mobile)
                            $itemsPerSlide = 3;
                            $slides = array_chunk($partylists, $itemsPerSlide);
                            
                            foreach ($slides as $slideIndex => $slideItems):
                            ?>
                                <div class="carousel-item partylist-carousel-item <?= $slideIndex === 0 ? 'active' : '' ?>">
                                    <div class="row g-4">
                                        <?php foreach ($slideItems as $party): ?>
                                            <div class="col-lg-4 col-md-6 col-12 d-flex justify-content-center">
                                                <!-- PARTYLIST CARD -->
                                                <div class="partylist-card">
                                                    <!-- PARTYLIST LOGO -->
                                                    <div class="partylist-logo-container">
                                                        <?php if (!empty($party['logo']) && file_exists(FCPATH . $party['logo'])): ?>
                                                            <img src="<?= base_url('img/partylist/' . (int)$party['id']) ?>" alt="<?= htmlspecialchars($party['name']) ?>" class="partylist-logo">
                                                        <?php else: ?>
                                                            <div class="no-logo">
                                                                <i class="bi bi-people-fill"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>

                                                    <!-- PARTYLIST INFO -->
                                                    <div class="partylist-card-body">
                                                        <h5 class="partylist-name"><?= htmlspecialchars($party['name']) ?></h5>
                                                        
                                                        <p class="partylist-description">
                                                            <?= htmlspecialchars($party['description']) ?>
                                                        </p>

                                                        <!-- VIEW CANDIDATES BUTTON -->
                                                        <a href="<?= base_url('candidates?party_id=' . rawurlencode($party['id'])) ?>" class="partylist-btn-view">
                                                            <i class="bi bi-people"></i> View Candidates
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- CAROUSEL CONTROLS -->
                        <?php if (count($slides) > 1): ?>
                            <button class="carousel-control-prev" type="button" data-bs-target="#partylistCarousel" data-bs-slide="prev" aria-label="Previous partylist">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#partylistCarousel" data-bs-slide="next" aria-label="Next partylist">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <!-- NO PARTYLISTS MESSAGE -->
                <div class="no-partylists">
                    <i class="bi bi-inbox"></i>
                    <p style="margin-top: 1rem;">No partylists available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="features-section" id="features">
        <div class="container">
            <h2>Why Choose Our System?</h2>
            <div class="row">
                <!-- Feature 1 -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h5 class="feature-title">Secure Voting</h5>
                        <p class="feature-description">OTP-based authentication and encrypted vote storage ensure your vote is secure and protected.</p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-lightning"></i>
                        </div>
                        <h5 class="feature-title">Fast Results</h5>
                        <p class="feature-description">Automated vote counting and real-time result aggregation for instant election outcomes.</p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h5 class="feature-title">Transparency</h5>
                        <p class="feature-description">Real-time monitoring and detailed voting statistics available to authorized committee members.</p>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-robot"></i>
                        </div>
                        <h5 class="feature-title">AI Fraud Detection</h5>
                        <p class="feature-description">Advanced AI algorithms detect and prevent suspicious voting patterns and fraudulent activities.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS SECTION -->
    <section class="how-it-works">
        <div class="container">
            <h2>How It Works</h2>
            <div class="steps-container">
                <div class="step">
                    <div class="step-number">1</div>
                    <h5 class="step-title">Login</h5>
                    <p class="step-description">Sign in using your student email and password.</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h5 class="step-title">Verify Identity</h5>
                    <p class="step-description">Complete OTP verification for additional security.</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h5 class="step-title">Cast Vote</h5>
                    <p class="step-description">Select your candidates and submit your vote securely.</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h5 class="step-title">Confirmation</h5>
                    <p class="step-description">Receive instant confirmation of your vote submission.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title">Ready to Participate in the Election?</h2>
            <p class="cta-description">Login to your account and cast your vote securely.</p>
            <a href="<?= base_url('selectRole') ?>" class="btn btn-cta">
                <i class="bi bi-box-arrow-in-right"></i> Login to Vote
            </a>
        </div>
    </section>

    <!-- Winner Candidate Detail Modal -->
    <div class="modal fade" id="landingWinnerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius:18px;overflow:hidden;">
                <div class="winner-detail-header">
                    <button class="btn border-0" data-bs-dismiss="modal"
                            style="position:absolute;top:12px;right:12px;width:34px;height:34px;border-radius:50%;background:rgba(0,0,0,.42);color:#fff;display:flex;align-items:center;justify-content:center;z-index:2;">
                        <i class="bi bi-x-lg" style="font-size:.85rem;"></i>
                    </button>
                    <div class="winner-detail-header-layout">
                        <div class="winner-detail-info">
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="winner-detail-pill"><i class="bi bi-trophy-fill"></i> Official Winner</span>
                                <span class="winner-detail-pill"><i class="bi bi-check2-circle"></i> <span id="landingWinnerVotes">0 votes</span></span>
                            </div>
                            <h3 id="landingWinnerName" class="mb-2" style="color:#fff;font-weight:900;line-height:1.12;"></h3>
                            <div id="landingWinnerPosition" style="color:var(--color-gold);font-weight:800;text-transform:uppercase;letter-spacing:.06em;"></div>
                            <div id="landingWinnerElection" class="mt-2" style="color:rgba(255,255,255,.78);font-size:.9rem;"></div>
                            <div id="landingWinnerMeta" class="d-flex flex-wrap gap-2 mt-3"></div>
                        </div>
                        <div id="landingWinnerPhotoWrap" class="winner-detail-media">
                            <img id="landingWinnerPhoto" class="winner-detail-photo" src="" alt="" style="display:none;">
                            <div id="landingWinnerPhotoPlaceholder" class="winner-detail-photo-placeholder">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-body p-4" style="background:#f8fafc;">
                    <div class="winner-profile-grid">
                        <div class="winner-profile-stack">
                            <div class="winner-profile-card" id="landingWinnerAboutCard">
                                <div class="winner-profile-card-title"><i class="bi bi-person-lines-fill"></i> About Candidate</div>
                                <p id="landingWinnerAbout" class="winner-detail-copy"></p>
                            </div>

                            <div class="winner-profile-card" id="landingWinnerPlatformCard">
                                <div class="winner-profile-card-title"><i class="bi bi-journal-text"></i> Platform Summary</div>
                                <div id="landingWinnerPlatformBody"></div>
                            </div>

                            <div class="winner-profile-card" id="landingWinnerDetailedPlatformCard">
                                <div class="winner-profile-card-title"><i class="bi bi-file-earmark-text"></i> Detailed Platform</div>
                                <div id="landingWinnerDetailedPlatformBody"></div>
                            </div>
                        </div>

                        <div class="winner-profile-stack">
                            <div class="winner-profile-card" id="landingWinnerGoalsCard">
                                <div class="winner-profile-card-title"><i class="bi bi-bullseye"></i> Goals</div>
                                <ul id="landingWinnerGoalsList" class="winner-profile-list"></ul>
                            </div>

                            <div class="winner-profile-card" id="landingWinnerAdvocacyCard">
                                <div class="winner-profile-card-title"><i class="bi bi-heart-fill"></i> Advocacy Areas</div>
                                <ul id="landingWinnerAdvocacyList" class="winner-profile-list"></ul>
                            </div>

                            <div class="winner-profile-card" id="landingWinnerExperienceCard">
                                <div class="winner-profile-card-title"><i class="bi bi-briefcase-fill"></i> Experience</div>
                                <ul id="landingWinnerExperienceList" class="winner-profile-list"></ul>
                            </div>

                            <div class="winner-profile-card" id="landingWinnerAchievementsCard">
                                <div class="winner-profile-card-title"><i class="bi bi-trophy-fill" style="color:#f59e0b;"></i> Achievements</div>
                                <ul id="landingWinnerAchievementsList" class="winner-profile-list"></ul>
                            </div>

                            <div class="winner-profile-card" id="landingWinnerProjectsCard">
                                <div class="winner-profile-card-title"><i class="bi bi-kanban"></i> Planned Projects</div>
                                <ul id="landingWinnerProjectsList" class="winner-profile-list"></ul>
                            </div>
                        </div>
                    </div>

                    <div class="winner-profile-quote mt-3" id="landingWinnerQuoteCard">
                        <i class="bi bi-quote"></i>
                        <p id="landingWinnerQuote"></p>
                        <div id="landingWinnerQuoteName" style="font-size:.78rem;font-weight:800;opacity:.68;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- -- Announcement Detail Modal (landing page) -- -->
    <div class="modal fade" id="landingAnnModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0" style="border-radius:18px;overflow:hidden;">

                <!-- Hero area -->
                <div style="position:relative;min-height:220px;flex-shrink:0;" id="landingAnnHero">
                    <img id="landingAnnHeroImg" style="width:100%;height:220px;object-fit:cover;display:none;" src="" alt="">
                    <div id="landingAnnHeroGrad" style="width:100%;height:220px;"></div>
                    <div style="position:absolute;inset:0;background:linear-gradient(to bottom,rgba(0,0,0,.15) 0%,rgba(0,0,0,.52) 100%);"></div>
                    <div id="landingAnnBigIcon" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none;">
                        <i id="landingAnnBigIconEl" class="bi" style="font-size:5rem;color:rgba(255,255,255,.18);"></i>
                    </div>
                    <button class="btn border-0" data-bs-dismiss="modal"
                            style="position:absolute;top:12px;right:12px;width:32px;height:32px;border-radius:50%;background:rgba(0,0,0,.35);color:#fff;display:flex;align-items:center;justify-content:center;z-index:2;">
                        <i class="bi bi-x-lg" style="font-size:.85rem;"></i>
                    </button>
                    <div style="position:absolute;bottom:0;left:0;right:0;padding:16px 20px 14px;">
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                            <span id="landingAnnTypeBadge"
                                  style="font-size:.67rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;
                                         padding:3px 11px;border-radius:20px;color:#fff;"></span>
                            <span id="landingAnnStatus" style="font-size:.67rem;font-weight:700;padding:3px 11px;border-radius:20px;"></span>
                        </div>
                        <h5 id="landingAnnTitle"
                            style="color:#fff;font-size:1.15rem;font-weight:800;margin:0;line-height:1.4;text-shadow:0 1px 4px rgba(0,0,0,.4);"></h5>
                    </div>
                </div>

                <!-- Body -->
                <div class="modal-body p-4" style="background:#fff;">

                    <!-- Event period -->
                    <div id="landingAnnDateRow"
                         style="display:none;align-items:center;gap:10px;padding:12px 16px;background:#f8fafc;border-radius:10px;margin-bottom:12px;">
                        <div style="width:34px;height:34px;border-radius:8px;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-calendar2-range" style="color:#3b82f6;"></i>
                        </div>
                        <div>
                            <div style="font-size:.63rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin-bottom:2px;">Event Period</div>
                            <div id="landingAnnDate" style="font-size:.9rem;color:#334155;font-weight:600;"></div>
                        </div>
                    </div>

                    <!-- Details text -->
                    <div id="landingAnnBodyWrap" style="display:none;margin-bottom:14px;">
                        <div style="font-size:.63rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin-bottom:8px;">Details</div>
                        <div id="landingAnnBody"
                             style="font-size:.9rem;color:#334155;line-height:1.75;white-space:pre-wrap;
                                    background:#f8fafc;border-radius:10px;padding:14px 16px;
                                    border-left:4px solid #e2e8f0;"></div>
                    </div>

                    <!-- Posted date -->
                    <div style="padding:12px 16px;background:#f8fafc;border-radius:10px;">
                        <div style="font-size:.63rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin-bottom:2px;"><i class="bi bi-clock me-1"></i>Posted</div>
                        <div id="landingAnnCreated" style="font-size:.85rem;color:#334155;font-weight:600;"></div>
                    </div>

                </div>

                <div class="modal-footer border-0 pb-4 px-4 pt-0" style="background:#fff;">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"
                            style="border-radius:10px;padding:9px 22px;">Close</button>
                </div>

            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-lg-4 footer-content">
                    <div class="footer-brand">ADSSU Election System</div>
                    <p class="footer-description">
                        An AI-powered platform for secure, transparent, and reliable student elections.
                    </p>
                </div>
                <div class="col-md-6 col-lg-4 footer-content">
                    <div class="footer-brand">About ADSSU</div>
                    <p class="footer-description">
                        Agusan del Sur State University (ADSSU) is committed to providing excellent education and fostering student participation.
                    </p>
                </div>
                <div class="col-md-6 col-lg-4 footer-content">
                    <div class="footer-brand">Quick Links</div>
                    <p class="footer-description">
                        <a href="<?= base_url() ?>" style="color: inherit; text-decoration: none;"><i class="bi bi-house"></i> Home</a><br>
                        <a href="<?= base_url('auth/login') ?>" style="color: inherit; text-decoration: none;"><i class="bi bi-box-arrow-in-right"></i> Login</a><br>
                        <a href="#" style="color: inherit; text-decoration: none;"><i class="bi bi-question-circle"></i> Help</a>
                    </p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Agusan del Sur State University (ADSSU). All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/js/landing-animations.js"></script>

    <!-- Winner candidate data for landing modal -->
    <?php
    $landingWinnerData = [];
    foreach (($winnerSlides ?? []) as $slide) {
        $candidateId = (int)($slide['candidate_id'] ?? 0);
        if ($candidateId <= 0) {
            continue;
        }

        $platformDetailsRaw = (string)($slide['platform_details'] ?? '');
        $platformDetailsRaw = preg_replace('#</(p|div|li|h[1-6])>#i', "\n", $platformDetailsRaw) ?? $platformDetailsRaw;
        $platformDetailsRaw = preg_replace('#<br\s*/?>#i', "\n", $platformDetailsRaw) ?? $platformDetailsRaw;
        $plainPlatformDetails = trim(strip_tags($platformDetailsRaw));
        $landingWinnerData[$candidateId] = [
            'id'               => $candidateId,
            'name'             => (string)($slide['candidate_name'] ?? 'Candidate'),
            'position'         => (string)($slide['position_name'] ?? 'Candidate'),
            'election'         => (string)($slide['election_title'] ?? ''),
            'partylist'        => (string)($slide['partylist_name'] ?? 'Independent'),
            'votes'            => (int)($slide['vote_count'] ?? 0),
            'has_photo'        => !empty($slide['candidate_photo']),
            'email'            => (string)($slide['email'] ?? $slide['user_email'] ?? ''),
            'student_id'       => (string)($slide['student_id'] ?? ''),
            'course'           => (string)($slide['course'] ?? $slide['user_course'] ?? ''),
            'year_level'       => (string)($slide['year_level'] ?? $slide['user_year_level'] ?? ''),
            'college'          => (string)($slide['college_name'] ?? $slide['user_college'] ?? ''),
            'summary'          => (string)($slide['platform_summary'] ?? ''),
            'bio'              => (string)($slide['bio'] ?? ''),
            'advocacy'         => (string)($slide['advocacy_areas'] ?? ''),
            'goals'            => (string)($slide['goals'] ?? ''),
            'projects'         => (string)($slide['projects'] ?? ''),
            'experience'       => (string)($slide['experience'] ?? ''),
            'achievements'     => (string)($slide['achievements'] ?? ''),
            'quote'            => (string)($slide['quote'] ?? ''),
            'platform_details' => $plainPlatformDetails,
        ];
    }
    ?>
    <script>
    (function() {
        var winners = <?= json_encode(array_values($landingWinnerData), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        var map = {};
        winners.forEach(function(w){ map[w.id] = w; });
        window._landingWinnerMap = map;
    })();

    function openWinnerLandingModal(id) {
        var w = window._landingWinnerMap ? window._landingWinnerMap[id] : null;
        if (!w) return;

        var photo = document.getElementById('landingWinnerPhoto');
        var placeholder = document.getElementById('landingWinnerPhotoPlaceholder');
        if (w.has_photo) {
            photo.src = '<?= base_url('img/candidate/') ?>' + w.id;
            photo.alt = w.name;
            photo.style.display = 'block';
            placeholder.style.display = 'none';
        } else {
            photo.removeAttribute('src');
            photo.alt = '';
            photo.style.display = 'none';
            placeholder.style.display = 'flex';
        }

        document.getElementById('landingWinnerName').textContent = w.name || 'Candidate';
        document.getElementById('landingWinnerPosition').textContent = w.position || 'Candidate';
        document.getElementById('landingWinnerElection').textContent = w.election || '';
        document.getElementById('landingWinnerVotes').textContent = (Number(w.votes || 0)).toLocaleString() + ' votes';
        renderWinnerMeta(w);

        renderWinnerAbout(w);
        renderWinnerPlatform('landingWinnerPlatformCard', 'landingWinnerPlatformBody', w.summary, false);
        renderWinnerPlatform('landingWinnerDetailedPlatformCard', 'landingWinnerDetailedPlatformBody', w.platform_details, true);
        renderWinnerList('landingWinnerGoalsCard', 'landingWinnerGoalsList', w.goals, 'check');
        renderWinnerList('landingWinnerAdvocacyCard', 'landingWinnerAdvocacyList', w.advocacy, 'dot');
        renderWinnerList('landingWinnerExperienceCard', 'landingWinnerExperienceList', w.experience, 'dot');
        renderWinnerList('landingWinnerAchievementsCard', 'landingWinnerAchievementsList', w.achievements, 'check');
        renderWinnerList('landingWinnerProjectsCard', 'landingWinnerProjectsList', w.projects, 'dot');
        renderWinnerQuote(w);

        new bootstrap.Modal(document.getElementById('landingWinnerModal')).show();
    }

    function renderWinnerMeta(w) {
        var meta = document.getElementById('landingWinnerMeta');
        var chips = [
            ['bi-mortarboard', w.course],
            ['bi-calendar3', w.year_level],
            ['bi-building', w.college],
            ['bi-flag', w.partylist || 'Independent']
        ];

        meta.innerHTML = chips
            .filter(function(chip) { return (chip[1] || '').trim(); })
            .map(function(chip) {
                return '<span class="winner-detail-meta-chip"><i class="bi ' + chip[0] + '"></i>' + escapeWinnerHtml(chip[1]) + '</span>';
            })
            .join('');
    }

    function renderWinnerAbout(w) {
        var value = (w.bio || '').trim();
        var card = document.getElementById('landingWinnerAboutCard');
        var body = document.getElementById('landingWinnerAbout');

        card.style.display = value ? '' : 'none';
        body.textContent = value;
    }

    function renderWinnerPlatform(cardId, bodyId, value, splitSections) {
        value = (value || '').trim();
        var card = document.getElementById(cardId);
        var body = document.getElementById(bodyId);

        if (!value) {
            card.style.display = 'none';
            body.innerHTML = '';
            return;
        }

        card.style.display = '';
        if (!splitSections) {
            body.innerHTML = '<p class="winner-detail-copy">' + escapeWinnerHtml(value) + '</p>';
            return;
        }

        var sections = splitWinnerPlatformSections(value);
        body.innerHTML = sections.map(function(item, index) {
            var parts = item.split('|');
            var title = '';
            var text = '';

            if (parts.length > 1) {
                title = parts.shift().trim();
                text = parts.join('|').trim();
            } else {
                var lineParts = item.split(/\n(.+)/s);
                title = (lineParts[0] || '').replace(/^\d+[\.\):\-]\s*/, '').trim();
                text = (lineParts[1] || '').trim();
            }

            if (!text && title.length > 120) {
                text = title;
                title = 'Platform Point';
            }

            return '<div class="winner-profile-platform-item">' +
                '<div class="winner-profile-platform-title">' + (index + 1) + '. ' + escapeWinnerHtml(title || 'Platform Point') + '</div>' +
                (text ? '<p class="winner-detail-copy">' + escapeWinnerHtml(text) + '</p>' : '') +
            '</div>';
        }).join('');
    }

    function renderWinnerList(cardId, listId, value, marker) {
        var card = document.getElementById(cardId);
        var list = document.getElementById(listId);
        var items = splitWinnerLines(value || '');

        if (!items.length) {
            card.style.display = 'none';
            list.innerHTML = '';
            return;
        }

        card.style.display = '';
        list.innerHTML = items.map(function(item) {
            var icon = marker === 'check'
                ? '<i class="bi bi-check-circle-fill" style="color:#22c55e;font-size:.82rem;margin-top:2px;flex-shrink:0;"></i>'
                : '<span class="winner-profile-dot"></span>';

            return '<li>' + icon + '<span>' + escapeWinnerHtml(item) + '</span></li>';
        }).join('');
    }

    function renderWinnerQuote(w) {
        var quote = (w.quote || '').trim();
        var card = document.getElementById('landingWinnerQuoteCard');

        if (!quote) {
            card.style.display = 'none';
            return;
        }

        card.style.display = '';
        document.getElementById('landingWinnerQuote').textContent = quote;
        document.getElementById('landingWinnerQuoteName').textContent = '- ' + (w.name || 'Candidate');
    }

    function splitWinnerLines(value) {
        return (value || '')
            .replace(/\r/g, '')
            .split(/\n{1,}/)
            .map(function(item) { return item.trim(); })
            .filter(Boolean);
    }

    function splitWinnerPlatformSections(value) {
        value = (value || '').replace(/\r/g, '').trim();
        if (!value) return [];

        if (value.indexOf('|') !== -1) {
            return splitWinnerLines(value);
        }

        var matches = value.match(/(?:^|\n)\s*\d+[\.\):\-]\s*[\s\S]*?(?=(?:\n\s*\d+[\.\):\-]\s*)|$)/g);
        if (matches && matches.length > 1) {
            return matches.map(function(item) { return item.trim(); }).filter(Boolean);
        }

        return splitWinnerLines(value);
    }

    function escapeWinnerHtml(value) {
        return String(value || '').replace(/[&<>"']/g, function(ch) {
            return ({'&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;'})[ch];
        });
    }
    </script>

    <!-- Announcement data for landing modal -->
    <?php
    $annTypeColors2 = ['filing_candidacy'=>'#3b82f6','campaign_period'=>'#8b5cf6','election_day'=>'#10b981','results'=>'#f59e0b','general'=>'#6b7280','urgent'=>'#ef4444'];
    $annTypeIcons2  = ['filing_candidacy'=>'bi-clipboard2-check','campaign_period'=>'bi-megaphone','election_day'=>'bi-ballot','results'=>'bi-trophy','general'=>'bi-bell','urgent'=>'bi-exclamation-triangle'];
    $landingAnnData = [];
    foreach (($announcements ?? []) as $ann) {
        $landingAnnData[$ann['id']] = [
            'id'            => $ann['id'],
            'title'         => $ann['title'],
            'body'          => $ann['body'] ?? '',
            'type'          => $ann['type'],
            'typeLabel'     => \App\Models\AnnouncementModel::typeLabel($ann['type']),
            'color'         => $annTypeColors2[$ann['type']] ?? '#6b7280',
            'icon'          => $annTypeIcons2[$ann['type']] ?? 'bi-bell',
            'event_date'    => $ann['event_date']     ?? '',
            'event_end_date'=> $ann['event_end_date'] ?? '',
            'created_at'    => $ann['created_at']     ?? '',
            'has_image'     => !empty($ann['cover_image']),
        ];
    }
    ?>
    <script>
    (function() {
        var annMap = <?= json_encode(array_values($landingAnnData), JSON_HEX_TAG | JSON_HEX_AMP) ?>;
        var map = {};
        annMap.forEach(function(a){ map[a.id] = a; });
        window._landingAnnMap = map;
    })();

    function openAnnLandingModal(id) {
        var a = window._landingAnnMap[id];
        if (!a) return;

        var hero = document.getElementById('landingAnnHero');
        var heroImg = document.getElementById('landingAnnHeroImg');
        var heroGrad = document.getElementById('landingAnnHeroGrad');
        var bigIcon = document.getElementById('landingAnnBigIcon');

        if (a.has_image) {
            heroImg.src = '<?= base_url('img/announcement/') ?>' + a.id;
            heroImg.style.display = 'block';
            heroGrad.style.display = 'none';
            bigIcon.style.display  = 'none';
        } else {
            heroImg.style.display  = 'none';
            heroGrad.style.background = 'linear-gradient(135deg, ' + a.color + ' 0%, ' + a.color + 'bb 100%)';
            heroGrad.style.display = 'block';
            bigIcon.style.display  = 'flex';
            document.getElementById('landingAnnBigIconEl').className = 'bi ' + a.icon;
        }

        document.getElementById('landingAnnTypeBadge').textContent = a.typeLabel;
        document.getElementById('landingAnnTypeBadge').style.background = 'linear-gradient(90deg,' + a.color + ',' + a.color + 'cc)';

        var statusEl = document.getElementById('landingAnnStatus');
        if (a.status === 'published') {
            statusEl.textContent = '● Published';
            statusEl.style.cssText = 'font-size:.67rem;font-weight:700;padding:3px 11px;border-radius:20px;background:rgba(209,250,229,.9);color:#065f46;';
        } else {
            statusEl.textContent = '○ Draft';
            statusEl.style.cssText = 'font-size:.67rem;font-weight:700;padding:3px 11px;border-radius:20px;background:rgba(243,244,246,.9);color:#374151;';
        }

        document.getElementById('landingAnnTitle').textContent = a.title;

        var dateRow = document.getElementById('landingAnnDateRow');
        if (a.event_date) {
            var d = formatLandingDate(a.event_date);
            if (a.event_end_date && a.event_end_date !== a.event_date) d += ' – ' + formatLandingDate(a.event_end_date);
            document.getElementById('landingAnnDate').textContent = d;
            dateRow.style.display = 'flex';
        } else {
            dateRow.style.display = 'none';
        }

        var bodyWrap = document.getElementById('landingAnnBodyWrap');
        if (a.body) {
            document.getElementById('landingAnnBody').textContent = a.body;
            bodyWrap.style.display = 'block';
        } else {
            bodyWrap.style.display = 'none';
        }

        document.getElementById('landingAnnCreated').textContent = a.created_at ? formatLandingDate(a.created_at) : '-';

        new bootstrap.Modal(document.getElementById('landingAnnModal')).show();
    }

    function formatLandingDate(str) {
        if (!str) return '-';
        var p = str.replace('T', ' ').split(/[-: ]/);
        var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        return months[parseInt(p[1],10)-1] + ' ' + parseInt(p[2],10) + ', ' + p[0];
    }
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Keep the winners section carousel auto-playing
        var winEl = document.getElementById('winnersCarousel');
        if (winEl) {
            new bootstrap.Carousel(winEl, {
                interval: 6000,
                ride: 'carousel',
                pause: false,
                wrap: true
            });
        }
    });
    </script>
</body>

</html>
