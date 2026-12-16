<?php

namespace App\Http\Controllers;

use App\Imports\MedalImport;
use App\Models\Medals;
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

class MedalController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('medal.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        return view('view_score.medal.index');
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('medal.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        return view('view_score.medal.create');
    }

    public function store(Request $request)
    {
        $lastMedal = DB::table('medals')
            ->select('medals.medal_id')
            ->orderByDesc('medals.medal_id')
            ->value('medals.medal_id');

        if ($lastMedal) {
            $lastNumber = (int) substr($lastMedal, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $medalId = 'MD-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'medal_name.required' => 'Medal name must be filled !',
                'score_lower.required' => 'Minimum score must be filled !',
                'score_higher.required' => 'Maximum score must be filled !',
                'score_lower.min' => 'Minimum score must greater or equal than 1.00',
                'score_higher.min' => 'Maximum score must greater or equal than 1.00',
                'score_higher.max' => 'Maximum score must lower or equal than 100.00',
                'score_format.required' => 'Score format must be choosen !',
                'score_lower.decimal' => 'Minimum score must be in 2 decimal point format !',
                'score_higher.decimal' => 'Maximum score must be in 2 decimal point format !',
                'score_higher.gte' => 'Maximum score must greater than minimum score !'

            );

            $rules = array(
                'medal_name' => ['required'],
                'score_lower' => ['required', 'decimal:2', 'min: 1.00'],
                'score_higher' => ['required', 'decimal:2', 'min: 1.00', 'max:100.00', 'gte:score_lower'],
                'score_format' => ['required', 'not_in:0']
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $medal_name = $request->input('medal_name');
            $score_format = $request->input('score_format');
            $score_lower = $request->input('score_lower');
            $score_higher  = $request->input('score_higher');

            $medal = Medals::create([
                'medal_id' => $medalId,
                'medal_name' => $medal_name,
                'score_format' => $score_format,
                'score_lower' => $score_lower,
                'score_higher' => $score_higher,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $medal->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('medal.index')]);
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
        if (!$user || !$user->authorize('medal.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $medals = DB::table('medals')
            ->select(
                'medals.medal_id',
                'medals.medal_name',
                'medals.score_format',
                'medals.score_lower',
                'medals.score_higher',
                'medals.created_at',
                'medals.updated_at'
            );

        if ($request->filter_score) {
            $medals
                ->where('medals.score_format', $request->filter_score);
        }

        return DataTables::query(clone($medals))
            ->addColumn(
                'action',
                function ($medal) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('medal/' . $medal->medal_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $medal->medal_id . '" onclick="deleteMedal($(this));">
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
            ->editColumn('created_at', function ($md) {
                return $md->created_at ? with(new Carbon($md->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($md) {
                return $md->updated_at ? with(new Carbon($md->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('medal.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['medal'] = Medals::findOrFail($id);

        return view('view_score.medal.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'score_lower.required' => 'Minimum score must be filled !',
                'score_higher.required' => 'Maximum score must be filled !',
                'score_lower.min' => 'Minimum score must greater or equal than 1.00',
                'score_higher.min' => 'Maximum score must greater or equal than 1.00',
                'score_higher.max' => 'Maximum score must lower or equal than 100.00',
                'score_lower.decimal' => 'Minimum score must be in 2 decimal point format !',
                'score_higher.decimal' => 'Maximum score must be in 2 decimal point format !',
                'score_higher.gte' => 'Maximum score must greater than minimum score !'
            );

            $rules = array(
                'score_lower' => ['required', 'decimal:2', 'min: 1.00'],
                'score_higher' => ['required', 'decimal:2', 'min: 1.00', 'max:100.00', 'gte:score_lower'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_score_lower = $request->input('score_lower');
            $new_score_higher  = $request->input('score_higher');

            Medals::findOrFail($id)->update([
                'score_lower' => $new_score_lower,
                'score_higher' => $new_score_higher,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('medal.index')]);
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
        if (!$user || !$user->authorize('medal.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = Medals::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('medal.index')]);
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
        if (!$user || !$user->authorize('medal.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_medal_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new MedalImport, $request->file('import_medal_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('medal.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('medal.index');
        }
    }
}
