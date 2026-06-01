<?php

    namespace App\Repositories;

    use App\Models\Neppaiement;
    use App\Models\Nepretrait;
    use App\Models\Nepclient;
    use App\Models\Nepsouscription;
    use Illuminate\Support\Facades\DB;

    class NepRepository
    {
        protected $transaction;
        protected $nepretrait;
        protected $nepclient;
        protected $nepsouscription;

        public function __construct(
            Neppaiement $transaction,
            Nepretrait $nepretrait,
            Nepclient $nepclient,
            Nepsouscription $nepsouscription)
        {
            $this->transaction = $transaction;
            $this->nepretrait = $nepretrait;
            $this->nepclient = $nepclient;
            $this->nepsouscription = $nepsouscription;
        }

        public function getPaginate($n)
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
                                ->where('ETAT_PAIEMENT', '01')
								->orderBy('nep_paiements.DATE_PAIEMENT', 'desc')
								->paginate($n);
        }

        public function nepPrestations($n){
            return $this->nepretrait
                            ->join('nep_souscriptions', 'nep_retraits.ID_SOUSCRIPTION', '=', 'nep_souscriptions.ID_SOUSCRIPTION')
                            //->join('nep_paiements', 'nep_retraits.ID_SOUSCRIPTION', '=', 'nep_paiements.ID_SOUSCRIPTION')
                            ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                            ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
                            ->select(
                                'nep_beneficiaires.NOM_BENEFICIAIRE',
                                'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
                                'nep_clients.LAST_NAME',
                                'nep_clients.FIRST_NAME',
                                'nep_clients.BIRTH_DATE',
                                'nep_clients.MSISDN',
                                //DB::raw("SUM(nep_paiements.MONTANT_PAIEMENT) as total_Paiement"),
                                'nep_retraits.MONTANT_RETRAIT',
                                'nep_retraits.TYPE_RETRAIT',
                                'nep_retraits.DATE_RETRAIT',
                                'nep_retraits.REFERENCE_RETRAIT'
                            )
                            ->where('nep_souscriptions.ETAT_SOUSCRIPTION', '01')
                            ->orWhere('nep_souscriptions.ETAT_SOUSCRIPTION', '00')
                            ->orderBy('nep_retraits.DATE_RETRAIT', 'desc')
                            ->paginate($n);
        }

        public function nepPrestationsSearch($n, $search, $begin, $end){
            return $this->nepretrait
                            ->join('nep_souscriptions', 'nep_retraits.ID_SOUSCRIPTION', '=', 'nep_souscriptions.ID_SOUSCRIPTION')
                            //->join('nep_paiements', 'nep_retraits.ID_SOUSCRIPTION', '=', 'nep_paiements.ID_SOUSCRIPTION')
                            ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                            ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
                            ->select(
                                'nep_beneficiaires.NOM_BENEFICIAIRE',
                                'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
                                'nep_clients.LAST_NAME',
                                'nep_clients.FIRST_NAME',
                                'nep_clients.BIRTH_DATE',
                                'nep_clients.MSISDN',
                                'nep_retraits.MONTANT_RETRAIT',
                                'nep_retraits.TYPE_RETRAIT',
                                'nep_retraits.DATE_RETRAIT',
                                'nep_retraits.REFERENCE_RETRAIT'
                            )
                            ->whereBetween('nep_retraits.DATE_RETRAIT', array($begin, $end))
                            ->whereIn('nep_souscriptions.ETAT_SOUSCRIPTION', ['01', '00'])
                            ->where('nep_clients.FIRST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('nep_clients.LAST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('nep_clients.MSISDN', 'LIKE', "%{$search}%")
                            //->groupBy('nep_souscriptions.ID_SOUSCRIPTION')
                            ->orderBy('nep_retraits.DATE_RETRAIT', 'desc')
                            ->paginate($n);
        }

        public function getPaginateSearch($n, $search, $begin, $end)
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
							->orderBy('nep_paiements.DATE_PAIEMENT', 'desc')
                            ->paginate($n);
        }

        public function getPaginateRetrait($n)
        {
            return $this->nepretrait->paginate($n);
        }

        public function getNepClient()
        {
            return $this->nepclient
                            ->join('nep_souscriptions', 'nep_clients.ID_CLIENT', '=', 'nep_souscriptions.ID_CLIENT')
                            ->select('nep_clients.MSISDN','nep_clients.FIRST_NAME','nep_clients.LAST_NAME','nep_souscriptions.ID_SOUSCRIPTION')
                            ->where('ETAT_SOUSCRIPTION', '01')
                            ->get();
        }

        public function getDiffDate($id_souscription)
        {
            return $this->nepsouscription
                            ->where('ID_SOUSCRIPTION', '=', $id_souscription)
                            ->select(DB::raw('DATEDIFF(CURRENT_DATE, DATE_SOUSCRIPTION) AS DIFF_DATE'))
                            ->get();
        }

        public function getTotalBills($id_souscription)
        {
            return $this->transaction
                            ->where('ID_SOUSCRIPTION', '=', $id_souscription)
                            ->where('ETAT_PAIEMENT', '01')
                            ->select(DB::raw('SUM(MONTANT_PAIEMENT) AS SOMME'))
                            ->get();
        }

        public function getTotalRetrive($id_souscription)
        {
            return $this->nepretrait
                            ->where('ID_SOUSCRIPTION', '=', $id_souscription)
                            ->select(DB::raw('SUM(MONTANT_RETRAIT) AS SOMME'))
                            ->get();
        }

        public function updateSouscriptionEtat($id_souscription)
        {
            return $this->nepsouscription
                            ->where('ID_SOUSCRIPTION', '=', $id_souscription)
                            ->update(['ETAT_SOUSCRIPTION' => '00']);
        }

    }
?>
