<?php

    namespace App\Repositories;

    use App\Models\MerchantsTransactions;
    use App\Models\Distributeur;
    use Illuminate\Support\Facades\DB;

    class DistributeurRepository
    {
        protected $merchantsTransactions;

        public function __construct(MerchantsTransactions $merchantsTransactions)
        {
            $this->merchantsTransactions = $merchantsTransactions;
        }

        public function getPaginate($n){
            return $this->merchantsTransactions
                        ->join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                        ->select(
                            'merchant.noms_prenoms',
                            'merchant.phoneNo',
                            'merchant.commission',
                            'merchant.type_merchant',
                            'merchant_transactions.id_client',
                            'merchant_transactions.reference_transaction',
                            'merchant.id'
                        )
                        ->groupBy(
                            'merchant.noms_prenoms',
                            'merchant.phoneNo',
                            'merchant.commission',
                            'merchant.type_merchant',
                            'merchant.id'
                        )
                        ->where('merchant_transactions.etat_transaction','01')
                        ->paginate($n);
        }

        public function getPaginateAllBS($n, $partten){

            return $this->merchantsTransactions
                        ->leftJoin('nep_bonus', 'merchant_transactions.id', '=', 'nep_bonus.id_merchant_transaction')
                        ->join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                        ->join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                        ->join('nep_souscriptions', 'merchant_transactions.id_client', '=', 'nep_souscriptions.ID_CLIENT')
                        ->select(
                            'merchant.noms_prenoms',
                            'merchant.phoneNo',
                            'merchant.commission',
                            'merchant.type_merchant',
                            'merchant_transactions.id_client',
                            'merchant_transactions.reference_transaction',
                            'merchant.id',
                            'nep_clients.LAST_NAME',
                            'nep_clients.FIRST_NAME',
                            'nep_clients.MSISDN',
                            'nep_bonus.montant as bonus',
                            'nep_souscriptions.DATE_SOUSCRIPTION',
                            DB::raw('(CASE WHEN nep_souscriptions.DATE_SOUSCRIPTION <= "2020-09-02" THEN 1 ELSE 0 END) AS is_after')
                        )
                        ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$partten}%")
                        ->where('merchant_transactions.etat_transaction','01')
                        ->paginate($n);
        }

        public function getPaginateAllBP($n, $partten){

            return $this->merchantsTransactions
                        ->join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                        ->join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                        ->join('nep_paiements', 'merchant_transactions.reference_transaction', '=', 'nep_paiements.REFERENCE_PAIEMENT')
                        ->select(
                            'merchant.noms_prenoms',
                            'merchant.phoneNo',
                            'merchant.commission',
                            'merchant.type_merchant',
                            'merchant_transactions.id_client',
                            'merchant_transactions.reference_transaction',
                            'merchant.id',
                            'nep_clients.LAST_NAME',
                            'nep_clients.FIRST_NAME',
                            'nep_clients.MSISDN',
                            'nep_paiements.DATE_PAIEMENT'
                        )
                        ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$partten}%")
                        ->where('merchant_transactions.etat_transaction','01')
                        ->paginate($n);
        }

        public function getPaginateAllIS($n, $partten){

            return $this->merchantsTransactions
            ->leftJoin('naf_bonus', 'merchant_transactions.id', '=', 'naf_bonus.id_merchant_transaction')
                        ->join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                        ->join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                        ->join('naf_souscriptions', 'merchant_transactions.id_client', '=', 'naf_souscriptions.ID_CLIENT')
                        ->select(
                            'merchant.noms_prenoms',
                            'merchant.phoneNo',
                            'merchant.commission',
                            'merchant.type_merchant',
                            'merchant_transactions.id_client',
                            'merchant_transactions.reference_transaction',
                            'merchant.id',
                            'naf_clients.LAST_NAME',
                            'naf_clients.FIRST_NAME',
                            'naf_clients.MSISDN',
                            'naf_bonus.montant as bonus',
                            'naf_souscriptions.DATE_SOUSCRIPTION',
                            DB::raw('(CASE WHEN naf_souscriptions.DATE_SOUSCRIPTION <= "2020-09-02" THEN 1 ELSE 0 END) AS is_after')
                        )
                        ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$partten}%")
                        ->where('merchant_transactions.etat_transaction','01')
                        ->paginate($n);
        }

        public function getPaginateAllIP($n, $partten){

            return $this->merchantsTransactions
                        ->join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                        ->join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                        ->join('naf_paiements', 'merchant_transactions.reference_transaction', '=', 'naf_paiements.REFERENCE_PAIEMENT')
                        ->select(
                            'merchant.noms_prenoms',
                            'merchant.phoneNo',
                            'merchant.commission',
                            'merchant.type_merchant',
                            'merchant_transactions.id_client',
                            'merchant_transactions.reference_transaction',
                            'merchant.id',
                            'naf_clients.LAST_NAME',
                            'naf_clients.FIRST_NAME',
                            'naf_clients.MSISDN',
                            'naf_paiements.DATE_PAIEMENT'
                        )
                        ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$partten}%")
                        ->where('merchant_transactions.etat_transaction','01')
                        ->paginate($n);
        }

        public function getPaginateSearch($n, $search){
            return $this->merchantsTransactions
                        ->join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                        ->select(
                            'merchant.noms_prenoms',
                            'merchant.phoneNo',
                            'merchant.commission',
                            'merchant.type_merchant',
                            'merchant_transactions.id_client',
                            'merchant_transactions.reference_transaction',
                            'merchant.id'
                        )
                        ->groupBy(
                            'merchant.noms_prenoms',
                            'merchant.phoneNo',
                            'merchant.commission',
                            'merchant.type_merchant',
                            'merchant.id'
                        )
                        ->where('merchant.noms_prenoms', 'LIKE', "%{$search}%")
                        ->orWhere('merchant.phoneNo', 'LIKE', "%{'225'+$search}%")
                        ->orWhere('merchant.phoneNo', 'LIKE', "%{$search}%")
                        ->where('merchant_transactions.etat_transaction','01')
                        ->paginate($n);
        }

    }
?>
