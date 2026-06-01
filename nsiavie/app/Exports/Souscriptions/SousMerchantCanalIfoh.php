<?php
    namespace App\Exports\Souscriptions;

    use App\Models\MerchantsTransactions;

    use Illuminate\Support\Facades\DB;
    use Maatwebsite\Excel\Concerns\FromCollection;
    use Maatwebsite\Excel\Concerns\WithHeadings;

    class SousMerchantCanalIfoh implements FromCollection, WithHeadings
    {
        private $partten;
        private $beginDate;
        private $endDate;

        public function __construct($begin, $end)
        {
            $this->partten = 'NAF_SOUS';
            $this->beginDate = $begin;
            $this->endDate = $end;
        }

        public function collection()
        {
            return MerchantsTransactions::leftJoin('naf_bonus', 'merchant_transactions.id', '=', 'naf_bonus.id_merchant_transaction')
                ->join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                ->join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                ->join('naf_souscriptions', 'merchant_transactions.id_client', '=', 'naf_souscriptions.ID_CLIENT')
                ->join('commission', 'merchant.type_merchant', '=', 'commission.type_merchant')
                ->join('type_merchant', 'merchant.type_merchant', '=', 'type_merchant.id')
                ->select(
                    'merchant.phoneNo as NUMERO_TELEPHONE_MARCHAND',
                    'merchant.noms_prenoms as NOM_PRENOMS_MARCHAND',
                    DB::raw('
                        (CASE WHEN naf_souscriptions.DATE_SOUSCRIPTION <= "2020-09-02" THEN (CASE WHEN (commission.produit = "IFOH" AND commission.type_transaction = "souscription" AND commission.type_merchant = "2") THEN "700" ELSE "500" END) ELSE 1000 END) as COMMISSIONS
                    '),
                    DB::raw('
                        (CASE WHEN naf_bonus.montant = "" THEN 0 ELSE naf_bonus.montant END) as BONUS
                    '),
                    'type_merchant.libelle as TYPES',
                    'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                    'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                    'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                    'merchant_transactions.reference_transaction as REFERENCE_SOUSCRIPTION',
                    'naf_souscriptions.DATE_SOUSCRIPTION'
                )
                ->where('commission.produit', 'IFOH')
                ->where('commission.type_transaction', 'souscription')
                ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
                ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$this->partten}%")
                ->where('merchant_transactions.etat_transaction','01')
                ->orderBy('merchant.noms_prenoms', 'asc')
                ->get();
        }

        public function headings(): array
        {
            return ["NUMERO_TELEPHONE_MARCHAND", "NOM_PRENOMS_MARCHAND", "COMMISSIONS", "BONUS", "NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "REFERENCE_SOUSCRIPTION", "DATE_SOUSCRIPTION"];
        }
    }