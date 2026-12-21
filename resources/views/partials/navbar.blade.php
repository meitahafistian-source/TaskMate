<nav style="background: #0F766E; padding: 12px; color: #fff; display: flex; justify-content: space-between; align-items: center;">
    <a href="/dashboard" style="color: #fff; text-decoration: none;">
        TaskMate
    </a>

    @auth
        <div style="display:flex; gap:10px; align-items:center;">
            <a href="{{ route('profile.edit') }}" style="color:#fff; text-decoration:none;">Profil</a>

            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit"
                    style="background: white; color: #0F766E; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer;">
                    Logout
                </button>
            </form>
        </div>
    @endauth
</nav>
