<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $peticion, Closure $siguiente): Response
    {
        abort_unless($peticion->user()?->role === 'admin', 403);

        return $siguiente($peticion);
    }
}
