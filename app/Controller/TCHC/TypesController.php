<?php

namespace App\Controller\TCHC;

use Illuminate\Http\Request;
use App\Controller\Base\AbstractTCHCController;
use App\Handler\TCHC\TypesHandler;
use App\DTO\TCHC\MetadataDTO;

class TypesController extends AbstractTCHCController
{
    protected $handler;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct(TypesHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
        $this->middleware('csrf')->except(['index', 'show', 'create', 'edit']);
    }

    public function index()
    {
        return view('types.index')->with('types', $this->handler->getAll());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create()
    {
        return view('types.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $dto = MetadataDTO::fromRequest($request);
        $this->handler->create($dto);

        return $this->index();
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return response('', 204);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($id)
    {
        return view('types.edit')->with('detail', $this->handler->findById($id));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $dto = MetadataDTO::fromRequest($request);
        $this->handler->update($id, $dto);

        return redirect('/loaicongvan');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $this->handler->delete($id);

        return redirect('/loaicongvan');
    }
}
