<template>
    <form class="space-y-6" @submit.prevent="emit('submit')">
        <div>
            <label class="block text-sm font-medium text-slate-700" for="title">Title</label>
            <input
                id="title"
                v-model="form.title"
                type="text"
                class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
            />
            <p v-if="form.errors.title" class="mt-1 text-sm text-rose-600">{{ form.errors.title }}</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700" for="details">Details</label>
            <textarea
                id="details"
                v-model="form.details"
                rows="4"
                class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
            ></textarea>
            <p v-if="form.errors.details" class="mt-1 text-sm text-rose-600">{{ form.errors.details }}</p>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div>
                <label class="block text-sm font-medium text-slate-700" for="status">Status</label>
                <select
                    id="status"
                    v-model="form.status"
                    class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                >
                    <option v-for="status in statuses" :key="status" :value="status">
                        {{ status }}
                    </option>
                </select>
                <p v-if="form.errors.status" class="mt-1 text-sm text-rose-600">{{ form.errors.status }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700" for="priority">Priority</label>
                <select
                    id="priority"
                    v-model="form.priority"
                    class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                >
                    <option v-for="priority in priorities" :key="priority" :value="priority">
                        {{ priority }}
                    </option>
                </select>
                <p v-if="form.errors.priority" class="mt-1 text-sm text-rose-600">{{ form.errors.priority }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700" for="due_date">Due date</label>
                <input
                    id="due_date"
                    v-model="form.due_date"
                    type="date"
                    class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                />
                <p v-if="form.errors.due_date" class="mt-1 text-sm text-rose-600">{{ form.errors.due_date }}</p>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Tags</label>
            <div class="mt-2 flex flex-wrap gap-2">
                <label
                    v-for="tag in tags"
                    :key="tag.id"
                    class="flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1 text-xs font-medium text-slate-700"
                >
                    <input
                        type="checkbox"
                        class="h-3 w-3 rounded border-slate-300 text-slate-900"
                        v-model="form.tag_ids"
                        :value="tag.id"
                    />
                    <span
                        class="h-2 w-2 rounded-full"
                        :style="{ backgroundColor: tag.color }"
                    ></span>
                    {{ tag.name }}
                </label>
            </div>
            <p v-if="form.errors.tag_ids" class="mt-1 text-sm text-rose-600">{{ form.errors.tag_ids }}</p>
        </div>

        <div class="rounded-md border border-slate-200 bg-slate-50 p-4">
            <div class="flex flex-wrap items-end gap-3">
                <div class="flex-1">
                    <label class="block text-xs font-medium uppercase text-slate-500" for="new_tag_name">New tag</label>
                    <input
                        id="new_tag_name"
                        v-model="newTag.name"
                        type="text"
                        placeholder="Add tag name"
                        class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                    />
                </div>
                <div>
                    <label class="block text-xs font-medium uppercase text-slate-500" for="new_tag_color">Color</label>
                    <input
                        id="new_tag_color"
                        v-model="newTag.color"
                        type="color"
                        class="mt-1 h-9 w-12 rounded border border-slate-300"
                    />
                </div>
                <button
                    type="button"
                    class="rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:border-slate-400"
                    @click="addNewTag"
                >
                    Add tag
                </button>
            </div>
            <p v-if="newTagError" class="mt-2 text-sm text-rose-600">{{ newTagError }}</p>

            <div v-if="form.new_tags.length" class="mt-4 flex flex-wrap gap-2">
                <div
                    v-for="(tag, index) in form.new_tags"
                    :key="`${tag.name}-${index}`"
                    class="flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1 text-xs"
                >
                    <span
                        class="h-2 w-2 rounded-full"
                        :style="{ backgroundColor: tag.color }"
                    ></span>
                    {{ tag.name }}
                    <button
                        type="button"
                        class="text-slate-400 hover:text-slate-700"
                        @click="removeNewTag(index)"
                    >
                        &times;
                    </button>
                </div>
            </div>
            <p v-if="form.errors.new_tags" class="mt-2 text-sm text-rose-600">{{ form.errors.new_tags }}</p>
        </div>

        <div class="flex items-center gap-3">
            <button
                type="submit"
                class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 disabled:opacity-60"
                :disabled="form.processing"
            >
                {{ submitLabel }}
            </button>
            <Link :href="cancelHref" class="text-sm text-slate-600 hover:text-slate-900">Cancel</Link>
        </div>
    </form>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    form: {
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
    submitLabel: {
        type: String,
        required: true,
    },
    cancelHref: {
        type: String,
        default: '/tasks',
    },
});

const emit = defineEmits(['submit']);

const form = props.form;
const newTag = reactive({
    name: '',
    color: '#94a3b8',
});
const newTagError = ref('');

const addNewTag = () => {
    const name = newTag.name.trim();
    if (!name) {
        newTagError.value = 'Provide a tag name.';
        return;
    }

    const normalized = name.toLowerCase();
    const existing = props.tags.some((tag) => tag.name.toLowerCase() === normalized);
    const pending = form.new_tags.some((tag) => tag.name.toLowerCase() === normalized);

    if (existing || pending) {
        newTagError.value = 'Tag already exists.';
        return;
    }

    form.new_tags.push({
        name,
        color: newTag.color,
    });

    newTag.name = '';
    newTagError.value = '';
};

const removeNewTag = (index) => {
    form.new_tags.splice(index, 1);
};
</script>
