<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import { create } from '@/routes/service';
import { User } from '@/types';
import { Service } from '@/types/service';
import { Link } from '@inertiajs/vue3';
import { PencilIcon, Plus, Trash } from '@lucide/vue';

function truncateText(text: string, numberOfCharacters :number = 10): string {
    return text.length > numberOfCharacters ? `${text.slice(0, numberOfCharacters)}...` : text;
}

function formatDuration(minutes: number): string {
    if (minutes < 60) {
        return `${minutes} min`;
    }

    const hours = Math.floor(minutes / 60);
    const remainingMinutes = minutes % 60;

    return remainingMinutes === 0
        ? `${hours} h`
        : `${hours} h ${remainingMinutes} min`;
}

defineProps<{
    services: Service[]
    client: User
}>()


</script>

<template>

    <section class="w-[90%] mx-auto mb-service-margin flex justify-end">
        <Link :href="create()">
            <!-- <Button class="hover:cursor-pointer text-surface-100 dark:text-dark-surface-100">
                +
            </Button> -->
            <Plus class="size-vendor-services-list-add-service-button bg-dark-surface-300 text-surface-100 p-vendor-services-list-add-service-p rounded-[6px]"/>
        </Link>
    </section>

    <section class="flex flex-col gap-vendor-services-list-flex-gap">
        <article v-for="service in services" :key="service.id"
            class="w-[93%] sm:w-[90%] mx-auto rounded-xl border border-zinc-200 dark:border-dark-surface-400 border-l-4 border-l-emerald-600 dark:border-l-emerald-400 bg-white dark:bg-transparent py-4 px-vendor-services-list text-zinc-900 shadow-sm">
            <div class="flex flex-row text-vendor-services-list  items-center justify-between">
                <div class="flex gap-vendor-services-list-gap-left-side">
                    <!-- Service name and details -->
                    <div class="min-w-0">
                        <h2 class="sm:hidden truncate font-semibold dark:text-white">{{ truncateText(service.name) }}</h2>
                        <h2 class="hidden sm:inline truncate font-semibold dark:text-white">{{ truncateText(service.name, 35) }}</h2>
                        <p class="text-zinc-600 dark:text-surface-400">€{{ service.price_per_session}} · {{ formatDuration(service.session_duration_minutes) }}</p>
                    </div>

                    <!-- Booking stats -->
                    <div class="">
                        <p class="font-semibold dark:text-white">16 bookings</p>
                        <p class="text-zinc-600 dark:text-surface-400">this week · €480</p>
                    </div>

                </div>

                <!-- Status and actions -->
                <div class="flex items-center gap-vendor-services-list-gap-right-side">
                    <span class="whitespace-nowrap font-semibold"
                    :class="[service.is_active? ' text-emerald-700 dark:text-emerald-400' : 'text-gray-400 dark:text-gray-500']"
                    >
                        <span aria-hidden="true">●</span> {{ service.is_active? 'Active' : 'Inactive' }}
                    </span>

                    <PencilIcon class="size-vendor-services-list-icons text-yellow-500 dark:text-yellow-400" />

                    <Trash class="size-vendor-services-list-icons text-red-500 dark:text-red-400" />

                </div>
            </div>
        </article>
    </section>
</template>
