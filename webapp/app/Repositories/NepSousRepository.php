<?php

    namespace App\Repositories;

    use App\Models\Transaction;
    use App\Models\Nepclient;
    use App\Models\Nepsouscription;

    class NepSousRepository
    {
        protected $transaction;
		protected $nepclient;
		protected $nepsouscription;

        public function __construct(
            Transaction $transaction,
            Nepclient $nepclient,
            Nepsouscription $nepsouscription)
        {
            $this->transaction = $transaction;
			$this->nepclient = $nepclient;
			$this->nepsouscription = $nepsouscription;
        }

        public function countNepSouscription($begin, $end){
            return $this->nepsouscription

                                    ->where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                                    ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin, $end))
                                    ->count();
        }

		public function getPaginateNep($n){
			return $this->nepclient
							->join('nep_souscriptions', 'nep_clients.ID_CLIENT', '=', 'nep_souscriptions.ID_CLIENT')
							->join('nep_paiements', 'nep_souscriptions.ID_SOUSCRIPTION', '=', 'nep_paiements.ID_SOUSCRIPTION')
							->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
							->select(
								'nep_beneficiaires.NOM_BENEFICIAIRE',
								'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
								'nep_clients.LAST_NAME',
								'nep_clients.FIRST_NAME',
								'nep_clients.BIRTH_DATE',
								'nep_clients.MSISDN',
								'nep_clients.ID_CLIENT',
								'nep_souscriptions.ID_SOUSCRIPTION',
								'nep_souscriptions.MONTANT_SOUSCRIPTION',
								'nep_souscriptions.DATE_SOUSCRIPTION',
								'nep_paiements.MONTANT_PAIEMENT',
								'nep_paiements.DATE_PAIEMENT'
							)
							->groupBy(
								'nep_clients.ID_CLIENT',
								'nep_clients.LAST_NAME',
								'nep_clients.FIRST_NAME',
								'nep_clients.BIRTH_DATE',
								'nep_clients.MSISDN',
								'nep_souscriptions.ID_SOUSCRIPTION',
								'nep_souscriptions.MONTANT_SOUSCRIPTION',
								'nep_souscriptions.DATE_SOUSCRIPTION',
								'nep_souscriptions.ID_CLIENT',
								'nep_paiements.ID_PAIEMENT',
								'nep_paiements.MONTANT_PAIEMENT',
								'nep_paiements.DATE_PAIEMENT',
								'nep_paiements.ID_SOUSCRIPTION',
								'nep_beneficiaires.ID_BENEFICIAIRE',
								'nep_beneficiaires.NOM_BENEFICIAIRE',
								'nep_beneficiaires.TELEPHONE_BENEFICIAIRE'
							)
							->where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
							->where('nep_paiements.ETAT_PAIEMENT','01')
							->orderBy('nep_souscriptions.DATE_SOUSCRIPTION', 'desc')
							->paginate($n);
		}

        public function getPaginate($n, $name){
            return $this->transaction
                            ->join('nep_souscriptions', 'factures.REFERENCE', '=', 'nep_souscriptions.REFERENCE_SOUSCRIPTION')
                            ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                            ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
                            ->select(
                                'factures.REFERENCE',
                                'factures.AMOUNT',
                                'factures.Date_transaction',
                                'nep_beneficiaires.NOM_BENEFICIAIRE',
                                'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
                                'nep_clients.LAST_NAME',
                                'nep_clients.FIRST_NAME',
                                'nep_clients.BIRTH_DATE',
                                'nep_clients.MSISDN',
                                'nep_souscriptions.ID_CLIENT')
                            ->where('REFERENCE', 'LIKE', "%{$name}%")
                            ->where('RESPONSE_CODE', '01')
							->orderBy('factures.Date_transaction', 'desc')
                            ->paginate($n);
        }


		public function nepSouscriptionState($n){
            return $this->nepsouscription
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
								'nep_souscriptions.ID_SOUSCRIPTION',
								'nep_souscriptions.DATE_SOUSCRIPTION')
                            ->where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
							->orderBy('nep_souscriptions.DATE_SOUSCRIPTION', 'desc')
                            ->paginate($n);
        }

		public function nepSouscriptionStateSearch($n, $search, $begin, $end){
            return $this->nepsouscription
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
								'nep_souscriptions.DATE_SOUSCRIPTION')
							->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin, $end))
							->where('nep_clients.FIRST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('nep_clients.LAST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('nep_clients.MSISDN', 'LIKE', "%{$search}%")
                            ->where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
							->orderBy('nep_souscriptions.DATE_SOUSCRIPTION', 'desc')
                            ->paginate($n);
        }

        // public function activeNepSouscription($n){
        //     return $this->nepsouscription
        //                     ->where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
        //                     ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin, $end))
		// 					->orderBy('nep_souscriptions.DATE_SOUSCRIPTION', 'desc')
        //                     ->paginate($n);
        // }

        public function getPaginateSearch($n, $name, $search){
            return $this->transaction
                            ->join('nep_souscriptions', 'factures.REFERENCE', '=', 'nep_souscriptions.REFERENCE_SOUSCRIPTION')
                            ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                            ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
                            ->select('factures.REFERENCE','factures.AMOUNT','factures.Date_transaction','nep_beneficiaires.NOM_BENEFICIAIRE','nep_clients.LAST_NAME', 'nep_clients.FIRST_NAME', 'nep_souscriptions.ID_CLIENT')
                            ->where('REFERENCE', 'LIKE', "%{$name}%")
                            ->where('nep_clients.FIRST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('nep_clients.LAST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('nep_clients.MSISDN', 'LIKE', "%{$search}%")
							->where('RESPONSE_CODE', '01')
							->orderBy('factures.Date_transaction', 'desc')
                            ->paginate($n);
        }

        public function getPaginateSearchDate($n, $name, $search, $begin, $end){

            return $this->transaction
                            ->join('nep_souscriptions', 'factures.REFERENCE', '=', 'nep_souscriptions.REFERENCE_SOUSCRIPTION')
                            ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                            ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
                            ->select(
                                'factures.REFERENCE',
                                'factures.AMOUNT',
                                'factures.Date_transaction',
                                'nep_beneficiaires.NOM_BENEFICIAIRE',
                                'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
                                'nep_clients.LAST_NAME',
                                'nep_clients.FIRST_NAME',
                                'nep_clients.BIRTH_DATE',
                                'nep_clients.MSISDN',
                                'nep_souscriptions.ID_CLIENT')
                            ->where('REFERENCE', 'LIKE', "%{$name}%")
                            ->whereBetween('factures.Date_transaction', array($begin, $end))
                            ->where('nep_clients.FIRST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('nep_clients.LAST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('nep_clients.MSISDN', 'LIKE', "%{$search}%")
							->where('RESPONSE_CODE', '01')
							->orderBy('factures.Date_transaction', 'desc')
                            ->paginate($n);
        }

        public function getPaginateNepSousRenou($n, $search, $begin, $end){
            return $this->nepclient
							->join('nep_souscriptions', 'nep_clients.ID_CLIENT', '=', 'nep_souscriptions.ID_CLIENT')
							->join('nep_paiements', 'nep_souscriptions.ID_SOUSCRIPTION', '=', 'nep_paiements.ID_SOUSCRIPTION')
							->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
							->select(
								'nep_beneficiaires.NOM_BENEFICIAIRE',
								'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
								'nep_clients.LAST_NAME',
								'nep_clients.FIRST_NAME',
								'nep_clients.BIRTH_DATE',
								'nep_clients.MSISDN',
								'nep_clients.ID_CLIENT',
								'nep_souscriptions.ID_SOUSCRIPTION',
								'nep_souscriptions.MONTANT_SOUSCRIPTION',
								'nep_souscriptions.DATE_SOUSCRIPTION',
								'nep_paiements.MONTANT_PAIEMENT',
								'nep_paiements.DATE_PAIEMENT'
							)
							->groupBy(
								'nep_clients.ID_CLIENT',
								'nep_clients.LAST_NAME',
								'nep_clients.FIRST_NAME',
								'nep_clients.BIRTH_DATE',
								'nep_clients.MSISDN',
								'nep_souscriptions.ID_SOUSCRIPTION',
								'nep_souscriptions.MONTANT_SOUSCRIPTION',
								'nep_souscriptions.DATE_SOUSCRIPTION',
								'nep_souscriptions.ID_CLIENT',
								'nep_paiements.ID_PAIEMENT',
								'nep_paiements.MONTANT_PAIEMENT',
								'nep_paiements.DATE_PAIEMENT',
								'nep_paiements.ID_SOUSCRIPTION',
								'nep_beneficiaires.ID_BENEFICIAIRE',
								'nep_beneficiaires.NOM_BENEFICIAIRE',
								'nep_beneficiaires.TELEPHONE_BENEFICIAIRE'
                            )
                            ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($begin, $end))
                            ->where('nep_clients.FIRST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('nep_clients.LAST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('nep_clients.MSISDN', 'LIKE', "%{$search}%")
							->where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
							->where('nep_paiements.ETAT_PAIEMENT','01')
							->orderBy('nep_souscriptions.DATE_SOUSCRIPTION', 'desc')
							->paginate($n);
        }

    }
?>
