<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Аркадные игры</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #000000ff 0%, #ffffffff 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        h1 {
            color: white;
            font-size: 3em;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
            margin-bottom: 10px;
        }
        .subtitle {
            color: rgba(255,255,255,0.8);
            font-size: 1.2em;
        }
        .games-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }
        .game-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
            text-decoration: none;
            color: #333;
            transition: all 0.3s ease;
            border: 3px solid transparent;
        }
        .game-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        .game-title {
            font-size: 28px;
            margin-bottom: 15px;
            color: #2c3e50;
        }
        .game-description {
            color: #7f8c8d;
            font-size: 16px;
            line-height: 1.5;
        }
        .game-icon {
            font-size: 60px;
            margin-bottom: 20px;
        }
        .snake-card { border-color: #00ff6aff; }
        .snake-card:hover { background: linear-gradient(135deg, #000000ff 0%, #ffffffff 100%);; color: white; }
        .snake-card:hover .game-title,
        .snake-card:hover .game-description { color: white; }
        
        .tetris-card { border-color: #0051ffff; }
        .tetris-card:hover { background:linear-gradient(135deg, #000000ff 0%, #ffffffff 100%);; color: white; }
        .tetris-card:hover .game-title,
        .tetris-card:hover .game-description { color: white; }
        
        .pacman-card { border-color: #fd8f00ff; }
        .pacman-card:hover { background: linear-gradient(135deg, #000000ff 0%, #ffffffff 100%);; color: white; }
        .pacman-card:hover .game-title,
        .pacman-card:hover .game-description { color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1> Аркадные игры</h1>
            <p class="subtitle">Выберите игру и окунитесь в мир классических аркад!</p>
        </div>
        
        <div class="games-grid">
            @foreach($games as $game)
            <a href="{{ route('games.show', $game['slug']) }}" 
               class="game-card {{ $game['slug'] }}-card">
                <div class="game-icon">
                    @if($game['slug'] === 'snake') 
                    @elseif($game['slug'] === 'tetris') 
                    @elseif($game['slug'] === 'pacman') 
                    @endif
                </div>
                <h2 class="game-title">{{ $game['name'] }}</h2>
                <p class="game-description">{{ $game['description'] }}</p>
            </a>
            @endforeach
        </div>
    </div>
</body>
</html>