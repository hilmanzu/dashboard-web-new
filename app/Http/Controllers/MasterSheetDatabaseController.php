<?php

namespace App\Http\Controllers;

use DateTime;
use DateInterval;
use Carbon\Carbon;
use App\Models\MasterSheet;
use Illuminate\Http\Request;
use App\Models\LNGProperties;
use App\Exports\ExportAllSheet;
use App\Jobs\ImportMasterSheet;
use App\Http\Helper\OnedriveRest;
use App\Rules\IsValidExcelColumn;
use App\Exports\ExportMasterSheet;
use App\Imports\MasterSheetImport;
use App\Models\MasterSheetMapping;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Exports\ExportLNGProperties;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Support\Facades\Storage;
use Imtigger\LaravelJobStatus\JobStatus;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Foundation\Bus\DispatchesJobs;
use App\Enums\MasterSheetMapping as EnumMasterSheetMapping;

class MasterSheetDatabaseController extends Controller
{
  use DispatchesJobs;
  private string $activePage;

  public function __construct()
  {
    $this->activePage = 'databaseMasterSheet';
  }

  public function indexAjax(Request $request)
  {
    switch ($request->query('sheet')) {
      case EnumMasterSheetMapping::SHEET_MASTERSHEET:
        $data = MasterSheet::with('tankInventory', 'linepack', 'sendOut', 'bog', 'uag')->get();
        break;
      case EnumMasterSheetMapping::SHEET_LNG_PROPERTIES:
        $data = LNGProperties::all();
        break;
    }

    $viewData = DataTables::collection($data)->toJson();

    return $viewData;
  }

  public function index(Request $request)
  {
    if ($request->ajax()) {
      if (!$request->has('sheet'))
        return response()->json(['error' => 'Bad Request'], 400);
      return $this->indexAjax($request);
    }

    $codes = [
      'success' => [ImportMasterSheet::NOTHING, ImportMasterSheet::IMPORTED],
      'progress' => [ImportMasterSheet::STARTED],
      'error' => [ImportMasterSheet::BAD_REQUEST],
      'outdate' => [ImportMasterSheet::OUTDATED]
    ];

    return view('database_master_sheet.index', [
      'activePage' => $this->activePage,
      'enums' => new EnumMasterSheetMapping(0),
      'codes' => $codes,
    ]);
  }

  public function import()
  {
    return view('database_master_sheet.import', [
      'activePage' => $this->activePage,
    ]);
  }
  public function export()
  {
    $user = Auth::user();
    $isExternal = $user->userInfo->type == 2;
    $userId = $user->id;


    // return Excel::download(new ExportLNGProperties($isExternal, $userId,), 'LNGProperties' . date('dMY') . '.xlsx');
    return Excel::download(new ExportAllSheet($isExternal, $userId), 'Mastersheet & LNGProperties_' . date('dMY') . '.xlsx');
  }

  public function performImport(Request $request)
  {
    $validator = Validator::make(
      [
        'file'      => $request->file,
        'extension' => strtolower($request->file->getClientOriginalExtension()),
        'mime'     => strtolower($request->file->getClientMimeType()),
      ],
      [
        'file'          => 'required',
        'extension'      => 'required|in:xlsx,xls',
        'mime'          => 'required|in:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel',
      ]
    );

    // if ($validator->fails()) {
    //   return response()->json(['status' => 'error', 'error' => $validator->errors()->first()], ImportMasterSheet::BAD_REQUEST);
    // }
    if ($validator->fails()) {
      Log::info('Validator gagal dijalankan.', [
        'errors' => $validator->errors()->all(),
        'file' => $request->file ? $request->file->getClientOriginalName() : null,
        'extension' => $request->file ? strtolower($request->file->getClientOriginalExtension()) : null,
        'mime' => $request->file ? strtolower($request->file->getClientMimeType()) : null
      ]);

      return response()->json([
        'status' => 'error',
        'error'  => $validator->errors()->first()
      ], ImportMasterSheet::BAD_REQUEST);
    }

    $validValues = EnumMasterSheetMapping::getValidValues();

    foreach ($validValues as $value) {
      if (MasterSheetMapping::where('id', $value)->count() == 0) {
        return response()->json(['status' => 'error', 'error' => 'Kolom ' . EnumMasterSheetMapping::getColumnLabel($value) . ' belum di mapping'], ImportMasterSheet::BAD_REQUEST);
      }
    }

    $filePath = $request->file('file')->store('temp');

    $job = new ImportMasterSheet($filePath);
    $this->dispatch($job);

    $jobStatusId = $job->getJobStatusId();
    session()->put('MasterSheetImportJobId', $jobStatusId);
    session()->save();

    return response()->json(['status' => 'success'], ImportMasterSheet::STARTED);
  }

  public function importStatus()
  {
    $date = MasterSheet::orderBy('date', 'desc')->value('date');
    $yesterday = Carbon::today()->subDay();

    if (!session()->has('MasterSheetImportJobId') && Carbon::parse($date)->ne($yesterday)) {
      return response()->json(['code' => ImportMasterSheet::OUTDATED, 'status' => 'outdate', 'message' => 'Segera Import Ulang!']);
    }

    if (!session()->has('MasterSheetImportJobId')) {
      return response()->json(['code' => ImportMasterSheet::NOTHING]);
    }

    $jobStatusId = session()->get('MasterSheetImportJobId');
    $importStatus = JobStatus::find($jobStatusId);

    return response()->json($importStatus->output);
  }

  public function mapping()
  {
    return view('database_master_sheet.mapping', [
      'activePage' => $this->activePage,
      'forms' => EnumMasterSheetMapping::getMappingFields(),
      'values' => MasterSheetMapping::all()->pluck('excel_column', 'id')->toArray(),
    ]);
  }


  public function mappingPerform(Request $request)
  {
    // validate all request to be valid Excel Column Value
    $validator = Validator::make($request->except('_token'), [
      '*' => ['required', new IsValidExcelColumn],
    ], [
      'required' => 'The :attribute field is required.',
    ]);

    if ($validator->fails()) {
      return redirect()->back()->with(['title' => "Gagal", 'error' => $validator->errors()->first()]);
    }

    $settings = $request->except('_token');

    $setting_trimmed = [];

    foreach ($settings as $key => $value) {
      $to_be_removed = "setting-";
      $setting_trimmed[substr($key, strlen($to_be_removed))] = $value;
    }

    $settings = $setting_trimmed;

    foreach ($settings as $key => $value) {
      if (EnumMasterSheetMapping::isValidColumn($key) === false) {
        return redirect()->back()->with(['title' => "Gagal", 'error' => "Field tidak valid"]);
      }
    }

    MasterSheetMapping::updateSetting($settings);

    return redirect()->route('databaseMasterSheet.index')->with(['title' => "Berhasil", 'success' => "Setting berhasil disimpan"]);
  }

  public function getDrives()
  {
    $drives = OnedriveRest::getDriveFromSite(env('MASTERSHEET_SITE_ID'));

    $response = [
      "drives" => [],
    ];

    foreach ($drives["value"] as $drive) {
      $response["drives"][$drive['id']] = $drive['name'];
    }

    return $response;
  }

  public function getItems($driveId = null, $path = null)
  {
    $items = OnedriveRest::getItemsFromDriveByPath($driveId, $path);

    if ($items["value"] == null)
      throw new \Exception("Drive not found");

    $response = [
      "folders" => [],
      "files" => [],
    ];

    foreach ($items["value"] as $item) {
      if (($item['folder'] ?? null) != null) {
        $response["folders"][$item['id']] = $item['name'];
      }

      if (($item['file'] ?? null) != null && $item['file']['mimeType'] == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet") {
        $response["files"][$item['id']] = $item['name'];
      }
    }

    return $response;
  }

  public function choose(Request $request)
  {
    try {
      if ($request->query->has('driveId') && $request->query->has('fileId')) {
        if ($request->query->has('import') && $request->query->get('import') == 'true') {

          $filePath = OnedriveRest::downloadFileFromDriveToTemp($request->query->get('driveId'), $request->query->get('fileId'));

          $job = new ImportMasterSheet($filePath);
          $this->dispatch($job);

          $jobStatusId = $job->getJobStatusId();
          session()->put('MasterSheetImportJobId', $jobStatusId);
          session()->save();

          return redirect()->route('databaseMasterSheet.import')->with(['onedrive' => true]);
        }

        $oneDriveSetting = MasterSheetMapping::find(EnumMasterSheetMapping::ONEDRIVE);

        if ($oneDriveSetting == null) {
          $oneDriveSetting = new MasterSheetMapping();
          $oneDriveSetting->id = EnumMasterSheetMapping::ONEDRIVE;
        }

        $oneDriveSetting->excel_column = $request->driveId;
        $oneDriveSetting->database_table = $request->fileId;
        $oneDriveSetting->database_column = '';

        $oneDriveSetting->save();

        return redirect()->route('databaseMasterSheet.index')->with(['title' => "Berhasil", 'success' => "Setting berhasil disimpan"]);
      }

      $data = null;

      $breadcrumbs = [];

      $usePath = $request->usePath ?? '';
      $fullPath = $request->fullPath ?? '';

      if ($request->query->has('fullPath'))
        $request->query->set('fullPath', $fullPath . (($usePath != '') ? '/' . $usePath : ''));
      else
        if ($usePath != '')
        $request->query->add(['fullPath' => $usePath]);

      $data = (!$request->query->has('driveId')) ? $this->getDrives() : $this->getItems($request->driveId, $request->fullPath ?? null);

      if ($usePath != '')
        return redirect()->to($request->fullUrlWithoutQuery('usePath'));

      $pathBefore = route('databaseMasterSheet.choose', ($request->query->has('import') && $request->query->get('import') == 'true') ? ['import' => 'true'] : []);

      if ($request->query->has('driveId') && $request->query->has('fullPath') && $request->query->get('fullPath') != '')
        $pathBefore = route('databaseMasterSheet.choose', array_merge(['driveId' => $request->driveId, 'fullPath' => implode('/', array_slice(explode('/', $request->fullPath), 0, -1))], ($request->query->has('import') && $request->query->get('import') == 'true') ? ['import' => 'true'] : []));

      $breadcrumbs = explode('/', $request->query->get('fullPath'));

      $breadcrumbs = array_filter($breadcrumbs, function ($value) {
        return $value !== '';
      });

      return view('database_master_sheet.choose', [
        'activePage' => $this->activePage,
        'data' => $data,
        'breadcrumbs' => $breadcrumbs,
        'query' => http_build_query($request->query()),
        'driveId' => $request->query->get('driveId'),
        'pathBefore' => $pathBefore,
      ]);
    } catch (\Exception $e) {
      return redirect()->route('databaseMasterSheet.choose')->with(['title' => "Gagal", 'error' => $e->getMessage()]);
    }
  }
}
