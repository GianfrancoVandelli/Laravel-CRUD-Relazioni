<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
    // Pagina di benvenuto
    public function welcome()
    {
        return view('pages.welcome');
    }

    // Pagina manga
    public function manga()
    {
        $manga = [
            (object)[
                'id' => 1,
                'title' => 'Naruto',
                'price' => 10.99,
                'category' => 'Shonen',
                'image' => asset('images/naruto.jpg')
            ],
            (object)[
                'id' => 2,
                'title' => 'One Piece',
                'price' => 9.99,
                'category' => 'Avventura',
                'image' => asset('images/onepiece.jpg')
            ]
        ];
        return view('pages.manga', compact('manga'));
    }

    // Pagina videogiochi
    public function games()
    {
        $games = [
            (object)[
                'id' => 1,
                'title' => 'The Legend of Zelda',
                'price' => 59.99,
                'category' => 'Azione',
                'image' => asset('images/zelda.jpg')
            ],
            (object)[
                'id' => 2,
                'title' => 'Super Mario Odyssey',
                'price' => 49.99,
                'category' => 'Platform',
                'image' => asset('images/mario.jpg')
            ]
        ];
        return view('pages.games', compact('games'));
    }
}