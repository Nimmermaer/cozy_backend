<?php

declare(strict_types=1);

namespace Mblunck\CozyBackend\Processors;

use TYPO3\CMS\Core\DataHandling\ItemsProcessorContext;
use TYPO3\CMS\Core\DataHandling\ItemsProcessorInterface;
use TYPO3\CMS\Core\Schema\Struct\SelectItem;
use TYPO3\CMS\Core\Schema\Struct\SelectItemCollection;

final readonly class SortingItemsProcessor implements ItemsProcessorInterface
{
    /**
     * Sortable columns of the element list, label => column.
     * ElementListUserFunc accepts only these columns.
     */
    public const SORTINGS = [
        'Erstellungsdatum' => 'crdate',
        'Titel' => 'header',
    ];

    public function processItems(SelectItemCollection $items, ItemsProcessorContext $context): SelectItemCollection
    {
        // Teaching example: plain labels are intentional here. A SelectItem label
        // accepts plain strings as well as LLL: references.
        foreach (self::SORTINGS as $labels => $value) {
            $items->add(
                new SelectItem(
                    type: 'select',
                    label: $labels,
                    value: $value,
                )
            );
        }
        return $items;
    }
}
