<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use Illuminate\Http\Request;

class AdminController extends Controller
{
  public function search(Request $request) {
    $contacts = Contact::query()
        ->keywordSearch($request->keyword)
        ->genderSearch($request->gender)
        ->categorySearch($request->category_id)
        ->dateSearch($request->date)
        ->paginate(7);
    $categories = Category::all();
    return view('admin', compact('contacts', 'categories'));
  }
}
