<?php

use App\Livewire\Actions\Logout;

$logout = function (Logout $logout) {
    $logout();

    $this->redirect('/', navigate: true);
};

?>

<nav x-data="{ open: false }" class="app-topbar">
    <div class="app-topbar-inner">
        <div class="app-brand-wrap">
            <a href="{{ route('dashboard') }}" wire:navigate class="app-brand-link">
                <span class="app-brand-icon">
                    <x-application-logo class="app-brand-logo" />
                </span>
                <p class="app-brand-name font-head">GrowSense AI</p>
            </a>

            <div class="app-nav-links desktop-only">
                <a href="{{ route('dashboard') }}" wire:navigate class="{{ request()->routeIs('dashboard') ? 'app-nav-link is-active' : 'app-nav-link' }}">Dashboard</a>
                <a href="{{ route('ai') }}" wire:navigate class="{{ request()->routeIs('ai') ? 'app-nav-link is-active' : 'app-nav-link' }}">AI Lab</a>
                <a href="{{ route('profile') }}" wire:navigate class="{{ request()->routeIs('profile') ? 'app-nav-link is-active' : 'app-nav-link' }}">Profile</a>
            </div>
        </div>

        <div class="app-user-area desktop-only">
            <span
                class="app-user-name"
                x-data="{{ json_encode(['name' => auth()->user()->name]) }}"
                x-text="name"
                x-on:profile-updated.window="name = $event.detail.name"
            ></span>
            <button wire:click="logout" type="button" class="app-logout-btn">Log Out</button>
        </div>

        <button @click="open = !open" type="button" class="app-menu-btn mobile-only" aria-label="Toggle navigation menu">
            <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="app-mobile-menu mobile-only"
        style="display: none;"
    >
        <div class="app-mobile-user">
            {{ auth()->user()->name }}<br>{{ auth()->user()->email }}
        </div>

        <div class="app-mobile-links">
            <a href="{{ route('dashboard') }}" wire:navigate class="{{ request()->routeIs('dashboard') ? 'app-mobile-link is-active' : 'app-mobile-link' }}">Dashboard</a>
            <a href="{{ route('ai') }}" wire:navigate class="{{ request()->routeIs('ai') ? 'app-mobile-link is-active' : 'app-mobile-link' }}">AI Lab</a>
            <a href="{{ route('profile') }}" wire:navigate class="{{ request()->routeIs('profile') ? 'app-mobile-link is-active' : 'app-mobile-link' }}">Profile</a>
        </div>

        <button wire:click="logout" type="button" class="app-mobile-logout">Log Out</button>
    </div>
</nav>
