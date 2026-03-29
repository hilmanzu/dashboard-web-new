<?php

namespace App\Http\Controllers;

use App\Exports\ExportMaterialMenu;
use Illuminate\Http\Request;
use App\Models\MaterialMenu;
use App\Imports\MaterialMenuImports;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MaterialMenuController extends Controller
{

    // public function index()
    // {
    //   $input = MaterialMenu::all();

    //   return view('materialmenu.index',compact('input'));
    // }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isinternal = $user->userInfo->type == 1 || $user->userInfo->type == 3;
        $viewData['filter1'] = MaterialMenu::distinct()->get('category');
        $viewData['filter2'] = MaterialMenu::distinct()->get('brand');
        $viewData['filter3'] = MaterialMenu::distinct()->get('vendor');

        if ($request->ajax()) {
            if ($isinternal) {
                // Load all columns directly for users with type 1
                $data = MaterialMenu::all([
                    'id',
                    'material_name',
                    'category',
                    'currency',
                    'brand',
                    'unit',
                    'vendor',
                    'material_specification',
                    'material_code',
                    'material_price',
                    'quotation_date',
                    // 'raw_status',
                    'document'
                ]);
            } else {




                // Add a custom property to indicate "internal only"
                $data['internalOnlyMessage'] = 'Internal only';
            }
            // Apply filters based on request parameters
            if ($request->has('category')) {
                $data->where('category', $request->input('category'));
            }


            if ($request->has('brand')) {
                $data->where('brand', $request->input('brand'));
            }

            if ($request->has('vendor')) {
                $data->where('vendor', $request->input('vendor'));
            }

            return datatables()->of($data)
                ->addColumn('action', function ($data) {
                    $button = "<div class='d-flex flex-row'>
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

                ->addColumn('formatted_price', function ($row) {
                    // Format the material price with currency symbol
                    return $row->currency . '' . number_format($row->material_price, 2);
                })
                // Cek ini Mas Rafi
                // ->addColumn('raw_status', function ($data) {
                //     $adminView = "";

                //     if ($data->status == "info") {
                //         $adminView = "<span class='badge bg-secondary' style='width:150px'>Info</span> <br/>";
                //     } else if ($data->status == "1") {
                //         $adminView = "<span class='badge bg-warning' style='width:150px'>Nominated</span> <br/>";
                //     } else if ($data->status == "2") {
                //         $adminView = "<span class='badge bg-primary' style='width:150px'>SSCS (Progress)</span> <br/>";
                //     } else if ($data->status == "3") {
                //         $adminView = "<span class='badge bg-info' style='width:150px'>SSCS (Completed)</span> <br/>";
                //     } else if ($data->status == "4") {
                //         $adminView = "<span class='badge bg-success' style='width:150px'>Completed</span> <br/>";
                //     } else if ($data->status == "5") {
                //         $adminView = "<span class='badge bg-danger' style='width:150px'>Cancelled</span> <br/>";
                //     }

                //     return $adminView;
                // })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('materialmenu.index2', $viewData);
    }

    private function filePath($filename)
    {
        return storage_path('app/public/uploads/' . $filename);
    }

    private function checkForDuplicates($import, $filename)
    {
        // Get all data from the file before importing
        $data = Excel::toArray($import, $this->filePath($filename))[0];

        // Iterate over the data and check for duplicates
        foreach ($data as $row) {
            $existingMaterial = MaterialMenu::where([
                'material_name' => $row['material_name'],
                'category' => $row['kategori'],
                'material_specification' => $row['material_specification'],
                'brand' => $row['brand'],
                'vendor' => $row['vendor'],
                'material_code' => $row['material_code'],
                'unit' => $row['unit'],
                'currency' => $row['currency'],
                'material_price' => $row['material_price'],
                'quotation_date' => $row['quotation_date'],
                'document' => $row['document'],
            ])->first();

            if ($existingMaterial) {
                // Handle duplicate entry (log, skip, or throw an exception)
                // For now, we'll just log a message
                Log::info('Duplicate entry found: ' . json_encode($row));

                // Return true to indicate that duplicates are found
                return true;
            }
        }

        // No duplicates found
        return false;
    }
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240', // Adjust the file types and size limit
        ]);

        $file = $request->file('file');

        // Generate a unique filename
        $filename = time() . '_' . $file->getClientOriginalName();

        // Move the uploaded file to a storage location
        $file->storeAs('uploads', $filename, 'public');

        // Import data from the uploaded file
        $import = new MaterialMenuImports;

        // Check for duplicates before importing
        $duplicateEntries = $this->checkForDuplicates($import, $filename);

        if ($duplicateEntries) {
            return redirect()->back()->with('error', 'Duplicate entries found. Please review the data and try again.');
        }

        // Import data from the uploaded file
        Excel::import($import, storage_path('app/public/uploads/' . $filename));

        return redirect()->back()->with('success', 'File uploaded and data imported successfully.');
    }

    public function edit(Request $request, $id)
    {
        $data = MaterialMenu::findOrFail($id);
        $viewData['data'] = $data;
        $option['data1'] = MaterialMenu::distinct()->get('category');
        $option['data2'] = MaterialMenu::distinct()->get('brand');
        $option['data3'] = MaterialMenu::distinct()->get('vendor');
        $option['data4'] = MaterialMenu::distinct()->get('unit');
        $option['data5'] = MaterialMenu::distinct()->get('currency');


        return view('materialmenu.edit', $option, $viewData);
    }

    public function performEdit(Request $request, $Id)
    {
        $model = MaterialMenu::findOrFail($Id);
        $model->fill($request->all());

        if ($model->save()) {
            return redirect()->route('materialmenu.index')->withSuccess(__('Update Material Successfull.'));
        }

        return redirect()->back()->with(['title' => "Failed", 'error' => "Update simulation failed."]);
    }

    public function create()
    {
        $option['data1'] = MaterialMenu::distinct()->get('category');
        $option['data2'] = MaterialMenu::distinct()->get('brand');
        $option['data3'] = MaterialMenu::distinct()->get('vendor');
        $option['data4'] = MaterialMenu::distinct()->get('unit');
        $option['data5'] = MaterialMenu::distinct()->get('currency');
        return view('materialmenu.create', $option);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        $material = new MaterialMenu();
        $material->material_name = $request->material_name;
        $material->material_code = $request->material_code;
        $material->material_price = $request->material_price;
        $material->material_specification = $request->material_specification;
        $material->category = $request->category;
        $material->vendor = $request->vendor;
        $material->brand = $request->brand;
        $material->unit = $request->unit;
        $material->currency = $request->currency;
        $material->quotation_date = $request->quotation_date;
        $material->document = $request->document;
        $material->save();

        DB::commit();
        return redirect('material-menu')->with(['title' => "Sukses", 'success' => "Berhasil memasukkan data kedalam Database"]);
    }
    public function update(Request $request, $id)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'material_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'material_specification' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:255',
            'vendor' => 'nullable|string|max:255',
            'material_code' => 'nullable|string|max:255',
            'unit' => 'nullable|string|max:255',
            'currency' => 'nullable|string|max:10',
            'material_price' => 'nullable|numeric',
            'quotation_date' => 'nullable|date',
            'document' => 'nullable|string|max:1080',
        ]);

        // Find the material by ID
        $material = MaterialMenu::find($id);

        // Update the material with the validated data
        $material->update($validatedData);

        // Redirect back to the edit page with a success message
        return redirect()->route('edit-material', ['id' => $id])->with('success', 'Material updated successfully!');
    }

    public function downloadTemplate()
    {
        $file =  public_path() . "/form/Temp_Daftar_Material.xlsx";
        $headers = array(
            'Content-Type: application/xlsx',
        );

        return response()->download($file, 'Template_Daftar_Material.xlsx', $headers);
    }

    public function delete($id)
    {
        // Find the materialmenu by ID
        $materialmenu = MaterialMenu::find($id);

        // Check if materialmenu exists
        if (!$materialmenu) {
            return redirect()->route('materialmenu.index')->with('error', 'Material tidak ada');
        }
        try {
            // Delete the materialmenu
            $materialmenu->delete();

            return redirect()->route('materialmenu.index')->with('success', 'Material berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('materialmenu.index')->with('error', 'Error saat menghapus materialmenu: ' . $e->getMessage());
        }
    }

    public function export()
    {
        $user = Auth::user();
        $isExternal = $user->userInfo->type == 2;
        $userId = $user->id;


        return Excel::download(new ExportMaterialMenu($isExternal, $userId,), 'materialdatabase' . date('dMYHis') . '.xlsx');
    }
}
