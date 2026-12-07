<?php

declare(strict_types=1);

namespace Mblunck\CozyBackend\DataProcessing;

use Mblunck\CozyBackend\Pagination\ContentElementPagination;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

/**
 * Paginates the result of a previous data processor, e.g. database-query.
 * The only part of the element list the core has no configuration for.
 *
 *   dataProcessing {
 *     10 = database-query
 *     10.as = elements
 *     20 = cozy-backend/pagination
 *     20 {
 *       variable = elements        # key in the processed data, default: records
 *       itemsPerPage = 3           # default: 10
 *       maximumNumberOfLinks = 5   # page links around the current page, default: 5
 *       parameter = tx_cozybackend # query parameter, default: tx_cozybackend_page
 *       as = pagination            # default: pagination
 *     }
 *   }
 *
 * All options support stdWrap. The paginated items replace nothing; they are
 * available as {pagination.items}.
 */
final readonly class PaginationProcessor implements DataProcessorInterface
{
    public function __construct(
        private ContentElementPagination $contentElementPagination,
    ) {}

    public function process(
        ContentObjectRenderer $cObj,
        array $contentObjectConfiguration,
        array $processorConfiguration,
        array $processedData
    ): array {
        if (isset($processorConfiguration['if.']) && !$cObj->checkIf($processorConfiguration['if.'])) {
            return $processedData;
        }
        $variable = (string)$cObj->stdWrapValue('variable', $processorConfiguration, 'records');
        $items = $processedData[$variable] ?? null;
        if (!is_array($items)) {
            return $processedData;
        }

        $as = (string)$cObj->stdWrapValue('as', $processorConfiguration, 'pagination');
        $processedData[$as] = $this->contentElementPagination->paginate(
            $items,
            $cObj->getRequest(),
            (int)($cObj->data['uid'] ?? 0),
            (int)$cObj->stdWrapValue('itemsPerPage', $processorConfiguration, 10),
            (int)$cObj->stdWrapValue('maximumNumberOfLinks', $processorConfiguration, 5),
            (string)$cObj->stdWrapValue('parameter', $processorConfiguration, 'tx_cozybackend_page'),
        );
        return $processedData;
    }
}
