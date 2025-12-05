<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\News;
use Intervention\Image\Facades\Image;

class NewsController extends Controller
{
    // News Section
    public function ShowNews(): View
    {
        $news = News::where('type', 'news')->orderBy('created_at', 'DESC')->get();
        $blog = News::where('type', 'blog')->orderBy('created_at', 'DESC')->get();
        $event = News::where('type', 'event')->orderBy('created_at', 'DESC')->get();
        $media = News::where('type', 'media')->orderBy('created_at', 'DESC')->get();
        return view('news.index', compact('news', 'media', 'event', 'blog'));
    }

    public function ReadNews(int $id): View
    {
        $news = News::findOrFail($id);
        return view('news.show', compact('news'));
    }

    public function AllNews(): View
    {
        $news = News::where('type', 'news')->get();
        
        return view('admin.news.index', compact('news'));
    }

    public function AddNews(): View
    {
        return view('admin.news.create');
    }

    public function StoreNews(Request $request): RedirectResponse
    {
        $request->validate([
            'brand_image' => 'required|mimes:jpg,png,jpeg|max:10000',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
            'date' => 'nullable|date',
        ]);

        $brand_image = $request->file('brand_image');
        $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
        Image::make($brand_image)->resize(300, 200)->save(public_path('images/brand/' . $name_gen));
        $last_img = 'images/brand/' . $name_gen;

        News::create([
            'title' => $request->title,
            'author' => $request->author,
            'type' => 'news',
            'content' => $request->content,
            'image' => $last_img,
            'date' => $request->date,
        ]);

        return redirect()->route('all.news')->with('success', 'News Added Successfully!');
    }

    public function EditNews(int $id): View
    {
        $project = News::findOrFail($id);
        
        return view('admin.news.edit', compact('project'));
    }

    public function UpdateNews(Request $request, int $id): RedirectResponse
    {
        $project = News::findOrFail($id);
        
        $rules = [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
            'date' => 'required|date',
        ];

        if ($request->hasFile('brand_image')) {
            $rules['brand_image'] = 'required|mimes:jpg,png,jpeg|max:10000';
        }

        $request->validate($rules);

        $last_img = $project->image;

        if ($request->hasFile('brand_image')) {
            $brand_image = $request->file('brand_image');
            $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
            Image::make($brand_image)->resize(300, 200)->save(public_path('images/brand/' . $name_gen));
            $last_img = 'images/brand/' . $name_gen;

            if ($project->image && file_exists(public_path($project->image))) {
                unlink(public_path($project->image));
            }
        }

        $project->update([
            'title' => $request->title,
            'author' => $request->author,
            'image' => $last_img,
            'date' => $request->date,
            'content' => $request->content,
        ]);

        return redirect()->route('all.news')->with('success', 'News Updated Successfully!');
    }

    // Blog Section
    public function ShowBlog(): View
    {
        $news = News::where('type', 'blog')->orderBy('created_at', 'DESC')->get();
        
        return view('blog.index', compact('news'));
    }

    public function ReadBlog(): View
    {
        $news = News::where('type', 'blog')->orderBy('created_at', 'DESC')->get();
        
        return view('blog.show', compact('news'));
    }

    public function AllBlog(): View
    {
        $news = News::where('type', 'blog')->get();
        
        return view('admin.blog.index', compact('news'));
    }

    public function AddBlog(): View
    {
        return view('admin.blog.create');
    }

    public function StoreBlog(Request $request): RedirectResponse
    {
        $request->validate([
            'brand_image' => 'required|mimes:jpg,png,jpeg|max:2048',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
            'date' => 'nullable|date',
        ]);

        $brand_image = $request->file('brand_image');
        $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
        Image::make($brand_image)->resize(300, 200)->save(public_path('images/brand/' . $name_gen));
        $last_img = 'images/brand/' . $name_gen;

        News::create([
            'title' => $request->title,
            'author' => $request->author,
            'type' => 'blog',
            'content' => $request->content,
            'date' => $request->date,
            'image' => $last_img,
        ]);

        return redirect()->route('all.blog')->with('success', 'Blog Added Successfully!');
    }

    public function EditBlog(int $id): View
    {
        $project = News::findOrFail($id);
        
        return view('admin.blog.edit', compact('project'));
    }

    public function UpdateBlog(Request $request, int $id): RedirectResponse
    {
        $project = News::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
            'date' => 'required|date',
            'brand_image' => 'nullable|mimes:jpg,png,jpeg|max:2048',
        ]);

        $last_img = $project->image;

        if ($request->hasFile('brand_image')) {
            $brand_image = $request->file('brand_image');
            $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
            Image::make($brand_image)->resize(300, 200)->save(public_path('images/brand/' . $name_gen));
            $last_img = 'images/brand/' . $name_gen;

            if ($project->image && file_exists(public_path($project->image))) {
                unlink(public_path($project->image));
            }
        }

        $project->update([
            'title' => $request->title,
            'author' => $request->author,
            'image' => $last_img,
            'date' => $request->date,
            'content' => $request->content,
        ]);

        return redirect()->route('all.blog')->with('success', 'Blog Updated Successfully!');
    }

    // Event Section
    public function ShowEvent(): View
    {
        $news = News::where('type', 'event')->orderBy('created_at', 'DESC')->get();
        
        return view('event.index', compact('news'));
    }

    public function ReadEvent(): View
    {
        $news = News::where('type', 'event')->orderBy('created_at', 'DESC')->get();
        
        return view('event.show', compact('news'));
    }

    public function AllEvent(): View
    {
        $news = News::where('type', 'event')->get();
        
        return view('admin.event.index', compact('news'));
    }

    public function AddEvent(): View
    {
        return view('admin.event.create');
    }

    public function StoreEvent(Request $request): RedirectResponse
    {
        $request->validate([
            'brand_image' => 'required|mimes:jpg,png,jpeg|max:2048',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
            'date' => 'nullable|date',
        ]);

        $brand_image = $request->file('brand_image');
        $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
        Image::make($brand_image)->resize(300, 200)->save(public_path('images/brand/' . $name_gen));
        $last_img = 'images/brand/' . $name_gen;

        News::create([
            'title' => $request->title,
            'author' => $request->author,
            'type' => 'event',
            'content' => $request->content,
            'date' => $request->date,
            'image' => $last_img,
        ]);

        return redirect()->route('all.event')->with('success', 'Event Added Successfully!');
    }

    public function EditEvent(int $id): View
    {
        $project = News::findOrFail($id);
        
        return view('admin.event.edit', compact('project'));
    }

    public function UpdateEvent(Request $request, int $id): RedirectResponse
    {
        $project = News::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
            'date' => 'nullable|date',
            'brand_image' => 'nullable|mimes:jpg,png,jpeg|max:2048',
        ]);

        $last_img = $project->image;

        if ($request->hasFile('brand_image')) {
            $brand_image = $request->file('brand_image');
            $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
            Image::make($brand_image)->resize(300, 200)->save(public_path('images/brand/' . $name_gen));
            $last_img = 'images/brand/' . $name_gen;

            if ($project->image && file_exists(public_path($project->image))) {
                unlink(public_path($project->image));
            }
        }

        $project->update([
            'title' => $request->title,
            'author' => $request->author,
            'image' => $last_img,
            'date' => $request->date,
            'content' => $request->content,
        ]);

        return redirect()->route('all.event')->with('success', 'Event Updated Successfully!');
    }

    // Media Section
    public function ShowMedia(): View
    {
        $news = News::where('type', 'media')->orderBy('created_at', 'DESC')->get();
        
        return view('media.index', compact('news'));
    }

    public function ReadMedia(): View
    {
        $news = News::where('type', 'media')->orderBy('created_at', 'DESC')->get();
        
        return view('media.show', compact('news'));
    }

    public function AllMedia(): View
    {
        $news = News::where('type', 'media')->get();
        
        return view('admin.media.index', compact('news'));
    }

    public function AddMedia(): View
    {
        return view('admin.media.create');
    }

    public function StoreMedia(Request $request): RedirectResponse
    {
        $request->validate([
            'brand_image' => 'required|mimes:jpg,png,jpeg|max:2048',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
            'date' => 'nullable|date',
        ]);

        $brand_image = $request->file('brand_image');
        $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
        Image::make($brand_image)->resize(300, 200)->save(public_path('images/brand/' . $name_gen));
        $last_img = 'images/brand/' . $name_gen;

        News::create([
            'title' => $request->title,
            'author' => $request->author,
            'type' => 'media',
            'content' => $request->content,
            'date' => $request->date,
            'image' => $last_img,
        ]);

        return redirect()->route('all.media')->with('success', 'Media Added Successfully!');
    }

    public function EditMedia(int $id): View
    {
        $project = News::findOrFail($id);
        
        return view('admin.media.edit', compact('project'));
    }

    public function UpdateMedia(Request $request, int $id): RedirectResponse
    {
        $project = News::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'content' => 'required|string',
            'date' => 'nullable|date',
            'brand_image' => 'nullable|mimes:jpg,png,jpeg|max:2048',
        ]);

        $last_img = $project->image;

        if ($request->hasFile('brand_image')) {
            $brand_image = $request->file('brand_image');
            $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
            Image::make($brand_image)->resize(300, 200)->save(public_path('images/brand/' . $name_gen));
            $last_img = 'images/brand/' . $name_gen;

            if ($project->image && file_exists(public_path($project->image))) {
                unlink(public_path($project->image));
            }
        }

        $project->update([
            'title' => $request->title,
            'author' => $request->author,
            'image' => $last_img,
            'date' => $request->date,
            'content' => $request->content,
        ]);

        return redirect()->route('all.media')->with('success', 'Media Updated Successfully!');
    }

    public function DeleteNews(int $id): RedirectResponse
    {
        $news = News::findOrFail($id);
        if ($news->image && file_exists(public_path($news->image))) {
            unlink(public_path($news->image));
        }
        $news->delete();

        return redirect()->back()->with('success', 'News Deleted Successfully!');
    }
}
