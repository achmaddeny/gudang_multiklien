<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Welcome - Kelompok 10</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        :root {
            --bg-dark: #0D1B2A;
            --bg-card: #1B263B;
            --accent: #415A77;
            --text-primary: #3B82F6;
            --text-light: #E0E9FF;
            --button: #3F8CFF;
            --button-hover: #1F6FE0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-dark);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            color: var(--text-light);
        }

        header {
            background: var(--bg-card);
            color: var(--text-primary);
            padding: 25px;
            width: 100%;
            text-align: center;
            border-bottom: 3px solid var(--accent);
        }

        h1 {
            margin: 0;
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--text-primary);
            display: inline-block;
            animation: slide-horizontal 3s ease-in-out infinite alternate;
        }

        /* Animasi yang hilang sudah dikembalikan */
        @keyframes slide-horizontal {
            0% { transform: translateX(0); }
            100% { transform: translateX(30px); }
        }

        .container {
            background: var(--bg-card);
            margin: 30px;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.4);
            max-width: 900px;
            width: 90%;
            color: var(--text-light);
            border: 1px solid var(--accent);
        }

        h2 {
            color: var(--text-primary);
            font-size: 1.5rem;
        }

        .member-list {
            list-style: none;
            padding: 0;
        }

        .member-list li {
            background: var(--accent);
            margin: 10px 0;
            padding: 12px 20px;
            border-left: 5px solid var(--text-primary);
            border-radius: 6px;
            font-size: 1.1rem;
            color: white;
        }

        .back-link {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 22px;
            background: var(--button);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .back-link:hover {
            background: var(--button-hover);
        }

        footer {
            margin-top: auto;
            padding: 20px;
            text-align: center;
            color: #7ea7e6;
        }
    </style>
</head>
<body>

    <header>
        <h1>Aplikasi Gudang Multi-Klien</h1>
        <p style="color: var(--text-light)">Kelompok 10 - Praktikum E-Logistik</p>
    </header>

    <div class="container">

    <div style="text-align: center; margin-bottom: 25px;">
            <img src="{{ asset('images/kelompok_8.jpg') }}"
                 alt="User Persona 1"
                 style="width: 100%; max-width: 900px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.4);">
        </div>

        <h2>👨‍💻 Anggota Kelompok:</h2>
        <ul class="member-list">
            <li>1. Achmad Deny Nurachman (2310723)</li>
            <li>2. Jasmine Nursyabani Sekardyah B (2300243)</li>
            <li>3. Shalma Darmayanti (2307036)</li>
            <li>4. Shine'on Najla Purnama (2309348)</li>
        </ul>

        <a href="{{ route('dashboard') }}" class="back-link">Kembali ke Menu Utama</a>
    </div>

    <footer>
        © 2025 Kelompok 10 | Praktikum E-Logistik
    </footer>

</body>
</html>
