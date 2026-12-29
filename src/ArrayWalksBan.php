<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoArrayWalkOrIteratorApply;

use IanFlanagan\PhpstanNameBans\Report;
use IanFlanagan\PhpstanNameBans\UseBan;
use Override;
use PhpParser\Node\Expr;
use PHPStan\Analyser\Scope;

final readonly class ArrayWalksBan implements UseBan
{
    #[Override]
    public function names(): array
    {
        return [
            'array_walk()',
            'array_walk_recursive()',
            'iterator_apply()',
        ];
    }

    #[Override]
    public function allows(string $name, Expr $use, Scope $scope): bool
    {
        return false;
    }

    #[Override]
    public function report(string $name): Report
    {
        return new Report('noArrayWalkOrIteratorApply.use', 'runs a function for each element only for its effect', 'Use a `foreach` loop.');
    }
}
