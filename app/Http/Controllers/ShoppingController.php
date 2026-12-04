<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShoppingItem;

class ShoppingController extends Controller
{
    public function index() {
        return view('shopping.index');
    }

    // public function store(Request $request) {
    //     $itemName = $request->input('item_name');
    //     $scheduledDate = $request->input('scheduled_date');
    //     $item = new ShoppingItem();
    //     $item->fill(['item_name' => $itemName, 'scheduled_date' => $scheduledDate]);
    //     $item->save();
    //     return redirect('/shopping');
    // }

    public function edit($id) {
        $editItem = ShoppingItem::find($id);
        return view('shopping.edit', ['editItem' => $editItem]);
    }

    public function updateItem(Request $request, $id) {
        $updatedItem = ShoppingItem::find($id);
        $newItemName = $request->input('item_name');
        $newScheduledDate = $request->input('scheduled_date');
        $updatedItem->item_name = $newItemName;
        $updatedItem->scheduled_date = $newScheduledDate;
        $updatedItem->save();
        return redirect('/shopping');
    }

    public function delete($id) {
        $deleteItem = ShoppingItem::find($id);
        $deleteItem->delete();
        return redirect('/shopping');
    }

    public function getItems(Request $request) {
    $scheduledDate = $request->query('scheduled_date');
    $list = ShoppingItem::where('scheduled_date', $scheduledDate)->get();
    return response()->json($list);
    }

    public function addItem(Request $request) {
        $addedItemName = $request->input('item_name');
        $addedItemScheduledDate = $request->input('scheduled_date');
        $addedItem = new ShoppingItem();
        $addedItem->fill(['item_name' => $addedItemName, 'scheduled_date' => $addedItemScheduledDate]);
        $addedItem->save();
        return response()->json($addedItem);
    }

    public function updateCompleted(Request $request, $id) {
        $updatedItem = ShoppingItem::findOrFail($id);
        $completedItem = $request->input('is_completed');
        $updatedItem->is_completed = $completedItem;
        $updatedItem->save();
        return response()->json($updatedItem);
    }
}
