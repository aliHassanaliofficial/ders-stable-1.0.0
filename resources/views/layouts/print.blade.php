<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription — {{ $visit->patient->name }}</title>
    <style>
        /* ── Reset for pre-printed paper ─────────────────────────── */
        @page {
            margin: 0;
            size: A4;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 13px;
            color: #1a1a1a;
            background: white;
        }

        /* All spacing lives inside .rx-body — adjust top padding
           to match where the pre-printed header ends on your paper */
        .rx-body {
            padding: 14mm 12mm 10mm 12mm;
        }

        /* ── Typography ───────────────────────────────────────────── */
        .rx-label {
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #6b7280;
            margin-bottom: 3px;
        }

        .rx-value {
            font-size: 13px;
            color: #111827;
        }

        /* ── Patient header strip ─────────────────────────────────── */
        .rx-patient-bar {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 10px;
        }

        .rx-patient-name {
            font-size: 15px;
            font-weight: 600;
            color: #111827;
        }

        .rx-patient-meta {
            font-size: 11px;
            color: #6b7280;
            margin-top: 2px;
        }

        .rx-date {
            text-align: right;
            font-size: 11px;
            color: #6b7280;
        }

        /* ── Diagnosis block ──────────────────────────────────────── */
        .rx-diagnosis {
            margin-bottom: 10px;
            padding: 7px 10px;
            background: #f9fafb;
            border-left: 3px solid #3b82f6;
            border-radius: 0 4px 4px 0;
        }

        /* ── Medication table ─────────────────────────────────────── */
        .rx-section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #374151;
            margin-bottom: 6px;
            padding-bottom: 4px;
            border-bottom: 1px solid #e5e7eb;
        }

        .rx-drug {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 4px 16px;
            padding: 6px 0;
            border-bottom: 1px dashed #e5e7eb;
            page-break-inside: avoid;
        }

        .rx-drug:last-child {
            border-bottom: none;
        }

        .drug-number {
            font-size: 12px;
            font-weight: 700;
            color: #3b82f6;
            margin-right: 6px;
        }

        .drug-name {
            font-size: 13px;
            font-weight: 600;
            color: #111827;
        }

        .drug-detail {
            font-size: 11px;
            color: #4b5563;
            margin-top: 2px;
        }

        .drug-schedule {
            text-align: right;
            font-size: 12px;
            font-weight: 600;
            color: #1d4ed8;
            white-space: nowrap;
        }

        .drug-duration {
            text-align: right;
            font-size: 11px;
            color: #6b7280;
            margin-top: 2px;
        }

        /* ── Footer row ───────────────────────────────────────────── */
        .rx-footer {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px solid #e5e7eb;
        }

        .rx-signature {
            text-align: center;
            padding-top: 24px;
            border-top: 1px solid #9ca3af;
            font-size: 10px;
            color: #9ca3af;
        }

        /* ── No-print helper (screen preview) ────────────────────── */
        .no-print {
            background: #fef9c3;
            border: 1px solid #fde68a;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 12px;
            color: #92400e;
            margin-bottom: 10mm;
        }

        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<div class="rx-body">
    @yield('content')
</div>

<script>
    // Auto-print when opened via the print route
    window.onload = function () {
        window.print();
    };
</script>
</body>
</html>
