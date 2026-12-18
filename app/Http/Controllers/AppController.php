<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AppController extends Controller
{
    /**
     *
     */
    public function index(): Response
    {
        return Inertia::render("auth/entrar");
    }
}
