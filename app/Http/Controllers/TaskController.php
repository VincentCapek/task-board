<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Requests\UpdateTaskStatusRequest;
use App\Models\Tag;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use App\Support\ParsesFilters;

class TaskController extends Controller
{
    use ParsesFilters;

    public function index(Request $request)
    {
        $perPage = $this->intFromAllowed($request->integer('per_page', 10), [10, 25, 50, 100], 10);
    
        $sort = $this->enum(
            strtolower($request->string('sort', 'created_at')->toString()),
            ['created_at', 'due_date'],
            'created_at'
        );
    
        $direction = $this->enum(
            strtolower($request->string('direction', 'desc')->toString()),
            ['asc', 'desc'],
            'desc'
        );
    
        $overdue = $request->boolean('overdue');
    
        // Tag: on garde tagId seulement si le tag existe
        $tagId = $request->integer('tag_id');
        $tagId = ($tagId && Tag::whereKey($tagId)->exists()) ? $tagId : null;
    
        $tasksQuery = Task::query()
            ->withTags()
            ->search($request->input('q'))
            ->status($request->input('status'))
            ->priority($request->input('priority'))
            ->tagged($tagId)
            ->overdue($overdue)
            ->sortBy($sort, $direction);

        return Inertia::render('Tasks/Index', [
            'tasks' => $tasksQuery->paginate($perPage)->withQueryString(),
            'filters' => [
                'q' => (string) $request->input('q', ''),
                'status' => (string) $request->input('status', ''),
                'priority' => (string) $request->input('priority', ''),
                'tag_id' => $tagId,
                'overdue' => $overdue,
                'sort' => $sort,
                'direction' => $direction,
                'per_page' => $perPage,
            ],
            'statuses' => Task::STATUSES,
            'priorities' => Task::PRIORITIES,
            'tags' => Tag::orderBy('name')->get(['id', 'name', 'color']),
        ]);
    }

    public function board()
    {
        $tasks = Task::forBoard()->get();

        return Inertia::render('Tasks/Board', [
            'columns' => [
                'todo' => $tasks->where('status', 'todo')->values(),
                'doing' => $tasks->where('status', 'doing')->values(),
                'done' => $tasks->where('status', 'done')->values(),
            ],
            'statuses' => Task::STATUSES,
        ]);
    }

    public function create()
    {
        return Inertia::render('Tasks/Create', [
            'statuses' => Task::STATUSES,
            'priorities' => Task::PRIORITIES,
            'tags' => Tag::orderBy('name')->get(['id', 'name', 'color']),
        ]);
    }

    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();

        $task = Task::create(Arr::except($data, ['tag_ids', 'new_tags']));
        $this->syncTags($task, $data);

        $request->session()->flash('success', 'Task created successfully.');

        return redirect()->to('/tasks');
    }

    public function edit(Task $task)
    {
        return Inertia::render('Tasks/Edit', [
            'task' => $task->load('tags'),
            'statuses' => Task::STATUSES,
            'priorities' => Task::PRIORITIES,
            'tags' => Tag::orderBy('name')->get(['id', 'name', 'color']),
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $data = $request->validated();

        $task->update(Arr::except($data, ['tag_ids', 'new_tags']));
        $this->syncTags($task, $data);

        $request->session()->flash('success', 'Task updated successfully.');

        return redirect()->to('/tasks');
    }

    public function updateStatus(UpdateTaskStatusRequest $request, Task $task)
    {
        $task->update([
            'status' => $request->validated('status'),
        ]);

        $request->session()->flash('success', 'Task moved.');

        return back();
    }

    public function destroy(Request $request, Task $task)
    {
        $task->delete();

        $request->session()->flash('success', 'Task deleted successfully.');

        return redirect()->to('/tasks');
    }

    private function syncTags(Task $task, array $data): void
    {
        $tagIds = collect($data['tag_ids'] ?? [])
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $newTags = collect($data['new_tags'] ?? []);

        foreach ($newTags as $tagData) {
            $name = trim((string) ($tagData['name'] ?? ''));

            if ($name === '') {
                continue;
            }

            $tag = Tag::firstOrCreate(
                ['name' => $name],
                ['color' => $this->normalizeColor($tagData['color'] ?? null)]
            );

            $tagIds->push($tag->id);
        }

        $task->tags()->sync($tagIds->unique()->values()->all());
    }

    private function normalizeColor(?string $color): string
    {
        $value = trim((string) ($color ?? ''));
        if ($value === '') {
            return '#94a3b8';
        }

        $value = ltrim($value, '#');

        return '#' . strtolower($value);
    }
}
