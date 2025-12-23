<nav>
    <ul class="flex space-x-4">
        <li><a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a></li>
        <li><a href="{{ route('lowongan.index') }}" class="hover:underline">Lowongan</a></li>
        <li><a href="{{ url('/lamaran') }}" class="hover:underline">Lamaran</a></li>
        <li><a href="{{ route('profile.edit') }}" class="hover:underline">Profile</a></li>
        <li>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="hover:underline text-red-200">Logout</button>
            </form>
        </li>
    </ul>
</nav>
