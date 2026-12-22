<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\JuryCompetitionImport;
use App\Models\JuryCompetitions;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use Flasher\Toastr\Prime\ToastrInterface;
use Illuminate\Support\Facades\Auth;

class JuryCompetitionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('jury_competition.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->where('competitions.competition_id', '!=', 'CP-0011')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_jury.jury_competition.index', $data);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('jury_competition.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['jury'] = DB::table('juries')
            ->select('juries.jury_id', 'juries.jury_name')
            ->orderBy('juries.jury_name', 'asc')
            ->get();

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->where('competitions.is_active', true)
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_jury.jury_competition.create', $data);
    }

    public function store(Request $request)
    {
        $messages = array(
            'jury_list.required' => 'Jury name must be filled !',
            'competition_list.required' => 'Competition name must be filled !',
        );

        $rules = array(
            'jury_list' => ['required', 'not_in:0'],
            'competition_list' => ['required', 'not_in:0'],
        );

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
        }

        $juryIds = array_values(array_unique(array_filter(
            $request->array('jury_list'),
            fn($id) => $id !== null && $id !== ''
        )));

        try {
            DB::beginTransaction();

            $competition_name = $request->input('competition_list');
            $is_active = $request->input('is_active');

            DB::transaction(function () use ($juryIds, $competition_name, $is_active) {
                foreach ($juryIds as $jrn) {
                    $lastJuryComp = DB::table('jury_competitions')
                        ->select('jury_competitions.jury_comp_id')
                        ->orderByDesc('jury_competitions.jury_comp_id')
                        ->value('jury_competitions.jury_comp_id');
                    if ($lastJuryComp) {
                        $lastNumber = (int) substr($lastJuryComp, 4);
                        $nextnumber = $lastNumber + 1;
                    } else {
                        $nextnumber = 1;
                    }
                    $juryCompId = 'JC-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);
                    $jc = JuryCompetitions::create([
                        'jury_comp_id' => $juryCompId,
                        'jury_id' => $jrn,
                        'competition_id' => $competition_name,
                        'is_active' => $is_active,
                        'created_at' => Carbon::now('Asia/Jakarta'),
                        'updated_at' => NULL
                    ]);

                    $jc->save();
                    DB::commit();
                }
            });


            return response()->json(['status' => 1, 'intended_url' => route('jury_competition.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('jury_competition.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['jurycomp'] = JuryCompetitions::findOrFail($id);

        $data['jury'] = DB::table('juries')
            ->select('juries.jury_id', 'juries.jury_name')
            ->orderBy('juries.jury_name', 'asc')
            ->get();

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->orderBy('competitions.competition_fullname', 'asc')
            ->get();

        return view('view_jury.jury_competition.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'jury_list.required' => 'Jury name must be filled !',
                'competition_list.required' => 'Competition name must be filled !',
            );

            $rules = array(
                'jury_list' => ['required', 'not_in:0'],
                'competition_list' => ['required', 'not_in:0'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_jury_name = $request->input('jury_list');
            $new_competition_name = $request->input('competition_list');
            $new_is_active = $request->input('is_active');

            JuryCompetitions::findOrFail($id)->update([
                'jury_id' => $new_jury_name,
                'competition_id' => $new_competition_name,
                'is_active' => $new_is_active,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('jury_competition.index')]);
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
        if (!$user || !$user->authorize('jury_competition.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = JuryCompetitions::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('jury_competition.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('jury_competition.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $jury_competitions = DB::table('jury_competitions')
            ->select(
                'jury_competitions.jury_comp_id',
                'juries.jury_name',
                'competitions.competition_slug',
                'jury_competitions.is_active',
                'jury_competitions.created_at',
                'jury_competitions.updated_at'
            )
            ->join('juries', 'jury_competitions.jury_id', 'juries.jury_id')
            ->join('competitions', 'jury_competitions.competition_id', 'competitions.competition_id');

        if ($request->filter_comp) {
            $jury_competitions
                ->where('competitions.competition_id', $request->filter_comp);
        }

        if ($request->filter_jury) {
            $jury_competitions
                ->where('juries.jury_name', 'like', "%{$request->filter_jury}%");
        }

        return DataTables::of($jury_competitions)
            ->addColumn(
                'action',
                function ($jrc) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('jury_competition/' . $jrc->jury_comp_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . " Edit" . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $jrc->jury_comp_id . '" onclick="deleteJuryComp($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . " Delete" . '
                                </a>
                            </li>
                            ';
                    $buttons .= '<ul>
                            </div>
                        </div>';

                    return $buttons;
                }
            )
            ->editColumn('created_at', function ($jrc) {
                return $jrc->created_at ? with(new Carbon($jrc->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($jrc) {
                return $jrc->updated_at ? with(new Carbon($jrc->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('jury_competition.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_jury_competition_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new JuryCompetitionImport, $request->file('import_jury_competition_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('jury_competition.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('jury_competition.index');
        }
    }
}
