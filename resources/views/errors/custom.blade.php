<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $shortMessage ?? $message ?? 'Error' }} - FAFGEN Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .error-container {
            max-width: 500px;
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            text-align: center;
        }
        .error-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 40px;
        }
        .error-404 .error-icon, .error-419 .error-icon { background: #fef3c7; }
        .error-500 .error-icon { background: #fee2e2; }
        .error-403 .error-icon { background: #f3e9cf; }
        .error-other .error-icon { background: #e0e7ff; }

        h1 { font-size: 24px; color: #1f2937; margin-bottom: 12px; }
        p { color: #6b7280; font-size: 14px; line-height: 1.6; margin-bottom: 24px; }

        .solutions {
            text-align: left;
            margin-top: 24px;
            padding: 20px;
            background: #f8f1de;
            border-radius: 12px;
        }
        .solutions h3 {
            font-size: 14px;
            color: #166534;
            margin-bottom: 12px;
        }
        .solutions ul { list-style: none; padding: 0; }
        .solutions li {
            font-size: 13px;
            color: #15803d;
            padding: 6px 0;
            padding-left: 20px;
            position: relative;
        }
        .solutions li:before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #a57c36;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #a57c36;
            color: white;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s;
            margin-top: 16px;
        }
        .btn:hover { background: #765717; }

        .back-link {
            display: block;
            margin-top: 16px;
            font-size: 13px;
            color: #6b7280;
            text-decoration: none;
        }
        .back-link:hover { color: #a57c36; }
    </style>
</head>
<body>
    <div class="error-container error-{{ $code }}">
        <div class="error-icon">
            @if($code == 404) 🛒 @elseif($code == 403) 🔒 @elseif($code == 419) ⏰ @elseif($code == 500) ⚠️ @else 📋 @endif
        </div>

        <h1>{{ $shortMessage ?? $message ?? 'Terjadi kesalahan' }}</h1>
        <p>{{ $longMessage ?? $message ?? __('messages.error_occurred') }}</p>

        @if(!empty($suggestions))
        <div class="solutions">
            <h3>💡 Kemungkinan Solusi:</h3>
            <ul>
                @foreach($suggestions as $suggestion)
                    <li>{{ $suggestion }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <a href="javascript:history.back()" class="btn">← Kembali</a>
        <br>
        <a href="{{ route('admin.dashboard') }}" class="back-link">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
