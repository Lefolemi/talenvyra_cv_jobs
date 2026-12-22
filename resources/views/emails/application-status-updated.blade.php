<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembaruan Status Lamaran - TALENVYRA</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f7fb; font-family:'Segoe UI', Arial, sans-serif; color:#1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:560px; background-color:#ffffff; border-radius:20px; overflow:hidden; border:1px solid #e2e8f0;">
                    <!-- Header -->
                    <tr>
                        <td style="background-color:#0d254c; padding:24px 32px; color:#ffffff;">
                            <div style="font-size:20px; font-weight:900; letter-spacing:2px;">TALENVYRA</div>
                            <div style="font-size:11px; color:#cbd5e1; margin-top:4px;">PT Talenvyra Sinergi Indonesia</div>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px;">
                            <span style="display:inline-block; background-color:{{ $accentColor }}; color:#ffffff; font-size:11px; font-weight:700; padding:5px 12px; border-radius:999px; letter-spacing:0.5px; text-transform:uppercase;">
                                {{ $statusLabel }}
                            </span>

                            <h1 style="font-size:20px; font-weight:800; color:#0d254c; margin:16px 0 8px;">
                                {{ $headline }}
                            </h1>

                            <p style="font-size:14px; line-height:1.6; color:#334155; margin:0 0 16px;">
                                Halo <strong>{{ $application->user?->name ?? 'Kandidat' }}</strong>,
                            </p>

                            <p style="font-size:14px; line-height:1.6; color:#475569; margin:0 0 24px;">
                                {{ $messageBody }}
                            </p>

                            <!-- Summary Box -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; margin-bottom:24px;">
                                <tr>
                                    <td style="padding:14px 18px; font-size:13px;">
                                        <div style="color:#64748b; font-size:11px; text-transform:uppercase; font-weight:700;">Posisi yang Dilamar</div>
                                        <div style="color:#0d254c; font-weight:700; margin-top:2px;">{{ $application->jobListing?->title ?? '-' }}</div>
                                    </td>
                                    <td style="padding:14px 18px; font-size:13px; text-align:right;">
                                        <div style="color:#64748b; font-size:11px; text-transform:uppercase; font-weight:700;">Departemen</div>
                                        <div style="color:#0d254c; font-weight:700; margin-top:2px;">{{ $application->jobListing?->department ?? '-' }}</div>
                                    </td>
                                </tr>
                            </table>

                            <a href="{{ route('applicant.applications') }}"
                               style="display:inline-block; background-color:#0d254c; color:#ffffff; text-decoration:none; font-size:13px; font-weight:700; padding:12px 24px; border-radius:999px;">
                                Lihat Status Lamaran
                            </a>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#f8fafc; padding:18px 32px; border-top:1px solid #e2e8f0; font-size:11px; color:#94a3b8;">
                            Email ini dikirim otomatis oleh sistem rekrutmen PT Talenvyra Sinergi Indonesia. Mohon tidak membalas email ini.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>