@php $options = $options ?? []; @endphp

<div class="filter-wrapper" id="filterWrapper">
    <button type="button" class="filter-btn" id="filterBtn"
            aria-expanded="false" aria-controls="filterDropdown">
        <i class="bi bi-funnel"></i>
        <span>Filter</span>
        <i class="bi bi-chevron-down filter-arrow"></i>
    </button>

    <div class="filter-dropdown" id="filterDropdown">
        <div class="filter-heading">Filter Status</div>

        <button type="button" class="filter-option active" data-filter="semua" aria-pressed="true">
            <span>Semua</span>
            <i class="bi bi-check2 filter-check"></i>
        </button>

        @foreach($options as $label)
            <button type="button" class="filter-option"
                    data-filter="{{ \Illuminate\Support\Str::slug($label) }}" aria-pressed="false">
                <span>{{ $label }}</span>
                <i class="bi bi-check2 filter-check"></i>
            </button>
        @endforeach
    </div>
</div>