<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoArrayWalkOrIteratorApply\Tests;

use IanFlanagan\PhpstanNameBans\BannedFunctionCallablesRule;
use IanFlanagan\PhpstanNameBans\BannedMethodCallablesRule;
use IanFlanagan\PhpstanNameBans\BannedStaticMethodCallablesRule;
use IanFlanagan\PhpstanNameBans\BannedUsesRule;
use Override;
use PhpParser\Node;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The rules as rules.neon registers them
 *
 * @extends RuleTestCase<Rule<covariant Node>>
 */
final class ArrayWalksBanTest extends RuleTestCase
{
    /**
     * @var class-string<Rule<covariant Node>>
     */
    private string $rule = BannedUsesRule::class;

    public function test_each_banned_use_is_reported_with_what_to_write_instead(): void
    {
        $this->analyse([__DIR__ . '/data/uses.php'], [
            ['`array_walk()` runs a function for each element only for its effect.', 7, 'Use a `foreach` loop.'],
            ['`array_walk_recursive()` runs a function for each element only for its effect.', 8, 'Use a `foreach` loop.'],
            ['`iterator_apply()` runs a function for each element only for its effect.', 9, 'Use a `foreach` loop.'],
        ]);
    }

    public function test_a_first_class_callable_is_reported_too(): void
    {
        $this->rule = BannedFunctionCallablesRule::class;
        $this->analyse([__DIR__ . '/data/uses.php'], [
            ['`array_walk()` runs a function for each element only for its effect.', 19, 'Use a `foreach` loop.'],
        ]);
    }

    /**
     * @param class-string<Rule<covariant Node>> $rule
     */
    #[DataProvider('rules')]
    public function test_the_ban_is_registered_with_each_rule_that_finds_uses(string $rule): void
    {
        $this->assertContains(self::getContainer()->getByType($rule), self::getContainer()->getServicesByTag('phpstan.rules.rule'));
    }

    /**
     * @return array<string, array{class-string<Rule<covariant Node>>}>
     */
    public static function rules(): array
    {
        return [
            'calls' => [BannedUsesRule::class],
            'callables of functions' => [BannedFunctionCallablesRule::class],
            'callables of methods' => [BannedMethodCallablesRule::class],
            'callables of static methods' => [BannedStaticMethodCallablesRule::class],
        ];
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    /**
     * @return Rule<covariant Node>
     */
    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType($this->rule);
    }
}
