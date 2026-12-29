<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" {{ $attributes->class(['flex min-h-11 w-full items-center gap-2 rounded-control px-4 hover:bg-primary/5']) }}>
        <img src="{{ asset('images/profile-logout.svg') }}" alt="">
        Sair
    </button>
</form>
