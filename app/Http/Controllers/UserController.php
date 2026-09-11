<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\UsersImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use App\Services\ActivityService;

class UserController extends Controller
{
    public function importUsers(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);
    
        try {
            $import = new UsersImport;
            Excel::import($import, $request->file('file'));
    
            if ($import->failures()->isNotEmpty()) {
                return response()->json([
                    'status' => false,
                    'errors' => $import->failures(),
                ], 422);
            }
    
            return response()->json([
                'status' => true,
                'message' => 'Users imported successfully'
            ]);
    
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function index()
    {
        return view('admin.users.index');
    }
    public function role_index()
    {
        return view('admin.users.role_permission');
    }
    public function list()
    {
        $users = DB::table('users')
            ->leftJoin('roles', 'users.role_id', '=', 'roles.id')
            ->select('users.*', 'roles.name as role_name')
            ->get();

        foreach ($users as $u) {
            $u->permissions = DB::table('role_permissions')
                ->join('permissions', 'role_permissions.permission_id', '=', 'permissions.id')
                ->where('role_permissions.role_id', $u->role_id)
                ->pluck('permissions.slug')
                ->toArray();
        }

        return response()->json($users);
    }

    public function show($id)
    {
        $user = DB::table('users')->where('id', $id)->first();

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        return response()->json($user);
    }
    public function save(Request $request)
    {
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
        ];

        if ($request->id) {
            $old = DB::table('users')->where('id', $request->id)->first();
            DB::table('users')->where('id', $request->id)->update($data);
            $new = DB::table('users')->where('id', $request->id)->first();
            ActivityService::log($request->portal_id,'Edit', 'users', ['old' => $old, 'new' => $new]);
            return response()->json(['status' => 'updated','message'=>'User Updated Successfully']);
        } else {
            $data['password'] =$pass= rand(11111,99999999); // default pass
            $ids=DB::table('users')->insertGetId($data);
            $new = DB::table('users')->where('id', $ids)->first();
            ActivityService::log($request->portal_id,'Add', 'users', ['old' => $new, 'new' => $new]);

            $new = DB::table('users')->where('id', $request->id)->first();
            $data=['user_name'=>$request->name,'email' => $request->email,'password' => $pass ];
            $email=$request->email;
            $subject='Registration';
            $view='mail.user_register';
            $details=$data;
            $result = (new PHPMailerController)->sendmail($view,$email,$subject,$data);

            return response()->json(['status' => 'added']);
        }
    }

    public function delete(Request $req)
    {
        DB::table('users')->where('id', $req->id)->delete();
        return response()->json(['status' => 'deleted']);
    }
}
