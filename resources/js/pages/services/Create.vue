<script setup lang="ts">
import { index, store } from '@/routes/service';
import { User } from '@/types';
import { InputItem } from '@/types/input';
import { Head } from '@inertiajs/vue3';
import Form from '../components/Form.vue';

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

const items : InputItem[] = [
    {
        id: 1,
        label: 'test',
        type: {
            kind: 'InputType',
            type: 'text',
        },
        name: 'type'
    }
]

</script>

<template>
    <Head title="Create a service"/>
    <Form formTitle="Create an article" :action="store()" :input-items="items"/>
</template>
