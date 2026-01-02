<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTagRequest;
use App\Models\Tag;

class TagController extends Controller
{
    public function index()
    {
        return response()->json(
            Tag::orderBy('name')->get(['id', 'name', 'color'])
        );
    }

    public function store(StoreTagRequest $request)
    {
        $data = $request->validated();
        $data['color'] = $this->normalizeColor($data['color']);

        $tag = Tag::create($data);

        return response()->json($tag, 201);
    }

    private function normalizeColor(string $color): string
    {
        $value = ltrim($color, '#');

        return '#' . strtolower($value);
    }
}
