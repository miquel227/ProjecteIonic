# Projecte IonicVideosApp

<div style="text-align: center; margin: 3em 0; padding: 2em; background-color: #f7f9fa; border: 2px solid #e1e8ed; border-radius: 12px;">
    <h2 style="color: #1da1f2; margin-top: 0;">Dades de l'Enviament</h2>
    <p style="font-size: 1.2em;"><strong>Professor:</strong> Jan Almudeve</p>
    <p style="font-size: 1.2em;"><strong>Assignatura:</strong> M8 Programació multimèdia i dispositius mòbils</p>
    <p style="font-size: 1.2em;"><strong>Alumne:</strong> Miquel Dieguez</p>
</div>

---

## Índex De Continguts
1. [Backend amb Laravel](#1-backend-amb-laravel)
2. [Frontend amb Ionic](#2-frontend-amb-ionic)
3. [Generació i Comprovació de l'APK (Android)](#3-generacio-i-comprovacio-de-lapk-android)

---

<h2 id="1-backend-amb-laravel">1. Backend amb Laravel</h2>

Per tal d'engegar el projecte, el primer pas consisteix a dissenyar una estructura sòlida. Així doncs, crearem l'esquelet base del nostre servidor (backend) fent ús del framework Laravel. Ens adrecem al directori on allotjarem aquest backend (l'anomenarem `VideosApp`) i executem la instrucció pertinent:

![](/tmp/odt_extract/Pictures/100002010000023C00000026AD1D8D76D31601CD.png)

Amb el projecte inicialitzat, passarem a definir el model de dades. El nostre arxiu clau serà `Multimedia.php`, el qual ens permetrà emmagatzemar la informació dels vídeos al servidor de base de dades. Afegint-hi el paràmetre `-m`, Laravel autogenerarà de retruc el document de migració que dictaminarà les estructures de les taules:

![](/tmp/odt_extract/Pictures/100002010000030A0000008D6CAC0AD3456DFB6F.png)

Un cop generat automàticament, obrim aquest mateix fitxer de migració per començar a dictar-ne els atributs:

![](/tmp/odt_extract/Pictures/1000020100000186000000FE2214F464110914ED.png)

En aquest arxiu indicarem explícitament tots els camps requerits per guardar un fitxer multimèdia, tals com les rutes en disc, els títols i d'altres metadades vitals per a la plataforma.

![](/tmp/odt_extract/Pictures/10000000000002C3000000ED5056E007AB0895DB.png)

Posteriorment, amb la plantilla arquitectònica establerta, executarem la migració de manera que Laravel bolqui aquest disseny cap a la infraestructura de base de dades, formant així les taules de forma efectiva:

![](/tmp/odt_extract/Pictures/10000201000002EC0000008AC951CB59D8D8DB87.png)

Seguint amb el flux de dades, ingressarem com a següent punt en el model primigeni `Multimedia`:

![](/tmp/odt_extract/Pictures/10000201000000CD00000083ABD0AA6828359A0B.png)

Aquí hi aplicarem proteccions de seguretat definint la directiva `$fillable`. Així asseguem transparentment quins camps de l'aplicació podran rebre canvis externs en l'entorn de producció, evitant de rebuig accions malicioses de *data injection*:

![](/tmp/odt_extract/Pictures/100002010000023F000001A0265318CDA6989AFE.png)

Una eina tan potent necessita qui en coordini cadascuna de les operacions. Aquest és exactament el motiu pel qual forjarem el nostre controlador d'accés API executant `make:controller --api`. Això habilita tot pre-emplenant de plantilles per a una arquitectura CRUD (Crear, Repassar, Actualitzar i Eliminar):

![](/tmp/odt_extract/Pictures/10000201000002E50000005DF974FDD2C92398F2.png)

Atès el factor que els usuaris injectaran els seus arxius generats des d'un client privat dins del contenidor del nostre servidors (les entranyes de `storage`), requerim lligar els permisos. Exposem lliurement per emissió externa o ús públic aquest emmagatzemament invocant al comando establert per Laravel `storage:link`:

![](/tmp/odt_extract/Pictures/100002010000027B0000005E229E392AE768F7D2.png)

Tornant una revisió immediata als controladors creats fa minuts, i observant les peticions de la guia:

![](/tmp/odt_extract/Pictures/10000201000001100000005664CF1A3CB8B4A6B4.png)

Editem els arxius referint detalls i mecàniques en particular a la funció del procedir general a `store`. Aquesta recollirà el fitxatge entrant, aplicarà el filtre, l'incorporarà formalment generant denominacions o referències al perfil actiu publicant el fitxer autèntic sobre els arxius compartits per fi:

![](/tmp/odt_extract/Pictures/10000201000003C50000028764B95410A97BAFD6.png)

Per disposar d'un lloc on respondre cap als usuaris configurarem per complet la branca central d'esdeveniments (`api.php`) instal·lant les funcionalitats de rutes del backend:

![](/tmp/odt_extract/Pictures/10000201000002650000002A2D41E9F9F664B03D.png)

A qualsevol qüestionament previ dels paquets base referent a autoconfigurar espais d'API responem procedint: 

![](/tmp/odt_extract/Pictures/10000201000002FB0000003B06C271A16C88246F.png)

Obrirem la dita matriu clau per referenciar quin canal seguir cap al món i editar l'enfoc del mateix fitxer de ruta API final:

![](/tmp/odt_extract/Pictures/10000201000000FC000000536857176202EC9C32.png)

Utilitzarem la crida elegant inclosa que atorga l'escrit simple `apiResource`, la qual integra la varietat i tota definició de les sis o vuit funcionalitats del subministrament necessari per fer operatiu el CRUD instantàniament:

![](/tmp/odt_extract/Pictures/10000201000002B9000001249064861C691E92CB.png)

Donarem cara finalment a tota la seqüència o la identitat particular afegint aïlladament un controlador segur (`AuthController`). El dotarem particularment d'atributs i funcions especialitzades en registre, claus secretes de comunicació unívoca validant cada gestió a travès dels tokens proporcionats del famós complement `Sanctum`.

![](/tmp/odt_extract/Pictures/10000201000002420000002CE4FCEE8EBDE819A1.png)

Actualitzarem ràpidament tota lògica que embolcalli operacions com emetre registres de compte i validacions que facin rebre al visitant o app els valors o indicacions necessàries a un entorn productiu. *(El codi total per a la mateixa resideix directament al document d'aplicatiu remès íntegre al lliurament central del `.zip` base).*

![](/tmp/odt_extract/Pictures/1000020100000105000000871BA17AECB028B220.png)

Adaptem correctament tant l'esquema d'entitats (el model principal d'`User`) com factors genèrics que assegurin la correcta invocació de `Sanctum` sobre Laravel:

![](/tmp/odt_extract/Pictures/10000201000001000000002E0361BC4628FC64F3.png)

Per comprovar a fons i automatitzar revisions abans de llançar cada pas crearem la bateria integral de protocols (`MultimediaApiTest`):

![](/tmp/odt_extract/Pictures/100002010000026E00000040D73CBDE07BE08545.png)

Instal·lem dissenys de codi que orquestrin falses simulacions autèntiques, iniciant peticions de publicació des de connexions programades en nom de l'usuari amb fitxers i dades que pretenen posar als límits la configuració, assegurant que cap caiguda o comportament erroni passarà desapercebut i serà corregit del tir:

![](/tmp/odt_extract/Pictures/10000201000000DF0000005437A9F7A61266B0ED.png)

Així observarem directament procediments en línia de temps que dicten totes les regles confirmant èxits sense sorpreses com s'aprecia mitjanament sota el codi llançat de prova:

![](/tmp/odt_extract/Pictures/100002010000024A0000011871AD60A7E1C1DC8B.png)

<div style="page-break-after: always; display:block; clear:both;"></div>

<h2 id="2-frontend-amb-ionic">2. Frontend amb Ionic</h2>

Gaudint i partint d'unes robustes solucions des del sevidor (backend) fixem el nostre treball exclusiu sobre la capa visual que servirà de presentació principal usant entorns d'Ionic en conjunt als atributs lleugers i funcionals sota directives com Vue. 

Iniciarem aquest estadi amb la creació bàsica d'un portal o la base operativa que rebrà finalment el nom exclusiu `IonicVideosApp-MiquelDieguez`.

![](/tmp/odt_extract/Pictures/100002010000020D0000002750A2EC607B383BF3.png)

Serà absolutament vital emprar una integració modular i fluixa des del costat client, l'integració ideal recomana la coneguda eina `Axios` a incorporar de seguida als nostres paquets vitals i bases funcionals `node`:

![](/tmp/odt_extract/Pictures/10000201000001060000004002802A51E8C85B19.png)

Traçarem rutes de components globals de navegacions i controls d'accessos, incloent l'encuny d'un modern i estètic menú principal superior o  (`Header`) directament orientat a components que centralitzin crides o esdeveniments per Vue:

![](/tmp/odt_extract/Pictures/10000201000000F900000046507647B08FD34D90.png)

Procedim seguint les guies clàssiques o patronatges construint igualment el fons tancat general pel (`Footer`) inferior d'elements que atorguen cohesió estètica en el projecte general:

![](/tmp/odt_extract/Pictures/10000201000000FB0000005CE1EAB8D6ABDAE4E3.png)

Refarem literalment l'esperit presentatori que tenia per defecte fixat dins de l'arxiu genèric `HomePage` per transformar totes les pautes mostrant i bolcant en pantalles àrees extenses i fil de publicacions pre-carregades a llums clares pel consumidor general immediat a l'esbarjo i la pantalla expositora:

![](/tmp/odt_extract/Pictures/10000201000000FF000000B40BA1292B70BDC2AD.png)

Amb l'aspecte estètic i global ben resolut, desenvoluparem i estructurarem les pestanyes o rutes en diferents unitats creant vistes dissenyades exclusivament al punt o procediment intern, crearem directament pestanyes des de les primerenques passes i entrades (`Login`) als sistemes dedicats del perfil que gestionarà qualsevol client personal loguejat amb èxit a posteriori (`User profile`):

![](/tmp/odt_extract/Pictures/10000201000000FE000000ADFCBFEBDD544029CB.png)

Afegirem l'accés d'aquests arxius físicament com a instruccions legals o reconegudes sobre el sistema central i les validacions pràctiques referenciades generalment dins de l'avançat monitoratge de canvis de vistes amb `index.ts` pertanyent als enrutadors (Vue Router):

![](/tmp/odt_extract/Pictures/100002010000010200000059019F152EBD32258B.png)

Fent un alto puntual i recomponent les passes posarem en proves el motor o servidor integrat desvelant en `localhost` l'esperada plataforma principal de manera operativa amb botons de navegació integrat respectant protocols en plena bellesa visual del portal web funcional i ja real a primera vista:

![](/tmp/odt_extract/Pictures/10000201000003C4000000F64B504A34F051CD0E.png)

I addicionalment acompanyant la prova, velem de cop ràpid i en directe tota l'operativitat inclosa a les àrees restringides permetents que un visor passi credencials oficials just darrere al login programat prèviament o dissenyat:

![](/tmp/odt_extract/Pictures/10000201000003BE000001E1FE7109C8A13BFB11.png)

Com objectiu clar serà necessari consolidar a banda un element especial encarregat, generant un controlador visual i operatiu especial dins `src` com servei o instància separada de qualsevol formulari netament abocat a la funció amb destins enllaçables pel consum d'Axios genèric:

![](/tmp/odt_extract/Pictures/100002010000010100000080C2386F2E94F11084.png)

Generam al mateix destre una pestanya apartada per inscriure lliurement qualsevol perfil personal atorgant passaport de compte total (`Signup` o registre individual nou com accés principal i autèntic primerencament llançat):

![](/tmp/odt_extract/Pictures/10000201000000FB000000753EDFA9B047BD392F.png)

Unificant tot l'eixam en desenvolupament un client assoleix les condicions des de la part visual omplint sense preocupacions dades, comunicant instantàniament des d'`Axios`, passant per proves validatòries directament respostes i rebent el fitxatge actiu retingut com a emmagatzemat per futures reconnexions evitant tornar i de retorn al pas zero transparent i d'una gestió totalment acoblada a local:

![](/tmp/odt_extract/Pictures/100002010000021A000001E8E1D3FE1F501D28A9.png)

Com pas final abans de desplegaments oficials afegirem a base clau dels perfils el mecanisme lliure més conegut amb funcionalitats especialitzades per a pujar fotografies massives o curtmetratges: `FilePond`. Un sistema ràpid, extremament robust i que facilitarà als dits qualsevol accés amb `drag-and-drop`:

![](/tmp/odt_extract/Pictures/100002010000024800000044C30625946BE91BD2.png)

Fent minúscules correccions respecte al back respectant permisos d'uploading observarem aquesta característica dins de l'àrea d'interns reflectida on usuaris disposen tot un fons tancat i privat habilitat per la recollida constant visualment impecable on cadascun pre-visualitzarà la fotografia encarregada:

![](/tmp/odt_extract/Pictures/10000201000003B40000012C71EBE8A91E69527D.png)

Donant per segur finalitzades dites mecàniques i recarregant amb total normalitat i funcional operativitat els feeds mostrem la HomePage capaç d'alimentar o bolcar cap a totes les darreres propostes existents sense limitacions visibles de ràpida resposta de la API directiva cap on qualsevol curiós pugui consultar qualsevol descàrrega multimèdia emesa oficial.

![](/tmp/odt_extract/Pictures/10000201000003AF0000034B3543F8F40EA53D6E.png)

Per completar així un escenari obert del tracte (`CRUD` ple en Front), dedicarem o habilitarem explícit contingut orientat a finestres autònomes o pestanyes anomenades `Details/Editar` les quals regeixen o ens mostren tota relació aïllada on hom serà decisiu o capaç reajustar descripcions o suprimir-ho definitivament o temporalment complint lligams a la Base de dades inicial d'una petarda de botó pràctic:

![](/tmp/odt_extract/Pictures/10000201000000FF000000835569EB1BC0126F5D.png)

<div style="page-break-after: always; display:block; clear:both;"></div>

<h2 id="3-generacio-i-comprovacio-de-lapk-android">3. Generació i Comprovació de l'APK (Android)</h2>

Fins aquí l'evolució constant dels programats basades generalment per la funcionalitat a la xarxa, però per fer justícia als preceptes mòbils desplaçarem oficialment resultats descarregats, cap a directrius preparats complets a programació en l'última part de conversió directa a Android OS real i instal·lable total.

Per tal gesta instruïm enèrgicament de primer ordre des d'Ionic la generació tancada en un compilatori universal web d'empaquetament pràctic: 

![](/tmp/odt_extract/Pictures/1000020100000271000000A93F445E296C3E7721.png)

En aquest cas s'hi utilitzaran ponts externs per la plataforma nativa així descarregarem elements indispensables encarregats per `Capacitor` considerades peces d'estàndards clau en relació oficial del programa operatiu desitjat i a emprar ràpid:

![](/tmp/odt_extract/Pictures/100002010000020B0000003DA93D06F941519AF3.png)

A l'espera de validacions establim referències pures assenyalant d'esquemes per mòbils sota `Android`:

![](/tmp/odt_extract/Pictures/10000201000002B70000009C2075B1A320F84593.png)

Confirmem així qualsevol trasllat operatiu, instigant i copiant el procés entre les nostres variables ja desenvolupades (`Vue` files) enviades i traduïdes sobre rutes de destí tancades en combinacions als mòbils de sincronització `symc`:

![](/tmp/odt_extract/Pictures/100002010000029700000127090A0A26E982EBE5.png)

Comença un procediment extern al qual deleguem poders directament un cop dins del `Android Studio` on seleccionarem procedir amb l'obertura local referenciant i obrint íntegrament a base del dit projecte al propi directori d'estudi amb arrels d'aplicació `/android` exclusiu sobre on roman l'arquitectura. 

Fent relacions o acords el mateix sistema visualitzarà procés encarregats com elements constructius d'entrevistes i actualitzacions (`Gradle`), esperant pacient l'emblema animat que assegura estancaments o resolucions amb eficàcia. Mentrestant avaluarem paciència deixant finalitzar totes configuracions d'arrel i compiladors:

![](/tmp/odt_extract/Pictures/10000201000002DD0000013AC330B37311832D53.png)

Desenes de segons fins resolts on ja prenem la llibertat oficial de la plataforma on la instrucció directiva d'`AndroidStudio` requerirà cridar pestanya cap menús dirigibles generadors clavant pestanyes com `Build -> Generate Signed Bundle / APK`, permeten donar vots clau generant aplicatius amb format autoritzats universals pel sistema d'`Android`:

![](/tmp/odt_extract/Pictures/100002010000050A0000020813A8745FBF4F721D.png)

Exhibint el panell emergent d'assoliments ràpids apareixeran pestanyes referenciant rutes clau al disseny obtingut un dit "locate" per endinsar el propi buscador al resultats operatius donant aixopluc al arxiu amb denominacions reescrites completament final en  `.apk` llest. Desplaçat cap instal·lacions sobre les consoles amb formatacions per mòbils o un hardware directe amb les credencials del dia actual tot gaudint pràctic per validats tàctils o resolutius visuals natius.

![](/tmp/odt_extract/Pictures/1000020100000271000000D8D518A3A2C7092ED2.png)
