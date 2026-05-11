<?php

namespace App\Http\Controllers;

use App\Events\ShipNominationAssignmentEvent;
use App\Events\ShipNominationPlanningEvent;
use App\Events\ShipNominationSubmitEvent;
use App\Exports\DownloadShipNomination;
use App\Exports\ExportShipNomination;
use App\Models\Client;
use App\Models\LaytimeDemurrage;
use App\Models\LNGSupplyProjection;
use App\Models\Ship;
use App\Models\ShipManagementEngineer;
use App\Models\ShipNomination;
use App\Models\ShipOperator;
use App\Models\ShipOwner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\TemplateProcessor;
use Carbon\Carbon;

use Illuminate\Support\Facades\Storage;

use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;

class ShipNominationController extends Controller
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

            $allRecords = ShipNomination::orderBy('created_at', 'desc')->get();

            $stsCounters = [];
            $stsGlobalCounter = 1;
            $stsMap = [];

            foreach ($allRecords as $row) {
                $year = Carbon::parse($row->scheduled_loading)->format('Y');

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


            $data = ShipNomination::with(['ship','client','approvedBy']);

      if ($request->has('administrationStatus')) {
        $data->where('status', $request->administrationStatus);
      }

      if ($request->has('operationalStatus')) {
        $data->whereRelation('LNGSupplyProjection', function ($LNGSupplyProjection) use ($request) {
          $LNGSupplyProjection->where('administration_status', $request->operationalStatus);
        });
      }

      if ($request->has('userType')) {
        $data->whereRelation('users', function ($users) use ($request) {
          $users->whereRelation(
            'userInfo',
            function ($userInfo) use ($request) {
              $userInfo->where('type', $request->userType);
            }
          );
        });
      }

      if ($request->has('requestType')) {
        $data->where('request_type', $request->requestType);
      }

      if ($isExternal) {
        $data->where('client_id', $user->company->id);
      } else {
        $data;
      }

            $data = $data->orderBy('scheduled_loading', 'asc')->get();

            foreach ($data as $row) {
                $row->kode_sts = $stsMap[$row->id]['kode_sts'] ?? '-';
                $row->sts_ke = $stsMap[$row->id]['sts_ke'] ?? '-';
            }

            return datatables()->of($data)
                ->addColumn('kode_sts', function ($data) {
                    return $data->kode_sts;
                })
                ->addColumn('sts_ke', function ($data) {
                    return $data->sts_ke;
                })
                ->addColumn('aksi', function ($data) use ($isExternal) {
                    $button = "<button class='view btn btn-default' id='" . $data->id . "' ><i class='ti ti-eye'></i></button>";
                    $editUrl = "";

          if (is_null($data->ship)) {
            $editUrl = "ship-nomination/edit-ship/" . $data->id;
          } else if (is_null($data->ship->shipOwner)) {
            $editUrl = "ship-nomination/edit-ship-owner/" . $data->id;
          } else if (is_null($data->shipOperator)) {
            $editUrl = "ship-nomination/edit-ship-operator/" . $data->id;
          } else if (is_null($data->shipManagementEngineer)) {
            $editUrl = "ship-nomination/edit-ship-me/" . $data->id;
          } else if (is_null($data->quantity) && is_null($data->density)) {
            $editUrl = "ship-nomination/edit-cargo/" . $data->id;
          } else if (is_null($data->approved_by) && is_null($data->signature_type) || ($data->signature_type == "wet" && is_null($data->signature_url))) {
            $editUrl = "ship-nomination/edit-confirmation/" . $data->id;
          } else {
            $editUrl = "/ship-nomination/edit/" . $data->id;
          }


          $button .= "<div class='btn-group'>
                        <button type='button' class='btn btn-default' data-bs-toggle='dropdown' aria-expanded='false'>
                            <i class='ti ti-dots-vertical'></i>
                        </button>
                        <ul class='dropdown-menu dropdown-pgn'>
                        ";


          if ($isExternal) {
            if ($data->status != 'sscs_in_progress' && $data->status != 'sscs_completed' && $data->status != 'completed') {
              $button .= "<li><a class='dropdown-item edit' href=\"$editUrl\">Edit</a></li>";
            }
          } else {
            $button .= "<li><a class='dropdown-item edit' href=\"$editUrl\">Edit</a></li>";

            if ($data->status != 'completed') {
              $button .= "<li><a class='dropdown-item delete' id='" . $data->id . "'>Hapus</a></li>";
            }
          }

          if (is_null($data->lng_supply_projection_id)) {
            $button .= "<li><a class='dropdown-item nominate' id='" . $data->id . "' >Assign Projection</a></li>";
          } else {
            if (!$isExternal && $data->status != 'nominated') {
              $button .= "<li><a class='dropdown-item changeAdministrationStatus' data-currentstatus=" . $data->status . " id='" . $data->id . "'>Change Administration Status</a></li>";
            }
          }

          if (!is_null($data->lng_supply_projection_id)) {
            $button .= "<li><a class='dropdown-item download' href='#' id='" .
              $data->id .
              "'>Download</a></li>";
          }
          $button .= " </ul></div>";
          return $button;
        })
        ->addColumn('raw_status', function ($data) {
          $adminView = "";

          if ($data->status == "info") {
            $adminView = "<span class='badge bg-secondary' style='width:150px'>Info</span> <br/>";
          } else if ($data->status == "nominated") {
            $adminView = "<span class='badge bg-warning' style='width:150px'>Nominated</span> <br/>";
          } else if ($data->status == "sscs_in_progress") {
            $adminView = "<span class='badge bg-primary' style='width:150px'>SSCS (Progress)</span> <br/>";
          } else if ($data->status == "sscs_completed") {
            $adminView = "<span class='badge bg-info' style='width:150px'>SSCS (Completed)</span> <br/>";
          } else if ($data->status == "completed") {
            $adminView = "<span class='badge bg-success' style='width:150px'>Completed</span> <br/>";
          } else if ($data->status == "cancelled") {
            $adminView = "<span class='badge bg-danger' style='width:150px'>Cancelled</span> <br/>";
          }

          return $adminView;
        })
        ->addColumn('supply_projection', function ($data) {
          if (!is_null($data->lng_supply_projection_id)) {
            return "<span class=\"badge bg-success\"><i class=\"ti ti-check\"></i></span> ";
          }
          return "<span class=\"badge bg-danger\"><i class=\"ti ti-x\"></i></span> ";
        })
        ->addColumn('request_type_format', function ($data) {
          $adminView = "";

          if ($data->request_type == "new_vessel_compatibility_study") {
            $adminView = "New Vessel-Compatibility Study";
          } else if ($data->request_type == "registered_approved_vessel_safety_screening") {
            $adminView = "Registered/Approved Vessel-Safety Screening";
          } else {
            $adminView = "Belum diisi";
          }

          return $adminView;
        })
        ->rawColumns(['aksi', 'raw_status', 'request_type_format', 'supply_projection'])
        ->make(true);
    }

    return view('ShipNomination.index');
  }

  public function create()
  {
    $options = LNGSupplyProjection::select('id', 'cargo_owner', 'cargo_number', 'terminal', 'lng_carrier', 'lng_source', 'terminal')->get();

    return view("ShipNomination.request-information", compact($options));
  }

  public function nominateProjection(Request $request, $id)
  {
    $user = Auth::user();

    if ($request->ajax()) {
      $data = LNGSupplyProjection::where('ship_nomination_id', null)->where('company_id', $user->company_id)->get();
      return datatables()->of($data)
        ->addColumn('pilih', function ($data) {
          $radio = "<input type='radio' id='" . $data->id . "'  name='lngIdRadio' class='form-check-input' value='" . $data->id . "' />";

          return $radio;
        })
        ->rawColumns(['pilih'])
        ->make(true);
    }

    return view("ShipNomination.create-supply-projection-from-unnominated");
  }

  public function createSupplyProjection(Request $request)
  {
    $user = Auth::user();

    if ($request->ajax()) {
      $data = LNGSupplyProjection::where('ship_nomination_id', null)->where('company_id', $user->company_id)->get();
      return datatables()->of($data)
        ->addColumn('pilih', function ($data) {
          $radio = "<input type='radio' id='" . $data->id . "'  name='lngIdRadio' class='form-check-input' value='" . $data->id . "' />";

          return $radio;
        })
        ->rawColumns(['pilih'])
        ->make(true);
    }

    return view("ShipNomination.create-lng-supply-projection");
  }

  public function createShipInformation($id)
  {
    $data['shipNomination'] = ShipNomination::with(['LNGSupplyProjection'])->find($id);
    $data['shipdata1'] = Ship::distinct()->get('name');
    $data['shipdata2'] = Ship::distinct()->get('imo_number');


    return view("ShipNomination.ship-information", $data);
  }

  public function createShipOwnerInformation($id)
  {
    $data['shipNomination'] = ShipNomination::with(['ship'])->find($id);
    $data['shipdata1'] = ShipOwner::distinct()->get('name');
    $data['shipdata2'] = ShipOwner::distinct()->get('contact_name');
    $data['shipdata3'] = ShipOwner::distinct()->get('telephone');
    $data['shipdata4'] = ShipOwner::distinct()->get('handphone');
    $data['shipdata5'] = ShipOwner::distinct()->get('fax');
    $data['shipdata6'] = ShipOwner::distinct()->get('email');


    return view("ShipNomination.ship-owner-information", $data);
  }

  public function createShipOperatorInformation($id)
  {
    $data['shipNomination'] = ShipNomination::with(['ship'])->find($id);
    $data['shipdata1'] = ShipOperator::distinct()->get('name');
    $data['shipdata2'] = ShipOperator::distinct()->get('contact_name');
    $data['shipdata4'] = ShipOperator::distinct()->get('handphone');
    $data['shipdata3'] = ShipOperator::distinct()->get('telephone');
    $data['shipdata5'] = ShipOperator::distinct()->get('fax');
    $data['shipdata6'] = ShipOperator::distinct()->get('email');

    return view("ShipNomination.ship-operator-information", $data);
  }

  public function createShipMEInformation($id)
  {
    $data['shipNomination'] = ShipNomination::find($id);
    $data['shipdata1'] = ShipManagementEngineer::distinct()->get('name');
    $data['shipdata2'] = ShipManagementEngineer::distinct()->get('contact_name');
    $data['shipdata3'] = ShipManagementEngineer::distinct()->get('telephone');
    $data['shipdata4'] = ShipManagementEngineer::distinct()->get('handphone');
    $data['shipdata5'] = ShipManagementEngineer::distinct()->get('fax');
    $data['shipdata6'] = ShipManagementEngineer::distinct()->get('email');

    return view("ShipNomination.ship-management-engineer-information", $data);
  }

  public function createCargoInformation($id)
  {
    $data['shipNomination'] = ShipNomination::with('LNGSupplyProjection')->find($id);

    return view("ShipNomination.ship-cargo-information", $data);
  }

  public function createConfirmation($id)
  {
    $data['shipNomination'] = ShipNomination::find($id);

    return view("ShipNomination.ship-confirmation", $data);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  \App\Models\ShipNomination  $shipNomination
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
    $user = Auth::user();

    $data['shipNomination'] = ShipNomination::with(['client'])->find($id);

    $shipNominationId = $data['shipNomination']->id;
    $data['LNGSupplyProjection'] = !$user->isAdmin() ? LNGSupplyProjection::where('ship_nomination_id', null)->where('company_id', $user->company_id)->get() : LNGSupplyProjection::where('ship_nomination_id', null)->orWhere('ship_nomination_id', $shipNominationId)->get();

    if ($data['shipNomination']->LNGSupplyProjection != null) {
      return view('ShipNomination.update-step.lng-supply-projection', $data);
    } else {
      return view('ShipNomination.update-step.request-type', $data);
    }
  }

  public function editLngSupplyProjection(Request $request, $id)
  {
    $user = Auth::user();
    $isExternal = $user->userInfo->type == 2;
    $shipNomination = ShipNomination::find($id);
    $shipNominationId = $shipNomination->id;

    if ($request->ajax()) {
      $data = $isExternal ? LNGSupplyProjection::where('company_id', $user->company_id)->orWhere('ship_nomination_id', null)->get() : LNGSupplyProjection::where('ship_nomination_id', null)->orWhere('ship_nomination_id', $shipNominationId)->get();

      foreach ($data as $d) {
        $d['shipNominationId'] = $shipNominationId;
      }

      return datatables()->of($data)
        ->addColumn('pilih', function ($data) {
          if ($data->shipNominationid == $data->ship_nomination_id) {
            $radio = "<input type='radio' id='" . $data->id . "'  name='lngIdRadio' class='form-check-input' value='" . $data->id . "' checked/>";
          } else {
            $radio = "<input type='radio' id='" . $data->id . "'  name='lngIdRadio' class='form-check-input' value='" . $data->id . "' />";
          }

          return $radio;
        })
        ->rawColumns(['pilih'])
        ->make(true);
    }
  }

  public function editRequestType($id)
  {
    $data['shipNomination'] = ShipNomination::with(['client'])->find($id);

    return view('ShipNomination.update-step.request-type', $data);
  }

  public function editShip($id)
  {
    $data['shipNomination'] = ShipNomination::with(['ship'])->find($id);

    return view('ShipNomination.update-step.ship', $data);
  }

  public function editShipOwner($id)
  {
    $data['shipNomination'] = ShipNomination::with(['ship'])->find($id);

    return view('ShipNomination.update-step.ship-owner', $data);
  }

  public function editShipOperator($id)
  {
    $data['shipNomination'] = ShipNomination::with(['shipOperator'])->find($id);

    return view('ShipNomination.update-step.ship-operator', $data);
  }

  public function editShipME($id)
  {
    $data['shipNomination'] = ShipNomination::with(['shipManagementEngineer'])->find($id);

    return view('ShipNomination.update-step.ship-me', $data);
  }

  public function editCargo($id)
  {
    $data['shipNomination'] = ShipNomination::find($id);

    return view('ShipNomination.update-step.cargo', $data);
  }

  public function editConfirmation($id)
  {
    $data['shipNomination'] = ShipNomination::find($id);

    return view('ShipNomination.update-step.ship-confirmation', $data);
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    DB::beginTransaction();
    try {
      // $client = new Client();
      // $client->name = $request->clientName;
      // $client->contact_number = $request->clientContactNumber;
      // $client->save();
      $client = Auth::user()->company;

      $shipOwner = new ShipOwner();
      $shipOwner->name = $request->shipOwnerName;
      $shipOwner->contact_name = $request->shipOwnerContactName;
      $shipOwner->telephone = $request->shipOwnerTelephone;
      $shipOwner->handphone = $request->shipOwnerHandphone;
      $shipOwner->fax = $request->shipOwnerFax;
      $shipOwner->email = $request->shipOwnerEmail;
      $shipOwner->save();

      $ship = new Ship();
      $ship->name = $request->shipName;
      $ship->imo_number = $request->shipImoNumber;
      $ship->ship_owner_id = $shipOwner->id;
      $ship->save();

      $shipOperator = new ShipOperator();
      $shipOperator->name = $request->shipOperatorName;
      $shipOperator->contact_name = $request->shipOperatorContactName;
      $shipOperator->telephone = $request->shipOperatorTelephone;
      $shipOperator->handphone = $request->shipOperatorHandphone;
      $shipOperator->fax = $request->shipOperatorFax;
      $shipOperator->email = $request->shipOperatorEmail;
      $shipOperator->save();

      $sMEngineer = new ShipManagementEngineer();
      $sMEngineer->name = $request->sMEName;
      $sMEngineer->contact_name = $request->sMEContactName;
      $sMEngineer->telephone = $request->sMETelephone;
      $sMEngineer->handphone = $request->sMEHandphone;
      $sMEngineer->fax = $request->sMEFax;
      $sMEngineer->email = $request->sMEEmail;
      $sMEngineer->save();

      $shipNomination = new ShipNomination();
      $shipNomination->client_id = Auth::user()->company_id;
      $shipNomination->ship_id = $ship->id;
      $shipNomination->ship_operator_id = $shipOperator->id;
      $shipNomination->ship_management_engineer_id = $sMEngineer->id;
      $shipNomination->lng_supply_projection_id = $request->lngSupplyProjectionId;
      $shipNomination->request_type = $request->requestType;
      $shipNomination->quantity = $request->quantity;
      $shipNomination->density = $request->density;
      $shipNomination->signature_type = $request->signature_type;
      $shipNomination->signature_url = $request->signature_url;
      $shipNomination->company_id = Auth::user()->company->id;
      $shipNomination->save();

      DB::commit();
      return redirect()->back()->with(['title' => "Anda berhasil", 'message' => "Sukses! Ship nomination berhasil ditambahkan"]);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat menambahkan ship nomination."]);
    }
  }

  public function storeNominateProjection(Request $request, $id)
  {
    $user = Auth::user();

    try {
      DB::beginTransaction();

      $shipNomination = ShipNomination::findOrFail($id);
      $LNGSupplyProjection = LNGSupplyProjection::find($request->LNGId);


      if (!is_null($shipNomination->lng_supply_projection_id)) {
        abort(404);
      }


      $shipNomination->lng_supply_projection_id = $request->LNGId;
      $shipNomination->scheduled_loading = $LNGSupplyProjection->est_departure;
      $shipNomination->scheduled_unloading = $LNGSupplyProjection->est_arrival;
      $shipNomination->quantity = $LNGSupplyProjection->lng_nominated;

      $shipNomination->save();

      $LNGSupplyProjection->ship_nomination_id = $shipNomination->id;
      $LNGSupplyProjection->save();

      DB::commit();

      return redirect('/ship-nomination')->with(['title' => "Anda berhasil", 'message' => "Sukses! Proyeksi berhasil dipasangkan pada ship nomination."]);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat menambahkan ship nomination."]);
    }
  }

  public function storeSupplyProjection(Request $request)
  {
    $user = Auth::user();

    try {
      DB::beginTransaction();

      $shipNomination = new ShipNomination();
      $shipNomination->lng_supply_projection_id = $request->LNGId;
      $shipNomination->status = "info";
      $shipNomination->created_by = $user->id;
      $shipNomination->save();

      $LNGSupplyProjection = LNGSupplyProjection::find($request->LNGId);
      $LNGSupplyProjection->ship_nomination_id = $shipNomination->id;
      $LNGSupplyProjection->save();

      DB::commit();

      return redirect('/ship-nomination/create')->with(['shipNominationId' => $shipNomination->id]);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat menambahkan ship nomination."]);
    }
  }

  public function storeRequestInformation(Request $request)
  {
    $user = Auth::user();

    try {
      DB::beginTransaction();
      // $client = new Client();
      // $client->name = $request->clientName;
      // $client->contact_number = $request->clientContact;
      // $client->save();
      $client = Auth::user()->company;

      $shipNomination = $request->shipNominationId != null ? ShipNomination::find($request->shipNominationId) : new ShipNomination();
      $shipNomination->client_id = $client->id;
      $shipNomination->request_type = $request->requestType;
      $shipNomination->created_by = $user->id;
      $shipNomination->contact_info = $request->clientContact;
      $shipNomination->status = "info";
      $shipNomination->save();

      DB::commit();

      return redirect('/ship-nomination/create-ship-information/' . $shipNomination->id);
    } catch (\Throwable $th) {
      DB::rollback();
      echo $th->getMessage();
      // return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
    }
  }

  public function storeShipInformation(Request $request)
  {
    try {
      DB::beginTransaction();
      $ship = new Ship();
      $ship->name = $request->shipName;
      $ship->imo_number = $request->imoNumber;
      $ship->save();

      $shipNomination = ShipNomination::where('id', $request->shipNominationId)->first();
      $shipNomination->ship_id = $ship->id;
      $shipNomination->scheduled_loading = $request->scheduledLoading;
      $shipNomination->scheduled_unloading = $request->scheduledUnloading;
      $shipNomination->save();

      $LNGSupplyProjection = LNGSupplyProjection::where('ship_nomination_id', $shipNomination->id)->first();
      if ($LNGSupplyProjection != null) {
        $LNGSupplyProjection->est_departure = $shipNomination->scheduled_loading;
        $LNGSupplyProjection->est_arrival = $shipNomination->scheduled_unloading;
        $LNGSupplyProjection->save();
      }

      DB::commit();
      return redirect('/ship-nomination/create-ship-owner-information/' . $shipNomination->id);
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
    }
  }

  public function storeShipOwnerInformation(Request $request)
  {
    try {
      DB::beginTransaction();

      $shipNominationId = $request->shipNominationId;

      $shipOwner = new ShipOwner();
      $shipOwner->name = $request->shipOwnerName;
      $shipOwner->contact_name = $request->shipOwnerContactName;
      $shipOwner->telephone = $request->shipOwnerTelephone;
      $shipOwner->handphone = $request->shipOwnerHandphone;
      $shipOwner->fax = $request->shipOwnerFax;
      $shipOwner->email = $request->shipOwnerEmail;
      $shipOwner->save();

      $ship = Ship::where('id', $request->shipId)->first();
      $ship->ship_owner_id = $shipOwner->id;
      $ship->save();

      DB::commit();
      return redirect('/ship-nomination/create-ship-operator-information/' . $shipNominationId);
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
    }
  }

  public function storeShipOperatorInformation(Request $request)
  {
    try {
      DB::beginTransaction();

      $shipNominationId = $request->shipNominationId;

      $shipOperator = new ShipOperator();
      $shipOperator->name = $request->shipOperatorName;
      $shipOperator->contact_name = $request->shipOperatorContactName;
      $shipOperator->telephone = $request->shipOperatorTelephone;
      $shipOperator->handphone = $request->shipOperatorHandphone;
      $shipOperator->fax = $request->shipOperatorFax;
      $shipOperator->email = $request->shipOperatorEmail;
      $shipOperator->save();

      $shipNomination = ShipNomination::where('id', $shipNominationId)->first();
      $shipNomination->ship_operator_id = $shipOperator->id;
      $shipNomination->save();

      DB::commit();
      return redirect('/ship-nomination/create-ship-management-engineer-information/' . $shipNomination->id);
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
    }
  }

  public function storeShipMEInformation(Request $request)
  {
    try {
      DB::beginTransaction();

      $shipNominationId = $request->shipNominationId;

      $shipME = new ShipManagementEngineer();
      $shipME->name = $request->shipMEName;
      $shipME->contact_name = $request->shipMEContactName;
      $shipME->telephone = $request->shipMETelephone;
      $shipME->handphone = $request->shipMEHandphone;
      $shipME->fax = $request->shipMEFax;
      $shipME->email = $request->shipMEEmail;
      $shipME->save();

      $shipNomination = ShipNomination::where('id', $shipNominationId)->first();
      $shipNomination->ship_management_engineer_id = $shipME->id;
      $shipNomination->save();

      DB::commit();
      return redirect('/ship-nomination/create-cargo-information/' . $shipNomination->id);
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat request informatino Ship Nomination."]);
    }
  }

  public function storeCargoInformation(Request $request)
  {
    try {
      DB::beginTransaction();

      $shipNominationId = $request->shipNominationId;

      $shipNomination = ShipNomination::where('id', $shipNominationId)->first();
      $shipNomination->quantity = $request->cargoQuantity;
      $shipNomination->density = $request->cargoDensity;
      $shipNomination->save();

      DB::commit();
      return redirect('/ship-nomination/create-confirmation/' . $shipNomination->id);
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat menambahan Ship Nomination Cargo Information."]);
    }
  }

  public function storeConfirmation(Request $request)
  {
    $imagePath = null;

    if ($request->file() != null && !$request->ajax()) {
      $file = $request->file('signature', []) != null ? $request->file('signature', []) : $request->file('wetSignatureInput', []);
      $filename = $file->getClientOriginalName();
      $file->storeAs('public/images/' . 'signature', $filename);
      $imagePath = str_replace('"', '', 'images/signature' . '/' . $file->getClientOriginalName());
    }

    try {
      DB::beginTransaction();

      $shipNominationId = $request->shipNominationId;

      $shipNomination = ShipNomination::where('id', $shipNominationId)->first();
      $shipNomination->signature_type = $request->signatureType;
      $shipNomination->signature_url = $imagePath;
      $shipNomination->additional_info = $request->additionalInformation;
      $shipNomination->signatory_name = $request->signatureName;
      $shipNomination->signatory_position = $request->signaturePosition;
      if (!$request->ajax() && !is_null($shipNomination->signature_url)) {
        $shipNomination->status = "nominated";
      }
      $shipNomination->save();

      $lngSupplyProjection = LNGSupplyProjection::where('ship_nomination_id', $shipNomination->id)->first();
      if ($lngSupplyProjection != null) {
        $lngSupplyProjection->administration_status = "nominated";
        $lngSupplyProjection->save();
      }

      DB::commit();

      if ($request->ajax()) {
        return response()->json('ok');
      }

      ShipNominationSubmitEvent::dispatch($shipNomination->fresh());

      return redirect('/ship-nomination')->with(['title' => "Anda berhasil", 'success' => "Ship Nomination Added Successfully"]);
    } catch (\Throwable $th) {
      DB::rollback();
      if ($request->ajax()) {
        return abort(500, $th->getMessage());
      }
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat menambahan Ship Nomination Cargo Information."]);
    }
  }

  /**
   * Display the specified resource.
   *
   * @param  \App\Models\ShipNomination  $shipNomination
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
    $user = Auth::user();

    $data['shipNomination'] = ShipNomination::with(['ship', 'client', 'shipOperator', 'shipOwner', 'shipManagementEngineer', 'LNGSupplyProjection', 'ship.shipOwner'])->find($id);
    $data['isAdmin'] = $user->isAdmin();

    return view('ShipNomination.show', $data);
  }

  public function updateLNGSupplyProjection(Request $request, $id)
  {
    try {
      DB::beginTransaction();

      $shipNomination = ShipNomination::find($id);
      $lngSupplyProjection = LNGSupplyProjection::find($shipNomination->lng_supply_projection_id);

      if ($request->LNGId) {
        $shipNomination->lng_supply_projection_id = $request->LNGId;

        if ($lngSupplyProjection != null && $lngSupplyProjection->id != $request->LNGId) {
          $lngSupplyProjection->ship_nomination_id = null;
        }
      }

      $shipNomination->save();

      DB::commit();

      return redirect('/ship-nomination/edit-request-type/' . $shipNomination->id);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat updateRequestType."]);
    }
  }

  public function updateRequestType(Request $request, $id)
  {
    try {
      DB::beginTransaction();

      // $client = Client::find($request->clientId);
      // if ($client == null) {
      //     $client = new Client();
      // }
      // $client->name = $request->clientName;
      // $client->contact_number = $request->clientContact;
      // $client->save();
      $client = Auth::user()->company;

      $shipNomination = ShipNomination::find($id);
      // $shipNomination->client_id = $client->id;
      $shipNomination->contact_info = $request->clientContact;
      $shipNomination->request_type = $request->requestType;
      $shipNomination->status = "info";
      $shipNomination->save();

      DB::commit();

      return redirect('/ship-nomination/edit-ship/' . $shipNomination->id);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat updateRequestType."]);
    }
  }

  public function updateShip(Request $request, $id)
  {
    try {
      DB::beginTransaction();

      $ship = Ship::find($request->shipId);
      if ($ship == null) {
        $ship = new Ship();
      }
      $ship->name = $request->shipName;
      $ship->imo_number = $request->imoNumber;
      $ship->save();

      $shipNomination = ShipNomination::find($id);
      $shipNomination->ship_id = $ship->id;
      $shipNomination->scheduled_loading = $request->scheduledLoading;
      $shipNomination->scheduled_unloading = $request->scheduledUnloading;
      $shipNomination->save();

      $LNGSupplyProjection = LNGSupplyProjection::where('ship_nomination_id', $shipNomination->id)->first();
      if ($LNGSupplyProjection != null) {
        $LNGSupplyProjection->est_departure = $shipNomination->scheduled_loading;
        $LNGSupplyProjection->est_arrival = $shipNomination->scheduled_unloading;
        $LNGSupplyProjection->save();
      }

      DB::commit();

      return redirect('/ship-nomination/edit-ship-owner/' . $shipNomination->id);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat updateShip."]);
    }
  }

  public function updateShipOwner(Request $request, $id)
  {
    try {
      DB::beginTransaction();

      $shipOwner = ShipOwner::find($request->shipOwnerId);
      if ($shipOwner == null) {
        $shipOwner = new ShipOwner();
      }
      $shipOwner->name = $request->shipOwnerName;
      $shipOwner->contact_name = $request->shipOwnerContactName;
      $shipOwner->telephone = $request->shipOwnerTelephone;
      $shipOwner->handphone = $request->shipOwnerHandphone;
      $shipOwner->fax = $request->shipOwnerFax;
      $shipOwner->email = $request->shipOwnerEmail;
      $shipOwner->save();

      $shipNomination = ShipNomination::find($id);
      $ship = Ship::where('id', $shipNomination->ship_id)->first();
      $ship->ship_owner_id = $shipOwner->id;
      $ship->save();

      DB::commit();

      return redirect('/ship-nomination/edit-ship-operator/' . $shipNomination->id);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat updateShipOwner."]);
    }
  }

  public function updateShipOperator(Request $request, $id)
  {
    try {
      DB::beginTransaction();

      $shipOperator = ShipOperator::find($request->shipOperatorId);
      if ($shipOperator == null) {
        $shipOperator = new ShipOperator();
      }
      $shipOperator->name = $request->shipOperatorName;
      $shipOperator->contact_name = $request->shipOperatorContactName;
      $shipOperator->telephone = $request->shipOperatorTelephone;
      $shipOperator->handphone = $request->shipOperatorHandphone;
      $shipOperator->fax = $request->shipOperatorFax;
      $shipOperator->email = $request->shipOperatorEmail;
      $shipOperator->save();

      $shipNomination = ShipNomination::find($id);
      $shipNomination->ship_operator_id = $shipOperator->id;
      $shipNomination->save();

      DB::commit();

      return redirect('/ship-nomination/edit-ship-me/' . $shipNomination->id);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat updateShipOperator."]);
    }
  }

  public function updateShipME(Request $request, $id)
  {
    try {
      DB::beginTransaction();

      $shipME = ShipManagementEngineer::find($request->shipMEId);
      if ($shipME == null) {
        $shipME = new ShipManagementEngineer();
      }
      $shipME->name = $request->shipMEName;
      $shipME->contact_name = $request->shipMEContactName;
      $shipME->telephone = $request->shipMETelephone;
      $shipME->handphone = $request->shipMEHandphone;
      $shipME->fax = $request->shipMEFax;
      $shipME->email = $request->shipMEEmail;
      $shipME->save();

      $shipNomination = ShipNomination::find($id);
      $shipNomination->ship_management_engineer_id = $shipME->id;
      $shipNomination->save();

      DB::commit();

      return redirect('/ship-nomination/edit-cargo/' . $shipNomination->id);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat updateShipME."]);
    }
  }

  public function updateCargo(Request $request, $id)
  {
    try {
      DB::beginTransaction();

      $shipNomination = ShipNomination::find($id);
      $shipNomination->quantity = $request->cargoQuantity;
      $shipNomination->density = $request->cargoDensity;
      $shipNomination->save();

      $LNGSupplyProjection = LNGSupplyProjection::where('ship_nomination_id', $shipNomination->id)->first();
      if ($LNGSupplyProjection != null) {
        $LNGSupplyProjection->lng_nominated = $shipNomination->quantity;
        $LNGSupplyProjection->save();
      }


      DB::commit();

      return redirect('/ship-nomination/edit-confirmation/' . $shipNomination->id);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat updateCargo."]);
    }
  }

  public function updateConfirmation(Request $request, $id)
  {
    if ($request->file() != null) {
      $file = $request->file('signature', []) != null ? $request->file('signature', []) : $request->file('wetSignatureInput', []);
      $filename = $file->getClientOriginalName();
      $file->storeAs('public/images/' . 'signature', $filename);
      $imagePath = str_replace('"', '', 'images/signature' . '/' . $file->getClientOriginalName());
    }

    try {
      DB::beginTransaction();

      $shipNomination = ShipNomination::find($id);
      $shipNomination->signature_type = $request->signatureType;
      $shipNomination->signature_url = $request->file() ? $imagePath : $shipNomination->signature_url;
      $shipNomination->signatory_name = $request->signatureName;
      $shipNomination->signatory_position = $request->signaturePosition;
      $shipNomination->additional_info = $request->additionalInformation;
      if (!$request->ajax() && !is_null($shipNomination->signature_url)) {
        $shipNomination->status = "nominated";
      }


      $shipNomination->save();

      $lngSupplyProjection = LNGSupplyProjection::where('ship_nomination_id', $shipNomination->id)->first();
      if ($lngSupplyProjection != null) {
        $lngSupplyProjection->administration_status = "nominated";
        $lngSupplyProjection->save();
      }

      DB::commit();
      if ($request->ajax()) {
        return response()->json('ok');
      }


      return redirect('/ship-nomination/' . $shipNomination->id)->with(['title' => "Anda berhasil", 'success' => "Ship Nomination Saved and Delivered Successfully"]);;
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Gagal. Gagal saat updateConfirmation."]);
    }
  }

  public function updateAdministrationStatus(Request $request)
  {
    $request->validate([
      'shipNominationId' => 'required',
      'administrationStatus' => 'required'
    ]);

    DB::beginTransaction();
    try {

      $shipNomination = ShipNomination::find($request->shipNominationId);
      $shipNomination->status = $request->administrationStatus;

      if ($request->administrationStatus == "sscs_completed" || $request->administrationStatus == "completed") {
        if (is_null($shipNomination->laytime_demurrage_id)) {
          $laytimeDemurrage = new LaytimeDemurrage();
          $laytimeDemurrage->ship_nomination_id = $request->shipNominationId;
        } else {
          $laytimeDemurrage = LaytimeDemurrage::find($shipNomination->laytime_demurrage_id);
        }
      }

      if ($shipNomination->lng_supply_projection_id != null) {
        $lngSupplyProjection = LNGSupplyProjection::find($shipNomination->lng_supply_projection_id);
        $lngSupplyProjection->administration_status = $request->administrationStatus;
        if ($request->administrationStatus == "sscs_completed" || $request->administrationStatus == "completed") {
          $laytimeDemurrage->cargo_number = $lngSupplyProjection->cargo_number;
          $laytimeDemurrage->cargo_owner = $lngSupplyProjection->cargo_owner;
          $laytimeDemurrage->lng_carrier = $lngSupplyProjection->lng_source;
          $laytimeDemurrage->ship_name = $shipNomination->ship->name;
        }
        $lngSupplyProjection->save();
      }

      if ($request->administrationStatus == "sscs_completed" || $request->administrationStatus == "completed") {
        $laytimeDemurrage->created_by = $shipNomination->created_by;
        $laytimeDemurrage->company_id = User::findOrFail($shipNomination->created_by)->company->id;
        $laytimeDemurrage->save();
        $shipNomination->laytime_demurrage_id = $laytimeDemurrage->id;
      }

      $shipNomination->save();

      DB::commit();
      return redirect('/ship-nomination')->with(['title' => 'Anda berhasil', 'message' => 'Sukses! Proyeksi supply LNG. berhasil diubah']);
    } catch (\Throwable $th) {
      DB::rollBack();
      return redirect()
        ->back()
        ->with(['title' => 'Gagal', 'error' => 'Gagal. Gagal saat mengubah proyeksi supply LNG.']);
    }
  }

  public function sendAssignment(Request $request)
  {
    $user = Auth::user();

    $request->validate([
      'shipNominationId' => 'required'
    ]);

    try {
      ini_set('memory_limit', '-1');
      DB::beginTransaction();
      // $laytimeDemurrage = new LaytimeDemurrage();
      // $laytimeDemurrage->ship_nomination_id = $request->shipNominationId;

      $LNGSupplyProjection = LNGSupplyProjection::where('ship_nomination_id', $request->shipNominationId)->first();
      if ($LNGSupplyProjection != null) {
        // $laytimeDemurrage->cargo_number = $LNGSupplyProjection->cargo_number;
        // $laytimeDemurrage->cargo_owner = $LNGSupplyProjection->cargo_owner;
        // $laytimeDemurrage->lng_carrier = $LNGSupplyProjection->lng_source;
        $LNGSupplyProjection->administration_status = 'sscs_in_progress';
        $LNGSupplyProjection->save();
      }


      $shipNomination = ShipNomination::where('id', $request->shipNominationId)->first();
      // $laytimeDemurrage->created_by = $shipNomination->created_by;
      // $laytimeDemurrage->company_id = User::findOrFail($shipNomination->created_by)->company->id;
      // $laytimeDemurrage->save();
      // $shipNomination->laytime_demurrage_id = $laytimeDemurrage->id;
      $shipNomination->status = 'sscs_in_progress';
      $shipNomination->approved_by = $user->id;
      $shipNomination->approved_date = date('Y-m-d H:i:s');
      $shipNomination->save();

      $dataPdf = ShipNomination::with(
        'ship',
        'client',
        'shipOperator',
        'shipOwner',
        'shipManagementEngineer',
        'LNGSupplyProjection',
      )->findOrFail($shipNomination->id);

      $fileName = 'Ship_Nomination_' . $dataPdf->ship->name . " " . date('d F Y', strtotime($shipNomination->approved_date));
      $pdf = PDF::loadView(
        'exports.ship_nomination',
        ['data' => $dataPdf],
        [],
        [
          'title' => $fileName,
        ]
      );

      Storage::put('public/ship-nomination/' . $fileName . '.pdf', $pdf->output());
      ShipNominationPlanningEvent::dispatch($shipNomination->fresh());
      DB::commit();
      return redirect()->back()->with(['title' => 'Anda berhasil', 'success' => 'Sukses! Ship Nomination tersebut berhasil send assignment']);
    } catch (\Throwable $th) {
      dd($th);
      DB::rollBack();
      return redirect()
        ->back()
        ->with(['title' => 'Gagal', 'error' => 'Gagal. Gagal saat send assignment Ship Nomination.']);
    }
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\Models\ShipNomination  $shipNomination
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    DB::beginTransaction();

    try {
      $shipNomination = ShipNomination::findOrFail($id);

      if (!is_null($shipNomination->lng_supply_projection_id)) {
        $lngSupplyProjection = LNGSupplyProjection::find($shipNomination->lng_supply_projection_id);
        $lngSupplyProjection->ship_nomination_id = null;
        $lngSupplyProjection->administration_status = "info";
        $lngSupplyProjection->operational_status = null;
        $lngSupplyProjection->save();
      }

      $ship = Ship::find($shipNomination->ship_id);
      $shipOperator = ShipOperator::find($shipNomination->ship_operator_id);
      $shipOwner = ShipOwner::find($ship->ship_owner_id);
      $shipManagementEngineer = ShipManagementEngineer::find($ship->ship_owner_id);

      if (!is_null($shipNomination->laytime_demurrage_id)) {
        $laytimeDemurrage = LaytimeDemurrage::find($shipNomination->laytime_demurrage_id);
        $laytimeDemurrage->delete();
      }

      if (!is_null($ship)) $ship->delete();
      if (!is_null($shipOperator)) $shipOperator->delete();
      if (!is_null($shipOwner)) $shipOwner->delete();
      if (!is_null($shipManagementEngineer)) $shipManagementEngineer->delete();
      $shipNomination->delete();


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

    return Excel::download(new ExportShipNomination($isExternal, $userId), 'shipnomination.xlsx');
  }

  public function download(Request $request, $id)
  {

    $data = ShipNomination::with(
      'ship',
      'client',
      'shipOperator',
      'shipOwner',
      'shipManagementEngineer',
      'LNGSupplyProjection',
    )->findOrFail($id);

    if (!is_null($data->signature_url) && $data->signature_type == 'wet' && $request->query('type') != 'generate') {
      return response()->download(storage_path('app/public/' . $data->signature_url));
    }

    $fileName = 'Ship Nomination ' . $data->ship->name . " " . date('d F Y', strtotime('now'));
    $pdf = PDF::loadView(
      'exports.ship_nomination',
      ['data' => $data],
      [],
      [
        'title' => $fileName,
      ]
    );
    return $pdf->download($fileName . '.pdf');
  }

  public function downloadSurveyForm()
  {
    $file = public_path() . "/form/Ship_Nomination_Form.docx";
    $headers = array(
      'Content-Type: application/pdf',
    );

    return response()->download($file, 'Ship_Nomination_Form.docx', $headers);
  }
}
