<?php

namespace App\Http\Controllers\Universal;


use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Requests\PageRequest;
use App\Http\Requests\PaginateRequest;
use App\Http\Resources\PageResource;
use App\Models\Page;
use Appwrite\AppwriteException;
use Illuminate\Support\Str;

class PageController extends CrudAbstract
{
    public array $filter = [
        'name',
        'slug',
        'description',
        'status',
    ];
    protected array $exceptFilter = [
        'excepts'
    ];


    public function __construct()
    {
        parent::__construct();
    }

    public function index(PaginateRequest $request)
    {
        return $this->parentIndex($request);
    }


    public function store(PageRequest $request)
    {
        return $this->parentStore($request);
    }


    public function show(Page $page)
    {
        return $this->parentShow($page);
    }


    public function update(PageRequest $request, Page $page)
    {
        return $this->parentUpdate($request, $page);
    }


    public function destroy(Page $page)
    {
        return $this->parentDestroy(null, $page);
    }

    protected function resources(): \Illuminate\Http\JsonResponse|\Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return PageResource::collection($this->rows);
    }

    protected function resource(): PageResource
    {
        return new PageResource($this->row);
    }

    /**
     * @throws AppwriteException
     */
    public function updateLogic()
    {
        $this->row->update($this->request->validated() + ['slug' => Str::slug($this->request->title)]);
        $this->upload(Page::class, 'image', $this->row->id);
        return $this->row;
    }

    public function listLogic()
    {
        // TODO: Implement listLogic() method.
        return $this->paginate($this->request, function ($orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests) {
            return Page::where(function ($query) use ($requests) {
                foreach ($requests as $key => $request) {
                    if (in_array($key, $this->filter)) {
                        $query->where($key, 'like', '%' . $request . '%');
                    }

                    if (in_array($key, $this->exceptFilter)) {
                        $explodes = explode('|', $request);
                        if (is_array($explodes)) {
                            foreach ($explodes as $explode) {
                                $query->where('id', '!=', $explode);
                            }
                        }
                    }
                }
            })->orderBy($orderColumn, $orderType)->$method(
                $methodValue
            );
        });
    }


    /**
     * @throws AppwriteException
     */
    public function storeLogic()
    {
        $this->row = Page::create($this->request->validated() + ['slug' => Str::slug($this->request->title)]);
        $this->upload(Page::class, 'image', $this->row->id);
        return $this->row;
    }

}
