<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Resource;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Generic CRUD for every entity registered in config/admin.php.
 */
class ResourceController extends Controller
{
    public function index(Request $request, string $resource): View
    {
        $definition = $this->resolve($resource);
        $query = $definition->query();

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($definition, $search) {
                foreach ($definition::$searchable as $column) {
                    $q->orWhere($column, 'like', '%'.addcslashes($search, '%_\\').'%');
                }
            });
        }

        return view('admin.resources.index', [
            'resource' => $definition,
            'slug' => $resource,
            'items' => $query->paginate(25)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(string $resource): View
    {
        $definition = $this->resolve($resource);
        abort_unless($definition::$creatable, 404);

        return $this->form($definition, $resource);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $definition = $this->resolve($resource);
        abort_unless($definition::$creatable, 404);

        $model = $definition->save($definition->newModel(), $request->validate($definition->rules()));

        return redirect()->route('admin.resources.edit', [$resource, $model->getKey()])
            ->with('status', ucfirst($definition::$singular).' créé(e).');
    }

    public function edit(string $resource, int $id): View
    {
        $definition = $this->resolve($resource);

        return $this->form($definition, $resource, $definition::$model::findOrFail($id));
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $definition = $this->resolve($resource);
        $model = $definition::$model::findOrFail($id);

        $definition->save($model, $request->validate($definition->rules($model)));

        return redirect()->route('admin.resources.edit', [$resource, $id])->with('status', 'Modifications enregistrées.');
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $definition = $this->resolve($resource);
        $definition::$model::findOrFail($id)->delete();

        return redirect()->route('admin.resources.index', $resource)->with('status', ucfirst($definition::$singular).' supprimé(e).');
    }

    private function form(Resource $definition, string $slug, $model = null): View
    {
        return view('admin.resources.form', ['resource' => $definition, 'slug' => $slug, 'model' => $model]);
    }

    private function resolve(string $slug): Resource
    {
        $class = config("admin.resources.$slug") ?? abort(404);

        return app($class);
    }
}
