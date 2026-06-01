<?php
    namespace App\Exports\Renouvellements;

    use App\Models\Nafpaiement;
    use Maatwebsite\Excel\Concerns\FromCollection;
    use Maatwebsite\Excel\Concerns\WithHeadings;

    class PayCustomerCanalIfoh implements FromCollection, WithHeadings
    {
        private $beginDate;
        private $endDate;

        public function __construct($begin, $end)
        {
            $this->beginDate = $begin;
            $this->endDate = $end;
        }

        public function collection()
        {
            return Nafpaiement::join('naf_souscriptions', 'naf_paiements.ID_SOUSCRIPTION', '=', 'naf_souscriptions.ID_SOUSCRIPTION')
                ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                ->select(
                    'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                    'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                    'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                    'naf_paiements.REFERENCE_PAIEMENT',
                    'naf_paiements.MONTANT_PAIEMENT',
                    'naf_paiements.DATE_PAIEMENT'
                )
                ->whereBetween('naf_paiements.DATE_PAIEMENT', array($this->beginDate, $this->endDate))
                ->where('ETAT_PAIEMENT', '01')
                ->orderBy('naf_paiements.DATE_PAIEMENT', 'desc')
                ->get();
            
        }

        public function headings(): array
        {
            return ["NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "REFERENCE_PAIEMENT", "MONTANT_PAIEMENT", "DATE_PAIEMENT"];
        }
    }