<?php

namespace App\Http\Controllers;

use App\Imports\ScoreImport;
use App\Models\Scores;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use PHPUnit\TextUI\XmlConfiguration\SchemaDetectionResult;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Illuminate\Support\Facades\Auth;
use Flasher\Toastr\Prime\ToastrInterface;


class ScoreController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('score.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['comptype'] = DB::table('competition_types')
            ->select('*')
            ->get();

        $data['roundtype'] = DB::table('round_types')
            ->select('*')
            ->where('roundtype_id', '!=', 'RT-0002')
            ->get();

        $data['category'] = DB::table('categories')
            ->select('*')
            ->orderBy('categories.category_id', 'asc')
            ->get();
        return view('view_score.score.index', $data);
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('score.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $scores = DB::table('scores')
            ->select(
                'scores.score_id',
                'competitions.competition_slug',
                'competitions.competition_id',
                'participants.participant_name',
                'participant_categories.register_id',
                'categories.category_name',
                'competition_types.comtype_name',
                'round_types.roundtype_name',
                'scores.final_score',
                'medals.medal_name',
                'scores.is_woc',
                'scores.is_coc',
                'scores.created_at',
                'scores.updated_at'
            )
            ->join('participant_categories', 'scores.parcat_id', 'participant_categories.parcat_id')
            ->leftJoin('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->leftJoin('competition_types', 'participant_categories.comptype_id', 'competition_types.comptype_id')
            ->leftJoin('round_types', 'participant_categories.roundtype_id', 'round_types.roundtype_id')
            ->leftJoin('categories', 'participant_categories.category_id', 'categories.category_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->join('medals', 'scores.medal_id', 'medals.medal_id');

        if ($request->filter_comp) {
            $scores
                ->where('competitions.competition_id', $request->filter_comp);
        }

        if ($request->filter_comp && $request->filter_category) {
            $scores
                ->where('competitions.competition_id', $request->filter_comp)
                ->where('categories.category_id', $request->filter_category);
        }

        if ($request->filter_comp && $request->filter_comptype) {
            $scores
                ->where('competitions.competition_id', $request->filter_comp)
                ->where('competition_types.comptype_id', $request->filter_comptype);
        }

        if ($request->filter_comp && $request->filter_roundtype) {
            $scores
                ->where('competitions.competition_id', $request->filter_comp)
                ->where('round_types.roundtype_id', $request->filter_roundtype);
        }

        if ($request->filter_comp && $request->filter_comptype && $request->filter_roundtype) {
            $scores
                ->where('competitions.competition_id', $request->filter_comp)
                ->where('competition_types.comptype_id', $request->filter_comptype)
                ->where('round_types.roundtype_id', $request->filter_roundtype);
        }

        if ($request->filter_comp && $request->filter_comptype && $request->filter_roundtype && $request->filter_category) {
            $scores
                ->where('competitions.competition_id', $request->filter_comp)
                ->where('competition_types.comptype_id', $request->filter_comptype)
                ->where('round_types.roundtype_id', $request->filter_roundtype)
                ->where('categories.category_id', $request->filter_category);
        }

        if ($request->filter_comp && $request->filter_medal) {
            if ($request->filter_medal == "Gold") {
                $scores
                    ->where('competitions.competition_id', $request->filter_comp)
                    ->where('medals.medal_name', 'like', "%{$request->filter_medal}%");
            }

            if ($request->filter_medal == "Silver") {
                $scores
                    ->where('competitions.competition_id', $request->filter_comp)
                    ->where('medals.medal_name', 'like', "%{$request->filter_medal}%");
            }

            if ($request->filter_medal == "Bronze") {
                $scores
                    ->where('competitions.competition_id', $request->filter_comp)
                    ->where('medals.medal_name', 'like', "%{$request->filter_medal}%");
            }
        }

        if ($request->filter_comp && $request->filter_medal && $request->filter_category) {
            if ($request->filter_medal == "Gold") {
                $scores
                    ->where('categories.category_id', $request->filter_category)
                    ->where('competitions.competition_id', $request->filter_comp)
                    ->where('medals.medal_name', 'like', "%{$request->filter_medal}%");
            }

            if ($request->filter_medal == "Silver") {
                $scores
                    ->where('categories.category_id', $request->filter_category)
                    ->where('competitions.competition_id', $request->filter_comp)
                    ->where('medals.medal_name', 'like', "%{$request->filter_medal}%");
            }

            if ($request->filter_medal == "Bronze") {
                $scores
                    ->where('categories.category_id', $request->filter_category)
                    ->where('competitions.competition_id', $request->filter_comp)
                    ->where('medals.medal_name', 'like', "%{$request->filter_medal}%");
            }
        }

        if ($request->filter_comp && $request->filter_medal && $request->filter_category && $request->filter_roundtype) {
            if ($request->filter_medal == "Gold") {
                $scores
                    ->where('categories.category_id', $request->filter_category)
                    ->where('round_types.roundtype_id', $request->filter_roundtype)
                    ->where('competitions.competition_id', $request->filter_comp)
                    ->where('medals.medal_name', 'like', "%{$request->filter_medal}%");
            }

            if ($request->filter_medal == "Silver") {
                $scores
                    ->where('categories.category_id', $request->filter_category)
                    ->where('round_types.roundtype_id', $request->filter_roundtype)
                    ->where('competitions.competition_id', $request->filter_comp)
                    ->where('medals.medal_name', 'like', "%{$request->filter_medal}%");
            }

            if ($request->filter_medal == "Bronze") {
                $scores
                    ->where('categories.category_id', $request->filter_category)
                    ->where('round_types.roundtype_id', $request->filter_roundtype)
                    ->where('competitions.competition_id', $request->filter_comp)
                    ->where('medals.medal_name', 'like', "%{$request->filter_medal}%");
            }
        }

        if ($request->filter_comp && $request->filter_medal && $request->filter_category && $request->filter_roundtype && $request->filter_category) {
            if ($request->filter_medal == "Gold") {
                $scores
                    ->where('categories.category_id', $request->filter_category)
                    ->where('round_types.roundtype_id', $request->filter_roundtype)
                    ->where('competitions.competition_id', $request->filter_comp)
                    ->where('medals.medal_name', 'like', "%{$request->filter_medal}%")
                    ->where('categories.category_id', $request->filter_category);
            }

            if ($request->filter_medal == "Silver") {
                $scores
                    ->where('categories.category_id', $request->filter_category)
                    ->where('round_types.roundtype_id', $request->filter_roundtype)
                    ->where('competitions.competition_id', $request->filter_comp)
                    ->where('medals.medal_name', 'like', "%{$request->filter_medal}%")
                    ->where('categories.category_id', $request->filter_category);
            }

            if ($request->filter_medal == "Bronze") {
                $scores
                    ->where('categories.category_id', $request->filter_category)
                    ->where('round_types.roundtype_id', $request->filter_roundtype)
                    ->where('competitions.competition_id', $request->filter_comp)
                    ->where('medals.medal_name', 'like', "%{$request->filter_medal}%")
                    ->where('categories.category_id', $request->filter_category);
            }
        }

        return DataTables::of($scores)
            ->addColumn(
                'action',
                function ($score) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('score/' . $score->score_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $score->score_id . '" onclick="deleteScore($(this));">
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
            ->editColumn('created_at', function ($cty) {
                return $cty->created_at ? with(new Carbon($cty->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($cty) {
                return $cty->updated_at ? with(new Carbon($cty->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('score.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->orderBy('competitions.competition_start', 'asc')
            ->where('competitions.is_active', true)
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->get();

        return view('view_score.score.create', $data);
    }

    public function store(Request $request)
    {
        $lastScore = DB::table('scores')
            ->select('scores.score_id')
            ->orderByDesc('scores.score_id')
            ->value('scores.score_id');

        if ($lastScore) {
            $lastNumber = (int) substr($lastScore, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $scoreId = 'SC-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition name must be choosen !',
                'parcat_list.required' => 'Participant name must be choosen !',
                'final_score.required' => 'Final score must be filled !',
                'final_score.decimal' => 'Final score must be in 2 decimal point format !',
                'medal_list.required' => 'Medal name must be filled !',
                'final_score.min' => 'Final score must be more or equal than 1.00 !',
                'final_score.max' => 'Final score must be less or equal than 100.00',
            );

            $rules = array(
                'competition_list' => ['required', 'not_in:0'],
                'parcat_list' => ['required', 'not_in:0'],
                'final_score' => ['required', 'decimal:2', 'min: 1.00', 'max:100.00'],
                'medal_list' => ['required', 'not_in:0']
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $parcat = $request->input('parcat_list');
            $final_score = number_format((float)$request->input('final_score'), 2, '.', '');
            $medal = $request->input('medal_list');
            $is_woc = $request->input('is_woc');
            $is_coc = $request->input('is_coc');

            $scores = Scores::create([
                'score_id' => $scoreId,
                'parcat_id' => $parcat,
                'final_score' => $final_score,
                'medal_id' => $medal,
                'is_woc' =>  $is_woc ? $is_woc : NULL,
                'is_coc' => $is_coc ? $is_coc : NULL,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $scores->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('score.index')]);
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
        if (!$user || !$user->authorize('score.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['score'] = Scores::findOrFail($id);

        $parcat_participant = $data['score']->parcat_id;

        $medal_format = DB::table('medals')
            ->select('medals.score_format')
            ->where('medals.medal_id', '=', $data['score']->medal_id)
            ->first();

        $competitionID = DB::table('participant_categories')
            ->select(
                'competitions.competition_id'
            )
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->where('participant_categories.parcat_id', $parcat_participant)
            ->first();

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->where('competitions.competition_id', $competitionID->competition_id)
            ->get();

        $data['participants'] = DB::table('participant_categories')
            ->select(
                'participant_categories.parcat_id',
                'participant_categories.register_id',
                'participants.participant_name',
                'categories.category_name',
                'participant_categories.roundtype_id',
                'round_types.roundtype_name'
            )
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->join('categories', 'participant_categories.category_id', 'categories.category_id')
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->join('round_types', 'participant_categories.roundtype_id', 'round_types.roundtype_id')
            ->where('participant_categories.competition_id', $competitionID->competition_id)
            ->where('participant_categories.is_active', true)
            ->orderBy('participant_categories.roundtype_id', 'asc')
            ->orderBy('participant_categories.comptype_id', 'asc')
            ->orderBy('participant_categories.register_id', 'asc')
            ->get();

        $data['medal'] = DB::table('medals')
            ->select('medals.medal_id', 'medals.medal_name', 'medals.score_lower', 'medals.score_higher')
            ->where('medals.score_format', '=', $medal_format->score_format)
            ->orderBy('medals.score_lower', 'asc')
            ->get();

        return view('view_score.score.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'parcat_list.required' => 'Participant name must be choosen !',
                'final_score.required' => 'Final score must be filled !',
                'final_score.decimal' => 'Final score must be in 2 decimal point format !',
                'medal_list.required' => 'Medal name must be filled !',
                'final_score.min' => 'Final score must be more or equal than 1.00 !',
                'final_score.max' => 'Final score must be less or equal than 100.00',
            );

            $rules = array(
                'parcat_list' => ['required', 'not_in:0'],
                'final_score' => ['required', 'decimal:2', 'min: 1.00', 'max:100.00'],
                'medal_list' => ['required', 'not_in:0']
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_parcat = $request->input('parcat_list');
            $new_final_score = number_format((float)$request->input('final_score'), 2, '.', '');
            $new_medal = $request->input('medal_list');
            $new_is_woc = $request->input('is_woc');
            $new_is_coc = $request->input('is_coc');

            Scores::findOrFail($id)->update([
                'parcat_id' => $new_parcat,
                'final_score' => $new_final_score,
                'medal_id' => $new_medal,
                'is_woc' =>  $new_is_woc ? $new_is_woc : NULL,
                'is_coc' => $new_is_coc ? $new_is_coc : NULL,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('score.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getParticipant($competition_id)
    {
        $participants = DB::table('participant_categories')
            ->select('participant_categories.parcat_id', 'participant_categories.register_id', 'participants.participant_name', 'categories.category_name', 'participant_categories.roundtype_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->join('categories', 'participant_categories.category_id', 'categories.category_id')
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->where('participant_categories.competition_id', $competition_id)
            ->where('participant_categories.is_active', true)
            ->orderBy('participant_categories.roundtype_id', 'asc')
            ->orderBy('participant_categories.comptype_id', 'asc')
            ->orderBy('participant_categories.register_id', 'asc')
            ->get();

        return response()->json($participants);
    }

    public function getMedal($scoreformat)
    {
        $score = DB::table('medals')
            ->select('medals.medal_id', 'medals.score_format', 'medals.medal_name', 'medals.score_higher', 'medals.score_lower')
            ->where('medals.score_format', $scoreformat)
            ->orderBy('medals.score_lower', 'asc')
            ->get();

        return response()->json($score);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('score.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = Scores::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('score.index')]);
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
        if (!$user || !$user->authorize('score.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_score_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new ScoreImport, $request->file('import_score_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('score.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('score.index');
        }
    }
}
