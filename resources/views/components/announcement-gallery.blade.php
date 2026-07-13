@props(['announcement'])

<div class="placeholder-carousel" aria-label="{{ __('ui.ad_photos') }}">
    @if ($announcement->images->isEmpty())
        <div class="placeholder-slide">
            <span>{{ __('ui.photo') }} 1</span>
        </div>
        <div class="placeholder-slide">
            <span>{{ __('ui.photo') }} 2</span>
        </div>
        <div class="placeholder-slide">
            <span>{{ __('ui.photo') }} 3</span>
        </div>
    @else
        @foreach ($announcement->images as $image)
            <img class="announcement-photo" src="{{ $image->url }}" alt="{{ __('ui.ad_photo') }}">
        @endforeach
    @endif
</div>
