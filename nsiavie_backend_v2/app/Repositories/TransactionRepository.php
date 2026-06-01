<?php

    namespace App\Repositories;

    use App\Models\Transaction;

    class TransactionRepository
    {
        protected $transaction;

        public function __construct(Transaction $transaction)
        {
            $this->transaction = $transaction;
        }

        public function getPaginate($n, $name){
            return $this->transaction

                                ->where('REFERENCE', 'LIKE', "%{$name}%")
                                ->where('RESPONSE_CODE', '01')
                                ->paginate($n);
        }

    }
?>
