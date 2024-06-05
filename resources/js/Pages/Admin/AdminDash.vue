<script setup>
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import { Head, Link, router, useForm } from '@inertiajs/vue3';
</script>
<template>
    <Head title="Admin" />
    <AuthenticatedLayout>
        <div>
            Hello World
        </div>
    </AuthenticatedLayout>
</template>
