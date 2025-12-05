<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Contact;
use App\Models\ContactForm;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function AdminContact(): View
    {
        $contacts = Contact::all();
        
        return view('admin.contact.index', compact('contacts'));
    }

    public function AdminAddContact(): View
    {
        return view('admin.contact.create');
    }

    public function AdminStoreContact(Request $request): RedirectResponse
    {
        $request->validate([
            'phone' => 'required|unique:contacts|min:10',
            'email' => 'required|unique:contacts|email',
            'address' => 'nullable|string',
        ], [
            'phone.required' => 'Please Input Phone Number',
            'email.required' => 'Please Input Email',
        ]);

        Contact::create([
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.contact')->with('success', 'Contact Added Successfully!');
    }

    public function Contact(): View
    {
        try {
            $contact = DB::table('contacts')->first();
        } catch (\Exception $e) {
            $contact = null;
        }
        return view('pages.contact', compact('contact'));
    }

    public function ContactEdit(int $id): View
    {
        $contact = Contact::findOrFail($id);
        
        return view('admin.contact.edit', compact('contact'));
    }

    public function UpdateContact(Request $request, int $id): RedirectResponse
    {
        $contact = Contact::findOrFail($id);
        
        $request->validate([
            'phone' => 'required|min:10|unique:contacts,phone,' . $id,
            'email' => 'required|email|unique:contacts,email,' . $id,
            'address' => 'nullable|string',
        ]);

        $contact->update([
            'address' => $request->address,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect()->route('contact')->with('success', 'Contact Updated Successfully!');
    }

    public function ContactForm(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        ContactForm::create([
            'name' => $request->name,
            'subject' => $request->subject,
            'email' => $request->email,
            'message' => $request->message,
        ]);

        return redirect()->route('contact')->with('success', 'Message Sent Successfully!');
    }

    public function AdminMessage(): View
    {
        $messages = ContactForm::orderBy('created_at', 'DESC')->get();
        
        return view('admin.contact.message', compact('messages'));
    }
}
