<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Validator;

class RegisterController extends BaseController
{
    /**
     * Register api
     *
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'phone' => 'required|unique:users,phone',
            'zip' => 'required',
            'address' => 'required',
            'file' => 'mimes:jpeg,jpg,png|max:2048|dimensions:min_width=100,min_height=100'
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }
        try {
            $input = $request->all();
            $input['password'] = bcrypt($input['phone']);
            $input['email'] = $input['phone'] . '@main10.in';

            $file_name = null;
            if ($request->hasFile('file')) {
                $files = $request->file('file');
                $file_name = uploadMultiImages($files, 'profile_image', null, []);
            }

            $input['profile_image'] = $file_name;
            $success['status'] =  0;
            $user = User::create($input);
            $success['token'] =  $user->createToken('MyApp')->plainTextToken;
            $success['user'] =  $user;

            return $this->sendResponse($success, 'Agent register successfully.');
        } catch (\Exception  $e) {
            return $this->sendError('Validation Error.', $e->getMessage());
        }
    }

    /**
     * Register api
     *
     * @return \Illuminate\Http\Response
     */
    public function viewAgent(Request $request, $phone)
    {
        $validator = Validator::make(['phone' => $phone], [
            'phone' => 'required|exists:users,phone',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }
        try {

            $user = User::where([
                'phone' => $phone
            ])->first();
            $user->profile_image = ($user->profile_image == null || $user->profile_image == '') ? 'assets/Images/profile-pic.png' : asset('uploads/profile_image/original') . '/' . $user->profile_image;

            $success['user'] =  $user;

            return $this->sendResponse($success, 'Agent found successfully.');
        } catch (\Exception  $e) {
            return $this->sendError('Validation Error.', $e->getMessage());
        }
    }

    public function updateAgentPayment(Request $request)
    {
        try {
            $user = User::where([
                'id' => auth('sanctum')->user()->id
            ])->update([
                'payment_date' => date('Y-m-d H:i:s'),
                'payment_amount' => $request->input('payment_amount'),
                'payment_status' => $request->input('payment_status'),
                'payment_id' => $request->input('payment_id'),
            ]);

            $userInfo = User::find(
                auth('sanctum')->user()->id
            );
            $success['user'] =  $userInfo;

            return $this->sendResponse($success, 'Agent payment updated successfully.');
        } catch (\Exception  $e) {
            return $this->sendError('Validation Error.', $e->getMessage());
        }
    }


    /**
     * Login api
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            $success['token'] =  $user->createToken('MyApp')->plainTextToken;
            $success['name'] =  $user->name;

            return $this->sendResponse($success, 'User login successfully.');
        } else {
            return $this->sendError('Unauthorised.', ['error' => 'Unauthorised']);
        }
    }
}
