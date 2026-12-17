<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class AccountController extends Controller
{
    public function __invoke(): View
    {
        return view('account.index');
    }
}
