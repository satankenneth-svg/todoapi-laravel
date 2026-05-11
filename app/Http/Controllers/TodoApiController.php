<?php

namespace App\Http\Controllers;

use App\Models\TodoApi;
use Illuminate\Http\Request;

class TodoApiController extends Controller
{
    public function index()
    {
        $todoapi = TodoApi::all();
        return response()->json($todoapi, 200);
    }

    public function store(Request $request)
    {
        $todoapi = TodoApi::create($request->all());
        return response()->json($todoapi, 201);
    }

    public function show(TodoApi $todoapi)
    {
        return response()->json($todoapi, 200);
    }

    public function update(Request $request, TodoApi $todoapi)
    {
        $todoapi->update($request->all());
        return response()->json($todoapi, 200);
    }

    public function destroy(TodoApi $todoapi)
    {
        $todoapi->delete();
        return response()->json(null, 204);
    }
}