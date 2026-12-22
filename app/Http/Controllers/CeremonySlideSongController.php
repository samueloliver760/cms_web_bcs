<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\CeremonySlideSongImport;
use App\Models\CeremonySlideSongs;
use App\Models\CeremonySongPrograms;
use Carbon\Carbon;
use Exception;
use Flasher\Toastr\Prime\ToastrInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;

class CeremonySlideSongController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('ceremony_slide_song.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_slides.ceremonyslide_song.index', $data);
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('ceremony_slide_song.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $ceremony_slides_song = DB::table('ceremony_songprograms')
            ->select(
                'ceremony_songprograms.ceremony_sp_id',
                'event_schedules.schedule_name',
                'competitions.competition_slug',
                'ceremony_slides.choir_name',
                'ceremony_slides.conductor',
                'ceremony_songprograms.song_title',
                'ceremony_songprograms.song_composer',
                'ceremony_songprograms.song_order',
                'ceremony_songprograms.created_at',
                'ceremony_songprograms.updated_at'
            )
            ->join('ceremony_slides', 'ceremony_songprograms.ceremony_slide_id', '=', 'ceremony_slides.ceremony_slide_id')
            ->join('event_schedules', 'ceremony_slides.event_schedule_id', '=', 'event_schedules.eventschedule_id')
            ->join('competitions', 'event_schedules.competition_id', '=', 'competitions.competition_id');

        if ($request->filter_comp) {
            $ceremony_slides_song
                ->where('competitions.competition_id', $request->filter_comp);
        }

        if ($request->filter_schedule) {
            $ceremony_slides_song
                ->where('event_schedules.eventschedule_id', $request->filter_schedule);
        }

        if ($request->filter_comp && $request->filter_schedule) {
            $ceremony_slides_song
                ->where('competitions.competition_id', $request->filter_comp)
                ->where('event_schedules.eventschedule_id', $request->filter_schedule);
        }


        return DataTables::of($ceremony_slides_song)
            ->addColumn(
                'action',
                function ($csp) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('ceremonyslide_song/' . $csp->ceremony_sp_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $csp->ceremony_sp_id . '" onclick="deleteCSP($(this));">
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
            ->editColumn('created_at', function ($csp) {
                return $csp->created_at ? with(new Carbon($csp->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($csp) {
                return $csp->updated_at ? with(new Carbon($csp->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('ceremony_slide_song.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->where('competitions.is_active', true)
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_slides.ceremonyslide_song.create', $data);
    }

    public function getEventScheduleSong($competition_id)
    {
        $schedule = DB::table('event_schedules')
            ->select('event_schedules.eventschedule_id', 'event_schedules.schedule_name', 'event_schedules.schedule_desc', 'event_schedules.schedule_date', 'competitions.competition_slug')
            ->join('competitions', 'event_schedules.competition_id', 'competitions.competition_id')
            ->whereIn('event_schedules.schedule_type', ['ceremony', 'concert'])
            ->where('competitions.competition_id', '=', $competition_id)
            ->orderBy('event_schedules.schedule_date', 'asc')
            ->orderBy('event_schedules.start_time', 'asc')
            ->get();

        return response()->json($schedule);
    }

    public function getSlideForChoir($event_schedule_id)
    {
        $slide = DB::table('ceremony_slides')
            ->select('ceremony_slides.ceremony_slide_id', 'ceremony_slides.choir_name', 'ceremony_slides.conductor', 'ceremony_slides.slide_order')
            ->where('ceremony_slides.event_schedule_id', '=', $event_schedule_id)
            ->whereIn('ceremony_slides.slide_type', ['special_performance', 'performance'])
            ->orderBy('ceremony_slides.slide_order', 'asc')
            ->get();

        return response()->json($slide);
    }

    public function store(Request $request)
    {
        $lastCP = DB::table('ceremony_songprograms')
            ->select('ceremony_songprograms.ceremony_sp_id')
            ->orderByDesc('ceremony_songprograms.ceremony_sp_id')
            ->value('ceremony_songprograms.ceremony_sp_id');

        if ($lastCP === null) {
            $CSP_ID = 'SP-0001';
        } else {
            $lastNumber = (int) substr($lastCP, 4);
            $nextnumber = $lastNumber + 1;
            $CSP_ID = 'SP-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);
        }

        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition must be choosen !',
                'schedule_list' => 'Schedule must be choosen !',
                'slide_list.required' => 'Slide must be choosen !',
                'song_title.required' => 'Song title must be filled !',
                'song_order.required' => 'Song order must be filled !'

            );

            $rules = array(
                'competition_list' => ['required'],
                'schedule_list' => ['required'],
                'slide_list' => ['required', 'not_in: 0'],
                'song_title' => ['required'],
                'song_order' => ['required']
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $song_title = $request->input('song_title');
            $song_composer = $request->input('song_composer');
            $slide_id = $request->input('slide_list');
            $song_order = $request->input('song_order');

            $ceremonyslide_song = CeremonySongPrograms::create([
                'ceremony_sp_id' => $CSP_ID,
                'ceremony_slide_id' => $slide_id,
                'song_title' => $song_title,
                'song_composer' => $song_composer ? $song_composer : NULL,
                'song_order' => $song_order,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL
            ]);

            $ceremonyslide_song->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('ceremonyslide_song.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(array('status' => 0, 'message' => $e->getMessage()));
        }
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('ceremony_slide_song.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_ceremony_slide_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new CeremonySlideSongImport, $request->file('import_ceremonyslide_song_data'));
            toastr()->success('Data has been import successfully !');
            return view('view_slides.ceremonyslide_song.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());

            return view('view_slides.ceremonyslide_song.index');
        }
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('ceremony_slide_song.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['ceremonyslide_song'] = CeremonySongPrograms::findOrFail($id);

        $ceremony_slide = $data['ceremonyslide_song']->ceremony_slide_id;

        $data['competition'] = DB::table('ceremony_slides')
            ->select('event_schedules.schedule_name', 'competitions.competition_fullname', 'competitions.competition_slug', 'ceremony_slides.choir_name', 'ceremony_slides.conductor')
            ->join('event_schedules', 'ceremony_slides.event_schedule_id', 'event_schedules.eventschedule_id')
            ->join('competitions', 'event_schedules.competition_id', 'competitions.competition_id')
            ->where('ceremony_slides.ceremony_slide_id', '=', $ceremony_slide)
            ->first();

        return view('view_slides.ceremonyslide_song.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'song_title.required' => 'Song title must be filled !',
                'song_order.required' => 'Song order must be filled !'

            );

            $rules = array(
                'song_title' => ['required'],
                'song_order' => ['required']
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_song_title = $request->input('song_title');
            $new_song_composer =  $request->input('song_composer');
            $new_song_order = $request->input('song_order');

            CeremonySongPrograms::findOrFail($id)->update([
                'song_title' => $new_song_title,
                'song_composer' => $new_song_composer,
                'song_order' => $new_song_order,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('ceremonyslide_song.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('ceremony_slide_song.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = CeremonySongPrograms::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('ceremonyslide_song.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong.',
            ]);
        }
    }

    public function moveOrder(Request $request)
    {
        $slideId = $request->input('ceremony_sp_id');
        $direction = $request->input('direction');

        $currentSlide = CeremonySongPrograms::find($slideId);
        if (!$currentSlide) {
            return response()->json(['status' => 0, 'message' => 'Slide tidak ditemukan.']);
        }

        // Cari slide tetangga berdasarkan event_schedule_id dan slide_order
        if ($direction === 'up') {
            $targetSlide = CeremonySongPrograms::where('ceremony_slide_id', $currentSlide->ceremony_slide_id)
                ->where('song_order', '<', $currentSlide->song_order)
                ->orderBy('song_order', 'desc')
                ->first();
        } else {
            $targetSlide = CeremonySongPrograms::where('ceremony_slide_id', $currentSlide->ceremony_slide_id)
                ->where('song_order', '>', $currentSlide->song_order)
                ->orderBy('song_order', 'asc')
                ->first();
        }

        if (!$targetSlide) {
            return response()->json([
                'status' => 0,
                'message' => 'The current position is at the end!'
            ]);
        }

        DB::transaction(function () use ($currentSlide, $targetSlide) {
            $tempOrder = $currentSlide->song_order;

            $currentSlide->song_order = $targetSlide->song_order;
            $targetSlide->song_order = $tempOrder;

            $currentSlide->save();
            $targetSlide->save();
        });

        return response()->json([
            'status' => 1,
            'message' => 'The position has been moved !'
        ]);
    }
}
