<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\CompVenueImport;
use App\Models\CompetitionVenues;
use App\Models\Provinces;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Flasher\Toastr\Prime\ToastrInterface;

class CompetitionVenueController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('compvenue.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_venue.competition_venue.index', $data);
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('compvenue.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $competition_venues = DB::table('competition_venues')
            ->select(
                'competition_venues.compvenue_id',
                'venues.venue_name',
                'competition_venues.venue_status',
                'competitions.competition_slug',
                'competition_venues.created_at',
                'competition_venues.updated_at',
            )
            ->join('venues', 'competition_venues.venue_id', 'venues.venue_id')
            ->join('competitions', 'competition_venues.competition_id', 'competitions.competition_id');

        if ($request->filter_competition) {
            $competition_venues
                ->where('competitions.competition_id', $request->filter_competition);
        }
        return DataTables::of($competition_venues)
            ->addColumn(
                'action',
                function ($cpt) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('competition_venue/' . $cpt->compvenue_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $cpt->compvenue_id . '" onclick="deleteCompVenue($(this));">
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
            ->editColumn('created_at', function ($cpt) {
                return $cpt->created_at ? with(new Carbon($cpt->created_at))->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($cpt) {
                return $cpt->updated_at ? with(new Carbon($cpt->updated_at))->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('compvenue.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['venue'] = DB::table('venues')
            ->select('venues.venue_id', 'venues.venue_name')
            ->orderBy('venues.venue_name', 'asc')
            ->get();

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->where('competitions.is_active', true)
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_venue.competition_venue.create', $data);
    }

    public function store(Request $request)
    {
        $lastCompVenue = DB::table('competition_venues')
            ->select('competition_venues.compvenue_id')
            ->orderByDesc('competition_venues.compvenue_id')
            ->value('competition_venues.compvenue_id');

        if ($lastCompVenue) {
            $lastNumber = (int) substr($lastCompVenue, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $compVenueId = 'CV-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition name must be choosen !',
                'venue_list.required' => 'Venue name must be choosen !',
                'venue_status.required' => 'Venue status must be choosen !',
            );

            $rules = array(
                'competition_list' => ['required', 'not_in:0'],
                'venue_list' => ['required', 'not_in:0'],
                'venue_status' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $competition_name = $request->input('competition_list');
            $venue_name = $request->input('venue_list');
            $venue_status = $request->input('venue_status');

            $competition_venues = CompetitionVenues::create([
                'compvenue_id' => $compVenueId,
                'competition_id' => $competition_name,
                'venue_id' => $venue_name,
                'venue_status' => $venue_status,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $competition_venues->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('competition_venue.index')]);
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
        if (!$user || !$user->authorize('compvenue.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['compvenue'] = CompetitionVenues::findOrFail($id);

        $compid = $data['compvenue']->competition_id;

        $data['venues'] = DB::table('venues')
            ->select('venues.venue_id', 'venues.venue_name')
            ->orderBy('venues.venue_name', 'asc')
            ->get();

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->where('competitions.competition_id', $compid)
            ->first();

        return view('view_venue.competition_venue.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'venue_list.required' => 'Competition name must be choosen !',
            );

            $rules = array(
                'venue_list' => ['required', 'not_in:0'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_venue_name = $request->input('venue_list');

            CompetitionVenues::findOrFail($id)->update([
                'venue_id' => $new_venue_name,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('competition_venue.index')]);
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
        if (!$user || !$user->authorize('compvenue.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = CompetitionVenues::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('competition_venue.index')]);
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
        if (!$user || !$user->authorize('compvenue.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_compvenue_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new CompVenueImport, $request->file('import_compvenue_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('competition_venue.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('competition_venue.index');
        }
    }
}
