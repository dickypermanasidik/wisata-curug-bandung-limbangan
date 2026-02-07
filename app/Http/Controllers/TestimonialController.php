<?php
namespace App\Http\Controllers;
use App\Models\Testimonial;
use Illuminate\Http\Request;
class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::where('is_approved', true)
            ->latest()
            ->take(6)
            ->get();
        return response()->json($testimonials);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'city'    => 'required|string|max:255',
            'rating'  => 'required|integer|min:1|max:5',
            'message' => 'required|string|max:1000',
        ]);

        $validated['is_approved'] = true; // <-- tambah ini

        Testimonial::create($validated);
        return response()->json(['success' => true, 'message' => 'Testimoni berhasil dikirim!']);
    }
}