<?php

declare(strict_types=1);

namespace Mblunck\CozyBackend\UserFunc;

use Doctrine\DBAL\Exception;
use Mblunck\CozyBackend\Processors\SortingItemsProcessor;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Attribute\AsAllowedCallable;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Context\Exception\AspectNotFoundException;
use TYPO3\CMS\Core\Context\LanguageAspect;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\FrontendRestrictionContainer;
use TYPO3\CMS\Core\Domain\RecordFactory;
use TYPO3\CMS\Core\Domain\RecordInterface;
use TYPO3\CMS\Core\Pagination\ArrayPaginator;
use TYPO3\CMS\Core\Pagination\SimplePagination;
use TYPO3\CMS\Core\View\ViewFactoryData;
use TYPO3\CMS\Core\View\ViewFactoryInterface;
use TYPO3\CMS\Core\View\ViewInterface;

final class ElementListUserFunc
{
    /**
     * Query parameter of the pagination links (Molecules/Pagination component):
     * tx_cozybackend_list[element]=<content uid>&tx_cozybackend_list[page]=<n>
     */
    public const PARAMETER_NAMESPACE = 'tx_cozybackend_list';

    private const ITEMS_PER_PAGE = 3;

    public function __construct(
        private readonly ViewFactoryInterface $viewFactory,
        private readonly ConnectionPool $connectionPool,
        private readonly Context $context,
        private readonly RecordFactory $recordFactory,
    ) {}

    /**
     * @throws AspectNotFoundException
     * @throws Exception
     */
    #[AsAllowedCallable]
    public function listElements(string $content, array $conf, ServerRequestInterface $request): string
    {
        $cObj = $request->getAttribute('currentContentObject');
        // @extensionScannerIgnoreLine
        $record = $this->recordFactory->createResolvedRecordFromDatabaseRow('tt_content', $cObj->data);

        $flexForm = $record->has('pi_flexform') ? $record->get('pi_flexform') : null;
        $settings = $flexForm?->has('settings') ? (array)$flexForm->get('settings') : [];

        $paginator = new ArrayPaginator(
            $this->getElements($settings),
            $this->getCurrentPageNumber($request, $record->getUid()),
            self::ITEMS_PER_PAGE
        );
        $view = $this->getView($request);
        $view->assignMultiple([
            'data' => $record,
            'paginator' => $paginator,
            'pagination' => new SimplePagination($paginator),
        ]);

        return $view->render($conf['templateName']);
    }

    /**
     * The page number only applies to the element whose uid is in the link,
     * so several lists on one page paginate independently.
     */
    private function getCurrentPageNumber(ServerRequestInterface $request, int $contentUid): int
    {
        $arguments = $request->getQueryParams()[self::PARAMETER_NAMESPACE] ?? [];
        if (!is_array($arguments) || (int)($arguments['element'] ?? 0) !== $contentUid) {
            return 1;
        }
        return max(1, (int)($arguments['page'] ?? 1));
    }

    /**
     * @throws AspectNotFoundException
     * @throws Exception
     */
    private function getElements(array $settings): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tt_content');
        // deleted, hidden, starttime, endtime, fe_group and workspaces
        $queryBuilder->setRestrictions(new FrontendRestrictionContainer($this->context));
        $queryBuilder->select('*')->from('tt_content');

        /** @var LanguageAspect $languageAspect */
        $languageAspect = $this->context->getAspect('language');
        $queryBuilder->andWhere(
            $queryBuilder->expr()->eq(
                'sys_language_uid',
                $queryBuilder->createNamedParameter($languageAspect->getContentId(), Connection::PARAM_INT)
            )
        );

        $singlePid = $this->getPageUid($settings['singlePid'] ?? null);
        if ($singlePid > 0) {
            $queryBuilder->andWhere(
                $queryBuilder->expr()->eq('pid', $queryBuilder->createNamedParameter($singlePid, Connection::PARAM_INT))
            );
        }

        $sorting = (string)($settings['sorting'] ?? '');
        if (in_array($sorting, SortingItemsProcessor::SORTINGS, true)) {
            $queryBuilder->orderBy($sorting, 'ASC');
        } else {
            $queryBuilder->orderBy('pid')->addOrderBy('sorting');
        }

        return $queryBuilder->executeQuery()->fetchAllAssociative();
    }

    /**
     * The group field arrives resolved (a collection of page records) or raw ("12" / "pages_12").
     */
    private function getPageUid(mixed $value): int
    {
        if (is_iterable($value)) {
            foreach ($value as $page) {
                return $page instanceof RecordInterface ? $page->getUid() : $this->getPageUid($page);
            }
            return 0;
        }
        if ($value instanceof RecordInterface) {
            return $value->getUid();
        }
        if (is_string($value)) {
            $value = preg_replace('/^pages_/', '', explode(',', $value)[0]);
        }
        return is_numeric($value) ? (int)$value : 0;
    }

    private function getView(ServerRequestInterface $request): ViewInterface
    {
        return $this->viewFactory->create(new ViewFactoryData(
            templateRootPaths: ['EXT:cozy_backend/Resources/Private/Templates'],
            partialRootPaths: ['EXT:cozy_backend/Resources/Private/Partials'],
            layoutRootPaths: ['EXT:cozy_backend/Resources/Private/Layouts'],
            request: $request,
        ));
    }
}
