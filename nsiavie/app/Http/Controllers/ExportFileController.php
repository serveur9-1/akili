<?php

namespace App\Http\Controllers;

use DateTime;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

//EXPORTATION
use App\Exports\Exportations;
use App\Jobs\NotifyUserOfCompletedExport;

class ExportFileController extends Controller
{
    private $user;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');

        $this->user = Auth::user();
    }
    
    public function exportExcelFile(Request $request)
    {
        $user = Auth::user();

        if($request->ops === "ResiliationIFOH" || $request->ops === "contratIFOH" || $request->ops === "contratBLEBLE"){
            $request->validate([
                'type' => 'required|string|min:3|max:4',
                'ops' => 'required|string'
            ]);

            $ops = $request->ops;
            $type = $request->type;

            $now = new DateTime();
            $timestamp = $now->getTimestamp();

            if($type == "xlsx"){
                $filename = $ops."_".$timestamp.".xlsx";
            }elseif($type == "csv"){
                $filename = $ops."_".$timestamp.".csv";
            }elseif($type == "xls"){
                $filename = $ops."_".$timestamp.".xls";
            }

            (new Exportations($timestamp, $ops, null, null, $type))->queue($filename, 'public_exports')->chain([
                new NotifyUserOfCompletedExport($user, $filename)
            ]);

            return redirect()->back()->with('message', 'Merci M/Mme '. $user->name. ". Vous recevrez le fichier demandé par e-mail. Veuillez vous assurez que votre adresse e-mail est accessible. MQash vous remercie! ");
        }
        else
        {
            $request->validate([
                'begin' => 'required|string|max:10',
                'end' => 'required|string|max:10',
                'type' => 'required|string|min:3|max:4',
                'ops' => 'required|string'
            ]);
    
            $ops = $request->ops;
            $type = $request->type;
            $inputDateOne = $request->begin;
            $inputDateTwo = $request->end;
    
            $beginDate = new DateTime($inputDateOne);
            $beginDate->format('d/m/Y');
            $endDate = new DateTime($inputDateTwo);
            $endDate->format('d/m/Y'); 
    
            $now = new DateTime();
            $timestamp = $now->getTimestamp();

            if($type == "xlsx"){
                $filename = $ops."_".$timestamp.".xlsx";
            }elseif($type == "csv"){
                $filename = $ops."_".$timestamp.".csv";
            }elseif($type == "xls"){
                $filename = $ops."_".$timestamp.".xls";
            }

            (new Exportations($timestamp, $ops, $beginDate, $endDate, $type))->queue($filename, 'public_exports')->chain([
                new NotifyUserOfCompletedExport($user, $filename)
            ]);

            return redirect()->back()->with('message', 'Merci M/Mme '. $user->name. ". Vous recevrez le fichier demandé par e-mail. Veuillez vous assurez que votre adresse e-mail est accessible. MQash vous remercie! ");

        }
    }

}
