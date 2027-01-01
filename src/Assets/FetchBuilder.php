<?php
declare(strict_types = 1);

namespace Slothsoft\Chat\Assets;

use DOMDocument;
use Slothsoft\Chat\Model;
use Slothsoft\Core\Calendar\Seconds;
use Slothsoft\Core\DBMS\DatabaseException;
use Slothsoft\Core\IO\Writable\Delegates\DOMWriterFromDocumentDelegate;
use Slothsoft\Farah\FarahUrl\FarahUrlArguments;
use Slothsoft\Farah\Module\Asset\AssetArgumentsInterface;
use Slothsoft\Farah\Module\Asset\AssetInterface;
use Slothsoft\Farah\Module\Asset\ExecutableBuilderStrategy\ExecutableBuilderStrategyInterface;
use Slothsoft\Farah\Module\Executable\ExecutableStrategies;
use Slothsoft\Farah\Module\Executable\ResultBuilderStrategy\DOMWriterResultBuilder;

class FetchBuilder implements ExecutableBuilderStrategyInterface {
    
    public function buildExecutableStrategies(AssetInterface $context, FarahUrlArguments $args, AssetArgumentsInterface $typedArgs): ExecutableStrategies {
        assert($typedArgs instanceof FetchArguments);
        $tableName = $typedArgs->database;
        if ($tableName === 'minecraft_log') {
            $dbName = 'cms';
        } else {
            $dbName = 'chat';
        }
        $duration = Seconds::DAY * $typedArgs->duration;
        
        $end = time();
        $start = $end - $duration;
        
        $chat = new Model($dbName, $tableName);
        try {
            $chat->init();
        } catch (DatabaseException $e) {
        }
        
        $url = $context->createRealUrl($args);
        $writer = new DOMWriterFromDocumentDelegate(static function () use ($chat, $start, $end, $url): DOMDocument {
            $document = new DOMDocument();
            $document->documentURI = (string) $url;
            $document->appendChild($chat->getRangeNode($start, $end, $document));
            return $document;
        });
        $resultBuilder = new DOMWriterResultBuilder($writer, 'fetch.xml');
        return new ExecutableStrategies($resultBuilder);
    }
}

