<?php

declare(strict_types=1);

namespace Shellpea\AdvancedElasticsuiteCatalog\Plugin;

use Magento\CatalogSearch\Controller\Result\Index;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\App\Response\Http as HttpResponse;
use Shellpea\AdvancedElasticsuiteCatalog\Model\AjaxResponse;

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
     * @var HttpResponse
     */
    protected HttpResponse $response;

    /**
     * @param AjaxResponse $ajaxResponse
     * @param HttpRequest  $request
     * @param HttpResponse $response
     */
    public function __construct(
        AjaxResponse $ajaxResponse,
        HttpRequest $request,
        HttpResponse $response
    ) {
        $this->ajaxResponse = $ajaxResponse;
        $this->request = $request;
        $this->response = $response;
    }

    /**
     * @param Index $view
     * @param mixed $result
     *
     * @return mixed
     */
    public function afterExecute(Index $view, $result)
    {
        $this->response->setHeader('Vary', 'X-Requested-With', false);

        if (!$this->request->isXmlHttpRequest()) {
            return $result;
        }

        return $this->ajaxResponse
            ->setProductListBlock('search_result_list')
            ->setLeftNavBlock('catalogsearch.leftnav')
            ->execute();
    }
}
