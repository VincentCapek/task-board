<template>
    <AppLayout>
        <Head title="Edit Task" />

        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-slate-900">Edit task</h1>
            <p class="mt-1 text-sm text-slate-600">Update details for this task.</p>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <TaskForm
                :form="form"
                :statuses="statuses"
                :priorities="priorities"
                :tags="tags"
                submit-label="Save changes"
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
    task: {
        type: Object,
        required: true,
    },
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
    title: props.task.title,
    details: props.task.details ?? '',
    status: props.task.status,
    priority: props.task.priority,
    due_date: props.task.due_date ? props.task.due_date.slice(0, 10) : '',
    tag_ids: props.task.tags?.map((tag) => tag.id) ?? [],
    new_tags: [],
});

const submit = () => {
    form.put(`/tasks/${props.task.id}`);
};
</script>
