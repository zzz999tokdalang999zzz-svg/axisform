<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class ImageManagementController extends Controller
{
    public function index()
    {
        $images = SiteImage::orderBy('type')->orderBy('order')->get();
        
        $banners = $images->where('type', 'banner');
        $popup = $images->where('type', 'popup')->first();
        $flashSale = $images->where('type', 'flash_sale')->first();
        
        return view('admin.images.index', compact('banners', 'popup', 'flashSale', 'images'));
    }

    public function create()
    {
        return view('admin.images.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'type' => 'required|in:banner,popup,flash_sale',
                'key' => 'required|unique:site_images,key',
                'title' => 'nullable|string|max:255',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'link' => 'nullable|string|max:500',
                'order' => 'nullable|integer'
            ]);
            // Upload to Cloudinary
            $file = $request->file('image');
            \Log::info('Starting Cloudinary upload for new image', [
                'filename' => $file->getClientOriginalName(),
                'size' => $file->getSize()
            ]);

            // Upload lên Cloudinary
            $cloudinary = new \Cloudinary\Cloudinary();
            $uploadResult = $cloudinary->uploadApi()->upload($file->getRealPath(), [
                'folder' => 'site-images',
                'resource_type' => 'image'
            ]);
            
            $imagePath = $uploadResult['secure_url'];
            \Log::info('Cloudinary upload successful', ['path' => $imagePath]);

            SiteImage::create([
                'type' => $request->type,
                'key' => $request->key,
                'title' => $request->title,
                'image_path' => $imagePath,
                'link' => $request->link,
                'order' => $request->order ?? 0,
                'is_active' => $request->has('is_active')
            ]);

            return redirect()->route('admin.images.index')
                ->with('success', 'Hình ảnh đã được thêm thành công!');
        } catch (\Exception $e) {
            \Log::error('Error in store method: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Lỗi khi upload hình: ' . $e->getMessage() . ' (Line: ' . $e->getLine() . ')');
        }
    }

    public function edit($id)
    {
        try {
            $image = SiteImage::findOrFail($id);
            
            if (!$image) {
                return redirect()->route('admin.images.index')
                    ->with('error', 'Không tìm thấy hình ảnh!');
            }
            
            return view('admin.images.edit', compact('image'));
        } catch (\Exception $e) {
            return redirect()->route('admin.images.index')
                ->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            // Tìm image trước khi validate
            $image = SiteImage::findOrFail($id);
            
            // Validate
            $request->validate([
                'type' => 'required|in:banner,popup,flash_sale',
                'key' => 'required|unique:site_images,key,' . $id,
                'title' => 'nullable|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
                'link' => 'nullable|string|max:500',
                'order' => 'nullable|integer'
            ]);

            $imagePath = $image->image_path;

            // Upload new image if provided
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                try {
                    $file = $request->file('image');
                    \Log::info('Starting Cloudinary upload', [
                        'filename' => $file->getClientOriginalName(),
                        'size' => $file->getSize(),
                        'mime' => $file->getMimeType()
                    ]);

                    // Upload lên Cloudinary
                    $cloudinary = new \Cloudinary\Cloudinary();
                    $uploadResult = $cloudinary->uploadApi()->upload($file->getRealPath(), [
                        'folder' => 'site-images',
                        'resource_type' => 'image'
                    ]);
                    
                    $imagePath = $uploadResult['secure_url'];
                    \Log::info('Cloudinary upload successful', ['path' => $imagePath]);
                } catch (\Exception $e) {
                    \Log::error('Cloudinary upload failed', [
                        'message' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    throw new \Exception('Không thể upload hình lên Cloudinary: ' . $e->getMessage());
                }
            }

            $image->update([
                'type' => $request->type,
                'key' => $request->key,
                'title' => $request->title,
                'image_path' => $imagePath,
                'link' => $request->link,
                'order' => $request->order ?? 0,
                'is_active' => $request->has('is_active')
            ]);

            return redirect()->route('admin.images.index')
                ->with('success', 'Hình ảnh đã được cập nhật!');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.images.index')
                ->with('error', 'Không tìm thấy hình ảnh với ID: ' . $id);
        } catch (\Exception $e) {
            \Log::error('Error updating image: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->withInput()->with('error', 'Lỗi khi cập nhật: ' . $e->getMessage() . ' (Line: ' . $e->getLine() . ')');
        }
    }

    public function destroy($id)
    {
        try {
            $image = SiteImage::findOrFail($id);
            $image->delete();
            return redirect()->route('admin.images.index')
                ->with('success', 'Đã xóa hình ảnh!');
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi khi xóa: ' . $e->getMessage());
        }
    }

    public function toggleActive($id)
    {
        $image = SiteImage::findOrFail($id);
        $image->update(['is_active' => !$image->is_active]);
        
        return back()->with('success', 'Đã cập nhật trạng thái!');
    }
}
