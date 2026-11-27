<?php

declare(strict_types=1);

namespace Shellpea\AdvancedElasticsuiteCatalog\Test\Unit\Plugin;

use Magento\Catalog\Controller\Category\View;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\Controller\Result\Forward;
use Magento\Framework\TestFramework\Unit\Helper\ObjectManager;
use Magento\Framework\View\Layout;
use Magento\Framework\View\Result\Page;
use PHPUnit\Framework\TestCase;
use Shellpea\AdvancedElasticsuiteCatalog\Model\AjaxResponse;
use Shellpea\AdvancedElasticsuiteCatalog\Plugin\AfterCategoryView;
use Shellpea\AdvancedElasticsuiteCatalog\Provider\Config;

class AfterCategoryViewTest extends TestCase
{
    public function testForwardResultIsReturnedUntouchedOnAjax(): void
    {
        $forward = $this->createMock(Forward::class);

        $this->assertSame($forward, $this->plugin()->afterExecute($this->createMock(View::class), $forward));
    }

    public function testPageWithoutProductListIsReturnedUntouchedOnAjax(): void
    {
        $page = $this->createMock(Page::class);

        $this->assertSame($page, $this->plugin()->afterExecute($this->createMock(View::class), $page));
    }

    private function plugin(): AfterCategoryView
    {
        $objectManager = new ObjectManager($this);

        $request = $this->createMock(HttpRequest::class);
        $request->method('isXmlHttpRequest')->willReturn(true);

        $layout = $this->createMock(Layout::class);
        $layout->method('getBlock')->willReturn(false);

        $config = $this->createMock(Config::class);
        $config->method('isValue')->willReturn(true);

        $ajaxResponse = $objectManager->getObject(AjaxResponse::class, ['layout' => $layout]);

        return $objectManager->getObject(
            AfterCategoryView::class,
            ['ajaxResponse' => $ajaxResponse, 'request' => $request, 'config' => $config]
        );
    }
}
