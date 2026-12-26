# LIGA DE BÁSQUETBOL
### Sistema Web para la Gestión de una Liga de Básquetbol

## Integrantes

-  JULIO RAPHAEL LASTRA ORCCON 
-  JORGE LUIS TTUPA HUALLA 
-  LOPEZ KILLE DIEGO AMILCAR 

## 1. Descripción del proyecto

Liga de Básquetbol es un sistema web creado para facilitar la organización y administración de una liga de básquetbol. Su principal propósito es ayudar a gestionar los equipos, jugadores, partidos, resultados y estadísticas de una competición deportiva.

El sistema permite organizar los encuentros, consultar las posiciones de los equipos, conocer a los jugadores con mejor rendimiento y llevar un mejor control de las actividades de la liga.

Además, cuenta con una página pública donde se puede consultar información de la competición y diferentes herramientas que facilitan la organización de los partidos.

El proyecto fue desarrollado utilizando Laravel, PHP y MySQL, con una interfaz visual inspirada en el estilo de la NBA.

## 2. Objetivos del proyecto

### Objetivo general

Desarrollar un sistema web que facilite la administración de una liga de básquetbol, permitiendo organizar equipos, jugadores, partidos y estadísticas de manera sencilla y ordenada.

### Objetivos específicos

- Registrar y administrar los equipos participantes.
- Gestionar la información de los jugadores.
- Organizar los partidos de la competición.
- Generar calendarios de encuentros automáticamente.
- Consultar los resultados y posiciones de los equipos.
- Llevar un control de los puntos y estadísticas de los jugadores.
- Mostrar información pública de la liga.
- Facilitar la impresión y descarga de información de los partidos.

## 3. Funcionalidades del sistema

El sistema cuenta con las siguientes funcionalidades:

-  Gestión de equipos:  permite registrar, editar, consultar y administrar los equipos participantes.
-  Gestión de jugadores:  permite registrar y administrar los jugadores de cada equipo.
-  Gestión de partidos:  permite organizar los encuentros y registrar sus resultados.
-  Tabla de posiciones:  muestra la clasificación de los equipos según su rendimiento.
-  Estadísticas:  permite consultar el rendimiento de los equipos y jugadores.
-  Diseño personalizado:  presenta una interfaz inspirada en el estilo visual de la NBA.

## 4. Issues implementados

Durante el desarrollo del proyecto se trabajaron ocho Issues, cada uno enfocado en mejorar una parte del sistema.

### Issue 1. Vista pública de la liga

Se creó una página principal donde cualquier persona puede consultar información de la competición sin necesidad de iniciar sesión.

Incluye:
- Resumen general de la liga.
- Próximos partidos.
- Tabla de posiciones.
- Últimos resultados.

### Issue 2. Filtros de partidos

Se incorporaron opciones para encontrar partidos de manera más rápida.

Permite:
- Buscar por equipo local.
- Buscar por equipo visitante.
- Filtrar por estado del partido.
- Buscar por fechas.
- Limpiar los filtros cuando sea necesario.

### Issue 3. Registro de puntos por jugador

Se agregó la posibilidad de registrar los puntos que consigue cada jugador durante un partido.

También se incorporaron controles para evitar registros incorrectos y mantener organizada la información de cada encuentro.

### Issue 4. Tabla de goleadores

Se creó una sección para conocer a los jugadores que destacan durante la competición.

Incluye:
- Jugadores con más puntos.
- Líderes en rebotes.
- Líderes en asistencias.
- Clasificación de los 10 mejores jugadores.

### Issue 5. Generación automática del calendario

Se implementó una herramienta que permite generar automáticamente los enfrentamientos entre los equipos participantes.

Incluye:
- Organización de partidos entre todos los equipos.
- Calendario de ida.
- Calendario de ida y vuelta.
- Vista previa de los partidos antes de guardarlos.

### Issue 6. Racha de los últimos cinco partidos

Se agregó una sección que permite conocer los resultados recientes de cada equipo.

Los resultados se representan mediante indicadores visuales:

-  G (verde):  partido ganado.
-  P (rojo):  partido perdido.
-  —:  el equipo todavía no tiene partidos registrados.

### Issue 7. Colores y siglas de los equipos

Se incorporó la opción de personalizar la apariencia de cada equipo.

Incluye:
- Registro de siglas.
- Selección de colores personalizados.
- Vista previa de los cambios.
- Identificación visual de los equipos en las tablas y listados.

### Issue 8. Exportación de posiciones e impresión de actas

Se agregaron herramientas para guardar e imprimir información importante de la competición.

Incluye:
- Descarga de la tabla de posiciones en formato CSV.
- Apertura del archivo descargado en Excel.
- Botón para imprimir las actas de los partidos.
- Formato de impresión organizado y con espacios para las firmas.

## 5. Resumen de los Issues

| N.º | Issue | Resultado |
|---:|---|---|
| 1 | Vista pública de la liga | Consulta pública de partidos, posiciones y resultados. |
| 2 | Filtros de partidos | Búsqueda de encuentros por equipos, estado y fechas. |
| 3 | Puntos por jugador | Registro de puntos individuales. |
| 4 | Tabla de goleadores | Clasificación de los mejores jugadores. |
| 5 | Calendario automático | Organización automática de los enfrentamientos. |
| 6 | Racha de equipos | Consulta de los últimos cinco resultados. |
| 7 | Colores y siglas | Personalización de los equipos. |
| 8 | Exportación e impresión | Descarga de posiciones e impresión de actas. |

## 6. Herramientas utilizadas

Para desarrollar el proyecto se utilizaron las siguientes herramientas:

-  Laravel:  para desarrollar el sistema web.
-  PHP:  para programar las funcionalidades.
-  MySQL:  para guardar la información del sistema.
-  Composer:  para instalar los componentes necesarios.
-  HTML y CSS:  para crear y diseñar las páginas.
-  JavaScript:  para agregar algunas funciones interactivas.
-  Visual Studio Code:  para escribir y editar el código.
-  Git y GitHub:  para guardar los cambios y trabajar en equipo.
-  Laragon:  para ejecutar el proyecto en el entorno local.

## 7. Trabajo colaborativo

El desarrollo se organizó mediante GitHub, utilizando Issues para dividir las tareas y ramas para trabajar en diferentes funcionalidades.

Cada Issue representó una mejora del sistema. Los cambios se trabajaron por separado y posteriormente se integraron en la rama   develop  .

También se utilizaron Pull Requests para compartir los avances, revisar los cambios y facilitar el trabajo entre los integrantes.

 Repositorio del proyecto: 

https://github.com/Snown101/Liga_Basquet

 Rama de desarrollo:    develop  

## 8. Pruebas del sistema

Se incorporaron pruebas automáticas para comprobar que las funcionalidades desarrolladas trabajen correctamente.

El archivo principal de pruebas es:

  tests/Feature/IssuesLigaTest.php  

Para ejecutar las pruebas se utiliza:

      bash
php artisan test
      

Según el paquete de implementación, se contemplan siete pruebas que verifican los ocho Issues.

También se configuró un proceso de revisión automática en GitHub para ejecutar las pruebas cuando se realizan cambios en las ramas   main   y   develop  .

## 9. Requisitos para ejecutar el proyecto

Antes de instalar el sistema se necesitan las siguientes herramientas:

- PHP 8.2 o superior.
- Composer.
- MySQL.
- Git.
- Laragon (recomendado).
- Visual Studio Code.
- Un navegador web.

## 10. Instrucciones de instalación y ejecución

### Paso 1. Descargar el proyecto

Abrir PowerShell o la terminal y ejecutar:

      bash
git clone -b develop https://github.com/Snown101/Liga_Basquet.git
      

### Paso 2. Ingresar a la carpeta

      bash
cd Liga_Basquet
      

### Paso 3. Abrir el proyecto

      bash
code .
      

### Paso 4. Instalar los componentes necesarios

      bash
composer install
      

### Paso 5. Crear el archivo de configuración

En PowerShell ejecutar:

      powershell
Copy-Item .env.example .env
      

### Paso 6. Crear la base de datos

Abrir MySQL o phpMyAdmin y crear una base de datos llamada:

      sql
CREATE DATABASE liga_basquet;
      

### Paso 7. Configurar la conexión

Abrir el archivo   .env   y colocar los datos de conexión:

      env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=liga_basquet
DB_USERNAME=root
DB_PASSWORD=
      

Los datos deben coincidir con la configuración de MySQL del equipo.

### Paso 8. Generar la clave del proyecto

      bash
php artisan key:generate
      

### Paso 9. Crear las tablas de la base de datos

      bash
php artisan migrate
      

### Paso 10. Cargar los datos iniciales

      bash
php artisan db:seed
      

### Paso 11. Actualizar las vistas y rutas

      bash
php artisan route:clear
php artisan view:clear
      

### Paso 12. Ejecutar las pruebas

      bash
php artisan test
      

### Paso 13. Iniciar el sistema

      bash
php artisan serve
      

### Paso 14. Ingresar desde el navegador

Abrir el navegador y colocar la siguiente dirección:

http://127.0.0.1:8000

Desde allí se podrá ingresar al sistema y utilizar las funcionalidades disponibles.

## 11. Formas de integrar los ocho Issues

El paquete de implementación contiene dos alternativas para trabajar con las funcionalidades.

### Opción 1. Integración por separado

La carpeta   02_por_issue_gitflow/   contiene los ocho Issues separados.

Cada carpeta incluye los archivos correspondientes a una funcionalidad y un documento llamado   INSTRUCCIONES_GITFLOW.txt  , donde se indican los pasos para crear la rama, realizar los cambios y enviar un Pull Request.

Esta opción permite que cada integrante trabaje en una funcionalidad diferente.

### Opción 2. Proyecto completo

La carpeta   01_proyecto_integrado_8_issues/   contiene todos los archivos necesarios para integrar los ocho Issues en el proyecto.

Para utilizar esta opción:

1. Copiar todo el contenido de la carpeta.
2. Pegar los archivos en la carpeta principal de   Liga_Basquet  .
3. Reemplazar los archivos cuando corresponda.
4. Ejecutar las migraciones.
5. Cargar los datos iniciales.
6. Ejecutar las pruebas.
7. Iniciar el servidor.

Comandos:

      bash
php artisan migrate
php artisan db:seed
php artisan route:clear
php artisan view:clear
php artisan test
php artisan serve
      

## 12. Estructura general del proyecto

      text
Liga_Basquet/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
├── resources/
│   └── views/
│
├── routes/
│   └── web.php
│
├── tests/
│   └── Feature/
│
├── .github/
│   └── workflows/
│
├── .env.example
├── artisan
├── composer.json
├── composer.lock
└── README.md
      

## 13. Conclusión

El proyecto Liga de Básquetbol busca facilitar la organización y administración de una competición deportiva mediante un sistema web sencillo y práctico.

Con la implementación de los ocho Issues se agregaron nuevas herramientas que permiten consultar información de la liga, organizar partidos automáticamente, registrar puntos de los jugadores, conocer a los mejores anotadores, revisar las rachas de los equipos y exportar información importante.

Además, el trabajo colaborativo mediante GitHub permitió que los integrantes participaran en el desarrollo de diferentes funcionalidades y que estas se integraran en un solo proyecto.

El resultado es un sistema que reúne las principales herramientas necesarias para gestionar y dar seguimiento a una liga de básquetbol.

---

 Repositorio:  https://github.com/Snown101/Liga_Basquet

 Rama: develop  

 Proyecto:  Liga de Básquetbol

 Integrantes:  Julio Raphael Lastra Orccon, Jorge Luis Ttupa Hualla y Lopez Kille Diego Amilcar.