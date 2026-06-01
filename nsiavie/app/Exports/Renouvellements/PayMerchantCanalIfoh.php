<?php
    namespace App\Exports\Renouvellements;

    use App\Models\MerchantsTransactions;

    use Illuminate\Support\Facades\DB;
    use Maatwebsite\Excel\Concerns\FromCollection;
    use Maatwebsite\Excel\Concerns\WithHeadings;

    class PayMerchantCanalIfoh implements FromCollection, WithHeadings
    {
        private $partten;
        private $beginDate;
        private $endDate;

        public function __construct($begin, $end)
        {
            $this->partten = "NAF_PAY";
            $this->beginDate = $begin;
            $this->endDate = $end;
        }

        public function collection()
        {
            return MerchantsTransactions::join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                ->join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                ->join('naf_paiements', 'merchant_transactions.reference_transaction', '=', 'naf_paiements.REFERENCE_PAIEMENT')
                ->join('commission', 'merchant.type_merchant', '=', 'commission.type_merchant')
                ->join('type_merchant', 'merchant.type_merchant', '=', 'type_merchant.id')
                ->select(
                    'merchant.phoneNo as NUMERO_TELEPHONE_MARCHAND',
                    'merchant.noms_prenoms as NOM_PRENOMS_MARCHAND',
                    DB::raw('
                        (CASE WHEN (commission.produit = "IFOH" AND commission.type_transaction = "paiement" AND commission.type_merchant = "2") THEN "0" ELSE "0" END) as COMMISSIONS
                    '),
                    'type_merchant.libelle as TYPES',
                    'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                    'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                    'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                    'merchant_transactions.reference_transaction as REFERENCE_SOUSCRIPTION',
                    'naf_paiements.DATE_PAIEMENT'
                )
                ->where('commission.produit', 'IFOH')
                ->where('commission.type_transaction', 'paiement')
                ->whereBetween('naf_paiements.DATE_PAIEMENT', array($this->beginDate, $this->endDate))
                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$this->partten}%")
                ->where('merchant_transactions.etat_transaction','01')
                ->get();
            
        }

        public function headings(): array
        {
            return ["NUMERO_TELEPHONE_MARCHAND", "NOM_PRENOMS_MARCHAND", "COMMISSIONS", "TYPES", "NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "REFERENCE_SOUSCRIPTION", "DATE_PAIEMENT"];
        }
    }