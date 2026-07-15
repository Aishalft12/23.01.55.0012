<?php

namespace App\Core;

class Paginator
{
    public int $page;
    public int $perPage;
    public int $total;
    public int $lastPage;

    public function __construct(int $total, int $page = 1, int $perPage = 10)
    {
        $this->total = $total;
        $this->perPage = max(1, $perPage);
        $this->page = max(1, $page);
        $this->lastPage = max(1, (int) ceil($total / $this->perPage));
        $this->page = min($this->page, $this->lastPage);
    }

    public function offset(): int
    {
        return ($this->page - 1) * $this->perPage;
    }

    public function hasPages(): bool
    {
        return $this->lastPage > 1;
    }

    public function hasPrev(): bool
    {
        return $this->page > 1;
    }

    public function hasNext(): bool
    {
        return $this->page < $this->lastPage;
    }

    public function prevUrl(): ?string
    {
        if (!$this->hasPrev()) return null;
        return $this->buildUrl($this->page - 1);
    }

    public function nextUrl(): ?string
    {
        if (!$this->hasNext()) return null;
        return $this->buildUrl($this->page + 1);
    }

    public function pages(): array
    {
        $pages = [];
        for ($i = 1; $i <= $this->lastPage; $i++) {
            $pages[] = [
                'num'    => $i,
                'url'    => $this->buildUrl($i),
                'active' => $i === $this->page,
            ];
        }
        return $pages;
    }

    private function buildUrl(int $page): string
    {
        $params = $_GET;
        $params['page'] = $page;
        return '?' . http_build_query($params);
    }
}
