@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'text-sm font-medium text-[#365b45]']) }}>
        {{ $status }}
    </div>
@endif
