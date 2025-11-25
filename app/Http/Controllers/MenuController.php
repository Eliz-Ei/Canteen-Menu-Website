<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        // Get current day or selected day from request
        $selectedDay = $request->get('day', strtolower(now()->englishDayOfWeek));
        
        $menuItems = MenuItem::where('is_available', true)
            ->where(function($query) use ($selectedDay) {
                $query->where('day', $selectedDay)
                      ->orWhere('day', 'everyday');
            })
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');
            
        $days = MenuItem::getDays();
        
        return view('menu.index', compact('menuItems', 'days', 'selectedDay'));
    }

    public function create()
    {
        $days = MenuItem::getDays();
        return view('menu.create', compact('days'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'day' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday,everyday',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'calories_range' => 'required|string|max:255',
            'total_fat' => 'required|string|max:255',
            'saturated_fat' => 'required|string|max:255',
            'total_carbohydrates' => 'required|string|max:255',
            'sugars' => 'required|string|max:255',
            'protein' => 'required|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('menu-images', 'public');
        }

        MenuItem::create($validated);

        return redirect()->route('menu.index')->with('success', 'Menu item added successfully!');
    }

    public function export()
    {
        $selectedDay = request()->get('day', strtolower(now()->englishDayOfWeek));
        
        $menuItems = MenuItem::where('is_available', true)
            ->where(function($query) use ($selectedDay) {
                $query->where('day', $selectedDay)
                      ->orWhere('day', 'everyday');
            })
            ->get();
            
        $days = MenuItem::getDays();
        
        return view('menu.export', compact('menuItems', 'days', 'selectedDay'));
    }

    public function exportItem($id)
    {
        $menuItem = MenuItem::findOrFail($id);
        return view('menu.export-item', compact('menuItem'));
    }

    // New method to delete item (soft delete)
    public function destroy($id)
    {
        $menuItem = MenuItem::findOrFail($id);
        $menuItem->delete();

        return redirect()->route('menu.index')->with('success', 'Menu item deleted successfully!');
    }

    // New method to show all items for management
    public function manage()
    {
        $menuItems = MenuItem::withTrashed()
            ->orderBy('day')
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('day');
            
        $days = MenuItem::getDays();
        
        return view('menu.manage', compact('menuItems', 'days'));
    }

    // New method to restore deleted items
    public function restore($id)
    {
        $menuItem = MenuItem::withTrashed()->findOrFail($id);
        $menuItem->restore();

        return redirect()->route('menu.manage')->with('success', 'Menu item restored successfully!');
    }

    // New method to toggle availability
    public function toggleAvailability($id)
    {
        $menuItem = MenuItem::findOrFail($id);
        $menuItem->is_available = !$menuItem->is_available;
        $menuItem->save();

        $status = $menuItem->is_available ? 'available' : 'unavailable';
        return redirect()->route('menu.manage')->with('success', "Menu item marked as {$status}!");
    }

    public function edit($id)
    {
        $menuItem = MenuItem::findOrFail($id);
        $days = MenuItem::getDays();
        return view('menu.edit', compact('menuItem', 'days'));
    }

    // New method to update item
    public function update(Request $request, $id)
{
    $menuItem = MenuItem::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'category' => 'required|string|max:255',
        'day' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday,everyday',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        'calories_range' => 'required|string|max:255',
        'total_fat' => 'required|string|max:255',
        'saturated_fat' => 'required|string|max:255',
        'total_carbohydrates' => 'required|string|max:255',
        'sugars' => 'required|string|max:255',
        'protein' => 'required|string|max:255',
    ]);

    // Handle image removal
    if ($request->has('remove_image') && $request->remove_image == '1') {
        // Delete current image
        if ($menuItem->image && Storage::disk('public')->exists($menuItem->image)) {
            Storage::disk('public')->delete($menuItem->image);
        }
        $validated['image'] = null;
    }
    // Handle new image upload
    else if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($menuItem->image && Storage::disk('public')->exists($menuItem->image)) {
            Storage::disk('public')->delete($menuItem->image);
        }
        $validated['image'] = $request->file('image')->store('menu-images', 'public');
    } else {
        // Keep the existing image if no changes
        $validated['image'] = $menuItem->image;
    }

    $menuItem->update($validated);

    return redirect()->route('menu.manage')->with('success', 'Menu item updated successfully!');
}

    
}