<?php
session_start();
class myDBC {
	
    public $mysqli = null;
 
    public function __construct() {
 
        include_once "dbconfig.php";
        $this->mysqli = new mysqli(DB_SERVER, DB_USER, DB_PASS, DB_NAME);
 
        if ($this->mysqli->connect_errno) {
            echo "Error MySQLi: ("&nbsp. $this->mysqli->connect_errno.") " . $this->mysqli->connect_error;
            exit();
        }
        $this->mysqli->set_charset("utf8");
    }
 
    public function runQuery($qry) {
        $result = $this->mysqli->query($qry);
        return $result;
    }
 
			public function seleccionar_datos()
			{
				//Variable de Nombre de Usuario
		if (empty($_SESSION['BusUsu']))
		{
			$usubus = '';
		}
		else
		{
			$usubus = $_SESSION['BusUsu'];
		}
		//Variable Nombre
		if(empty($_SESSION['BusNom']))
		{
			$nombus = '';
		}
		else
		{
			$nombus = $_SESSION['BusNom'];
		}
		//Variable Apellido
		if(empty($_SESSION['BusApe']))
		{
			$apebus = '';
		}
		else
		{
			$apebus = $_SESSION['BusApe'];
		}
		
		echo $usubus;
		echo $nombus;
		echo $apebus;
		
        $q = "SELECT * FROM usuario where usuario like '%$usubus%' and nombre like '%$nombus%' and apellidos like '%$apebus%'";
 
        $result = $this->mysqli->query($q);
 
        //Array asociativo que contendrá los datos
        $valores = array();
 
        if( $result->num_rows == 0)
        {
            echo'<script type="text/javascript">
                alert("ningun registro");
                </script>';
        }
 
        else{
 
            while($row = mysqli_fetch_assoc($result))
            {
                //Se crea un arreglo asociativo
                array_push($valores, $row);
            }
        }
        //Regresa array asociativo
        return $valores;
    }
}
?>