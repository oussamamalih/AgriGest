<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Parcelles — {{ config('app.name', 'AgriGest') }}</title>
    <style>
        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            background: #FDFDFC;
            color: #1b1b18;
            margin: 0;
            padding-top: 4.5rem;
        }
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.85rem 1.5rem;
            background: #14532d;
            color: #f0fdf4;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            text-decoration: none;
            color: #f0fdf4;
        }
        .brand svg {
            width: 26px;
            height: 26px;
            filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.3));
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .nav-links a {
            color: #d1fae5;
            text-decoration: none;
            font-size: 0.95rem;
            padding: 0.45rem 0.9rem;
            border-radius: 8px;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .nav-links a:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }
        .nav-links a.active {
            background: #166534;
            color: #ffffff;
            font-weight: 600;
        }
        main {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0 0 1.5rem;
        }
        .page-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .page-head h1 {
            margin: 0;
        }
        .flash {
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
            border: 1px solid #166534;
            border-radius: 8px;
            background: #ecfdf5;
            color: #14532d;
            font-size: 0.95rem;
        }
        form.filters {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        input, select {
            padding: 0.5rem 0.75rem;
            border: 1px solid #d6d3d1;
            border-radius: 6px;
            font-size: 0.95rem;
            background: #fff;
        }
        input { flex: 1; min-width: 180px; }
        button, a.btn {
            padding: 0.5rem 1rem;
            border: 1px solid #14532d;
            border-radius: 6px;
            background: #14532d;
            color: #fff;
            text-decoration: none;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.15s ease;
        }
        button:hover {
            background: #166534;
            border-color: #166534;
        }
        a.btn {
            background: transparent;
            color: #1b1b18;
        }
        .btn-danger {
            padding: 0.4rem 0.8rem;
            border: 1px solid #b91c1c;
            border-radius: 6px;
            background: transparent;
            color: #b91c1c;
            text-decoration: none;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .btn-danger:hover {
            background: #b91c1c;
            color: #fff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border: 1px solid #e7e5e4;
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            text-align: left;
            padding: 0.6rem 0.75rem;
            border-bottom: 1px solid #e7e5e4;
            font-size: 0.9rem;
        }
        th {
            background: #f5f5f4;
            font-weight: 600;
        }
        .empty {
            padding: 2rem;
            text-align: center;
            color: #78716c;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a class="brand" href="{{ url('/') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
            </svg>
            <span>AgriGest</span>
        </a>
        <div class="nav-links">
            <a href="{{ route('parcelles.index') }}" class="{{ request()->routeIs('parcelles.index') ? 'active' : '' }}">Parcelles</a>
        </div>
    </nav>

    <main>
        <div class="page-head">
            <h1>Parcelles</h1>
            <a class="btn" href="{{ route('parcelles.create') }}" style="background:#14532d;color:#fff;">+ Ajouter une parcelle</a>
        </div>

        @if (session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        <form class="filters" method="GET" action="{{ route('parcelles.index') }}">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Rechercher par nom ou culture…"
                aria-label="Recherche par nom ou culture"
            >
            <select name="statut" aria-label="Filtrer par statut">
                <option value="">Tous</option>
                @foreach (\App\Models\Parcelle::STATUTS as $statutValue)
                    <option value="{{ $statutValue }}" @selected($statut === $statutValue)>
                        {{ $statutValue }}
                    </option>
                @endforeach
            </select>
            <button type="submit">Rechercher</button>
            <a class="btn" href="{{ route('parcelles.index') }}">Réinitialiser</a>
        </form>

        @if ($parcelles->isEmpty())
            <div class="empty">Aucune parcelle trouvée</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Culture</th>
                        <th>Superficie (ha)</th>
                        <th>Date de plantation</th>
                        <th>Statut</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($parcelles as $parcelle)
                        <tr>
                            <td>{{ $parcelle->nom }}</td>
                            <td>{{ $parcelle->culture }}</td>
                            <td>{{ $parcelle->superficie }}</td>
                            <td>{{ $parcelle->date_plantation->format('d/m/Y') }}</td>
                            <td>{{ $parcelle->statut }}</td>
                            <td>
                                <form method="POST" action="{{ route('parcelles.destroy', $parcelle) }}" onsubmit="return confirm('Supprimer cette parcelle ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </main>
</body>
</html>
