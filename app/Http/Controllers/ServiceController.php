<?php

namespace App\Http\Controllers;

use App\Enums\UserRoleEnum;
use App\Http\Requests\Service\StoreServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Service::query();

        if (Auth::user()->role === UserRoleEnum::Client->value) {
            $query->where('is_active', true)
                ->with('creator:id,name,avatar');
            $rowsPerPage = 30;
        } elseif (Auth::user()->role === UserRoleEnum::Vendor->value) {
            $query->where('vendor_id', Auth::id());
            $rowsPerPage = 20;
        } else {
            abort(403); // if other roles try to access the link from the search bar
        }

        $services = $query
            ->orderByDesc('updated_at')
            ->paginate($rowsPerPage)
            ->onEachSide(1)
            ->withQueryString();

        return Inertia::render('services/Index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('services/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceRequest $request)
    {
        Auth::user()->services()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Service created')]);

        return redirect()->route('service.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateServiceRequest $request, Service $service)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        //
    }
}
