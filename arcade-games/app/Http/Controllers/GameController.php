<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        $games = [
            [
                'id' => 1,
                'name' => 'Змейка',
                'slug' => 'snake',
                'description' => 'Классическая игра змейка',
                'color' => '#27ae60'
            ],
            [
                'id' => 2,
                'name' => 'Тетрис',
                'slug' => 'tetris',
                'description' => 'Классический тетрис',
                'color' => '#e74c3c'
            ],
            [
                'id' => 3,
                'name' => 'Пакман',
                'slug' => 'pacman',
                'description' => 'Аркадная игра Пакман',
                'color' => '#f39c12'
            ]
        ];

        return view('games.index', compact('games'));
    }

    public function show($slug)
    {
        $games = [
            'snake' => [
                'name' => 'Змейка',
                'description' => 'Управляйте змейкой и собирайте еду! Стрелки для управления.',
                'color' => '#27ae60'
            ],
            'tetris' => [
                'name' => 'Тетрис',
                'description' => 'Собирайте линии из падающих блоков! Стрелки для управления, пробел для поворота.',
                'color' => '#e74c3c'
            ],
            'pacman' => [
                'name' => 'Пакман',
                'description' => 'Убегайте от призраков и собирайте точки! Стрелки для управления.',
                'color' => '#f39c12'
            ]
        ];

        if (!array_key_exists($slug, $games)) {
            abort(404);
        }

        $game = $games[$slug];

        return view('games.show', compact('game', 'slug'));
    }
}