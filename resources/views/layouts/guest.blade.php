<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ config('app.name', 'Laravel') }}</title>

<style>
    /* Background image fullscreen */
    body {
        background: url('/images/bg-login.jpg') no-repeat center center fixed;
        background-size: cover;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        position: relative;
        overflow: hidden;
        font-family: sans-serif;
    }

    /* Dark overlay */
    body::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
        z-index: 0;
    }

    /* Glass Card */
    .glass-card {
        position: relative;
        z-index: 1;
        backdrop-filter: blur(22px);
        -webkit-backdrop-filter: blur(22px);
        background: rgba(255, 255, 255, 0.10);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 18px;
        padding: 35px;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.3);
        animation: fadeIn .6s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ====== UNIVERSAL MODERN INPUT STYLE ====== */
    .modern-input {
        background: rgba(0, 0, 0, 0.35) !important;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        color: white !important;
        border-radius: 14px !important;
        padding: 12px 16px !important;
        width: 100%;
        transition: .25s ease;
    }

    .modern-input::placeholder {
        color: rgba(255, 255, 255, 0.6) !important;
    }

    .modern-input:focus {
        outline: none !important;
        box-shadow: 0 0 0 3px rgba(255,255,255,0.15) !important;
        border-color: rgba(255,255,255,0.25) !important;
    }
</style>

</head>

<body>
    <div class="glass-card">
        {{ $slot }}
    </div>
</body>
</html>
