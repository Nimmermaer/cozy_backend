<?php

declare(strict_types=1);

namespace Mblunck\CozyBackend\UserFunc;

use Doctrine\DBAL\Exception;
use Mblunck\CozyBackend\Pagination\ContentElementPagination;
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
use TYPO3\CMS\Core\View\ViewFactoryData;
use TYPO3\CMS\Core\View\ViewFactoryInterface;
use TYPO3\CMS\Core\View\ViewInterface;

/**
 * The classic way: a USER content object calls this method, which reads the
 * FlexForm, queries the database, paginates and renders a Fluid view itself.
 *
 * Compare with the content element cozybackend_list_dataprocessing, which does
 * the same with the core processors database-query and record-transformation
 * plus PaginationProcessor (Configuration/TypoScript/Setup/Contentelements.typoscript).
 */
final class ElementListUserFunc
{
    private const ITEMS_PER_PAGE = 3;
    private const MAXIMUM_NUMBER_OF_LINKS = 5;

    public function __construct(
        private readonly ViewFactoryInterface $viewFactory,
        private readonly ConnectionPool $connectionPool,
        private readonly Context $context,
        private readonly RecordFactory $recordFactory,
        private readonly ContentElementPagination $contentElementPagination,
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

        $view = $this->getView($request);
        $view->assignMultiple([
            'data' => $record,
            'pagination' => $this->contentElementPagination->paginate(
                $this->getElements($settings),
                $request,
                $record->getUid(),
                self::ITEMS_PER_PAGE,
                self::MAXIMUM_NUMBER_OF_LINKS,
                'tx_cozybackend_page',
            ),
        ]);

        return $view->render($conf['templateName']);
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

        // relationship=manyToOne in the FlexForm: a resolved page record or null
        $singlePid = ($settings['singlePid'] ?? null)?->getUid() ?? 0;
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
