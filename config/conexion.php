<?php
class ConexionMySQL{
    private $host = "localhost";
    private $bd = "registros";
    private $usuario = "root";
    private $password = "";
    private $charset = "utf8";

    protected $conexion;

    public function __construct() {
        try{
            $dsn = "mysql:host={$this->host}; dbname={$this->db}; charset={$this->charset}";

            $this->conexion = new PDO($dsn, $this->usuario, $this->password);

            //configuraciones
            $this->conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conexion->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            }catch(PDOException $e){
                die("Error en la conexion Mysql: ".$e->getMessage());
            }
    } 

    public function getConexion(){
        return $this->conexion;
    }
   
}
