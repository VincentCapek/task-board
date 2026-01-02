<template>
    <AppLayout>

        <Head title="Board" />

        <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Board</h1>
                <p class="mt-1 text-sm text-slate-600">Move tasks across columns to update status.</p>
            </div>
            <div class="flex items-center gap-2">
                <Link href="/tasks"
                    class="rounded-md border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:border-slate-400">
                    Back to list
                </Link>
                <Link href="/tasks/create"
                    class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                    Create task
                </Link>
            </div>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <section v-for="status in statuses" :key="status" class="rounded-lg border border-slate-200 bg-white"
                @dragover.prevent @drop="onDrop(status)">
                <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                    <h2 class="text-sm font-semibold uppercase text-slate-500">
                        {{ statusLabel(status) }}
                    </h2>
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600">
                        {{ columns[status]?.length || 0 }}
                    </span>
                </div>
                <div class="space-y-3 p-4">
                    <TransitionGroup name="task" tag="div" class="space-y-3" move-class="task-move">
                        <article v-for="task in columns[status]" :key="task.id"
                            class="task-card rounded-lg border border-slate-200 bg-white p-3 shadow-sm" draggable="true"
                            @dragstart="onDragStart(task, status)" @dragend="onDragEnd" :class="{
                                'opacity-60 scale-[0.98]': draggingId === task.id,
                                'ring-2 ring-slate-200': droppedId === task.id,
                            }">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-sm font-semibold text-slate-900">{{ task.title }}</h3>
                                    <p v-if="task.details" class="mt-1 text-xs text-slate-500">
                                        {{ task.details }}
                                    </p>
                                </div>
                                <span :class="priorityBadge(task.priority)">{{ task.priority }}</span>
                            </div>

                            <div v-if="task.tags?.length" class="mt-3 flex flex-wrap gap-1">
                                <span v-for="tag in task.tags" :key="tag.id"
                                    class="rounded-full px-2 py-0.5 text-[11px] font-medium text-white"
                                    :style="{ backgroundColor: tag.color }">
                                    {{ tag.name }}
                                </span>
                            </div>

                            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-600">
                                <span>Due: {{ formatDate(task.due_date) }}</span>
                                <span v-if="task.is_overdue"
                                    class="rounded-full bg-rose-100 px-2 py-0.5 text-[11px] font-medium text-rose-700">
                                    Overdue
                                </span>
                                <span v-else-if="task.is_due_today"
                                    class="rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-medium text-amber-700">
                                    Due today
                                </span>
                            </div>

                            <div class="mt-3 flex items-center gap-2 text-xs">
                                <Link :href="`/tasks/${task.id}/edit`"
                                    class="rounded-md border border-slate-300 px-2 py-1 font-medium text-slate-700 hover:border-slate-400">
                                    Edit
                                </Link>
                            </div>
                        </article>
                    </TransitionGroup>

                    <div v-if="columns[status]?.length === 0"
                        class="rounded-md border border-dashed border-slate-200 px-3 py-4 text-center text-xs text-slate-500">
                        Drop tasks here.
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';

type Status = 'todo' | 'doing' | 'done';
type Priority = 'low' | 'medium' | 'high';

type Tag = {
    id: number;
    name: string;
    color: string; // ex: "#ff00aa"
};

type Task = {
    id: number;
    title: string;
    details?: string | null;
    status: Status;
    priority: Priority;
    due_date?: string | null; // ISO date string (YYYY-MM-DD)
    is_overdue?: boolean;
    is_due_today?: boolean;
    tags?: Tag[];
};

type Columns = Record<Status, Task[]>;

const props = defineProps<{
    columns: Columns;
    statuses: Status[];
}>();

function cloneColumns<T>(value: T): T {
    // safe enough for plain JSON-ish objects
    return JSON.parse(JSON.stringify(value)) as T;
}

const columns = ref<Columns>(cloneColumns(props.columns));

const dragging = ref<{ taskId: number; fromStatus: Status } | null>(null);
const draggingId = ref<number | null>(null);
const droppedId = ref<number | null>(null);

function markDropped(taskId: number) {
    droppedId.value = taskId;
    window.setTimeout(() => {
        if (droppedId.value === taskId) droppedId.value = null;
    }, 250);
}

watch(
    () => props.columns,
    (value) => {
        columns.value = cloneColumns(value);
    },
    { deep: true }
);

function onDragStart(task: Task, status: Status) {
    draggingId.value = task.id;
    dragging.value = { taskId: task.id, fromStatus: status };
}

function onDragEnd() {
    dragging.value = null;
    draggingId.value = null;
}

function onDrop(targetStatus: Status) {
    if (!dragging.value) return;

    const { taskId, fromStatus } = dragging.value;
    if (fromStatus === targetStatus) {
        dragging.value = null;
        return;
    }

    const previous = cloneColumns(columns.value);

    const source = columns.value[fromStatus] ?? [];
    const target = columns.value[targetStatus] ?? [];

    const index = source.findIndex((t) => t.id === taskId);
    if (index === -1) {
        dragging.value = null;
        return;
    }

    const [task] = source.splice(index, 1);
    task.status = targetStatus;
    target.unshift(task);

    markDropped(taskId);

    router.patch(
        `/tasks/${taskId}/status`,
        { status: targetStatus },
        {
            preserveScroll: true,
            preserveState: true,
            onError: () => {
                columns.value = previous;
                dragging.value = null;
            },
            onSuccess: () => {
                dragging.value = null;
            },
        }
    );
}

function statusLabel(status: Status): string {
    const map: Record<Status, string> = {
        todo: 'To do',
        doing: 'Doing',
        done: 'Done',
    };
    return map[status];
}

function priorityBadge(priority: Priority): string {
    const map: Record<Priority, string> = {
        low: 'rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-700',
        medium: 'rounded-full bg-blue-100 px-2 py-0.5 text-[11px] font-medium text-blue-800',
        high: 'rounded-full bg-rose-100 px-2 py-0.5 text-[11px] font-medium text-rose-800',
    };
    return map[priority];
}

function formatDate(value?: string | null): string {
    if (!value) return '-';
    return new Date(value).toLocaleDateString();
}
</script>

<style scoped>
.task-enter-active,
.task-leave-active {
    transition: opacity 180ms ease, transform 180ms ease;
}

.task-enter-from {
    opacity: 0;
    transform: translateY(8px) scale(0.98);
}

.task-leave-to {
    opacity: 0;
    transform: translateY(-8px) scale(0.98);
}

/* Animation "move" (FLIP) quand les éléments se réorganisent */
.task-move {
    transition: transform 180ms ease;
}

/* Bonus : une petite transition permanente sur la carte */
.task-card {
    transition: transform 120ms ease, box-shadow 120ms ease, opacity 120ms ease;
}

/* Bonus : petit highlight après drop */
@keyframes dropPulse {
    0% {
        transform: scale(1)
    }

    40% {
        transform: scale(1.05)
    }

    100% {
        transform: scale(1)
    }
}

.ring-2.ring-slate-200 {
    animation: dropPulse 220ms ease;
}
</style>