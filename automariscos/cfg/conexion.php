<?php
class conectar
{
  
    private $servidor="localhost";
    private $usuario="root";
    private $bd="automariscos";
    private $password="root";

    public function conexionMySQL()
    {
        $conexion=mysqli_connect($this->servidor,
									 $this->usuario,
									 $this->password,
                                     $this->bd) ;
									 if (!$conexion) {
										echo  mysqli_connect_error() . PHP_EOL;
										//header("location:../chachalacas/404.html");
										exit;
									}
									mysqli_set_charset($conexion,"utf8");				
			return $conexion;
        


    }
}
?>





