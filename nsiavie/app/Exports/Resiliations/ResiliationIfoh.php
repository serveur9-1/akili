<?php
    namespace App\Exports\Resiliations;

    use App\Models\Nafsouscription;
    use Maatwebsite\Excel\Concerns\FromCollection;
    use Maatwebsite\Excel\Concerns\WithHeadings;

    class ResiliationIfoh implements FromCollection, WithHeadings
    { 
        public function collection()
        {
            return Nafsouscription::join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
                ->select(
                    'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                    'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                    'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                    'naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
                    'naf_beneficiaires.NOM_BENEFICIAIRE',
                    'naf_beneficiaires.TELEPHONE_BENEFICIAIRE'
                )
                ->where('naf_souscriptions.ETAT_SOUSCRIPTION', '00')
                ->get();
        }

        public function headings(): array
        {
            return ["NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "DATE_NAISSANCE_SOUSCRIPTEUR", "NOM_BENEFICIAIRE", "TELEPHONE_BENEFICIAIRE"];
        }
    }
