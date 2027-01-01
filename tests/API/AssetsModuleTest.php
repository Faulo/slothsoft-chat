<?php
declare(strict_types = 1);

namespace Slothsoft\Chat\API;

use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use Slothsoft\Farah\FarahUrl\FarahUrl;
use Slothsoft\Farah\FarahUrl\FarahUrlAuthority;
use Slothsoft\Farah\Module\Module;
use Slothsoft\FarahTesting\Module\AbstractModuleTest;

class AssetsModuleTest extends AbstractModuleTest {
    
    protected static function getManifestAuthority(): FarahUrlAuthority {
        return FarahUrlAuthority::createFromVendorAndModule('slothsoft', 'chat');
    }
    
    #[RunInSeparateProcess]
    public function testFetchResolvesToXmlWithCanonicalArguments(): void {
        $url = FarahUrl::createFromReference('farah://slothsoft@chat/data/fetch?chat-database=fetch_test&chat-duration=0042');
        $result = Module::resolveToResult($url);
        $arguments = $result->createRealUrl()->getQueryArguments();
        $document = $result->lookupDOMWriter()->toDocument();
        $range = $document->documentElement;
        
        self::assertSame('fetch_test', $arguments->get('chat-database'));
        self::assertSame('42', $arguments->get('chat-duration'));
        self::assertSame((string) $result->createRealUrl(), $document->documentURI);
        self::assertNotNull($range);
        self::assertSame('range', $range->tagName);
        self::assertSame('chat', $range->getAttribute('db-name'));
        self::assertSame('fetch_test', $range->getAttribute('db-table'));
    }
}
