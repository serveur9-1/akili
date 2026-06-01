<?php
    namespace App\Exports\Contrats;

    use App\Models\Nepsouscription;

    use Throwable;

    use Maatwebsite\Excel\Concerns\FromCollection;
    use Maatwebsite\Excel\Concerns\WithHeadings;
    use Maatwebsite\Excel\Concerns\WithTitle;

    class ContratBleble implements FromCollection, WithHeadings, WithTitle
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
                return Nepsouscription::fromQuery('SELECT nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR, nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, nep_beneficiaires.NOM_BENEFICIAIRE, nep_beneficiaires.TELEPHONE_BENEFICIAIRE, SUM(nep_paiements.MONTANT_PAIEMENT) as TOTAL_PAIEMENT, nep_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION, (CASE WHEN SUM(nep_paiements.MONTANT_PAIEMENT) != 0 AND SUM(nep_paiements.MONTANT_PAIEMENT) >= ((DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) / 30) * 5000) THEN "A jour" ELSE "Impayé" END) as ETAT_CONTRAT 
                    FROM nep_souscriptions, nep_paiements, nep_clients, nep_beneficiaires
                    WHERE nep_souscriptions.ETAT_SOUSCRIPTION = "01" AND nep_paiements.ETAT_PAIEMENT = "01" AND nep_souscriptions.ID_SOUSCRIPTION = nep_paiements.ID_SOUSCRIPTION AND nep_clients.ID_CLIENT = nep_souscriptions.ID_CLIENT AND nep_beneficiaires.ID_BENEFICIAIRE = nep_souscriptions.ID_BENEFICIAIRE
                    GROUP BY nep_souscriptions.ID_SOUSCRIPTION
                    ORDER BY nep_souscriptions.DATE_SOUSCRIPTION DESC
                ');
            }
            elseif($this->sheetName == "CI | PE-Benef Inconnus")
            {
                return Nepsouscription::fromQuery('SELECT nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR, nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, SUM(nep_paiements.MONTANT_PAIEMENT) as TOTAL_PAIEMENT, nep_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION, (CASE WHEN SUM(nep_paiements.MONTANT_PAIEMENT) != 0 AND SUM(nep_paiements.MONTANT_PAIEMENT) >= ((DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) / 30) * 5000) THEN "A jour" ELSE "Impayé" END) as ETAT_CONTRAT
                    FROM nep_souscriptions, nep_paiements, nep_clients
                    WHERE nep_souscriptions.ETAT_SOUSCRIPTION = "01" AND nep_paiements.ETAT_PAIEMENT = "01" AND nep_souscriptions.ID_SOUSCRIPTION = nep_paiements.ID_SOUSCRIPTION AND nep_clients.ID_CLIENT = nep_souscriptions.ID_CLIENT AND nep_souscriptions.ID_BENEFICIAIRE = "0"
                    GROUP BY nep_souscriptions.ID_SOUSCRIPTION
                    ORDER BY nep_souscriptions.DATE_SOUSCRIPTION DESC
                ');
            }
            elseif($this->sheetName == "CI - Aucun PE")
            {
                return Nepsouscription::fromQuery('SELECT nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR, nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, nep_beneficiaires.NOM_BENEFICIAIRE, nep_beneficiaires.TELEPHONE_BENEFICIAIRE, nep_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION
                    FROM nep_souscriptions, nep_clients, nep_beneficiaires
                    WHERE nep_souscriptions.ETAT_SOUSCRIPTION = "01" AND nep_souscriptions.ID_SOUSCRIPTION NOT IN (SELECT nep_paiements.ID_SOUSCRIPTION FROM nep_paiements WHERE nep_paiements.ETAT_PAIEMENT = "01") AND nep_clients.ID_CLIENT = nep_souscriptions.ID_CLIENT AND nep_beneficiaires.ID_BENEFICIAIRE = nep_souscriptions.ID_BENEFICIAIRE
                    GROUP BY nep_souscriptions.ID_SOUSCRIPTION
                    ORDER BY nep_souscriptions.DATE_SOUSCRIPTION DESC
                ');
            }
            elseif($this->sheetName == "CI | Aucun PE-Benef Inconnus")
            {
                return Nepsouscription::fromQuery('SELECT nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR, nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, nep_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION
                    FROM nep_souscriptions, nep_clients
                    WHERE nep_souscriptions.ETAT_SOUSCRIPTION = "01" AND nep_souscriptions.ID_SOUSCRIPTION NOT IN (SELECT nep_paiements.ID_SOUSCRIPTION FROM nep_paiements WHERE nep_paiements.ETAT_PAIEMENT = "01") AND nep_clients.ID_CLIENT = nep_souscriptions.ID_CLIENT AND nep_souscriptions.ID_BENEFICIAIRE = "0"
                    GROUP BY nep_souscriptions.ID_SOUSCRIPTION
                    ORDER BY nep_souscriptions.DATE_SOUSCRIPTION DESC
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
                return ["NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "DATE_NAISSANCE_SOUSCRIPTEUR", "NOM_BENEFICIAIRE", "TELEPHONE_BENEFICIAIRE", "DATE_SOUSCRIPTION",  "NBR_JOUR_SOUSCRIPTION"];
            }
            elseif($this->sheetName == "CI | Aucun PE-Benef Inconnus")
            {
                return ["NUMERO_TELEPHONE_SOUSCRIPTEUR", "NOM_SOUSCRIPTEUR", "PRENOM_SOUSCRIPTEUR", "DATE_NAISSANCE_SOUSCRIPTEUR", "DATE_SOUSCRIPTION",  "NBR_JOUR_SOUSCRIPTION"];
            }
        }

        
        public function title(): string
        {
            return $this->sheetName;
        }

        public function failed(Throwable $exception): void
        {
            dd($exception);
        }
    }