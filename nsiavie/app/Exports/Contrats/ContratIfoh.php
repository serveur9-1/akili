<?php
    namespace App\Exports\Contrats;

    use App\Models\Nepsouscription;

    use Maatwebsite\Excel\Concerns\FromCollection;
    use Maatwebsite\Excel\Concerns\WithHeadings;
    use Maatwebsite\Excel\Concerns\WithTitle;

    class ContratIfoh implements FromCollection, WithHeadings, WithTitle
    {
        private $sheetName;
        
        public function __construct($sheetname)
        {
            $this->sheetName = $sheetname;
        }

        public function collection()
        {
            if($this->sheetName == "CI - Paiements enregistrés(PE)")
            {
                return Nepsouscription::fromQuery('SELECT naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR, naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, naf_beneficiaires.NOM_BENEFICIAIRE, naf_beneficiaires.TELEPHONE_BENEFICIAIRE, SUM(naf_paiements.MONTANT_PAIEMENT) as TOTAL_PAIEMENT, naf_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION, (CASE WHEN naf_souscriptions.PROCHAIN_PAIEMENT >= CURRENT_DATE THEN "A jour" ELSE "Impayé" END) as ETAT_CONTRAT
                    FROM naf_souscriptions, naf_paiements, naf_clients, naf_beneficiaires
                    WHERE naf_souscriptions.ETAT_SOUSCRIPTION = "01" AND naf_paiements.ETAT_PAIEMENT = "01" AND naf_souscriptions.ID_SOUSCRIPTION = naf_paiements.ID_SOUSCRIPTION AND naf_clients.ID_CLIENT = naf_souscriptions.ID_CLIENT AND naf_beneficiaires.ID_BENEFICIAIRE = naf_souscriptions.ID_BENEFICIAIRE
                    GROUP BY naf_souscriptions.ID_SOUSCRIPTION
                    ORDER BY naf_souscriptions.DATE_SOUSCRIPTION DESC
                ');
            }
            elseif($this->sheetName == "CI | PE-Benef Inconnus")
            {
                return Nepsouscription::fromQuery('
                    SELECT naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR, naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, SUM(naf_paiements.MONTANT_PAIEMENT) as TOTAL_PAIEMENT, naf_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION, (CASE WHEN naf_souscriptions.PROCHAIN_PAIEMENT >= CURRENT_DATE THEN "A jour" ELSE "Impayé" END) as ETAT_CONTRAT
                    FROM naf_souscriptions, naf_paiements, naf_clients
                    WHERE naf_souscriptions.ETAT_SOUSCRIPTION = "01" AND naf_paiements.ETAT_PAIEMENT = "01" AND naf_souscriptions.ID_SOUSCRIPTION = naf_paiements.ID_SOUSCRIPTION AND naf_clients.ID_CLIENT = naf_souscriptions.ID_CLIENT AND naf_souscriptions.ID_BENEFICIAIRE = "0"
                    GROUP BY naf_souscriptions.ID_SOUSCRIPTION
                    ORDER BY naf_souscriptions.DATE_SOUSCRIPTION DESC
                ');
            }
            elseif($this->sheetName == "CI - Aucun PE")
            {
                return Nepsouscription::fromQuery('
                    SELECT naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR, naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, naf_beneficiaires.NOM_BENEFICIAIRE, naf_beneficiaires.TELEPHONE_BENEFICIAIRE, naf_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION
                    FROM naf_souscriptions, naf_clients, naf_beneficiaires
                    WHERE naf_souscriptions.ETAT_SOUSCRIPTION = "01" AND naf_souscriptions.ID_SOUSCRIPTION NOT IN (SELECT naf_paiements.ID_SOUSCRIPTION FROM naf_paiements WHERE naf_paiements.ETAT_PAIEMENT = "01") AND naf_clients.ID_CLIENT = naf_souscriptions.ID_CLIENT AND naf_beneficiaires.ID_BENEFICIAIRE = naf_souscriptions.ID_BENEFICIAIRE
                    GROUP BY naf_souscriptions.ID_SOUSCRIPTION
                    ORDER BY naf_souscriptions.DATE_SOUSCRIPTION DESC
                ');
            }
            elseif($this->sheetName == "CI | Aucun PE-Benef Inconnus")
            {
                return Nepsouscription::fromQuery('
                    SELECT naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR, naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, naf_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION
                    FROM naf_souscriptions, naf_clients
                    WHERE naf_souscriptions.ETAT_SOUSCRIPTION = "01" AND naf_souscriptions.ID_SOUSCRIPTION NOT IN (SELECT naf_paiements.ID_SOUSCRIPTION FROM naf_paiements WHERE naf_paiements.ETAT_PAIEMENT = "01") AND naf_clients.ID_CLIENT = naf_souscriptions.ID_CLIENT AND naf_souscriptions.ID_BENEFICIAIRE = "0"
                    GROUP BY naf_souscriptions.ID_SOUSCRIPTION
                    ORDER BY naf_souscriptions.DATE_SOUSCRIPTION DESC
                ');
            }
        }

        public function headings(): array
        {

            if($this->sheetName == "CI - Paiements enregistrés(PE)")
            {
                return ["NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "DATE_NAISSANCE_SOUSCRIPTEUR", "NOM_BENEFICIAIRE", "TELEPHONE_BENEFICIAIRE", "TOTAL_PAIEMENT", "DATE_SOUSCRIPTION", "NBR_JOUR_SOUSCRIPTION", "ETAT_CONTRAT"];
            }
            elseif($this->sheetName == "CI | PE-Benef Inconnus")
            {
                return ["NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "DATE_NAISSANCE_SOUSCRIPTEUR", "TOTAL_PAIEMENT", "DATE_SOUSCRIPTION", "NBR_JOUR_SOUSCRIPTION", "ETAT_CONTRAT"];
            }
            elseif($this->sheetName == "CI - Aucun PE")
            {
                return ["NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "DATE_NAISSANCE_SOUSCRIPTEUR", "NOM_BENEFICIAIRE", "TELEPHONE_BENEFICIAIRE", "DATE_SOUSCRIPTION", "NBR_JOUR_SOUSCRIPTION"];
            }
            elseif($this->sheetName == "CI | Aucun PE-Benef Inconnus")
            {
                return ["NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "DATE_NAISSANCE_SOUSCRIPTEUR", "DATE_SOUSCRIPTION", "NBR_JOUR_SOUSCRIPTION"];
            }
        }

        
        public function title(): string
        {
            return $this->sheetName;
        }
    }