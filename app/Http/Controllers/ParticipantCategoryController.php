<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\ParcatImport;
use App\Models\Categories;
use App\Models\EventSchedules;
use App\Models\ParticipantCategories;
use App\Models\Participants;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;
use Flasher\Toastr\Prime\ToastrInterface;
use Illuminate\Support\Facades\Auth;

class ParticipantCategoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('parcat.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['competition_type'] = DB::table('competition_types')
            ->select('*')
            ->get();

        $data['round_type'] = DB::table('round_types')
            ->select('*')
            ->get();

        $data['category'] = DB::table('categories')
            ->select('*')
            ->orderBy('categories.category_id')
            ->get();

        return view('view_participant.participant_category.index', $data);
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('parcat.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $participant_categories = DB::table('participant_categories')
            ->select(
                'participant_categories.parcat_id',
                'participant_categories.register_id',
                'participants.participant_name',
                'c1.conductor_name AS conductor1',
                'c2.conductor_name AS conductor2',
                'competitions.competition_slug',
                'categories.category_name',
                'participant_categories.perform_order',
                'participant_categories.is_to_grandprix',
                'participant_categories.is_to_championship',
                'participant_categories.is_gp_winner',
                'participant_categories.is_active',
                'participant_categories.is_complete',
                'competition_types.comptype_id',
                'competition_types.comtype_name',
                'participant_categories.conductor_sub',
                'participant_categories.schedule_id',
                'round_types.roundtype_id',
                'round_types.roundtype_name',
                'participant_categories.created_at',
                'participant_categories.updated_at',
                'event_schedules.schedule_name',
                'event_schedules.schedule_desc',
                'event_schedules.schedule_date',
            )
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->leftJoin('event_schedules', 'participant_categories.schedule_id', 'event_schedules.eventschedule_id')
            ->leftJoin('categories', 'participant_categories.category_id', 'categories.category_id')
            ->leftJoin('competition_types', 'participant_categories.comptype_id', 'competition_types.comptype_id')
            ->leftJoin('round_types', 'participant_categories.roundtype_id', 'round_types.roundtype_id')
            ->leftJoin('conductors as c1', 'participant_categories.conductor_id', 'c1.conductor_id')
            ->leftJoin('conductors as c2', 'participant_categories.conductor_sub', 'c2.conductor_id');

        if ($request->filter_comptype) {
            $participant_categories
                ->where('participant_categories.comptype_id', $request->filter_comptype);
        }

        if ($request->filter_comp) {
            $participant_categories
                ->where('participant_categories.competition_id', $request->filter_comp);
        }

        if ($request->filter_comp && $request->filter_category) {
            $participant_categories
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('categories.category_id', $request->filter_category);
        }

        if ($request->filter_comp && $request->filter_active === '1') {
            $participant_categories
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('participant_categories.is_active', true);
        }

        if ($request->filter_comp && $request->filter_active === '1' && $request->filter_category) {
            $participant_categories
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('participant_categories.is_active', true)
                ->where('categories.category_id', $request->filter_category);
        }

        if ($request->filter_comp && $request->filter_active === '1' && $request->filter_comptype) {
            $participant_categories
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('participant_categories.is_active', true)
                ->where('participant_categories.comptype_id', $request->filter_comptype);
        }

        if ($request->filter_comp && $request->filter_comptype) {
            $participant_categories
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('participant_categories.comptype_id', $request->filter_comptype);
        }

        if ($request->filter_comp && $request->filter_roundtype) {
            $participant_categories
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('participant_categories.roundtype_id', $request->filter_roundtype);
        }

        if ($request->filter_registerid) {
            $participant_categories
                ->where('participant_categories.register_id', 'like', "{$request->filter_registerid}%");
        }

        if ($request->filter_comp && $request->filter_registerid) {
            $participant_categories
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('participant_categories.register_id', 'like', "{$request->filter_registerid}%");
        }

        if ($request->filter_participant) {
            $participant_categories
                ->where('participants.participant_name', 'like', "%{$request->filter_participant}%")
                ->where('participant_categories.is_active', '=', TRUE)
                ->orderBy('competitions.competition_start', 'asc');
        }

        return DataTables::of($participant_categories)
            ->addColumn(
                'action',
                function ($parcat) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('participant_category/' . $parcat->parcat_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $parcat->parcat_id . '" onclick="deletePC($(this));">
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
            ->editColumn('created_at', function ($parcat) {
                return $parcat->created_at ? with(new Carbon($parcat->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($parcat) {
                return $parcat->updated_at ? with(new Carbon($parcat->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('parcat.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['participant'] = DB::table('participants')
            ->select('participants.participant_id', 'participants.participant_name')
            ->orderBy('participants.participant_name', 'asc')
            ->get();

        $data['conductor1'] = DB::table('conductors')
            ->select('conductors.conductor_id', 'conductors.conductor_name')
            ->orderBy('conductors.conductor_name', 'asc')
            ->get();

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->where('competitions.is_active', true)
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['category'] = DB::table('categories')
            ->select('categories.category_id', 'categories.category_name')
            ->orderBy('categories.category_id', 'asc')
            ->get();

        $data['comptype'] = DB::table('competition_types')
            ->select('competition_types.comptype_id', 'competition_types.comtype_name')
            ->orderBy('competition_types.comptype_id', 'asc')
            ->get();

        $data['roundtype'] = DB::table('round_types')
            ->select('round_types.roundtype_id', 'round_types.roundtype_name')
            ->orderBy('round_types.roundtype_id', 'asc')
            ->get();

        return view('view_participant.participant_category.create', $data);
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('parcat.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['participant_category'] = ParticipantCategories::findOrFail($id);

        $event = $data['participant_category']->competition_id;
        $comptype_id = $data['participant_category']->comptype_id;

        $data['city'] = DB::table('cities')
            ->select('cities.city_id', 'cities.city_name', 'provinces.province_name', 'countries.country_name')
            ->join('provinces', 'cities.province_id', 'provinces.province_id')
            ->join('countries', 'provinces.country_id', 'countries.country_id')
            ->orderBy('cities.city_name', 'asc')
            ->get();

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['comptype'] = DB::table('competition_types')
            ->select('competition_types.comptype_id', 'competition_types.comtype_name')
            ->where('competition_types.comptype_id', $comptype_id)
            ->first();

        $data['roundtype'] = DB::table('round_types')
            ->select('round_types.roundtype_id', 'round_types.roundtype_name')
            ->orderBy('round_types.roundtype_id', 'asc')
            ->get();

        $data['participant'] = DB::table('participants')
            ->select('participants.participant_id', 'participants.participant_name')
            ->orderBy('participants.participant_name', 'asc')
            ->get();

        $data['category'] = DB::table('categories')
            ->select('categories.category_id', 'categories.category_name')
            ->orderBy('categories.category_id', 'asc')
            ->get();

        $data['event_schedule'] = DB::table('event_schedules')
            ->select('event_schedules.eventschedule_id', 'event_schedules.schedule_name', 'event_schedules.schedule_desc', 'event_schedules.schedule_date', 'competitions.competition_slug')
            ->join('competitions', 'event_schedules.competition_id', 'competitions.competition_id')
            ->where('event_schedules.schedule_type', '=', 'competition')
            ->where('event_schedules.competition_id', '=', $event)
            ->orderBy('event_schedules.schedule_date', 'asc')
            ->orderBy('event_schedules.start_time', 'asc')
            ->get();

        $conductor1 = $data['participant_category']->conductor_id;
        $conductor2 = $data['participant_category']->conductor_sub;

        $data['conductor1'] = DB::table('conductors')
            ->select('conductors.conductor_id', 'conductors.conductor_name')
            ->where('conductors.conductor_id', '!=', $conductor2)
            ->orderBy('conductors.conductor_name', 'asc')
            ->get();

        $data['conductor2'] = DB::table('conductors')
            ->select('conductors.conductor_id', 'conductors.conductor_name')
            ->where('conductors.conductor_id', '!=', $conductor1)
            ->orderBy('conductors.conductor_name', 'asc')
            ->get();

        return view('view_participant.participant_category.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition name should be choosen !',
                'participant_list.required' => 'Participant name should be choosen !',
                'roundtype_list.required' => 'Round type should be choosen !',
            );

            $rules = array(
                'participant_list' => ['required'],
                'competition_list' => ['required'],
                'roundtype_list' => ['required'],
            );


            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_register_id = $request->input('register_num');
            $new_participant_id = $request->input('participant_list');
            $new_conductor_id = $request->input('conductor_list1') ? $request->input('conductor_list1') : NULL;
            $new_competition_id = $request->input('competition_list');
            $new_category_id = $request->input('category_list') ? $request->input('category_list') : NULL;
            $new_roundtype_id = $request->input('roundtype_list') ? $request->input('roundtype_list') : NULL;
            $new_perform_order = $request->input('perform_order') ? $request->input('perform_order') : NULL;
            $new_is_to_grandprix = $request->input('is_to_gp') ? $request->input('is_to_gp') : NULL;
            $new_is_to_championship = $request->input('is_to_ch') ? $request->input('is_to_ch') : NULL;
            $new_is_gp_winner = $request->input('is_gp_winner') ? $request->input('is_gp_winner') : NULL;
            $new_is_active = $request->input('is_active');
            $new_is_complete = $request->input('is_complete');
            $new_conductor_sub = $request->input('conductor_list2') ? $request->input('conductor_list2') : NULL;
            $new_schedule_id = $request->input('schedule_list') ? $request->input('schedule_list') : NULL;

            ParticipantCategories::findOrFail($id)->update([
                'register_id' => $new_register_id,
                'participant_id' => $new_participant_id,
                'conductor_id' => $new_conductor_id,
                'competition_id' => $new_competition_id,
                'category_id' => $new_category_id,
                'roundtype_id' => $new_roundtype_id,
                'perform_order' => $new_perform_order,
                'is_to_grandprix' => $new_is_to_grandprix ? $new_is_to_grandprix : NULL,
                'is_to_championship' => $new_is_to_championship ? $new_is_to_championship : NULL,
                'is_gp_winner' => $new_is_gp_winner ? $new_is_gp_winner : NULL,
                'is_active' => $new_is_active,
                'is_complete' => $new_is_complete,
                'conductor_sub' => $new_conductor_sub,
                'schedule_id' => $new_schedule_id,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('participant_category.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getCategory($comptype)
    {
        return Categories::where('comptype_id', $comptype)
            ->where('categories.category_id', '!=', 'CY-0006')
            ->orderBy('category_id')
            ->get();
    }

    public function store(Request $request)
    {
        $lastParCar = DB::table('participant_categories')
            ->select('participant_categories.parcat_id')
            ->orderByDesc('participant_categories.parcat_id')
            ->value('participant_categories.parcat_id');

        $order = explode('-', $lastParCar);
        $nextID = (int)$order[1] + 1;
        $parcatId = 'PC-' . $nextID;

        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition name should be choosen !',
                'participant_list.required' => 'Participant name should be choosen !',
                'comptype_list.required' => 'Competition type should be choosen !',
                'roundtype_list.required' => 'Round type should be choosen !',
                'is_active.required' => 'Is active option should be choosen !',
                'is_complete.required' => 'Is complete should be choosen !',

            );

            $rules = array(
                'participant_list' => ['required'],
                'competition_list' => ['required'],
                'comptype_list' => ['required'],
                'roundtype_list' => ['required'],
                'is_active' => ['required'],
                'is_complete' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $register_id = $request->input('register_num');
            $participant_id = $request->input('participant_list');
            $conductor_id = $request->input('conductor_list1') ? $request->input('conductor_list1') : NULL;
            $competition_id = $request->input('competition_list');
            $category_id = $request->input('category_list') ? $request->input('category_list') : NULL;
            $roundtype_id = $request->input('roundtype_list') ? $request->input('roundtype_list') : NULL;
            $perform_order = $request->input('perform_order') ? $request->input('perform_order') : NULL;
            $is_to_grandprix = $request->input('is_to_gp') ? $request->input('is_to_gp') : NULL;
            $is_to_championship = $request->input('is_to_ch') ? $request->input('is_to_ch') : NULL;
            $is_gp_winner = $request->input('is_gp_winner') ? $request->input('is_gp_winner') : NULL;
            $is_active = $request->input('is_active');
            $is_complete = $request->input('is_complete');
            $comptype_id = $request->input('comptype_list') ? $request->input('comptype_list') : NULL;
            $conductor_sub = $request->input('conductor_list2') ? $request->input('conductor_list2') : NULL;
            $schedule_id = $request->input('schedule_list') ? $request->input('schedule_list') : NULL;


            $participant_category = ParticipantCategories::create([
                'parcat_id' => $parcatId,
                'register_id' => $register_id,
                'participant_id' => $participant_id,
                'conductor_id' => $conductor_id,
                'competition_id' => $competition_id,
                'category_id' => $category_id,
                'roundtype_id' => $roundtype_id,
                'perform_order' => $perform_order,
                'is_to_grandprix' => $is_to_grandprix,
                'is_to_championship' => $is_to_championship,
                'is_gp_winner' => $is_gp_winner,
                'is_active' => $is_active,
                'is_complete' => $is_complete,
                'comptype_id' => $comptype_id,
                'conductor_sub' => $conductor_sub,
                'schedule_id' => $schedule_id,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $participant_category->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('participant_category.index')]);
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
        if (!$user || !$user->authorize('parcat.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = ParticipantCategories::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('participant_category.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong.',
            ]);
        }
    }

    public function getEventSchedule($competition_id)
    {
        $schedule = DB::table('event_schedules')
            ->select('event_schedules.eventschedule_id', 'event_schedules.schedule_name', 'event_schedules.schedule_desc', 'event_schedules.schedule_date', 'competitions.competition_slug')
            ->join('competitions', 'event_schedules.competition_id', 'competitions.competition_id')
            ->where('event_schedules.schedule_type', '=', 'competition')
            ->where('competitions.competition_id', '=', $competition_id)
            ->orderBy('event_schedules.schedule_date', 'asc')
            ->orderBy('event_schedules.start_time', 'asc')
            ->get();

        return response()->json($schedule);
    }

    public function getConductor2List($conductor1_id)
    {
        $conductor_list2 = DB::table('conductors')
            ->select('conductors.conductor_id', 'conductors.conductor_name')
            ->where('conductors.conductor_id', '!=', $conductor1_id)
            ->orderBy('conductors.conductor_name', 'asc')
            ->get();

        return response()->json($conductor_list2);
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('parcat.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_parcat_data' => 'required|mimes:xlsx,xls'
        ]);

        try {
            Excel::import(
                new ParcatImport,
                $request->file('import_parcat_data')
            );

            toastr()->success('Data has been import successfully !');
            return redirect()->route('participant_category.index');
        } catch (\Exception $e) {

            toastr()->error($e->getMessage());
            return redirect()->route('participant_category.index');
        }
    }
}
