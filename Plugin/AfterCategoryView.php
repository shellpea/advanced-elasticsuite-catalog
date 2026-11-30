<?php

declare(strict_types=1);

namespace Shellpea\AdvancedElasticsuiteCatalog\Plugin;

use Magento\Catalog\Controller\Category\View;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\View\Result\Page;
use Shellpea\AdvancedElasticsuiteCatalog\Model\AjaxResponse;
use Shellpea\AdvancedElasticsuiteCatalog\Provider\Config;

class AfterCategoryView
{
    /**
     * @var AjaxResponse
     */
    protected $ajaxResponse;

    /**
     * @var HttpRequest
     */
    protected HttpRequest $request;

    /**
     * @var Config
     */
    protected Config $config;

    /**
     * @param AjaxResponse $ajaxResponse
     * @param HttpRequest  $request
     * @param Config       $config
     */
    public function __construct(
        AjaxResponse $ajaxResponse,
        HttpRequest $request,
        Config $config
    ) {
        $this->ajaxResponse = $ajaxResponse;
        $this->request = $request;
        $this->config = $config;
    }

    /**
     * Only category pages that rendered a product listing are turned into an AJAX layer response
     *
     * @param View  $view
     * @param mixed $result
     *
     * @return mixed
     */
    public function afterExecute(View $view, $result)
    {
        if (!$result instanceof Page
            || !$this->request->isXmlHttpRequest()
            || !$this->config->isValue(Config::GENERAL_ACTIVE)
        ) {
            return $result;
        }

        $this->ajaxResponse
            ->setProductListBlock('category.products.list')
            ->setLeftNavBlock('catalog.leftnav');

        return $this->ajaxResponse->canRender() ? $this->ajaxResponse->execute() : $result;
    }
}
