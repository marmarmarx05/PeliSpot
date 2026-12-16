DROP TABLE IF EXISTS usuarios, comentarios, peliculas;

CREATE DATABASE IF NOT EXISTS pelispot 
DEFAULT CHARACTER SET utf8mb4 
DEFAULT COLLATE utf8mb4_unicode_ci; 
USE pelispot; 



CREATE TABLE usuarios ( 
  id                  INT PRIMARY KEY AUTO_INCREMENT, 
  nombre_usuario      VARCHAR(20) NOT NULL UNIQUE, 
  contrasenia         VARCHAR(100) NOT NULL, 
  nombre              VARCHAR(50), 
  apellidos           VARCHAR(80), 
  fecha_nacimiento    DATE, 
  genero              VARCHAR(10), 
  telefono            VARCHAR(20), 
  domicilio           VARCHAR(255), 
  correo_electronico  VARCHAR(100) NOT NULL,
  fecha_creacion      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, 
  activo              BOOLEAN NOT NULL DEFAULT TRUE 
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; 


CREATE TABLE peliculas ( 
  id               INT PRIMARY KEY AUTO_INCREMENT, 
  titulo           VARCHAR(100) NOT NULL UNIQUE, 
  fecha_creacion   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, 
  activo           BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE comentarios ( 
  id               INT PRIMARY KEY AUTO_INCREMENT, 
  id_usuario       INT NOT NULL, 
  id_pelicula      INT NOT NULL,
  texto            TEXT NOT NULL, 
  fecha_creacion   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, 
  activo           BOOLEAN NOT NULL DEFAULT TRUE 
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE 
  FOREIGN KEY (id_pelicula) REFERENCES peliculas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;