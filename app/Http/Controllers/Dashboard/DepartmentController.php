<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function show(): View
    {
        $departments = Department::all();
        return view('DashboardAdmin.departments.departments', compact('departments'));
    }

    public function create(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'department' => 'required|unique:departments,name|max:255|string',
            'description' => 'nullable|string|max:255',
        ]);

        Department::create([
            'name' => $data['department'],
            'description' => $data['description'],
        ]);

        \Flasher\Toastr\Prime\toastr('با موفقیت ساخته شد', 'success');
        return back();
    }

    public function destroy(string $lang, Department $department): RedirectResponse
    {
        if ($department->name == 'پشتیبانی سایت' || $department->name == 'پشتیبانی فنی') {
            \Flasher\Toastr\Prime\toastr('پشتیبانی های سیستمی قابل حذف شدن نیست', 'error');
            return back();
        }

        $department->delete();

        \Flasher\Toastr\Prime\toastr('با موفقیت حذف شد', 'success');
        return back();
    }

    public function editForm(string $lang, Department $department): View
    {
        return view('DashboardAdmin.departments.edit-department',compact('department'));
    }

    public function update(string $lang, Department $department , Request $request): RedirectResponse
    {
        $data = $request->validate([
            'department' => ['required','string','max:255',Rule::unique('departments','name')->ignore($department->id)],
            'description' => 'nullable|string|max:255',
        ]);

        $department->update([
            'name' => $data['department'],
            'description' => $data['description'],
        ]);

        \Flasher\Toastr\Prime\toastr('با موفقیت ویرایش شد','success');
        return back();

    }
}
