@props(['value'])
<span class="tag tone-{{ $value->tone() }}">
    @if($value instanceof \App\Enums\Priority)<i class="bi bi-flag-fill"></i>@else<span class="dot"></span>@endif
    {{ $value->label() }}
</span>
