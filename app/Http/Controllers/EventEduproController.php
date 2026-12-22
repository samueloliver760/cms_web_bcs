<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\EventEduproImport;
use App\Models\EventEdupro;
use App\Models\EventEdupros;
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

class EventEduproController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('evedupro.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['edupro'] = DB::table('education_programs')
            ->select('education_programs.edupro_id', 'education_programs.edupro_name')
            ->orderBy('education_programs.edupro_id')
            ->get();

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_educationprogram.event_edupro.index', $data);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('evedupro.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->where('competitions.is_active', '=', true)
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['education_program'] = DB::table('education_programs')
            ->select('education_programs.edupro_id', 'education_programs.edupro_name')
            ->get();

        $data['venue'] = DB::table('competition_venues')
            ->select('competition_venues.compvenue_id', 'venues.venue_name')
            ->join('venues', 'competition_venues.venue_id', '=', 'venues.venue_id')
            ->get();


        return view('view_educationprogram.event_edupro.create', $data);
    }

    public function store(Request $request)
    {
        $lastEEP = DB::table('event_edupros')
            ->select('event_edupros.evedupro_id')
            ->orderByDesc('event_edupros.evedupro_id')
            ->value('event_edupros.evedupro_id');

        if ($lastEEP) {
            $lastNumber = (int) substr($lastEEP, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $eepId = 'EV-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition name must be choosen !',
                'edupro_list.required' => 'Education program name must be filled !',
                'edupro_date.required' => 'Education program date must be filled !',
                'edupro_time.required' => 'Education program time must be filled !',

            );

            $rules = array(
                'competition_list' => ['required', 'not_in:0'],
                'edupro_list' => ['required', 'not_in:0'],
                'edupro_date' => ['required'],
                'edupro_time' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $competition_name = $request->input('competition_list');
            $edupro_name = $request->input('edupro_list');
            $edupro_date = $request->input('edupro_date');
            $edupro_time = $request->input('edupro_time');
            $edupro_desc = $request->input('edupro_desc');
            $edupro_venue = $request->input('venue_list');
            $venue_room = $request->input('venue_room');
            $is_active = $request->input('is_active');

            $event_edupro = EventEdupros::create([
                'evedupro_id'  => $eepId,
                'competition_id' => $competition_name,
                'edupro_id' => $edupro_name,
                'edupro_date' => Carbon::createFromFormat('d/m/Y', $edupro_date)->format('Y-m-d'),
                'edupro_time' => $edupro_time ? $edupro_time : NULL,
                'evedupro_desc' => $edupro_desc ? $edupro_desc : NULL,
                'edupro_venue' => $edupro_venue,
                'venue_room' => $venue_room ? $venue_room : NULL,
                'is_active' => $is_active,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL
            ]);

            $event_edupro->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('event_edupro.index')]);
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
        if (!$user || !$user->authorize('evedupro.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['event_edupro'] = EventEdupros::findOrFail($id);

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->get();

        $data['edupro'] = DB::table('education_programs')
            ->select('education_programs.edupro_id', 'education_programs.edupro_name')
            ->get();

        $data['venue'] = DB::table('competition_venues')
            ->select('competition_venues.compvenue_id', 'venues.venue_name')
            ->join('venues', 'competition_venues.venue_id', '=', 'venues.venue_id')
            ->get();

        return view('view_educationprogram.event_edupro.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'edupro_time.required' => 'Education program time must be filled !',
                'edupro_date.required' => 'Education program date must be filled !',
                'venue_list.required' => 'Venue name must be choosen !',
            );

            $rules = array(
                'edupro_time' => ['required'],
                'edupro_date' => ['required'],
                'venue_list' => ['required', 'not_in:0'],
            );


            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_edupro_date = $request->input('edupro_date');
            $new_edupro_time = $request->input('edupro_time');
            $new_edupro_desc = $request->input('evedupro_desc');
            $new_edupro_venue = $request->input('venue_list');
            $new_venue_room = $request->input('venue_room');
            $new_is_active = $request->input('is_active');

            EventEdupros::findOrFail($id)->update([
                'edupro_date' => Carbon::createFromFormat('d/m/Y', $new_edupro_date)->format('Y-m-d'),
                'edupro_time' => $new_edupro_time,
                'evedupro_desc' => $new_edupro_desc ? $new_edupro_desc : NULL,
                'edupro_venue' => $new_edupro_venue ? $new_edupro_venue : NULL,
                'venue_room' => $new_venue_room ? $new_venue_room : NULL,
                'is_active' => $new_is_active,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('event_edupro.index')]);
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
        if (!$user || !$user->authorize('evedupro.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $event_edupro = DB::table('event_edupros')
            ->select(
                'event_edupros.evedupro_id',
                'education_programs.edupro_name',
                'competitions.competition_slug',
                'event_edupros.edupro_date',
                'event_edupros.edupro_time',
                'event_edupros.evedupro_desc',
                'venues.venue_name',
                'event_edupros.venue_room',
                'event_edupros.is_active',
                'event_edupros.created_at',
                'event_edupros.updated_at'
            )
            ->join('competitions', 'event_edupros.competition_id', 'competitions.competition_id')
            ->join('education_programs', 'event_edupros.edupro_id', 'education_programs.edupro_id')
            ->leftJoin('competition_venues', 'event_edupros.edupro_venue', 'competition_venues.compvenue_id')
            ->leftJoin('venues', 'competition_venues.venue_id', 'venues.venue_id');

        if ($request->filter_edupro) {
            $event_edupro
                ->where('education_programs.edupro_id', $request->filter_edupro);
        }

        if ($request->filter_competition) {
            $event_edupro
                ->where('competitions.competition_id', $request->filter_competition);
        }

        if ($request->filter_competition && $request->filter_edupro) {
            $event_edupro
                ->where('competitions.competition_id', $request->filter_competition)
                ->where('education_programs.edupro_id', $request->filter_edupro);
        }

        return DataTables::of($event_edupro)
            ->addColumn(
                'action',
                function ($evep) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('event_edupro/' . $evep->evedupro_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $evep->evedupro_id . '" onclick="deleteEEP($(this));">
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
            ->editColumn('created_at', function ($evep) {
                return $evep->created_at ? with(new Carbon($evep->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($evep) {
                return $evep->updated_at ? with(new Carbon($evep->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('edupro_date', function ($evep) {
                return $evep->edupro_date ? with(new Carbon($evep->edupro_date))->translatedFormat('d F Y') : '';
            })
            ->editColumn('edupro_time', function ($evep) {
                return $evep->edupro_time ? with(new Carbon($evep->edupro_time))->translatedFormat('H:i') : '';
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

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('evedupro.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = EventEdupros::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('event_edupro.index')]);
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
        if (!$user || !$user->authorize('evedupro.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_event_edupro_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new EventEduproImport, $request->file('import_event_edupro_data'));
            toastr()->success('Data has been import successfully !');

            return redirect()->route('event_edupro.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('event_edupro.index');
        }
    }
}
