<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            $customer = Customer::with('customerType')
                ->latest()
                ->get();

            if($customer->isEmpty()){
                return response()->json([
                    'status' => false,
                    'message' =>"Customer Not Found"
                ],404);
            }

            return response()->json([
                'status'=>true,
                'message'=>"All Customer Get Successfully",
                'data' => $customer
            ],200);


        }catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ],500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $validated = Validator::make($request->all(), [
                'customer_type_id' => 'required|exists:customer_types,id',
                'name'             => 'required|string|min:3|max:100',
                'gender'           => 'required|in:Male,Female',
                'phone'            => 'required|string|max:20',
                'email'            => 'nullable|email|max:255',
                'address'          => 'nullable|string|max:255',
            ]);
            if($validated->fails()){
                return response()->json([
                    'status' => false,
                    'message'=> $validated->errors()
                ],422);
            }
            $data = $validated->validated();
            $customer = Customer::create($data);

            return response()->json([
                'status' => true,
                'message' => "Customer Cretaed Sucessfully",
                'data' => $customer
            ],201);
        }catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ],500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try{
            $customer = Customer::find($id);
            if(!$customer){
                return response()->json([
                    'status' => false,
                    'message' => "Customer Not Found To show"
                ],404);
            }
            return response()->json([
                'status' =>true,
                'message' => "Customer Get By ID Successfully",
                'data' => $customer
            ],200);

        }catch(Exception $e){
            return response()->json([
                'status' => false,
                'message'=> $e->getMessage()
            ],500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try{

            $customer = Customer::find($id);
            if(!$customer){
                return response()->json([
                    'status' =>false,
                    'message' =>"Customer Not Found To Update"
                ],404);
            }
            $validated = Validator::make($request->all(), [
                'customer_type_id' => 'required|exists:customer_types,id',
                'name'             => 'required|string|min:3|max:100',
                'gender'           => 'required|in:Male,Female',
                'phone'            => 'required|string|max:20',
                'email'            => 'nullable|email|max:255',
                'address'          => 'nullable|string|max:255',
            ]);
            if($validated->fails()){
                return response()->json([
                    'status' => false,
                    'message'=> $validated->errors()
                ],422);
            }
            $data = $validated->validated();
            $customer->update($data);
            return response()->json([
                'status' =>true,
                'message' =>"Customer Updated Successfully",
                'data'=> $customer
            ],200);
        }catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ],500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $customer = Customer::find($id);
            if(!$customer){
                return response()->json([
                    'status' =>false,
                    'message' =>"Customer Not Found To delete"
                ],404);
            }
            $customer->delete();
            return response()->json([
                'status' => true,
                'message' =>"Customer Deleted Successfully"
            ],200);
        }catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' =>$e->getMessage()
            ],500);
        }
    }
}
