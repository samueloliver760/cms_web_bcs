<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class ParCatListController extends Controller
{
    public function index()
    {


        $data['competition_type'] = DB::table('competition_types')
            ->select('*')
            ->get();

        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['category'] = DB::table('categories')
            ->select('*')
            ->orderBy('categories.category_id', 'asc')
            ->get();

        $data['round_type'] = DB::table('round_types')
            ->select('*')
            ->get();


        return view('view_data.parcat_list.index', $data);
    }

    public function datatable(Request $request)
    {
        $performance_order = DB::table('participant_categories')
            ->select(
                'competitions.competition_slug',
                'participant_categories.parcat_id',
                'participant_categories.register_id',
                'participants.participant_id',
                'participants.participant_name',
                'c1.conductor_name AS conductor_main_name',
                'c2.conductor_name AS conductor_sub_name',
                'c1.conductor_id AS conductor_main_id',
                'c2.conductor_id AS conductor_sub_id',
                'round_types.roundtype_name',
                'round_types.roundtype_id',
                'categories.category_name',
                'categories.category_id',
            )
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->leftJoin('conductors as c1', 'participant_categories.conductor_id', 'c1.conductor_id')
            ->leftJoin('conductors as c2', 'participant_categories.conductor_sub', 'c2.conductor_id')
            ->leftJoin('cities', 'participants.city_id', 'cities.city_id')
            ->leftJoin('provinces', 'cities.province_id', 'provinces.province_id')
            ->leftJoin('countries', 'cities.country_id', 'countries.country_id')
            ->leftJoin('songs', 'participant_categories.parcat_id', 'songs.parcat_id')
            ->leftJoin('event_schedules', 'participant_categories.schedule_id', 'event_schedules.eventschedule_id')
            ->leftJoin('categories', 'participant_categories.category_id', 'categories.category_id')
            ->leftJoin('competition_types', 'participant_categories.comptype_id', 'competition_types.comptype_id')
            ->leftJoin('round_types', 'participant_categories.roundtype_id', 'round_types.roundtype_id')
            ->where('participant_categories.is_active', '=', true)
            ->where('participant_categories.register_id', '!=', NULL);

        if ($request->filter_comp) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp);
        }

        if ($request->filter_comp && $request->filter_comptype) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('competition_types.comptype_id', $request->filter_comptype);
        }

        if ($request->filter_participant) {
            $performance_order
                ->where('participants.participant_name', 'like', "%{$request->filter_participant}%");
        }

        if ($request->filter_registerid) {
            $performance_order
                ->where('participant_categories.register_id', 'like', "{$request->filter_registerid}%");
        }

        if ($request->filter_comp && $request->filter_registerid) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('participant_categories.register_id', 'like', "{$request->filter_registerid}%");
        }

        if ($request->filter_category) {
            $performance_order
                ->where('categories.category_id', '=', $request->filter_category);
        }

        if ($request->filter_comp && $request->filter_category) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('categories.category_id', '=', $request->filter_category);
        }

        if ($request->filter_comp && $request->filter_category && $request->filter_comptype) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('categories.category_id', '=', $request->filter_category)
                ->where('competition_types.comptype_id', $request->filter_comptype);
        }

        if ($request->filter_comp && $request->filter_roundtype) {
            $performance_order
                ->where('participant_categories.competition_id', $request->filter_comp)
                ->where('participant_categories.roundtype_id', $request->filter_roundtype);
        }

        return DataTables::of($performance_order)
            ->make(true);
    }
}
