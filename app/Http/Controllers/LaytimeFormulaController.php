<?php

namespace App\Http\Controllers;

use App\Enums\LaytimeFormula as EnumsLaytimeFormula;
use App\Models\LaytimeFormula;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class LaytimeFormulaController extends Controller
{
  private string $activePage = 'laytimeDemurrage';

  public function indexAjax()
  {
    $data = LaytimeFormula::all();
    $viewData = DataTables::collection($data)->toJson();

    return $viewData;
  }

  public function index(Request $request)
  {
    if ($request->ajax()) {
      return $this->indexAjax();
    }

    $data['activePage'] = $this->activePage;
    return view('laytime_demurrage.laytime_formula.index', $data);
  }

  public function create()
  {
    $data['laytimeFormula'] = new LaytimeFormula();
    $data['laytimeFormulaEnum'] = EnumsLaytimeFormula::getOptions();

    $data['activePage'] = $this->activePage;
    return view('laytime_demurrage.laytime_formula.create', $data);
  }

  public function store(Request $request)
  {
    DB::beginTransaction();
    try {
      $request->validate([
        'formulaName' => 'required',
        'startColumnNameStart' => 'required',
        'startColumnNameEnd' => 'required',
        'endColumnNameStart' => 'required',
        'endColumnNameEnd' => 'required',
        'formula' => 'required',
      ]);

      $laytimeFormula = new LaytimeFormula();
      $laytimeFormula->formula_name = $request->formulaName;
      $laytimeFormula->start_column_name_start = $request->startColumnNameStart;
      $laytimeFormula->start_column_name_end = $request->startColumnNameEnd;
      $laytimeFormula->end_column_name_start = $request->endColumnNameStart;
      $laytimeFormula->end_column_name_end = $request->endColumnNameEnd;
      $laytimeFormula->formula = $request->formula;

      $laytimeFormula->save();
    } catch (\Exception $e) {
      DB::rollBack();
      return redirect()->back()->with('error', $e->getMessage());
    } finally {
      DB::commit();
    }

    return redirect()->route('laytimeFormula.index')->with('success', 'Laytime formula created successfully');
  }

  public function edit($id)
  {
    $laytimeFormula = LaytimeFormula::find($id);
    $data['laytimeFormula'] = $laytimeFormula;
    $data['laytimeFormulaEnum'] = EnumsLaytimeFormula::getOptions();

    $data['activePage'] = $this->activePage;
    return view('laytime_demurrage.laytime_formula.edit', $data);
  }

  public function update(Request $request)
  {
    DB::beginTransaction();
    try {
      $request->validate([
        'formulaName' => 'required',
        'startColumnNameStart' => 'required',
        'startColumnNameEnd' => 'required',
        'endColumnNameStart' => 'required',
        'endColumnNameEnd' => 'required',
        'formula' => 'required',
      ]);

      $laytimeFormula = LaytimeFormula::find($request->id);
      $laytimeFormula->formula_name = $request->formulaName;
      $laytimeFormula->start_column_name_start = $request->startColumnNameStart;
      $laytimeFormula->start_column_name_end = $request->startColumnNameEnd;
      $laytimeFormula->end_column_name_start = $request->endColumnNameStart;
      $laytimeFormula->end_column_name_end = $request->endColumnNameEnd;
      $laytimeFormula->formula = $request->formula;

      $laytimeFormula->save();
    } catch (\Exception $e) {
      DB::rollBack();
      return redirect()->back()->with('error', $e->getMessage());
    } finally {
      DB::commit();
    }

    return redirect()->route('laytimeFormula.index')->with('success', 'Laytime formula updated successfully');
  }

  public function show($id)
  {
    $laytimeFormula = LaytimeFormula::find($id);
    $data['laytimeFormula'] = $laytimeFormula;

    $data['activePage'] = $this->activePage;
    return view('laytime_demurrage.laytime_formula.show', $data);
  }

  public function delete($id)
  {
    DB::beginTransaction();
    try {
      $laytimeFormula = LaytimeFormula::find($id);

      if ($laytimeFormula->laytimeDemurrage()->exists()) {
        throw new \Exception('Cannot delete laytime formula because it is being used in Laytime Demurrage');
      }

      $laytimeFormula->delete();
    } catch (\Exception $e) {
      DB::rollBack();
      return redirect()->back()->with('error', $e->getMessage());
    } finally {
      DB::commit();
    }

    return redirect()->route('laytimeFormula.index')->with('success', 'Laytime formula deleted successfully');
  }
}
