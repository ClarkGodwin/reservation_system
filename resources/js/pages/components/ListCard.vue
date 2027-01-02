<script setup lang="ts">
import { User } from '@/types';
import { Service } from '@/types/service';
import { PencilIcon, Trash } from '@lucide/vue';

defineProps<{
    services: Service[]
    client: User
}>()


</script>

<template>
    <section class="flex flex-col gap-list-card-flex-gap">
        <article v-for="service in services" :key="service.id"
            class="w-[93%] sm:w-[90%] mx-auto rounded-xl border border-zinc-200 dark:border-dark-surface-400 border-l-4 border-l-emerald-600 dark:border-l-emerald-400 bg-white dark:bg-transparent py-4 px-list-card text-zinc-900 shadow-sm"
        >
            <div class="flex flex-row text-list-card  items-center justify-between">
                <div class="flex gap-list-card-gap-left-side">
                    <!-- Service name and details -->
                    <div class="min-w-0">
                        <h2 class="truncate font-semibold dark:text-white">Haircut</h2>
                        <p class="text-zinc-600 dark:text-surface-400">€30 · 45 min</p>
                    </div>

                    <!-- Booking stats -->
                    <div class="">
                        <p class="font-semibold dark:text-white">16 bookings</p>
                        <p class="text-zinc-600 dark:text-surface-400">this week · €480</p>
                    </div>

                </div>

                <!-- Status and actions -->
                <div class="flex items-center gap-list-card-gap-right-side">
                    <span class="whitespace-nowrap font-semibold text-emerald-700 dark:text-emerald-400">
                        <span aria-hidden="true">●</span> Active
                    </span>

                    <PencilIcon class="size-list-card-icons text-yellow-700 dark:text-yellow-400"/>

                    <Trash class="size-list-card-icons text-red-700 dark:text-red-400"/>

                </div>
            </div>
        </article>
    </section>
</template>
