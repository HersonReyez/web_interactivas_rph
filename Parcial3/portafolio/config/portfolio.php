<?php

return [
    // Edita aquí los proyectos que aparecen en la página de Tecnologías.
    'technologies' => [
        [
            'title' => 'C / C++',
            'description' => 'Estructuras de datos, algoritmos y fundamentos de programación.',
            'image' => 'tech-c-cpp.png',
            'alt' => 'Logotipos de C y C++',
            'fallback' => 'C / C++',
            'tone' => 'blue',
            'href' => 'https://github.com/HersonReyez/DSA-Python',
        ],
        [
            'title' => 'Python e IA',
            'description' => 'TensorFlow, Keras, OpenCV y análisis de datos.',
            'image' => 'tech-python.png',
            'alt' => 'Logotipos de Python y herramientas de inteligencia artificial',
            'fallback' => 'Py',
            'tone' => 'yellow',
            'href' => 'https://github.com/HersonReyez/opencv-python',
        ],
        [
            'title' => 'Desarrollo web',
            'description' => 'Laravel, JavaScript, React y MySQL.',
            'image' => 'tech-web.png',
            'alt' => 'Logotipos de Laravel, React y MySQL',
            'fallback' => 'Web',
            'tone' => 'red',
            'href' => 'https://github.com/HersonReyez/proyecto-web-interactivas',
        ],
    ],

    // Edita aquí los cursos, certificaciones, competencias y proyectos.
    'experience' => [
        ['title' => 'CCNA: Introducción a las Redes', 'detail' => 'Cisco Networking Academy · Enero 2025 · Certificado y badge en Credly', 'type' => 'Certificación', 'year' => '2025'],
        ['title' => 'Visualización y Manejo de Datos en R Studio y Aplicaciones en IA', 'detail' => 'Curso-taller UASLP–CICSaB y Facultad de Ciencias Químicas · Marzo 2025 · 12 horas', 'type' => 'Curso', 'year' => '2025'],
        ['title' => 'CCNA: Fundamentos de Conmutación, Enrutamiento y Redes Inalámbricas', 'detail' => 'Cisco Networking Academy · Agosto 2025 · Certificado y badge en Credly', 'type' => 'Certificación', 'year' => '2025'],
        ['title' => 'The 2026 ICPC Gran Premio de México', 'detail' => 'Participación en el ICPCMX 2025', 'type' => 'Competencia', 'year' => '2025'],
        ['title' => 'NASA Space Apps Challenge', 'detail' => 'Proyecto MeteorMadness · Octubre 2025', 'type' => 'Hackathon', 'year' => '2025'],
        ['title' => '32 Verano de la Ciencia UASLP', 'detail' => 'Detección de lentes gravitacionales a partir de imágenes · Julio 2026', 'type' => 'Investigación', 'year' => '2026'],
        ['title' => 'The 2026 ICPC Gran Premio de México', 'detail' => 'Participación en el ICPCMX 2026', 'type' => 'Competencia', 'year' => '2026'],
    ],

    // Edita aquí los perfiles y medios de contacto.
    'contacts' => [
        ['title' => 'GitHub', 'value' => '@HersonReyez', 'href' => 'https://github.com/HersonReyez', 'image' => 'github.png', 'alt' => 'GitHub', 'fallback' => 'GH', 'label' => 'Ver perfil'],
        ['title' => 'Instagram', 'value' => '@_a_r_t_e_c_', 'href' => 'https://www.instagram.com/_a_r_t_e_c_/', 'image' => 'instagram.png', 'alt' => 'Instagram', 'fallback' => 'IG', 'label' => 'Ver perfil'],
        ['title' => 'Correo electrónico', 'value' => 'hers.artc@gmail.com', 'href' => 'https://mail.google.com', 'image' => 'email.png', 'alt' => 'Correo electrónico', 'fallback' => '@', 'label' => 'Abrir Gmail'],
    ],
];
