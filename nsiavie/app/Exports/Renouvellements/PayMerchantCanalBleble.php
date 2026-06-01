<?php
    namespace App\Exports\Renouvellements;

    use App\Models\MerchantsTransactions;

    use Illuminate\Support\Facades\DB;
    use Maatwebsite\Excel\Concerns\FromCollection;
    use Maatwebsite\Excel\Concerns\WithHeadings;

    class PayMerchantCanalBleble implements FromCollection, WithHeadings
    {
        private $partten;
        private $beginDate;
        private $endDate;

        public function __construct($begin, $end)
        {
            $this->partten = "NEP_PAY";
            $this->beginDate = $begin;
            $this->endDate = $end;
        }

        public function collection()
        {
            return MerchantsTransactions::join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                ->join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                ->join('nep_paiements', 'merchant_transactions.reference_transaction', '=', 'nep_paiements.REFERENCE_PAIEMENT')
                ->join('commission', 'merchant.type_merchant', '=', 'commission.type_merchant')
                ->join('type_merchant', 'merchant.type_merchant', '=', 'type_merchant.id')
                ->select(
                    'merchant.phoneNo as NUMERO_TELEPHONE_MARCHAND',
                    'merchant.noms_prenoms as NOM_PRENOMS_MARCHAND',
                    DB::raw('
                        (CASE WHEN (commission.produit = "BLEBLE" AND commission.type_transaction = "paiement" AND commission.type_merchant = "2") THEN "0" ELSE "0" END) as COMMISSIONS
                    '),
                    'type_merchant.libelle as TYPES',
                    'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                    'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                    'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                    'merchant_transactions.reference_transaction as REFERENCE_SOUSCRIPTION',
                    'nep_paiements.DATE_PAIEMENT'
                )
                ->where('commission.produit', 'BLEBLE')
                ->where('commission.type_transaction', 'paiement')
                ->whereBetween('nep_paiements.DATE_PAIEMENT', array($this->beginDate, $this->endDate))
                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$this->partten}%")
                ->where('merchant_transactions.etat_transaction','01')
                ->get();
            
        }

        public function headings(): array
        {
            return ["NUMERO_TELEPHONE_MARCHAND", "NOM_PRENOMS_MARCHAND", "COMMISSIONS", "TYPES", "NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "REFERENCE_SOUSCRIPTION", "DATE_PAIEMENT"];
        }
    }