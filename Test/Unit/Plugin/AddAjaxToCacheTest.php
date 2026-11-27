<?php

declare(strict_types=1);

namespace Shellpea\AdvancedElasticsuiteCatalog\Test\Unit\Plugin;

use Magento\Framework\App\PageCache\Identifier;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\TestFramework\Unit\Helper\ObjectManager;
use PHPUnit\Framework\TestCase;
use Shellpea\AdvancedElasticsuiteCatalog\Plugin\AddAjaxToCache;

class AddAjaxToCacheTest extends TestCase
{
    public function testRegularRequestKeepsTheCoreIdentifier(): void
    {
        $plugin = $this->plugin(false);

        $this->assertSame('core-identifier', $plugin->afterGetValue($this->identifier(), 'core-identifier'));
    }

    public function testAjaxRequestGetsADistinctIdentifierDerivedFromTheCoreOne(): void
    {
        $plugin = $this->plugin(true);

        $ajaxA = $plugin->afterGetValue($this->identifier(), 'core-identifier-a');
        $ajaxB = $plugin->afterGetValue($this->identifier(), 'core-identifier-b');

        $this->assertNotSame('core-identifier-a', $ajaxA);
        $this->assertNotSame($ajaxA, $ajaxB);
    }

    private function plugin(bool $isAjax): AddAjaxToCache
    {
        $request = $this->createMock(HttpRequest::class);
        $request->method('isXmlHttpRequest')->willReturn($isAjax);
        $request->method('getUriString')->willReturn('https://example.test/category?utm_source=x');

        return (new ObjectManager($this))->getObject(
            AddAjaxToCache::class,
            ['request' => $request, 'json' => new Json()]
        );
    }

    private function identifier(): Identifier
    {
        return $this->createMock(Identifier::class);
    }
}
