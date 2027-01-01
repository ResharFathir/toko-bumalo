<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        return view('admin.banners', ['banners' => DB::table('banners')->orderBy('position')->orderBy('id')->get()]);
    }

    public function save(Request $request, ?int $banner = null): RedirectResponse
    {
        $old = $banner ? DB::table('banners')->where('id', $banner)->first() : null;
        abort_if($banner !== null && ! $old, 404);
        $data = $request->validate([
            'image' => [$old ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'label' => 'required|string|max:36', 'headline' => 'required|string|max:14',
            'second_line' => 'required|string|max:14', 'button' => 'required|string|max:32',
            'target' => ['required', 'string', 'max:255', 'regex:~^/(?!/)[a-zA-Z0-9/_?=&%+.#-]*$~D'],
            'position' => 'required|integer|between:0,999', 'active' => 'nullable|boolean',
            'starts_at' => 'nullable|date', 'ends_at' => ['nullable', 'date', $request->filled('starts_at') ? 'after:starts_at' : 'nullable'],
        ]);
        foreach (['starts_at', 'ends_at'] as $key) {
            $data[$key] = $request->date($key, null, 'Asia/Jakarta')?->setTimezone(config('app.timezone'))->toDateTimeString();
        }
        $data['active'] = $request->boolean('active');
        $data['image'] = $old?->image;
        if ($request->hasFile('image')) {
            $file = $request->file('image')->store('banners', 'public');
            abort_unless($file, 500);
            $data['image'] = 'storage/'.$file;
        }
        if ($old) {
            DB::table('banners')->where('id', $banner)->update($data);
            if ($data['image'] !== $old->image) {
                $this->removeImage($old->image);
            }
        } else {
            DB::table('banners')->insert($data);
        }

        return back()->with('status', 'Banner disimpan.');
    }

    public function destroy(int $banner): RedirectResponse
    {
        $image = DB::table('banners')->where('id', $banner)->value('image');
        abort_unless($image, 404);
        DB::table('banners')->where('id', $banner)->delete();
        $this->removeImage($image);

        return back()->with('status', 'Banner dihapus.');
    }

    private function removeImage(string $image): void
    {
        if (str_starts_with($image, 'storage/banners/')) {
            Storage::disk('public')->delete(substr($image, 8));
        }
    }
}
