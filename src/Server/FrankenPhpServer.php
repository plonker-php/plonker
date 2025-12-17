<?php

namespace Synod\Plonker\Server;

use Synod\Plonker\Http\Request;

class FrankenPhpServer extends AbstractServer
{
    public function start(): void
    {
        if (!function_exists('frankenphp_handle_request')) {
            echo 'FrankenPHP must be in worker mode to use.';

            exit(1);
        }

        $plonker = $this->plonker;
        ignore_user_abort(true);

        $handler = static function () use (&$request, $plonker) {
            $request = Request::fromGlobals();
            $plonker->handle($request);
        };

        while (true) {
            if (!\frankenphp_handle_request($handler)) {
                break;
            }
        }
    }

    public function shutdown(): void
    {
        $this->running = false;
    }
}
