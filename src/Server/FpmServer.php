<?php

namespace Synod\Plonker\Server;

use Synod\Plonker\Http\Request;

class FpmServer extends AbstractServer
{
    public function start(): void
    {
        $request = Request::fromGlobals();
        $this->plonker->handle($request);
    }

    public function shutdown(): void
    {
    }
}
