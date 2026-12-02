<?php

declare(strict_types=1);

namespace Shellpea\AdvancedElasticsuiteCatalog\Plugin;

use Magento\Framework\App\PageCache\Identifier;
use Magento\Framework\App\Request\Http as HttpRequest;
use Shellpea\AdvancedElasticsuiteCatalog\Model\AjaxResponse;

/**
 * AJAX layer requests share their URL with the HTML page; give them their own built-in FPC entry
 * while keeping everything the core identifier (and other plugins) put into the key.
 */
class AddAjaxToCache
{
    /**
     * @var HttpRequest $request
     */
    protected HttpRequest $request;

    /**
     * @param HttpRequest $request
     */
    public function __construct(
        HttpRequest $request
    ) {
        $this->request = $request;
    }

    /**
     * @param Identifier $_subject
     * @param string     $result
     *
     * @return string
     */
    public function afterGetValue(Identifier $_subject, string $result): string
    {
        if (!$this->request->isXmlHttpRequest()) {
            return $result;
        }

        return sha1($result . '|' . AjaxResponse::class);
    }
}
