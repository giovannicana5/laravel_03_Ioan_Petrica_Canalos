<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function homepage() {
        return view('welcome'); 
    }
    public function aboutUs() {
    $dipendenti = [
            [
                'name' => 'Luigi',
                'surname' => 'Verdi',
                'role' => 'Gelataio'
            ],
            [
                'name' => 'Federico',
                'surname' => 'Gialli',
                'role' => 'Sarto'
            ],
            [
                'name' => 'Domenico',
                'surname' => 'Bianchi',
                'role' => 'Venditore di auto'
            ],
            [
                'name' => 'Filippo',
                'surname' => 'Neri',
                'role' => 'Pizzaiolo'
            ]
        ];    
        return view('Chi-Siamo', ['employeers' => $dipendenti]);
    }
    public function service() {
        $negozio = [
            [
                'name' => 'Gelateria',
                'merchandise' => 'Gelati'
            ],
            [
                'name' => 'Lusso',
                'merchandise' => 'Vestiti'
            ],
            [
                'name' => 'Fiat',
                'merchandise' => 'Auto'
            ],
            [
                'name' => 'Pizzeria',
                'merchandise' => 'Pizze'
            ],
        ];
        return view('Servizi', ['shop' => $negozio]);
    }
    public function chiSiamo($name) {
        $dipendenti = [
            [
                'name' => 'Luigi',
                'surname' => 'Verdi',
                'role' => 'Gelataio'
            ],
            [
                'name' => 'Federico',
                'surname' => 'Gialli',
                'role' => 'Sarto'
            ],
            [
                'name' => 'Domenico',
                'surname' => 'Bianchi',
                'role' => 'Venditore di auto'
            ],
            [
                'name' => 'Filippo',
                'surname' => 'Neri',
                'role' => 'Pizzaiolo'
            ]
        ];
        foreach($dipendenti as $employeers) {
            if($name == $employeers['name']) {
                return view('about-us-detail', ['impiegato' => $employeers]);
            }
        }    
    }
    public function dettaglio($name) {
        $negozio = [
            [
                'name' => 'Gelateria',
                'merchandise' => 'Gelati'
            ],
            [
                'name' => 'Lusso',
                'merchandise' => 'Vestiti'
            ],
            [
                'name' => 'Fiat',
                'merchandise' => 'Auto'
            ],
            [
                'name' => 'Pizzeria',
                'merchandise' => 'Pizze'
            ],
        ];
        foreach($negozio as $shop) {
            if($name == $shop) {
                return view('service-detail', ['magazzino' => $shop]);
            }
        }
    }
}

