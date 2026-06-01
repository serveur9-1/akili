<?php

    namespace App\Exports;

    use Illuminate\Support\Facades\DB;

    use Maatwebsite\Excel\Concerns\Exportable;
    use Maatwebsite\Excel\Concerns\FromCollection;

    class BlebleCustomerExport implements FromCollection
    {
        use Exportable;

        public function collection()
        {
            // return DB::table('nep_clients')->offset(0)->limit(100)->get();

            return DB::table('nep_clients')->skip(0)->take(100)->get();
        }
    }
