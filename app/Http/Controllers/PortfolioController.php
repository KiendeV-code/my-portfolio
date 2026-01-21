<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View {
        return view('pages.home');
    }

    public function projects(): View {
        return view('pages.projects');
    }

    public function contact(): View {
        return view('pages.contact');
    }
}