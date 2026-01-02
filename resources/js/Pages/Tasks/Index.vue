<template>
    <AppLayout>
        <Head title="Tasks" />

        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Tasks</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Track what needs attention, what is in progress, and what is done.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <Link
                    href="/tasks/board"
                    class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:border-slate-400"
                >
                    View board
                </Link>
                <Link
                    href="/tasks/create"
                    class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
                >
                    Create task
                </Link>
            </div>
        </div>

        <div
            v-if="selectedIds.length"
            class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm"
        >
            <div class="flex items-center gap-2 text-slate-700">
                <span class="font-medium">{{ selectedIds.length }}</span>
                selected
                <button type="button" class="text-slate-500 hover:text-slate-900" @click="clearSelection">
                    Clear
                </button>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    class="rounded-md border border-rose-200 px-3 py-1 text-xs font-medium text-rose-600 hover:border-rose-300"
                    @click="bulkDelete"
                >
                    Delete
                </button>
                <div class="flex items-center gap-2">
                    <select
                        v-model="bulkStatus"
                        class="rounded-md border border-slate-300 px-2 py-1 text-xs focus:border-slate-900 focus:outline-none"
                    >
                        <option value="">Status</option>
                        <option v-for="status in statuses" :key="status" :value="status">
                            {{ status }}
                        </option>
                    </select>
                    <button
                        type="button"
                        class="rounded-md border border-slate-300 px-3 py-1 text-xs font-medium text-slate-700 hover:border-slate-400"
                        @click="applyBulkStatus"
                    >
                        Apply
                    </button>
                </div>
                <div class="flex items-center gap-2">
                    <select
                        v-model="bulkPriority"
                        class="rounded-md border border-slate-300 px-2 py-1 text-xs focus:border-slate-900 focus:outline-none"
                    >
                        <option value="">Priority</option>
                        <option v-for="priority in priorities" :key="priority" :value="priority">
                            {{ priority }}
                        </option>
                    </select>
                    <button
                        type="button"
                        class="rounded-md border border-slate-300 px-3 py-1 text-xs font-medium text-slate-700 hover:border-slate-400"
                        @click="applyBulkPriority"
                    >
                        Apply
                    </button>
                </div>
            </div>
        </div>

        <div class="mb-6 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <form class="grid gap-4 md:grid-cols-6" @submit.prevent="applyFilters">
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium uppercase text-slate-500" for="q">Search</label>
                    <input
                        id="q"
                        v-model="filtersForm.q"
                        type="search"
                        placeholder="Title or details..."
                        class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                    />
                </div>

                <div>
                    <label class="block text-xs font-medium uppercase text-slate-500" for="status">Status</label>
                    <select
                        id="status"
                        v-model="filtersForm.status"
                        class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                        @change="applyFilters"
                    >
                        <option value="">All</option>
                        <option v-for="status in statuses" :key="status" :value="status">
                            {{ status }}
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium uppercase text-slate-500" for="priority">Priority</label>
                    <select
                        id="priority"
                        v-model="filtersForm.priority"
                        class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                        @change="applyFilters"
                    >
                        <option value="">All</option>
                        <option v-for="priority in priorities" :key="priority" :value="priority">
                            {{ priority }}
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium uppercase text-slate-500" for="tag_id">Tag</label>
                    <select
                        id="tag_id"
                        v-model="filtersForm.tag_id"
                        class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                        @change="applyFilters"
                    >
                        <option value="">All</option>
                        <option v-for="tag in tags" :key="tag.id" :value="tag.id">
                            {{ tag.name }}
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium uppercase text-slate-500" for="sort">Sort by</label>
                    <select
                        id="sort"
                        v-model="filtersForm.sort"
                        class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                        @change="applyFilters"
                    >
                        <option value="created_at">Created date</option>
                        <option value="due_date">Due date</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium uppercase text-slate-500" for="direction">Direction</label>
                    <select
                        id="direction"
                        v-model="filtersForm.direction"
                        class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                        @change="applyFilters"
                    >
                        <option value="desc">Desc</option>
                        <option value="asc">Asc</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium uppercase text-slate-500" for="per_page">Per page</label>
                    <select
                        id="per_page"
                        v-model="filtersForm.per_page"
                        class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                        @change="applyFilters"
                    >
                        <option :value="10">10</option>
                        <option :value="15">15</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 md:col-span-2">
                    <input
                        id="overdue"
                        v-model="filtersForm.overdue"
                        type="checkbox"
                        class="h-4 w-4 rounded border-slate-300 text-slate-900"
                        @change="applyFilters"
                    />
                    <label class="text-sm text-slate-600" for="overdue">Overdue only</label>
                </div>

                <div class="flex items-end gap-2 md:col-span-6">
                    <button
                        type="submit"
                        class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800"
                    >
                        Apply
                    </button>
                    <button
                        type="button"
                        class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:border-slate-400"
                        @click="resetFilters"
                    >
                        Reset
                    </button>
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-medium">
                                <label class="flex items-center gap-2 text-[11px] font-medium uppercase text-slate-400">
                                    <input
                                        type="checkbox"
                                        class="h-4 w-4 rounded border-slate-300 text-slate-900"
                                        :checked="allSelected"
                                        @change="toggleSelectAll"
                                    />
                                    Select all (page)
                                </label>
                            </th>
                            <th class="px-4 py-3 font-medium">Title</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium">Priority</th>
                            <th class="px-4 py-3 font-medium">Due</th>
                            <th class="px-4 py-3 font-medium">Created</th>
                            <th class="px-4 py-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="task in tasks.data" :key="task.id" class="border-t border-slate-100">
                            <td class="px-4 py-3">
                                <input
                                    type="checkbox"
                                    class="h-4 w-4 rounded border-slate-300 text-slate-900"
                                    v-model="selectedIds"
                                    :value="task.id"
                                />
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-900">{{ task.title }}</div>
                                <div v-if="task.details" class="text-xs text-slate-500">
                                    {{ task.details }}
                                </div>
                                <div v-if="task.tags?.length" class="mt-2 flex flex-wrap gap-1">
                                    <span
                                        v-for="tag in task.tags"
                                        :key="tag.id"
                                        class="rounded-full px-2 py-0.5 text-[11px] font-medium text-white"
                                        :style="{ backgroundColor: tag.color }"
                                    >
                                        {{ tag.name }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span :class="statusBadge(task.status)">{{ task.status }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <span :class="priorityBadge(task.priority)">{{ task.priority }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span>{{ formatDate(task.due_date) }}</span>
                                    <span
                                        v-if="task.is_overdue"
                                        class="rounded-full bg-rose-100 px-2 py-0.5 text-xs font-medium text-rose-700"
                                    >
                                        Overdue
                                    </span>
                                    <span
                                        v-else-if="task.is_due_today"
                                        class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-700"
                                    >
                                        Due today
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ formatDate(task.created_at) }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link
                                        :href="`/tasks/${task.id}/edit`"
                                        class="rounded-md border border-slate-300 px-3 py-1 text-xs font-medium text-slate-700 hover:border-slate-400"
                                    >
                                        Edit
                                    </Link>
                                    <button
                                        type="button"
                                        class="rounded-md border border-rose-200 px-3 py-1 text-xs font-medium text-rose-600 hover:border-rose-300"
                                        @click="destroyTask(task)"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="tasks.data.length === 0">
                            <td class="px-4 py-6 text-center text-sm text-slate-500" colspan="7">
                                No tasks match your filters.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="tasks.links.length > 3" class="flex flex-wrap items-center gap-2 border-t border-slate-100 px-4 py-3">
                <component
                    :is="link.url ? Link : 'span'"
                    v-for="link in tasks.links"
                    :key="link.label"
                    :href="link.url || undefined"
                    class="rounded-md px-3 py-1 text-xs font-medium"
                    :class="linkClasses(link)"
                    v-html="link.label"
                ></component>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AppLayout from '../../Layouts/AppLayout.vue';

const props = defineProps({
    tasks: {
        type: Object,
        required: true,
    },
    filters: {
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

const filtersForm = useForm({
    q: props.filters.q ?? '',
    status: props.filters.status ?? '',
    priority: props.filters.priority ?? '',
    tag_id: props.filters.tag_id ?? '',
    overdue: Boolean(props.filters.overdue),
    sort: props.filters.sort ?? 'created_at',
    direction: props.filters.direction ?? 'desc',
    per_page: props.filters.per_page ?? 10,
});

const selectedIds = ref([]);
const bulkStatus = ref('');
const bulkPriority = ref('');

const pageIds = computed(() => props.tasks.data.map((task) => task.id));
const allSelected = computed(
    () => pageIds.value.length > 0 && pageIds.value.every((id) => selectedIds.value.includes(id))
);

const toggleSelectAll = (event) => {
    selectedIds.value = event.target.checked ? [...pageIds.value] : [];
};

const clearSelection = () => {
    selectedIds.value = [];
};

watch(
    () => pageIds.value.join(','),
    () => {
        selectedIds.value = [];
    }
);

const applyFilters = () => {
    filtersForm.get('/tasks', {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const resetFilters = () => {
    filtersForm.q = '';
    filtersForm.status = '';
    filtersForm.priority = '';
    filtersForm.tag_id = '';
    filtersForm.overdue = false;
    filtersForm.sort = 'created_at';
    filtersForm.direction = 'desc';
    filtersForm.per_page = 10;
    applyFilters();
};

const destroyTask = (task) => {
    if (confirm('Delete this task?')) {
        router.delete(`/tasks/${task.id}`);
    }
};

const bulkDelete = () => {
    if (!selectedIds.value.length) {
        return;
    }

    if (confirm('Delete selected tasks?')) {
        router.delete('/tasks/bulk', {
            data: { ids: selectedIds.value },
            preserveScroll: true,
            onSuccess: clearSelection,
        });
    }
};

const applyBulkStatus = () => {
    if (!selectedIds.value.length || !bulkStatus.value) {
        return;
    }

    router.patch(
        '/tasks/bulk/status',
        { ids: selectedIds.value, status: bulkStatus.value },
        {
            preserveScroll: true,
            onSuccess: () => {
                bulkStatus.value = '';
                clearSelection();
            },
        }
    );
};

const applyBulkPriority = () => {
    if (!selectedIds.value.length || !bulkPriority.value) {
        return;
    }

    router.patch(
        '/tasks/bulk/priority',
        { ids: selectedIds.value, priority: bulkPriority.value },
        {
            preserveScroll: true,
            onSuccess: () => {
                bulkPriority.value = '';
                clearSelection();
            },
        }
    );
};

const formatDate = (value) => {
    if (!value) {
        return '-';
    }

    return new Date(value).toLocaleDateString();
};

const statusBadge = (status) => {
    const map = {
        todo: 'rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700',
        doing: 'rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800',
        done: 'rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-800',
    };

    return map[status] || map.todo;
};

const priorityBadge = (priority) => {
    const map = {
        low: 'rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700',
        medium: 'rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800',
        high: 'rounded-full bg-rose-100 px-3 py-1 text-xs font-medium text-rose-800',
    };

    return map[priority] || map.medium;
};

const linkClasses = (link) => {
    if (!link.url) {
        return 'cursor-not-allowed border border-transparent text-slate-300 pointer-events-none';
    }

    return link.active
        ? 'bg-slate-900 text-white'
        : 'border border-slate-200 text-slate-600 hover:border-slate-300';
};
</script>
