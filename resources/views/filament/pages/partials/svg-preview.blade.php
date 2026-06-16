@php
    $parameters = $parameters ?? [];
@endphp

<div class="svg-dynamic-preview">
    <div class="svg-dynamic-preview__canvas">
        {!! $svg ?? '' !!}
    </div>

    <dl class="svg-dynamic-preview__meta">
        <div>
            <dt>Shape</dt>
            <dd>{{ str($parameters['shape_type'] ?? 'rectangle')->replace('_', ' ')->title() }}</dd>
        </div>
        <div>
            <dt>Width</dt>
            <dd>{{ $parameters['width'] ?? '—' }}</dd>
        </div>
        <div>
            <dt>Height</dt>
            <dd>{{ $parameters['height'] ?? '—' }}</dd>
        </div>
        @if (($parameters['shape_type'] ?? '') === 'rounded_rectangle')
            <div>
                <dt>Radius</dt>
                <dd>{{ $parameters['corner_radius'] ?? '—' }}</dd>
            </div>
        @endif
    </dl>

    <p class="svg-dynamic-preview__color">
        <span class="svg-dynamic-preview__swatch" style="background-color: {{ $parameters['color'] ?? '#000' }};"></span>
        {{ $parameters['color'] ?? '' }}
    </p>
</div>

<style>
    .svg-dynamic-preview {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        border-radius: 0.75rem;
        border: 1px solid rgb(229 231 235);
        background: rgb(249 250 251);
    }

    .dark .svg-dynamic-preview {
        border-color: rgb(55 65 81);
        background: rgb(17 24 39);
    }

    .svg-dynamic-preview__canvas {
        display: flex;
        width: 100%;
        max-width: 20rem;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        border-radius: 0.5rem;
        background: white;
        box-shadow: inset 0 2px 4px 0 rgb(0 0 0 / 0.05);
    }

    .dark .svg-dynamic-preview__canvas {
        background: rgb(31 41 55);
    }

    .svg-dynamic-preview .spa-cover-svg {
        display: block;
        width: 100%;
        height: auto;
        max-height: 14rem;
    }

    .svg-dynamic-preview__meta {
        display: grid;
        width: 100%;
        grid-template-columns: repeat(auto-fit, minmax(5rem, 1fr));
        gap: 0.75rem;
        text-align: center;
    }

    .svg-dynamic-preview__meta dt {
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: rgb(107 114 128);
    }

    .svg-dynamic-preview__meta dd {
        margin-top: 0.25rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: rgb(17 24 39);
    }

    .dark .svg-dynamic-preview__meta dd {
        color: rgb(243 244 246);
    }

    .svg-dynamic-preview__color {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: rgb(55 65 81);
    }

    .dark .svg-dynamic-preview__color {
        color: rgb(209 213 219);
    }

    .svg-dynamic-preview__swatch {
        display: inline-block;
        height: 1rem;
        width: 1rem;
        border-radius: 0.25rem;
        border: 1px solid rgb(209 213 219);
    }
</style>
