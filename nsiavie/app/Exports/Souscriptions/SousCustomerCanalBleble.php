<?php
    namespace App\Exports\Souscriptions;

    use App\Models\Transaction;
    use Maatwebsite\Excel\Concerns\FromCollection;
    use Maatwebsite\Excel\Concerns\WithHeadings;

    class SousCustomerCanalBleble implements FromCollection, WithHeadings
    {
        private $trans;
        private $beginDate;
        private $endDate;

        public function __construct($begin, $end)
        {
            $this->trans = 'NEP_SOUS';
            $this->beginDate = $begin;
            $this->endDate = $end;
        }

        public function collection()
        {

            return Transaction::join('nep_souscriptions', 'factures.REFERENCE', '=', 'nep_souscriptions.REFERENCE_SOUSCRIPTION')
                ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
                ->select(
                    'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                    'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                    'nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
                    'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                    'nep_beneficiaires.NOM_BENEFICIAIRE',
                    'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
                    'factures.REFERENCE as REFERENCE',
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