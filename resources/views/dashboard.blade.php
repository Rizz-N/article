
<x-layout-admin>

    <div class="max-w-6xl mx-auto space-y-6">

        <!-- Header Dashboard -->
        <div>
            <h1 class="text-3xl font-bold text-indigo-950">
                Dashboard
            </h1>

            <p class="text-gray-500 mt-1">
                Selamat datang kembali di halaman admin.
            </p>
        </div>

        <!-- Welcome Card -->
        <div class="bg-indigo-950 rounded-2xl p-8 text-white
                    shadow-lg">

            <p class="text-indigo-300 text-sm mb-2">
                Administrator Panel
            </p>

            <h2 class="text-3xl font-bold mb-3">
                Welcome, {{ session('username') }}!
            </h2>

            <p class="text-indigo-200">
                Kelola artikel dan informasi website Anda
                melalui dashboard admin.
            </p>

        </div>

        <!-- Profile Admin -->
        <div class="bg-white border border-gray-200
                    rounded-2xl p-6 shadow-sm">

            <div class="flex items-center justify-between mb-6">

                <h2 class="text-xl font-bold text-gray-800">
                    Profile Admin
                </h2>

                <span class="bg-green-100 text-green-700
                             px-3 py-1 rounded-full text-xs
                             font-semibold">
                    Active
                </span>

            </div>

            <!-- Profile Information -->
            <div class="flex flex-col sm:flex-row
                        items-center gap-5">

                <!-- Avatar -->
                <div class="w-24 h-24 rounded-full
                            bg-indigo-100 text-indigo-700
                            flex items-center justify-center">

                    <span class="text-4xl font-bold">
                        {{ strtoupper(substr(session('username'), 0, 1)) }}
                    </span>

                </div>

                <!-- Information -->
                <div class="text-center sm:text-left flex-1">

                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ session('username') }}
                    </h3>

                    <p class="text-gray-500 mt-1">
                        Administrator
                    </p>

                    <p class="text-sm text-gray-400 mt-2">
                        Pengelola website artikel
                    </p>

                </div>

                <!-- Edit Profile -->
                <div>
                    <a href="/profile"
                       class="bg-indigo-950 hover:bg-indigo-800
                              text-white px-5 py-3 rounded-lg
                              font-medium transition inline-block">
                        Edit Profile
                    </a>
                </div>

            </div>

            <!-- Account Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2
                        gap-4 mt-8 pt-6 border-t">

                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-sm text-gray-500 mb-1">
                        Username
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ session('username') }}
                    </p>
                </div>

                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-sm text-gray-500 mb-1">
                        Role
                    </p>

                    <p class="font-semibold text-gray-800">
                        Administrator
                    </p>
                </div>

            </div>

        </div>

    </div>

</x-layout-admin>
