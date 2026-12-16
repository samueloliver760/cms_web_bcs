<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\FestivalImport;
use App\Models\Festivals;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Flasher\Toastr\Prime\ToastrInterface;

class FestivalController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('festival.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        return view('view_festival.festival.index');
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('festival.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        return view('view_festival.festival.create');
    }

    public function store(Request $request)
    {
        $lastFestival = DB::table('festivals')
            ->select('festivals.festival_id')
            ->orderByDesc('festivals.festival_id')
            ->value('festivals.festival_id');

        if ($lastFestival) {
            $lastNumber = (int) substr($lastFestival, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $festivalId = 'FV-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'festival_name.required' => 'Festival name must be filled !',
                'festival_name.unique' => 'Inputted data has been existed. Please input another data !',

            );

            $rules = array(
                'festival_name' => ['required', Rule::unique('festivals', 'festival_name')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $festival_name = $request->input('festival_name');
            $festival_desc = $request->input('festival_desc');

            $festival = Festivals::create([
                'festival_id' => $festivalId,
                'festival_name' => $festival_name,
                'festival_desc' => $festival_desc ? $festival_desc : NULL,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $festival->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('festival.index')]);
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
        if (!$user || !$user->authorize('festival.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        $festivals = DB::table('festivals')
            ->select(
                'festivals.festival_id',
                'festivals.festival_name',
                'festivals.festival_desc',
                'festivals.created_at',
                'festivals.updated_at'
            );

        if ($request->filter_festival) {
            $festivals
                ->where('festivals.festival_name', 'like', "%{$request->filter_festival}%");
        }

        return DataTables::of($festivals)
            ->addColumn(
                'action',
                function ($fes) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('festival/' . $fes->festival_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $fes->festival_id . '" onclick="deleteFestival($(this));">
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
            ->editColumn('created_at', function ($fes) {
                return $fes->created_at ? with(new Carbon($fes->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($fes) {
                return $fes->updated_at ? with(new Carbon($fes->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('festival.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        $data['festival'] = Festivals::findOrFail($id);

        return view('view_festival.festival.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'festival_name.required' => 'Festival name must be filled !',
                'festival_name.unique' => 'Inputted data has been existed. Please input another data !',
            );

            $rules = array(
                'festival_name' => ['required', Rule::unique('festivals', 'festival_name')->ignore($id, 'festival_id')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_festival_name = $request->input('festival_name');
            $new_festival_desc = $request->input('festival_desc');

            Festivals::findorFail($id)->update([
                'festival_name' => $new_festival_name,
                'festival_desc' => $new_festival_desc ? $new_festival_desc : NULL,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('festival.index')]);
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
        if (!$user || !$user->authorize('festival.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        DB::beginTransaction();

        try {
            $post = Festivals::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('festival.index')]);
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
        if (!$user || !$user->authorize('festival.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        $request->validate([
            'import_festival_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new FestivalImport, $request->file('import_festival_data'));
            toastr()->success('Data has been import successfully !');

            return redirect()->route('festival.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('festival.index');
        }
    }
}
