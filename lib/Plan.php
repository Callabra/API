<?php

namespace Callabra;

class Plan extends Api {

	public static function coupon($plan = null, $coupon = null)
	{

		self::setModule("plans");
		self::setAction("coupon");

		self::addParameter("plans", "plan" , $plan);
		self::addParameter("plans", "coupon" , $coupon);

		$result = self::send();

		return $result;

	}


	public static function check(string $plans, string $coupon = null, string $subscription = null)
	{

		self::setModule("plans");
		self::setAction("check");
		

		self::addParameter("plans", "plan" , $plans);
		self::addParameter("plans", "coupon" , $coupon);
		self::addParameter("plans", "subscription" , $subscription);

		$result = self::send();

		return $result;

	}



}

?>