<?php

namespace App\Http\Controllers;

use App\Imports\AwardImport;
use App\Models\Awards;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Flasher\Toastr\Prime\ToastrInterface;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class AwardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('award.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        return view('view_award.award.index');
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('award.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $awards = DB::table('awards')
            ->select(
                'awards.award_id',
                'awards.award_name',
                'awards.created_at',
                'awards.updated_at'
            );

        if ($request->filter_award) {
            $awards
                ->where('awards.award_name', 'like', "%{$request->filter_award}%");
        }

        return DataTables::of($awards)
            ->addColumn(
                'action',
                function ($aw) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('award/' . $aw->award_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp Edit Data
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $aw->award_id . '" onclick="deleteAward($(this));">
                                    <i class="fa fa-trash"></i>&nbsp Delete Data
                                </a>
                            </li>
                            ';
                    $buttons .= '<ul>
                            </div>
                        </div>';

                    return $buttons;
                }
            )
            ->editColumn('created_at', function ($aw) {
                return $aw->created_at ? with(new Carbon($aw->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($aw) {
                return $aw->updated_at ? with(new Carbon($aw->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('award.create')) {
            toastr()->info('You do not have access to this feature !');

            return redirect()->back();
        }

        return view('view_award.award.create');
    }

    public function store(Request $request)
    {
        $lastAward = DB::table('awards')
            ->select('awards.award_id')
            ->orderByDesc('awards.award_id')
            ->value('awards.award_id');

        if ($lastAward) {
            $lastNumber = (int) substr($lastAward, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $awardId = 'AW-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'award_name.required' => 'Award name must be filled !',
                'award_name.unique' => 'Inputted data has been existed. Please input another data !'

            );

            $rules = array(
                'award_name' => ['required', Rule::unique('awards', 'award_name')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $award_name = $request->input('award_name');

            $award = Awards::create([
                'award_id' => $awardId,
                'award_name' => $award_name,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $award->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('award.index')]);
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
        if (!$user || !$user->authorize('award.edit')) {
            toastr()->info('You do not have access to this feature !');

            return redirect()->back();
        }
        $data['award'] = Awards::findOrFail($id);

        return view('view_award.award.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'award_name.required' => 'Award name must be filled !',
                'award_name.unique' => 'Inputted data has been existed. Please input another data !'
            );

            $rules = array(
                'award_name' => ['required', Rule::unique('awards', 'award_name')->ignore($id, 'award_id')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_award_name = $request->input('award_name');

            Awards::findOrFail($id)->update([
                'award_name' => $new_award_name,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('award.index')]);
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
        if (!$user || !$user->authorize('award.delete')) {
            toastr()->info('You do not have access to this feature !');

            return redirect()->back();
        }
        DB::beginTransaction();

        try {
            $post = Awards::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => 'Selected award data has been deleted !', 'intended_url' => route('award.index')]);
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
        if (!$user || !$user->authorize('award.import')) {
            toastr()->info('You do not have access to this feature !');

            return redirect()->back();
        }

        $request->validate([
            'import_award_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new AwardImport, $request->file('import_award_data'));
            toastr()->success('Data has been import successfully !');

            return redirect()->route('award.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('award.index');
        }
    }
}
