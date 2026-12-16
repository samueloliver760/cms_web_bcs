<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\CityImport;
use App\Models\Cities;
use App\Models\Provinces;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Flasher\Toastr\Prime\ToastrInterface;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class CityController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('city.index')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $data['country'] = DB::table('countries')
            ->select('*')
            ->whereNotLike('countries.country_name', '%/%')
            ->orderBy('countries.country_name', 'asc')
            ->get();

        return view('view_location.city.index', $data);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('city.create')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $data['city'] = DB::table('cities')
            ->select('cities.city_id', 'cities.city_name')
            ->orderBy('cities.city_name', 'asc')
            ->get();

        $data['country'] = DB::table('countries')
            ->select('countries.country_id', 'countries.country_name')
            ->orderBy('countries.country_name', 'asc')
            ->whereNotLike('countries.country_name', '%/%')
            ->get();

        $data['province'] = DB::table('provinces')
            ->select('provinces.province_id', 'provinces.province_name')
            ->orderBy('provinces.province_name', 'asc')
            ->get();

        return view('view_location.city.create', $data);
    }

    public function store(Request $request)
    {
        $lastCity = DB::table('cities')
            ->select('cities.city_id')
            ->orderByDesc('cities.city_id')
            ->value('cities.city_id');

        if ($lastCity) {
            $lastNumber = (int) substr($lastCity, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $cityId = 'CI-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'city_name.required' => 'City name must be filled !',
                'city_name.unique' => 'Inputted data has been existed. Please input another data !',
                'province_list.required' => 'Province name must be filled ! (For Indonesia based cities) !',
                'city_type.required' => 'City type must be choosen ! (For Indonesia based cities) !',
            );

            $rules = array(
                'city_name' => ['required', Rule::unique('cities', 'city_name')],
                'province_list' => Rule::when(request('country_list') === 'CO-0001', ['required', 'not_in:0'], ['nullable']),
                'city_type' => Rule::when(request('country_list') === 'CO-0001', ['required', 'not_in:0'], ['nullable'])
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $city_name = $request->input('city_name');
            $country_id = $request->input('country_list');
            $province_id = $request->input('province_list');
            $city_type = $request->input('city_type');

            $city = Cities::create([
                'city_id' => $cityId,
                'city_name' => $city_name,
                'country_id' => $country_id,
                'province_id' => $province_id,
                'city_type' => $city_type == null ? '-' : $city_type,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $city->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('city.index')]);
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
        if (!$user || !$user->authorize('city.edit')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $data['city'] = Cities::findOrFail($id);

        $data['country'] = DB::table('countries')
            ->select('countries.country_id', 'countries.country_name')
            ->orderBy('countries.country_name', 'asc')
            ->whereNotLike('countries.country_name', '%/%')
            ->get();

        $data['province'] = DB::table('provinces')
            ->select('provinces.province_id', 'provinces.province_name')
            ->orderBy('provinces.province_name', 'asc')
            ->get();

        return view('view_location.city.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'city_name.required' => 'City name must be filled !',
                'city_name.unique' => 'Inputted data has been existed. Please input another data !',
                'province_list.required' => 'Province name must be filled ! (For Indonesia based cities) !',
                'city_type.required' => 'City type must be choosen ! (For Indonesia based cities) !',
            );

            $rules = array(
                'city_name' => ['required', Rule::unique('cities', 'city_name')->ignore($id, 'city_id')],
                'province_list' => Rule::when(request('province') === '1', ['required', 'not_in:0'], ['nullable']),
                'city_type' => Rule::when(request('city_type') === '1', ['required', 'not_in:0'], ['nullable'])
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_cityname = $request->input('city_name');
            $new_province_list = $request->input('province_list');
            $new_city_type = $request->input('city_type');

            Cities::findOrFail($id)->update([
                'city_name' => $new_cityname,
                'province_id' => $new_province_list ?  $new_province_list : '',
                'city_type' => $new_city_type ? $new_city_type : '-',
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1,  'intended_url' => route('city.index')]);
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
        if (!$user || !$user->authorize('city.index')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $cities = DB::table('cities')
            ->select('cities.city_id', 'provinces.province_name', 'countries.country_name', 'cities.city_name', 'cities.city_type', 'cities.created_at', 'cities.updated_at')
            ->leftJoin('provinces', 'cities.province_id', 'provinces.province_id')
            ->leftJoin('countries', 'cities.country_id', 'countries.country_id');

        if ($request->filter_city) {
            $cities
                ->where('cities.city_name', 'like', "%{$request->filter_city}%");
        }

        if ($request->filter_country) {
            $cities
                ->where('countries.country_id', $request->filter_country);
        }

        return DataTables::of($cities)
            ->addColumn(
                'action',
                function ($city) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('city/' . $city->city_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $city->city_id . '" onclick="deleteCity($(this));">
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
            ->editColumn('created_at', function ($city) {
                return $city->created_at ? with(new Carbon($city->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($city) {
                return $city->updated_at ? with(new Carbon($city->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('city.delete')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = Cities::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('city.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getProvince($country_id)
    {
        $provinces = DB::table('provinces')
            ->select('provinces.province_id', 'provinces.province_name', 'provinces.country_id', 'countries.country_name')
            ->join('countries', 'provinces.country_id', 'countries.country_id')
            ->where('provinces.country_id', $country_id)
            ->orderBy('provinces.province_name', 'asc')
            ->get();

        return response()->json($provinces);
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('city.import')) {
            toastr()->info('You do not have access to this feature !');
            return redirect()->back();
        }

        $request->validate([
            'import_city_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new CityImport, $request->file('import_city_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('city.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('city.index');
        }
    }
}
