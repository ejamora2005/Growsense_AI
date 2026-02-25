<?php

use App\Livewire\Actions\Logout;

$logout = function (Logout $logout) {
    $logout();

    $this->redirect(route('login'), navigate: true);
};

?>

@php
    $authUser = auth()->user();
    $displayName = $authUser?->name ?? 'User';
    $displayEmail = $authUser?->email ?? '';
    $avatarUrl = $authUser?->avatar;
    $nameParts = preg_split('/\s+/', trim((string) $displayName)) ?: [];
    $nameParts = array_values(array_filter($nameParts));
    $avatarInitials = '';

    foreach (array_slice($nameParts, 0, 2) as $part) {
        $avatarInitials .= strtoupper(substr($part, 0, 1));
    }

    if ($avatarInitials === '') {
        $avatarInitials = 'U';
    }
@endphp

<div x-data="{ open: false }" x-on:keydown.escape.window="open = false">
    <aside class="app-sidebar desktop-only">
        <a href="{{ route('dashboard') }}" wire:navigate class="app-sidebar-brand">
            <span class="app-sidebar-brand-icon">
                <x-application-logo class="app-sidebar-brand-logo" />
            </span>
            <span class="app-sidebar-brand-text font-head">GrowSense AI</span>
        </a>

        <p class="app-sidebar-caption">Main Menu</p>

        <nav class="app-sidebar-links">
            <a href="{{ route('dashboard') }}" wire:navigate class="{{ request()->routeIs('dashboard') ? 'app-side-link is-active' : 'app-side-link' }}">
                <span class="app-side-dot"></span>
                Dashboard
            </a>
            <a href="{{ route('ai') }}" wire:navigate class="{{ request()->routeIs('ai') ? 'app-side-link is-active' : 'app-side-link' }}">
                <span class="app-side-dot"></span>
                AI Lab
            </a>
            <a href="{{ route('monitor') }}" wire:navigate class="{{ request()->routeIs('monitor') ? 'app-side-link is-active' : 'app-side-link' }}">
                <span class="app-side-dot"></span>
                Monitor
            </a>
            <a href="{{ route('profile') }}" wire:navigate class="{{ request()->routeIs('profile') ? 'app-side-link is-active' : 'app-side-link' }}">
                <span class="app-side-dot"></span>
                Profile
            </a>
        </nav>

        <div class="app-sidebar-user">
        </div>

        <div class="app-sidebar-bottom">
            <div class="app-sidebar-account">
                <span class="app-sidebar-avatar" aria-hidden="true">
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="{{ $displayName }}">
                    @else
                        {{ $avatarInitials }}
                    @endif
                </span>
                <div class="app-sidebar-account-meta">
                    <p class="app-sidebar-user-name">{{ $displayName }}</p>
                    <p class="app-sidebar-user-email">{{ $displayEmail }}</p>
                </div>
            </div>
            <button wire:click="logout" type="button" class="app-side-logout">Log Out</button>
        </div>
    </aside>

    <nav class="app-mobile-nav mobile-only">
        <a href="{{ route('dashboard') }}" wire:navigate class="app-mobile-brand">
            <span class="app-mobile-brand-icon">
                <x-application-logo class="app-mobile-brand-logo" />
            </span>
            <span class="app-mobile-brand-copy">
                <span class="app-mobile-brand-title font-head">GrowSense AI</span>
                <span class="app-mobile-brand-sub">Hydroponic Workspace</span>
            </span>
        </a>

        <button
            @click="open = !open"
            type="button"
            class="app-mobile-toggle"
            :aria-expanded="open.toString()"
            aria-controls="app-mobile-menu"
            aria-label="Toggle navigation menu"
        >
            <span class="app-mobile-toggle-box" aria-hidden="true">
                <span class="app-mobile-toggle-line" :class="{ 'is-open-top': open }"></span>
                <span class="app-mobile-toggle-line" :class="{ 'is-open-mid': open }"></span>
                <span class="app-mobile-toggle-line" :class="{ 'is-open-bot': open }"></span>
            </span>
        </button>
    </nav>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-180"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="app-mobile-backdrop mobile-only"
        style="display: none;"
    ></div>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-220"
        x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 -translate-y-2 scale-95"
        id="app-mobile-menu"
        class="app-mobile-drawer mobile-only"
        style="display: none;"
    >
        <div class="app-mobile-drawer-user">
            <div class="app-mobile-drawer-account">
                <span class="app-mobile-drawer-avatar" aria-hidden="true">
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="{{ $displayName }}">
                    @else
                        {{ $avatarInitials }}
                    @endif
                </span>
                <div>
                    <p class="app-mobile-drawer-name">{{ $displayName }}</p>
                    <p class="app-mobile-drawer-email">{{ $displayEmail }}</p>
                </div>
            </div>
        </div>

        <a href="{{ route('dashboard') }}" wire:navigate @click="open = false" class="{{ request()->routeIs('dashboard') ? 'app-mobile-side-link is-active' : 'app-mobile-side-link' }}">
            <span class="app-mobile-side-link-main">
                <span class="app-mobile-side-dot"></span>
                Dashboard
            </span>
            <span class="app-mobile-side-arrow" aria-hidden="true">&#8250;</span>
        </a>
        <a href="{{ route('ai') }}" wire:navigate @click="open = false" class="{{ request()->routeIs('ai') ? 'app-mobile-side-link is-active' : 'app-mobile-side-link' }}">
            <span class="app-mobile-side-link-main">
                <span class="app-mobile-side-dot"></span>
                AI Lab
            </span>
            <span class="app-mobile-side-arrow" aria-hidden="true">&#8250;</span>
        </a>
        <a href="{{ route('monitor') }}" wire:navigate @click="open = false" class="{{ request()->routeIs('monitor') ? 'app-mobile-side-link is-active' : 'app-mobile-side-link' }}">
            <span class="app-mobile-side-link-main">
                <span class="app-mobile-side-dot"></span>
                Monitor
            </span>
            <span class="app-mobile-side-arrow" aria-hidden="true">&#8250;</span>
        </a>
        <a href="{{ route('profile') }}" wire:navigate @click="open = false" class="{{ request()->routeIs('profile') ? 'app-mobile-side-link is-active' : 'app-mobile-side-link' }}">
            <span class="app-mobile-side-link-main">
                <span class="app-mobile-side-dot"></span>
                Profile
            </span>
            <span class="app-mobile-side-arrow" aria-hidden="true">&#8250;</span>
        </a>

        <button wire:click="logout" @click="open = false" type="button" class="app-mobile-side-logout">Log Out</button>
    </div>
</div>
