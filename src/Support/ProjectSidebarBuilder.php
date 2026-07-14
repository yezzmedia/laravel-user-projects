<?php

declare(strict_types=1);

namespace YezzMedia\UserProjects\Support;

use YezzMedia\Dashboard\Navigation\DashboardNavigationItem;

final class ProjectSidebarBuilder
{
    /**
     * @param  array<string, array{label: string, sort: int, items: DashboardNavigationItem[]}>  $existingGroups
     * @return array<string, array{label: string, sort: int, items: DashboardNavigationItem[]}>
     */
    public function build(array $existingGroups, ?string $guard = null): array
    {
        $guard ??= config('user-projects.panel.guard', 'web');
        $user = auth($guard)->user();

        if ($user === null) {
            return $existingGroups;
        }

        $projects = app(ProjectManager::class)->listForUser($user);
        $addonManager = app(ProjectAddonManager::class);
        $groups = $existingGroups;
        $groupSort = 10;

        foreach ($projects as $project) {
            $groupKey = 'project_'.$project->id;
            $addons = $addonManager->activeForProject($project);

            $items = [];
            $itemSort = 10;

            $items[] = new DashboardNavigationItem(
                label: __('user-projects::ui.overview'),
                url: url('/hub/projects?project='.$project->id),
                icon: 'heroicon-o-squares-2x2',
                group: $groupKey,
                sort: $itemSort++,
            );

            foreach ($addons as $addon) {
                if ($addon->hasSubItems()) {
                    foreach ($addon->subItems as $subItem) {
                        $items[] = new DashboardNavigationItem(
                            label: $subItem['label'],
                            url: ($subItem['urlGenerator'])($project),
                            icon: 'heroicon-o-'.$subItem['icon'],
                            group: $groupKey,
                            sort: $itemSort++,
                        );
                    }
                } else {
                    $items[] = new DashboardNavigationItem(
                        label: $addon->label,
                        url: $addon->urlFor($project),
                        icon: 'heroicon-o-'.$addon->icon,
                        group: $groupKey,
                        sort: $itemSort++,
                    );
                }
            }

            $groups[$groupKey] = [
                'label' => $project->name,
                'sort' => $groupSort++,
                'items' => $items,
            ];
        }

        return $groups;
    }
}
