<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\CategoryCompetitionImport;
use App\Models\CategoryCompetitions;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;
use Flasher\Toastr\Prime\ToastrInterface;
use Illuminate\Support\Facades\Auth;

class CategoryCompetitionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('category_competition.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->orderBy('competitions.competition_start', 'asc')
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->get();

        return view('view_category.category_competition.index', $data);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('category_competition.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['competition'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->where('competitions.is_active', true)
            ->where('competitions.competition_id', '!=', 'CP-0012')
            ->orderBy('competitions.competition_start', 'asc')
            ->get();

        $data['roundtype'] = DB::table('round_types')
            ->select('round_types.roundtype_id', 'round_types.roundtype_name')
            ->where('round_types.roundtype_id', '!=', 'RT-0002')
            ->get();

        $data['category'] = DB::table('categories')
            ->select('categories.category_id', 'categories.category_name')
            ->orderBy('categories.comptype_id', 'asc')
            ->orderBy('categories.category_name', 'asc')
            ->get();

        return view('view_category.category_competition.create', $data);
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'competition_list.required' => 'Competition name must be filled !',
                'category_list.required' => 'Category must be choosen !',
            );

            $rules = array(
                'competition_list' => ['required'],
                'category_list' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $competition_name = $request->input('competition_list');
            $category_name = $request->input('category_list');
            $roundtype_id = $request->input('roundtype_list');

            $lastCC = DB::table('category_competitions')
                ->select('category_competitions.catcomp_id')
                ->orderByDesc('category_competitions.catcomp_id')
                ->value('category_competitions.catcomp_id');

            if ($lastCC) {
                $lastNumber = (int) substr($lastCC, 4);
                $nextnumber = $lastNumber + 1;
            } else {
                $nextnumber = 1;
            }

            foreach ($category_name as $cat) {
                $ccId = 'CA-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

                $catComp = CategoryCompetitions::create([
                    'catcomp_id' => $ccId,
                    'category_id' => $cat,
                    'competition_id' => $competition_name,
                    'awarding_order' => NULL,
                    'roundtype_id' => $roundtype_id ? $roundtype_id : 'RT-0001',
                    'created_at' => Carbon::now('Asia/Jakarta'),
                    'updated_at' => NULL
                ]);

                $nextnumber++;
            }


            $catComp->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('category_competition.index')]);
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
        if (!$user || !$user->authorize('category_competition.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['catcomp'] = CategoryCompetitions::findOrFail($id);

        $competition = $data['catcomp']->competition_id;
        $roundtype = $data['catcomp']->roundtype_id;
        $category = $data['catcomp']->category_id;


        $data['comp'] = DB::table('competitions')
            ->select('competitions.competition_id', 'competitions.competition_slug', 'competitions.competition_fullname')
            ->where('competitions.competition_id', $competition)
            ->first();

        $data['category'] = DB::table('categories')
            ->select('categories.category_id', 'categories.category_name')
            ->where('categories.category_id', $category)
            ->first();

        $data['roundtype'] = DB::table('round_types')
            ->select('round_types.roundtype_id', 'round_types.roundtype_name')
            ->where('round_types.roundtype_id', $roundtype)
            ->first();

        return view('view_category.category_competition.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $new_order = $request->input('awarding_order');

            CategoryCompetitions::findOrFail($id)->update([
                'awarding_order' => $new_order,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('category_competition.index')]);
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
        if (!$user || !$user->authorize('category_competition.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $cat_categories = DB::table('category_competitions')
            ->select(
                'category_competitions.catcomp_id',
                'competitions.competition_slug',
                'competitions.competition_id',
                'categories.category_name',
                'category_competitions.awarding_order',
                'round_types.roundtype_name',
                'category_competitions.created_at',
                'category_competitions.updated_at'
            )
            ->join('competitions', 'category_competitions.competition_id', 'competitions.competition_id')
            ->join('categories', 'category_competitions.category_id', 'categories.category_id')
            ->join('round_types', 'category_competitions.roundtype_id', 'round_types.roundtype_id');

        if ($request->filter_comp) {
            $cat_categories
                ->where('competitions.competition_id', $request->filter_comp);
        }

        return DataTables::of($cat_categories)
            ->addColumn(
                'action',
                function ($cct) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('category_competition/' . $cct->catcomp_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $cct->catcomp_id . '" onclick="deleteCatComp($(this));">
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
            ->editColumn('created_at', function ($cat) {
                return $cat->created_at ? with(new Carbon($cat->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($cat) {
                return $cat->updated_at ? with(new Carbon($cat->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->make(true);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('category_competition.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = CategoryCompetitions::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('category_competition.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function moveAwardingOrder(Request $request)
    {
        $order = $request->input('catcomp_id');
        $direction = $request->input('direction');

        $currentSlide = CategoryCompetitions::find($order);
        if (!$currentSlide) {
            return response()->json(['status' => 0, 'message' => 'Order do not found.']);
        }


        // Cari slide tetangga berdasarkan category_id dan slide_order
        if ($direction === 'up') {
            $targetSlide = CategoryCompetitions::where('competition_id', $currentSlide->competition_id)
                ->where('awarding_order', '<', $currentSlide->awarding_order)
                ->orderBy('awarding_order', 'desc')
                ->first();
        } else {
            $targetSlide = CategoryCompetitions::where('competition_id', $currentSlide->competition_id)
                ->where('awarding_order', '>', $currentSlide->awarding_order)
                ->orderBy('awarding_order', 'asc')
                ->first();
        }

        if (!$targetSlide) {
            return response()->json(['status' => 0, 'message' => 'This is the start / end of the order !']);
        }

        // Tukar nilai awarding_order menggunakan Database Transaction
        DB::transaction(function () use ($currentSlide, $targetSlide) {
            $tempOrder = $currentSlide->awarding_order;

            $currentSlide->awarding_order = $targetSlide->awarding_order;
            $targetSlide->awarding_order = $tempOrder;

            $currentSlide->save();
            $targetSlide->save();
        });

        return response()->json(['status' => 1, 'message' => 'Order has been changed !']);
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('category_competition.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_catcomp_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new CategoryCompetitionImport, $request->file('import_catcomp_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('category_competition.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('category_competition.index');
        }
    }
}
