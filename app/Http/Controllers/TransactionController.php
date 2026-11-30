<?php

namespace App\Http\Controllers;

use App\Contracts\TransactionServiceInterface;
use App\Dto\TransactionDTO;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TransactionController extends Controller
{
    public function __construct(
        private readonly TransactionServiceInterface $transactionService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $transactions = $this->transactionService->getAll($request->user());

        return response()->json(['data' => $transactions, 'message' => 'Your transactions!']);
    }

    public function show(int $id, Request $request): JsonResponse
    {
        $transaction = $this->transactionService->get($id, $request->user());

        return response()->json(['data' => $transaction]);
    }

    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $transaction = $this->transactionService->create(TransactionDTO::from($request->validated()), $request->user());

        return response()->json(['data' => $transaction, 'message' => 'Transaction created successfully'], Response::HTTP_CREATED);
    }

    public function update(UpdateTransactionRequest $request, int $id): JsonResponse
    {
        $transaction = $this->transactionService->update($id, TransactionDTO::from($request->validated()), $request->user());

        return response()->json(['data' => $transaction, 'message' => 'Transaction updated successfully']);
    }

    public function destroy(int $id, Request $request): JsonResponse
    {
        $this->transactionService->delete($id, $request->user());

        return response()->json(['message' => 'Transaction deleted successfully']);
    }
}
