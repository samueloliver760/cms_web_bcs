<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\EduproImport;
use App\Models\EducationPrograms;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Flasher\Toastr\Prime\ToastrInterface;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Exception;

class EducationProgramController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('edupro.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        return view('view_educationprogram.education_program.index');
    }

    public function datatable(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('edupro.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        $education_programs = DB::table('education_programs')
            ->select(
                'education_programs.edupro_id',
                'education_programs.edupro_name',
                'education_programs.edupro_desc',
                'education_programs.is_participant',
                'education_programs.is_public',
                'education_programs.created_at',
                'education_programs.updated_at'
            );

        if ($request->filter_ep) {
            $education_programs
                ->where('education_programs.edupro_name', 'like', "%{$request->filter_ep}%");
        }

        return DataTables::of($education_programs)
            ->addColumn(
                'action',
                function ($ep) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('education_program/' . $ep->edupro_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $ep->edupro_id . '" onclick="deleteEduPro($(this));">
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
            ->editColumn('created_at', function ($ep) {
                return $ep->created_at ? with(new Carbon($ep->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($ep) {
                return $ep->updated_at ? with(new Carbon($ep->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function edit($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('edupro.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['education_program'] = EducationPrograms::findOrFail($id);

        return view('view_educationprogram.education_program.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'edupro_name.required' => 'Education program name must be filled !',
                'edupro_name.unique' => 'Inputted data has been existed. Please input another data !',
            );

            $rules = array(
                'edupro_name' => ['required', Rule::unique('education_programs', 'edupro_name')->ignore($id, 'edupro_id')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_edupro_name = $request->input('edupro_name');
            $new_edupro_desc = $request->input('edupro_desc');
            $new_is_participant = $request->input('is_participant');
            $new_is_public = $request->input('is_public');

            EducationPrograms::findOrFail($id)->update([
                'edupro_name' => $new_edupro_name,
                'edupro_desc' => $new_edupro_desc ? $new_edupro_desc : NULL,
                'is_participant' => $new_is_participant,
                'is_public' => $new_is_public,
                'updated_at' => Carbon::now('Asia/Jakarta')
            ]);

            DB::commit();
            return response()->json(['status' => 1,  'intended_url' => route('education_program.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('edupro.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        return view('view_educationprogram.education_program.create');
    }

    public function store(Request $request)
    {
        $lastEduPro = DB::table('education_programs')
            ->select('education_programs.edupro_id')
            ->orderByDesc('education_programs.edupro_id')
            ->value('education_programs.edupro_id');

        if ($lastEduPro) {
            $lastNumber = (int) substr($lastEduPro, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $eduProId = 'EP-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'edupro_name.required' => 'Education program name must be filled !',
                'edupro_name.unique' => 'Inputted data has been existed. Please input another data !',
            );

            $rules = array(
                'edupro_name' => ['required', Rule::unique('education_programs', 'edupro_name')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $edupro_name = $request->input('edupro_name');
            $edupro_desc = $request->input('edupro_desc');
            $is_participant = $request->input('is_participant');
            $is_public = $request->input('is_public');

            $edupro = EducationPrograms::create([
                'edupro_id' => $eduProId,
                'edupro_name' => $edupro_name,
                'edupro_desc' => $edupro_desc ? $edupro_desc : NULL,
                'is_participant' => $is_participant,
                'is_public' => $is_public,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $edupro->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('education_program.index')]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('edupro.destroy')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        DB::beginTransaction();

        try {
            $post = EducationPrograms::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('education_program.index')]);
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
        if (!$user || !$user->authorize('edupro.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }
        $request->validate([
            'import_edupro_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new EduproImport, $request->file('import_edupro_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('education_program.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('education_program.index');
        }
    }
}
