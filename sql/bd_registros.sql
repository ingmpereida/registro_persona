
/* Crear la base de datos para MySQL*/
CREATE DATABASE registros;
USE registros

/*Creamos la tabla persona para MySQL*/
CREATE TABLE persona(
    id_persona INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    primer_apellido VARCHAR(100) NOT NULL,
    segundo_apellido VARCHAR(100) NULL,
    fecha_nacimiento DATE NOT NULL,
    edad INT NOT NULL,
    telefono VARCHAR(10) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    direccion TEXT NOT NULL,
    fotografia VARCHAR(255) NOT NULL,
    hora TIME NOT NULL DEFAULT (CURRENT_TIME()),
    fecha DATE NOT NULL DEFAULT (CURRENT_DATE()),
    estado INT NOT NULL DEFAULT 1
);