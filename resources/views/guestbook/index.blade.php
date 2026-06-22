<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            font-family: 'Inter', sans-serif;
            background: #eef2ff;
            color: #111827;
        }
        * {
            box-sizing: border-box;
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top, rgba(99, 102, 241, 0.14), transparent 30%),
                linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
        }
        .container {
            width: min(1120px, calc(100% - 2rem));
            margin: 0 auto;
            padding: 2rem 0 4rem;
        }
        header {
            text-align: center;
            margin-bottom: 2rem;
        }
        header h1 {
            font-size: clamp(2.25rem, 3.5vw, 3rem);
            letter-spacing: -0.03em;
            margin-bottom: 0.75rem;
        }
        header p {
            max-width: 720px;
            margin: 0 auto;
            color: #4b5563;
            line-height: 1.8;
        }
        .grid {
            display: grid;
            gap: 1.5rem;
        }
        .card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.95);
            border-radius: 30px;
            padding: 2rem;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
        }
        .card h2 {
            margin-top: 0;
            margin-bottom: 1.25rem;
            font-size: 1.5rem;
            color: #111827;
        }
        .form-grid {
            display: grid;
            gap: 1rem;
        }
        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1f2937;
        }
        input,
        textarea {
            width: 100%;
            padding: 1rem 1.1rem;
            border: 1px solid #d1d5db;
            border-radius: 16px;
            background: #f8fafc;
            color: #111827;
            font-size: 1rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        input:focus,
        textarea:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 5px rgba(99, 102, 241, 0.15);
            background: #ffffff;
        }
        .two-columns {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 1rem 1.5rem;
            border-radius: 16px;
            border: none;
            background: #4f46e5;
            color: white;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .btn-primary:hover {
            background: #4338ca;
            transform: translateY(-1px);
        }
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 18px;
            margin-bottom: 1.25rem;
            border: 1px solid #c7d2fe;
            background: #eef2ff;
            color: #1d4ed8;
        }
        .error-text {
            color: #b91c1c;
            margin-top: 0.75rem;
            font-size: 0.95rem;
        }
        .entry {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 22px;
            padding: 1.35rem 1.5rem;
            margin-bottom: 1rem;
        }
        .entry-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
            color: #6b7280;
            font-size: 0.95rem;
        }
        .entry-meta strong {
            color: #111827;
        }
        .entry p {
            margin: 1rem 0 0;
            line-height: 1.85;
            color: #374151;
            white-space: pre-line;
        }
        .empty-state {
            padding: 2rem;
            border-radius: 22px;
            border: 1px dashed #c7d2fe;
            background: #eef2ff;
            color: #4b5563;
            text-align: center;
        }
        .pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: center;
            margin-top: 1.5rem;
            padding: 0;
            list-style: none;
        }
        .pagination li {
            display: inline-flex;
        }
        .pagination a,
        .pagination span {
            display: inline-flex;
            min-width: 2.5rem;
            height: 2.5rem;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            border: 1px solid #d1d5db;
            color: #374151;
            text-decoration: none;
            padding: 0 0.75rem;
            background: #ffffff;
        }
        .pagination .active span,
        .pagination .active a {
            border-color: #6366f1;
            background: #eef2ff;
            color: #4338ca;
            font-weight: 700;
        }
        .pagination a:hover {
            border-color: #6366f1;
            color: #4338ca;
        }
        @media (max-width: 768px) {
            .two-columns {
                grid-template-columns: 1fr;
            }
            .entry-meta {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Buku Tamu</h1>
            <p>Catat pesan tamu Anda dengan cepat. Data akan tersimpan ke dalam database MySQL.</p>
        </header>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="grid">
            <section class="card">
                <h2>Tambah Pesan</h2>
                <form action="{{ route('guestbook.store') }}" method="POST" class="form-grid">
                    @csrf
                    <div class="two-columns">
                        <div>
                            <label for="name">Nama</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label for="email">Email (opsional)</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}">
                            @error('email')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div>
                        <label for="message">Pesan</label>
                        <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                        @error('message')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn-primary">Kirim Pesan</button>
                </form>
            </section>

            <section class="card">
                <h2>Daftar Pesan Tamu</h2>
                @forelse ($entries as $entry)
                    <article class="entry">
                        <div class="entry-meta">
                            <span><strong>{{ $entry->name }}</strong></span>
                            <span>{{ $entry->created_at->format('d M Y H:i') }}</span>
                        </div>
                        @if ($entry->email)
                            <div class="entry-meta">
                                <span>{{ $entry->email }}</span>
                            </div>
                        @endif
                        <p>{{ $entry->message }}</p>
                    </article>
                @empty
                    <div class="empty-state">Belum ada pesan tamu yang tercatat.</div>
                @endforelse

                {{ $entries->links() }}
            </section>
        </div>
    </div>
</body>
</html>
