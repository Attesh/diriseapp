@php
    $value = '';
    for ($i = 0; $i < $child_category->level; $i++) {
        $value .= '--';
    }

    // Use the passed selected categories, or fallback to old() in case it's called directly
    $selectedCategories = $selectedCategories ?? old('category_ids', []);
@endphp

<option value="{{ $child_category->id }}"
    {{ in_array($child_category->id, $selectedCategories) ? 'selected' : '' }}>
    {{ $value . ' ' . $child_category->getTranslation('name') }}
</option>

@if ($child_category->categories)
    @foreach ($child_category->categories as $childCategory)
        @include('categories.child_category', [
            'child_category' => $childCategory,
            'selectedCategories' => $selectedCategories
        ])
    @endforeach
@endif
