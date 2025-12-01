<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\models\Todo;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Todo::orderByDesc('id')->get();
        return Auth::user()
            ->todos()
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $r)
    {
        $data = $r->validate([
            'title' => 'required|string|max:100',
            'completed' => 'boolean'
        ]);
        $todo = Auth::user()->todos()->create([
            'title'     => $data['title'],
            'completed' => $data['completed'] ?? false,
        ]);

        return response()->json($todo, 201);
        return Todo::create($data);
    }
    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        $this->authorizeOwner($todo);
        return $todo;
    }


    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, Todo $todo)
    {
        $this->authorizeOwner($todo);

        $data = $request->validate([
            'title'     => 'sometimes|string|max:100',
            'completed' => 'sometimes|boolean',
        ]);

        $todo->update($data);
        return $todo;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todo $todo)
    {
        $this->authorizeOwner($todo);

        $todo->delete();
        return response()->noContent();
    }

    protected function authorizeOwner(Todo $todo)
    {
        if ($todo->user_id !== Auth::id()) {
            abort(403, 'Forbidden');
        }
    }
}
