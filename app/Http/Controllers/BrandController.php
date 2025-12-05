<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Brand;
use App\Models\Multipic;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;

class BrandController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function AllBrand(): View
    {
        $brands = Brand::latest()->paginate(5);

        return view('admin.brand.index', compact('brands'));
    }

    public function StoreBrand(Request $request): RedirectResponse
    {


        $request->validate([
            'brand_name' => 'required|unique:brands|min:4',
            'desc' => 'required|min:4',
            'brand_image' => 'required|mimes:jpg,png,jpeg',
            'pos' => 'required|min:4',
        ], [
            'brand_name.required' => 'Please Input Brand Name',
            'brand_image.min' => 'Brand Longer than 4 Characters',
            'desc.min' => 'Brand Longer than 4 Characters',
            'pos.min' => 'Brand Longer than 4 Characters',
        ]);
        $brand_image = $request->file('brand_image');

        // $name_gen = hexdec(uniqid());
        // $img_ext = strtolower($brand_image->getClientOriginalExtension());
        // $img_name = $name_gen.'.'.$img_ext;

        // $up_location = 'images/brand/';
        // $last_img = $up_location.$img_name;
        // $brand_image->move($up_location, $img_name);

        $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
        Image::make($brand_image)->resize(300, 200)->save(public_path('images/brand/' . $name_gen));
        $last_img = 'images/brand/' . $name_gen;

        Brand::create([
            'brand_name' => $request->brand_name,
            'jabatan' => $request->pos,
            'desc' => $request->desc,
            'brand_image' => $last_img,
        ]);

        return redirect()->back()->with('success', 'Brand Inserted Successfully');
    }

    public function Edit(int $id): View
    {
        $brand = Brand::findOrFail($id);

        return view('admin.brand.edit', compact('brand'));
    }

    public function Update(Request $request, int $id): RedirectResponse
    {

        $request->validate([
            'brand_name' => 'required|min:4',
            'desc' => 'required|min:4',
        ], [
            'brand_name.required' => 'Please Input Brand Name',
            'desc.min' => 'Description Longer than 4 Characters',
        ]);

        $brand = Brand::findOrFail($id);

        if ($brand_image = $request->file('brand_image')) {

                $brand = Brand::find($id);
                $brand['brand_name'] = $request->brand_name;
                $brand['jabatan'] = $request->position;
                $brand['desc'] = $request->desc;
                $brand['created_at'] = Carbon::now();


                $old_image = $request->old_image;
                $old_image_path = public_path($old_image);
                if ($old_image && file_exists($old_image_path)) {
                    unlink($old_image_path);
                }
                if ($old_image && file_exists($old_image_path)) {
                    unlink($old_image_path);
                }
                $brand_image = $request->file('brand_image');
                $name_gen = hexdec(uniqid());
                $img_ext = strtolower($brand_image->getClientOriginalExtension());
                $img_name = $name_gen.'.'.$img_ext;

                $up_location = 'images/brand/';
                $last_img = $up_location.$img_name;
                $brand_image->move(public_path($up_location), $img_name);


                $brand['brand_image'] = $last_img;

                $brand->save();
                $notification = array(
                    'message' => 'Brand Updated Successfully',
                    'alert-type' => 'warning'
                );


                return Redirect()->back()->with($notification);
            } else {
                $brand = Brand::find($id);
                $brand['brand_name'] = $request->brand_name;
                $brand['jabatan'] = $request->position;
                $brand['desc'] = $request->desc;
                $brand['created_at'] = Carbon::now();
                $brand->save();
                $notification = array(
                    'message' => 'Brand Updated Successfully',
                    'alert-type' => 'info'
                );
                return Redirect()->back()->with($notification);
        }


    }

    public function Delete($id){
        $image = Brand::find($id);

        if ($image) {
            $old_image = $image->brand_image;
            if ($old_image && file_exists(public_path($old_image))) {
                unlink(public_path($old_image));
            }

            $image->delete();

            $notification = array(
                'message' => 'Brand Deleted Successfully',
                'alert-type' => 'error'
            );

            return Redirect()->back()->with($notification);
        }

        return Redirect()->back()->with('error', 'Brand not found');
    }

    // Partners section

    public function MultiEdit(int $id): View
    {
        $brand = Multipic::findOrFail($id);

        return view('admin.multipic.edit', compact('brand'));
    }

    public function MultiUpdate(Request $request, int $id): RedirectResponse
    {

        $brand = Multipic::findOrFail($id);

        if ($brand_image = $request->file('brand_image')) {
            $old_image = $request->old_image;
            if ($old_image && file_exists(public_path($old_image))) {
                unlink(public_path($old_image));
            }

            $name_gen = hexdec(uniqid()) . '.' . $brand_image->getClientOriginalExtension();
            Image::make($brand_image)->resize(300, 300)->save(public_path('images/multi/' . $name_gen));
            $last_img = 'images/multi/' . $name_gen;

            $brand->update([
                'type' => $request->type,
                'image' => $last_img,
            ]);

            return redirect()->route('multi.image')->with('success', 'Partners Updated Successfully!');
        } else {
            $brand->update([
                'type' => $request->type,
            ]);

            return redirect()->back()->with('success', 'Partners Updated Successfully');
        }
    }

    public function MultiDelete(int $id): RedirectResponse
    {
        $image = Multipic::findOrFail($id);

        if ($image->image && file_exists(public_path($image->image))) {
            unlink(public_path($image->image));
        }

        $image->delete();

        return redirect()->back()->with('success', 'Partners Deleted Successfully');
    }

    public function Multipic(): View
    {
        $images = Multipic::all();

        return view('admin.multipic.index', compact('images'));
    }

    public function StoreImg(Request $request): RedirectResponse
    {
        $request->validate([
            'image' => 'required',
            'image.*' => 'image|mimes:jpg,png,jpeg',
        ]);

        $images = $request->file('image');

        foreach ($images as $multi_img) {
            $name_gen = hexdec(uniqid()) . '.' . $multi_img->getClientOriginalExtension();
            Image::make($multi_img)->resize(300, 300)->save(public_path('images/multi/' . $name_gen));
            $last_img = 'images/multi/' . $name_gen;

            Multipic::create([
                'image' => $last_img,
                'type' => $request->type,
            ]);
        }

        return redirect()->back()->with('success', 'Images Uploaded Successfully');
    }

    public function Logout(): RedirectResponse
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'User Logout');
    }
}
