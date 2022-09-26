<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class AgentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $userData = User::where(['status' => 1])->where('id', '<>', '1')->get();
        return view('admin.agent.list', compact('userData'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.agent.agent');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $agent = User::findOrFail($id);
        return view('admin.agent.agent', compact('agent'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // dd($request->all(), $id);

        $agent = User::findOrFail($id);
        User::where('id', $id)->update([
            'status' => $request->input('status')
        ]);
        return redirect()->route('agent.index')->with('msg', 'Agent status updated successfully.')
            ->with('color', 'success');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function serviceList(Request $request)
    {

        $services = Service::get();
        return view('admin.services.list', compact('services'));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function serviceDetail($id)
    {
        $service = Service::with(['serviceFiles'])->findOrFail($id);
        // dd($service);
        return view('admin.services.services', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateService(Request $request, $id)
    {

        // dd($request->all(), $id, $request->input('status'));
        $agent = Service::findOrFail($id);

        // dd($request->all());

        // dd();
        Service::where('id', $id)->update([
            'status' => $request->input('status'),
            'visit_time' => $request->input('visit_date') . ' ' . $request->input('visit_time'),
        ]);
        return redirect()->route('serviceList')->with('msg', 'Service status updated successfully.')
            ->with('color', 'success');
    }
}
