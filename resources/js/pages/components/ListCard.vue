<script setup lang="ts"></script>

<template>
    <article
        class="w-full rounded-xl border border-zinc-200 border-l-4 border-l-emerald-600 bg-white p-4 text-zinc-900 shadow-sm"
    >
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <!-- Service name and details -->
            <div class="min-w-0">
                <h2 class="truncate text-sm font-semibold">Haircut</h2>
                <p class="text-sm text-zinc-600">€30 · 45 min</p>
            </div>

            <!-- Booking stats -->
            <div class="text-sm sm:min-w-40">
                <p class="font-semibold">16 bookings</p>
                <p class="text-zinc-600">this week · €480</p>
            </div>

            <!-- Status and actions -->
            <div class="flex items-center gap-2 sm:ml-auto">
                <span class="mr-2 whitespace-nowrap text-sm font-semibold text-emerald-700">
                    <span aria-hidden="true">●</span> Active
                </span>

                <button
                    type="button"
                    class="rounded-lg border border-zinc-300 px-3 py-2 text-sm font-medium hover:bg-zinc-50"
                >
                    Edit
                </button>

                <button
                    type="button"
                    aria-label="Delete Haircut"
                    class="rounded-lg border border-zinc-300 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50"
                >
                    ×
                </button>
            </div>
        </div>
    </article>
</template>
