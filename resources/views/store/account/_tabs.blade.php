<div class="mt-5 flex gap-2">
    <a href="{{ route('account.index') }}" class="chip {{ request()->routeIs('account.index') ? 'chip-on' : '' }}">Profil</a>
    <a href="{{ route('account.orders') }}" class="chip {{ request()->routeIs('account.orders') ? 'chip-on' : '' }}">Riwayat pesanan</a>
</div>