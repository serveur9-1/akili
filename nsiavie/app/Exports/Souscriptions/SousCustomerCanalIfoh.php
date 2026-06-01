<?php
    namespace App\Exports\Souscriptions;

    use App\Models\Transaction;
    use Maatwebsite\Excel\Concerns\FromCollection;
    use Maatwebsite\Excel\Concerns\WithHeadings;

    class SousCustomerCanalIfoh implements FromCollection, WithHeadings
    {
        private $trans;
        private $beginDate;
        private $endDate;

        public function __construct($begin, $end)
        {
            $this->trans = 'NAF_SOUS';
            $this->beginDate = $begin;
            $this->endDate = $end;
        }

        public function collection()
        {

            return Transaction::join('naf_souscriptions', 'factures.REFERENCE', '=', 'naf_souscriptions.REFERENCE_SOUSCRIPTION')
                ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
                ->select(
                    'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                    'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                    'naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
                    'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                    'naf_beneficiaires.NOM_BENEFICIAIRE',
                    'naf_beneficiaires.TELEPHONE_BENEFICIAIRE',
                    'naf_beneficiaires.TYPE_BENEFICIAIRE',
                    'factures.REFERENCE',
                    'factures.AMOUNT as MONTANT_SOUSCRIPTION',
                    'factures.Date_transaction as DATE_SOUSCRIPTION'
                    )
                ->whereBetween('factures.Date_transaction', array($this->beginDate, $this->endDate))
                ->where('REFERENCE', 'LIKE', "%{$this->trans}%")
                ->where('RESPONSE_CODE', '01')
                ->orderBy('factures.Date_transaction', 'desc')
                ->get();
        }

        public function headings(): array
        {
            return ["NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "DATE_NAISSANCE_SOUSCRIPTEUR", "NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_BENEFICIAIRE", "TELEPHONE_BENEFICIAIRE", "REFERENCE", "MONTANT_SOUSCRIPTION", "DATE_SOUSCRIPTION"];
        }
    }