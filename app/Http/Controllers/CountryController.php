<?php

namespace App\Http\Controllers;

use App\Imports\CountryImport;
use App\Models\Countries;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Flasher\Toastr\Prime\ToastrInterface;

class CountryController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('country.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        return view('view_location.country.index');
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('country.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        return view('view_location.country.create');
    }

    public function store(Request $request)
    {
        $lastCountry = DB::table('countries')
            ->select('countries.country_id')
            ->orderByDesc('countries.country_id')
            ->value('countries.country_id');

        if ($lastCountry) {
            $lastNumber = (int) substr($lastCountry, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $countryId = 'CO-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'country_name.required' => 'Country name must be filled !',
                'country_name.unique' => 'Inputted data has been existed. Please input another data !',
                'flag.required' => 'Flag must be added !',
                'flag.mimes' => 'Flag must be in jpeg, png or jpg format !',
            );

            $rules = array(
                'country_name' => ['required', Rule::unique('countries', 'country_name')],
                'flag' => ['required', 'mimes:jpeg,png,jpg'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $country_name = $request->input('country_name');
            $flag = $request->file('flag')->store('country_flag', 's3');
            $url_flag = Storage::disk('s3')->url($flag);
            $country_code = $request->input('country_code');


            $country = Countries::create([
                'country_id' => $countryId,
                'country_name' => $country_name,
                'country_flag' => $url_flag,
                'country_code' => $country_code ? $country_code : NULL,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL
            ]);

            $country->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('country.index')]);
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
        if (!$user || !$user->authorize('country.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['country'] = Countries::findOrFail($id);

        return view('view_location.country.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'country_name.required' => 'Country name must be filled !',
                'country_name.unique' => 'Inputted data has been existed. Please input another data !',
                'flag.mimes' => 'Flag must be in jpeg, png or jpg format !',
            );

            $rules = array(
                'country_name' => [Rule::unique('countries', 'country_name')->ignore($id, 'country_id')],
                'flag' => ['mimes:jpeg,png,jpg'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $existing_picture = $request->input('existing_flag');

            if ($request->hasFile('new_flag')) {
                $new_picture = $request->file('new_flag')->store('country_flag', 's3');

                $existing_picture = Storage::disk('s3')->url($new_picture);
            }

            $new_countryname = $request->input('country_name');
            $new_country_code = $request->input('country_code');

            Countries::findOrFail($id)->update([
                'country_name' => $new_countryname,
                'country_flag' => $existing_picture,
                'country_code' => $new_country_code,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('country.index')]);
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
        if (!$user || !$user->authorize('country.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = Countries::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('country.index')]);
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
        if (!$user || !$user->authorize('country.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $countries = DB::table('countries')
            ->select('countries.country_id', 'countries.country_name', 'countries.country_flag', 'countries.country_code', 'countries.created_at', 'countries.updated_at');

        if ($request->filter_country) {
            $countries
                ->where('countries.country_name', 'like', "%{$request->filter_country}%");
        }

        return DataTables::of($countries)
            ->addColumn(
                'action',
                function ($country) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('country/' . $country->country_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $country->country_id . '" onclick="deleteCountry($(this));">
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
            ->editColumn('created_at', function ($cty) {
                return $cty->created_at ? with(new Carbon($cty->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($cty) {
                return $cty->updated_at ? with(new Carbon($cty->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('country.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_country_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new CountryImport, $request->file('import_country_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('country.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('country.index');
        }
    }
}
