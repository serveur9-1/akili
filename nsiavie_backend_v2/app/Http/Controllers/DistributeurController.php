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
        // $this->middleware('auth');

        //Current URL
        $this->urlname = URL::current();
    }

    public function showMerchant(Request $request)
    {
        $merchants = Distributeur::where('noms_prenoms', '!=' , "")
            ->orderBy('noms_prenoms', 'desc')
            ->get();

        return response()->json(['status' => true, 'merchants' => $merchants]);
    }

    public function addMerchantFromForm(Request $request)
    {
        return response()->json(['status' => true, 'message' => 'Opération effectuée avec succès.']);
    }

    public function addMerchantFromExcelFile(Request $request)
    {
        return response()->json(['status' => true, 'message' => 'Opération effectuée avec succès.']);
    }

    public function updateMerchantStatus(Request $request)
    {
        if(empty($request->id_merchant))
            return response()->json(['status' => true, 'message' => 'Opération échouée! Veuillez prendre contact avec l\'administrateur du site. AKILI vous remercie.']);

        Distributeur::where('id', $request->id_merchant)->update(['status' => 0]);

        return response()->json(['status' => true, 'message' => 'Opération effectuée avec succès.']);
    }
}
