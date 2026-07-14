<?php

declare(strict_types=1);

namespace YezzMedia\UserProjects\Support;

use Closure;
use YezzMedia\UserProjects\Models\Project;

final class ProjectAddon
{
    /**
     * @param  Closure(Project): string  $urlGenerator
     * @param  array<int, array{label: string, icon: string, urlGenerator: Closure(Project): string}>  $subItems
     * @param  array<int, string>  $blockedUrls  URL patterns to block when this addon is inactive
     * @param  array<int, string>  $pageRedirects  Pages to register as redirect entries
     */
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly string $icon,
        public readonly string $description,
        public readonly Closure $urlGenerator,
        public readonly int $sort = 100,
        public readonly array $subItems = [],
        public readonly array $blockedUrls = [],
        public readonly array $pageRedirects = [],
    ) {}

    public function urlFor(Project $project): string
    {
        return ($this->urlGenerator)($project);
    }

    public function hasSubItems(): bool
    {
        return $this->subItems !== [];
    }
}
