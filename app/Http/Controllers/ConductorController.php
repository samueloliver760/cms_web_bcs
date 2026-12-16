<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Conductors;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ConductorImport;
use Illuminate\Support\Facades\Auth;
use Flasher\Toastr\Prime\ToastrInterface;

class ConductorController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('conductor.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        return view('view_participant.conductor.index');
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('conductor.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        return view('view_participant.conductor.create');
    }

    public function store(Request $request)
    {
        $lastConductor = DB::table('conductors')
            ->select('conductors.conductor_id')
            ->orderByDesc('conductors.conductor_id')
            ->value('conductors.conductor_id');

        if ($lastConductor) {
            $lastNumber = (int) substr($lastConductor, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $conductorId = 'CD-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'conductor_name.required' => 'Conductor name must be filled !',
                'conductor_name.unique' => 'Inputted data has been existed. Please input another data !',
            );

            $rules = array(
                'conductor_name' => ['required', Rule::unique('conductors', 'conductor_name')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $conductor_name = $request->input('conductor_name');

            $conductor = Conductors::create([
                'conductor_id' => $conductorId,
                'conductor_name' => $conductor_name,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $conductor->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('conductor.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('conductor.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        $conductors = DB::table('conductors')
            ->select('*');

        if ($request->filter_conductor) {
            $conductors
                ->where('conductors.conductor_name', 'like', "%{$request->filter_conductor}%");
        }

        return DataTables::of($conductors)
            ->addColumn(
                'action',
                function ($pt) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('conductor/' . $pt->conductor_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; Edit
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $pt->conductor_id . '" onclick="deleteConductor($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; Delete
                                </a>
                            </li>
                            ';
                    $buttons .= '<ul>
                            </div>
                        </div>';

                    return $buttons;
                }
            )
            ->editColumn('created_at', function ($cd) {
                return $cd->created_at ? with(new Carbon($cd->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($cd) {
                return $cd->updated_at ? with(new Carbon($cd->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('conductor.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        $data['conductor'] = Conductors::findOrFail($id);

        return view('view_participant.conductor.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'conductor_name.required' => 'Conductor name must be filled !',
                'conductor_name.unique' => 'Inputted data has been existed. Please input another data !',
            );

            $rules = array(
                'conductor_name' => ['required', Rule::unique('conductors', 'conductor_name')->ignore($id, 'conductor_id')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_conductor_name = $request->input('conductor_name');

            Conductors::findOrFail($id)->update([
                'conductor_name' => $new_conductor_name,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('conductor.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('conductor.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        DB::beginTransaction();

        try {
            $post = Conductors::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('conductor.index')]);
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
        if (!$user || !$user->authorize('conductor.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        $request->validate([
            'import_conductor_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new ConductorImport, $request->file('import_conductor_data'));
            toastr()->success('Data has been import successfully !');

            return redirect()->route('conductor.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('conductor.index');
        }
    }
}
