<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourismSpot;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class TourismSpotController extends Controller
{
  public function index()
  {
    $spots = TourismSpot::latest()->paginate(10);
    return view('admin.spots.index', compact('spots'));
  }

  public function create()
  {
    return view('admin.spots.create');
  }

  public function store(Request $request)
  {
    $request->validate([
      'name' => 'required|string|max:255',
      'address' => 'required|string|max:255',
      'description' => 'required|string',
      'map_iframe' => 'required|string',
      'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);
    $imagePath = null;
    if ($request->hasFile('image')) {
      $imagePath = $request->file('image')->store('tourism-images', 'public');
    }
    TourismSpot::create([
      'name' => $request->name,
      'slug' => Str::slug($request->name),
      'address' => $request->address,
      'description' => $request->description,
      'map_iframe' => $request->map_iframe,
      'image' => $imagePath,
    ]);
    return redirect()->route('dashboard')->with('success', 'Data wisata berhasil ditambahkan!');
  }

  public function show(string $id) {}

  public function edit(string $id)
  {
    $spot = TourismSpot::findOrFail($id);
    return view('admin.spots.edit', compact('spot'));
  }

  public function update(Request $request, string $id)
  {
    $spot = TourismSpot::findOrFail($id);
    $request->validate([
      'name' => 'required|string|max:255',
      'address' => 'required|string|max:255',
      'description' => 'required|string',
      'map_iframe' => 'required|string',
      'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);
    if ($request->hasFile('image')) {
      if ($spot->image) {
        Storage::disk('public')->delete($spot->image);
      }
      $imagePath = $request->file('image')->store('tourism-images', 'public');
      $spot->image = $imagePath;
    }
    $spot->name = $request->name;
    $spot->slug = Str::slug($request->name);
    $spot->address = $request->address;
    $spot->description = $request->description;
    $spot->map_iframe = $request->map_iframe;
    $spot->save();
    return redirect()->route('dashboard')->with('success', 'Data berhasil diperbarui!');
  }

  public function destroy(string $id)
  {
    $spot = TourismSpot::findOrFail($id);
    if ($spot->image) {
      Storage::disk('public')->delete($spot->image);
    }
    $spot->delete();
    return redirect()->route('dashboard')->with('success', 'Data berhasil dihapus');
  }
}
