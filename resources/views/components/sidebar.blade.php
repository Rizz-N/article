
<div class="bg-indigo-950 w-64 min-h-screen p-5 flex flex-col">

    <!-- Header -->
    <div class="flex items-center gap-3 mb-10 px-2">
        <div class="bg-white text-indigo-950 w-10 h-10
                    rounded-lg flex items-center justify-center">
            <span class="font-bold text-lg">A</span>
        </div>

        <div>
            <p class="text-white font-bold">Welcome Admin</p>
            <p class="text-indigo-300 text-xs">
                Administrator Panel
            </p>
        </div>
    </div>

    <!-- Menu -->
    <div class="flex flex-col gap-2 flex-1">

        <p class="text-indigo-300 text-xs font-semibold
                  uppercase tracking-wider px-3 mb-2">
            Menu Utama
        </p>

        <a href="/profile"
           class="flex items-center gap-3 bg-white
                  text-indigo-950 rounded-lg px-4 py-3
                  font-semibold">
            <span>👤</span>
            Profile
        </a>

        <a href="/create"
           class="flex items-center gap-3 text-indigo-100
                  hover:bg-indigo-800 rounded-lg px-4 py-3
                  transition">
            <span>➕</span>
            Create
        </a>

        <a href="/edit"
           class="flex items-center gap-3 text-indigo-100
                  hover:bg-indigo-800 rounded-lg px-4 py-3
                  transition">
            <span>✏️</span>
            Edit
        </a>

        <a href="/view"
           class="flex items-center gap-3 text-indigo-100
                  hover:bg-indigo-800 rounded-lg px-4 py-3
                  transition">
            <span>👁️</span>
            View
        </a>

    </div>

    <!-- Logout -->
    <div class="border-t border-indigo-800 pt-5">
        <form action="/logout" method="POST">
            @csrf

            <button type="submit"
                    class="w-full flex items-center gap-3
                           bg-indigo-800 hover:bg-indigo-700
                           text-white rounded-lg px-4 py-3
                           font-semibold transition">
                <span>🚪</span>
                Logout
            </button>
        </form>
    </div>

</div>
