<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\UserImport;
use App\Models\Users;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('user.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['user'] = DB::table('users')
            ->select('*')
            ->get();

        $data['role'] = DB::table('roles')
            ->select('*')
            ->get();

        return view('view_configuration.user.index', $data);
    }

    public function create()
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('user.create')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['role'] = DB::table('roles')
            ->select('*')
            ->get();

        return view('view_configuration.user.create', $data);
    }

    public function store(Request $request)
    {
        $lastUser = DB::table('users')
            ->select('users.user_id')
            ->orderByDesc('users.user_id')
            ->value('users.user_id');

        if ($lastUser) {
            $lastNumber = (int) substr($lastUser, 4);
            $nextnumber = $lastNumber + 1;
        } else {
            $nextnumber = 1;
        }
        $userID = 'US-' . str_pad($nextnumber, 4, '0', STR_PAD_LEFT);

        try {
            DB::beginTransaction();

            $messages = array(
                'user_name.required' => 'User name must be filled !',
                'user_name.unique' => 'Inputed data has been existed. Please input another name !',
                'user_email.required' => 'Email must be filled !',
                'user_email.unique' => 'Inputed data has been existed. Please input another name !',
                'role_list.required' => 'Role name must be choosen !',
                'user_password.required' => 'Password must be filled !',
                'user_password.min' => 'Password must be minimum 6 word !',
                'user_password_confirm.required' => 'Password must be confirmed !',
                'user_password_confirm.same' => 'Confirm password must be same as password !',

            );

            $rules = array(
                'user_name' => ['required', Rule::unique('users', 'user_name')],
                'user_email' => ['required', Rule::unique('users', 'user_email')],
                'role_list' => ['required', 'not_in:0'],
                'user_password' => ['required', 'min:6'],
                'user_password_confirm' => ['required', 'same:user_password'],
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $user_name = $request->input('user_name');
            $user_email = $request->input('user_email');
            $user_role_name = $request->input('role_list');
            $user_password = Hash::make($request->input('user_password'));
            $user_is_suspended = $request->input('is_suspended');
            $user_is_active = $request->input('is_active');

            $user = Users::create([
                'user_id' => $userID,
                'user_name' => $user_name,
                'user_email' => $user_email,
                'user_role_id' =>  $user_role_name,
                'user_password' => $user_password,
                'user_is_suspended' => $user_is_suspended,
                'user_is_active' => $user_is_active,
                'created_at' => Carbon::now('Asia/Jakarta'),
                'updated_at' => NULL,
            ]);

            $user->save();
            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('user.index')]);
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
        if (!$user || !$user->authorize('user.edit')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $data['user'] = Users::findOrFail($id);

        $data['role'] = DB::table('roles')
            ->select('*')
            ->get();

        return view('view_configuration.user.edit', $data);
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $messages = array(
                'user_name.required' => 'User name must be filled !',
                'user_name.unique' => 'Inputed data has been existed. Please input another name !',
                'user_email.required' => 'Email must be filled !',
                'user_email.unique' => 'Inputed data has been existed. Please input another name !',
                'role_list.required' => 'Role list must be filled !',
                'user_change_password.required' => 'Change password option must be choose !',
                'user_password.min' =>  'New Password must be minimum 6 word !',
                'user_password.required' => 'New password must be filled !',
                'user_password_confirm.same' => 'Confirm password must be same as password !',
                'user_password_confirm.required' => 'Confirm password must be filled !'
            );

            $rules = array(
                'user_name' => ['required', Rule::unique('users', 'user_name')->ignore($id, 'user_id')],
                'user_email' => ['required', Rule::unique('users', 'user_email')->ignore($id, 'user_id')],
                'role_list' => ['required', 'not_in:0'],
                'user_change_password' => ['required'],
                'user_password' => Rule::when(request('user_change_password') === '1', ['required', 'min:6'], ['nullable']),
                'user_password_confirm' => Rule::when(request('user_change_password') === '1', ['required', 'same:user_password'], ['nullable'])
            );

            $validator = Validator::make($request->all(), $rules, $messages);

            if ($validator->fails()) {
                return response()->json(array('status' => 0, 'message' => $validator->errors()->first()));
            }

            $user = Users::findOrFail($id);

            $new_user_name = $request->input('user_name');
            $new_user_email = $request->input('user_email');
            $new_user_role_name = $request->input('role_list');
            $new_user_password = $request->user_change_password == 1 ? Hash::make($request->input('user_password')) : $user->user_password;
            $new_user_is_suspended = $request->input('is_suspended');
            $new_user_is_active = $request->input('is_active');

            Users::findOrFail($id)->update([
                'user_name' => $new_user_name,
                'user_email' => $new_user_email,
                'user_role_id' =>  $new_user_role_name,
                'user_password' => $new_user_password,
                'user_is_suspended' => $new_user_is_suspended,
                'user_is_active' => $new_user_is_active,
                'updated_at' => Carbon::now('Asia/Jakarta'),
            ]);

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('user.index')]);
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
        if (!$user || !$user->authorize('user.index')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $users = DB::table('users')
            ->select('users.user_id', 'users.user_name', 'users.user_email', 'roles.role_name', 'users.user_is_suspended', 'users.user_is_active', 'users.created_at', 'users.updated_at')
            ->join('roles', 'users.user_role_id', 'roles.role_id');

        if ($request->filter_user) {
            $users
                ->where('users.user_name', 'like', "%{$request->filter_user}%");
        }

        if ($request->filter_role) {
            $users
                ->where('roles.role_id', '=', $request->filter_role);
        }

        if ($request->filter_active === '1') {
            $users
                ->where('users.user_is_active', true);
        }

        if ($request->filter_suspended === '1') {
            $users
                ->where('users.user_is_suspended', false);
        }

        if ($request->filter_role && $request->filter_active === '1') {
            $users
                ->where('roles.role_id', '=', $request->filter_role)
                ->where('users.user_is_active', true);
        }

        if ($request->filter_role && $request->filter_suspended === '1') {
            $users
                ->where('roles.role_id', '=', $request->filter_role)
                ->where('users.user_is_suspended', false);
        }
        return DataTables::of($users)
            ->addColumn(
                'action',
                function ($user) {
                    $buttons = '<div class="text-center">
                            <div class = "dropdown">
                                <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <ul class="dropdown-menu">';
                    $buttons .= '<li>
                                <a href="' . url('user/' . $user->user_id . '/edit') . '">
                                    <i class="fa fa-pencil-square-o"></i>&nbsp; ' . 'Edit' . '
                                </a>
                            </li>
                            <li>
                                <a href="javascript:;" data-record-id="' . $user->user_id . '" onclick="deleteUser($(this));">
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
            ->editColumn('created_at', function ($user) {
                return $user->created_at ? with(new Carbon($user->created_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })
            ->editColumn('updated_at', function ($user) {
                return $user->updated_at ? with(new Carbon($user->updated_at))->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : '';
            })

            ->make(true);
    }

    public function destroy($id)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('user.delete')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        DB::beginTransaction();

        try {
            $post = Users::findOrFail($id);
            $post->delete();

            DB::commit();
            return response()->json(['status' => 1, 'intended_url' => route('user.index')]);
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function import(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->authorize('user.import')) {
            toastr()->info('You do not have access to this page !');

            return redirect()->back();
        }

        $request->validate([
            'import_user_data' => 'mimes:xlsx, xls'
        ]);

        try {
            Excel::import(new UserImport, $request->file('import_user_data'));
            toastr()->success('Data has been import successfully !');
            return redirect()->route('user.index');
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return redirect()->route('user.index');
        }
    }
}
