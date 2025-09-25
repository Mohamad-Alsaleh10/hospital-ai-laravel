<?php
namespace App\Http\Controllers;

use App\Models\Tip;
use Illuminate\Http\Request;

class TipController extends Controller
{
    // عرض جميع النصائح
    public function index()
    {
        $tips = Tip::all();
        return response()->json($tips);
    }

    // إضافة نصيحة جديدة
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $tip = Tip::create($request->all());

        return response()->json($tip, 201); // 201 Created
    }

    // عرض نصيحة معينة
    public function show(Tip $tip)
    {
        return response()->json($tip);
    }

    // تحديث نصيحة
    public function update(Request $request, Tip $tip)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $tip->update($request->all());

        return response()->json($tip);
    }

    // حذف نصيحة
    public function destroy(Tip $tip)
    {
        $tip->delete();

        return response()->json(null, 204); // 204 No Content
    }
}