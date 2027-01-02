<script setup lang="ts">
import { index, store } from '@/routes/service';
import { User } from '@/types';
import { Head } from '@inertiajs/vue3';
import Form from '../components/Form.vue';
import { getServiceFormInputItem } from '@/composables/useServiceFormInput';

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
    <Head title="Create a service"/>
    <Form formTitle="Create a service" :action="store()" :input-items="getServiceFormInputItem()" submit-text="Create"/>
</template>
