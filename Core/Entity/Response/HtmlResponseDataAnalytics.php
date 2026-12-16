<?php

namespace Amora\Core\Entity\Response;

use Amora\App\Module\Analytics\Entity\ReportViewCount;
use Amora\Core\Entity\Request;
use Amora\Core\Module\Analytics\Model\EventValue;
use Amora\Core\Module\User\Model\User;

class HtmlResponseDataAnalytics extends HtmlResponseDataAbstract
{
    public function __construct(
        Request $request,
        ?string $pageTitle = null,
        ?string $pageDescription = null,
        ?Pagination $pagination = null,
        ?Feedback $feedback = null,
        public readonly ?ReportViewCount $reportPageViews = null,
        public readonly ?ReportViewCount $reportVisitors = null,
        public readonly ?EventValue $parameterEventValue = null,
        public readonly array $visitors = [],
        public readonly array $pages = [],
        public readonly array $sources = [],
        public readonly array $devices = [],
        public readonly array $browsers = [],
        public readonly array $languages = [],
        public readonly ?User $user = null,
        public readonly array $events = [],
    ) {
        parent::__construct(
            request: $request,
            pagination: $pagination,
            feedback: $feedback,
            pageTitle: $pageTitle,
            pageDescription: $pageDescription,
        );
    }
}
