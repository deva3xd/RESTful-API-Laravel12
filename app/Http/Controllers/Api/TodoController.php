<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Todo;
use Illuminate\Support\Facades\Validator;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::all();

        return response()->json([
            'status' => true,
            'message' => 'Data obtained',
            'data' => $todos
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'todo' => 'required|string|max:255',
            'status' => 'required|in:pending,in_progress,done'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $todo = Todo::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Data added',
            'data' => $todo
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $todo = Todo::findOrFail($id);

        return response()->json([
            'status' => true,
            'message' => 'Data obtained',
            'data' => $todo
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'sometimes|exists:users,id',
            'todo' => 'sometimes|string|max:255',
            'status' => 'sometimes|in:pending,in_progress,done'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $todo = Todo::findOrFail($id);
        $todo->update($validator->validated());

        return response()->json([
            'status' => true,
            'message' => 'Data updated',
            'data' => $todo
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $todo = Todo::findOrFail($id);
        $todo->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data deleted',
        ], 204);
    }
}
