<?php
namespace App\Http\Controllers\Admin;


use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    protected $userRepo;

    public function __construct(UserRepositoryInterface $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    public function index()
    {
        $users = $this->userRepo->getAll();
        return view('admin.users.index',compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create',compact('roles'));
    }

    public function store(Request $request)
    {

        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6',
            'role_id'=>'required|exists:roles,id'
        ]);
        $this->userRepo->create($data);

        return redirect()->route('admin.users.index')->with('success','User created');
    }

    public function edit($id)
    {
        $user = $this->userRepo->find($id);
        $roles = Role::all();
        return view('admin.users.edit',compact('user','roles'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email,'.$id,
            'password'=>'nullable|confirmed|min:6',
            'role_id'=>'required|exists:roles,id'
        ]);

        $this->userRepo->update($id,$data);

        return redirect()->route('admin.users.index')->with('success','User updated');
    }

    public function destroy($id)
    {
        $this->userRepo->delete($id);

        return redirect()->route('admin.users.index')->with('success','User deleted');
    }
}
