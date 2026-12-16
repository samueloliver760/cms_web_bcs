<?php

namespace App\Http\Controllers;

use App\Imports\RoundTypeImport;
use App\Models\RoundTypes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Flasher\Toastr\Prime\ToastrInterface;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class RoundTypeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('roundtype.index')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        return view('view_competition.round_type.index');
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('roundtype.index')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $round_types = DB::table('round_types')
            ->select(
                'round_types.roundtype_id',
                'round_types.roundtype_name',
                'round_types.created_at',
                'round_types.updated_at'
            );

        if ($request->filter_rt) {
            $round_types
                ->where('round_types.roundtype_name', 'like', "%{$request->filter_rt}%");
        }

        return DataTables::of($round_types)
            ->addColumn(
                'action',
                function ($rt) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('round_type/' . $rt->roundtype_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $rt->roundtype_id . '" onclick="deleteRoundType($(this));">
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
            ->editColumn('created_at', function ($rt) {
                return $rt->created_at ? with(new Carbon($rt->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($rt) {
                return $rt->updated_at ? with(new Carbon($rt->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('roundtype.create')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }
        return view('view_competition.round_type.create');
    }

    public function store(Request $request)
    {
        $lastRoundType = DB::table('round_types')
            ->select('round_types.roundtype_id')
            ->orderByDesc('round_types.roundtype_id')
            ->value('round_types.roundtype_id');

        if ($lastRoundType) {
            $lastNumber = (int) substr($lastRoundType, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $roundTypeId = 'RT-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'roundtype_name.required' => 'Round type name must be filled !',
                'roundtype_name.unique' => 'Inputted data has been existed. Please input another data !',
            );

            $rules = array(
                'roundtype_name' => ['required', Rule::unique('round_types', 'roundtype_name')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $roundtype_name = $request->input('roundtype_name');

            $round_types = RoundTypes::create([
                'roundtype_id' => $roundTypeId,
                'roundtype_name' => $roundtype_name,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $round_types->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('round_type.index')]);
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
        if (!$user || !$user->authorize('roundtype.edit')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }
        $data['round_types'] = RoundTypes::findOrFail($id);

        return view('view_competition.round_type.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'roundtype_name.required' => 'Round type name must be filled !',
                'roundtype_name.unique' => 'Inputted data has been existed. Please input another data !',
            );

            $rules = array(
                'roundtype_name' => ['required', Rule::unique('round_types', 'roundtype_name')->ignore($id, 'roundtype_id')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_roundtype_name = $request->input('roundtype_name');

            RoundTypes::findOrFail($id)->update([
                'roundtype_name' => $new_roundtype_name,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('round_type.index')]);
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
        if (!$user || !$user->authorize('roundtype.delete')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }
        DB::beginTransaction();

        try {
            $post = RoundTypes::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('round_type.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('roundtype.import')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $request->validate([
            'import_roundtype_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new RoundTypeImport, $request->file('import_roundtype_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('round_type.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('round_type.index');
        }
    }
}
