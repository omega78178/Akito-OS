<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;600;700&display=swap" rel="stylesheet">

        {{-- Het System-thema is altijd donker --}}
        <script>
            document.documentElement.classList.add('dark');
            window.Flux.applyAppearance = () => document.documentElement.classList.add('dark');
        </script>
    </head>
    <body class="system-bg min-h-screen">
        <flux:sidebar sticky collapsible="mobile" class="system-sidebar border-e">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            {{-- Player-profiel: level stijgt elke 10 afgeronde taken --}}
            @php
                $completedTasks = auth()->user()->tasks()->whereNotNull('completed_at')->count();
                $level = intdiv($completedTasks, 10) + 1;
                $xp = $completedTasks % 10;
            @endphp
            <div class="system-panel mx-1 flex flex-col items-center gap-3 px-4 py-5">
                <span class="system-label">[ Player ]</span>
                <div class="rounded-full p-0.5 shadow-[0_0_16px_rgb(56_189_248/0.5)] ring-2 ring-sky-400/60">
                    <flux:avatar size="xl" circle color="blue" :name="auth()->user()->name" :initials="auth()->user()->initials()" />
                </div>
                <div class="text-center">
                    <p class="system-title text-lg">{{ auth()->user()->name }}</p>
                    <p class="text-sm text-slate-400">{{ auth()->user()->email }}</p>
                </div>
                <div class="w-full space-y-1.5">
                    <div class="flex items-center justify-between font-[family-name:var(--font-system)] text-sm font-semibold uppercase tracking-widest">
                        <span class="text-sky-400">Lv. {{ $level }}</span>
                        <span class="text-slate-400">{{ $xp }}/10 XP</span>
                    </div>
                    <div class="system-bar"><div style="width: {{ $xp * 10 }}%"></div></div>
                </div>
            </div>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Platform')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="academic-cap" :href="route('school')" :current="request()->routeIs('school')" wire:navigate>
                        {{ __('School') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="musical-note" :href="route('piano')" :current="request()->routeIs('piano')" wire:navigate>
                        {{ __('Piano') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="fire" :href="route('fitness')" :current="request()->routeIs('fitness')" wire:navigate>
                        {{ __('Fitness') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="code-bracket" :href="route('development')" :current="request()->routeIs('development')" wire:navigate>
                        {{ __('Development') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="banknotes" :href="route('finance')" :current="request()->routeIs('finance')" wire:navigate>
                        {{ __('Finance') }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="check-circle" :href="route('productivity')" :current="request()->routeIs('productivity')" wire:navigate>
                        {{ __('Productivity') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                    {{ __('Repository') }}
                </flux:sidebar.item>

                <flux:sidebar.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
                    {{ __('Documentation') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="system-sidebar border-b lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
