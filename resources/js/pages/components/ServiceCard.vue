<script setup lang="ts"></script>

<template>
    <article class="w-48 overflow-hidden rounded-xl border border-zinc-200 bg-white text-zinc-900 shadow-sm">
        <div class="h-1.5 bg-indigo-600"></div>

        <div class="flex flex-col gap-3 p-4">
            <header class="flex items-center justify-between gap-2">
                <h2 class="truncate text-sm font-semibold">Haircut</h2>
                <span class="shrink-0 rounded-full bg-green-100 px-2 py-0.5 text-[10px] font-semibold text-green-700">
                    45 min
                </span>
            </header>

            <p class="flex items-baseline gap-1">
                <strong class="text-2xl font-bold">€30</strong>
                <!-- <span class="text-xs text-zinc-600">/ 45 min</span> -->
            </p>

            <p class="text-xs text-zinc-600">12 bookings this week</p>

            <button
                type="button"
                class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-xs font-medium transition-colors hover:bg-zinc-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
            >
                Edit service
            </button>
        </div>
    </article>
</template>
