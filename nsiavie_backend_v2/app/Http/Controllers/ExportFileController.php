<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

use Carbon\Carbon;
use DateTime;
use DateInterval;
use Excel;
use Illuminate\Support\Facades\DB;

//DISTRIBUTEUR
use App\Models\Distributeur;
use App\Models\MerchantsTransactions;

// IFOH
use App\Models\Nafpaiement;
use App\Models\Nafclient;
use App\Models\Nafsouscription;

// BLEBLE
use App\Models\Neppaiement;
use App\Models\Nepretrait;
use App\Models\Nepclient;
use App\Models\Nepsouscription;

//FACTURE
use App\Models\Transaction;

class ExportFileController extends Controller
{
    public function index(){
        return view('mqash');
    }

    public function exportExcelFile(){

        $ops = Input::get('ops');
        $type = Input::get('type');
        $inputDateOne = Input::get('begin');
        $inputDateTwo = Input::get('end');

        $beginDate = new DateTime($inputDateOne);
        $beginDate->format('d/m/Y');
        $endDate = new DateTime($inputDateTwo);
        $endDate->format('d/m/Y');

        if($ops === "SousBlèBlè"){

            $trans = 'NEP_SOUS';
            $excelFileCollections = Transaction::join('nep_souscriptions', 'factures.REFERENCE', '=', 'nep_souscriptions.REFERENCE_SOUSCRIPTION')
                        ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                        ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
                        ->select(
                            'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                            'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                            'nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
                            'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                            'nep_beneficiaires.NOM_BENEFICIAIRE',
                            'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
                            'factures.REFERENCE as REFERENCE',
                            'factures.AMOUNT as MONTANT_SOUSCRIPTION',
                            'factures.Date_transaction as DATE_SOUSCRIPTION'
                            )
                        ->whereBetween('factures.Date_transaction', array($beginDate, $endDate))
                        ->where('REFERENCE', 'LIKE', "%{$trans}%")
                        ->where('RESPONSE_CODE', '01')
                        ->orderBy('factures.Date_transaction', 'desc')
                        ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('BLEBLE SOUSCRIPTION', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);

        }else if($ops === "SousIFOH"){

            $trans = 'NAF_SOUS';
            $excelFileCollections = Transaction::join('naf_souscriptions', 'factures.REFERENCE', '=', 'naf_souscriptions.REFERENCE_SOUSCRIPTION')
                        ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                        ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
                        ->select(
                            'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                            'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                            'naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
                            'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                            'naf_beneficiaires.NOM_BENEFICIAIRE',
                            'naf_beneficiaires.TELEPHONE_BENEFICIAIRE',
                            'naf_beneficiaires.TYPE_BENEFICIAIRE',
                            'factures.REFERENCE',
                            'factures.AMOUNT as MONTANT_SOUSCRIPTION',
                            'factures.Date_transaction as DATE_SOUSCRIPTION'
                            )
                        ->whereBetween('factures.Date_transaction', array($beginDate, $endDate))
                        ->where('REFERENCE', 'LIKE', "%{$trans}%")
                        ->where('RESPONSE_CODE', '01')
                        ->orderBy('factures.Date_transaction', 'desc')
                        ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('IFOH SOUSCRIPTION', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);
        }else if($ops === "payBlèBlè"){

            $excelFileCollections = Neppaiement::join('nep_souscriptions', 'nep_paiements.ID_SOUSCRIPTION', '=', 'nep_souscriptions.ID_SOUSCRIPTION')
                            ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                            ->select(
                                'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                                'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                                'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                                'nep_paiements.REFERENCE_PAIEMENT',
                                'nep_paiements.MONTANT_PAIEMENT',
                                'nep_paiements.DATE_PAIEMENT')
                            ->whereBetween('nep_paiements.DATE_PAIEMENT', array($beginDate, $endDate))
                            ->where('ETAT_PAIEMENT', '01')
                            ->orderBy('nep_paiements.DATE_PAIEMENT', 'desc')
                            ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('payBlèBlè', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);

        }else if($ops === "payIFOH"){

            $excelFileCollections = Nafpaiement::join('naf_souscriptions', 'naf_paiements.ID_SOUSCRIPTION', '=', 'naf_souscriptions.ID_SOUSCRIPTION')
                            ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                            ->select(
                                'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                                'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                                'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                                'naf_paiements.REFERENCE_PAIEMENT',
                                'naf_paiements.MONTANT_PAIEMENT',
                                'naf_paiements.DATE_PAIEMENT'
                            )
                            ->whereBetween('naf_paiements.DATE_PAIEMENT', array($beginDate, $endDate))
                            ->where('ETAT_PAIEMENT', '01')
                            ->orderBy('naf_paiements.DATE_PAIEMENT', 'desc')
                            ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('payIFOH', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);

        }else if($ops === "SOUS_BLEBLE_DIS"){

            $partten = "NEP_SOUS";
            $excelFileCollections = MerchantsTransactions::leftJoin('nep_bonus', 'merchant_transactions.id', '=', 'nep_bonus.id_merchant_transaction')
                            ->join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                            ->join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                            ->join('nep_souscriptions', 'merchant_transactions.id_client', '=', 'nep_souscriptions.ID_CLIENT')
                            ->join('commission', 'merchant.type_merchant', '=', 'commission.type_merchant')
                            ->join('type_merchant', 'merchant.type_merchant', '=', 'type_merchant.id')
                            ->select(
                                'merchant.phoneNo as NUMERO_TELEPHONE_MARCHAND',
                                'merchant.noms_prenoms as NOM_PRENOMS_MARCHAND',
                                DB::raw('
                                    (CASE WHEN nep_souscriptions.DATE_SOUSCRIPTION <= "2020-09-02" THEN (CASE WHEN (commission.produit = "BLEBLE" AND commission.type_transaction = "souscription" AND commission.type_merchant = "2") THEN "2000" ELSE "500" END) ELSE 1500 END) as COMMISSIONS
                                '),
                                'nep_bonus.montant as BONUS',
                                'type_merchant.libelle as TYPES',
                                'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                                'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                                'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                                'merchant_transactions.reference_transaction as REFERENCE_SOUSCRIPTION',
                                'nep_souscriptions.DATE_SOUSCRIPTION'
                            )
                            ->where('commission.produit', 'BLEBLE')
                            ->where('commission.type_transaction', 'souscription')
                            ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($beginDate, $endDate))
                            ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$partten}%")
                            ->where('merchant_transactions.etat_transaction','01')
			    ->orderBy('merchant.noms_prenoms', 'asc')
                            ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('SOUS_BLEBLE_DIS', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);

        }else if($ops === "SOUS_IFOH_DIS"){

            $partten = "NAF_SOUS";
            $excelFileCollections = MerchantsTransactions::leftJoin('naf_bonus', 'merchant_transactions.id', '=', 'naf_bonus.id_merchant_transaction')
                            ->join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                            ->join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                            ->join('naf_souscriptions', 'merchant_transactions.id_client', '=', 'naf_souscriptions.ID_CLIENT')
                            ->join('commission', 'merchant.type_merchant', '=', 'commission.type_merchant')
                            ->join('type_merchant', 'merchant.type_merchant', '=', 'type_merchant.id')
                            ->select(
                                'merchant.phoneNo as NUMERO_TELEPHONE_MARCHAND',
                                'merchant.noms_prenoms as NOM_PRENOMS_MARCHAND',
                                DB::raw('
                                    (CASE WHEN naf_souscriptions.DATE_SOUSCRIPTION <= "2020-09-02" THEN (CASE WHEN (commission.produit = "IFOH" AND commission.type_transaction = "souscription" AND commission.type_merchant = "2") THEN "700" ELSE "500" END) ELSE 1000 END) as COMMISSIONS
                                '),
                                DB::raw('
                                    (CASE WHEN naf_bonus.montant = "" THEN 0 ELSE naf_bonus.montant END) as BONUS
                                '),
                                'type_merchant.libelle as TYPES',
                                'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                                'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                                'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                                'merchant_transactions.reference_transaction as REFERENCE_SOUSCRIPTION',
                                'naf_souscriptions.DATE_SOUSCRIPTION'
                            )
                            ->where('commission.produit', 'IFOH')
                            ->where('commission.type_transaction', 'souscription')
                            ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($beginDate, $endDate))
                            ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$partten}%")
                            ->where('merchant_transactions.etat_transaction','01')
			    ->orderBy('merchant.noms_prenoms', 'asc')
                            ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('SOUS_IFOH_DIS', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);

        }else if($ops === "PAY_BLEBLE_DIS"){

            $partten = "NEP_PAY";
            $excelFileCollections = MerchantsTransactions::join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                            ->join('nep_clients', 'merchant_transactions.id_client', '=', 'nep_clients.ID_CLIENT')
                            ->join('nep_paiements', 'merchant_transactions.reference_transaction', '=', 'nep_paiements.REFERENCE_PAIEMENT')
                            ->join('commission', 'merchant.type_merchant', '=', 'commission.type_merchant')
                            ->join('type_merchant', 'merchant.type_merchant', '=', 'type_merchant.id')
                            ->select(
                                'merchant.phoneNo as NUMERO_TELEPHONE_MARCHAND',
                                'merchant.noms_prenoms as NOM_PRENOMS_MARCHAND',
                                DB::raw('
                                    (CASE WHEN (commission.produit = "BLEBLE" AND commission.type_transaction = "paiement" AND commission.type_merchant = "2") THEN "0" ELSE "0" END) as COMMISSIONS
                                '),
                                'type_merchant.libelle as TYPES',
                                'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                                'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                                'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                                'merchant_transactions.reference_transaction as REFERENCE_SOUSCRIPTION',
                                'nep_paiements.DATE_PAIEMENT'
                            )
                            ->where('commission.produit', 'BLEBLE')
                            ->where('commission.type_transaction', 'paiement')
                            ->whereBetween('nep_paiements.DATE_PAIEMENT', array($beginDate, $endDate))
                            ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$partten}%")
                            ->where('merchant_transactions.etat_transaction','01')
                            ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('PAY_BLEBLE_DIS', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);

        }else if($ops === "PAY_IFOH_DIS"){

            $partten = "NAF_PAY";
            $excelFileCollections = MerchantsTransactions::join('merchant', 'merchant_transactions.id_merchant', '=', 'merchant.id')
                            ->join('naf_clients', 'merchant_transactions.id_client', '=', 'naf_clients.ID_CLIENT')
                            ->join('naf_paiements', 'merchant_transactions.reference_transaction', '=', 'naf_paiements.REFERENCE_PAIEMENT')
                            ->join('commission', 'merchant.type_merchant', '=', 'commission.type_merchant')
                            ->join('type_merchant', 'merchant.type_merchant', '=', 'type_merchant.id')
                            ->select(
                                'merchant.phoneNo as NUMERO_TELEPHONE_MARCHAND',
                                'merchant.noms_prenoms as NOM_PRENOMS_MARCHAND',
                                DB::raw('
                                    (CASE WHEN (commission.produit = "IFOH" AND commission.type_transaction = "paiement" AND commission.type_merchant = "2") THEN "0" ELSE "0" END) as COMMISSIONS
                                '),
                                'type_merchant.libelle as TYPES',
                                'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                                'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                                'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                                'merchant_transactions.reference_transaction as REFERENCE_SOUSCRIPTION',
                                'naf_paiements.DATE_PAIEMENT'
                            )
                            ->where('commission.produit', 'IFOH')
                            ->where('commission.type_transaction', 'paiement')
                            ->whereBetween('naf_paiements.DATE_PAIEMENT', array($beginDate, $endDate))
                            ->where('merchant_transactions.reference_transaction', 'LIKE', "%{$partten}%")
                            ->where('merchant_transactions.etat_transaction','01')
                            ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('PAY_IFOH_DIS', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);

        }else if($ops === "ResiliationIFOH"){

            $excelFileCollections = Nafsouscription::join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                            ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
                            ->select(
                                'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                                'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                                'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                                'naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
                                'naf_beneficiaires.NOM_BENEFICIAIRE',
                                'naf_beneficiaires.TELEPHONE_BENEFICIAIRE'
                            )
                            ->where('naf_souscriptions.ETAT_SOUSCRIPTION', '00')
                            ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('Resiliation IFOH', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);
        }else if($ops === "ResiliationBLEBLE"){

            $excelFileCollections = Nepretrait::join('nep_souscriptions', 'nep_retraits.ID_SOUSCRIPTION', '=', 'nep_souscriptions.ID_SOUSCRIPTION')
                            ->join('nep_paiements', 'nep_retraits.ID_SOUSCRIPTION', '=', 'nep_paiements.ID_SOUSCRIPTION')
                            ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                            ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
                            ->select(
                                'nep_retraits.REFERENCE_RETRAIT',
                                'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                                'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                                'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                                'nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
                                'nep_beneficiaires.NOM_BENEFICIAIRE',
                                'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
                                'nep_retraits.MONTANT_RETRAIT',
                                'nep_retraits.TYPE_RETRAIT',
                                'nep_retraits.DATE_RETRAIT'
                            )
                            ->whereBetween('nep_retraits.DATE_RETRAIT', array($beginDate, $endDate))
                            ->where('nep_souscriptions.ETAT_SOUSCRIPTION', '01')
                            ->orWhere('nep_souscriptions.ETAT_SOUSCRIPTION', '00')
                            ->groupBy('nep_souscriptions.ID_SOUSCRIPTION')
                            ->orderBy('nep_retraits.DATE_RETRAIT', 'desc')
                            ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('Resiliation BLEBLE', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);
        }
    }

    public function exportExcelFileGet($type, $ops){

        if($ops === "SousBlèBlè"){

            $trans = 'NEP_SOUS';
            $excelFileCollections = Transaction::join('nep_souscriptions', 'factures.REFERENCE', '=', 'nep_souscriptions.REFERENCE_SOUSCRIPTION')
                        ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                        ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
                        ->select(
                            'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                            'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                            'nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
                            'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                            'nep_beneficiaires.NOM_BENEFICIAIRE',
                            'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
                            'factures.REFERENCE as REFERENCE',
                            'factures.AMOUNT as MONTANT_SOUSCRIPTION',
                            'factures.Date_transaction as DATE_SOUSCRIPTION'
                            )
                        ->where('REFERENCE', 'LIKE', "%{$trans}%")
                        ->where('RESPONSE_CODE', '01')
                        ->orderBy('factures.Date_transaction', 'desc')
                        ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('BLEBLE SOUSCRIPTION', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);

        }else if($ops === "SousIFOH"){

            $trans = 'NAF_SOUS';
            $excelFileCollections = Transaction::join('naf_souscriptions', 'factures.REFERENCE', '=', 'naf_souscriptions.REFERENCE_SOUSCRIPTION')
                        ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                        ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
                        ->select(
                            'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                            'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                            'naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
                            'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                            'naf_beneficiaires.NOM_BENEFICIAIRE',
                            'naf_beneficiaires.TELEPHONE_BENEFICIAIRE',
                            'naf_beneficiaires.TYPE_BENEFICIAIRE',
                            'factures.REFERENCE',
                            'factures.AMOUNT as MONTANT_SOUSCRIPTION',
                            'factures.Date_transaction as DATE_SOUSCRIPTION'
                        )
                        ->where('REFERENCE', 'LIKE', "%{$trans}%")
                        ->where('RESPONSE_CODE', '01')
                        ->orderBy('factures.Date_transaction', 'desc')
                        ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('IFOH SOUSCRIPTION', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);
        }else if($ops === "payBlèBlè"){

            $excelFileCollections = Neppaiement::join('nep_souscriptions', 'nep_paiements.ID_SOUSCRIPTION', '=', 'nep_souscriptions.ID_SOUSCRIPTION')
                            ->join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                            ->select(
                                'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                                'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                                'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                                'nep_paiements.REFERENCE_PAIEMENT',
                                'nep_paiements.MONTANT_PAIEMENT',
                                'nep_paiements.DATE_PAIEMENT')
                            ->where('ETAT_PAIEMENT', '01')
                            ->orderBy('nep_paiements.DATE_PAIEMENT', 'desc')
                            ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('payBlèBlè', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);

        }else if($ops === "payIFOH"){

            $excelFileCollections = Nafpaiement::join('naf_souscriptions', 'naf_paiements.ID_SOUSCRIPTION', '=', 'naf_souscriptions.ID_SOUSCRIPTION')
                            ->join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                            ->select(
                                'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                                'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                                'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                                'naf_paiements.REFERENCE_PAIEMENT',
                                'naf_paiements.MONTANT_PAIEMENT',
                                'naf_paiements.DATE_PAIEMENT'
                            )
                            ->where('ETAT_PAIEMENT', '01')
                            ->orderBy('naf_paiements.DATE_PAIEMENT', 'desc')
                            ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('payIFOH', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);

        }else if($ops === "SOUS_BLEBLE_DIS"){

        }else if($ops === "SOUS_IFOH_DIS"){

        }else if($ops === "PAY_BLEBLE_DIS"){

        }else if($ops === "PAY_IFOH_DIS"){

        }else if($ops === "ResiliationIFOH"){

            $excelFileCollections = Nafsouscription::join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                            ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
			                ->leftJoin('naf_resiliation', 'naf_souscriptions.ID_SOUSCRIPTION', '=', 'naf_resiliation.ID_SOUSCRIPTION')
                            ->select(
                                'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                                'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                                'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                                'naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
                                'naf_beneficiaires.NOM_BENEFICIAIRE',
                                'naf_beneficiaires.TELEPHONE_BENEFICIAIRE',
                                'naf_resiliation.date_resiliation'
                            )
                            ->where('naf_souscriptions.ETAT_SOUSCRIPTION', '00')
                            ->get();

            $excelFile = $excelFileCollections->toArray();

            return Excel::create($ops, function($excel) use ($excelFile) {
                $excel->sheet('Resiliation IFOH', function($sheet) use ($excelFile)
                {
                    $sheet->fromArray($excelFile);
                });
            })->download($type);
        }else if($ops === "ResiliationBLEBLE"){

        }else if($ops === "contratBlèBlè"){

            /*$excelFileCollections = Nepsouscription::join('nep_clients', 'nep_souscriptions.ID_CLIENT', '=', 'nep_clients.ID_CLIENT')
                ->join('nep_beneficiaires', 'nep_souscriptions.ID_BENEFICIAIRE', '=', 'nep_beneficiaires.ID_BENEFICIAIRE')
                ->leftJoin('nep_paiements', 'nep_souscriptions.ID_SOUSCRIPTION', '=', 'nep_paiements.ID_SOUSCRIPTION')
                ->select(
                    'nep_beneficiaires.NOM_BENEFICIAIRE',
                    'nep_beneficiaires.TELEPHONE_BENEFICIAIRE',
                    'nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                    'nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                    'nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
                    'nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                    'nep_souscriptions.MONTANT_SOUSCRIPTION',
                    'nep_souscriptions.DATE_SOUSCRIPTION',
                    //DB::raw('SUM(nep_paiements.MONTANT_PAIEMENT) as TOTAL_PAIEMENT'),
                    //DB::raw('DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as DIFF_DATE'),
                    DB::raw('(CASE WHEN SUM(nep_paiements.MONTANT_PAIEMENT) >= ((DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION)/30)*1500) THEN "A jour" ELSE "Impayé" END) as ETAT_CONTRAT')
                )
                ->where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                ->orderBy('nep_souscriptions.DATE_SOUSCRIPTION', 'desc')
                ->get();*/

            $excelFileCollectionsPaid = Nepsouscription::fromQuery('SELECT nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR, nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, nep_beneficiaires.NOM_BENEFICIAIRE, nep_beneficiaires.TELEPHONE_BENEFICIAIRE, SUM(nep_paiements.MONTANT_PAIEMENT) as TOTAL_PAIEMENT, nep_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION
                FROM nep_souscriptions, nep_paiements, nep_clients, nep_beneficiaires
                WHERE nep_souscriptions.ETAT_SOUSCRIPTION = "01" AND nep_paiements.ETAT_PAIEMENT = "01" AND nep_souscriptions.ID_SOUSCRIPTION = nep_paiements.ID_SOUSCRIPTION AND nep_clients.ID_CLIENT = nep_souscriptions.ID_CLIENT AND nep_beneficiaires.ID_BENEFICIAIRE = nep_souscriptions.ID_BENEFICIAIRE
                GROUP BY nep_souscriptions.ID_SOUSCRIPTION
                ORDER BY nep_souscriptions.DATE_SOUSCRIPTION DESC
            ');

            $excelFileCollectionsPaidWithoutBenef = Nepsouscription::fromQuery('
                SELECT nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR, nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, SUM(nep_paiements.MONTANT_PAIEMENT) as TOTAL_PAIEMENT, nep_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION
                FROM nep_souscriptions, nep_paiements, nep_clients
                WHERE nep_souscriptions.ETAT_SOUSCRIPTION = "01" AND nep_paiements.ETAT_PAIEMENT = "01" AND nep_souscriptions.ID_SOUSCRIPTION = nep_paiements.ID_SOUSCRIPTION AND nep_clients.ID_CLIENT = nep_souscriptions.ID_CLIENT AND nep_souscriptions.ID_BENEFICIAIRE = "0"
                GROUP BY nep_souscriptions.ID_SOUSCRIPTION
                ORDER BY nep_souscriptions.DATE_SOUSCRIPTION DESC
            ');

            $excelFileCollectionsNotPaid = Nepsouscription::fromQuery('
                SELECT nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR, nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, nep_beneficiaires.NOM_BENEFICIAIRE, nep_beneficiaires.TELEPHONE_BENEFICIAIRE, nep_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION
                FROM nep_souscriptions, nep_clients, nep_beneficiaires
                WHERE nep_souscriptions.ETAT_SOUSCRIPTION = "01" AND nep_souscriptions.ID_SOUSCRIPTION NOT IN (SELECT nep_paiements.ID_SOUSCRIPTION FROM nep_paiements WHERE nep_paiements.ETAT_PAIEMENT = "01") AND nep_clients.ID_CLIENT = nep_souscriptions.ID_CLIENT AND nep_beneficiaires.ID_BENEFICIAIRE = nep_souscriptions.ID_BENEFICIAIRE
                GROUP BY nep_souscriptions.ID_SOUSCRIPTION
                ORDER BY nep_souscriptions.DATE_SOUSCRIPTION DESC
            ');

            $excelFileCollectionsNotPaidWithoutBenef = Nepsouscription::fromQuery('
                SELECT nep_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, nep_clients.LAST_NAME as NOM_SOUSCRIPTEUR, nep_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, nep_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, nep_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, nep_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION
                FROM nep_souscriptions, nep_clients
                WHERE nep_souscriptions.ETAT_SOUSCRIPTION = "01" AND nep_souscriptions.ID_SOUSCRIPTION NOT IN (SELECT nep_paiements.ID_SOUSCRIPTION FROM nep_paiements WHERE nep_paiements.ETAT_PAIEMENT = "01") AND nep_clients.ID_CLIENT = nep_souscriptions.ID_CLIENT AND nep_souscriptions.ID_BENEFICIAIRE = "0"
                GROUP BY nep_souscriptions.ID_SOUSCRIPTION
                ORDER BY nep_souscriptions.DATE_SOUSCRIPTION DESC
            ');

	        $excelFilePaid = $excelFileCollectionsPaid->toArray();
            $excelFileNotPaid = $excelFileCollectionsNotPaid->toArray();
            $excelFilePaidWithoutBenf = $excelFileCollectionsPaidWithoutBenef->toArray();
            $excelFileNotPaidWithoutBenef = $excelFileCollectionsNotPaidWithoutBenef->toArray();

            return Excel::create($ops, function($excel) use ($excelFilePaid, $excelFileNotPaid, $excelFilePaidWithoutBenf, $excelFileNotPaidWithoutBenef) {
                $excel->sheet('CB - Paiements enregistrés(PE)', function($sheetOne) use ($excelFilePaid)
                {
                    $sheetOne->fromArray($excelFilePaid);
                });
                $excel->sheet('CB | PE-Benef Inconnus', function($sheetTwo) use ($excelFilePaidWithoutBenf)
                {
                    $sheetTwo->fromArray($excelFilePaidWithoutBenf);
                });
                $excel->sheet('CB - Aucun PE', function($sheetThree) use ($excelFileNotPaid)
                {
                    $sheetThree->fromArray($excelFileNotPaid);
                });
                $excel->sheet('CB | Aucun PE-Benef Inconnus', function($sheetFour) use ($excelFileNotPaidWithoutBenef)
                {
                    $sheetFour->fromArray($excelFileNotPaidWithoutBenef);
                });
            })->download($type);
        }else if ($ops === "contratIFOH"){
            /*$excelFileCollections = Nafsouscription::join('naf_clients', 'naf_souscriptions.ID_CLIENT', '=', 'naf_clients.ID_CLIENT')
                                    ->join('naf_beneficiaires', 'naf_souscriptions.ID_BENEFICIAIRE', '=', 'naf_beneficiaires.ID_BENEFICIAIRE')
                                    ->join('naf_paiements', 'naf_souscriptions.ID_SOUSCRIPTION', '=', 'naf_paiements.ID_BENEFICIAIRE')
                                    ->select(
                                        'naf_beneficiaires.NOM_BENEFICIAIRE',
                                        'naf_beneficiaires.TELEPHONE_BENEFICIAIRE',
                                        'naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR',
                                        'naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR',
                                        'naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR',
                                        'naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR',
                                        'naf_souscriptions.MONTANT_SOUSCRIPTION',
                                        'naf_souscriptions.DATE_SOUSCRIPTION',
                                        DB::raw('(CASE WHEN naf_souscriptions.PROCHAIN_PAIEMENT >= CURRENT_DATE THEN "A jour" ELSE "Impayé" END) as ETAT_CONTRAT'))
                                    ->where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                                    ->orderBy('naf_souscriptions.DATE_SOUSCRIPTION', 'desc')
                                    ->get();*/

            $excelFileCollectionsPaid = Nepsouscription::fromQuery('SELECT naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR, naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, naf_beneficiaires.NOM_BENEFICIAIRE, naf_beneficiaires.TELEPHONE_BENEFICIAIRE, SUM(naf_paiements.MONTANT_PAIEMENT) as TOTAL_PAIEMENT, naf_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION, (CASE WHEN naf_souscriptions.PROCHAIN_PAIEMENT >= CURRENT_DATE THEN "A jour" ELSE "Impayé" END) as ETAT_CONTRAT
                FROM naf_souscriptions, naf_paiements, naf_clients, naf_beneficiaires
                WHERE naf_souscriptions.ETAT_SOUSCRIPTION = "01" AND naf_paiements.ETAT_PAIEMENT = "01" AND naf_souscriptions.ID_SOUSCRIPTION = naf_paiements.ID_SOUSCRIPTION AND naf_clients.ID_CLIENT = naf_souscriptions.ID_CLIENT AND naf_beneficiaires.ID_BENEFICIAIRE = naf_souscriptions.ID_BENEFICIAIRE
                GROUP BY naf_souscriptions.ID_SOUSCRIPTION
                ORDER BY naf_souscriptions.DATE_SOUSCRIPTION DESC
            ');

            $excelFileCollectionsPaidWithoutBenef = Nepsouscription::fromQuery('
                SELECT naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR, naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, SUM(naf_paiements.MONTANT_PAIEMENT) as TOTAL_PAIEMENT, naf_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION, (CASE WHEN naf_souscriptions.PROCHAIN_PAIEMENT >= CURRENT_DATE THEN "A jour" ELSE "Impayé" END) as ETAT_CONTRAT
                FROM naf_souscriptions, naf_paiements, naf_clients
                WHERE naf_souscriptions.ETAT_SOUSCRIPTION = "01" AND naf_paiements.ETAT_PAIEMENT = "01" AND naf_souscriptions.ID_SOUSCRIPTION = naf_paiements.ID_SOUSCRIPTION AND naf_clients.ID_CLIENT = naf_souscriptions.ID_CLIENT AND naf_souscriptions.ID_BENEFICIAIRE = "0"
                GROUP BY naf_souscriptions.ID_SOUSCRIPTION
                ORDER BY naf_souscriptions.DATE_SOUSCRIPTION DESC
            ');

            $excelFileCollectionsNotPaid = Nepsouscription::fromQuery('
                SELECT naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR, naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, naf_beneficiaires.NOM_BENEFICIAIRE, naf_beneficiaires.TELEPHONE_BENEFICIAIRE, naf_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION
                FROM naf_souscriptions, naf_clients, naf_beneficiaires
                WHERE naf_souscriptions.ETAT_SOUSCRIPTION = "01" AND naf_souscriptions.ID_SOUSCRIPTION NOT IN (SELECT naf_paiements.ID_SOUSCRIPTION FROM naf_paiements WHERE naf_paiements.ETAT_PAIEMENT = "01") AND naf_clients.ID_CLIENT = naf_souscriptions.ID_CLIENT AND naf_beneficiaires.ID_BENEFICIAIRE = naf_souscriptions.ID_BENEFICIAIRE
                GROUP BY naf_souscriptions.ID_SOUSCRIPTION
                ORDER BY naf_souscriptions.DATE_SOUSCRIPTION DESC
            ');

            $excelFileCollectionsNotPaidWithoutBenef = Nepsouscription::fromQuery('
                SELECT naf_clients.MSISDN as NUMERO_TELEPHONE_SOUSCRIPTEUR, naf_clients.LAST_NAME as NOM_SOUSCRIPTEUR, naf_clients.FIRST_NAME as PRENOM_SOUSCRIPTEUR, naf_clients.BIRTH_DATE as DATE_NAISSANCE_SOUSCRIPTEUR, naf_souscriptions.DATE_SOUSCRIPTION, DATEDIFF(CURRENT_DATE, naf_souscriptions.DATE_SOUSCRIPTION) as NBR_JOUR_SOUSCRIPTION
                FROM naf_souscriptions, naf_clients
                WHERE naf_souscriptions.ETAT_SOUSCRIPTION = "01" AND naf_souscriptions.ID_SOUSCRIPTION NOT IN (SELECT naf_paiements.ID_SOUSCRIPTION FROM naf_paiements WHERE naf_paiements.ETAT_PAIEMENT = "01") AND naf_clients.ID_CLIENT = naf_souscriptions.ID_CLIENT AND naf_souscriptions.ID_BENEFICIAIRE = "0"
                GROUP BY naf_souscriptions.ID_SOUSCRIPTION
                ORDER BY naf_souscriptions.DATE_SOUSCRIPTION DESC
            ');

	        $excelFilePaid = $excelFileCollectionsPaid->toArray();
            $excelFileNotPaid = $excelFileCollectionsNotPaid->toArray();
            $excelFilePaidWithoutBenf = $excelFileCollectionsPaidWithoutBenef->toArray();
            $excelFileNotPaidWithoutBenef = $excelFileCollectionsNotPaidWithoutBenef->toArray();

            return Excel::create($ops, function($excel) use ($excelFilePaid, $excelFileNotPaid, $excelFilePaidWithoutBenf, $excelFileNotPaidWithoutBenef) {
                $excel->sheet('CI - Paiements enregistrés(PE)', function($sheetOne) use ($excelFilePaid)
                {
                    $sheetOne->fromArray($excelFilePaid);
                });
                $excel->sheet('CI | PE-Benef Inconnus', function($sheetTwo) use ($excelFilePaidWithoutBenf)
                {
                    $sheetTwo->fromArray($excelFilePaidWithoutBenf);
                });
                $excel->sheet('CI - Aucun PE', function($sheetThree) use ($excelFileNotPaid)
                {
                    $sheetThree->fromArray($excelFileNotPaid);
                });
                $excel->sheet('CI | Aucun PE-Benef Inconnus', function($sheetFour) use ($excelFileNotPaidWithoutBenef)
                {
                    $sheetFour->fromArray($excelFileNotPaidWithoutBenef);
                });
            })->download($type);
        }
    }

    public function exportExcelMqashSubsRev(){

        $produit = Input::get('produit');
        $inputDateOne = Input::get('begin');

        $beginDate = new DateTime($inputDateOne);
        $beginDate->format('d/m/Y');
        $endDate = new DateTime();
        $endDate->format('d/m/Y');

        if($produit === "BLEBLE"){

            $sous = Nepsouscription::select(
                'nep_souscriptions.DATE_SOUSCRIPTION',
                DB::raw("COUNT(nep_souscriptions.ID_SOUSCRIPTION) as Souscriptions_Qte"),
                DB::raw("SUM(nep_souscriptions.MONTANT_SOUSCRIPTION) as Revenu_Souscriptions_Fcfa")
            )
            ->where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
            ->where('nep_souscriptions.DATE_SOUSCRIPTION', '>=' ,$beginDate)
            ->groupBy('nep_souscriptions.DATE_SOUSCRIPTION')
            ->get();

            $pay = Neppaiement::select(
                'nep_paiements.DATE_PAIEMENT',
                DB::raw("COUNT(nep_paiements.ID_PAIEMENT) as Renouvellements_Qte"),
                DB::raw("SUM(nep_paiements.MONTANT_PAIEMENT) as Revenu_Renouvellements_Fcfa")
            )
            ->where('nep_paiements.ETAT_PAIEMENT','01')
            ->where('nep_paiements.DATE_PAIEMENT', '>=' , $beginDate)
            ->groupBy('nep_paiements.DATE_PAIEMENT')
            ->get();

            $excelFileSous= $sous->toArray();
            $excelFilePay = $pay->toArray();

            return Excel::create($produit, function($excel) use ($excelFileSous, $excelFilePay) {
                $excel->sheet('Souscriptions', function($sheet_one) use ($excelFileSous)
                {
                    $sheet_one->fromArray($excelFileSous);
                });
                $excel->sheet('Renouvellements', function($sheet_two) use ($excelFilePay)
                {
                    $sheet_two->fromArray($excelFilePay);
                });
            })->download('xlsx');

        }else if($produit === "IFOH"){

            $sous = Nafsouscription::select(
                'naf_souscriptions.DATE_SOUSCRIPTION',
                DB::raw("COUNT(naf_souscriptions.ID_SOUSCRIPTION) as Souscriptions_Qte"),
                DB::raw("SUM(naf_souscriptions.MONTANT_SOUSCRIPTION) as Revenu_Souscriptions_Fcfa")
            )
            ->where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
            ->where('naf_souscriptions.DATE_SOUSCRIPTION', '>=' ,$beginDate)
            ->groupBy('naf_souscriptions.DATE_SOUSCRIPTION')
            ->get();

            $pay = Nafpaiement::select(
                'naf_paiements.DATE_PAIEMENT',
                DB::raw("COUNT(naf_paiements.ID_PAIEMENT) as Renouvellements_Qte"),
                DB::raw("SUM(naf_paiements.MONTANT_PAIEMENT) as Revenu_Renouvellements_Fcfa")
            )
            ->where('naf_paiements.ETAT_PAIEMENT','01')
            ->where('naf_paiements.DATE_PAIEMENT', '>=' , $beginDate)
            ->groupBy('naf_paiements.DATE_PAIEMENT')
            ->get();

            $excelFileSous= $sous->toArray();
            $excelFilePay = $pay->toArray();

            return Excel::create($produit, function($excel) use ($excelFileSous, $excelFilePay) {
                $excel->sheet('Souscriptions', function($sheet_one) use ($excelFileSous)
                {
                    $sheet_one->fromArray($excelFileSous);
                });
                $excel->sheet('Renouvellements', function($sheet_two) use ($excelFilePay)
                {
                    $sheet_two->fromArray($excelFilePay);
                });
            })->download('xlsx');
        }

    }

    public function exportExcelGraphes(){

        $type_transaction = Input::get('type_transaction');
        $inputDateOne = Input::get('begin');

        $beginDate = new DateTime($inputDateOne);
        $tempBeginDate = new DateTime($inputDateOne);
        $beginDateString = $beginDate->format('d/m/Y');
        $tempBeginDate->format('d/m/Y');

        $endDate = $tempBeginDate->add(new DateInterval('P7D'));
        $endDateString = $endDate->format('d/m/Y');

        $intervalDate = array();
        $dateBegin = new DateTime($inputDateOne);
        $dateBegin->format('d/m/Y');

        for($i=0; $i<7; $i++){
            if($i == 0){
                $intervalDate[$i] = $beginDateString;
            }else{
                $temp = $dateBegin->add(new DateInterval('P1D'));
                $intervalDate[$i] = $temp->format('d/m/Y');
            }
        }

        $temp = 0;
        $nepQte = array();
        $nepRev = array();
        $nafQte = array();
        $nafRev = array();

        if($type_transaction === "souscriptions"){

            foreach($intervalDate as $interval){

                if($temp == 0){

                    $nepQte[$temp] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                        ->where('nep_souscriptions.DATE_SOUSCRIPTION', $beginDate)
                        ->count();

                    $nepRev[$temp] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                            ->where('nep_souscriptions.DATE_SOUSCRIPTION', $beginDate)
                            ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');

                    $nafQte[$temp] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                            ->where('naf_souscriptions.DATE_SOUSCRIPTION', $beginDate)
                            ->count();

                    $nafRev[$temp] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                            ->where('naf_souscriptions.DATE_SOUSCRIPTION', $beginDate)
                            ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');

                }else {

                    $beginDate->add(new DateInterval('P1D'));
                    $beginDate->format('d/m/Y');

                    $nepQte[$temp] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                        ->where('nep_souscriptions.DATE_SOUSCRIPTION', $beginDate)
                        ->count();

                    $nepRev[$temp] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                            ->where('nep_souscriptions.DATE_SOUSCRIPTION', $beginDate)
                            ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');

                    $nafQte[$temp] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                            ->where('naf_souscriptions.DATE_SOUSCRIPTION', $beginDate)
                            ->count();

                    $nafRev[$temp] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                            ->where('naf_souscriptions.DATE_SOUSCRIPTION', $beginDate)
                            ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');

                }

                $temp++;
            }

            return response()->json([
                'type_transaction' => $type_transaction,
                'beginDateString' => $beginDateString,
                'endDateString' => $endDateString,
                'nepQte' => $nepQte,
                'nepRev' => $nepRev,
                'nafQte' => $nafQte,
                'nafRev' => $nafRev,
                'intervalDate' => $intervalDate,
                'status' => true]);

        }
        else if($type_transaction === "paiements"){

            foreach($intervalDate as $interval){

                if($temp == 0){

                    $nepQte[$temp] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                        ->where('nep_paiements.DATE_PAIEMENT', $beginDate)
                        ->count();

                    $nepRev[$temp] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                            ->where('nep_paiements.DATE_PAIEMENT', $beginDate)
                            ->sum('nep_paiements.MONTANT_PAIEMENT');

                    $nafQte[$temp] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                            ->where('naf_paiements.DATE_PAIEMENT', $beginDate)
                            ->count();

                    $nafRev[$temp] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                            ->where('naf_paiements.DATE_PAIEMENT', $beginDate)
                            ->sum('naf_paiements.MONTANT_PAIEMENT');

                }else {

                    $beginDate->add(new DateInterval('P1D'));
                    $beginDate->format('d/m/Y');

                    $nepQte[$temp] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                        ->where('nep_paiements.DATE_PAIEMENT', $beginDate)
                        ->count();

                    $nepRev[$temp] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                            ->where('nep_paiements.DATE_PAIEMENT', $beginDate)
                            ->sum('nep_paiements.MONTANT_PAIEMENT');

                    $nafQte[$temp] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                            ->where('naf_paiements.DATE_PAIEMENT', $beginDate)
                            ->count();

                    $nafRev[$temp] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                            ->where('naf_paiements.DATE_PAIEMENT', $beginDate)
                            ->sum('naf_paiements.MONTANT_PAIEMENT');

                }

                $temp++;
            }

            //dd($nepQte, $nepRev, $nafQte, $nafRev);
            return response()->json([
                'type_transaction' => $type_transaction,
                'beginDateString' => $beginDateString,
                'endDateString' => $endDateString,
                'nepQte' => $nepQte,
                'nepRev' => $nepRev,
                'nafQte' => $nafQte,
                'nafRev' => $nafRev,
                'intervalDate' => $intervalDate,
                'status' => true]);


        }

    }

    public function exportExcelGraphesForMonth(){
        $type_transaction = Input::get('type_transaction');

        $nepQte = array();
        $nepRev = array();
        $nafQte = array();
        $nafRev = array();

        if($type_transaction === "souscriptions"){

            //Décembre
            $nepQte[0] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array("2019-12-01", "2019-12-31"))
                ->count();

            $nepRev[0] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array("2019-12-01", "2019-12-31"))
                        ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');

            $nafQte[0] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                    ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array("2019-12-01", "2019-12-31"))
                    ->count();

            $nafRev[0] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                    ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array("2019-12-01", "2019-12-31"))
                    ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');

            //Janvier
            $nepQte[1] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array("2020-01-01", "2020-01-31"))
                ->count();

            $nepRev[1] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array("2020-01-01", "2020-01-31"))
                        ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');

            $nafQte[1] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                    ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array("2020-01-01", "2020-01-31"))
                    ->count();

            $nafRev[1] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                    ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array("2020-01-01", "2020-01-31"))
                    ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');

            //Février
            $nepQte[2] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array("2020-02-01", "2020-02-29"))
                ->count();

            $nepRev[2] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array("2020-02-01", "2020-02-29"))
                        ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');

            $nafQte[2] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                    ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array("2020-02-01", "2020-02-29"))
                    ->count();

            $nafRev[2] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                    ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array("2020-02-01", "2020-02-29"))
                    ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');

            //Mars
            $nepQte[3] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array("2020-03-01", "2020-03-31"))
                ->count();

            $nepRev[3] = Nepsouscription::where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
                        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array("2020-03-01", "2020-03-31"))
                        ->sum('nep_souscriptions.MONTANT_SOUSCRIPTION');

            $nafQte[3] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                    ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array("2020-03-01", "2020-03-31"))
                    ->count();

            $nafRev[3] = Nafsouscription::where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
                    ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array("2020-03-01", "2020-03-31"))
                    ->sum('naf_souscriptions.MONTANT_SOUSCRIPTION');

                    return response()->json([
                        'type_transaction' => $type_transaction,
                        'nepQte' => $nepQte,
                        'nepRev' => $nepRev,
                        'nafQte' => $nafQte,
                        'nafRev' => $nafRev,
                        'status' => true]);

        }else if($type_transaction === "paiements"){

            // Décembre
            $nepQte[0] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                        ->whereBetween('nep_paiements.DATE_PAIEMENT', array("2019-12-01", "2019-12-31"))
                        ->count();

            $nepRev[0] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                    ->whereBetween('nep_paiements.DATE_PAIEMENT', array("2019-12-01", "2019-12-31"))
                    ->sum('nep_paiements.MONTANT_PAIEMENT');

            $nafQte[0] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                    ->whereBetween('naf_paiements.DATE_PAIEMENT', array("2019-12-01", "2019-12-31"))
                    ->count();

            $nafRev[0] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                    ->whereBetween('naf_paiements.DATE_PAIEMENT', array("2019-12-01", "2019-12-31"))
                    ->sum('naf_paiements.MONTANT_PAIEMENT');

            // Janvier
            $nepQte[1] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                        ->whereBetween('nep_paiements.DATE_PAIEMENT', array("2020-01-01", "2020-01-31"))
                        ->count();

            $nepRev[1] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                    ->whereBetween('nep_paiements.DATE_PAIEMENT', array("2020-01-01", "2020-01-31"))
                    ->sum('nep_paiements.MONTANT_PAIEMENT');

            $nafQte[1] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                    ->whereBetween('naf_paiements.DATE_PAIEMENT', array("2020-01-01", "2020-01-31"))
                    ->count();

            $nafRev[1] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                    ->whereBetween('naf_paiements.DATE_PAIEMENT', array("2020-01-01", "2020-01-31"))
                    ->sum('naf_paiements.MONTANT_PAIEMENT');

            // Février
            $nepQte[2] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                        ->whereBetween('nep_paiements.DATE_PAIEMENT', array("2020-02-01", "2020-02-29"))
                        ->count();

            $nepRev[2] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                    ->whereBetween('nep_paiements.DATE_PAIEMENT', array("2020-02-01", "2020-02-29"))
                    ->sum('nep_paiements.MONTANT_PAIEMENT');

            $nafQte[2] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                    ->whereBetween('naf_paiements.DATE_PAIEMENT', array("2020-02-01", "2020-02-29"))
                    ->count();

            $nafRev[2] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                    ->whereBetween('naf_paiements.DATE_PAIEMENT', array("2020-02-01", "2020-02-29"))
                    ->sum('naf_paiements.MONTANT_PAIEMENT');

            // Mars
            $nepQte[3] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                        ->whereBetween('nep_paiements.DATE_PAIEMENT', array("2020-03-01", "2020-03-31"))
                        ->count();

            $nepRev[3] = Neppaiement::where('nep_paiements.ETAT_PAIEMENT','01')
                    ->whereBetween('nep_paiements.DATE_PAIEMENT', array("2020-03-01", "2020-03-31"))
                    ->sum('nep_paiements.MONTANT_PAIEMENT');

            $nafQte[3] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                    ->whereBetween('naf_paiements.DATE_PAIEMENT', array("2020-03-01", "2020-03-31"))
                    ->count();

            $nafRev[3] = Nafpaiement::where('naf_paiements.ETAT_PAIEMENT','01')
                    ->whereBetween('naf_paiements.DATE_PAIEMENT', array("2020-03-01", "2020-03-31"))
                    ->sum('naf_paiements.MONTANT_PAIEMENT');

            return response()->json([
                'type_transaction' => $type_transaction,
                'nepQte' => $nepQte,
                'nepRev' => $nepRev,
                'nafQte' => $nafQte,
                'nafRev' => $nafRev,
                'status' => true]);
        }
    }

    /*
     while($beginDate <= $endDate){
            $nep = Nepsouscription::select(
                'nep_souscriptions.DATE_SOUSCRIPTION',
                DB::raw("COUNT(nep_souscriptions.ID_SOUSCRIPTION) as Souscriptions_Qte"),
                DB::raw("SUM(nep_souscriptions.MONTANT_SOUSCRIPTION) as Revenu_Souscriptions_Fcfa")
            )
            ->where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
            ->where('nep_souscriptions.DATE_SOUSCRIPTION', $beginDate)
            ->get();

            $naf = Neppaiement::select(
                'nep_paiements.DATE_PAIEMENT',
                DB::raw("COUNT(nep_paiements.ID_PAIEMENT) as Renouvellements_Qte"),
                DB::raw("SUM(nep_paiements.MONTANT_PAIEMENT) as Revenu_Renouvellements_Fcfa")
            )
            ->where('nep_paiements.ETAT_PAIEMENT','01')
            ->where('nep_paiements.DATE_PAIEMENT', $beginDate)
            ->get();

            $excelFileCollectionsSubscriptions[$temp] = $nep->toArray();
            $excelFileCollectionsPayments[$temp] = $naf->toArray();

            $beginDate->add(new DateInterval('P1D'));
            $temp++;
        }

        $excelFile[0] = $excelFileCollectionsSubscriptions;
        $excelFile[1] = $excelFileCollectionsPayments;

        //dd($excelFileCollectionsSubscriptions);

        return Excel::create($produit, function($excel) use ($excelFileCollectionsSubscriptions, $excelFileCollectionsPayments) {
            $excel->sheet('Souscriptions', function($sheet_one) use ($excelFileCollectionsSubscriptions)
            {
                $sheet_one->fromArray($excelFileCollectionsSubscriptions);
            });
            $excel->sheet('Renouvellement', function($sheet_two) use ($excelFileCollectionsPayments)
            {
                $sheet_two->fromArray($excelFileCollectionsPayments);
            });
        })->download('xlsx');

        $nepQte = Nepsouscription::select(
            'nep_souscriptions.DATE_SOUSCRIPTION',
            DB::raw("COUNT(nep_souscriptions.ID_SOUSCRIPTION) as Souscriptions_Qte")
        )
        ->where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($beginDate, $endDate))
        ->groupBy('nep_souscriptions.DATE_SOUSCRIPTION')
        ->get();

        $nepRev = Nepsouscription::select(
            'nep_souscriptions.DATE_SOUSCRIPTION',
            DB::raw("SUM(nep_souscriptions.MONTANT_SOUSCRIPTION) as Revenu_Souscriptions_Fcfa")
        )
        ->where('nep_souscriptions.ETAT_SOUSCRIPTION','01')
        ->whereBetween('nep_souscriptions.DATE_SOUSCRIPTION', array($beginDate, $endDate))
        ->groupBy('nep_souscriptions.DATE_SOUSCRIPTION')
        ->get();

        $nafQte = Nafsouscription::select(
            'naf_souscriptions.DATE_SOUSCRIPTION',
            DB::raw("COUNT(naf_souscriptions.ID_SOUSCRIPTION) as Souscriptions_Qte")
        )
        ->where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
        ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($beginDate, $endDate))
        ->groupBy('naf_souscriptions.DATE_SOUSCRIPTION')
        ->get();

        $nafRev  = Nafsouscription::select(
            'naf_souscriptions.DATE_SOUSCRIPTION',
            DB::raw("SUM(naf_souscriptions.MONTANT_SOUSCRIPTION) as Revenu_Souscriptions_Fcfa")
        )
        ->where('naf_souscriptions.ETAT_SOUSCRIPTION','01')
        ->whereBetween('naf_souscriptions.DATE_SOUSCRIPTION', array($beginDate, $endDate))
        ->groupBy('naf_souscriptions.DATE_SOUSCRIPTION')
        ->get();
    */
}
