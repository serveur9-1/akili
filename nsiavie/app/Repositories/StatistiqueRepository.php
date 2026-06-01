<?php

    namespace App\Repositories;

    use App\Models\Nepclient;
	use App\Models\Nepsouscription;

    class StatistiqueRepository
    {
        protected $nepclient;
        protected $transaction;
		protected $nepsouscription;

        public function __construct(
            Nepclient $nepclient,
			Nepsouscription $nepsouscription)
        {
            $this->nepclient = $nepclient;
			$this->nepsouscription = $nepsouscription;
        }

        //public function getPaginateNep($n, $name)
        
			/*return $this->nepsouscription
								->select("nep_souscriptions.*",
									DB::raw("(SELECT * FROM nep_paiements WHERE nep_paiements.ID_SOUSCRIPTION = nep_souscriptions.ID_SOUSCRIPTION AND nep_paiements.ETAT_PAIEMENT = '01') as paiments"),
									DB::raw("(SELECT * FROM nep_clients WHERE nep_clients.ID_CLIENT = nep_souscriptions.ID_CLIENT) as clients"),
									DN::raw("(SELECT * FROM nep_beneficiaires WHERE nep_beneficiaires.ID_BENEFICIAIRE = nep_souscriptions.ID_BENEFICIAIRE) as benef"))
								->where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
								->paginate($n);*/
									
									
            /*return $this->nepsouscription
								->join('nep_paiements', 'nep_souscriptions.ID_SOUSCRIPTION', '=', 'nep_paiements.ID_SOUSCRIPTION')
								->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
								->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
								->select(
									'nep_beneficiaires.NOM_BENEFICIAIRE',
									'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
									'nep_clients.LAST_NAME',
									'nep_clients.FIRST_NAME', 
									'nep_clients.BIRTH_DATE', 
									'nep_clients.MSISDN', 
									'nep_souscriptions.MONTANT_SOUSCRIPTION',
									'nep_souscriptions.DATE_SOUSCRIPTION',
									'nep_paiements.MONTANT_PAIEMENT',
									'nep_paiements.DATE_PAIEMENT')
								->where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
								->where('nep_paiements.ETAT_PAIEMENT','01')
								->paginate($n);*/
        //}

        /*public function getPaginateSearch($n, $search, $begin, $end)
        {
            return $this->transaction
                            ->join('nep_souscriptions', 'nep_paiements.ID_SOUSCRIPTION', '=', 'nep_souscriptions.ID_SOUSCRIPTION')
                            ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                            ->select(
                                'nep_clients.LAST_NAME',
                                'nep_clients.FIRST_NAME',
								'nep_clients.MSISDN',								
                                'nep_souscriptions.ID_CLIENT', 
                                'nep_paiements.ID_SOUSCRIPTION',  
                                'nep_paiements.MONTANT_PAIEMENT',  
                                'nep_paiements.REFERENCE_PAIEMENT', 
                                'nep_paiements.DATE_PAIEMENT')
                            ->whereBetween('nep_paiements.DATE_PAIEMENT', array($begin, $end))
                            ->where('nep_clients.FIRST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('nep_clients.LAST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('nep_clients.MSISDN', 'LIKE', "%{$search}%")
							->where('ETAT_PAIEMENT', '01')
                            ->paginate($n);
        }*/

    }