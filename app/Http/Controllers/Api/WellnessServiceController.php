<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WellnessService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class WellnessServiceController extends Controller
{
    // =========================
    // PUBLIC (Landing Page)
    // =========================
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => WellnessService::all()
        ]);
    }

    public function showBySlug($slug)
    {
        $service = WellnessService::where('slug', $slug)->firstOrFail();

        return response()->json([
            'status' => true,
            'data' => $service
        ]);
    }

    // =========================
    // DASHBOARD (JWT)
    // =========================
    public function dashboardIndex()
    {
        return response()->json([
            'status' => true,
            'data' => WellnessService::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:150',
            'description' => 'required',
            'price'       => 'required|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $service = WellnessService::create([
            'slug'        => Str::slug($request->name),
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Service berhasil ditambahkan',
            'data' => $service
        ], 201);
    }

    public function show($id)
    {
        return response()->json([
            'status' => true,
            'data' => WellnessService::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $service = WellnessService::findOrFail($id);

        $service->update([
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'description' => $request->description,
            'price'       => $request->price
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Service berhasil diupdate',
            'data' => $service
        ]);
    }

    public function destroy($id)
    {
        WellnessService::findOrFail($id)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Service berhasil dihapus'
        ]);
    }
}
