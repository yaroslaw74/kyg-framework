<?php

/**
 * KYG Framework for Business.
 *
 * @category   PHP CS Fixer
 *
 * @version    1.0.0
 *
 * @copyright  Copyright (c) Kataev Yaroslav
 * @license    GNU General Public License version 3 or later, see LICENSE
 */
declare(strict_types=1);

use TwigCsFixer\Ruleset\Ruleset;
use TwigCsFixer\Config\Config;
use TwigCsFixer\Standard\TwigCsFixer;

$ruleset = new Ruleset();
$ruleset->addStandard(new TwigCsFixer());

$config = new Config();
$config
    ->setRuleset($ruleset)
    ->allowNonFixableRules()
;

return $config;
