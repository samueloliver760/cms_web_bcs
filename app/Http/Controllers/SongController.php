<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\SongImport;
use App\Models\Provinces;
use App\Models\Songs;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;
use Flasher\Toastr\Prime\ToastrInterface;

class SongController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('song.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['round_type'] = DB::table('round_types')
            ->select('*')
            ->get();

        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_participant.song.index', $data);
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('song.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $songs = DB::table('songs')
            ->select(
                'songs.song_id',
                'participants.participant_name',
                'round_types.roundtype_name',
                'competitions.competition_slug',
                'participant_categories.register_id',
                'participant_categories.perform_order',
                'participant_categories.competition_id',
                'songs.song1_title',
                'songs.song1_composer',
                'songs.song2_title',
                'songs.song2_composer',
                'songs.created_at',
                'songs.updated_at'
            )
            ->leftJoin('participant_categories', 'songs.parcat_id', 'participant_categories.parcat_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->leftJoin('round_types', 'participant_categories.roundtype_id', 'round_types.roundtype_id')
            ->where('participant_categories.is_active', '=', true);

        if ($request->filter_comp) {
            $songs
                ->where('competitions.competition_id', '=', $request->filter_comp);
        }

        if ($request->filter_comp && $request->filter_roundtype) {
            $songs
                ->where('competitions.competition_id', '=', $request->filter_comp)
                ->where('participant_categories.roundtype_id', $request->filter_roundtype);
        }

        if ($request->filter_registerid) {
            $songs
                ->where('participant_categories.register_id', 'like', "{$request->filter_registerid}%");
        }

        if ($request->filter_song) {
            $songs
                ->where('songs.song1_title', 'like', "%{$request->filter_song}%")
                ->orWhere('songs.song2_title', 'like', "%{$request->filter_song}%");
        }

        return DataTables::of($songs)
            ->addColumn(
                'action',
                function ($song) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('song/' . $song->song_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $song->song_id . '" onclick="deleteSong($(this));">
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
            ->editColumn('created_at', function ($sg) {
                return $sg->created_at ? with(new Carbon($sg->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($sg) {
                return $sg->updated_at ? with(new Carbon($sg->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('song.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->where('competitions.is_finished', '=', false)
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['competition_type'] = DB::table('competition_types')
            ->select('competition_types.comptype_id', 'competition_types.comtype_name')
            ->orderBy('competition_types.comptype_id', 'asc')
            ->get();

        $data['roundtype'] = DB::table('round_types')
            ->select('round_types.roundtype_id', 'round_types.roundtype_name')
            ->orderBy('round_types.roundtype_id', 'asc')
            ->get();

        return view('view_participant.song.create', $data);
    }

    public function store(Request $request)
    {
        $lastSong = DB::table('songs')
            ->select('songs.song_id')
            ->orderByDesc('songs.song_id')
            ->value('songs.song_id');

        $order = explode('-', $lastSong);
        $nextID = (int)$order[1] + 1;
        $songId = 'SO-' . $nextID;

        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition name must be choosen !',
                'comptype_list.required' => 'Competition type must be choosen !',
                'roundtype_list.required' => 'Round type must be choosen !',
                'participant_list.required' => 'Participant name must be choosen !',
            );

            $rules = array(
                'competition_list' => ['required'],
                'comptype_list' => ['required'],
                'roundtype_list' => ['required'],
                'participant_list' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $parcat = $request->input('participant_list');
            $song1title = $request->input('song1_title');
            $song1composer = $request->input('song1_composer');
            $song2title = $request->input('song2_title');
            $song2composer = $request->input('song2_composer');

            $song = Songs::create([
                'song_id' => $songId,
                'parcat_id' => $parcat,
                'song1_title' => $song1title ? $song1title : NULL,
                'song1_composer' => $song1composer ? $song1composer : NULL,
                'song2_title' => $song2title ? $song2title : NULL,
                'song2_composer' => $song2composer ? $song2composer : NULL,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $song->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('song.index')]);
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
        if (!$user || !$user->authorize('song.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['song'] = Songs::findOrFail($id);

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['competition_type'] = DB::table('competition_types')
            ->select('competition_types.comptype_id', 'competition_types.comtype_name')
            ->orderBy('competition_types.comptype_id', 'asc')
            ->get();

        $data['roundtype'] = DB::table('round_types')
            ->select('round_types.roundtype_id', 'round_types.roundtype_name')
            ->orderBy('round_types.roundtype_id', 'asc')
            ->get();

        $data['participant_data'] = DB::table('participant_categories')
            ->select('participant_categories.parcat_id', 'participant_categories.register_id', 'participants.participant_name', 'categories.category_name', 'participant_categories.roundtype_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->join('categories', 'participant_categories.category_id', 'categories.category_id')
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->where('participant_categories.is_active', true)
            ->get();

        // Ambil data untuk kompetisi, tipe kompetisi dan tipe babak karena gak ada direleasi song
        $data['competitionId'] = DB::table('participant_categories')
            ->select('participant_categories.competition_id')
            ->where('participant_categories.parcat_id', $data['song']->parcat_id)
            ->first();

        $data['comptypeId'] = DB::table('participant_categories')
            ->select('participant_categories.comptype_id')
            ->where('participant_categories.parcat_id', $data['song']->parcat_id)
            ->first();

        $data['roundtypeId'] = DB::table('participant_categories')
            ->select('participant_categories.roundtype_id')
            ->where('participant_categories.parcat_id', $data['song']->parcat_id)
            ->first();

        return view('view_participant.song.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $new_song1title = $request->input('song1_title');
            $new_song1composer = $request->input('song1_composer');
            $new_song2title = $request->input('song2_title');
            $new_song2composer = $request->input('song2_composer');

            Songs::findOrFail($id)->update([
                'song1_title' => $new_song1title ? $new_song1title : NULL,
                'song1_composer' => $new_song1composer ? $new_song1composer : NULL,
                'song2_title' => $new_song2title ? $new_song2title : NULL,
                'song2_composer' => $new_song2composer ? $new_song2composer : NULL,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('song.index')]);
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
        if (!$user || !$user->authorize('song.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = Songs::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('song.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getParticipantSong($competition_id, $comptype_id, $roundtype_id)
    {
        $participants = DB::table('participant_categories')
            ->select('participant_categories.register_id', 'participant_categories.parcat_id', 'participants.participant_name', 'categories.category_name', 'participant_categories.roundtype_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->leftJoin('categories', 'participant_categories.category_id', 'categories.category_id')
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->where('participant_categories.competition_id', $competition_id)
            ->where('participant_categories.comptype_id', $comptype_id)
            ->where('participant_categories.roundtype_id', $roundtype_id)
            ->where('participant_categories.is_active', true)
            ->orderBy('participant_categories.register_id', 'asc')
            ->get();


        return response()->json($participants);
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('song.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_song_data' => 'required|mimes:xlsx,xls'
        ]);

        try {
            Excel::import(
                new SongImport,
                $request->file('import_song_data')
            );
            toastr()->success('Data has been import successfully !');
            return redirect()->route('song.index');
        } catch (\Exception $e) {

            toastr()->error($e->getMessage());
            return redirect()->route('song.index');
        }
    }
}
