<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulkDeleteRequest;
use App\Http\Requests\BulkPriorityRequest;
use App\Http\Requests\BulkStatusRequest;
use App\Models\Task;

class TaskBulkController extends Controller
{
    public function destroy(BulkDeleteRequest $request)
    {
        $ids = $request->validated('ids');

        $deleted = Task::whereIn('id', $ids)->delete();

        $request->session()->flash('success', sprintf('%d tasks deleted.', $deleted));

        return back();
    }

    public function updateStatus(BulkStatusRequest $request)
    {
        $data = $request->validated();

        $updated = Task::whereIn('id', $data['ids'])
            ->update(['status' => $data['status']]);

        $request->session()->flash('success', sprintf('%d tasks updated.', $updated));

        return back();
    }

    public function updatePriority(BulkPriorityRequest $request)
    {
        $data = $request->validated();

        $updated = Task::whereIn('id', $data['ids'])
            ->update(['priority' => $data['priority']]);

        $request->session()->flash('success', sprintf('%d tasks updated.', $updated));

        return back();
    }
}
