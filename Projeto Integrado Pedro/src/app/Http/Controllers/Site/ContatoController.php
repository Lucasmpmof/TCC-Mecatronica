<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ContatoController extends Controller
{
    public function contato()
    {
        return view('site.contato.contato');
    }
}