<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseRequest;
use App\Models\Budget;
use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Inertia\Inertia;

#[Middleware('auth')]
#[Middleware('verified')]
class ExpenseController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(ExpenseRequest $request, Budget $budget): RedirectResponse
    {
        $budget->expenses()->create($request->validated());

        Inertia::flash('success', 'Gasto añadido correctamente');

        return redirect()->route('budgets.show', $budget);
    }

    /**
     * Update the specified resource in storage.
     */
    #[Authorize('update', 'expense')]
    public function update(ExpenseRequest $request, Budget $budget, Expense $expense): RedirectResponse
    {
        $expense->update($request->validated());

        Inertia::flash('success', 'Gasto actualizado correctamente');

        return redirect()->route('budgets.show', $budget);
    }

    /**
     * Remove the specified resource from storage.
     */
    #[Authorize('delete', 'expense')]
    public function destroy(Budget $budget, Expense $expense): RedirectResponse
    {
        $expense->delete();

        Inertia::flash([
            'success' => 'Gasto eliminado correctamente',
            'undo' =>  route('budgets.expenses.restore', [$budget, $expense]),
        ]);

        return redirect()->route('budgets.show', $budget);
    }

    #[Authorize('restore', 'expense')]
    public function restore(Budget $budget, Expense $expense): RedirectResponse
    {
        abort_if($budget->trashed(), 404);
        abort_unless($expense->budget_id === $budget->id && $expense->trashed(), 404);

        $expense->restore();

        return Inertia::flash('success', 'Gasto restaurado.')->back();
    }
}
