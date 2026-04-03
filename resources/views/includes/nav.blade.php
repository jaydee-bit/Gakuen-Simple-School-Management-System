<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="/home">
            <span class="brand-icon"><i class="text-white bi bi-mortarboard-fill"></i></span>
            Gakuen
        </a>

        <button class="border-0 navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <i class="text-white bi bi-list fs-5"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="gap-1 navbar-nav me-auto">
                @auth

                    @if (auth()->user()->role === 'admin')
                        {{-- Admin: no My Subjects --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('home') ? 'active' : '' }}" href="/home">
                                <i class="bi bi-people me-1"></i>Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('subjects*') ? 'active' : '' }}" href="/subjects">
                                <i class="bi bi-book me-1"></i>Subjects
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('add') ? 'active' : '' }}" href="/add">
                                <i class="bi bi-person-plus me-1"></i>Add User
                            </a>
                        </li>
                    @endif

                    @if (auth()->user()->role === 'faculty')
                        {{-- Faculty: Students list + My Subjects --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('home') ? 'active' : '' }}" href="/home">
                                <i class="bi bi-people me-1"></i>Students
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('my_subjects') ? 'active' : '' }}" href="/my_subjects">
                                <i class="bi bi-journal-bookmark me-1"></i>My Subjects
                            </a>
                        </li>
                    @endif

                    @if (auth()->user()->role === 'student')
                        {{-- Student: My Subjects only --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('my_subjects') ? 'active' : '' }}" href="/my_subjects">
                                <i class="bi bi-journal-bookmark me-1"></i>My Subjects
                            </a>
                        </li>
                    @endif

                @endauth
            </ul>

            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item dropdown">
                        <a class="gap-2 nav-link dropdown-toggle d-flex align-items-center" href="#"
                            data-bs-toggle="dropdown">
                            <span class="avatar" style="background:rgba(255,255,255,.15);color:#fff;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span style="font-size:.85rem;">{{ auth()->user()->name }}</span>
                            <span class="role-badge role-{{ auth()->user()->role }}">
                                {{ ucfirst(auth()->user()->role) }}
                            </span>
                        </a>
                        <ul class="border-0 shadow dropdown-menu dropdown-menu-end"
                            style="border-radius:10px;min-width:180px;">
                            <li class="px-3 py-2 border-bottom">
                                <div style="font-size:.75rem;color:var(--muted);">Signed in as</div>
                                <div style="font-size:.82rem;font-weight:600;">{{ auth()->user()->email }}</div>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="gap-2 py-2 dropdown-item text-danger d-flex align-items-center"
                                        type="submit">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
