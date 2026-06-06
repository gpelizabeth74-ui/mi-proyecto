<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Gestión de Proveedores</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #0a0a0f;
            --surface:   #13131a;
            --border:    #1e1e2e;
            --accent:    #c8f05a;
            --accent2:   #5af0c8;
            --muted:     #4a4a6a;
            --text:      #e8e8f0;
            --text-dim:  #8888aa;
        }

        body {
            font-family: 'DM Mono', monospace;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 2.5rem;
        }

        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none; z-index: 0; opacity: 0.4;
        }

        .wrapper { position: relative; z-index: 1; max-width: 1200px; margin: 0 auto; }

        header {
            display: flex; justify-content: space-between; align-items: flex-end;
            border-bottom: 1px solid var(--border); padding-bottom: 2rem; margin-bottom: 2.5rem;
            animation: fadeDown 0.6s ease both;
        }
        .header-left .label {
            font-size: 0.7rem; letter-spacing: 0.25em; text-transform: uppercase;
            color: var(--accent); margin-bottom: 0.5rem;
        }
        .header-left h1 {
            font-family: 'Syne', sans-serif; font-weight: 800;
            font-size: clamp(2rem, 5vw, 3.5rem);
            line-height: 1; letter-spacing: -0.03em; color: var(--text);
        }
        .header-left h1 span { color: var(--accent); }
        .db-badge {
            font-size: 0.7rem; letter-spacing: 0.1em; color: var(--text-dim);
            border: 1px solid var(--border); padding: 0.5rem 1rem; border-radius: 2px;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .db-badge .dot {
            width: 6px; height: 6px; background: var(--accent2);
            border-radius: 50%; animation: pulse 2s infinite;
        }

        .stats {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;
            margin-bottom: 2.5rem;
        }
        .stat-card {
            background: var(--surface); border: 1px solid var(--border);
            padding: 1.25rem 1.5rem;
            animation: fadeUp 0.5s ease both;
        }
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        
        .stat-label { font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase; color: var(--text-dim); margin-bottom: 0.75rem; }
        .stat-value {
            font-family: 'Syne', sans-serif; font-weight: 700;
            font-size: 2rem; color: var(--text); line-height: 1;
        }
        .stat-value.accent  { color: var(--accent); }
        .stat-value.accent2 { color: var(--accent2); }
        .stat-value.warn    { color: #f05a5a; }

        .table-wrap {
            background: var(--surface); border: 1px solid var(--border);
            overflow: hidden; animation: fadeUp 0.6s 0.45s ease both;
        }
        .table-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1.25rem 1.75rem; border-bottom: 1px solid var(--border);
        }
        .table-title {
            font-family: 'Syne', sans-serif; font-weight: 700;
            font-size: 0.85rem; letter-spacing: 0.1em; text-transform: uppercase;
        }
        .count-pill {
            background: var(--bg); border: 1px solid var(--border);
            font-size: 0.7rem; padding: 0.3rem 0.75rem; color: var(--text-dim);
        }

        table { width: 100%; border-collapse: collapse; }
        thead tr { border-bottom: 1px solid var(--border); }
        thead th {
            font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase;
            color: var(--text-dim); padding: 1rem 1.75rem; text-align: left;
            font-weight: 400;
        }
        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: rgba(200, 240, 90, 0.04); }
        td { padding: 1.1rem 1.75rem; font-size: 0.82rem; vertical-align: middle; }
        td.id-col { color: var(--muted); font-size: 0.72rem; }

        .product-name { color: var(--text); font-weight: 500; }
        .product-desc { color: var(--text-dim); font-size: 0.75rem; margin-top: 0.2rem; }

        .price {
            font-family: 'Syne', sans-serif; font-weight: 600;
            color: var(--text); font-size: 0.95rem;
        }

        .stock-badge {
            display: inline-block; padding: 0.25rem 0.75rem;
            font-size: 0.7rem; letter-spacing: 0.1em; font-weight: 500;
        }
        .stock-badge.ok    { background: rgba(90, 240, 200, 0.12); color: var(--accent2); border: 1px solid rgba(90,240,200,0.25); }
        .stock-badge.zero  { background: rgba(240, 90, 90, 0.12);  color: #f05a5a;        border: 1px solid rgba(240,90,90,0.25); }

        .date-col { color: var(--text-dim); font-size: 0.72rem; }

        .empty {
            text-align: center; padding: 4rem 2rem;
        }
        .empty p { color: var(--text-dim); font-size: 0.8rem; }

        footer {
            margin-top: 2rem; display: flex; justify-content: space-between;
            font-size: 0.68rem; color: var(--muted); letter-spacing: 0.1em;
            animation: fadeUp 0.5s 0.6s ease both;
        }

        @keyframes fadeDown { from { opacity: 0; transform: translateY(-12px); } to { opacity: 1; transform: none; } }
        @keyframes fadeUp   { from { opacity: 0; transform: translateY(12px);  } to { opacity: 1; transform: none; } }
        @keyframes pulse    { 0%,100% { opacity: 1; } 50% { opacity: 0.3; } }

        @media (max-width: 768px) {
            body { padding: 1.25rem; }
            .stats { grid-template-columns: repeat(2, 1fr); }
            .header-right { display: none; }
            thead th:nth-child(2), td:nth-child(2) { display: none; }
        }
    </style>
</head>
<body>
<div class="wrapper">

    <header>
        <div class="header-left">
            <p class="label">Panel de administración</p>
            <h1>PROV<span>.</span><br>EEDORES</h1>
        </div>
        <div class="header-right">
            <div class="db-badge">
                <span class="dot"></span>
                <span>MySQL &mdash; laravel_db</span>
            </div>
        </div>
    </header>

    <div class="stats">
        <div class="stat-card">
            <p class="stat-label">Total registros</p>
            <p class="stat-value accent">{{ $stats['total'] }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Activos</p>
            <p class="stat-value accent2">{{ $stats['activos'] }}</p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Inactivos</p>
            <p class="stat-value warn">{{ $stats['inactivos'] }}</p>
        </div>
    </div>

    <div class="table-wrap">
        <div class="table-header">
            <span class="table-title">Directorio de Empresas</span>
            <span class="count-pill">{{ $stats['total'] }} REGISTROS</span>
        </div>

        @if($proveedores->isEmpty())
            <div class="empty">
                <p>No hay proveedores registrados en la base de datos.</p>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Empresa / Representante</th>
                        <th>Teléfono</th>
                        <th>Estado</th>
                        <th>Fecha Registro</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($proveedores as $proveedor)
                    <tr>
                        <td class="id-col">{{ str_pad($proveedor->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div class="product-name">{{ $proveedor->empresa }}</div>
                            <div class="product-desc">{{ $proveedor->representante }}</div>
                        </td>
                        <td>
                            <span class="price">{{ $proveedor->telefono }}</span>
                        </td>
                        <td>
                            @if($proveedor->estado_activo == 1)
                                <span class="stock-badge ok">ACTIVO</span>
                            @else
                                <span class="stock-badge zero">INACTIVO</span>
                            @endif
                        </td>
                        <td class="date-col">{{ $proveedor->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <footer>
        <span>LARAVEL + MYSQL &mdash; XAMPP LOCALHOST</span>
        <span>TOTAL &mdash; {{ $stats['total'] }} PROVEEDORES</span>
    </footer>

</div>
</body>
</html>