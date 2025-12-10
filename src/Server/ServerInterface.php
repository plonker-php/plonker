<?php

namespace Synod\Plonker\Server;

interface ServerInterface
{
    public function start(): void;

    public function shutdown(): void;
}
