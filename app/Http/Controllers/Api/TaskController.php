<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class TaskController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth:api', except: ['index','show']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    
        $tasks = Task::getOrPaginate();
        
        // return response()->json([
        //     'message'=>'Listado',
        //     'data'=> $tasks
        // ]);

        $data=TaskResource::collection($tasks);

        return response()->json([
            'message'=>'Listado',
            'data'=> $data
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $data=$request->validated();

        $data['user_id']=auth()->id();

        Task::create($data);

        return response()->json([
            'message'=> 'Tarea creada'
        ],201);

    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {

        // return response()->json([
        //     'message' => 'Tarea encontrada',
        //     'data'=> $task
        // ]);

        // return $task;

        return TaskResource::make($task);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $data=$request->validated();

        $task->update($data);

        return response()->json([
            'message' => 'Tarea Actualizada',
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json([
            'message' => 'Tarea eliminada'
        ]);

    }
}
