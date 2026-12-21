<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Fecha de última actualización de contenido (AAAA-MM-DD)
    |--------------------------------------------------------------------------
    | Fuente única para la fecha visible en la página, JSON-LD (dateModified),
    | sitemap.xml (lastmod) y llms.txt. Actualizar únicamente cuando la firma
    | confirme cambios de contenido.
    */
    'updated_at' => '2026-12-21',

    'hero' => [
        'photo' => null,
    ],

    'seo' => [
        'site_name' => 'Santamaría Velasco & Asociados',
        'title' => 'Abogados en Ecuador | Santamaría Velasco & Asociados',
        'description' => 'Firma de abogados en Ecuador, con sede en Ambato y cobertura nacional: protección de datos (LOPDP), DPO externo, derecho digital, IA, empresas y cooperativas.',
        'google_site_verification' => env('GOOGLE_SITE_VERIFICATION'),
        'same_as' => [],
    ],

    'practice_areas' => [
        [
            'slug' => 'civil',
            'url_slug' => 'derecho-civil',
            'icon' => 'civil',
            'title' => 'Derecho Civil',
            'seo_title' => 'Abogados civiles en Ambato, Ecuador | Santamaría Velasco',
            'seo_description' => 'Abogados civiles en Ambato, Ecuador: contratos y obligaciones, bienes, sucesiones, planificación patrimonial familiar y patrocinio en litigio civil.',
            'h1' => 'Derecho civil: contratos, bienes y sucesiones',
            'intro' => 'Protegemos su patrimonio y resolvemos controversias civiles con rigor: contratos y obligaciones, bienes y propiedad, sucesiones y planificación patrimonial familiar, y litigio civil.',
            'summary' => 'Protección del patrimonio y resolución rigurosa de controversias.',
            'items' => [
                'Contratos y obligaciones patrimoniales',
                'Bienes, propiedad y derechos reales',
                'Sucesiones, particiones y planificación patrimonial familiar',
                'Responsabilidad civil contractual y extracontractual',
                'Litigio y resolución de controversias civiles',
            ],
            'faqs' => [
                [
                    'q' => '¿Cómo ayudan en la planificación patrimonial y sucesoria de una familia?',
                    'a' => 'Analizamos la composición del patrimonio y diseñamos acuerdos, particiones y estrategias sucesorias preventivas para dar seguridad jurídica y evitar conflictos futuros.',
                ],
                [
                    'q' => '¿Qué abarca el patrocinio en contratos y responsabilidad civil?',
                    'a' => 'Redacción y revisión de contratos patrimoniales, ejecución o resolución de obligaciones, protección de bienes y defensa en litigios civiles contractuales y extracontractuales.',
                ],
            ],
        ],
        [
            'slug' => 'laboral',
            'url_slug' => 'derecho-laboral',
            'icon' => 'laboral',
            'title' => 'Derecho Laboral',
            'seo_title' => 'Abogados laborales en Ambato, Ecuador | Santamaría Velasco',
            'seo_description' => 'Abogados laborales en Ambato, Ecuador: estrategia patronal preventiva, contratos, auditorías de nómina, desvinculaciones y defensa ante juzgados de trabajo.',
            'h1' => 'Derecho laboral para empleadores',
            'intro' => 'Prevenimos contingencias laborales antes de que se conviertan en juicios: contratación, políticas de compensación, auditorías de nómina, desvinculaciones seguras y defensa ante inspectores y juzgados de trabajo.',
            'summary' => 'Estrategia patronal preventiva y defensa sólida ante contingencias.',
            'items' => [
                'Contratación laboral estratégica y políticas de compensación',
                'Prevención de contingencias patronales y auditorías de nómina',
                'Negociación y desvinculaciones laborales seguras',
                'Defensa y patrocinio ante inspectores de trabajo y juzgados de lo laboral',
            ],
            'faqs' => [
                [
                    'q' => '¿Pueden revisar si mi empresa tiene contingencias laborales?',
                    'a' => 'Sí. Realizamos auditorías preventivas de nómina, contratos, reglamentos internos y prácticas de contratación para detectar y corregir riesgos antes de una inspección o conflicto.',
                ],
                [
                    'q' => '¿Acompañan procesos de desvinculación y defensa ante juzgados de trabajo?',
                    'a' => 'Sí. Estructuramos desvinculaciones laborales seguras y asumimos el patrocinio ante inspectores de trabajo y juzgados de lo laboral.',
                ],
            ],
        ],
        [
            'slug' => 'empresarial',
            'url_slug' => 'derecho-empresarial-y-marcas',
            'icon' => 'empresarial',
            'title' => 'Derecho Empresarial y Societario',
            'seo_title' => 'Abogados de empresas y marcas en Ambato | Santamaría Velasco',
            'seo_description' => 'Abogados empresariales en Ambato, Ecuador: constitución de empresas, acuerdos de accionistas, contratos comerciales y registro de marcas ante el SENADI.',
            'h1' => 'Derecho empresarial, societario y registro de marcas',
            'intro' => 'Acompañamos a su empresa desde su constitución ante la Superintendencia de Compañías hasta su crecimiento: estructura societaria, acuerdos de accionistas, contratos comerciales y protección de sus marcas y su propiedad intelectual ante el SENADI.',
            'summary' => 'Constitución, marcas, propiedad intelectual y gobierno para el crecimiento de su empresa.',
            'items' => [
                'Constitución y registro de empresas ante la Superintendencia de Compañías',
                'Estructuración y disolución de sociedades (especialidad en S.A.S. y mercantiles)',
                'Registro de marcas, nombres comerciales y signos distintivos (SENADI)',
                'Propiedad intelectual: patentes, derechos de autor y secretos empresariales',
                'Acuerdos de accionistas, reformas estatutarias y buen gobierno corporativo',
                'Contratos comerciales, mercantiles y de colaboración',
                'Fusiones, adquisiciones y cesión de participaciones',
            ],
            'faqs' => [
                [
                    'q' => '¿Registran marcas y protegen propiedad intelectual?',
                    'a' => 'Sí. Registramos marcas y signos distintivos ante el SENADI y protegemos la propiedad intelectual (patentes, derechos de autor y secretos empresariales) como parte del área de Derecho Empresarial y Societario.',
                ],
                [
                    'q' => '¿Qué tipo de sociedad conviene para iniciar una empresa en Ecuador?',
                    'a' => 'Depende del número de socios, la estructura de capital y el modelo de negocio. Analizamos su proyecto y estructuramos la compañía más adecuada, incluyendo S.A.S. y sociedades mercantiles, junto con sus acuerdos de accionistas.',
                ],
            ],
        ],
        [
            'slug' => 'datos',
            'url_slug' => 'proteccion-de-datos-lopdp',
            'icon' => 'datos',
            'title' => 'Protección de Datos y Privacidad',
            'seo_title' => 'Abogados de protección de datos LOPDP | Santamaría Velasco',
            'seo_description' => 'Abogados de protección de datos (LOPDP) y DPO externo en Ecuador: diagnóstico, políticas de privacidad y cumplimiento RGPD para empresas y organizaciones.',
            'h1' => 'Abogados de protección de datos personales (LOPDP) en Ecuador',
            'intro' => 'Toda organización que trata datos personales en Ecuador debe cumplir la Ley Orgánica de Protección de Datos Personales (LOPDP). Le acompañamos de punta a punta: diagnóstico de brechas, sistema de protección de datos, políticas y avisos de privacidad, registro de tratamientos y Delegado de Protección de Datos (DPO) externo, alineados también con el RGPD europeo.',
            'summary' => 'Cumplimiento LOPDP de punta a punta: del diagnóstico al sistema que lo sostiene.',
            'items' => [
                'Delegado de Protección de Datos (DPO) externo',
                'Diseño y construcción de sistemas de protección de datos (LOPDP)',
                'Diagnóstico, análisis de brechas y plan de adecuación a la LOPDP',
                'Políticas, avisos de privacidad, cláusulas y registro de actividades de tratamiento',
                'Gestión de brechas de seguridad y ejercicio de derechos de los titulares',
            ],
            'faqs' => [
                [
                    'q' => '¿Qué es la LOPDP y a quién obliga?',
                    'a' => 'La LOPDP es la Ley Orgánica de Protección de Datos Personales del Ecuador. Obliga a toda organización que trate datos personales —empresas, cooperativas, instituciones y profesionales— a proteger esa información y respetar los derechos de sus titulares, bajo riesgo de sanciones.',
                ],
                [
                    'q' => '¿Qué es un Delegado de Protección de Datos (DPO) y cuándo lo necesito?',
                    'a' => 'El DPO (Delegado de Protección de Datos) es la figura responsable de velar por el cumplimiento de la protección de datos en una organización. Ofrecemos DPO externo para empresas que deben designarlo o que prefieren delegar esa función en especialistas.',
                ],
            ],
        ],
        [
            'slug' => 'digital',
            'url_slug' => 'derecho-digital',
            'icon' => 'digital',
            'title' => 'Derecho de la Economía Digital',
            'seo_title' => 'Abogados de derecho digital en Ecuador | Santamaría Velasco',
            'seo_description' => 'Abogados de derecho digital en Ecuador: comercio electrónico, firma electrónica, contratos de software y SaaS, términos de uso y regulación de plataformas.',
            'h1' => 'Derecho de la economía digital',
            'intro' => 'Los negocios digitales necesitan contratos y políticas pensados para el mundo digital. Asesoramos en comercio electrónico, firma electrónica, contratos de software y SaaS, términos de uso y regulación de plataformas.',
            'summary' => 'El derecho que rige los negocios, contratos y plataformas del mundo digital.',
            'items' => [
                'E-commerce y comercio electrónico: contratos, términos y consumidor digital',
                'Firma electrónica y validez jurídica de documentos digitales',
                'Contratos tecnológicos: SaaS, licenciamiento de software y desarrollo',
                'Términos de uso, políticas y regulación de plataformas digitales',
                'Activos digitales y nuevos modelos de negocio',
            ],
            'faqs' => [
                [
                    'q' => '¿Qué validez jurídica tiene la firma electrónica en Ecuador?',
                    'a' => 'La firma electrónica tiene validez jurídica para contratos, acuerdos comerciales y documentos digitales cuando cumple los requisitos legales aplicables. Le asesoramos para implementarla con respaldo probatorio.',
                ],
                [
                    'q' => '¿Qué debe contemplar un contrato SaaS o de desarrollo de software?',
                    'a' => 'Debe definir con claridad la licencia o cesión de propiedad intelectual, niveles de servicio, confidencialidad, seguridad de la información y tratamiento de datos personales conforme a la LOPDP.',
                ],
            ],
        ],
        [
            'slug' => 'ia',
            'url_slug' => 'gobernanza-inteligencia-artificial',
            'icon' => 'ia',
            'title' => 'Gobernanza y Derecho de la IA',
            'seo_title' => 'Abogados de IA en Ecuador | Santamaría Velasco',
            'seo_description' => 'Abogados de inteligencia artificial en Ecuador: políticas de uso responsable, evaluación de riesgos, contratos de IA y cumplimiento normativo con la LOPDP.',
            'h1' => 'Gobernanza y derecho de la inteligencia artificial',
            'intro' => 'Adoptar inteligencia artificial sin un marco legal expone a la organización a riesgos de datos, responsabilidad y reputación. Diseñamos políticas de uso responsable, evaluamos riesgos y redactamos los contratos y cláusulas para que la IA de su organización cumpla con la LOPDP y la normativa aplicable.',
            'summary' => 'Marco legal para adoptar inteligencia artificial con responsabilidad y confianza.',
            'items' => [
                'Políticas de uso responsable de IA y marcos de gobernanza',
                'Evaluación de riesgos y responsabilidad algorítmica',
                'Transparencia, explicabilidad y supervisión humana',
                'Cumplimiento de la IA con la LOPDP y normativa aplicable',
                'Contratos y cláusulas para sistemas de inteligencia artificial',
            ],
            'faqs' => [
                [
                    'q' => '¿Por qué una empresa necesita políticas de uso responsable de IA?',
                    'a' => 'Porque el uso de herramientas de inteligencia artificial sin reglas claras expone información confidencial y datos personales. Una política de gobernanza define qué se puede procesar, cómo supervisar resultados y cómo cumplir la LOPDP.',
                ],
                [
                    'q' => '¿Qué deben incluir los contratos de desarrollo o uso de sistemas de IA?',
                    'a' => 'Deben regular la titularidad de los datos y resultados, los límites de responsabilidad algorítmica, la transparencia, la confidencialidad y el cumplimiento de la normativa de protección de datos.',
                ],
            ],
        ],
        [
            'slug' => 'seps',
            'url_slug' => 'cooperativas-seps',
            'icon' => 'seps',
            'title' => 'Sector Financiero Popular y Solidario',
            'seo_title' => 'Asesoría legal para cooperativas SEPS | Santamaría Velasco',
            'seo_description' => 'Asesoría legal para cooperativas de ahorro y crédito en Ecuador ante la SEPS: gobierno cooperativo, reglamentos internos, LAFT y protección de datos.',
            'h1' => 'Asesoría legal para cooperativas de ahorro y crédito',
            'intro' => 'Asesoramos a cooperativas de ahorro y crédito en su cumplimiento ante la Superintendencia de Economía Popular y Solidaria (SEPS): gobierno cooperativo, reglamentos internos, prevención de lavado de activos (LAFT) y protección de datos del socio.',
            'summary' => 'Cumplimiento y gobierno para cooperativas de ahorro y crédito ante la SEPS.',
            'items' => [
                'Cumplimiento regulatorio ante la Superintendencia de Economía Popular y Solidaria (SEPS)',
                'Gobierno cooperativo: estatutos, reglamentos internos y órganos de administración',
                'Prevención de lavado de activos (LAFT) y auditoría de cumplimiento',
                'Reglamentos de crédito, cobranza y protección de datos del socio',
                'Gestión de riesgos y acompañamiento a consejos',
            ],
            'faqs' => [
                [
                    'q' => '¿Asesoran a cooperativas de ahorro y crédito (SEPS)?',
                    'a' => 'Sí. Asesoramos al sector financiero popular y solidario en cumplimiento ante la Superintendencia de Economía Popular y Solidaria (SEPS), gobierno cooperativo, prevención de lavado de activos (LAFT) y protección de datos del socio.',
                ],
                [
                    'q' => '¿Cómo apoyan a los consejos y áreas de cumplimiento en la prevención de LAFT?',
                    'a' => 'Diseñamos y revisamos reglamentos internos, matrices de cumplimiento y procedimientos de debida diligencia, además de acompañar a los órganos de administración y cumplimiento ante requerimientos regulatorios.',
                ],
            ],
        ],
        [
            'slug' => 'constitucional',
            'icon' => 'constitucional',
            'title' => 'Derecho Constitucional',
            'summary' => 'Acciones de protección, garantías jurisdiccionales y defensa de derechos.',
            'items' => [],
        ],
        [
            'slug' => 'administrativo',
            'icon' => 'administrativo',
            'title' => 'Derecho Administrativo',
            'summary' => 'Contratación pública, procedimientos y recursos ante la administración.',
            'items' => [],
        ],
    ],

    'software' => [
        'title' => 'Software a medida, con cumplimiento legal desde el diseño',
        'highlight' => 'cumplimiento legal',
        'text' => 'Desarrollamos el sistema que su empresa necesita y lo entregamos alineado con la LOPDP, la firma electrónica y la normativa de su sector.',
        'items' => [],
        'cta' => 'Cotizar un proyecto',
    ],

    'clients' => [
        // Logos en un solo color (azul marino) generados desde los originales de
        // resources/branding-src/clients/ con resources/branding-src/clients/monocromo.py.
        [
            'name' => 'Cooperativa El Sagrario',
            'logo' => '/branding/clients/mono/el-sagrario.png',
            'estado' => 'publicado',
        ],
        [
            'name' => 'Cooperativa SAC',
            'logo' => '/branding/clients/mono/sac.png',
            'estado' => 'publicado',
        ],
        [
            'name' => 'Mega Ferretero Chimg Importadores',
            'logo' => '/branding/clients/mono/chimg.png',
            'estado' => 'publicado',
        ],
        [
            'name' => 'Menntun Instituto Superior Tecnológico',
            'logo' => '/branding/clients/mono/menntun.png',
            'estado' => 'publicado',
        ],
        [
            'name' => 'CEBI',
            'logo' => '/branding/clients/mono/cebi.png',
            'estado' => 'publicado',
        ],
    ],

    'advisory' => [
        [
            'slug' => 'empresas',
            'eyebrow' => 'Para empresas',
            'title' => 'Asesoría integral y gobierno corporativo',
            'items' => [
                'Modelo de igualas jurídicas: acompañamiento legal mensual permanente y preventivo',
                'Diagnósticos de cumplimiento normativo y blindaje institucional',
                'Negociaciones corporativas y estructuración de alianzas',
            ],
        ],
        [
            'slug' => 'politica',
            'eyebrow' => 'Para el sector público y político',
            'title' => 'Asesoramiento político y gestión pública',
            'items' => [
                'Asesoría jurídica estratégica para actores políticos, autoridades y candidatos',
                'Técnica legislativa: diseño y revisión de proyectos normativos, ordenanzas y reglamentos',
                'Gestión de riesgos jurídicos, control político y defensa de derechos políticos',
                'Consultoría en gobernanza, gestión pública y manejo jurídico de crisis institucionales',
            ],
        ],
    ],

    'team' => [
        [
            'slug' => 'jp-santamaria',
            'name' => 'Ab. Juan Pablo Santamaría',
            'role' => 'Socio Fundador · Dirección General y Academia Ualdo',
            'creds' => [
                'Magíster en Derecho Constitucional',
                'Magíster en Derecho de la Economía Digital',
            ],
            'bio' => 'Dirige el ecosistema de la firma y la Academia Ualdo. Abogado con más de 15 años de experiencia, docente y académico.',
            'focus' => ['Dirección General', 'Academia Ualdo', 'Estrategia'],
            'photo' => '/branding/team/jp-santamaria.jpg',
            'initials' => 'JP',
            // Enlace público de LinkedIn (https://www.linkedin.com/in/...). Vacío hasta que el socio lo confirme.
            'linkedin' => '',
        ],
        [
            'slug' => 'alex-parra',
            'name' => 'Ab. Alex Mauricio Parra',
            'role' => 'Socio Fundador · Arquitectura Jurídica 360',
            'creds' => ['Magíster en Derecho Procesal'],
            'bio' => 'Dirige Arquitectura Jurídica 360: estrategia procesal, litigio y producción jurídica de la firma. Abogado en libre ejercicio con experiencia en docencia.',
            'focus' => ['Arquitectura Jurídica 360', 'Litigio', 'Derecho procesal'],
            'photo' => '/branding/team/a-parra.jpg',
            'initials' => 'AP',
            // Enlace público de LinkedIn (https://www.linkedin.com/in/...). Vacío hasta que el socio lo confirme.
            'linkedin' => '',
        ],
        [
            'slug' => 'carlos-bucheli',
            'name' => 'Carlos Bucheli Escobar',
            'role' => 'Socio Fundador · Ualdo (Tecnología e IA)',
            'creds' => [
                'Estudiante de Derecho e Ingeniería en Tecnologías de la Información',
                'Diplomado en Derecho Laboral',
                'Certificaciones de Harvard, Google y Oracle en desarrollo e IA',
            ],
            'bio' => 'Dirige Ualdo, la unidad de IA soberana de la firma: arquitectura, desarrollo y evolución del producto. Apoya el área de derecho laboral.',
            'focus' => ['Ualdo · IA soberana', 'Innovación', 'Derecho laboral'],
            'photo' => '/branding/team/c-bucheli.webp',
            'initials' => 'CB',
            // Enlace público de LinkedIn (https://www.linkedin.com/in/...). Vacío hasta que el socio lo confirme.
            'linkedin' => '',
        ],
    ],

    'contact' => [
        'city' => 'Ambato, Ecuador',
        'coverage' => 'Cobertura nacional',
        'whatsapp' => '+593 98 466 8399',
        'whatsapp_url' => 'https://wa.me/593984668399',
        // Datos que la firma debe confirmar. Mientras estén vacíos no se muestran
        // en la página ni en el JSON-LD.
        'email' => '',
        'street_address' => '',
        'postal_code' => '',
        'opening_hours' => [], // Formato schema.org, p. ej. ['Mo-Fr 08:30-17:30']
        'opening_hours_text' => '', // Texto visible, p. ej. 'Lunes a viernes, 08:30 a 17:30'
        'map_url' => '', // Enlace al perfil de Google Maps (https://maps.app.goo.gl/...)
        'geo' => ['latitude' => null, 'longitude' => null],
    ],

    'faqs' => [
        [
            'q' => '¿Qué es la LOPDP y a quién obliga?',
            'a' => 'La LOPDP es la Ley Orgánica de Protección de Datos Personales del Ecuador. Obliga a toda organización que trate datos personales —empresas, cooperativas, instituciones y profesionales— a proteger esa información y respetar los derechos de sus titulares, bajo riesgo de sanciones.',
        ],
        [
            'q' => '¿Qué es un Delegado de Protección de Datos (DPO) y cuándo lo necesito?',
            'a' => 'El DPO (Delegado de Protección de Datos) es la figura responsable de velar por el cumplimiento de la protección de datos en una organización. Ofrecemos DPO externo para empresas que deben designarlo o que prefieren delegar esa función en especialistas.',
        ],
        [
            'q' => '¿Cómo ayudan a mi empresa a cumplir la LOPDP y el RGPD europeo?',
            'a' => 'Hacemos un diagnóstico de brechas, diseñamos y construimos el sistema de protección de datos (políticas, avisos de privacidad y registro de tratamientos), capacitamos a su equipo y acompañamos con un DPO externo, alineados con la LOPDP del Ecuador y el RGPD europeo (GDPR).',
        ],
        [
            'q' => '¿Asesoran a cooperativas de ahorro y crédito (SEPS)?',
            'a' => 'Sí. Asesoramos al sector financiero popular y solidario en cumplimiento ante la Superintendencia de Economía Popular y Solidaria (SEPS), gobierno cooperativo, prevención de lavado de activos (LAFT) y protección de datos del socio.',
        ],
        [
            'q' => '¿Registran marcas y protegen propiedad intelectual?',
            'a' => 'Sí. Registramos marcas y signos distintivos ante el SENADI y protegemos la propiedad intelectual (patentes, derechos de autor y secretos empresariales) como parte del área de Derecho Empresarial y Societario.',
        ],
        [
            'q' => '¿Dónde están ubicados y atienden a nivel nacional?',
            'a' => 'Estamos en Ambato, Ecuador, y brindamos cobertura nacional. Puede escribirnos por WhatsApp al +593 98 466 8399.',
        ],
    ],
];
