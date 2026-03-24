<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Magazin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{
            --accent:#0d6efd;
            --muted:#6c757d;
            --card-bg: #ffffff;
            --page-bg: #f6f8fa;
        }
        html,body{height:100%;}
        body{
            font-family: 'Poppins', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            background:var(--page-bg);
            color:#222;
        }
        .navbar-brand{font-weight:600;color:#111}
        .container{max-width:1100px}
        h1{font-weight:700;margin-bottom:0.5rem}

        .card-elegant{
            border:0;
            border-radius:12px;
            box-shadow:0 8px 30px rgba(18,23,30,0.08);
            background:var(--card-bg);
            overflow:hidden;
        }

        table.table{
            border-collapse:separate;border-spacing:0; border-radius:8px; overflow:hidden;
        }
        table.table thead th{
            background: linear-gradient(90deg, rgba(13,110,253,0.08), rgba(13,110,253,0.02));
            color:#111;font-weight:600;border-bottom:0;padding:16px 12px
        }
        table.table tbody td{padding:14px 12px;border-top:1px solid #eef0f3}
        table.table tbody tr:hover{background:rgba(13,110,253,0.03)}

        .btn-primary{background:var(--accent);border-color:var(--accent);box-shadow:none}
        .btn-danger{border-radius:8px}
        .lead-muted{color:var(--muted)}

        @media (max-width:768px){
            .container{padding-left:1rem;padding-right:1rem}
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand navbar-light bg-light mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Magazin</a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
