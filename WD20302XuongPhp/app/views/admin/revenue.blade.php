@extends('layout.main')
@section('content')
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #2c3e50;
            color: white;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        tbody tr:hover {
            background-color: #f1f1f1;
        }

        .total-cell {
            color: #e74c3c;
            font-weight: bold;
        }

        @media screen and (max-width: 600px) {
            .container {
                padding: 15px;
            }

            th, td {
                font-size: 14px;
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📊 Quản lý doanh thu theo ngày</h2>
        <table>
            <thead>
                <tr>
                    <th>📅 Ngày</th>
                    <th>💰 Doanh thu (VNĐ)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($revenues as $r): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($r->date)) ?></td>
                    <td class="total-cell"><?= number_format($r->total) ?> ₫</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
@endsection