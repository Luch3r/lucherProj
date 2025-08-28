<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $game['name'] }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, {{ $game['color'] }}20, {{ $game['color'] }}40);
            margin: auto;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .game-title {
            text-align: center;
            color: {{ $game['color'] }};
            margin-bottom: 20px;
            font-size: 2.5em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        .game-description {
            text-align: center;
            color: #7f8c8d;
            font-size: 1.1em;
            margin-bottom: 30px;
        }
        .game-container {
            border: 3px solid {{ $game['color'] }};
            background: #000;
            margin: 20px 0;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 500px;
        }
        .back-button {
            display: inline-block;
            padding: 12px 25px;
            background: {{ $game['color'] }};
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .back-button:hover {
            background: {{ $game['color'] }}dd;
            transform: translateY(-2px);
        }
        .score-display {
            text-align: center;
            font-size: 1.2em;
            color: #2c3e50;
            margin: 15px 0;
            font-weight: bold;
        }
        .controls-info {
            text-align: center;
            color: #7f8c8d;
            font-style: italic;
            margin-top: 15px;
        }
        .game-over {
            color: #e74c3c;
            font-size: 2em;
            text-align: center;
            display: none;
        }
        .restart-button {
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            display: none;
            margin: 10px auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('games.index') }}" class="back-button">← Назад к играм</a>
        
        <h1 class="game-title">{{ $game['name'] }}</h1>
        <p class="game-description">{{ $game['description'] }}</p>
        
        <div class="score-display">
            Счет: <span id="score">0</span>
        </div>
        
        <div class="game-container">
            @if($slug === 'snake')
                <canvas id="game-canvas" width="400" height="400"></canvas>
            @elseif($slug === 'tetris')
                <canvas id="game-canvas" width="300" height="600"></canvas>
            @elseif($slug === 'pacman')
                <canvas id="game-canvas" width="448" height="496"></canvas>
            @endif
            
            <div id="game-over" class="game-over">Игра окончена!</div>
        </div>
        
        <button id="restart-button" class="restart-button">Играть снова</button>
        <p class="controls-info">Используйте стрелки на клавиатуре для управления</p>
    </div>

    <script>
        // Общие переменные
        const canvas = document.getElementById('game-canvas');
        const ctx = canvas.getContext('2d');
        const scoreElement = document.getElementById('score');
        const gameOverElement = document.getElementById('game-over');
        const restartButton = document.getElementById('restart-button');
        
        let score = 0;
        let gameInterval;
        let isGameOver = false;

        @if($slug === 'snake')
        // ===== ЗМЕЙКА =====
        const gridSize = 20;
        const gridWidth = canvas.width / gridSize;
        const gridHeight = canvas.height / gridSize;
        
        let snake = [{x: 10, y: 10}];
        let food = {x: 15, y: 15};
        let direction = 'right';
        let nextDirection = 'right';
        let gameSpeed = 150;
        
        function drawSnake() {
            ctx.fillStyle = '#27ae60';
            snake.forEach((segment, index) => {
                if (index === 0) {
                    ctx.fillStyle = '#2ecc71'; // Голова другого цвета
                } else {
                    ctx.fillStyle = '#27ae60';
                }
                ctx.fillRect(segment.x * gridSize, segment.y * gridSize, gridSize, gridSize);
                
                // Глаза у головы
                if (index === 0) {
                    ctx.fillStyle = '#000';
                    const eyeSize = gridSize / 5;
                    if (direction === 'right') {
                        ctx.fillRect((segment.x + 0.7) * gridSize, (segment.y + 0.2) * gridSize, eyeSize, eyeSize);
                        ctx.fillRect((segment.x + 0.7) * gridSize, (segment.y + 0.7) * gridSize, eyeSize, eyeSize);
                    } else if (direction === 'left') {
                        ctx.fillRect((segment.x + 0.2) * gridSize, (segment.y + 0.2) * gridSize, eyeSize, eyeSize);
                        ctx.fillRect((segment.x + 0.2) * gridSize, (segment.y + 0.7) * gridSize, eyeSize, eyeSize);
                    } else if (direction === 'up') {
                        ctx.fillRect((segment.x + 0.2) * gridSize, (segment.y + 0.2) * gridSize, eyeSize, eyeSize);
                        ctx.fillRect((segment.x + 0.7) * gridSize, (segment.y + 0.2) * gridSize, eyeSize, eyeSize);
                    } else if (direction === 'down') {
                        ctx.fillRect((segment.x + 0.2) * gridSize, (segment.y + 0.7) * gridSize, eyeSize, eyeSize);
                        ctx.fillRect((segment.x + 0.7) * gridSize, (segment.y + 0.7) * gridSize, eyeSize, eyeSize);
                    }
                }
            });
        }
        
        function drawFood() {
            ctx.fillStyle = '#e74c3c';
            ctx.beginPath();
            ctx.arc(
                (food.x + 0.5) * gridSize,
                (food.y + 0.5) * gridSize,
                gridSize / 2,
                0,
                Math.PI * 2
            );
            ctx.fill();
        }
        
        function updateSnake() {
            direction = nextDirection;
            const head = {...snake[0]};
            
            switch(direction) {
                case 'up': head.y--; break;
                case 'down': head.y++; break;
                case 'left': head.x--; break;
                case 'right': head.x++; break;
            }
            
            // Проверка столкновения со стеной
            if (head.x < 0 || head.x >= gridWidth || head.y < 0 || head.y >= gridHeight) {
                gameOver();
                return;
            }
            
            // Проверка столкновения с собой
            for (let i = 0; i < snake.length; i++) {
                if (snake[i].x === head.x && snake[i].y === head.y) {
                    gameOver();
                    return;
                }
            }
            
            snake.unshift(head);
            
            // Проверка съедания еды
            if (head.x === food.x && head.y === food.y) {
                score += 10;
                scoreElement.textContent = score;
                
                // Генерируем новую еду
                do {
                    food = {
                        x: Math.floor(Math.random() * gridWidth),
                        y: Math.floor(Math.random() * gridHeight)
                    };
                } while (snake.some(segment => segment.x === food.x && segment.y === food.y));
                
                // Увеличиваем скорость
                if (gameSpeed > 50) {
                    gameSpeed -= 5;
                    clearInterval(gameInterval);
                    gameInterval = setInterval(updateSnake, gameSpeed);
                }
            } else {
                snake.pop();
            }
        }
        
        function draw() {
            // Очистка canvas
            ctx.fillStyle = '#2c3e50';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            
            // Рисуем сетку
            ctx.strokeStyle = '#34495e';
            ctx.lineWidth = 0.5;
            for (let x = 0; x < canvas.width; x += gridSize) {
                ctx.beginPath();
                ctx.moveTo(x, 0);
                ctx.lineTo(x, canvas.height);
                ctx.stroke();
            }
            for (let y = 0; y < canvas.height; y += gridSize) {
                ctx.beginPath();
                ctx.moveTo(0, y);
                ctx.lineTo(canvas.width, y);
                ctx.stroke();
            }
            
            drawFood();
            drawSnake();
        }
        
        function update() {
            updateSnake();
            if (!isGameOver) {
                draw();
            }
        }

        @elseif($slug === 'tetris')
        // ===== ТЕТРИС =====
        const BLOCK_SIZE = 30;
        const COLS = 10;
        const ROWS = 20;
        
        const shapes = [
            [[1, 1, 1, 1]], // I
            [[1, 1], [1, 1]], // O
            [[1, 1, 1], [0, 1, 0]], // T
            [[1, 1, 1], [1, 0, 0]], // L
            [[1, 1, 1], [0, 0, 1]], // J
            [[0, 1, 1], [1, 1, 0]], // S
            [[1, 1, 0], [0, 1, 1]]  // Z
        ];
        
        const colors = ['#00ffff', '#ffff00', '#ff00ff', '#ff7f00', '#0000ff', '#00ff00', '#ff0000'];
        
        let board = Array(ROWS).fill().map(() => Array(COLS).fill(0));
        let currentPiece;
        let currentX, currentY;
        let currentRotation = 0;
        let gameSpeed = 500;
        
        function getRandomPiece() {
            const shapeIndex = Math.floor(Math.random() * shapes.length);
            return {
                shape: shapes[shapeIndex],
                color: colors[shapeIndex]
            };
        }
        
        function newPiece() {
            currentPiece = getRandomPiece();
            currentX = Math.floor(COLS / 2) - Math.floor(currentPiece.shape[0].length / 2);
            currentY = 0;
            currentRotation = 0;
            
            if (checkCollision()) {
                gameOver();
            }
        }
        
        function rotatePiece() {
            const oldRotation = currentRotation;
            currentRotation = (currentRotation + 1) % 4;
            
            // Поворот матрицы
            let newShape = currentPiece.shape;
            for (let i = 0; i < currentRotation; i++) {
                newShape = newShape[0].map((_, i) => 
                    newShape.map(row => row[i]).reverse()
                );
            }
            
            const oldShape = currentPiece.shape;
            currentPiece.shape = newShape;
            
            if (checkCollision()) {
                currentPiece.shape = oldShape;
                currentRotation = oldRotation;
            }
        }
        
        function checkCollision() {
            for (let y = 0; y < currentPiece.shape.length; y++) {
                for (let x = 0; x < currentPiece.shape[y].length; x++) {
                    if (currentPiece.shape[y][x] !== 0) {
                        const newX = currentX + x;
                        const newY = currentY + y;
                        
                        if (newX < 0 || newX >= COLS || newY >= ROWS || (newY >= 0 && board[newY][newX] !== 0)) {
                            return true;
                        }
                    }
                }
            }
            return false;
        }
        
        function lockPiece() {
            for (let y = 0; y < currentPiece.shape.length; y++) {
                for (let x = 0; x < currentPiece.shape[y].length; x++) {
                    if (currentPiece.shape[y][x] !== 0) {
                        if (currentY + y >= 0) {
                            board[currentY + y][currentX + x] = currentPiece.color;
                        }
                    }
                }
            }
            
            // Проверка линий
            checkLines();
            newPiece();
        }
        
        function checkLines() {
            let linesCleared = 0;
            for (let y = ROWS - 1; y >= 0; y--) {
                if (board[y].every(cell => cell !== 0)) {
                    board.splice(y, 1);
                    board.unshift(Array(COLS).fill(0));
                    linesCleared++;
                    y++; // Проверить эту же позицию снова
                }
            }
            
            if (linesCleared > 0) {
                score += linesCleared * 100;
                scoreElement.textContent = score;
            }
        }
        
        function drawBoard() {
            ctx.fillStyle = '#2c3e50';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            
            // Рисуем границы
            ctx.strokeStyle = '#34495e';
            ctx.lineWidth = 2;
            ctx.strokeRect(0, 0, COLS * BLOCK_SIZE, ROWS * BLOCK_SIZE);
            
            // Рисуем блоки на доске
            for (let y = 0; y < ROWS; y++) {
                for (let x = 0; x < COLS; x++) {
                    if (board[y][x] !== 0) {
                        ctx.fillStyle = board[y][x];
                        ctx.fillRect(x * BLOCK_SIZE, y * BLOCK_SIZE, BLOCK_SIZE, BLOCK_SIZE);
                        
                        ctx.strokeStyle = '#000';
                        ctx.lineWidth = 1;
                        ctx.strokeRect(x * BLOCK_SIZE, y * BLOCK_SIZE, BLOCK_SIZE, BLOCK_SIZE);
                    }
                }
            }
            
            // Рисуем текущую фигуру
            if (currentPiece) {
                for (let y = 0; y < currentPiece.shape.length; y++) {
                    for (let x = 0; x < currentPiece.shape[y].length; x++) {
                        if (currentPiece.shape[y][x] !== 0) {
                            ctx.fillStyle = currentPiece.color;
                            ctx.fillRect(
                                (currentX + x) * BLOCK_SIZE,
                                (currentY + y) * BLOCK_SIZE,
                                BLOCK_SIZE,
                                BLOCK_SIZE
                            );
                            
                            ctx.strokeStyle = '#000';
                            ctx.lineWidth = 1;
                            ctx.strokeRect(
                                (currentX + x) * BLOCK_SIZE,
                                (currentY + y) * BLOCK_SIZE,
                                BLOCK_SIZE,
                                BLOCK_SIZE
                            );
                        }
                    }
                }
            }
        }
        
        function updateTetris() {
            currentY++;
            if (checkCollision()) {
                currentY--;
                lockPiece();
            }
            drawBoard();
        }

        @elseif($slug === 'pacman')
        // ===== ПАКМАН =====
        const CELL_SIZE = 16;
        const MAZE_WIDTH = 28;
        const MAZE_HEIGHT = 31;
        
        // Простая карта лабиринта (0 - стена, 1 - точка, 2 - пустота)
        const maze = [
            [0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0],
            [0,1,1,1,1,1,1,1,1,1,1,1,1,0,0,1,1,1,1,1,1,1,1,1,1,1,1,0],
            [0,1,0,0,0,0,1,0,0,0,0,0,1,0,0,1,0,0,0,0,0,1,0,0,0,0,1,0],
            [0,1,0,0,0,0,1,0,0,0,0,0,1,0,0,1,0,0,0,0,0,1,0,0,0,0,1,0],
            [0,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,0],
            [0,1,0,0,0,0,1,0,0,1,0,0,0,0,0,0,0,0,1,0,0,1,0,0,0,0,1,0],
            [0,1,1,1,1,1,1,0,0,1,1,1,1,0,0,1,1,1,1,0,0,1,1,1,1,1,1,0],
            [0,0,0,0,0,0,1,0,0,0,0,0,2,0,0,2,0,0,0,0,0,1,0,0,0,0,0,0],
            [0,0,0,0,0,0,1,0,0,0,0,0,2,0,0,2,0,0,0,0,0,1,0,0,0,0,0,0],
            [0,0,0,0,0,0,1,0,0,2,2,2,2,2,2,2,2,2,2,0,0,1,0,0,0,0,0,0],
            [0,0,0,0,0,0,1,0,0,2,0,0,0,0,0,0,0,0,2,0,0,1,0,0,0,0,0,0],
            [0,0,0,0,0,0,1,0,0,2,0,2,2,2,2,2,2,0,2,0,0,1,0,0,0,0,0,0],
            [0,1,1,1,1,1,1,2,2,2,0,2,2,2,2,2,2,0,2,2,2,1,1,1,1,1,1,0],
            [0,1,0,0,0,0,1,0,0,2,0,2,2,2,2,2,2,0,2,0,0,1,0,0,0,0,1,0],
            [0,1,1,1,1,1,1,0,0,2,0,0,0,0,0,0,0,0,2,0,0,1,1,1,1,1,1,0],
            [0,0,0,0,0,0,1,0,0,2,0,0,0,0,0,0,0,0,2,0,0,1,0,0,0,0,0,0],
            [0,0,0,0,0,0,1,0,0,2,2,2,2,2,2,2,2,2,2,0,0,1,0,0,0,0,0,0],
            [0,0,0,0,0,0,1,0,0,2,0,0,0,0,0,0,0,0,2,0,0,1,0,0,0,0,0,0],
            [0,0,0,0,0,0,1,0,0,2,0,0,0,0,0,0,0,0,2,0,0,1,0,0,0,0,0,0],
            [0,1,1,1,1,1,1,1,1,1,1,1,1,0,0,1,1,1,1,1,1,1,1,1,1,1,1,0],
            [0,1,0,0,0,0,1,0,0,0,0,0,1,0,0,1,0,0,0,0,0,1,0,0,0,0,1,0],
            [0,1,1,1,0,0,1,1,1,1,1,1,1,2,2,1,1,1,1,1,1,1,0,0,1,1,1,0],
            [0,0,0,1,0,0,1,0,0,1,0,0,0,0,0,0,0,0,1,0,0,1,0,0,1,0,0,0],
            [0,0,0,1,0,0,1,0,0,1,0,0,0,0,0,0,0,0,1,0,0,1,0,0,1,0,0,0],
            [0,1,1,1,1,1,1,0,0,1,1,1,1,0,0,1,1,1,1,0,0,1,1,1,1,1,1,0],
            [0,1,0,0,0,0,0,0,0,0,0,0,1,0,0,1,0,0,0,0,0,0,0,0,0,0,1,0],
            [0,1,0,0,0,0,0,0,0,0,0,0,1,0,0,1,0,0,0,0,0,0,0,0,0,0,1,0],
            [0,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,0],
            [0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0]
        ];
        
        let pacman = { x: 14, y: 23, direction: 'right', nextDirection: 'right' };
        let dots = [];
        let ghosts = [
            { x: 13, y: 11, color: '#ff0000' },
            { x: 14, y: 11, color: '#ff00ff' },
            { x: 15, y: 11, color: '#00ffff' }
        ];
        
        function initDots() {
            dots = [];
            for (let y = 0; y < MAZE_HEIGHT; y++) {
                for (let x = 0; x < MAZE_WIDTH; x++) {
                    if (maze[y][x] === 1) {
                        dots.push({ x, y });
                    }
                }
            }
        }
        
        function drawMaze() {
            ctx.fillStyle = '#000';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            
            // Рисуем стены
            ctx.fillStyle = '#0000ff';
            for (let y = 0; y < MAZE_HEIGHT; y++) {
                for (let x = 0; x < MAZE_WIDTH; x++) {
                    if (maze[y][x] === 0) {
                        ctx.fillRect(x * CELL_SIZE, y * CELL_SIZE, CELL_SIZE, CELL_SIZE);
                    }
                }
            }
            
            // Рисуем точки
            ctx.fillStyle = '#fff';
            dots.forEach(dot => {
                ctx.beginPath();
                ctx.arc(
                    (dot.x + 0.5) * CELL_SIZE,
                    (dot.y + 0.5) * CELL_SIZE,
                    CELL_SIZE / 6,
                    0,
                    Math.PI * 2
                );
                ctx.fill();
            });
        }
        
        function drawPacman() {
            ctx.fillStyle = '#ff0';
            ctx.beginPath();
            
            let startAngle, endAngle;
            switch (pacman.direction) {
                case 'right':
                    startAngle = 0.2 * Math.PI;
                    endAngle = 1.8 * Math.PI;
                    break;
                case 'left':
                    startAngle = 1.2 * Math.PI;
                    endAngle = 0.8 * Math.PI;
                    break;
                case 'up':
                    startAngle = 1.7 * Math.PI;
                    endAngle = 0.3 * Math.PI;
                    break;
                case 'down':
                    startAngle = 0.7 * Math.PI;
                    endAngle = 1.3 * Math.PI;
                    break;
            }
            
            ctx.arc(
                (pacman.x + 0.5) * CELL_SIZE,
                (pacman.y + 0.5) * CELL_SIZE,
                CELL_SIZE / 2,
                startAngle,
                endAngle
            );
            ctx.lineTo((pacman.x + 0.5) * CELL_SIZE, (pacman.y + 0.5) * CELL_SIZE);
            ctx.fill();
        }
        
        function drawGhosts() {
            ghosts.forEach(ghost => {
                ctx.fillStyle = ghost.color;
                
                // Тело призрака
                ctx.beginPath();
                ctx.arc(
                    (ghost.x + 0.5) * CELL_SIZE,
                    (ghost.y + 0.5) * CELL_SIZE - 2,
                    CELL_SIZE / 2 - 2,
                    Math.PI,
                    0,
                    false
                );
                ctx.lineTo((ghost.x + 1) * CELL_SIZE, (ghost.y + 0.5) * CELL_SIZE + CELL_SIZE / 2 - 4);
                
                for (let i = 0; i < 3; i++) {
                    ctx.lineTo(
                        (ghost.x + 0.75 - i * 0.25) * CELL_SIZE,
                        (ghost.y + 0.5) * CELL_SIZE + CELL_SIZE / 2 - 8
                    );
                    ctx.lineTo(
                        (ghost.x + 0.5 - i * 0.25) * CELL_SIZE,
                        (ghost.y + 0.5) * CELL_SIZE + CELL_SIZE / 2 - 4
                    );
                }
                
                ctx.fill();
                
                // Глаза
                ctx.fillStyle = 'white';
                ctx.beginPath();
                ctx.arc(
                    (ghost.x + 0.3) * CELL_SIZE,
                    (ghost.y + 0.4) * CELL_SIZE,
                    CELL_SIZE / 6,
                    0,
                    Math.PI * 2
                );
                ctx.arc(
                    (ghost.x + 0.7) * CELL_SIZE,
                    (ghost.y + 0.4) * CELL_SIZE,
                    CELL_SIZE / 6,
                    0,
                    Math.PI * 2
                );
                ctx.fill();
                
                // Зрачки
                ctx.fillStyle = '#000';
                ctx.beginPath();
                ctx.arc(
                    (ghost.x + 0.25) * CELL_SIZE,
                    (ghost.y + 0.4) * CELL_SIZE,
                    CELL_SIZE / 12,
                    0,
                    Math.PI * 2
                );
                ctx.arc(
                    (ghost.x + 0.65) * CELL_SIZE,
                    (ghost.y + 0.4) * CELL_SIZE,
                    CELL_SIZE / 12,
                    0,
                    Math.PI * 2
                );
                ctx.fill();
            });
        }
        
        function movePacman() {
            pacman.direction = pacman.nextDirection;
            
            let newX = pacman.x;
            let newY = pacman.y;
            
            switch (pacman.direction) {
                case 'right': newX++; break;
                case 'left': newX--; break;
                case 'up': newY--; break;
                case 'down': newY++; break;
            }
            
            // Проверка столкновения со стеной
            if (newX >= 0 && newX < MAZE_WIDTH && newY >= 0 && newY < MAZE_HEIGHT && 
                maze[newY][newX] !== 0) {
                pacman.x = newX;
                pacman.y = newY;
            }
            
            // Сбор точек
            const dotIndex = dots.findIndex(dot => dot.x === pacman.x && dot.y === pacman.y);
            if (dotIndex !== -1) {
                dots.splice(dotIndex, 1);
                score += 10;
                scoreElement.textContent = score;
                
                if (dots.length === 0) {
                    // Победа!
                    score += 500;
                    scoreElement.textContent = score;
                    gameOver();
                }
            }
        }
        
        function moveGhosts() {
            ghosts.forEach(ghost => {
                const directions = ['up', 'down', 'left', 'right'];
                const validDirections = directions.filter(dir => {
                    let testX = ghost.x;
                    let testY = ghost.y;
                    
                    switch (dir) {
                        case 'right': testX++; break;
                        case 'left': testX--; break;
                        case 'up': testY--; break;
                        case 'down': testY++; break;
                    }
                    
                    return testX >= 0 && testX < MAZE_WIDTH && 
                           testY >= 0 && testY < MAZE_HEIGHT && 
                           maze[testY][testX] !== 0;
                });
                
                if (validDirections.length > 0) {
                    const randomDir = validDirections[Math.floor(Math.random() * validDirections.length)];
                    
                    switch (randomDir) {
                        case 'right': ghost.x++; break;
                        case 'left': ghost.x--; break;
                        case 'up': ghost.y--; break;
                        case 'down': ghost.y++; break;
                    }
                }
                
                // Проверка столкновения с призраком
                if (Math.abs(ghost.x - pacman.x) < 0.5 && Math.abs(ghost.y - pacman.y) < 0.5) {
                    gameOver();
                }
            });
        }
        
        function updatePacman() {
            movePacman();
            moveGhosts();
            drawMaze();
            drawPacman();
            drawGhosts();
        }
        @endif
        
        function gameOver() {
            isGameOver = true;
            clearInterval(gameInterval);
            gameOverElement.style.display = 'block';
            restartButton.style.display = 'block';
        }
        
        function restartGame() {
            isGameOver = false;
            score = 0;
            scoreElement.textContent = score;
            gameOverElement.style.display = 'none';
            restartButton.style.display = 'none';
            
            @if($slug === 'snake')
            snake = [{x: 10, y: 10}];
            food = {x: 15, y: 15};
            direction = 'right';
            nextDirection = 'right';
            gameSpeed = 150;
            clearInterval(gameInterval);
            gameInterval = setInterval(update, gameSpeed);
            draw();
            
            @elseif($slug === 'tetris')
            board = Array(ROWS).fill().map(() => Array(COLS).fill(0));
            clearInterval(gameInterval);
            newPiece();
            gameInterval = setInterval(updateTetris, gameSpeed);
            drawBoard();
            
            @elseif($slug === 'pacman')
            pacman = { x: 14, y: 23, direction: 'right', nextDirection: 'right' };
            initDots();
            ghosts = [
                { x: 13, y: 11, color: '#ff0000' },
                { x: 14, y: 11, color: '#ff00ff' },
                { x: 15, y: 11, color: '#00ffff' }
            ];
            clearInterval(gameInterval);
            gameInterval = setInterval(updatePacman, 200);
            drawMaze();
            drawPacman();
            drawGhosts();
            @endif
        }
        
        // Обработка клавиш
        document.addEventListener('keydown', (e) => {
            if (isGameOver) return;
            
            @if($slug === 'snake')
            switch(e.key) {
                case 'ArrowUp': if (direction !== 'down') nextDirection = 'up'; break;
                case 'ArrowDown': if (direction !== 'up') nextDirection = 'down'; break;
                case 'ArrowLeft': if (direction !== 'right') nextDirection = 'left'; break;
                case 'ArrowRight': if (direction !== 'left') nextDirection = 'right'; break;
            }
            
            @elseif($slug === 'tetris')
            switch(e.key) {
                case 'ArrowLeft': 
                    currentX--;
                    if (checkCollision()) currentX++;
                    break;
                case 'ArrowRight':
                    currentX++;
                    if (checkCollision()) currentX--;
                    break;
                case 'ArrowDown':
                    currentY++;
                    if (checkCollision()) currentY--;
                    break;
                case 'ArrowUp':
                    rotatePiece();
                    break;
                case ' ':
                    // Жесткое падение
                    while (!checkCollision()) {
                        currentY++;
                    }
                    currentY--;
                    lockPiece();
                    break;
            }
            drawBoard();
            
            @elseif($slug === 'pacman')
            switch(e.key) {
                case 'ArrowUp': pacman.nextDirection = 'up'; break;
                case 'ArrowDown': pacman.nextDirection = 'down'; break;
                case 'ArrowLeft': pacman.nextDirection = 'left'; break;
                case 'ArrowRight': pacman.nextDirection = 'right'; break;
            }
            @endif
        });
        
        restartButton.addEventListener('click', restartGame);
        
        // Запуск игры
        @if($slug === 'snake')
        gameInterval = setInterval(update, gameSpeed);
        draw();
        
        @elseif($slug === 'tetris')
        newPiece();
        gameInterval = setInterval(updateTetris, gameSpeed);
        drawBoard();
        
        @elseif($slug === 'pacman')
        initDots();
        gameInterval = setInterval(updatePacman, 200);
        drawMaze();
        drawPacman();
        drawGhosts();
        @endif
    </script>
</body>
</html>