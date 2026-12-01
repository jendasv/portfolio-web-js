<div class="project-list">
    @if ($projects->isEmpty())
        <p class="subtle">{{ __('projects.empty') }}</p>
    @else
        <ul class="project-grid" role="list">
            @foreach ($projects as $project)
                <li wire:key="project-{{ $project->id }}"><x-project-tile :project="$project" heading-level="h2" /></li>
            @endforeach
        </ul>

        <div class="project-list__footer">
            <p class="project-list__status" aria-live="polite">
                @if ($projects->count() < $total)
                    {{ __('projects.showing', ['shown' => $projects->count(), 'total' => $total]) }}
                @else
                    {{ __('projects.all_shown', ['total' => $total]) }}
                @endif
            </p>

            @if ($projects->count() < $total)
                <a
                    href="{{ $pageUrl }}?page={{ $nextPage }}"
                    class="btn btn--ghost project-list__more"
                    role="button"
                    wire:click.prevent="loadMore"
                    wire:loading.attr="aria-disabled"
                    wire:loading.class="is-loading"
                    rel="nofollow"
                >
                    <x-icon name="spinner" class="icon--md project-list__spinner" wire:loading wire:target="loadMore" />
                    <span wire:loading.remove wire:target="loadMore">{{ __('projects.show_more') }}</span>
                    <span wire:loading wire:target="loadMore">{{ __('projects.loading') }}</span>
                </a>
            @endif
        </div>
    @endif
</div>
