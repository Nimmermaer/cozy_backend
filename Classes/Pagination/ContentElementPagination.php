<?php

declare(strict_types=1);

namespace Mblunck\CozyBackend\Pagination;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Pagination\ArrayPaginator;
use TYPO3\CMS\Core\Pagination\SlidingWindowPagination;

/**
 * Paginates a list of items of one content element with the core
 * SlidingWindowPagination.
 *
 * The page number is read from the query parameter <parameter>[<content uid>],
 * so several lists on one page paginate independently. The result contains
 * ready-made link arguments, which the Fluid component molecules.pagination
 * passes to f:link.page; templates need no knowledge of the parameter.
 *
 * Used by PaginationProcessor (dataProcessing) and ElementListUserFunc (USER).
 */
final readonly class ContentElementPagination
{
    /**
     * @param array<int|string, mixed> $items
     * @return array{
     *     items: array<int|string, mixed>,
     *     paginator: ArrayPaginator,
     *     pagination: SlidingWindowPagination,
     *     links: list<array{page: int, current: bool, arguments: array<string, array<int, int>>}>,
     *     first: array<string, array<int, int>>|null,
     *     previous: array<string, array<int, int>>|null,
     *     next: array<string, array<int, int>>|null,
     *     last: array<string, array<int, int>>|null,
     *     hasLessPages: bool,
     *     hasMorePages: bool,
     *     section: string
     * }
     */
    public function paginate(
        array $items,
        ServerRequestInterface $request,
        int $contentUid,
        int $itemsPerPage,
        int $maximumNumberOfLinks,
        string $parameter,
    ): array {
        if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $parameter)) {
            throw new \InvalidArgumentException(sprintf('Invalid pagination parameter "%s"', $parameter), 1765065600);
        }
        $paginator = new ArrayPaginator(
            $items,
            $this->getCurrentPageNumber($request, $parameter, $contentUid),
            max(1, $itemsPerPage)
        );
        $pagination = new SlidingWindowPagination($paginator, max(1, $maximumNumberOfLinks));
        $arguments = static fn(?int $page): ?array => $page === null ? null : [$parameter => [$contentUid => $page]];

        $links = [];
        foreach ($pagination->getAllPageNumbers() as $page) {
            $links[] = [
                'page' => $page,
                'current' => $page === $paginator->getCurrentPageNumber(),
                'arguments' => $arguments($page),
            ];
        }

        return [
            'items' => [...$paginator->getPaginatedItems()],
            'paginator' => $paginator,
            'pagination' => $pagination,
            'links' => $links,
            'first' => $paginator->getCurrentPageNumber() > 1 ? $arguments($pagination->getFirstPageNumber()) : null,
            'previous' => $arguments($pagination->getPreviousPageNumber()),
            'next' => $arguments($pagination->getNextPageNumber()),
            'last' => $paginator->getCurrentPageNumber() < $paginator->getNumberOfPages() ? $arguments($pagination->getLastPageNumber()) : null,
            'hasLessPages' => $pagination->getHasLessPages(),
            'hasMorePages' => $pagination->getHasMorePages(),
            'section' => 'c' . $contentUid,
        ];
    }

    private function getCurrentPageNumber(ServerRequestInterface $request, string $parameter, int $contentUid): int
    {
        $pages = $request->getQueryParams()[$parameter] ?? [];
        return is_array($pages) ? max(1, (int)($pages[$contentUid] ?? 1)) : 1;
    }
}
