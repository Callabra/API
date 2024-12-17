<?php

namespace Callabra;

class Account extends Api  {


	public static function details($id)
	{

		self::setModule("accounts");
		self::setAction("get");


		self::addParameter("accounts","id",$id);

		$result = self::send();

		return $result;			
	}	


	public static function subscriptions($id,$status,$plan) {

		self::setModule("subscriptions");
		self::setAction("search");

		$parameters['account'] = $id;
		$parameters['status'] = $status;
		$parameters['plan'] = $plan;

		self::addParameters("subscriptions",array('WHERE'=>$parameters));

		$result = self::send();

		return $result;	

	}

	public static function lookup($field,$value)
	{
		self::setModule("accounts");
		self::setAction("lookup");

		self::addParameter("accounts","field",$field);
		self::addParameter("accounts","value",$value);


		$result = self::send();

		return $result;


	}


}
?>