<?php
declare(strict_types=1);

function admin_search_term(): string
{
    return trim((string) ($_GET['search'] ?? ''));
}

function admin_page_number(): int
{
    return max(1, (int) ($_GET['page'] ?? 1));
}

function admin_total_pages(int $totalRows, int $perPage): int
{
    return max(1, (int) ceil($totalRows / max(1, $perPage)));
}

function admin_page_url(string $path, int $page, string $search): string
{
    $query = ['page' => max(1, $page)];

    if ($search !== '') {
        $query['search'] = $search;
    }

    return $path . '?' . http_build_query($query);
}
