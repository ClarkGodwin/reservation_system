<script setup lang="ts">
import { index } from '@/routes/service';
import { User } from '@/types';
import { Head } from '@inertiajs/vue3';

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
        user : User
    }
}>()

</script>

<template>

    <Head title="Services" />
</template>
