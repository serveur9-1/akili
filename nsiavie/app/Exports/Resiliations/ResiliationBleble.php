<?php
    namespace App\Exports\Resiliations;

    use App\Models\Nepretrait;
    use Maatwebsite\Excel\Concerns\FromCollection;
    use Maatwebsite\Excel\Concerns\WithHeadings;

    class ResiliationBleble implements FromCollection, WithHeadings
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
            return Nepretrait::join('nep_souscriptions', 'nep_retraits.ID_SOUSCRIPTION', '=', 'nep_souscriptions.ID_SOUSCRIPTION')
                ->join('nep_paiements', 'nep_retraits.ID_SOUSCRIPTION', '=', 'nep_paiements.ID_SOUSCRIPTION')
                ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
                ->select(
                    'nep_retraits.REFERENCE_RETRAIT',
                    'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                    'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                    'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                    'nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
                    'nep_beneficiaires.NOM_BENEFICIAIRE',
                    'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
                    'nep_retraits.MONTANT_RETRAIT',
                    'nep_retraits.TYPE_RETRAIT',
                    'nep_retraits.DATE_RETRAIT'
                )
                ->whereBetween('nep_retraits.DATE_RETRAIT', array($this->beginDate, $this->endDate))
                ->where('nep_souscriptions.ETAT_SOUSCRIPTION', '01')
                ->orWhere('nep_souscriptions.ETAT_SOUSCRIPTION', '00')
                ->groupBy('nep_souscriptions.ID_SOUSCRIPTION')
                ->orderBy('nep_retraits.DATE_RETRAIT', 'desc')
                ->get();
        }

        public function headings(): array
        {
            return ["NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "DATE_NAISSANCE_SOUSCRIPTEUR", "NOM_BENEFICIAIRE", "TELEPHONE_BENEFICIAIRE", "MONTANT_RETRAIT", "TYPE_RETRAIT", "DATE_RETRAIT"];
        }
    }
