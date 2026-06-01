<?php

    namespace App\Repositories;

    use App\Models\Nafpaiement;
    use App\Models\Nafclient;
    use App\Models\Nafsouscription;

    use Illuminate\Support\Facades\DB;

    class NafRepository
    {
        protected $transaction;
        protected $nafclient;
        protected $nafsouscription;

        public function __construct(
            Nafpaiement $transaction,
            Nafclient $nafclient,
            Nafsouscription $nafsouscription)
        {
            $this->transaction = $transaction;
            $this->nafclient = $nafclient;
            $this->nafsouscription = $nafsouscription;
        }

        public function getPaginate($n){
            return $this->transaction
                            ->join('naf_souscriptions', 'naf_paiements.ID_SOUSCRIPTION', '=', 'naf_souscriptions.ID_SOUSCRIPTION')
                            ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                            ->select('naf_clients.MSISDN', 'naf_clients.LAST_NAME', 'naf_clients.FIRST_NAME', 'naf_souscriptions.ID_CLIENT', 'naf_paiements.ID_SOUSCRIPTION',  'naf_paiements.MONTANT_PAIEMENT',  'naf_paiements.REFERENCE_PAIEMENT',  'naf_paiements.DATE_PAIEMENT')
                            ->where('ETAT_PAIEMENT', '01')
                            ->orderBy('naf_paiements.DATE_PAIEMENT', 'desc')
                            ->paginate($n);
        }

        public function getPaginateSearch($n, $search, $begin, $end){
            return $this->transaction
                            ->join('naf_souscriptions', 'naf_paiements.ID_SOUSCRIPTION', '=', 'naf_souscriptions.ID_SOUSCRIPTION')
                            ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                            ->select('naf_clients.MSISDN', 'naf_clients.LAST_NAME', 'naf_clients.FIRST_NAME', 'naf_souscriptions.ID_CLIENT', 'naf_paiements.ID_SOUSCRIPTION',  'naf_paiements.MONTANT_PAIEMENT',  'naf_paiements.REFERENCE_PAIEMENT',  'naf_paiements.DATE_PAIEMENT')
                            ->whereBetween('naf_paiements.DATE_PAIEMENT', array($begin, $end))
                            ->where('naf_clients.FIRST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('naf_clients.LAST_NAME', 'LIKE', "%{$search}%")
                            ->orWhere('naf_clients.MSISDN', 'LIKE', "%{$search}%")
                            ->where('ETAT_PAIEMENT', '01')
							->orderBy('naf_paiements.DATE_PAIEMENT', 'desc')
                            ->paginate($n);
        }

        public function getNafClient(){
            return $this->nafclient
                            ->join('naf_souscriptions', 'naf_clients.ID_CLIENT', '=', 'naf_souscriptions.ID_CLIENT')
                            ->select('naf_clients.MSISDN','naf_clients.FIRST_NAME','naf_clients.LAST_NAME','naf_souscriptions.ID_SOUSCRIPTION')
                            ->where('ETAT_SOUSCRIPTION', '01')
                            ->get();
        }

		public function nafPrestations($n){
            return $this->nafsouscription
                            ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                            ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
                            ->select(
                                'naf_beneficiaires.NOM_BENEFICIAIRE',
                                'naf_beneficiaires.TELEPHONE_BENEFICIAIRE',
                                'naf_clients.LAST_NAME',
                                'naf_clients.FIRST_NAME',
                                'naf_clients.BIRTH_DATE',
                                'naf_clients.MSISDN'
                            )
                            ->where('naf_souscriptions.ETAT_SOUSCRIPTION', '00')
                            ->paginate($n);
        }

        public function getDiffDate($id_souscription)
        {
            return $this->nafsouscription
                            ->where('ID_SOUSCRIPTION', '=', $id_souscription)
                            ->select(DB::raw('DATEDIFF(CURRENT_DATE, DATE_SOUSCRIPTION) AS DIFF_DATE'))
                            ->get();
        }

        public function updateSouscriptionEtat($id_souscription)
        {
            return $this->nafsouscription
                            ->where('ID_SOUSCRIPTION', '=', $id_souscription)
                            ->update(['ETAT_SOUSCRIPTION' => '00']);
        }

    }
?>
