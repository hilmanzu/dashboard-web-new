<?php

namespace App\Http\Controllers;

use App\Exports\BulkImportUserTemplate;
use App\Exports\ExportUserManagement;
use App\Imports\TestImports;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Department;
use App\Models\Division;
use App\Models\Duty;
use App\Models\Menu;
use App\Models\UserInfo;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Permission;

class UsersController extends Controller
{

  private $card_dashboard = [
    "card" => [
      [
        "name" => "card_survey_kepuasan_pelanggan",
        "label" => "Survey Kepuasan Pelanggan"
      ],
      [
        "name" => "card_keluhan_pelanggan",
        "label" => "Keluhan Pelanggan"
      ],
      [
        "name" => "card_penerimaan_lng",
        "label" => "Penerimaan LNG"
      ],
      [
        "name" => "card_penyaluran_gas",
        "label" => "Penyaluran Gas"
      ],
      [
        "name" => "card_bog",
        "label" => "Boil of Gas (BoG)"
      ],
    ],
    "chart" => [
      [
        "name" => "chart_penerimaan_lng",
        "label" => "Penerimaan LNG (m³)"
      ],
      [
        "name" => "chart_penyaluran_gas",
        "label" => "Penyaluran Gas (MMBTUD)"
      ],
    ],
    "statistik" => [
      [
        "name" => "chart_jumlah_sts",
        "label" => "Jumlah STS"
      ],
      [
        "name" => "chart_bog",
        "label" => "Boil of Gas (%)"
      ],
    ],
    "report" => [
      [
        "name" => "laporan_proyeksi",
        "label" => "Proyeksi Pasokan"
      ],
      [
        "name" => "laporan_laytime",
        "label" => "Laytime & Demurrage"
      ],
      [
        "name" => "laporan_nominasi_lng",
        "label" => "Nominasi LNG"
      ],
      [
        "name" => "laporan_keluhan_pelanggan",
        "label" => "Keluhan Pelanggan"
      ],
      [
        "name" => "laporan_administrasi_kontrak",
        "label" => "Administrasi Kontrak"
      ],
      [
        "name" => "laporan_dokumen_acuan_kerja",
        "label" => "Dokumen Acuan Kerja"
      ]
    ]
  ];

  public function index(Request $request)
  {
    $type = null;
    if ($request->has('type')) {
      $type = $request->type;
    } else {
      $type = UserInfo::TYPE_INTERNAL;
    }

    $users = User::with('userInfo', 'company')->whereHas('userInfo', function ($query) use ($request, $type) {
      $query->where('type', $type);

      if ($request->has('name')) {
        $query->where('name', 'like', '%' . $request->name . '%');

        if ($type == UserInfo::TYPE_EXTERNAL) {
          $query->orWhereRaw("json_extract(external_attributes, '$.duty') LIKE '%" . $request->name . "%' ");
          $query->orWhereRaw("json_extract(external_attributes, '$.division') LIKE '%" . $request->name . "%' ");
          $query->orWhereRaw("json_extract(external_attributes, '$.department') LIKE '%" . $request->name . "%' ");
        }
      }

      if ($request->has('division')) {
        $query->where('division_id', $request->division);
      }

      if ($request->has('department')) {
        $query->where('department_id', $request->department);
      }

      if ($request->has('duty')) {
        $query->where('duty_id', $request->duty);
      }

      if ($request->has('status')) {
        $query->where('status', $request->status);
      }
    })->get();


    if ($request->ajax()) {
      return DataTables()
        ::of($users)
        ->editColumn('division', function ($data) use ($type) {
          if ($type == UserInfo::TYPE_INTERNAL) {
            return $data->userInfo->division ? $data->userInfo->division->name : null;
          }
          $attributes = json_decode($data->userInfo->external_attributes);
          if ($attributes == null) {
            return "";
          }
          return $attributes->division;
        })
        ->addColumn('company_name', function ($data) {
          if (!is_null($data->company)) {
            return $data->company->name;
          } else {
            return "-";
          }
        })
        ->editColumn('department', function ($data) use ($type) {
          if ($type == UserInfo::TYPE_INTERNAL) {
            return $data->userInfo->department ? $data->userInfo->department->name : null;
          }
          $attributes = json_decode($data->userInfo->external_attributes);
          if ($attributes == null) {
            return "";
          }
          return $attributes->department;
        })
        ->editColumn('duty', function ($data) use ($type) {
          if ($type == UserInfo::TYPE_INTERNAL) {
            return $data->userInfo->duty ? $data->userInfo->duty->name : null;
          }
          $attributes = json_decode($data->userInfo->external_attributes);
          if ($attributes == null) {
            return "";
          }
          return $attributes->duty;
        })
        ->editColumn('created_at', function ($data) {
          return date_format($data->created_at, "d M Y");
        })
        ->editColumn('status', function ($data) {
          $badge = $data->userInfo->status
            ? '<span style="background:rgba(40, 199, 111, 0.16);; color: green" class="badge">Active</span>'
            : '<span style="background:rgba(234, 84, 85, 0.16); color: red" class="badge">Non Active</span>';
          return $badge;
        })
        ->editColumn('aksi', function ($data) {
          $status = $data->userInfo->status ? 'Non Aktifkan' : 'Aktifkan';
          $button = "<div class='d-flex flex-row'>
                        <button class='view btn btn-default' id='" . $data->id . "' ><i class='ti ti-eye'></i></button>
                        <button type='button' class='btn btn-default' data-bs-toggle='dropdown' aria-expanded='false'>
                            <i class='ti ti-dots-vertical'></i>
                        </button>
                        <ul class='dropdown-menu'>
                            <li><a class='dropdown-item edit' id='" .
            $data->id .
            "' >Edit</a></li>
                            <li><a class='dropdown-item changeStatus' id='" .
            $data->id .
            "' data-status='" . $data->userInfo->status . "'>$status</a></li>
                            <li><a class='dropdown-item delete' id='" .
            $data->id .
            "' >Hapus</a></li>
                        </ul>
                    </div>";
          return $button;
        })
        ->rawColumns(['aksi', 'status'])
        ->make(true);
    }

    $viewData = [];
    $viewData['type'] = $type;
    $viewData['divisions'] = Division::get();
    $viewData['departments'] = Department::get();
    $viewData['duties'] = Duty::get();

    return view('users.index', $viewData);
  }

  public function create()
  {
    $viewData = [];
    $viewData['divisions'] = Division::get();
    $viewData['departments'] = Department::get();
    $viewData['duties'] = Duty::get();
    $viewData['companies'] = Company::getUniqueName();
    $viewData['menu_internal'] = Menu::where('id', '!=', 1)->get();
    $viewData['menu_external'] = Menu::where('only_internal', 0)->where('show_status', 1)->get();
    $viewData['dashboardAccess'] = $this->card_dashboard;

    return view('users.create', $viewData);
  }

  public function performCreate(Request $request)
  {

   $email = filter_var($request->input('email'), FILTER_SANITIZE_EMAIL);

   $validatedData = $request->validate([
       'email' => ['required', 'email:rfc,dns', 'unique:users,email', function ($attribute, $value, $fail) {
           if (preg_match("/['\"]/", $value)) {
               $fail('The '.$attribute.' contains invalid characters.');
           }
       }],
   ], [
       'email.required' => 'The email field is required.',
       'email.email' => 'Please provide a valid email address.',
       'email.unique' => 'This email address is already taken.',
       'email.dns' => 'The email domain must have a valid DNS record.',
   ]);

    $userModel = new User();

    if ($userModel->createWholeUser($request)) {
      return redirect()->route('users.index')->withSuccess(__('User created successfully.'));
    }

    return redirect()->back()->with(['title' => "Gagal", 'error' => "Create user failed."]);
  }

  public function show(User $user)
  {
    $data['user'] = $user;
    if (isset($user->userInfo) && !$user->isAdmin()) {
      if ($user->userInfo->type == UserInfo::TYPE_EXTERNAL) {
        $decoded = json_decode($user->userInfo->external_attributes, false);
        $data['division'] = $decoded->division;
        $data['duty'] = $decoded->duty;
        $data['department'] = $decoded->department;
        $data['type'] = 'Eksternal';
      } else {
        $data['division'] = $user->userInfo->division ? $user->userInfo->division->name : '-';
        $data['duty'] = $user->userInfo->duty ? $user->userInfo->duty->name : '-';
        $data['department'] = $user->userInfo->department ? $user->userInfo->department->name : '-';
        $data['type'] = 'Internal';
      }
    } else {
      $data['department'] = '-';
      $data['division'] = '-';
      $data['duty'] = '-';
      $data['type'] = '-';
    }
    return view('users.show', $data);
  }

  public function edit(User $user)
  {
    $typeUserNgedit = auth()->user()->userInfo->type;
    $typeUserDiedit = $user->userInfo->type;

    if ($typeUserDiedit == 3 && $typeUserNgedit != 3) {
      return redirect()->route('users.index')->with(['title' => "Gagal", 'error' => "Tidak Memiliki Akses."]);
    }

    $viewData = [];
    $viewData['user'] = $user;
    $viewData['divisions'] = Division::get();
    $viewData['departments'] = Department::get();
    $viewData['duties'] = Duty::get();
    $viewData['menu_internal'] = Menu::where('id', '!=', 1)->get();
    $viewData['menu_external'] = Menu::where('only_internal', 0)->where('show_status', 1)->get();
    $viewData['dashboardAccess'] = $this->card_dashboard;
    $viewData['userDashboardAccess'] = $user->dashboardAccess()->pluck('access_name')->toArray();


    if (isset($user->userInfo) && !$user->isAdmin()) {
      if ($user->userInfo->type == UserInfo::TYPE_EXTERNAL) {
        $decoded = json_decode($user->userInfo->external_attributes, false);
        $viewData['division'] = $decoded->division;
        $viewData['duty'] = $decoded->duty;
        $viewData['department'] = $decoded->department;
        $viewData['company'] = User::with('company')->find($user);
        $viewData['type'] = 'Eksternal';
      } else {
        $viewData['division'] = $user->userInfo->division ? $user->userInfo->division->name : null;
        $viewData['duty'] = $user->userInfo->position ? $user->userInfo->position->name : null;
        $viewData['department'] = $user->userInfo->department ? $user->userInfo->department->name : null;
        $viewData['type'] = 'Internal';
      }
    }

    return view('users.edit', $viewData);
  }

  public function performEditUserInfo(Request $request, $id)
  {
    $userModel = User::findOrFail($id);

    if ($userModel->updateUserInfo($request)) {
      return redirect()->route('users.index')
        ->withSuccess(__('User Info updated successfully.'));
    }

    return redirect()->back()->with(['title' => "Failed", 'error' => "Update user failed."]);
  }

  public function performEditUserAccount(Request $request, $id)
  {
    $userModel = User::findOrFail($id);

    if ($userModel->updateUserAccount($request)) {
      return redirect()->route('users.index')
        ->withSuccess(__('User Account updated successfully.'));
    }

    return redirect()->back()->with(['title' => "Failed", 'error' => "Update user failed."]);
  }

  public function changePassword(Request $request, $id)
  {
    $user = User::findOrFail($id);

    $request->validate([
      'password' => "required|same:confirmation_password",
      'confirmation_password' => "required|same:password",
    ]);

    try {
      $user->password = $request->input('password');
      $user->save();
      return response()->json('ok');
    } catch (\Throwable $th) {
      abort(500, $th->getMessage());
    }
  }

  public function changeUserStatus(Request $request, $id)
  {
    $user = User::findOrFail($id);
    if ($user->setUserStatus($request->status)) {
      return redirect()->route('users.index', ['type' => $request->type])
        ->withSuccess(__('User Status updated successfully.'));
    }

    return redirect()->back()->with(['title' => "Failed", 'error' => "Update user failed."]);
  }

  public function destroy(User $user)
  {
    $user->delete();

    return redirect()->route('users.index')
      ->withSuccess(__('User deleted successfully.'));
  }

  public function exportUser(Request $request)
  {
    if ($request->type == UserInfo::TYPE_EXTERNAL) {
      $fileName = "user-management-external.xlsx";
    } else {
      $fileName = "user-management-internal.xlsx";
    }
    return Excel::download(new ExportUserManagement($request->type), $fileName);
  }

  public function sanitizeImportUserLists($userLists, $type_id)
  {
    $newUserLists = [];

    $i = 0;
    foreach ($userLists as $user) {
      if ($i == 0) {
        $newUserLists[] = $user;
        $i++;
        continue;
      }

      switch ($type_id) {
        case 1:
          $user[4] = (Duty::getIdFromName($user[4]) != null) ? $user[4] : "";
          $user[5] = (Division::getIdFromName($user[5]) != null) ? $user[5] : "";
          $user[6] = (Department::getIdFromName($user[6]) != null) ? $user[6] : "";
          break;
        case 2:
          $user[4] = (Company::getIdFromName($user[4]) != null) ? $user[4] : "";
          break;
      }

      $newUserLists[] = $user;

      $i++;
    }

    return $newUserLists;
  }

  public function import(Request $request)
  {
    if (!isset($request['userLists']))
      return view('users.import', [
        'available_lists' => [
          'Jabatan' => Duty::all()->pluck('name')->toArray(),
          'Divisi' => Division::all()->pluck('name')->toArray(),
          'Departemen' => Department::all()->pluck('name')->toArray(),
          'Perusahaan' => Company::all()->pluck('name')->toArray()
        ]
      ]);

    return view('users.import-confirmation', [
      'userLists' => $this->sanitizeImportUserLists($request['userLists'], $request->type_id),
      'type_id' => $request->type_id,
      'filePath' => $request['filePath'],
      'isUserExists' => function ($email) {
        return User::isUserExist($email);
      }
    ]);
  }

  public function performImport(Request $request)
  {
    if (!isset($request->confirmed))
      try {
        $request->validate([
          'file' => 'required|mimes:xlsx,xls',
          'type_id' => 'required|in:1,2'
        ]);
      } catch (\Throwable $th) {
        return redirect()->back()->with(['title' => "Gagal", 'error' => $th->getMessage()]);
      }

    $filePath = (!isset($request->confirmed)) ? $request->file('file')->store('temp') : $request->file_path;
    $rows = Excel::toArray([], $filePath);

    $userLists = $rows[0];

    // dd(count(BulkImportUserTemplate::getHeaders(($request->type_id == UserInfo::TYPE_INTERNAL) ? UserInfo::TYPE_INTERNAL : UserInfo::TYPE_EXTERNAL)), count($userLists[0]));

    if (count($userLists[0]) !== count(BulkImportUserTemplate::getHeaders(($request->type_id == UserInfo::TYPE_INTERNAL) ? UserInfo::TYPE_INTERNAL : UserInfo::TYPE_EXTERNAL))) {
      return redirect()->back()->with(['title' => "Gagal", 'error' => "Invalid file format."]);
    }

    if (!isset($request->confirmed)) {
      $request['userLists'] = $userLists;
      $request['filePath'] = $filePath;
      return $this->import($request);
    }

    unset($userLists[0]);

    try {
      User::import($userLists, $request->type_id);
    } catch (\Throwable $th) {
      return redirect()->back()->with(['title' => "Gagal", 'error' => $th->getMessage()]);
    } finally {
      Storage::delete($filePath);
      return redirect()->route('users.index')->with(['title' => "Sukses", 'success' => "Import user berhasil."]);
    }
  }

  public function downloadTemplate(Request $request)
  {
    $type = (int) $request->type == UserInfo::TYPE_INTERNAL ? UserInfo::TYPE_INTERNAL : UserInfo::TYPE_EXTERNAL;

    $filename = $type == UserInfo::TYPE_INTERNAL ? 'user-management-internal.xlsx' : 'user-management-external.xlsx';

    return (new BulkImportUserTemplate($type))->download($filename, \Maatwebsite\Excel\Excel::XLSX);
  }
}
