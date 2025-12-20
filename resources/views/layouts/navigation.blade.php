<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Organization Switcher (Desktop) -->
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <x-dropdown align="left" width="60">
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                @if ($currentOrganization ?? null)
                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    <span class="truncate max-w-[150px]">{{ $currentOrganization->name }}</span>
                                @else
                                    <span class="text-gray-400">{{ __('Select Organization') }}</span>
                                @endif
                                <svg class="ms-2 -me-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-2 text-xs text-gray-500 uppercase tracking-wider font-semibold bg-gray-50">
                                {{ __('Switch Organization') }}
                            </div>
                            @foreach (Auth::user()->organizations as $organization)
                                <form method="POST" action="{{ route('organizations.switch', $organization) }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left block px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out {{ ($currentOrganization ?? null)?->id === $organization->id ? 'bg-indigo-50 text-indigo-700' : '' }}">
                                        <div class="flex items-center justify-between">
                                            <span class="truncate">{{ $organization->name }}</span>
                                            @if (($currentOrganization ?? null)?->id === $organization->id)
                                                <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                </svg>
                                            @endif
                                        </div>
                                    </button>
                                </form>
                            @endforeach
                            <hr class="my-1" />
                            <x-dropdown-link :href="route('organizations.index')">
                                {{ __('Manage Organizations') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('organizations.create')">
                                {{ __('+ Create New') }}
                            </x-dropdown-link>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if ($currentOrganization ?? null)
                        <x-nav-link :href="route('organizations.show', $currentOrganization)" :active="request()->routeIs('organizations.show')">
                            {{ __('Organization') }}
                        </x-nav-link>

                        <x-nav-link :href="route('surveys.index')" :active="request()->routeIs('surveys.*')">
                            {{ __('Surveys') }}
                        </x-nav-link>
                    @endif

                    @if ($currentOrganization ?? null)
                        <x-nav-link :href="route('surveys.create', ['organization_id' => $currentOrganization->id])" :active="request()->routeIs('surveys.create')">
                            {{ __('Create Survey') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <!-- Current Organization (Mobile) -->
        @if ($currentOrganization ?? null)
            <div class="pt-2 pb-3 px-4 bg-indigo-50 border-b border-indigo-100">
                <div class="text-xs text-indigo-600 uppercase tracking-wider font-semibold mb-1">{{ __('Current Organization') }}</div>
                <div class="font-medium text-indigo-900">{{ $currentOrganization->name }}</div>
            </div>
        @endif

        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if ($currentOrganization ?? null)
                <x-responsive-nav-link :href="route('organizations.show', $currentOrganization)" :active="request()->routeIs('organizations.show')">
                    {{ __('Current Organization') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('surveys.index')" :active="request()->routeIs('surveys.*')">
                    {{ __('Surveys') }}
                </x-responsive-nav-link>
            @endif

            @if ($currentOrganization ?? null)
                <x-responsive-nav-link :href="route('surveys.create', ['organization_id' => $currentOrganization->id])" :active="request()->routeIs('surveys.create')">
                    {{ __('Create Survey') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Organizations Switcher (Mobile) -->
        <div class="pt-2 pb-3 border-t border-gray-200">
            <div class="px-4 py-2">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ __('Switch Organization') }}</span>
            </div>
            @foreach (Auth::user()->organizations as $organization)
                <form method="POST" action="{{ route('organizations.switch', $organization) }}" class="block">
                    @csrf
                    <button type="submit" class="w-full text-left block pl-3 pr-4 py-2 border-l-4 {{ ($currentOrganization ?? null)?->id === $organization->id ? 'border-indigo-400 bg-indigo-50 text-indigo-700' : 'border-transparent text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300' }} text-base font-medium focus:outline-none transition duration-150 ease-in-out">
                        <div class="flex items-center justify-between">
                            <span>{{ $organization->name }}</span>
                            @if (($currentOrganization ?? null)?->id === $organization->id)
                                <svg class="w-4 h-4 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            @endif
                        </div>
                    </button>
                </form>
            @endforeach
            <x-responsive-nav-link :href="route('organizations.index')" :active="request()->routeIs('organizations.index')">
                {{ __('Manage Organizations') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('organizations.create')" :active="request()->routeIs('organizations.create')">
                {{ __('+ Create New') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
