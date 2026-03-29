@props(['message' => ''])

@if($message !== '')
    <div {{ $attributes->class([$classes]) }}>{{ $message }}</div>
@endif
