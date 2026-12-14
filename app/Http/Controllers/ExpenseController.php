<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * Recebe a foto do recibo enviada pelo funcionário e registra o gasto como pendente de auditoria.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'receipt' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'category_id' => ['required', 'exists:categories,id'],
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $receiptPath = $request->file('receipt')->store('receipts', 'public');

        $expense = Expense::create([
            'user_id' => $validated['user_id'],
            'category_id' => $validated['category_id'],
            'receipt_path' => $receiptPath,
            'status' => Expense::STATUS_PENDING,
        ]);

        return response()->json([
            'message' => 'Recibo recebido com sucesso e enviado para auditoria.',
            'data' => $expense,
        ], 201);
    }
}
