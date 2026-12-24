<script setup lang="ts">
import { index } from '@/routes/service';
import { User } from '@/types';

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
}>()
</script>

<template>
    create
</template>
