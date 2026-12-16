<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\EventScheduleImport;
use App\Models\EventSchedules;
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

class EventScheduleController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('event_schedule.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_competition.event_schedule.index', $data);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('event_schedule.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->orderBy('competitions.competition_start', 'asc')
            ->where('competitions.is_active', TRUE)
            ->get();

        return view('view_competition.event_schedule.create', $data);
    }

    public function store(Request $request)
    {

        $lastES = DB::table('event_schedules')
            ->select('event_schedules.eventschedule_id')
            ->orderByDesc('event_schedules.eventschedule_id')
            ->value('event_schedules.eventschedule_id');

        if ($lastES) {
            $lastNumber = (int) substr($lastES, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $esID = 'ES-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition name must be choosen !',
                'schedule_name.required' => 'Schedule name must be filled !',
                'schedule_type.required' => 'Schedule type must be choosen !',
                'schedule_date.required' => 'Schedule date must be filled !',
                'venue_list.required' => 'Venue name must be choosen !',
                'start_time.required' => 'Start time must be choosen !',
                'end_time.required' => 'End time must be choosen !',
            );

            $rules = array(
                'competition_list' => ['required', 'not_in:0'],
                'schedule_name' => ['required'],
                'schedule_type' => ['required', 'not_in:0'],
                'schedule_date' => ['required'],
                'venue_list' => ['required', 'not_in:0'],
                'start_time' => ['required'],
                'end_time' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $schedule_name = $request->input('schedule_name');
            $schedule_desc = $request->input('schedule_desc');
            $competition_id = $request->input('competition_list');
            $schedule_type = $request->input('schedule_type');
            $venue_room = $request->input('venue_room');
            $schedule_date = $request->input('schedule_date');
            $start_time = $request->input('start_time');
            $end_time = $request->input('end_time');
            $event_venue = $request->input('venue_list');

            $event_schedule = EventSchedules::create([
                'eventschedule_id' => $esID,
                'schedule_name' => $schedule_name,
                'schedule_desc' => $schedule_desc ? $schedule_desc : NULL,
                'competition_id' => $competition_id,
                'venue_room' => $venue_room ? $venue_room : NULL,
                'schedule_date' => Carbon::createFromFormat('d/m/Y', $schedule_date)->format('Y-m-d'),
                'start_time' => $start_time ? $start_time : NULL,
                'end_time' => $end_time ? $end_time : NULL,
                'event_venue' => $event_venue,
                'schedule_type' => $schedule_type,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL
            ]);

            $event_schedule->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('event_schedule.index')]);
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
        if (!$user || !$user->authorize('event_schedule.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['event_schedule'] = EventSchedules::findOrFail($id);

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->orderBy('competitions.competition_start', 'asc')
            ->where('competitions.is_active', TRUE)
            ->get();

        $data['venue'] = DB::table('competition_venues')
            ->select('competition_venues.compvenue_id', 'venues.venue_name')
            ->join('venues', 'competition_venues.venue_id', '=', 'venues.venue_id')
            ->get();

        return view('view_competition.event_schedule.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'schedule_name.required' => 'Schedule name must be filled !',
                'is_active.required' => 'Is Active must be choosen !',
                'schedule_date.required' => 'Schedule date must be filled !',
                'venue_list.required' => 'Venue name must be choosen !',
            );

            $rules = array(
                'schedule_name' => ['required'],
                'is_active' => ['required', 'not_in:0'],
                'schedule_date' => ['required'],
                'venue_list' => ['required', 'not_in:0'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_schedule_name = $request->input('schedule_name');
            $new_schedule_desc = $request->input('schedule_desc');
            $new_venue_room = $request->input('venue_room');
            $new_schedule_date = $request->input('schedule_date');
            $new_start_time = $request->input('start_time');
            $new_end_time = $request->input('end_time');
            $new_is_active = $request->input('is_active');
            $new_event_venue = $request->input('venue_list');

            EventSchedules::findOrFail($id)->update([
                'schedule_name' => $new_schedule_name,
                'schedule_desc' => $new_schedule_desc ? $new_schedule_desc : NULL,
                'venue_room' => $new_venue_room ? $new_venue_room : NULL,
                'schedule_date' => Carbon::createFromFormat('d/m/Y', $new_schedule_date)->format('Y-m-d'),
                'start_time' => $new_start_time ? $new_start_time : NULL,
                'end_time' => $new_end_time ? $new_end_time : NULL,
                'is_active' => $new_is_active,
                'event_venue' => $new_event_venue,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('event_schedule.index')]);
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
        if (!$user || !$user->authorize('event_schedule.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = EventSchedules::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('event_schedule.index')]);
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
        if (!$user || !$user->authorize('event_schedule.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $schedule = DB::table('event_schedules')
            ->select(
                'event_schedules.eventschedule_id',
                'event_schedules.schedule_name',
                'event_schedules.schedule_desc',
                'competitions.competition_slug',
                'venues.venue_name',
                'event_schedules.venue_room',
                'event_schedules.schedule_date',
                'event_schedules.start_time',
                'event_schedules.end_time',
                'event_schedules.is_active',
                'event_schedules.event_venue',
                'event_schedules.schedule_type',
                'event_schedules.created_at',
                'event_schedules.updated_at'
            )
            ->join('competitions', 'event_schedules.competition_id', 'competitions.competition_id')
            ->leftJoin('competition_venues', 'event_schedules.event_venue', 'competition_venues.compvenue_id')
            ->leftJoin('venues', 'competition_venues.venue_id', 'venues.venue_id');

        if ($request->filter_comp) {
            $schedule
                ->where('competitions.competition_id', $request->filter_comp);
        }

        if ($request->filter_type) {
            $schedule
                ->where('event_schedules.schedule_type', $request->filter_type);
        }

        if ($request->filter_type && $request->filter_comp) {
            $schedule
                ->where('event_schedules.schedule_type', $request->filter_type)
                ->where('competitions.competition_id', $request->filter_comp);
        }

        return DataTables::of($schedule)
            ->addColumn(
                'action',
                function ($sch) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('event_schedule/' . $sch->eventschedule_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $sch->eventschedule_id . '" onclick="deleteES($(this));">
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
            ->editColumn('created_at', function ($sch) {
                return $sch->created_at ? with(new Carbon($sch->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($sch) {
                return $sch->updated_at ? with(new Carbon($sch->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('schedule_date', function ($sch) {
                return $sch->schedule_date ? with(new Carbon($sch->schedule_date))->translatedFormat('d F Y') : '';
            })
            ->editColumn('time', function ($sch) {
                return $sch->start_time ? with(new Carbon($sch->start_time))->translatedFormat('H:i') : '';
            })
            ->editColumn('time', function ($sch) {
                return $sch->end_time ? with(new Carbon($sch->end_time))->translatedFormat('H:i') : '';
            })
            ->make(true);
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
        if (!$user || !$user->authorize('event_schedule.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_eventschedule_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new EventScheduleImport, $request->file('import_eventschedule_data'));
            toastr()->success('Data has been import successfully !');

            return redirect()->route('event_schedule.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('event_schedule.index');
        }
    }
}
