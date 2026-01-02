<template>
    <AppLayout>
        <Head title="Create Task" />

        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-slate-900">Create task</h1>
            <p class="mt-1 text-sm text-slate-600">Add a new task to your board.</p>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <TaskForm
                :form="form"
                :statuses="statuses"
                :priorities="priorities"
                :tags="tags"
                submit-label="Create"
                @submit="submit"
            />
        </div>
    </AppLayout>
</template>

<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';
import TaskForm from '../../Components/TaskForm.vue';

const props = defineProps({
    statuses: {
        type: Array,
        required: true,
    },
    priorities: {
        type: Array,
        required: true,
    },
    tags: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    title: '',
    details: '',
    status: props.statuses[0] ?? 'todo',
    priority: props.priorities[1] ?? 'medium',
    due_date: '',
    tag_ids: [],
    new_tags: [],
});

const submit = () => {
    form.post('/tasks');
};
</script>
