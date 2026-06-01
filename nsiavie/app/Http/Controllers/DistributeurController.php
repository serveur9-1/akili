<?php

namespace App\Http\Controllers;

use DataTables;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL; 

use App\Models\Distributeur;

class DistributeurController extends Controller
{
    protected $urlname;

    public function __construct()
    {
        $this->middleware('auth');

        //Current URL
        $this->urlname = URL::current();
    }

    public function addMerchant(Request $request)
    {
        $merchants = Distributeur::where('noms_prenoms', '!=' , "")
            ->orderBy('noms_prenoms', 'desc')
            ->get();

        if($request->ajax()){
            return Datatables::of($merchants)
            ->addIndexColumn()
            ->addColumn('type_merchant_plus', function($row){
                if($row->type_merchant == "1")
                    $text = "Distributeur";
                else
                    $text = "Commercial";

                return $text;
            })
            ->addColumn('status_plus', function($row){
                if($row->status == "1")
                    $text = "Compte actif";
                else
                    $text = "Compte inactif";

                return $text;
            })
            ->addColumn('action', function($row){

                if($row->status == "1")
                    $text = "Désactiver Compte";
                else
                    $text = "Activer Compte";

                $action_url = str_replace("enregistrement", "modification", $this->urlname);

                $html = '<form action="'.$action_url.'" method="post">'.csrf_field().' <div class="header form-group"> <div class="row"> <div class="col-md-3"> <input type="hidden" name="id_merchant" value="'.$row->id.'"> <button type="submit" class="btn bg-gradient-info mt-4">'.$text.'</button> </div></div></div> </form>';

                return $html;
            })
            ->rawColumns(['action', 'type_merchant_plus', 'status_plus'])
            ->make(true);
        }

        return view('disenregistrement');
    }

    public function updateMerchant(Request $request)
    {
        if(empty($request->id_merchant))
            return redirect()->back()->with('errorusermessage', 'Opération échouée! Veuillez prendre contact avec l\'administrateur du site. AKILI vous remercie.');
            
        Distributeur::where('id', $request->id_merchant)->update(['status' => 0]);

        return redirect()->back()->with('successusermessage', 'Opération effectuée avec succès.');
    }
}
