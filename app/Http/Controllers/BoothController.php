<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BoothController extends Controller
{
    public function index()
    {
        return view('booth');
    }

    public function gallery()
    {
        return view('gallery', [
            'sessions' => DB::table('booth_sessions')->orderByDesc('id')->paginate(12),
        ]);
    }

    public function destroy($id)
    {
        // Local studio only; do not expose this action on a public site.
        abort_unless(app()->environment('local'), 403);

        $session = DB::table('booth_sessions')->where('id', $id)->first();
        abort_if(!$session, 404);

        $disk = Storage::disk('public');
        if ($disk->exists($session->path) && !$disk->delete($session->path)) {
            return back()->with('error', 'Foto gagal dihapus dari storage.');
        }

        DB::table('booth_sessions')->where('id', $id)->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function store(Request $r)
    {
        $v = $r->validate([
            'photo' => 'required|file|mimes:png|max:8192',
            'caption' => 'nullable|string|max:60',
            'frame' => 'required|in:cinema,airmail,heart,editorial,contact,lavender',
            'filter' => 'required|in:original,clean,midnight,vintage,warm,angel,vhs,mono,dream,moon',
        ]);

        $path = $r->file('photo')->storeAs('booth', Str::uuid() . '.png', 'public');
        if (!$path) {
            return response()->json(['message' => 'Storage failed'], 500);
        }

        try {
            DB::table('booth_sessions')->insert([
                'path' => $path,
                'caption' => $v['caption'] ?? null,
                'frame' => $v['frame'],
                'filter' => $v['filter'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);
            throw $e;
        }

        return response()->json(['message' => 'Tersimpan di galeri']);
    }
}
