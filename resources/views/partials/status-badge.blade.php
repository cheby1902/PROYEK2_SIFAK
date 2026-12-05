@php
    $status = $status ?? 'Menunggu';
    $slug   = \Illuminate\Support\Str::slug($status);
@endphp
<span class="badge badge-{{ $slug }}">{{ $status }}</span>