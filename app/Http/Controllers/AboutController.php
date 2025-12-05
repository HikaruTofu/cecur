<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\HomeAbout;
use App\Models\Multipic;

class AboutController extends Controller
{
    public function HomeAbout(): View
    {
        // Retrieve all records ordered by created_at (type column doesn't exist in database)
        $homeabouts = HomeAbout::orderBy('created_at', 'desc')->get();
        
        return view('admin.home.index', compact('homeabouts'));
    }

    public function ShowAbout(): View
    {
        $homeabouts = HomeAbout::latest()->get();
        // Removed type column queries - column doesn't exist in database
        // Just fetch the first record or use the collection directly
        return view('about.vision', compact('homeabouts'));
    }

    public function AddAbout(): View
    {
        return view('admin.home.create');
    }

    public function StoreAbout(Request $request): RedirectResponse
    {
        $request->validate([
            'short_desc' => 'required|string',
            'long_desc' => 'required|string',
        ]);

        HomeAbout::create([
            'description' => $request->short_desc,
            'type' => $request->long_desc,
        ]);

        return redirect()->route('home.about')->with('success', 'About Added Successfully!');
    }

    public function EditAbout(int $id): View
    {
        $homeabout = HomeAbout::findOrFail($id);
        
        return view('admin.home.edit', compact('homeabout'));
    }

    public function UpdateAbout(Request $request, int $id): RedirectResponse
    {
        $homeabout = HomeAbout::findOrFail($id);

        $updateData = [];

        // Always update title (required field from form)
        $updateData['title'] = $request->input('title', $homeabout->title);

        // Note: 'type' column doesn't exist in database, so we skip it

        if ($slider_image = $request->file('file')) {
            $request->validate([
                'file' => 'required|mimes:pdf|max:2048',
            ]);

            if ($request->old_file && file_exists(public_path($request->old_file))) {
                unlink(public_path($request->old_file));
            }

            $name_gen = hexdec(uniqid());
            $img_ext = strtolower($slider_image->getClientOriginalExtension());
            $img_name = $name_gen . '.' . $img_ext;

            $up_location = 'images/lowongan/';
            if (!file_exists(public_path($up_location))) {
                mkdir(public_path($up_location), 0755, true);
            }
            $last_img = $up_location . $img_name;
            $slider_image->move(public_path($up_location), $img_name);

            // Store PDF path in long_desc (actual database column)
            $updateData['long_desc'] = $last_img;
        } else {
            // Update description for non-file types - use long_desc (actual database column)
            if ($request->filled('description')) {
                $updateData['long_desc'] = $request->description;
            }
            // Also update short_desc if provided
            if ($request->filled('short_desc')) {
                $updateData['short_desc'] = $request->short_desc;
            }
        }

        // Always update if we have data
        if (!empty($updateData)) {
            $homeabout->update($updateData);
        }

        return redirect()->route('home.about')->with('success', 'About Updated Successfully!');
    }

    public function DeleteAbout(int $id): RedirectResponse
    {
        HomeAbout::findOrFail($id)->delete();

        return redirect()->route('home.about')->with('success', 'About Deleted Successfully!');
    }

    public function Porfolio(): View
    {
        $images = Multipic::all();

        return view('pages.porfolio', compact('images'));
    }
}
