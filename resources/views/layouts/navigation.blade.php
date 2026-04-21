<nav x-data="{ open: false }" class="bg-blue-800 border-b border-blue-700">
          <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                {{-- Logo --}}
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <img
                          src="{{ asset('images/logo-ft.png') }}"
                          alt="Logo FT UNSUR"
                          class="h-10 w-auto rounded-full border-2 border-blue-400"
                        />
                    </a>
                </div>

                {{-- Navigation Links (desktop) --}}
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link
                      :href="route('dashboard')"
                      :active="request()->routeIs('dashboard')"
                      class="text-white hover:text-yellow-400 focus:text-yellow-400"
                    >
                      {{ __('Dashboard') }}
                    </x-nav-link>

                    @role('Admin')
                        <x-nav-link
                          :href="route('documents.index')"
                          :active="request()->routeIs('documents.index')"
                          class="text-white hover:text-yellow-400 focus:text-yellow-400"
                        >
                          {{ __('Daftar Dokumen') }}
                        </x-nav-link>
                    @endrole
                    @role('User')
                        <x-nav-link
                          :href="route('prodi')"
                          :active="request()->routeIs('prodi')"
                          class="text-white hover:text-yellow-400 focus:text-yellow-400"
                        >
                          {{ __('Program Studi') }}
                        </x-nav-link>
                    @endrole
                     <!-- @role('User')
                        <x-nav-link
                          :href="route('umrah')"
                          :active="request()->routeIs('umrah')"
                          class="text-white hover:text-yellow-400 focus:text-yellow-400"
                        >
                          {{ __('Umrah') }}
                        </x-nav-link>
                    @endrole -->
                     @role('User')
                        <x-nav-link
                          :href="route('galeri')"
                          :active="request()->routeIs('galeri')"
                          class="text-white hover:text-yellow-400 focus:text-yellow-400"
                        >
                          {{ __('Galeri') }}
                        </x-nav-link>
                    @endrole
                     @role('User')
                        <x-nav-link
                          :href="route('testimoni')"
                          :active="request()->routeIs('testimoni')"
                          class="text-white hover:text-yellow-400 focus:text-yellow-400"
                        >
                          {{ __('Testimoni') }}
                        </x-nav-link>
                    @endrole
                     
                 

                    @role('Admin')
                        <x-nav-link
                          :href="route('logchatbots.index')"
                          :active="request()->routeIs('logchatbots.index')"
                          class="text-white hover:text-yellow-400 focus:text-yellow-400"
                        >
                          {{ __('Log Chatbot') }}
                        </x-nav-link>
                    @endrole

                    @role('Admin')
                        <x-nav-link
                          :href="route('broadcast.index')"
                          :active="request()->routeIs('broadcast.index')"
                          class="text-white hover:text-yellow-400 focus:text-yellow-400"
                        >
                          {{ __('Daftar Broadcast') }}
                        </x-nav-link>
                    @endrole

                    @role('Admin')
                        <x-nav-link
                          :href="route('live-chat.admin')"
                          :active="request()->routeIs('live-chat.admin')"
                          class="text-white hover:text-yellow-400 focus:text-yellow-400"
                        >
                          {{ __('Live Chat') }}
                        </x-nav-link>
                    @endrole
                </div>
            </div>

            {{-- Settings Dropdown (desktop) --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                          class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-700 hover:bg-blue-600 focus:outline-none focus:bg-blue-600 transition"
                        >  
                                    <span class="material-icons me-2 text-white">account_circle</span>

                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg
                                  class="fill-current h-4 w-4 text-white"
                                  xmlns="http://www.w3.org/2000/svg"
                                  viewBox="0 0 20 20"
                                >
                                    <path
                                      fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd"
                                    />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link
                          :href="route('profile.edit')"
                          class="text-gray-800 hover:text-blue-800"
                        >
                          {{ __('Profile') }}
                        </x-dropdown-link>

                        {{-- Authentication --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link
                              :href="route('logout')"
                              class="text-gray-800 hover:text-blue-800"
                              onclick="event.preventDefault(); this.closest('form').submit();"
                            >
                              {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Hamburger (mobile) --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button
                  @click="open = !open"
                  class="inline-flex items-center justify-center p-2 rounded-md text-white hover:text-yellow-400 hover:bg-blue-700 focus:outline-none focus:bg-blue-700 focus:text-yellow-400 transition"
                >
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path
                          :class="{'hidden': open, 'inline-flex': ! open }"
                          class="inline-flex"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"
                        />
                        <path
                          :class="{'hidden': ! open, 'inline-flex': open }"
                          class="hidden"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-blue-700">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link
              :href="route('dashboard')"
              :active="request()->routeIs('dashboard')"
              class="text-white hover:text-yellow-400"
            >
              {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-blue-600">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-blue-200">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link
                  :href="route('profile.edit')"
                  class="text-white hover:text-yellow-400"
                >
                  {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link
                      :href="route('logout')"
                      class="text-white hover:text-yellow-400"
                      onclick="event.preventDefault(); this.closest('form').submit();"
                    >
                      {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
