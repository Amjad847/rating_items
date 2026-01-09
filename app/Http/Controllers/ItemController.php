<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    // صفحة My Items
    public function index()
    {
        if (Auth::user()->isAdmin()) {
            $items = Item::all(); // admin يشوف كل العناصر
        } else {
            $items = Item::where('user_id', Auth::id())->get(); // المستخدم العادي يشوف عناصره فقط
        }

        return view('items.index', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'category'=>'required|string|max:255',
            'price'=>'required|numeric',
            'description'=>'required|string',
            'experience'=>'required|string',
            'image'=>'required|url',
            'firstname'=>'required|string|max:255',
            'lastname'=>'required|string|max:255',
        ]);

        Item::create([
            'title'=>$request->title,
            'category'=>$request->category,
            'price'=>$request->price,
            'description'=>$request->description,
            'experience'=>$request->experience,
            'image'=>$request->image,
            'firstname'=>$request->firstname,
            'lastname'=>$request->lastname,
            'user_id'=>Auth::id(),
        ]);

        return redirect()->back();
    }

    public function edit(Item $item)
    {
        if (!Auth::user()->isAdmin() && $item->user_id !== Auth::id()) {
            abort(403);
        }
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        if (!Auth::user()->isAdmin() && $item->user_id !== Auth::id()) {
            abort(403);
        }

        $item->update($request->all());
        return redirect('/items');
    }

    public function destroy(Item $item)
    {
        if (!Auth::user()->isAdmin() && $item->user_id !== Auth::id()) {
            abort(403);
        }

        $item->delete();
        return redirect()->back();
    }
}
