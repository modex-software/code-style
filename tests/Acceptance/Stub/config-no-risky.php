<?php

declare(strict_types=1);

require_once './vendor/autoload.php';

return \Modex\CodeStyle\Builder::create()
    ->include(__FILE__)
    ->allowRisky(false)
    ->build();
