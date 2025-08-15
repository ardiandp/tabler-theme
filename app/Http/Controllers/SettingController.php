<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Menu;
use App\Models\MenuRole;
use App\Models\User;
use Hash;

class SettingController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('auth'); // hanya user login
    }

    /* ===================== ROLES ===================== */
    public function roles()
    {
        $roles = Role::all();
        return view('settings.roles.index', compact('roles'));
    }

    public function createRole()
    {
        return view('settings.roles.create');
    }

    public function storeRole(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Role::create($request->only('name'));
        return redirect()->route('settings.roles')->with('success', 'Role created successfully');
    }

    public function editRole(Role $role)
    {
        return view('settings.roles.edit', compact('role'));
    }

    public function updateRole(Request $request, Role $role)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $role->update($request->only('name'));
        return redirect()->route('settings.roles')->with('success', 'Role updated successfully');
    }

    public function deleteRole(Role $role)
    {
        $role->delete();
        return redirect()->route('settings.roles')->with('success', 'Role deleted successfully');
    }

    /* ===================== MENUS ===================== */
    public function menus()
    {
       $menus = Menu::whereNull('parent_id')
    ->with(['children', 'parent'])
    ->orderBy('order')
    ->get();

return view('settings.menus.index', compact('menus'));

    }

    public function createMenu()
    {
        $parents = Menu::whereNull('parent_id')->get();
        return view('settings.menus.create', compact('parents'));
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string',
            'url' => 'nullable|string',
            'parent_id' => 'nullable|integer',
            'order' => 'nullable|integer'
        ]);
        Menu::create($request->all());
        return redirect()->route('settings.menus')->with('success', 'Menu created successfully');
    }

    public function editMenu(Menu $menu)
    {
        $parents = Menu::whereNull('parent_id')->where('id', '!=', $menu->id)->get();
        return view('settings.menus.edit', compact('menu', 'parents'));
    }

    public function updateMenu(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string',
            'url' => 'nullable|string',
            'parent_id' => 'nullable|integer',
            'order' => 'nullable|integer'
        ]);
        $menu->update($request->all());
        return redirect()->route('settings.menus')->with('success', 'Menu updated successfully');
    }

    public function deleteMenu(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('settings.menus')->with('success', 'Menu deleted successfully');
    }

    /* ===================== MENU_ROLE ===================== */
    public function menuRoles()
    {
        $menuRoles = MenuRole::with(['role', 'menu'])->get();
        return view('settings.menu_roles.index', compact('menuRoles'));
    }

    public function createMenuRole()
    {
        $roles = Role::all();
        $menus = Menu::all();
        return view('settings.menu_roles.create', compact('roles', 'menus'));
    }

    public function storeMenuRole(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'menu_id' => 'required|exists:menus,id'
        ]);
        MenuRole::create($request->all());
        return redirect()->route('settings.menu_roles')->with('success', 'Menu Role created successfully');
    }

    public function deleteMenuRole(MenuRole $menuRole)
    {
        $menuRole->delete();
        return redirect()->route('settings.menu_roles')->with('success', 'Menu Role deleted successfully');
    }

    
    /* ===================== USERS ===================== */
    public function users()
    {
        $users = User::with('role')->get();
        return view('settings.users.index', compact('users'));
    }

    public function createUser()
    {
        $roles = Role::all();
        return view('settings.users.create', compact('roles'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role_id' => 'required|exists:roles,id',
        ]);
        User::create($request->all() + ['password' => Hash::make($request->password)]);
        return redirect()->route('settings.users')->with('success', 'User created successfully');
    }

    public function editUser(User $user)
    {
        $roles = Role::all();
        return view('settings.users.edit', compact('user', 'roles'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role_id' => 'required|exists:roles,id',
        ]);
        
        $data = $request->except('password');

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        
        return redirect()->route('settings.users')->with('success', 'User updated successfully');
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        return redirect()->route('settings.users')->with('success', 'User deleted successfully');
    }

    // ini adalah menu roles
     public function menuRolesIndex()
    {
        $roles = Role::all();
        return view('settings.menu_roles.index', compact('roles'));
    }

    public function menuRolesEdit(Role $role)
    {
        $menus = Menu::whereNull('parent_id')->with('children')->orderBy('order')->get();
        $roleMenus = $role->menus()->pluck('menus.id')->toArray();

        return view('settings.menu_roles.edit', compact('role', 'menus', 'roleMenus'));
    }

    public function menuRolesUpdate(Request $request, Role $role)
    {
        $role->menus()->sync($request->menu_ids ?? []);

        return redirect()->route('settings.menu_roles.index')->with('success', 'Menu role updated successfully.');
    }
}
