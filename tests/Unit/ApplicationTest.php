<?php

use Psr\Container\NotFoundExceptionInterface;

it('create application from psr-11 container', function () {
    $container = new \Xiaker\Gourd\Container();
    $app = new \Synod\Plonker\Application($container);
})->throws(NotFoundExceptionInterface::class);
