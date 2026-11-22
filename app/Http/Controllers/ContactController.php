<?php

namespace App\Http\Controllers;
use App\Models\Contact;

class ContactController
{
    public function HalContact(){
        $contacts = Contact::all();
        return view('contact',compact('contacts'));
    }
}
