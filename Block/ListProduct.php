<?php

declare(strict_types=1);

namespace Shellpea\AdvancedElasticsuiteCatalog\Block;

use Magento\Catalog\Api\CategoryRepositoryInterface;
use Shellpea\AdvancedElasticsuiteCatalog\Provider\Config;
use Magento\Catalog\Block\Product\Context;
use Magento\Catalog\Model\Layer\Resolver;
use Magento\Framework\Data\Helper\PostHelper;
use Magento\Framework\Url\Helper\Data;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Eav\Api\AttributeRepositoryInterface;
use Magento\Framework\Registry;
use Magento\Catalog\Model\CategoryFactory;
use Smile\ElasticsuiteCatalog\Model\ResourceModel\Product\Fulltext\CollectionFactory;

class ListProduct extends \Magento\Catalog\Block\Product\ListProduct
{
    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;

    /**
     * Config
     *
     * @var Config $config
     */
    protected $config;

    /**
     * @var AttributeRepositoryInterface
     */
    protected $attributeRepository;

    /**
     * @var CategoryFactory
     */
    protected $categoryFactory;

    /**
     * @var CollectionFactory
     */
    protected $productCollectionFactory;

    /**
     * @var Registry
     */
    protected $registry;


    public function __construct(
        Context $context,
        PostHelper $postDataHelper,
        Resolver $layerResolver,
        CategoryRepositoryInterface $categoryRepository,
        Data $urlHelper,
        ScopeConfigInterface $scopeConfig,
        AttributeRepositoryInterface $attributeRepository,
        Registry $registry,
        CategoryFactory $categoryFactory,
        CollectionFactory $productCollectionFactory,
        array $data = []
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->attributeRepository = $attributeRepository;
        $this->registry = $registry;
        $this->categoryFactory = $categoryFactory;
        $this->productCollectionFactory = $productCollectionFactory;
        parent::__construct(
            $context,
            $postDataHelper,
            $layerResolver,
            $categoryRepository,
            $urlHelper,
            $data
        );
    }

    public function getCacheKeyInfo(): array
    {
        return parent::getCacheKeyInfo();
    }

    /**
     * Products of the pages before the current one are part of the loaded collection.
     *
     * @deprecated With infinite scroll the listing collection itself covers pages 1..N on a full page load.
     * @see \Shellpea\AdvancedElasticsuiteCatalog\Plugin\ExpandInfiniteScrollPages
     *
     * @return array
     */
    public function getProductsFromPrevPages(): array
    {
        return [];
    }

    public function getPageSize(): int
    {
        return (int) $this->scopeConfig->getValue(
            'catalog/frontend/grid_per_page',
            ScopeInterface::SCOPE_STORES
        );
    }

    public function isInfinityActive(): bool
    {
        return (bool) $this->scopeConfig->getValue(
            Config::INFINITE_ACTIVE,
            ScopeInterface::SCOPE_STORES
        );
    }

    /**
     * Products of the pages before the current one are part of the loaded collection.
     *
     * @deprecated With infinite scroll the listing collection itself covers pages 1..N on a full page load.
     * @see \Shellpea\AdvancedElasticsuiteCatalog\Plugin\ExpandInfiniteScrollPages
     *
     * @return array
     */
    public function getProductsFromPrevPagesSearch(): array
    {
        return [];
    }

    /**
     * The search result list is the search layer collection.
     *
     * @deprecated Use getLoadedProductCollection(): it carries the layer filters, sort order and page size.
     *
     * @return \Magento\Eav\Model\Entity\Collection\AbstractCollection
     */
    public function getSearchCollection(): \Magento\Eav\Model\Entity\Collection\AbstractCollection
    {
        return $this->getLoadedProductCollection();
    }
}
