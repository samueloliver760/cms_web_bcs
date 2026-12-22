<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\EventFestivalImport;
use App\Models\EventFesitvals;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Flasher\Toastr\Prime\ToastrInterface;
use Illuminate\Support\Facades\Auth;

class EventFestivalController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('evfestival.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['festival'] = DB::table('festivals')
            ->select('festivals.festival_id', 'festivals.festival_name')
            ->orderBy('festivals.festival_id')
            ->get();

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_festival.event_festival.index', $data);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('evfestival.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }


        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->where('competitions.is_active', true)
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['festival'] = DB::table('festivals')
            ->select('festivals.festival_id', 'festivals.festival_name')
            ->get();

        return view('view_festival.event_festival.create', $data);
    }

    public function store(Request $request)
    {
        $lastEF = DB::table('event_festivals')
            ->select('event_festivals.evfestival_id')
            ->orderByDesc('event_festivals.evfestival_id')
            ->value('event_festivals.evfestival_id');

        if ($lastEF) {
            $lastNumber = (int) substr($lastEF, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $efId = 'EF-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition name must be choosen !',
                'festival_list.required' => 'Festival name must be filled !',
                'is_active.required' => 'Is Active must be choosen !',
                'festival_time.required' => 'Festival time must be filled !',
                'festival_date.required' => 'Festival date must be filled !',
            );

            $rules = array(
                'competition_list' => ['required', 'not_in:0'],
                'festival_list' => ['required', 'not_in:0'],
                'is_active' => ['required', 'not_in:0'],
                'festival_time' => ['required'],
                'festival_date' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $competition_name = $request->input('competition_list');
            $festival_name = $request->input('festival_list');
            $festival_date = $request->input('festival_date');
            $festival_time = $request->input('festival_time');
            $evfestival_desc = $request->input('festival_desc');
            $festival_venue = $request->input('venue_list');
            $venue_room = $request->input('venue_room');
            $is_active = $request->input('is_active');

            $event_festival = EventFesitvals::create([
                'evfestival_id' => $efId,
                'competition_id' => $competition_name,
                'festival_id' => $festival_name,
                'festival_date' => Carbon::createFromFormat('d/m/Y', $festival_date)->format('Y-m-d'),
                'festival_time' => $festival_time,
                'evfestival_desc' => $evfestival_desc ? $evfestival_desc : NULL,
                'festival_venue' => $festival_venue,
                'venue_room' => $venue_room ? $venue_room : NULL,
                'is_active' => $is_active,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL
            ]);

            $event_festival->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('event_festival.index')]);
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
        if (!$user || !$user->authorize('evfestival.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['event_festival'] = EventFesitvals::findOrFail($id);

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->get();

        $data['festival'] = DB::table('festivals')
            ->select('festivals.festival_id', 'festivals.festival_name')
            ->get();

        $data['venue'] = DB::table('competition_venues')
            ->select('competition_venues.compvenue_id', 'venues.venue_name')
            ->join('venues', 'competition_venues.venue_id', '=', 'venues.venue_id')
            ->distinct()
            ->get();

        return view('view_festival.event_festival.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'festival_time.required' => 'Festival time must be filled !',
                'festival_date.required' => 'Festival date must be filled !',
                'venue_list.required' => 'Venue name must be choosen !',
            );

            $rules = array(
                'festival_time' => ['required'],
                'festival_date' => ['required'],
                'venue_list' => ['required', 'not_in:0'],
            );


            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_festival_date = $request->input('festival_date');
            $new_festival_time = $request->input('festival_time');
            $new_evfestival_desc = $request->input('evfestival_desc');
            $new_festival_venue = $request->input('venue_list');
            $new_venue_room = $request->input('venue_room');
            $new_is_active = $request->input('is_active');

            EventFesitvals::findOrFail($id)->update([
                'festival_date' => Carbon::createFromFormat('d/m/Y', $new_festival_date)->format('Y-m-d'),
                'festival_time' => $new_festival_time,
                'evfestival_desc' => $new_evfestival_desc ? $new_evfestival_desc : NULL,
                'festival_venue' => $new_festival_venue,
                'venue_room' => $new_venue_room ? $new_venue_room : NULL,
                'is_active' => $new_is_active,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('event_festival.index')]);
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
        if (!$user || !$user->authorize('evfestival.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $event_festivals = DB::table('event_festivals')
            ->select(
                'event_festivals.evfestival_id',
                'festivals.festival_name',
                'competitions.competition_slug',
                'event_festivals.festival_date',
                'event_festivals.festival_time',
                'event_festivals.evfestival_desc',
                'venues.venue_name',
                'event_festivals.venue_room',
                'event_festivals.created_at',
                'event_festivals.updated_at'
            )
            ->join('competitions', 'event_festivals.competition_id', 'competitions.competition_id')
            ->join('festivals', 'event_festivals.festival_id', 'festivals.festival_id')
            ->leftJoin('competition_venues', 'event_festivals.festival_venue', 'competition_venues.compvenue_id')
            ->leftJoin('venues', 'competition_venues.venue_id', 'venues.venue_id');

        if ($request->filter_festival) {
            $event_festivals
                ->where('festivals.festival_id', $request->filter_festival);
        }

        if ($request->filter_competition) {
            $event_festivals
                ->where('competitions.competition_id', $request->filter_competition);
        }

        if ($request->filter_competition && $request->filter_festival) {
            $event_festivals
                ->where('competitions.competition_id', $request->filter_competition)
                ->where('festivals.festival_id', $request->filter_festival);
        }


        return DataTables::of($event_festivals)
            ->addColumn(
                'action',
                function ($evfes) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('event_festival/' . $evfes->evfestival_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $evfes->evfestival_id . '" onclick="deleteEF($(this));">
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
            ->editColumn('created_at', function ($evfes) {
                return $evfes->created_at ? with(new Carbon($evfes->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($evfes) {
                return $evfes->updated_at ? with(new Carbon($evfes->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('festival_date', function ($evfes) {
                return $evfes->festival_date ? with(new Carbon($evfes->festival_date))->translatedFormat('d F Y') : '';
            })
            ->editColumn('festival_time', function ($evfes) {
                return $evfes->festival_time ? with(new Carbon($evfes->festival_time))->translatedFormat('H:i') : '';
            })
            ->make(true);
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $post = EventFesitvals::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('event_festival.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getVenue($competition_id)
    {
        $venue = DB::table('competition_venues')
            ->select('competition_venues.compvenue_id', 'venues.venue_name')
            ->join('venues', 'competition_venues.venue_id', '=', 'venues.venue_id')
            ->where('competition_venues.competition_id', $competition_id)
            ->get();

        return response()->json($venue);
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('evfestival.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_eventfestival_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new EventFestivalImport, $request->file('import_eventfestival_data'));
            toastr()->success('Data has been import successfully !');

            return redirect()->route('event_festival.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('event_festival.index');
        }
    }
}
