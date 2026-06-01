<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL; 
use Illuminate\Support\Facades\DB;

use DataTables;

use App\Models\Nepclient;
use App\Models\Nafclient;

use App\Models\Neppaiement;
use App\Models\Nafpaiement;

use App\Models\Nepsouscription;
use App\Models\Nafsouscription;

use App\Models\Transaction;

use App\Models\Nepretrait;

use App\Repositories\NepSousRepository;

class TransactionController extends Controller
{
    protected $nbrPerPage = 50;
    protected $urlname;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(NepSousRepository $NepSousRepository)
    {
        $this->middleware('auth');
        $this->NepSousRepository = $NepSousRepository;

        //Current URL
        $this->urlname = URL::current();
    }
    
    public function indexNaf(Request $request)
    {
        $customers = Nafclient::select(
            'ID_CLIENT as id_client',
            'MSISDN as msisdn',
            'BIRTH_DATE as birthdate',
            'FIRST_NAME as firstname',
            'LAST_NAME as lastname'
        )->get();

        if($request->ajax()){
            return Datatables::of($customers)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<a class="btn bg-gradient-info mt-4 w-70" target="_blank" href="'.$this->urlname.'/'.$row->id_client.'" type="button"> <i class="fa fa-eye me-sm-1"></i> Détails Souscirption </a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        return view('ifoh.souscription');
    }

    public function indexNep(Request $request)
    {
        $customers = Nepclient::select(
            'ID_CLIENT as id_client',
            'MSISDN as msisdn',
            'BIRTH_DATE as birthdate',
            'FIRST_NAME as firstname',
            'LAST_NAME as lastname'
        )->get();

        if($request->ajax()){
            return Datatables::of($customers)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<a class="btn bg-gradient-info mt-4 w-70" target="_blank" href="'.$this->urlname.'/'.$row->id_client.'" type="button"> <i class="fa fa-eye me-sm-1"></i> Détails Souscirption </a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        return view('bleble.souscription');
    }

    public function nepSouscriptionDetails($id){

        $transaction = Nepsouscription::join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
        ->select(
            'nep_souscriptions.ID_CLIENT as id_client',
            'nep_beneficiaires.NOM_BENEFICIAIRE as nom_beneficiaire',
            'nep_beneficiaires.TELEPHONE_BENEFICIAIRE as telephone_beneficiaire',
            'nep_souscriptions.MONTANT_SOUSCRIPTION as montant_souscription',
            'nep_souscriptions.DATE_SOUSCRIPTION as date_souscription',
            'nep_souscriptions.REFERENCE_SOUSCRIPTION as reference_souscription',
        )->where("nep_souscriptions.ETAT_SOUSCRIPTION", '=', "01")
        ->where("nep_souscriptions.ID_CLIENT", "=", $id)
        ->first();

        if(empty($transaction))
            return redirect()->back()->with('usermessage', 'Ce client n\'a pas terminé la procédure de souscription');
        else
            return view('bleble.detailsouscription', compact('transaction'));
    }

    public function nafSouscriptionDetails($id){

        $transaction = Nafsouscription::join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
        ->select(
            'naf_souscriptions.ID_CLIENT as id_client',
            'naf_beneficiaires.NOM_BENEFICIAIRE as nom_beneficiaire',
            'naf_beneficiaires.TELEPHONE_BENEFICIAIRE as telephone_beneficiaire',
            'naf_souscriptions.MONTANT_SOUSCRIPTION as montant_souscription',
            'naf_souscriptions.DATE_SOUSCRIPTION as date_souscription',
            'naf_souscriptions.REFERENCE_SOUSCRIPTION as reference_souscription',
        )->where("naf_souscriptions.ETAT_SOUSCRIPTION", '=', "01")
        ->where("naf_souscriptions.ID_CLIENT", "=", $id)
        ->first();

        if(empty($transaction))
            return redirect()->back()->with('usermessage', 'Ce client n\'a pas terminé la procédure de souscription');
        else
            return view('ifoh.detailsouscription', compact('transaction'));
    }

    public function contractIfoh(Request $request)
    {
        $trans = "contratIFOH";

        $contrats = Nafsouscription::join("naf_clients", "naf_souscriptions.ID_CLIENT", "=", "naf_clients.ID_CLIENT")
        ->join("naf_paiements", "naf_souscriptions.ID_SOUSCRIPTION", "=", "naf_paiements.ID_SOUSCRIPTION")
        ->join("naf_beneficiaires", "naf_souscriptions.ID_BENEFICIAIRE", "=", "naf_beneficiaires.ID_BENEFICIAIRE")
        ->select(
            "naf_clients.MSISDN as telephone_souscripteur",
            "naf_clients.LAST_NAME as lastname_souscripteur",
            "naf_clients.FIRST_NAME as firstname_souscripteur",
            "naf_clients.BIRTH_DATE as date_naissance_souscripteur",
            "naf_souscriptions.DATE_SOUSCRIPTION as date_souscription",
            "naf_beneficiaires.NOM_BENEFICIAIRE as fullname_beneficiaire",
            "naf_beneficiaires.TELEPHONE_BENEFICIAIRE as telephone_beneficiaire",
            DB::raw("DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) as nbr_jour_souscription"),
            DB::raw("SUM(naf_paiements.MONTANT_PAIEMENT) as total_paiement"),
            DB::raw('(CASE WHEN naf_souscriptions.PROCHAIN_PAIEMENT >= CURRENT_DATE THEN "A jour" ELSE "Impayé" END) as etat_contrat ')
        )
        ->where("naf_souscriptions.ETAT_SOUSCRIPTION", "01")
        ->where("naf_paiements.ETAT_PAIEMENT", "01")
        ->groupBy("naf_souscriptions.ID_SOUSCRIPTION")
        ->orderBy("naf_souscriptions.DATE_SOUSCRIPTION", "desc")
        ->get();

        if($request->ajax()){
            return Datatables::of($contrats)
            ->addIndexColumn()
            ->addColumn('fullname_souscripteur', function($row){
                return $row->lastname_souscripteur . " " . $row->firstname_souscripteur ;
            })
            ->addColumn('total_renouvellement', function($row){
                return number_format($row->total_paiement, 0, '.') ;
            })
            ->addColumn('etat_contrat_plus', function($row){
                if($row->etat_contrat === "Impayé")
                    $html = '<span style="color: red;">'.$row->etat_contrat.'</span>';
                else
                    $html = '<strong style="color: green;">'.$row->etat_contrat.'</strong>';

                return $html;
            })
            ->rawColumns(['fullname_souscripteur', 'etat_contrat_plus', 'total_renouvellement'])
            ->make(true);
        }

        return view('ifoh.contrat', compact('trans'));
    }

    public function contractBleble(Request $request)
    {
        $trans = "contratBLEBLE";

        $nbrOfContracts = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION', '=' , '01')->count();

        $contrats = Nepsouscription::join("nep_clients", "nep_souscriptions.ID_CLIENT", "=", "nep_clients.ID_CLIENT")
            ->join("nep_paiements", "nep_souscriptions.ID_SOUSCRIPTION", "=", "nep_paiements.ID_SOUSCRIPTION")
            ->join("nep_beneficiaires", "nep_souscriptions.ID_BENEFICIAIRE", "=", "nep_beneficiaires.ID_BENEFICIAIRE")
            ->select(
                "nep_clients.MSISDN as telephone_souscripteur",
                "nep_clients.LAST_NAME as lastname_souscripteur",
                "nep_clients.FIRST_NAME as firstname_souscripteur",
                "nep_clients.BIRTH_DATE as date_naissance_souscripteur",
                "nep_souscriptions.DATE_SOUSCRIPTION as date_souscription",
                "nep_beneficiaires.NOM_BENEFICIAIRE as fullname_beneficiaire",
                "nep_beneficiaires.TELEPHONE_BENEFICIAIRE as telephone_beneficiaire",
                DB::raw("DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as nbr_jour_souscription"),
                DB::raw("SUM(nep_paiements.MONTANT_PAIEMENT) as total_paiement"),
                DB::raw('(CASE WHEN SUM(nep_paiements.MONTANT_PAIEMENT) != 0 AND SUM(nep_paiements.MONTANT_PAIEMENT) >= ((DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) / 30) * 5000) THEN "A jour" ELSE "Impayé" END) as etat_contrat ')
            )
            ->where("nep_souscriptions.ETAT_SOUSCRIPTION", "01")
            ->where("nep_paiements.ETAT_PAIEMENT", "01")
            ->groupBy("nep_souscriptions.ID_SOUSCRIPTION")
            ->orderBy("nep_souscriptions.DATE_SOUSCRIPTION", "desc")
            ->get();

        if($request->ajax()){
            return Datatables::of($contrats)
            ->addIndexColumn()
            ->addColumn('fullname_souscripteur', function($row){
                return $row->lastname_souscripteur . " " . $row->firstname_souscripteur ;
            })
            ->addColumn('total_renouvellement', function($row){
                return number_format($row->total_paiement, 0, '.') ;
            })
            ->addColumn('etat_contrat_plus', function($row){
                if($row->etat_contrat === "Impayé")
                    $html = '<span style="color: red;">'.$row->etat_contrat.'</span>';
                else
                    $html = '<strong style="color: green;">'.$row->etat_contrat.'</strong>';

                return $html;
            })
            ->rawColumns(['fullname_souscripteur', 'etat_contrat_plus', 'total_renouvellement'])
            ->make(true);
        }

        return view('bleble.contrat', compact('trans', 'nbrOfContracts'));
    }

    public function contractBlebleBenefInconnu(Request $request)
    {
        $contrats = Nepsouscription::join("nep_clients", "nep_souscriptions.ID_CLIENT", "=", "nep_clients.ID_CLIENT")
            ->join("nep_paiements", "nep_souscriptions.ID_SOUSCRIPTION", "=", "nep_paiements.ID_SOUSCRIPTION")
            ->select(
                "nep_clients.MSISDN as telephone_souscripteur",
                "nep_clients.LAST_NAME as lastname_souscripteur",
                "nep_clients.FIRST_NAME as firstname_souscripteur",
                "nep_clients.BIRTH_DATE as date_naissance_souscripteur",
                "nep_souscriptions.DATE_SOUSCRIPTION as date_souscription",
                DB::raw("DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as nbr_jour_souscription"),
                DB::raw("SUM(nep_paiements.MONTANT_PAIEMENT) as total_paiement"),
                DB::raw('(CASE WHEN SUM(nep_paiements.MONTANT_PAIEMENT) != 0 AND SUM(nep_paiements.MONTANT_PAIEMENT) >= ((DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) / 30) * 5000) THEN "A jour" ELSE "Impayé" END) as etat_contrat ')
            )
            ->where("nep_souscriptions.ETAT_SOUSCRIPTION", "01")
            ->where("nep_paiements.ETAT_PAIEMENT", "01")
            ->where("nep_souscriptions.ID_BENEFICIAIRE", "0")
            ->groupBy("nep_souscriptions.ID_SOUSCRIPTION")
            ->orderBy("nep_souscriptions.DATE_SOUSCRIPTION", "desc")
            ->get();

        if($request->ajax()){
            return Datatables::of($contrats)
            ->addIndexColumn()
            ->addColumn('fullname_souscripteur', function($row){
                return $row->lastname_souscripteur . " " . $row->firstname_souscripteur ;
            })
            ->addColumn('total_renouvellement', function($row){
                return number_format($row->total_paiement, 0, '.') ;
            })
            ->addColumn('etat_contrat_plus', function($row){
                if($row->etat_contrat === "Impayé")
                    $html = '<span style="color: red;">'.$row->etat_contrat.'</span>';
                else
                    $html = '<strong style="color: green;">'.$row->etat_contrat.'</strong>';

                return $html;
            })
            ->rawColumns(['fullname_souscripteur', 'etat_contrat_plus', 'total_renouvellement'])
            ->make(true);
        }
    }

    public function contractIfohBenefInconnu(Request $request)
    {
        $contrats = Nafsouscription::join("naf_clients", "naf_souscriptions.ID_CLIENT", "=", "naf_clients.ID_CLIENT")
            ->join("naf_paiements", "naf_souscriptions.ID_SOUSCRIPTION", "=", "naf_paiements.ID_SOUSCRIPTION")
            ->select(
                "naf_clients.MSISDN as telephone_souscripteur",
                "naf_clients.LAST_NAME as lastname_souscripteur",
                "naf_clients.FIRST_NAME as firstname_souscripteur",
                "naf_clients.BIRTH_DATE as date_naissance_souscripteur",
                "naf_souscriptions.DATE_SOUSCRIPTION as date_souscription",
                DB::raw("DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) as nbr_jour_souscription"),
                DB::raw("SUM(naf_paiements.MONTANT_PAIEMENT) as total_paiement"),
                DB::raw('(CASE WHEN naf_souscriptions.PROCHAIN_PAIEMENT >= CURRENT_DATE THEN "A jour" ELSE "Impayé" END) as etat_contrat ')
            )
            ->where("naf_souscriptions.ETAT_SOUSCRIPTION", "01")
            ->where("naf_paiements.ETAT_PAIEMENT", "01")
            ->where("naf_souscriptions.ID_BENEFICIAIRE", "0")
            ->groupBy("naf_souscriptions.ID_SOUSCRIPTION")
            ->orderBy("naf_souscriptions.DATE_SOUSCRIPTION", "desc")
            ->get();

        if($request->ajax()){
            return Datatables::of($contrats)
            ->addIndexColumn()
            ->addColumn('fullname_souscripteur', function($row){
                return $row->lastname_souscripteur . " " . $row->firstname_souscripteur ;
            })
            ->addColumn('total_renouvellement', function($row){
                return number_format($row->total_paiement, 0, '.') ;
            })
            ->addColumn('etat_contrat_plus', function($row){
                if($row->etat_contrat === "Impayé")
                    $html = '<span style="color: red;">'.$row->etat_contrat.'</span>';
                else
                    $html = '<strong style="color: green;">'.$row->etat_contrat.'</strong>';

                return $html;
            })
            ->rawColumns(['fullname_souscripteur', 'etat_contrat_plus', 'total_renouvellement'])
            ->make(true);
        }
    }

    public function contractBlebleNoPayment(Request $request)
    {
        $contrats = Nepsouscription::join("nep_clients", "nep_souscriptions.ID_CLIENT", "=", "nep_clients.ID_CLIENT")
            ->join("nep_beneficiaires", "nep_souscriptions.ID_BENEFICIAIRE", "=", "nep_beneficiaires.ID_BENEFICIAIRE")
            ->whereNotIn('nep_souscriptions.ID_SOUSCRIPTION', function ($query) {
                $query->select('ID_SOUSCRIPTION')->from('nep_paiements')->where("nep_paiements.ETAT_PAIEMENT", "01");
            })
            ->select(
                "nep_clients.MSISDN as telephone_souscripteur",
                "nep_clients.LAST_NAME as lastname_souscripteur",
                "nep_clients.FIRST_NAME as firstname_souscripteur",
                "nep_clients.BIRTH_DATE as date_naissance_souscripteur",
                "nep_souscriptions.DATE_SOUSCRIPTION as date_souscription",
                "nep_beneficiaires.NOM_BENEFICIAIRE as fullname_beneficiaire",
                "nep_beneficiaires.TELEPHONE_BENEFICIAIRE as telephone_beneficiaire",
                DB::raw("DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as nbr_jour_souscription"),
            )
            ->where("nep_souscriptions.ETAT_SOUSCRIPTION", "01")
            ->groupBy("nep_souscriptions.ID_SOUSCRIPTION")
            ->orderBy("nep_souscriptions.DATE_SOUSCRIPTION", "desc")
            ->get();

        if($request->ajax()){
            return Datatables::of($contrats)
            ->addIndexColumn()
            ->addColumn('fullname_souscripteur', function($row){
                return $row->lastname_souscripteur . " " . $row->firstname_souscripteur ;
            })
            ->addColumn('etat_contrat_plus', function($row){
                $html = '<span style="color: red;">Impayé</span>';
                return $html;
            })
            ->rawColumns(['fullname_souscripteur', 'etat_contrat_plus'])
            ->make(true);
        }
    }

    public function contractIfohNoPayment(Request $request)
    {
        $contrats = Nafsouscription::join("naf_clients", "naf_souscriptions.ID_CLIENT", "=", "naf_clients.ID_CLIENT")
            ->join("naf_beneficiaires", "naf_souscriptions.ID_BENEFICIAIRE", "=", "naf_beneficiaires.ID_BENEFICIAIRE")
            ->whereNotIn('naf_souscriptions.ID_SOUSCRIPTION', function ($query) {
                $query->select('ID_SOUSCRIPTION')->from('naf_paiements')->where("naf_paiements.ETAT_PAIEMENT", "01");
            })
            ->select(
                "naf_clients.MSISDN as telephone_souscripteur",
                "naf_clients.LAST_NAME as lastname_souscripteur",
                "naf_clients.FIRST_NAME as firstname_souscripteur",
                "naf_clients.BIRTH_DATE as date_naissance_souscripteur",
                "naf_souscriptions.DATE_SOUSCRIPTION as date_souscription",
                "naf_beneficiaires.NOM_BENEFICIAIRE as fullname_beneficiaire",
                "naf_beneficiaires.TELEPHONE_BENEFICIAIRE as telephone_beneficiaire",
                DB::raw("DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) as nbr_jour_souscription"),
            )
            ->where("naf_souscriptions.ETAT_SOUSCRIPTION", "01")
            ->groupBy("naf_souscriptions.ID_SOUSCRIPTION")
            ->orderBy("naf_souscriptions.DATE_SOUSCRIPTION", "desc")
            ->get();

        if($request->ajax()){
            return Datatables::of($contrats)
            ->addIndexColumn()
            ->addColumn('fullname_souscripteur', function($row){
                return $row->lastname_souscripteur . " " . $row->firstname_souscripteur ;
            })
            ->addColumn('etat_contrat_plus', function($row){
                $html = '<span style="color: red;">Impayé</span>';
                return $html;
            })
            ->rawColumns(['fullname_souscripteur', 'etat_contrat_plus'])
            ->make(true);
        }
    }

    public function contractBlebleNoPaymentBenefInconnu(Request $request)
    {
        $contrats = Nepsouscription::join("nep_clients", "nep_souscriptions.ID_CLIENT", "=", "nep_clients.ID_CLIENT")
            ->whereNotIn('nep_souscriptions.ID_SOUSCRIPTION', function ($query) {
                $query->select('ID_SOUSCRIPTION')->from('nep_paiements')->where("nep_paiements.ETAT_PAIEMENT", "01");
            })
            ->select(
                "nep_clients.MSISDN as telephone_souscripteur",
                "nep_clients.LAST_NAME as lastname_souscripteur",
                "nep_clients.FIRST_NAME as firstname_souscripteur",
                "nep_clients.BIRTH_DATE as date_naissance_souscripteur",
                "nep_souscriptions.DATE_SOUSCRIPTION as date_souscription",
                DB::raw("DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as nbr_jour_souscription"),
            )
            ->where("nep_souscriptions.ETAT_SOUSCRIPTION", "01")
            ->groupBy("nep_souscriptions.ID_SOUSCRIPTION")
            ->orderBy("nep_souscriptions.DATE_SOUSCRIPTION", "desc")
            ->get();

        if($request->ajax()){
            return Datatables::of($contrats)
            ->addIndexColumn()
            ->addColumn('fullname_souscripteur', function($row){
                return $row->lastname_souscripteur . " " . $row->firstname_souscripteur ;
            })
            ->addColumn('etat_contrat_plus', function($row){
                $html = '<span style="color: red;">Impayé</span>';
                return $html;
            })
            ->rawColumns(['fullname_souscripteur', 'etat_contrat_plus'])
            ->make(true);
        }
    }

    public function contractIfohNoPaymentBenefInconnu(Request $request)
    {
        $contrats = Nafsouscription::join("naf_clients", "naf_souscriptions.ID_CLIENT", "=", "naf_clients.ID_CLIENT")
            ->whereNotIn('naf_souscriptions.ID_SOUSCRIPTION', function ($query) {
                $query->select('ID_SOUSCRIPTION')->from('naf_paiements')->where("naf_paiements.ETAT_PAIEMENT", "01");
            })
            ->select(
                "naf_clients.MSISDN as telephone_souscripteur",
                "naf_clients.LAST_NAME as lastname_souscripteur",
                "naf_clients.FIRST_NAME as firstname_souscripteur",
                "naf_clients.BIRTH_DATE as date_naissance_souscripteur",
                "naf_souscriptions.DATE_SOUSCRIPTION as date_souscription",
                DB::raw("DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) as nbr_jour_souscription"),
            )
            ->where("naf_souscriptions.ETAT_SOUSCRIPTION", "01")
            ->groupBy("naf_souscriptions.ID_SOUSCRIPTION")
            ->orderBy("naf_souscriptions.DATE_SOUSCRIPTION", "desc")
            ->get();

        if($request->ajax()){
            return Datatables::of($contrats)
            ->addIndexColumn()
            ->addColumn('fullname_souscripteur', function($row){
                return $row->lastname_souscripteur . " " . $row->firstname_souscripteur ;
            })
            ->addColumn('etat_contrat_plus', function($row){
                $html = '<span style="color: red;">Impayé</span>';
                return $html;
            })
            ->rawColumns(['fullname_souscripteur', 'etat_contrat_plus'])
            ->make(true);
        }
    }

    public function resiliationNep(Request $request)
    {
        $trans = "PrestationBLEBLE";
        
        $retraits = Nepretrait::join('nep_souscriptions', 'nep_retraits.ID_SOUSCRIPTION', '=', 'nep_souscriptions.ID_SOUSCRIPTION')
        ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
        ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
        ->select(
            'nep_beneficiaires.NOM_BENEFICIAIRE as nom_beneficiaire',
            'nep_beneficiaires.TELEPHONE_BENEFICIAIRE as telephone_beneficiaire',
            'nep_clients.LAST_NAME as lastname',
            'nep_clients.FIRST_NAME as firstname',
            'nep_clients.MSISDN as telephone_souscripteur',
            'nep_retraits.MONTANT_RETRAIT as montant_retrait',
            'nep_retraits.TYPE_RETRAIT as type_retrait',
            'nep_retraits.DATE_RETRAIT as date_retrait',
            'nep_retraits.REFERENCE_RETRAIT as reference_retrait'
        )
        ->where('nep_souscriptions.ETAT_SOUSCRIPTION', '01')
        ->orWhere('nep_souscriptions.ETAT_SOUSCRIPTION', '00')
        ->orderBy('nep_retraits.DATE_RETRAIT', 'desc')
        ->get();

        if($request->ajax()){
            return Datatables::of($retraits)
            ->addIndexColumn()
            ->addColumn('fullname_souscripteur', function($row){
                return $row->lastname . " " . $row->firstname ;
            })
            ->rawColumns(['fullname_souscripteur'])
            ->make(true);
        }

        return view('bleble.prestation', compact('trans'));
    }

    public function resiliationNaf(Request $request)
    {
        $trans = "ResiliationIFOH";

        $retraits = Nafsouscription::join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
        ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
        ->select(
            'naf_clients.MSISDN as telephone_souscripteur',
            'naf_clients.LAST_NAME as lastname',
            'naf_clients.FIRST_NAME as firstname',
            'naf_clients.BIRTH_DATE as date_naissance_souscripteur',
            'naf_beneficiaires.NOM_BENEFICIAIRE as fullname_beneficiaire',
            'naf_beneficiaires.TELEPHONE_BENEFICIAIRE as telephone_beneficiaire'
        )
        ->where('naf_souscriptions.ETAT_SOUSCRIPTION', '00')
        ->get();

        if($request->ajax()){
            return Datatables::of($retraits)
            ->addIndexColumn()
            ->addColumn('fullname_souscripteur', function($row){
                return $row->lastname . " " . $row->firstname ;
            })
            ->rawColumns(['fullname_souscripteur'])
            ->make(true);
        }

        return view('ifoh.resiliation', compact('trans'));
    }

    public function paiementNep(Request $request)
    {
        $souscriptions = Nepsouscription::join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
        ->select(
            'nep_clients.LAST_NAME as lastname',
            'nep_clients.FIRST_NAME as firstname',
            'nep_souscriptions.ID_SOUSCRIPTION as id_souscription',
            'nep_souscriptions.REFERENCE_SOUSCRIPTION as reference_souscription',
            'nep_souscriptions.MONTANT_SOUSCRIPTION as montant_souscription',
            'nep_souscriptions.DATE_SOUSCRIPTION as date_souscription'
        )
        ->where("nep_souscriptions.ETAT_SOUSCRIPTION", '=', '01')
        ->orderBy("nep_souscriptions.DATE_SOUSCRIPTION", "desc")
        ->get();

        if($request->ajax()){
            return Datatables::of($souscriptions)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<a class="btn bg-gradient-info mt-4 w-100" href="'.$this->urlname.'/'.$row->id_souscription.'" type="button"> <i class="fa fa-eye me-sm-1"></i> Détails Paiements </a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        return view('bleble.renouvellement');
    }

    public function nepPaiementDetails($id, Request $request)
    {
        $id_souscrption = (empty($id)? $request->id : $id);

        $contrat = Neppaiement::join('nep_souscriptions', 'nep_paiements.ID_SOUSCRIPTION', '=', 'nep_souscriptions.ID_SOUSCRIPTION')
        ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
        ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
        ->select(
            'nep_clients.LAST_NAME as lastname',
            'nep_clients.FIRST_NAME as firstname',
            'nep_clients.MSISDN as telephone',
            'nep_beneficiaires.NOM_BENEFICIAIRE as benefname',
            'nep_beneficiaires.TELEPHONE_BENEFICIAIRE as beneftelephone',
            'nep_paiements.ID_SOUSCRIPTION',
            DB::raw('SUM(nep_paiements.MONTANT_PAIEMENT) as totalpaiement'),
            DB::raw('DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as nbrjrpaiement'), 
            DB::raw('(CASE WHEN SUM(nep_paiements.MONTANT_PAIEMENT) != 0 AND SUM(nep_paiements.MONTANT_PAIEMENT) >= ((DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) / 30) * 5000) THEN "A jour" ELSE "Impayé" END) as etatcontrat') 
        )
        ->where('nep_paiements.ID_SOUSCRIPTION', '=', $id_souscrption)
        ->where('nep_paiements.ETAT_PAIEMENT', '=', '01')
        ->get();

        if(!empty($contrat[0])){

            $paiements = Neppaiement::select(
                'ID_SOUSCRIPTION as id_souscription',
                'REFERENCE_PAIEMENT as reference_paiement',
                'MONTANT_PAIEMENT as montant_paiement',
                'DATE_PAIEMENT as date_paiement'
            )
            ->where('ID_SOUSCRIPTION', '=', $contrat[0]->ID_SOUSCRIPTION)
            ->where('ETAT_PAIEMENT', '=', '01')
            ->get();
    
            if($request->ajax()){
                return Datatables::of($paiements)
                ->addIndexColumn()
                ->make(true);
            }
    
            return view('bleble.detailrenouvellement', compact('contrat', 'id'));
        }else{
            return redirect()->back()->with('usermessage', 'Une erreur s\'est produite lors de la vérification de l\'état du client sélectionné. Veuillez contacter l\'adminstrateur du site.');
        }        
    }

    public function nafPaiementDetails($id, Request $request)
    {
        $id_souscrption = (empty($id)? $request->id : $id);

        $contrat = Nafpaiement::join('naf_souscriptions', 'naf_paiements.ID_SOUSCRIPTION', '=', 'naf_souscriptions.ID_SOUSCRIPTION')
        ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
        ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
        ->select(
            'naf_clients.LAST_NAME as lastname',
            'naf_clients.FIRST_NAME as firstname',
            'naf_clients.MSISDN as telephone',
            'naf_beneficiaires.NOM_BENEFICIAIRE as benefname',
            'naf_beneficiaires.TELEPHONE_BENEFICIAIRE as beneftelephone',
            'naf_paiements.ID_SOUSCRIPTION',
            DB::raw('SUM(naf_paiements.MONTANT_PAIEMENT) as totalpaiement'),
            DB::raw('DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) as nbrjrpaiement'), 
            DB::raw('(CASE WHEN SUM(naf_paiements.MONTANT_PAIEMENT) != 0 AND SUM(naf_paiements.MONTANT_PAIEMENT) >= ((DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) / 30) * 5000) THEN "A jour" ELSE "Impayé" END) as etatcontrat') 
        )
        ->where('naf_paiements.ID_SOUSCRIPTION', '=', $id_souscrption)
        ->where('naf_paiements.ETAT_PAIEMENT', '=', '01')
        ->get();

        if(!empty($contrat[0])){

            $paiements = Nafpaiement::select(
                'ID_SOUSCRIPTION as id_souscription',
                'REFERENCE_PAIEMENT as reference_paiement',
                'MONTANT_PAIEMENT as montant_paiement',
                'DATE_PAIEMENT as date_paiement'
            )
            ->where('ID_SOUSCRIPTION', '=', $contrat[0]->ID_SOUSCRIPTION)
            ->where('ETAT_PAIEMENT', '=', '01')
            ->get();
    
            if($request->ajax()){
                return Datatables::of($paiements)
                ->addIndexColumn()
                ->make(true);
            }
    
            return view('ifoh.detailrenouvellement', compact('contrat', 'id'));
        }else{
            return redirect()->back()->with('usermessage', 'Une erreur s\'est produite lors de la vérification de l\'état du client sélectionné. Veuillez contacter l\'adminstrateur du site.');
        }  
    } 

    public function paiementNaf(Request $request)
    {
        $souscriptions = Nafsouscription::join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
        ->select(
            'naf_clients.LAST_NAME as lastname',
            'naf_clients.FIRST_NAME as firstname',
            'naf_souscriptions.ID_SOUSCRIPTION as id_souscription',
            'naf_souscriptions.REFERENCE_SOUSCRIPTION as reference_souscription',
            'naf_souscriptions.MONTANT_SOUSCRIPTION as montant_souscription',
            'naf_souscriptions.DATE_SOUSCRIPTION as date_souscription'
        )
        ->where("naf_souscriptions.ETAT_SOUSCRIPTION", '=', '01')
        ->orderBy("naf_souscriptions.DATE_SOUSCRIPTION", "desc")
        ->get();

        if($request->ajax()){
            return Datatables::of($souscriptions)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<a class="btn bg-gradient-info mt-4 w-100" href="'.$this->urlname.'/'.$row->id_souscription.'" type="button"> <i class="fa fa-eye me-sm-1"></i> Détails Paiements </a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        return view('ifoh.renouvellement');
    }
}
