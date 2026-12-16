<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\JuryImport;
use App\Models\Juries;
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

class JuryController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('jury.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        return view('view_jury.jury.index');
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('jury.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $juries = DB::table('juries')
            ->select(
                'juries.jury_id',
                'juries.jury_name',
                'countries.country_name',
                'juries.jury_photo',
                'juries.created_at',
                'juries.updated_at'
            )
            ->join('countries', 'juries.country_id', 'countries.country_id');

        if ($request->filter_jury) {
            $juries
                ->where('juries.jury_name', 'like', "%{$request->filter_jury}%");
        }

        return DataTables::of($juries)
            ->addColumn(
                'action',
                function ($jury) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('jury/' . $jury->jury_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $jury->jury_id . '" onclick="deleteJury($(this));">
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
            ->editColumn('created_at', function ($jr) {
                return $jr->created_at ? with(new Carbon($jr->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($jr) {
                return $jr->updated_at ? with(new Carbon($jr->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('jury.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['country'] = DB::table('countries')
            ->select('countries.country_id', 'countries.country_name')
            ->orderBy('countries.country_name', 'asc')
            ->get();

        return view('view_jury.jury.create', $data);
    }

    public function store(Request $request)
    {
        $lastJury = DB::table('juries')
            ->select('juries.jury_id')
            ->orderByDesc('juries.jury_id')
            ->value('juries.jury_id');

        if ($lastJury) {
            $lastNumber = (int) substr($lastJury, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $juryId = 'JR-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'jury_name.required' => 'Jury name must be filled !',
                'jury_name.unique' => 'Inputted data has been existed. Please input another data !',
                'country_list.required' => 'Country name must be filled !',
                'jury_photo.required' => 'Jury photo must be added !',
                'jury_photo.mimes' => 'Jury photo must be in jpeg, png or jpg format !',
            );

            $rules = array(
                'jury_name' => ['required', Rule::unique('juries', 'jury_name')],
                'country_list' => ['required'],
                'jury_photo' => ['required', 'mimes:jpeg,png,jpg'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $jury_name = $request->input('jury_name');
            $country_name = $request->input('country_list');
            $jury_photo = $request->file('jury_photo')->store('jury', 's3');
            $url_jury_photo = Storage::disk('s3')->url($jury_photo);

            $jury = Juries::create([
                'jury_id' => $juryId,
                'jury_name' => $jury_name,
                'country_id' => $country_name,
                'jury_photo' => $url_jury_photo,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL
            ]);

            $jury->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('jury.index')]);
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
        if (!$user || !$user->authorize('jury.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['jury'] = Juries::findOrFail($id);

        $data['country'] = DB::table('countries')
            ->select('countries.country_id', 'countries.country_name')
            ->get();

        return view('view_jury.jury.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'jury_name.unique' => 'Inputted data has been existed. Please input another data !',
                'new_jury.mimes' => 'Jury must be in jpeg, png or jpg format !',
            );

            $rules = array(
                'jury_name' => [Rule::unique('juries', 'jury_name')->ignore($id, 'jury_id')],
                'new_jury' => ['mimes:jpeg,png,jpg'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $existing_picture = $request->input('existing_jury');

            if ($request->hasFile('new_jury')) {
                $new_picture = $request->file('new_jury')->store('jury', 's3');

                $existing_picture = Storage::disk('s3')->url($new_picture);
            }

            $new_juryname = $request->input('jury_name');
            $new_countryname = $request->input('country_list');

            Juries::findOrFail($id)->update([
                'jury_name' => $new_juryname,
                'country_id' => $new_countryname,
                'jury_photo' => $existing_picture,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('jury.index')]);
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
        if (!$user || !$user->authorize('jury.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = Juries::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('jury.index')]);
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
        if (!$user || !$user->authorize('jury.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_jury_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new JuryImport, $request->file('import_jury_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('jury.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('jury.index');
        }
    }
}
