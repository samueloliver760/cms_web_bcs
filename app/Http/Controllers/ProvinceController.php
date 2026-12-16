<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\ProvinceImport;
use App\Models\Provinces;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Monolog\Logger;
use Yajra\DataTables\Facades\DataTables;
use Flasher\Toastr\Prime\ToastrInterface;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ProvinceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('province.index')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $data['country'] = DB::table('countries')
            ->select('*')
            ->whereNotLike('countries.country_name', '%/%')
            ->get();
        return view('view_location.province.index', $data);
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('province.index')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $provinces = DB::table('provinces')
            ->select('provinces.province_id', 'provinces.province_name', 'countries.country_name', 'provinces.created_at', 'provinces.updated_at')
            ->join('countries', 'provinces.country_id', 'countries.country_id');

        if ($request->filter_province) {
            $provinces
                ->where('provinces.province_name', 'like', "%{$request->filter_province}%");
        }

        if ($request->filter_country) {
            $provinces
                ->where('countries.country_id', '=', $request->filter_country);
        }

        return DataTables::of($provinces)
            ->addColumn(
                'action',
                function ($province) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('province/' . $province->province_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $province->province_id . '" onclick="deleteProvince($(this));">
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
            ->editColumn('created_at', function ($province) {
                return $province->created_at ? with(new Carbon($province->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($province) {
                return $province->updated_at ? with(new Carbon($province->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('province.create')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $data['country'] = DB::table('countries')
            ->select('countries.country_id', 'countries.country_name')
            ->orderBy('countries.country_name', 'asc')
            ->whereNotLike('countries.country_name', '%/%')
            ->get();

        return view('view_location.province.create', $data);
    }

    public function store(Request $request)
    {
        $lastProvince = DB::table('provinces')
            ->select('provinces.province_id')
            ->orderByDesc('provinces.province_id')
            ->value('provinces.province_id');

        if ($lastProvince) {
            $lastNumber = (int) substr($lastProvince, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $provinceId = 'PO-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'province_name.required' => 'Province name must be filled !',
                'province_name.unique' => 'Inputted data has been existed. Please input another data !',
                'country_list.required' => 'Country name must be choosen !',
            );

            $rules = array(
                'province_name' => ['required', Rule::unique('provinces', 'province_name')],
                'country_list' => ['required', 'not_in:0'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $province_name = $request->input('province_name');
            $country_id = $request->input('country_list');

            $province = Provinces::create([
                'province_id' => $provinceId,
                'province_name' => $province_name,
                'country_id' => $country_id,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $province->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('province.index')]);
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
        if (!$user || !$user->authorize('province.edit')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $data['province'] = Provinces::findOrFail($id);

        $data['country'] = DB::table('countries')
            ->select('countries.country_id', 'countries.country_name')
            ->orderBy('countries.country_name', 'asc')
            ->whereNotLike('countries.country_name', '%/%')
            ->get();

        return view('view_location.province.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'province_name.required' => 'Province name must be filled !',
                'province_name.unique' => 'Inputted data has been existed. Please input another data !',
            );

            $rules = array(
                'province_name' => ['required', Rule::unique('provinces', 'province_name')->ignore($id, 'province_id')],

            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_province_name = $request->input('province_name');

            Provinces::findOrFail($id)->update([
                'province_name' => $new_province_name,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('province.index')]);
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
        if (!$user || !$user->authorize('province.delete')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = Provinces::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('province.index')]);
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
        if (!$user || !$user->authorize('province.import')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $request->validate([
            'import_province_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new ProvinceImport, $request->file('import_province_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('province.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('province.index');
        }
    }
}
