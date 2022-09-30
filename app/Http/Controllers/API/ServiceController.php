<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\AboutUs;
use App\Models\Help;
use App\Models\Service;
use App\Models\ServiceImage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Validator;


class ServiceController extends BaseController
{

    public function servicePost(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'phone' =>     'required',
            'zip' => 'required',
            'address' => 'required',
            'landmark' => 'required',
            'details' => 'required',
            'address' => 'required',
            'service' => 'required',
            'image' => 'mimes:jpeg,jpg,png|max:2048|dimensions:min_width=100,min_height=100'
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }
        try {
            $input = $request->all();
            $file_name = null;
            if ($request->hasFile('file')) {
                $files = $request->file('file');
                $file_name = uploadMultiImages($files, 'service_image', null, []);
            }

            $serviceCode = strtotime(date("Y-M-d h:i:s"));
            $input['image'] = $file_name;
            $input['service_code'] = $serviceCode;
            $input['status'] =  'processing';
            $user = Service::create($input);
            $success['service_code'] =  $serviceCode;
            $success['service_id'] =  $user->id;

            return $this->sendResponse($success, 'Your service request submitted successfully.');
        } catch (\Exception  $e) {
            return $this->sendError('Validation Error.', $e->getMessage());
        }
    }
    public function serviceImagePost(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'service_id' => 'required',
            'file' => 'required|mimes:jpeg,jpg,png|max:2048'
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }
        //  dd($request->all());
        try {
            $input = $request->all();
            $file_name = null;
            if ($request->hasFile('file')) {
                $files = $request->file('file');
                $file_name = uploadMultiImages($files, 'service_image', null, []);
            }


            $input['image'] = $file_name;
            // dd($input);

            $image = ServiceImage::create($input);
            $success['image'] =  $image;

            return $this->sendResponse($success, 'Your service request submitted successfully.');
        } catch (\Exception  $e) {
            return $this->sendError('Validation Error.', $e->getMessage());
        }
    }


    public function viewService(Request $request, $service_code)
    {
        $validator = Validator::make(['service_code' => $service_code], [
            'service_code' => 'required|exists:services,service_code',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }
        try {

            $service = Service::where([
                'service_code' => $service_code
            ])->first();
            $service->image = asset('uploads/service_image/original', $service);
            $success['service'] =  $service;

            return $this->sendResponse($success, 'Service info found successfully.');
        } catch (\Exception  $e) {
            return $this->sendError('Validation Error.', $e->getMessage());
        }
    }

    public function aboutUs($slug)
    {
        try {

            $service = AboutUs::where([
                'status' => 1,
                'slug' => $slug
            ])->get();

            $success['about'] =  $service;

            return $this->sendResponse($success, 'About us info found successfully.');
        } catch (\Exception  $e) {
            return $this->sendError('Validation Error.', $e->getMessage());
        }
    }
    public function helpCenter($typeId)
    {
        try {

            $service = Help::where([
                'status' => 1,
                'help_type' => $typeId
            ])->get();

            $success['helps'] =  $service;

            return $this->sendResponse($success, 'help center info found successfully.');
        } catch (\Exception  $e) {
            return $this->sendError('Validation Error.', $e->getMessage());
        }
    }
}
