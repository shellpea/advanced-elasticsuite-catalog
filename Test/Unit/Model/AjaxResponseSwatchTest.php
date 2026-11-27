<?php

declare(strict_types=1);

namespace Shellpea\AdvancedElasticsuiteCatalog\Test\Unit\Model;

use Magento\Catalog\Model\Layer\Filter\Item as FilterItem;
use Magento\Catalog\Model\ResourceModel\Eav\Attribute as EavAttribute;
use Magento\Framework\TestFramework\Unit\Helper\ObjectManager;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Layout;
use Magento\Swatches\Helper\Media;
use PHPUnit\Framework\TestCase;
use Shellpea\AdvancedElasticsuiteCatalog\Model\AjaxResponse;
use Smile\ElasticsuiteCatalog\Model\Layer\Filter\Attribute;
use Smile\ElasticsuiteSwatches\Helper\Swatches;

class AjaxResponseSwatchTest extends TestCase
{
    public function testOptionWithoutSwatchRowIsReturnedWithoutImages(): void
    {
        $items = $this->filterItems($this->swatchHelper())['colorFilter'];

        $this->assertCount(2, $items);
        $this->assertSame('swatch_thumb:/r/e/red.png', $items[0]['swatch_thumb']);
        $this->assertSame('12', $items[1]['option_id']);
        $this->assertNull($items[1]['swatch_thumb']);
        $this->assertNull($items[1]['swatch_image']);
    }

    public function testSwatchesAreLoadedOncePerFilter(): void
    {
        $swatchHelper = $this->swatchHelper();
        $swatchHelper->expects($this->once())->method('getSwatchesByOptionsId')->with(['11', '12']);

        $this->filterItems($swatchHelper);
    }

    private function swatchHelper(): Swatches
    {
        $swatchHelper = $this->createMock(Swatches::class);
        $swatchHelper->method('isSwatchAttribute')->willReturn(true);
        $swatchHelper->method('getOptionIds')->willReturnMap([
            [$this->attribute, 'Red', ['11']],
            [$this->attribute, 'Plain', ['12']],
        ]);
        $swatchHelper->method('getSwatchesByOptionsId')->willReturnCallback(
            static fn (array $ids): array => array_intersect_key(
                ['11' => ['option_id' => '11', 'type' => '2', 'value' => '/r/e/red.png']],
                array_flip($ids)
            )
        );

        return $swatchHelper;
    }

    private function filterItems(Swatches $swatchHelper): array
    {
        $media = $this->createMock(Media::class);
        $media->method('getSwatchAttributeImage')->willReturnCallback(
            static fn (string $type, string $file): string => $type . ':' . $file
        );

        return $this->ajaxResponse($swatchHelper, $media)->getFilterItems('nav');
    }

    private EavAttribute $attribute;

    protected function setUp(): void
    {
        $this->attribute = $this->getMockBuilder(EavAttribute::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getIsFilterable'])
            ->getMock();
        $this->attribute->method('getIsFilterable')->willReturn('1');
    }

    private function ajaxResponse(Swatches $swatchHelper, Media $media): AjaxResponse
    {
        $objectManager = new ObjectManager($this);

        $filter = $this->createMock(Attribute::class);
        $filter->method('getRequestVar')->willReturn('color');
        $filter->method('getAttributeModel')->willReturn($this->attribute);
        $filter->method('getItems')->willReturn([$this->item('Red', 3), $this->item('Plain', 1)]);

        $navBlock = $this->getMockBuilder(AbstractBlock::class)
            ->disableOriginalConstructor()
            ->addMethods(['getFilters'])
            ->getMockForAbstractClass();
        $navBlock->method('getFilters')->willReturn([$filter]);

        $layout = $this->createMock(Layout::class);
        $layout->method('getBlock')->with('nav')->willReturn($navBlock);

        return $objectManager->getObject(
            AjaxResponse::class,
            ['layout' => $layout, 'swatchHelper' => $swatchHelper, 'mediaHelper' => $media]
        );
    }

    private function item(string $label, int $count): FilterItem
    {
        $item = $this->getMockBuilder(FilterItem::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['getUrl'])
            ->getMock();
        $item->method('getUrl')->willReturn('https://example.test/?color=' . $label);
        $item->setData(['label' => $label, 'count' => $count, 'is_selected' => false]);

        return $item;
    }
}
