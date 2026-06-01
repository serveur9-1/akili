<?php

    namespace App\Repositories;

    use App\Models\Upload;

    class UploadRepository
    {
        protected $upload;

        public function __construct(Upload $upload)
        {
            $this->upload = $upload;
        }

        public function getPaginate($n){
            return $this->upload->paginate($n);
        }

    }
?>
