<script setup lang="ts">
import { PencilIcon, Trash } from '@lucide/vue';

</script>

<script setup lang="ts"></script>

<template>
    <article
        class="w-[90%] mx-auto rounded-xl border border-zinc-200 border-l-4 border-l-emerald-600 bg-white p-list-card text-zinc-900 shadow-sm"
    >
        <div class="flex flex-row gap-4 text-list-card  items-center justify-between">
            <!-- Service name and details -->
            <div class="min-w-0">
                <h2 class="truncate font-semibold">Haircut</h2>
                <p class="text-zinc-600">€30 · 45 min</p>
            </div>

            <!-- Booking stats -->
            <div class="">
                <p class="font-semibold">16 bookings</p>
                <p class="text-zinc-600">this week · €480</p>
            </div>

            <!-- Status and actions -->
            <div class="flex items-center gap-2 sm:ml-auto">
                <span class="mr-2 whitespace-nowrap font-semibold text-emerald-700">
                    <span aria-hidden="true">●</span> Active
                </span>

                <PencilIcon class="size-list-card-icons text-yellow-600"/>

                <Trash class="size-list-card-icons text-red-600"/>

            </div>
        </div>
    </article>
</template>
