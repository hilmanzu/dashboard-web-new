<?php

namespace App\Http\Controllers;

use App\Http\Helper\OnedriveRest;
use App\Models\Simulation;
use App\Models\UserMicrosoftOAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\SimulasiInventoryNotifications;
use Illuminate\Support\Facades\Notification;
use App\Models\User;
use Illuminate\Support\Facades\File;


class SimulationController extends Controller
{
  public function index(Request $request)
  {
    $model = Simulation::whereRaw('1 = 1');

    if ($request->has('searchInput')) {
      $model->where('purpose', 'like', '%' . $request->searchInput . '%');
      $model->orWhere('pic', 'like', '%' . $request->searchInput . '%');
    }

    $model->get();

    if ($request->ajax()) {
      return DataTables()
        ::of($model)
        ->editColumn('created_at', function ($data) {
          return date_format($data->created_at, "d M Y");
        })
        ->editColumn('excel_url', function ($data) {
          $url = "<a target='_blank' href='/simulation/lookup-excel/" . $data->id . "' > Lihat Excel </a>";
          return $url;
        })
        ->editColumn('action', function ($data) {
          $button = "<div class='d-flex flex-row'>
                    <button class='view btn btn-default' id='" . $data->id . "' ><i class='ti ti-eye'></i></button>
                    <button type='button' class='btn btn-default' data-bs-toggle='dropdown' aria-expanded='false'>
                        <i class='ti ti-dots-vertical'></i>
                    </button>
                    <ul class='dropdown-menu'>
                        <li><a class='dropdown-item edit' id='" .
            $data->id .
            "' >Edit</a></li>
                        <li><a class='dropdown-item delete' id='" .
            $data->id .
            "' >Hapus</a></li>
                    </ul>
                </div>";
          return $button;
        })
        ->rawColumns(['excel_url', 'action'])
        ->make(true);
    }

    $viewData['data'] = $model;
    return view('simulation.index', $viewData);
  }

  public function create(Request $request)
  {
    $directory = './template/available_template';
    $files = File::files($directory);

    $templateFiles = [];
    foreach ($files as $file) {
        $fileName = $file->getFilename();
        $fileCreatedTime = date("Y-m-d", $file->getMTime());
        $templateFiles[] = [
            'name' => $fileName,
            'display' => $fileName . ' - ' . $fileCreatedTime,
        ];
    }

    $data['templateFiles'] = $templateFiles;

    return view('simulation.create', $data);
  }

  public function performCreate(Request $request)
  {
    $model = new Simulation();
    $model->fill($request->all());

    if ($model->save()) {
      $users = User::role('internal')->permission('simulation.index')->get();
      Notification::send($users, new SimulasiInventoryNotifications($model));


      session()->flash('successCreateSimulation', route('simulation.lookupExcel', [
        'simulationId' => $model->id,
        'templateName' => $model->template_name,
      ]));
      return redirect()->route('simulation.index')->withSuccess(__('Created simulation successfully.'));
    }

    return redirect()->back()->with(['title' => "Failed", 'error' => "Create simulation failed."]);
  }

  public function show(Request $request, $simulationId)
  {
    $data = Simulation::findOrFail($simulationId);
    $viewData['data'] = $data;
    return view('simulation.show', $viewData);
  }

  public function edit(Request $request, $simulationId)
  {
    $data = Simulation::findOrFail($simulationId);
    $viewData['data'] = $data;
    return view('simulation.edit', $viewData);
  }

  public function performEdit(Request $request, $simulationId)
  {
    $model = Simulation::findOrFail($simulationId);
    $model->fill($request->all());

    if ($model->save()) {
      return redirect()->route('simulation.index')->withSuccess(__('Update simulation successful.'));
    }

    return redirect()->back()->with(['title' => "Failed", 'error' => "Update simulation failed."]);
  }

  public function delete(Request $request, $simulationId)
  {
    $model = Simulation::findOrFail($simulationId);
    if ($model->delete()) {
      return redirect()->route('simulation.index')->withSuccess(__('Delete simulation successful.'));
    }

    return redirect()->back()->with(['title' => "Failed", 'error' => "Delete simulation failed."]);
  }

  public function lookupExcel(Request $request, $simulationId, $templatePath = null)
  {
    $simulation = Simulation::findOrFail($simulationId);
    $templatePath = $templatePath ?? $simulation->template_name ?? 'inventory-simulation.xlsx';
    $onedriveClient = new OnedriveRest();

    if ($simulation->excel_url == null) {
      $microsoftOauth = UserMicrosoftOAuth::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->first();

      if ($microsoftOauth != null) {
        try
        {
          $tokenInfo = $onedriveClient->getTokensByRefreshToken($microsoftOauth['refresh_token']);
        } catch (\Exception $ex) {
            if($ex->getMessage() == "relogin")
              return redirect($onedriveClient->getLoginUrl());
            return redirect()->route('simulation.index')->with('error', $ex->getMessage() ?? "Something went wrong.");
        }

        UserMicrosoftOAuth::saveTokenInfo($tokenInfo);

        $fileUploadedInfo = $onedriveClient->uploadSimulationTemplate($tokenInfo['access_token'], $templatePath);
        $fileSharedLinkInfo = $onedriveClient->getShareLink($tokenInfo['access_token'], $fileUploadedInfo['id']);

        $simulation->excel_url = $fileSharedLinkInfo['link']['webUrl'];
        $simulation->save();

        return redirect($simulation->excel_url);
      } else {
        session(['simulationId' => $simulationId]);
        return redirect($onedriveClient->getLoginUrl());
      }
    } else {
      return redirect($simulation->excel_url);
    }
  }

  public function getAzureAuthCode(Request $request)
  {
    $simulationId = session('simulationId');
    $authCode = $request->code;
    $onedriveClient = new OnedriveRest();
    $tokenInfo = $onedriveClient->getTokensByAuthCode($authCode);
    UserMicrosoftOAuth::saveTokenInfo($tokenInfo);
    return redirect()->route('simulation.lookupExcel', ['simulationId' => $simulationId]);
  }
}
