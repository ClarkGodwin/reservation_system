<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import { getInitials } from '@/composables/useInitials';
import { User } from '@/types';
import { DEFAULT_AVATAR } from '@/types/constants';
import { Service } from '@/types/service';


defineProps<{
    services: Service[]
    client: User
}>()

</script>

<template>
    <section class="w-client-services-card-grid mx-auto grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 justify-items-center gap-10 my-client-services-card-grid-my">
        <section v-for="service in services" :key="service.id" class="h-full">
            <article v-if="service.creator"
                class="w-client-services-card  h-full flex flex-col overflow-hidden  rounded-2xl border border-surface-400 dark:border-dark-surface-400 bg-surface-100 dark:bg-transparent text-zinc-900 pb-client-services-card-pb">
                <div class="relative h-17 bg-dark-surface-400">
                    <img :src="service.creator.avatar ? service.creator.avatar : DEFAULT_AVATAR"
                        :alt="getInitials(service.creator.name)"
                        class="absolute left-1/2 top-full grid size-14 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full border-4 border-white dark:border-black bg-dark-surface-400 dark:bg-surface-400 text-sm font-bold text-white dark:text-black">
                </div>

                <div class="flex flex-1 flex-col items-center px-4 pb-5 pt-10 text-center dark:text-surface-100">
                    <h2 class="font-semibold line-clamp-2 h-12">{{ service.name }}</h2>

                    <div class="mt-1 flex flex-wrap items-center justify-center gap-2 text-sm text-zinc-600 dark:text-surface-400">
                        <span>{{ service.creator.name }}</span>
                        <span class="rounded-full bg-zinc-100 dark:bg-dark-surface-300 dark:text-surface-300 px-2 py-0.5 text-xs">
                            ★ 4.8/5
                        </span>
                    </div>

                    <div class="mt-1 flex items-center gap-2 text-sm">
                        <span aria-label="4 out of 5 stars" class="tracking-tight">
                            <span class="text-orange-500">★★★★</span><span class="text-zinc-300">★</span>
                        </span>
                        <a href="#" class="text-dark-surface-200 dark:text-surface-200 font-semibold underline hover:no-underline">See 32
                            reviews</a>
                    </div>

                    <p class="mt-2 text-2xl font-bold">€30</p>

                    <p class="mt-1 text-xs font-medium text-green-700">
                        <span aria-hidden="true">●</span> 45 min
                    </p>

                </div>

                <Button class="w-36.25 mx-auto bg-dark-surface-400 hover:bg-dark-surface-400 dark:text-white hover:cursor-pointer rounded-xl font-bold">
                    Book Now
                </Button>
            </article>
        </section>
    </section>
</template>
