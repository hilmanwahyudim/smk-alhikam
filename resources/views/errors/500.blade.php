<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>500 — Terjadi Gangguan Sementara | SMK AL HIKAM</title>
    <style>
        :root {
            --emerald-950: #022c22;
            --emerald-900: #064e3b;
            --emerald-700: #047857;
            --teal-700: #0f766e;
            --emerald-100: #d1fae5;
            --emerald-50: #ecfdf5;
            --amber-500: #f59e0b;
            --amber-700: #b45309;
            --slate-900: #0f172a;
            --slate-600: #475569;
            --slate-500: #64748b;
            --canvas: #f7faf8;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
            background-color: var(--canvas);
            color: var(--slate-900);
            font-family: 'Plus Jakarta Sans', 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            background-image:
                radial-gradient(circle at 12% 14%, rgba(6, 78, 59, 0.1), transparent 36%),
                radial-gradient(circle at 88% 84%, rgba(245, 158, 11, 0.12), transparent 38%),
                linear-gradient(to right, rgba(5, 150, 105, 0.06) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(5, 150, 105, 0.06) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 48px 48px, 48px 48px;
        }

        .top-bar {
            background-color: var(--emerald-900);
            color: var(--emerald-50);
            border-bottom: 1px solid rgba(236, 253, 245, 0.12);
            padding: 0.75rem 1.25rem;
            text-align: center;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.25rem;
        }

        .card {
            width: 100%;
            max-width: 38rem;
            border-radius: 1.5rem;
            border: 1px solid #d5e5dc;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(236, 253, 245, 0.88));
            box-shadow: 0 20px 44px -22px rgba(6, 78, 59, 0.25);
            padding: 2.5rem 1.75rem;
            text-align: center;
        }

        @media (min-width: 640px) {
            .card {
                padding: 3.5rem 3rem;
            }
        }

        .icon-wrap {
            margin: 0 auto;
            display: inline-flex;
            height: 4rem;
            width: 4rem;
            align-items: center;
            justify-content: center;
            border-radius: 1rem;
            background-color: var(--emerald-50);
            border: 1px solid var(--emerald-100);
            color: var(--emerald-900);
        }

        .badge {
            margin-top: 1.5rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border-radius: 9999px;
            border: 1px solid #a7f3d0;
            background-color: var(--emerald-50);
            padding: 0.375rem 1rem;
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: var(--emerald-900);
        }

        .badge-dot {
            height: 0.5rem;
            width: 0.5rem;
            border-radius: 9999px;
            background-color: var(--amber-500);
        }

        .code {
            margin: 1.25rem 0 0;
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: clamp(3.25rem, 8vw, 4.5rem);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.04em;
            background: linear-gradient(135deg, var(--emerald-900) 0%, var(--teal-700) 60%, var(--amber-700) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        h1 {
            margin: 0.875rem 0 0;
            font-size: clamp(1.5rem, 4vw, 2rem);
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--slate-900);
        }

        .description {
            margin: 1rem auto 0;
            max-width: 30rem;
            font-size: 1rem;
            line-height: 1.7;
            color: var(--slate-600);
        }

        .actions {
            margin-top: 2rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border-radius: 9999px;
            background: linear-gradient(90deg, var(--emerald-900), var(--teal-700));
            padding: 0.8rem 1.6rem;
            font-size: 0.875rem;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            box-shadow: 0 10px 24px -10px rgba(6, 78, 59, 0.5);
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .btn-primary:hover {
            filter: brightness(1.08);
            transform: translateY(-1px);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border-radius: 9999px;
            border: 1px solid #a7f3d0;
            background-color: #ffffff;
            padding: 0.8rem 1.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--emerald-900);
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-secondary:hover {
            background-color: var(--emerald-50);
            border-color: var(--emerald-700);
        }

        .footer {
            padding: 1.25rem;
            text-align: center;
            font-size: 0.75rem;
            color: var(--slate-500);
        }
    </style>
</head>
<body>
    <header class="top-bar">
        SMK AL HIKAM &bull; Panji Tekno Karya
    </header>

    <main class="main">
        <section class="card" aria-labelledby="error-500-title">
            <div class="icon-wrap" aria-hidden="true">
                <svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
            </div>

            <div>
                <span class="badge">
                    <span class="badge-dot" aria-hidden="true"></span>
                    <span>500 • Terjadi Gangguan Sementara</span>
                </span>
            </div>

            <p class="code" aria-hidden="true">500</p>

            <h1 id="error-500-title">Terjadi Gangguan Sementara</h1>

            <p class="description">
                Maaf, server sedang mengalami gangguan sementara sehingga halaman ini belum dapat ditampilkan. Silakan coba muat ulang beberapa saat lagi atau kembali ke beranda.
            </p>

            <div class="actions">
                <a href="/" class="btn-primary">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>
                <button type="button" class="btn-secondary" onclick="window.location.reload()">
                    Muat Ulang
                </button>
            </div>
        </section>
    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} SMK AL HIKAM. Portal Resmi Sekolah.
    </footer>
</body>
</html>
