<?php
    namespace App\Exports;

    use App\Exports\Souscriptions\SousCustomerCanalBleble;
    use App\Exports\Souscriptions\SousCustomerCanalIfoh;
    use App\Exports\Souscriptions\SousMerchantCanalBleble;
    use App\Exports\Souscriptions\SousMerchantCanalIfoh;

    use App\Exports\Renouvellements\PayCustomerCanalBleble;
    use App\Exports\Renouvellements\PayCustomerCanalIfoh;
    use App\Exports\Renouvellements\PayMerchantCanalBleble;
    use App\Exports\Renouvellements\PayMerchantCanalIfoh;

    use App\Exports\Resiliations\ResiliationIfoh;
    use App\Exports\Resiliations\ResiliationBleble;

    use App\Exports\Contrats\ContratIfoh;
    use App\Exports\Contrats\ContratBleble;

    use Illuminate\Bus\Queueable;
    use Illuminate\Queue\SerializesModels;
    use Illuminate\Contracts\Queue\ShouldQueue;
    use Illuminate\Contracts\Support\Responsable;

    use Maatwebsite\Excel\Excel;
    use Maatwebsite\Excel\Concerns\Exportable;
    use Maatwebsite\Excel\Concerns\WithMultipleSheets;

    class Exportations implements WithMultipleSheets, Responsable, ShouldQueue
    {
        use Exportable, Queueable, SerializesModels;

        /**
        * It's required to define the fileName within
        * the export class when making use of Responsable.
        */
        private $fileName;
        private $beginDate;
        private $endDate;
        private $type;

        /**
        * Optional Writer Type
        */
        private $writerType = Excel::XLSX;

        /**
        * Optional headers
        */
        private $headers = [
            'Content-Type' => 'text/csv',
        ];


        public function __construct($time, $filename, $begin, $end, $writertype)
        {
            $this->fileName = $filename.'_'.$time.".xlsx";
            $this->beginDate = $begin;
            $this->endDate = $end;
            $this->type = $filename;

            if($writertype == "xlsx"){
                $this->writerType = Excel::XLSX;
            }elseif($writertype == "csv"){
                $this->writerType = Excel::CSV;
            }elseif($writertype == "xls"){
                $this->writerType = Excel::XLS;
            }
        }

        public function sheets(): array
        {
            $sheets = [];

            if($this->type == "SousBlèBlè")
            {
                $sheets[] = new SousCustomerCanalBleble($this->beginDate, $this->endDate);
            }
            elseif($this->type ==  "SousIFOH")
            {
                $sheets[] = new SousCustomerCanalIfoh($this->beginDate, $this->endDate);
            }
            elseif($this->type ==  "payBlèBlè")
            {
                $sheets[] = new PayCustomerCanalBleble($this->beginDate, $this->endDate);
            }
            elseif($this->type ==  "payIFOH")
            {
                $sheets[] = new PayCustomerCanalIfoh($this->beginDate, $this->endDate);
            }
            elseif($this->type ==  "SOUS_BLEBLE_DIS")
            {
                $sheets[] = new SousMerchantCanalBleble($this->beginDate, $this->endDate);
            }
            elseif($this->type ==  "SOUS_IFOH_DIS")
            {
                $sheets[] = new SousMerchantCanalIfoh($this->beginDate, $this->endDate);
            }
            elseif($this->type ==  "PAY_BLEBLE_DIS")
            {
                $sheets[] = new PayMerchantCanalBleble($this->beginDate, $this->endDate);
            }
            elseif($this->type ==  "PAY_IFOH_DIS")
            {
                $sheets[] = new PayMerchantCanalIfoh($this->beginDate, $this->endDate);
            }
            elseif($this->type ==  "ResiliationIFOH")
            {
                $sheets[] = new ResiliationIfoh();
            }
            elseif($this->type ==  "PrestationBLEBLE")
            {
                $sheets[] = new ResiliationBleble($this->beginDate, $this->endDate);
            }
            elseif($this->type ==  "contratIFOH")
            {
                $sheets[] = new ContratIfoh("CI - Paiements enregistrés(PE)");
                $sheets[] = new ContratIfoh("CI | PE-Benef Inconnus");
                $sheets[] = new ContratIfoh("CI - Aucun PE");
                $sheets[] = new ContratIfoh("CI | Aucun PE-Benef Inconnus");
            }
            elseif($this->type ==  "contratBLEBLE")
            {
                $sheets[] = new ContratBleble("CI - Paiements enregistrés(PE)");
                $sheets[] = new ContratBleble("CI | PE-Benef Inconnus");
                $sheets[] = new ContratBleble("CI - Aucun PE");
                $sheets[] = new ContratBleble("CI | Aucun PE-Benef Inconnus");
            }

            return $sheets;
        }

    }