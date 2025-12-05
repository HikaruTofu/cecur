<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Statistic;
use Intervention\Image\Facades\Image;

class StatisticController extends Controller
{
    public function HomeStatistic(): View
    {
        $statistics = Statistic::latest()->get();
        
        return view('admin.statistic.index', compact('statistics'));
    }

    public function AddStatistic(): View
    {
        return view('admin.statistic.create');
    }

    public function StoreStatistic(Request $request): RedirectResponse
    {
        $request->validate([
            'image' => 'required|mimes:jpg,png,jpeg|max:2048',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $statistic_image = $request->file('image');
        $name_gen = hexdec(uniqid()) . '.' . $statistic_image->getClientOriginalExtension();
        Image::make($statistic_image)->resize(150, 164)->save('images/statistic/' . $name_gen);
        $last_img = 'images/statistic/' . $name_gen;

        Statistic::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $last_img,
        ]);

        return redirect()->route('home.statistic')->with('success', 'Statistic Added Successfully!');
    }

    public function EditStatistic(int $id): View
    {
        $statistic = Statistic::findOrFail($id);
        
        return view('admin.statistic.edit', compact('statistic'));
    }

    public function UpdateStatistic(Request $request, int $id): RedirectResponse
    {
        $statistic = Statistic::findOrFail($id);

        $request->validate([
            'statistic_title' => 'required|string|max:255',
            'statistic_desc' => 'required|string',
            'statistic_image' => 'nullable|mimes:jpg,png,jpeg|max:2048',
        ]);

        if ($statistic_image = $request->file('statistic_image')) {
            $old_image = $request->old_image;
            if ($old_image && file_exists(public_path($old_image))) {
                unlink(public_path($old_image));
            }

            $name_gen = hexdec(uniqid()) . '.' . $statistic_image->getClientOriginalExtension();
            Image::make($statistic_image)->resize(150, 164)->save('images/statistic/' . $name_gen);
            $last_img = 'images/statistic/' . $name_gen;

            $statistic->update([
                'title' => $request->statistic_title,
                'description' => $request->statistic_desc,
                'image' => $last_img,
            ]);

            return redirect()->back()->with('success', 'Statistic Updated Successfully');
        } else {
            $statistic->update([
                'title' => $request->statistic_title,
                'description' => $request->statistic_desc,
            ]);

            return redirect()->back()->with('success', 'Statistic Updated Successfully');
        }
    }

    public function DeleteStatistic(int $id): RedirectResponse
    {
        $statistic = Statistic::findOrFail($id);

        if ($statistic->image && file_exists(public_path($statistic->image))) {
            unlink(public_path($statistic->image));
        }

        $statistic->delete();

        return redirect()->back()->with('success', 'Statistic Deleted Successfully');
    }
}
