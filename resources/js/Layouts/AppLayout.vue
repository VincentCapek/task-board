<template>
    <div class="min-h-screen bg-slate-50">
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-6 py-4">
                <div class="flex items-center gap-4">
                    <Link href="/tasks" class="text-lg font-semibold text-slate-900">Tasks</Link>
                    <nav class="flex items-center gap-3 text-sm text-slate-600">
                        <Link href="/tasks" class="hover:text-slate-900">List</Link>
                        <Link href="/tasks/board" class="hover:text-slate-900">Board</Link>
                    </nav>
                </div>
                <Link
                    href="/tasks/create"
                    class="rounded-md bg-slate-900 px-3 py-2 text-sm font-medium text-white hover:bg-slate-800"
                >
                    New Task
                </Link>
            </div>
        </header>

        <main class="mx-auto max-w-5xl px-6 py-8">
            <div
                v-if="flashSuccess"
                class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900"
            >
                {{ flashSuccess }}
            </div>
            <slot />
        </main>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success);
</script>
