<?php

declare(strict_types=1);

namespace Shellpea\AdvancedElasticsuiteCatalog\Plugin;

use Magento\Catalog\Block\Product\ProductList\Toolbar;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\Data\Collection;
use Shellpea\AdvancedElasticsuiteCatalog\Provider\Config;

/**
 * With infinite scroll a full page load of ?p=N shows pages 1..N, so the listing collection itself is widened:
 * products, sort order, filters and price data then all come from one collection.
 */
class ExpandInfiniteScrollPages
{
    public const FLAG_PAGE = 'shellpea_infinite_scroll_page';
    public const FLAG_PAGE_SIZE = 'shellpea_infinite_scroll_page_size';

    /**
     * @var Config
     */
    protected Config $config;

    /**
     * @var HttpRequest
     */
    protected HttpRequest $request;

    /**
     * @param Config      $config
     * @param HttpRequest $request
     */
    public function __construct(
        Config $config,
        HttpRequest $request
    ) {
        $this->config = $config;
        $this->request = $request;
    }

    /**
     * @param Toolbar $subject
     * @param Toolbar $result
     * @param mixed   $collection
     *
     * @return Toolbar
     */
    public function afterSetCollection(Toolbar $subject, Toolbar $result, $collection): Toolbar
    {
        if (!$collection instanceof Collection
            || $this->request->isXmlHttpRequest()
            || !$this->config->isValue(Config::GENERAL_ACTIVE)
            || !$this->config->isValue(Config::INFINITE_ACTIVE)
        ) {
            return $result;
        }

        $page = (int) $subject->getCurrentPage();
        $pageSize = (int) $collection->getPageSize();

        if ($page <= 1 || $pageSize <= 0) {
            return $result;
        }

        $collection->setFlag(self::FLAG_PAGE, $page);
        $collection->setFlag(self::FLAG_PAGE_SIZE, $pageSize);
        $collection->setPageSize($pageSize * $page);
        $collection->setCurPage(1);

        return $result;
    }
}
