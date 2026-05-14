<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Offline — ClinicOS</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;height:100vh;display:flex;align-items:center;justify-content:center;background:#F3F4F6;padding:24px}
        .card{text-align:center;max-width:400px}
        .icon{width:64px;height:64px;background:#FEF3C7;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 24px}
        .icon svg{width:32px;height:32px;color:#D97706}
        h1{font-size:24px;font-weight:700;color:#111827;margin-bottom:8px}
        p{color:#6B7280;margin-bottom:24px;line-height:1.5}
        .btn{display:inline-flex;align-items:center;padding:10px 20px;background:#2563EB;color:#fff;font-size:14px;font-weight:500;border-radius:8px;text-decoration:none}
        .btn:hover{background:#1D4ED8}
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h1>You're Offline</h1>
        <p>The application cannot connect to the server.<br>Please check your connection and try again.</p>
        <button onclick="location.reload()" class="btn">Retry Connection</button>
    </div>
</body>
</html>
