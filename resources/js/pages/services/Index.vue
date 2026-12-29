<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { create, index } from '@/routes/service';
import { User } from '@/types';
import { ServicesPaginated } from '@/types/service';
import { Head, Link } from '@inertiajs/vue3';
import ServiceCard from '../components/ServiceCard.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Services',
                href: index(),
            },
        ],
    },
});

const props = defineProps<{
    auth: {
        user: User
    }
    services: ServicesPaginated
}>()

</script>

<template>

    <Head title="Services" />

    <section class="min-h-[90%]" v-if="services.data.length == 0">
        <div class="w-fit mx-auto flex flex-col justify-center items-center gap-no-service min-h-[90%] text-no-service">
            <div>
                It seems like you've never created a service
            </div>
            <Link :href="create()">
                <Button class="w-fit hover:cursor-pointer text-no-service text-surface-100 dark:text-dark-surface-100">
                    Create a service
                </Button>
            </Link>
        </div>
    </section>

    <section v-else>
        <!-- {{ services.data.length }} -->
        <ServiceCard />
    </section>
</template>
