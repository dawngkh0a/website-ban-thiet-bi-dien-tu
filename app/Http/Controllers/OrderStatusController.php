<?php

namespace App\Http\Controllers;

use App\Models\OrderStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderStatusController extends Controller
{
    public function getList()
    {
        $status = OrderStatus::all();
        return view('order_statuses.index', compact('status'));
    }

    public function getCreate()
    {
        return view('order_statuses.create');
    }

    public function postCreate(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:order_statuses'],
        ]);

        $status = new OrderStatus();
        $status->name = $request->name;
        $status->slug = Str::slug($request->name, '-');
        $status->save();

        return redirect()->route('order_statuses');
    }

    public function getEdit($id)
    {
        $status = OrderStatus::findOrFail($id);
        return view('admin.order_statuses.edit', compact('status'));
    }

    public function postEdit(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:order_statuses,name,' . $id],
        ]);

        $status = OrderStatus::findOrFail($id);
        $status->name = $request->name;
        $status->slug = Str::slug($request->name, '-');
        $status->save();

        return redirect()->route('admin.order_statuses');
    }

    public function getDelete($id)
    {
        $status = OrderStatus::findOrFail($id);
        $status->delete();
        return redirect()->route('admin.order_statuses');
    }
}
