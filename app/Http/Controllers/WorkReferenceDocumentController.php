<?php

namespace App\Http\Controllers;

use App\Enums\WorkReferenceDocumentType;
use App\Exports\ExportDAK;
use App\Models\Division;
use App\Models\User;
use App\Models\WorkReferenceDocument;
use App\Models\WorkReferenceDocumentRevision;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class WorkReferenceDocumentController extends Controller
{
  private string $activePage;

  public function __construct()
  {
    $this->activePage = 'workReference';
  }

  public function indexAjax()
  {
    $user = Auth::user();
    $user = User::find($user->id);
    $divisionId = $user->userInfo->division_id ?? 1;

    $data = ($user->userInfo->type == 1 && !$user->isDirekturUtama())
      ? WorkReferenceDocument::where('division_id', $divisionId)->get()
      : WorkReferenceDocument::withCount('revisions')->get();

    $viewData = DataTables::collection($data)->toJson();

    return $viewData;
  }

  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
    if ($request->ajax()) {
      return $this->indexAjax($request);
    }

    $data['activePage'] = $this->activePage;
    return view('work_reference.index', $data);
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    $user = Auth::user();
    $divisionId = $user->userInfo->division_id;

    $division = Division::where('id', $divisionId)->first();

    $options = WorkReferenceDocumentType::getOptions();

    $activePage = $this->activePage;
    return view('work_reference.create', compact('divisionId', 'division', 'options', 'activePage'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    try {
      DB::beginTransaction();

      $user = Auth::user();
      $userId = $user->id;

      $workReferenceDocument = new WorkReferenceDocument();
      $workReferenceDocument->wrd_name = $request->wrdName;
      $workReferenceDocument->document_number = $request->documentNumber;
      $workReferenceDocument->division_id = $request->divisionId;
      $workReferenceDocument->document_type = $request->documentType;
      $workReferenceDocument->description = $request->description;
      $workReferenceDocument->created_by = $userId;
      $workReferenceDocument->save();

      if ($request->hasFile('document')) {
        $workReferenceDocumentRevision = new WorkReferenceDocumentRevision();
        $workReferenceDocumentRevision->work_reference_document_id = $workReferenceDocument->id;
        $workReferenceDocumentRevision->revision_date = $request->startDate;
        $workReferenceDocumentRevision->end_date = $request->endDate;
        $workReferenceDocumentRevision->uploadFile($request->file('document'));
        $workReferenceDocumentRevision->save();
      }

      DB::commit();
      return redirect()->route('workReference.index')->with(['title' => 'Anda berhasil', 'success' => 'Dokumen Acuan Kerja Berhasil Ditambahkan']);
    } catch (\Throwable $th) {
      DB::rollback();
    }
  }

  public function edit($id)
  {
    $data['workReferenceDocument'] = WorkReferenceDocument::find($id);
    $user = Auth::user();

    $data['options'] = WorkReferenceDocumentType::getOptions();

    $data['divisionId'] = $user->userInfo->division_id;
    $data['division'] = Division::where('id', $data['divisionId'])->first();

    $data['activePage'] = $this->activePage;
    return view('work_reference.edit', $data);
  }

  public function update(Request $request, $id)
  {
    try {
      DB::beginTransaction();

      $workReferenceDocument = WorkReferenceDocument::find($id);

      $workReferenceDocument->wrd_name = $request->wrdName;
      $workReferenceDocument->document_number = $request->documentNumber;
      $workReferenceDocument->division_id = $request->divisionId;
      $workReferenceDocument->document_type = $request->documentType;
      $workReferenceDocument->description = $request->description;
      $workReferenceDocument->save();

      $latestDocument = $workReferenceDocument->getCurrentDocument();
      $latestDocument->revision_date = $request->startDate;
      $latestDocument->end_date = $request->endDate;
      $latestDocument->save();

      DB::commit();
      return redirect()->route('workReference.index')->with(['title' => 'Anda berhasil', 'success' => 'Dokumen Acuan Kerja Berhasil diperbaharui']);
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->route('workReference.index')->with(['title' => 'Anda gagal', 'error' => 'Gagal memperbaharui dokumen, error: ' . $th->getMessage()]);
    }
  }

  public function show($id)
  {
    $data['workReferenceDocument'] = WorkReferenceDocument::find($id);

    if ($data['workReferenceDocument'] === null) {
      return redirect()->route('workReference.index')->with(['title' => 'Anda gagal', 'error' => 'Dokumen Acuan Kerja tidak ditemukan']);
    }

    $data['latestDocument'] = WorkReferenceDocumentRevision::where('work_reference_document_id', $id)->latest()->first();

    $data['activePage'] = $this->activePage;
    return view('work_reference.show', $data);
  }

  public function delete($id)
  {
    DB::beginTransaction();
    try {
      $workReferenceDocument = WorkReferenceDocument::find($id);
      $workReferenceDocument->delete();
    } catch (\Throwable $th) {
      DB::rollback();
    } finally {
      DB::commit();
    }

    return redirect()->route('workReference.index')->with(['title' => 'Anda berhasil', 'success' => 'Dokumen Acuan Kerja Berhasil dihapus']);
  }

  public function revise($id)
  {
    $data['workReferenceDocument'] = WorkReferenceDocument::find($id);

    $data['activePage'] = $this->activePage;
    return view('work_reference.revise', $data);
  }

  public function reviseStore(Request $request)
  {
    DB::beginTransaction();
    try {
      $workReferenceDocument = WorkReferenceDocument::find($request->workReferenceDocumentId);

      $workReferenceDocumentRevision = new WorkReferenceDocumentRevision();
      $workReferenceDocumentRevision->work_reference_document_id = $workReferenceDocument->id;
      $workReferenceDocumentRevision->description = $request->description;
      $workReferenceDocumentRevision->revision_date = $request->revisionDate;
      $workReferenceDocumentRevision->end_date = $request->endDate;
      $workReferenceDocumentRevision->uploadFile($request->file('document'));
      $workReferenceDocumentRevision->save();
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => 'Anda gagal', 'error' => 'Gagal menambahkan revisi dokumen']);
    } finally {
      DB::commit();
    }

    return redirect()->route('workReference.index')->with(['title' => 'Anda berhasil', 'success' => 'Berhasil menambahkan revisi dokumen']);
  }

  public function reviseDelete(Request $request, $id)
  {
    DB::beginTransaction();
    try {
      $workReferenceDocumentRevision = WorkReferenceDocumentRevision::find($id);
      $workReferenceDocumentRevision->delete();
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->with(['title' => 'Anda gagal', 'error' => 'Gagal menambahkan revisi dokumen']);
    } finally {
      DB::commit();
    }

    return redirect()->back()->with(['title' => 'Anda berhasil', 'success' => 'Berhasil menghapus revisi']);
  }

  public function export()
  {
    $user = Auth::user();
    $user = User::find($user->id);
    $time = Carbon::now()->format('Y-m-d H:i:s');
    return Excel::download(new ExportDAK($user), 'Dokumen Acuan Kerja -  ' . $time . '.xlsx');
  }
}
