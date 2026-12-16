<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\CategoryImport;
use App\Models\Categories;
use App\Models\Participants;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use Flasher\Toastr\Prime\ToastrInterface;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('category.index')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $data['competition_type'] = DB::table('competition_types')
            ->select('*')
            ->get();

        return view('view_category.category.index', $data);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('category.create')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $data['comp_type'] = DB::table('competition_types')
            ->select('competition_types.comptype_id', 'competition_types.comtype_name')
            ->orderBy('competition_types.comtype_name', 'asc')
            ->get();

        return view('view_category.category.create', $data);
    }

    public function store(Request $request)
    {
        $lastCategory = DB::table('categories')
            ->select('categories.category_id')
            ->orderByDesc('categories.category_id')
            ->value('categories.category_id');

        if ($lastCategory) {
            $lastNumber = (int) substr($lastCategory, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $categoryId = 'CY-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'comptype_list.required' => 'Competition type must be choosen !',
                'category_name.required' => 'Category name must be filled !',
                'table_code.required' => 'Table code must be filled !',
                'category_name.unique' => 'Inputted data has been existed. Please input another data !',
                'table_code.unique' => 'Inputted data has been existed. Please input another data !'
            );

            $rules = array(
                'comptype_list' => ['required', 'not_in:0'],
                'category_name' => ['required', Rule::unique('categories', 'category_name')],
                'table_code' => ['required', Rule::unique('categories', 'table_code')]
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $comptype_id = $request->input('comptype_list');
            $category_name = $request->input('category_name');
            $description = $request->input('category_desc');
            $category_code = $request->input('category_code');
            $table_code = $request->input('table_code');
            $alt_desc = $request->input('category_alt_desc');

            $category = Categories::create([
                'category_id' => $categoryId,
                'comptype_id' => $comptype_id,
                'category_name' => $category_name,
                'description' => $description ? $description : NULL,
                'category_code' => $category_code ? $category_code : NULL,
                'table_code' => $table_code,
                'alternative_desc' => $alt_desc ? $alt_desc : NULL,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL
            ]);

            $category->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('category.index')]);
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
        if (!$user || !$user->authorize('category.index')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $categories = DB::table('categories')
            ->select(
                'categories.category_id',
                'competition_types.comptype_id',
                'competition_types.comtype_name',
                'categories.category_name',
                'categories.description',
                'categories.alternative_desc',
                'categories.category_code',
                'categories.table_code',
                'categories.created_at',
                'categories.updated_at'
            )
            ->join('competition_types', 'categories.comptype_id', 'competition_types.comptype_id');

        if ($request->filter_comptype) {
            $categories
                ->where('categories.comptype_id', $request->filter_comptype);
        }

        if ($request->filter_category) {
            $categories
                ->where('categories.category_name', 'like', "%{$request->filter_category}%");
        }

        return DataTables::of($categories)
            ->addColumn(
                'action',
                function ($cat) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('category/' . $cat->category_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $cat->category_id . '" onclick="deleteCategory($(this));">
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

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('category.edit')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $data['category'] = Categories::findOrFail($id);

        $data['comptype'] = DB::table('competition_types')
            ->select('competition_types.comptype_id', 'competition_types.comtype_name')
            ->get();

        return view('view_category.category.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'comptype_list.required' => 'Competition type must be choosen !',
                'category_name.required' => 'Category name must be filled !',
                'table_code.required' => 'Table code must be filled !',
                'category_name.unique' => 'Inputted data has been existed. Please input another data !',
                'table_code.unique' => 'Inputted data has been existed. Please input another data !'
            );

            $rules = array(
                'comptype_list' => ['required', 'not_in:0'],
                'category_name' => ['required', Rule::unique('categories', 'category_name')->ignore($id, 'category_id')],
                'table_code' => ['required', Rule::unique('categories', 'table_code')->ignore($id, 'category_id')]
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_comptype_id = $request->input('comptype_list');
            $new_category_name = $request->input('category_name');
            $new_description = $request->input('category_desc');
            $new_category_code = $request->input('category_code');
            $new_table_code = $request->input('table_code');
            $new_alt_desc = $request->input('category_alt_desc');

            Categories::findOrFail($id)->update([
                'comptype_id' => $new_comptype_id,
                'category_name' => $new_category_name,
                'description' => $new_description,
                'category_code' => $new_category_code,
                'table_code' => $new_table_code,
                'alternative_desc' => $new_alt_desc,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('category.index')]);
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
        if (!$user || !$user->authorize('category.delete')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = Categories::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'message' => 'Selected category data has been deleted !', 'intended_url' => route('category.index')]);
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
        if (!$user || !$user->authorize('category.import')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $request->validate([
            'import_category_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new CategoryImport, $request->file('import_category_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('category.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('category.index');
        }
    }
}
