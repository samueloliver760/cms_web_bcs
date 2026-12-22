<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\SpecialAwardImport;
use App\Models\SpecialAwards;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;
use Exception;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Flasher\Toastr\Prime\ToastrInterface;

class SpecialAwardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('special_award.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['award'] = DB::table('awards')
            ->select('*')
            ->orderBy('awards.award_name', 'asc')
            ->get();

        return view('view_award.special_award.index', $data);
    }
    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('special_award.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $special_awards = DB::table('special_awards')
            ->select(
                'special_awards.sa_id',
                'special_awards.sa_winner',
                'competitions.competition_slug',
                'participants.participant_name',
                'awards.award_name',
                'special_awards.created_at',
                'special_awards.updated_at'
            )
            ->leftJoin('participants', 'special_awards.choir', 'participants.participant_id')
            ->join('competitions', 'special_awards.competition_id', 'competitions.competition_id')
            ->join('awards', 'special_awards.award_id', 'awards.award_id');

        if ($request->filter_comp) {
            $special_awards
                ->where('competitions.competition_id', $request->filter_comp);
        }

        if ($request->filter_award) {
            $special_awards
                ->where('awards.award_id', $request->filter_award);
        }

        if ($request->filter_awardee) {
            $special_awards
                ->where('participants.participant_name', 'like', "%{$request->filter_awardee}%")
                ->orWhere('special_awards.sa_winner', 'like', "%{$request->filter_awardee}%");
        }

        return DataTables::of($special_awards)
            ->addColumn(
                'action',
                function ($sa) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('special_award/' . $sa->sa_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $sa->sa_id . '" onclick="deleteSpecialAward($(this));">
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
            ->editColumn('created_at', function ($sa) {
                return $sa->created_at ? with(new Carbon($sa->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($sa) {
                return $sa->updated_at ? with(new Carbon($sa->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('special_award.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['award'] = DB::table('awards')
            ->select('awards.award_id', 'awards.award_name')
            ->orderBy('awards.award_name', 'asc')
            ->get();

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->where('competitions.is_active', true)
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_award.special_award.create', $data);
    }

    public function store(Request $request)
    {
        $lastSA = DB::table('special_awards')
            ->select('special_awards.sa_id')
            ->orderByDesc('special_awards.sa_id')
            ->value('special_awards.sa_id');

        if ($lastSA) {
            $lastNumber = (int) substr($lastSA, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $SAId = 'SA-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'award_list.required' => 'Award name must be choosen !',
                'competition_list.required' => 'Competition name must be choosen !'
            );

            $rules = array(
                'award_list' => ['required'],
                'competition_list' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $award_name = $request->input('award_list');
            $sa_winner = $request->input('sa_winner');
            $competition = $request->input('competition_list');
            $participant = $request->input('participant_list');

            $special_award = SpecialAwards::create([
                'sa_id' => $SAId,
                'sa_winner' => $sa_winner ? $sa_winner : NULL,
                'competition_id' => $competition,
                'choir' => $participant ? $participant : NULL,
                'award_id' => $award_name,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $special_award->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('special_award.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getParticipantSA($competition_id)
    {
        $participants = DB::table('participants')
            ->select('participants.participant_id', 'participants.participant_name')
            ->join('participant_categories', 'participants.participant_id', 'participant_categories.participant_id')
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->where('participant_categories.competition_id', $competition_id)
            ->where('participant_categories.is_active', true)
            ->orderBy('participants.participant_name', 'asc')
            ->distinct()
            ->get();

        return response()->json($participants);
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('special_award.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['special_award'] = SpecialAwards::findOrFail($id);
        $competition_id = $data['special_award']->competition_id;

        $data['award'] = DB::table('awards')
            ->select('awards.award_id', 'awards.award_name')
            ->orderBy('awards.award_name', 'asc')
            ->get();

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['participant'] = DB::table('participants')
            ->select('participants.participant_id', 'participants.participant_name')
            ->join('participant_categories', 'participants.participant_id', 'participant_categories.participant_id')
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->where('competitions.competition_id', $competition_id)
            ->orderBy('participants.participant_name', 'asc')
            ->distinct()
            ->get();

        return view('view_award.special_award.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'award_list.required' => 'Award name must be choosen !'
            );

            $rules = array(
                'award_list' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_award_name = $request->input('award_list');
            $new_sa_winner = $request->input('sa_winner');
            $new_participant = $request->input('participant_list');

            SpecialAwards::findOrFail($id)->update([
                'sa_winner' => $new_sa_winner ? $new_sa_winner : NULL,
                'choir' => $new_participant ? $new_participant : NULL,
                'award_id' => $new_award_name,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('special_award.index')]);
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
        if (!$user || !$user->authorize('special_award.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = SpecialAwards::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('special_award.index')]);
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
        if (!$user || !$user->authorize('special_award.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_special_award_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new SpecialAwardImport, $request->file('import_special_award_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('special_award.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('special_award.index');
        }
    }
}
