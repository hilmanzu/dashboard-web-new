<?php

namespace App\Http\Controllers;

use App\Events\LaytimeDemurrageSubmitEvent;
use App\Exports\ExportLaytimeDemurrage;
use App\Exports\ExportTimeLogUnload;
use App\Models\LaytimeDemurrage;
use App\Models\LaytimeDemurrageFile;
use App\Models\LaytimeFormula;
use App\Models\LNGSupplyProjection;
use App\Models\ShipNomination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use App\Notifications\LaytimeDemurrageCreatedNotification;

use function PHPUnit\Framework\isNull;

class LaytimeDemurrageController extends Controller
{
  private string $activePage = 'laytimeDemurrage';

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

      $allRecords = LaytimeDemurrage::orderBy('sts_start_time', 'asc')->get();

      $stsCounters = [];
      $stsGlobalCounter = 1;
      $stsMap = [];

      foreach ($allRecords as $row) {
        $year = Carbon::parse($row->sts_start_time)->format('Y');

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

      $data = LaytimeDemurrage::with(['shipNomination', 'shipNomination.LNGSupplyProjection', 'shipNomination.ship']);

      if ($request->has('demurrageStatus')) {
        $data->where('is_demurrage', $request->demurrageStatus);
      }

      if ($isExternal) {
        $data->where('company_id', $user->company->id);
      } else {
        $data;
      }

      $data = $data->orderBy('sts_start_time', 'asc')->get();

      foreach ($data as $row) {
        $row->kode_sts = $stsMap[$row->id]['kode_sts'] ?? '-';
        $row->sts_ke = $stsMap[$row->id]['sts_ke'] ?? '-';
      }

      $viewData = !$isExternal ? datatables()->of($data)
        ->addColumn('kode_sts', function ($data) {
          return $data->kode_sts;
        })
        ->addColumn('sts_ke', function ($data) {
          return $data->sts_ke;
        })
        ->addColumn('demurrage', function ($data) {
          if (is_null($data->is_demurrage)) {
            return "<span class='badge bg-label-secondary'>Belum Input</span>";
          } else if ($data->is_demurrage == true) {
            return "<span class=\"badge bg-label-danger\">Demurrage</span>";
          } else if ($data->is_demurrage == false) {
            return "<span class='badge bg-label-success'>Tidak</span>";
          }
        })
        ->editColumn('ship_name', function ($data) {
          return $data->ship_name ?? $data->shipNomination->ship->name;
        })
        ->editColumn('gross_volume', function ($data) {
          return $data->gross_volume ?? $data->shipNomination->LNGSupplyProjection->lng_nominated;
        })
        ->addColumn('sts_date', function ($data) {
          if (is_null($data->sts_start_time) || is_null($data->sts_end_time)) {
            return '-';
          }
          return date('d M Y', strtotime($data->sts_start_time)) . ' - ' . date('d M Y', strtotime($data->sts_end_time));
        })
        ->addColumn('allowed_laytime', function ($data) {
          if (is_null($data->sts_start_time) || is_null($data->sts_end_time)) {
            return '-';
          }
          return date('d M Y', strtotime($data->sts_start_time)) . ' - ' . date('d M Y', strtotime($data->sts_end_time));
        })

        ->addColumn('realization_laytime', function ($data) {
          return $data->demurrage_calculated['Laytime Realized']['Actual Time']['HH'] . ':' . $data->demurrage_calculated['Laytime Realized']['Actual Time']['MM'];
        })

        ->addColumn('aksi', function ($data) {
          $button = '';
          $buttonDownload = '';
          $buttonDelete = '';

          if (is_null($data->is_demurrage)) {
            $button .= "<div class='d-flex flex-row'><button class='create btn btn-default' id='" . $data->id . "' ><i class='ti ti-edit'></i></button>";
          } else {
            $button .= "<div class='d-flex flex-row'><button class='view btn btn-default' id='" . $data->id . "' ><i class='ti ti-eye'></i></button>";
            $buttonDownload .= "<li>
                                                <a class='dropdown-item download' id='" . $data->id . "' >Download</a>
                                            </li>";
          }

          if (!is_null($data->shipNomination) && $data->shipNomination->status != 'completed') {
            $buttonDelete = "<li>
                                            <a class='dropdown-item delete' id='" . $data->id . "' >Hapus</a>
                                        </li>";
          }

          $button .=
            "<div class='btn-group'>
                            <button type='button' class='btn btn-default' data-bs-toggle='dropdown' aria-expanded='false'>
                                <i class='ti ti-dots-vertical'></i>
                            </button>
                            <ul class='dropdown-menu dropdown-pgn'>
                                <li>
                                    <a class='dropdown-item edit' id='" . $data->id . "' >Edit</a>
                                </li>
                                " . $buttonDelete . "
                                " . $buttonDownload . "
                            </ul>
                        </div>
                    </div>";
          return $button;
        })
        ->addColumn('ship_nomination_status', function ($data) {
          $adminView = "";

          if ($data->shipNomination->status == "info") {
            $adminView = "<span class='badge bg-secondary' style='width:150px'>Info</span> <br/>";
          } else if ($data->shipNomination->status == "nominated") {
            $adminView = "<span class='badge bg-warning' style='width:150px'>Nominated</span> <br/>";
          } else if ($data->shipNomination->status == "sscs_in_progress") {
            $adminView = "<span class='badge bg-primary' style='width:150px'>SSCS (Progress)</span> <br/>";
          } else if ($data->shipNomination->status == "sscs_completed") {
            $adminView = "<span class='badge bg-info' style='width:150px'>SSCS (Completed)</span> <br/>";
          } else if ($data->shipNomination->status == "completed") {
            $adminView = "<span class='badge bg-success' style='width:150px'>Completed</span> <br/>";
          } else if ($data->shipNomination->status == "cancelled") {
            $adminView = "<span class='badge bg-danger' style='width:150px'>Cancelled</span> <br/>";
          }

          return $adminView;
        })
        ->rawColumns(['aksi', 'demurrage', 'ship_nomination_status'])
        ->make(true) : datatables()->of($data->get())
        ->addColumn('ship_nomination_status', function ($data) {
          $adminView = "";

          if ($data->shipNomination->status == "info") {
            $adminView = "<span class='badge bg-secondary' style='width:150px'>Info</span> <br/>";
          } else if ($data->shipNomination->status == "nominated") {
            $adminView = "<span class='badge bg-warning' style='width:150px'>Nominated</span> <br/>";
          } else if ($data->shipNomination->status == "sscs_in_progress") {
            $adminView = "<span class='badge bg-primary' style='width:150px'>SSCS (Progress)</span> <br/>";
          } else if ($data->shipNomination->status == "sscs_completed") {
            $adminView = "<span class='badge bg-info' style='width:150px'>SSCS (Completed)</span> <br/>";
          } else if ($data->shipNomination->status == "completed") {
            $adminView = "<span class='badge bg-success' style='width:150px'>Completed</span> <br/>";
          } else if ($data->shipNomination->status == "cancelled") {
            $adminView = "<span class='badge bg-danger' style='width:150px'>Cancelled</span> <br/>";
          }

          return $adminView;
        })
        ->addColumn('sts_date', function ($data) {
          return $data->sts_start_time . ' - ' . $data->sts_end_time;
        })
        ->addColumn('demurrage', function ($data) {
          if (is_null($data->is_demurrage)) {
            return "<span class='badge bg-label-secondary'>Belum Input</span>";
          } else if ($data->is_demurrage == true) {
            return "<span class=\"badge bg-label-danger\">Demurrage</span>";
          } else if ($data->is_demurrage == false) {
            return "<span class='badge bg-label-success'>Tidak</span>";
          }
        })
        ->addColumn('aksi', function ($data) {
          $button = "<div class='d-flex flex-row'><button class='view btn btn-default' id='" . $data->id . "' ><i class='ti ti-eye'></i></button>";
          return $button;
        })
        ->rawColumns(['aksi', 'demurrage', 'ship_nomination_status'])
        ->make(true);


      return $viewData;
    }

    return view('laytime_demurrage.index');
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create($id)
  {
    $data['laytimeDemurrage'] = LaytimeDemurrage::with(['shipNomination', 'shipNomination.LNGSupplyProjection'])->find($id);

    return view('laytime_demurrage.create', $data);
  }

  public function createSts($id)
  {
    $user = Auth::user();
    $isExternal = $user->userInfo->type == 2;

    if ($isExternal) {
      return;
    }
    $data['laytimeDemurrage'] = LaytimeDemurrage::find($id);

    return view('laytime_demurrage.create-sts', $data);
  }

  public function createAdditional($id)
  {
    $user = Auth::user();
    $isExternal = $user->userInfo->type == 2;

    if ($isExternal) {
      return;
    }

    $data['laytimeDemurrage'] = LaytimeDemurrage::find($id);

    return view('laytime_demurrage.create-additional', $data);
  }

  public function createActualTime(Request $request, $id)
  {
    // check if query param 'laytimeFormula' is exist
    if ($request->has('laytimeFormula')) {
      DB::beginTransaction();
      try {
        $laytimeFormula = LaytimeFormula::find($request->laytimeFormula);

        if ($laytimeFormula == null && $request->laytimeFormula != "")
          return redirect()->back()->with(['title' => "Gagal", 'error' => "Invalid Laytime Formula."]);

        $laytimeDemurrage = LaytimeDemurrage::find($id);

        $laytimeDemurrage->laytime_formula_id = ($request->laytimeFormula != "") ? $laytimeFormula->id : null;

        $laytimeDemurrage->save();
      } catch (\Throwable $th) {
        DB::rollback();
        return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
      } finally {
        DB::commit();
      }

      return redirect()->route('laytimeDemurrage.createActualTime', ['id' => $id]);
    }

    $laytimeDemurrage = LaytimeDemurrage::find($id);

    $data['laytimeDemurrage'] = $laytimeDemurrage;

    $data['demurrageCalculated'] = $laytimeDemurrage->demurrage_calculated;

    $data['laytimeFormulaOptions'] = LaytimeFormula::all(['id', 'formula_name']);

    return view('laytime_demurrage.create-actual-time', $data);
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    $explodedScheduledSts = explode(" - ", $request->scheduledSts);
    try {
      DB::beginTransaction();
      $laytimeDemurrage = LaytimeDemurrage::find($request->laytimeDemurrageId);
      $laytimeDemurrage->sts_start_time = Carbon::createFromFormat('m/d/Y', $explodedScheduledSts[0])->format('Y-m-d');
      $laytimeDemurrage->sts_end_time = Carbon::createFromFormat('m/d/Y', $explodedScheduledSts[1])->format('Y-m-d');
      $laytimeDemurrage->cargo_number = $request->cargoNumber;
      $laytimeDemurrage->cargo_owner = $request->cargoOwner;
      $laytimeDemurrage->lng_carrier = $request->lngCarrier;
      $laytimeDemurrage->ship_name = $request->shipName;
      $laytimeDemurrage->tank_condition = $request->tankCondition;
      $laytimeDemurrage->gross_volume = $request->grossVolume;
      $laytimeDemurrage->net_energy = $request->netEnergy;
      $laytimeDemurrage->company_id = User::find($laytimeDemurrage->created_by)->company->id;
      $laytimeDemurrage->save();

      if ($request->hasFile('dokumen')) {
        foreach ($request->file('dokumen') as $value) {
          $extension = pathinfo($value->getClientOriginalName(), PATHINFO_EXTENSION);
          $uploads = new LaytimeDemurrageFile();
          $uploads->filename = time() . rand(100, 999) . '.' . $extension;
          $uploads->laytime_id = $laytimeDemurrage->id;
          Storage::putFileAs('public/laytime-demurage',  new File($value->getRealPath()), $uploads->filename);
          $uploads->save();
        }
      }

      $shipNomination = ShipNomination::where('laytime_demurrage_id', $laytimeDemurrage->id)->first();

      if ($shipNomination != null) {
        $lngSupplyProjection = LNGSupplyProjection::where('ship_nomination_id', $shipNomination->id)->first();
        if ($lngSupplyProjection != null) {
          $lngSupplyProjection->realization = $laytimeDemurrage->gross_volume;
          $lngSupplyProjection->save();
        }
      }

      DB::commit();

      return redirect('/laytime-demurrage/create-sts/' . $request->laytimeDemurrageId);
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
    }
  }

  public function storeSts(Request $request)
  {
    try {
      DB::beginTransaction();
      $laytimeDemurrage = LaytimeDemurrage::find($request->laytimeDemurrageId);
      $laytimeDemurrage->scheduled_sts = is_null($request->scheduledSts) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->scheduledSts)->format('Y-m-d H:i');
      $laytimeDemurrage->nor_tendered = is_null($request->norTendered) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->norTendered)->format('Y-m-d H:i');
      $laytimeDemurrage->pilot_on_board = is_null($request->pilotOnBoard) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->pilotOnBoard)->format('Y-m-d H:i');
      $laytimeDemurrage->fist_line = is_null($request->fistLine) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->fistLine)->format('Y-m-d H:i');
      $laytimeDemurrage->all_fast = is_null($request->allFast) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->allFast)->format('Y-m-d H:i');
      $laytimeDemurrage->surveyor_on_board = is_null($request->surveyorOnBoard) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->surveyorOnBoard)->format('Y-m-d H:i');
      $laytimeDemurrage->nor_accepted = is_null($request->norAccepted) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->norAccepted)->format('Y-m-d H:i');
      $laytimeDemurrage->command_connection_of_vapor_hose = is_null($request->commandConnectionForVaporHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commandConnectionForVaporHose)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_connection_of_vapor_hose = is_null($request->completedConnectionOfVaporHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedConnectionOfVaporHose)->format('Y-m-d H:i');
      $laytimeDemurrage->commenced_connection_of_liquid_hose = is_null($request->commencedConnectionOfLiquidHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commencedConnectionOfLiquidHose)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_connection_of_liquid_hose = is_null($request->completedConnectionOfLiquidHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedConnectionOfLiquidHose)->format('Y-m-d H:i');
      $laytimeDemurrage->opening_custody_transfer_inspection = is_null($request->openingCustodyTransferInspection) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->openingCustodyTransferInspection)->format('Y-m-d H:i');
      $laytimeDemurrage->commenced_cool_down_sts_hoses = is_null($request->commencedCooldownStsHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commencedCooldownStsHose)->format('Y-m-d H:i');
      $laytimeDemurrage->commenced_fsru_tank_cooldown = is_null($request->commencedFsruTankCooldown) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commencedFsruTankCooldown)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_fsru_tank_cooldown_others = is_null($request->completedFsruTankOthers) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedFsruTankOthers)->format('Y-m-d H:i');
      $laytimeDemurrage->commenced_discharge_of_cargo = is_null($request->commencedDischargeOfCargo) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commencedDischargeOfCargo)->format('Y-m-d H:i');
      $laytimeDemurrage->maximum_rate = is_null($request->maximumRate) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->maximumRate)->format('Y-m-d H:i');
      $laytimeDemurrage->rate_down = is_null($request->rateDown) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->rateDown)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_discharge_of_cargo = is_null($request->completedDischargeOfCargo) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedDischargeOfCargo)->format('Y-m-d H:i');
      $laytimeDemurrage->commenced_disconnection_of_liquid_hose = is_null($request->commencedDisconnectionOfLiquidHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commencedDisconnectionOfLiquidHose)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_disconnection_of_liquid_hose = is_null($request->completedDisconnectionOfLiquidHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedDisconnectionOfLiquidHose)->format('Y-m-d H:i');
      $laytimeDemurrage->commenced_disconnection_of_vapor_hose = is_null($request->commencedDisconnectionOfVaporHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commencedDisconnectionOfVaporHose)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_disconnection_of_vapor_hose = is_null($request->completedDisconnectionOfVaporHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedDisconnectionOfVaporHose)->format('Y-m-d H:i');
      $laytimeDemurrage->closing_custody_transfer_inspection = is_null($request->closingCustodyTransferInspection) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->closingCustodyTransferInspection)->format('Y-m-d H:i');
      $laytimeDemurrage->document_on_board = is_null($request->documentOnBoard) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->documentOnBoard)->format('Y-m-d H:i');
      $laytimeDemurrage->closing_meeting_at_ship_side = is_null($request->closingMeetingAtShipSide) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->closingMeetingAtShipSide)->format('Y-m-d H:i');
      $laytimeDemurrage->surveyor_left_vessel = is_null($request->surveyorLeftVessel) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->surveyorLeftVessel)->format('Y-m-d H:i');
      $laytimeDemurrage->vessel_sailed = is_null($request->vesselSailed) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->vesselSailed)->format('Y-m-d H:i');
      $laytimeDemurrage->eta_next_port_tlng = is_null($request->etaNextPort) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->etaNextPort)->format('Y-m-d H:i');

      $laytimeDemurrage->completed_cooldown_sts_hose = is_null($request->completedCooldownStsHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedCooldownStsHose)->format('Y-m-d H:i');
      $laytimeDemurrage->save();

      DB::commit();

      return redirect('/laytime-demurrage/create-additional/' . $request->laytimeDemurrageId);
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
    }
  }

  public function storeAdditional(Request $request)
  {
    try {
      DB::beginTransaction();
      $laytimeDemurrage = LaytimeDemurrage::find($request->laytimeDemurrageId);
      $laytimeDemurrage->start_purging_vapor_line = is_null($request->startPurgingVaporLine) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->startPurgingVaporLine)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_purging_vapor_line = is_null($request->completedPurgingVaporLine) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedPurgingVaporLine)->format('Y-m-d H:i');
      $laytimeDemurrage->start_purging_liquid_line = is_null($request->startPurgingLiquidLine) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->startPurgingLiquidLine)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_purging_liquid_line = is_null($request->completedPurgingLiquidLine) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedPurgingLiquidLine)->format('Y-m-d H:i');
      $laytimeDemurrage->lngc_resume_dual_burning = is_null($request->lngcResumeDualBurning) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->lngcResumeDualBurning)->format('Y-m-d H:i');
      $laytimeDemurrage->start_warm_esd_test = is_null($request->startWarmEsdTest) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->startWarmEsdTest)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_warm_esd_test = is_null($request->completedWarmEsdTest) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedWarmEsdTest)->format('Y-m-d H:i');
      $laytimeDemurrage->start_cold_esd_test = is_null($request->startColdEsdTest) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->startColdEsdTest)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_cold_esd_test = is_null($request->completedColdEsdTest) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedColdEsdTest)->format('Y-m-d H:i');
      $laytimeDemurrage->start_purging_liquid_hose = is_null($request->startPurgingLiquidHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->startPurgingLiquidHose)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_purging_liquid_hose = is_null($request->completedPurgingLiquidHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedPurgingLiquidHose)->format('Y-m-d H:i');
      $laytimeDemurrage->start_purging_vapor_hose = is_null($request->startPurgingVaporHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->startPurgingVaporHose)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_purging_vapor_hose = is_null($request->completedPurgingVaporHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedPurgingVaporHose)->format('Y-m-d H:i');
      $laytimeDemurrage->save();

      DB::commit();

      return redirect('/laytime-demurrage/create-actual-time/' . $request->laytimeDemurrageId);
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
    }
  }

  public function storeActualTime(Request $request)
  {
    try {
      DB::beginTransaction();
      $laytimeDemurrage = LaytimeDemurrage::with(['shipNomination', 'shipNomination.client'])->find($request->laytimeDemurrageId);
      $laytimeDemurrage->is_demurrage = $request->isDemurrage == 'true' ? 1 : 0;

      $laytimeDemurrage->allowed_time = $request->allowedLaytime;
      $laytimeDemurrage->save();

      DB::commit();

      LaytimeDemurrageSubmitEvent::dispatch($laytimeDemurrage);

      return redirect('/laytime-demurrage')->with(['title' => "Anda berhasil", 'success' => "Laytime dan Demurrage Berhasil Diinput"]);
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Melakukan laytime dan demurrage."]);
    }
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
    $laytimeDemurrage = LaytimeDemurrage::with(['shipNomination', 'shipNomination.LNGSupplyProjection'])->find($id);
    $data['laytimeDemurrage'] = $laytimeDemurrage;

    $data['demurrageCalculated'] = $laytimeDemurrage->demurrage_calculated;

    return view('laytime_demurrage.show', $data);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
    $data['laytimeDemurrage'] = LaytimeDemurrage::with(['shipNomination', 'shipNomination.LNGSupplyProjection'])->find($id);

    return view('laytime_demurrage.update-step.edit', $data);
  }

  public function editSts($id)
  {
    $data['laytimeDemurrage'] = LaytimeDemurrage::find($id);

    return view('laytime_demurrage.update-step.sts', $data);
  }

  public function editAdditional($id)
  {
    $data['laytimeDemurrage'] = LaytimeDemurrage::find($id);

    return view('laytime_demurrage.update-step.additional', $data);
  }

  public function editActualTime(Request $request, $id)
  {
    if ($request->has('laytimeFormula')) {
      DB::beginTransaction();
      try {
        $laytimeFormula = LaytimeFormula::find($request->laytimeFormula);

        if ($laytimeFormula == null && $request->laytimeFormula != "")
          return redirect()->back()->with(['title' => "Gagal", 'error' => "Invalid Laytime Formula."]);

        $laytimeDemurrage = LaytimeDemurrage::find($id);

        $laytimeDemurrage->laytime_formula_id = ($request->laytimeFormula != "") ? $laytimeFormula->id : null;

        $laytimeDemurrage->save();
      } catch (\Throwable $th) {
        DB::rollback();
        return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
      } finally {
        DB::commit();
      }

      return redirect()->route('laytimeDemurrage.editActualTime', ['id' => $id]);
    }

    $laytimeDemurrage = LaytimeDemurrage::find($id);
    $data['laytimeDemurrage'] = $laytimeDemurrage;

    $data['demurrageCalculated'] = $laytimeDemurrage->demurrage_calculated;
    $data['laytimeFormulaOptions'] = LaytimeFormula::all(['id', 'formula_name']);

    return view('laytime_demurrage.update-step.actual-time', $data);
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
    $explodedScheduledSts = explode(" - ", $request->scheduledSts);

    try {
      DB::beginTransaction();
      $laytimeDemurrage = LaytimeDemurrage::find($id);
      $laytimeDemurrage->cargo_number = $request->cargoNumber;
      $laytimeDemurrage->cargo_owner = $request->cargoOwner;
      $laytimeDemurrage->lng_carrier = $request->lngCarrier;
      $laytimeDemurrage->sts_start_time = Carbon::createFromFormat('m/d/Y', $explodedScheduledSts[0])->format('Y-m-d');
      $laytimeDemurrage->sts_end_time = Carbon::createFromFormat('m/d/Y', $explodedScheduledSts[1])->format('Y-m-d');
      $laytimeDemurrage->ship_name = $request->shipName;
      $laytimeDemurrage->tank_condition = $request->tankCondition;
      $laytimeDemurrage->gross_volume = $request->grossVolume;
      $laytimeDemurrage->net_energy = $request->netEnergy;
      $laytimeDemurrage->save();

      if ($request->hasFile('dokumen')) {
        foreach ($request->file('dokumen') as $value) {
          $extension = pathinfo($value->getClientOriginalName(), PATHINFO_EXTENSION);
          $uploads = new LaytimeDemurrageFile();
          $uploads->filename = time() . rand(100, 999) . '.' . $extension;
          $uploads->laytime_id = $laytimeDemurrage->id;
          Storage::putFileAs('public/laytime-demurage',  new File($value->getRealPath()), $uploads->filename);
          $uploads->save();
        }
      }

      $shipNomination = ShipNomination::where('laytime_demurrage_id', $laytimeDemurrage->id)->first();

      if ($shipNomination != null) {
        $lngSupplyProjection = LNGSupplyProjection::where('ship_nomination_id', $shipNomination->id)->first();
        if ($lngSupplyProjection != null) {
          $lngSupplyProjection->realization = $laytimeDemurrage->gross_volume;
          $lngSupplyProjection->save();
        }
      }

      DB::commit();

      return redirect('/laytime-demurrage/edit/sts/' . $laytimeDemurrage->id);
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
    }
  }
  public function updateSts(Request $request, $id)
  {
    try {
      DB::beginTransaction();
      $laytimeDemurrage = LaytimeDemurrage::find($id);
      $laytimeDemurrage->scheduled_sts = is_null($request->scheduledSts) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->scheduledSts)->format('Y-m-d H:i');
      $laytimeDemurrage->nor_tendered = is_null($request->norTendered) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->norTendered)->format('Y-m-d H:i');
      $laytimeDemurrage->pilot_on_board = is_null($request->pilotOnBoard) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->pilotOnBoard)->format('Y-m-d H:i');
      $laytimeDemurrage->fist_line = is_null($request->fistLine) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->fistLine)->format('Y-m-d H:i');
      $laytimeDemurrage->all_fast = is_null($request->allFast) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->allFast)->format('Y-m-d H:i');
      $laytimeDemurrage->surveyor_on_board = is_null($request->surveyorOnBoard) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->surveyorOnBoard)->format('Y-m-d H:i');
      $laytimeDemurrage->nor_accepted = is_null($request->norAccepted) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->norAccepted)->format('Y-m-d H:i');
      $laytimeDemurrage->command_connection_of_vapor_hose = is_null($request->commandConnectionForVaporHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commandConnectionForVaporHose)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_connection_of_vapor_hose = is_null($request->completedConnectionOfVaporHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedConnectionOfVaporHose)->format('Y-m-d H:i');
      $laytimeDemurrage->commenced_connection_of_liquid_hose = is_null($request->commencedConnectionOfLiquidHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commencedConnectionOfLiquidHose)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_connection_of_liquid_hose = is_null($request->completedConnectionOfLiquidHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedConnectionOfLiquidHose)->format('Y-m-d H:i');
      $laytimeDemurrage->opening_custody_transfer_inspection = is_null($request->openingCustodyTransferInspection) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->openingCustodyTransferInspection)->format('Y-m-d H:i');
      $laytimeDemurrage->commenced_cool_down_sts_hoses = is_null($request->commencedCooldownStsHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commencedCooldownStsHose)->format('Y-m-d H:i');
      $laytimeDemurrage->commenced_fsru_tank_cooldown = is_null($request->commencedFsruTankCooldown) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commencedFsruTankCooldown)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_fsru_tank_cooldown_others = is_null($request->completedFsruTankOthers) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedFsruTankOthers)->format('Y-m-d H:i');
      $laytimeDemurrage->commenced_discharge_of_cargo = is_null($request->commencedDischargeOfCargo) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commencedDischargeOfCargo)->format('Y-m-d H:i');
      $laytimeDemurrage->maximum_rate = is_null($request->maximumRate) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->maximumRate)->format('Y-m-d H:i');
      $laytimeDemurrage->rate_down = is_null($request->rateDown) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->rateDown)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_discharge_of_cargo = is_null($request->completedDischargeOfCargo) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedDischargeOfCargo)->format('Y-m-d H:i');
      $laytimeDemurrage->commenced_disconnection_of_liquid_hose = is_null($request->commencedDisconnectionOfLiquidHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commencedDisconnectionOfLiquidHose)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_disconnection_of_liquid_hose = is_null($request->completedDisconnectionOfLiquidHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedDisconnectionOfLiquidHose)->format('Y-m-d H:i');
      $laytimeDemurrage->commenced_disconnection_of_vapor_hose = is_null($request->commencedDisconnectionOfVaporHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->commencedDisconnectionOfVaporHose)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_disconnection_of_vapor_hose = is_null($request->completedDisconnectionOfVaporHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedDisconnectionOfVaporHose)->format('Y-m-d H:i');
      $laytimeDemurrage->closing_custody_transfer_inspection = is_null($request->closingCustodyTransferInspection) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->closingCustodyTransferInspection)->format('Y-m-d H:i');
      $laytimeDemurrage->document_on_board = is_null($request->documentOnBoard) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->documentOnBoard)->format('Y-m-d H:i');
      $laytimeDemurrage->closing_meeting_at_ship_side = is_null($request->closingMeetingAtShipSide) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->closingMeetingAtShipSide)->format('Y-m-d H:i');
      $laytimeDemurrage->surveyor_left_vessel = is_null($request->surveyorLeftVessel) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->surveyorLeftVessel)->format('Y-m-d H:i');
      $laytimeDemurrage->vessel_sailed = is_null($request->vesselSailed) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->vesselSailed)->format('Y-m-d H:i');
      $laytimeDemurrage->eta_next_port_tlng = is_null($request->etaNextPort) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->etaNextPort)->format('Y-m-d H:i');

      $laytimeDemurrage->completed_cooldown_sts_hose = is_null($request->completedCooldownStsHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedCooldownStsHose)->format('Y-m-d H:i');
      $laytimeDemurrage->save();

      DB::commit();

      return redirect('/laytime-demurrage/edit/additional/' . $laytimeDemurrage->id);
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
    }
  }

  public function updateAdditional(Request $request, $id)
  {
    try {
      DB::beginTransaction();
      $laytimeDemurrage = LaytimeDemurrage::find($id);
      $laytimeDemurrage->start_purging_vapor_line = is_null($request->startPurgingVaporLine) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->startPurgingVaporLine)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_purging_vapor_line = is_null($request->completedPurgingVaporLine) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedPurgingVaporLine)->format('Y-m-d H:i');
      $laytimeDemurrage->start_purging_liquid_line = is_null($request->startPurgingLiquidLine) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->startPurgingLiquidLine)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_purging_liquid_line = is_null($request->completedPurgingLiquidLine) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedPurgingLiquidLine)->format('Y-m-d H:i');
      $laytimeDemurrage->lngc_resume_dual_burning = is_null($request->lngcResumeDualBurning) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->lngcResumeDualBurning)->format('Y-m-d H:i');
      $laytimeDemurrage->start_warm_esd_test = is_null($request->startWarmEsdTest) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->startWarmEsdTest)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_warm_esd_test = is_null($request->completedWarmEsdTest) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedWarmEsdTest)->format('Y-m-d H:i');
      $laytimeDemurrage->start_cold_esd_test = is_null($request->startColdEsdTest) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->startColdEsdTest)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_cold_esd_test = is_null($request->completedColdEsdTest) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedColdEsdTest)->format('Y-m-d H:i');
      $laytimeDemurrage->start_purging_liquid_hose = is_null($request->startPurgingLiquidHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->startPurgingLiquidHose)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_purging_liquid_hose = is_null($request->completedPurgingLiquidHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedPurgingLiquidHose)->format('Y-m-d H:i');
      $laytimeDemurrage->start_purging_vapor_hose = is_null($request->startPurgingVaporHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->startPurgingVaporHose)->format('Y-m-d H:i');
      $laytimeDemurrage->completed_purging_vapor_hose = is_null($request->completedPurgingVaporHose) ? null : Carbon::createFromFormat('d-m-Y H:i', $request->completedPurgingVaporHose)->format('Y-m-d H:i');
      $laytimeDemurrage->save();

      DB::commit();

      return redirect('/laytime-demurrage/edit/actual-time/' . $laytimeDemurrage->id);
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
    }
  }

  public function updateActualTime(Request $request, $id)
  {
    try {
      DB::beginTransaction();
      $laytimeDemurrage = LaytimeDemurrage::with(['shipNomination', 'shipNomination.client'])->find($request->laytimeDemurrageId);
      $laytimeDemurrage->is_demurrage = $request->isDemurrage == 'true' ? 1 : 0;
      $laytimeDemurrage->allowed_time = $request->allowedLaytime;
      $laytimeDemurrage->save();

      LaytimeDemurrageSubmitEvent::dispatch($laytimeDemurrage);

      DB::commit();

      return redirect('/laytime-demurrage');
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
    }
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    DB::beginTransaction();

    try {
      $laytimeDemurrage = LaytimeDemurrage::findOrFail($id);
      $shipNomination = ShipNomination::find($laytimeDemurrage->ship_nomination_id);
      $lngSupplyProjection = LNGSupplyProjection::find($shipNomination->lng_supply_projection_id);

      if (!is_null($shipNomination)) {
        $shipNomination->laytime_demurrage_id = null;
        $shipNomination->status = 'sscs_in_progress';
        $shipNomination->save();
      }
      if (!is_null($lngSupplyProjection)) {
        $lngSupplyProjection->administration_status = 'sscs_in_progress';
        $lngSupplyProjection->operational_status = null;
        $lngSupplyProjection->save();
      }

      $laytimeDemurrage->delete();


      DB::commit();
      DB::statement('SET FOREIGN_KEY_CHECKS=0;');
      return response()->noContent();
    } catch (\Throwable $th) {
      DB::rollBack();
      return abort(500, $th->getMessage());
    }
  }

  public function export()
  {
    $user = Auth::user();
    $isExternal = $user->userInfo->type == 2;
    $userId = $user->id;
    $companyId = $user->company_id;

    return Excel::download(new ExportLaytimeDemurrage($isExternal, $userId, $companyId), 'laytimedemurrage' . date('dMYHis') . '.xlsx');
  }

  public function download($id)
  {
    return Excel::download(new ExportTimeLogUnload($id), 'download-laytimedemurrage' . $id . '.xlsx');
  }

  function deleteFile(Request $request)
  {
    try {
      $file = LaytimeDemurrageFile::find($request->id);
      Storage::delete('public/laytime-demurage', $file->filename);
      $file->delete();
      return response()->json('oke');
    } catch (\Throwable $th) {
      throw $th;
    }
  }
}
