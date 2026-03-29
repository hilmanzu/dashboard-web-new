<?php

namespace App\Http\Controllers;

use App\Exports\ExportAdministration;
use App\Models\Addendum;
use App\Models\AddendumDocument;
use App\Models\Administration;
use App\Models\AdministrationDocument;
use App\Models\Division;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AdministrationContractController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
    $user = Auth::user();
    $divisionId = $user->userInfo->division_id ?? 1;

    if ($request->ajax()) {
      if ($user->userInfo->type == 1 && !Auth::user()->isDirekturUtama()) {
        $data = Administration::where('division_id', $divisionId)->withCount('addendums')->get();
      } else {
        $data = Administration::withCount('addendums')->get();
      }

      // if ($request->has('administrationStatus')) {
      //   $data->where('status', $request->administrationStatus);
      // }

      $viewData = datatables()->of($data)
        ->addColumn('aksi', function ($data) {
          $button = "<button class='view btn btn-default' id='" . $data->id . "' ><i class='ti ti-eye'></i></button>";
          $button .= "<div class='btn-group'>
                  <button type='button' class='btn btn-default dropdown-toggle' data-bs-toggle='dropdown' aria-expanded='false'>
                    <i class='ti ti-dots-vertical'></i>
                  </button>
                  <ul class='dropdown-menu dropdown-pgn'>
                  <li><a class='dropdown-item edit' id='" . $data->id . "' >Edit</a></li>
                  <li><a href='/administration/addendum-create/" . $data->id . "' class='dropdown-item changeAdministrationStatus' id='" . $data->id . "' >Adendum</a></li>
                  <li><a class='dropdown-item delete' id='" .
            $data->id .
            "' >Hapus</a></li>
                  </ul>
              </div>";
          return $button;
        })
        ->editColumn('status', function ($data) {
          $endDate = date_create($data->end_date);
          $now = date_create(date('Y-m-d'));

          $diff = date_diff($now, $endDate);
          $duration = '';

          // Format urutan waktu menggunakan objek DateTime dan fungsi date_diff
          if ($diff->format('%R') == "-") {
            return "<span class=\"badge bg-label-danger\">Expired</span>";
          }

          // Menghitung durasi kontrak
          if ($diff->format('%y') > 0) {
            $duration .= $diff->format('%y Tahun ');
          }

          if ($diff->format('%m') > 0) {
            $duration .= $diff->format('%m Bulan ');
          }

          if (($diff->format('%a') > 0 && $diff->format('%y') == 0) || ($diff->format('%a') > 0 && $diff->format('%y') > 0 && $diff->format('%m') == 0)) {
            $duration .= $diff->format('%d Hari ');
          }

          $weeks = '';

          $sortableDuration = sprintf(
            '%04d-%02d-%02d',
            $diff->format('%y'),
            $diff->format('%m'),
            $diff->format('%d')
          );

          if ($diff->format('%a') > 30) {
            return "<span class=\"badge bg-label-success\" data-sortable-duration=\"$sortableDuration\">" . $duration . $weeks . "</span>";
          } else {
            return "<span class=\"badge bg-label-warning\" data-sortable-duration=\"$sortableDuration\">" . $duration . $weeks . "</span>";
          }
        })


        ->rawColumns(['aksi', 'status'])
        ->make(true);

      return $viewData;
    }

    return view('administration.index');
  }

  public function show($id)
  {
    $data['administration'] = Administration::with(['addendums', 'documents'])->find($id);
    $startDate = $data['administration']->start_date;
    $endDate = $data['administration']->end_date;

    $newDate = Carbon::createFromFormat('Y-m-d', $startDate);
    $result = Carbon::createFromFormat('Y-m-d', $endDate)->diffForHumans($newDate);
    $data['status'] = $result;

    $now = date_create(date('Y-m-d'));

    $date = '';
    $weeks = '';
    $badge = '';
    $diff = date_diff($now, date_create($endDate));
    if ($diff->format('%R') == "-") {
      $badge .= "<span class=\"badge bg-label-danger\">Expired</span>";
    } else {
      if ($diff->format('%y') > 0) {
        $date .= "%y Tahun ";
      }

      if ($diff->format('%m') > 0) {
        $date .= "%m Bulan ";
      }

      if (($diff->format('%a') > 0 && $diff->format('%y') == 0) || ($diff->format('%a') > 0 && $diff->format('%y') > 0 && $diff->format('%m') == 0)) {
        $totalHari = $diff->format('%a');
        if ($totalHari >= 7 && $totalHari <= 30 && $totalHari % 7 == 0) {
          $weeks .= $totalHari / 7 . ' Minggu';
        } else {
          $date .= "%d Hari ";
        }
      }

      if ($diff->format('%a') > 30) {
        $badge .= "<span class=\"badge bg-label-success\">" . $diff->format($date) . $weeks . "</span>";
      } else {
        $badge .= "<span class=\"badge bg-label-warning\">" . $diff->format($date) . $weeks . "</span>";
      }
    }


    $data['badge'] = $badge;

    return view('administration.show', $data);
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

    return view('administration.create', compact('divisionId', 'division'));
  }

  public function edit($id)
  {
    $data['administration'] = Administration::with(['documents'])->find($id);
    $user = Auth::user();
    $startDate = $data['administration']->start_date;
    $endDate = $data['administration']->end_date;

    $newDate = Carbon::createFromFormat('Y-m-d', $startDate);
    $result = Carbon::createFromFormat('Y-m-d', $endDate)->diffForHumans($newDate);

    $data['divisionId'] = $user->userInfo->division_id;
    $data['division'] = Division::where('id', $data['divisionId'])->first();

    return view('administration.edit', $data);
  }

  public function delete($id)
  {
    $administration = Administration::with(['documents'])->findOrFail($id);

    foreach ($administration->documents as $document) {
      $admDoc = AdministrationDocument::where('administration_id', $document->administration_id)->get();

      foreach ($admDoc as $datum) {
        AdministrationDocument::findOrFail($datum->id)->delete();
        Storage::disk('public')->delete($datum->url);
      }

      $addendums = Addendum::where('administration_id', $document->administration_id)->get();

      foreach ($addendums as $addendum) {
        $this->deleteAddendumHelper($addendum->id);
      }
    }

    $administration->delete();

    return redirect()->route('administration.index');
  }

  public function export()
  {
    $user = Auth::user();
    $isExternal = $user->userInfo->type == 2;
    $divisionId = $user->userInfo->division_id ?? 1;
    $time = date('Y-m-d H:i:s');
    return Excel::download(new ExportAdministration($isExternal, $divisionId), 'administrationContract ' . $time . '.xlsx');
  }

  public function createAddendum($id)
  {
    $data['administration'] = Administration::with(['addendums', 'documents'])->find($id);

    return view('administration.create-addendum', $data);
  }

  public function editAddendum($id)
  {
    $data['addendum'] = Addendum::with(['documents'])->find($id);

    return view('administration.edit-addendum', $data);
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

      $administration = new Administration();
      $administration->contract_name = $request->contractName;
      $administration->division_id = $request->divisionId;
      $administration->mitra_name = $request->mitraName;
      $administration->category_name = $request->categoryName;
      $administration->description = $request->description;
      $administration->start_date = $request->startDate;
      $administration->end_date = $request->endDate;
      $administration->created_by = $userId;
      $administration->save();

      if ($request->hasFile('document')) {
        foreach ($request->file('document') as $value) {
          $file = $value;
          $filename = $file->getClientOriginalName();
          $time = date('Y-m-d H:i:s');
          $file->storeAs('public/contract/' . 'administration', $time . $filename);
          $imagePath = str_replace('"', '', 'contract/administration' . '/' . $time . $file->getClientOriginalName());

          $administrationUpload = new AdministrationDocument();
          $administrationUpload->administration_id = $administration->id;
          $administrationUpload->url = $imagePath;
          $administrationUpload->save();
        }
      }

      DB::commit();
      return redirect('/administration')->with(['title' => 'Anda berhasil', 'success' => 'Administrasi Kontrak Berhasil Ditambahkan']);
    } catch (\Throwable $th) {
      DB::rollback();
    }
  }

  public function update(Request $request, $id)
  {
    try {
      DB::beginTransaction();

      $administration = Administration::with(['documents'])->find($id);
      $administration->contract_name = $request->contractName;
      //     $administration->division_id = $request->divisionId;
      $administration->mitra_name = $request->mitraName;
      $administration->category_name = $request->categoryName;
      $administration->description = $request->description;
      $administration->start_date = $request->startDate;
      $administration->end_date = $request->endDate;

      foreach ($administration->documents as $document) {
        $admDoc = AdministrationDocument::where('administration_id', $document->administration_id)
          ->get();
        foreach ($admDoc as $datum) {
          AdministrationDocument::findOrFail($datum->id)->delete();
        }
      }

      foreach (json_decode(($request->oldDocs)) as $oldDoc) {
        $administrationUpload = new AdministrationDocument();

        $administrationUpload->administration_id = $administration->id;
        $administrationUpload->url = $oldDoc->url;
        $administrationUpload->save();
      }

      if ($request->hasFile('document')) {
        foreach ($request->file('document') as $value) {
          $file = $value;
          $filename = $file->getClientOriginalName();
          $time = date('Y-m-d H:i:s');
          $file->storeAs('public/contract/' . 'administration', $time . $filename);
          $imagePath = str_replace('"', '', 'contract/administration' . '/' . $time . $file->getClientOriginalName());

          $administrationUpload = new AdministrationDocument();
          $administrationUpload->administration_id = $administration->id;
          $administrationUpload->url = $imagePath;
          $administrationUpload->save();
        }
      }

      $administration->save();

      DB::commit();
      return redirect('/administration/' . $id)->with(['title' => 'Anda berhasil', 'success' => 'Administrasi Kontrak Berhasil diperbaharui']);
    } catch (\Throwable $th) {
      DB::rollback();
    }
  }

  public function storeAddendum(Request $request)
  {
    try {
      DB::beginTransaction();

      $addendum = new Addendum();
      $addendum->administration_id = $request->administrationId;
      $addendum->addendum_date = $request->addendumDate;
      $addendum->description = $request->descriptionAddendum;
      $addendum->save();

      if ($request->hasFile('document')) {
        foreach ($request->file('document') as $value) {
          $file = $value;
          $filename = $file->getClientOriginalName();
          $time = date('Y-m-d H:i:s');
          $file->storeAs('public/contract/' . 'administration', $time . $filename);
          $imagePath = str_replace('"', '', 'contract/administration' . '/' . $time . $file->getClientOriginalName());

          $addendumUpload = new AddendumDocument();
          $addendumUpload->addendum_id = $addendum->id;
          $addendumUpload->url = $imagePath;
          $addendumUpload->save();
        }
      }

      DB::commit();
      return redirect('/administration')->with(['title' => 'Anda berhasil', 'success' => 'Administrasi Kontrak Berhasil Ditambahkan']);
    } catch (\Throwable $th) {
      DB::rollback();
    }
  }

  public function updateAddendum(Request $request, $id)
  {
    try {
      DB::beginTransaction();

      $addendum = Addendum::with(['documents'])->findOrFail($id);
      $addendum->administration_id = $request->administrationId;
      $addendum->addendum_date = $request->addendumDate;
      $addendum->description = $request->descriptionAddendum;

      foreach ($addendum->documents as $document) {
        AddendumDocument::findOrFail($document->id)->delete();
      }

      foreach (json_decode(($request->oldDocs)) as $oldDoc) {
        //error_log('olddoc' . $oldDoc);
        $aaddendumUpload = new AddendumDocument();
        $aaddendumUpload->addendum_id = $addendum->id;
        $aaddendumUpload->url = $oldDoc->url;
        $aaddendumUpload->save();
      }

      if ($request->hasFile('document')) {
        foreach ($request->file('document') as $value) {
          $file = $value;
          $filename = $file->getClientOriginalName();
          $time = date('Y-m-d H:i:s');
          $file->storeAs('public/contract/' . 'administration', $time . $filename);
          $imagePath = str_replace('"', '', 'contract/administration' . '/' . $time . $file->getClientOriginalName());

          $addendumUpload = new AddendumDocument();
          $addendumUpload->addendum_id = $addendum->id;
          $addendumUpload->url = $imagePath;
          $addendumUpload->save();
        }
      }

      $addendum->save();

      DB::commit();
      return redirect('/administration')->with(['title' => 'Anda berhasil', 'success' => 'Addendum Administrasi Kontrak Berhasil Diperbaharui']);
    } catch (\Throwable $th) {
      dd($th);
      DB::rollback();
    }
  }

  public function deleteAddendumHelper($id)
  {
    $addendum = Addendum::with(['documents'])->findOrFail($id);
    foreach ($addendum->documents as $document) {
      $addendumDoc = AddendumDocument::where('addendum_id', $document->addendum_id)->get();
      foreach ($addendumDoc as $datum) {
        AddendumDocument::findOrFail($datum->id)->delete();
        Storage::disk('public')->delete($datum->url);
      }
    }
    $addendum->delete();
  }

  public function deleteAddendum($id)
  {
    $this->deleteAddendumHelper($id);
    return redirect('/administration')->with(['title' => 'Anda berhasil', 'success' => 'Addendum Administrasi Kontrak Berhasil Diperbaharui']);
  }
}
