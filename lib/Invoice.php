<?php

namespace Callabra;

class Invoice extends Api {

	var $account;
	var $items;
	var $coupon;

	function account($id) {

			#Debug::log("test","tEST");

	}

	function addItem(string $name, string $description, float $unit_cost, int $quantity) {


	}

	public static function reminder(string $id) {

		self::setModule("invoices");
		self::setAction("reminder");

		self::addParameter("invoices", "id" , $id);

		$result = self::send();

		return $result;

	}




}

?>