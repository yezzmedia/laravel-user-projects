<?php

declare(strict_types=1);

namespace YezzMedia\UserProjects\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use YezzMedia\Content\Models\Redirect;
use YezzMedia\UserProjects\Models\Project;
use YezzMedia\UserProjects\Support\ProjectAddonManager;

class ResolveProject
{
    public function handle(Request $request, Closure $next): mixed
    {
        $projectId = config('user-projects.default_project_id');

        if ($projectId === null) {
            abort(500, 'No default project configured.');
        }

        $project = Project::query()->find($projectId);

        if ($project === null) {
            abort(500, "Project {$projectId} not found.");
        }

        $request->attributes->set('resolved_project', $project);

        view()->share('project', $project);

        $addonManager = app(ProjectAddonManager::class);
        $activeAddons = $addonManager->activeForProject($project);
        $activeAddonKeys = array_keys($activeAddons);

        view()->share('activeAddonKeys', $activeAddonKeys);

        $path = $request->path();

        foreach ($addonManager->all() as $key => $addon) {
            if (in_array($key, $activeAddonKeys, true)) {
                continue;
            }

            foreach ($addon->blockedUrls as $pattern) {
                if ($this->pathMatches($path, $pattern)) {
                    abort(404);
                }
            }
        }

        $this->blockDisabledRedirects($project->id, $path);

        return $next($request);
    }

    private function pathMatches(string $path, string $pattern): bool
    {
        $normalized = ltrim($pattern, '/');
        $isWildcard = str_ends_with($normalized, '*');
        $prefix = rtrim($normalized, '*');

        if ($isWildcard) {
            if ($prefix === '') {
                return true;
            }

            return str_starts_with($path, $prefix);
        }

        return $path === $normalized;
    }

    private function blockDisabledRedirects(int $projectId, string $path): void
    {
        if (! class_exists(Redirect::class)) {
            return;
        }

        $disabledSources = Redirect::query()
            ->where('project_id', $projectId)
            ->where('enabled', false)
            ->pluck('source')
            ->toArray();

        foreach ($disabledSources as $source) {
            if ($this->pathMatches($path, $source)) {
                abort(404);
            }
        }
    }
}
