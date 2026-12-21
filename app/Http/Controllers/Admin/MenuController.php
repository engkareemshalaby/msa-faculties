<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesTenantScope;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuController extends Controller
{
    use HandlesTenantScope;

    public function __construct(private readonly ActivityLogger $logger) {}

    public function index(): View
    {
        $menus = Menu::query()->forCurrentTenant()->with('faculty')->withCount('items')->orderBy('name_en')->paginate(15);

        return view('admin.menus.index', [
            'menus' => $menus,
            'locations' => config('cms.menu_locations', []),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $facultyId = $this->resolveFacultyIdForWrite($request);
        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:150'],
            'name_ar' => ['required', 'string', 'max:150'],
            'location' => ['required', 'in:'.implode(',', config('cms.menu_locations', []))],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($validated['name_en']).'-'.Str::lower(Str::random(4));
        $menu = Menu::query()->create([
            'faculty_id' => $facultyId,
            'name_en' => $validated['name_en'],
            'name_ar' => $validated['name_ar'],
            'slug' => $slug,
            'location' => $validated['location'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->logger->log('menu_created', $menu, 'Created navigation menu '.$menu->name_en, null, null, $facultyId);

        return redirect()->route('admin.menus.edit', $menu)
            ->with('success', __('cms.messages.created', ['item' => __('cms.nav.menus')]));
    }

    public function edit(Menu $menu): View
    {
        $this->assertBelongsToAccessibleTenant($menu);

        return view('admin.menus.edit', [
            'menu' => $menu->load(['faculty', 'rootItems.children.children', 'items']),
            'pages' => Page::query()->forFaculty($menu->faculty_id)->orderBy('title_en')->get(),
            'locations' => config('cms.menu_locations', []),
        ]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($menu);

        $validated = $request->validate([
            'name_en' => ['required', 'string', 'max:150'],
            'name_ar' => ['required', 'string', 'max:150'],
            'location' => ['required', 'in:'.implode(',', config('cms.menu_locations', []))],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $menu->update([
            'name_en' => $validated['name_en'],
            'name_ar' => $validated['name_ar'],
            'location' => $validated['location'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        $this->logger->log('menu_updated', $menu, 'Updated menu '.$menu->name_en, null, null, $menu->faculty_id);

        return back()->with('success', __('cms.messages.updated', ['item' => __('cms.nav.menus')]));
    }

    public function storeItem(Request $request, Menu $menu): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($menu);

        $validated = $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:menu_items,id'],
            'label_en' => ['required', 'string', 'max:150'],
            'label_ar' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:internal_page,internal_module,custom_url'],
            'page_id' => ['nullable', 'integer', 'exists:pages,id'],
            'url_en' => ['nullable', 'string', 'max:255'],
            'url_ar' => ['nullable', 'string', 'max:255'],
            'target' => ['required', 'in:_self,_blank'],
            'icon' => ['nullable', 'string', 'max:60'],
            'badge_en' => ['nullable', 'string', 'max:40'],
            'badge_ar' => ['nullable', 'string', 'max:40'],
        ]);

        $nextOrder = ((int) $menu->items()->where('parent_id', $validated['parent_id'] ?? null)->max('sort_order')) + 1;

        MenuItem::query()->create([
            'menu_id' => $menu->id,
            'faculty_id' => $menu->faculty_id,
            'parent_id' => $validated['parent_id'] ?? null,
            'label_en' => $validated['label_en'],
            'label_ar' => $validated['label_ar'],
            'type' => $validated['type'],
            'page_id' => $validated['page_id'] ?? null,
            'url_en' => $validated['url_en'] ?? null,
            'url_ar' => $validated['url_ar'] ?? null,
            'target' => $validated['target'],
            'icon' => $validated['icon'] ?? null,
            'badge_en' => $validated['badge_en'] ?? null,
            'badge_ar' => $validated['badge_ar'] ?? null,
            'sort_order' => $nextOrder,
            'is_active' => true,
        ]);

        return back()->with('success', __('cms.messages.created', ['item' => __('cms.nav.menus')]));
    }

    public function updateItem(Request $request, Menu $menu, MenuItem $item): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($menu);
        if ($item->menu_id !== $menu->id) {
            abort(403);
        }

        $validated = $request->validate([
            'parent_id' => ['nullable', 'integer', 'exists:menu_items,id'],
            'label_en' => ['required', 'string', 'max:150'],
            'label_ar' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:internal_page,internal_module,custom_url'],
            'page_id' => ['nullable', 'integer', 'exists:pages,id'],
            'url_en' => ['nullable', 'string', 'max:255'],
            'url_ar' => ['nullable', 'string', 'max:255'],
            'target' => ['required', 'in:_self,_blank'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $parentId = isset($validated['parent_id']) && (int) $validated['parent_id'] !== $item->id
            ? (int) $validated['parent_id']
            : null;

        $item->update([
            'parent_id' => $parentId,
            'label_en' => $validated['label_en'],
            'label_ar' => $validated['label_ar'],
            'type' => $validated['type'],
            'page_id' => $validated['page_id'] ?? null,
            'url_en' => $validated['url_en'] ?? null,
            'url_ar' => $validated['url_ar'] ?? null,
            'target' => $validated['target'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', __('cms.messages.updated', ['item' => __('cms.nav.menus')]));
    }

    public function reorderItems(Request $request, Menu $menu): JsonResponse
    {
        $this->assertBelongsToAccessibleTenant($menu);

        $validated = $request->validate([
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'integer'],
            'items.*.sort_order' => ['required', 'integer', 'min:0'],
            'items.*.parent_id' => ['nullable', 'integer'],
        ]);

        DB::transaction(function () use ($menu, $validated): void {
            foreach ($validated['items'] as $item) {
                MenuItem::query()
                    ->where('menu_id', $menu->id)
                    ->where('id', (int) $item['id'])
                    ->update([
                        'sort_order' => (int) $item['sort_order'],
                        'parent_id' => $item['parent_id'] ?? null,
                    ]);
            }
        });

        return response()->json(['status' => 'ok']);
    }

    public function destroyItem(Menu $menu, MenuItem $item): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($menu);
        if ($item->menu_id !== $menu->id) {
            abort(403);
        }

        $item->delete();

        return back()->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.menus')]));
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $this->assertBelongsToAccessibleTenant($menu);
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', __('cms.messages.deleted', ['item' => __('cms.nav.menus')]));
    }
}
