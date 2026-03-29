<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Enums\LaytimeFormula as EnumsLaytimeFormula;
use App\Models\LaytimeFormula;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class SimulationTemplatesController extends Controller
{
  private string $activePage = 'simulation';
  private string $directory = '';
  protected $templatePath = '';

  public function __construct()
  {
    $this->directory = public_path('/template/available_template');
  }

  public function indexAjax()
  {
    $files = scandir($this->directory);
    $fileData = [];

    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            $filePath = "{$this->directory}/{$file}";
            $fileData[] = [
                'name' => $file,
                'created_at' => date("Y-m-d H:i:s", filemtime($filePath)),
            ];
        }
    }

    return DataTables::of($fileData)->toJson();
  }

  public function index(Request $request)
  {
    if ($request->ajax()) {
      return $this->indexAjax();
    }

    $data['activePage'] = $this->activePage;
    return view('simulation.simulation_templates.index', $data);
  }

  public function create()
  {
    $data['activePage'] = $this->activePage;
    return view('simulation.simulation_templates.create', $data);
  }

  public function store(Request $request)
  {
      DB::beginTransaction();
      try {
          // Validate the request
          $request->validate([
              'templateName' => 'required|string|max:255',
              'templateFile' => 'required|file|mimes:xlsx|max:2097152',//-- ikuti mime di mastersheet bla bla contrroeller
          ]);

          if ($request->hasFile('templateFile')) {
          $file = $request->file('templateFile');
          $fileName = $request->templateName . '.' . $file->getClientOriginalExtension();
          $filePath = "{$this->directory}/{$fileName}";
              if (file_exists($filePath)) {
                throw new \Exception('Nama file sudah dipakai');
            }
          $file->move($this->directory, $fileName);
          }
      } catch (\Exception $e) {
          DB::rollBack();
          return redirect()->back()->with('error', $e->getMessage());
      } finally {
          DB::commit();
      }

      return redirect()->route('simulationTemplates.index')->with('success', 'Simulation template uploaded successfully');
  }

  public function edit($encodedDataName)
  {
    $fileName = base64_decode($encodedDataName);

    $filePath = "{$this->directory}/{$fileName}";

    if (!file_exists($filePath)) {
        return redirect()->route('simulationTemplates.index')->with('error', 'File not found');
    }

    $data['activePage'] = $this->activePage;
    $data['fileName'] = $fileName;
    $data['encodedDataName'] = $encodedDataName;

    return view('simulation.simulation_templates.edit', $data);

  }

  public function update(Request $request, $encodedDataName)
  {
    $fileName = base64_decode($encodedDataName);


    DB::beginTransaction();
    try {
        // Validate the request
        $request->validate([
            'templateName' => 'nullable|string|max:255',
            'templateFile' => 'nullable|file|mimes:xlsx|max:2097152',
        ]);

        $filePath = "{$this->directory}/{$fileName}";

        if (!file_exists($filePath)) {
            return redirect()->route('simulationTemplates.index')->with('error', 'File not found');
        }

        // Rename the existing file if the name is changed
        $newFileName = $request->templateName . '.' . pathinfo($fileName, PATHINFO_EXTENSION);
        $newFilePath = "{$this->directory}/{$newFileName}";

        if (file_exists($newFilePath)) {
          throw new \Exception('Nama file sudah dipakai');
        }
        if ($fileName !== $newFileName) {
            rename($filePath, $newFilePath);
        }

        // Handle file upload if a new file is provided
        if ($request->hasFile('templateFile')) {
            $file = $request->file('templateFile');
            $file->move($this->directory, $newFileName);
        }

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', $e->getMessage());
    } finally {
        DB::commit();
    }

    return redirect()->route('simulationTemplates.index')->with('success', 'Simulation template updated successfully');
  }

  public function show($encodedDataName)
  {
      $fileName = base64_decode($encodedDataName);
      $filePath = "{$this->directory}/{$fileName}";

      if (!file_exists($filePath)) {
          return redirect()->route('simulationTemplates.index')->with('error', 'File not found');
      }

      return response()->download($filePath, $fileName, [
          'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
      ]);
  }

  public function delete($encodedDataName)
  {
      $fileName = base64_decode($encodedDataName);
      $filePath = "{$this->directory}/{$fileName}";

      if (!file_exists($filePath)) {
          return redirect()->route('simulationTemplates.index')->with('error', 'File tidak ditemukan');
      }

      DB::beginTransaction();
      try {
          File::delete($filePath);

          DB::commit();
          return redirect()->route('simulationTemplates.index')->with('success', 'Simulation template deleted successfully');
      } catch (\Exception $e) {
          DB::rollBack();
          return redirect()->back()->with('error', $e->getMessage());
      }
  }

}
