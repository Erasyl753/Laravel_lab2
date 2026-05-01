<!DOCTYPE html>
<html>
<head>
    <title>Laravel Lab</title>
    <style>
        body { font-family: sans-serif; padding: 50px; background: #f4f4f4; }
        .card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        h3 { color: #666; margin-top: 20px; }
        li { margin-bottom: 10px; font-size: 1.1em; }
    </style>
</head>
<body>
    <div class="card">
        <h1>{{ $name }}</h1>
        <h3>Steps completed:</h3>
        <ul>
            @foreach($items as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>
</body>
</html>