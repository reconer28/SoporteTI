<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UsuarioMiddleware
{
    public function handle(Request $peticion, Closure $siguiente): Response
    {
        if ($peticion->user()->role === 'admin') {
            if ($peticion->isMethod('GET')) {
                return redirect()->route('admin.tickets.index');
            }

            abort(403);
        }

        abort_unless($peticion->user()->role === 'user', 403);

        return $siguiente($peticion);
    }
}
