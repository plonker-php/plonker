<?php

namespace Synod\Plonker\Server;

use Synod\Plonker\Application;

abstract class AbstractServer implements ServerInterface
{
    public function __construct(public readonly Application $plonker)
    {
    }
}
