<?php

namespace App\Http\Controllers;

use App\Imports\CompetitionTypeImport;
use App\Models\CompetitionTypes;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Flasher\Toastr\Prime\ToastrInterface;
use Maatwebsite\Excel\Facades\Excel;
use Exception;
use Illuminate\Support\Facades\Auth;

class CompetitionTypeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('comptype.index')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }
        return view('view_competition.competition_type.index');
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('comptype.index')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $competition_types = DB::table('competition_types')
            ->select(
                'competition_types.comptype_id',
                'competition_types.comtype_name',
                'competition_types.is_grandprix',
                'competition_types.is_championship',
                'competition_types.created_at',
                'competition_types.updated_at'
            );

        if ($request->filter_cn) {
            $competition_types
                ->where('competition_types.comtype_name', 'like', "%{$request->filter_cn}%");
        }

        return DataTables::of($competition_types)
            ->addColumn(
                'action',
                function ($ct) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('competition_type/' . $ct->comptype_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $ct->comptype_id . '" onclick="deleteCompType($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . 'Delete' . '
                                </a>
                            </li>
                            ';
                    $buttons .= '<ul>
                            </div>
                        </div>';

                    return $buttons;
                }
            )
            ->editColumn('created_at', function ($ct) {
                return $ct->created_at ? with(new Carbon($ct->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($ct) {
                return $ct->updated_at ? with(new Carbon($ct->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('comptype.create')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }
        return view('view_competition.competition_type.create');
    }

    public function store(Request $request)
    {
        $lastCompType = DB::table('competition_types')
            ->select('competition_types.comptype_id')
            ->orderByDesc('competition_types.comptype_id')
            ->value('competition_types.comptype_id');

        if ($lastCompType) {
            $lastNumber = (int) substr($lastCompType, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $compTypeId = 'CT-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'comptype_name.required' => 'Competition type name must be filled !',
                'comptype_name.unique' => 'Inputted data has been existed. Please input another data !',
            );

            $rules = array(
                'comptype_name' => ['required', Rule::unique('competition_types', 'comtype_name')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $comptype_name = $request->input('comptype_name');
            $is_grandprix = $request->input('is_grandprix');
            $is_ch = $request->input('is_ch');

            $comptype = CompetitionTypes::create([
                'comptype_id' => $compTypeId,
                'comtype_name' => $comptype_name,
                'is_grandprix' => $is_grandprix,
                'is_championship' => $is_ch,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $comptype->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('competition_type.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('comptype.edit')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }
        $data['comptype'] = CompetitionTypes::findOrFail($id);

        return view('view_competition.competition_type.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'comptype_name.required' => 'Competition type name must be filled !',
                'comptype_name.unique' => 'Inputted data has been existed. Please input another data !',
            );

            $rules = array(
                'comptype_name' => ['required', Rule::unique('competition_types', 'comtype_name')->ignore($id, 'comptype_id')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_comptype_name = $request->input('comptype_name');
            $new_is_grandprix = $request->input('is_grandprix');
            $new_is_ch = $request->input('is_ch');

            CompetitionTypes::findOrFail($id)->update([
                'comtype_name' => $new_comptype_name,
                'is_grandprix' => $new_is_grandprix,
                'is_championship' => $new_is_ch,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('competition_type.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('comptype.delete')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }
        DB::beginTransaction();

        try {
            $post = CompetitionTypes::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => 'Selected competition type has been deleted !', 'intended_url' => route('competition_type.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong.',
            ]);
        }
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('comptype.import')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $request->validate([
            'import_comptype_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new CompetitionTypeImport, $request->file('import_comptype_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('competition_type.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('competition_type.index');
        }
    }
}
