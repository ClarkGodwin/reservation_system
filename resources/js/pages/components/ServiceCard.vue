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
    <section class="w-[1400px] mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
        <section v-for="service in services" :key="service.id" class="m-5">
            <article v-if="service.creator"
                class="w-full max-w-[22rem] overflow-hidden rounded-3xl border border-zinc-200 bg-surface-100 text-zinc-900 pb-[20px]">
                <div class="relative h-[4.25rem] bg-dark-surface-400">
                    <img :src="service.creator.avatar ? service.creator.avatar : DEFAULT_AVATAR" :alt="getInitials(service.creator.name)"
                        class="absolute left-1/2 top-full grid size-14 -translate-x-1/2 -translate-y-1/2 place-items-center rounded-full border-4 border-white bg-zinc-900 text-sm font-bold text-white">
                </div>

                <div class="flex flex-col items-center px-4 pb-5 pt-10 text-center">
                    <h2 class="font-semibold">{{ service.name }}</h2>

                    <div class="mt-1 flex flex-wrap items-center justify-center gap-2 text-sm text-zinc-600">
                        <span>{{ service.creator.name }}</span>
                        <span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs">
                            ★ 4.8/5
                        </span>
                    </div>

                    <div class="mt-1 flex items-center gap-2 text-sm">
                        <span aria-label="4 out of 5 stars" class="tracking-tight">
                            <span class="text-orange-500">★★★★</span><span class="text-zinc-300">★</span>
                        </span>
                        <a href="#" class="text-dark-surface-200 font-semibold underline hover:no-underline">See 32 reviews</a>
                    </div>

                    <p class="mt-2 text-2xl font-bold">€30</p>

                    <p class="mt-1 text-xs font-medium text-green-700">
                        <span aria-hidden="true">●</span> 45 min
                    </p>

                    <Button class="mt-[15px] bg-dark-surface-400 px-[50px] rounded-xl font-bold">
                        Book Now
                    </Button>
                </div>
            </article>
        </section>
    </section>
</template>
