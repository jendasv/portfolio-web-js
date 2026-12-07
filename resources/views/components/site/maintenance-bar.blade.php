{{-- Shown only to the logged-in admin while maintenance mode is on. --}}
<div class="maintenance-bar" role="status">
    <p class="maintenance-bar__text">{{ __('errors.maintenance.admin_bar') }}</p>
    <a href="{{ \App\Filament\Pages\ManageMaintenance::getUrl(panel: 'admin') }}" class="maintenance-bar__link">{{ __('errors.maintenance.admin_link') }}</a>
</div>
