<?php

    namespace App\Repositories;

    use App\Models\Transaction;
    use App\Models\Nafclient;
    use App\Models\Nafsouscription;
    use Illuminate\Models\Support\Facades\DB;

    class NafSousRepository
    {
        protected $transaction;
        protected $nafclient;
        protected $nafsouscription;

        public function __construct(Transaction $transaction, Nafclient $nafclient, Nafsouscription $nafsouscription)
        {
            $this->transaction = $transaction;
            $this->nafclient = $nafclient;
            $this->nafsouscription = $nafsouscription;
        }

        public function getPaginateNaf($n){
			return $this->nafclient
							->join('naf_souscriptions', 'naf_clients.ID_CLIENT', '=', 'naf_souscriptions.ID_CLIENT')
							->join('naf_paiements', 'naf_souscriptions.ID_SOUSCRIPTION', '=', 'naf_paiements.ID_SOUSCRIPTION')
							->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
							->select(
								'naf_beneficiaires.NOM_BENEFICIAIRE',
								'naf_beneficiaires.TELEPHONE_BENEFICIAIRE',
								'naf_clients.LAST_NAME',
								'naf_clients.FIRST_NAME',
								'naf_clients.BIRTH_DATE',
								'naf_clients.MSISDN',
								'naf_clients.ID_CLIENT',
								'naf_souscriptions.ID_SOUSCRIPTION',
								'naf_souscriptions.MONTANT_SOUSCRIPTION',
								'naf_souscriptions.DATE_SOUSCRIPTION',
								'naf_paiements.MONTANT_PAIEMENT',
								'naf_paiements.DATE_PAIEMENT'
							)
							->groupBy(
								'naf_clients.ID_CLIENT',
								'naf_clients.LAST_NAME',
								'naf_clients.FIRST_NAME',
								'naf_clients.BIRTH_DATE',
								'naf_clients.MSISDN',
								'naf_souscriptions.ID_SOUSCRIPTION',
								'naf_souscriptions.MONTANT_SOUSCRIPTION',
								'naf_souscriptions.DATE_SOUSCRIPTION',
								'naf_souscriptions.ID_CLIENT',
								'naf_paiements.ID_PAIEMENT',
								'naf_paiements.MONTANT_PAIEMENT',
								'naf_paiements.DATE_PAIEMENT',
								'naf_paiements.ID_SOUSCRIPTION',
								'naf_beneficiaires.ID_BENEFICIAIRE',
								'naf_beneficiaires.NOM_BENEFICIAIRE',
								'naf_beneficiaires.TELEPHONE_BENEFICIAIRE'
							)
							->where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
							->where('naf_paiements.ETAT_PAIEMENT','01')
							->orderBy('naf_souscriptions.DATE_SOUSCRIPTION', 'desc')
							->paginate($n);
		}

		public function getPaginateNafSousRenou($n, $search, $begin, $end){

			return $this->nafclient
							->join('naf_souscriptions', 'naf_clients.ID_CLIENT', '=', 'naf_souscriptions.ID_CLIENT')
							->join('naf_paiements', 'naf_souscriptions.ID_SOUSCRIPTION', '=', 'naf_paiements.ID_SOUSCRIPTION')
							->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
							->select(
								'naf_beneficiaires.NOM_BENEFICIAIRE',
								'naf_beneficiaires.TELEPHONE_BENEFICIAIRE',
								'naf_clients.LAST_NAME',
								'naf_clients.FIRST_NAME',
								'naf_clients.BIRTH_DATE',
								'naf_clients.MSISDN',
								'naf_clients.ID_CLIENT',
								'naf_souscriptions.ID_SOUSCRIPTION',
								'naf_souscriptions.MONTANT_SOUSCRIPTION',
								'naf_souscriptions.DATE_SOUSCRIPTION',
								'naf_paiements.MONTANT_PAIEMENT',
								'naf_paiements.DATE_PAIEMENT'
							)
							->groupBy(
								'naf_clients.ID_CLIENT',
								'naf_clients.LAST_NAME',
								'naf_clients.FIRST_NAME',
								'naf_clients.BIRTH_DATE',
								'naf_clients.MSISDN',
								'naf_souscriptions.ID_SOUSCRIPTION',
								'naf_souscriptions.MONTANT_SOUSCRIPTION',
								'naf_souscriptions.DATE_SOUSCRIPTION',
								'naf_souscriptions.ID_CLIENT',
								'naf_paiements.ID_PAIEMENT',
								'naf_paiements.MONTANT_PAIEMENT',
								'naf_paiements.DATE_PAIEMENT',
								'naf_paiements.ID_SOUSCRIPTION',
								'naf_beneficiaires.ID_BENEFICIAIRE',
								'naf_beneficiaires.NOM_BENEFICIAIRE',
								'naf_beneficiaires.TELEPHONE_BENEFICIAIRE'
							)
							->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin, $end))
							->where('naf_clients.FIRST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('naf_clients.LAST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('naf_clients.MSISDN', 'LIKE', "%{$search}%")
							->where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
							->where('naf_paiements.ETAT_PAIEMENT','01')
							->orderBy('naf_souscriptions.DATE_SOUSCRIPTION', 'desc')
							->paginate($n);
		}

        public function getPaginate($n, $name){
            return $this->transaction
                                ->join('naf_souscriptions', 'factures.REFERENCE', '=', 'naf_souscriptions.REFERENCE_SOUSCRIPTION')
                                ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                                ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
                                ->select(
                                    'factures.REFERENCE',
                                    'factures.AMOUNT',
                                    'factures.Date_transaction',
                                    'naf_beneficiaires.NOM_BENEFICIAIRE',
                                    'naf_beneficiaires.TELEPHONE_BENEFICIAIRE',
									'naf_beneficiaires.TYPE_BENEFICIAIRE',
                                    'naf_clients.LAST_NAME',
                                    'naf_clients.FIRST_NAME',
                                    'naf_clients.BIRTH_DATE',
                                    'naf_clients.MSISDN',
                                    'naf_souscriptions.ID_CLIENT')
                                ->where('REFERENCE', 'LIKE', "%{$name}%")
                                ->where('RESPONSE_CODE', '01')
								->orderBy('factures.Date_transaction', 'desc')
                                ->paginate($n);
        }

        public function nafSouscriptionState($n){
            return $this->nafsouscription
                            ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                            ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
                            ->select(
                                'naf_beneficiaires.NOM_BENEFICIAIRE',
                                'naf_beneficiaires.TELEPHONE_BENEFICIAIRE',
                                'naf_clients.LAST_NAME',
                                'naf_clients.FIRST_NAME',
                                'naf_clients.BIRTH_DATE',
                                'naf_clients.MSISDN',
                                'naf_souscriptions.MONTANT_SOUSCRIPTION',
								'naf_souscriptions.PROCHAIN_PAIEMENT',
								'naf_souscriptions.DATE_SOUSCRIPTION')
                            ->where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
							->orderBy('naf_souscriptions.DATE_SOUSCRIPTION', 'desc')
                            ->paginate($n);
        }

		public function nafSouscriptionStateSearch($n, $search, $begin, $end){
            return $this->nafsouscription
                            ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                            ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
                            ->select(
                                'naf_beneficiaires.NOM_BENEFICIAIRE',
                                'naf_beneficiaires.TELEPHONE_BENEFICIAIRE',
                                'naf_clients.LAST_NAME',
                                'naf_clients.FIRST_NAME',
                                'naf_clients.BIRTH_DATE',
                                'naf_clients.MSISDN',
                                'naf_souscriptions.MONTANT_SOUSCRIPTION',
								'naf_souscriptions.PROCHAIN_PAIEMENT',
								'naf_souscriptions.DATE_SOUSCRIPTION')
							->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($begin, $end))
							->where('naf_clients.FIRST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('naf_clients.LAST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('naf_clients.MSISDN', 'LIKE', "%{$search}%")
                            ->where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
							->orderBy('naf_souscriptions.DATE_SOUSCRIPTION', 'desc')
                            ->paginate($n);
        }

        public function getPaginateSearch($n, $name, $search){
            return $this->transaction
                                ->join('naf_souscriptions', 'factures.REFERENCE', '=', 'naf_souscriptions.REFERENCE_SOUSCRIPTION')
                                ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                                ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
                                ->select('factures.REFERENCE','factures.AMOUNT','factures.Date_transaction','naf_beneficiaires.NOM_BENEFICIAIRE','naf_clients.LAST_NAME', 'naf_clients.FIRST_NAME', 'naf_souscriptions.ID_CLIENT')
                                ->where('REFERENCE', 'LIKE', "%{$name}%")
                                ->where('naf_clients.FIRST_NAME', 'LIKE', "%{$search}%")
                                ->orWhere('naf_clients.LAST_NAME', 'LIKE', "%{$search}%")
                                ->orWhere('naf_clients.MSISDN', 'LIKE', "%{$search}%")
								->where('RESPONSE_CODE', '01')
								->orderBy('factures.Date_transaction', 'desc')
                                ->paginate($n);
        }

        public function getPaginateSearchDate($n, $name, $search, $begin, $end){
            return $this->transaction
                                ->join('naf_souscriptions', 'factures.REFERENCE', '=', 'naf_souscriptions.REFERENCE_SOUSCRIPTION')
                                ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                                ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
                                ->select(
                                    'factures.REFERENCE',
                                    'factures.AMOUNT',
                                    'factures.Date_transaction',
                                    'naf_beneficiaires.NOM_BENEFICIAIRE',
                                    'naf_beneficiaires.TELEPHONE_BENEFICIAIRE',
                                    'naf_beneficiaires.TYPE_BENEFICIAIRE',
                                    'naf_clients.LAST_NAME',
                                    'naf_clients.FIRST_NAME',
                                    'naf_clients.BIRTH_DATE',
                                    'naf_clients.MSISDN',
                                    'naf_souscriptions.ID_CLIENT')
                                ->where('REFERENCE', 'LIKE', "%{$name}%")
                                ->whereBetween('factures.Date_transaction', array($begin, $end))
                                ->where('naf_clients.FIRST_NAME', 'LIKE', "%{$search}%")
                                ->orWhere('naf_clients.LAST_NAME', 'LIKE', "%{$search}%")
                                ->orWhere('naf_clients.MSISDN', 'LIKE', "%{$search}%")
								->where('RESPONSE_CODE', '01')
								->orderBy('factures.Date_transaction', 'desc')
                                ->paginate($n);
        }

    }
?>
