<?php
	class DataBase{

	private static $db_host = "businesfactory.co";
	// private static $db_host = "localhost";
	private static $db_name = "businessfactory";
	private static $db_user = "f6cERNJi42GN2A";
	private static $db_pass = "P4KnObVrcogA6qu0lIc8";

	private static $cont = null;

	#Funciòn para conectar a base de datos
	public static function connect(){
		if(null == self::$cont){
		  try{
			self::$cont = new PDO("mysql:host=".self::$db_host.";"."dbname=".self::$db_name, self::$db_user, self::$db_pass);
			self::$cont->exec("SET CHARACTER SET utf8");
		  }catch(PDOException $e){
			$e->getMessage();
		  }
		}
		return self::$cont;
	  }

	  # Creamos la funcion para desconectarnos de la base de datos
	  public static function disconnect(){
		self::$cont = null;
	  }
	#Local
	#Clave sitio web
	#6Lcxq3MaAAAAAHlQp2OnQex0pSCmKbV4UUK-T-Om
	#Clave Secreta
	#6Lcxq3MaAAAAAE5FQY57G1waaSHW2uKlEwJyx8JZ
	#Web
	#Clave sitio web
	#6LfEoXMaAAAAAEs0quYCO-6v6w0nCNWtaps93U_L
	#Clave Secreta
	#6LfEoXMaAAAAAGQ51G0-0udThuPO9-WH5_fKpcKb
	}

