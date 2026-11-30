<?php

namespace App\Services;

use App\Contracts\TransactionServiceInterface;
use App\Dto\TransactionDTO;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Override;

class TransactionService implements TransactionServiceInterface
{
    #[Override]
    public function create(TransactionDTO $data, User $user): Transaction
    {
        return $user->transactions()->create([
            'amount' => $data->amount,
            'type' => $data->type,
            'category_id' => $data->categoryId,
            'description' => $data->description,
        ]);
    }

    #[Override]
    public function getAll(User $user): Collection
    {
        return $user->transactions()->with('category')->get();
    }

    #[Override]
    public function get(int $id, User $user): Transaction
    {
        return $user->transactions()->with('category')->findOrfail($id);
    }

    #[Override]
    public function update(int $id, TransactionDTO $data, User $user): Transaction
    {
        $transaction = $user->transactions()->with('category')->findOrFail($id);

        $transaction->update([
            'amount' => $data->amount,
            'type' => $data->type,
            'category_id' => $data->categoryId,
            'description' => $data->description,
        ]);

        return $transaction;
    }

    #[Override]
    public function delete(int $id, User $user): Transaction
    {
        $transaction = $user->transactions()->with('category')->findOrFail($id);

        $transaction->delete();

        return $transaction;
    }
}
