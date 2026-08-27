<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une parcelle — {{ config('app.name', 'AgriGest') }}</title>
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
            max-width: 640px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }
        h1 {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0 0 1.5rem;
        }
        .card {
            background: #fff;
            border: 1px solid #e7e5e4;
            border-radius: 10px;
            padding: 1.5rem;
        }
        .field {
            margin-bottom: 1.25rem;
        }
        .field label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
        }
        .field input,
        .field select {
            width: 100%;
            box-sizing: border-box;
            padding: 0.5rem 0.75rem;
            border: 1px solid #d6d3d1;
            border-radius: 6px;
            font-size: 0.95rem;
            background: #fff;
        }
        .field .error {
            color: #b91c1c;
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }
        .actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }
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
        <h1>Ajouter une parcelle</h1>

        <div class="card">
            <form method="POST" action="{{ route('parcelles.store') }}">
                @csrf

                <div class="field">
                    <label for="nom">Nom</label>
                    <input id="nom" type="text" name="nom" value="{{ old('nom') }}" required>
                    @error('nom')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="culture">Culture</label>
                    <input id="culture" type="text" name="culture" value="{{ old('culture') }}" required>
                    @error('culture')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="superficie">Superficie (ha)</label>
                    <input id="superficie" type="number" step="0.01" min="0" name="superficie" value="{{ old('superficie') }}" required>
                    @error('superficie')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="date_plantation">Date de plantation</label>
                    <input id="date_plantation" type="date" name="date_plantation" value="{{ old('date_plantation') }}" required>
                    @error('date_plantation')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="statut">Statut</label>
                    <select id="statut" name="statut" required>
                        @foreach (\App\Models\Parcelle::STATUTS as $statutValue)
                            <option value="{{ $statutValue }}" @selected(old('statut') === $statutValue)>
                                {{ $statutValue }}
                            </option>
                        @endforeach
                    </select>
                    @error('statut')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="actions">
                    <button type="submit">Enregistrer</button>
                    <a class="btn" href="{{ route('parcelles.index') }}">Annuler</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
