<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\UnparScholarImport;
use App\Models\Cities;
use App\Models\UnparScholarships;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Flasher\Toastr\Prime\ToastrInterface;

class UnparScholarshipController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('unpar_scholar.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('*')
            ->orderBy('competitions.competition_start')
            ->where('competition_start', '>=', '2025-10-01')
            ->whereNot('competition_slug', 'like', 'CBCC%')
            ->whereNot('competition_slug', 'like', 'SSCC%')
            ->whereNot('competition_slug', 'like', 'Conf%')
            ->get();

        $data['category'] = DB::table('categories')
            ->select('*')
            ->whereIn('category_id', ['CY-0003', 'CY-0004', 'CY-0007', 'CY-0009', 'CY-0010', 'CY-0011', 'CY-0012', 'CY-0015', 'CY-0023', 'CY-0024', 'CY-0025', 'CY-0026', 'CY-0027', 'CY-0028'])
            ->orderBy('categories.category_id')
            ->get();

        return view('view_unpar_scholarship.unpar_scholarship.index', $data);
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('unpar_scholar.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $unpar_scholars = DB::table('unpar_scholarships')
            ->select(
                'unpar_scholarships.scholarship_id',
                'participants.participant_name',
                'categories.category_name',
                'competitions.competition_slug',
                'round_types.roundtype_name',
                'unpar_scholarships.scholarship_value',
                'unpar_scholarships.created_at',
                'unpar_scholarships.updated_at'
            )
            ->join('participant_categories', 'unpar_scholarships.parcat_id', 'participant_categories.parcat_id')
            ->join('round_types', 'participant_categories.roundtype_id', 'round_types.roundtype_id')
            ->join('categories', 'participant_categories.category_id', 'categories.category_id')
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id');

        if ($request->filter_comp) {
            $unpar_scholars
                ->where('competitions.competition_id', $request->filter_comp);
        }

        if ($request->filter_category) {
            $unpar_scholars
                ->where('categories.category_id', $request->filter_category);
        }

        if ($request->filter_participant) {
            $unpar_scholars
                ->where('participants.participant_name', 'like', "%{$request->filter_participant}%");
        }

        if ($request->filter_comp && $request->filter_participant) {
            $unpar_scholars
                ->where('competitions.competition_id', $request->filter_comp)
                ->where('participants.participant_name', 'like', "%{$request->filter_participant}%");
        }

        if ($request->filter_comp && $request->filter_category) {
            $unpar_scholars
                ->where('competitions.competition_id', $request->filter_comp)
                ->where('categories.category_id', $request->filter_category);
        }

        return DataTables::of($unpar_scholars)
            ->addColumn(
                'action',
                function ($unsc) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('unpar_scholar/' . $unsc->scholarship_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $unsc->scholarship_id . '" onclick="deleteUS($(this));">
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
            ->editColumn('created_at', function ($unsc) {
                return $unsc->created_at ? with(new Carbon($unsc->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($unsc) {
                return $unsc->updated_at ? with(new Carbon($unsc->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('unpar_scholar.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->where('competition_start', '>=', '2025-10-01')
            ->whereNot('competition_slug', 'like', 'CBCC%')
            ->whereNot('competition_slug', 'like', 'SSCC%')
            ->whereNot('competition_slug', 'like', 'Conf%')
            ->where('competitions.is_active', true)
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        return view('view_unpar_scholarship.unpar_scholarship.create', $data);
    }

    public function store(Request $request)
    {
        $lastUnparScholar = DB::table('unpar_scholarships')
            ->select('unpar_scholarships.scholarship_id')
            ->orderByDesc('unpar_scholarships.scholarship_id')
            ->value('unpar_scholarships.scholarship_id');

        if ($lastUnparScholar) {
            $lastNumber = (int) substr($lastUnparScholar, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $scholarshipId = 'SH-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition name must be choosen !',
                'participant_list.required' => 'Participant name must be choosen !',
                'value_list.required' => 'Scholarship value must be choosen !',
            );

            $rules = array(
                'competition_list' => ['required'],
                'participant_list' => ['required'],
                'value_list' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $parcat_id = $request->input('participant_list');
            $value = $request->input('value_list');

            $unparScholar = UnparScholarships::create([
                'scholarship_id' => $scholarshipId,
                'parcat_id' => $parcat_id,
                'scholarship_value' => $value,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $unparScholar->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('unpar_scholar.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }
    public function getParticipant($competition_id)
    {
        $participants = DB::table('participant_categories')
            ->select('participant_categories.register_id', 'participants.participant_name', 'categories.category_name', 'participant_categories.roundtype_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->join('categories', 'participant_categories.category_id', 'categories.category_id')
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->where('participant_categories.competition_id', $competition_id)
            ->where('participant_categories.is_active', true)
            ->whereIn('category_id', ['CY-0003', 'CY-0004', 'CY-0007', 'CY-0009', 'CY-0010', 'CY-0011', 'CY-0012', 'CY-0015', 'CY-0023', 'CY-0024', 'CY-0025', 'CY-0026', 'CY-0027', 'CY-0028'])
            ->orderBy('participant_categories.register_id', 'asc')
            ->get();

        return response()->json($participants);
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('unpar_scholar.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['unpar_scholar'] = UnparScholarships::findOrFail($id);

        $data['competition'] = DB::table('unpar_scholarships')
            ->select('competitions.competition_slug', 'competitions.competition_fullname')
            ->join('participant_categories', 'unpar_scholarships.parcat_id', 'participant_categories.parcat_id')
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->where('unpar_scholarships.scholarship_id', $id)
            ->first();

        $competitionID = DB::table('unpar_scholarships')
            ->select('competitions.competition_id')
            ->join('participant_categories', 'unpar_scholarships.parcat_id', 'participant_categories.parcat_id')
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->where('unpar_scholarships.scholarship_id', $id)
            ->first();

        $data['participants'] = DB::table('participant_categories')
            ->select('participant_categories.parcat_id', 'participant_categories.register_id', 'participants.participant_name', 'categories.category_name', 'participant_categories.roundtype_id')
            ->join('participants', 'participant_categories.participant_id', 'participants.participant_id')
            ->join('categories', 'participant_categories.category_id', 'categories.category_id')
            ->join('competitions', 'participant_categories.competition_id', 'competitions.competition_id')
            ->where('participant_categories.is_active', true)
            ->whereIn('categories.category_id', ['CY-0003', 'CY-0004', 'CY-0007', 'CY-0009', 'CY-0010', 'CY-0011', 'CY-0012', 'CY-0015', 'CY-0023', 'CY-0024', 'CY-0025', 'CY-0026', 'CY-0027', 'CY-0028'])
            ->where('competitions.competition_id', $competitionID->competition_id)
            ->orderBy('participant_categories.register_id', 'asc')
            ->get();

        $data['competitionId'] = DB::table('participant_categories')
            ->select('participant_categories.competition_id')
            ->where('participant_categories.parcat_id', $data['unpar_scholar']->parcat_id)
            ->first();

        return view('view_unpar_scholarship.unpar_scholarship.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'participant_list.required' => 'Participant name must be choosen !',
                'value_list.required' => 'Value list must be choosen !',
            );

            $rules = array(
                'participant_list' => ['required', 'not_in:0'],
                'value_list' => ['required', 'not_in:0'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_parcat_id = $request->input('participant_list');
            $new_value = $request->input('value_list');

            UnparScholarships::findOrFail($id)->update([
                'parcat_id' => $new_parcat_id,
                'scholarship_value' => $new_value,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('unpar_scholar.index')]);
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
        if (!$user || !$user->authorize('unpar_scholar.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = UnparScholarships::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('unpar_scholar.index')]);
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
        if (!$user || !$user->authorize('unpar_scholar.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_unpar_scholar_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new UnparScholarImport, $request->file('import_unpar_scholar_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('unpar_scholar.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('unpar_scholar.index');
        }
    }
}
