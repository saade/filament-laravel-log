<x-filament-panels::page>
    <div
        x-load
        x-load-css="[@js(\Filament\Support\Facades\FilamentAsset::getStyleHref('filament-laravel-log-styles', 'saade/filament-laravel-log'))]"
        x-load-src="{{ \Filament\Support\Facades\FilamentAsset::getAlpineComponentSrc('filament-laravel-log-alpine', 'saade/filament-laravel-log') }}"
        x-data="editor({
            maxLines: @js(config('filament-laravel-log.maxLines')),
            minLines: @js(config('filament-laravel-log.minLines')),
            fontSize: @js(config('filament-laravel-log.fontSize'))
        })"
        class="fi-log"
    >
        <div class="fi-log-toolbar">
            <div class="fi-log-file">
                {{ $this->form }}
            </div>

            <x-filament::actions
                :actions="[
                    $this->jumpToStartAction,
                    $this->refreshAction,
                    $this->jumpToEndAction,
                    $this->clearAction,
                ]"
                class="fi-log-actions"
            />
        </div>

        <div
            class="fi-log-editor ace-filament"
            x-ref="editor"
            wire:ignore
        ></div>
    </div>
</x-filament-panels::page>
