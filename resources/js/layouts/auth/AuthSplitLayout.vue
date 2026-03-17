<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { home } from '@/routes';

const page = usePage();
const name = page.props.name;

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="grid min-h-dvh lg:grid-cols-2">
        <!-- Left Panel - Branding -->
        <div class="relative hidden flex-col overflow-hidden lg:flex">
            <!-- Gradient background -->
            <div
                class="absolute inset-0 bg-gradient-to-br from-emerald-900 via-zinc-900 to-zinc-950"
            />

            <!-- Dot grid pattern -->
            <div
                class="absolute inset-0 opacity-[0.07]"
                style="
                    background-image: radial-gradient(circle, #fff 1px, transparent 1px);
                    background-size: 28px 28px;
                "
            />

            <!-- Glow orb -->
            <div
                class="absolute -top-32 -left-32 h-96 w-96 rounded-full bg-emerald-500/20 blur-3xl"
            />
            <div
                class="absolute -right-16 bottom-1/3 h-64 w-64 rounded-full bg-emerald-400/10 blur-2xl"
            />

            <!-- Logo top-left -->
            <div class="relative z-10 p-10">
                <Link
                    :href="home()"
                    class="flex items-center gap-3 text-white"
                >
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500 shadow-lg shadow-emerald-500/30"
                    >
                        <AppLogoIcon class="size-6 fill-current text-white" />
                    </div>
                    <span class="text-xl font-bold tracking-tight">{{
                        name
                    }}</span>
                </Link>
            </div>

            <!-- Center branding -->
            <div class="relative z-10 flex flex-1 flex-col justify-center px-10">
                <div class="space-y-4">
                    <div
                        class="inline-flex items-center gap-2 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-400"
                    >
                        <span
                            class="h-1.5 w-1.5 rounded-full bg-emerald-400"
                        />
                        Sistem Manajemen Energi
                    </div>
                    <h2
                        class="text-4xl font-bold leading-tight text-white lg:text-5xl"
                    >
                        Kelola Energi<br />
                        <span class="text-emerald-400">Lebih Efisien</span>
                    </h2>
                    <p class="max-w-sm text-base leading-relaxed text-zinc-400">
                        Platform terintegrasi untuk monitoring, analisis, dan
                        optimasi konsumsi energi industri Anda secara
                        real-time.
                    </p>
                </div>

                <!-- Stats -->
                <div class="mt-12 grid grid-cols-3 gap-6">
                    <div class="space-y-1">
                        <p class="text-2xl font-bold text-white">500+</p>
                        <p class="text-xs text-zinc-500">Klien Aktif</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-2xl font-bold text-white">30%</p>
                        <p class="text-xs text-zinc-500">Hemat Energi</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-2xl font-bold text-white">99.9%</p>
                        <p class="text-xs text-zinc-500">Uptime</p>
                    </div>
                </div>
            </div>

            <!-- Bottom -->
            <div class="relative z-10 p-10">
                <p class="text-xs text-zinc-600">
                    © 2024 TES Energeek. All rights reserved.
                </p>
            </div>
        </div>

        <!-- Right Panel - Form -->
        <div class="flex items-center justify-center bg-background px-6 py-12">
            <div class="w-full max-w-sm">
                <!-- Mobile logo -->
                <div class="mb-8 flex flex-col items-center gap-3 lg:hidden">
                    <Link
                        :href="home()"
                        class="flex items-center gap-2"
                    >
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500"
                        >
                            <AppLogoIcon class="size-6 fill-current text-white" />
                        </div>
                        <span class="text-xl font-bold">{{ name }}</span>
                    </Link>
                </div>

                <!-- Title -->
                <div class="mb-8 space-y-1">
                    <h1 v-if="title" class="text-2xl font-bold tracking-tight">
                        {{ title }}
                    </h1>
                    <p
                        v-if="description"
                        class="text-sm text-muted-foreground"
                    >
                        {{ description }}
                    </p>
                </div>

                <slot />
            </div>
        </div>
    </div>
</template>
