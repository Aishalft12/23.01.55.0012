<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Laporan' ?> — <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px;
            color: #2D3436;
            background: #fff;
            padding: 30px;
        }
        .pdf-header {
            text-align: center;
            border-bottom: 2px solid #7BA05B;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }
        .pdf-header h1 { font-size: 20px; color: #5F7E45; margin-bottom: 4px; }
        .pdf-header p { font-size: 12px; color: #636E72; }
        .pdf-period {
            text-align: center;
            font-size: 13px;
            font-weight: 600;
            color: #5F7E45;
            margin-bottom: 24px;
            padding: 8px;
            background: #E8F0E2;
            border-radius: 6px;
        }
        .pdf-section {
            margin-bottom: 24px;
        }
        .pdf-section h2 {
            font-size: 14px;
            font-weight: 700;
            color: #5F7E45;
            border-left: 4px solid #7BA05B;
            padding-left: 10px;
            margin-bottom: 12px;
        }
        .pdf-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        .pdf-stat-card {
            text-align: center;
            padding: 12px;
            background: #FFF8F0;
            border-radius: 8px;
            border: 1px solid #F5E6D3;
        }
        .pdf-stat-card .label { font-size: 9px; color: #B2BEC3; text-transform: uppercase; letter-spacing: 0.5px; }
        .pdf-stat-card .value { font-size: 16px; font-weight: 800; color: #5F7E45; margin-top: 4px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        table th {
            background: #7BA05B;
            color: #fff;
            font-size: 10px;
            font-weight: 600;
            padding: 8px 10px;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        table td {
            padding: 7px 10px;
            border-bottom: 1px solid #E8F0E2;
            font-size: 10px;
        }
        table tr:nth-child(even) td { background: #FFF8F0; }
        .pdf-footer {
            text-align: center;
            font-size: 9px;
            color: #B2BEC3;
            border-top: 1px solid #E8F0E2;
            padding-top: 12px;
            margin-top: 24px;
        }
        .pdf-sign {
            display: flex;
            justify-content: flex-end;
            margin-top: 32px;
        }
        .pdf-sign-box {
            text-align: center;
            width: 180px;
        }
        .pdf-sign-box .city { font-size: 10px; color: #636E72; margin-bottom: 48px; }
        .pdf-sign-box .name { font-weight: 700; font-size: 11px; border-top: 1px solid #2D3436; padding-top: 6px; }

        @media print {
            @page { size: A4; margin: 20mm; }
            body { padding: 0; }
            .no-print { display: none !important; }
        }
        .btn-print, .btn-back {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: none;
        }
        .btn-print {
            background: #7BA05B;
            color: #fff;
        }
        .btn-print:hover { background: #5F7E45; }
        .btn-back {
            background: #fff;
            color: #5F7E45;
            border: 1.5px solid #7BA05B;
        }
        .btn-back:hover { background: #E8F0E2; }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="display:flex;gap:8px;margin-bottom:20px;">
        <a href="/laporan" class="btn-back">← Kembali</a>
        <button class="btn-print" data-print>🖨 Cetak / Simpan PDF</button>
    </div>
    <?= \App\Core\View::getSection('content') ?>
    <script>
    (function() {
        var btn = document.querySelector('[data-print]');
        if (btn) btn.addEventListener('click', function() { window.print(); });
    })();
    </script>
</body>
</html>
