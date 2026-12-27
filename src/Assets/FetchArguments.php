<?php
declare(strict_types = 1);

namespace Slothsoft\Chat\Assets;

use Slothsoft\Farah\Module\Asset\AssetArgumentsInterface;

/** @internal */
final readonly class FetchArguments implements AssetArgumentsInterface {
    
    public function __construct(public string $database, public int $duration) {
    }
}
