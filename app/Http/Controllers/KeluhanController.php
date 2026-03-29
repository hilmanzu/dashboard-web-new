<?php

namespace App\Http\Controllers;

use App\Mail\KeluhanAccepted;
use App\Mail\KeluhanFixed;
use App\Mail\KeluhanSubmited;
use Illuminate\Http\Request;
use App\Models\Keluhan;
use App\Models\KeluhanQuestion;
use App\Models\KeluhanUpload;
use App\Models\Division;
use App\Models\User;

use App\Notifications\KeluhanPelangganSubmitNotification;
use App\Notifications\KeluhanPelangganProcessNotification;
use App\Notifications\KeluhanPelangganResolvedNotification;
use App\Notifications\KeluhanPelangganCompletedNotification;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;



class KeluhanController extends Controller
{
  private $komersial_divisi_id = '4';
  private $komersial_dept_id = '4';
  private $kepala_divisi_id = '4';

  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
    if ($request->ajax()) {
      if (Auth::user()->userInfo->type == 1 && Auth::user()->userInfo->division_id != $this->komersial_divisi_id && !Auth::user()->isDirekturUtama()) { //internal
        $query = Keluhan::with('penanggung_jawab', 'divisi_terkait')->where('divisi_terkait_id', Auth::user()->userInfo->division_id);
      } else if (Auth::user()->userInfo->type == 2) {  //eksternal
        $query = Keluhan::with('penanggung_jawab', 'divisi_terkait')->where('company_id', Auth::user()->company_id);
      } else {
        $query = Keluhan::with('penanggung_jawab', 'divisi_terkait');
      }

      if ($request->input('divisi')) {
        $query = $query->where('divisi_terkait_id', $request->input('divisi'));
      }

      if ($request->input('status')) {
        switch ($request->input('status')) {
          case 'info':
            $query = $query->where('status', 0);
            break;
          case 'closed';
            $query = $query->where('status', 3);
            break;
          default:
            $query = $query->orwhere('status', 1)->orwhere('status', 2);
            break;
        }
      }

      return datatables()->of($query)
        ->addColumn('action', function ($item) {
          return "
                                  <div class='flex'>
                                      <a href=\"" . route('keluhan.detail', ['id' => $item->id]) . "\">
                                          <i class='ti ti-eye'></i>
                                      </a>
                                      <div class='btn-group'>
                                          <button type='button' class='btn btn-default' data-bs-toggle='dropdown' aria-expanded='false'>
                                              <i class='ti ti-dots-vertical'></i>
                                          </button>
                                          <ul class='dropdown-menu dropdown-pgn dropdown-pgn'>
                                              <li>
                                                  <a href=\"" . route('keluhan.download', ['id' => $item->id]) . "\" class='dropdown-item'>Download</a>
                                              </li>
                                              <li><a class='dropdown-item delete' id='" . $item->id . "' >Hapus</a></li>
                                          </ul>
                                      </div>
                                  </div>
                              ";
        })

        // ->addColumn('action', function($item){
        //   return "
        //     <a href=\"".route('keluhan.detail', ['id' => $item->id])."\" class=\"mx-2\">
        //       <i class=\"ti ti-eye\"></i>
        //     </a>
        //     <a href=\"".route('keluhan.download', ['id' => $item->id])."\" class=\"mx-2\">
        //       <i class=\"ti ti-download\"></i>
        //     </a>
        //   ";
        // })
        ->editColumn('status', function ($item) {
          if ($item->status == 0) {
            $text = Auth::user()->userInfo->type == 2 ? "Submitted" : "Info";
            return "<span class=\"badge bg-label-secondary\">" . $text . "</span>";
          } else if ($item->status == 1) {
            $penyelesaian = date_create($item->penyelesaian);
            $now = date_create(date('Y-m-d'));
            $diff = date_diff($now, $penyelesaian);

            return "<span class=\"badge bg-label-primary\">Proses (" . $diff->format("%d") . " hari lagi)</span>";
          } else if ($item->status == 2) {
            $penyelesaian = date_create($item->penyelesaian);
            $now = date_create(date('Y-m-d'));
            $diff = date_diff($now, $penyelesaian);

            if (Auth::user()->userInfo->type == 2) {
              return "<span class=\"badge bg-label-primary\">Proses (" . $diff->format("%d") . " hari lagi)</span>";
            } else {
              if ($item->is_revised == 0) {
                return "<span class=\"badge bg-label-primary\">Validasi (" . $diff->format("%d") . " hari lagi)</span>";
              } else {
                return "<span class=\"badge bg-label-danger\">Revisi (" . $diff->format("%d") . " hari lagi)</span>";
              }
            }
          } else {
            return "<span class=\"badge bg-label-success\">Selesai</span>";
          }
        })
        ->rawColumns(['action', 'status'])
        ->make(true);
    }

    $divisi = Division::get();
    return view('keluhan.index', ['divisi' => $divisi]);
  }

  function detail($id)
  {
    $divisi = User::whereHas('userInfo', function ($q) {
      $q->where('type', 1);
    })->get();
    $keluhan = Keluhan::with('penanggung_jawab', 'divisi_terkait', 'uploads_external')->findOrFail($id);
    $keluhan_question = KeluhanQuestion::where('position', 'internal')->get();

    if ((Auth::user()->userInfo->type == 1 || Auth::user()->userInfo->type == 3) && $keluhan->status == 1) {
      return view('keluhan.tangani_keluhan', ['keluhan' => $keluhan, 'question' => $keluhan_question]);
    }
    if ((Auth::user()->userInfo->type == 1 || Auth::user()->userInfo->type == 3) && $keluhan->status == 2 && $keluhan->is_revised == 1) {
      return view('keluhan.revisi_keluhan', ['keluhan' => $keluhan, 'question' => $keluhan_question]);
    }
    return view('keluhan.detail', ['keluhan' => $keluhan, 'divisi' => $divisi]);
  }

  function edit_form(Request $request, $type)
  {
    if ($request->ajax() && $request->isMethod('post')) {
      $request->validate([
        "question.*" => "required",
        "input_type.*" => "required|in:1,2,3|integer"
      ]);

      $questions = $request->input('question');
      $input_type = $request->input('input_type');

      DB::beginTransaction();

      try {
        KeluhanQuestion::where('position', $type)->delete();

        for ($i = 0; $i < count($questions); $i++) {
          if (isset($questions[$i]) && isset($input_type[$i])) {
            $question = new KeluhanQuestion();
            $question->question = $questions[$i];
            $question->type = $input_type[$i];
            $question->field_order = $i + 1;
            $question->position = $type == 'internal' ? 'internal' : 'external';
            $question->save();
          }
        }

        DB::commit();
        return response()->json("ok");
      } catch (\Throwable $th) {
        abort(500, $th->getMessage());
        DB::rollback();
      }
    }


    $keluhan = $type == 'internal' ? KeluhanQuestion::where('position', 'internal')->get() : KeluhanQuestion::where('position', 'external')->get();
    return view('keluhan.edit-form', ['keluhan' => $keluhan]);
  }

  function create()
  {
    $keluhan = KeluhanQuestion::where('position', 'external')->get();
    return view('keluhan.create', ['keluhan' => $keluhan]);
  }

  function store(Request $request)
  {
    $request->validate([
      "identitas_pelapor" => "required",
      "additional.*" => "required",
      "rincian_keluhan" => "required",
      "dokumen_terkait.all" => "nullable|file|mimetypes:image/png,image/jpeg,application/pdf"
    ]);

    DB::beginTransaction();
    try {
      $additional = json_encode($request->additional);

      $penanggung_jawab = User::whereHas('userInfo', function ($q) {
        $q->where('division_id', $this->komersial_divisi_id)->where('duty_id', $this->kepala_divisi_id);
      })->first();


      $keluhan = new Keluhan();
      $keluhan->pelapor_id = Auth::user()->id;
      $keluhan->no_keluhan = date('Ymd', strtotime('now')) . rand(100, 999);
      $keluhan->identitas_pelapor = $request->identitas_pelapor;
      $keluhan->nama_perusahaan = $request->nama_perusahaan;
      $keluhan->email = $request->email;
      $keluhan->produk_keluhan = $request->produk_keluhan;
      $keluhan->identitas_pelapor = $request->identitas_pelapor;
      $keluhan->additional_info = $additional;
      $keluhan->rincian = $request->rincian_keluhan;
      $keluhan->company_id = Auth::user()->company_id;

      $keluhan->penanggung_jawab_id = $penanggung_jawab->userInfo->division_id;
      $keluhan->penanggung_jawab_user_id = $penanggung_jawab->id;

      $keluhan->save();


      if ($request->hasFile('dokumen_terkait')) {
        foreach ($request->file('dokumen_terkait') as $value) {
          $extension = pathinfo($value->getClientOriginalName(), PATHINFO_EXTENSION);
          $uploads = new KeluhanUpload();
          $uploads->filename = time() . rand(100, 999) . '.' . $extension;
          $uploads->type = 1;
          $uploads->keluhan_id = $keluhan->id;
          $uploads->save();
          Storage::putFileAs('public/keluhan-pelanggan',  new File($value->getRealPath()), $uploads->filename);
        }
      }

      $user_divisi = User::whereHas('userInfo', function ($q) {
        $q->where('division_id', $this->komersial_divisi_id);
      })->get();

      Mail::to('commercial@pgnlng.co.id')->cc('komersial@pgnlng.co.id')->send(new KeluhanSubmited($keluhan->nama_perusahaan, route('keluhan.detail', ['id' => $keluhan->id]), "Pekerja PT PGN LNG Indonesia"));
      Notification::send($user_divisi, new KeluhanPelangganSubmitNotification($keluhan));
      Notification::send(User::find($keluhan->pelapor_id), new KeluhanPelangganSubmitNotification($keluhan));

      DB::commit();
      return redirect()->route('keluhan.index')->with('success', 'Data berhasil ditambahkan.');
    } catch (\Throwable $th) {
      DB::rollback();
      return redirect()->back()->withErrors(['msg' => $th->getMessage() . " on line: " . $th->getLine()])->withInput();
    }
  }

  function tangani_keluhan(Request $request, $id)
  {
    $keluhan = Keluhan::with('divisi_terkait')->findOrFail($id);

    DB::beginTransaction();

    if ($keluhan->status == 0) {

      $request->validate([
        "divisi_terkait" => "required|exists:users,id",
        "durasi_penyelesaian" => "required|in:1,2,3,4,5,6,7,8,9,10,11,12"
      ]);

      try {

        $divisi_terkait = User::find($request->divisi_terkait);

        $keluhan->status = 1;
        $keluhan->divisi_terkait_id = $divisi_terkait->userInfo->division_id;
        $keluhan->divisi_terkait_user_id = $request->divisi_terkait;
        $keluhan->penyelesaian = date('Y-m-d H:i:s', strtotime('+' . $request->durasi_penyelesaian . ' days'));
        $keluhan->tanggal_penerimaan = date('Y-m-d H:i:s', strtotime('now'));
        $keluhan->save();

        $user_divisi = User::whereHas('userInfo', function ($q) use ($divisi_terkait) {
          $q->where('division_id', $divisi_terkait->userInfo->division_id);
        })->get();

        $user_ka_div_terkait = User::whereHas('userInfo', function ($q) use ($keluhan) {
          $q->where('division_id', $keluhan->divisi_terkait_id)->where('duty_id', 2);
        })->get();

        if (!is_null($user_ka_div_terkait)) {
          $divisi_terkait = User::find($keluhan->divisi_terkait_user_id);
          $user_divisi_terkait = $divisi_terkait->name;
          $user_divisi_terkait .= $divisi_terkait->userInfo->department ? " dari departemen " . $divisi_terkait->userInfo->department->name : "";
          $user_divisi_terkait .= $divisi_terkait->userInfo->division ? " divisi " . $divisi_terkait->userInfo->division->name : "";
          $jangka_waktu = date_diff(date_create($keluhan->penyelesaian), date_create($keluhan->created_at))->format('%a');

          foreach ($user_ka_div_terkait as $kadiv) {
            Mail::to($kadiv->email)->cc('commercial@pgnlng.co.id')->send(new KeluhanAccepted($keluhan->nama_perusahaan, route('keluhan.detail', ['id' => $keluhan->id]), $jangka_waktu, $user_divisi_terkait, "Pekerja PT PGN LNG Indonesia"));
          }
        }

        Notification::send($user_divisi, new KeluhanPelangganProcessNotification($keluhan));

        DB::commit();
        return redirect()->route('keluhan.index')->with('success', 'Form Keluhan Pelanggan Berhasil Dikirimkan ke Divisi Terkait.');
      } catch (\Throwable $th) {
        DB::rollback();
        throw $th;
        return redirect()->back()->withErrors(['msg' => $th->getMessage()])->withInput();
      }
    } else if ($keluhan->status == 1 || ($keluhan->status == 2 && $keluhan->is_revised == 1)) {
      $request->validate([
        "additional.*" => "required",
        "tindakan_perbaikan" => "required",
        "dokumen.*" => "nullable|file|mimetypes:image/png,image/jpeg,application/pdf"
      ]);


      try {
        $additional = json_encode($request->additional);

        $keluhan->status = 2;
        $keluhan->tindakan_perbaikan = $request->tindakan_perbaikan;
        $keluhan->additional_info_penanganan = $additional;
        $keluhan->divisi_terkait_user_id = Auth::user()->id;
        $keluhan->is_revised = 0;
        $keluhan->alasan_revisi = null;
        $keluhan->save();

        //Delete dokumen sebelumnya
        KeluhanUpload::where('type', 0)->where('keluhan_id', $keluhan->id)->delete();

        if ($request->hasFile('dokumen')) {
          foreach ($request->file('dokumen') as $value) {
            $extension = pathinfo($value->getClientOriginalName(), PATHINFO_EXTENSION);
            $uploads = new KeluhanUpload();
            $uploads->filename = time() . rand(100, 999) . '.' . $extension;
            $uploads->type = 0;
            $uploads->keluhan_id = $keluhan->id;
            $uploads->save();
            Storage::putFileAs('public/keluhan-pelanggan',  new File($value->getRealPath()), $uploads->filename);
          }
        }


        $user_divisi = User::whereHas('userInfo', function ($q) {
          $q->where('division_id', $this->komersial_divisi_id);
        })->get();

        $division = User::find($keluhan->divisi_terkait_user_id)->userInfo->division->name;

        Mail::to('commercial@pgnlng.co.id')->cc('komersial@pgnlng.co.id')->send(new KeluhanFixed($keluhan->nama_perusahaan, route('keluhan.detail', ['id' => $keluhan->id]), $division, "Pekerja PT PGN LNG Indonesia"));
        Notification::send($user_divisi, new KeluhanPelangganResolvedNotification($keluhan));

        DB::commit();
        return redirect()->route('keluhan.index')->with('success', 'Keluhan berhasil ditangani.');
      } catch (\Throwable $th) {
        DB::rollback();
        return redirect()->back()->withErrors(['msg' => $th->getMessage()])->withInput();
      }
    } else {
      try {
        $keluhan->status = 3;
        $keluhan->waktu_selesai = date('Y-m-d H:i:s');
        $keluhan->save();

        Notification::send(User::find($keluhan->pelapor_id), new KeluhanPelangganCompletedNotification($keluhan));

        DB::commit();
        return redirect()->route('keluhan.index')->with('success', 'Keluhan berhasil diselesaikan.');
      } catch (\Throwable $th) {
        DB::rollback();
        return redirect()->back()->withErrors(['msg' => $th->getMessage()]);
      }
    }
  }

  function set_revisi_keluhan(Request $request, $id)
  {
    $keluhan = Keluhan::findOrFail($id);

    try {
      $keluhan->is_revised = 1;
      $keluhan->alasan_revisi = $request->alasan;
      $keluhan->save();

      return response()->json("ok");
    } catch (\Throwable $th) {
      DB::rollback();
      abort(500, $th->getMessage());
    }
  }

  function download($id)
  {
    $keluhan = Keluhan::with('penanggung_jawab', 'divisi_terkait')->findOrFail($id);

    $penanggung_jawab = User::with('userInfo')->find($keluhan->penanggung_jawab_user_id);
    $divisi_terkait = User::with('userInfo')->find($keluhan->divisi_terkait_user_id);
    $ttd_penanggung_jawab = $penanggung_jawab ? asset('storage/signature/' . $penanggung_jawab->signature) : null;
    $ttd_divisi_terkait = $divisi_terkait ? asset('storage/signature/' . $divisi_terkait->signature) : null;

    $fileName =  'Keluhan Pelanggan ' . $keluhan->nama_perusahaan . date('d F Y', strtotime($keluhan->created_at));
    $pdf = PDF::loadView(
      'exports.keluhan_pelanggan',
      ['keluhan' => $keluhan, "penanggung_jawab" => $penanggung_jawab, "divisi_terkait" => $divisi_terkait, "ttd_penanggung_jawab" => $ttd_penanggung_jawab, "ttd_divisi_terkait" => $ttd_divisi_terkait],
      [],
      [
        'title' => $fileName,
      ]
    );

    // return view('exports.keluhan_pelanggan', ['keluhan' => $keluhan, "penanggung_jawab" => $penanggung_jawab, "divisi_terkait" => $divisi_terkait, "ttd_penanggung_jawab" => $ttd_penanggung_jawab, "ttd_divisi_terkait" => $ttd_divisi_terkait]);
    return $pdf->download($fileName . '.pdf');
  }

  public function delete($id)
  {
    // Find the Keluhan by ID
    $keluhan = Keluhan::find($id);

    // Check if Keluhan exists
    if (!$keluhan) {
      return redirect()->route('keluhan.index')->with('error', 'Keluhan not found');
    }

    try {
      // Delete the Keluhan
      $keluhan->delete();

      return redirect()->route('keluhan.index')->with('success', 'Keluhan has been deleted');
    } catch (\Exception $e) {
      return redirect()->route('keluhan.index')->with('error', 'Error when deleting keluhan: ' . $e->getMessage());
    }
  }
}
