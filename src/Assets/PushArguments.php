<?php
declare(strict_types = 1);

namespace Slothsoft\Chat\Assets;

use Slothsoft\Farah\Module\Asset\AssetArgumentsInterface;

/** @internal */
final readonly class PushArguments implements AssetArgumentsInterface {
    
    public function __construct(public string $name) {
    }
}
