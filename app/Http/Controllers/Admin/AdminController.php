<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CreateAdminRequest;
use App\Http\Requests\Admin\UpdateAdminRequest;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin'); //هنا
    }

    protected function ensureSuper(): void
    {
        $user = Auth::guard('admin')->user();
        if (! $user || ! $user->isSuperAdmin()) {
            abort(403);
        }
    }

    public function index()
    {
        $this->ensureSuper();

        $admins = Admin::orderBy('id', 'desc')->get();

            $counts = [
        'admin' => Admin::where('role', 'admin')->count(),
        'author' => Admin::where('role', 'author')->count(),
        'editor' => Admin::where('role', 'editor')->count(),
        'total' => Admin::count(),
        'active' => Admin::where('is_active', true)->count(),
        'inactive' => Admin::where('is_active', false)->count(),
    ];
    
    return view('admin.admins.index', compact('admins', 'counts'));
        // return view('admin.admins.index', compact('admins'));
    }

    public function create()
    {
        $this->ensureSuper();

        return view('admin.admins.create');
    }

    public function store(CreateAdminRequest $request)
    {
        $this->ensureSuper();

        $data = $request->validated();

        Admin::create($data);

        return redirect()->route('admin.admins.index')
            ->with('success', 'تم إنشاء الأدمن بنجاح.');
    }

    public function edit(Admin $admin)
    {
        $this->ensureSuper();

        return view('admin.admins.edit', compact('admin'));
    }

    public function update(UpdateAdminRequest $request, Admin $admin)
    {
        $this->ensureSuper();

        $data = $request->validated();

        // إذا لم يرسَل حقل كلمة المرور، لا نغيِّره
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $admin->update($data);

        return redirect()->route('admin.admins.index')
            ->with('success', 'تم تحديث بيانات الأدمن.');
    }

    public function destroy(Admin $admin)
    {
        $this->ensureSuper();

        // منع حذف السوبر أدمن نفسه خطأ
        $current = Auth::guard('admin')->user();
        if ($current && $current->id === $admin->id) {
            return back()->with('error', 'لا يمكنك حذف حسابك الخاص.');
        }

        $admin->delete();

        return redirect()->route('admin.admins.index')
            ->with('success', 'تم حذف الأدمن بنجاح.');
    }
}
