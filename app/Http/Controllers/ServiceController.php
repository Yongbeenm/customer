<?php

namespace App\Http\Controllers;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller {
	public function index() {
		$services = Service::latest()->get();
		return view('services.index', compact('services'));
	}

	public function create() {
		return view('services.create');
	}

	public function store(Request $request) {
		Service::create($request->validate([
			'name' => 'required',
			'duration' => 'required|integer',
			'price' => 'required|numeric',
		]));
		return redirect()->route('services.index')->with('success', 'Service created.');
	}

	public function edit(Service $service) {
		return view('services.edit', compact('service'));
	}

	public function update(Request $request, Service $service) {
		$service->update($request->validate([
			'name' => 'required',
			'duration' => 'required|integer',
			'price' => 'required|numeric',
		]));
		return redirect()->route('services.index')
			->with('success', 'Service updated.');
	}

	public function destroy(Service $service) {
		$service->delete();
		return back()->with('success', 'Service deleted.');
	}
}