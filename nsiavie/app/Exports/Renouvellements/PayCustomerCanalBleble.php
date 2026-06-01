<?php
    namespace App\Exports\Renouvellements;

    use App\Models\Neppaiement;
    use Maatwebsite\Excel\Concerns\FromCollection;
    use Maatwebsite\Excel\Concerns\WithHeadings;

    class PayCustomerCanalBleble implements FromCollection, WithHeadings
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
            return Neppaiement::join('nep_souscriptions', 'nep_paiements.ID_SOUSCRIPTION', '=', 'nep_souscriptions.ID_SOUSCRIPTION')
                ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                ->select(
                    'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                    'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                    'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                    'nep_paiements.REFERENCE_PAIEMENT',
                    'nep_paiements.MONTANT_PAIEMENT',
                    'nep_paiements.DATE_PAIEMENT')
                ->whereBetween('nep_paiements.DATE_PAIEMENT', array($this->beginDate, $this->endDate))
                ->where('ETAT_PAIEMENT', '01')
                ->orderBy('nep_paiements.DATE_PAIEMENT', 'desc')
                ->get();
            
        }

        public function headings(): array
        {
            return ["NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "REFERENCE_PAIEMENT", "MONTANT_PAIEMENT", "DATE_PAIEMENT"];
        }
    }