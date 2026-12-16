<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\RoleImport;
use App\Models\Roles;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class RoleController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('role.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['role'] = DB::table('roles')
            ->select('*')
            ->get();

        return view('view_configuration.role.index', $data);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('role.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        return view('view_configuration.role.create');
    }

    public function store(Request $request)
    {
        $lastRole = DB::table('roles')
            ->select('roles.role_id')
            ->orderByDesc('roles.role_id')
            ->value('roles.role_id');

        if ($lastRole) {
            $lastNumber = (int) substr($lastRole, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $roleID = 'RS-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'role_name.required' => 'Role name must be filled !',
                'role_display.required' => 'Role display must be filled !',
                'role_name.unique' => 'Inputed data has been existed. Please input another name !',
            );

            $rules = array(
                'role_name' => ['required', Rule::unique('roles', 'role_name')],
                'role_display' => ['required'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $role_name = $request->input('role_name');
            $role_display = $request->input('role_display');
            $role_desc = $request->input('role_desc');

            $role = Roles::create([
                'role_id' => $roleID,
                'role_name' => $role_name,
                'role_display' => $role_display,
                'role_desc' => $role_desc ? $role_desc : NULL,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $role->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('role.index')]);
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
        if (!$user || !$user->authorize('role.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['role'] = Roles::findOrFail($id);

        return view('view_configuration.role.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'role_name.required' => 'Role name must be filled !',
                'role_name.unique' => 'Inputed data has been existed. Please input another name !',
                'role_display.required' => 'Role display must be filled !'
            );

            $rules = array(
                'role_display' => ['required'],
                'role_name' => ['required', Rule::unique('roles', 'role_name')->ignore($id, 'role_id')],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $new_role_name = $request->input('role_name');
            $new_role_display = $request->input('role_display');
            $new_role_desc = $request->input('role_desc');

            Roles::findOrFail($id)->update([
                'role_name' => $new_role_name,
                'role_display' => $new_role_display,
                'role_desc' => $new_role_desc ? $new_role_desc : NULL,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('role.index')]);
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
        if (!$user || !$user->authorize('role.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = Roles::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('role.index')]);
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
        if (!$user || !$user->authorize('role.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $roles = DB::table('roles')
            ->select('roles.role_id', 'roles.role_name', 'roles.role_display', 'roles.role_desc', 'roles.created_at', 'roles.updated_at');

        if ($request->filter_role) {
            $roles
                ->where('roles.role_name', 'like', "%{$request->filter_role}%");
        }

        if ($request->filter_display) {
            $roles
                ->where('roles.role_display', 'like', "%{$request->filter_display}%");
        }

        return DataTables::of($roles)
            ->addColumn(
                'action',
                function ($role) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('role/' . $role->role_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $role->role_id . '" onclick="deleteRole($(this));">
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
            ->editColumn('created_at', function ($role) {
                return $role->created_at ? with(new Carbon($role->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($role) {
                return $role->updated_at ? with(new Carbon($role->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('role.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }


        $request->validate([
            'import_role_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new RoleImport, $request->file('import_role_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('role.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('role.index');
        }
    }
}
