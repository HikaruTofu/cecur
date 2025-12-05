<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Project;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function ShowProject(): View
    {
        $images = Project::all();
        return view('project.index', compact('images'));
    }

    public function DetailProject(int $id): View
    {
        $project = Project::findOrFail($id);
        return view('project.show', compact('project'));
    }

    public function AllProject(): View
    {
        $project = Project::paginate(10);
        
        return view('admin.project.index', compact('project'));
    }

    public function AddProject(): View
    {
        return view('admin.project.create');
    }

    public function StoreProject(Request $request): RedirectResponse
    {
        $request->validate([
            'brand_image' => 'required|mimes:jpg,png,jpeg|max:2048',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
            'focus' => 'nullable|string',
            'scope' => 'nullable|string',
            'partners' => 'nullable|string',
            'location' => 'nullable|string',
            'duration' => 'nullable|string',
            'issues' => 'nullable|string',
        ]);

        $brand_image = $request->file('brand_image');
        $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
        
        // Ensure directory exists
        $uploadPath = 'images/brand/';
        if (!file_exists(public_path($uploadPath))) {
            mkdir(public_path($uploadPath), 0755, true);
        }
        
        Image::make($brand_image)->resize(300, 200)->save(public_path($uploadPath . $name_gen));
        $last_img = $uploadPath . $name_gen;

        Project::create([
            'name' => $request->title,
            'focus' => $request->focus,
            'scope' => $request->scope,
            'partners' => $request->partners,
            'location' => $request->location,
            'duration' => $request->duration,
            'issues' => $request->issues,
            'author' => $request->author,
            'content' => $request->content,
            'p_image' => $last_img,
        ]);

        return redirect()->route('add.project')->with('success', 'Project Added Successfully!');
    }

    public function EditProject(int $id): View
    {
        $project = Project::findOrFail($id);
        
        return view('admin.project.edit', compact('project'));
    }

    public function UpdateProject(Request $request, int $id): RedirectResponse
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
            'brand_image' => 'nullable|mimes:jpg,png,jpeg|max:2048',
            'focus' => 'nullable|string',
            'scope' => 'nullable|string',
            'partners' => 'nullable|string',
            'location' => 'nullable|string',
            'duration' => 'nullable|string',
            'issues' => 'nullable|string',
        ]);

        if ($request->hasFile('brand_image')) {
            $brand_image = $request->file('brand_image');
            $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
            
            $uploadPath = 'images/brand/';
            // Ensure directory exists
            if (!file_exists(public_path($uploadPath))) {
                mkdir(public_path($uploadPath), 0755, true);
            }
            
            Image::make($brand_image)->resize(300, 200)->save(public_path($uploadPath . $name_gen));
            $last_img = $uploadPath . $name_gen;

            // Delete old image if it exists
            if ($project->p_image && file_exists(public_path($project->p_image))) {
                unlink(public_path($project->p_image));
            }
        } else {
            $last_img = $project->p_image;
        }

        $project->update([
            'name' => $request->title,
            'focus' => $request->focus,
            'scope' => $request->scope,
            'partners' => $request->partners,
            'location' => $request->location,
            'duration' => $request->duration,
            'issues' => $request->issues,
            'author' => $request->author,
            'p_image' => $last_img,
            'content' => $request->content,
        ]);

        return redirect()->route('all.project')->with('success', 'Project Updated Successfully!');
    }

    public function DeleteProject(int $id): RedirectResponse
    {
        $project = Project::findOrFail($id);
        if ($project->p_image && file_exists(public_path($project->p_image))) {
            unlink(public_path($project->p_image));
        }
        $project->delete();

        return redirect()->route('all.project')->with('success', 'Project Deleted Successfully!');
    }
}
