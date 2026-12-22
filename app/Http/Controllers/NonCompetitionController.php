<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\NonCompetitionImport;
use App\Models\EventFesitvals;
use App\Models\NonCompetitions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Flasher\Toastr\Prime\ToastrInterface;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Exception;

class NonCompetitionController extends Controller
{
    public function index()
    {
        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['festival'] = DB::table('festivals')
            ->select('*')
            ->whereIn('festivals.festival_id', ['FV-0001', 'FV-0003'])
            ->get();

        return view('view_festival.non_competition.index', $data);
    }

    public function create()
    {
        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->where('competitions.is_active', true)
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['participant'] = DB::table('participants')
            ->select('participants.participant_id', 'participants.participant_name')
            ->orderBy('participants.participant_name', 'asc')
            ->get();

        $data['conductor'] = DB::table('conductors')
            ->select('conductors.conductor_id', 'conductors.conductor_name')
            ->orderBy('conductors.conductor_name', 'asc')
            ->get();

        return view('view_festival.non_competition.create', $data);
    }

    public function store(Request $request)
    {
        $lastNP = DB::table('non_competitions')
            ->select('non_competitions.noncompe_id')
            ->orderByDesc('non_competitions.noncompe_id')
            ->value('non_competitions.noncompe_id');

        if ($lastNP) {
            $lastNumber = (int) substr($lastNP, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $noncompeID = 'NP-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition name must be choosen !',
                'festival_list.required' => 'Festival name must be choosen !',
                'participant_list.required' => 'Participant name must be choosen !',
                'order.required' => 'Order must be filled !'
            );

            $rules = array(
                'competition_list' => ['required', 'not_in:0'],
                'festival_list' => ['required', 'not_in:0'],
                'participant_list' => ['required', 'not_in:0'],
                'order' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $festival_list = $request->input('festival_list');
            $participant_list = $request->input('participant_list');
            $conductor_list = $request->input('conductor_list');
            $song1_title = $request->input('song1_title');
            $song1_composer = $request->input('song1_composer');
            $song2_title = $request->input('song2_title');
            $song2_composer = $request->input('song2_composer');
            $order = $request->input('order');
            $is_active = $request->input('is_active');

            $noncompe = NonCompetitions::create([
                'noncompe_id' => $noncompeID,
                'evfestival_id' => $festival_list,
                'participant_id' => $participant_list,
                'conductor_id' => $conductor_list ? $conductor_list : NULL,
                'song1_title' => $song1_title ? $song1_title : NULL,
                'song1_composer' =>  $song1_composer ? $song1_composer : NULL,
                'song2_title' => $song2_title ? $song2_title : NULL,
                'song2_composer' => $song2_composer ? $song2_composer : NULL,
                'order' => $order,
                'is_active' => $is_active,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $noncompe->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('noncompe.index')]);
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
        $data['noncompe'] = NonCompetitions::findOrFail($id);

        $efid = $data['noncompe']->evfestival_id;
        $parid = $data['noncompe']->participant_id;

        $conductorid = $data['noncompe']->conductor_id;

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_slug', 'competition_fullname')
            ->join('event_festivals', 'event_festivals.competition_id', 'competitions.competition_id')
            ->where('event_festivals.evfestival_id', '=', $efid)
            ->first();

        $data['festival'] = DB::table('festivals')
            ->select('festivals.festival_name')
            ->join('event_festivals', 'festivals.festival_id', 'event_festivals.festival_id')
            ->where('event_festivals.evfestival_id', '=', $efid)
            ->first();

        $data['participant'] = DB::table('participants')
            ->select('participants.participant_name')
            ->join('non_competitions', 'participants.participant_id', 'non_competitions.participant_id')
            ->where('non_competitions.participant_id', '=', $parid)
            ->first();

        $data['conductor'] = DB::table('conductors')
            ->select('conductors.conductor_name')
            ->join('non_competitions', 'conductors.conductor_id', 'non_competitions.conductor_id')
            ->where('non_competitions.conductor_id', '=', $conductorid)
            ->first();

        return view('view_festival.non_competition.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'order.required' => 'Order must be filled !'
            );

            $rules = array(
                'order' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_conductor_list = $request->input('conductor_list');
            $new_song1_title = $request->input('song1_title');
            $new_song1_composer = $request->input('song1_composer');
            $new_song2_title = $request->input('song2_title');
            $new_song2_composer = $request->input('song2_composer');
            $new_order = $request->input('order');
            $new_is_active = $request->input('is_active');

            NonCompetitions::findorFail($id)->update([
                'conductor_id' => $new_conductor_list ? $new_conductor_list : NULL,
                'song1_title' => $new_song1_title ? $new_song1_title : NULL,
                'song1_composer' =>  $new_song1_composer ? $new_song1_composer : NULL,
                'song2_title' => $new_song2_title ? $new_song2_title : NULL,
                'song2_composer' => $new_song2_composer ? $new_song2_composer : NULL,
                'order' => $new_order,
                'is_active' => $new_is_active,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('noncompe.index')]);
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
        DB::beginTransaction();

        try {
            $post = NonCompetitions::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('noncompe.index')]);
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
        $noncompe = DB::table('non_competitions')
            ->select(
                'non_competitions.noncompe_id',
                'festivals.festival_name',
                'event_festivals.festival_date',
                'competitions.competition_slug',
                'participants.participant_name',
                'countries.country_name',
                'provinces.province_name',
                'cities.city_name',
                'non_competitions.order',
                'non_competitions.created_at',
                'non_competitions.updated_at',
                'conductors.conductor_name',
                'non_competitions.song1_title',
                'non_competitions.song1_composer',
                'non_competitions.song2_title',
                'non_competitions.song2_composer',
                'non_competitions.is_active'
            )
            ->selectRaw("CASE WHEN cities.province_id IS NULL AND cities.city_id IS NOT NULL AND cities.country_id IS NOT NULL THEN concat(cities.city_name, ' - ', countries.country_name)
                        WHEN cities.province_id IS NULL AND cities.country_id IS NULL AND cities.city_id IS NOT NULL THEN cities.city_name
                        ELSE concat(cities.city_name, ', ' , provinces.province_name, ' - ',countries.country_name) END AS from")
            ->join('event_festivals', 'non_competitions.evfestival_id', 'event_festivals.evfestival_id')
            ->join('festivals', 'event_festivals.festival_id', 'festivals.festival_id')
            ->join('competitions', 'event_festivals.competition_id', 'competitions.competition_id')
            ->join('participants', 'non_competitions.participant_id', 'participants.participant_id')
            ->leftJoin('cities', 'participants.city_id', 'cities.city_id')
            ->leftJoin('provinces', 'cities.province_id', 'provinces.province_id')
            ->leftJoin('countries', 'cities.country_id', 'countries.country_id')
            ->leftJoin('conductors', 'non_competitions.conductor_id', 'conductors.conductor_id');

        if ($request->filter_comp) {
            $noncompe
                ->where('competitions.competition_id', '=', $request->filter_comp);
        }

        if ($request->filter_festival) {
            $noncompe
                ->where('festivals.festival_id', '=', $request->filter_festival);
        }

        if ($request->filter_comp && $request->filter_festival) {
            $noncompe
                ->where('festivals.festival_id', '=', $request->filter_festival)
                ->where('competitions.competition_id', '=', $request->filter_comp);
        }


        return DataTables::of($noncompe)
            ->addColumn(
                'action',
                function ($noncompe) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('noncompe/' . $noncompe->noncompe_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $noncompe->noncompe_id . '" onclick="deleteNC($(this));">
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
            ->editColumn('created_at', function ($nc) {
                return $nc->created_at ? with(new Carbon($nc->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($nc) {
                return $nc->updated_at ? with(new Carbon($nc->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('festival_date', function ($nc) {
                return $nc->festival_date ? with(new Carbon($nc->festival_date))->translatedFormat('d F Y') : '';
            })

            ->make(true);
    }

    public function import(Request $request)
    {
        $request->validate([
            'import_noncompe_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new NonCompetitionImport, $request->file('import_noncompe_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('noncompe.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('noncompe.index');
        }
    }

    public function getFestival($competition_id)
    {
        return EventFesitvals::where('competition_id', $competition_id)
            ->whereIn('festival_id', ['FV-0001', 'FV-0003'])
            ->orderBy('festival_date', 'asc')
            ->get();
    }

    public function moveOrder(Request $request)
    {
        $order = $request->input('noncompe_id');
        $direction = $request->input('direction');

        $currentSlide = NonCompetitions::find($order);
        if (!$currentSlide) {
            return response()->json(['status' => 0, 'message' => 'Slide tidak ditemukan.']);
        }

        $evfestival = $currentSlide->evfestival_id;
        $competition = $currentSlide->competition_id;

        $changedOrder = null;

        if ($direction === 'add') {
            // Ambil perform_order terakhir yang bukan NULL berdasarkan competition_id
            $lastOrder = DB::table('non_competitions')
                ->where('evfestival_id', '=', $evfestival)
                ->whereNotNull('order')
                ->orderBy('order', 'desc')
                ->value('order');

            if (!$lastOrder) {
                $changedOrder = '1';
            } else {
                $changedOrder = $lastOrder + 1;
            }

            Log::info($changedOrder);
        } else {
            // Logika untuk 'up' atau 'down'
            $currentOrderinNum = $currentSlide->order;

            $targetOrder = 0;
            if ($direction === 'up') {
                $targetOrder = $currentOrderinNum - 1;
            } else if ($direction === 'down') {
                $targetOrder = $currentOrderinNum + 1;
            }

            // Validasi agar tidak kurang dari 1
            if ($targetOrder < 1) {
                return response()->json([
                    'status' => 0,
                    'message' => 'The current position is at the end!'
                ]);
            }

            $changedOrder = $targetOrder;
        }

        // Tukar nilai awarding_order menggunakan Database Transaction
        DB::transaction(function () use ($currentSlide, $changedOrder, $evfestival, $direction) {
            $targetSlide = NonCompetitions::where('evfestival_id', $evfestival)
                ->where('order', $changedOrder)
                ->first();

            if ($targetSlide && $direction !== 'add') {
                $targetSlide->order = $currentSlide->order;
                $targetSlide->save();
            }

            $currentSlide->order = $changedOrder;
            $currentSlide->save();
        });

        return response()->json([
            'status' => 1,
            'message' => 'The position has been moved!'
        ]);
    }
}
