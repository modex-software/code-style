<?php

declare(strict_types=1);

namespace Modex\CodeStyle\Tests\Acceptance\Stub\Styled;

use ArrayObject;
use Countable;
use Modex\CodeStyle\Builder;
use Modex\CodeStyle\Rules\DefaultRules;
use Modex\CodeStyle\RulesInterface;

use function Modex\CodeStyle\Tests\helper;

use const Modex\CodeStyle\Tests\VALUE;

final class Imports
{
    public function __construct(
        private readonly RulesInterface $rules = new DefaultRules(),
    ) {}

    public function build(Builder $builder): Countable
    {
        helper($this->rules, VALUE);

        return new ArrayObject([$builder]);
    }
}
