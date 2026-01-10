<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;


class AuthController extends Controller
{
  public function success() {
    // $contacts = Contact::all();
    $contacts = Contact::Paginate(7);
    return view('admin', compact('contacts'));
  }
}
