<?php

namespace App\Http\Controllers;

use App\Imports\CompetitionImport;
use App\Models\Competitions;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Flasher\Toastr\Prime\ToastrInterface;

class CompetitionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('competition.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        return view('view_competition.competition.index');
    }

    public function create()
    {

        $user = Auth::user();
        if (!$user || !$user->authorize('competition.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        return view('view_competition.competition.create');
    }

    public function store(Request $request)
    {
        $lastComp = DB::table('competitions')
            ->select('competitions.competition_id')
            ->orderByDesc('competitions.competition_id')
            ->value('competitions.competition_id');

        if ($lastComp) {
            $lastNumber = (int) substr($lastComp, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $compId = 'CP-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'competition_name.required' => 'Competition name must be filled !',
                'competition_name.unique' => 'Inputted data has been existed. Please input another data !',
                'competition_slug.required' => 'Competition slug must be filled !',
                'competition_slug.unique' => 'Inputted data has been existed. Please input another data !',
                'start_date.required' => 'Start date must be filled !',
                'start_date.after_or_equal' => 'Start date must today date or after !',
                'end_date.required' => 'End date must be filled !',
                'end_date.after' => 'End date must after start date !',
                'competition_year.required' => 'Competition year must be filled !',
            );

            $rules = array(
                'competition_name' => ['required', Rule::unique('competitions', 'competition_fullname')],
                'competition_slug' => ['required', Rule::unique('competitions', 'competition_slug')],
                'competition_year' => ['required'],
                'start_date' => ['required', Rule::date()->format('d/m/Y')->todayOrAfter()],
                'end_date' => ['required', Rule::date()->format('d/m/Y')->after('start_date')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $competition_name = $request->input('competition_name');
            $competition_slug = $request->input('competition_slug');
            $competition_year = $request->input('competition_year');
            $competition_start = $request->input('start_date');
            $competition_end = $request->input('end_date');
            $is_finished = $request->input('is_finished');
            $competition_website = $request->input('competition_website');
            $is_active = $request->input('is_active');

            $competitions = Competitions::create([
                'competition_id' => $compId,
                'competition_fullname' => $competition_name,
                'competition_slug' => $competition_slug,
                'competition_year' => $competition_year,
                'competition_start' => Carbon::createFromFormat('d/m/Y', $competition_start)->format('Y-m-d'),
                'competition_end' => Carbon::createFromFormat('d/m/Y', $competition_end)->format('Y-m-d'),
                'is_finished' => $is_finished,
                'competition_website' => $competition_website,
                'is_active' => $is_active,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL
            ]);

            $competitions->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('competition.index')]);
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
        if (!$user || !$user->authorize('competition.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = Competitions::findOrFail($id);

        return view('view_competition.competition.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'competition_name.required' => 'Competition name must be filled !',
                'competition_name.unique' => 'Inputted data has been existed. Please input another data !',
                'competition_slug.required' => 'Competition slug must be filled !',
                'competition_slug.unique' => 'Inputted data has been existed. Please input another data !',
                'end_date.after' => 'End date must after start date !',
            );

            $rules = array(
                'competition_name' => ['required', Rule::unique('competitions', 'competition_fullname')->ignore($id, 'competition_id')],
                'competition_slug' => ['required', Rule::unique('competitions', 'competition_slug')->ignore($id, 'competition_id')],
                'end_date' => [Rule::date()->format('d/m/Y')->after('start_date')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_competition_name = $request->input('competition_name');
            $new_competition_slug = $request->input('competition_slug');
            $new_competition_year = $request->input('competition_year');
            $new_competition_start = $request->input('start_date');
            $new_competition_end = $request->input('end_date');
            $new_is_finished = $request->input('is_finished');
            $new_competition_website = $request->input('competition_website');
            $new_is_active = $request->input('is_active');

            Competitions::findOrFail($id)->update([
                'competition_fullname' => $new_competition_name,
                'competition_slug' => $new_competition_slug,
                'competition_year' => $new_competition_year,
                'competition_start' => Carbon::createFromFormat('d/m/Y', $new_competition_start)->format('Y-m-d'),
                'competition_end' => Carbon::createFromFormat('d/m/Y', $new_competition_end)->format('Y-m-d'),
                'is_finished' => $new_is_finished,
                'competition_website' => $new_competition_website,
                'is_active' => $new_is_active,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('competition.index')]);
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
        if (!$user || !$user->authorize('competition.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = Competitions::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('competition.index')]);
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
        if (!$user || !$user->authorize('competition.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $competitions = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_fullname', 'competitions.competition_slug', 'competitions.competition_year', 'competitions.competition_start', 'competitions.competition_end', 'competitions.is_finished', 'competitions.competition_website', 'competitions.is_active', 'competitions.created_at', 'competitions.updated_at');

        if ($request->filter_comp) {
            $competitions
                ->where('competitions.competition_fullname', 'like', "%{$request->filter_comp}%")
                ->orWhere('competitions.competition_slug', 'like', "%{$request->filter_comp}%");
        }

        if ($request->filter_year) {
            $competitions
                ->where('competitions.competition_year', '=', $request->filter_year);
        }

        return DataTables::of($competitions)
            ->addColumn(
                'action',
                function ($competition) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('competition/' . $competition->competition_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $competition->competition_id . '" onclick="deleteComp($(this));">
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
            ->editColumn('created_at', function ($competition) {
                return $competition->created_at ? with(new Carbon($competition->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($competition) {
                return $competition->updated_at ? with(new Carbon($competition->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('competition_start', function ($competition) {
                return $competition->competition_start ? with(new Carbon($competition->competition_start))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y') : '';
            })
            ->editColumn('competition_end', function ($competition) {
                return $competition->competition_end ? with(new Carbon($competition->competition_end))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y') : '';
            })

            ->make(true);
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('competition.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_competition_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new CompetitionImport, $request->file('import_competition_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('competition.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('competition.index');
        }
    }
}
