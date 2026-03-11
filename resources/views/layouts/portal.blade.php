<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pro Contact — Portail Client')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f5f7fa;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .portal-header {
            background: #3490dc;
            color: white;
            padding: 16px 24px;
            text-align: center;
        }
        .portal-header h1 {
            font-size: 20px;
            font-weight: 600;
        }
        .portal-content {
            flex: 1;
            max-width: 800px;
            width: 100%;
            margin: 0 auto;
            padding: 24px 16px;
        }
        .portal-footer {
            background: #f8f9fa;
            text-align: center;
            padding: 16px;
            color: #999;
            font-size: 13px;
            border-top: 1px solid #e9ecef;
        }
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 24px;
            margin-bottom: 16px;
        }
        .card-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
            color: #2d3748;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        .badge-blue { background: #dbeafe; color: #1e40af; }
        .badge-green { background: #d1fae5; color: #065f46; }
        .badge-grey { background: #f3f4f6; color: #6b7280; }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            border: none;
        }
        .btn-primary { background: #3490dc; color: white; }
        .btn-primary:hover { background: #2779bd; }
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .detail-row {
            display: flex;
            padding: 8px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        .detail-label {
            font-weight: 600;
            width: 120px;
            color: #6b7280;
        }
        .detail-value { color: #1f2937; }
        .note-item {
            border-left: 3px solid #e5e7eb;
            padding: 12px 16px;
            margin-bottom: 12px;
            background: #fafafa;
            border-radius: 0 6px 6px 0;
        }
        .note-item.note-client { border-left-color: #10b981; }
        .note-item.note-pro { border-left-color: #3490dc; }
        .note-meta {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 6px;
        }
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
            resize: vertical;
            min-height: 100px;
        }
        textarea:focus {
            outline: none;
            border-color: #3490dc;
            box-shadow: 0 0 0 3px rgba(52,144,220,0.1);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="portal-header">
        <h1>Pro Contact</h1>
    </header>

    <!-- Content -->
    <main class="portal-content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="portal-footer">
        Propulsé par Pro Contact
    </footer>
</body>
</html>
