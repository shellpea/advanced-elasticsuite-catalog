<?php

declare(strict_types=1);

namespace Shellpea\AdvancedElasticsuiteCatalog\Plugin;

use Magento\CatalogSearch\Controller\Result\Index;
use Magento\Framework\App\Request\Http as HttpRequest;
use Shellpea\AdvancedElasticsuiteCatalog\Model\AjaxResponse;
use Shellpea\AdvancedElasticsuiteCatalog\Provider\Config;

class AfterSearchView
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
     * @param Index $view
     * @param mixed $result
     *
     * @return mixed
     */
    public function afterExecute(Index $view, $result)
    {
        if (!$this->request->isXmlHttpRequest() || !$this->config->isValue(Config::GENERAL_ACTIVE)) {
            return $result;
        }

        $this->ajaxResponse
            ->setProductListBlock('search_result_list')
            ->setLeftNavBlock('catalogsearch.leftnav');

        return $this->ajaxResponse->canRender() ? $this->ajaxResponse->execute() : $result;
    }
}
