@props(['user', 'large' => false])

@php
    preg_match_all('/[\p{L}\p{N}]+/u', $user?->name ?? '', $words);
    $initials = collect($words[0])->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('');
@endphp

<span aria-hidden="true" {{ $attributes->class([
    'relative grid shrink-0 place-items-center overflow-hidden rounded-full bg-violet-50 font-medium text-primary',
    'size-avatar text-2xl' => $large,
    'size-10' => ! $large,
]) }}>
    @if ($initials)
        {{ $initials }}
    @else
        <img src="{{ asset('images/profile-users.svg') }}" alt="">
    @endif
    @if ($user?->profile_photo_path)
        <img src="{{ route('admins.photo', $user) }}" alt="" class="absolute inset-0 size-full bg-violet-50 object-cover">
    @endif
    {{ $slot }}
</span>
