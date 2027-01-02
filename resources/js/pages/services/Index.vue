<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { create, index } from '@/routes/service';
import { User, UserRoleEnum } from '@/types';
import { ServicesPaginated } from '@/types/service';
import { Head, Link } from '@inertiajs/vue3';
import Pagination from '../components/Pagination.vue';
import VendorServicesList from '../components/VendorServicesList.vue';
import ClientServicesCard from '../components/ClientServicesCard.vue';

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


    <!-- Display for the clients -->
    <template v-if="auth.user.role == UserRoleEnum.Client">
        <section class="min-h-[90%]" v-if="services.data.length == 0">
            <div class="w-fit mx-auto flex flex-col justify-center items-center gap-no-service min-h-[90%] text-no-service">
                <div>
                    There's no service available yet
                </div>
            </div>
        </section>

        <section v-else class="mb-10">
            <ClientServicesCard :services="services.data" :client="auth.user"/>
            <Pagination :pagination-links="services.links" />
        </section>
    </template>


    <!-- Display for the vendors -->
    <template v-else-if="auth.user.role == UserRoleEnum.Vendor">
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

        <section v-else class="my-service-margin">
            <VendorServicesList :services="services.data" :client="auth.user"/>
            <Pagination :pagination-links="services.links" />
        </section>

    </template>

</template>
