<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index() {
        return $this->serveHtml('index.html');
    }

    private function serveHtml($filename){
        $path = base_path('frontend/'. $filename);

        if (file_exists($path)){
            return response()->file($path);
        }

        // fallback per puntare al homepage in caso la pagina non esistesse (adatto a sito multipagina)
        return response()->file(base_path('frontend/index.html'));
    }
}
