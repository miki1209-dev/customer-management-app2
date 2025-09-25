<?php

namespace App\Services;

use App\Models\Customer;

// 顧客情報関連の処理をまとめるための設計図（クラス）
class CustomerService
{
	//顧客情報をDBから取得するメソッド
	public function getAllCustomers()
	{
		return Customer::latest()->get();
	}

	//顧客情報の登録処理
	public function createCustomers(array $data): Customer
	{
		return Customer::create($data);
	}

	//顧客情報の更新処理
	public function updateCustomer(Customer $customer, array $data)
	{
		$customer->update($data);
		return $customer->refresh();
	}

	//顧客情報の削除
	public function destroyCustomer(Customer $customer)
	{
		$customer->delete();
	}
}
