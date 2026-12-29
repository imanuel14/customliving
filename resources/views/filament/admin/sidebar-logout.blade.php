<div class="fi-sidebar-footer">
    <form method="POST" action="{{ filament()->getLogoutUrl() }}">
        @csrf

        <x-filament::button
            type="submit"
            color="gray"
            icon="heroicon-o-arrow-right-start-on-rectangle"
            class="w-full justify-start"
        >
            Keluar dari dashboard
        </x-filament::button>
    </form>
</div>
