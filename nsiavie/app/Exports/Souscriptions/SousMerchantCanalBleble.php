<?php
    namespace App\Exports\Souscriptions;

    use App\Models\MerchantsTransactions;

    use Illuminate\Support\Facades\DB;
    use Maatwebsite\Excel\Concerns\FromCollection;
    use Maatwebsite\Excel\Concerns\WithHeadings;

    class SousMerchantCanalBleble implements FromCollection, WithHeadings
    {
        private $partten;
        private $beginDate;
        private $endDate;

        public function __construct($begin, $end)
        {
            $this->partten = 'NEP_SOUS';
            $this->beginDate = $begin;
            $this->endDate = $end;
        }

        public function collection()
        {

            return MerchantsTransactions::leftJoin('nep_bonus', 'merchant_transactions.id', '=', 'nep_bonus.id_merchant_transaction')
                    ->join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                    ->join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                    ->join('nep_souscriptions', 'merchant_transactions.id_client', '=', 'nep_souscriptions.ID_CLIENT')
                    ->join('commission', 'merchant.type_merchant', '=', 'commission.type_merchant')
                    ->join('type_merchant', 'merchant.type_merchant', '=', 'type_merchant.id')
                    ->select(
                        'merchant.phoneNo as NUMERO_TELEPHONE_MARCHAND',
                        'merchant.noms_prenoms as NOM_PRENOMS_MARCHAND',
                        DB::raw('
                            (CASE WHEN nep_souscriptions.DATE_SOUSCRIPTION <= "2020-09-02" THEN (CASE WHEN (commission.produit = "BLEBLE" AND commission.type_transaction = "souscription" AND commission.type_merchant = "2") THEN "2000" ELSE "500" END) ELSE 1500 END) as COMMISSIONS
                        '),
                        'nep_bonus.montant as BONUS',
                        'type_merchant.libelle as TYPES',
                        'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                        'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                        'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                        'merchant_transactions.reference_transaction as REFERENCE_SOUSCRIPTION',
                        'nep_souscriptions.DATE_SOUSCRIPTION'
                    )
                    ->where('commission.produit', 'BLEBLE')
                    ->where('commission.type_transaction', 'souscription')
                    ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($this->beginDate, $this->endDate))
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