# Guia de Código de BackEnd
Para mantener un control y armonía del proyecto se deberán seguir las siguientes guías:
1. [Branches de Trabajo](#branches) 
2. [Guía para Integrar Código al Repositorio Central](#subirCodigo)
3. [Reglas de Codificación](#reglas)
4. [Reglas de Commit's en Git](#commit)
5. [Reglas de Documentación](#reglasDocumentacion)

## <a name="branches"></a> Branches de Trabajo
- **(nombre_branch).-** Se debe generar una branch por showcase a implementar, apartir de 'desarrollo' o 'ejemploTodo'
- **master.-** Aquí se integrara el codigo para cada release
- **desarrollo.-** Aquí se integraran todos los desarrollos siguiendo el [Guia para Subir Codigo](#subirCodigo)
- **ejemploTodo.-** branch ejemplo basico de Todo con documentacion REST(Solo Lectura)

## <a name="subirCodigo"></a> Guia para Subir Codigo
Para trabajar con les repositorios y mantener un log de commits entendible y ordenado se deberan seguir las siguientes instrucciones siempre que se quiera agregar codigo al repositorio:

```
#Nos moveremos a la branch a la que le queramos agregar funcionalidad(desarrollo o temporal)
$ git checkout desarrollo   ó   $ git checkout temporal

#Crearemos una nueva branch local con el nombre descriptivo de la funcionalidad a desarrollar
$ git branch vista-issue-107

#Nos cambiaremos a nuestra branch local con el siguiente comando
$ git checkout vista-issue-107

#Realizaremos las tareas de desarrollo y agregaremos los archivos desarrollados
$ git add /ruta/del/archivo/a/agregar.algo (Se debe repetir la accion por cada archivo)

#Crearemos el commit de la unidad de trabajo
$ git commit -m "Se agrego vista del ModuloA llamada..."

#Volveremos a nuestra branch a la que le queremos agregar funcionalidad
$ git checkout desarrollo   ó   $ git checkout temporal

#Agregaremos nuestra branch local al la branch a la que nos cambiamos, al commit que se genera de este merge
es al que se le van aplicar las [Reglas de Commit's en Git](#commit)
$ git merge --no-ff vista-issue-107

#una vez agregada la funcionalidad nueva a nuestra branch principal, se debera eliminar la branch local
$ git branch -d vista-issue-107
```

# 3. <a name="reglas"></a> Reglas de Codificación
Para garantizar la coherencia en todo el código fuente, ten en cuenta estas normas:
* Todos las Clases y Funcionalidad **deberán ser documentadas** siguiendo las [Reglas de Documentación](#reglasDocumentacion).
* Se utilizarán las reglas contenidas en el [RedBook de Sintel](http://sintelti.no-ip.org/confluence/pages/viewpage.action?pageId=24608819).
* Si se requiere la integración de una nueva biblioteca se **deberá  solicitar** mediante un issue con la tag ~"Solicitud Libreria", para su evaluación.
* **Queda prohibido el uso de vistas twing.
* Para agregar un nuevo commit en la branch de **desarrollo**, se seguirán las [Reglas de Commit's en Git](#commit)

# 4. <a name="commit"></a> Reglas de Commit's en Git
Se crearon unas reglas muy precisas sobre cómo deberá ser el formato de los mensajes 
de los commits en Git. Estas reglas nos permitiran tener **mensajes
legibles** que son fáciles de seguir cuando se mira a través de la **historia 
del proyecto**, como tambien nos permitirá generar un archivo "**CHANGELOG.md**".

## 4.1. Formato del Mensaje de un Commit
Cada mensaje de un commit consta de un **encabezado**, un **cuerpo** y un 
**pie de página**. El encabezado tiene un formato especial que incluye un 
**tipo**, un **espacio** y un **asunto**:
```
<tipo>(<espacio>): <asunto>
<BLANK LINE>
<cuerpo>
<BLANK LINE>
<pie de página>
```
El **encabezado** es obligatorio y el **espacio** en el encabezado es opcional.

Cualquier línea del mensaje de un commit no puede ser más larga de 100 caracteres.
 Esto permite que el mensaje sea más fácil de leer en GitLab, así como en 
 diversas herramientas de Git.

## 4.2. Línea de Asunto
---
La línea de asunto contiene la descripción concisa del cambio.

## 4.3. Valores Permitidos en `<tipo>`
---
**Debe de ser uno** de los siguientes:
* **feat**: Una nueva Funcionalidad.
* **fix**: Una corrección de errores.
* **docs**: Cambios únicamente en la documentación.
* **style**: Los cambios que no afectan el funcionamiento del código (espacio en blanco, formato, puntos y comas que faltan, etc)
* **refactor**: Un cambio de código que ni corrige un error ni agrega una característica
* **perf**: Un cambio de código que mejora el rendimiento
* **test**: Agregar cambios en los archivos de pruebas
* **chore**:  Los cambios en el proceso de construcción o herramientas auxiliares y bibliotecas, así como la generación de la documentación.

## 4.4. Valores Permitidos en `<espacio>`
---
El espacio puede ser cualquiera de los especificados en las [Reglas de Estructura de Archivos](#reglasEstructura).

## 4.5. Texto del `<asunto>`
---
* El uso imperativo, presente: "cambio" no "modificados" ni "cambios"
* No utilices mayúsculas en la primera letra
* No agregar un punto (.) Al final


## 4.6. Hacer referencia a issues
---
Para hacer referencia a un issue dentro de un mensaje de commit sería de la siguiente manera:

```
 #234
```
o en caso de múltiples issues:

```
 #123, #245, #992
```
## 4.7. Ejemplos
---
```
feat($browser): onUrlChange event (popstate/hashchange/polling)

Added new event to $browser:
- forward popstate event if available
- forward hashchange event if popstate not available
- do polling when neither popstate nor hashchange available

Breaks $browser.onHashChange, which was removed (use onUrlChange instead)
```

```
fix($compile): couple of unit tests for IE9

Older IEs serialize html uppercased, but IE9 does not...
Would be better to expect case insensitive, unfortunately jasmine does
not allow to user regexps for throw expectations.

Closes #392
Breaks foo.bar api, foo.baz should be used instead
```

```
feat(directive): ng:disabled, ng:checked, ng:multiple, ng:readonly, ng:selected

New directives for proper binding these attributes in older browsers (IE).
Added coresponding description, live examples and e2e tests.

Closes #351
```

```
style($location): add couple of missing semi colons
```

```
docs(guide): updated fixed docs from Google Docs

Couple of typos fixed:
- indentation
- batchLogbatchLog -> batchLog
- start periodic checking
- missing brace
```

# 5. <a name="reglasDocumentacion"></a> Reglas de Documentación

Para documentar el codigo se seguira la convencion [NelmioApiDocBundle](https://github.com/nelmio/NelmioApiDocBundle/blob/master/Resources/doc/the-apidoc-annotation.rst)
```
namespace Your\Namespace;

use Nelmio\ApiDocBundle\Annotation\ApiDoc;

class YourController extends Controller
{
    /**
     * This is the documentation description of your method, it will appear
     * on a specific pane. It will read all the text until the first
     * annotation.
     *
     * @ApiDoc(
     *  resource=true,
     *  description="This is a description of your API method",
     *  filters={
     *      {"name"="a-filter", "dataType"="integer"},
     *      {"name"="another-filter", "dataType"="string", "pattern"="(foo|bar) ASC|DESC"}
     *  }
     * )
     */
    public function getAction()
    {
    }

    /**
     * @ApiDoc(
     *  description="Create a new Object",
     *  input="Your\Namespace\Form\Type\YourType",
     *  output="Your\Namespace\Class"
     * )
     */
    public function postAction()
    {
    }

    /**
     * @ApiDoc(
     *  description="Returns a collection of Object",
     *  requirements={
     *      {
     *          "name"="limit",
     *          "dataType"="integer",
     *          "requirement"="\d+",
     *          "description"="how many objects to return"
     *      }
     *  },
     *  parameters={
     *      {"name"="categoryId", "dataType"="integer", "required"=true, "description"="category id"}
     *  }
     * )
     */
    public function cgetAction($limit)
    {
    }
}
```