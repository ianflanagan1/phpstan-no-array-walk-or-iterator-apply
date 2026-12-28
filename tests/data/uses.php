<?php

namespace Fixture;

function reported(): void
{
    \array_walk();
    \array_walk_recursive();
    \iterator_apply();
}

function allowed(): void
{
    array_map(null, []);
}

function callables(): void
{
    array_walk(...);
}
