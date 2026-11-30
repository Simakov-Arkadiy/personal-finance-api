<?php

namespace App\Contracts;

use App\Dto\TransactionDTO;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface TransactionServiceInterface
{
    public function create(TransactionDTO $data, User $user): Transaction;

    public function getAll(User $user): Collection;

    public function get(int $id, User $user): Transaction;

    public function update(int $id, TransactionDTO $data, User $user): Transaction;

    public function delete(int $id, User $user): Transaction;
}
