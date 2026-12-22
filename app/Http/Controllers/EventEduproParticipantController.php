<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\EduproParticipantImport;
use App\Models\EventEduproParticipants;
use App\Models\Juries;
use App\Models\Participants;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class EventEduproParticipantController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('edupropar.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }


        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['edupro'] = DB::table('education_programs')
            ->select('education_programs.edupro_id', 'education_programs.edupro_name')
            ->orderBy('education_programs.edupro_id')
            ->get();

        return view('view_educationprogram.event_edupro_participant.index', $data);
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('edupropar.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $event_edupro_par = DB::table('edupro_participants')
            ->select(
                'edupro_participants.edupropar_id',
                'education_programs.edupro_name',
                'competitions.competition_slug',
                'event_edupros.edupro_date',
                'event_edupros.edupro_time',
                'venues.venue_name',
                'event_edupros.venue_room',
                DB::raw("COALESCE(STRING_AGG(DISTINCT participants.participant_name, ', '), ' ') AS participant_names"),
                DB::raw("COALESCE(STRING_AGG(DISTINCT juries.jury_name, ', '), ' ') AS jury_names"),
                'edupro_participants.created_at',
                'edupro_participants.updated_at'
            )
            ->join('event_edupros', 'edupro_participants.evedupro_id', 'event_edupros.evedupro_id')
            ->join('competitions', 'event_edupros.competition_id', 'competitions.competition_id')
            ->join('education_programs', 'event_edupros.edupro_id', 'education_programs.edupro_id')
            ->join('competition_venues', 'event_edupros.edupro_venue', 'competition_venues.compvenue_id')
            ->join('venues', 'competition_venues.venue_id', 'venues.venue_id')
            ->leftJoin('participants', function ($join) {
                $join->whereRaw(
                    'jsonb_exists(edupro_participants.participant_id, participants.participant_id)'
                );
            })
            ->leftJoin('juries', function ($join) {
                $join->whereRaw(
                    'jsonb_exists(edupro_participants.jury_id, juries.jury_id)'
                );
            })
            ->groupBy(
                'edupro_participants.edupropar_id',
                'education_programs.edupro_name',
                'competitions.competition_slug',
                'event_edupros.edupro_date',
                'event_edupros.edupro_time',
                'venues.venue_name',
                'event_edupros.venue_room',
                'edupro_participants.created_at',
                'edupro_participants.updated_at'
            );

        if ($request->filter_competition) {
            $event_edupro_par
                ->where('competitions.competition_id', $request->filter_competition);
        }

        if ($request->filter_edupro) {
            $event_edupro_par
                ->where('education_programs.edupro_id', $request->filter_edupro);
        }

        if ($request->filter_competition && $request->filter_edupro) {
            $event_edupro_par
                ->where('competitions.competition_id', $request->filter_competition)
                ->where('education_programs.edupro_id', $request->filter_edupro);
        }


        return DataTables::of($event_edupro_par)
            ->addColumn(
                'action',
                function ($eepar) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('event_edupro_participant/' . $eepar->edupropar_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $eepar->edupropar_id . '" onclick="deleteEduProParticipant($(this));">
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
            ->editColumn('created_at', function ($eepar) {
                return $eepar->created_at ? with(new Carbon($eepar->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($eepar) {
                return $eepar->updated_at ? with(new Carbon($eepar->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('edupro_date', function ($eepar) {
                return $eepar->edupro_date ? with(new Carbon($eepar->edupro_date))->translatedFormat('d F Y') : '';
            })
            ->editColumn('edupro_time', function ($eepar) {
                return $eepar->edupro_time ? with(new Carbon($eepar->edupro_time))->translatedFormat('H:i') : '';
            })

            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('edupropar.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->where('competitions.is_active', true)
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_educationprogram.event_edupro_participant.create', $data);
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition must be filled !',
                'edupro_list.required' => 'Education program must be choosen !',
            );

            $rules = array(
                'competition_list' => ['required'],
                'edupro_list' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $edupro_name = $request->input('edupro_list');
            $participants = $request->input('participant_list');
            $juries = $request->input('jury_list');

            $lastEEP = DB::table('edupro_participants')
                ->select('edupro_participants.edupropar_id')
                ->orderByDesc('edupro_participants.edupropar_id')
                ->value('edupro_participants.edupropar_id');

            if ($lastEEP) {
                $lastNumber = (int) substr($lastEEP, 4);
                $nextnumber = $lastNumber + 1;
            } else {
                $nextnumber = 1;
            }

            $eduproParId = 'PP-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

            Log::info($participants);

            $eduProParticipants = EventEduproParticipants::create([
                'edupropar_id' => $eduproParId,
                'participant_id' => $participants,
                'jury_id' =>  $juries,
                'evedupro_id' => $edupro_name,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL
            ]);

            $eduProParticipants->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('event_edupro_participant.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getParticipantEduPro($competition_id)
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

    public function getJuryEduPro($competition_id)
    {
        $juries = DB::table('juries')
            ->select('juries.jury_id', 'juries.jury_name')
            ->join('jury_competitions', 'juries.jury_id', 'jury_competitions.jury_id')
            ->where('jury_competitions.competition_id', $competition_id)
            ->orderBy('juries.jury_name', 'asc')
            ->distinct()
            ->get();

        return response()->json($juries);
    }

    public function getEduPro($competition_id)
    {
        $edupro = DB::table('event_edupros')
            ->select('event_edupros.evedupro_id', 'education_programs.edupro_name', 'event_edupros.edupro_date', 'event_edupros.edupro_time')
            ->join('education_programs', 'event_edupros.edupro_id', 'education_programs.edupro_id')
            ->where('event_edupros.competition_id', $competition_id)
            ->get();

        return response()->json($edupro);
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('edupropar.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['edupro_participant'] = EventEduproParticipants::findOrFail($id);

        $event_edupro = $data['edupro_participant']->evedupro_id;
        $evedupro = $data['edupro_participant']->evedupro_id;

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->join('event_edupros', 'competitions.competition_id', 'event_edupros.competition_id')
            ->where('event_edupros.evedupro_id', '=', $event_edupro)
            ->first();

        $comp = $data['competition']->competition_id;

        $participants = DB::table('participants')
            ->select('participants.participant_id', 'participants.participant_name')
            ->join('participant_categories', 'participants.participant_id', 'participant_categories.participant_id')
            ->orderBy('participants.participant_name', 'asc')
            ->distinct()
            ->get();

        $juries = DB::table('juries')
            ->select('juries.jury_id', 'juries.jury_name')
            ->join('jury_competitions', 'juries.jury_id', 'jury_competitions.jury_id')
            ->where('jury_competitions.competition_id', '=', $comp)
            ->get();

        $data['event_edupro'] = DB::table('education_programs')
            ->select('education_programs.edupro_id', 'education_programs.edupro_name')
            ->join('event_edupros', 'education_programs.edupro_id', 'event_edupros.edupro_id')
            ->where('event_edupros.evedupro_id', '=', $evedupro)
            ->first();

        return view('view_educationprogram.event_edupro_participant.edit', $data, compact('participants', 'juries'));
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $new_participants = $request->input('participant_list');
            $new_juries = $request->input('jury_list');

            EventEduproParticipants::findOrFail($id)->update([
                'participant_id' => $new_participants,
                'jury_id' =>  $new_juries,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('event_edupro_participant.index')]);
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
        if (!$user || !$user->authorize('edupropar.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = EventEduproParticipants::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('event_edupro_participant.index')]);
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
        if (!$user || !$user->authorize('edupropar.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_edupropar_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new EduproParticipantImport, $request->file('import_edupropar_data'));

            toastr()->success('Data has been import successfully !');

            return redirect()->route('event_edupro_participant.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('event_edupro_participant.index');
        }
    }
}
