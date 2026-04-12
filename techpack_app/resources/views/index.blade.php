<!DOCTYPE html>
<html>
<head>
    <title>Tech Pack System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f5f5f5; min-height: 100vh; }
        .container { max-width: 800px; margin: 0 auto; padding: 40px 20px; }
        h1 { color: #333; margin-bottom: 30px; font-size: 28px; }
        .card { background: white; border-radius: 8px; padding: 20px; margin-bottom: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .card h2 { color: #333; font-size: 20px; margin-bottom: 10px; }
        .status { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .status-FINALIZED { background: #d4edda; color: #155724; }
        .status-AVAILABLE { background: #cce5ff; color: #004085; }
        .status-DRAFT { background: #fff3cd; color: #856404; }
        .status-INCOMPLETE { background: #f8d7da; color: #721c24; }
        .btn { display: inline-block; padding: 8px 16px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .btn:hover { background: #0056b3; }
        .empty { color: #666; font-style: italic; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tech Packs</h1>
        
        @if($techPacks->count() === 0)
            <p class="empty">No tech packs yet.</p>
        @else
            @foreach($techPacks as $tp)
                <div class="card">
                    <h2>{{ $tp->title }}</h2>
                    <p>
                        <span class="status status-{{ $tp->status }}">{{ $tp->status }}</span>
                    </p>
                    <br>
                    <a href="/vendor/tech-packs/{{ $tp->id }}" class="btn">View Details</a>
                </div>
            @endforeach
        @endif
    </div>
</body>
</html>