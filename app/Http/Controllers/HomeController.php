<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Slider;
use Intervention\Image\Facades\Image;

class HomeController extends Controller
{
    public function HomeSlider(): View
    {
        $sliders = Slider::latest()->get();
        
        return view('admin.slider.index', compact('sliders'));
    }

    public function AddSlider(): View
    {
        return view('admin.slider.create');
    }

    public function StoreSlider(Request $request): RedirectResponse
    {
        $request->validate([
            'image' => 'required|mimes:jpg,png,jpeg|max:10000',
        ]);

        $slider_image = $request->file('image');
        $name_gen = hexdec(uniqid()) . '.' . $slider_image->getClientOriginalExtension();
        Image::make($slider_image)->resize(1920, 1088)->save('images/slider/' . $name_gen);
        $last_img = 'images/slider/' . $name_gen;

        Slider::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $last_img,
        ]);

        return redirect()->route('home.slider')->with('success', 'Slider Added Successfully!');
    }

    public function EditSlider(int $id): View
    {
        $slider = Slider::findOrFail($id);
        
        return view('admin.slider.edit', compact('slider'));
    }

    public function UpdateSlider(Request $request, int $id): RedirectResponse
    {
        $slider = Slider::findOrFail($id);

        if ($slider_image = $request->file('slider_image')) {
            $request->validate([
                'slider_image' => 'required|mimes:jpg,png,jpeg|max:10000',
            ]);

            $old_image = $request->old_image;
            if ($old_image && file_exists(public_path($old_image))) {
                unlink(public_path($old_image));
            }

            $name_gen = hexdec(uniqid()) . '.' . $slider_image->getClientOriginalExtension();
            Image::make($slider_image)->resize(1920, 1088)->save('images/slider/' . $name_gen);
            $last_img = 'images/slider/' . $name_gen;

            $slider->update([
                'title' => $request->slider_title,
                'image' => $last_img,
            ]);

            return redirect()->back()->with('success', 'Slider Updated Successfully');
        } else {
            $slider->update([
                'title' => $request->slider_title,
                'description' => $request->slider_desc,
            ]);

            return redirect()->back()->with('success', 'Slider Updated Successfully');
        }
    }

    public function DeleteSlider(int $id): RedirectResponse
    {
        $slider = Slider::findOrFail($id);

        if ($slider->image && file_exists(public_path($slider->image))) {
            unlink(public_path($slider->image));
        }

        $slider->delete();

        return redirect()->back()->with('success', 'Slider Deleted Successfully');
    }
}
