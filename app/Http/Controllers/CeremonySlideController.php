<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\CeremonySlideImport;
use App\Models\CeremonySlides;
use App\Models\Participants;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Exception;
use Flasher\Toastr\Prime\ToastrInterface;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class CeremonySlideController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('ceremony_slide.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_slides.ceremony_slide.index', $data);
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('ceremony_slide.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $ceremony_slides = DB::table('ceremony_slides')
            ->select(
                'ceremony_slides.ceremony_slide_id',
                'event_schedules.schedule_name',
                'event_schedules.schedule_desc',
                'competitions.competition_slug',
                'ceremony_slides.header',
                'ceremony_slides.performer_name',
                'ceremony_slides.speaker_name',
                'ceremony_slides.speaker_position',
                'ceremony_slides.province_name',
                'ceremony_slides.choir_name',
                'ceremony_slides.from',
                'ceremony_slides.conductor',
                'ceremony_slides.slide_order',
                'ceremony_slides.created_at',
                'ceremony_slides.updated_at',
                'ceremony_slides.slide_type',
                'ceremony_slides.image_url'
            )
            ->join('event_schedules', 'ceremony_slides.event_schedule_id', 'event_schedules.eventschedule_id')
            ->join('competitions', 'event_schedules.competition_id', 'competitions.competition_id');

        if ($request->filter_comp) {
            $ceremony_slides
                ->where('competitions.competition_id', $request->filter_comp);
        }

        if ($request->filter_schedule) {
            $ceremony_slides
                ->where('event_schedules.eventschedule_id', $request->filter_schedule);
        }

        if ($request->filter_comp && $request->filter_schedule) {
            $ceremony_slides
                ->where('competitions.competition_id', $request->filter_comp)
                ->where('event_schedules.eventschedule_id', $request->filter_schedule);
        }

        return DataTables::of($ceremony_slides)
            ->addColumn(
                'action',
                function ($cs) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('ceremony_slide/' . $cs->ceremony_slide_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $cs->ceremony_slide_id . '" onclick="deleteCS($(this));">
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
            ->editColumn('created_at', function ($cs) {
                return $cs->created_at ? with(new Carbon($cs->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($cs) {
                return $cs->updated_at ? with(new Carbon($cs->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('ceremony_slide.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->where('competitions.is_active', true)
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_slides.ceremony_slide.create', $data);
    }

    public function getEventScheduleSlide($competition_id)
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

    public function store(Request $request)
    {
        $lastCS = DB::table('ceremony_slides')
            ->select('ceremony_slides.ceremony_slide_id')
            ->orderByDesc('ceremony_slides.ceremony_slide_id')
            ->value('ceremony_slides.ceremony_slide_id');

        if ($lastCS === null) {
            $CSId = 'CS-0001';
        } else {
            $lastNumber = (int) substr($lastCS, 4);
            $nextnumber = $lastNumber + 1;
            $CSId = 'CS-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);
        }

        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition name must be choosen !',
                'schedule_list.required' => 'Schedule must be choosen !',
                'slidetype_list.required' => 'Slide type must be choosen !',
                'province_text.required' => 'Province must be filled !',
                'speaker_text.required' => 'Speaker name must be filled !',
                'speaker_position.required' => 'Speaker position must be filled !',
                'header_text.required' => 'Header must be filled !',
                'performer_name.required' => 'Performer name must be filled !',

            );

            $rules = array(
                'competition_list' => ['required', 'not_in: 0'],
                'schedule_list' => ['required', 'not_in: 0'],
                'slidetype_list' => ['required', 'not_in: 0'],
                'province_text' => Rule::when(request('slidetype_list') === 'pop', ['required'], ['nullable']),
                'speaker_text' => Rule::when(request('slidetype_list') === 'speech', ['required'], ['nullable']),
                'speaker_position' => Rule::when(request('slidetype_list') === 'speech', ['required'], ['nullable']),
                'header_text' => Rule::when(request('slidetype_list') === 'speech' || request('slidetype_list') === 'header_only' || request('slidetype_list') === 'two_line_templete', ['required'], ['nullable']),
                'performer_name' => Rule::when(request('slidetype_list') === 'two_line_templete', ['required'], ['nullable']),

            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $event_schedule_id = $request->input('schedule_list');
            $header = $request->input('header_text');
            $performer_name =  $request->input('performer_name');
            $speaker_name =  $request->input('speaker_text');
            $speaker_position = $request->input('speaker_position');
            $province_name = $request->input('province_text');
            $choir_name =  $request->input('choir_text');
            $from =  $request->input('choir_from_text');
            $conductor =  $request->input('choir_conductor_text');
            $slide_order = $request->input('slide_order');
            $slide_type = $request->input('slidetype_list');
            $url_ceremony_image = null;

            if ($request->hasFile('image_ceremony')) {
                $img_ceremony = $request->file('image_ceremony')
                    ->store('competition', 's3');

                $url_ceremony_image = Storage::disk('s3')->url($img_ceremony);
            }

            $ceremony_slides = CeremonySlides::create([
                'ceremony_slide_id' => $CSId,
                'event_schedule_id' => $event_schedule_id,
                'header' => $header ? $header : NULL,
                'performer_name' => $performer_name ? $performer_name : NULL,
                'speaker_name' => $speaker_name ? $speaker_name : NULL,
                'speaker_position' => $speaker_position ? $speaker_position : NULL,
                'province_name' => $province_name ? $province_name : NULL,
                'choir_name' => $choir_name ? $choir_name : NULL,
                'from' => $from ? $from : NULL,
                'conductor' => $conductor ? $conductor : NULL,
                'slide_order' => $slide_order,
                'slide_type' => $slide_type,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'image_url' => $url_ceremony_image ? $url_ceremony_image : NULL,
                'updated_at' => NULL
            ]);

            $ceremony_slides->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('ceremony_slide.index')]);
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
        if (!$user || !$user->authorize('ceremony_slide.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_ceremony_slide_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new CeremonySlideImport, $request->file('import_ceremony_slide_data'));
            toastr()->success('Data has been import successfully !');
            return view('view_slides.ceremony_slide.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());

            return view('view_slides.ceremony_slide.index');
        }
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('ceremony_slide.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['ceremony_slides'] = CeremonySlides::findOrFail($id);

        $event_schedule = $data['ceremony_slides']->event_schedule_id;

        $data['competition'] = DB::table('event_schedules')
            ->select('event_schedules.schedule_name', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->join('competitions', 'event_schedules.competition_id', 'competitions.competition_id')
            ->where('event_schedules.eventschedule_id', '=', $event_schedule)
            ->first();

        return view('view_slides.ceremony_slide.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'new_image.mimes' => 'Image must be in jpeg, png or jpg format !',
            );

            $rules = array(
                'new_image' => ['mimes:jpeg,png,jpg'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $existing_picture = $request->input('existing_image');

            if ($request->hasFile('new_image')) {
                $new_picture = $request->file('new_image')->store('images', 's3');

                $existing_picture = Storage::disk('s3')->url($new_picture);
            }


            Log::info($request->file('new_image'));

            $new_header = $request->input('header_text');
            $new_performer_name =  $request->input('performer_name');
            $new_speaker_name =  $request->input('speaker_text');
            $new_speaker_position = $request->input('speaker_position');
            $new_province_name = $request->input('province_text');
            $new_choir_name =  $request->input('choir_text');
            $new_from =  $request->input('choir_from_text');
            $new_conductor =  $request->input('choir_conductor_text');
            $new_slide_order = $request->input('slide_order');

            CeremonySlides::findOrFail($id)->update([
                'header' => $new_header,
                'performer_name' => $new_performer_name,
                'speaker_name' => $new_speaker_name,
                'speaker_position' => $new_speaker_position,
                'province_name' => $new_province_name,
                'choir_name' => $new_choir_name,
                'from' => $new_from,
                'image_url' => $existing_picture,
                'conductor' => $new_conductor,
                'slide_order' => $new_slide_order,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('ceremony_slide.index')]);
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
        if (!$user || !$user->authorize('ceremony_slide.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = CeremonySlides::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('ceremony_slide.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function moveOrder(Request $request)
    {
        $slideId = $request->input('ceremony_slide_id');
        $direction = $request->input('direction');

        $currentSlide = CeremonySlides::find($slideId);
        if (!$currentSlide) {
            return response()->json(['status' => 0, 'message' => 'Slide tidak ditemukan.']);
        }

        // Cari slide tetangga berdasarkan event_schedule_id dan slide_order
        if ($direction === 'up') {
            $targetSlide = CeremonySlides::where('event_schedule_id', $currentSlide->event_schedule_id)
                ->where('slide_order', '<', $currentSlide->slide_order)
                ->orderBy('slide_order', 'desc')
                ->first();
        } else {
            $targetSlide = CeremonySlides::where('event_schedule_id', $currentSlide->event_schedule_id)
                ->where('slide_order', '>', $currentSlide->slide_order)
                ->orderBy('slide_order', 'asc')
                ->first();
        }

        if (!$targetSlide) {
            return response()->json([
                'status' => 0,
                'message' => 'The current position is at the end!'
            ]);
        }

        // Tukar nilai slide_order menggunakan Database Transaction
        DB::transaction(function () use ($currentSlide, $targetSlide) {
            $tempOrder = $currentSlide->slide_order;

            $currentSlide->slide_order = $targetSlide->slide_order;
            $targetSlide->slide_order = $tempOrder;

            $currentSlide->save();
            $targetSlide->save();
        });

        return response()->json([
            'status' => 1,
            'message' => 'The position has been moved !'
        ]);
    }
}
