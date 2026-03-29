<?php

namespace App\Http\Controllers;

use App\Events\LNGSupplyProjectionSubmitEvent;
use App\Exports\DownloadLNGSupplyProjection;
use App\Exports\ExportLNGSupplyProjection;
use App\Models\LaytimeDemurrage;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\LNGSupplyProjection;
use App\Models\Ship;
use App\Models\ShipManagementEngineer;
use App\Models\ShipNomination;
use App\Models\ShipOperator;
use App\Models\ShipOwner;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\View\View;

class LNGSupplyProjectionController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    $user = Auth::user();
    $isExternal = $user->userInfo->type == 2;

    if ($request->ajax()) {

      $allRecords = LNGSupplyProjection::orderBy('est_arrival', 'asc')->get();

      $stsCounters = [];
      $stsGlobalCounter = 1;
      $stsMap = [];

      foreach ($allRecords as $row) {
        $year = Carbon::parse($row->est_arrival)->format('Y');

        if (!isset($stsCounters[$year])) {
          $stsCounters[$year] = 1;
        } else {
          $stsCounters[$year]++;
        }

        $kodeSts = '#' . $stsCounters[$year] . '_' . $year;

        $stsMap[$row->id] = [
          'kode_sts' => $kodeSts,
          'sts_ke' => $stsGlobalCounter++
        ];
      }

      $data = LNGSupplyProjection::with('users');

      if ($request->has('administrationStatus')) {
        $data->where('administration_status', $request->administrationStatus);
      }

      if ($request->has('operationalStatus')) {
        $data->where('operational_status', $request->operationalStatus);
      }

      if ($request->has('userType')) {
        $data->whereRelation('users', function ($users) use ($request) {
          $users->whereRelation('userInfo', function ($userInfo) use ($request) {
            $userInfo->where('type', $request->userType);
          });
        });
      }

      if ($isExternal) {
        $data->where('company_id', $user->company->id);
      } else {
        $data;
      }

      $data = $data->orderBy('est_arrival', 'asc')->get();

      foreach ($data as $row) {
        $row->kode_sts = $stsMap[$row->id]['kode_sts'] ?? '-';
        $row->sts_ke = $stsMap[$row->id]['sts_ke'] ?? '-';
      }

      $viewData = DataTables::of($data)
        ->addColumn('kode_sts', function ($data) {
          return $data->kode_sts;
        })
        ->addColumn('sts_ke', function ($data) {
          return $data->sts_ke;
        })
        ->addColumn('time_left', function ($data) {
          // $toDate = Carbon::parse($data->est_departure);
          // $fromDate = Carbon::now();
          // $days = $toDate->diffInDays($fromDate);

          // return "<p class='mt-3'>" . $days . ' Days left</p>';
          $endDate = date_create($data->est_departure);
          $now = date_create(date('Y-m-d'));

          $diff = date_diff($now, $endDate);


          if ($diff->format('%R') == "-") {
            return "<p class='mt-3'> - </p>";
          } else {
            return "<p class='mt-3'> " . $diff->format("%d Days Left") . " </p>";
          }
        })
        ->addColumn('raw_status', function ($data) use ($isExternal) {
          $adminView = "";

          if ($data->administration_status == "info") {
            $adminView = "<span class='badge bg-secondary' style='width:150px'>Info</span> <br/>";
          } else if ($data->administration_status == "nominated") {
            $adminView = "<span class='badge bg-warning' style='width:150px'>Nominated</span> <br/>";
          } else if ($data->administration_status == "sscs_in_progress") {
            $adminView = "<span class='badge bg-primary' style='width:150px'>SSCS (Progress)</span> <br/>";
          } else if ($data->administration_status == "sscs_completed") {
            $adminView = "<span class='badge bg-info' style='width:150px'>SSCS (Completed)</span> <br/>";
          } else if ($data->administration_status == "completed") {
            $adminView = "<span class='badge bg-success' style='width:150px'>Completed</span> <br/>";
          } else if ($data->administration_status == "cancelled") {
            $adminView = "<span class='badge bg-danger' style='width:150px'>Cancelled</span> <br/>";
          }

          if ($data->operational_status == "unloading_process") {
            $adminView .= "<span class='badge badge-dot bg-primary me-1'></span> Unloading Process";
          } else if ($data->operational_status == "completed") {
            $adminView .= "<span class='badge badge-dot bg-success me-1'></span> Success";
          } else if ($data->operational_status == "pending") {
            $adminView .= "<span class='badge badge-dot bg-black me-1'></span> Pending";
          } else if ($data->operational_status == "cancelled") {
            $adminView .= "<span class='badge badge-dot bg-danger me-1'></span> Cancelled";
          } else if ($data->operational_status == "sail_to_terminal") {
            $adminView .= "<span class='badge badge-dot bg-warning me-1'></span> Sail To Terminal";
          } else if ($data->operational_status == null) {
            $adminView .= "<span class='badge badge-dot bg-secondary me-1'></span> Not Started";
          }

          return $adminView;
        })
        ->addColumn('cargo_owner_format', function ($data) {
          $isExternal = $data->users->userInfo->type == 2;
          $cargoOwner = $data->cargo_owner;
          $cargoNumber = $data->cargo_number;
          $authAccess = $isExternal ? 'External' : 'Internal';
          $viewData = "<p>" . $cargoOwner . ' - ' . $cargoNumber . '<br/>' . $authAccess . "</p>";

          return $viewData;
        })
        ->addColumn('aksi', function ($data) use ($isExternal) {
          $button = "<div class='d-flex flex-row'}}><button class='view btn btn-default' id='" . $data->id . "' ><i class='ti ti-eye'></i></button>";
          $button .=
            "<div class='btn-group'>
                            <button type='button' class='btn btn-default' data-bs-toggle='dropdown' aria-expanded='false'>
                              <i class='ti ti-dots-vertical'></i>
                            </button>
                            <ul class='dropdown-menu dropdown-pgn dropdown-pgn'>
                            ";

          if (!$isExternal) {
            $button .= "<li><a class='dropdown-item edit' id='" .$data->id ."' >Edit</a></li>";

            if($data->administration_status != "completed" || $data->operational_status != "completed"){
              $button .= " <li><a class='dropdown-item delete' id='" .$data->id ."' >Delete</a></li>";
            }
            if($data->administration_status != "nominated" && $data->administration_status != "info"){
              $button .= " <li><a class='dropdown-item changeAdministrationStatus' id='" .$data->id ."' >Change Administration Status</a></li>
                          <li><a class='dropdown-item changeOperationalStatus' id='" .$data->id ."' >Change Operational Status</a></li>";
            }
          }else{
            if($data->administration_status != "completed" && $data->administration_status != "sscs_completed" ){
              $button .= "<li><a class='dropdown-item edit' id='" .$data->id ."' >Edit</a></li>";
            }
          }

          $button .= "<li><a class='dropdown-item download' href='#' id='" .
            $data->id .
            "'>Download</a></li>
                            </ul>
                        </div>
                    </div>";
          return $button;
        })
        ->rawColumns(['aksi', 'time_left', 'raw_status', 'cargo_owner_format'])
        ->make(true);
      return $viewData;
    }

    return view('lng_supply_projection.index');
  }

  public function detail(Request $request)
  {
    # code...
    return view('lng_supply_projection.detail');
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create():View
  {
    $data['projectiondata1'] = LNGSupplyProjection::distinct()->get('cargo_owner');
    $data['projectiondata2'] = LNGSupplyProjection::distinct()->get('lng_source');
    $data['projectiondata3'] = LNGSupplyProjection::distinct()->get('lng_carrier');
    $data['projectiondata4'] = LNGSupplyProjection::distinct()->get('terminal');
    return view('lng_supply_projection.create',  $data);
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param \Illuminate\Http\Request $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    $user = Auth::user();

    $request->validate([
      'estDeparture' => 'required',
      'estArrival' => 'required',
      'lngSource' => 'required|max:255',
      'lngCarrier' => 'required|max:255',
      'terminal' => 'required|max:255',
      'lngNomination' => 'required',
      'cargoNumber' => 'required|max:100',
    ]);

    try {
      DB::beginTransaction();
      $lngSupplyProjection = new LNGSupplyProjection();
      $lngSupplyProjection->est_departure = $request->estDeparture;
      $lngSupplyProjection->est_arrival = $request->estArrival;
      $lngSupplyProjection->lng_source = $request->lngSource;
      $lngSupplyProjection->lng_carrier = $request->lngCarrier;
      $lngSupplyProjection->terminal = $request->terminal;
      $lngSupplyProjection->lng_nominated = $request->lngNomination;
      $lngSupplyProjection->cargo_number = $request->cargoNumber;
      $lngSupplyProjection->administration_status = 'info';
      $lngSupplyProjection->cargo_owner = $request->cargoOwner;
      $lngSupplyProjection->created_by = $user->id;
      $lngSupplyProjection->company_id = $user->company_id;
      $lngSupplyProjection->save();

      $estDeparture = Carbon::parse($lngSupplyProjection->est_departure);
      $today = Carbon::now();
      $difference = $estDeparture->diffInDays($today);

      LNGSupplyProjectionSubmitEvent::dispatch($lngSupplyProjection);
      DB::commit();

      if ($difference < 30) {
        return redirect()->back()->with(['open_modal' => true, 'lng_id' => $lngSupplyProjection->id]);
      }
      return redirect('/lng-supply-projection')->with(['title' => 'Anda berhasil', 'success' => 'Proyeksi Pasokan Berhasil Disimpan dan Dikirimkan']);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()->back()->with(['title' => 'Gagal', 'error' => 'Gagal. Gagal saat menambahkan proyeksi supply LNG.']);
    }
  }



  /**
   * Display the specified resource.
   *
   * @param \App\Models\LngSupplyProjection $lngSupplyProjection
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
    $data['lngSupplyProjections'] = LNGSupplyProjection::find($id);
    $toDate = Carbon::parse($data['lngSupplyProjections']->est_departure);
    $fromDate = Carbon::now();
    $days = $toDate->diffInDays($fromDate);
    $data['lngSupplyProjections']->time_left = $days;

    return view('lng_supply_projection.detail', $data);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param \App\Models\LngSupplyProjection $lngSupplyProjection
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
    $data['lngSupplyProjection'] = LNGSupplyProjection::find($id);

    return view('lng_supply_projection.edit', $data);
  }

  /**
   * Update the specified resource in storage.
   *
   * @param \Illuminate\Http\Request $request
   * @param \App\Models\LngSupplyProjection $lngSupplyProjection
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, $id)
  {
    $request->validate([
      'estDeparture' => 'required',
      'estArrival' => 'required',
      'lngSource' => 'required|max:255',
      'lngCarrier' => 'required|max:255',
      'terminal' => 'required|max:255',
      'lngNomination' => 'required',
      'cargoNumber' => 'required|max:100',
    ]);

    DB::beginTransaction();
    try {
      $lngSupplyProjection = LNGSupplyProjection::find($id);
      $lngSupplyProjection->est_departure = $request->estDeparture;
      $lngSupplyProjection->est_arrival = $request->estArrival;
      $lngSupplyProjection->lng_source = $request->lngSource;
      $lngSupplyProjection->lng_carrier = $request->lngCarrier;
      $lngSupplyProjection->terminal = $request->terminal;
      $lngSupplyProjection->lng_nominated = $request->lngNomination;
      $lngSupplyProjection->cargo_number = $request->cargoNumber;
      $lngSupplyProjection->cargo_owner = $request->cargoOwner;
      $lngSupplyProjection->save();
      DB::commit();

      $shipNomination = ShipNomination::where('lng_supply_projection_id', $lngSupplyProjection->id)->first();
      if ($shipNomination != null) {
        $shipNomination->scheduled_loading = $lngSupplyProjection->est_departure;
        $shipNomination->scheduled_unloading = $lngSupplyProjection->est_arrival;
        $shipNomination->quantity = $lngSupplyProjection->lng_nominated;
        $shipNomination->save();
      }

      $estDeparture = Carbon::parse($lngSupplyProjection->est_departure);
      $today = Carbon::now();
      $difference = $estDeparture->diffInDays($today);

      if ($difference < 30) {
        return redirect()->back()->with(['open_modal' => true]);
      }

      return redirect('/lng-supply-projection')->with(['title' => 'Anda berhasil', 'success' => 'Sukses! Proyeksi supply LNG. berhasil diubah']);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()
        ->back()
        ->with(['title' => 'Gagal', 'error' => 'Gagal. Gagal saat mengubah proyeksi supply LNG.']);
    }
  }

  public function updateAdministrationStatus(Request $request)
  {
    $request->validate([
      'LNGSupplyProjectionId' => 'required',
      'administrationStatus' => 'required',
    ]);

    DB::beginTransaction();
    try {
      $lngSupplyProjection = LNGSupplyProjection::find($request->LNGSupplyProjectionId);
      $lngSupplyProjection->administration_status = $request->administrationStatus;
      $lngSupplyProjection->save();

      $shipNomination = ShipNomination::where('lng_supply_projection_id', $request->LNGSupplyProjectionId)->first();
      if ($shipNomination != null) {
        $shipNomination->status = $request->administrationStatus;
        $shipNomination->save();


        if($request->administrationStatus == "sscs_completed"){
          if(is_null($shipNomination->laytime_demurrage_id)){
              $laytimeDemurrage = new LaytimeDemurrage();
              $laytimeDemurrage->ship_nomination_id = $request->shipNominationId;
          }else{
              $laytimeDemurrage = LaytimeDemurrage::find($shipNomination->laytime_demurrage_id);
          }

          if ($shipNomination->lng_supply_projection_id != null) {
              if($request->administrationStatus == "sscs_completed"){
                  $laytimeDemurrage->cargo_number = $lngSupplyProjection->cargo_number;
                  $laytimeDemurrage->cargo_owner = $lngSupplyProjection->cargo_owner;
                  $laytimeDemurrage->lng_carrier = $lngSupplyProjection->lng_source;
              }
            }

            if($request->administrationStatus == "sscs_completed"){
                    $laytimeDemurrage->created_by = $shipNomination->created_by;
                    $laytimeDemurrage->company_id = User::findOrFail($shipNomination->created_by)->company->id;
                    $laytimeDemurrage->save();
                    $shipNomination->laytime_demurrage_id = $laytimeDemurrage->id;
            }
        }
      }

      DB::commit();
      return redirect('/lng-supply-projection')->with(['title' => 'Anda berhasil', 'message' => 'Sukses! Proyeksi supply LNG. berhasil diubah']);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()
        ->back()
        ->with(['title' => 'Gagal', 'error' => 'Gagal. Gagal saat mengubah proyeksi supply LNG.']);
    }
  }

  public function updateOperationalStatus(Request $request)
  {
    $request->validate([
      'LNGSupplyProjectionId' => 'required',
      'operationalStatus' => 'required',
    ]);

    DB::beginTransaction();
    try {
      $lngSupplyProjection = LNGSupplyProjection::find($request->LNGSupplyProjectionId);
      $lngSupplyProjection->operational_status = $request->operationalStatus;
      $lngSupplyProjection->save();

      DB::commit();
      return redirect('/lng-supply-projection')->with(['title' => 'Anda berhasil', 'message' => 'Sukses! Proyeksi supply LNG. berhasil diubah']);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()
        ->back()
        ->with(['title' => 'Gagal', 'error' => 'Gagal. Gagal saat mengubah proyeksi supply LNG.']);
    }
  }

  public function export()
  {
    $user = Auth::user();
    $isExternal = $user->userInfo->type == 2;
    $userId = $user->id;

    return Excel::download(new ExportLNGSupplyProjection($isExternal, $userId), 'lngsupplyprojection.xlsx');
  }

  public function download($id)
  {
    return Excel::download(new DownloadLNGSupplyProjection($id), 'download-lngsupplyprojection' . $id . '.xlsx');
  }

  public function destroy($id){

    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    DB::beginTransaction();

    try {
        $lngSupplyProjection = LNGSupplyProjection::with('shipNominations')->findOrFail($id);

        if(!is_null($lngSupplyProjection->ship_nomination_id)){
          $shipNomination = ShipNomination::find($lngSupplyProjection->ship_nomination_id);

          $ship = Ship::find($shipNomination->ship_id);
          $shipOperator = ShipOperator::find($shipNomination->ship_operator_id);
          $shipOwner = ShipOwner::find($ship->ship_owner_id);
          $shipManagementEngineer = ShipManagementEngineer::find($ship->ship_owner_id);

          if (!is_null($shipNomination->laytime_demurrage_id)){
            $laytimeDemurrage = LaytimeDemurrage::find($shipNomination->laytime_demurrage_id);
            $laytimeDemurrage->delete();
          }

          if(!is_null($ship)) $ship->delete();
          if(!is_null($shipOperator)) $shipOperator->delete();
          if(!is_null($shipOwner)) $shipOwner->delete();
          if(!is_null($shipManagementEngineer)) $shipManagementEngineer->delete();
          $shipNomination->delete();

        }


      $lngSupplyProjection->delete();


      DB::commit();
      DB::statement('SET FOREIGN_KEY_CHECKS=0;');
      return response()->noContent();
    } catch (\Throwable $th) {
      DB::rollBack();
      return abort(500, $th->getMessage());
    }

  }
}
