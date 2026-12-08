<?php

namespace App\Http\Controllers;

use App\Http\Requests\HabitRequest;
use App\Models\Habit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HabitController extends Controller
{


    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view(view: 'habits.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HabitRequest $request)
    {
        $validated = $request->validated();

        /** @var \App\Models\User $user */
        $user = $request->user();
        $user->habits()->create($validated);

        return redirect()->route('site.dashboard')->with('success', 'Hábito criado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Habit $habit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Habit $habit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Habit $habit)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy(Request $request, Habit $habit)
{
    if ($habit->user_id !== $request->user()?->id) {
        abort(403, 'Você não tem permissão para excluir este hábito.');
    }

    $habit->delete();

    return redirect()->route('site.dashboard')->with('success', 'Hábito excluído com sucesso!');
}
}
