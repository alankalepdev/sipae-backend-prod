# SIPAE Back-End

## Actualizacion `25/01/16` 

## Configurar nuestra instancia de PHP

Symfony para poder trabajar de una manera mas optima, requiere las extensiones `intl` y `php accelerator` instaladas y configuradas dentro de nuestra instancia de php:

1. Para Activar la extension `intl`, descomentaremos la siguiente linea en el archivo `php.ini` de nuestra instancia de `PHP`
	`extension=php_intl.dll`
2. Para instalar y activar la extension `php accelerator`
    1. Descargar la [extension](http://windows.php.net/downloads/pecl/releases/apcu/4.0.6/php_apcu-4.0.6-5.6-ts-vc11-x86.zip) correspondiente.
	2. Abrir la ubicacion y copiar el siguiente archivo en la carpeta `/ext` de nuestra instancia de `PHP`
		```
		php_apcu.dll
		```
	3. Agregar la siguiente linea en el archivo `php.ini` de nuestra instancia de `PHP`

		```
		extension=php_apcu.dll
		```

## Actualizacion `17/01/16` 

### Integracion SqlServer 2008,2012

El proyecto se actualizo para integrarlo con el motor de base de datos Sql Server 2008 o Sql Server 2012, en base a la solicitud por parte del personal TI del COLSAN y hacer uso del licenciamiento con el que cuentan.

Se debera instalar el controlador a la instancia de php que tengamos instalada:

1. Descargar el [driver](https://msdn.microsoft.com/en-us/sqlserver/ff657782.aspx)
2. Durante la instalacion elegir la carpeta donde se instalara (ej C:/phpDriverSqlServer)
3. Abrir la ubicacion y copiar los siguientes archivos en la carpeta `/ext` de nuestra instancia de `PHP`

	```
	php_sqlsrv_56_ts.dll
	php_pdo_sqlsrv_56_ts.dll
	```

4. Agregar las siguientes lineas en el archivo `php.ini` de nuestra instancia de `PHP`

	```
	extension=php_sqlsrv_56_ts.dll
	extension=php_pdo_sqlsrv_56_ts.dll
	```

5.-Reiniciar nuestra instancia de PHP



### En caso de que aparesca el siguiente error al ejecutar el comando `php bin/console doctrine:database:create`:

```
[Doctrine\DBAL\Driver\PDOException]
SQLSTATE[IMSSP]: This extension requires the Microsoft ODBC Driver 11 for SQL Server to communicate with SQL Server. Access the following URL to download the ODBC Driver 11 for SQL Server for x86: http://go.microsoft.com/fwlink/?LinkId=163712
```

1. Instalar el siguiente [driver] (https://www.microsoft.com/en-us/download/details.aspx?id=36434) dependiendo de la arquitectura( x86 o x64) de nuestra instalacion de Sql Server.

---
## Instrucciones de Uso

Una vez clonado el proyecto correr los siguientes commandos para crear la base de datos
(Se requiere tener una instancia de Mysql o Sql Server 2008 o Sql Server 2012)

1. ~~Instalaremos las dependencias los plugins necesarios para nuestro proyecto~~
	~~`composer install`~~
	**Las bibliotecas finales se encuentran instaladas, solo se debe configurar un archivo utilizando el archivo[app/config/paramers.yml.dist](app/config/paramers.yml.dist)**

2. Crearemos nuestra base de datos
	`php bin/console doctrine:database:create`

3. Crearemos nuestras tablas dentro de la base de datos, utilizando los archivos de Entidades
	`php bin/console doctrine:schema:create`

4. Para ejecutar el proyecto ejecutar el siguiente comando:

	`php bin/console server:run`


5. Para ver la documentacion de la api entrar al siguiente url con el proyecto corriendo:
	[http://localhost:8000/api/doc](http://localhost:8000/api/doc)