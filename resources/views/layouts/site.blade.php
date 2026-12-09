<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bago City College')</title>
    <link rel="icon" type="image/png" href="/storage/bcc_logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="{{ asset('vendor/alpine.min.js') }}"></script>
    <script>
        window.addEventListener('load', function () {
            if (window.Alpine) return;
            fetch(@json(asset('vendor/alpine.min.js')))
                .then(function (r) { return r.text(); })
                .then(function (code) { (0, eval)(code); });
        });
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        [x-cloak] {
            display: none !important;
        }

        /* ===== Header — compact BCC layout ===== */
        .bcc-header-wrap {
            padding: 0 28px;
            max-width: 1500px;
            width: 100%;
            margin: 0 auto;
            position: relative;
            z-index: 20;
        }

        .bcc-header-shell {
            position: relative;
            z-index: 30;
            background: #ffffff;
            overflow-x: clip;
        }

        .bcc-header-shell::before,
        .bcc-header-shell::after {
            content: '';
            position: absolute;
            inset-block: 0;
            width: min(340px, 28vw);
            pointer-events: none;
            opacity: 0.22;
            background: url("{{ asset('header-circuit.svg') }}") left center / cover no-repeat;
            mask-image: linear-gradient(to right, black, transparent);
        }

        .bcc-header-shell::before {
            left: 0;
            transform: scaleY(-1);
        }

        .bcc-header-shell::after {
            right: 0;
            transform: scale(-1);
        }

        /* Row 1 — compact utility bar */
        .bcc-row1 {
            min-height: 84px;
            display: flex;
            align-items: center;
            justify-content: center;
            column-gap: clamp(28px, 3.5vw, 64px);
        }

        .bcc-brand {
            flex: 0 0 auto;
        }

        .bcc-brand-logo {
            height: 56px;
            width: 56px;
            object-fit: contain;
            border-radius: 50%;
        }

        .bcc-brand-name {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.1;
            color: #002a52;
        }

        .bcc-brand-sub {
            font-size: 16px;
            font-weight: 600;
            line-height: 1.2;
            color: #000000;
        }

        .bcc-utility-nav {
            flex: 0 1 auto;
            min-width: 0;
            align-items: center;
            gap: clamp(8px, 0.9vw, 14px);
        }

        .bcc-utility-link {
            flex: 0 0 auto;
            width: auto;
            font-size: 15px;
            font-weight: 500;
            color: #222;
            white-space: nowrap;
            transition: color 0.2s ease;
            display: inline-flex;
            align-items: center;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            padding: 6px 3px;
        }

        .bcc-utility-link:hover {
            color: #002a52;
        }

        .bcc-caret {
            font-size: 9px;
            margin-left: 4px;
            display: inline-block;
            transition: transform 0.2s ease;
        }

        .bcc-emergency {
            margin-left: 0;
            flex: 0 0 auto;
            height: 28px;
            padding: 0 16px;
            border-radius: 9999px;
            background: #F5B800;
            color: #111827;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .bcc-emergency:hover {
            background: #F5B800;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        @media (max-width: 1399px) {
            .bcc-header-wrap {
                padding: 0 24px;
            }

            .bcc-row1 {
                column-gap: 40px;
            }

            .bcc-utility-nav {
                gap: 12px;
            }

            .bcc-utility-link {
                font-size: 14px;
                padding: 6px 2px;
            }

            .bcc-brand-name {
                font-size: 23px;
            }

            .bcc-brand-sub {
                font-size: 14px;
            }
        }

        @media (max-width: 1199px) {
            .bcc-row1 {
                column-gap: 32px;
            }

            .bcc-utility-nav {
                gap: 11px;
            }

            .bcc-utility-link {
                font-size: 13px;
                padding: 5px 2px;
            }

            .bcc-brand-name {
                font-size: 21px;
            }

            .bcc-brand-sub {
                font-size: 13px;
            }
        }

        @media (max-width: 1023px) {
            .bcc-header-wrap {
                padding: 0 16px;
            }
            .bcc-header-shell::before,
            .bcc-header-shell::after {
                display: none;
            }

            .bcc-search-btn {
                display: none;
            }


            .bcc-row1 {
                justify-content: space-between;
                column-gap: 0;
            }

            .bcc-emergency {
                margin-left: auto;
            }
        }

        @media (max-width: 639px) {
            .bcc-header-wrap {
                padding: 0 12px;
            }

            .bcc-row1 {
                min-height: 68px;
                gap: 8px;
            }

            .bcc-brand {
                gap: 8px;
                min-width: 0;
            }

            .bcc-brand-logo {
                height: 40px;
                width: 40px;
            }

            .bcc-brand-name {
                font-size: 18px;
            }

            .bcc-brand-sub {
                font-size: 11px;
            }

            .bcc-emergency {
                height: 26px;
                padding: 0 10px;
                font-size: 11px;
            }

            .bcc-bluebar {
                height: 46px;
            }
        }

        /* Row 2 — compact blue navigation bar */
        .bcc-bluebar-shell {
            max-width: 1300px;
            width: 100%;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        .bcc-bluebar {
            background: #002a52;
            border-bottom: 2px solid #F5B800;
            height: 56px;
        }

        .bcc-bluebar-inner {
            padding: 0 16px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: nowrap;
        }

        .bcc-bluebar-primary {
            display: flex;
            align-items: center;
            flex: 0 1 auto;
            min-width: 0;
            gap: clamp(28px, 2.6vw, 48px);
        }

        .bcc-bluebar-primary .bcc-search-btn,
        .bcc-bluebar-primary .bcc-bluebar-item>* {
            flex: 0 0 auto;
            width: auto;
        }

        .bcc-bluebar-toggle {
            margin-left: auto;
            flex: 0 0 auto;
        }

        @media (max-width: 1023px) {
            .bcc-bluebar-toggle {
                margin-left: auto;
            }
        }

        @media (max-width: 1279px) {
            .bcc-bluebar-inner {
                padding: 0 14px;
            }

            .bcc-bluebar-primary {
                gap: 30px;
            }
        }

        @media (max-width: 1199px) {
            .bcc-bluebar-inner {
                padding: 0 12px;
            }

            .bcc-bluebar-primary {
                gap: 24px;
            }
        }

        .bcc-search-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: #fff;
            font-size: 16px;
            padding: 0;
            margin-right: 0;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            flex: 0 0 auto;
        }

        .bcc-search-btn:hover {
            color: #F5B800;
            transform: scale(1.1);
        }

        .bcc-nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 4px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            color: #fff;
            white-space: nowrap;
            transition: color 0.25s ease;
        }

        .bcc-nav-link::after {
            content: '';
            position: absolute;
            left: 4px;
            right: 4px;
            bottom: 0;
            height: 2px;
            background: #F5B800;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.25s ease;
        }

        .bcc-nav-link:hover {
            color: #F5B800;
        }

        .bcc-nav-link:hover::after {
            transform: scaleX(1);
        }

        button.bcc-nav-link {
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        /* Prevent text selection / blinking caret on non-input text */
        .bcc-hero,
        .bcc-hero * {
            -webkit-user-select: none;
            user-select: none;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            -webkit-user-select: none;
            user-select: none;
        }

        .bcc-hero {
            contain: paint;
            caret-color: transparent;
        }

        /* Dropdown panel items */
        .bcc-drop-link {
            display: block;
            padding: 9px 16px;
            font-size: 14px;
            color: #001f42;
            border-left: 3px solid transparent;
            transition: all 0.2s ease;
        }

        .bcc-drop-link:hover {
            color: #002a52;
            background: #EFF6FF;
            border-left-color: #F5B800;
            padding-left: 20px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('responsive.css') }}">
    <style>
        *.bcc-no-focus,
        *:focus,
        *:focus-visible {
            outline: none !important;
        }

        * {
            -webkit-tap-highlight-color: transparent;
        }
    </style>
    <style>
        html {
            overscroll-behavior: none;
            overscroll-behavior-y: none;
        }

        html,
        body {
            overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
        }
    </style>
</head>

<body class="bg-white min-h-screen flex flex-col">
    @include('partials.site-header')
    <main class="flex-1">
        @yield('content')
    </main>
    @include('partials.site-footer')
    @include('partials.chat-widget')
</body>

</html>