@php
    /** @var \YezzMedia\UserProjects\Models\Project|null $project */
    /** @var \Illuminate\Support\Collection $members */
    /** @var string $activeTab */
    /** @var array $availableAddons */
    /** @var array $addonActivations */
    /** @var string|null $currentUserRole */
    /** @var array $assignableRoles */
    /** @var \Illuminate\Support\Collection $pendingInvitations */
    /** @var \YezzMedia\UserProjects\Models\ProjectInvitation|null $currentUserInvitation */
    /** @var \Illuminate\Support\Collection $activities */
    /** @var array $activityTypes */
@endphp

<div class="space-y-6">
    @if ($project === null)
        <x-user-projects::page-header :title="__('user-projects::ui.project_not_found')" color="rose">
            <x-slot:icon><x-user-projects::icon name="exclamation-triangle" class="h-5 w-5" /></x-slot:icon>
        </x-user-projects::page-header>
    @else
        {{-- Current user invitation banner --}}
        @if ($currentUserInvitation !== null)
            <div class="border border-amber-200 bg-amber-50 dark:border-amber-700 dark:bg-amber-900/20">
                <div class="flex items-center justify-between px-4 py-3 sm:px-6">
                    <p class="text-sm font-medium text-amber-800 dark:text-amber-200">
                        {{ __('user-projects::ui.you_have_pending_invitation') }}
                    </p>
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="acceptMyInvitation"
                            class="inline-flex items-center gap-1 rounded bg-green-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-green-700">
                            {{ __('user-projects::ui.accept') }}
                        </button>
                        <button type="button" wire:click="declineMyInvitation"
                            wire:confirm="{{ __('user-projects::ui.decline_invitation_confirm') }}"
                            class="inline-flex items-center gap-1 rounded border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                            {{ __('user-projects::ui.decline') }}
                        </button>
                    </div>
                </div>
            </div>
        @endif

        {{-- Page Header --}}
        <x-user-projects::page-header
            :title="$project->name"
            :subtitle="$project->description ?: __('user-projects::ui.project_overview_description')"
            color="indigo"
        >
            <x-slot:icon>
                @if ($project->photo_url)
                    <img src="{{ $project->photo_url }}" alt="{{ $project->name }}" class="h-10 w-10 rounded-full object-cover">
                @else
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-xs font-bold text-indigo-600 dark:bg-indigo-950/50 dark:text-indigo-400">
                        {{ strtoupper(substr($project->name, 0, 2)) }}
                    </span>
                @endif
            </x-slot:icon>
            <x-slot:badges>
                <x-user-projects::badge :class="match ($project->status) {
                    'active' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                    'paused' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                    'archived' => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400',
                    default => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400',
                }">
                    {{ ucfirst($project->status) }}
                </x-user-projects::badge>
                <x-user-projects::badge class="bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400">
                    <x-user-projects::icon name="users" class="mr-1 h-3 w-3" />
                    {{ trans_choice('user-projects::ui.member_count', $members->count(), ['count' => $members->count()]) }}
                </x-user-projects::badge>
            </x-slot:badges>
            <x-slot:actions>
                <button type="button" wire:click="backToList" class="inline-flex items-center gap-1.5 border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                    <x-user-projects::icon name="arrow-left" class="h-3.5 w-3.5" />
                    {{ __('user-projects::ui.projects') }}
                </button>
            </x-slot:actions>
        </x-user-projects::page-header>

        {{-- Tabs --}}
        <div class="flex gap-1 border border-gray-200 bg-white p-1 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            @foreach ([
                'overview' => __('user-projects::ui.overview'),
                'members' => __('user-projects::ui.members'),
                'activities' => __('user-projects::ui.activities'),
                'addons' => __('user-projects::ui.addons'),
                'settings' => __('user-projects::ui.settings'),
            ] as $tab => $label)
                <button type="button" wire:click="setTab('{{ $tab }}')"
                    @class([
                        'flex-1 px-4 py-2 text-sm font-medium transition-colors',
                        'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-300' => $activeTab === $tab,
                        'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white' => $activeTab !== $tab,
                    ])
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- Tab: Overview --}}
        @if ($activeTab === 'overview')
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
                    <div class="px-4 pt-4 sm:px-6 sm:pt-6">
                        <x-user-projects::section-header :title="__('user-projects::ui.details')" color="indigo" />
                    </div>
                    <div class="space-y-4 p-4 pt-0 sm:p-6">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-user-projects::stat-card :label="__('user-projects::ui.members')" :value="$members->count()" />
                            <x-user-projects::stat-card :label="__('user-projects::ui.created')" :value="$project->created_at->format('M j, Y')" />
                        </div>
                    </div>
                </div>

                <div class="border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
                    <div class="px-4 pt-4 sm:px-6 sm:pt-6">
                        <x-user-projects::section-header :title="__('user-projects::ui.info')" color="indigo" />
                    </div>
                    <div class="space-y-4 p-4 pt-0 sm:p-6">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('user-projects::ui.project_name') }}</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">{{ $project->name }}</p>
                        </div>
                        @if ($project->description)
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('user-projects::ui.description') }}</p>
                                <p class="mt-1 text-sm text-gray-700 dark:text-gray-300">{{ $project->description }}</p>
                            </div>
                        @endif
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('user-projects::ui.status') }}</p>
                            <x-user-projects::badge :class="match ($project->status) {
                                'active' => 'mt-1 bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400',
                                'paused' => 'mt-1 bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400',
                                'archived' => 'mt-1 bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400',
                                default => 'mt-1 bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400',
                            }">
                                {{ ucfirst($project->status) }}
                            </x-user-projects::badge>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recent activity summary --}}
            <div class="border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="flex items-center justify-between px-4 pt-4 sm:px-6 sm:pt-6">
                    <x-user-projects::section-header :title="__('user-projects::ui.recent_activity')" color="indigo" />
                    <button type="button" wire:click="setTab('activities')" class="text-xs font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">
                        {{ __('user-projects::ui.view_all') }}
                    </button>
                </div>
                <div class="p-4 pt-2 sm:p-6">
                    @if ($activities->isNotEmpty())
                        <div class="space-y-3">
                            @foreach ($activities->take(5) as $activity)
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-medium text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                                        {{ strtoupper(substr($activity->user?->name ?? '?', 0, 1)) }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm text-gray-700 dark:text-gray-300">{{ $activity->description }}</p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500">{{ $activity->created_at?->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-user-projects::empty-state :title="__('user-projects::ui.no_activity_yet')" icon="clock" />
                    @endif
                </div>
            </div>
        @endif

        {{-- Tab: Members --}}
        @if ($activeTab === 'members')
            {{-- Invite form --}}
            @if (count($assignableRoles) > 0)
                <div class="border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
                    <div class="flex flex-wrap items-end gap-3 p-4 sm:p-6">
                        <div class="flex-1">
                            <label for="inviteEmail" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('user-projects::ui.email') }}</label>
                            <input type="email" id="inviteEmail" wire:model="inviteEmail" placeholder="user@example.com"
                                class="mt-1 block w-full border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                        <div>
                            <label for="inviteRole" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('user-projects::ui.role') }}</label>
                            <select id="inviteRole" wire:model="inviteRole"
                                class="mt-1 block border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                                @foreach ($assignableRoles as $roleKey => $roleLabel)
                                    <option value="{{ $roleKey }}">{{ __("user-projects::ui.role_{$roleKey}") }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button" wire:click="inviteMember"
                            class="inline-flex items-center gap-1.5 border border-indigo-300 bg-white px-4 py-2 text-xs font-medium text-indigo-700 hover:bg-indigo-50 dark:border-indigo-700 dark:bg-gray-800 dark:text-indigo-300 dark:hover:bg-indigo-900/20">
                            <x-user-projects::icon name="plus" class="h-3.5 w-3.5" />
                            {{ __('user-projects::ui.invite') }}
                        </button>
                    </div>
                </div>
            @endif

            {{-- Pending invitations --}}
            @if ($pendingInvitations->isNotEmpty())
                <div class="border border-amber-200 bg-amber-50 shadow-sm dark:border-amber-700 dark:bg-amber-900/20">
                    <div class="flex items-center justify-between border-b border-amber-200 px-4 py-3 dark:border-amber-700">
                        <p class="text-sm font-semibold text-amber-800 dark:text-amber-200">
                            {{ __('user-projects::ui.pending_invitations') }} ({{ $pendingInvitations->count() }})
                        </p>
                    </div>
                    <div class="divide-y divide-amber-200 dark:divide-amber-700">
                        @foreach ($pendingInvitations as $invitation)
                            <div class="flex items-center justify-between px-4 py-3">
                                <div>
                                    <p class="text-sm text-gray-800 dark:text-gray-200">{{ $invitation->email }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ __('user-projects::ui.role') }}: {{ __("user-projects::ui.role_{$invitation->role}") }}
                                        &middot; {{ $invitation->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                <button type="button" wire:click="cancelInvitation({{ $invitation->id }})"
                                    wire:confirm="{{ __('user-projects::ui.cancel_invitation_confirm') }}"
                                    class="text-xs font-medium text-rose-600 hover:text-rose-500 dark:text-rose-400">
                                    {{ __('user-projects::ui.cancel') }}
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Member table --}}
            <div class="border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="px-4 pt-4 sm:px-6 sm:pt-6">
                    <x-user-projects::section-header :title="__('user-projects::ui.team_members')" color="indigo" :meta="$members->count().' '.__('user-projects::ui.total')" />
                </div>
                <div class="p-4 pt-0 sm:p-6">
                    @if ($members->isNotEmpty())
                        <div class="-mx-4 -mb-4 overflow-hidden sm:-mx-6 sm:-mb-6">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-800">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400 sm:px-6">{{ __('user-projects::ui.user') }}</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400 sm:px-6">{{ __('user-projects::ui.role') }}</th>
                                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400 sm:px-6">{{ __('user-projects::ui.joined') }}</th>
                                        <th scope="col" class="px-4 py-3 sm:px-6"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-900">
                                    @foreach ($members as $member)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50">
                                            <td class="flex items-center gap-3 whitespace-nowrap px-4 py-4 text-sm sm:px-6">
                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-bold text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                                                    {{ strtoupper(substr($member->user?->name ?? '?', 0, 1)) }}
                                                </span>
                                                <div>
                                                    <p class="font-medium text-gray-900 dark:text-white">{{ $member->user?->name ?? $member->user?->email ?? 'Unknown' }}</p>
                                                    @if ($member->user?->email)
                                                        <p class="text-xs text-gray-400 dark:text-gray-500">{{ $member->user->email }}</p>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm sm:px-6">
                                                @if ($currentUserRole === 'owner' && $member->role !== 'owner')
                                                    <select wire:change="changeMemberRole({{ $member->id }}, $event.target.value)"
                                                        class="border border-gray-300 bg-white px-2 py-1 text-xs focus:border-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                                                        @foreach ($assignableRoles as $roleKey => $roleLabel)
                                                            <option value="{{ $roleKey }}" @selected($member->role === $roleKey)>{{ __("user-projects::ui.role_{$roleKey}") }}</option>
                                                        @endforeach
                                                    </select>
                                                @else
                                                    <x-user-projects::badge :class="match ($member->role) {
                                                        'owner' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300',
                                                        'admin' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300',
                                                        default => 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400',
                                                    }">
                                                        {{ ucfirst($member->role) }}
                                                    </x-user-projects::badge>
                                                @endif
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-500 dark:text-gray-400 sm:px-6">
                                                {{ $member->created_at->diffForHumans() }}
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 text-right text-sm sm:px-6">
                                                @if ($currentUserRole === 'owner' && $member->role !== 'owner')
                                                    <div class="flex items-center justify-end gap-1">
                                                        <button type="button" wire:click="transferOwnership({{ $member->id }})"
                                                            wire:confirm="{{ __('user-projects::ui.transfer_ownership_confirm') }}"
                                                            class="rounded px-2 py-1 text-xs text-amber-600 hover:bg-amber-50 dark:text-amber-400 dark:hover:bg-amber-900/20"
                                                            title="{{ __('user-projects::ui.transfer_ownership') }}">
                                                            <x-user-projects::icon name="arrow-right-on-rectangle" class="h-3.5 w-3.5" />
                                                        </button>
                                                        <button type="button" wire:click="removeMember({{ $member->id }})"
                                                            wire:confirm="{{ __('user-projects::ui.remove_member_confirm') }}"
                                                            class="rounded px-2 py-1 text-xs text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-900/20"
                                                            title="{{ __('user-projects::ui.remove') }}">
                                                            <x-user-projects::icon name="trash" class="h-3.5 w-3.5" />
                                                        </button>
                                                    </div>
                                                @elseif ($member->role !== 'owner' && $currentUserRole !== null && (int) $member->user_id === auth(config('user-projects.panel.guard', 'web'))->id())
                                                    <button type="button" wire:click="leaveProject"
                                                        wire:confirm="{{ __('user-projects::ui.leave_project_confirm') }}"
                                                        class="text-xs font-medium text-rose-600 hover:text-rose-500 dark:text-rose-400">
                                                        {{ __('user-projects::ui.leave') }}
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <x-user-projects::empty-state :title="__('user-projects::ui.no_members')" icon="users" />
                    @endif
                </div>
            </div>

            {{-- Project actions --}}
            @if (in_array($currentUserRole, ['owner', 'admin'], true))
                <div class="grid gap-6 md:grid-cols-2">
                    <button type="button" wire:click="duplicateProject"
                        class="flex items-center gap-3 border border-gray-200 bg-white p-4 text-left shadow-sm hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:hover:bg-gray-800">
                        <x-user-projects::icon name="document-duplicate" class="h-5 w-5 text-indigo-500" />
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ __('user-projects::ui.duplicate_project') }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('user-projects::ui.duplicate_project_description') }}</p>
                        </div>
                    </button>
                </div>
            @endif
        @endif

        {{-- Tab: Activities --}}
        @if ($activeTab === 'activities')
            <div class="border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-4 py-3 dark:border-gray-700">
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach ($activityTypes as $type => $label)
                            <button type="button" wire:click="$set('activityFilter', '{{ $type }}')"
                                @class([
                                    'rounded-full px-3 py-1 text-xs font-medium transition-colors',
                                    'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300' => $activityFilter === $type,
                                    'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-400 dark:hover:bg-gray-600' => $activityFilter !== $type,
                                ])
                            >
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-2">
                        @if (count($selectedActivities) > 0)
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ count($selectedActivities) }} selected</span>
                        @endif
                        <button type="button" wire:click="selectAllActivities" class="text-xs text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Select All</button>
                        <button type="button" wire:click="deselectAllActivities" class="text-xs text-gray-600 hover:text-gray-500 dark:text-gray-400">Clear</button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th class="w-10 px-3 py-3"></th>
                                <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('user-projects::ui.user') }}</th>
                                <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('user-projects::ui.type') }}</th>
                                <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('user-projects::ui.description') }}</th>
                                <th class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('user-projects::ui.date') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-900">
                            @forelse ($activities as $activity)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 {{ in_array($activity->id, $selectedActivities) ? 'bg-indigo-50 dark:bg-indigo-950/20' : '' }}">
                                    <td class="px-3 py-3">
                                        <input type="checkbox" wire:click="toggleSelectActivity({{ $activity->id }})"
                                            {{ in_array($activity->id, $selectedActivities) ? 'checked' : '' }}
                                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3 text-sm">{{ $activity->user?->name ?? __('user-projects::ui.system') }}</td>
                                    <td class="whitespace-nowrap px-3 py-3">
                                        <x-user-projects::badge class="bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                                            {{ $activity->type }}
                                        </x-user-projects::badge>
                                    </td>
                                    <td class="px-3 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $activity->description }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-sm text-gray-400 dark:text-gray-500">{{ $activity->created_at?->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-3 py-8">
                                        <x-user-projects::empty-state :title="__('user-projects::ui.no_activity_yet')" icon="clock" />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="flex items-center justify-between border-t border-gray-200 px-4 py-3 dark:border-gray-700">
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        {{ __('user-projects::ui.page') }} {{ $activityPage }}
                        @if ($totalActivities > 0)
                            &middot; {{ $totalActivities }} {{ __('user-projects::ui.total') }}
                        @endif
                        @if (count($selectedActivities) > 0)
                            &middot; {{ count($selectedActivities) }} {{ __('user-projects::ui.selected') }}
                        @endif
                    </p>
                    <div class="flex gap-2">
                        <button type="button" wire:click="previousActivityPage" @disabled($activityPage <= 1)
                            class="inline-flex items-center gap-1 border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300">
                            <x-user-projects::icon name="chevron-left" class="h-3 w-3" />
                            {{ __('user-projects::ui.previous') }}
                        </button>
                        <button type="button" wire:click="nextActivityPage" @disabled($activities->count() < $activityPerPage)
                            class="inline-flex items-center gap-1 border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300">
                            {{ __('user-projects::ui.next') }}
                            <x-user-projects::icon name="chevron-right" class="h-3 w-3" />
                        </button>
                    </div>
                </div>
            </div>
        @endif

        {{-- Tab: Addons --}}
        @if ($activeTab === 'addons')
            <div class="border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="px-4 pt-4 sm:px-6 sm:pt-6">
                    <x-user-projects::section-header :title="__('user-projects::ui.addons')" color="indigo" />
                </div>
                <div class="p-4 pt-0 sm:p-6">
                    @if (count($availableAddons) > 0)
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ($availableAddons as $addon)
                                @php
                                    $active = ($addonActivations[$addon->key] ?? false);
                                @endphp
                                <div class="flex items-center justify-between border border-gray-200 p-4 dark:border-gray-700">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $addon->label }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $addon->description }}</p>
                                    </div>
                                    <button type="button" wire:click="toggleAddon('{{ $addon->key }}')"
                                        @class([
                                            'inline-flex items-center gap-1.5 rounded px-3 py-1.5 text-xs font-medium',
                                            'bg-indigo-100 text-indigo-700 hover:bg-indigo-200 dark:bg-indigo-900/30 dark:text-indigo-300' => $active,
                                            'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-400' => ! $active,
                                        ])
                                    >
                                        {{ $active ? __('user-projects::ui.active') : __('user-projects::ui.inactive') }}
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-user-projects::empty-state :title="__('user-projects::ui.no_addons')" icon="puzzle-piece" />
                    @endif
                </div>
            </div>
        @endif

        {{-- Tab: Settings --}}
        @if ($activeTab === 'settings')
            {{-- Project photo --}}
            <div class="border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="px-4 pt-4 sm:px-6 sm:pt-6">
                    <x-user-projects::section-header :title="__('user-projects::ui.project_photo')" color="indigo" />
                </div>
                <div class="flex items-start gap-6 p-4 pt-0 sm:p-6">
                    <div class="shrink-0">
                        @if ($project->photo_url)
                            <img src="{{ $project->photo_url }}" alt="{{ $project->name }}" class="h-20 w-20 rounded-full object-cover">
                        @else
                            <span class="flex h-20 w-20 items-center justify-center rounded-full bg-indigo-100 text-2xl font-bold text-indigo-600 dark:bg-indigo-950/50 dark:text-indigo-400">
                                {{ strtoupper(substr($project->name, 0, 2)) }}
                            </span>
                        @endif
                    </div>
                    <div class="flex-1">
                        <div>
                            <input type="file" wire:model="uploadPhoto" accept="image/*"
                                class="block w-full text-sm text-gray-500 file:mr-3 file:border file:border-gray-300 file:bg-white file:px-3 file:py-2 file:text-xs file:font-medium file:text-gray-700 hover:file:bg-gray-50 dark:file:border-gray-600 dark:file:bg-gray-800 dark:file:text-gray-300">
                            <div wire:loading wire:target="uploadPhoto" class="mt-2 text-xs text-indigo-600">Uploading...</div>
                        </div>
                        <div class="mt-3 flex gap-2">
                            <button type="button" wire:click="saveProjectPhoto" wire:loading.remove wire:target="uploadPhoto"
                                class="inline-flex items-center gap-1.5 border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700">
                                {{ __('user-projects::ui.upload') }}
                            </button>
                            @if ($project->photo_path)
                                <button type="button" wire:click="removeProjectPhoto"
                                    wire:confirm="{{ __('user-projects::ui.remove_photo_confirm') }}"
                                    class="inline-flex items-center gap-1.5 border border-rose-300 bg-white px-3 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-50 dark:border-rose-700 dark:bg-gray-800 dark:text-rose-300 dark:hover:bg-rose-900/20">
                                    {{ __('user-projects::ui.remove') }}
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Project info form --}}
            <div class="border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="px-4 pt-4 sm:px-6 sm:pt-6">
                    <x-user-projects::section-header :title="__('user-projects::ui.project_settings')" color="indigo" />
                </div>
                <div class="p-4 pt-0 sm:p-6">
                    <form wire:submit="saveProjectSettings" class="space-y-4">
                        <div>
                            <label for="editName" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('user-projects::ui.project_name') }}</label>
                            <input type="text" id="editName" wire:model="editName"
                                class="mt-1 block w-full border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                            @error('editName') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="editDescription" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('user-projects::ui.description') }}</label>
                            <textarea id="editDescription" wire:model="editDescription" rows="3"
                                class="mt-1 block w-full border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white"></textarea>
                            @error('editDescription') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="editStatus" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('user-projects::ui.status') }}</label>
                            <select id="editStatus" wire:model="editStatus"
                                class="mt-1 block w-full border border-gray-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                                @foreach (config('user-projects.projects.statuses', ['active' => 'Active', 'paused' => 'Paused', 'archived' => 'Archived']) as $val => $label)
                                    <option value="{{ $val }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('editStatus') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex justify-end">
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 border border-indigo-300 bg-white px-4 py-2 text-xs font-medium text-indigo-700 hover:bg-indigo-50 dark:border-indigo-700 dark:bg-gray-800 dark:text-indigo-300 dark:hover:bg-indigo-900/20">
                                <x-user-projects::icon name="check" class="h-3.5 w-3.5" />
                                {{ __('user-projects::ui.save_changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Danger zone --}}
            <div class="border border-rose-200 bg-white shadow-sm dark:border-rose-900 dark:bg-gray-900">
                <div class="px-4 pt-4 sm:px-6 sm:pt-6">
                    <x-user-projects::section-header :title="__('user-projects::ui.danger_zone')" color="rose" />
                </div>
                <div class="space-y-4 p-4 pt-0 sm:p-6">
                    <p class="text-sm text-rose-600 dark:text-rose-300">{{ __('user-projects::ui.danger_zone_description') }}</p>
                    <button type="button" wire:click="deleteProject('{{ $project->getRouteKey() }}')"
                        wire:confirm="{{ __('user-projects::ui.delete_project_confirm') }}"
                        class="inline-flex items-center gap-1.5 border border-rose-300 bg-white px-3 py-2 text-xs font-medium text-rose-700 hover:bg-rose-50 dark:border-rose-700 dark:bg-gray-800 dark:text-rose-300 dark:hover:bg-rose-900/20">
                        <x-user-projects::icon name="trash" class="h-3.5 w-3.5" />
                        {{ __('user-projects::ui.delete_project') }}
                    </button>
                </div>
            </div>
        @endif
    @endif
</div>
