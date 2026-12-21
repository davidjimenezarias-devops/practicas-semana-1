<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginaController extends Controller
{
    public function inicio(){
        /**Hace referencia a la pagina inicio en resources/views/paginas */
        return view('paginas.inicio');
    }

    public function servicios(){
        return view('paginas.servicios');
    }

    public function contacto(){
        return view('paginas.contacto');
    }
}
