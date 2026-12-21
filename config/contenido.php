<?php

/*
|--------------------------------------------------------------------------
| Contenido editorial de la firma
|--------------------------------------------------------------------------
| Cada pieza lleva 'estado' => 'borrador' o 'publicado'.
|
| - Los borradores se ven solo cuando MOSTRAR_BORRADORES es true. Por defecto
|   es true en local y en pruebas, y false en cualquier otro entorno, así la
|   firma puede revisarlos antes de publicarlos.
| - Para publicar una pieza: revisar el texto, confirmar el autor y la fecha, y
|   cambiar 'estado' a 'publicado'.
|
| Los textos largos están en resources/content/ (Markdown). Los autores se
| indican con el slug del socio en config/firm.php (team.*.slug).
*/

return [
    // Solo en local y en pruebas por defecto: cualquier otro entorno (incluida
    // producción con un APP_ENV inesperado) los oculta salvo MOSTRAR_BORRADORES=true.
    'mostrar_borradores' => (bool) env('MOSTRAR_BORRADORES', in_array(env('APP_ENV', 'production'), ['local', 'testing'], true)),

    /*
    | Desarrollo completo de las páginas de área (resources/content/areas/{url_slug}.md).
    | Las preguntas de aquí se suman a las 2 de config/firm.php en la página y en FAQPage.
    */
    'areas' => [
        'proteccion-de-datos-lopdp' => [
            'estado' => 'borrador',
            'autor' => 'jp-santamaria', // Provisional: confirmar quién firma.
            'fecha' => '2026-12-21',
            'faqs' => [
                [
                    'q' => '¿Cuánto puede costar una multa por incumplir la LOPDP?',
                    'a' => 'Para el sector privado, las multas se calculan sobre el volumen de negocios del ejercicio anterior: entre el 0,1 % y el 0,7 % por infracciones leves, y entre el 0,7 % y el 1 % por infracciones graves.',
                ],
                [
                    'q' => '¿En cuánto tiempo debo notificar una filtración de datos?',
                    'a' => 'El responsable debe notificar a la Superintendencia de Protección de Datos Personales en un término de cinco días desde que conoce la vulneración, e informar a los titulares afectados sin demora cuando el incidente pueda afectar sus derechos.',
                ],
                [
                    'q' => '¿Una pyme también debe cumplir la LOPDP?',
                    'a' => 'Sí. La ley aplica a toda persona natural o jurídica que trate datos personales, sin importar su tamaño. Lo que cambia es la complejidad del sistema que necesita.',
                ],
            ],
        ],
        'cooperativas-seps' => [
            'estado' => 'borrador',
            'autor' => 'alex-parra', // Provisional: confirmar quién firma.
            'fecha' => '2026-12-21',
            'faqs' => [
                [
                    'q' => '¿Qué es el oficial de cumplimiento de una cooperativa?',
                    'a' => 'Es la persona, calificada conforme a la norma, responsable de vigilar la aplicación del sistema de prevención de lavado de activos y de enviar los reportes a la UAFE.',
                ],
                [
                    'q' => '¿Cómo influye el segmento en las obligaciones de una cooperativa?',
                    'a' => 'El segmento depende del tamaño de los activos y determina buena parte de los reportes, indicadores y exigencias de gestión de riesgos y gobierno. Al cambiar de segmento cambian las obligaciones.',
                ],
                [
                    'q' => '¿La LOPDP aplica a los datos de los socios?',
                    'a' => 'Sí. Toda cooperativa trata datos personales y financieros de sus socios y debe cumplir la LOPDP, además del sigilo propio de la actividad financiera.',
                ],
            ],
        ],
        'derecho-laboral' => [
            'estado' => 'borrador',
            'autor' => 'carlos-bucheli', // Provisional: confirmar quién firma.
            'fecha' => '2026-12-21',
            'faqs' => [
                [
                    'q' => '¿Cuánto se paga por despido intempestivo en Ecuador?',
                    'a' => 'Tres remuneraciones si el trabajador tiene hasta tres años de servicio, y una remuneración por cada año si tiene más, hasta veinticinco, además de la bonificación por desahucio del 25 % de la última remuneración por año de servicio.',
                ],
                [
                    'q' => '¿Qué es el visto bueno?',
                    'a' => 'Es el trámite ante el inspector del trabajo para terminar el contrato por una causa justa prevista en el Código del Trabajo. Lo puede pedir el empleador o el trabajador.',
                ],
                [
                    'q' => '¿Cuánto tiempo tengo para reclamar derechos laborales?',
                    'a' => 'Por regla general, las acciones laborales prescriben en tres años desde que termina la relación, aunque algunos reclamos tienen plazos más cortos.',
                ],
            ],
        ],
    ],

    /*
    | Observatorio LOPDP: guías con autor y fecha (resources/content/observatorio/{slug}.md).
    */
    'observatorio' => [
        'vulneracion-de-datos-que-hacer' => [
            'estado' => 'borrador',
            'titulo' => 'Filtración de datos personales: qué hacer y en qué plazos según la LOPDP',
            'resumen' => 'Los primeros pasos ante una vulneración de seguridad, qué debe contener la notificación a la autoridad y cómo informar a los afectados.',
            'autor' => 'jp-santamaria',
            'fecha' => '2026-12-21',
            'etiquetas' => ['Vulneraciones', 'Seguridad'],
        ],
        'necesita-mi-empresa-un-dpo' => [
            'estado' => 'borrador',
            'titulo' => '¿Mi empresa necesita un Delegado de Protección de Datos (DPO)?',
            'resumen' => 'Cuándo es obligatorio designar un DPO en Ecuador, qué hace y si conviene que sea interno o externo.',
            'autor' => 'jp-santamaria',
            'fecha' => '2026-12-21',
            'etiquetas' => ['DPO', 'Empresas'],
        ],
        'lopdp-para-cooperativas' => [
            'estado' => 'borrador',
            'titulo' => 'LOPDP para cooperativas de ahorro y crédito: por dónde empezar',
            'resumen' => 'Cinco pasos para que una cooperativa cumpla la ley de protección de datos sin contradecir sus obligaciones ante la SEPS y la UAFE.',
            'autor' => 'jp-santamaria',
            'fecha' => '2026-12-21',
            'etiquetas' => ['Cooperativas', 'SEPS'],
        ],
    ],

    /*
    | Glosario jurídico de Ecuador: una página corta por término.
    | 'area' enlaza a la página de área relacionada (url_slug de config/firm.php).
    */
    'glosario' => [
        'lopdp' => [
            'estado' => 'borrador',
            'termino' => 'LOPDP',
            'nombre' => 'Ley Orgánica de Protección de Datos Personales',
            'resumen' => 'La ley del Ecuador que regula el tratamiento de datos de personas naturales y los derechos de sus titulares.',
            'definicion' => "La **Ley Orgánica de Protección de Datos Personales (LOPDP)** se publicó en mayo de 2021 y regula cómo se recogen, usan, guardan, comparten y eliminan los datos personales en el Ecuador. Aplica a personas naturales y jurídicas, públicas y privadas, que traten datos personales.\n\nEstablece principios, bases legales para el tratamiento, derechos de los titulares, obligaciones de seguridad y un régimen de sanciones que controla la Superintendencia de Protección de Datos Personales.",
            'area' => 'proteccion-de-datos-lopdp',
            'relacionados' => ['dpo', 'titular-de-datos', 'responsable-del-tratamiento'],
        ],
        'dpo' => [
            'estado' => 'borrador',
            'termino' => 'DPO',
            'nombre' => 'Delegado de Protección de Datos',
            'resumen' => 'La persona que asesora y supervisa el cumplimiento de la protección de datos en una organización.',
            'definicion' => "El **Delegado de Protección de Datos (DPO)** asesora a la organización sobre sus obligaciones, supervisa el cumplimiento de la LOPDP, atiende a los titulares y actúa como punto de contacto con la autoridad.\n\nEs obligatorio en el sector público, cuando la actividad principal exige un control permanente y sistemático de datos, y cuando se tratan datos sensibles a gran escala. Puede ser interno o externo, pero debe actuar con independencia.",
            'area' => 'proteccion-de-datos-lopdp',
            'relacionados' => ['lopdp', 'responsable-del-tratamiento'],
        ],
        'titular-de-datos' => [
            'estado' => 'borrador',
            'termino' => 'Titular de datos',
            'resumen' => 'La persona natural a quien se refieren los datos personales.',
            'definicion' => "El **titular** es la persona natural cuyos datos se tratan: el cliente, el socio, el paciente, el empleado o el estudiante.\n\nLa LOPDP le reconoce derechos de acceso, rectificación y actualización, eliminación, oposición, portabilidad, suspensión del tratamiento y a no ser objeto de decisiones basadas solo en tratamientos automatizados.",
            'area' => 'proteccion-de-datos-lopdp',
            'relacionados' => ['lopdp', 'responsable-del-tratamiento'],
        ],
        'responsable-del-tratamiento' => [
            'estado' => 'borrador',
            'termino' => 'Responsable del tratamiento',
            'resumen' => 'Quien decide para qué y cómo se tratan los datos personales.',
            'definicion' => "El **responsable del tratamiento** es la persona natural o jurídica que decide la finalidad y los medios del tratamiento de datos personales. Es quien responde ante el titular y ante la autoridad por el cumplimiento de la LOPDP.\n\nSe distingue del **encargado del tratamiento**, que trata los datos por cuenta del responsable, por ejemplo un proveedor de nómina o de servicios en la nube.",
            'area' => 'proteccion-de-datos-lopdp',
            'relacionados' => ['encargado-del-tratamiento', 'titular-de-datos'],
        ],
        'encargado-del-tratamiento' => [
            'estado' => 'borrador',
            'termino' => 'Encargado del tratamiento',
            'resumen' => 'Quien trata datos personales por cuenta del responsable.',
            'definicion' => "El **encargado del tratamiento** trata datos personales en nombre y por cuenta del responsable, siguiendo sus instrucciones. Son encargados, por ejemplo, el centro de llamadas, la empresa de cobranza o el proveedor de software.\n\nLa relación debe constar en un contrato que fije el objeto, la duración, las medidas de seguridad y la confidencialidad del tratamiento.",
            'area' => 'proteccion-de-datos-lopdp',
            'relacionados' => ['responsable-del-tratamiento'],
        ],
        'datos-sensibles' => [
            'estado' => 'borrador',
            'termino' => 'Datos sensibles',
            'resumen' => 'Datos que, por su naturaleza, exigen una protección reforzada.',
            'definicion' => "Son **datos sensibles**, entre otros, los relativos a origen étnico, salud, orientación sexual, datos biométricos y genéticos, creencias religiosas y filiación política o sindical.\n\nSu tratamiento está prohibido salvo en los casos que la ley permite, y exige medidas de seguridad más estrictas y, con frecuencia, una evaluación de impacto.",
            'area' => 'proteccion-de-datos-lopdp',
            'relacionados' => ['evaluacion-de-impacto', 'lopdp'],
        ],
        'evaluacion-de-impacto' => [
            'estado' => 'borrador',
            'termino' => 'Evaluación de impacto',
            'resumen' => 'Análisis previo de los riesgos de un tratamiento de datos de alto riesgo.',
            'definicion' => "La **evaluación de impacto en la protección de datos** analiza, antes de empezar un tratamiento, qué riesgos implica para los derechos de las personas y qué medidas los reducen.\n\nEs necesaria cuando un tratamiento puede entrañar un alto riesgo, por ejemplo por usar datos sensibles a gran escala, perfiles automatizados o vigilancia sistemática.",
            'area' => 'proteccion-de-datos-lopdp',
            'relacionados' => ['datos-sensibles', 'dpo'],
        ],
        'vulneracion-de-seguridad' => [
            'estado' => 'borrador',
            'termino' => 'Vulneración de seguridad',
            'resumen' => 'Incidente que provoca la pérdida, alteración o acceso indebido a datos personales.',
            'definicion' => "Una **vulneración de la seguridad de los datos personales** es un incidente que causa la destrucción, pérdida, alteración, comunicación o acceso no autorizado a datos personales.\n\nEl responsable debe notificarla a la Superintendencia de Protección de Datos Personales en un término de cinco días e informar a los titulares cuando pueda afectar sus derechos.",
            'area' => 'proteccion-de-datos-lopdp',
            'relacionados' => ['responsable-del-tratamiento', 'dpo'],
        ],
        'finiquito' => [
            'estado' => 'borrador',
            'termino' => 'Finiquito',
            'resumen' => 'El acta que documenta la liquidación al terminar una relación laboral.',
            'definicion' => "El **acta de finiquito** documenta los valores que el empleador paga al trabajador cuando termina la relación laboral: sueldo pendiente, décimos y vacaciones proporcionales y, según el caso, bonificaciones e indemnizaciones.\n\nSe registra en el sistema del Ministerio del Trabajo. Un finiquito con cálculos incompletos puede ser impugnado.",
            'area' => 'derecho-laboral',
            'relacionados' => ['desahucio', 'despido-intempestivo', 'decimo-tercer-sueldo'],
        ],
        'visto-bueno' => [
            'estado' => 'borrador',
            'termino' => 'Visto bueno',
            'resumen' => 'Trámite ante el inspector del trabajo para terminar el contrato por causa justa.',
            'definicion' => "El **visto bueno** es el trámite administrativo ante el inspector del trabajo para dar por terminado el contrato por una causa prevista en el Código del Trabajo.\n\nLo puede solicitar el empleador, por causas como faltas graves o indisciplina (artículo 172), o el trabajador, por causas como la falta de pago o los malos tratos (artículo 173).",
            'area' => 'derecho-laboral',
            'relacionados' => ['despido-intempestivo', 'finiquito'],
        ],
        'desahucio' => [
            'estado' => 'borrador',
            'termino' => 'Desahucio',
            'resumen' => 'Aviso con el que una de las partes comunica que termina el contrato de trabajo.',
            'definicion' => "El **desahucio** es el aviso formal con el que se comunica la terminación del contrato de trabajo. Cuando la relación termina por desahucio o por acuerdo entre las partes, el empleador paga una bonificación del 25 % de la última remuneración por cada año de servicio (artículo 185 del Código del Trabajo).",
            'area' => 'derecho-laboral',
            'relacionados' => ['finiquito', 'despido-intempestivo'],
        ],
        'despido-intempestivo' => [
            'estado' => 'borrador',
            'termino' => 'Despido intempestivo',
            'resumen' => 'Terminación unilateral del contrato por el empleador sin causa legal.',
            'definicion' => "El **despido intempestivo** ocurre cuando el empleador termina la relación laboral de forma unilateral, sin causa legal ni trámite de visto bueno.\n\nObliga a pagar tres remuneraciones si el trabajador tiene hasta tres años de servicio, y una por cada año si tiene más, hasta veinticinco (artículo 188), además de la bonificación por desahucio.",
            'area' => 'derecho-laboral',
            'relacionados' => ['desahucio', 'visto-bueno', 'finiquito'],
        ],
        'decimo-tercer-sueldo' => [
            'estado' => 'borrador',
            'termino' => 'Décimo tercer sueldo',
            'resumen' => 'Remuneración adicional equivalente a la doceava parte de lo ganado en el año.',
            'definicion' => "El **décimo tercer sueldo** equivale a la doceava parte de lo ganado por el trabajador entre el 1 de diciembre y el 30 de noviembre. Se paga hasta el 24 de diciembre, salvo que el trabajador haya pedido recibirlo cada mes.",
            'area' => 'derecho-laboral',
            'relacionados' => ['decimo-cuarto-sueldo', 'finiquito'],
        ],
        'decimo-cuarto-sueldo' => [
            'estado' => 'borrador',
            'termino' => 'Décimo cuarto sueldo',
            'resumen' => 'Bono anual equivalente a un salario básico unificado.',
            'definicion' => "El **décimo cuarto sueldo** equivale a un salario básico unificado al año. Se paga hasta el 15 de marzo en la Costa y Galápagos, y hasta el 15 de agosto en la Sierra y la Amazonía, o de forma mensual si el trabajador lo pidió.",
            'area' => 'derecho-laboral',
            'relacionados' => ['sbu', 'decimo-tercer-sueldo'],
        ],
        'sbu' => [
            'estado' => 'borrador',
            'termino' => 'SBU',
            'nombre' => 'Salario básico unificado',
            'resumen' => 'La remuneración mínima mensual que fija cada año el Ministerio del Trabajo.',
            'definicion' => "El **salario básico unificado (SBU)** es la remuneración mínima mensual de un trabajador en relación de dependencia. Lo fija cada año el Ministerio del Trabajo y sirve de base para otros cálculos, como el décimo cuarto sueldo y algunas multas.",
            'area' => 'derecho-laboral',
            'relacionados' => ['decimo-cuarto-sueldo'],
        ],
        'seps' => [
            'estado' => 'borrador',
            'termino' => 'SEPS',
            'nombre' => 'Superintendencia de Economía Popular y Solidaria',
            'resumen' => 'El organismo que controla a las cooperativas y demás organizaciones de la economía popular y solidaria.',
            'definicion' => "La **Superintendencia de Economía Popular y Solidaria (SEPS)** supervisa y controla a las organizaciones de la economía popular y solidaria, entre ellas las cooperativas de ahorro y crédito, las mutualistas y las asociaciones.\n\nRecibe sus reportes, realiza supervisiones, califica a directivos y gerentes, y puede iniciar procedimientos sancionadores.",
            'area' => 'cooperativas-seps',
            'relacionados' => ['segmentos-cooperativos', 'laft'],
        ],
        'segmentos-cooperativos' => [
            'estado' => 'borrador',
            'termino' => 'Segmentos cooperativos',
            'resumen' => 'Clasificación de las cooperativas de ahorro y crédito según el tamaño de sus activos.',
            'definicion' => "Las cooperativas de ahorro y crédito se clasifican en **segmentos** según el valor de sus activos. El segmento 1 agrupa a las de más de 80 millones de dólares y los segmentos 2 a 5 a las de menor tamaño.\n\nEl segmento determina buena parte de sus obligaciones de reporte, gestión de riesgos y gobierno.",
            'area' => 'cooperativas-seps',
            'relacionados' => ['seps'],
        ],
        'laft' => [
            'estado' => 'borrador',
            'termino' => 'LAFT',
            'nombre' => 'Lavado de activos y financiamiento del terrorismo',
            'resumen' => 'El conjunto de normas y controles para prevenir el lavado de activos y la financiación de delitos.',
            'definicion' => "**LAFT** se refiere a la prevención del **lavado de activos y el financiamiento del terrorismo** y de otros delitos. Los sujetos obligados, como las cooperativas, deben aplicar debida diligencia, designar un oficial de cumplimiento, mantener un manual de prevención y reportar operaciones a la UAFE.",
            'area' => 'cooperativas-seps',
            'relacionados' => ['uafe', 'oficial-de-cumplimiento'],
        ],
        'uafe' => [
            'estado' => 'borrador',
            'termino' => 'UAFE',
            'nombre' => 'Unidad de Análisis Financiero y Económico',
            'resumen' => 'La entidad que recibe y analiza los reportes de operaciones para prevenir el lavado de activos.',
            'definicion' => "La **Unidad de Análisis Financiero y Económico (UAFE)** recibe los reportes de los sujetos obligados, analiza operaciones inusuales y coordina la prevención del lavado de activos en el Ecuador.\n\nLas cooperativas le envían los reportes de operaciones que igualan o superan el umbral legal y los de operaciones inusuales e injustificadas.",
            'area' => 'cooperativas-seps',
            'relacionados' => ['laft', 'oficial-de-cumplimiento'],
        ],
        'oficial-de-cumplimiento' => [
            'estado' => 'borrador',
            'termino' => 'Oficial de cumplimiento',
            'resumen' => 'El responsable del sistema de prevención de lavado de activos de un sujeto obligado.',
            'definicion' => "El **oficial de cumplimiento** vigila que la organización aplique su sistema de prevención de lavado de activos, verifica la debida diligencia, capacita al personal y envía los reportes a la UAFE.\n\nDebe estar calificado conforme a la norma y contar con un suplente.",
            'area' => 'cooperativas-seps',
            'relacionados' => ['laft', 'uafe'],
        ],
    ],

    /*
    | Planes de iguala (tarjetas en la portada). 'precio' es opcional: null para no mostrarlo.
    */
    'planes' => [
        [
            'estado' => 'borrador',
            'nombre' => 'Iguala Pyme',
            'para' => 'Pequeñas empresas y emprendimientos',
            'precio' => null,
            'incluye' => [
                'Consultas legales ilimitadas por WhatsApp y correo',
                'Revisión de contratos con clientes y proveedores',
                'Asesoría laboral: contratos, roles y desvinculaciones',
                'Política de privacidad y avisos LOPDP básicos',
            ],
            'destacado' => false,
        ],
        [
            'estado' => 'borrador',
            'nombre' => 'Iguala Empresarial',
            'para' => 'Empresas medianas con equipos y datos de clientes',
            'precio' => null,
            'incluye' => [
                'Todo lo de la Iguala Pyme',
                'Delegado de Protección de Datos (DPO) externo',
                'Auditoría laboral preventiva anual',
                'Gobierno corporativo, actas y marcas',
                'Un abogado asignado con reunión mensual',
            ],
            'destacado' => true,
        ],
        [
            'estado' => 'borrador',
            'nombre' => 'Iguala Cooperativas',
            'para' => 'Cooperativas de ahorro y crédito y organizaciones de la EPS',
            'precio' => null,
            'incluye' => [
                'Acompañamiento a consejos y gerencia',
                'Respuesta a requerimientos de la SEPS',
                'Actualización de reglamentos y manual LAFT',
                'Protección de datos del socio y DPO externo',
            ],
            'destacado' => false,
        ],
    ],

    /*
    | Franja de cifras bajo la portada. Solo cifras reales: con 'valor' => null no se muestra.
    */
    'cifras' => [
        ['estado' => 'publicado', 'valor' => null, 'sufijo' => '+', 'etiqueta' => 'años de experiencia de los socios'],
        ['estado' => 'publicado', 'valor' => null, 'sufijo' => '+', 'etiqueta' => 'clientes atendidos'],
        ['estado' => 'publicado', 'valor' => null, 'sufijo' => '', 'etiqueta' => 'cooperativas asesoradas'],
        ['estado' => 'publicado', 'valor' => null, 'sufijo' => '', 'etiqueta' => 'provincias con clientes'],
    ],

    /*
    | Casos con resultado, publicados con permiso del cliente.
    | Formato: ['estado', 'cliente', 'sector', 'problema', 'solucion', 'resultado', 'cifra', 'cita' => null, 'autor_cita' => null]
    */
    'casos' => [],

    /*
    | Reseñas de Google Maps. Se muestra un sello en la portada solo cuando hay nota y total reales.
    */
    'resenas' => [
        'nota' => null, // p. ej. 4.9
        'total' => null, // p. ej. 27
        'url' => '', // Enlace a las reseñas en Google Maps
    ],
];
