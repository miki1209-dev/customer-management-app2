<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use App\Services\CustomerService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CustomerController extends Controller
{
	//CustomerServiceをこのCustomerController内で使えるように設定
	protected CustomerService $customerService;

	//CustomerServiceないで定義したメソッドを使えるように一番最初に$customerServiceをcustomerServiceに代入
	protected function __construct(CustomerService $customerService)
	{
		$this->customerService = $customerService;
	}

	public function index(): JsonResponse
	{
		try {
			$customers = $this->customerService->getAllCustomers();

			return response()->json([
				'status' => 'success',
				'data' => $customers,
			], 200);
		} catch (Exception $e) {
			Log::error($e->getMessage());

			return response()->json([
				'status' => 'error',
				'message' => '顧客データの取得が失敗しました',
			], 500);
		}
	}

	public function store(StoreCustomerRequest $request): JsonResponse
	{
		try {
			$customer = $this->customerService->createCustomers($request->validated());

			return response()->json([
				'status' => 'success',
				'data' => $customer,
			], 201);
		} catch (Exception $e) {
			Log::error($e->getMessage());

			return response()->json([
				'status' => 'error',
				'message' => '顧客データの登録に失敗しました',
			], 500);
		}
	}

	public function show(Customer $customer): JsonResponse
	{
		try {
			return response()->json([
				'status' => 'success',
				'data' => $customer,
			], 200);
		} catch (Exception $e) {
			Log::error($e->getMessage());

			return response()->json([
				'status' => 'error',
				'message' => '顧客データの取得が失敗しました',
			], 500);
		}
	}

	public function update(UpdateCustomerRequest $request, Customer $customer): JsonResponse
	{
		try {
			$updated = $this->customerService->updateCustomer($customer, $request->validated());
			return response()->json([
				'status' => 'success',
				'data' => $updated,
			], 200);
		} catch (Exception $e) {
			Log::error($e->getMessage());

			return response()->json([
				'status' => 'error',
				'message' => '顧客データの更新が失敗しました',
			], 500);
		}
	}

	public function destroy(Customer $customer): JsonResponse
	{
		try {
			$this->customerService->destroyCustomer($customer);

			return response()->json([
				'status' => 'success',
				'message' => '顧客データの削除が成功しました',
			], 200);
		} catch (Exception $e) {
			Log::error($e->getMessage());

			return response()->json([
				'status' => 'error',
				'message' => '顧客データの削除に失敗しました',
			], 500);
		}
	}
}
