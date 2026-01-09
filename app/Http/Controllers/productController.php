<?php

namespace App\Http\Controllers;

use App\Models\Item;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function home(Request $request)
{
    // جلب الحد الأقصى للسعر من قاعدة البيانات
    $maxPrice = Item::max('price') ?? 0;

    // جلب الحد الأدنى من الـ slider (أو 0 إذا ما موجود)
    $minPrice = floatval($request->price ?? 0);

    // جلب العناصر مع الفلاتر (اختياري)
    $items = Item::query()
        ->when($request->filled('search'), fn($q) => $q->where('title', 'like', '%' . $request->search . '%'))
        ->when($request->filled('category'), fn($q) => $q->where('category', $request->category))
        ->when($request->filled('price'), fn($q) => $q->where('price', '>=', $minPrice)->where('price', '<=', $maxPrice))
        ->get();

    return view('welcome', compact('items', 'maxPrice'));
}


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'experience' => 'required|string',
            'image' => 'required|url',
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
        ]);

        Item::create([
            'title' => $request->title,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'experience' => $request->experience,
            'image' => $request->image,
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
        ]);

        return redirect('/')->with('success', 'Item added successfully!');
    }
}


