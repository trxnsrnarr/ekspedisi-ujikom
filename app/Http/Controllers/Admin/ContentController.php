<?php
// app/Http/Controllers/Admin/ContentController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carousel;
use App\Models\Logo;
use App\Models\AboutUs;
use App\Models\ContactInfo;
use App\Models\HeroSection;
use App\Models\ContactMessage;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    // ==================== CAROUSEL ====================
    public function carouselIndex()
    {
        $carousels = Carousel::orderBy('sort_order')->get();
        return view('admin.content.carousel', compact('carousels'));
    }
    
    public function carouselStore(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image|max:2048',
        ]);
        
        $path = $request->file('image')->store('carousels', 'public');
        
        Carousel::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'image' => 'storage/' . $path,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'bg_color' => $request->bg_color,
            'sort_order' => Carousel::max('sort_order') + 1,
            'is_active' => $request->has('is_active'),
        ]);
        
        return redirect()->back()->with('success', 'Carousel berhasil ditambahkan');
    }
    
    public function carouselUpdate(Request $request, $id)
    {
        $carousel = Carousel::findOrFail($id);
        
        if ($request->hasFile('image')) {
            $oldPath = str_replace('storage/', '', $carousel->image);
            Storage::disk('public')->delete($oldPath);
            $path = $request->file('image')->store('carousels', 'public');
            $carousel->image = 'storage/' . $path;
        }
        
        $carousel->title = $request->title;
        $carousel->subtitle = $request->subtitle;
        $carousel->description = $request->description;
        $carousel->button_text = $request->button_text;
        $carousel->button_link = $request->button_link;
        $carousel->bg_color = $request->bg_color;
        $carousel->is_active = $request->has('is_active');
        $carousel->save();
        
        return redirect()->back()->with('success', 'Carousel berhasil diupdate');
    }
    
    public function carouselReorder(Request $request)
    {
        foreach ($request->order as $item) {
            Carousel::where('id', $item['id'])->update(['sort_order' => $item['order']]);
        }
        return response()->json(['success' => true]);
    }
    
    public function carouselDestroy($id)
    {
        $carousel = Carousel::findOrFail($id);
        $oldPath = str_replace('storage/', '', $carousel->image);
        Storage::disk('public')->delete($oldPath);
        $carousel->delete();
        
        return redirect()->back()->with('success', 'Carousel berhasil dihapus');
    }
    
    // ==================== LOGO ====================
    public function logoIndex()
    {
        $logos = Logo::all();
        return view('admin.content.logo', compact('logos'));
    }
    
    public function logoUpdate(Request $request, $id)
    {
        $logo = Logo::findOrFail($id);
        
        if ($request->hasFile('logo')) {
            $oldPath = str_replace('storage/', '', $logo->path);
            Storage::disk('public')->delete($oldPath);
            $path = $request->file('logo')->store('logos', 'public');
            $logo->path = 'storage/' . $path;
            $logo->save();
        }
        
        return redirect()->back()->with('success', 'Logo berhasil diupdate');
    }
    
    // ==================== ABOUT US ====================
    public function aboutIndex()
    {
        $about = AboutUs::first();
        return view('admin.content.about', compact('about'));
    }
    
    public function aboutUpdate(Request $request)
    {
        $about = AboutUs::first();
        
        if (!$about) {
            $about = new AboutUs();
        }
        
        if ($request->hasFile('image')) {
            if ($about->image) {
                $oldPath = str_replace('storage/', '', $about->image);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('image')->store('about', 'public');
            $about->image = 'storage/' . $path;
        }
        
        $about->title = $request->title;
        $about->description = $request->description;
        $about->mission = $request->mission;
        $about->vision = $request->vision;
        $about->is_active = $request->has('is_active');
        $about->save();
        
        return redirect()->back()->with('success', 'About Us berhasil diupdate');
    }
    
    // ==================== CONTACT INFO ====================
    public function contactIndex()
    {
        $contact = ContactInfo::first();
        return view('admin.content.contact', compact('contact'));
    }
    
    public function contactUpdate(Request $request)
    {
        $contact = ContactInfo::first();
        
        if (!$contact) {
            $contact = new ContactInfo();
        }
        
        $contact->address = $request->address;
        $contact->phone = $request->phone;
        $contact->email = $request->email;
        $contact->whatsapp = $request->whatsapp;
        $contact->map_embed = $request->map_embed;
        $contact->facebook = $request->facebook;
        $contact->instagram = $request->instagram;
        $contact->twitter = $request->twitter;
        $contact->youtube = $request->youtube;
        $contact->is_active = $request->has('is_active');
        $contact->save();
        
        return redirect()->back()->with('success', 'Kontak berhasil diupdate');
    }
    
    // ==================== HERO SECTION ====================
    public function heroIndex()
    {
        $hero = HeroSection::first();
        return view('admin.content.hero', compact('hero'));
    }
    
    public function heroUpdate(Request $request)
    {
        $hero = HeroSection::first();
        
        if (!$hero) {
            $hero = new HeroSection();
        }
        
        if ($request->hasFile('right_side_image')) {
            if ($hero->right_side_image) {
                $oldPath = str_replace('storage/', '', $hero->right_side_image);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('right_side_image')->store('hero', 'public');
            $hero->right_side_image = 'storage/' . $path;
        }
        
        if ($request->hasFile('background_image')) {
            if ($hero->background_image) {
                $oldPath = str_replace('storage/', '', $hero->background_image);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('background_image')->store('hero', 'public');
            $hero->background_image = 'storage/' . $path;
        }
        
        $hero->title = $request->title;
        $hero->subtitle = $request->subtitle;
        $hero->description = $request->description;
        $hero->button_primary_text = $request->button_primary_text;
        $hero->button_primary_link = $request->button_primary_link;
        $hero->button_secondary_text = $request->button_secondary_text;
        $hero->button_secondary_link = $request->button_secondary_link;
        $hero->is_active = $request->has('is_active');
        $hero->save();
        
        return redirect()->back()->with('success', 'Hero Section berhasil diupdate');
    }
    
    // ==================== CONTACT MESSAGES ====================
    public function messagesIndex()
    {
        $messages = ContactMessage::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.content.messages', compact('messages'));
    }
    
    public function messageRead($id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->is_read = true;
        $message->save();
        
        return redirect()->back()->with('success', 'Pesan ditandai sudah dibaca');
    }
    
    public function messageDestroy($id)
    {
        ContactMessage::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Pesan berhasil dihapus');
    }
}