<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TALENVYRA - Laporan Rekrutmen</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1e293b; font-size: 11px; margin: 24px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 18px; }
        .title { font-size: 18px; font-weight: bold; color: #0f172a; margin: 0; }
        .meta { font-size: 10px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #f1f5f9; font-weight: bold; text-transform: uppercase; font-size: 9px; }
        .text-center { text-align: center; }
        .no-print { margin-bottom: 16px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding:8px 16px; background:#0f172a; color:#fff; border:none; border-radius:6px; cursor:pointer; font-weight:bold;">
            Print / Save as PDF
        </button>
    </div>

    <div class="header">
        <div>
            <p class="title">TALENVYRA — Laporan Transaksi Rekrutmen</p>
            <p class="meta">PT Talenvyra Sinergi Indonesia</p>
        </div>
        <div class="meta" style="text-align: right;">
            <div><strong>Printed:</strong> {{ $printedAt }}</div>
            <div><strong>Period:</strong> {{ $dateFrom ?: 'All' }} s/d {{ $dateTo ?: 'Now' }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Candidate</th>
                <th>Email</th>
                <th>Position</th>
                <th>Department</th>
                <th class="text-center">Match %</th>
                <th>Status</th>
                <th>Applied Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $idx => $app)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $app->user?->name ?? 'Candidate' }}</td>
                    <td>{{ $app->user?->email ?? '-' }}</td>
                    <td>{{ $app->jobListing?->title ?? 'Role' }}</td>
                    <td>{{ $app->jobListing?->department ?? '-' }}</td>
                    <td class="text-center">{{ (float) ($app->match_score ?? 0) }}%</td>
                    <td>{{ is_object($app->status) ? $app->status->label() : ucfirst((string) $app->status) }}</td>
                    <td>{{ $app->created_at?->toDateString() ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No records found for this filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>