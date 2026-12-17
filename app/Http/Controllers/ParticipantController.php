<?php

namespace App\Http\Controllers;

use App\Imports\ParticipantImport;
use App\Models\Participants;
use App\Models\Provinces;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Monolog\Logger;
use Yajra\DataTables\Facades\DataTables;
use Flasher\Toastr\Prime\ToastrInterface;
use Illuminate\Support\Facades\Auth;

class ParticipantController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('participant.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        return view('view_participant.participant.index');
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('participant.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $participants = DB::table('participants')
            ->select(
                'participants.participant_id',
                'participants.participant_name',
                'cities.city_name',
                'provinces.province_name',
                'countries.country_name',
                'participants.created_at',
                'participants.updated_at'
            )
            ->leftJoin('cities', 'participants.city_id', 'cities.city_id')
            ->leftJoin('provinces', 'cities.province_id', 'provinces.province_id')
            ->leftJoin('countries', 'cities.country_id', 'countries.country_id');

        if ($request->filter_participant) {
            $participants
                ->where('participants.participant_name', 'like', "%{$request->filter_participant}%");
        }

        if ($request->filter_from) {
            $participants
                ->where('cities.city_name', 'like', "%{$request->filter_from}%")
                ->orWhere('provinces.province_name', 'like', "%{$request->filter_from}%")
                ->orWhere('countries.country_name', 'like', "%{$request->filter_from}%");
        }

        return DataTables::of($participants)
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
                                <a href="' . url('participant/' . $pt->participant_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $pt->participant_id . '" onclick="deleteParticipant($(this));">
                                    <i class="fa fa-trash"></i>&nbsp; ' . 'Delete' . '
                                </a>
                            </li>
                            <li>
                                <a href="' . url('participant/' . $pt->participant_id . '/history') . '">
                                    <i class="fa fa-history "></i>&nbsp; ' . ' History' . '
                                </a>
                            </li>                            
                            ';
                    $buttons .= '<ul>
                            </div>
                        </div>';

                    return $buttons;
                }
            )
            ->editColumn('created_at', function ($pt) {
                return $pt->created_at ? with(new Carbon($pt->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($pt) {
                return $pt->updated_at ? with(new Carbon($pt->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('participant.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['city'] = DB::table('cities')
            ->select('cities.city_id', 'cities.city_name', 'provinces.province_name', 'countries.country_name')
            ->leftJoin('provinces', 'cities.province_id', 'provinces.province_id')
            ->leftJoin('countries', 'cities.country_id', 'countries.country_id')
            ->orderBy('cities.city_name', 'asc')
            ->get();

        return view('view_participant.participant.create', $data);
    }

    public function store(Request $request)
    {
        $lastParticipant = DB::table('participants')
            ->select('participants.participant_id')
            ->orderByDesc('participants.participant_id')
            ->value('participants.participant_id');

        if ($lastParticipant) {
            $lastNumber = (int) substr($lastParticipant, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $participantId = 'PT-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'participant_name.required' => 'Participant name must be filled !',
                'participant_name.unique' => 'Inputted data has been existed. Please input another data !',
                'city_list.required' => 'City name must be choosen !'
            );

            $rules = array(
                'participant_name' => ['required', Rule::unique('participants', 'participant_name')],
                'city_list' => ['required']
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $participant_name = $request->input('participant_name');
            $city_id = $request->input('city_list');

            $participant = Participants::create([
                'participant_id' => $participantId,
                'participant_name' => $participant_name,
                'city_id' => $city_id ? $city_id : NULL,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $participant->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('participant.index')]);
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
        if (!$user || !$user->authorize('participant.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['participant'] = Participants::findOrFail($id);

        $data['city'] = DB::table('cities')
            ->select('cities.city_id', 'cities.city_name', 'provinces.province_name', 'countries.country_name')
            ->leftJoin('provinces', 'cities.province_id', 'provinces.province_id')
            ->leftJoin('countries', 'cities.country_id', 'countries.country_id')
            ->orderBy('cities.city_name', 'asc')
            ->get();

        return view('view_participant.participant.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'participant_name.required' => 'Participant name must be filled !',
                'participant_name.unique' => 'Inputted data has been existed. Please input another data !',
                'city_list.required' => 'City name must be choosen !'
            );

            $rules = array(
                'participant_name' => ['required', 'max:256', Rule::unique('participants', 'participant_name')->ignore($id, 'participant_id')],
                'city_list' => ['required', 'not_in:0'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_participant_name = $request->input('participant_name');
            $new_city_name = $request->input('city_list');

            Participants::findOrFail($id)->update([
                'participant_name' => $new_participant_name,
                'city_id' => $new_city_name,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('participant.index')]);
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
        if (!$user || !$user->authorize('participant.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = Participants::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('participant.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function history($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('participant.history')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['participant'] = Participants::findOrFail($id);

        return view('view_participant.participant.history', $data);
    }

    public function datatableHistory($participant_id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('participant.history')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $historylist = DB::table('participants')
            ->select(
                'participants.participant_id',
                'participants.participant_name',
                'competition_types.comtype_name',
                'round_types.roundtype_name',
                'round_types.roundtype_id',
                'competitions.competition_fullname',
                'competitions.competition_slug',
                'categories.category_name',
                'scores.final_score',
                'scores.is_woc',
                'participant_categories.is_to_grandprix',
                'participant_categories.is_to_championship',
                'scores.is_coc',
                'participant_categories.is_gp_winner',
                'medals.medal_name',
                'songs.song1_title',
                'songs.song1_composer',
                'songs.song2_title',
                'songs.song2_composer',
                'participant_categories.is_active'

            )
            ->selectRaw("CASE WHEN c1.conductor_name IS NOT NULL AND c2.conductor_name IS NOT NULL THEN CONCAT(c1.conductor_name, ' / ', c2.conductor_name)
                         WHEN c1.conductor_name IS NOT NULL AND c2.conductor_name IS NULL THEN c1.conductor_name 
                        ELSE NULL END AS conductor")
            ->leftJoin('participant_categories', 'participants.participant_id', 'participant_categories.participant_id')
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->leftJoin('categories', 'participant_categories.category_id', 'categories.category_id')
            ->leftJoin('round_types', 'participant_categories.roundtype_id', 'round_types.roundtype_id')
            ->leftJoin('conductors as c1', 'participant_categories.conductor_id', 'c1.conductor_id')
            ->leftJoin('conductors as c2', 'participant_categories.conductor_sub', 'c2.conductor_id')
            ->leftJoin('songs', 'participant_categories.parcat_id', 'songs.parcat_id')
            ->join('competition_types', 'participant_categories.comptype_id', 'competition_types.comptype_id')
            ->leftJoin('scores', 'participant_categories.parcat_id', 'scores.parcat_id')
            ->leftJoin('medals', 'scores.medal_id', 'medals.medal_id')
            ->where('participants.participant_id', '=', $participant_id)
            ->where('competitions.is_active', '=', false)
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return DataTables::of($historylist)
            ->make(true);
    }

    public function datatableSA($participant_id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('participant.history')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $saList = DB::table('special_awards')
            ->select(
                'competitions.competition_fullname',
                'awards.award_name',
                'special_awards.sa_winner'
            )
            ->join('awards', 'special_awards.award_id', 'awards.award_id')
            ->join('competitions', 'special_awards.competition_id', 'competitions.competition_id')
            ->where('special_awards.choir', '=', $participant_id)
            ->get();

        return DataTables::of($saList)
            ->make(true);
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('participant.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_participant_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new ParticipantImport, $request->file('import_participant_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('participant.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('participant.index');
        }
    }
}
