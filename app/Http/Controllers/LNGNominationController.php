<?php

namespace App\Http\Controllers;

use App\Events\LngNominationCreated;
use App\Events\LNGNominationNominatedEvent;
use App\Http\Helper\LNGNominationReport;
use App\Http\Requests\FindLNGNominationRequest;
use App\Http\Requests\StoreLNGNominationRequest;
use App\Http\Requests\UpdateLNGNominationRequest;
use App\Http\Resources\LNGNominationCollection;
use App\Mail\LngNominationSubmitMail;
use App\Models\LNGNomination;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class LNGNominationController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
    $user = Auth::user();
    $isExternal = $user->userInfo->type == 2;

    if ($request->ajax()) {
      $data = LNGNomination::with('user', 'days');

      if ($request->has('status')) {
        $data->where('status', $request->status);
      }

      if ($isExternal) {
        $data->where('company_id', $user->company->id);
      } else {
        $data;
      }

      return DataTables::of($data->get())
        ->addColumn('client_name', function ($data) {
          $isExternal = $data->user->userInfo->type == 2;
          $authAccess = $isExternal ? 'External' : 'Internal';
          $userName = $data->user->name;

          $viewData = "<p>" . $userName . '<br/>' . $authAccess . "</p>";

          return $viewData;
        })
        ->addColumn('raw_status', function ($data) use ($isExternal) {
          $adminView = "";

          if ($data->status == "info") {
            $stat = !$isExternal ? "Info" : "Submitted";
            $adminView = "<span class='badge bg-secondary' style='width:150px'>$stat</span> <br/>";
          } else if ($data->status == "revision") {
            $adminView = "<span class='badge bg-danger' style='width:150px'>Revised</span> <br/>";
          } else if ($data->status == "nominated") {
            $adminView = "<span class='badge bg-warning' style='width:150px'>Nomination Accepted</span> <br/>";
          } else if ($data->status == "progress") {
            $adminView = "<span class='badge bg-primary' style='width:150px'>On Progress</span> <br/>";
          } else if ($data->status == "done") {
            $adminView = "<span class='badge bg-success' style='width:150px'>Done</span> <br/>";
          }

          return $adminView;
        })
        ->addColumn('action', function ($data) use ($isExternal) {
          $button = '';
          if(!$isExternal){
            if ($data->status == 'info') {
                $button .= "<div class='d-flex flex-row'><button class='input btn btn-default' id='" . $data->id . "' ><i class='ti ti-edit'></i></button>";
            } else {
                $button .= "<div class='d-flex flex-row'><button class='view btn btn-default' id='" . $data->id . "' ><i class='ti ti-eye'></i></button>";
            }
          }
          else {
            if ($data->status == 'info' || $data->status == 'nominated') {
                $button .= "<div class='d-flex flex-row'><button class='view btn btn-default' id='" . $data->id . "' ><i class='ti ti-eye'></i></button>";
            } else if ($data->status == 'revision') {
                $button .= "<div class='d-flex flex-row'><button class='revision btn btn-default' id='" . $data->id . "' ><i class='ti ti-edit'></i></button>";
            }
          }

          $button .= "<div class='btn-group'>
                              <button type='button' class='btn btn-default dropdown-toggle' data-bs-toggle='dropdown' aria-expanded='false'>
                                  <i class='ti ti-dots-vertical'></i>
                              </button>
                              <ul class='dropdown-menu dropdown-pgn'>
                                  <li>
                                      <a class='dropdown-item view' id='" . $data->id . "' >Lihat Detail</a>";
          if($data->status == 'info' || $data->status == 'revision'){
            $button   .=             "<a class='dropdown-item edit' id='" . $data->id . "' >Edit</a>";
            $button   .=             "<a class='dropdown-item delete' id='" . $data->id . "' >Hapus</a>";
          }else if($data->status == 'nominated' && !$isExternal){
            $button   .=             "<a class='dropdown-item edit' id='" . $data->id . "' >Edit</a>";
          }
          $button   .=               "<a class='dropdown-item download' id='" . $data->id . "' >Download</a>
                                  </li>
                              </ul>
                          </div>
                      </div>";
          return $button;
        })
        ->editColumn('tua_bbtud', function ($item) {
          return number_format($item->tua_bbtud, 2, ',', '.');
        })
        ->editColumn('pgn_bbtud', function ($item) {
          return number_format($item->pgn_bbtud, 2, ',', '.');
        })
        ->editColumn('total_bbtud', function ($item) {
          return number_format($item->total_bbtud, 2, ',', '.');
        })
        ->editColumn('confirmation_bbtud', function ($item) {
          return number_format($item->confirmation_bbtud, 2, ',', '.');
        })
        ->editColumn('tua_mmscfd', function ($item) {
          return number_format($item->tua_mmscfd, 2, ',', '.');
        })
        ->editColumn('pgn_mmscfd', function ($item) {
          return number_format($item->pgn_mmscfd, 2, ',', '.');
        })
        ->editColumn('total_mmscfd', function ($item) {
          return number_format($item->total_mmscfd, 2, ',', '.');
        })
        ->editColumn('availability_mmscfd', function ($item) {
          return number_format($item->availability_mmscfd, 2, ',', '.');
        })
        ->addColumn('effective_date', function ($item) {
          return $item->days[0]->operation_date;
        })
        ->rawColumns(['raw_status', 'client_name', 'action'])
        ->make(true);
    }

    return view('lng_nomination.index');
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    return view('lng_nomination.create');
  }

  public function createConfirmation($id)
  {
    $data['LNGNomination'] = LNGNomination::find($id);

    return view('lng_nomination.create-confirmation', $data);
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    $response = LNGNomination::StoreLNG($request->all(), $request->LNGNominationId);
    if ($response instanceof Exception) {
      return $response;
    }

    return redirect('/lng-nomination/create-confirmation/' . $response->id);
  }

  /**
   * Display the specified resource.
   */
  public function show($id)
  {
    $lngNomination = LNGNomination::with(['days.details', 'user'])->findOrFail($id);
    return view('lng_nomination.show', compact('lngNomination'));
  }

  public function confirmedGhv($id)
  {
    $lngNomination = LNGNomination::with(['days.details', 'user'])->findOrFail($id);
    return view('lng_nomination.confirmed-ghv', compact('lngNomination'));
  }

  public function input($id)
  {
    $lngNomination = LNGNomination::with(['days.details', 'user'])->findOrFail($id);
    return view('lng_nomination.input', compact('lngNomination'));
  }

  public function revision($id)
  {
    $lngNomination = LNGNomination::with(['days.details', 'user'])->findOrFail($id);
    return view('lng_nomination.revision', compact('lngNomination'));
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit($id)
  {
    $lngNomination = LNGNomination::with(['days.details', 'user'])->findOrFail($id);
    return view('lng_nomination.edit', compact('lngNomination'));
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, $id)
  {
    $response = LNGNomination::StoreLNG($request->all(), $id);
    if ($response instanceof Exception) {
      return $response;
    }

    $LNGNomination = $response;

    if ($request->isEditFlow == "true") {
      return view('lng_nomination.edit-confirmation', compact('LNGNomination'));
    } else if ($request->isRevisionFlow == "true") {
      return redirect('/lng-nomination')->with(['title' => "Anda berhasil", 'success' => "Nominasi Berhasil Diterima"]);
    }

    LNGNominationNominatedEvent::dispatch($LNGNomination);
    return redirect('/lng-nomination')->with(['title' => "Anda berhasil", 'success' => "Nominasi Berhasil Diterima"]);
  }

  /**
   * Update the specified resource in storage.
   */
  public function updateGhv(Request $request, $id)
  {
    $response = LNGNomination::StoreLNG($request->all(), $id);
    if ($response instanceof Exception) {
      return $response;
    }

    if ($request->isRevisionFlow == "true") {
      return redirect('/lng-nomination')->with(['title' => "Anda berhasil", 'success' => "Revisi Nominasi Berhasil Dikirimkan"]);
    } else {
      return redirect('/lng-nomination/confirmed-ghv/' . $response->id);
    }
  }

  public function updateConfirmation(Request $request, $id)
  {
    $lngNomination = LNGNomination::find($id);
    $lngNomination->is_confirmed = true;
    $lngNomination->save();

    if ($request->isEditFlow == "true") {
      if ($lngNomination->total_revision > 0) {
        LngNominationCreated::dispatch($lngNomination);
      }
      return redirect("/lng-nomination/" . $lngNomination->id)->with(['title' => "Anda berhasil", 'success' => "Nominasi LNG Berhasil Disimpan dan Dikirimkan"]);
    }

    LngNominationCreated::dispatch($lngNomination);
    return redirect('/lng-nomination')->with(['title' => "Anda berhasil", 'success' => "Nominasi LNG Berhasil Ditambahkan"]);
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy($id)
  {
    $LNGNomination = LNGNomination::findOrFail($id);
    $LNGNomination->delete();
    return response()->noContent();
  }

  /**
   * export the LNG Nomination Resource filtered by logged-in user
   */
  public function exportData()
  {  // comment this section for not using user
    $id = Auth::id();
    $user = Auth::user();
    $nominations = LNGNomination::query();

    if (Auth::user()->userInfo->type == 2) {
      $nominations = $nominations->where('company_id', Auth::user()->company->id)->get();
    } else {
      $nominations = $nominations->get();
    }
    LNGNominationReport::exportData($nominations);
  }

  /**
   * download selected LNG Nomination resource
   */
  public function download($id)
  {
    $user = Auth::user();
    // for testing
    // $group = "external";
    $group = $user->userInfo->type == 1 || $user->userInfo->type == 3 ? 'internal' : 'external';
    $nomination = LNGNomination::with(['days.details', 'user'])->findOrFail($id);
    // LNGNominationReport::downloadSelectedReport($nomination, $group);
    LNGNominationReport::downloadReport($nomination, $group);
  }
}
