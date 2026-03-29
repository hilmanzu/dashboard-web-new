<?php

namespace App\Http\Controllers;

use App\Models\ProcessFSRU;
use App\Models\ProcessORF;
use App\Models\ProcessOTS;

use App\Exports\ExportDBOperationFSRU;
use App\Exports\ExportDBOperationORF;
use App\Exports\ExportDBOperationOTS;
use App\Exports\ExportDBOperationBOG;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;


class DatabaseOperationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      return view('database_operation.index');
    }

    function get_fsru(Request $request){
      if ($request->ajax()) {
        $query = ProcessFSRU::query();
        if($request->input('start_date') && $request->input('end_date')){
          $query = ProcessFSRU::whereBetween('Date', [$request->input('start_date')." 00:00:00", $request->input('end_date')." 23:59:59"]);
        }
        return  datatables()->of($query)
                            ->addColumn('total_bog', function($item){
                                $total_ng = is_null($item->Total_NG_Consumption) ? 0 : $item->Total_NG_Consumption;
                                $lng_ghv = is_null($item->LNG_GHV) ? 0 : $item->LNG_GHV;
                                $lng_density = is_null($item->LNG_Density) ? 0 : $item->LNG_Density;

                                if($total_ng != 0 && $lng_ghv != 0 && $lng_density != 0){
                                  return number_format($total_ng / $lng_ghv / $lng_density, 4, ',', '.'); 
                                }

                                return "";
                            })
                            ->addColumn('allowed_bog', function($item){
                                return number_format(170000 * (0.15 / 100), 2, ',', '.'); 
                            })
                             ->addColumn('bog_percentage', function($item){
                                $total_ng = is_null($item->Total_NG_Consumption) ? 0 : $item->Total_NG_Consumption;
                                $lng_ghv = is_null($item->LNG_GHV) ? 0 : $item->LNG_GHV;
                                $lng_density = is_null($item->LNG_Density) ? 0 : $item->LNG_Density;

                                if($total_ng != 0 && $lng_ghv != 0 && $lng_density != 0){
                                  return number_format((($total_ng / $lng_ghv / $lng_density) / 170000) * 100, 4, ',', '.'); 
                                }
                                return "";
                            })
                            ->make(true);
      }

      return "No direct method allowed!";
    }

    function get_orf(Request $request){
      if ($request->ajax()) {
        $query = ProcessORF::query();
        if($request->input('start_date') && $request->input('end_date')){
          $query = ProcessORF::whereBetween('Date', [$request->input('start_date')." 00:00:00", $request->input('end_date')." 23:59:59"]);
        }
        return  datatables()->of($query)
                            ->make(true);
      }

      return "No direct method allowed!";
    }
    function get_ots(Request $request){
      if ($request->ajax()) {
        $query = ProcessOTS::query();
        if($request->input('start_date') && $request->input('end_date')){
          $query = ProcessOTS::whereBetween('Date', [$request->input('start_date')." 00:00:00", $request->input('end_date')." 23:59:59"]);
        }

        return  datatables()->of($query)
                            ->make(true);
      }

      return "No direct method allowed!";
    }

    function export(Request $request, $type){
      if(null == $request->query('start_date') || null == $request->query('end_date') || !$this->validateDate($request->query('start_date')) || !$this->validateDate($request->query('end_date'))){
        abort(422, 'Start Date or End Date is invalid');
      }

      try {
        switch ($type) {
          case 'fsru':
            return Excel::download(new ExportDBOperationFSRU($request->query('start_date'), $request->query('end_date')), 'FSRU '.$request->query('start_date').' - '.$request->query('end_date').'.xlsx');
          case 'orf':
            return Excel::download(new ExportDBOperationORF($request->query('start_date'), $request->query('end_date')), 'ORF '.$request->query('start_date').' - '.$request->query('end_date').'.xlsx');
            break;
          case 'ots':
            return Excel::download(new ExportDBOperationOTS($request->query('start_date'), $request->query('end_date')), 'OTS '.$request->query('start_date').' - '.$request->query('end_date').'.xlsx');
            break;
          case 'bog':
            return Excel::download(new ExportDBOperationBOG($request->query('start_date'), $request->query('end_date')), 'BOG '.$request->query('start_date').' - '.$request->query('end_date').'.xlsx');
            break;
          default:
            throw new \Exception('Invalid type.');
            break;
        }
      } catch (\Throwable $th) {
        abort(422, $th->getMessage());
      }
    }

    private function validateDate($date, $format = 'Y-m-d'){
      $d = \DateTime::createFromFormat($format, $date);
      return $d && $d->format($format) == $date;
    }

}
