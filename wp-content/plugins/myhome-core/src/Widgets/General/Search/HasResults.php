<?php

namespace Tangibledesign\MyHome\Widgets\General\Search;

use Tangibledesign\Framework\Core\Collection;

interface HasResults
{
    public function getResults(): Collection;

    public function hideSearchResultsBar(): bool;

    public function showSortBy(): bool;

    public function getSortByOptions(): array;

    public function showViewSelector(): bool;

    public function getCardTemplatePath(): string;

    public function getRowCardTemplatePath(): string;

    public function getInitialTemplate(): string;

    public function getLimit(): int;

    public function showSearchFilters(): bool;

    public function isCardView(): bool;

    public function isRowView(): bool;
}