<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        // Data to be passed to the view
        $data = [
            'name' => 'Hello, MR SALIKH PERNEBEK this is my second lab!. your student Yerasyl',
            'items' => [
                'Installing Laravel', 
                'Creating a Controller', 
                'Configuring Routes'
            ]
        ];

        return view('my_page', $data);
    }
}