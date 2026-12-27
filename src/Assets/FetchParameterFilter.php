<?php
declare(strict_types = 1);

namespace Slothsoft\Chat\Assets;

use Slothsoft\Core\IO\Sanitizer\FileNameSanitizer;
use Slothsoft\Core\IO\Sanitizer\IntegerSanitizer;
use Slothsoft\Core\IO\Sanitizer\SanitizerInterface;
use Slothsoft\Farah\Module\Asset\ParameterFilterStrategy\AbstractMapParameterFilter;

class FetchParameterFilter extends AbstractMapParameterFilter {
    
    /** @return array<string, SanitizerInterface> */
    protected function createValueSanitizers(): array {
        return [
            'chat-database' => new FileNameSanitizer('minecraft_log'),
            'chat-duration' => new IntegerSanitizer(1)
        ];
    }
    
    public function bindArguments(array $sanitized): FetchArguments {
        return new FetchArguments($sanitized['chat-database'], $sanitized['chat-duration']);
    }
}

