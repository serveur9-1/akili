<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\UploadRepository;
use App\Models\Upload;
use Illuminate\Http\UploadedFile;

use Illuminate\Support\Facades\Storage;

use App\Http\Requests\UploadRequest;

class UploadController extends Controller
{
    protected $uploadRepository;
    protected $nbrPerPage = 20;

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct(UploadRepository $uploadRepository)
    {
        $this->middleware('auth');
        $this->uploadRepository = $uploadRepository;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $uploads = $this->uploadRepository->getPaginate($this->nbrPerPage);

        return response()->json(['uploads' => $uploads,'status' => true]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $database = new Upload();

        if($request->hasFile('filename')) {


           $uploadedFile = $request->file('filename');
           $filename = time().$uploadedFile->getClientOriginalName();
		   $extension = explode(".", $filename);

		   if($extension.length == 2){
			   if($extension[1] == "csv" || $extension[1] == "xlsx" || $extension[1] == "xls"){
				   $database->filename = Storage::disk('local')->putFileAs(
					   'filetransfert/'.$filename,
							$uploadedFile,
							$filename
				   );

					$database->save();

					return response()->json(['message' => 'Le fichier a bien été enrégistré','status' => true]);
			   }
		   }
        }

        return response()->json(['message' => 'Echec d\'enregistrement du fichier','status' => false]);


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
